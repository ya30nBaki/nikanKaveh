<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>پنل دانش‌آموز | نیکان کاوه</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .student-box {
            max-width: 700px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .student-box h1 { color: #4a2c2f; margin-bottom: 20px; }
        .student-box p { line-height: 2; color: #475569; }
        .back { display: inline-block; margin-top: 20px; color: #0284c7; }
    </style>
</head>
<body>
    <div class="page">
        <div id="header"></div>

        <div class="student-box">
            <h1>پنل دانش‌آموز</h1>
            <p>خوش آمدید، <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'کاربر') ?></strong>!</p>
            <p>ایمیل: <?= htmlspecialchars($_SESSION['user_email'] ?? '-') ?></p>
            <a href="../index.html" class="back">← بازگشت به سایت</a>
        </div>

        <div id="footer"></div>
    </div>
    <script src="../assets/js/header-footer.js"></script>
</body>
</html>