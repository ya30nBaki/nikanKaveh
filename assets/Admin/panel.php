<?php
session_start();
require_once 'config.php';

// محافظت از صفحه
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// --- گرفتن داده‌های واقعی از دیتابیس ---

// 1. آمار کلی
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$activeUsers = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
$totalSchools = $conn->query("SELECT COUNT(*) FROM schools")->fetchColumn();
$totalRoles = $conn->query("SELECT COUNT(*) FROM roles")->fetchColumn();

// 2. آخرین ۵ کاربر
$stmt = $conn->query("SELECT u.id, u.name, u.email, u.phone, u.status, u.created_at, s.name AS school_name, r.name AS role_name 
                      FROM users u 
                      LEFT JOIN schools s ON u.school_id = s.id
                      LEFT JOIN roles r ON u.role_id = r.id
                      ORDER BY u.created_at DESC LIMIT 5");
$recentUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// تابع نمایش وضعیت
function statusLabel($status) {
    switch ($status) {
        case 'active':   return ['فعال', 'status'];
        case 'inactive': return ['غیرفعال', 'status waiting'];
        case 'blocked':  return ['مسدود', 'status off'];
        default:         return [$status, 'status'];
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت | هنرستان نیکان کاوه</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap');
        :root {
            --main: #59343a; --mainlight: #765057; --bg: #f7f6f6;
            --white: #fff; --border: #eee8e9; --text: #352b2d; --muted: #91878a;
        }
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
        .link { display: flex; align-items: center; gap: 11px; width: 100%; padding: 11px 12px; color: #f5edef; text-decoration: none; border: 0; background: transparent; border-radius: 8px; font-family: inherit; font-size: 12px; text-align: right; cursor: pointer; transition: .2s; }
        .link:hover, .link.active { background: var(--mainlight); color: white; }
        
        .main { margin-right: 235px; padding: 95px 25px 30px; min-height: 100vh; }
        .pagehead { display: flex; justify-content: space-between; align-items: center; margin-bottom: 23px; gap: 15px; }
        .pagehead h1 { font-size: 19px; font-weight: 700; color: var(--main); }
        .pagehead p { font-size: 11px; color: var(--muted); margin-top: 7px; }
        
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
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
        .status.waiting { background: #fff2df; color: #a36b24; }
        .status.off { background: #f6e8e9; color: #a13e49; }
        
        @media(max-width: 1200px) { .stats { grid-template-columns: repeat(2, 1fr); } }
        @media(max-width: 700px) { 
            .sidebar { width: 68px; padding: 12px 5px; } 
            .sidetitle, .text { display: none; } 
            .link { justify-content: center; padding: 13px 5px; } 
            .main { margin-right: 68px; padding: 90px 12px 20px; } 
        }
    </style>
</head>
<body>

<header class="head">
    <div class="brand">
        <div class="logo">☺</div>
        <div class="brandname">
            هنرستان نیکان کاوه بناب
            <small>سامانه مدیریت آموزشی</small>
        </div>
    </div>
    <div class="profile">
        <div class="avatar">👤</div>
        <span>
            <?= htmlspecialchars($_SESSION['user_name'] ?? 'مدیر') ?>
            <br>
            <small>مدیر سیستم</small>
        </span>
    </div>
</header>

<aside class="sidebar">
    <div class="sidetitle">صفحات اصلی</div>
    <a href="panel.php" class="link active"><span class="text">داشبورد</span></a>
    
    <div class="sidetitle">مدیریت</div>
    <a href="users.php" class="link"><span class="text">مدیریت کاربران</span></a>
    <a href="schools.php" class="link"><span class="text">مدارس</span></a>
    <a href="roles.php" class="link"><span class="text">نقش‌ها و دسترسی‌ها</span></a>
    
    <a href="../logout.php" class="link" style="margin-top: 20px;"><span class="text">خروج از حساب</span></a>
</aside>

<main class="main">
    <div class="pagehead">
        <div>
            <h1>سلام <?= htmlspecialchars($_SESSION['user_name'] ?? 'مدیر') ?></h1>
            <p>به پنل مدیریت هنرستان نیکان خوش آمدید.</p>
        </div>
        <span>سال تحصیلی ۱۴۰۵ - ۱۴۰۶</span>
    </div>

    <!-- آمار داینامیک -->
    <div class="stats">
        <div class="card">
            <div class="number"><?= $totalUsers ?></div>
            <div class="label">کل کاربران</div>
        </div>
        <div class="card">
            <div class="number"><?= $activeUsers ?></div>
            <div class="label">کاربران فعال</div>
        </div>
        <div class="card">
            <div class="number"><?= $totalSchools ?></div>
            <div class="label">تعداد مدارس</div>
        </div>
        <div class="card">
            <div class="number"><?= $totalRoles ?></div>
            <div class="label">نقش‌های تعریف شده</div>
        </div>
    </div>

    <!-- جدول آخرین کاربران داینامیک -->
    <div class="panel">
        <div class="title">آخرین کاربران ثبت‌نام شده</div>
        <div class="tablewrap">
            <table>
                <tr>
                    <th>#</th>
                    <th>نام</th>
                    <th>ایمیل</th>
                    <th>موبایل</th>
                    <th>مدرسه</th>
                    <th>نقش</th>
                    <th>وضعیت</th>
                </tr>
                <?php if (count($recentUsers) > 0): ?>
                    <?php $i = 1; foreach ($recentUsers as $user): ?>
                        <?php 
                        $st = statusLabel($user['status']); 
                        ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($user['phone'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($user['school_name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($user['role_name'] ?? '-') ?></td>
                            <td><span class="<?= $st[1] ?>"><?= $st[0] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;">کاربری یافت نشد.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</main>

</body>
</html>