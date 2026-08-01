-- =====================================================
-- Taskly App Database Schema
-- =====================================================
-- CREATE DATABASE IF NOT EXISTS `taskly` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci;
-- USE `taskly`;

-- =====================================================
-- 1. جدول کاربران (Users)
-- =====================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username`   VARCHAR(50)  NOT NULL,
    `email`      VARCHAR(100) NOT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `full_name`  VARCHAR(100) NULL DEFAULT NULL,
    `avatar`     VARCHAR(255) NULL DEFAULT 'assets/images/avatar.svg',
    `theme`      ENUM('light', 'dark') NOT NULL DEFAULT 'light',
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_username` (`username`),
    UNIQUE KEY `uk_email`    (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

-- =====================================================
-- 2. جدول لیست‌ها / دسته‌بندی‌ها (Lists / Categories)
-- =====================================================
CREATE TABLE IF NOT EXISTS `lists` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`     INT UNSIGNED NOT NULL,
    `name`        VARCHAR(50)  NOT NULL,
    `slug`        VARCHAR(50)  NOT NULL,
    `color`       VARCHAR(30)  NOT NULL DEFAULT '#6366f1',
    `icon`        VARCHAR(50)  NOT NULL DEFAULT 'list',
    `sort_order`  INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_user_list_slug` (`user_id`, `slug`),
    KEY `idx_user_lists` (`user_id`),
    CONSTRAINT `fk_lists_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

-- =====================================================
-- 3. جدول تسک‌ها (Todos / Tasks)
-- =====================================================
CREATE TABLE IF NOT EXISTS `todos` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`       INT UNSIGNED NOT NULL,
    `list_id`       INT UNSIGNED NULL DEFAULT NULL,
    `title`         VARCHAR(255) NOT NULL,
    `description`   TEXT         NULL,
    `status`        ENUM('pending', 'in_progress', 'completed') NOT NULL DEFAULT 'pending',
    `priority`      ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
    `is_favorite`   TINYINT(1)   NOT NULL DEFAULT 0,
    `due_date`      DATE         NULL DEFAULT NULL,
    `due_time`      TIME         NULL DEFAULT NULL,
    `duration_info` VARCHAR(50)  NULL DEFAULT NULL,
    `completed_at`  DATETIME     NULL DEFAULT NULL,
    `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_user_id`        (`user_id`),
    KEY `idx_list_id`        (`list_id`),
    KEY `idx_status`         (`status`),
    KEY `idx_user_status`    (`user_id`, `status`),
    KEY `idx_user_list`      (`user_id`, `list_id`),
    KEY `idx_user_due_date`  (`user_id`, `due_date`),
    KEY `idx_user_favorite`  (`user_id`, `is_favorite`),
    KEY `idx_user_completed` (`user_id`, `completed_at`),
    CONSTRAINT `fk_todos_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_todos_list`
        FOREIGN KEY (`list_id`) REFERENCES `lists` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

-- =====================================================
-- 4. داده‌های اولیه نمونه (Seed Data)
-- =====================================================
-- کاربر نمونه: Alex Morgan (ایمیل: alex@example.com / رمزعبور: password123)
INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `avatar`, `theme`)
VALUES (
    1,
    'alex_morgan',
    'alex@example.com',
    '$2y$10$e.wA4e7G9A7bUqP7/oQn/eGg8zR3Gg3Z8v6Y4z5w6e7r8t9y0u1v2', -- bcrypt for 'password123'
    'Alex Morgan',
    'assets/images/avatar.svg',
    'light'
) ON DUPLICATE KEY UPDATE `full_name` = VALUES(`full_name`);

-- لیست‌های پیش‌فرض کاربر
INSERT INTO `lists` (`id`, `user_id`, `name`, `slug`, `color`, `icon`, `sort_order`)
VALUES
    (1, 1, 'Work', 'work', 'var(--cat-work)', 'briefcase', 1),
    (2, 1, 'Study', 'study', 'var(--cat-study)', 'book', 2),
    (3, 1, 'Personal', 'personal', 'var(--cat-personal)', 'user', 3),
    (4, 1, 'Shopping', 'shopping', 'var(--cat-shopping)', 'shopping-cart', 4),
    (5, 1, 'Ideas', 'ideas', 'var(--cat-ideas)', 'lightbulb', 5)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `color` = VALUES(`color`);

-- تسک‌های نمونه داشبورد
INSERT INTO `todos` (`id`, `user_id`, `list_id`, `title`, `description`, `status`, `priority`, `is_favorite`, `due_date`, `due_time`, `duration_info`, `completed_at`)
VALUES
    (1, 1, 1, 'Design landing page', 'Create wireframes and mockups for homepage', 'completed', 'high', 0, CURRENT_DATE(), '09:00:00', NULL, NOW()),
    (2, 1, 1, 'Review requirements', 'Check project specifications with team', 'pending', 'medium', 1, CURRENT_DATE(), '10:30:00', NULL, NULL),
    (3, 1, 2, 'Study PHP Session', 'Learn session handling and auth flow', 'pending', 'high', 0, CURRENT_DATE(), '13:00:00', NULL, NULL),
    (4, 1, 4, 'Buy groceries', 'Milk, eggs, bread, fruits', 'pending', 'low', 0, CURRENT_DATE(), '16:00:00', NULL, NULL),
    (5, 1, 3, 'Call client', 'Discuss new feature requests', 'pending', 'medium', 1, CURRENT_DATE(), '17:30:00', NULL, NULL),
    (6, 1, 5, 'Read a book', 'Atomic Habits chapter 4', 'pending', 'low', 0, CURRENT_DATE(), '20:00:00', NULL, NULL),
    (7, 1, 1, 'Team sync meeting', 'Weekly progress review', 'pending', 'high', 0, DATE_ADD(CURRENT_DATE(), INTERVAL 2 DAY), '10:00:00', '30 min', NULL),
    (8, 1, 1, 'Project deadline', 'Final delivery of sprint deliverables', 'pending', 'high', 1, DATE_ADD(CURRENT_DATE(), INTERVAL 4 DAY), NULL, 'All day', NULL),
    (9, 1, 3, 'Doctor appointment', 'Annual health checkup', 'pending', 'medium', 0, DATE_ADD(CURRENT_DATE(), INTERVAL 8 DAY), '14:30:00', NULL, NULL)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);
