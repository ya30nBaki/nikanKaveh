<?php
session_start();
require_once 'assets/Admin/config.php';

$error = '';
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $email_val = $email;

    if ($email === '' || $password === '') {
        $error = 'ایمیل و رمز عبور را وارد کنید.';
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password, status FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'active') {
                session_regenerate_id(true);
                $_SESSION['user_id']    = $user['id'];
                $_SESSION['user_name']  = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                header('Location: index.html');
                exit;
            } else {
                $error = 'حساب کاربری شما فعال نیست. با پشتیبانی تماس بگیرید.';
            }
        } else {
            $error = 'ایمیل یا رمز عبور اشتباه است.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ورود به سامانه | هنرستان نیکان کاوه بناب</title>
  <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
  <div class="page">
    <div id="header"></div>

    <div class="login">
      <div class="login-form">
        <img src="./assets/img/logo.svg" class="login-logo" alt="لوگو">
        <h1>هنرستان نیکان کاوه <br><span>بناب</span></h1>

        <div class="login-title">
          <span></span>
          ورود به سامانه
          <span></span>
        </div>

        <?php if ($error): ?>
          <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:12px; margin-bottom:15px; font-size:14px; text-align:center;">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <form action="login.php" method="post">
          <div class="input">
            <img src="./assets/img/icons/mail.svg" alt="">
            <input type="email" name="email" placeholder="ایمیل خود را وارد کنید" value="<?= htmlspecialchars($email_val) ?>" required>
          </div>

          <div class="input">
            <img src="./assets/img/icons/lock.svg" alt="">
            <input type="password" name="password" placeholder="رمز عبور" required>
          </div>

          <label class="remember">
            <input type="checkbox" name="remember"> مرا به خاطر بسپار
          </label>

          <button type="submit" class="login-btn">
            <img src="./assets/img/icons/white/login.svg" class="icon" alt=""> ورود
          </button>
        </form>

        <p class="login-note">
          <img src="./assets/img/icons/shield.svg" class="icon" alt="">
          فقط دانش‌آموزان و معلمان مجاز می‌توانند وارد سامانه شوند.
        </p>

        <p class="login-link">حساب کاربری ندارید؟ <a href="signup.php">ثبت‌نام کنید</a></p>
      </div>

      <div class="login-pic">
        <p>آموزش، توانمندی، آینده‌ای روشن</p>
      </div>

      <div class="login-footer">
        <p><img src="./assets/img/icons/white/school.svg" class="icon" alt=""> هنرستان نیکان کاوه بناب - سال تحصیلی ۱۴۰۵-۱۴۰۴</p>
        <a href="soon.html"><img src="./assets/img/icons/white/poshtibani.svg" class="icon" alt=""> پشتیبانی سامانه</a>
      </div>
    </div>

    <div id="footer"></div>
  </div>

  <script src="./assets/js/header-footer.js"></script>
</body>
</html>