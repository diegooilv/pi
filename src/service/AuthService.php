<?php

class AuthService
{
    private UserModel $userModel;
    public function __construct()
    {
        $this->userModel = new UserModel();
    }
    public function isLogged()
    {
        return isset($_SESSION['auth']);
    }
    public function isEmailRegistered($email)
    {
        return $this->userModel->findByEmail($email) !== false;
    }

    public function isUsernameRegistered($username, ?int $exceptUserId = null): bool
    {
        $user = $this->userModel->findByUsername($username);
        return $user !== false && ($exceptUserId === null || (int) $user['id'] !== $exceptUserId);
    }

    public function requireLogin()
    {
        if (!$this->isLogged()) {
            header('Location: /login');
            exit;
        }
    }
    public function login($email, $password)
    {
        $email = trim(strtolower($email));

        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        if (!$user['active']) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['auth'] = [
            'id' => $user['id'],
            'role' => $user['role']
        ];

        return true;
    }

    public function signup($name, $username, $email, $password_hash, $bio, $image_url)
    {
        $id = $this->userModel->create($name, $username, $email, $password_hash, $bio, $image_url);
        session_regenerate_id(true);
        $_SESSION['auth'] = [
            'id' => $id,
            'role' => 'user'
        ];

        return true;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        header('Location: /login');
    }
     public function isAdmin()
    {
        return $this->isLogged() && $_SESSION['auth']['role'] === 'admin';
    }
}
