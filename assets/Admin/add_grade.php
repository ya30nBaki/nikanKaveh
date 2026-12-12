<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }

$message = '';
$error = '';

// گرفتن لیست دانش‌آموزان
$students = $conn->query("SELECT id, name FROM students ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// گرفتن لیست آزمون‌ها (assessments) با اطلاعات درس و معلم
$assessments = $conn->query("SELECT a.id, a.title, a.max_score, sub.name AS subject_name, ta.teacher_id
                             FROM assessments a
                             LEFT JOIN teacher_assignments ta ON a.teaching_assignment_id = ta.id
                             LEFT JOIN subjects sub ON ta.subject_id = sub.id
                             ORDER BY a.id DESC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $assessment_id = $_POST['assessment_id'] ?? '';
    $score = $_POST['score'] ?? '';
    $teacher_id = $_POST['teacher_id'] ?? '';

    if ($student_id === '' || $assessment_id === '' || $score === '') {
        $error = 'لطفاً همه فیلدهای اجباری را پر کنید.';
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO grades (student_id, assessment_id, teacher_id, score) 
                                    VALUES (:student_id, :assessment_id, :teacher_id, :score)");
            $stmt->execute([
                ':student_id' => $student_id,
                ':assessment_id' => $assessment_id,
                ':teacher_id' => $teacher_id ?: 1,
                ':score' => $score,
            ]);
            $message = 'نمره با موفقیت ثبت شد.';
            $_POST = [];
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'این نمره قبلاً برای این دانش‌آموز و آزمون ثبت شده است.';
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
    <title>ثبت نمره | هنرستان نیکان کاوه</title>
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
        .primary { display: inline-block; border: 0; background: var(--main); color: white; border-radius: 7px; padding: 10px 16px; font-family: inherit; font-size: 11px; cursor: pointer; text-decoration: none; }
        .primary:hover { background: var(--mainlight); }
        .panel { background: white; border: 1px solid var(--border); border-radius: 11px; padding: 18px; margin-bottom: 17px; }
        .formgrid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .field label { display: block; font-size: 11px; margin-bottom: 7px; color: var(--muted); }
        .field input, .field select { width: 100%; padding: 11px; border: 1px solid var(--border); border-radius: 7px; outline: none; font-family: inherit; background: white; font-size: 13px; }
        .field input:focus, .field select:focus { border-color: var(--mainlight); }
        .msg { padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; }
        .msg-success { background: #eaf3ec; color: #397449; }
        .msg-error { background: #f6e8e9; color: #a13e49; }
        .back-link { display: inline-block; margin-top: 15px; color: var(--main); text-decoration: none; font-size: 12px; }
        @media(max-width: 700px) { 
            .sidebar { width: 68px; padding: 12px 5px; } 
            .sidetitle, .text, .group, .divider { display: none; } 
            .link { justify-content: center; padding: 13px 5px; } 
            .main { margin-right: 68px; padding: 90px 12px 20px; } 
            .formgrid { grid-template-columns: 1fr; }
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
    <div class="sidetitle">مدیریت آموزشی</div>
    <details class="group" open>
        <summary><i class="fa-solid fa-graduation-cap"></i>مدیریت آموزشی</summary>
        <div class="submenu">
            <a href="students.php" class="link"><i class="fa-solid fa-user-graduate"></i> دانش‌آموزان</a>
            <a href="teachers.php" class="link"><i class="fa-solid fa-chalkboard-user"></i> معلمان</a>
            <a href="classes.php" class="link"><i class="fa-solid fa-school"></i> کلاس‌ها</a>
            <a href="subjects.php" class="link"><i class="fa-solid fa-book"></i> دروس</a>
            <a href="grades.php" class="link active"><i class="fa-solid fa-star"></i> نمرات</a>
            <a href="years.php" class="link"><i class="fa-solid fa-calendar-days"></i> سال تحصیلی</a>
        </div>
    </details>
    <div class="divider"></div>
    <a href="../logout.php" class="link" style="color: #ffb3b3;"><i class="fa-solid fa-right-from-bracket"></i><span class="text">خروج</span></a>
</aside>

<main class="main">
    <div class="pagehead">
        <div><h1><i class="fa-solid fa-plus"></i> ثبت نمره جدید</h1><p>ثبت نمره برای دانش‌آموز.</p></div>
        <a href="grades.php" style="text-decoration:none; padding:8px 12px; background:#f4eeee; color:var(--main); border-radius:5px;"><i class="fa-solid fa-arrow-right"></i> بازگشت</a>
    </div>

    <div class="panel">
        <?php if ($message): ?><div class="msg msg-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="msg msg-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="post" action="">
            <div class="formgrid">
                <div class="field"><label>دانش‌آموز *</label>
                    <select name="student_id" required>
                        <option value="">— انتخاب دانش‌آموز —</option>
                        <?php foreach ($students as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= ($_POST['student_id'] ?? '') == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field"><label>آزمون *</label>
                    <select name="assessment_id" required>
                        <option value="">— انتخاب آزمون —</option>
                        <?php foreach ($assessments as $a): ?>
                            <option value="<?= $a['id'] ?>" <?= ($_POST['assessment_id'] ?? '') == $a['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a['subject_name'] ?? '-') ?> - <?= htmlspecialchars($a['title']) ?> (از <?= $a['max_score'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field"><label>نمره *</label><input type="number" step="0.01" name="score" value="<?= htmlspecialchars($_POST['score'] ?? '') ?>" required></div>
                <div class="field"><label>معلم (ID)</label><input type="number" name="teacher_id" value="<?= htmlspecialchars($_POST['teacher_id'] ?? '1') ?>" placeholder="ID معلم"></div>
            </div>
            <button type="submit" class="primary" style="margin-top:15px;"><i class="fa-solid fa-floppy-disk"></i> ثبت نمره</button>
        </form>
        <a href="grades.php" class="back-link"><i class="fa-solid fa-arrow-right"></i> برگشت به لیست نمرات</a>
    </div>
</main>
</body>
</html>