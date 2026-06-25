<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$auth = requireLogin();
$user = $auth->getCurrentUser();
$todoModel = new Todo();

// فیلترها
$status = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

// بارگذاری تسک‌ها
$todos = $todoModel->getAllByUser($auth->getUserId(), $status === 'all' ? null : $status, $search);
$counts = $todoModel->countByStatus($auth->getUserId());

// پردازش فرم افزودن تسک
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title = sanitize($_POST['title'] ?? '');
    if (!empty($title)) {
        $todoModel->create(
            $auth->getUserId(),
            $title,
            sanitize($_POST['description'] ?? ''),
            sanitize($_POST['priority'] ?? 'medium'),
            !empty($_POST['due_date']) ? $_POST['due_date'] : null
        );
        setFlash('success', 'تسک جدید اضافه شد.');
        redirect(APP_URL . '/public/dashboard.php');
    }
}
?>
<?php $pageTitle = 'داشبورد'; ?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="dashboard">
    <div class="dashboard-header">
        <h1>سلام، <?= sanitize($user['username']) ?> 👋</h1>
        <p>ایمیل: <?= sanitize($user['email']) ?></p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <span class="stat-number"><?= (int)$counts['total_count'] ?></span>
            <span class="stat-label">کل تسک‌ها</span>
        </div>
        <div class="stat-card stat-pending">
            <span class="stat-number"><?= (int)$counts['pending_count'] ?></span>
            <span class="stat-label">در انتظار</span>
        </div>
        <div class="stat-card stat-completed">
            <span class="stat-number"><?= (int)$counts['completed_count'] ?></span>
            <span class="stat-label">انجام شده</span>
        </div>
    </div>

    <div class="todo-form-card">
        <h2>افزودن تسک جدید</h2>
        <form method="POST" action="" class="todo-form" id="add-todo-form">
            <input type="hidden" name="action" value="add">
            <div class="form-row">
                <div class="form-group flex-grow">
                    <label for="title">عنوان</label>
                    <input type="text" id="title" name="title" required placeholder="چه کاری باید انجام شود؟">
                </div>
                <div class="form-group">
                    <label for="priority">اولویت</label>
                    <select id="priority" name="priority">
                        <option value="low">کم</option>
                        <option value="medium" selected>متوسط</option>
                        <option value="high">زیاد</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="due_date">سررسید</label>
                    <input type="date" id="due_date" name="due_date">
                </div>
            </div>
            <div class="form-group">
                <label for="description">توضیحات (اختیاری)</label>
                <textarea id="description" name="description" rows="2" placeholder="جزئیات بیشتر..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary">➕ افزودن تسک</button>
        </form>
    </div>

    <div class="todo-list-card">
        <div class="todo-list-header">
            <h2>لیست تسک‌ها</h2>
            <form method="GET" class="filter-form">
                <input type="text" name="search" value="<?= sanitize($search) ?>" placeholder="جستجو..." class="search-input">
                <select name="status" onchange="this.form.submit()">
                    <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>همه</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>در انتظار</option>
                    <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>انجام شده</option>
                </select>
                <button type="submit" class="btn btn-sm">جستجو</button>
            </form>
        </div>

        <ul class="todo-list" id="todo-list">
            <?php if (empty($todos)): ?>
                <li class="empty-state">
                    <p>📝 هیچ تسکی یافت نشد. اولین تسک خود را اضافه کنید!</p>
                </li>
            <?php else: ?>
                <?php foreach ($todos as $todo): ?>
                    <li class="todo-item <?= $todo['status'] === 'completed' ? 'completed' : '' ?>" data-id="<?= $todo['id'] ?>">
                        <div class="todo-content">
                            <input type="checkbox" class="todo-toggle" <?= $todo['status'] === 'completed' ? 'checked' : '' ?>>
                            <div class="todo-info">
                                <h3 class="todo-title"><?= sanitize($todo['title']) ?></h3>
                                <?php if (!empty($todo['description'])): ?>
                                    <p class="todo-description"><?= sanitize($todo['description']) ?></p>
                                <?php endif; ?>
                                <div class="todo-meta">
                                    <span class="badge badge-priority-<?= sanitize($todo['priority']) ?>">
                                        <?php
                                        echo $todo['priority'] === 'high' ? 'زیاد' : ($todo['priority'] === 'low' ? 'کم' : 'متوسط');
                                        ?>
                                    </span>
                                    <?php if (!empty($todo['due_date'])): ?>
                                        <span class="todo-date">📅 <?= sanitize($todo['due_date']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="todo-actions">
                            <button class="btn-icon btn-edit" title="ویرایش">✏️</button>
                            <button class="btn-icon btn-delete" title="حذف">🗑️</button>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>