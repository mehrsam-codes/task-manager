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

// 5. دریافت پیام‌های موقت
$taskSuccess = $_SESSION['task_success'] ?? null;
$taskError = $_SESSION['task_error'] ?? null;

unset($_SESSION['task_success']);
unset($_SESSION['task_error']);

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
            background: #f7f8fa;
            font-family: 'Vazirmatn', sans-serif;
            color: #292929;
        }

        /* Page */

        .page-title {
            text-align: center;
            font-size: 25px;
            font-weight: 800;
            margin: 35px 0;
            color: #292929;
        }

        .tasks-container {
            max-width: 1050px;
            margin: 0 auto;
            padding-bottom: 50px;
        }

        /* Alerts */

        .task-alert {
            max-width: 1050px;
            margin: 20px auto;
            border-radius: 10px;
        }

        /* Task Card */

        .task-card {
            background: #fff;
            border: 1px solid #eeeeee;
            border-radius: 16px;
            padding: 23px;
            margin-bottom: 17px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .035);
            transition: all .25s ease;
        }

        .task-card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, .065);
            transform: translateY(-2px);
        }

        /* Task Header */

        .task-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .task-info {
            flex: 1;
            min-width: 0;
        }

        .task-title {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.9;
            color: #292929;
            margin: 0 0 10px;
            overflow-wrap: anywhere;
        }

        .task-date {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #999;
        }

        /* Status */

        .task-status {
            flex-shrink: 0;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .status-completed {
            background: #e8f8ef;
            color: #239653;
        }

        .status-pending {
            background: #fff5df;
            color: #bd851b;
        }

        /* Task Actions */

        .task-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .task-delete-btn,
        .task-edit-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
            transition: all .2s ease;
        }

        /* Delete Button */

        .task-delete-btn {
            background: #fff;
            border: 1px solid #f0c5ca;
            color: #dc3545;
        }

        .task-delete-btn:hover {
            background: #dc3545;
            color: #fff;
        }

        /* Edit Toggle */

        .task-edit-toggle {
            background: #fff4f4;
            border: 1px solid #f5d6d9;
            color: #cf3546;
        }

        .task-edit-toggle:hover {
            background: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }

        .task-edit-toggle i {
            transition: transform .25s ease;
        }

        .task-edit-toggle[aria-expanded="true"] i {
            transform: rotate(180deg);
        }

        /* Edit Form */

        .task-edit-area {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f0;
        }

        .edit-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #555;
            margin-bottom: 10px;
        }

        .task-edit-input {
            display: block;
            width: 100%;
            padding: 13px;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            outline: none;
            resize: vertical;
            font-family: inherit;
            font-size: 14px;
            line-height: 1.8;
            transition: .2s;
        }

        .task-edit-input:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, .08);
        }

        .task-save-btn {
            margin-top: 12px;
            padding: 10px 18px;
            border: none;
            border-radius: 9px;
            background: #dc3545;
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
            transition: .2s;
        }

        .task-save-btn:hover {
            background: #bd2635;
        }

        /* Add Task Button */

        .add-task-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 23px;
            background: #dc3545;
            color: #fff !important;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 5px 14px rgba(220, 53, 69, .18);
            transition: all .25s ease;
        }

        .add-task-btn i {
            font-size: 19px;
        }

        .add-task-btn:hover {
            background: #bd2636;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(220, 53, 69, .25);
        }

        .add-task-btn:active {
            transform: scale(.97);
        }

        .add-task-wrapper {
            margin-top: 25px;
            text-align: center;
        }

        /* Empty State */

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid #eee;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .035);
        }

        .empty-state i {
            display: block;
            font-size: 42px;
            color: #dc3545;
            margin-bottom: 15px;
        }

        .empty-state h5 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #999;
            font-size: 13px;
            margin-bottom: 22px;
        }

        /* Responsive */

        @media (max-width: 576px) {

            .page-title {
                font-size: 21px;
                margin: 25px 0;
            }

            .task-card {
                padding: 17px;
            }

            .task-header {
                flex-direction: column;
            }

            .task-actions {
                width: 100%;
            }

            .task-delete-btn,
            .task-edit-toggle {
                padding: 9px 12px;
                font-size: 12px;
            }

        }

    </style>

</head>

<body>

<!-- Header -->
<?php include __DIR__ . '/includes/header.php'; ?>


