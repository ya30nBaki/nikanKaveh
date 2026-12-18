<?php
require_once 'assets/Admin/config.php';

// گرفتن مقالات منتشرشده (جدیدترین اول)
$articles = $conn->query("SELECT id, title, content, author, category, created_at 
                          FROM articles 
                          WHERE status = 'published'
                          ORDER BY created_at DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>مقالات | هنرستان نیکان کاوه بناب</title>
  <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
  <div class="page">

    <div id="header"></div>

    <div class="page-head">
      <h1><img src="./assets/img/icons/white/news.svg" class="icon" alt=""> مقالات</h1>
      <p>آخرین مقالات و نوشته‌های هنرستان</p>
    </div>

    <div class="box section">

      <?php if (count($articles) > 0): ?>
        <?php foreach ($articles as $a): ?>
          <div class="elan-item">
            <h4>
              <?= htmlspecialchars($a['title']) ?>
              <?php if (!empty($a['category'])): ?>
                <span class="tag tag-light"><?= htmlspecialchars($a['category']) ?></span>
              <?php endif; ?>
            </h4>
            <?php if (!empty($a['content'])): ?>
              <p><?= nl2br(htmlspecialchars($a['content'])) ?></p>
            <?php endif; ?>
            <small>
              <img src="./assets/img/icons/date.svg" alt="">
              <?= htmlspecialchars($a['created_at'] ?? '-') ?>
              <?php if (!empty($a['author'])): ?>
                | نویسنده: <?= htmlspecialchars($a['author']) ?>
              <?php endif; ?>
            </small>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="elan-item">
          <p>هنوز مقاله‌ای ثبت نشده است.</p>
        </div>
      <?php endif; ?>

    </div>

    <div id="footer"></div>

  </div>

  <script src="./assets/js/header-footer.js"></script>
</body>
</html>