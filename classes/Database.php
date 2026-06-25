<?php

/**
 * Database Class
 * کلاس ارتباط با دیتابیس (Singleton Pattern)
 */

class Database
{
    private static $instance = null;
    private $pdo;

    /**
     * اتصال به دیتابیس
     */
    private function __construct()
    {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('Database Connection Failed: ' . $e->getMessage());
        }
    }

    /**
     * گرفتن نمونه واحد از کلاس
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * گرفتن شی PDO
     */
    public function getConnection()
    {
        return $this->pdo;
    }

    /**
     * جلوگیری از کلون شدن
     */
    private function __clone() {}
}
