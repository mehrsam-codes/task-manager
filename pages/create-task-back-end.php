<?php
session_start();

require_once __DIR__ . '/../core/autoload.php';

if (!Auth::isLoggedIn()) {
    Url::redirect('/pages/login.php');
}

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    Url::redirect('/pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Url::redirect('/index.php');
}

$body = trim($_POST['body'] ?? '');

if ($body === '') {
    $_SESSION['task_error'] = 'لطفاً توضیحات تسک را وارد کنید.';
    Url::redirect('/index.php');
}

try {

    $dbhost = 'mysql';
    $dbname = 'task';

    $dbuser = getenv('DB_USERNAME');
    $dbpass = getenv('DB_PASSWORD');

    $db = DB::db_connection(
        $dbhost,
        $dbuser,
        $dbpass,
        $dbname
    );

    $result = Tasks::createTask($db, $user_id, $body);

    if ($result) {
        $_SESSION['task_success'] = 'تسک شما با موفقیت ایجاد شد!';
    } else {
        $_SESSION['task_error'] = 'ثبت تسک انجام نشد. دوباره تلاش کنید.';
    }

} catch (Throwable $e) {

    $_SESSION['task_error'] = 'مشکلی در ثبت تسک به وجود آمد.';

}

Url::redirect('/index.php');
