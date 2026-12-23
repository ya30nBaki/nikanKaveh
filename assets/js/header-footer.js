// هدر و فوتر سایت
// هدر بر اساس وضعیت لاگین ساخته می‌شه


// ===== هدر (مهمان: دکمه ورود و ثبت‌نام) =====
function buildHeaderGuest(basePath) {
  return `
<header class="header">
  <a href="${basePath}index.php" class="logo">
    <img src="${basePath}assets/img/logo-white.svg" class="icon" alt="">
    <p>هنرستان <br>نیکان کاوه بناب</p>
  </a>

  <input type="checkbox" id="menu-btn">

  <div class="menu">
    <label for="menu-btn" class="close-btn"><img src="${basePath}assets/img/icons/white/close.svg" class="icon" alt="بستن"></label>

    <ul class="nav">
      <li><a href="${basePath}index.php"><img src="${basePath}assets/img/icons/white/home.svg" class="icon" alt=""> صفحه اصلی</a></li>
      <li><a href="${basePath}about.html">معرفی مدرسه</a></li>
      <li><a href="${basePath}reshte.html">رشته‌ها</a></li>
      <li><a href="${basePath}elan.php">اطلاعیه‌ها</a></li>
      <li><a href="${basePath}articles.php">مقالات</a></li>
      <li><a href="${basePath}gallery.html">گالری</a></li>
      <li><a href="${basePath}faq.html">سوالات متداول</a></li>
    </ul>

    <div class="header-btns">
      <a href="${basePath}login.php" class="btn-login"><img src="${basePath}assets/img/icons/white/user.svg" class="icon" alt=""> ورود</a>
      <a href="${basePath}signup.php" class="btn-signup">ثبت‌نام</a>
    </div>
  </div>

  <a href="${basePath}soon.html" class="search-btn"><img src="${basePath}assets/img/icons/white/search.svg" class="icon" alt="جستجو"></a>
  <label for="menu-btn" class="menu-icon"><img src="${basePath}assets/img/icons/white/menu.svg" class="icon" alt="منو"></label>

  <label for="menu-btn" class="overlay"></label>
</header>
`;
}


// ===== هدر (لاگین‌شده: آواتار + اسم + ایمیل + دکمه خروج) =====
function buildHeaderUser(name, email, basePath, panelUrl, panelTitle) {
  var initial = (name || '?').trim().charAt(0).toUpperCase();
  var safePanelUrl = panelUrl || (basePath + 'student/panel.php');
  var safePanelTitle = panelTitle || 'پنل کاربری';

  return `
<header class="header">
  <a href="${basePath}index.php" class="logo">
    <img src="${basePath}assets/img/logo-white.svg" class="icon" alt="">
    <p>هنرستان <br>نیکان کاوه بناب</p>
  </a>

  <input type="checkbox" id="menu-btn">

  <div class="menu">
    <label for="menu-btn" class="close-btn"><img src="${basePath}assets/img/icons/white/close.svg" class="icon" alt="بستن"></label>

    <ul class="nav">
      <li><a href="${basePath}index.php"><img src="${basePath}assets/img/icons/white/home.svg" class="icon" alt=""> صفحه اصلی</a></li>
      <li><a href="${basePath}about.html">معرفی مدرسه</a></li>
      <li><a href="${basePath}reshte.html">رشته‌ها</a></li>
      <li><a href="${basePath}elan.php">اطلاعیه‌ها</a></li>
      <li><a href="${basePath}articles.php">مقالات</a></li>
      <li><a href="${basePath}gallery.html">گالری</a></li>
      <li><a href="${basePath}faq.html">سوالات متداول</a></li>
    </ul>

    <div class="user-area">
      <a href="${safePanelUrl}" class="user-box" title="${safePanelTitle}">
        <span class="avatar">${initial}</span>
        <span class="user-info">
          <span class="user-name">${name || 'کاربر'}</span>
          <span class="user-email">${email || ''}</span>
        </span>
      </a>
      <a href="${basePath}logout.php" class="logout-btn" title="خروج از حساب">
        <img src="${basePath}assets/img/icons/white/close.svg" class="icon" alt="خروج">
      </a>
    </div>
  </div>

  <a href="${basePath}soon.html" class="search-btn"><img src="${basePath}assets/img/icons/white/search.svg" class="icon" alt="جستجو"></a>
  <label for="menu-btn" class="menu-icon"><img src="${basePath}assets/img/icons/white/menu.svg" class="icon" alt="منو"></label>

  <label for="menu-btn" class="overlay"></label>
</header>
`;
}


// ===== فوتر =====
function buildFooter(basePath) {
  return `
<footer class="footer">
  <div class="logo">
    <img src="${basePath}assets/img/logo-white.svg" class="icon" alt="">
    <p>هنرستان <br>نیکان کاوه بناب<br><small>آموزش، فناوری، موفقیت</small></p>
  </div>
  <div class="footer-links">
    <a href="${basePath}about.html">معرفی مدرسه</a> |
    <a href="${basePath}reshte.html">رشته‌ها</a> |
    <a href="${basePath}elan.php">اطلاعیه‌ها</a> |
    <a href="${basePath}articles.php">مقالات</a> |
    <a href="${basePath}gallery.html">گالری</a> |
    <a href="${basePath}faq.html">سوالات متداول</a> |
    <a href="${basePath}about.html#contact">تماس با ما</a>
  </div>
  <p>© تمامی حقوق محفوظ است.</p>
</footer>
`;
}


// ===== رندر =====
function renderHeaderAndFooter() {
  var scriptEl = document.querySelector('script[src*="header-footer.js"]');
  var scriptSrc = scriptEl ? scriptEl.getAttribute('src') : './assets/js/header-footer.js';
  var basePath = scriptSrc.replace('assets/js/header-footer.js', '');

  document.getElementById("header").innerHTML = buildHeaderGuest(basePath);
  document.getElementById("footer").innerHTML = buildFooter(basePath);

  fetch(basePath + 'session_info.php')
    .then(function (res) { return res.json(); })
    .then(function (data) {
      if (data.logged_in) {
        var panelUrl = basePath + (data.panel_url || 'student/panel.php');
        var panelTitle = data.is_admin ? 'پنل مدیریت' : 'پنل دانش‌آموز';
        document.getElementById("header").innerHTML = buildHeaderUser(data.name, data.email, basePath, panelUrl, panelTitle);
      }
      var page = location.pathname.split("/").pop();
      if (page === "") page = "index.php";
      var links = document.querySelectorAll(".nav a");
      for (var i = 0; i < links.length; i++) {
        var href = links[i].getAttribute("href");
        if (href === basePath + page || href === page) {
          links[i].classList.add("active");
        }
      }
    })
    .catch(function () {});
}

renderHeaderAndFooter();