<?php

/**
 * User Class
 * مدیریت کاربران
 */

require_once __DIR__ . '/Database.php';

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * ثبت‌نام کاربر جدید
     */
    public function register($username, $email, $password)
    {
        // بررسی تکراری نبودن ایمیل و نام کاربری
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
        $stmt->execute([$email, $username]);

        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'ایمیل یا نام کاربری قبلاً ثبت شده است.'];
        }

        // هش کردن رمز عبور
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password, created_at) VALUES (?, ?, ?, NOW())'
        );

        if ($stmt->execute([$username, $email, $hashedPassword])) {
            return ['success' => true, 'user_id' => $this->db->lastInsertId()];
        }

        return ['success' => false, 'message' => 'خطا در ثبت‌نام. لطفاً دوباره تلاش کنید.'];
    }

    /**
     * ورود کاربر
     */
    public function login($email, $password)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return ['success' => true, 'user' => $user];
        }

        return ['success' => false, 'message' => 'ایمیل یا رمز عبور اشتباه است.'];
    }

    /**
     * گرفتن اطلاعات کاربر با شناسه
     */
    public function getUserById($id)
    {
        $stmt = $this->db->prepare('SELECT id, username, email, created_at FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * گرفتن اطلاعات کاربر با ایمیل
     */
    public function getUserByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT id, username, email, created_at FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
}
