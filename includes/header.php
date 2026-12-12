
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$isLoggedIn = Auth::isLoggedIn();

?>

<style>
    /* =========================
       Main Header
    ========================= */

    .main-header {
        width: 100%;
        background: #ffffff;
        border-bottom: 2px solid #f5dddd;
        box-shadow: 0 4px 18px rgba(120, 20, 20, 0.08);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .navbar-container {
        width: 100%;
        max-width: 1400px;
        min-height: 155px;
        margin: 0 auto;
        padding: 12px 35px;

        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 35px;
    }

    /* =========================
       Logo
    ========================= */

    .brand {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        text-decoration: none;
    }

    .brand img {
        display: block;
        width: 180px;
        height: 130px;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .brand:hover img {
        transform: scale(1.06);
    }

    /* =========================
       Navigation
    ========================= */

    .nav-links {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 42px;

        list-style: none;
        padding: 0;
        margin: 0;
    }

    .nav-links li {
        margin: 0;
        padding: 0;
    }

    .nav-links a {
        position: relative;
        display: inline-block;

        color: #333333;
        text-decoration: none;
        font-size: 16px;
        font-weight: 700;

        padding: 10px 0;
        transition: color 0.25s ease;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: #d62828;
    }

    .nav-links a::after {
        content: "";
        position: absolute;
        bottom: 2px;
        right: 0;

        width: 0;
        height: 3px;
        border-radius: 5px;
        background: #d62828;

        transition: width 0.25s ease;
    }

    .nav-links a:hover::after,
    .nav-links a.active::after {
        width: 100%;
    }

    /* =========================
       User Actions
    ========================= */

    .nav-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-shrink: 0;
    }

    .login-btn,
    .profile-btn,
    .logout-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;

        padding: 13px 20px;
        border-radius: 12px;

        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;

        transition: all 0.25s ease;
    }

    /* Login */

    .login-btn {
        color: #ffffff;
        background: #d62828;
        border: 1px solid #d62828;
    }

    .login-btn:hover {
        color: #ffffff;
        background: #b91c1c;
        border-color: #b91c1c;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(214, 40, 40, 0.2);
    }

    /* Profile */

    .profile-btn {
        color: #c1121f;
        background: #fff1f1;
        border: 1px solid #ffd6d6;

        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .profile-btn:hover {
        color: #a50e19;
        background: #ffe2e2;
    }

    /* Logout */

    .logout-btn {
        color: #d62828;
        background: #ffffff;
        border: 1px solid #d62828;
    }

    .logout-btn:hover {
        color: #ffffff;
        background: #d62828;
        transform: translateY(-2px);
    }

    .nav-actions i {
        font-size: 17px;
    }

    /* =========================
       Medium Screens
    ========================= */

    @media (max-width: 1050px) {

        .navbar-container {
            gap: 20px;
            padding: 12px 20px;
        }

        .brand img {
            width: 145px;
            height: 115px;
        }

        .nav-links {
            gap: 25px;
        }

        .nav-links a {
            font-size: 14px;
        }

        .login-btn,
        .profile-btn,
        .logout-btn {
            padding: 11px 14px;
            font-size: 13px;
        }
    }

    /* =========================
       Tablet and Mobile
    ========================= */

    @media (max-width: 768px) {

        .navbar-container {
            min-height: auto;
            padding: 10px 16px;

            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
        }

        .brand img {
            width: 125px;
            height: 100px;
        }

        .nav-actions {
            gap: 8px;
        }

        .login-btn,
        .profile-btn,
        .logout-btn {
            padding: 10px 12px;
            font-size: 12px;
            border-radius: 9px;
        }

        .nav-links {
            order: 3;
            width: 100%;

            justify-content: center;
            gap: 30px;

            padding: 13px 0 5px;
            border-top: 1px solid #f2e5e5;
        }

        .nav-links a {
            font-size: 14px;
        }
    }

    /* =========================
       Small Mobile
    ========================= */

    @media (max-width: 420px) {

        .navbar-container {
            padding: 8px 10px;
            gap: 8px;
        }

        .brand img {
            width: 100px;
            height: 85px;
        }

        .nav-actions {
            gap: 6px;
        }

        .login-btn,
        .profile-btn,
        .logout-btn {
            padding: 9px 10px;
            font-size: 11px;
        }

        .nav-links {
            gap: 20px;
        }

        .nav-links a {
            font-size: 13px;
        }
    }
</style>

<header class="main-header">

    <nav class="navbar-container">

        <!-- Logo -->
        <a href="/index.php" class="brand">
            <img
                    src="/images/Gemini_Generated_Image_8y8tr58y8tr58y8t.jpeg"
                    alt="لوگوی سایت"
            >
        </a>

        <!-- Navigation Links -->
        <ul class="nav-links">

            <li>
                <a href="/index.php" class="active">
                    خانه
                </a>
            </li>

            <li>
                <a href="/pages/about.php">
                    درباره ما
                </a>
            </li>

            <li>
                <a href="/pages/payment.php">
                    پرداخت
                </a>
            </li>

        </ul>

        <!-- Authentication Actions -->
        <div class="nav-actions">

            <?php if ($isLoggedIn): ?>

                <a href="/pages/profile.php" class="profile-btn">

                    <i class="bi bi-person-circle"></i>

                    <span>
                        <?= htmlspecialchars(
                                $_SESSION['username'],
                                ENT_QUOTES,
                                'UTF-8'
                        ) ?>
                    </span>

                </a>

                <a href="/pages/logout.php" class="logout-btn">

                    <i class="bi bi-box-arrow-left"></i>

                    خروج

                </a>

            <?php else: ?>

                <a href="/pages/login.php" class="login-btn">

                    <i class="bi bi-box-arrow-in-left"></i>

                    ورود / ثبت‌نام

                </a>

            <?php endif; ?>

        </div>

    </nav>

</header>
