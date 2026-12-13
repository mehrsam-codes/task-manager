<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = $_SESSION['signup_error'] ?? null;
$success = $_SESSION['signup_success'] ?? null;

unset($_SESSION['signup_error']);
unset($_SESSION['signup_success']);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ثبت‌نام | کاربان</title>

    <?php include __DIR__ . '/../includes/bootstrap_link.php'; ?>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #fff5f5;
            font-family: Vazirmatn, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .signup-wrapper {
            width: 100%;
            max-width: 460px;
        }

        .signup-card {
            background: #fff;
            border-radius: 22px;
            padding: 38px;
            border: 1px solid #ffe1e1;
            box-shadow: 0 15px 50px rgba(190, 35, 35, .07);
        }

        .logo-container {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo {
            width: 145px;
            max-height: 110px;
            object-fit: contain;
        }

        .signup-title {
            text-align: center;
            font-size: 25px;
            font-weight: 800;
            color: #252525;
            margin-bottom: 10px;
        }

        .signup-description {
            text-align: center;
            color: #929292;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 32px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 700;
            color: #383838;
            margin-bottom: 10px;
        }

        .form-control {
            height: 52px;
            border: 1px solid #ededed;
            border-radius: 11px;
            padding: 12px 15px;
            font-size: 14px;
            background: #fafafa;
            transition: .2s;
        }

        .form-control:focus {
            background: #fff;
            border-color: #e53935;
            box-shadow: 0 0 0 4px rgba(229, 57, 53, .09);
        }

        .form-control::placeholder {
            color: #b5b5b5;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-left: 48px;
        }

        .toggle-password {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #777;
            cursor: pointer;
            font-size: 19px;
        }

        .signup-btn {
            width: 100%;
            height: 52px;
            background: #e53935;
            color: #fff;
            border: none;
            border-radius: 11px;
            font-size: 15px;
            font-weight: 700;
            transition: .25s;
            margin-top: 8px;
        }

        .signup-btn:hover {
            background: #c62828;
            box-shadow: 0 7px 18px rgba(229, 57, 53, .2);
            transform: translateY(-2px);
        }

        .footer-text {
            text-align: center;
            margin-top: 27px;
            font-size: 13px;
            color: #929292;
        }

        .footer-text a {
            color: #e53935;
            font-weight: 800;
            text-decoration: none;
            margin-right: 4px;
        }

        .footer-text a:hover {
            color: #b71c1c;
        }

        .alert {
            font-size: 13px;
            border-radius: 10px;
            line-height: 1.8;
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .signup-card {
                padding: 28px 22px;
            }

            .signup-title {
                font-size: 22px;
            }
        }
    </style>

</head>

<body>

<div class="signup-wrapper">

    <div class="signup-card">

        <div class="logo-container">
            <img
                    src="../images/logo.jpeg"
                    alt="Karban Logo"
                    class="logo"
            >
        </div>

        <h1 class="signup-title">
            ایجاد حساب کاربری
        </h1>

        <p class="signup-description">
            به کاربان خوش آمدید!
            برای شروع، حساب کاربری خود را بسازید.
        </p>

        <?php if ($error !== null): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($success !== null): ?>
            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="signup_back-end.php" method="POST">

            <!-- Username -->

            <div class="mb-4">

                <label for="username" class="form-label">
                    نام کاربری
                </label>

                <input
                        type="text"
                        class="form-control"
                        id="username"
                        name="username"
                        placeholder="نام کاربری خود را وارد کنید"
                        required
                        minlength="3"
                        maxlength="50"
                        autocomplete="username"
                >

            </div>

            <!-- Password -->

            <div class="mb-4">

                <label for="password" class="form-label">
                    رمز عبور
                </label>

                <div class="password-wrapper">

                    <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="حداقل ۱۲ کاراکتر"
                            required
                            minlength="12"
                            maxlength="1024"
                            autocomplete="new-password"
                    >

                    <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="نمایش رمز عبور"
                            aria-pressed="false"
                    >
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>

                </div>

            </div>

            <button type="submit" class="signup-btn">
                ایجاد حساب کاربری
            </button>

        </form>

        <div class="footer-text">

            قبلاً حساب کاربری ساخته‌اید؟

            <a href="login.php">
                وارد شوید
            </a>

        </div>

    </div>

</div>

<?php include __DIR__ . '/../includes/bootstrap_js.php'; ?>

<script>

    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {

        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        eyeIcon.classList.toggle('bi-eye');
        eyeIcon.classList.toggle('bi-eye-slash');

        togglePassword.setAttribute('aria-pressed', String(isPassword));

        togglePassword.setAttribute(
            'aria-label',
            isPassword ? 'مخفی کردن رمز عبور' : 'نمایش رمز عبور'
        );

    });

</script>

</body>
</html>
