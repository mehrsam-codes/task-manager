<?php
include '../includes/header.php';
require_once __DIR__ . '/../core/autoload.php';


?>
<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>درباره ما | کاربان</title>

    <!-- Bootstrap 5 (نسخه RTL برای صفحه فارسی) -->
    <?php include '../includes/bootstrap_link.php'; ?>

    <style>
        /* جای عکس: اگر فایل عکس وجود نداشت، یک کادر خاکستری با آیکن نمایش داده می‌شود */
        .img-slot {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            background: var(--bs-secondary-bg);
        }

        .img-slot::before {
            content: "\F42A";
            /* bi-image */
            font-family: "bootstrap-icons";
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            font-size: 2.5rem;
            color: var(--bs-secondary-color);
            opacity: .5;
        }

        .img-slot img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .img-slot:hover img {
            transform: scale(1.04);
        }

        .feature-card {
            border: 1px solid var(--bs-border-color);
            border-radius: 1rem;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            border-color: var(--bs-danger);
            box-shadow: 0 .75rem 1.5rem rgba(220, 53, 69, .12);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: rgba(220, 53, 69, .1);
            color: var(--bs-danger);
            font-size: 1.5rem;
        }

        .contact-card {
            border: 1px solid var(--bs-border-color);
            border-radius: 1.25rem;
        }

        .map-frame {
            border: 0;
            width: 100%;
            height: 100%;
            min-height: 320px;
            border-radius: 1rem;
        }

        @media (prefers-reduced-motion: reduce) {

            .img-slot img,
            .feature-card {
                transition: none;
            }

            .img-slot:hover img,
            .feature-card:hover {
                transform: none;
            }
        }
    </style>
</head>

