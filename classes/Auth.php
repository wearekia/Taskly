<?php

/**
 * Auth Class
 * مدیریت احراز هویت و سشن
 */

require_once __DIR__ . '/User.php';

class Auth
{
    private $user;

    public function __construct()
    {
        $this->user = new User();
        $this->checkSessionLifetime();
    }

    /**
     * بررسی طول عمر سشن
     */
    private function checkSessionLifetime()
    {
        if (
            isset($_SESSION['last_activity']) &&
            (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)
        ) {
            $this->logout();
        }
        $_SESSION['last_activity'] = time();
    }

    /**
     * تلاش برای ورود
     */
    public function attemptLogin($email, $password)
    {
        $result = $this->user->login($email, $password);

        if ($result['success']) {
            $this->startSession($result['user']);
            return true;
        }

        return false;
    }

    /**
     * شروع سشن پس از ورود موفق
     */
    private function startSession($user)
    {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email']    = $user['email'];
        $_SESSION['logged_in'] = true;
        $_SESSION['last_activity'] = time();
    }

    /**
     * ثبت‌نام و ورود خودکار
     */
    public function register($username, $email, $password)
    {
        $result = $this->user->register($username, $email, $password);

        if ($result['success']) {
            $user = $this->user->getUserById($result['user_id']);
            $this->startSession($user);
            return ['success' => true];
        }

        return $result;
    }

    /**
     * خروج از حساب
     */
    public function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    /**
     * بررسی لاگین بودن کاربر
     */
    public function isLoggedIn()
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * دریافت شناسه کاربر فعلی
     */
    public function getUserId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * دریافت نام کاربری فعلی
     */
    public function getUsername()
    {
        return $_SESSION['username'] ?? null;
    }

    /**
     * دریافت ایمیل کاربر فعلی
     */
    public function getEmail()
    {
        return $_SESSION['email'] ?? null;
    }

    /**
     * دریافت اطلاعات کامل کاربر فعلی
     */
    public function getCurrentUser()
    {
        if (!$this->isLoggedIn()) {
            return null;
        }
        return $this->user->getUserById($this->getUserId());
    }
}
