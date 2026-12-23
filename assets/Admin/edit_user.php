<?php
require_once 'auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: users.php?err=notfound'); exit; }

$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) { header('Location: users.php?err=notfound'); exit; }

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
        $error = 'ÙÛŒÙ„Ø¯Ù‡Ø§ÛŒ Ø§Ø¬Ø¨Ø§Ø±ÛŒ Ø±Ø§ Ù¾Ø± Ú©Ù†ÛŒØ¯.';
    } else {
        try {
            if ($password !== '') {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET school_id=:school_id, role_id=:role_id, name=:name, email=:email, phone=:phone, password=:password, status=:status WHERE id=:id");
                $stmt->execute([':school_id'=>$school_id, ':role_id'=>$role_id, ':name'=>$name, ':email'=>$email ?: null, ':phone'=>$phone ?: null, ':password'=>$hashed, ':status'=>$status, ':id'=>$id]);
            } else {
                $stmt = $conn->prepare("UPDATE users SET school_id=:school_id, role_id=:role_id, name=:name, email=:email, phone=:phone, status=:status WHERE id=:id");
                $stmt->execute([':school_id'=>$school_id, ':role_id'=>$role_id, ':name'=>$name, ':email'=>$email ?: null, ':phone'=>$phone ?: null, ':status'=>$status, ':id'=>$id]);
            }
            $message = 'Ú©Ø§Ø±Ø¨Ø± Ø¨Ø§ Ù…ÙˆÙÙ‚ÛŒØª ÙˆÛŒØ±Ø§ÛŒØ´ Ø´Ø¯.';
            $user['school_id'] = $school_id; $user['role_id'] = $role_id; $user['name'] = $name;
            $user['email'] = $email; $user['phone'] = $phone; $user['status'] = $status;
        } catch (PDOException $e) {
            $error = $e->getCode() == 23000 ? 'Ø§ÛŒÙ† Ø§ÛŒÙ…ÛŒÙ„ Ù‚Ø¨Ù„Ø§Ù‹ Ø«Ø¨Øª Ø´Ø¯Ù‡ Ø§Ø³Øª.' : 'Ø®Ø·Ø§: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ÙˆÛŒØ±Ø§ÛŒØ´ Ú©Ø§Ø±Ø¨Ø± | Ù‡Ù†Ø±Ø³ØªØ§Ù† Ù†ÛŒÚ©Ø§Ù† Ú©Ø§ÙˆÙ‡</title>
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
    <div class="brand">
        <div class="logo"><i class="fa-solid fa-graduation-cap"></i></div>
        <div class="brandname">Ù‡Ù†Ø±Ø³ØªØ§Ù† Ù†ÛŒÚ©Ø§Ù† Ú©Ø§ÙˆÙ‡ Ø¨Ù†Ø§Ø¨<small>Ø³Ø§Ù…Ø§Ù†Ù‡ Ù…Ø¯ÛŒØ±ÛŒØª Ø¢Ù…ÙˆØ²Ø´ÛŒ</small></div>
    </div>
    <div class="profile">
        <div class="avatar"><i class="fa-solid fa-user"></i></div>
        <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'Ù…Ø¯ÛŒØ±') ?><br><small>Ù…Ø¯ÛŒØ± Ú©Ù„</small></span>
    </div>
</header>

<aside class="sidebar">
    <div class="sidetitle">ØµÙØ­Ø§Øª Ø§ØµÙ„ÛŒ</div>
    <a href="panel.php" class="link"><i class="fa-solid fa-house"></i><span class="text">Ø¯Ø§Ø´Ø¨ÙˆØ±Ø¯</span></a>
    <div class="divider"></div>
    <div class="sidetitle">Ú©Ø§Ø±Ø¨Ø±Ø§Ù† Ùˆ Ø§Ù…Ù†ÛŒØª</div>
    <a href="users.php" class="link active"><i class="fa-solid fa-users"></i><span class="text">Ù…Ø¯ÛŒØ±ÛŒØª Ú©Ø§Ø±Ø¨Ø±Ø§Ù†</span></a>
    <a href="roles.php" class="link"><i class="fa-solid fa-user-shield"></i><span class="text">Ù†Ù‚Ø´â€ŒÙ‡Ø§ Ùˆ Ø¯Ø³ØªØ±Ø³ÛŒâ€ŒÙ‡Ø§</span></a>
    <div class="divider"></div>
    <div class="sidetitle">Ù…Ø¯ÛŒØ±ÛŒØª Ø¢Ù…ÙˆØ²Ø´ÛŒ</div>
    <details class="group">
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
        <div><h1><i class="fa-solid fa-user-pen"></i> ÙˆÛŒØ±Ø§ÛŒØ´ Ú©Ø§Ø±Ø¨Ø±</h1><p>Ø§Ø·Ù„Ø§Ø¹Ø§Øª Ú©Ø§Ø±Ø¨Ø± Â«<?= htmlspecialchars($user['name']) ?>Â» Ø±Ø§ ÙˆÛŒØ±Ø§ÛŒØ´ Ú©Ù†ÛŒØ¯.</p></div>
        <a href="users.php" style="text-decoration:none; padding:8px 12px; background:#f4eeee; color:var(--main); border-radius:5px;"><i class="fa-solid fa-arrow-right"></i> Ø¨Ø§Ø²Ú¯Ø´Øª</a>
    </div>

    <div class="panel">
        <?php if ($message): ?><div class="msg msg-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="msg msg-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="post" action="">
            <div class="formgrid">
                <div class="field"><label>Ù…Ø¯Ø±Ø³Ù‡ *</label>
                    <select name="school_id" required>
                        <option value="">â€” Ø§Ù†ØªØ®Ø§Ø¨ Ù…Ø¯Ø±Ø³Ù‡ â€”</option>
                        <?php foreach ($schools as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $user['school_id'] == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field"><label>Ù†Ù‚Ø´ *</label>
                    <select name="role_id" required>
                        <option value="">â€” Ø§Ù†ØªØ®Ø§Ø¨ Ù†Ù‚Ø´ â€”</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= $r['id'] ?>" <?= $user['role_id'] == $r['id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field"><label>Ù†Ø§Ù… Ùˆ Ù†Ø§Ù… Ø®Ø§Ù†ÙˆØ§Ø¯Ú¯ÛŒ *</label><input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required></div>
                <div class="field"><label>Ø§ÛŒÙ…ÛŒÙ„</label><input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>"></div>
                <div class="field"><label>Ù…ÙˆØ¨Ø§ÛŒÙ„</label><input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>"></div>
                <div class="field"><label>Ø±Ù…Ø² Ø¹Ø¨ÙˆØ± Ø¬Ø¯ÛŒØ¯ (Ø§Ø®ØªÛŒØ§Ø±ÛŒ)</label><input type="password" name="password" placeholder="Ø¨Ø±Ø§ÛŒ ØªØºÛŒÛŒØ± Ø±Ù…Ø²ØŒ Ø§ÛŒÙ†Ø¬Ø§ ÙˆØ§Ø±Ø¯ Ú©Ù†ÛŒØ¯"></div>
                <div class="field"><label>ÙˆØ¶Ø¹ÛŒØª</label>
                    <select name="status">
                        <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>ÙØ¹Ø§Ù„</option>
                        <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>ØºÛŒØ±ÙØ¹Ø§Ù„</option>
                        <option value="blocked" <?= $user['status'] === 'blocked' ? 'selected' : '' ?>>Ù…Ø³Ø¯ÙˆØ¯</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="primary" style="margin-top:15px;"><i class="fa-solid fa-floppy-disk"></i> Ø°Ø®ÛŒØ±Ù‡ ØªØºÛŒÛŒØ±Ø§Øª</button>
        </form>
        <a href="users.php" class="back-link"><i class="fa-solid fa-arrow-right"></i> Ø¨Ø±Ú¯Ø´Øª Ø¨Ù‡ Ù„ÛŒØ³Øª</a>
    </div>
</main>
</body>
</html>

