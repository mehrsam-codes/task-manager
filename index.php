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

if (isset($_POST['complete_task'])) {

    $task_id = (int) $_POST['task_id'];
    $user_id = $_SESSION['user_id'];

    Task::complete_task($db, $task_id, $user_id);

    header('Location: tasks.php');
    exit;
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
        :root {
            --primary: #dc3545;
            --primary-dark: #bd2636;
            --primary-soft: #fff1f2;
            --success: #239653;
            --success-soft: #e8f8ef;
            --warning: #b87a0c;
            --warning-soft: #fff5df;
            --text: #1f2330;
            --text-muted: #8a8f9c;
            --border: #ececf0;
            --surface: #ffffff;
            --bg: #f6f7fb;
            --radius: 16px;
            --shadow-sm: 0 2px 10px rgba(20, 24, 40, .04);
            --shadow-md: 0 10px 28px rgba(20, 24, 40, .09);
        }

        * {
            -webkit-tap-highlight-color: transparent;
        }

        body {
            background: var(--bg);
            font-family: 'Vazirmatn', Tahoma, sans-serif;
            color: var(--text);
            line-height: 1.7;
        }

        /* ---------- Layout ---------- */

        .tasks-container {
            max-width: 860px;
            margin: 0 auto;
            padding: 0 16px 70px;
        }

        .page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin: 40px 0 24px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 800;
            margin: 0;
            color: var(--text);
        }

        .page-subtitle {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--text-muted);
        }

        /* ---------- Alerts ---------- */

        .task-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 20px;
            border: none;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 14px;
            box-shadow: var(--shadow-sm);
            animation: slideDown .35s ease both;
        }

        .task-alert i {
            font-size: 18px;
        }

        /* ---------- Stats ---------- */

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: var(--shadow-sm);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-icon.all {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .stat-icon.done {
            background: var(--success-soft);
            color: var(--success);
        }

        .stat-icon.todo {
            background: var(--warning-soft);
            color: var(--warning);
        }

        .stat-number {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ---------- Filters ---------- */

        .filter-bar {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-btn {
            border: 1px solid var(--border);
            background: var(--surface);
            color: #555;
            font-family: inherit;
            font-size: 13px;
            padding: 8px 16px;
            border-radius: 999px;
            cursor: pointer;
            transition: all .2s ease;
        }

        .filter-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .filter-btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 4px 12px rgba(220, 53, 69, .25);
        }

        .filter-empty {
            display: none;
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
            padding: 30px 0;
        }

        /* ---------- Task Card ---------- */

        .task-card {
            position: relative;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px 24px 22px 22px;
            margin-bottom: 14px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow .25s ease, transform .25s ease;
            animation: fadeUp .45s ease both;
            overflow: hidden;
        }

        .task-card::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            right: 0;
            width: 4px;
            background: var(--warning-soft);
            transition: background .2s;
        }

        .task-card.is-done::before {
            background: var(--success);
        }

        .task-card.is-pending::before {
            background: #f0b429;
        }

        .task-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .task-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 18px;
        }

        .task-info {
            flex: 1;
            min-width: 0;
        }

        .task-title {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.9;
            color: var(--text);
            margin: 0 0 8px;
            overflow-wrap: anywhere;
        }

        .task-card.is-done .task-title {
            color: var(--text-muted);
            text-decoration: line-through;
            text-decoration-color: rgba(138, 143, 156, .6);
        }

        .task-date {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--text-muted);
            background: #f5f6f9;
            padding: 3px 10px;
            border-radius: 999px;
        }

        /* ---------- Status ---------- */

        .task-status {
            flex-shrink: 0;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-completed {
            background: var(--success-soft);
            color: var(--success);
        }

        .status-pending {
            background: var(--warning-soft);
            color: var(--warning);
        }

        /* ---------- Actions ---------- */

        .task-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .task-actions form {
            margin: 0;
        }

        .task-delete-btn,
        .task-edit-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
            transition: all .2s ease;
        }

        .task-delete-btn {
            background: #fff;
            border: 1px solid #f3cdd1;
            color: var(--primary);
        }

        .task-delete-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .task-edit-toggle {
            background: #f5f6f9;
            border: 1px solid transparent;
            color: #4a4f5c;
        }

        .task-edit-toggle:hover {
            background: #eceef4;
            color: var(--text);
        }

        .task-edit-toggle[aria-expanded="true"] {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .task-edit-toggle .chevron {
            font-size: 11px;
            transition: transform .25s ease;
        }

        .task-edit-toggle[aria-expanded="true"] .chevron {
            transform: rotate(180deg);
        }

        .task-delete-btn:focus-visible,
        .task-edit-toggle:focus-visible,
        .task-save-btn:focus-visible,
        .filter-btn:focus-visible,
        .add-task-btn:focus-visible {
            outline: 3px solid rgba(220, 53, 69, .3);
            outline-offset: 2px;
        }

        /* ---------- Edit Form ---------- */

        .task-edit-area {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px dashed var(--border);
        }

        .edit-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #555;
            margin-bottom: 8px;
        }

        .task-edit-input {
            display: block;
            width: 100%;
            padding: 12px 14px;
            background: #fafbfc;
            border: 1px solid #e3e5ea;
            border-radius: 12px;
            outline: none;
            resize: vertical;
            min-height: 90px;
            font-family: inherit;
            font-size: 14px;
            line-height: 1.8;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .task-edit-input:focus {
            background: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(220, 53, 69, .08);
        }

        .task-save-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            background: var(--primary);
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
        }

        .task-save-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        /* ---------- Add Task Button ---------- */

        .add-task-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            background: var(--primary);
            color: #fff !important;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 6px 16px rgba(220, 53, 69, .22);
            transition: all .25s ease;
        }

        .add-task-btn i {
            font-size: 18px;
        }

        .add-task-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(220, 53, 69, .3);
        }

        .add-task-btn:active {
            transform: scale(.97);
        }

        .add-task-wrapper {
            margin-top: 28px;
            text-align: center;
        }

        /* ---------- Empty / Error ---------- */

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            border-radius: 20px;
            background: var(--surface);
            border: 1px dashed #e0e2e8;
            box-shadow: var(--shadow-sm);
        }

        .empty-state i.empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: var(--primary-soft);
            font-size: 38px;
            color: var(--primary);
            margin-bottom: 18px;
        }

        .empty-state h5 {
            font-weight: 800;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 24px;
        }

        .db-error {
            border: none;
            border-radius: 14px;
            padding: 18px;
            box-shadow: var(--shadow-sm);
        }

        /* ---------- Animations ---------- */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }

        /* ---------- Responsive ---------- */

        @media (max-width: 576px) {

            .page-head {
                margin: 26px 0 18px;
            }

            .page-title {
                font-size: 21px;
            }

            .page-head .add-task-btn {
                width: 100%;
            }

            .stats-row {
                gap: 8px;
            }

            .stat-card {
                flex-direction: column;
                text-align: center;
                gap: 6px;
                padding: 12px 6px;
            }

            .stat-icon {
                width: 36px;
                height: 36px;
                font-size: 17px;
            }

            .task-card {
                padding: 18px 16px;
            }

            .task-header {
                flex-direction: column-reverse;
                gap: 10px;
            }

            .task-actions {
                width: 100%;
            }

            .task-actions form,
            .task-edit-toggle {
                flex: 1;
            }

            .task-delete-btn,
            .task-edit-toggle {
                width: 100%;
                padding: 10px 12px;
                font-size: 12px;
            }

            .task-save-btn {
                width: 100%;
                justify-content: center;
            }

        }
    </style>

