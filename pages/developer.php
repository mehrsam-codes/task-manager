<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../core/autoload.php';

// ⚠️ نام‌ها، نقش‌ها و متن‌ها نمونه‌اند؛ با اطلاعات واقعی تیم کاربان جایگزین کنید.
// عکس‌ها را در ../images/team/ بگذارید؛ تا وقتی عکس نیست، حرف اول نام نمایش داده می‌شود.
$featured = [
    'name'  => 'مهرسام میرشکار',
    'role'  => 'بنیان‌گذار و برنامه‌نویس',
    'bio'   => 'کاربان با این هدف شروع شد که مدیریت وظایف ساده‌تر و سریع‌تر شود و به فکر پیاده سازی یک سیستم با زبان پی اچ پی شدم ابتدا با سردرگمی بسیاری شروع کردم اما سپس به پروژه مسلط شدم و توانستم پروژه را پیاده کنم',
    'photo' => '../images/me.jpeg',
    'links' => [
        'github'   => 'https://github.com/mehrsam-codes',
        'email'    => 'mailto:mehrsamdevelop@gmail.com',
    ],
];

// اعضای دیگر تیم — فعلاً خالی است.
// برای افزودن عضو جدید، یکی از نمونه‌های زیر را از حالت کامنت دربیاورید (/* و */ را بردارید)
// و داخل آرایهٔ $members بگذارید. تا وقتی آرایه خالی باشد، بخش «اعضای تیم» نمایش داده نمی‌شود.
$members = [
    /*
    [
        'name'  => 'نام عضو تیم',
        'role'  => 'طراح رابط کاربری',
        'bio'   => 'یک جمله کوتاه دربارهٔ تخصص و نقش این عضو در تیم.',
        'photo' => '../images/team/member-1.jpg',
        'links' => ['linkedin' => 'https://linkedin.com/', 'email' => 'mailto:hello@example.com'],
    ],
    [
        'name'  => 'نام عضو تیم',
        'role'  => 'برنامه‌نویس بک‌اند',
        'bio'   => 'یک جمله کوتاه دربارهٔ تخصص و نقش این عضو در تیم.',
        'photo' => '../images/team/member-2.jpg',
        'links' => ['github' => 'https://github.com/', 'linkedin' => 'https://linkedin.com/'],
    ],
    [
        'name'  => 'نام عضو تیم',
        'role'  => 'پشتیبانی کاربران',
        'bio'   => 'یک جمله کوتاه دربارهٔ تخصص و نقش این عضو در تیم.',
        'photo' => '../images/team/member-3.jpg',
        'links' => ['email' => 'mailto:hello@example.com'],
    ],
*/];

// آیکن‌های شبکه‌های اجتماعی (Bootstrap Icons, viewBox 16)
$icons = [
    'github'   => ['label' => 'گیت‌هاب', 'path' => 'M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8'],
    'email'    => ['label' => 'ایمیل', 'path' => 'M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z'],
];

/** آواتار: عکس + حرف اول نام به‌عنوان جایگزین */
function team_avatar(array $m, string $size = 'md'): void
{
    $initial = mb_strtoupper(mb_substr($m['name'], 0, 1, 'UTF-8'), 'UTF-8');
?>
    <div class="avatar avatar-<?= $size ?>">
        <span class="avatar__initial" aria-hidden="true"><?= htmlspecialchars($initial) ?></span>
        <img src="<?= htmlspecialchars($m['photo']) ?>" alt="<?= htmlspecialchars($m['name']) ?>" loading="lazy" onerror="this.remove()">
    </div>
<?php
}

