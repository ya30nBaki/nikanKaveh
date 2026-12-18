<?php
require_once 'assets/Admin/config.php';

// گرفتن همه اخبار (جدیدترین اول)
$news = $conn->query("SELECT n.id, n.title, n.content, n.published_at, s.name AS school_name 
                      FROM news n 
                      LEFT JOIN schools s ON n.school_id = s.id
                      ORDER BY n.published_at DESC, n.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>اخبار و اطلاعیه‌ها | هنرستان نیکان کاوه بناب</title>
  <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
  <div class="page">
    <div id="header"></div>

    <div class="page-head">
      <h1><img src="./assets/img/icons/white/elan.svg" class="icon" alt=""> اخبار و اطلاعیه‌ها</h1>
      <p>آخرین اخبار و رویدادهای هنرستان</p>
    </div>

    <div class="box section">
      <?php if (count($news) > 0): ?>
        <?php foreach ($news as $n): ?>
          <div class="elan-item">
            <h4><?= htmlspecialchars($n['title']) ?></h4>
            <?php if (!empty($n['content'])): ?>
              <p><?= nl2br(htmlspecialchars($n['content'])) ?></p>
            <?php endif; ?>
            <small>
              <img src="./assets/img/icons/date.svg" alt="">
              <?= htmlspecialchars($n['published_at'] ?? '-') ?>
              <?php if (!empty($n['school_name'])): ?>
                | مدرسه: <?= htmlspecialchars($n['school_name']) ?>
              <?php endif; ?>
            </small>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="elan-item">
          <p>هنوز خبری ثبت نشده است.</p>
        </div>
      <?php endif; ?>
    </div>

    <div id="footer"></div>
  </div>

  <script src="./assets/js/header-footer.js"></script>
</body>
</html>