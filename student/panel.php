<?php
session_start();
require_once '../assets/Admin/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// گرفتن اطلاعات کاربر
$stmt = $conn->prepare("SELECT u.*, s.name AS school_name, r.name AS role_name 
                        FROM users u 
                        LEFT JOIN schools s ON u.school_id = s.id
                        LEFT JOIN roles r ON u.role_id = r.id
                        WHERE u.id = :id");
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) { header('Location: ../logout.php'); exit; }

// گرفتن دانش‌آموز مرتبط با این کاربر
$stmt = $conn->prepare("SELECT id, name FROM students WHERE user_id = :user_id LIMIT 1");
$stmt->execute([':user_id' => $_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

$grades = [];
if ($student) {
    // گرفتن نمرات دانش‌آموز با جزئیات
    $sql = "SELECT g.score, a.title AS assessment_title, a.max_score, 
                   gp.name AS period_name, sub.name AS subject_name, 
                   t.bio AS teacher_bio, u_t.name AS teacher_name
            FROM grades g
            LEFT JOIN assessments a ON g.assessment_id = a.id
            LEFT JOIN grading_periods gp ON a.grading_period_id = gp.id
            LEFT JOIN teacher_assignments ta ON a.teaching_assignment_id = ta.id
            LEFT JOIN subjects sub ON ta.subject_id = sub.id
            LEFT JOIN teachers t ON g.teacher_id = t.id
            LEFT JOIN users u_t ON t.user_id = u_t.id
            WHERE g.student_id = :student_id
            ORDER BY g.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':student_id' => $student['id']]);
    $grades = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$name = $user['name'];
$email = $user['email'] ?? 'ثبت نشده';
$phone = $user['phone'] ?? 'ثبت نشده';
$school = $user['school_name'] ?? 'ثبت نشده';
$role = $user['role_name'] ?? 'دانش‌آموز';
$initial = strtoupper(mb_substr($name, 0, 1, 'UTF-8'));
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل دانش‌آموز | هنرستان نیکان کاوه</title>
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
        .link { display: flex; align-items: center; gap: 11px; width: 100%; padding: 11px 12px; color: #f5edef; text-decoration: none; border: 0; background: transparent; border-radius: 8px; font-family: inherit; font-size: 12px; text-align: right; cursor: pointer; transition: .2s; }
        .link:hover, .link.active { background: var(--mainlight); color: white; }
        .divider { height: 1px; background: #ffffff25; margin: 12px 5px; }
        
        .main { margin-right: 235px; padding: 95px 25px 30px; min-height: 100vh; }
        .pagehead { display: flex; justify-content: space-between; align-items: center; margin-bottom: 23px; gap: 15px; }
        .pagehead h1 { font-size: 19px; font-weight: 700; color: var(--main); }
        .pagehead p { font-size: 11px; color: var(--muted); margin-top: 7px; }
        
        .panel { background: white; border: 1px solid var(--border); border-radius: 11px; padding: 18px; margin-bottom: 17px; }
        .title { color: var(--main); font-weight: 700; font-size: 14px; margin-bottom: 17px; }
        
        .profile-card { display: flex; align-items: center; gap: 20px; padding: 20px; background: #faf8f8; border-radius: 11px; border: 1px solid var(--border); margin-bottom: 20px; }
        .big-avatar { width: 70px; height: 70px; background: var(--main); color: white; border-radius: 50%; display: grid; place-items: center; font-size: 28px; font-weight: bold; flex-shrink: 0; }
        .profile-info h2 { font-size: 18px; color: var(--main); margin-bottom: 5px; }
        .profile-info p { font-size: 12px; color: var(--muted); }
        
        .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .info-item { background: #faf8f8; padding: 15px; border-radius: 8px; border: 1px solid var(--border); }
        .info-item .label { font-size: 11px; color: var(--muted); margin-bottom: 5px; }
        .info-item .value { font-size: 13px; font-weight: 600; color: var(--text); }
        
        .tablewrap { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 550px; }
        th { background: #f8f5f5; color: var(--main); font-weight: 600; font-size: 11px; padding: 13px 12px; text-align: right; white-space: nowrap; }
        td { border-bottom: 1px solid #f1eded; padding: 13px 12px; font-size: 11px; white-space: nowrap; }
        tr:last-child td { border-bottom: none; }
        
        .grade-pass { color: #397449; font-weight: bold; }
        .grade-fail { color: #a13e49; font-weight: bold; }
        
        .empty { text-align: center; color: var(--muted); padding: 20px; }
        
        @media(max-width: 700px) { 
            .sidebar { width: 68px; padding: 12px 5px; } 
            .sidetitle, .text, .divider { display: none; } 
            .link { justify-content: center; padding: 13px 5px; } 
            .main { margin-right: 68px; padding: 90px 12px 20px; } 
            .info-grid { grid-template-columns: 1fr; }
            .profile-card { flex-direction: column; text-align: center; }
            .pagehead { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

<header class="head">
    <div class="brand">
        <div class="logo"><i class="fa-solid fa-graduation-cap"></i></div>
        <div class="brandname">هنرستان نیکان کاوه بناب<small>سامانه دانش‌آموزی</small></div>
    </div>
    <div class="profile">
        <div class="avatar"><?= $initial ?></div>
        <span><?= htmlspecialchars($name) ?><br><small><?= htmlspecialchars($role) ?></small></span>
    </div>
</header>

<aside class="sidebar">
    <div class="sidetitle">صفحات اصلی</div>
    <a href="panel.php" class="link active"><i class="fa-solid fa-user"></i><span class="text">پروفایل من</span></a>
    <a href="#grades" class="link"><i class="fa-solid fa-star"></i><span class="text">نمرات من</span></a>
    <div class="divider"></div>
    <a href="../index.php" class="link"><i class="fa-solid fa-house"></i><span class="text">بازگشت به سایت</span></a>
    <a href="../../logout.php" class="link" style="color: #ffb3b3;"><i class="fa-solid fa-right-from-bracket"></i><span class="text">خروج</span></a>
</aside>

<main class="main">
    
    <div class="pagehead">
        <div><h1>پنل دانش‌آموز</h1><p>به پنل شخصی خود خوش آمدید.</p></div>
        <span style="font-size: 12px; color: var(--muted);">سال تحصیلی ۱۴۰۵ - ۱۴۰۶</span>
    </div>

    <div class="profile-card">
        <div class="big-avatar"><?= $initial ?></div>
        <div class="profile-info">
            <h2><?= htmlspecialchars($name) ?></h2>
            <p><?= htmlspecialchars($role) ?> • <?= htmlspecialchars($school) ?></p>
        </div>
    </div>

    <div class="panel">
        <div class="title"><i class="fa-solid fa-id-card"></i> اطلاعات حساب کاربری</div>
        <div class="info-grid">
            <div class="info-item"><div class="label">نام و نام خانوادگی</div><div class="value"><?= htmlspecialchars($name) ?></div></div>
            <div class="info-item"><div class="label">ایمیل</div><div class="value"><?= htmlspecialchars($email) ?></div></div>
            <div class="info-item"><div class="label">شماره موبایل</div><div class="value"><?= htmlspecialchars($phone) ?></div></div>
            <div class="info-item"><div class="label">مدرسه</div><div class="value"><?= htmlspecialchars($school) ?></div></div>
            <div class="info-item"><div class="label">نقش</div><div class="value"><?= htmlspecialchars($role) ?></div></div>
            <div class="info-item"><div class="label">وضعیت حساب</div><div class="value" style="color: #397449;">فعال</div></div>
        </div>
    </div>

    <!-- بخش نمرات -->
    <div class="panel" id="grades">
        <div class="title"><i class="fa-solid fa-star"></i> نمرات من</div>
        <?php if ($student && count($grades) > 0): ?>
            <div class="tablewrap">
                <table>
                    <tr>
                        <th>#</th>
                        <th>درس</th>
                        <th>عنوان آزمون</th>
                        <th>دوره</th>
                        <th>نمره</th>
                        <th>از</th>
                        <th>معلم</th>
                        <th>وضعیت</th>
                    </tr>
                    <?php $i = 1; foreach ($grades as $g): 
                        $score = $g['score'] !== null ? (float)$g['score'] : 0;
                        $max = $g['max_score'] !== null ? (float)$g['max_score'] : 20;
                        $pass = $score >= ($max / 2);
                    ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($g['subject_name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($g['assessment_title'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($g['period_name'] ?? '-') ?></td>
                            <td class="<?= $pass ? 'grade-pass' : 'grade-fail' ?>"><?= $g['score'] ?? '-' ?></td>
                            <td><?= $g['max_score'] ?? '20' ?></td>
                            <td><?= htmlspecialchars($g['teacher_name'] ?? '-') ?></td>
                            <td><?= $g['score'] === null ? 'ثبت نشده' : ($pass ? 'قبول' : 'نیاز به تلاش') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php else: ?>
            <div class="empty">هنوز نمره‌ای برای شما ثبت نشده است.</div>
        <?php endif; ?>
    </div>

</main>

</body>
</html>