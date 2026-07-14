<?php

header('Content-Type: application/json');

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);

    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {

    echo json_encode([
        'success' => false,
        'message' => 'Invalid user ID.'
    ]);

    exit;
}

$stmt = $pdo->prepare(
    "SELECT status FROM users WHERE id = :id"
);

$stmt->execute([
    ':id' => $id
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {

    echo json_encode([
        'success' => false,
        'message' => 'Record not found.'
    ]);

    exit;
}

$newStatus = $user['status'] == 0 ? 1 : 0;

$stmt = $pdo->prepare(
    "UPDATE users
     SET status = :status
     WHERE id = :id"
);

$stmt->execute([
    ':status' => $newStatus,
    ':id' => $id
]);

echo json_encode([
    'success' => true,
    'status' => $newStatus
]);