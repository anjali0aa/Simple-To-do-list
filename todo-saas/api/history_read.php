<?php
require '../includes/db.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare(
    "SELECT th.*, t.title, t.priority 
     FROM task_history th 
     JOIN tasks t ON th.task_id = t.id 
     WHERE th.user_id = ? 
     ORDER BY th.created_at DESC 
     LIMIT 50"
);
$stmt->execute([$_SESSION['user_id']]);
echo json_encode($stmt->fetchAll());

