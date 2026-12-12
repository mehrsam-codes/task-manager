<?php
session_start();
require_once __DIR__ . '/core/autoload.php';
$dbhost = 'mysql';
$dbname = 'task';
$dbuser = 'mehrsam';
$dbpass = 'mehrsam_10';
$db = DB::db_connection($dbhost,$dbuser, $dbpass, $dbname);
$result = DB::db_query_select($db , 'tasks');
while ($row = mysqli_fetch_assoc($result)) {
    foreach ($row as $column => $value) {
        echo $column . ': ' . $value . '<br>';
    }

    echo '<hr>';
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <title>مدیریت  وظایف</title>
    <style>
        h1 {
            text-align: center;
            font-size: larger;
        }
    </style>
    <?php include 'includes/bootstrap_link.php';?>
</head>
<body>
<?php include 'includes/header.php';?>
<h1> مدیریت  وظایف</h1>
<?php include "includes/bootstrap_js.php"; ?>
</body>
</html>