/** دکمه‌های شبکه‌های اجتماعی */
function team_links(array $links, array $icons): void
{
?>
    <ul class="list-unstyled d-flex gap-2 mb-0">
        <?php foreach ($links as $type => $url): if (!isset($icons[$type])) continue; ?>
            <li>
                <a class="team-social border border-2 border-dark rounded-circle d-flex align-items-center justify-content-center"
                    href="<?= htmlspecialchars($url) ?>"
                    <?= $type !== 'email' ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                    aria-label="<?= $icons[$type]['label'] ?>">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false">
                        <path d="<?= $icons[$type]['path'] ?>"></path>
                    </svg>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php
}
?>
<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>سازندهٔ کاربان</title>
    <?php include __DIR__ . '/../includes/bootstrap_link.php'; ?>

    <style>
        /* ---------- آواتار ---------- */
        .avatar {
            position: relative;
            border-radius: 50%;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(220, 53, 69, .15), rgba(220, 53, 69, .05));
            border: 4px solid #fff;
            box-shadow: 0 0 0 2px var(--bs-danger), 0 1rem 2rem rgba(220, 53, 69, .15);
            aspect-ratio: 1;
        }

        .avatar-lg {
            width: min(100%, 320px);
        }

        .avatar-md {
            width: 132px;
        }

        .avatar__initial {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            font-weight: 800;
            color: var(--bs-danger);
        }

        .avatar-lg .avatar__initial {
            font-size: 5rem;
        }

        .avatar-md .avatar__initial {
            font-size: 2.5rem;
        }

        .avatar img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ---------- کارت اعضا ---------- */
        .member-card {
            border: 1px solid var(--bs-border-color);
            border-radius: 1.25rem;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .member-card:hover {
            transform: translateY(-6px);
            border-color: var(--bs-danger);
            box-shadow: 0 1rem 2rem rgba(220, 53, 69, .12);
        }

        /* ---------- شبکه‌های اجتماعی ---------- */
        .team-social {
            width: 36px;
            height: 36px;
            color: var(--bs-dark);
            transition: background-color .2s ease, color .2s ease, border-color .2s ease, transform .2s ease;
        }

        .team-social:hover,
        .team-social:focus-visible {
            background-color: var(--bs-danger);
            border-color: var(--bs-danger) !important;
            color: #fff;
            transform: translateY(-2px);
        }

        /* ---------- هدر صفحه ---------- */
        .page-hero {
            background:
                radial-gradient(60% 80% at 50% 0%, rgba(220, 53, 69, .10), transparent 70%),
                var(--bs-body-bg);
        }

        .cta-box {
            background: linear-gradient(135deg, var(--bs-danger), #a71d2a);
            border-radius: 1.5rem;
        }

        @media (prefers-reduced-motion: reduce) {

            .member-card,
            .team-social {
                transition: none;
            }

            .member-card:hover,
            .team-social:hover {
                transform: none;
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="flex-grow-1">

        <!-- ============ هدر صفحه ============ -->
        <section class="page-hero py-5" aria-labelledby="team-title">
            <div class="container py-lg-4">
                <div class="row justify-content-center text-center">
                    <div class="col-12 col-lg-8">
                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 mb-3">درباره سازنده</span>
                        <h1 id="team-title" class="display-5 fw-bold mb-3">سازندهٔ کاربان</h1>
                        <p class="lead text-secondary mb-0">
                            کاربان با دغدغهٔ ساده‌تر کردن مدیریت کارها ساخته می‌شود و هر روز بهتر می‌شود.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ معرفی اصلی ============ -->
        <section class="pb-5" aria-label="بنیان‌گذار">
            <div class="container">
                <div class="row align-items-center justify-content-center g-4 g-lg-5">

                    <div class="col-8 col-sm-6 col-md-4 col-lg-3 order-1 d-flex justify-content-center">
                        <?php team_avatar($featured, 'lg'); ?>
                    </div>

                    <div class="col-md-8 col-lg-7 order-2 text-start">
                        <div class="text-danger fw-semibold mb-1"><?= htmlspecialchars($featured['role']) ?></div>
                        <h2 class="fw-bold display-6 mb-3"><?= htmlspecialchars($featured['name']) ?></h2>
                        <p class="lead text-secondary mb-4"><?= htmlspecialchars($featured['bio']) ?></p>
                        <div class="d-flex justify-content-start">
                            <?php team_links($featured['links'], $icons); ?>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ============ اعضای تیم (فقط وقتی $members خالی نباشد نمایش داده می‌شود) ============ -->
        <?php if (!empty($members)): ?>
            <section class="py-5 bg-body-tertiary" aria-labelledby="members-title">
                <div class="container">
                    <div class="text-center mb-5">
                        <h2 id="members-title" class="fw-bold">اعضای تیم</h2>
                        <p class="text-secondary mb-0">کسانی که کاربان را می‌سازند و از آن پشتیبانی می‌کنند.</p>
                    </div>

                    <div class="row g-4 justify-content-center">
                        <?php foreach ($members as $m): ?>
                            <div class="col-sm-6 col-lg-4">
                                <article class="member-card card h-100 text-center p-4 bg-white">
                                    <div class="d-flex justify-content-center mb-4">
                                        <?php team_avatar($m, 'md'); ?>
                                    </div>
                                    <h3 class="h5 fw-bold mb-1"><?= htmlspecialchars($m['name']) ?></h3>
                                    <div class="text-danger small fw-semibold mb-3"><?= htmlspecialchars($m['role']) ?></div>
                                    <p class="fw-bold">
                                        <?= htmlspecialchars($m['bio'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <div class="d-flex justify-content-center mt-auto">
                                        <?php team_links($m['links'], $icons); ?>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- ============ دعوت به همکاری ============ -->
        <section class="py-5" aria-label="دعوت به همکاری">
            <div class="container">
                <div class="cta-box text-white text-center p-4 p-lg-5">
                    <h2 class="fw-bold mb-2">می‌خواهید در ساختن کاربان کمک کنید؟</h2>
                    <p class="mb-4 opacity-75">نظر، پیشنهاد یا درخواست همکاری خود را با ما در میان بگذارید.</p>
                    <a href="../pages/about.php#contact" class="btn btn-light btn-lg rounded-pill px-5 fw-semibold text-danger">
                        تماس با ما
                    </a>
                </div>
            </div>
        </section>

    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>