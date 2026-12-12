<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// --- داده‌های واقعی دیتابیس ---
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$activeUsers = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
$totalSchools = $conn->query("SELECT COUNT(*) FROM schools")->fetchColumn();
$totalRoles = $conn->query("SELECT COUNT(*) FROM roles")->fetchColumn();

// آمارهای جدید (چون جدول‌هاشون رو نداریم، فعلاً صفر یا داده‌های نمونه)
$totalStudents = $conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalTeachers = $conn->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
$totalClasses = $conn->query("SELECT COUNT(*) FROM classes")->fetchColumn();
$totalNews = $conn->query("SELECT COUNT(*) FROM news")->fetchColumn();
$totalProjects = 18; // جدول projects نداریم، فعلاً ثابت
$totalAchievements = 7; // جدول achievements نداریم، فعلاً ثابت

// آخرین ۵ کاربر
$stmt = $conn->query("SELECT u.id, u.name, u.email, u.phone, u.status, u.created_at, s.name AS school_name, r.name AS role_name 
                      FROM users u 
                      LEFT JOIN schools s ON u.school_id = s.id
                      LEFT JOIN roles r ON u.role_id = r.id
                      ORDER BY u.created_at DESC LIMIT 5");
$recentUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

function statusLabel($status)
{
    switch ($status) {
        case 'active':
            return ['فعال', 'status'];
        case 'inactive':
            return ['غیرفعال', 'status waiting'];
        case 'blocked':
            return ['مسدود', 'status off'];
        default:
            return [$status, 'status'];
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت | هنرستان نیکان کاوه</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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

        .link,
        .group summary {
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
        .link.active,
        .group summary:hover {
            background: var(--mainlight);
            color: white;
        }

        .group {
            margin-bottom: 4px;
        }

        .group summary {
            list-style: none;
        }

        .group summary::-webkit-details-marker {
            display: none;
        }

        .group summary::after {
            content: "‹";
            margin-right: auto;
            font-size: 17px;
        }

        .group[open] summary::after {
            transform: rotate(-90deg);
        }

        .submenu {
            padding-right: 17px;
            margin: 3px 0 7px;
        }

        .submenu .link {
            font-size: 11px;
            padding: 9px 12px;
            color: #e4d6d8;
            border-right: 2px solid #a78389;
            border-radius: 0 5px 5px 0;
        }

        .divider {
            height: 1px;
            background: #ffffff25;
            margin: 12px 5px;
        }

        .main {
            margin-right: 235px;
            padding: 95px 25px 30px;
            min-height: 100vh;
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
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

        .stats {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 17px 10px;
            text-align: center;
        }

        .number {
            color: var(--main);
            font-size: 23px;
            font-weight: 800;
        }

        .label {
            color: var(--muted);
            font-size: 11px;
            margin-top: 6px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 17px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 18px;
            margin-bottom: 17px;
            min-width: 0;
        }

        .title {
            color: var(--main);
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 17px;
        }

        .quickgrid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .quick {
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--main);
            padding: 17px 7px;
            text-align: center;
            background: #faf8f8;
            cursor: pointer;
            font-family: inherit;
            font-size: 11px;
        }

        .quick:hover {
            background: #f1e9ea;
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border-bottom: 1px solid #f1eded;
            padding: 13px 3px;
            font-size: 12px;
        }

        .row:last-child {
            border-bottom: none;
        }

        .tools {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 15px;
        }

        .search {
            width: 250px;
            max-width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-family: inherit;
            outline: none;
        }

        .search:focus {
            border-color: var(--mainlight);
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

        .tablewrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th {
            background: #f8f5f5;
            color: var(--main);
            font-weight: 600;
            font-size: 11px;
            padding: 13px 12px;
            text-align: right;
            white-space: nowrap;
        }

        td {
            border-bottom: 1px solid #f1eded;
            padding: 13px 12px;
            font-size: 11px;
            white-space: nowrap;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            background: #eaf3ec;
            color: #397449;
        }

        .status.waiting {
            background: #fff2df;
            color: #a36b24;
        }

        .status.off {
            background: #f6e8e9;
            color: #a13e49;
        }

        .small {
            background: #f4eeee;
            color: var(--main);
            border: 0;
            border-radius: 5px;
            padding: 6px 10px;
            cursor: pointer;
            font-family: inherit;
            font-size: 10px;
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
        .field select:focus,
        .field textarea:focus {
            border-color: var(--mainlight);
        }

        @media(max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }

            .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 68px;
                padding: 12px 5px;
            }

            .sidetitle,
            .text,
            .group,
            .divider {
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

            .grid {
                grid-template-columns: 1fr;
            }

            .pagehead {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media(max-width: 450px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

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
        <a href="roles.php" class="link"><i class="fa-solid fa-user-shield"></i><span class="text">نقش‌ها و دسترسی‌ها</span></a>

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

        <!-- ========== بخش داشبورد ========== -->
        <section class="page active" id="dashboard">
            <div class="pagehead">
                <div>
                    <h1>سلام <?= htmlspecialchars($_SESSION['user_name'] ?? 'مدیر') ?></h1>
                    <p>به پنل مدیریت هنرستان نیکان خوش آمدید.</p>
                </div>
                <div><i class="fa-solid fa-calendar-days"></i> <span>سال تحصیلی ۱۴۰۵ - ۱۴۰۶</span></div>
            </div>

            <div class="stats">
                <div class="card">
                    <div class="number"><?= $totalStudents ?></div><i class="fa-solid fa-user-graduate" style="color:var(--muted); margin-top: 5px;"></i>
                    <div class="label">دانش‌آموزان</div>
                </div>
                <div class="card">
                    <div class="number"><?= $totalTeachers ?></div><i class="fa-solid fa-chalkboard-user" style="color:var(--muted); margin-top: 5px;"></i>
                    <div class="label">معلمان</div>
                </div>
                <div class="card">
                    <div class="number"><?= $totalClasses ?></div><i class="fa-solid fa-school" style="color:var(--muted); margin-top: 5px;"></i>
                    <div class="label">کلاس‌ها</div>
                </div>
                <div class="card">
                    <div class="number"><?= $totalUsers ?></div><i class="fa-solid fa-users" style="color:var(--muted); margin-top: 5px;"></i>
                    <div class="label">کاربران</div>
                </div>
                <div class="card">
                    <div class="number"><?= $totalNews ?></div><i class="fa-solid fa-bullhorn" style="color:var(--muted); margin-top: 5px;"></i>
                    <div class="label">اخبار و اطلاعیه‌ها</div>
                </div>
                <div class="card">
                    <div class="number"><?= $totalProjects ?></div><i class="fa-solid fa-diagram-project" style="color:var(--muted); margin-top: 5px;"></i>
                    <div class="label">پروژه‌ها</div>
                </div>
            </div>

            <div class="grid">
                <div class="panel">
                    <div class="title"><i class="fa-solid fa-bolt"></i> دسترسی سریع</div>
                    <div class="quickgrid">
                        <a href="users.php" class="quick" style="text-decoration:none;"><i class="fa-solid fa-users"></i> مدیریت کاربران</a>
                        <a href="students.php" class="quick" style="text-decoration:none;"><i class="fa-solid fa-user-graduate"></i> دانش‌آموزان</a>
                        <a href="teachers.php" class="quick" style="text-decoration:none;"><i class="fa-solid fa-chalkboard-user"></i> معلمان</a>
                        <a href="news.php" class="quick" style="text-decoration:none;"><i class="fa-solid fa-bullhorn"></i> ثبت خبر جدید</a>
                    </div>
                </div>

                <div class="panel">
                    <div class="title"><i class="fa-solid fa-diagram-project"></i> وضعیت پروژه‌ها</div>
                    <div class="row"><span><i class="fa-solid fa-folder"></i> کل پروژه‌ها</span><strong><?= $totalProjects ?></strong></div>
                    <div class="row"><span><i class="fa-solid fa-circle-check"></i> منتشر شده</span><strong>۹</strong></div>
                    <div class="row"><span><i class="fa-solid fa-clock"></i> در انتظار تأیید</span><strong>۷</strong></div>
                    <div class="row"><span><i class="fa-solid fa-circle-xmark"></i> رد شده</span><strong>۲</strong></div>
                </div>

                <div class="panel">
                    <div class="title"><i class="fa-solid fa-chart-simple"></i> آمار کلی سامانه</div>
                    <div class="row"><span><i class="fa-solid fa-users"></i> تعداد کاربران</span><strong><?= $totalUsers ?></strong></div>
                    <div class="row"><span><i class="fa-solid fa-user-check"></i> کاربران فعال</span><strong><?= $activeUsers ?></strong></div>
                    <div class="row"><span><i class="fa-solid fa-school"></i> تعداد مدارس</span><strong><?= $totalSchools ?></strong></div>
                    <div class="row"><span><i class="fa-solid fa-user-shield"></i> نقش‌ها</span><strong><?= $totalRoles ?></strong></div>
                </div>
            </div>

            <div class="grid">
                <div class="panel">
                    <div class="title"><i class="fa-solid fa-clock-rotate-left"></i> آخرین کاربران ثبت‌نام شده</div>
                    <div class="tablewrap">
                        <table>
                            <tr>
                                <th>#</th>
                                <th>نام</th>
                                <th>ایمیل</th>
                                <th>نقش</th>
                                <th>وضعیت</th>
                            </tr>
                            <?php if (count($recentUsers) > 0): ?>
                                <?php $i = 1;
                                foreach ($recentUsers as $u): $st = statusLabel($u['status']); ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= htmlspecialchars($u['name']) ?></td>
                                        <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($u['role_name'] ?? '-') ?></td>
                                        <td><span class="<?= $st[1] ?>"><?= $st[0] ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align:center;">کاربری یافت نشد.</td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>

                <div class="panel">
                    <div class="title"><i class="fa-solid fa-bullhorn"></i> اطلاعیه‌های مهم</div>
                    <div class="row"><i class="fa-solid fa-file-circle-check"></i> آغاز امتحانات نوبت اول</div>
                    <div class="row"><i class="fa-solid fa-people-group"></i> برگزاری جلسه اولیا</div>
                </div>
            </div>
        </section>

        <!-- ========== بخش مدیریت کاربران ========== -->
        <section class="page" id="users">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-users"></i> مدیریت کاربران</h1>
                    <p>مشاهده و مدیریت حساب‌های کاربری سامانه.</p>
                </div>
                <a href="add_user.php" class="primary"><i class="fa-solid fa-user-plus"></i> افزودن کاربر</a>
            </div>
            <div class="stats">
                <div class="card">
                    <div class="label">کل کاربران</div>
                    <div class="number"><?= $totalUsers ?></div>
                </div>
                <div class="card">
                    <div class="label">کاربران فعال</div>
                    <div class="number"><?= $activeUsers ?></div>
                </div>
                <div class="card">
                    <div class="label">کاربران غیرفعال</div>
                    <div class="number"><?= $totalUsers - $activeUsers ?></div>
                </div>
            </div>
            <div class="panel">
                <div class="title">فهرست کاربران</div>
                <div class="tools"><input class="search" type="text" placeholder="جست‌وجوی کاربر..."></div>
                <div class="tablewrap">
                    <table>
                        <tr>
                            <th>ردیف</th>
                            <th>نام و نام خانوادگی</th>
                            <th>ایمیل</th>
                            <th>نقش</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                        <?php if (count($recentUsers) > 0): ?>
                            <?php $i = 1;
                            foreach ($recentUsers as $u): $st = statusLabel($u['status']); ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= htmlspecialchars($u['name']) ?></td>
                                    <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($u['role_name'] ?? '-') ?></td>
                                    <td><span class="<?= $st[1] ?>"><?= $st[0] ?></span></td>
                                    <td><a href="edit_user.php?id=<?= $u['id'] ?>" class="small" style="text-decoration:none;">ویرایش</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center;">کاربری یافت نشد.</td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </section>

        <!-- ========== بخش نقش‌ها ========== -->
        <section class="page" id="roles">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-user-shield"></i> مدیریت نقش‌ها و دسترسی‌ها</h1>
                    <p>تعریف نقش‌ها و مشخص کردن دسترسی کاربران.</p>
                </div>
                <a href="add_role.php" class="primary"><i class="fa-solid fa-user-shield"></i> افزودن نقش</a>
            </div>
            <div class="panel">
                <div class="title">فهرست نقش‌ها</div>
                <table>
                    <tr>
                        <th>نام نقش</th>
                        <th>توضیحات</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                    <?php
                    $roles = $conn->query("SELECT * FROM roles")->fetchAll(PDO::FETCH_ASSOC);
                    if (count($roles) > 0):
                        foreach ($roles as $r): ?>
                            <tr>
                                <td><?= htmlspecialchars($r['name']) ?></td>
                                <td><?= htmlspecialchars($r['description'] ?? '-') ?></td>
                                <td><span class="status">فعال</span></td>
                                <td><button class="small">ویرایش</button></td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center;">نقشی ثبت نشده است.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </section>

        <!-- ========== بخش دانش‌آموزان ========== -->
        <section class="page" id="students">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-user-graduate"></i> مدیریت دانش‌آموزان</h1>
                    <p>اطلاعات فردی و تحصیلی دانش‌آموزان.</p>
                </div>
                <button class="primary"><i class="fa-solid fa-user-graduate"></i> ثبت دانش‌آموز</button>
            </div>
            <div class="panel">
                <div class="title">فهرست دانش‌آموزان</div>
                <input class="search" placeholder="جست‌وجوی دانش‌آموز...">
                <div class="tablewrap">
                    <table>
                        <tr>
                            <th>کد دانش‌آموزی</th>
                            <th>نام دانش‌آموز</th>
                            <th>پایه</th>
                            <th>رشته</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                        <?php
                        $students = $conn->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);
                        if (count($students) > 0):
                            foreach ($students as $s): ?>
                                <tr>
                                    <td><?= $s['id'] ?></td>
                                    <td><?= htmlspecialchars($s['name']) ?></td>
                                    <td>دهم</td>
                                    <td>کامپیوتر</td>
                                    <td><span class="status">فعال</span></td>
                                    <td><button class="small">مشاهده</button></td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center;">دانش‌آموزی ثبت نشده است.</td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </section>

        <!-- ========== بخش معلمان ========== -->
        <section class="page" id="teachers">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-chalkboard-user"></i> مدیریت معلمان</h1>
                    <p>اطلاعات معلمان، تخصص‌ها و سوابق کاری.</p>
                </div>
                <button class="primary"><i class="fa-solid fa-chalkboard-user"></i> افزودن معلم</button>
            </div>
            <div class="panel">
                <div class="title">فهرست معلمان</div>
                <table>
                    <tr>
                        <th>کد پرسنلی</th>
                        <th>نام معلم</th>
                        <th>تخصص</th>
                        <th>شماره تماس</th>
                        <th>وضعیت</th>
                    </tr>
                    <?php
                    $teachers = $conn->query("SELECT * FROM teachers")->fetchAll(PDO::FETCH_ASSOC);
                    if (count($teachers) > 0):
                        foreach ($teachers as $t): ?>
                            <tr>
                                <td><?= $t['id'] ?></td>
                                <td><?= htmlspecialchars($t['bio'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($t['specialization'] ?? '-') ?></td>
                                <td>-</td>
                                <td><span class="status">فعال</span></td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">معلمی ثبت نشده است.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </section>

        <!-- ========== بخش کلاس‌ها ========== -->
        <section class="page" id="classes">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-school"></i> مدیریت کلاس‌ها</h1>
                    <p>اطلاعات کلاس‌ها و پایه‌های تحصیلی.</p>
                </div>
                <button class="primary"><i class="fa-solid fa-school"></i> افزودن کلاس</button>
            </div>
            <div class="panel">
                <div class="title">فهرست کلاس‌ها</div>
                <table>
                    <tr>
                        <th>نام کلاس</th>
                        <th>پایه</th>
                        <th>رشته</th>
                        <th>سال تحصیلی</th>
                    </tr>
                    <?php
                    $classes = $conn->query("SELECT * FROM classes")->fetchAll(PDO::FETCH_ASSOC);
                    if (count($classes) > 0):
                        foreach ($classes as $c): ?>
                            <tr>
                                <td><?= htmlspecialchars($c['name']) ?></td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center;">کلاسی ثبت نشده است.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </section>

        <!-- ========== بخش دروس ========== -->
        <section class="page" id="subjects">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-book-open"></i> مدیریت دروس</h1>
                    <p>اطلاعات درس‌ها و پایه‌های مربوطه.</p>
                </div>
                <button class="primary"><i class="fa-solid fa-book"></i> افزودن درس</button>
            </div>
            <div class="panel">
                <div class="title">فهرست دروس</div>
                <table>
                    <tr>
                        <th>نام درس</th>
                        <th>پایه</th>
                        <th>رشته</th>
                        <th>تعداد واحد</th>
                    </tr>
                    <?php
                    $subjects = $conn->query("SELECT * FROM subjects")->fetchAll(PDO::FETCH_ASSOC);
                    if (count($subjects) > 0):
                        foreach ($subjects as $sub): ?>
                            <tr>
                                <td><?= htmlspecialchars($sub['name']) ?></td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center;">درسی ثبت نشده است.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </section>

        <!-- ========== بخش نمرات ========== -->
        <section class="page" id="grades">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-star"></i> مدیریت نمرات</h1>
                    <p>مشاهده نمرات و وضعیت تحصیلی دانش‌آموزان.</p>
                </div>
                <button class="primary"><i class="fa-solid fa-plus"></i> ثبت نمره</button>
            </div>
            <div class="panel">
                <div class="title">فهرست نمرات</div>
                <table>
                    <tr>
                        <th>دانش‌آموز</th>
                        <th>درس</th>
                        <th>پایه</th>
                        <th>نمره</th>
                        <th>نوبت</th>
                    </tr>
                    <tr>
                        <td colspan="5" style="text-align:center;">نمره‌ای ثبت نشده است.</td>
                    </tr>
                </table>
            </div>
        </section>

        <!-- ========== بخش سال تحصیلی ========== -->
        <section class="page" id="years">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-calendar-days"></i> مدیریت سال تحصیلی</h1>
                    <p>تعریف و انتخاب سال تحصیلی فعال.</p>
                </div>
                <button class="primary"><i class="fa-solid fa-calendar-plus"></i> سال تحصیلی جدید</button>
            </div>
            <div class="panel">
                <div class="title">فهرست سال‌های تحصیلی</div>
                <table>
                    <tr>
                        <th>سال تحصیلی</th>
                        <th>وضعیت</th>
                    </tr>
                    <?php
                    $years = $conn->query("SELECT * FROM academic_years")->fetchAll(PDO::FETCH_ASSOC);
                    if (count($years) > 0):
                        foreach ($years as $y): ?>
                            <tr>
                                <td><?= htmlspecialchars($y['year']) ?></td>
                                <td><span class="status">فعال</span></td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="2" style="text-align:center;">سال تحصیلی ثبت نشده است.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </section>

        <!-- ========== بخش اخبار ========== -->
        <section class="page" id="news">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-bullhorn"></i> مدیریت اخبار و اطلاعیه‌ها</h1>
                    <p>ثبت و مدیریت محتوای هنرستان.</p>
                </div>
                <button class="primary"><i class="fa-solid fa-bullhorn"></i> ثبت خبر جدید</button>
            </div>
            <div class="panel">
                <div class="title">فهرست اخبار و اطلاعیه‌ها</div>
                <table>
                    <tr>
                        <th>عنوان</th>
                        <th>نوع محتوا</th>
                        <th>تاریخ</th>
                        <th>وضعیت</th>
                    </tr>
                    <?php
                    $news = $conn->query("SELECT * FROM news ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
                    if (count($news) > 0):
                        foreach ($news as $n): ?>
                            <tr>
                                <td><?= htmlspecialchars($n['title']) ?></td>
                                <td>خبر</td>
                                <td><?= htmlspecialchars($n['published_at'] ?? '-') ?></td>
                                <td><span class="status">منتشر شده</span></td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center;">خبری ثبت نشده است.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </section>

        <!-- ========== بخش پروژه‌ها ========== -->
        <section class="page" id="projects">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-diagram-project"></i> مدیریت پروژه‌ها و دستاوردها</h1>
                    <p>بررسی پروژه‌های ثبت‌شده.</p>
                </div>
                <button class="primary"><i class="fa-solid fa-diagram-project"></i> افزودن پروژه</button>
            </div>
            <div class="panel">
                <div class="title">فهرست پروژه‌ها</div>
                <table>
                    <tr>
                        <th>عنوان پروژه</th>
                        <th>ثبت‌کننده</th>
                        <th>تاریخ</th>
                        <th>وضعیت</th>
                    </tr>
                    <tr>
                        <td colspan="4" style="text-align:center;">پروژه‌ای ثبت نشده است.</td>
                    </tr>
                </table>
            </div>
        </section>

        <!-- ========== بخش مقالات ========== -->
        <section class="page" id="articles">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-newspaper"></i> مدیریت مقالات</h1>
                    <p>مدیریت مقالات و نوشته‌های سامانه.</p>
                </div>
                <button class="primary"><i class="fa-solid fa-file-circle-plus"></i> ثبت مقاله</button>
            </div>
            <div class="panel">
                <div class="title">فهرست مقالات</div>
                <table>
                    <tr>
                        <th>عنوان مقاله</th>
                        <th>نویسنده</th>
                        <th>دسته‌بندی</th>
                        <th>وضعیت</th>
                    </tr>
                    <tr>
                        <td colspan="4" style="text-align:center;">مقاله‌ای ثبت نشده است.</td>
                    </tr>
                </table>
            </div>
        </section>

        <!-- ========== بخش فایل‌ها ========== -->
        <section class="page" id="files">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-folder-open"></i> مدیریت فایل‌ها</h1>
                    <p>مشاهده فایل‌های بارگذاری‌شده.</p>
                </div>
                <button class="primary"><i class="fa-solid fa-cloud-arrow-up"></i> بارگذاری فایل</button>
            </div>
            <div class="panel">
                <div class="title">فهرست فایل‌ها</div>
                <table>
                    <tr>
                        <th>نام فایل</th>
                        <th>نوع فایل</th>
                        <th>بارگذاری‌کننده</th>
                        <th>تاریخ</th>
                    </tr>
                    <?php
                    $files = $conn->query("SELECT * FROM files ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
                    if (count($files) > 0):
                        foreach ($files as $f): ?>
                            <tr>
                                <td><?= htmlspecialchars($f['name']) ?></td>
                                <td><?= htmlspecialchars($f['type'] ?? '-') ?></td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center;">فایلی ثبت نشده است.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </section>

        <!-- ========== بخش تنظیمات ========== -->
        <section class="page" id="settings">
            <div class="pagehead">
                <div>
                    <h1><i class="fa-solid fa-gear"></i> تنظیمات سامانه</h1>
                    <p>مدیریت اطلاعات هنرستان.</p>
                </div>
            </div>
            <div class="panel">
                <div class="title">اطلاعات هنرستان</div>
                <div class="formgrid">
                    <div class="field"><label>نام هنرستان</label><input type="text" value="هنرستان نیکان کاوه بناب"></div>
                    <div class="field"><label>نام مدیر</label><input type="text" placeholder="نام مدیر" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>"></div>
                    <div class="field"><label>سال تحصیلی فعال</label><input type="text" value="۱۴۰۵-۱۴۰۶"></div>
                    <div class="field"><label>شماره تماس</label><input type="text" placeholder="شماره تماس"></div>
                </div>
                <button class="primary" style="margin-top:15px;">ذخیره تنظیمات</button>
            </div>
        </section>

    </main>

    <script>
        // اسکریپت جابه‌جایی بین صفحات (با کلیک روی منو)
        document.querySelectorAll('.link[href^="#"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                let target = this.getAttribute('href').substring(1);
                document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
                document.getElementById(target).classList.add('active');

                document.querySelectorAll('.link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // اسکریپت دکمه‌های quick (دسترسی سریع)
        document.querySelectorAll('.quick').forEach(btn => {
            btn.addEventListener('click', function() {
                let pageId = this.getAttribute('data-page');
                document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
                document.getElementById(pageId).classList.add('active');
            });
        });
    </script>

</body>

</html>