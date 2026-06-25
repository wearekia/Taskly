<?php
/**
 * Configuration file
 * تنظیمات اصلی پروژه
 */

// نمایش خطاها (در محیط توسعه فعال باشد)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// منطقه زمانی
date_default_timezone_set('Asia/Tehran');

// شروع سشن
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// === تنظیمات دیتابیس ===
define('DB_HOST', 'localhost');
define('DB_NAME', 'todo-app');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// === تنظیمات اپلیکیشن ===
define('APP_NAME', 'Todo App');
define('APP_URL', 'http://localhost/php/todo-app');
define('APP_ROOT', __DIR__);

// مسیرهای پروژه
define('INCLUDES_PATH', APP_ROOT . '/includes');
define('CLASSES_PATH', APP_ROOT . '/classes');
define('API_PATH', APP_ROOT . '/api');
define('PUBLIC_PATH', APP_ROOT . '/public');

// === تنظیمات امنیتی ===
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_LIFETIME', 60 * 60 * 24 * 7); // 7 روز
define('CSRF_TOKEN_NAME', '_csrf_token');
