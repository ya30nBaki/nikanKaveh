<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: users.php?err=notfound'); exit; }
if ($id == $_SESSION['user_id']) { header('Location: users.php?err=self'); exit; }

$stmt = $conn->prepare("SELECT id FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
if (!$stmt->fetch()) { header('Location: users.php?err=notfound'); exit; }

try {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: users.php?msg=deleted'); exit;
} catch (PDOException $e) {
    header('Location: users.php?err=db'); exit;
}