<main class="container tasks-container">

    <!-- Page Title -->
    <h1 class="page-title">
        مدیریت وظایف
    </h1>


    <!-- Success Message -->
    <?php if ($taskSuccess): ?>

        <div class="alert alert-success task-alert">

            <i class="bi bi-check-circle-fill"></i>

            <?= htmlspecialchars($taskSuccess, ENT_QUOTES, 'UTF-8') ?>

        </div>

    <?php endif; ?>


    <!-- Error Message -->
    <?php if ($taskError): ?>

        <div class="alert alert-danger task-alert">

            <i class="bi bi-exclamation-circle-fill"></i>

            <?= htmlspecialchars($taskError, ENT_QUOTES, 'UTF-8') ?>

        </div>

    <?php endif; ?>


    <!-- Tasks -->
    <?php if ($tasks instanceof mysqli_result): ?>

        <?php if (mysqli_num_rows($tasks) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($tasks)): ?>

                <div class="task-card">

                    <!-- Task Header -->
                    <div class="task-header">

                        <div class="task-info">

                            <h5 class="task-title">

                                <?= htmlspecialchars(
                                        $row['body'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                ) ?>

                            </h5>

                            <span class="task-date">

                                <i class="bi bi-calendar3"></i>

                                تاریخ ایجاد:

                                <?= htmlspecialchars(
                                        $row['created_date'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                ) ?>

                            </span>

                        </div>


                        <!-- Task Status -->
                        <div class="task-status">

                            <?php if ((int) $row['status'] === 1): ?>

                                <span class="status-badge status-completed">

                                    <i class="bi bi-check-circle-fill"></i>

                                    انجام‌شده

                                </span>

                            <?php else: ?>

                                <span class="status-badge status-pending">

                                    <i class="bi bi-clock"></i>

                                    انجام‌نشده

                                </span>

                            <?php endif; ?>

                        </div>

                    </div>


                    <!-- Task Actions -->
                    <div class="task-actions">

                        <!-- Delete Form -->
                        <form
                                action="pages/delete.php"
                                method="POST"
                                onsubmit="return confirm('از حذف این تسک مطمئنی؟');"
                        >

                            <input
                                    type="hidden"
                                    name="task_id"
                                    value="<?= (int) $row['id'] ?>"
                            >

                            <button
                                    type="submit"
                                    class="task-delete-btn"
                            >

                                <i class="bi bi-trash3"></i>

                                حذف تسک

                            </button>

                        </form>


                        <!-- Edit Toggle -->
                        <button
                                type="button"
                                class="task-edit-toggle"
                                data-toggle="collapse"
                                data-target="#editTask<?= (int) $row['id'] ?>"
                                aria-expanded="false"
                                aria-controls="editTask<?= (int) $row['id'] ?>"
                        >

                            <i class="bi bi-pencil-square"></i>

                            ویرایش تسک

                            <i class="bi bi-chevron-down"></i>

                        </button>

                    </div>


                    <!-- Edit Form -->
                    <div
                            class="collapse task-edit-area"
                            id="editTask<?= (int) $row['id'] ?>"
                    >

                        <form
                                action="pages/edit.php"
                                method="POST"
                        >

                            <input
                                    type="hidden"
                                    name="task_id"
                                    value="<?= (int) $row['id'] ?>"
                            >

                            <label class="edit-label">

                                ویرایش توضیحات تسک

                            </label>

                            <textarea
                                    name="body"
                                    class="task-edit-input"
                                    rows="3"
                                    required
                            ><?= htmlspecialchars(
                                        $row['body'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                ) ?></textarea>


                            <button
                                    type="submit"
                                    class="task-save-btn"
                            >

                                <i class="bi bi-check2"></i>

                                ذخیره تغییرات

                            </button>

                        </form>

                    </div>

                </div>

            <?php endwhile; ?>


            <!-- Add Task -->
            <div class="add-task-wrapper">

                <a href="pages/add_task.php" class="add-task-btn">

                    <i class="bi bi-plus-lg"></i>

                    <span>افزودن وظیفه جدید</span>

                </a>

            </div>


        <?php else: ?>


            <!-- Empty State -->
            <div class="empty-state">

                <i class="bi bi-clipboard-check"></i>

                <h5>
                    هنوز هیچ وظیفه‌ای ندارید!
                </h5>

                <p>
                    اولین وظیفه خود را ایجاد کنید.
                </p>

                <a href="pages/add_task.php" class="add-task-btn">

                    <i class="bi bi-plus-lg"></i>

                    افزودن وظیفه جدید

                </a>

            </div>


        <?php endif; ?>


    <?php else: ?>


        <!-- Database Error -->
        <div class="alert alert-danger text-center">

            دریافت وظایف با مشکل مواجه شد.

        </div>


    <?php endif; ?>

</main>


<!-- Bootstrap JS -->
<?php include __DIR__ . '/includes/bootstrap_js.php'; ?>


</body>
</html>
