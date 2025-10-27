<?php
// UPDATE_USER.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

require_once 'CREATE_CONNECTION.php';

$id     = $_POST['id']     ?? null;
$name   = trim($_POST['name']   ?? '');
$age    = $_POST['age']    ?? null;
$salary = $_POST['salary'] ?? null;

$errors = [];

if (!filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
    $errors[] = 'Некорректный ID';
}
if ($name === '' || mb_strlen($name) > 64) {
    $errors[] = 'Имя обязательно, не длиннее 64 символов';
}
if (!filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 120]])) {
    $errors[] = 'Возраст 0–120 (целое число)';
}
if (!filter_var($salary, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]])) {
    $errors[] = 'Зарплата должна быть целым числом ≥ 0';
}

if ($errors) {
    header('Location: index.php?updated=0');
    exit;
}

$stmt = $connection->prepare('UPDATE users SET name = ?, age = ?, salary = ? WHERE id = ?');
$ok = $stmt->execute([$name, (int)$age, (int)$salary, (int)$id]);

if ($ok) {
    header('Location: index.php?updated=1');
} else {
    header('Location: index.php?updated=0');
}
exit;
