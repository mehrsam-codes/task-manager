<?php

session_start();

require_once __DIR__ . '/../core/autoload.php';

if (!Auth::isLoggedIn()) {
    Url::redirect('/pages/login.php');
    exit;
}

$user_id = (int) ($_SESSION['user_id'] ?? 0);

if ($user_id <= 0) {
    Url::redirect('/pages/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Url::redirect('/index.php');
    exit;
}

$submittedToken = $_POST['csrf_token'] ?? '';
$sessionToken = $_SESSION['csrf_token'] ?? '';

if (
    !is_string($submittedToken) ||
    !is_string($sessionToken) ||
    $sessionToken === '' ||
    !hash_equals($sessionToken, $submittedToken)
) {
    $_SESSION['task_error'] = 'درخواست نامعتبر است. صفحه را دوباره بارگذاری کنید.';
    Url::redirect('/index.php');
    exit;
}

$task_id = filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);
$body = $_POST['body'] ?? '';

if (!is_string($body)) {
    $_SESSION['task_error'] = 'متن تسک معتبر نیست.';
    Url::redirect('/index.php');
    exit;
}

$body = trim($body);

if (!$task_id || $task_id <= 0) {
    $_SESSION['task_error'] = 'شناسه تسک معتبر نیست.';
    Url::redirect('/index.php');
    exit;
}

if ($body === '') {
    $_SESSION['task_error'] = 'متن تسک نمی‌تواند خالی باشد.';
    Url::redirect('/index.php');
    exit;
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

    $result = Tasks::updateTask(
        $db,
        $task_id,
        $user_id,
        $body
    );

    if ($result) {
        $_SESSION['task_success'] = 'تسک با موفقیت ویرایش شد!';
    } else {
        $_SESSION['task_error'] = 'ویرایش تسک انجام نشد.';
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $_SESSION['task_error'] = 'خطایی هنگام ویرایش تسک رخ داد.';
}

Url::redirect('/index.php');
exit;
