<?php

session_start();

require_once __DIR__ . '/../core/autoload.php';

// بررسی ورود کاربر
if (!Auth::isLoggedIn()) {
    Url::redirect('/pages/login.php');
}

// دریافت شناسه کاربر از Session
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    Url::redirect('/pages/login.php');
}

// فقط درخواست POST پذیرفته می‌شود
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Url::redirect('/index.php');
}

// دریافت شناسه تسک
$task_id = filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);

if (!$task_id || $task_id <= 0) {
    $_SESSION['task_error'] = 'شناسه تسک معتبر نیست.';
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

    $result = Tasks::deleteTask($db, $task_id, $user_id);

    if ($result) {
        $_SESSION['task_success'] = 'تسک با موفقیت حذف شد!';
    } else {
        $_SESSION['task_error'] = 'حذف تسک انجام نشد.';
    }

} catch (Throwable $e) {

    $_SESSION['task_error'] = 'خطایی هنگام حذف تسک رخ داد.';

}

Url::redirect('/index.php');