</head>

<body>

    <!-- Header -->
    <?php include __DIR__ . '/includes/header.php'; ?>


    <main class="container tasks-container">

        <!-- Page Title -->
        <div class="page-head">

            <div>

                <h1 class="page-title">
                    مدیریت وظایف
                </h1>

                <p class="page-subtitle">
                    وظایف خود را مشاهده، ویرایش و مدیریت کنید.
                </p>

            </div>

            <a href="pages/add_task.php" class="add-task-btn">

                <i class="bi bi-plus-lg"></i>

                <span>افزودن وظیفه جدید</span>

            </a>

        </div>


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


        <!-- Stats & Filters (فقط با جاوااسکریپت پر و نمایش داده می‌شوند) -->
        <div id="tasksToolbar" hidden>

            <div class="stats-row">

                <div class="stat-card">
                    <div class="stat-icon all"><i class="bi bi-list-task"></i></div>
                    <div>
                        <div class="stat-number" id="statAll">0</div>
                        <div class="stat-label">همه وظایف</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon done"><i class="bi bi-check2-circle"></i></div>
                    <div>
                        <div class="stat-number" id="statDone">0</div>
                        <div class="stat-label">انجام‌شده</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon todo"><i class="bi bi-hourglass-split"></i></div>
                    <div>
                        <div class="stat-number" id="statTodo">0</div>
                        <div class="stat-label">انجام‌نشده</div>
                    </div>
                </div>

            </div>

            <div class="filter-bar" role="tablist" aria-label="فیلتر وظایف">
                <button type="button" class="filter-btn active" data-filter="all">همه</button>
                <button type="button" class="filter-btn" data-filter="pending">انجام‌نشده</button>
                <button type="button" class="filter-btn" data-filter="done">انجام‌شده</button>
            </div>

        </div>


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
                                onsubmit="return confirm('از حذف این تسک مطمئنی؟');">

                                <input
                                    type="hidden"
                                    name="task_id"
                                    value="<?= (int) $row['id'] ?>">

                                <button
                                    type="submit"
                                    class="task-delete-btn">

                                    <i class="bi bi-trash3"></i>

                                    حذف تسک

                                </button>

                            </form>


                            <!-- Edit Toggle -->
                            <button
                                type="button"
                                class="task-edit-toggle"
                                data-bs-toggle="collapse"
                                data-bs-target="#editTask<?= (int) $row['id'] ?>"
                                aria-expanded="false"
                                aria-controls="editTask<?= (int) $row['id'] ?>">

                                <i class="bi bi-pencil-square"></i>

                                ویرایش تسک

                                <i class="bi bi-chevron-down chevron"></i>

                            </button>

                        </div>


                        <!-- Edit Form -->
                        <div
                            class="collapse task-edit-area"
                            id="editTask<?= (int) $row['id'] ?>">

                            <form
                                action="pages/edit.php"
                                method="POST">

                                <input
                                    type="hidden"
                                    name="task_id"
                                    value="<?= (int) $row['id'] ?>">

                                <label class="edit-label">

                                    ویرایش توضیحات تسک

                                </label>

                                <textarea
                                    name="body"
                                    class="task-edit-input"
                                    rows="3"
                                    required><?= htmlspecialchars(
                                                    $row['body'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?></textarea>

                                <form method="POST">
                                    <input type="hidden" name="task_id" value="<?= $task['id'] ?>">

                                    <button type="submit" name="complete_task">
                                        انجام شد ✓
                                    </button>
                                </form>
                                <button
                                    type="submit"
                                    class="task-save-btn">

                                    <i class="bi bi-check2"></i>

                                    ذخیره تغییرات

                                </button>

                            </form>

                        </div>

                    </div>

                <?php endwhile; ?>


                <div class="filter-empty" id="filterEmpty">
                    وظیفه‌ای با این فیلتر پیدا نشد.
                </div>


            <?php else: ?>


                <!-- Empty State -->
                <div class="empty-state">

                    <i class="bi bi-clipboard-check empty-icon"></i>

                    <h5>
                        هنوز هیچ وظیفه‌ای ندارید!
                    </h5>

                    <p>
                        با دکمه‌ی «افزودن وظیفه جدید» در بالای صفحه، اولین وظیفه خود را ایجاد کنید.
                    </p>

                </div>


            <?php endif; ?>


        <?php else: ?>


            <!-- Database Error -->
            <div class="alert alert-danger text-center db-error">

                دریافت وظایف با مشکل مواجه شد.

            </div>


        <?php endif; ?>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <!-- Bootstrap JS -->
    <?php include __DIR__ . '/includes/bootstrap_js.php'; ?>


    <script>
        (function() {

            var cards = Array.prototype.slice.call(document.querySelectorAll('.task-card'));

            if (!cards.length) {
                return;
            }

            var done = 0;

            // تعیین وضعیت هر کارت از روی بج وضعیت + انیمیشن پله‌ای
            cards.forEach(function(card, i) {

                var isDone = !!card.querySelector('.status-completed');

                card.classList.add(isDone ? 'is-done' : 'is-pending');
                card.dataset.state = isDone ? 'done' : 'pending';
                card.style.animationDelay = Math.min(i * 50, 400) + 'ms';

                if (isDone) {
                    done++;
                }

            });

            // آمار
            document.getElementById('statAll').textContent = cards.length;
            document.getElementById('statDone').textContent = done;
            document.getElementById('statTodo').textContent = cards.length - done;
            document.getElementById('tasksToolbar').hidden = false;

            // فیلتر
            var buttons = document.querySelectorAll('.filter-btn');
            var emptyMsg = document.getElementById('filterEmpty');

            buttons.forEach(function(btn) {

                btn.addEventListener('click', function() {

                    var filter = btn.dataset.filter;
                    var visible = 0;

                    buttons.forEach(function(b) {
                        b.classList.toggle('active', b === btn);
                    });

                    cards.forEach(function(card) {

                        var show = filter === 'all' || card.dataset.state === filter;

                        card.style.display = show ? '' : 'none';

                        if (show) {
                            visible++;
                        }

                    });

                    emptyMsg.style.display = visible ? 'none' : 'block';

                });

            });

        })();
    </script>

</body>

</html>