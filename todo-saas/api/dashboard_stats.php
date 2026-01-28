<?php
require '../includes/db.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['total' => 0, 'completed' => 0, 'pending' => 0]);
    exit;
}

$uid = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ?");
$stmt->execute([$uid]);
$total = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status = 'Completed'");
$stmt->execute([$uid]);
$completed = (int)$stmt->fetchColumn();

$pending = $total - $completed;

echo json_encode(compact('total', 'completed', 'pending'));
