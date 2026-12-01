<?php
class DashboardController extends Controller
{
    private AuthService $authService;
    private NavigationService $navService;
    private PostService $postService;
    private MaterialService $materialService;
    private ReportService $reportService;

    public function __construct()
    {
        $this->authService = new AuthService();
        $this->navService = new NavigationService();
        $this->postService = new PostService();
        $this->materialService = new MaterialService();
        $this->reportService = new ReportService();
    }
    public function index()
    {
        $this->authService->requireLogin();
        $navItems = $this->navService->getHeaderItems('dashboard');

        $user = [
            'name' => 'Tommy Shelby',
            'username' => 'tommy',
        ];

        $posts = $this->postService->getPostByAuthorId($_SESSION['auth']['id'], $limit = 100);

        $materials = [
            [
                'id' => 1,
                'title' => 'Resumo — Assim Falou Zaratustra',
                'excerpt' => 'Resumo dos principais conceitos presentes em uma das obras mais conhecidas de Nietzsche.',
                'date' => '9 de agosto de 2026',
                'image' => '/assets/images/post.png',
            ],
            [
                'id' => 2,
                'title' => 'Guia — Genealogia da Moral',
                'excerpt' => 'Material de apoio para compreender a investigação de Nietzsche sobre a origem dos valores morais.',
                'date' => '2 de agosto de 2026',
                'image' => '/assets/images/post.png',
            ],
            [
                'id' => 3,
                'title' => 'Mapa mental — Conceitos de Nietzsche',
                'excerpt' => 'Mapa mental com os principais conceitos: niilismo, vontade de potência, eterno retorno, Übermensch e transvaloração.',
                'date' => '27 de julho de 2026',
                'image' => '/assets/images/post.png',
            ],
            [
                'id' => 4,
                'title' => 'Resumo — Além do Bem e do Mal',
                'excerpt' => 'Material introdutório sobre a crítica de Nietzsche à moral, à verdade e aos filósofos dogmáticos.',
                'date' => '19 de julho de 2026',
                'image' => '/assets/images/post.png',
            ],
            [
                'id' => 5,
                'title' => 'Ficha de leitura — O Anticristo',
                'excerpt' => 'Principais argumentos e críticas presentes na obra, com contexto para compreender sua filosofia.',
                'date' => '12 de julho de 2026',
                'image' => '/assets/images/post.png',
            ],
            [
                'id' => 6,
                'title' => 'Material extra — Linha do tempo de Nietzsche',
                'excerpt' => 'Linha do tempo com os principais acontecimentos da vida de Nietzsche e a publicação de suas obras.',
                'date' => '5 de julho de 2026',
                'image' => '/assets/images/post.png',
            ],
        ];

        $materials = $this->materialService->getMaterialsByAuthorId((int) $_SESSION['auth']['id'], 100);
        $this->view('dashboard', compact('navItems', 'user', 'posts', 'materials'));
    }

    public function admin()
    {
        $this->renderAdminPage('overview');
    }

    public function adminSection(string $section)
    {
        if (!in_array($section, ['posts', 'materials', 'users', 'reports'], true)) {
            http_response_code(404);
            exit('Seção administrativa não encontrada.');
        }

        $this->renderAdminPage($section);
    }

