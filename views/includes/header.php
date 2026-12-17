<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../core/autoload.php';

$username = $_SESSION['username'] ?? 'مهمان';
$initial  = mb_strtoupper(mb_substr($username, 0, 1, 'UTF-8'), 'UTF-8');
?>
<style>
    .site-navbar {
        transition: box-shadow .2s ease;
    }

    .site-navbar .nav-link {
        position: relative;
        font-weight: 500;
    }

    .site-navbar .nav-link::after {
        content: "";
        position: absolute;
        left: .5rem;
        right: .5rem;
        bottom: .25rem;
        height: 2px;
        background: currentColor;
        transform: scaleX(0);
        transform-origin: center;
        transition: transform .2s ease;
    }

    .site-navbar .nav-link:hover::after,
    .site-navbar .nav-link:focus-visible::after {
        transform: scaleX(1);
    }

    .social-link {
        width: 36px;
        height: 36px;
        color: var(--bs-dark);
        transition: background-color .2s ease, color .2s ease, transform .2s ease;
    }

    .social-link:hover,
    .social-link:focus-visible {
        background-color: var(--bs-dark);
        color: var(--bs-white);
        transform: translateY(-2px);
    }

    .site-navbar {
        box-shadow: 0 2px 12px rgba(0, 0, 0, .04);
    }

    .auth-area .btn {
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .auth-area .btn:hover,
    .auth-area .btn:focus-visible {
        transform: translateY(-1px);
        box-shadow: 0 .4rem .8rem rgba(0, 0, 0, .12);
    }

    .user-chip {
        display: inline-flex;
        align-items: center;
        gap: .6rem;
        padding: .25rem .9rem .25rem .3rem;
        background: var(--bs-light);
        border: 1px solid var(--bs-border-color);
        border-radius: 50rem;
        cursor: pointer;
        transition: background-color .2s ease, border-color .2s ease;
    }

    .user-chip:hover,
    .user-chip[aria-expanded="true"] {
        background: #fff;
        border-color: var(--bs-danger);
    }

    .user-chip.dropdown-toggle::after {
        flex: 0 0 auto;
        margin-inline-start: .1rem;
    }

    .user-chip__avatar {
        flex: 0 0 auto;
        width: 32px;
        height: 32px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: var(--bs-danger);
        color: #fff;
        font-size: .9rem;
        font-weight: 700;
        line-height: 1;
    }

    .user-chip__name {
        white-space: nowrap;
        font-size: .9rem;
        font-weight: 600;
        color: var(--bs-dark);
    }

    .nav-divider {
        width: 1px;
        height: 28px;
        background: var(--bs-border-color);
    }

    .navbar-brand {
        padding: 0;
        display: flex;
        align-items: center;
    }

    .navbar-brand img {
        height: 65px;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        display: block;
        margin: 0;
    }

    @media (prefers-reduced-motion: reduce) {

        .site-navbar *,
        .site-navbar *::before,
        .site-navbar *::after {
            transition: none !important;
        }
    }
</style>

<header class="sticky-top">
    <nav class="navbar navbar-expand-lg bg-white border-bottom site-navbar py-0" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="../images/logo.png" alt="Karban" height="65">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto my-3 my-lg-0 gap-lg-3">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="/">خانه</a></li>
                    <li class="nav-item"><a class="nav-link" href="../pages/about.php">درباره ما</a></li>
                    <li class="nav-item"><a class="nav-link" href="../pages/pricing.php">پرداخت</a></li>
                    <li class="nav-item"><a class="nav-link" href="../pages/developer.php">توسعه دهنده و مدیر عامل</a></li>
                </ul>

                <ul class="list-unstyled d-flex gap-2 mb-0 ms-lg-4">
                    <li>
                        <a class="social-link border border-2 border-dark rounded-circle d-flex align-items-center justify-content-center"
                            href="mailto:hello@example.com" aria-label="Email">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false">
                                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="social-link border border-2 border-dark rounded-circle d-flex align-items-center justify-content-center"
                            href="https://github.com/" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false">
                                <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a class="social-link border border-2 border-dark rounded-circle d-flex align-items-center justify-content-center"
                            href="https://instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false">
                                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z" />
                            </svg>
                        </a>
                    </li>
                </ul>

                <div class="nav-divider d-none d-lg-block ms-lg-3" aria-hidden="true"></div>

                <div class="auth-area d-flex align-items-center gap-2 ms-lg-3 mt-3 mt-lg-0 mb-3 mb-lg-0">
                    <?php if (Auth::isLoggedIn()): ?>
                        <div class="dropdown">
                            <button class="user-chip dropdown-toggle" type="button" id="userMenu"
                                data-bs-toggle="dropdown" aria-expanded="false"
                                title="<?= htmlspecialchars($username) ?>">
                                <span class="user-chip__avatar" aria-hidden="true"><?= htmlspecialchars($initial) ?></span>
                                <span class="user-chip__name"><?= htmlspecialchars($username) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" aria-labelledby="userMenu">
                                <li>
                                    <a class="dropdown-item py-2" href="#">پروفایل</a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger" href="../pages/logout.php">خروج</a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="../pages/signup.php" class="btn btn-outline-dark rounded-pill px-4 fw-semibold">ثبت نام</a>
                        <a href="../pages/login.php" class="btn btn-danger rounded-pill px-4 fw-semibold">ورود</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>