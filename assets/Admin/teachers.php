<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

// گرفتن کاربرانی که نقش «معلم» دارن
$sql = "SELECT u.id, u.name, u.email, u.phone, u.status, u.created_at,
               r.name AS role_name,
               t.specialization, t.bio
        FROM users u
        LEFT JOIN roles r ON u.role_id = r.id
        LEFT JOIN teachers t ON t.user_id = u.id
        WHERE r.name = 'معلم'
        ORDER BY u.id DESC";
$teachers = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
$totalTeachers = count($teachers);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدیریت معلمان | هنرستان نیکان کاوه</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap');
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
        .stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 20px; }
        .card { background: white; border: 1px solid var(--border); border-radius: 11px; padding: 17px 10px; text-align: center; }
        .number { color: var(--main); font-size: 23px; font-weight: 800; }
        .label { color: var(--muted); font-size: 11px; margin-top: 6px; }
        .panel { background: white; border: 1px solid var(--border); border-radius: 11px; padding: 18px; margin-bottom: 17px; }
        .title { color: var(--main); font-weight: 700; font-size: 14px; margin-bottom: 17px; }
        .tablewrap { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 550px; }
        th { background: #f8f5f5; color: var(--main); font-weight: 600; font-size: 11px; padding: 13px 12px; text-align: right; white-space: nowrap; }
        td { border-bottom: 1px solid #f1eded; padding: 13px 12px; font-size: 11px; white-space: nowrap; }
        tr:last-child td { border-bottom: none; }
        .status { display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 10px; background: #eaf3ec; color: #397449; }
        .status.inactive { background: #fff2df; color: #a36b24; }
        .status.blocked { background: #f6e8e9; color: #a13e49; }
        .actions { display: flex; gap: 5px; }
        .btn-sm { padding: 6px 10px; border-radius: 5px; font-size: 10px; text-decoration: none; cursor: pointer; border: 0; font-family: inherit; display: inline-block; }
        .btn-edit { background: #fff2df; color: #a36b24; }
        .btn-edit:hover { background: #ffe6c4; }
        .btn-delete { background: #f6e8e9; color: #a13e49; }
        .btn-delete:hover { background: #ebd5d6; }
        @media(max-width: 1200px) { .stats { grid-template-columns: 1fr; } }
        @media(max-width: 700px) { 
            .sidebar { width: 68px; padding: 12px 5px; } 
            .sidetitle, .text, .group, .divider { display: none; } 
            .link { justify-content: center; padding: 13px 5px; } 
            .main { margin-right: 68px; padding: 90px 12px 20px; } 
            .pagehead { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

<header class="head">
    <div class="brand"><div class="logo"><i class="fa-solid fa-graduation-cap"></i></div><div class="brandname">هنرستان نیکان کاوه بناب<small>سامانه مدیریت آموزشی</small></div></div>
    <div class="profile"><div class="avatar"><i class="fa-solid fa-user"></i></div><span><?= htmlspecialchars($_SESSION['user_name'] ?? 'مدیر') ?><br><small>مدیر کل</small></span></div>
</header>

<aside class="sidebar">
    <div class="sidetitle">صفحات اصلی</div>
    <a href="panel.php" class="link"><i class="fa-solid fa-house"></i><span class="text">داشبورد</span></a>
    <div class="divider"></div>
    <div class="sidetitle">کاربران و امنیت</div>
    <a href="users.php" class="link"><i class="fa-solid fa-users"></i><span class="text">مدیریت کاربران</span></a>
    <a href="roles.php" class="link"><i class="fa-solid fa-user-shield"></i><span class="text">نقش‌ها</span></a>
    <div class="divider"></div>
    <div class="sidetitle">مدیریت آموزشی</div>
    <details class="group" open>
        <summary><i class="fa-solid fa-graduation-cap"></i>مدیریت آموزشی</summary>
        <div class="submenu">
            <a href="students.php" class="link"><i class="fa-solid fa-user-graduate"></i> دانش‌آموزان</a>
            <a href="teachers.php" class="link active"><i class="fa-solid fa-chalkboard-user"></i> معلمان</a>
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
        <div><h1><i class="fa-solid fa-chalkboard-user"></i> مدیریت معلمان</h1><p>اطلاعات معلمان، تخصص‌ها و سوابق کاری.</p></div>
    </div>
    <div class="stats">
        <div class="card"><div class="number"><?= $totalTeachers ?></div><div class="label">کل معلمان</div></div>
    </div>
    <div class="panel">
        <div class="title">فهرست معلمان</div>
        <div class="tablewrap">
            <table>
                <tr><th>#</th><th>نام معلم</th><th>ایمیل</th><th>موبایل</th><th>تخصص</th><th>وضعیت</th><th>عملیات</th></tr>
                <?php if (count($teachers) > 0): ?>
                    <?php $i = 1; foreach ($teachers as $t): 
                        $statusClass = $t['status'] === 'active' ? 'status' : ($t['status'] === 'inactive' ? 'status inactive' : 'status blocked');
                        $statusLabel = $t['status'] === 'active' ? 'فعال' : ($t['status'] === 'inactive' ? 'غیرفعال' : 'مسدود');
                    ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($t['name']) ?></td>
                            <td><?= htmlspecialchars($t['email'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['phone'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['specialization'] ?? '-') ?></td>
                            <td><span class="<?= $statusClass ?>"><?= $statusLabel ?></span></td>
                            <td>
                                <div class="actions">
                                    <a href="edit_user.php?id=<?= $t['id'] ?>" class="btn-sm btn-edit"><i class="fa-solid fa-pen"></i> ویرایش</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;">معلمی ثبت نشده است.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</main>
</body>
</html>