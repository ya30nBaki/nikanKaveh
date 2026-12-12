<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: users.php?err=notfound');
    exit;
}

// گرفتن اطلاعات کاربر
$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: users.php?err=notfound');
    exit;
}

// گرفتن مدارس و نقش‌ها
$schools = $conn->query("SELECT id, name FROM schools ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$roles   = $conn->query("SELECT id, name FROM roles ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $school_id = $_POST['school_id'] ?? '';
    $role_id   = $_POST['role_id'] ?? '';
    $name      = trim($_POST['name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $status    = $_POST['status'] ?? 'active';

    if ($school_id === '' || $role_id === '' || $name === '') {
        $error = 'لطفاً فیلدهای اجباری (مدرسه، نقش، نام) را پر کنید.';
    } else {
        try {
            // اگه رمز جدید وارد شده بود، هش کن
            if ($password !== '') {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET school_id = :school_id, role_id = :role_id, name = :name, 
                        email = :email, phone = :phone, password = :password, status = :status 
                        WHERE id = :id";
                $params = [
                    ':school_id' => $school_id,
                    ':role_id'   => $role_id,
                    ':name'      => $name,
                    ':email'     => $email ?: null,
                    ':phone'     => $phone ?: null,
                    ':password'  => $hashed,
                    ':status'    => $status,
                    ':id'        => $id,
                ];
            } else {
                $sql = "UPDATE users SET school_id = :school_id, role_id = :role_id, name = :name, 
                        email = :email, phone = :phone, status = :status 
                        WHERE id = :id";
                $params = [
                    ':school_id' => $school_id,
                    ':role_id'   => $role_id,
                    ':name'      => $name,
                    ':email'     => $email ?: null,
                    ':phone'     => $phone ?: null,
                    ':status'    => $status,
                    ':id'        => $id,
                ];
            }
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            $message = 'کاربر با موفقیت ویرایش شد.';

            // آپدیت اطلاعات نمایشی
            $user['school_id'] = $school_id;
            $user['role_id'] = $role_id;
            $user['name'] = $name;
            $user['email'] = $email;
            $user['phone'] = $phone;
            $user['status'] = $status;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'این ایمیل قبلاً برای کاربر دیگری ثبت شده است.';
            } else {
                $error = 'خطا در ویرایش: ' . $e->getMessage();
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
    <title>ویرایش کاربر | نیکان کاوه</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap');

        :root {
            --main: #59343a;
            --mainlight: #765057;
            --bg: #f7f6f6;
            --white: #fff;
            --border: #eee8e9;
            --text: #352b2d;
            --muted: #91878a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Vazirmatn', Tahoma, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 13px;
        }

        .head {
            height: 70px;
            background: var(--main);
            color: white;
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 40px;
            height: 40px;
            border: 1px solid #ffffff55;
            border-radius: 9px;
            display: grid;
            place-items: center;
            font-size: 21px;
        }

        .brandname {
            font-weight: 700;
            font-size: 14px;
        }

        .brandname small {
            display: block;
            font-size: 10px;
            color: #e6d9db;
            font-weight: 400;
            margin-top: 4px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: #ffffff25;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 19px;
        }

        .sidebar {
            position: fixed;
            right: 0;
            top: 70px;
            bottom: 0;
            width: 235px;
            background: var(--main);
            padding: 15px 11px;
            overflow-y: auto;
            z-index: 90;
        }

        .sidetitle {
            color: #cdbabd;
            font-size: 10px;
            padding: 15px 12px 8px;
        }

        .link {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            padding: 11px 12px;
            color: #f5edef;
            text-decoration: none;
            border: 0;
            background: transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            text-align: right;
            cursor: pointer;
            transition: .2s;
        }

        .link:hover,
        .link.active {
            background: var(--mainlight);
            color: white;
        }

        .main {
            margin-right: 235px;
            padding: 95px 25px 30px;
            min-height: 100vh;
        }

        .pagehead {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 23px;
            gap: 15px;
        }

        .pagehead h1 {
            font-size: 19px;
            font-weight: 700;
            color: var(--main);
        }

        .pagehead p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 7px;
        }

        .primary {
            display: inline-block;
            border: 0;
            background: var(--main);
            color: white;
            border-radius: 7px;
            padding: 10px 16px;
            font-family: inherit;
            font-size: 11px;
            cursor: pointer;
            text-decoration: none;
        }

        .primary:hover {
            background: var(--mainlight);
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 18px;
            margin-bottom: 17px;
        }

        .title {
            color: var(--main);
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 17px;
        }

        .formgrid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .field label {
            display: block;
            font-size: 11px;
            margin-bottom: 7px;
            color: var(--muted);
        }

        .field input,
        .field select {
            width: 100%;
            padding: 11px;
            border: 1px solid var(--border);
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            background: white;
            font-size: 13px;
        }

        .field input:focus,
        .field select:focus {
            border-color: var(--mainlight);
        }

        .msg {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .msg-success {
            background: #eaf3ec;
            color: #397449;
        }

        .msg-error {
            background: #f6e8e9;
            color: #a13e49;
        }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: var(--main);
            text-decoration: none;
            font-size: 12px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 68px;
                padding: 12px 5px;
            }

            .sidetitle,
            .text {
                display: none;
            }

            .link {
                justify-content: center;
                padding: 13px 5px;
            }

            .main {
                margin-right: 68px;
                padding: 90px 12px 20px;
            }

            .formgrid {
                grid-template-columns: 1fr;
            }

            .pagehead {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    <header class="head">
        <div class="brand">
            <div class="logo">☺</div>
            <div class="brandname">هنرستان نیکان کاوه بناب<small>سامانه مدیریت</small></div>
        </div>
        <div class="profile">
            <div class="avatar">👤</div>
            <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'مدیر') ?><br><small>مدیر سیستم</small></span>
        </div>
    </header>

    <aside class="sidebar">
        <div class="sidetitle">صفحات اصلی</div>
        <a href="panel.php" class="link"><span class="text">داشبورد</span></a>

        <div class="sidetitle">مدیریت</div>
        <a href="users.php" class="link active"><span class="text">مدیریت کاربران</span></a>
        <a href="schools.php" class="link"><span class="text">مدارس</span></a>
        <a href="roles.php" class="link"><span class="text">نقش‌ها</span></a>

        <a href="../logout.php" class="link" style="margin-top: 20px; color: #ffb3b3;"><span class="text">خروج از حساب</span></a>
    </aside>

    <main class="main">

        <div class="pagehead">
            <div>
                <h1>ویرایش کاربر</h1>
                <p>اطلاعات کاربر «<?= htmlspecialchars($user['name']) ?>» را ویرایش کنید.</p>
            </div>
            <a href="users.php" class="small" style="text-decoration:none; display:inline-block; padding:8px 12px; background:#f4eeee; color:var(--main); border-radius:5px;">← بازگشت</a>
        </div>

        <div class="panel">
            <?php if ($message): ?>
                <div class="msg msg-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="msg msg-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="formgrid">
                    <div class="field">
                        <label>مدرسه *</label>
                        <select name="school_id" required>
                            <option value="">— انتخاب مدرسه —</option>
                            <?php foreach ($schools as $s): ?>
                                <option value="<?= $s['id'] ?>" <?= $user['school_id'] == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>نقش *</label>
                        <select name="role_id" required>
                            <option value="">— انتخاب نقش —</option>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r['id'] ?>" <?= $user['role_id'] == $r['id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>نام و نام خانوادگی *</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="field">
                        <label>ایمیل</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>موبایل</label>
                        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>رمز عبور جدید (اختیاری)</label>
                        <input type="password" name="password" placeholder="برای تغییر رمز، اینجا وارد کنید">
                    </div>
                    <div class="field">
                        <label>وضعیت</label>
                        <select name="status">
                            <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>فعال</option>
                            <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>غیرفعال</option>
                            <option value="blocked" <?= $user['status'] === 'blocked' ? 'selected' : '' ?>>مسدود</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="primary" style="margin-top:15px;">ذخیره تغییرات</button>
            </form>

            <a href="users.php" class="back-link">← برگشت به لیست کاربران</a>
        </div>

    </main>

</body>

</html>