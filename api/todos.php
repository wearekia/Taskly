<?php

/**
 * Todo API - CRUD Endpoints
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$auth = new Auth();

if (!$auth->isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'لطفاً وارد حساب خود شوید.'], 401);
}

$todoModel  = new Todo();
$userId     = $auth->getUserId();
$method     = $_SERVER['REQUEST_METHOD'];
$action     = $_GET['action'] ?? '';

// Honor X-HTTP-Method-Override header or _method in body for clients that cannot send PUT/DELETE
$overrideHeader = $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? '';
$overrideBody   = is_array($input) ? ($input['_method'] ?? '') : '';
if ($method === 'POST' && in_array(strtoupper($overrideHeader), ['PUT', 'DELETE'], true)) {
    $method = strtoupper($overrideHeader);
} elseif ($method === 'POST' && in_array(strtoupper($overrideBody), ['PUT', 'DELETE'], true)) {
    $method = strtoupper($overrideBody);
}
$id         = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$input      = getJsonInput();

try {
    switch ($method . ':' . $action) {

        // GET /api/todos.php?action=list
        case 'GET:list':
            $status = $_GET['status'] ?? null;
            $search = $_GET['search'] ?? '';
            $todos  = $todoModel->getAllByUser($userId, $status, $search);
            jsonResponse(['success' => true, 'data' => $todos]);
            break;

        // GET /api/todos.php?action=stats
        case 'GET:stats':
            $counts = $todoModel->countByStatus($userId);
            jsonResponse(['success' => true, 'data' => $counts]);
            break;

        // POST /api/todos.php?action=create
        case 'POST:create':
            $title = sanitize($input['title'] ?? '');
            if (empty($title)) {
                jsonResponse(['success' => false, 'message' => 'عنوان تسک الزامی است.'], 400);
            }
            $ok = $todoModel->create(
                $userId,
                $title,
                sanitize($input['description'] ?? ''),
                sanitize($input['priority'] ?? 'medium'),
                $input['due_date'] ?? null
            );
            jsonResponse(['success' => $ok], $ok ? 201 : 500);
            break;

        // PUT /api/todos.php?action=update&id=1
        case 'PUT:update':
            if ($id <= 0) {
                jsonResponse(['success' => false, 'message' => 'شناسه نامعتبر.'], 400);
            }
            $ok = $todoModel->update($id, $userId, $input);
            jsonResponse(['success' => $ok], $ok ? 200 : 404);
            break;

        // PUT /api/todos.php?action=toggle&id=1
        case 'PUT:toggle':
            if ($id <= 0) {
                jsonResponse(['success' => false, 'message' => 'شناسه نامعتبر.'], 400);
            }
            $ok = $todoModel->toggleStatus($id, $userId);
            jsonResponse(['success' => $ok], $ok ? 200 : 404);
            break;

        // DELETE /api/todos.php?action=delete&id=1
        case 'DELETE:delete':
            if ($id <= 0) {
                jsonResponse(['success' => false, 'message' => 'شناسه نامعتبر.'], 400);
            }
            $ok = $todoModel->delete($id, $userId);
            jsonResponse(['success' => $ok], $ok ? 200 : 404);
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'اکشن نامعتبر.'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'خطای سرور: ' . $e->getMessage()], 500);
}
