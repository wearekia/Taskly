# Todo App - اپلیکیشن مدیریت کارها

یک وب اپلیکیشن Todo ساده با **PHP خالص** و **MySQL** که شامل احراز هویت کاربران و مدیریت کامل تسک‌ها (CRUD) است.

## 📁 ساختار پروژه

```
todo-app/
├── config.php                # تنظیمات اصلی (DB, app, security)
├── classes/
│   ├── Database.php          # کلاس اتصال به دیتابیس (Singleton)
│   ├── User.php              # مدیریت کاربران
│   ├── Auth.php              # مدیریت سشن و احراز هویت
│   └── Todo.php              # عملیات CRUD تسک‌ها
├── includes/
│   ├── functions.php         # توابع کمکی
│   ├── header.php            # هدر مشترک
│   └── footer.php            # فوتر مشترک
├── public/                   # صفحات قابل دسترس از مرورگر
│   ├── index.php             # صفحه اصلی
│   ├── login.php             # ورود
│   ├── register.php          # ثبت‌نام
│   ├── dashboard.php         # داشبورد
│   └── logout.php            # خروج
├── api/                      # API endpoints
│   └── todos.php             # API مدیریت تسک‌ها
├── sql/
│   └── schema.sql            # ساختار دیتابیس
└── assets/
    ├── css/
    │   └── style.css
    └── js/
        └── app.js
```

## 🛠️ نصب و راه‌اندازی

### 1️⃣ پیش‌نیازها

- PHP >= 7.4
- MySQL >= 5.7
- Apache/Nginx با mod_rewrite (اختیاری)

### 2️⃣ مراحل نصب

**الف) کپی پروژه در مسیر وب سرور:**

```bash
# مثلاً در XAMPP
C:\xampp\htdocs\todo-app
```

**ب) ایجاد دیتابیس:**

```bash
mysql -u root -p < sql/schema.sql
```

**ج) تنظیم اطلاعات دیتابیس** در فایل `config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'todo_app');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_URL', 'http://localhost/todo-app');
```

**د) اجرای پروژه:** مرورگر را باز کنید و بروید به:

```
http://localhost/todo-app/public/
```

## 🔌 API Endpoints

تمام endpointها نیاز به لاگین دارند. پاسخ‌ها JSON هستند.

| Method | URL                                 | توضیح           |
| ------ | ----------------------------------- | --------------- |
| GET    | `/api/todos.php?action=list`        | لیست تسک‌ها     |
| GET    | `/api/todos.php?action=stats`       | آمار تسک‌ها     |
| POST   | `/api/todos.php?action=create`      | ایجاد تسک جدید  |
| PUT    | `/api/todos.php?action=update&id=N` | ویرایش تسک      |
| PUT    | `/api/todos.php?action=toggle&id=N` | تغییر وضعیت تسک |
| DELETE | `/api/todos.php?action=delete&id=N` | حذف تسک         |

### نمونه درخواست ایجاد تسک:

```json
POST /api/todos.php?action=create
{
  "title": "خرید نان",
  "description": "از نانوایی سر کوچه",
  "priority": "high",
  "due_date": "2025-01-15"
}
```

## 🔐 امنیت

- ✅ هش کردن رمز عبور با `password_hash` (bcrypt)
- ✅ محافظت در برابر CSRF
- ✅ محافظت در برابر SQL Injection (PDO Prepared Statements)
- ✅ مدیریت سشن با بازسازی ID پس از ورود
- ✅ پاکسازی خروجی با `htmlspecialchars`
- ✅ پایان عمر سشن (Session Lifetime)

## 📝 وضعیت توسعه

- [x] ساختار پروژه
- [x] پیکربندی و کلاس‌های بک‌اند
- [x] صفحات احراز هویت (ورود/ثبت‌نام/خروج)
- [x] صفحه داشبورد
- [x] API کامل Todo
- [x] ساختار SQL
- [ ] استایل‌دهی UI (CSS)
- [ ] تعاملات جاوااسکریپت

## 🚀 مرحله بعد

طراحی UI و استایل‌دهی صفحات