    public function adminAction()
    {
        $this->requireAdmin();
        CsrfService::check();

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($id === false) {
            http_response_code(400);
            exit('Identificador inválido.');
        }

        $postModel = new PostModel();
        $materialModel = new MaterialModel();
        $userModel = new UserModel();
        $reportModel = new ReportModel();
        $operation = $_POST['operation'] ?? '';
        $redirectSection = 'overview';

        switch ($operation) {
            case 'remove_post':
                $redirectSection = 'posts';
                $changed = $postModel->softDelete($id);
                break;
            case 'restore_post':
                $redirectSection = 'posts';
                $changed = $postModel->restore($id);
                break;
            case 'remove_material':
                $redirectSection = 'materials';
                $changed = $materialModel->softDelete($id);
                break;
            case 'restore_material':
                $redirectSection = 'materials';
                $changed = $materialModel->restore($id);
                break;
            case 'deactivate_user':
                $redirectSection = 'users';
                if ($id === (int) $_SESSION['auth']['id']) {
                    http_response_code(400);
                    exit('Não é possível desativar a própria conta.');
                }
                $changed = $userModel->setUserActiveFromAdmin($id, false);
                break;
            case 'activate_user':
                $redirectSection = 'users';
                $changed = $userModel->setUserActiveFromAdmin($id, true);
                break;
            case 'dismiss_post_report':
                $redirectSection = 'reports';
                $changed = $reportModel->dismissReport('post', $id);
                break;
            case 'dismiss_material_report':
                $redirectSection = 'reports';
                $changed = $reportModel->dismissReport('material', $id);
                break;
            case 'remove_reported_post':
                $redirectSection = 'reports';
                $changed = $postModel->softDelete($id);
                break;
            case 'remove_reported_material':
                $redirectSection = 'reports';
                $changed = $materialModel->softDelete($id);
                break;
            default:
                http_response_code(400);
                exit('Ação administrativa inválida.');
        }

        if (!$changed) {
            http_response_code(404);
            exit('O registro não existe ou já foi atualizado.');
        }

        $_SESSION['admin_notice'] = 'Ação concluída com sucesso.';
        header('Location: /admin/' . $redirectSection);
        exit;
    }

    private function renderAdminPage(string $section): void
    {
        $this->requireAdmin();

        $pageSize = 30;
        $requestedPage = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 10000],
        ]);
        $page = $requestedPage === false ? 1 : $requestedPage;
        $offset = ($page - 1) * $pageSize;
        $adminItems = [];
        $totalItems = 0;
        $postReportTotal = 0;
        $materialReportTotal = 0;
        $postReports = [];
        $materialReports = [];

        if ($section === 'posts') {
            $model = new PostModel();
            $adminItems = $model->findForAdmin($pageSize, $offset);
            $totalItems = $model->countForAdmin();
        } elseif ($section === 'materials') {
            $model = new MaterialModel();
            $adminItems = $model->findForAdmin($pageSize, $offset);
            $totalItems = $model->countForAdmin();
        } elseif ($section === 'users') {
            $model = new UserModel();
            $adminItems = $model->findForAdmin($pageSize, $offset);
            $totalItems = $model->countForAdmin();
        } elseif ($section === 'reports') {
            $postReports = $this->reportService->getRecentPostReports($pageSize, $offset);
            $materialReports = $this->reportService->getRecentMaterialReports($pageSize, $offset);
            $postReportTotal = $this->reportService->countReportedPosts();
            $materialReportTotal = $this->reportService->countReportedMaterials();
            $totalItems = $postReportTotal + $materialReportTotal;
        }

        $navItems = $this->navService->getHeaderItems('home');
        $userModel = new UserModel();
        $user = $userModel->findById($_SESSION['auth']['id']);
        $notice = $_SESSION['admin_notice'] ?? null;
        unset($_SESSION['admin_notice']);
        $totalPages = $section === 'reports'
            ? (int) ceil(max($postReportTotal, $materialReportTotal) / $pageSize)
            : (int) ceil($totalItems / $pageSize);

        $this->view('admDashboard', compact(
            'navItems',
            'user',
            'section',
            'adminItems',
            'totalItems',
            'page',
            'totalPages',
            'postReports',
            'materialReports',
            'postReportTotal',
            'materialReportTotal',
            'notice'
        ));
    }

    private function requireAdmin(): void
    {
        $this->authService->requireLogin();
        if (!$this->authService->isAdmin()) {
            http_response_code(403);
            exit('Acesso restrito a administradores.');
        }
    }
}
