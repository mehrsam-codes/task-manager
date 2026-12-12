<?php
session_start();
require_once __DIR__ . '/../core/autoload.php';

if (
    (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] === false)
    && $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $dbhost = 'mysql';
    $dbname = 'task';
    $dbuser = 'mehrsam';
    $dbpass = 'mehrsam_10';
    $db = DB::db_connection($dbhost,$dbuser, $dbpass, $dbname);
    $username = $_POST['username'];
    $password = $_POST['password'];
    $login = Auth::signIn($db, $username, $password);
    if ($login) {
        Url::redirect('/index.php');
    }


}