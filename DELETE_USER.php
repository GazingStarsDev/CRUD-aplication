<?php
require_once "CREATE_CONNECTION.php";



if (!isset($_POST["id"])) {
    echo json_encode(['success' => false, 'error' => 'Нет ID']);
    exit;
}

$id = (int) $_POST["id"];

$sql = "DELETE FROM users WHERE id =?";
$curs = $connection->prepare($sql);
$ok = $curs->execute([$id]);

if ($ok) {
    echo json_encode(['success' => true]);
} {
    echo json_encode(['success' => false, 'error' => 'Ошибка при удалении']);
}

?>