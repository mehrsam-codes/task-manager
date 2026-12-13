<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = $_SESSION['login_error'] ?? null;
$success = $_SESSION['signup_success'] ?? null;

unset($_SESSION['login_error']);
unset($_SESSION['signup_success']);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ورود به حساب کاربری | کاربان</title>

    <?php include __DIR__ . '/../includes/bootstrap_link.php'; ?>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Vazirmatn -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap">

    <style>
        * {
            font-family: 'Vazirmatn', sans-serif;
        }

        body {
            background: #fff5f5;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
        }

        .login-card {
            width: 100%;
            max-width: 460px;
            background: #fff;
            border: 1px solid #f3e5e5;
            border-radius: 22px;
            padding: 40px 34px;
            box-shadow: 0 10px 35px rgba(180, 50, 50, 0.06);
        }

        .logo {
            width: 90px;
            height: 90px;
            object-fit: contain;
            display: block;
            margin: 0 auto 20px;
        }

        .login-title {
            font-size: 23px;
            font-weight: 800;
            text-align: center;
            color: #222;
            margin-bottom: 10px;
        }

        .login-description {
            text-align: center;
            color: #999;
            font-size: 13px;
            margin-bottom: 30px;
            line-height: 2;
        }

        .form-label {
            font-size: 14px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .form-control {
            height: 48px;
            border-radius: 11px;
            background: #fafafa;
            border: 1px solid #eaeaea;
            font-size: 13px;
            padding: 10px 14px;
            transition: 0.2s;
        }

        .form-control:focus {
            background: #fff;
            border-color: #e53935;
            box-shadow: 0 0 0 3px rgba(229, 57, 53, 0.08);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-left: 48px;
        }

        .toggle-password {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #777;
            font-size: 18px;
            cursor: pointer;
            padding: 5px;
        }

        .toggle-password:focus {
            outline: none;
        }

        .login-btn {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 11px;
            background: #e53935;
            color: white;
            font-size: 14px;
            font-weight: 800;
            margin-top: 12px;
            transition: 0.2s;
        }

        .login-btn:hover {
            background: #c62828;
            color: white;
        }

        .login-footer {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #999;
        }

        .login-footer a {
            color: #e53935;
            font-weight: 700;
            text-decoration: none;
            margin-right: 5px;
        }

        .alert {
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.8;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 22px;
            }
        }
    </style>

</head>

<body>

<div class="login-card">

    <!-- Logo -->
    <img
            src="../images/logo.jpeg"
            alt="لوگوی کاربان"
            class="logo"
    >

    <!-- Title -->
    <h3 class="login-title">
        ورود به حساب کاربری
    </h3>

    <p class="login-description">
        خوش آمدید! برای ادامه وارد حساب کاربری خود شوید.
    </p>

    <!-- Error Message -->
    <?php if ($error !== null): ?>
        <div class="alert alert-danger text-center" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <!-- Success Message -->
    <?php if ($success !== null): ?>
        <div class="alert alert-success text-center" role="alert">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form action="login_back-end.php" method="POST">

        <!-- Username -->
        <div class="form-group mb-4">

            <label for="inputUsername" class="form-label">
                نام کاربری
            </label>

            <input
                    type="text"
                    class="form-control"
                    id="inputUsername"
                    name="username"
                    placeholder="نام کاربری خود را وارد کنید"
                    autocomplete="username"
                    required
            >

        </div>

        <!-- Password -->
        <div class="form-group mb-4">

            <label for="inputPassword" class="form-label">
                رمز عبور
            </label>

            <div class="password-wrapper">

                <input
                        type="password"
                        class="form-control"
                        id="inputPassword"
                        name="password"
                        placeholder="رمز عبور خود را وارد کنید"
                        autocomplete="current-password"
                        required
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

        <!-- Submit -->
        <button type="submit" class="btn login-btn">
            ورود به حساب کاربری
        </button>

    </form>

    <!-- Footer -->
    <div class="login-footer">

        حساب کاربری ندارید؟

        <a href="signup.php">
            ثبت‌نام کنید
        </a>

    </div>

</div>

<?php include __DIR__ . '/../includes/bootstrap_js.php'; ?>

<!-- Password Toggle -->
<script>
    const passwordInput = document.getElementById('inputPassword');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {

        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        eyeIcon.classList.toggle('bi-eye', !isPassword);
        eyeIcon.classList.toggle('bi-eye-slash', isPassword);

        togglePassword.setAttribute('aria-pressed', String(isPassword));

        togglePassword.setAttribute(
            'aria-label',
            isPassword ? 'مخفی کردن رمز عبور' : 'نمایش رمز عبور'
        );

    });
</script>

</body>
</html>
