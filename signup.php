<?php
session_start();
require_once 'assets/Admin/config.php';

$message = '';
$error = '';

// گرفتن اولین مدرسه و نقش «دانش‌آموز» برای مقادیر پیش‌فرض
$school_id = $conn->query("SELECT id FROM schools LIMIT 1")->fetchColumn();
$role_id = $conn->query("SELECT id FROM roles WHERE name = 'دانش‌آموز' LIMIT 1")->fetchColumn();

if (!$school_id || !$role_id) {
    die("خطا: ابتدا در پنل مدیریت، حداقل یک مدرسه و نقش 'دانش‌آموز' ایجاد کنید.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'نام، ایمیل و رمز عبور اجباری هستند.';
    } elseif ($password !== $password_confirm) {
        $error = 'رمز عبور و تکرار آن یکسان نیستند.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $error = 'این ایمیل قبلاً ثبت شده است.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (school_id, role_id, name, email, phone, password, status) 
                    VALUES (:school_id, :role_id, :name, :email, :phone, :password, 'active')";
            $stmt = $conn->prepare($sql);
            try {
                $stmt->execute([
                    ':school_id' => $school_id,
                    ':role_id' => $role_id,
                    ':name' => $name,
                    ':email' => $email,
                    ':phone' => $phone ?: null,
                    ':password' => $hashed,
                ]);
                $message = 'ثبت‌نام با موفقیت انجام شد. حالا می‌توانید وارد شوید.';
            } catch (PDOException $e) {
                $error = 'خطا در ثبت‌نام: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ثبت‌نام | هنرستان نیکان کاوه بناب</title>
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
          ثبت‌نام
          <span></span>
        </div>

        <?php if ($message): ?>
          <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:12px; margin-bottom:15px; font-size:14px; text-align:center;">
            <?= htmlspecialchars($message) ?>
          </div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:12px; margin-bottom:15px; font-size:14px; text-align:center;">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <form action="signup.php" method="post">
          <div class="input">
            <img src="./assets/img/icons/user.svg" alt="">
            <input type="text" name="name" placeholder="نام و نام خانوادگی" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>

          <div class="input">
            <img src="./assets/img/icons/mail.svg" alt="">
            <input type="email" name="email" placeholder="ایمیل" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          </div>

          <div class="input">
            <img src="./assets/img/icons/mobile.svg" alt="">
            <input type="text" name="phone" placeholder="موبایل (اختیاری)" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
          </div>

          <div class="input">
            <img src="./assets/img/icons/lock.svg" alt="">
            <input type="password" name="password" placeholder="رمز عبور" required>
          </div>

          <div class="input">
            <img src="./assets/img/icons/lock.svg" alt="">
            <input type="password" name="password_confirm" placeholder="تکرار رمز عبور" required>
          </div>

          <button type="submit" class="login-btn">
            <img src="./assets/img/icons/white/login.svg" class="icon" alt=""> ثبت‌نام
          </button>
        </form>

        <p class="login-link">حساب کاربری دارید؟ <a href="login.php">وارد شوید</a></p>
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