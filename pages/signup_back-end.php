<?php
require_once __DIR__ . '/../core/autoload.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $dbhost = 'mysql';
    $dbname = 'task';
    $dbuser = 'mehrsam';
    $dbpass = 'mehrsam_10';
    $conn = DB::db_connection($dbhost, $dbuser, $dbpass, $dbname);
    $username = $_POST['username'];
    $password = $_POST['password'];
    $signup = Auth::signup($conn ,$username, $password);
    if ($signup === true) {
        Url::redirect('/index.php');
    }
}