<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// پیام‌های موفقیت/خطا
$msg = $_GET['msg'] ?? '';
$err = $_GET['err'] ?? '';

// کوئری کاربران
$sql = "SELECT u.id, u.name, u.email, u.phone, u.status, u.created_at, s.name AS school_name, 
        r.name AS role_name 
        FROM users u 
        LEFT JOIN schools s ON u.school_id = s.id
        LEFT JOIN roles r ON u.role_id = r.id
        ORDER BY u.id DESC";

$result = $conn->query($sql);
if (!$result) {
    die("خطا در کوئری: " . implode(", ", $conn->errorInfo()));
}

$users = $result->fetchAll(PDO::FETCH_ASSOC);
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$activeUsers = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
$inactiveUsers = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'inactive'")->fetchColumn();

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
    <title>مدیریت کاربران | هنرستان نیکان کاوه</title>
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
            grid-template-columns: repeat(3, 1fr);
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

        .actions {
            display: flex;
            gap: 5px;
        }

        .btn-sm {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 10px;
            text-decoration: none;
            cursor: pointer;
            border: 0;
            font-family: inherit;
            display: inline-block;
        }

        .btn-edit {
            background: #fff2df;
            color: #a36b24;
        }

        .btn-edit:hover {
            background: #ffe6c4;
        }

        .btn-delete {
            background: #f6e8e9;
            color: #a13e49;
        }

        .btn-delete:hover {
            background: #ebd5d6;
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

        @media(max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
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

            .pagehead {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media(max-width: 450px) {
            .stats {
                grid-template-columns: 1fr;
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
        <a href="users.php" class="link active"><i class="fa-solid fa-users"></i><span class="text">مدیریت کاربران</span></a>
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

        <div class="pagehead">
            <div>
                <h1><i class="fa-solid fa-users"></i> مدیریت کاربران</h1>
                <p>مشاهده و مدیریت حساب‌های کاربری سامانه.</p>
            </div>
            <a href="add_user.php" class="primary"><i class="fa-solid fa-user-plus"></i> افزودن کاربر</a>
        </div>

        <?php if ($msg === 'deleted'): ?>
            <div class="msg msg-success">کاربر با موفقیت حذف شد.</div>
        <?php elseif ($err === 'notfound'): ?>
            <div class="msg msg-error">کاربر مورد نظر یافت نشد.</div>
        <?php elseif ($err === 'self'): ?>
            <div class="msg msg-error">شما نمی‌توانید حساب خودتان را حذف کنید.</div>
        <?php endif; ?>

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
                <div class="number"><?= $inactiveUsers ?></div>
                <div class="label">کاربران غیرفعال</div>
            </div>
        </div>

        <div class="panel">
            <div class="title">فهرست کاربران</div>
            <div class="tools">
                <input class="search" type="text" placeholder="جست‌وجوی کاربر...">
            </div>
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
                        <th>تاریخ ثبت</th>
                        <th>عملیات</th>
                    </tr>
                    <?php if (count($users) > 0): ?>
                        <?php $i = 1;
                        foreach ($users as $user): $st = statusLabel($user['status']); ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($user['phone'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($user['school_name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($user['role_name'] ?? '-') ?></td>
                                <td><span class="<?= $st[1] ?>"><?= $st[0] ?></span></td>
                                <td><?= htmlspecialchars($user['created_at']) ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn-sm btn-edit"><i class="fa-solid fa-pen"></i> ویرایش</a>
                                        <a href="delete_user.php?id=<?= $user['id'] ?>" class="btn-sm btn-delete" onclick="return confirm('آیا از حذف این کاربر مطمئن هستید؟');"><i class="fa-solid fa-trash"></i> حذف</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align:center;">هیچ کاربری ثبت نشده است.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

    </main>

</body>

</html>