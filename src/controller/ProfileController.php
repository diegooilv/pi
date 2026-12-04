<?php
class ProfileController extends Controller
{
    private AuthService $authService;
    private NavigationService $navigationService;
    private UserService $userService;
    private CloudinaryService $cloudinaryService;

    public function __construct()
    {
        $this->authService = new AuthService();
        $this->navigationService = new NavigationService();
        $this->userService = new UserService();
        $this->cloudinaryService = new CloudinaryService();
    }

    public function index()
    {
        $this->authService->requireLogin();
        $navItems = $this->navigationService->getHeaderItems('profile');
        $id = (int) ($_SESSION['auth']['id'] ?? 0);
        $user = $this->userService->getUserById($id);

        if (!$user) {
            $this->renderNotFound();
            return;
        }

        unset($user['password_hash']);
        $success = $_SESSION['profile_success'] ?? null;
        unset($_SESSION['profile_success']);
        $this->view('profile', compact('navItems', 'user', 'success'));
    }

    public function edit()
    {
        $this->authService->requireLogin();
        $user = $this->currentUser();

        if (!$user) {
            $this->renderNotFound();
            return;
        }

        $navItems = $this->navigationService->getHeaderItems('profile');
        $errors = $_SESSION['profile_errors'] ?? [];
        $old = $_SESSION['profile_old'] ?? [];
        unset($_SESSION['profile_errors'], $_SESSION['profile_old']);
        $this->view('editProfile', compact('navItems', 'user', 'errors', 'old'));
    }

    public function editForm()
    {
        $this->authService->requireLogin();
        CsrfService::check();

        $userId = (int) ($_SESSION['auth']['id'] ?? 0);
        $user = $this->userService->getUserById($userId);
        if (!$user) {
            $this->renderNotFound();
            return;
        }

        $usernameInput = $_POST['username'] ?? '';
        $bioInput = $_POST['bio'] ?? '';
        $username = is_string($usernameInput) ? trim($usernameInput) : '';
        $bio = is_string($bioInput) ? trim($bioInput) : '';
        $errors = [];

        if (preg_match('/\A[A-Za-z0-9_]{1,50}\z/', $username) !== 1) {
            $errors[] = 'O @ deve ter até 50 caracteres e conter apenas letras, números ou _.';
        } elseif ($this->authService->isUsernameRegistered($username, $userId)) {
            $errors[] = 'Este @ já está em uso. Escolha outro.';
        }

        if (mb_strlen($bio, 'UTF-8') > 300) {
            $errors[] = 'A bio pode ter no máximo 300 caracteres.';
        }

        $imageFile = $_FILES['image'] ?? null;
        $imageTmpPath = null;
        if ($imageFile !== null) {
            if (!is_array($imageFile)) {
                $errors[] = 'Não foi possível processar a foto enviada.';
            } else {
                $uploadError = (int) ($imageFile['error'] ?? UPLOAD_ERR_NO_FILE);
                if ($uploadError !== UPLOAD_ERR_NO_FILE) {
                    $imageTmpPath = $imageFile['tmp_name'] ?? '';
                    if ($uploadError !== UPLOAD_ERR_OK || !is_string($imageTmpPath) || $imageTmpPath === '' || !is_uploaded_file($imageTmpPath)) {
                        $errors[] = 'Não foi possível enviar a foto. Tente novamente.';
                    } else {
                        $mime = mime_content_type($imageTmpPath);
                        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                            $errors[] = 'A foto deve estar no formato JPG, PNG ou WEBP.';
                        }
                    }
                }
            }
        }

        if ($errors) {
            $this->redirectToEdit($errors, $username, $bio);
        }

        $data = [
            'username' => $username,
            'bio' => $bio,
        ];
        if ($imageTmpPath !== null) {
            $data['image_url'] = $this->cloudinaryService->upload($imageTmpPath);
        }

        try {
            if (!$this->userService->updateProfile($userId, $data)) {
                throw new RuntimeException('Could not update the profile.');
            }
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }

            $this->redirectToEdit(['Este @ já está em uso. Escolha outro.'], $username, $bio);
        }

        $_SESSION['profile_success'] = 'Perfil atualizado com sucesso.';
        header('Location: /profile');
        exit;
    }

    private function currentUser()
    {
        return $this->userService->getUserById((int) ($_SESSION['auth']['id'] ?? 0));
    }

    private function renderNotFound(): void
    {
        http_response_code(404);
        $navItems = $this->navigationService->getHeaderItems('error');
        $this->view('404', compact('navItems'));
    }

    private function redirectToEdit(array $errors, string $username, string $bio): void
    {
        $_SESSION['profile_errors'] = $errors;
        $_SESSION['profile_old'] = [
            'username' => $username,
            'bio' => $bio,
        ];
        header('Location: /profile/edit');
        exit;
    }
}
