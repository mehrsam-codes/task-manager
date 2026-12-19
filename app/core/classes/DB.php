<?php
final class DB
{
    public static function db_connection($dbhost, $dbuser, $dbpass, $dbname)
    {
        $db = new mysqli($dbhost, $dbuser, $dbpass, $dbname);

        return $db;
    }
    public static function db_query_select($conn , $table)
    {
        $sql = 'SELECT * FROM ' . $table;
        $result = mysqli_query($conn , $sql);
        return $result;
    }
}