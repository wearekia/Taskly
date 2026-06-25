<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$auth = requireGuest();
?>
<?php $pageTitle = 'خانه'; ?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="hero">
    <h1>به اپلیکیشن <?= APP_NAME ?> خوش آمدید</h1>
    <p>مدیریت کارهای روزانه خود را به سادگی انجام دهید.</p>
    <div class="hero-actions">
        <a href="<?= APP_URL ?>/public/register.php" class="btn btn-primary">ثبت‌نام</a>
        <a href="<?= APP_URL ?>/public/login.php" class="btn btn-secondary">ورود</a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>