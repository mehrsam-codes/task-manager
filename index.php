<?php

session_start();

require_once __DIR__ . '/core/autoload.php';

$isLoggedIn = Auth::isLoggedIn();

if (!$isLoggedIn) {
    Url::redirect('/pages/login.php');
}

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

// 3. دریافت وظایف
$result = DB::db_query_select($db, 'tasks');

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>مدیریت وظایف | کاربان</title>

    <?php include __DIR__ . '/includes/bootstrap_link.php'; ?>

    <style>
        h1 {
            text-align: center;
            font-size: 24px;
            margin: 30px 0;
        }
    </style>
</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container mt-4">

    <h1>مدیریت وظایف</h1>

    <?php if ($result instanceof mysqli_result): ?>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>

            <div class="card p-3 mb-3">

                <?php foreach ($row as $column => $value): ?>

                    <p>
                        <strong>
                            <?= htmlspecialchars($column, ENT_QUOTES, 'UTF-8') ?>:
                        </strong>

                        <?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?>
                    </p>

                <?php endforeach; ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="alert alert-danger">
            دریافت وظایف با مشکل مواجه شد.
        </div>

    <?php endif; ?>

</div>

<?php include __DIR__ . '/includes/bootstrap_js.php'; ?>

</body>
</html>