<body>
    <!-- ============ ۱. داستان ما + عکس اصلی ============ -->
    <section class="py-5" aria-labelledby="about-title">
        <div class="container">
            <div class="row gx-5 gy-5 align-items-center">

                <div class="col-lg-8 mx-auto text-center">
                    <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 mb-3">داستان ما</span>
                    <h1 id="about-title" class="display-6 fw-bold mb-3">درباره کاربان</h1>
                    <p class="lead text-secondary">
                        کاربان یک ابزار ساده و سریع برای مدیریت وظایف است؛ جایی که کارهای روزانه‌ات را
                        ثبت می‌کنی، مرتب می‌کنی و تا انجام نهایی پیگیری می‌کنی.
                    </p>
                    <p class="text-secondary mb-4">
                        هدف ما این است که مدیریت کارها بدون پیچیدگی انجام شود تا وقتت صرف انجام دادن کارها شود،
                        نه سازمان‌دهی آن‌ها.
                    </p>
                    <a href="#contact" class="btn btn-danger rounded-pill px-4 fw-semibold">
                        با ما در تماس باشید <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="col-lg-6 me-lg-auto">
                    <!-- 📷 عکس ۱ (اصلی): مسیر زیر را با عکس خودتان عوض کنید -->
                    <div class="img-slot ratio ratio-4x3 shadow-sm">
                        <img src="../images/about.png" alt="تیم کاربان" loading="lazy" onerror="this.remove()">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ============ ۲. ویژگی‌ها ============ -->
    <section class="py-5 bg-body-tertiary" aria-labelledby="features-title">
        <div class="container">
            <div class="text-center mb-5">
                <h2 id="features-title" class="fw-bold">چرا کاربان؟</h2>
                <p class="text-secondary mb-0">همه چیزی که برای مدیریت کارهای روزانه لازم است.</p>
            </div>

            <div class="row g-3 g-lg-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-card bg-white h-100 p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-plus-circle" aria-hidden="true"></i></div>
                        <h3 class="h6 fw-bold">افزودن سریع</h3>
                        <p class="small text-secondary mb-0">وظیفه جدید را در چند ثانیه ثبت کن و هر زمان خواستی ویرایشش کن.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-card bg-white h-100 p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-list-check" aria-hidden="true"></i></div>
                        <h3 class="h6 fw-bold">فهرست منظم</h3>
                        <p class="small text-secondary mb-0">همه کارهایت یک‌جا و مرتب؛ بدون شلوغی و پراکندگی.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-card bg-white h-100 p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-check2-circle" aria-hidden="true"></i></div>
                        <h3 class="h6 fw-bold">پیگیری انجام کارها</h3>
                        <p class="small text-secondary mb-0">وضعیت هر وظیفه را ببین و کارهای انجام‌شده را علامت بزن.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-card bg-white h-100 p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-phone" aria-hidden="true"></i></div>
                        <h3 class="h6 fw-bold">سازگار با همه دستگاه‌ها</h3>
                        <p class="small text-secondary mb-0">در موبایل، تبلت و کامپیوتر ظاهری روان و یکسان دارد.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ ۳. گالری عکس ============ -->
    <section class="py-5" aria-label="گالری تصاویر">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-md-4">
                    <!-- 📷 عکس ۲ -->
                    <div class="img-slot ratio ratio-1x1">
                        <img src="../images/about-2.jpg" alt="" loading="lazy" onerror="this.remove()">
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <!-- 📷 عکس ۳ -->
                    <div class="img-slot ratio ratio-1x1">
                        <img src="../images/about-3.jpg" alt="" loading="lazy" onerror="this.remove()">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <!-- 📷 عکس ۴ -->
                    <div class="img-slot ratio ratio-1x1">
                        <img src="../images/about-4.jpg" alt="" loading="lazy" onerror="this.remove()">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ ۴. تماس با ما + نقشه ============ -->
    <section id="contact" class="py-5 bg-body-tertiary" aria-labelledby="contact-title">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 mb-3">تماس با ما</span>
                <h2 id="contact-title" class="fw-bold">منتظر شنیدن نظر شما هستیم</h2>
                <p class="text-secondary mb-0">پیام خود را بنویسید، در اولین فرصت پاسخ می‌دهیم.</p>
            </div>

            <div class="row g-4">

                <!-- فرم -->
                <div class="col-lg-6">
                    <form class="contact-card bg-white p-4 p-lg-5 h-100 needs-validation"
                        action="../pages/contact.php" method="post" novalidate>

                        <div class="mb-3">
                            <label for="c-name" class="form-label fw-semibold">نام و نام خانوادگی</label>
                            <input type="text" class="form-control form-control-lg" id="c-name" name="name"
                                autocomplete="name" required>
                            <div class="invalid-feedback">لطفاً نام خود را وارد کنید.</div>
                        </div>

                        <div class="mb-3">
                            <label for="c-email" class="form-label fw-semibold">ایمیل</label>
                            <input type="email" class="form-control form-control-lg" id="c-email" name="email"
                                autocomplete="email" dir="ltr" required>
                            <div class="invalid-feedback">یک ایمیل معتبر وارد کنید.</div>
                        </div>

                        <div class="mb-3">
                            <label for="c-subject" class="form-label fw-semibold">موضوع</label>
                            <input type="text" class="form-control form-control-lg" id="c-subject" name="subject" required>
                            <div class="invalid-feedback">موضوع پیام را بنویسید.</div>
                        </div>

                        <div class="mb-4">
                            <label for="c-message" class="form-label fw-semibold">پیام</label>
                            <textarea class="form-control form-control-lg" id="c-message" name="message"
                                rows="5" minlength="10" required></textarea>
                            <div class="invalid-feedback">پیام باید حداقل ۱۰ کاراکتر باشد.</div>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg rounded-pill px-5 fw-semibold w-100">
                            ارسال پیام <i class="bi bi-send me-1" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>

                <!-- نقشه و اطلاعات تماس -->
                <div class="col-lg-6">
                    <div class="contact-card bg-white p-3 p-lg-4 h-100 d-flex flex-column gap-3">

                        <ul class="list-unstyled mb-0 d-grid gap-3 px-2 pt-2">
                            <li class="d-flex align-items-center gap-3">
                                <span class="feature-icon flex-shrink-0"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                                <span>تهران، خیابان نمونه، پلاک ۱۰</span>
                            </li>
                            <li class="d-flex align-items-center gap-3">
                                <span class="feature-icon flex-shrink-0"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                                <a href="mailto:hello@example.com" class="text-decoration-none text-dark" dir="ltr">hello@example.com</a>
                            </li>
                            <li class="d-flex align-items-center gap-3">
                                <span class="feature-icon flex-shrink-0"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                                <a href="tel:+982100000000" class="text-decoration-none text-dark" dir="ltr">+98 21 0000 0000</a>
                            </li>
                        </ul>

                        <!-- 🗺️ مختصات marker و bbox را با موقعیت خودتان عوض کنید -->
                        <iframe class="map-frame flex-grow-1" title="نقشه موقعیت ما" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.openstreetmap.org/export/embed.html?bbox=51.3690%2C35.6790%2C51.4090%2C35.6990&amp;layer=mapnik&amp;marker=35.6892%2C51.3890"></iframe>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <?php include '../includes/footer.php'; ?>
    <?php include '../includes/bootstrap_js.php'; ?>
    <script>
        // اعتبارسنجی فرم قبل از ارسال
        document.querySelectorAll('.needs-validation').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                form.classList.add('was-validated');
            });
        });
    </script>
</body>

</html>