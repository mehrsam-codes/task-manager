<?php

session_start();

require_once __DIR__ . '/../core/autoload.php';

// این صفحه فعلاً فقط نمایشی است؛ منطق پرداخت را بعداً در بک‌اند اضافه کنید.
// دکمه‌ها به pages/checkout.php?plan=... می‌روند (آدرس را متناسب با پروژه تغییر دهید).

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تعرفه‌ها و پرداخت | کاربان</title>

    <?php include __DIR__ . '/../includes/bootstrap_link.php'; ?>

    <style>

        :root {
            --primary: #dc3545;
            --primary-dark: #bd2636;
            --primary-soft: #fff1f2;
            --success: #239653;
            --text: #1f2330;
            --text-muted: #8a8f9c;
            --border: #ececf0;
            --surface: #ffffff;
            --bg: #f6f7fb;
            --shadow-sm: 0 2px 10px rgba(20, 24, 40, .04);
            --shadow-md: 0 14px 34px rgba(20, 24, 40, .10);
        }

        body {
            background: var(--bg);
            font-family: 'Vazirmatn', Tahoma, sans-serif;
            color: var(--text);
            line-height: 1.8;
        }

        .pricing-page {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 16px 80px;
        }

        /* ---------- Hero ---------- */

        .hero {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 30px;
            margin: 40px 0 50px;
            padding: 40px;
            border-radius: 26px;
            background:
                radial-gradient(circle at 15% 20%, rgba(255, 255, 255, .18), transparent 40%),
                linear-gradient(135deg, #e5384a 0%, #b81f30 100%);
            color: #fff;
            overflow: hidden;
            position: relative;
            box-shadow: 0 20px 50px rgba(184, 31, 48, .28);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, .18);
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 12px;
            margin-bottom: 14px;
        }

        .hero h1 {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.6;
            margin: 0 0 12px;
        }

        .hero p {
            font-size: 15px;
            opacity: .92;
            margin: 0 0 22px;
            max-width: 460px;
        }

        .hero-points {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            font-size: 13px;
        }

        .hero-points span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .hero-art svg {
            width: 100%;
            height: auto;
            display: block;
            filter: drop-shadow(0 18px 24px rgba(0, 0, 0, .18));
            animation: float 5s ease-in-out infinite;
        }

        /* ---------- Billing toggle ---------- */

        .billing-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin-bottom: 38px;
            font-size: 14px;
        }

        .billing-toggle .label-active {
            font-weight: 700;
            color: var(--text);
        }

        .billing-toggle .label-idle {
            color: var(--text-muted);
        }

        .switch {
            position: relative;
            width: 54px;
            height: 30px;
            border: none;
            border-radius: 999px;
            background: #d9dbe2;
            cursor: pointer;
            transition: background .25s;
            padding: 0;
        }

        .switch::after {
            content: "";
            position: absolute;
            top: 3px;
            right: 3px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .2);
            transition: transform .25s;
        }

        .switch.is-yearly {
            background: var(--primary);
        }

        .switch.is-yearly::after {
            transform: translateX(-24px);
        }

        .save-chip {
            background: #e8f8ef;
            color: var(--success);
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
        }

        /* ---------- Plans ---------- */

        .plans {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            align-items: stretch;
        }

        .plan-card {
            position: relative;
            display: flex;
            flex-direction: column;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 32px 28px 28px;
            box-shadow: var(--shadow-sm);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .plan-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
        }

        .plan-card.featured {
            border: 2px solid var(--primary);
            box-shadow: 0 18px 44px rgba(220, 53, 69, .18);
            transform: scale(1.03);
        }

        .plan-card.featured:hover {
            transform: scale(1.03) translateY(-6px);
        }

        .popular-tag {
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 18px;
            border-radius: 999px;
            white-space: nowrap;
            box-shadow: 0 6px 14px rgba(220, 53, 69, .3);
        }

        .plan-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
            background: var(--primary-soft);
            color: var(--primary);
        }

        .plan-card.featured .plan-icon {
            background: var(--primary);
            color: #fff;
        }

        .plan-name {
            font-size: 20px;
            font-weight: 800;
            margin: 0 0 4px;
        }

        .plan-desc {
            font-size: 13px;
            color: var(--text-muted);
            min-height: 46px;
            margin: 0 0 18px;
        }

        .plan-price {
            display: flex;
            align-items: baseline;
            gap: 6px;
            margin-bottom: 4px;
        }

        .plan-price .amount {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.2;
        }

        .plan-price .unit {
            font-size: 13px;
            color: var(--text-muted);
        }

        .plan-billing-note {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 22px;
            min-height: 20px;
        }

        .plan-btn {
            display: block;
            text-align: center;
            padding: 13px 18px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none !important;
            border: 1.5px solid var(--primary);
            color: var(--primary) !important;
            background: #fff;
            transition: all .22s ease;
        }

        .plan-btn:hover {
            background: var(--primary-soft);
        }

        .plan-card.featured .plan-btn {
            background: var(--primary);
            color: #fff !important;
            box-shadow: 0 8px 18px rgba(220, 53, 69, .28);
        }

        .plan-card.featured .plan-btn:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .plan-features {
            list-style: none;
            padding: 0;
            margin: 24px 0 0;
            border-top: 1px dashed var(--border);
            padding-top: 20px;
        }

        .plan-features li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 14px;
            padding: 6px 0;
        }

        .plan-features i {
            color: var(--success);
            font-size: 17px;
            margin-top: 2px;
        }

        .plan-features li.off {
            color: #b4b8c2;
        }

        .plan-features li.off i {
            color: #cfd2da;
        }

        .plan-features strong {
            color: var(--primary);
        }

        /* ---------- Trust strip ---------- */

        .trust {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin: 54px 0;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px 18px;
            box-shadow: var(--shadow-sm);
        }

        .trust-item i {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 20px;
        }

        .trust-item b {
            display: block;
            font-size: 14px;
        }

        .trust-item span {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ---------- Compare table ---------- */

        .section-title {
            text-align: center;
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 6px;
        }

        .section-sub {
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
            margin-bottom: 26px;
        }

        .compare-wrap {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            overflow-x: auto;
        }

        .compare {
            width: 100%;
            min-width: 560px;
            border-collapse: collapse;
            font-size: 14px;
        }

        .compare th,
        .compare td {
            padding: 15px 18px;
            text-align: center;
            border-bottom: 1px solid #f1f2f6;
        }

        .compare th:first-child,
        .compare td:first-child {
            text-align: right;
            font-weight: 600;
        }

        .compare thead th {
            background: #fafbfc;
            font-weight: 800;
        }

        .compare tbody tr:last-child td {
            border-bottom: none;
        }

        .compare .yes {
            color: var(--success);
            font-size: 18px;
        }

        .compare .no {
            color: #cfd2da;
            font-size: 18px;
        }

        .compare .hl {
            background: #fffafa;
        }

        /* ---------- Payment banner ---------- */

        .pay-banner {
            display: grid;
            grid-template-columns: 1fr 260px;
            align-items: center;
            gap: 24px;
            margin: 54px 0;
            padding: 32px 36px;
            border-radius: 22px;
            background: var(--surface);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }

        .pay-banner h3 {
            font-size: 20px;
            font-weight: 800;
            margin: 0 0 8px;
        }

        .pay-banner p {
            color: var(--text-muted);
            font-size: 14px;
            margin: 0 0 16px;
        }

        .pay-methods {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .pay-methods span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #f5f6f9;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 13px;
        }

        .pay-art svg {
            width: 100%;
            height: auto;
            display: block;
        }

        /* ---------- FAQ ---------- */

        .faq {
            max-width: 760px;
            margin: 0 auto;
        }

        .faq details {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            margin-bottom: 10px;
            padding: 0 20px;
            box-shadow: var(--shadow-sm);
            transition: border-color .2s;
        }

        .faq details[open] {
            border-color: #f1b9bf;
        }

        .faq summary {
            list-style: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 0;
            font-weight: 700;
            font-size: 15px;
        }

        .faq summary::-webkit-details-marker {
            display: none;
        }

        .faq summary::after {
            content: "+";
            font-size: 22px;
            line-height: 1;
            color: var(--primary);
            transition: transform .25s;
        }

        .faq details[open] summary::after {
            transform: rotate(45deg);
        }

        .faq details p {
            margin: 0;
            padding: 0 0 18px;
            font-size: 14px;
            color: #555;
        }

        .plan-btn:focus-visible,
        .switch:focus-visible,
        .faq summary:focus-visible {
            outline: 3px solid rgba(220, 53, 69, .3);
            outline-offset: 2px;
        }

        /* ---------- Animations ---------- */

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .plan-card {
            animation: fadeUp .5s ease both;
        }

        .plan-card:nth-child(2) { animation-delay: .08s; }
        .plan-card:nth-child(3) { animation-delay: .16s; }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }

        /* ---------- Responsive ---------- */

        @media (max-width: 991px) {

            .plans {
                grid-template-columns: 1fr;
                max-width: 440px;
                margin: 0 auto;
            }

            .plan-card.featured,
            .plan-card.featured:hover {
                transform: none;
            }

            .plan-card.featured {
                order: -1;
            }

            .trust {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 767px) {

            .hero {
                grid-template-columns: 1fr;
                padding: 28px 22px;
                margin-top: 24px;
            }

            .hero h1 {
                font-size: 24px;
            }

            .hero-art {
                max-width: 300px;
                margin: 0 auto;
            }

            .pay-banner {
                grid-template-columns: 1fr;
                padding: 24px 20px;
            }

            .pay-art {
                max-width: 220px;
                margin: 0 auto;
                order: -1;
            }

        }

        @media (max-width: 480px) {

            .trust {
                grid-template-columns: 1fr;
            }

            .billing-toggle {
                flex-wrap: wrap;
            }

        }

    </style>

</head>

<body>

<!-- Header -->
<?php include __DIR__ . '/../includes/header.php'; ?>



<main class="pricing-page">

    <!-- Hero -->
    <section class="hero">

        <div>

            <span class="hero-badge">
                <i class="bi bi-stars"></i>
                طرح‌های کاربان
            </span>

            <h1>
                کارهایتان را منظم‌تر کنید،<br>
                با طرحی که به شما می‌خورد
            </h1>

            <p>
                با طرح رایگان شروع کنید و هر وقت نیاز داشتید به طرح‌های حرفه‌ای ارتقا دهید.
                هیچ هزینه‌ی پنهانی وجود ندارد.
            </p>

            <div class="hero-points">
                <span><i class="bi bi-check-circle-fill"></i> شروع رایگان</span>
                <span><i class="bi bi-arrow-repeat"></i> لغو در هر زمان</span>
                <span><i class="bi bi-shield-lock-fill"></i> پرداخت امن</span>
            </div>

        </div>

        <!-- Illustration: checklist -->
        <div class="hero-art" aria-hidden="true">

            <svg viewBox="0 0 360 300" xmlns="http://www.w3.org/2000/svg">

                <circle cx="300" cy="50" r="30" fill="#fff" opacity=".14"/>
                <circle cx="40" cy="250" r="22" fill="#fff" opacity=".14"/>
                <circle cx="330" cy="240" r="9" fill="#fff" opacity=".3"/>

                <rect x="60" y="30" width="240" height="250" rx="22" fill="#fff"/>
                <rect x="60" y="30" width="240" height="56" rx="22" fill="#fff5f6"/>
                <rect x="60" y="64" width="240" height="22" fill="#fff5f6"/>
                <rect x="84" y="50" width="96" height="12" rx="6" fill="#dc3545"/>
                <rect x="84" y="68" width="60" height="8" rx="4" fill="#f1b9bf"/>

                <!-- row 1 (done) -->
                <rect x="84" y="108" width="28" height="28" rx="9" fill="#239653"/>
                <path d="M92 122l5 5 9-10" stroke="#fff" stroke-width="3.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="124" y="114" width="130" height="10" rx="5" fill="#d9dbe2"/>
                <rect x="124" y="128" width="80" height="8" rx="4" fill="#ececf0"/>

                <!-- row 2 (done) -->
                <rect x="84" y="152" width="28" height="28" rx="9" fill="#239653"/>
                <path d="M92 166l5 5 9-10" stroke="#fff" stroke-width="3.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="124" y="158" width="110" height="10" rx="5" fill="#d9dbe2"/>
                <rect x="124" y="172" width="90" height="8" rx="4" fill="#ececf0"/>

                <!-- row 3 (todo) -->
                <rect x="84" y="196" width="28" height="28" rx="9" fill="#fff" stroke="#dc3545" stroke-width="3"/>
                <rect x="124" y="202" width="124" height="10" rx="5" fill="#f1b9bf"/>
                <rect x="124" y="216" width="70" height="8" rx="4" fill="#fde3e6"/>

                <!-- row 4 (todo) -->
                <rect x="84" y="240" width="28" height="28" rx="9" fill="#fff" stroke="#dc3545" stroke-width="3" opacity=".5"/>
                <rect x="124" y="246" width="100" height="10" rx="5" fill="#fde3e6"/>

                <!-- badge -->
                <g transform="translate(262 196)">
                    <circle r="34" fill="#ffc83d"/>
                    <circle r="26" fill="#ffd966"/>
                    <path d="M0 -14l4.4 9 9.9 1.4-7.2 7 1.7 9.8L0 8.4l-8.8 4.8 1.7-9.8-7.2-7 9.9-1.4z" fill="#fff"/>
                </g>

            </svg>

        </div>

    </section>


    <!-- Billing Toggle -->
    <div class="billing-toggle">

        <span class="label-active" id="lblMonthly">پرداخت ماهانه</span>

        <button type="button" class="switch" id="billingSwitch" aria-label="تغییر دوره‌ی پرداخت" aria-pressed="false"></button>

        <span class="label-idle" id="lblYearly">پرداخت سالانه</span>

        <span class="save-chip">۲۰٪ تخفیف</span>

    </div>


    <!-- Plans -->
    <section class="plans">

        <!-- Free -->
        <article class="plan-card">

            <div class="plan-icon"><i class="bi bi-rocket-takeoff"></i></div>

            <h2 class="plan-name">رایگان</h2>

            <p class="plan-desc">برای شروع و استفاده‌ی شخصی، بدون هیچ هزینه‌ای.</p>

            <div class="plan-price">
                <span class="amount">رایگان</span>
            </div>

            <div class="plan-billing-note">برای همیشه</div>

            <a href="pages/checkout.php?plan=free" class="plan-btn">شروع رایگان</a>

            <ul class="plan-features">
                <li><i class="bi bi-check-circle-fill"></i> حداکثر <strong>۵ تسک</strong></li>
                <li><i class="bi bi-check-circle-fill"></i> ویرایش و حذف تسک</li>
                <li><i class="bi bi-check-circle-fill"></i> وضعیت انجام‌شده / انجام‌نشده</li>
                <li class="off"><i class="bi bi-x-circle-fill"></i> دسته‌بندی و برچسب</li>
                <li class="off"><i class="bi bi-x-circle-fill"></i> یادآوری و اعلان</li>
                <li class="off"><i class="bi bi-x-circle-fill"></i> پشتیبانی اختصاصی</li>
            </ul>

        </article>


        <!-- Pro (featured) -->
        <article class="plan-card featured">

            <span class="popular-tag"><i class="bi bi-fire"></i> محبوب‌ترین</span>

            <div class="plan-icon"><i class="bi bi-lightning-charge-fill"></i></div>

            <h2 class="plan-name">حرفه‌ای</h2>

            <p class="plan-desc">برای کسانی که هر روز با فهرست کارهای زیاد سر و کار دارند.</p>

            <div class="plan-price">
                <span class="amount" data-monthly="99000" data-yearly="79000">۹۹٬۰۰۰</span>
                <span class="unit">تومان / ماه</span>
            </div>

            <div class="plan-billing-note" data-note>پرداخت ماهانه</div>

            <a href="pages/checkout.php?plan=pro" class="plan-btn">خرید طرح حرفه‌ای</a>

            <ul class="plan-features">
                <li><i class="bi bi-check-circle-fill"></i> تا <strong>۱۰۰ تسک</strong></li>
                <li><i class="bi bi-check-circle-fill"></i> ویرایش و حذف تسک</li>
                <li><i class="bi bi-check-circle-fill"></i> دسته‌بندی و برچسب</li>
                <li><i class="bi bi-check-circle-fill"></i> یادآوری و اعلان</li>
                <li><i class="bi bi-check-circle-fill"></i> جست‌وجو و فیلتر پیشرفته</li>
                <li class="off"><i class="bi bi-x-circle-fill"></i> پشتیبانی اختصاصی</li>
            </ul>

        </article>


        <!-- Unlimited -->
        <article class="plan-card">

            <div class="plan-icon"><i class="bi bi-gem"></i></div>

            <h2 class="plan-name">نامحدود</h2>

            <p class="plan-desc">بدون هیچ محدودیتی؛ برای تیم‌ها و کاربران حرفه‌ای.</p>

            <div class="plan-price">
                <span class="amount" data-monthly="249000" data-yearly="199000">۲۴۹٬۰۰۰</span>
                <span class="unit">تومان / ماه</span>
            </div>

            <div class="plan-billing-note" data-note>پرداخت ماهانه</div>

            <a href="pages/checkout.php?plan=unlimited" class="plan-btn">خرید طرح نامحدود</a>

            <ul class="plan-features">
                <li><i class="bi bi-check-circle-fill"></i> <strong>تسک نامحدود</strong></li>
                <li><i class="bi bi-check-circle-fill"></i> همه‌ی امکانات طرح حرفه‌ای</li>
                <li><i class="bi bi-check-circle-fill"></i> خروجی گرفتن (Excel / PDF)</li>
                <li><i class="bi bi-check-circle-fill"></i> پشتیبانی اختصاصی و سریع</li>
                <li><i class="bi bi-check-circle-fill"></i> دسترسی زودهنگام به امکانات جدید</li>
            </ul>

        </article>

    </section>


    <!-- Trust -->
    <section class="trust">

        <div class="trust-item">
            <i class="bi bi-shield-check"></i>
            <div><b>پرداخت امن</b><span>درگاه معتبر بانکی</span></div>
        </div>

        <div class="trust-item">
            <i class="bi bi-arrow-counterclockwise"></i>
            <div><b>بازگشت وجه</b><span>تا ۷ روز اول</span></div>
        </div>

        <div class="trust-item">
            <i class="bi bi-headset"></i>
            <div><b>پشتیبانی</b><span>پاسخ‌گو در ساعات کاری</span></div>
        </div>

        <div class="trust-item">
            <i class="bi bi-arrow-up-right-circle"></i>
            <div><b>ارتقای آسان</b><span>هر زمان خواستید</span></div>
        </div>

    </section>


    <!-- Compare -->
    <section style="margin-bottom: 54px;">

        <h2 class="section-title">مقایسه‌ی طرح‌ها</h2>
        <p class="section-sub">همه‌ی امکانات را کنار هم ببینید.</p>

        <div class="compare-wrap">

            <table class="compare">

                <thead>
                <tr>
                    <th>امکانات</th>
                    <th>رایگان</th>
                    <th class="hl">حرفه‌ای</th>
                    <th>نامحدود</th>
                </tr>
                </thead>

                <tbody>
                <tr>
                    <td>تعداد تسک</td>
                    <td>۵</td>
                    <td class="hl">۱۰۰</td>
                    <td>نامحدود</td>
                </tr>
                <tr>
                    <td>ویرایش و حذف</td>
                    <td><i class="bi bi-check-lg yes"></i></td>
                    <td class="hl"><i class="bi bi-check-lg yes"></i></td>
                    <td><i class="bi bi-check-lg yes"></i></td>
                </tr>
                <tr>
                    <td>دسته‌بندی و برچسب</td>
                    <td><i class="bi bi-dash-lg no"></i></td>
                    <td class="hl"><i class="bi bi-check-lg yes"></i></td>
                    <td><i class="bi bi-check-lg yes"></i></td>
                </tr>
                <tr>
                    <td>یادآوری و اعلان</td>
                    <td><i class="bi bi-dash-lg no"></i></td>
                    <td class="hl"><i class="bi bi-check-lg yes"></i></td>
                    <td><i class="bi bi-check-lg yes"></i></td>
                </tr>
                <tr>
                    <td>خروجی Excel / PDF</td>
                    <td><i class="bi bi-dash-lg no"></i></td>
                    <td class="hl"><i class="bi bi-dash-lg no"></i></td>
                    <td><i class="bi bi-check-lg yes"></i></td>
                </tr>
                <tr>
                    <td>پشتیبانی اختصاصی</td>
                    <td><i class="bi bi-dash-lg no"></i></td>
                    <td class="hl"><i class="bi bi-dash-lg no"></i></td>
                    <td><i class="bi bi-check-lg yes"></i></td>
                </tr>
                </tbody>

            </table>

        </div>

    </section>


    <!-- Payment banner -->
    <section class="pay-banner">

        <div>

            <h3>پرداخت ساده و امن</h3>

            <p>
                پرداخت از طریق درگاه بانکی انجام می‌شود و اطلاعات کارت شما نزد ما ذخیره نمی‌شود.
                بعد از پرداخت، طرح شما بلافاصله فعال می‌شود.
            </p>

            <div class="pay-methods">
                <span><i class="bi bi-credit-card-2-front"></i> کارت‌های شتاب</span>
                <span><i class="bi bi-lock-fill"></i> رمز پویا</span>
                <span><i class="bi bi-receipt"></i> فاکتور رسمی</span>
            </div>

        </div>

        <!-- Illustration: card + shield -->
        <div class="pay-art" aria-hidden="true">

            <svg viewBox="0 0 260 190" xmlns="http://www.w3.org/2000/svg">

                <rect x="20" y="40" width="190" height="120" rx="16" fill="#dc3545" transform="rotate(-8 115 100)"/>
                <rect x="20" y="40" width="190" height="120" rx="16" fill="#f26b78" transform="rotate(6 115 100)" opacity=".55"/>
                <g transform="rotate(-8 115 100)">
                    <rect x="40" y="62" width="34" height="26" rx="6" fill="#ffd966"/>
                    <rect x="40" y="108" width="110" height="9" rx="4.5" fill="#fff" opacity=".85"/>
                    <rect x="40" y="126" width="64" height="8" rx="4" fill="#fff" opacity=".55"/>
                    <circle cx="182" cy="134" r="14" fill="#fff" opacity=".35"/>
                    <circle cx="170" cy="134" r="14" fill="#fff" opacity=".55"/>
                </g>

                <g transform="translate(190 112)">
                    <path d="M0 -44l38 14v28c0 24-16 40-38 50-22-10-38-26-38-50v-28z" fill="#239653"/>
                    <path d="M-15 0l11 11 21-23" stroke="#fff" stroke-width="7" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                </g>

            </svg>

        </div>

    </section>


    <!-- FAQ -->
    <section>

        <h2 class="section-title">سؤالات متداول</h2>
        <p class="section-sub">پاسخ سؤال‌های رایج درباره‌ی طرح‌ها و پرداخت.</p>

        <div class="faq">

            <details>
                <summary>در طرح رایگان چند تسک می‌توانم بسازم؟</summary>
                <p>در طرح رایگان می‌توانید حداکثر ۵ تسک داشته باشید. با حذف یک تسک می‌توانید تسک جدید بسازید.</p>
            </details>

            <details>
                <summary>آیا می‌توانم بعداً طرحم را تغییر دهم؟</summary>
                <p>بله، هر زمان که بخواهید می‌توانید به طرح بالاتر ارتقا دهید یا طرح خود را لغو کنید.</p>
            </details>

            <details>
                <summary>پرداخت چگونه انجام می‌شود؟</summary>
                <p>پرداخت از طریق درگاه امن بانکی انجام می‌شود و پس از پرداخت موفق، طرح شما فوراً فعال می‌شود.</p>
            </details>

            <details>
                <summary>اگر راضی نبودم می‌توانم وجه را پس بگیرم؟</summary>
                <p>بله، تا ۷ روز پس از خرید می‌توانید درخواست بازگشت وجه بدهید.</p>
            </details>

        </div>

    </section>

</main>


<!-- Bootstrap JS -->
<?php include __DIR__ . '/../includes/bootstrap_js.php'; ?>


<script>
    (function () {

        var toggle = document.getElementById('billingSwitch');
        var lblMonthly = document.getElementById('lblMonthly');
        var lblYearly = document.getElementById('lblYearly');
        var amounts = document.querySelectorAll('.amount[data-monthly]');
        var notes = document.querySelectorAll('[data-note]');

        function fa(n) {
            return Number(n).toLocaleString('fa-IR');
        }

        function render(yearly) {

            toggle.classList.toggle('is-yearly', yearly);
            toggle.setAttribute('aria-pressed', yearly ? 'true' : 'false');

            lblMonthly.className = yearly ? 'label-idle' : 'label-active';
            lblYearly.className = yearly ? 'label-active' : 'label-idle';

            amounts.forEach(function (el) {
                el.textContent = fa(yearly ? el.dataset.yearly : el.dataset.monthly);
            });

            notes.forEach(function (el) {
                el.textContent = yearly ? 'پرداخت سالانه (۲۰٪ تخفیف)' : 'پرداخت ماهانه';
            });

        }

        toggle.addEventListener('click', function () {
            render(!toggle.classList.contains('is-yearly'));
        });

    })();
</script>

</body>
</html>
