<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../core/autoload.php';

// ⚠️ قیمت‌ها و ویژگی‌ها نمونه‌اند؛ با پلن‌های واقعی کاربان جایگزین کنید.
$plans = [
    [
        'name'     => 'رایگان',
        'desc'     => 'برای شروع و استفاده شخصی',
        'price'    => 'رایگان',
        'unit'     => '',
        'featured' => false,
        'icon'     => 'M8 8c.828 0 1.5-.895 1.5-2S8.828 4 8 4s-1.5.895-1.5 2S7.172 8 8 8Zm3.953.81c-.195-3.388-.968-5.507-1.777-6.819C9.707 1.233 9.23.751 8.857.454a3.495 3.495 0 0 0-.463-.315A2.19 2.19 0 0 0 8.25.064.546.546 0 0 0 8 0a.549.549 0 0 0-.266.073 2.312 2.312 0 0 0-.142.08 3.67 3.67 0 0 0-.459.33c-.37.308-.844.803-1.31 1.57-.805 1.322-1.577 3.433-1.774 6.756l-1.497 1.826A2.5 2.5 0 0 0 2 12.202V15.5a.5.5 0 0 0 .9.3l1.125-1.5c.166-.222.42-.4.752-.57.214-.108.414-.192.625-.281l.198-.084c.7.428 1.55.635 2.4.635.85 0 1.7-.207 2.4-.635.067.03.132.056.196.083.213.09.413.174.627.282.332.17.586.348.752.57l1.125 1.5a.5.5 0 0 0 .9-.3v-3.298a2.5 2.5 0 0 0-.548-1.562L11.953 8.81Z',
        'features' => ['تا ۲۰ وظیفه فعال', 'یک پروژه', 'دسترسی در موبایل و دسکتاپ'],
    ],
    [
        'name'     => 'پایه',
        'desc'     => 'برای کارهای روزمره',
        'price'    => '۱۲۰٬۰۰۰',
        'unit'     => 'تومان / ماه',
        'featured' => false,
        'icon'     => 'M9.5 2.672a.5.5 0 1 0 1 0V.843a.5.5 0 0 0-1 0v1.829Zm4.5.035A.5.5 0 0 0 13.293 2L12 3.293a.5.5 0 1 0 .707.707L14 2.707ZM7.293 4A.5.5 0 1 0 8 3.293L6.707 2A.5.5 0 0 0 6 2.707L7.293 4Zm-.621 2.5a.5.5 0 1 0 0-1H4.843a.5.5 0 1 0 0 1h1.829Zm8.485 0a.5.5 0 1 0 0-1h-1.829a.5.5 0 0 0 0 1h1.829ZM13.293 10A.5.5 0 1 0 14 9.293L12.707 8a.5.5 0 1 0-.707.707L13.293 10ZM9.5 11.157a.5.5 0 0 0 1 0V9.328a.5.5 0 0 0-1 0v1.829Zm1.854-5.097a.5.5 0 0 0 0-.706l-.708-.708a.5.5 0 0 0-.707 0L8.646 5.94a.5.5 0 0 0 0 .707l.708.708a.5.5 0 0 0 .707 0l1.293-1.293Zm-3 3a.5.5 0 0 0 0-.706l-.708-.708a.5.5 0 0 0-.707 0L.646 13.94a.5.5 0 0 0 0 .707l.708.708a.5.5 0 0 0 .707 0L8.354 9.06Z',
        'features' => ['وظایف نامحدود', 'تا ۱۰ پروژه', 'دسته‌بندی و اولویت‌بندی'],
    ],
    [
        'name'     => 'حرفه‌ای',
        'desc'     => 'برای کاربران جدی و تیم‌های کوچک',
        'price'    => '۳۳۰٬۰۰۰',
        'unit'     => 'تومان / ماه',
        'featured' => true,
        'icon'     => 'M14.763.075A.5.5 0 0 1 15 .5v15a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5V14h-1v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V10a.5.5 0 0 1 .342-.474L6 7.64V4.5a.5.5 0 0 1 .276-.447l8-4a.5.5 0 0 1 .487.022ZM6 8.694 1 10.36V15h5V8.694ZM7 15h2v-1.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5V15h2V1.309l-7 3.5V15Z',
        'features' => ['همه امکانات پلن پایه', 'پروژه نامحدود', 'پشتیبانی اولویت‌دار'],
    ],
    [
        'name'     => 'سازمانی',
        'desc'     => 'برای تیم‌ها و سازمان‌ها',
        'price'    => '۵۲۰٬۰۰۰',
        'unit'     => 'تومان / ماه',
        'featured' => false,
        'icon'     => 'M0 0h1v15h15v1H0V0Zm10 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V4.9l-3.613 4.417a.5.5 0 0 1-.74.037L7.06 6.767l-3.656 5.027a.5.5 0 0 1-.808-.588l4-5.5a.5.5 0 0 1 .758-.06l2.609 2.61L13.445 4H10.5a.5.5 0 0 1-.5-.5Z',
        'features' => ['همه امکانات پلن حرفه‌ای', 'کاربران و تیم‌های نامحدود', 'پشتیبانی ۲۴ ساعته'],
    ],
];

