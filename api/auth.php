<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Database.php';

$action = $_GET['action'] ?? '';

// Read raw JSON input if available
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true) ?? $_POST;

try {
    $db = Database::getConnection();

    switch ($action) {
        case 'login':
            $email = trim($input['email'] ?? '');
            $password = $input['password'] ?? '';

            if (empty($email) || empty($password)) {
                echo json_encode(['success' => false, 'message' => 'Please fill in both email and password.']);
                exit;
            }

            $stmt = $db->prepare("SELECT * FROM users WHERE email = :email OR username = :username LIMIT 1");
            $stmt->execute(['email' => $email, 'username' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                unset($user['password']); // don't send password hash back
                $_SESSION['user'] = $user;

                echo json_encode([
                    'success' => true,
                    'message' => 'Login successful',
                    'user' => $user,
                    'redirect' => 'dashboard.php'
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid email/username or password.']);
            }
            break;

        case 'register':
            $name = trim($input['name'] ?? $input['username'] ?? '');
            $email = trim($input['email'] ?? '');
            $password = $input['password'] ?? '';
            $password_confirm = $input['password_confirm'] ?? '';

            if (empty($email) || empty($password)) {
                echo json_encode(['success' => false, 'message' => 'Email and password are required.']);
                exit;
            }

            if (strlen($password) < 6) {
                echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
                exit;
            }

            if (!empty($password_confirm) && $password !== $password_confirm) {
                echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
                exit;
            }

            // Create a unique username from name or email
            $username = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', str_replace(' ', '_', $name)));
            if (empty($username)) {
                $username = explode('@', $email)[0];
            }

            // Check if email already exists
            $stmt = $db->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'An account with this email already exists.']);
                exit;
            }

            // Check if username exists, if so append random digits
            $stmt = $db->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
            $stmt->execute(['username' => $username]);
            if ($stmt->fetch()) {
                $username .= '_' . rand(100, 999);
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $full_name = !empty($name) ? $name : $username;

            $stmt = $db->prepare("INSERT INTO users (username, email, password, full_name) VALUES (:username, :email, :password, :full_name)");
            $stmt->execute([
                'username'  => $username,
                'email'     => $email,
                'password'  => $hashed_password,
                'full_name' => $full_name
            ]);

            $userId = $db->lastInsertId();

            // Insert default categories for new user
            $defaultLists = [
                ['Work', 'work', 'var(--cat-work)', 'briefcase', 1],
                ['Study', 'study', 'var(--cat-study)', 'book', 2],
                ['Personal', 'personal', 'var(--cat-personal)', 'user', 3],
                ['Shopping', 'shopping', 'var(--cat-shopping)', 'shopping-cart', 4],
                ['Ideas', 'ideas', 'var(--cat-ideas)', 'lightbulb', 5]
            ];
            $listStmt = $db->prepare("INSERT INTO lists (user_id, name, slug, color, icon, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($defaultLists as $l) {
                $listStmt->execute([$userId, $l[0], $l[1], $l[2], $l[3], $l[4]]);
            }

            // Fetch newly created user
            $stmt = $db->prepare("SELECT id, username, email, full_name, avatar, theme FROM users WHERE id = :id");
            $stmt->execute(['id' => $userId]);
            $newUser = $stmt->fetch();

            $_SESSION['user_id'] = $newUser['id'];
            $_SESSION['user'] = $newUser;

            echo json_encode([
                'success' => true,
                'message' => 'Registration successful',
                'user'    => $newUser,
                'redirect' => 'dashboard.php'
            ]);
            break;

        case 'logout':
            unset($_SESSION['user_id']);
            unset($_SESSION['user']);
            session_destroy();
            echo json_encode(['success' => true, 'message' => 'Logged out successfully', 'redirect' => 'auth.php']);
            break;

        case 'me':
            if (isset($_SESSION['user_id'])) {
                $stmt = $db->prepare("SELECT id, username, email, full_name, avatar, theme FROM users WHERE id = :id");
                $stmt->execute(['id' => $_SESSION['user_id']]);
                $user = $stmt->fetch();
                if ($user) {
                    echo json_encode(['success' => true, 'user' => $user]);
                    exit;
                }
            }
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
