<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'logged_in' => true,
        'name'      => $_SESSION['user_name'] ?? 'کاربر',
        'email'     => $_SESSION['user_email'] ?? '',
    ]);
} else {
    echo json_encode(['logged_in' => false]);
}
