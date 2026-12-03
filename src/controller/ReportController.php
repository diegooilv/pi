<?php

class ReportController extends Controller
{
    private $reportService;
    private $navigationService;
    private $authService;
    private $userService;

    public function __construct()
    {
        $this->reportService = new ReportService();
        $this->navigationService = new NavigationService();
        $this->authService = new AuthService();
        $this->userService = new UserService();
    }

    public function material($id)
    {
        $this->renderContentReport('material', $id);
    }

    public function post($id)
    {
        $this->renderContentReport('post', $id);
    }

    private function renderContentReport($type, $id)
    {
        $this->authService->requireLogin();
        $navItems = $this->navigationService->getHeaderItems('report');

        $contentId = filter_var($id, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($contentId === false) {
            http_response_code(404);
            $navItems = $this->navigationService->getHeaderItems('error');
            $this->view('404', compact('navItems'));
            return;
        }

        $content = $type === 'post'
            ? $this->reportService->getPost($contentId)
            : $this->reportService->getMaterial($contentId);
        if (!$content) {
            http_response_code(404);
            $navItems = $this->navigationService->getHeaderItems('error');
            $this->view('404', compact('navItems'));
            return;
        }

        $author = $this->reportService->getAuthor((int) $content['author_id']);
        if (!$author) {
            http_response_code(404);
            $navItems = $this->navigationService->getHeaderItems('error');
            $this->view('404', compact('navItems'));
            return;
        }

        $categories = $this->reportService->getCategories($type);
        $notice = $_SESSION['report_notice'] ?? null;
        $old = $_SESSION['report_old'] ?? [];
        unset($_SESSION['report_notice'], $_SESSION['report_old']);
        $data = compact('type', 'author', 'navItems', 'categories', 'notice', 'old');
        $data[$type] = $content;

        $this->view('report', $data);
    }

    public function user($username)
    {
        $this->authService->requireLogin();
        $navItems = $this->navigationService->getHeaderItems('report');

        $type = 'user';
        $user = $this->userService->getUserByUsername($username);
        if (!$user) {
            http_response_code(404);
            $navItems = $this->navigationService->getHeaderItems('error');
            $this->view('404', compact('navItems'));
            return;
        }

        $this->view(
            'report',
            compact('type', 'user', 'navItems')
        );
    }

    public function form()
    {
        $this->authService->requireLogin();
        CsrfService::check();

        $type = $_POST['type'] ?? '';
        if (!is_string($type) || !in_array($type, ['post', 'material'], true)) {
            http_response_code(400);
            exit('Tipo de denúncia inválido.');
        }

        $contentId = filter_var($_POST['content_id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($contentId === false) {
            http_response_code(400);
            exit('Conteúdo inválido para denúncia.');
        }

        $target = '/report/' . $type . '/' . $contentId;
        $categoryInput = $_POST['category'] ?? '';
        $descriptionInput = $_POST['reason'] ?? '';
        $category = is_string($categoryInput) ? trim($categoryInput) : '';
        $description = is_string($descriptionInput) ? trim($descriptionInput) : '';
        $descriptionLength = preg_match_all('/./us', $description);
        $categories = $this->reportService->getCategories($type);

        if (
            !isset($categories[$category]) ||
            $description === '' ||
            $descriptionLength === false ||
            $descriptionLength > 2000
        ) {
            $_SESSION['report_old'] = [
                'category' => isset($categories[$category]) ? $category : '',
                'reason' => $descriptionLength !== false && $descriptionLength <= 2000 ? $description : '',
            ];
            $_SESSION['report_notice'] = [
                'type' => 'error',
                'message' => 'Selecione uma categoria e descreva o motivo da denúncia (até 2000 caracteres).',
            ];
            header('Location: ' . $target);
            exit;
        }

        $content = $type === 'post'
            ? $this->reportService->getPost($contentId)
            : $this->reportService->getMaterial($contentId);
        if (!$content) {
            http_response_code(404);
            exit('O conteúdo não existe ou não está mais disponível.');
        }

        $created = $this->reportService->createReport(
            (int) $_SESSION['auth']['id'],
            $type,
            $contentId,
            $category,
            $description
        );

        $_SESSION['report_notice'] = [
            'type' => $created ? 'success' : 'error',
            'message' => $created
                ? 'Denúncia enviada. Obrigado por ajudar a manter a comunidade segura.'
                : 'Você já denunciou este conteúdo.',
        ];
        if ($created) {
            unset($_SESSION['report_old']);
        } else {
            $_SESSION['report_old'] = [
                'category' => $category,
                'reason' => $description,
            ];
        }
        header('Location: ' . $target);
        exit;
    }
}
