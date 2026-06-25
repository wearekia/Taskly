<?php

/**
 * Todo Class
 * مدیریت عملیات CRUD روی تسک‌ها
 */

require_once __DIR__ . '/Database.php';

class Todo
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * ایجاد تسک جدید
     */
    public function create($userId, $title, $description = '', $priority = 'medium', $dueDate = null)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO todos (user_id, title, description, priority, due_date, status, created_at)
             VALUES (?, ?, ?, ?, ?, "pending", NOW())'
        );

        return $stmt->execute([$userId, $title, $description, $priority, $dueDate]);
    }

    /**
     * دریافت همه تسک‌های یک کاربر
     */
    public function getAllByUser($userId, $status = null, $search = '')
    {
        $sql = 'SELECT * FROM todos WHERE user_id = ?';
        $params = [$userId];

        if ($status && in_array($status, ['pending', 'completed'])) {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }

        if ($search !== '') {
            $sql .= ' AND (title LIKE ? OR description LIKE ?)';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * دریافت یک تسک با شناسه
     */
    public function getById($id, $userId)
    {
        $stmt = $this->db->prepare('SELECT * FROM todos WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch();
    }

    /**
     * به‌روزرسانی تسک
     */
    public function update($id, $userId, $data)
    {
        $fields = [];
        $params = [];

        $allowed = ['title', 'description', 'priority', 'due_date', 'status'];
        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $params[] = $userId;

        $sql = 'UPDATE todos SET ' . implode(', ', $fields) . ' WHERE id = ? AND user_id = ?';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * تغییر وضعیت تسک (انجام شد / نشد)
     */
    public function toggleStatus($id, $userId)
    {
        $stmt = $this->db->prepare(
            'UPDATE todos SET status = IF(status = "pending", "completed", "pending")
             WHERE id = ? AND user_id = ?'
        );
        return $stmt->execute([$id, $userId]);
    }

    /**
     * حذف تسک
     */
    public function delete($id, $userId)
    {
        $stmt = $this->db->prepare('DELETE FROM todos WHERE id = ? AND user_id = ?');
        return $stmt->execute([$id, $userId]);
    }

    /**
     * شمارش تسک‌ها بر اساس وضعیت
     */
    public function countByStatus($userId)
    {
        $stmt = $this->db->prepare(
            'SELECT
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) AS pending_count,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) AS completed_count,
                COUNT(*) AS total_count
             FROM todos WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
}
