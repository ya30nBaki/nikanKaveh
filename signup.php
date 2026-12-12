<?php
session_start();
require_once 'assets/Admin/config.php';

$message = '';
$error = '';

$school_id = $conn->query("SELECT id FROM schools LIMIT 1")->fetchColumn();
$role_id = $conn->query("SELECT id FROM roles WHERE name = 'دانش‌آموز' LIMIT 1")->fetchColumn();
$grade_levels = $conn->query("SELECT id, name FROM grade_levels ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

if (!$school_id || !$role_id) {
    die("خطا: ابتدا در پنل مدیریت، حداقل یک مدرسه و نقش 'دانش‌آموز' ایجاد کنید.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $grade_level_id = $_POST['grade_level_id'] ?? null;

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
            try {
                $conn->beginTransaction();

                $sql = "INSERT INTO users (school_id, role_id, name, email, phone, password, status) 
                        VALUES (:school_id, :role_id, :name, :email, :phone, :password, 'active')";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':school_id' => $school_id,
                    ':role_id' => $role_id,
                    ':name' => $name,
                    ':email' => $email,
                    ':phone' => $phone ?: null,
                    ':password' => $hashed,
                ]);

                $new_user_id = $conn->lastInsertId();

                if ($role_id) {
                    $stmt = $conn->prepare("INSERT INTO students (user_id, name, grade_level_id) VALUES (:user_id, :name, :grade_level_id)");
                    $stmt->execute([
                        ':user_id' => $new_user_id,
                        ':name' => $name,
                        ':grade_level_id' => $grade_level_id ?: null,
                    ]);
                }

                $conn->commit();

                // ✅ لاگین خودکار بعد از ثبت‌نام
                session_regenerate_id(true);
                $_SESSION['user_id'] = $new_user_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;

                header('Location: student/panel.php');
                exit;
            } catch (PDOException $e) {
                $conn->rollBack();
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
            <img src="./assets/img/icons/book.svg" alt="">
            <select name="grade_level_id" style="width:100%; border:none; background:none; outline:none; padding:15px 0; font-size:14px; color:#3b2326; font-family:inherit;">
                <option value="">— انتخاب پایه —</option>
                <?php foreach ($grade_levels as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= ($_POST['grade_level_id'] ?? '') == $g['id'] ? 'selected' : '' ?>><?= htmlspecialchars($g['name']) ?></option>
                <?php endforeach; ?>
            </select>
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