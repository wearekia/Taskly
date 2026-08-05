<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Database.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];
$action = $_GET['action'] ?? 'list';

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true) ?? $_POST;

try {
    $db = Database::getConnection();

    switch ($action) {
        case 'list':
            $listId = $_GET['list_id'] ?? null;
            $status = $_GET['status'] ?? null;

            $sql = "SELECT t.*, l.name AS list_name, l.color AS list_color 
                    FROM todos t 
                    LEFT JOIN lists l ON t.list_id = l.id 
                    WHERE t.user_id = :user_id";
            $params = ['user_id' => $userId];

            if ($listId) {
                $sql .= " AND t.list_id = :list_id";
                $params['list_id'] = $listId;
            }
            if ($status) {
                $sql .= " AND t.status = :status";
                $params['status'] = $status;
            }

            $sql .= " ORDER BY t.status ASC, t.created_at DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $todos = $stmt->fetchAll();

            echo json_encode(['success' => true, 'data' => $todos]);
            break;

        case 'stats':
            $stmt = $db->prepare("SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status != 'completed' THEN 1 ELSE 0 END) as pending
                FROM todos WHERE user_id = :user_id");
            $stmt->execute(['user_id' => $userId]);
            $stats = $stmt->fetch();

            $total = (int)($stats['total'] ?? 0);
            $completed = (int)($stats['completed'] ?? 0);
            $pending = (int)($stats['pending'] ?? 0);
            $progress = $total > 0 ? round(($completed / $total) * 100) : 0;

            echo json_encode([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'completed' => $completed,
                    'pending' => $pending,
                    'progress' => $progress
                ]
            ]);
            break;

        case 'create':
            $title = trim($input['title'] ?? '');
            if (empty($title)) {
                echo json_encode(['success' => false, 'message' => 'Task title is required.']);
                exit;
            }

            $list_id = !empty($input['list_id']) ? (int)$input['list_id'] : null;
            $due_date = !empty($input['due_date']) ? $input['due_date'] : null;
            $due_time = !empty($input['due_time']) ? $input['due_time'] : null;
            $priority = in_array($input['priority'] ?? '', ['low', 'medium', 'high']) ? $input['priority'] : 'medium';
            $description = trim($input['description'] ?? '');

            $stmt = $db->prepare("INSERT INTO todos (user_id, list_id, title, description, priority, due_date, due_time) VALUES (:user_id, :list_id, :title, :description, :priority, :due_date, :due_time)");
            $stmt->execute([
                'user_id'     => $userId,
                'list_id'     => $list_id,
                'title'       => $title,
                'description' => $description,
                'priority'    => $priority,
                'due_date'    => $due_date,
                'due_time'    => $due_time,
            ]);

            $id = $db->lastInsertId();
            echo json_encode(['success' => true, 'message' => 'Task created successfully', 'id' => $id]);
            break;

        case 'toggle':
            $id = (int)($_GET['id'] ?? $input['id'] ?? 0);
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Invalid task ID']);
                exit;
            }

            $stmt = $db->prepare("SELECT status FROM todos WHERE id = :id AND user_id = :user_id");
            $stmt->execute(['id' => $id, 'user_id' => $userId]);
            $todo = $stmt->fetch();

            if (!$todo) {
                echo json_encode(['success' => false, 'message' => 'Task not found']);
                exit;
            }

            $newStatus = ($todo['status'] === 'completed') ? 'pending' : 'completed';
            $completedAt = ($newStatus === 'completed') ? date('Y-m-d H:i:s') : null;

            $stmt = $db->prepare("UPDATE todos SET status = :status, completed_at = :completed_at WHERE id = :id AND user_id = :user_id");
            $stmt->execute(['status' => $newStatus, 'completed_at' => $completedAt, 'id' => $id, 'user_id' => $userId]);

            echo json_encode(['success' => true, 'status' => $newStatus]);
            break;

        case 'delete':
            $id = (int)($_GET['id'] ?? $input['id'] ?? 0);
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Invalid task ID']);
                exit;
            }

            $stmt = $db->prepare("DELETE FROM todos WHERE id = :id AND user_id = :user_id");
            $stmt->execute(['id' => $id, 'user_id' => $userId]);

            echo json_encode(['success' => true, 'message' => 'Task deleted']);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
