<?php
session_start();
require_once 'assets/Admin/config.php';

$latestNews = $conn->query("SELECT id, title, content, published_at 
                            FROM news 
                            ORDER BY published_at DESC, id DESC 
                            LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);

$announcements = $conn->query("SELECT id, title, published_at 
                               FROM news 
                               ORDER BY published_at DESC, id DESC 
                               LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);

$isAdminUser = false;
if (isset($_SESSION['user_id'])) {
    $uid = (int) $_SESSION['user_id'];
    $stmtRole = $conn->prepare("SELECT u.role_id, r.name AS role_name FROM users u LEFT JOIN roles r ON r.id = u.role_id WHERE u.id = :id LIMIT 1");
    $stmtRole->execute([':id' => $uid]);
    $ur = $stmtRole->fetch(PDO::FETCH_ASSOC);
    if ($ur) {
        $roleName = trim((string) ($ur['role_name'] ?? ''));
        $isAdminUser = ((int) ($ur['role_id'] ?? 0) === 1);
        if ($roleName !== '') {
            $lower = function_exists('mb_strtolower') ? mb_strtolower($roleName, 'UTF-8') : strtolower($roleName);
            if (strpos($roleName, 'مدیر') !== false || strpos($lower, 'admin') !== false) {
                $isAdminUser = true;
            }
        }
        $_SESSION['user_role_id'] = $ur['role_id'] ?? null;
        $_SESSION['user_role_name'] = $roleName;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>هنرستان نیکان کاوه بناب | وب‌سایت رسمی</title>
  <meta name="description" content="وب‌سایت رسمی هنرستان نیکان کاوه بناب؛ مرجع معرفی هنرستان، رشته کامپیوتر، هنرجویان، دبیران، دستاوردها، پروژه‌های دانش‌آموزی، اخبار و منابع آموزشی.">
  <link rel="canonical" href="https://nikankaveh.ir/">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">

  <meta property="og:type" content="website">
  <meta property="og:locale" content="fa_IR">
  <meta property="og:site_name" content="هنرستان نیکان کاوه بناب">
  <meta property="og:title" content="هنرستان نیکان کاوه بناب | وب‌سایت رسمی">
  <meta property="og:description" content="وب‌سایت رسمی هنرستان نیکان کاوه بناب؛ مرجع معرفی هنرستان، رشته کامپیوتر، هنرجویان، دبیران، دستاوردها، پروژه‌های دانش‌آموزی، اخبار و منابع آموزشی.">
  <meta property="og:url" content="https://nikankaveh.ir/">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:title" content="هنرستان نیکان کاوه بناب | وب‌سایت رسمی">
  <meta name="twitter:description" content="هنرستان نیکان کاوه بناب؛ معرفی هنرستان، رشته کامپیوتر، هنرجویان، دبیران، دستاوردها، اخبار و منابع آموزشی.">

  <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>
  <div class="page">

    <div id="header"></div>

    <section class="hero">
      <div class="hero-text">
        <h1>هنرستان نیکان کاوه بناب <span>خوش آمدید!</span></h1>
        <p>آموزش فنی و حرفه‌ای و فناوری؛ رشته کامپیوتر، هنرجویان، دبیران و دستاوردها</p>
        <a href="about.html" class="btn">اطلاعات بیشتر <img src="./assets/img/icons/white/arrow.svg" class="icon" alt=""></a>
      </div>
      <div class="hero-img"></div>
    </section>

    <br>
    <div class="box" id="about">
      <h2 class="title"><img src="./assets/img/icons/book.svg" class="icon" alt=""> معرفی هنرستان نیکان کاوه بناب</h2>
      <p>این وب‌سایت، پایگاه رسمی هنرستان نیکان کاوه بناب است. در اینجا می‌توانید با رشته‌های تحصیلی هنرستان، از جمله رشته کامپیوتر، فعالیت‌های آموزشی و عملی، پروژه‌ها و دستاوردهای هنرجویان، دبیران و کادر آموزشی، منابع آموزشی و آخرین اخبار و رویدادهای هنرستان آشنا شوید.</p>
    </div>

    <div class="row">
      <div class="box elan">
        <div class="elan-text">
          <h3><img src="./assets/img/icons/white/elan.svg" class="icon" alt=""> اطلاعیه‌های مهم</h3>
          <ul>
            <?php if (count($announcements) > 0): ?>
              <?php foreach ($announcements as $a): ?>
                <li><?= htmlspecialchars($a['title']) ?><span>—</span></li>
              <?php endforeach; ?>
            <?php else: ?>
              <li>اطلاعیه‌های بعدی هنرستان در همین بخش منتشر می‌شود<span>—</span></li>
            <?php endif; ?>
          </ul>
        </div>
        <div class="elan-pic">
          <a href="elan.php" class="btn-white">مشاهده همه اطلاعیه‌ها</a>
        </div>
      </div>

      <div class="box">
        <h3 class="title"><img src="./assets/img/icons/bolt.svg" class="icon" alt=""> دسترسی سریع</h3>
        <div class="grid3">
          <a href="soon.html" class="item"><img src="./assets/img/icons/karname.svg" alt="">کارنامه و نمرات</a>
          <a href="soon.html" class="item"><img src="./assets/img/icons/barname.svg" alt="">برنامه کلاسی</a>
          <a href="soon.html" class="item"><img src="./assets/img/icons/taghvim.svg" alt="">تقویم آموزشی</a>
          <a href="faq.html" class="item"><img src="./assets/img/icons/soal.svg" alt="">سوالات متداول</a>
          <a href="elan.php" class="item"><img src="./assets/img/icons/elan.svg" alt="">اطلاعیه‌ها</a>
          <a href="gallery.html" class="item"><img src="./assets/img/icons/gallery.svg" alt="">گالری تصاویر</a>
        </div>
      </div>
    </div>

    <h2 class="big-title" id="reshte"><img src="./assets/img/icons/kolah.svg" class="icon" alt=""> لیست رشته‌های تحصیلی</h2>

    <div class="box reshte-ha">
      <div class="reshte"><img src="./assets/img/icons/book.svg" alt=""><h4>کامپیوتر </h4><a href="reshte.html" class="btn small">مشاهده جزئیات</a></div>
      <div class="reshte"><img src="./assets/img/icons/mashin.svg" alt=""><h4>مکانیک </h4><a href="soon.html" class="btn small">مشاهده جزئیات</a></div>
      <div class="reshte"><img src="./assets/img/icons/charkh.svg" alt=""><h4>ماشین ابزار </h4><a href="soon.html" class="btn small">مشاهده جزئیات</a></div>
      <div class="reshte"><img src="./assets/img/icons/chip.svg" alt=""><h4>الکترونیک </h4><a href="soon.html" class="btn small">مشاهده جزئیات</a></div>
    </div>

    <div class="row">
      <div class="box" id="services">
        <h3 class="title"><img src="./assets/img/icons/grid.svg" class="icon" alt=""> خدمات پرکاربرد</h3>
        <div class="grid3">
          <a href="signup.php" class="item"><img src="./assets/img/icons/sabtenam.svg" alt="">ثبت‌نام آنلاین</a>
          <a href="soon.html" class="item"><img src="./assets/img/icons/moshavere.svg" alt="">مشاوره تحصیلی</a>
          <a href="soon.html" class="item"><img src="./assets/img/icons/card.svg" alt="">پرداخت شهریه</a>
          <a href="profile.php" class="item"><img src="./assets/img/icons/user.svg" alt="">پروفایل کاربری</a>
<?php if (!empty($isAdminUser)): ?>
          <a href="assets/Admin/panel.php" class="item"><img src="./assets/img/icons/school.svg" alt="">پنل مدیریت</a>
<?php endif; ?>
          <a href="soon.html" class="item"><img src="./assets/img/icons/download.svg" alt="">دانلود فایل‌ها</a>
          <a href="faq.html" class="item"><img src="./assets/img/icons/soal.svg" alt="">سوالات متداول</a>
          <a href="about.html#contact" class="item"><img src="./assets/img/icons/mail.svg" alt="">ارتباط با مدیر</a>
          <a href="soon.html" class="item"><img src="./assets/img/icons/file.svg" alt="">ثبت درخواست</a>
          <a href="soon.html" class="item"><img src="./assets/img/icons/poshtibani.svg" alt="">پشتیبانی آنلاین</a>
        </div>
      </div>

      <div class="box" id="news">
        <div class="news-head">
          <h3 class="title"><img src="./assets/img/icons/news.svg" class="icon" alt=""> اخبار و اطلاعیه‌ها</h3>
          <a href="elan.php">مشاهده همه</a>
        </div>

        <?php if (count($latestNews) > 0): ?>
          <?php foreach ($latestNews as $n): ?>
            <div class="khabar">
              <img src="./assets/img/news1.jpg" alt="<?= htmlspecialchars($n['title']) ?>" loading="lazy">
              <div>
                <h4><?= htmlspecialchars($n['title']) ?></h4>
                <?php if (!empty($n['content'])): ?>
                  <p><?= htmlspecialchars(mb_substr(strip_tags($n['content']), 0, 100)) ?>...</p>
                <?php endif; ?>
                <small><img src="./assets/img/icons/date.svg" class="icon" alt=""> <?= htmlspecialchars($n['published_at'] ?? '-') ?></small>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="khabar">
            <div>
              <h4>هنوز خبری ثبت نشده است.</h4>
              <p>اخبار جدید هنرستان در این بخش منتشر می‌شود.</p>
            </div>
          </div>
        <?php endif; ?>

        <center><a href="elan.php" class="btn-border">مشاهده بیشتر</a></center>
      </div>
    </div>

    <div id="footer"></div>

  </div>

  <script src="./assets/js/header-footer.js"></script>
</body>

</html>