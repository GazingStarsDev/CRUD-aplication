<?php
$HOST = "localhost";
$USER_NAME = "root";
$USER_PASSWORD = "0000";
$DB_NAME = 'userstable';
$DSN = "mysql:host=$HOST;dbname=$DB_NAME;charset=utf8mb4";

$connection = new PDO($DSN, $USER_NAME, $USER_PASSWORD);
?>