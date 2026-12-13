<?php
session_start();
require_once __DIR__ . '/../core/autoload.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Url::redirect('/signup.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validation
if ($username === '' || $password === '') {
    $_SESSION['signup_error'] = 'تمام فیلدها الزامی هستند.';
    Url::redirect('/signup.php');
    exit;
}

if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
    $_SESSION['signup_error'] = 'نام کاربری باید بین ۳ تا ۵۰ کاراکتر باشد.';
    Url::redirect('/signup.php');
    exit;
}

if (strlen($password) < 12) {
    $_SESSION['signup_error'] = 'رمز عبور باید حداقل 12 کاراکتر باشد.';
    Url::redirect('/signup.php');
    exit;
}
if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])[A-Za-z0-9_@#$!%-]+$/', $password)) {
    $_SESSION['signup_error'] = 'رمز عبور باید شامل حروف کوچک، حداقل یک حرف بزرگ و یک عدد باشد.';
    Url::redirect('/pages/signup.php');
    exit;
}
try {

    $conn = DB::db_connection(
        'mysql',
        'mehrsam',
        'mehrsam_10',
        'task'
    );

    $result = Auth::signup($conn, $username, $password);

    if ($result === true) {

        $_SESSION['signup_success'] = ' ثبت‌نام با موفقیت انجام شد. لطفا وارد شوید !';

        Url::redirect('/pages/login.php');
        exit;
    }

    $_SESSION['signup_error'] = $result;

    Url::redirect('/pages/signup.php');
    exit;

} catch (Throwable $e) {

    error_log($e->getMessage());

    $_SESSION['signup_error'] = 'خطایی رخ داد. لطفاً دوباره تلاش کنید.';

    Url::redirect('/pages/signup.php');
    exit;
}
