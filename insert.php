<?php

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);

if ($name === '') {
    die('Name is required.');
}

if ($age === false || $age < 1 || $age > 120) {
    die('Please enter a valid age.');
}

$stmt = $pdo->prepare(
    "INSERT INTO users (name, age, status)
     VALUES (:name, :age, 0)"
);

$stmt->execute([
    ':name' => $name,
    ':age' => $age
]);

header('Location: index.php');
exit;