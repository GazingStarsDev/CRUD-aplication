<?php
require_once "CREATE_CONNECTION.php";
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$name = trim($_POST['name'] ?? '');
$age = $_POST['age'] ?? null;
$salary = $_POST['salary'] ?? null;

$errors = [];

if ($name === '') {
    $errors[] = "Имя обязательно";
} elseif (mb_strlen($name) > 64) {
    $errors[] = 'Имя слишком длинное (макс. 64)';
}
if (!isset($_POST['age'])) {
    $errors[] = "Не указан возраст";
}
if (!filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 120]])) {
    $errors[] = 'Возраст должен быть целым числом 0–120';
}


if (!filter_var($salary, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]])) {
    $errors[] = 'Зарплата должна быть неотрицательным целым числом';
}

if ($errors) {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

$sql = "INSERT INTO users (name, age, salary) VALUES (?, ?, ?);";
$curs = $connection->prepare($sql);
$stmt = $curs->execute([$name, (int) $age, (int) $salary]);

header('Location: index.php?success=1');
exit;
?>