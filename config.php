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
define('DB_CHARSET', 'utf8mb4');

// === تنظیمات اپلیکیشن ===
define('APP_NAME', 'Taskly');

// محاسبه دینامیک Base URL
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
$dir = str_replace('\\', '/', __DIR__);
$path = str_replace($docRoot, '', $dir);
define('APP_URL', rtrim($protocol . '://' . $host . $path, '/'));
define('APP_ROOT', __DIR__);


