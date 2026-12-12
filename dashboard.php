<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت هنرستان نیکان</title>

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

        .link,
        .group summary {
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
        .link.active,
        .group summary:hover {
            background: var(--mainlight);
            color: white;
        }

        .group {
            margin-bottom: 4px;
        }

        .group summary {
            list-style: none;
        }

        .group summary::-webkit-details-marker {
            display: none;
        }

        .group summary::after {
            content: "‹";
            margin-right: auto;
            font-size: 17px;
        }

        .group[open] summary::after {
            transform: rotate(-90deg);
        }

        .submenu {
            padding-right: 17px;
            margin: 3px 0 7px;
        }

        .submenu .link {
            font-size: 11px;
            padding: 9px 12px;
            color: #e4d6d8;
            border-right: 2px solid #a78389;
            border-radius: 0 5px 5px 0;
        }

        .divider {
            height: 1px;
            background: #ffffff25;
            margin: 12px 5px;
        }

        .main {
            margin-right: 235px;
            padding: 95px 25px 30px;
            min-height: 100vh;
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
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

        .stats {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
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

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 17px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 18px;
            margin-bottom: 17px;
            min-width: 0;
        }

        .title {
            color: var(--main);
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 17px;
        }

        .quickgrid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .quick {
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--main);
            padding: 17px 7px;
            text-align: center;
            background: #faf8f8;
            cursor: pointer;
            font-family: inherit;
            font-size: 11px;
        }

        .quick:hover {
            background: #f1e9ea;
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border-bottom: 1px solid #f1eded;
            padding: 13px 3px;
            font-size: 12px;
        }

        .row:last-child {
            border-bottom: none;
        }

        .tools {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 15px;
        }

        .search {
            width: 250px;
            max-width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-family: inherit;
            outline: none;
        }

        .search:focus {
            border-color: var(--mainlight);
        }

        .primary {
            border: 0;
            background: var(--main);
            color: white;
            border-radius: 7px;
            padding: 10px 16px;
            font-family: inherit;
            font-size: 11px;
            cursor: pointer;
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

        .status.waiting {
            background: #fff2df;
            color: #a36b24;
        }

        .status.off {
            background: #f6e8e9;
            color: #a13e49;
        }

        .small {
            background: #f4eeee;
            color: var(--main);
            border: 0;
            border-radius: 5px;
            padding: 6px 10px;
            cursor: pointer;
            font-family: inherit;
            font-size: 10px;
        }

        .formgrid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .field label {
            display: block;
            font-size: 11px;
            margin-bottom: 7px;
            color: var(--muted);
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid var(--border);
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            background: white;
        }

        @media(max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }

            .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 68px;
                padding: 12px 5px;
            }

            .sidetitle,
            .text,
            .group,
            .divider {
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

            .grid {
                grid-template-columns: 1fr;
            }

            .formgrid {
                grid-template-columns: 1fr;
            }

            .brandname {
                font-size: 11px;
            }
        }

        @media(max-width: 450px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .tools {
                align-items: stretch;
                flex-direction: column;
            }

            .search {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <header class="head">

        <div class="brand">
            <div class="logo">☺</div>

            <div class="brandname">
                هنرستان نیکان کاوه بناب
                <small>سامانه مدیریت آموزشی</small>
            </div>
        </div>

        <div class="profile">
            <div class="avatar">👤</div>
            <span>
                مدیر سیستم
                <br>
                <small>مدیر کل</small>
            </span>
        </div>

    </header>


    <aside class="sidebar">

        <div class="sidetitle">صفحات اصلی</div>

        <button class="link active" data-page="dashboard">
            <span class="text">داشبورد</span>
        </button>

        <div class="divider"></div>

        <div class="sidetitle">کاربران و امنیت</div>

        <button class="link" data-page="users">
            <span class="text">مدیریت کاربران</span>
        </button>

        <button class="link" data-page="roles">
            <span class="text">نقش‌ها و دسترسی‌ها</span>
        </button>

        <div class="divider"></div>

        <div class="sidetitle">مدیریت آموزشی</div>

        <details class="group">
            <summary>مدیریت آموزشی</summary>

            <div class="submenu">
                <button class="link" data-page="students">دانش‌آموزان</button>
                <button class="link" data-page="teachers">معلمان</button>
                <button class="link" data-page="classes">کلاس‌ها</button>
                <button class="link" data-page="subjects">دروس</button>
                <button class="link" data-page="grades">نمرات</button>
                <button class="link" data-page="years">سال تحصیلی</button>
            </div>
        </details>

        <div class="divider"></div>

        <div class="sidetitle">محتوا و فعالیت‌ها</div>

        <button class="link" data-page="news">
            <span class="text">اخبار و اطلاعیه‌ها</span>
        </button>

        <button class="link" data-page="projects">
            <span class="text">پروژه‌ها و دستاوردها</span>
        </button>

        <button class="link" data-page="articles">
            <span class="text">مقالات</span>
        </button>

        <button class="link" data-page="files">
            <span class="text">مدیریت فایل‌ها</span>
        </button>

        <div class="divider"></div>

        <button class="link" data-page="settings">
            <span class="text">تنظیمات سامانه</span>
        </button>

        <a href="logout.php" class="link">
            <span class="text">خروج از حساب</span>
        </a>

    </aside>


    <main class="main">


        <section class="page active" id="dashboard">

            <div class="pagehead">
                <div>
                    <h1>سلام مدیر</h1>
                    <p>به پنل مدیریت هنرستان نیکان خوش آمدید.</p>
                </div>
                <span>سال تحصیلی 1405 - 1406</span>
            </div>

            <div class="stats">

                <div class="card">
                    <div class="number">۲۸</div>
                    <div class="label">معلمان</div>
                </div>

                <div class="card">
                    <div class="number">۱۲۵۰</div>
                    <div class="label">دانش‌آموزان</div>
                </div>

                <div class="card">
                    <div class="number">۴۸</div>
                    <div class="label">کلاس‌ها</div>
                </div>

                <div class="card">
                    <div class="number">۲۵</div>
                    <div class="label">اخبار و اطلاعیه‌ها</div>
                </div>

                <div class="card">
                    <div class="number">۱۸</div>
                    <div class="label">پروژه‌ها</div>
                </div>

                <div class="card">
                    <div class="number">۷</div>
                    <div class="label">دستاوردها</div>
                </div>

            </div>

            <div class="grid">

                <div class="panel">
                    <div class="title">دسترسی سریع</div>

                    <div class="quickgrid">
                        <button class="quick" data-page="users">مدیریت کاربران</button>
                        <button class="quick" data-page="students">مدیریت دانش‌آموزان</button>
                        <button class="quick" data-page="teachers">مدیریت معلمان</button>
                        <button class="quick" data-page="news">ثبت خبر جدید</button>
                    </div>
                </div>

                <div class="panel">
                    <div class="title">وضعیت پروژه‌ها</div>

                    <div class="row">
                        <span>کل پروژه‌ها</span><strong>۱۸</strong>
                    </div>

                    <div class="row">
                        <span>منتشر شده</span><strong>۹</strong>
                    </div>

                    <div class="row">
                        <span>در انتظار تأیید</span><strong>۷</strong>
                    </div>

                    <div class="row">
                        <span>رد شده</span><strong>۲</strong>
                    </div>
                </div>

                <div class="panel">
                    <div class="title">آمار کلی سامانه</div>

                    <div class="row">
                        <span>تعداد کاربران</span><strong>۱۲۵۳</strong>
                    </div>

                    <div class="row">
                        <span>تعداد معلمان</span><strong>۲۸</strong>
                    </div>

                    <div class="row">
                        <span>تعداد دانش‌آموزان</span><strong>۱۲۵۰</strong>
                    </div>
                </div>

            </div>

            <div class="grid">

                <div class="panel">
                    <div class="title">آخرین فعالیت‌ها</div>

                    <div class="row">ثبت نمره توسط معلم احمدی <span>۱۲:۳۰</span></div>
                    <div class="row">تأیید پروژه توسط مدیر <span>۱۱:۴۵</span></div>
                    <div class="row">ایجاد خبر جدید <span>۱۰:۲۰</span></div>
                    <div class="row">ورود کاربر جدید <span>۰۹:۱۵</span></div>
                </div>

                <div class="panel">
                    <div class="title">اطلاعیه‌های مهم</div>

                    <div class="row">آغاز امتحانات نوبت اول</div>
                    <div class="row">برگزاری جلسه اولیا</div>
                </div>

            </div>

        </section>


        <section class="page" id="users">

            <div class="pagehead">
                <div>
                    <h1>مدیریت کاربران</h1>
                    <p>مشاهده و مدیریت حساب‌های کاربری سامانه.</p>
                </div>
                <button class="primary">+ افزودن کاربر</button>
            </div>

            <div class="stats">
                <div class="card">
                    <div class="label">کل کاربران</div>
                    <div class="number">۱۲۵۳</div>
                </div>
                <div class="card">
                    <div class="label">کاربران فعال</div>
                    <div class="number">۱۲۴۰</div>
                </div>
                <div class="card">
                    <div class="label">کاربران غیرفعال</div>
                    <div class="number">۱۳</div>
                </div>
            </div>

            <div class="panel">
                <div class="title">فهرست کاربران</div>

                <div class="tools">
                    <input class="search" type="text" placeholder="جست‌وجوی کاربر...">
                </div>

                <div class="tablewrap">
                    <table>
                        <tr>
                            <th>ردیف</th>
                            <th>نام و نام خانوادگی</th>
                            <th>نام کاربری</th>
                            <th>نقش</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>

                        <tr>
                            <td>۱</td>
                            <td>علی رضایی</td>
                            <td>admin</td>
                            <td>مدیر</td>
                            <td><span class="status">فعال</span></td>
                            <td><button class="small">ویرایش</button></td>
                        </tr>

                        <tr>
                            <td>۲</td>
                            <td>محمد احمدی</td>
                            <td>teacher01</td>
                            <td>معلم</td>
                            <td><span class="status">فعال</span></td>
                            <td><button class="small">ویرایش</button></td>
                        </tr>
                    </table>
                </div>
            </div>

        </section>


        <section class="page" id="roles">

            <div class="pagehead">
                <div>
                    <h1>مدیریت نقش‌ها و دسترسی‌ها</h1>
                    <p>تعریف نقش‌ها و مشخص کردن دسترسی کاربران.</p>
                </div>
                <button class="primary">+ افزودن نقش</button>
            </div>

            <div class="panel">
                <div class="title">فهرست نقش‌ها</div>

                <table>
                    <tr>
                        <th>نام نقش</th>
                        <th>توضیحات</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>

                    <tr>
                        <td>مدیر کل</td>
                        <td>مدیریت تمام بخش‌های سامانه</td>
                        <td><span class="status">فعال</span></td>
                        <td><button class="small">ویرایش</button></td>
                    </tr>

                    <tr>
                        <td>معلم</td>
                        <td>دسترسی به امکانات آموزشی</td>
                        <td><span class="status">فعال</span></td>
                        <td><button class="small">ویرایش</button></td>
                    </tr>

                    <tr>
                        <td>دانش‌آموز</td>
                        <td>مشاهده اطلاعات تحصیلی</td>
                        <td><span class="status">فعال</span></td>
                        <td><button class="small">ویرایش</button></td>
                    </tr>
                </table>
            </div>

            <div class="panel">
                <div class="title">مجوزهای سامانه</div>
                <div class="row">مشاهده اطلاعات</div>
                <div class="row">ثبت اطلاعات</div>
                <div class="row">ویرایش اطلاعات</div>
                <div class="row">حذف اطلاعات</div>
                <div class="row">مدیریت کاربران</div>
            </div>

        </section>


        <section class="page" id="students">

            <div class="pagehead">
                <div>
                    <h1>مدیریت دانش‌آموزان</h1>
                    <p>اطلاعات فردی و تحصیلی دانش‌آموزان.</p>
                </div>
                <button class="primary">+ ثبت دانش‌آموز</button>
            </div>

            <div class="panel">
                <div class="title">فهرست دانش‌آموزان</div>

                <input class="search" placeholder="جست‌وجوی دانش‌آموز...">

                <div class="tablewrap">
                    <table>
                        <tr>
                            <th>کد دانش‌آموزی</th>
                            <th>نام دانش‌آموز</th>
                            <th>پایه</th>
                            <th>رشته</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>

                        <tr>
                            <td>140301</td>
                            <td>علی رضایی</td>
                            <td>دهم</td>
                            <td>کامپیوتر</td>
                            <td><span class="status">فعال</span></td>
                            <td><button class="small">مشاهده</button></td>
                        </tr>

                        <tr>
                            <td>140302</td>
                            <td>امیر احمدی</td>
                            <td>یازدهم</td>
                            <td>برق</td>
                            <td><span class="status">فعال</span></td>
                            <td><button class="small">مشاهده</button></td>
                        </tr>
                    </table>
                </div>
            </div>

        </section>


        <section class="page" id="teachers">

            <div class="pagehead">
                <div>
                    <h1>مدیریت معلمان</h1>
                    <p>اطلاعات معلمان، تخصص‌ها و سوابق کاری.</p>
                </div>
                <button class="primary">+ افزودن معلم</button>
            </div>

            <div class="panel">
                <div class="title">فهرست معلمان</div>

                <table>
                    <tr>
                        <th>کد پرسنلی</th>
                        <th>نام معلم</th>
                        <th>تخصص</th>
                        <th>شماره تماس</th>
                        <th>وضعیت</th>
                    </tr>
                    <tr>
                        <td>1001</td>
                        <td>محمد احمدی</td>
                        <td>کامپیوتر</td>
                        <td>09120000000</td>
                        <td><span class="status">فعال</span></td>
                    </tr>
                </table>
            </div>

        </section>


        <section class="page" id="classes">

            <div class="pagehead">
                <div>
                    <h1>مدیریت کلاس‌ها</h1>
                    <p>اطلاعات کلاس‌ها و پایه‌های تحصیلی.</p>
                </div>
                <button class="primary">+ افزودن کلاس</button>
            </div>

            <div class="panel">
                <div class="title">فهرست کلاس‌ها</div>

                <table>
                    <tr>
                        <th>نام کلاس</th>
                        <th>پایه</th>
                        <th>رشته</th>
                        <th>سال تحصیلی</th>
                    </tr>
                    <tr>
                        <td>دهم کامپیوتر</td>
                        <td>دهم</td>
                        <td>کامپیوتر</td>
                        <td>۱۴۰۴-۱۴۰۵</td>
                    </tr>
                </table>
            </div>

        </section>


        <section class="page" id="subjects">

            <div class="pagehead">
                <div>
                    <h1>مدیریت دروس</h1>
                    <p>اطلاعات درس‌ها و پایه‌های مربوطه.</p>
                </div>
                <button class="primary">+ افزودن درس</button>
            </div>

            <div class="panel">
                <div class="title">فهرست دروس</div>

                <table>
                    <tr>
                        <th>نام درس</th>
                        <th>پایه</th>
                        <th>رشته</th>
                        <th>تعداد واحد</th>
                    </tr>
                    <tr>
                        <td>برنامه‌نویسی</td>
                        <td>دهم</td>
                        <td>کامپیوتر</td>
                        <td>۳</td>
                    </tr>
                </table>
            </div>

        </section>


        <section class="page" id="grades">

            <div class="pagehead">
                <div>
                    <h1>مدیریت نمرات</h1>
                    <p>مشاهده نمرات و وضعیت تحصیلی دانش‌آموزان.</p>
                </div>
                <button class="primary">+ ثبت نمره</button>
            </div>

            <div class="panel">
                <div class="title">فهرست نمرات</div>

                <table>
                    <tr>
                        <th>دانش‌آموز</th>
                        <th>درس</th>
                        <th>پایه</th>
                        <th>نمره</th>
                        <th>نوبت</th>
                    </tr>
                    <tr>
                        <td>علی رضایی</td>
                        <td>برنامه‌نویسی</td>
                        <td>دهم</td>
                        <td>۱۸</td>
                        <td>اول</td>
                    </tr>
                </table>
            </div>

        </section>


        <section class="page" id="years">

            <div class="pagehead">
                <div>
                    <h1>مدیریت سال تحصیلی</h1>
                    <p>تعریف و انتخاب سال تحصیلی فعال.</p>
                </div>
                <button class="primary">+ سال تحصیلی جدید</button>
            </div>

            <div class="panel">
                <div class="title">فهرست سال‌های تحصیلی</div>

                <table>
                    <tr>
                        <th>سال تحصیلی</th>
                        <th>وضعیت</th>
                    </tr>
                    <tr>
                        <td>۱۴۰۴-۱۴۰۵</td>
                        <td><span class="status">فعال</span></td>
                    </tr>
                    <tr>
                        <td>۱۴۰۳-۱۴۰۴</td>
                        <td><span class="status off">غیرفعال</span></td>
                    </tr>
                </table>
            </div>

        </section>


        <section class="page" id="news">

            <div class="pagehead">
                <div>
                    <h1>مدیریت اخبار و اطلاعیه‌ها</h1>
                    <p>ثبت و مدیریت محتوای هنرستان.</p>
                </div>
                <button class="primary">+ ثبت خبر جدید</button>
            </div>

            <div class="panel">
                <div class="title">فهرست اخبار و اطلاعیه‌ها</div>

                <table>
                    <tr>
                        <th>عنوان</th>
                        <th>نوع محتوا</th>
                        <th>تاریخ</th>
                        <th>وضعیت</th>
                    </tr>
                    <tr>
                        <td>آغاز امتحانات نوبت اول</td>
                        <td>اطلاعیه</td>
                        <td>۱۴۰۴/۰۹/۲۰</td>
                        <td><span class="status">منتشر شده</span></td>
                    </tr>
                </table>
            </div>

        </section>


        <section class="page" id="projects">

            <div class="pagehead">
                <div>
                    <h1>مدیریت پروژه‌ها و دستاوردها</h1>
                    <p>بررسی پروژه‌های ثبت‌شده.</p>
                </div>
                <button class="primary">+ افزودن پروژه</button>
            </div>

            <div class="panel">
                <div class="title">فهرست پروژه‌ها</div>

                <table>
                    <tr>
                        <th>عنوان پروژه</th>
                        <th>ثبت‌کننده</th>
                        <th>تاریخ</th>
                        <th>وضعیت</th>
                    </tr>
                    <tr>
                        <td>طراحی وب‌سایت</td>
                        <td>علی رضایی</td>
                        <td>۱۴۰۴/۰۹/۲۰</td>
                        <td><span class="status">منتشر شده</span></td>
                    </tr>
                    <tr>
                        <td>ربات هوشمند</td>
                        <td>امیر احمدی</td>
                        <td>۱۴۰۴/۰۹/۲۲</td>
                        <td><span class="status waiting">در انتظار تأیید</span></td>
                    </tr>
                </table>
            </div>

        </section>


        <section class="page" id="articles">

            <div class="pagehead">
                <div>
                    <h1>مدیریت مقالات</h1>
                    <p>مدیریت مقالات و نوشته‌های سامانه.</p>
                </div>
                <button class="primary">+ ثبت مقاله</button>
            </div>

            <div class="panel">
                <div class="title">فهرست مقالات</div>

                <table>
                    <tr>
                        <th>عنوان مقاله</th>
                        <th>نویسنده</th>
                        <th>دسته‌بندی</th>
                        <th>وضعیت</th>
                    </tr>
                    <tr>
                        <td>آموزش برنامه‌نویسی</td>
                        <td>محمد احمدی</td>
                        <td>آموزشی</td>
                        <td><span class="status">منتشر شده</span></td>
                    </tr>
                </table>
            </div>

        </section>


        <section class="page" id="files">

            <div class="pagehead">
                <div>
                    <h1>مدیریت فایل‌ها</h1>
                    <p>مشاهده فایل‌های بارگذاری‌شده.</p>
                </div>
                <button class="primary">+ بارگذاری فایل</button>
            </div>

            <div class="panel">
                <div class="title">فهرست فایل‌ها</div>

                <table>
                    <tr>
                        <th>نام فایل</th>
                        <th>نوع فایل</th>
                        <th>بارگذاری‌کننده</th>
                        <th>تاریخ</th>
                    </tr>
                    <tr>
                        <td>جزوه ریاضی.pdf</td>
                        <td>PDF</td>
                        <td>محمد احمدی</td>
                        <td>۱۴۰۴/۰۹/۲۰</td>
                    </tr>
                </table>
            </div>

        </section>


        <section class="page" id="settings">

            <div class="pagehead">
                <div>
                    <h1>تنظیمات سامانه</h1>
                    <p>مدیریت اطلاعات هنرستان.</p>
                </div>
            </div>

            <div class="panel">
                <div class="title">اطلاعات هنرستان</div>

                <div class="formgrid">

                    <div class="field">
                        <label>نام هنرستان</label>
                        <input type="text" value="هنرستان نیکان کاوه بناب">
                    </div>

                    <div class="field">
                        <label>نام مدیر</label>
                        <input type="text" placeholder="نام مدیر">
                    </div>

                    <div class="field">
                        <label>سال تحصیلی فعال</label>
                        <input type="text" value="۱۴۰۴-۱۴۰۵">
                    </div>

                    <div class="field">
                        <label>شماره تماس</label>
                        <input type="text" placeholder="شماره تماس">
                    </div>

                </div>
            </div>

        </section>

    </main>


    <script>
        let buttons = document.querySelectorAll('.link');
        let pages = document.querySelectorAll('.page');

        buttons.forEach(function(button) {

            button.addEventListener('click', function() {

                let pageid = this.getAttribute('data-page');

                pages.forEach(function(page) {
                    page.classList.remove('active');
                });

                buttons.forEach(function(btn) {
                    btn.classList.remove('active');
                });

                document.getElementById(pageid).classList.add('active');

                this.classList.add('active');

            });

        });

        let quick = document.querySelectorAll('.quick');

        quick.forEach(function(button) {

            button.addEventListener('click', function() {

                let pageid = this.getAttribute('data-page');

                pages.forEach(function(page) {
                    page.classList.remove('active');
                });

                buttons.forEach(function(btn) {
                    btn.classList.remove('active');
                });

                document.getElementById(pageid).classList.add('active');

                let menu = document.querySelector(
                    '.link[data-page="' + pageid + '"]'
                );

                if (menu) {
                    menu.classList.add('active');
                }

            });

        });
    </script>

</body>

</html>