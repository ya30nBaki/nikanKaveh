<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/assets/Admin/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['logged_in' => false]);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT u.name, u.email, u.role_id, r.name AS role_name
                        FROM users u
                        LEFT JOIN roles r ON r.id = u.role_id
                        WHERE u.id = :id
                        LIMIT 1");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(['logged_in' => false]);
    exit;
}

$roleName = trim((string) ($user['role_name'] ?? ''));
$isAdmin = ((int) ($user['role_id'] ?? 0) === 1);
if ($roleName !== '') {
    $lower = function_exists('mb_strtolower') ? mb_strtolower($roleName, 'UTF-8') : strtolower($roleName);
    if (strpos($roleName, 'مدیر') !== false || strpos($lower, 'admin') !== false) {
        $isAdmin = true;
    }
}

echo json_encode([
    'logged_in' => true,
    'name'      => $user['name'] ?? ($_SESSION['user_name'] ?? ''),
    'email'     => $user['email'] ?? ($_SESSION['user_email'] ?? ''),
    'role_name' => $roleName,
    'is_admin'  => $isAdmin,
    'panel_url' => $isAdmin ? 'assets/Admin/panel.php' : 'student/panel.php',
], JSON_UNESCAPED_UNICODE);