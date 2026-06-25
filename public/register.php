<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$auth = requireGuest();

$errors = [];
$username = '';
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token    = $_POST[CSRF_TOKEN_NAME] ?? '';
    $username = sanitize($_POST['username'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['password_confirm'] ?? '';

    if (!verifyCsrfToken($token)) {
        $errors[] = 'توکن امنیتی نامعتبر است.';
    }
    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = 'همه فیلدها الزامی هستند.';
    }
    if (strlen($username) < 3) {
        $errors[] = 'نام کاربری باید حداقل ۳ کاراکتر باشد.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'ایمیل نامعتبر است.';
    }
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        $errors[] = 'رمز عبور باید حداقل ' . PASSWORD_MIN_LENGTH . ' کاراکتر باشد.';
    }
    if ($password !== $confirm) {
        $errors[] = 'تکرار رمز عبور مطابقت ندارد.';
    }

    if (empty($errors)) {
        $result = $auth->register($username, $email, $password);
        if ($result['success']) {
            setFlash('success', 'ثبت‌نام با موفقیت انجام شد.');
            redirect(APP_URL . '/public/dashboard.php');
        } else {
            $errors[] = $result['message'];
        }
    }
}
?>
<?php $pageTitle = 'ثبت‌نام'; ?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="auth-card">
    <h1>ایجاد حساب جدید</h1>
    <p class="auth-subtitle">برای شروع ثبت‌نام کنید</p>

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
            <label for="username">نام کاربری</label>
            <input type="text" id="username" name="username" value="<?= sanitize($username) ?>" required minlength="3">
        </div>

        <div class="form-group">
            <label for="email">ایمیل</label>
            <input type="email" id="email" name="email" value="<?= sanitize($email) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">رمز عبور</label>
            <input type="password" id="password" name="password" required minlength="<?= PASSWORD_MIN_LENGTH ?>">
        </div>

        <div class="form-group">
            <label for="password_confirm">تکرار رمز عبور</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">ثبت‌نام</button>
    </form>

    <p class="auth-footer">
        حساب دارید؟ <a href="<?= APP_URL ?>/public/login.php">وارد شوید</a>
    </p>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>