<?php

class HomeController extends Controller
{
    private NavigationService $navigationService;
    private PostService $postService;
    private MaterialService $materialService;

    public function __construct()
    {
        $this->navigationService = new NavigationService();
        $this->postService = new PostService();
        $this->materialService = new MaterialService();
    }

    public function index()
    {
        $page = max(0, (int) ($_GET['page'] ?? 0));
        $materialsPage = max(0, (int) ($_GET['materials_page'] ?? 0));
        $perPage = 5;

        $postsNumber = $this->postService->getNumberOfPosts();
        $materialsNumber = $this->materialService->getNumberOfMaterials();
        $totalPages = (int) ceil($postsNumber / $perPage);
        $materialsTotalPages = (int) ceil($materialsNumber / $perPage);

        $page = $totalPages > 0 ? min($page, $totalPages - 1) : 0;
        $materialsPage = $materialsTotalPages > 0
            ? min($materialsPage, $materialsTotalPages - 1)
            : 0;

        $navItems = $this->navigationService->getHeaderItems('home');
        $posts = $this->postService->getPosts($perPage, $page * $perPage);
        $materials = $this->materialService->getMaterials($perPage, $materialsPage * $perPage);

        $this->view(
            'home',
            compact(
                'navItems',
                'posts',
                'materials',
                'page',
                'totalPages',
                'materialsPage',
                'materialsTotalPages'
            )
        );
    }
}