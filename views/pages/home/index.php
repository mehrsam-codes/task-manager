<?php



if (!Auth::isLoggedIn()) {
    Url::redirect('/pages/login.php');
    exit;
}

$user_id = (int) ($_SESSION['user_id'] ?? 0);

if ($user_id <= 0) {
    Url::redirect('/pages/login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrf_token = $_SESSION['csrf_token'];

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
} catch (Throwable $e) {

    error_log('Complete Task Error: ' . $e->getMessage());

    $_SESSION['task_error'] = $e->getMessage();
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['complete_task'])
) {

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !hash_equals($csrf_token, $submittedToken)
    ) {
        $_SESSION['task_error'] = 'درخواست نامعتبر است. صفحه را دوباره بارگذاری کنید.';
    } else {

        $task_id = filter_input(
            INPUT_POST,
            'task_id',
            FILTER_VALIDATE_INT
        );

        if (!$db || !$task_id || $task_id <= 0) {
            $_SESSION['task_error'] = 'اطلاعات وظیفه معتبر نیست.';
        } else {
            try {
                $result = Tasks::complete_task(
                    $db,
                    $task_id,
                    $user_id
                );

                if ($result) {
                    $_SESSION['task_success'] = 'وظیفه با موفقیت تکمیل شد.';
                } else {
                    $_SESSION['task_error'] = 'تکمیل وظیفه انجام نشد.';
                }
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $_SESSION['task_error'] = 'خطایی هنگام تکمیل وظیفه رخ داد.';
            }
        }
    }

    header('Location: index.php');
    exit;
}

try {
    $tasks = $db
        ? Tasks::getTasks($db, $user_id)
        : false;
} catch (Throwable $e) {
    error_log($e->getMessage());
    $tasks = false;
}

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
        }

        .page-subtitle {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--text-muted);
        }

        .task-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            border: none;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 14px;
        }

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
            padding: 16px;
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
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
        }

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
        }

        .filter-btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .filter-empty {
            display: none;
            text-align: center;
            color: var(--text-muted);
            padding: 30px 0;
        }

        .task-card {
            position: relative;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px 24px;
            margin-bottom: 14px;
            box-shadow: var(--shadow-sm);
            transition: .2s;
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
        }

        .task-card.is-done::before {
            background: var(--success);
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
            margin: 0 0 8px;
            overflow-wrap: anywhere;
        }

        .task-card.is-done .task-title {
            color: var(--text-muted);
            text-decoration: line-through;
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
        .task-edit-toggle,
        .task-complete-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
            transition: .2s;
        }

        .task-delete-btn {
            background: white;
            border: 1px solid #f3cdd1;
            color: var(--primary);
        }

        .task-delete-btn:hover {
            background: var(--primary);
            color: white;
        }

        .task-edit-toggle {
            background: #f5f6f9;
            border: 1px solid transparent;
            color: #4a4f5c;
        }

        .task-edit-toggle:hover {
            background: #eceef4;
        }

        .task-complete-btn {
            background: var(--success-soft);
            border: 1px solid #c8ead5;
            color: var(--success);
        }

        .task-complete-btn:hover {
            background: var(--success);
            color: white;
        }

        .task-edit-area {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px dashed var(--border);
        }

        .edit-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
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
        }

        .task-edit-input:focus {
            background: white;
            border-color: var(--primary);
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
            color: white;
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
        }

        .task-save-btn:hover {
            background: var(--primary-dark);
        }

        .add-task-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            background: var(--primary);
            color: white !important;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none !important;
        }

        .add-task-btn:hover {
            background: var(--primary-dark);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            border-radius: 20px;
            background: white;
            border: 1px dashed #e0e2e8;
        }

        .empty-state h5 {
            font-weight: 800;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 14px;
        }

        .db-error {
            border: none;
            border-radius: 14px;
            padding: 18px;
        }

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

            .task-actions button {
                width: 100%;
            }
        }
    </style>

