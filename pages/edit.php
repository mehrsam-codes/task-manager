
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

// دریافت اطلاعات فرم
$task_id = filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);
$body = trim($_POST['body'] ?? '');

// اعتبارسنجی اطلاعات
if (!$task_id || $task_id <= 0) {
    $_SESSION['task_error'] = 'شناسه تسک معتبر نیست.';
    Url::redirect('/index.php');
}

if ($body === '') {
    $_SESSION['task_error'] = 'متن تسک نمی‌تواند خالی باشد.';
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
