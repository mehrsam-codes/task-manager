<?php

$error = $error ?? null;
$success = $success ?? null;

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ورود به حساب کاربری | کاربان</title>

    <!-- Bootstrap -->
    <?php include __DIR__ . '/../../includes/bootstrap_link.php'; ?>

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Vazirmatn -->
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap">

    <!-- Login CSS -->
    <link rel="stylesheet" href="/assets/css/login.css">

</head>

<body>

    <div class="login-card">

        <!-- Logo -->
        <img
            src="/assets/images/logo.jpeg"
            alt="لوگوی کاربان"
            class="logo">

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
        <form action="/login" method="POST">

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
                    required>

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
                        required>

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="نمایش رمز عبور"
                        aria-pressed="false">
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

            <a href="/signup">
                ثبت‌نام کنید
            </a>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <?php include __DIR__ . '/../../includes/bootstrap_js.php'; ?>

    <!-- Password Toggle -->
    <script>
        const passwordInput = document.getElementById('inputPassword');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function() {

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