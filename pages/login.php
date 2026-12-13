<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$success = $_SESSION['signup_success'] ?? null;

unset($_SESSION['signup_success']);

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ورود به حساب کاربری</title>

    <?php include __DIR__ . '/../includes/bootstrap_link.php'; ?>
</head>
<body>
<?php if ($success !== null): ?>

    <div class="alert alert-success text-center">
        <strong>ثبت‌نام موفق!</strong>
        <br>
        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
    </div>

<?php endif; ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h3 class="text-center mb-4">ورود به حساب کاربری</h3>

            <form action="login_back-end.php" method="post">

                <div class="form-group row mb-3">
                    <label for="inputUsername" class="col-sm-3 col-form-label">
                        نام کاربری
                    </label>

                    <div class="col-sm-9">
                        <input
                            type="text"
                            class="form-control"
                            id="inputUsername"
                            name="username"
                            placeholder="نام کاربری خود را وارد کنید"
                            required
                        >
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label for="inputPassword" class="col-sm-3 col-form-label">
                        رمز عبور
                    </label>

                    <div class="col-sm-9">
                        <input
                            type="password"
                            class="form-control"
                            id="inputPassword"
                            name="password"
                            placeholder="رمز عبور خود را وارد کنید"
                            required
                        >
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-sm-9 offset-sm-3">
                        <button type="submit" class="btn btn-primary w-100">
                            ورود
                        </button>
                    </div>
                </div>

            </form>

            <p class="text-center mt-3">
                حساب کاربری ندارید؟
                <a href="signup.php">ثبت‌نام کنید</a>
            </p>

        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/bootstrap_js.php'; ?>

</body>
</html>
