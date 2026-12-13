<?php
require_once __DIR__ . '/../includes/bootstrap_link.php';

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>افزودن تسک جدید | کاربان</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8f8fa;
            color: #252525;
            font-family: 'Vazirmatn', sans-serif;
        }

        a {
            text-decoration: none !important;
        }

        .page-container {
            max-width: 1150px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Header */

        .main-header {
            background: #fff;
            border: 1px solid #eeeeee;
            border-radius: 14px;
            padding: 14px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #252525;
            font-size: 23px;
            font-weight: 800;
        }

        .brand img {
            width: 43px;
            height: 43px;
            object-fit: cover;
            border-radius: 10px;
        }

        .brand span {
            color: #dc3545;
        }

        .header-link {
            color: #555;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .header-link:hover {
            color: #dc3545;
        }

        /* Hero */

        .hero {
            position: relative;
            overflow: hidden;
            min-height: 500px;
            border-radius: 17px;
            margin-bottom: 25px;
            padding: 42px;

            display: flex;
            align-items: center;

            background:
                    linear-gradient(
                            90deg,
                            rgba(120, 15, 30, .30),
                            rgba(190, 35, 55, .12)
                    ),
                    url('../images/karban.png');

            background-size: cover;
            background-position: center 45%;
            background-repeat: no-repeat;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 600px;
            color: #fff;
            text-shadow: 0 2px 8px rgba(0, 0, 0, .35);
        }
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 30px;
            padding: 6px 13px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 12px;
            line-height: 1.8;
        }

        .hero h1 span {
            color: #ffd5d9;
        }

        .hero p {
            font-size: 14px;
            color: #ffe9eb;
            line-height: 2;
            margin: 0;
        }

        /* Main Content */

        .content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 22px;
        }

        .task-card {
            background: #fff;
            border: 1px solid #eeeeee;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 5px 22px rgba(0,0,0,.035);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 10px;
        }

        .heading-icon {
            width: 48px;
            height: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fff0f1;
            color: #dc3545;
            border-radius: 12px;
            font-size: 23px;
        }

        .section-heading h2 {
            font-size: 21px;
            font-weight: 800;
            margin: 0;
        }

        .description {
            font-size: 13px;
            color: #888;
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 11px;
        }

        .task-input {
            width: 100%;
            min-height: 155px;
            resize: vertical;
            border: 1px solid #dedede;
            border-radius: 11px;
            padding: 16px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            background: #fff;
            transition: .2s;
        }

        .task-input:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 3px rgba(220,53,69,.09);
        }

        .form-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
            color: #888;
            font-size: 12px;
        }

        .submit-button {
            margin-top: 25px;
            padding: 12px 25px;
            border: none;
            border-radius: 9px;
            background: #dc3545;
            color: #fff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .submit-button:hover {
            background: #bd2636;
            transform: translateY(-2px);
        }

        /* Side Card */

        .side-card {
            background: #fff;
            border: 1px solid #eeeeee;
            border-radius: 16px;
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 5px 22px rgba(0,0,0,.035);
        }

        .side-card h3 {
            font-size: 21px;
            font-weight: 800;
            line-height: 1.8;
            color: #292929;
        }

        .side-card h3 span {
            color: #dc3545;
        }

        .side-card p {
            font-size: 13px;
            line-height: 2.2;
            color: #777;
        }

        .side-image {
            width: 100%;
            height: 180px;
            object-fit: contain;
            margin: 10px auto;
        }

        .side-note {
            border-right: 3px solid #dc3545;
            padding-right: 12px;
            color: #777;
            font-size: 12px;
            line-height: 2;
        }

        /* Responsive */

        @media (max-width: 768px) {
            .page-container {
                margin: 18px auto;
                padding: 0 12px;
            }

            .main-header {
                padding: 12px;
            }

            .brand {
                font-size: 19px;
            }

            .hero {
                padding: 27px 22px;
                min-height: 220px;
            }

            .hero h1 {
                font-size: 23px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .task-card,
            .side-card {
                padding: 22px;
            }

            .side-image {
                height: 140px;
            }
        }
    </style>
</head>

<body>


<div class="page-container">

    <!-- Header -->

    <header class="main-header">

        <a href="../index.php" class="brand">
            <div>کار<span>بان</span></div>
        </a>

        <a href="../index.php" class="header-link">
            <i class="bi bi-arrow-right"></i>
            بازگشت به داشبورد
        </a>

    </header>


    <!-- Hero Banner -->

    <section class="hero">

        <div class="hero-content">

            <span class="hero-label">
                <i class="bi bi-stars"></i>
                فضای مدیریت وظایف کاربان
            </span>

            <h1>
                هر روز یک قدم
                <span>بهتر از دیروز!</span>
            </h1>

            <p>
                کارهای مهمت را ثبت کن، برایشان برنامه داشته باش
                و با نظم بیشتری به اهدافت برس.
            </p>

        </div>

    </section>


    <!-- Main Content -->

    <main class="content-grid">

        <!-- Task Form -->

        <section class="task-card">

            <div class="section-heading">

                <div class="heading-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>

                <h2>افزودن تسک جدید</h2>

            </div>

            <p class="description">
                وظیفه جدیدت را وارد کن تا به فهرست کارهایت اضافه شود.
            </p>


            <form action="create-task-back-end.php" method="POST">

                <label for="taskBody" class="form-label">
                    <i class="bi bi-card-text text-danger"></i>
                    توضیحات وظیفه
                </label>

                <textarea
                        name="body"
                        id="taskBody"
                        class="task-input"
                        placeholder="مثلاً: تکمیل پروژه کاربان، مطالعه ریاضی و..."
                        minlength="3"
                        maxlength="1000"
                        required
                ></textarea>


                <div class="form-bottom">

                    <span>
                        <i class="bi bi-info-circle"></i>
                        حداقل ۳ کاراکتر
                    </span>

                    <span id="charCount">۰ / ۱۰۰۰</span>

                </div>


                <button type="submit" class="submit-button">
                    <i class="bi bi-plus-circle"></i>
                    ثبت تسک جدید
                </button>

            </form>

        </section>


        <!-- Side Information -->

        <aside class="side-card">

            <div>

                <h3>
                    قدم‌های کوچک،
                    <span>نتایج بزرگ!</span>
                </h3>

                <p>
                    برای رسیدن به اهداف بزرگ لازم نیست همه چیز را
                    یک‌روزه انجام بدهی. از یک وظیفه کوچک شروع کن.
                </p>

            </div>

            <img
                    src="../images/logo.jpeg"
                    alt="تصویر انگیزشی کاربان"
                    class="side-image"
            >

            <div class="side-note">
                هر وظیفه‌ای که ثبت می‌کنی،
                یک قدم به سمت پیشرفت است.
            </div>

        </aside>

    </main>

</div>


<script>
    const taskBody = document.getElementById('taskBody');
    const charCount = document.getElementById('charCount');

    taskBody.addEventListener('input', function () {
        charCount.textContent =
            this.value.length.toLocaleString('fa-IR') + ' / ۱۰۰۰';
    });
</script>

<?php require_once __DIR__ . '/../includes/bootstrap_js.php'; ?>

</body>
</html>
