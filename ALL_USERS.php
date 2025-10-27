<?php
require_once "CREATE_CONNECTION.php";

$sql = "SELECT * FROM users";
$curs = $connection->query($sql);
$allRows = $curs->fetchAll(PDO::FETCH_ASSOC);
?>