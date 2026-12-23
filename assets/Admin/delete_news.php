<?php
require_once 'auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: news.php?err=notfound'); exit; }

$stmt = $conn->prepare("SELECT id FROM news WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
if (!$stmt->fetch()) { header('Location: news.php?err=notfound'); exit; }

try {
    $stmt = $conn->prepare("DELETE FROM news WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: news.php?msg=deleted');
    exit;
} catch (PDOException $e) {
    header('Location: news.php?err=db');
    exit;
}