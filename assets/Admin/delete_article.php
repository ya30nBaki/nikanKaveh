<?php
require_once 'auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: articles.php?err=notfound'); exit; }

$stmt = $conn->prepare("SELECT id FROM articles WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
if (!$stmt->fetch()) { header('Location: articles.php?err=notfound'); exit; }

try {
    $stmt = $conn->prepare("DELETE FROM articles WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: articles.php?msg=deleted');
    exit;
} catch (PDOException $e) {
    header('Location: articles.php?err=db');
    exit;
}