</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="container tasks-container">

        <div class="page-head">

            <div>
                <h1 class="page-title">مدیریت وظایف</h1>

                <p class="page-subtitle">
                    وظایف خود را مشاهده، ویرایش و مدیریت کنید.
                </p>
            </div>

            <a href="pages/add_task.php" class="add-task-btn">
                <i class="bi bi-plus-lg"></i>
                افزودن وظیفه جدید
            </a>

        </div>

        <?php if ($taskSuccess): ?>
            <div class="alert alert-success task-alert">
                <i class="bi bi-check-circle-fill"></i>
                <?= htmlspecialchars($taskSuccess, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($taskError): ?>
            <div class="alert alert-danger task-alert">
                <i class="bi bi-exclamation-circle-fill"></i>
                <?= htmlspecialchars($taskError, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($tasks instanceof mysqli_result): ?>

            <?php
            $allTasks = [];
            $total = 0;
            $completed = 0;
            $pending = 0;

            while ($item = mysqli_fetch_assoc($tasks)) {
                $allTasks[] = $item;
                $total++;

                if ((int) $item['status'] === 1) {
                    $completed++;
                } else {
                    $pending++;
                }
            }
            ?>

            <div class="stats-row">

                <div class="stat-card">
                    <div class="stat-icon all">
                        <i class="bi bi-list-task"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?= $total ?></div>
                        <div class="stat-label">همه وظایف</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon done">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?= $completed ?></div>
                        <div class="stat-label">انجام‌شده</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon todo">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?= $pending ?></div>
                        <div class="stat-label">انجام‌نشده</div>
                    </div>
                </div>

            </div>

            <div class="filter-bar">
                <button type="button" class="filter-btn active" data-filter="all">
                    همه
                </button>

                <button type="button" class="filter-btn" data-filter="pending">
                    انجام‌نشده
                </button>

                <button type="button" class="filter-btn" data-filter="done">
                    انجام‌شده
                </button>
            </div>

            <?php if ($total > 0): ?>

                <?php foreach ($allTasks as $row): ?>

                    <?php
                    $isDone = (int) $row['status'] === 1;
                    $taskId = (int) $row['id'];
                    ?>

                    <div class="task-card <?= $isDone ? 'is-done' : 'is-pending' ?>"
                        data-status="<?= $isDone ? 'done' : 'pending' ?>">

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

                            <div class="task-status">

                                <?php if ($isDone): ?>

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

                        <div class="task-actions">

                            <?php if (!$isDone): ?>

                                <form method="POST" action="index.php">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars(
                                                    $csrf_token,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>">

                                    <input
                                        type="hidden"
                                        name="task_id"
                                        value="<?= $taskId ?>">

                                    <button
                                        type="submit"
                                        name="complete_task"
                                        value="1"
                                        class="task-complete-btn">

                                        <i class="bi bi-check-circle"></i>
                                        انجام شد

                                    </button>

                                </form>

                            <?php endif; ?>

                            <form
                                action="pages/delete.php"
                                method="POST"
                                onsubmit="return confirm('از حذف این تسک مطمئنی؟');">

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars(
                                                $csrf_token,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>">

                                <input
                                    type="hidden"
                                    name="task_id"
                                    value="<?= $taskId ?>">

                                <button
                                    type="submit"
                                    class="task-delete-btn">

                                    <i class="bi bi-trash3"></i>
                                    حذف تسک

                                </button>

                            </form>

                            <button
                                type="button"
                                class="task-edit-toggle"
                                data-bs-toggle="collapse"
                                data-bs-target="#editTask<?= $taskId ?>"
                                aria-expanded="false"
                                aria-controls="editTask<?= $taskId ?>">

                                <i class="bi bi-pencil-square"></i>
                                ویرایش تسک
                                <i class="bi bi-chevron-down"></i>

                            </button>

                        </div>

                        <div
                            class="collapse task-edit-area"
                            id="editTask<?= $taskId ?>">
                            <?php if ((int) $row['status'] === 0): ?>

                                <form action="pages/edit.php" method="POST">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

                                    <input
                                        type="hidden"
                                        name="task_id"
                                        value="<?= $taskId ?>">

                                    <label class="edit-label">
                                        ویرایش توضیحات تسک
                                    </label>

                                    <textarea
                                        name="body"
                                        class="task-edit-input"
                                        rows="3"
                                        required><?= htmlspecialchars($row['body'], ENT_QUOTES, 'UTF-8') ?></textarea>

                                    <button type="submit" class="task-save-btn">
                                        <i class="bi bi-check2"></i>
                                        ذخیره تغییرات
                                    </button>

                                </form>

                            <?php else: ?>

                                <span>وقتی تسک انجام شده است نمی‌توانی تغییرش بدهی!</span>

                            <?php endif; ?>
                        </div>

                    </div>

                <?php endforeach; ?>

                <div class="filter-empty" id="filterEmpty">
                    وظیفه‌ای با این فیلتر پیدا نشد.
                </div>

            <?php else: ?>

                <div class="empty-state">

                    <i class="bi bi-clipboard-check"></i>

                    <h5>هنوز هیچ وظیفه‌ای ندارید!</h5>

                    <p>
                        با دکمه افزودن وظیفه جدید، اولین وظیفه خود را ایجاد کنید.
                    </p>

                </div>

            <?php endif; ?>

        <?php else: ?>

            <div class="alert alert-danger text-center db-error">
                دریافت وظایف با مشکل مواجه شد.
            </div>

        <?php endif; ?>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/bootstrap_js.php'; ?>

    <script>
        (function() {

            const cards = document.querySelectorAll('.task-card');
            const filterButtons = document.querySelectorAll('.filter-btn');
            const filterEmpty = document.getElementById('filterEmpty');

            function filterTasks(filter) {

                let visibleCount = 0;

                cards.forEach(function(card) {

                    const status = card.dataset.status;

                    const visible =
                        filter === 'all' ||
                        status === filter;

                    card.style.display = visible ? '' : 'none';

                    if (visible) {
                        visibleCount++;
                    }

                });

                if (filterEmpty) {
                    filterEmpty.style.display =
                        visibleCount === 0 ? 'block' : 'none';
                }

            }

            filterButtons.forEach(function(button) {

                button.addEventListener('click', function() {

                    filterButtons.forEach(function(item) {
                        item.classList.remove('active');
                    });

                    button.classList.add('active');

                    filterTasks(button.dataset.filter);

                });

            });

        })();
    </script>

</body>

</html>