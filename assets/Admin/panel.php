<?php
require_once 'auth.php';

$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$activeUsers = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
$totalSchools = $conn->query("SELECT COUNT(*) FROM schools")->fetchColumn();
$totalRoles = $conn->query("SELECT COUNT(*) FROM roles")->fetchColumn();

$stmt = $conn->query("SELECT u.id, u.name, u.email, u.phone, u.status, u.created_at, s.name AS school_name, r.name AS role_name 
                      FROM users u 
                      LEFT JOIN schools s ON u.school_id = s.id
                      LEFT JOIN roles r ON u.role_id = r.id
                      ORDER BY u.created_at DESC LIMIT 5");
$recentUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

function statusLabel($status) {
    switch ($status) {
        case 'active':   return ['ÙØ¹Ø§Ù„', 'status'];
        case 'inactive': return ['ØºÛŒØ±ÙØ¹Ø§Ù„', 'status waiting'];
        case 'blocked':  return ['Ù…Ø³Ø¯ÙˆØ¯', 'status off'];
        default:         return [$status, 'status'];
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ù¾Ù†Ù„ Ù…Ø¯ÛŒØ±ÛŒØª | Ù‡Ù†Ø±Ø³ØªØ§Ù† Ù†ÛŒÚ©Ø§Ù† Ú©Ø§ÙˆÙ‡</title>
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
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
        .card { background: white; border: 1px solid var(--border); border-radius: 11px; padding: 17px 10px; text-align: center; }
        .number { color: var(--main); font-size: 23px; font-weight: 800; }
        .label { color: var(--muted); font-size: 11px; margin-top: 6px; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 15px; margin-bottom: 17px; }
        .panel { background: white; border: 1px solid var(--border); border-radius: 11px; padding: 18px; margin-bottom: 17px; min-width: 0; }
        .title { color: var(--main); font-weight: 700; font-size: 14px; margin-bottom: 17px; }
        .row { display: flex; align-items: center; justify-content: space-between; gap: 10px; border-bottom: 1px solid #f1eded; padding: 13px 3px; font-size: 12px; }
        .row:last-child { border-bottom: none; }
        .tablewrap { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 550px; }
        th { background: #f8f5f5; color: var(--main); font-weight: 600; font-size: 11px; padding: 13px 12px; text-align: right; white-space: nowrap; }
        td { border-bottom: 1px solid #f1eded; padding: 13px 12px; font-size: 11px; white-space: nowrap; }
        tr:last-child td { border-bottom: none; }
        .status { display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 10px; background: #eaf3ec; color: #397449; }
        .status.waiting { background: #fff2df; color: #a36b24; }
        .status.off { background: #f6e8e9; color: #a13e49; }
        .primary { display: inline-block; border: 0; background: var(--main); color: white; border-radius: 7px; padding: 10px 16px; font-family: inherit; font-size: 11px; cursor: pointer; text-decoration: none; }
        .primary:hover { background: var(--mainlight); }
        @media(max-width: 1200px) { .stats { grid-template-columns: repeat(3, 1fr); } .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media(max-width: 700px) { 
            .sidebar { width: 68px; padding: 12px 5px; } 
            .sidetitle, .text, .group, .divider { display: none; } 
            .link { justify-content: center; padding: 13px 5px; } 
            .main { margin-right: 68px; padding: 90px 12px 20px; } 
            .grid { grid-template-columns: 1fr; } 
            .pagehead { flex-direction: column; align-items: flex-start; }
        }
        @media(max-width: 450px) { .stats { grid-template-columns: repeat(2, 1fr); } }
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
    <a href="panel.php" class="link active"><i class="fa-solid fa-house"></i><span class="text">Ø¯Ø§Ø´Ø¨ÙˆØ±Ø¯</span></a>
    <div class="divider"></div>
    <div class="sidetitle">Ú©Ø§Ø±Ø¨Ø±Ø§Ù† Ùˆ Ø§Ù…Ù†ÛŒØª</div>
    <a href="users.php" class="link"><i class="fa-solid fa-users"></i><span class="text">Ù…Ø¯ÛŒØ±ÛŒØª Ú©Ø§Ø±Ø¨Ø±Ø§Ù†</span></a>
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
        <div><h1>Ø³Ù„Ø§Ù… <?= htmlspecialchars($_SESSION['user_name'] ?? 'Ù…Ø¯ÛŒØ±') ?></h1><p>Ø¨Ù‡ Ù¾Ù†Ù„ Ù…Ø¯ÛŒØ±ÛŒØª Ù‡Ù†Ø±Ø³ØªØ§Ù† Ù†ÛŒÚ©Ø§Ù† Ø®ÙˆØ´ Ø¢Ù…Ø¯ÛŒØ¯.</p></div>
        <div><i class="fa-solid fa-calendar-days"></i> <span>Ø³Ø§Ù„ ØªØ­ØµÛŒÙ„ÛŒ Û±Û´Û°Ûµ - Û±Û´Û°Û¶</span></div>
    </div>

    <div class="stats">
        <div class="card"><div class="number"><?= $totalUsers ?></div><div class="label">Ú©Ø§Ø±Ø¨Ø±Ø§Ù†</div></div>
        <div class="card"><div class="number"><?= $activeUsers ?></div><div class="label">Ú©Ø§Ø±Ø¨Ø±Ø§Ù† ÙØ¹Ø§Ù„</div></div>
        <div class="card"><div class="number"><?= $totalSchools ?></div><div class="label">Ù…Ø¯Ø§Ø±Ø³</div></div>
        <div class="card"><div class="number"><?= $totalRoles ?></div><div class="label">Ù†Ù‚Ø´â€ŒÙ‡Ø§</div></div>
    </div>

    <div class="panel">
        <div class="title"><i class="fa-solid fa-clock-rotate-left"></i> Ø¢Ø®Ø±ÛŒÙ† Ú©Ø§Ø±Ø¨Ø±Ø§Ù† Ø«Ø¨Øªâ€ŒÙ†Ø§Ù… Ø´Ø¯Ù‡</div>
        <div class="tablewrap">
            <table>
                <tr><th>#</th><th>Ù†Ø§Ù…</th><th>Ø§ÛŒÙ…ÛŒÙ„</th><th>Ù†Ù‚Ø´</th><th>ÙˆØ¶Ø¹ÛŒØª</th></tr>
                <?php if (count($recentUsers) > 0): ?>
                    <?php $i = 1; foreach ($recentUsers as $u): $st = statusLabel($u['status']); ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($u['name']) ?></td>
                            <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($u['role_name'] ?? '-') ?></td>
                            <td><span class="<?= $st[1] ?>"><?= $st[0] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center;">Ú©Ø§Ø±Ø¨Ø±ÛŒ ÛŒØ§ÙØª Ù†Ø´Ø¯.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</main>
</body>
</html>

