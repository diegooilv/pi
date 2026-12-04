<?php
class SignupController extends Controller
{
    private SignupService $signupService;
    private AuthService $authService;
    private CloudinaryService $cloudinaryService;
    private RecaptchaService $recaptchaService;
    private NavigationService $navigationService;
    public function __construct()
    {
        $this->signupService = new SignupService();
        $this->authService = new AuthService();
        $this->cloudinaryService = new CloudinaryService();
        $this->recaptchaService = new RecaptchaService();
        $this->navigationService = new NavigationService();
    }
    public function signupForm()
    {
        CsrfService::check();
        $nameInput = $_POST['name'] ?? '';
        $name = is_string($nameInput) ? trim($nameInput) : '';
        $usernameInput = $_POST['username'] ?? '';
        $username = is_string($usernameInput) ? trim($usernameInput) : '';
        $emailInput = $_POST['email'] ?? '';
        $email = is_string($emailInput) ? trim($emailInput) : '';
        $bioInput = $_POST['bio'] ?? '';
        $bio = is_string($bioInput) ? trim($bioInput) : '';
        $passwordInput = $_POST['password'] ?? '';
        $password = is_string($passwordInput) ? $passwordInput : '';
        $tokenInput = $_POST['g-recaptcha-response'] ?? '';
        $token = is_string($tokenInput) ? $tokenInput : '';

        if ($name === '' || $username === '' || $email === '' || $password === '') {
            $_SESSION['signup_error'] = 'Preencha todos os campos obrigatórios.';
            header('Location: /signup');
            exit;
        }

        if (preg_match('/\A[A-Za-z0-9_]{1,50}\z/', $username) !== 1) {
            $_SESSION['signup_error'] = 'O @ deve ter até 50 caracteres e conter apenas letras, números ou _.';
            header('Location: /signup');
            exit;
        }

        if (mb_strlen($bio, 'UTF-8') > 300) {
            $_SESSION['signup_error'] = 'A bio pode ter no máximo 300 caracteres.';
            header('Location: /signup');
            exit;
        }

        if ($this->authService->isUsernameRegistered($username)) {
            $_SESSION['signup_error'] = 'Este @ já está em uso. Escolha outro.';
            header('Location: /signup');
            exit;
        }

        if ($this->authService->isEmailRegistered($email)) {
            $_SESSION['signup_error'] = 'Este e-mail já está cadastrado. Faça login ou use outro e-mail.';
            header('Location: /signup');
            exit;
        }

        if (!$this->recaptchaService->verify($token)) {
            header('Location: /signup');
            exit;
        }

        $image = $_FILES['image'] ?? null;
        $image_url = null;

        if ($image && ($image['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if (($image['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                header('Location: /signup');
                exit;
            }

            $mime = mime_content_type($image['tmp_name']);
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array($mime, $allowed, true)) {
                header('Location: /signup');
                exit;
            }

            $image_url = $this->cloudinaryService->upload($image['tmp_name']);
        }

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $created = $this->authService->signup(
                $name,
                $username,
                $email,
                $password_hash,
                $bio,
                $image_url
            );
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }

            $_SESSION['signup_error'] = 'Este @ ou e-mail já está cadastrado. Escolha outro.';
            header('Location: /signup');
            exit;
        }

        header('Location: ' . ($created ? '/profile' : '/signup'));
        exit;
    }

    public function signup()
    {
        $navItems = $this->navigationService->getHeaderItems('signup');
        $signupError = $_SESSION['signup_error'] ?? null;
        unset($_SESSION['signup_error']);
        $this->view('signup', compact('navItems', 'signupError'));
    }
}
