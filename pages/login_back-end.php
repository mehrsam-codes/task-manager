<?php
session_start();

require_once __DIR__ . '/../core/autoload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Url::redirect('/pages/login.php');
    exit;
}

if (!empty($_SESSION['is_logged_in'])) {
    Url::redirect('/index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'لطفاً تمام فیلدها را تکمیل کنید.';
    Url::redirect('/pages/login.php');
    exit;
}

try {

    $db = DB::db_connection(
        'mysql',
        'mehrsam',
        'mehrsam_10',
        'task'
    );

    $login = Auth::signIn($db, $username, $password);

    if ($login === true) {
        Url::redirect('/index.php');
        exit;
    }

    $_SESSION['login_error'] = 'نام کاربری یا رمز عبور اشتباه است.';

    Url::redirect('/pages/login.php');
    exit;

} catch (Throwable $e) {

    error_log($e->getMessage());

    $_SESSION['login_error'] = 'خطایی رخ داد. لطفاً دوباره تلاش کنید.';

    Url::redirect('/pages/login.php');
    exit;
}
