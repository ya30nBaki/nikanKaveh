<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $error = 'نام نقش اجباری است.';
    } else {
        try {
            $sql = "INSERT INTO roles (name, description) VALUES (:name, :description)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':description' => $description ?: null,
            ]);
            $message = 'نقش با موفقیت اضافه شد.';
            $_POST = [];
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'این نقش قبلاً ثبت شده است.';
            } else {
                $error = 'خطا در ثبت: ' . $e->getMessage();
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
    <title>افزودن نقش | هنرستان نیکان کاوه</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap');
<<<<<<< HEAD
        :root { --main: #59343a; --mainlight: #765057; --bg: #f7f6f6; --white: #fff; --border: #eee8e9; --text: #352b2d; --muted: #91878a; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Vazirmatn', Tahoma, sans-serif; background: var(--bg); color: var(--text); font-size: 13px; }
        
        .head { height: 70px; background: var(--main); color: white; position: fixed; top: 0; right: 0; left: 0; z-index: 100; display: flex; align-items: center; justify-content: space-between; padding: 0 25px; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .logo { width: 40px; height: 40px; border: 1px solid #ffffff55; border-radius: 9px; display: grid; place-items: center; font-size: 21px; }
        .brandname { font-weight: 700; font-size: 14px; }
        .brandname small { display: block; font-size: 10px; color: #e6d9db; font-weight: 400; margin-top: 4px; }
        .profile { display: flex; align-items: center; gap: 10px; font-size: 12px; }
        .avatar { width: 38px; height: 38px; background: #ffffff25; border-radius: 50%; display: grid; place-items: center; font-size: 19px; }
        
        .sidebar { position: fixed; right: 0; top: 70px; bottom: 0; width: 235px; background: var(--main); padding: 15px 11px; overflow-y: auto; z-index: 90; }
        .sidetitle { color: #cdbabd; font-size: 10px; padding: 15px 12px 8px; }
        .link, .group summary { display: flex; align-items: center; gap: 11px; width: 100%; padding: 11px 12px; color: #f5edef; text-decoration: none; border: 0; background: transparent; border-radius: 8px; font-family: inherit; font-size: 12px; text-align: right; cursor: pointer; transition: .2s; }
        .link:hover, .link.active, .group summary:hover { background: var(--mainlight); color: white; }
        .group { margin-bottom: 4px; }
        .group summary { list-style: none; }
        .group summary::-webkit-details-marker { display: none; }
        .group summary::after { content: "‹"; margin-right: auto; font-size: 17px; }
        .group[open] summary::after { transform: rotate(-90deg); }
        .submenu { padding-right: 17px; margin: 3px 0 7px; }
        .submenu .link { font-size: 11px; padding: 9px 12px; color: #e4d6d8; border-right: 2px solid #a78389; border-radius: 0 5px 5px 0; }
        .divider { height: 1px; background: #ffffff25; margin: 12px 5px; }
        
        .main { margin-right: 235px; padding: 95px 25px 30px; min-height: 100vh; }
        .pagehead { display: flex; justify-content: space-between; align-items: center; margin-bottom: 23px; gap: 15px; }
        .pagehead h1 { font-size: 19px; font-weight: 700; color: var(--main); }
        .pagehead p { font-size: 11px; color: var(--muted); margin-top: 7px; }
        
        .primary { display: inline-block; border: 0; background: var(--main); color: white; border-radius: 7px; padding: 10px 16px; font-family: inherit; font-size: 11px; cursor: pointer; text-decoration: none; }
        .primary:hover { background: var(--mainlight); }

        .panel { background: white; border: 1px solid var(--border); border-radius: 11px; padding: 18px; margin-bottom: 17px; }
        .title { color: var(--main); font-weight: 700; font-size: 14px; margin-bottom: 17px; }
        
        .formgrid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .field label { display: block; font-size: 11px; margin-bottom: 7px; color: var(--muted); }
        .field input, .field textarea { width: 100%; padding: 11px; border: 1px solid var(--border); border-radius: 7px; outline: none; font-family: inherit; background: white; font-size: 13px; }
        .field input:focus, .field textarea:focus { border-color: var(--mainlight); }
        
        .msg { padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; }
        .msg-success { background: #eaf3ec; color: #397449; }
        .msg-error { background: #f6e8e9; color: #a13e49; }
        
        .back-link { display: inline-block; margin-top: 15px; color: var(--main); text-decoration: none; font-size: 12px; }
        .back-link:hover { text-decoration: underline; }
        
        @media(max-width: 700px) { 
            .sidebar { width: 68px; padding: 12px 5px; } 
            .sidetitle, .text, .group, .divider { display: none; } 
            .link { justify-content: center; padding: 13px 5px; } 
            .main { margin-right: 68px; padding: 90px 12px 20px; } 
            .formgrid { grid-template-columns: 1fr; }
            .pagehead { flex-direction: column; align-items: flex-start; }
=======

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
        .field select,
        .field textarea {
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
        .field textarea:focus {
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
>>>>>>> f3cbdbe26d69f1d9d32de43d7b783809e91afc9c
        }
    </style>
</head>

<body>

<<<<<<< HEAD
<header class="head">
    <div class="brand">
        <div class="logo"><i class="fa-solid fa-graduation-cap"></i></div>
        <div class="brandname">هنرستان نیکان کاوه بناب<small>سامانه مدیریت آموزشی</small></div>
    </div>
    <div class="profile">
        <div class="avatar"><i class="fa-solid fa-user"></i></div>
        <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'مدیر') ?><br><small>مدیر کل</small></span>
    </div>
</header>

<aside class="sidebar">
    <div class="sidetitle">صفحات اصلی</div>
    <a href="panel.php" class="link"><i class="fa-solid fa-house"></i><span class="text">داشبورد</span></a>
    
    <div class="divider"></div>
    <div class="sidetitle">کاربران و امنیت</div>
    <a href="users.php" class="link"><i class="fa-solid fa-users"></i><span class="text">مدیریت کاربران</span></a>
    <a href="roles.php" class="link active"><i class="fa-solid fa-user-shield"></i><span class="text">نقش‌ها و دسترسی‌ها</span></a>
    
    <div class="divider"></div>
    <div class="sidetitle">مدیریت آموزشی</div>
    <details class="group">
        <summary><i class="fa-solid fa-graduation-cap"></i>مدیریت آموزشی</summary>
        <div class="submenu">
            <a href="students.php" class="link"><i class="fa-solid fa-user-graduate"></i> دانش‌آموزان</a>
            <a href="teachers.php" class="link"><i class="fa-solid fa-chalkboard-user"></i> معلمان</a>
            <a href="classes.php" class="link"><i class="fa-solid fa-school"></i> کلاس‌ها</a>
            <a href="subjects.php" class="link"><i class="fa-solid fa-book"></i> دروس</a>
            <a href="grades.php" class="link"><i class="fa-solid fa-star"></i> نمرات</a>
            <a href="years.php" class="link"><i class="fa-solid fa-calendar-days"></i> سال تحصیلی</a>
        </div>
    </details>
    
    <div class="divider"></div>
    <div class="sidetitle">محتوا و فعالیت‌ها</div>
    <a href="news.php" class="link"><i class="fa-solid fa-bullhorn"></i><span class="text">اخبار و اطلاعیه‌ها</span></a>
    <a href="projects.php" class="link"><i class="fa-solid fa-diagram-project"></i><span class="text">پروژه‌ها</span></a>
    <a href="articles.php" class="link"><i class="fa-solid fa-newspaper"></i><span class="text">مقالات</span></a>
    <a href="files.php" class="link"><i class="fa-solid fa-folder-open"></i><span class="text">مدیریت فایل‌ها</span></a>
    
    <div class="divider"></div>
    <a href="settings.php" class="link"><i class="fa-solid fa-gear"></i><span class="text">تنظیمات سامانه</span></a>
    <a href="../logout.php" class="link" style="color: #ffb3b3;"><i class="fa-solid fa-right-from-bracket"></i><span class="text">خروج از حساب</span></a>
</aside>

<main class="main">
    
    <div class="pagehead">
        <div>
            <h1><i class="fa-solid fa-plus"></i> افزودن نقش جدید</h1>
            <p>تعریف نقش جدید در سامانه.</p>
        </div>
        <a href="roles.php" class="small" style="text-decoration:none; display:inline-block; padding:8px 12px; background:#f4eeee; color:var(--main); border-radius:5px;"><i class="fa-solid fa-arrow-right"></i> بازگشت</a>
    </div>
=======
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
>>>>>>> f3cbdbe26d69f1d9d32de43d7b783809e91afc9c

    <aside class="sidebar">
        <div class="sidetitle">صفحات اصلی</div>
        <a href="panel.php" class="link"><span class="text">داشبورد</span></a>

        <div class="sidetitle">مدیریت</div>
        <a href="users.php" class="link"><span class="text">مدیریت کاربران</span></a>
        <a href="schools.php" class="link"><span class="text">مدارس</span></a>
        <a href="roles.php" class="link active"><span class="text">نقش‌ها</span></a>

        <a href="../logout.php" class="link" style="margin-top: 20px; color: #ffb3b3;"><span class="text">خروج از حساب</span></a>
    </aside>

    <main class="main">

        <div class="pagehead">
            <div>
                <h1>افزودن نقش جدید</h1>
                <p>تعریف نقش جدید در سامانه.</p>
            </div>
<<<<<<< HEAD
            <button type="submit" class="primary" style="margin-top:15px;"><i class="fa-solid fa-floppy-disk"></i> ثبت نقش</button>
        </form>

        <a href="roles.php" class="back-link"><i class="fa-solid fa-arrow-right"></i> برگشت به لیست نقش‌ها</a>
    </div>
=======
            <a href="roles.php" class="small" style="text-decoration:none; display:inline-block; padding:8px 12px; background:#f4eeee; color:var(--main); border-radius:5px;">← بازگشت</a>
        </div>

        <div class="panel">
            <?php if ($message): ?>
                <div class="msg msg-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="msg msg-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
>>>>>>> f3cbdbe26d69f1d9d32de43d7b783809e91afc9c

            <form method="post" action="">
                <div class="formgrid">
                    <div class="field">
                        <label>نام نقش *</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="field" style="grid-column: 1 / -1;">
                        <label>توضیحات</label>
                        <textarea name="description" rows="4"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>
                </div>
                <button type="submit" class="primary" style="margin-top:15px;">ثبت نقش</button>
            </form>

            <a href="roles.php" class="back-link">← برگشت به لیست نقش‌ها</a>
        </div>

    </main>

</body>

</html>