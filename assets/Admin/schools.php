<?php
require_once 'auth.php';

$sql = "SELECT s.id, s.name, s.address, s.phone, s.email,
        (SELECT COUNT(*) FROM users u WHERE u.school_id = s.id) AS user_count
        FROM schools s 
        ORDER BY s.id DESC";

$schools = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
$totalSchools = count($schools);
$totalUsersInSchools = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ù…Ø¯ÛŒØ±ÛŒØª Ù…Ø¯Ø§Ø±Ø³ | Ù†ÛŒÚ©Ø§Ù† Ú©Ø§ÙˆÙ‡</title>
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

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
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

        @media(max-width: 1200px) {
            .stats {
                grid-template-columns: 1fr;
            }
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

            .pagehead {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    <header class="head">
        <div class="brand">
            <div class="logo">â˜º</div>
            <div class="brandname">Ù‡Ù†Ø±Ø³ØªØ§Ù† Ù†ÛŒÚ©Ø§Ù† Ú©Ø§ÙˆÙ‡ Ø¨Ù†Ø§Ø¨<small>Ø³Ø§Ù…Ø§Ù†Ù‡ Ù…Ø¯ÛŒØ±ÛŒØª</small></div>
        </div>
        <div class="profile">
            <div class="avatar">ðŸ‘¤</div>
            <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'Ù…Ø¯ÛŒØ±') ?><br><small>Ù…Ø¯ÛŒØ± Ø³ÛŒØ³ØªÙ…</small></span>
        </div>
    </header>

    <aside class="sidebar">
        <div class="sidetitle">ØµÙØ­Ø§Øª Ø§ØµÙ„ÛŒ</div>
        <a href="panel.php" class="link"><span class="text">Ø¯Ø§Ø´Ø¨ÙˆØ±Ø¯</span></a>

        <div class="sidetitle">Ù…Ø¯ÛŒØ±ÛŒØª</div>
        <a href="users.php" class="link"><span class="text">Ù…Ø¯ÛŒØ±ÛŒØª Ú©Ø§Ø±Ø¨Ø±Ø§Ù†</span></a>
        <a href="schools.php" class="link active"><span class="text">Ù…Ø¯Ø§Ø±Ø³</span></a>
        <a href="roles.php" class="link"><span class="text">Ù†Ù‚Ø´â€ŒÙ‡Ø§</span></a>

        <a href="../../logout.php" class="link" style="margin-top: 20px; color: #ffb3b3;"><span class="text">Ø®Ø±ÙˆØ¬ Ø§Ø² Ø­Ø³Ø§Ø¨</span></a>
    </aside>

    <main class="main">

        <div class="pagehead">
            <div>
                <h1>Ù…Ø¯ÛŒØ±ÛŒØª Ù…Ø¯Ø§Ø±Ø³</h1>
                <p>Ù…Ø´Ø§Ù‡Ø¯Ù‡ Ùˆ Ù…Ø¯ÛŒØ±ÛŒØª Ù…Ø¯Ø§Ø±Ø³ Ø³Ø§Ù…Ø§Ù†Ù‡.</p>
            </div>
            <a href="add_school.php" class="primary">+ Ø§ÙØ²ÙˆØ¯Ù† Ù…Ø¯Ø±Ø³Ù‡</a>
        </div>

        <div class="stats">
            <div class="card">
                <div class="number"><?= $totalSchools ?></div>
                <div class="label">ØªØ¹Ø¯Ø§Ø¯ Ú©Ù„ Ù…Ø¯Ø§Ø±Ø³</div>
            </div>
            <div class="card">
                <div class="number"><?= $totalUsersInSchools ?></div>
                <div class="label">Ú©Ù„ Ú©Ø§Ø±Ø¨Ø±Ø§Ù† Ù…Ø¯Ø§Ø±Ø³</div>
            </div>
        </div>

        <div class="panel">
            <div class="title">ÙÙ‡Ø±Ø³Øª Ù…Ø¯Ø§Ø±Ø³</div>
            <div class="tablewrap">
                <table>
                    <tr>
                        <th>#</th>
                        <th>Ù†Ø§Ù… Ù…Ø¯Ø±Ø³Ù‡</th>
                        <th>Ø¢Ø¯Ø±Ø³</th>
                        <th>ØªÙ„ÙÙ†</th>
                        <th>Ø§ÛŒÙ…ÛŒÙ„</th>
                        <th>ØªØ¹Ø¯Ø§Ø¯ Ú©Ø§Ø±Ø¨Ø±Ø§Ù†</th>
                    </tr>
                    <?php if (count($schools) > 0): ?>
                        <?php $i = 1;
                        foreach ($schools as $s): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($s['name']) ?></td>
                                <td><?= htmlspecialchars($s['address'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($s['phone'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($s['email'] ?? '-') ?></td>
                                <td><span class="status"><?= $s['user_count'] ?> Ú©Ø§Ø±Ø¨Ø±</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center;">Ù‡ÛŒÚ† Ù…Ø¯Ø±Ø³Ù‡â€ŒØ§ÛŒ Ø«Ø¨Øª Ù†Ø´Ø¯Ù‡ Ø§Ø³Øª.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

    </main>

</body>

</html>
