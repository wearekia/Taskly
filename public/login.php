<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$auth = requireGuest();

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token  = $_POST[CSRF_TOKEN_NAME] ?? '';
    $email  = sanitize($_POST['email'] ?? '');
    $pass   = $_POST['password'] ?? '';

    if (!verifyCsrfToken($token)) {
        $errors[] = 'توکن امنیتی نامعتبر است.';
    }
    if (empty($email) || empty($pass)) {
        $errors[] = 'ایمیل و رمز عبور الزامی هستند.';
    }

    if (empty($errors)) {
        if ($auth->attemptLogin($email, $pass)) {
            setFlash('success', 'خوش آمدید!');
            redirect(APP_URL . '/public/dashboard.php');
        } else {
            $errors[] = 'ایمیل یا رمز عبور اشتباه است.';
        }
    }
}
?>
<?php $pageTitle = 'ورود'; ?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="auth-card">
    <h1>ورود به حساب</h1>
    <p class="auth-subtitle">برای ادامه وارد حساب خود شوید</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= sanitize($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="auth-form" novalidate>
        <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= csrfToken() ?>">

        <div class="form-group">
            <label for="email">ایمیل</label>
            <input type="email" id="email" name="email" value="<?= sanitize($email) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">رمز عبور</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">ورود</button>
    </form>

    <p class="auth-footer">
        حساب ندارید؟ <a href="<?= APP_URL ?>/public/register.php">ثبت‌نام کنید</a>
    </p>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>