?>
<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تعرفه‌ها | کاربان</title>
    <?php include __DIR__ . '/../includes/bootstrap_link.php'; ?>

    <style>
        .pricing-card {
            border: 1px solid var(--bs-border-color);
            border-radius: 1.25rem;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .pricing-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 1rem 2rem rgba(0, 0, 0, .08);
        }

        .pricing-card.is-featured {
            border: 2px solid var(--bs-danger);
            box-shadow: 0 1rem 2rem rgba(220, 53, 69, .12);
        }

        .pricing-icon {
            width: 64px;
            height: 64px;
            display: grid;
            place-items: center;
            margin-inline: auto;
            border-radius: 18px;
            background: rgba(220, 53, 69, .1);
            color: var(--bs-danger);
        }

        .pricing-badge {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translate(-50%, -50%);
            white-space: nowrap;
        }

        @media (prefers-reduced-motion: reduce) {
            .pricing-card {
                transition: none;
            }

            .pricing-card:hover {
                transform: none;
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="flex-grow-1">
        <section class="py-5" aria-labelledby="pricing-title">
            <div class="container">

                <div class="row justify-content-center text-center mb-5">
                    <div class="col-12 col-lg-8 col-xxl-7">
                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 mb-3">تعرفه‌ها</span>
                        <h1 id="pricing-title" class="display-6 fw-bold mb-3">پلن مناسب خودتان را انتخاب کنید</h1>
                        <p class="lead text-secondary mb-0">
                            از پلن رایگان شروع کنید و هر زمان که نیاز داشتید، به پلن بالاتر بروید.
                        </p>
                    </div>
                </div>

                <div class="row g-4 align-items-stretch">
                    <?php foreach ($plans as $plan): ?>
                        <div class="col-md-6 col-lg-3">
                            <div class="pricing-card card h-100 text-center position-relative <?= $plan['featured'] ? 'is-featured' : '' ?>">

                                <?php if ($plan['featured']): ?>
                                    <span class="pricing-badge badge rounded-pill text-bg-danger px-3 py-2">محبوب‌ترین</span>
                                <?php endif; ?>

                                <div class="card-body d-flex flex-column p-4 py-5">
                                    <div class="pricing-icon mb-3">
                                        <svg width="32" height="32" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false">
                                            <path d="<?= $plan['icon'] ?>"></path>
                                        </svg>
                                    </div>

                                    <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($plan['name']) ?></h2>
                                    <p class="small text-secondary mb-3"><?= htmlspecialchars($plan['desc']) ?></p>

                                    <div class="mb-4">
                                        <span class="display-6 fw-bold"><?= htmlspecialchars($plan['price']) ?></span>
                                        <?php if ($plan['unit']): ?>
                                            <div class="small text-secondary"><?= htmlspecialchars($plan['unit']) ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <ul class="list-unstyled text-start text-md-center mb-4 d-grid gap-2 small">
                                        <?php foreach ($plan['features'] as $feature): ?>
                                            <li class="d-flex align-items-center justify-content-center gap-2">
                                                <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" class="text-danger flex-shrink-0" aria-hidden="true" focusable="false">
                                                    <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z"></path>
                                                </svg>
                                                <?= htmlspecialchars($feature) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>

                                    <a href="<?= $ctaHref ?>"
                                        class="btn rounded-pill fw-semibold mt-auto <?= $plan['featured'] ? 'btn-danger' : 'btn-outline-dark' ?>">
                                        شروع کنید
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <?php include __DIR__ . '/../includes/bootstrap_js.php'; ?>


</body>

</html>