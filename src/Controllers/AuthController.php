<?php
/**
 * Auth Controller — Login / Register / Logout
 */

class AuthController
{
    public function loginPage(): void
    {
        if (AuthMiddleware::isLoggedIn()) { header('Location: /'); exit; }
        $error = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_error']);
        include __DIR__ . '/../Views/auth/login.php';
    }

    public function login(): void
    {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (!$email || !$password) {
            $_SESSION['flash_error'] = '请填写邮箱和密码';
            header('Location: /login'); exit;
        }

        $user = UserModel::findByEmail($email);
        if (!$user || !UserModel::verifyPassword($password, $user['password'])) {
            $_SESSION['flash_error'] = '邮箱或密码不正确';
            header('Location: /login'); exit;
        }

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['user_role'] = $user['role'];

        $redirect = $_SESSION['redirect_after_login'] ?? '/';
        unset($_SESSION['redirect_after_login']);
        header("Location: $redirect"); exit;
    }

    public function registerPage(): void
    {
        if (AuthMiddleware::isLoggedIn()) { header('Location: /'); exit; }
        $error = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_error']);
        include __DIR__ . '/../Views/auth/register.php';
    }

    public function register(): void
    {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');

        if (!$username || !$email || !$password) {
            $_SESSION['flash_error'] = '请填写所有字段';
            header('Location: /register'); exit;
        }
        if ($password !== $confirm) {
            $_SESSION['flash_error'] = '两次密码不一致';
            header('Location: /register'); exit;
        }
        if (strlen($password) < 6) {
            $_SESSION['flash_error'] = '密码至少 6 位';
            header('Location: /register'); exit;
        }
        if (UserModel::emailExists($email)) {
            $_SESSION['flash_error'] = '邮箱已被注册';
            header('Location: /register'); exit;
        }
        if (UserModel::usernameExists($username)) {
            $_SESSION['flash_error'] = '用户名已存在';
            header('Location: /register'); exit;
        }

        $id = UserModel::create($username, $email, $password);
        $_SESSION['user_id']   = $id;
        $_SESSION['username']  = $username;
        $_SESSION['user_role'] = 'customer';
        header('Location: /'); exit;
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: /login'); exit;
    }
}
