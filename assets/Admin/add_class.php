<?php
require_once 'auth.php';

$message = '';
$error = '';

// Ú¯Ø±ÙØªÙ† Ø¯Ø§Ø¯Ù‡â€ŒÙ‡Ø§ÛŒ Ù„Ø§Ø²Ù… Ø¨Ø±Ø§ÛŒ dropdown
$academic_years = $conn->query("SELECT id, year FROM academic_years ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$grade_levels = $conn->query("SELECT id, name FROM grade_levels ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$fields = $conn->query("SELECT id, name FROM educational_fields ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $academic_year_id = $_POST['academic_year_id'] ?? '';
    $grade_level_id = $_POST['grade_level_id'] ?? '';
    $educational_field_id = $_POST['educational_field_id'] ?? null;

    if ($name === '' || $academic_year_id === '' || $grade_level_id === '') {
        $error = 'Ù„Ø·ÙØ§Ù‹ ÙÛŒÙ„Ø¯Ù‡Ø§ÛŒ Ø§Ø¬Ø¨Ø§Ø±ÛŒ (Ù†Ø§Ù… Ú©Ù„Ø§Ø³ØŒ Ø³Ø§Ù„ ØªØ­ØµÛŒÙ„ÛŒØŒ Ù¾Ø§ÛŒÙ‡) Ø±Ø§ Ù¾Ø± Ú©Ù†ÛŒØ¯.';
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO classes (name, academic_year_id, grade_level_id, educational_field_id) 
                                    VALUES (:name, :academic_year_id, :grade_level_id, :educational_field_id)");
            $stmt->execute([
                ':name' => $name,
                ':academic_year_id' => $academic_year_id,
                ':grade_level_id' => $grade_level_id,
                ':educational_field_id' => $educational_field_id ?: null,
            ]);
            $message = 'Ú©Ù„Ø§Ø³ Ø¨Ø§ Ù…ÙˆÙÙ‚ÛŒØª Ø§Ø¶Ø§ÙÙ‡ Ø´Ø¯.';
            $_POST = [];
        } catch (PDOException $e) {
            $error = 'Ø®Ø·Ø§ Ø¯Ø± Ø«Ø¨Øª: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ø§ÙØ²ÙˆØ¯Ù† Ú©Ù„Ø§Ø³ | Ù‡Ù†Ø±Ø³ØªØ§Ù† Ù†ÛŒÚ©Ø§Ù† Ú©Ø§ÙˆÙ‡</title>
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
        .group summary::after { content: "â€¹"; margin-right: auto; font-size: 17px; }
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
    <div class="brand"><div class="logo"><i class="fa-solid fa-graduation-cap"></i></div><div class="brandname">Ù‡Ù†Ø±Ø³ØªØ§Ù† Ù†ÛŒÚ©Ø§Ù† Ú©Ø§ÙˆÙ‡ Ø¨Ù†Ø§Ø¨<small>Ø³Ø§Ù…Ø§Ù†Ù‡ Ù…Ø¯ÛŒØ±ÛŒØª Ø¢Ù…ÙˆØ²Ø´ÛŒ</small></div></div>
    <div class="profile"><div class="avatar"><i class="fa-solid fa-user"></i></div><span><?= htmlspecialchars($_SESSION['user_name'] ?? 'Ù…Ø¯ÛŒØ±') ?><br><small>Ù…Ø¯ÛŒØ± Ú©Ù„</small></span></div>
</header>

<aside class="sidebar">
    <div class="sidetitle">ØµÙØ­Ø§Øª Ø§ØµÙ„ÛŒ</div>
    <a href="panel.php" class="link"><i class="fa-solid fa-house"></i><span class="text">Ø¯Ø§Ø´Ø¨ÙˆØ±Ø¯</span></a>
    <div class="divider"></div>
    <div class="sidetitle">Ú©Ø§Ø±Ø¨Ø±Ø§Ù† Ùˆ Ø§Ù…Ù†ÛŒØª</div>
    <a href="users.php" class="link"><i class="fa-solid fa-users"></i><span class="text">Ù…Ø¯ÛŒØ±ÛŒØª Ú©Ø§Ø±Ø¨Ø±Ø§Ù†</span></a>
    <a href="roles.php" class="link"><i class="fa-solid fa-user-shield"></i><span class="text">Ù†Ù‚Ø´â€ŒÙ‡Ø§</span></a>
    <div class="divider"></div>
    <div class="sidetitle">Ù…Ø¯ÛŒØ±ÛŒØª Ø¢Ù…ÙˆØ²Ø´ÛŒ</div>
    <details class="group" open>
        <summary><i class="fa-solid fa-graduation-cap"></i>Ù…Ø¯ÛŒØ±ÛŒØª Ø¢Ù…ÙˆØ²Ø´ÛŒ</summary>
        <div class="submenu">
            <a href="students.php" class="link"><i class="fa-solid fa-user-graduate"></i> Ø¯Ø§Ù†Ø´â€ŒØ¢Ù…ÙˆØ²Ø§Ù†</a>
            <a href="teachers.php" class="link"><i class="fa-solid fa-chalkboard-user"></i> Ù…Ø¹Ù„Ù…Ø§Ù†</a>
            <a href="classes.php" class="link"><i class="fa-solid fa-school"></i> Ú©Ù„Ø§Ø³â€ŒÙ‡Ø§</a>
            <a href="subjects.php" class="link"><i class="fa-solid fa-book"></i> Ø¯Ø±ÙˆØ³</a>
            <a href="grades.php" class="link"><i class="fa-solid fa-star"></i> Ù†Ù…Ø±Ø§Øª</a>
            <a href="years.php" class="link"><i class="fa-solid fa-calendar-days"></i> Ø³Ø§Ù„ ØªØ­ØµÛŒÙ„ÛŒ</a>
        </div>
    </details>
    <div class="divider"></div>
    <div class="sidetitle">Ù…Ø­ØªÙˆØ§ Ùˆ ÙØ¹Ø§Ù„ÛŒØªâ€ŒÙ‡Ø§</div>
    <a href="news.php" class="link"><i class="fa-solid fa-bullhorn"></i><span class="text">Ø§Ø®Ø¨Ø§Ø± Ùˆ Ø§Ø·Ù„Ø§Ø¹ÛŒÙ‡â€ŒÙ‡Ø§</span></a>
    <a href="../../soon.html" class="link"><i class="fa-solid fa-diagram-project"></i><span class="text">Ù¾Ø±ÙˆÚ˜Ù‡â€ŒÙ‡Ø§</span></a>
    <a href="articles.php" class="link"><i class="fa-solid fa-newspaper"></i><span class="text">Ù…Ù‚Ø§Ù„Ø§Øª</span></a>
    <a href="../../soon.html" class="link"><i class="fa-solid fa-folder-open"></i><span class="text">Ù…Ø¯ÛŒØ±ÛŒØª ÙØ§ÛŒÙ„â€ŒÙ‡Ø§</span></a>
    <div class="divider"></div>
    <a href="../../soon.html" class="link"><i class="fa-solid fa-gear"></i><span class="text">ØªÙ†Ø¸ÛŒÙ…Ø§Øª Ø³Ø§Ù…Ø§Ù†Ù‡</span></a>
    <a href="../../logout.php" class="link" style="color: #ffb3b3;"><i class="fa-solid fa-right-from-bracket"></i><span class="text">Ø®Ø±ÙˆØ¬ Ø§Ø² Ø­Ø³Ø§Ø¨</span></a>
</aside>

<main class="main">
    <div class="pagehead">
        <div><h1><i class="fa-solid fa-plus"></i> Ø§ÙØ²ÙˆØ¯Ù† Ú©Ù„Ø§Ø³ Ø¬Ø¯ÛŒØ¯</h1><p>Ø«Ø¨Øª Ú©Ù„Ø§Ø³ Ø¬Ø¯ÛŒØ¯ Ø¯Ø± Ø³Ø§Ù…Ø§Ù†Ù‡.</p></div>
        <a href="classes.php" style="text-decoration:none; padding:8px 12px; background:#f4eeee; color:var(--main); border-radius:5px;"><i class="fa-solid fa-arrow-right"></i> Ø¨Ø§Ø²Ú¯Ø´Øª</a>
    </div>

    <div class="panel">
        <?php if ($message): ?><div class="msg msg-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="msg msg-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="post" action="">
            <div class="formgrid">
                <div class="field"><label>Ù†Ø§Ù… Ú©Ù„Ø§Ø³ *</label><input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required></div>
                
                <div class="field"><label>Ø³Ø§Ù„ ØªØ­ØµÛŒÙ„ÛŒ *</label>
                    <select name="academic_year_id" required>
                        <option value="">â€” Ø§Ù†ØªØ®Ø§Ø¨ Ø³Ø§Ù„ â€”</option>
                        <?php foreach ($academic_years as $ay): ?>
                            <option value="<?= $ay['id'] ?>" <?= ($_POST['academic_year_id'] ?? '') == $ay['id'] ? 'selected' : '' ?>><?= htmlspecialchars($ay['year']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field"><label>Ù¾Ø§ÛŒÙ‡ *</label>
                    <select name="grade_level_id" required>
                        <option value="">â€” Ø§Ù†ØªØ®Ø§Ø¨ Ù¾Ø§ÛŒÙ‡ â€”</option>
                        <?php foreach ($grade_levels as $gl): ?>
                            <option value="<?= $gl['id'] ?>" <?= ($_POST['grade_level_id'] ?? '') == $gl['id'] ? 'selected' : '' ?>><?= htmlspecialchars($gl['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field"><label>Ø±Ø´ØªÙ‡ (Ø§Ø®ØªÛŒØ§Ø±ÛŒ)</label>
                    <select name="educational_field_id">
                        <option value="">â€” Ø§Ù†ØªØ®Ø§Ø¨ Ø±Ø´ØªÙ‡ â€”</option>
                        <?php foreach ($fields as $f): ?>
                            <option value="<?= $f['id'] ?>" <?= ($_POST['educational_field_id'] ?? '') == $f['id'] ? 'selected' : '' ?>><?= htmlspecialchars($f['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="primary" style="margin-top:15px;"><i class="fa-solid fa-floppy-disk"></i> Ø«Ø¨Øª Ú©Ù„Ø§Ø³</button>
        </form>
        <a href="classes.php" class="back-link"><i class="fa-solid fa-arrow-right"></i> Ø¨Ø±Ú¯Ø´Øª Ø¨Ù‡ Ù„ÛŒØ³Øª Ú©Ù„Ø§Ø³â€ŒÙ‡Ø§</a>
    </div>
</main>
</body>
</html>

