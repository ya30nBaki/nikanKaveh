<?php
session_start();
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$stmt = $conn->prepare(
    "SELECT u.id, u.name, u.role_id, r.name AS role_name
     FROM users u
     LEFT JOIN roles r ON r.id = u.role_id
     WHERE u.id = :id
     LIMIT 1"
);
$stmt->execute([':id' => $userId]);
$currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$currentUser) {
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    header('Location: ../../login.php');
    exit;
}

$_SESSION['user_name'] = $currentUser['name'] ?? ($_SESSION['user_name'] ?? '');
$_SESSION['role_id'] = $currentUser['role_id'] ?? null;
$_SESSION['role_name'] = $currentUser['role_name'] ?? null;

$isAdmin = ((int) ($currentUser['role_id'] ?? 0) === 1);
$roleName = trim((string) ($currentUser['role_name'] ?? ''));
if ($roleName !== '') {
    $roleNameLower = function_exists('mb_strtolower') ? mb_strtolower($roleName, 'UTF-8') : strtolower($roleName);
    if (strpos($roleName, 'مدیر') !== false || strpos($roleNameLower, 'admin') !== false) {
        $isAdmin = true;
    }
}

if (!$isAdmin) {
    http_response_code(403);
    header('Location: ../../profile.php');
    exit;
}
