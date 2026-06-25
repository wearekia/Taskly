<?php

/**
 * توابع کمکی پروژه
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Auth.php';

/**
 * ریدایرکت به URL مشخص
 */
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

/**
 * پاکسازی ورودی
 */
function sanitize($data)
{
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * بررسی لاگین بودن - اگر نبود ریدایرکت کن
 */
function requireLogin()
{
    $auth = new Auth();
    if (!$auth->isLoggedIn()) {
        redirect(APP_URL . '/public/login.php');
    }
    return $auth;
}

/**
 * بررسی لاگین نبودن - اگر لاگین بود ریدایرکت کن
 */
function requireGuest()
{
    $auth = new Auth();
    if ($auth->isLoggedIn()) {
        redirect(APP_URL . '/public/dashboard.php');
    }
    return $auth;
}

/**
 * ایجاد و اعتبارسنجی CSRF Token
 */
function csrfToken()
{
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function verifyCsrfToken($token)
{
    return isset($_SESSION[CSRF_TOKEN_NAME]) &&
        hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * دریافت پیام فلش از سشن
 */
function getFlash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * تنظیم پیام فلش
 */
function setFlash($type, $message)
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * پاسخ JSON برای API
 */
function jsonResponse($data, $statusCode = 200)
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * خواندن ورودی JSON از درخواست
 */
function getJsonInput()
{
    $input = file_get_contents('php://input');
    return json_decode($input, true) ?? [];
}

/**
 * تبدیل تاریخ میلادی به شمسی (ساده)
 */
function toJalaliDate($date)
{
    if (empty($date)) return '';
    $timestamp = strtotime($date);
    if (!$timestamp) return $date;

    $gregorian = date('Y-m-d', $timestamp);
    list($gy, $gm, $gd) = explode('-', $gregorian);

    // الگوریتم ساده تبدیل به شمسی
    $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
    $days = 355666 + (365 * $gy) + floor(($gy2 + 3) / 4) -
        floor(($gy2 + 99) / 100) + floor(($gy2 + 399) / 400) +
        $gd + $g_d_m[$gm - 1];
    $jy = -1595 + (33 * floor($days / 12053));
    $days %= 12053;
    $jy += 4 * floor($days / 1461);
    $days %= 1461;
    if ($days > 365) {
        $jy += floor(($days - 1) / 365);
        $days = ($days - 1) % 365;
    }
    $jm = ($days < 186) ? 1 + floor($days / 31) : 7 + floor(($days - 186) / 30);
    $jd = 1 + (($days < 186) ? ($days % 31) : (($days - 186) % 30));

    return $jy . '/' . str_pad($jm, 2, '0', STR_PAD_LEFT) . '/' . str_pad($jd, 2, '0', STR_PAD_LEFT);
}
