<?php
require_once __DIR__ . '/functions.php';
$auth = new Auth();
$flash = getFlash();
$baseUrl = APP_URL;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' : '' ?><?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?= $baseUrl ?>/public/index.php" class="logo"><?= APP_NAME ?></a>
            <ul class="nav-links">
                <?php if ($auth->isLoggedIn()): ?>
                    <li><a href="<?= $baseUrl ?>/public/dashboard.php">داشبورد</a></li>
                    <li><span class="user-name"><?= sanitize($auth->getUsername()) ?></span></li>
                    <li><a href="<?= $baseUrl ?>/public/logout.php" class="btn-logout">خروج</a></li>
                <?php else: ?>
                    <li><a href="<?= $baseUrl ?>/public/login.php">ورود</a></li>
                    <li><a href="<?= $baseUrl ?>/public/register.php">ثبت‌نام</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <?php if ($flash): ?>
                <div class="alert alert-<?= sanitize($flash['type']) ?>">
                    <?= sanitize($flash['message']) ?>
                </div>
            <?php endif; ?>