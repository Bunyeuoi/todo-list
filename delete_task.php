<?php
session_start();

require_once __DIR__ . '/functions.php';
requireLogin();

global $pdo;

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id AND user_id = :user_id");
    $stmt->execute([
        ':id'      => $id,
        ':user_id' => $userId,
    ]);
}

redirect('dashboard.php');
