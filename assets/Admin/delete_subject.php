<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: subjects.php?err=notfound'); exit; }

$stmt = $conn->prepare("SELECT id FROM subjects WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
if (!$stmt->fetch()) { header('Location: subjects.php?err=notfound'); exit; }

try {
    $stmt = $conn->prepare("DELETE FROM subjects WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: subjects.php?msg=deleted');
    exit;
} catch (PDOException $e) {
    header('Location: subjects.php?err=db');
    exit;
}