<?php
/**
 * Configuration file
 * تنظیمات اصلی پروژه
 */

// نمایش خطاها (در محیط توسعه فعال باشد)
error_reporting(E_ALL);
ini_set('display_errors', 1);


// شروع سشن
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// === تنظیمات دیتابیس ===
define('DB_HOST', 'localhost');
define('DB_NAME', 'taskly');
define('DB_USER', 'root');
define('DB_PASS', '');

// === تنظیمات اپلیکیشن ===
define('APP_NAME', 'Taskly');
define('APP_URL', 'http://localhost:8080/php/Taskly');
define('APP_ROOT', __DIR__);


