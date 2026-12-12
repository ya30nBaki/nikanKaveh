<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: roles.php?err=notfound');
    exit;
}

// چک وجود نقش
$stmt = $conn->prepare("SELECT id FROM roles WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
if (!$stmt->fetch()) {
    header('Location: roles.php?err=notfound');
    exit;
}

// چک اینکه کاربری به این نقش وابسته نباشه
$stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE role_id = :id");
$stmt->execute([':id' => $id]);
$userCount = $stmt->fetchColumn();

if ($userCount > 0) {
    header('Location: roles.php?err=inuse');
    exit;
}

// حذف
try {
    $stmt = $conn->prepare("DELETE FROM roles WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: roles.php?msg=deleted');
    exit;
} catch (PDOException $e) {
    header('Location: roles.php?err=db');
    exit;
}