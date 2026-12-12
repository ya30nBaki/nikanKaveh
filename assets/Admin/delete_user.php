<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: users.php?err=notfound'); exit; }
if ($id == $_SESSION['user_id']) { header('Location: users.php?err=self'); exit; }

// چک وجود کاربر
$stmt = $conn->prepare("SELECT id FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
if (!$stmt->fetch()) { header('Location: users.php?err=notfound'); exit; }

try {
    $conn->beginTransaction();

    // ۱. حذف رکوردهای وابسته در جدول grades (نمراتی که این معلم ثبت کرده)
    $stmt = $conn->prepare("DELETE FROM grades WHERE teacher_id IN (SELECT id FROM teachers WHERE user_id = :id)");
    $stmt->execute([':id' => $id]);

    // ۲. حذف تخصیص‌های معلم (teacher_assignments)
    $stmt = $conn->prepare("DELETE FROM teacher_assignments WHERE teacher_id IN (SELECT id FROM teachers WHERE user_id = :id)");
    $stmt->execute([':id' => $id]);

    // ۳. حذف رکورد معلم
    $stmt = $conn->prepare("DELETE FROM teachers WHERE user_id = :id");
    $stmt->execute([':id' => $id]);

    // ۴. حذف رکورد دانش‌آموز (اگه وجود داشته باشه)
    $stmt = $conn->prepare("DELETE FROM students WHERE user_id = :id");
    $stmt->execute([':id' => $id]);

    // ۵. حذف کاربر اصلی
    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $conn->commit();
    header('Location: users.php?msg=deleted');
    exit;
} catch (PDOException $e) {
    $conn->rollBack();
    // برای دیدن خطای دقیق، این خط رو موقتاً فعال کن:
    // die("خطا در حذف: " . $e->getMessage());
    header('Location: users.php?err=db');
    exit;
}