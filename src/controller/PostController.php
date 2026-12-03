<?php
class PostController extends Controller
{
    private AuthService $authService;
    private CloudinaryService $cloudinaryService;
    private RecaptchaService $recaptchaService;
    private NavigationService $navigationService;
    private PostService $postService;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->authService = new AuthService();
        $this->cloudinaryService = new CloudinaryService();
        $this->recaptchaService = new RecaptchaService();
        $this->navigationService = new NavigationService();
        $this->postService = new PostService();
        $this->categoryModel = new CategoryModel();
    }

    public function index(){
        $page = max(0, (int) ($_GET['page'] ?? 0));
        $perPage = 10;
        $totalPages = (int) ceil($this->postService->getNumberOfPosts() / $perPage);
        $posts = $this->postService->getPosts($perPage, $page * $perPage);
        $navItems = $this->navigationService->getHeaderItems('posts');
        $this->view('posts', compact('navItems', 'posts', 'page', 'totalPages'));
    }
    public function create()
    {
        $this->authService->requireLogin();
        $categories = $this->categories();

        $navItems = $this->navigationService->getHeaderItems('post_form');

        $errors = $_SESSION['errors'] ?? [];
        $old = $_SESSION['old'] ?? [];

        unset($_SESSION['errors'], $_SESSION['old']);

        $this->view('createPost', compact('navItems', 'categories', 'errors', 'old'));
    }

    public function createForm()
    {
        $this->authService->requireLogin();
        CsrfService::check();

        $errors = [];

        if (empty($_POST['title'])) {
            $errors[] = 'O título é obrigatório.';
        }

        if (empty($_POST['category_id'])) {
            $errors[] = 'A categoria é obrigatória.';
        }

        if (empty($_POST['body'])) {
            $errors[] = 'O conteúdo é obrigatório.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            header('Location: /post/create');
            exit;
        }

        $postService = new PostService();

        $postId = $postService->createPost($_SESSION['auth']['id'], [
            'title' => $_POST['title'],
            'category_id' => $_POST['category_id'],
            'body' => $_POST['body'],
            'reading_time' => $_POST['reading_time'] ?? null,
            'status' => $_POST['status'] ?? 'published',
        ], $_FILES['image'] ?? null);

        header('Location: /post/' . $postId);
        exit;
    }

    public function post($id)
    {
        $this->authService->requireLogin();
        $post = $this->postService->getPostById($id);
        if (!$post) {
            $navItems = $this->navigationService->getHeaderItems('error');
            $this->view('404', compact('navItems'));
            return;
        }
        $navItems = $this->navigationService->getHeaderItems('post');
        $this->view('showPost', compact('navItems', 'post'));
    }

    public function editPost($id)
    {
        $this->authService->requireLogin();
        $post = $this->postService->getPostById($id);
        if (!$post) {
            $navItems = $this->navigationService->getHeaderItems('error');
            $this->view('404', compact('navItems'));
            return;
        }
        if ($post['author_id'] !== $_SESSION['auth']['id'] && !$this->authService->isAdmin()) {
            $this->view('403');
            return;
        }
        $navItems = $this->navigationService->getHeaderItems('post_form');
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);
        $this->view('editPost', compact('navItems', 'post', 'errors'));
    }

    public function editPostForm($id)
    {
        CsrfService::check();
        $this->authService->requireLogin();
        $post = $this->postService->getPostById($id);
        if (!$post) {
            $navItems = $this->navigationService->getHeaderItems('error');
            $this->view('404', compact('navItems'));
            return;
        }
        if ($post['author_id'] !== $_SESSION['auth']['id'] && !$this->authService->isAdmin()) {
            $this->view('403');
            return;
        }

        $errors = [];

        if (empty($_POST['title'])) {
            $errors[] = 'O título é obrigatório.';
        }

        if (empty($_POST['body'])) {
            $errors[] = 'O conteúdo é obrigatório.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: /post/' . $id . '/edit');
            exit;
        }

        $this->postService->updatePost($id, [
            'title' => $_POST['title'],
            'body' => $_POST['body'],
        ], $_FILES['image'] ?? null);

        header('Location: /post/' . $id);
        exit;
    }

    private function categories()
    {
        return $this->categoryModel->findAll();
    }
}
