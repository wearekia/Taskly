<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$auth = new Auth();
$auth->logout();
setFlash('success', 'با موفقیت خارج شدید.');
redirect(APP_URL . '/public/login.php');
