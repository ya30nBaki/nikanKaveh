<?php
session_start();
require_once 'assets/Admin/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $conn->prepare("SELECT u.role_id, r.name AS role_name
                        FROM users u
                        LEFT JOIN roles r ON r.id = u.role_id
                        WHERE u.id = :id
                        LIMIT 1");
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$roleName = trim((string) ($user['role_name'] ?? ''));
$isAdmin = ((int) ($user['role_id'] ?? 0) === 1);
if ($roleName !== '') {
    $lower = function_exists('mb_strtolower') ? mb_strtolower($roleName, 'UTF-8') : strtolower($roleName);
    if (strpos($roleName, 'مدیر') !== false || strpos($lower, 'admin') !== false) {
        $isAdmin = true;
    }
}

if ($isAdmin) {
    header('Location: assets/Admin/panel.php');
} else {
    header('Location: student/panel.php');
}
exit;
