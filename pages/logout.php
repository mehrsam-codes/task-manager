<?php
session_start();
require_once __DIR__ . '/../core/autoload.php';
$dbhost = 'mysql';
$dbname = 'task';
$dbuser = 'mehrsam';
$dbpass = 'mehrsam_10';
$db = DB::db_connection($dbhost,$dbuser, $dbpass, $dbname);
Auth::logout($db);
Url::redirect('/index.php');