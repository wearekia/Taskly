<?php

/**
 * Auth API - Login / Register / Logout / Me (JSON endpoints)
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$auth     = new Auth();
$method   = $_SERVER['REQUEST_METHOD'];
$action   = $_GET['action'] ?? '';
$input    = getJsonInput();

try {
    switch ($method . ':' . $action) {
        /* ---------- POST /api/auth.php?action=login ---------- */
        case 'POST:login': {
                $email    = trim($input['email'] ?? '');
                $password = $input['password'] ?? '';

                if (empty($email) || empty($password)) {
                    jsonResponse(['success' => false, 'message' => 'ایمیل و رمز عبور الزامی هستند.'], 400);
                }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    jsonResponse(['success' => false, 'message' => 'ایمیل نامعتبر است.'], 400);
                }

                if ($auth->attemptLogin($email, $password)) {
                    $user = $auth->getCurrentUser();
                    jsonResponse([
                        'success' => true,
                        'message' => 'خوش آمدید!',
                        'data'    => [
                            'id'       => $user['id'],
                            'username' => $user['username'],
                            'email'    => $user['email'],
                        ],
                    ]);
                }
                jsonResponse(['success' => false, 'message' => 'ایمیل یا رمز عبور اشتباه است.'], 401);
            }

            /* ---------- POST /api/auth.php?action=register ---------- */
        case 'POST:register': {
                $username = trim($input['username'] ?? '');
                $email    = trim($input['email'] ?? '');
                $password = $input['password'] ?? '';
                $confirm  = $input['password_confirm'] ?? '';

                if (empty($username) || empty($email) || empty($password)) {
                    jsonResponse(['success' => false, 'message' => 'همه فیلدها الزامی هستند.'], 400);
                }
                if (strlen($username) < 3) {
                    jsonResponse(['success' => false, 'message' => 'نام کاربری باید حداقل ۳ کاراکتر باشد.'], 400);
                }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    jsonResponse(['success' => false, 'message' => 'ایمیل نامعتبر است.'], 400);
                }
                if (strlen($password) < PASSWORD_MIN_LENGTH) {
                    jsonResponse(['success' => false, 'message' => 'رمز عبور باید حداقل ' . PASSWORD_MIN_LENGTH . ' کاراکتر باشد.'], 400);
                }
                if ($password !== $confirm) {
                    jsonResponse(['success' => false, 'message' => 'تکرار رمز عبور مطابقت ندارد.'], 400);
                }

                $result = $auth->register($username, $email, $password);
                if ($result['success']) {
                    $user = $auth->getCurrentUser();
                    jsonResponse([
                        'success' => true,
                        'message' => 'ثبت‌نام با موفقیت انجام شد.',
                        'data'    => [
                            'id'       => $user['id'],
                            'username' => $user['username'],
                            'email'    => $user['email'],
                        ],
                    ], 201);
                }
                jsonResponse(['success' => false, 'message' => $result['message'] ?? 'خطا در ثبت‌نام.'], 400);
            }

            /* ---------- POST /api/auth.php?action=logout ---------- */
        case 'POST:logout': {
                $auth->logout();
                jsonResponse(['success' => true, 'message' => 'خروج موفقیت‌آمیز بود.']);
            }

            /* ---------- GET /api/auth.php?action=me ---------- */
        case 'GET:me': {
                if (!$auth->isLoggedIn()) {
                    jsonResponse(['success' => false, 'message' => 'لاگین نیستید.'], 401);
                }
                $user = $auth->getCurrentUser();
                jsonResponse([
                    'success' => true,
                    'data'    => [
                        'id'       => $user['id'],
                        'username' => $user['username'],
                        'email'    => $user['email'],
                    ],
                ]);
            }

        default:
            jsonResponse(['success' => false, 'message' => 'اکشن نامعتبر.'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'خطای سرور: ' . $e->getMessage()], 500);
}
