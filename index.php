<?php

session_start();

require_once __DIR__ . '/core/autoload.php';

// 1. بررسی ورود کاربر
if (!Auth::isLoggedIn()) {
    Url::redirect('/pages/login.php');
}

// 2. دریافت شناسه کاربر از Session
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    Url::redirect('/pages/login.php');
}

// 3. اتصال به دیتابیس
$dbhost = 'mysql';
$dbname = 'task';

$dbuser = getenv('DB_USERNAME');
$dbpass = getenv('DB_PASSWORD');

try {

    $db = DB::db_connection(
            $dbhost,
            $dbuser,
            $dbpass,
            $dbname
    );

    // 4. دریافت تسک‌های کاربر
    $tasks = Tasks::getTasks($db, $user_id);

} catch (Throwable $e) {

    error_log($e->getMessage());

    $tasks = false;

}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>مدیریت وظایف | کاربان</title>

    <?php include __DIR__ . '/includes/bootstrap_link.php'; ?>

    <style>

        body {
            background-color: #f8f9fa;
            font-family: sans-serif;
        }

        .page-title {
            text-align: center;
            font-size: 25px;
            font-weight: bold;
            margin: 35px 0;
        }

        .task-card {
            border: none;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
            border-radius: 12px;
            background: white;
        }

    </style>

</head>

<body>

<!-- Header -->
<?php include __DIR__ . '/includes/header.php'; ?>


<main class="container mt-4">

    <h1 class="page-title">
        مدیریت وظایف
    </h1>


    <!-- Tasks -->
    <?php if ($tasks instanceof mysqli_result): ?>

        <?php if (mysqli_num_rows($tasks) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($tasks)): ?>

                <div class="card task-card">

                    <div class="card-body">

                        <p class="card-text mb-2">
                            <?= htmlspecialchars(
                                    $row['body'],
                                    ENT_QUOTES,
                                    'UTF-8'
                            ) ?>
                        </p>

                        <small class="text-muted">
                            تاریخ ایجاد:

                            <?= htmlspecialchars(
                                    $row['created_date'],
                                    ENT_QUOTES,
                                    'UTF-8'
                            ) ?>
                        </small>

                        <div class="mt-3">

                            <?php if ((int) $row['status'] === 1): ?>

                                <span class="badge badge-success">
                                        انجام‌شده
                                    </span>

                            <?php else: ?>

                                <span class="badge badge-warning">
                                        انجام‌نشده
                                    </span>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>
            <a href="pages/add_task.php">اضافه کردن وظیفه</a>


        <?php else: ?>

            <div class="empty-state">

                <h5>
                    هنوز هیچ وظیفه‌ای ندارید!
                </h5>

                <p class="text-muted mb-0">
                    اولین وظیفه خود را ایجاد کنید.
                </p>
                <a href="pages/add_task.php">اضافه کردن وظیفه</a>

            </div>

        <?php endif; ?>

    <?php else: ?>

        <div class="alert alert-danger text-center">

            دریافت وظایف با مشکل مواجه شد.

        </div>

    <?php endif; ?>

</main>


<!-- Bootstrap JS -->
<?php include __DIR__ . '/includes/bootstrap_js.php'; ?>

</body>
</html>
