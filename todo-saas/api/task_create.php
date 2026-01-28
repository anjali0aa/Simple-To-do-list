<?php
require '../includes/db.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'Medium';

    if ($title !== '') {
        $stmt = $pdo->prepare(
            "INSERT INTO tasks (user_id, title, description, priority) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$_SESSION['user_id'], $title, $description, $priority]);

        $taskId = $pdo->lastInsertId();
        
        // Log history
        $pdo->prepare(
            "INSERT INTO task_history (task_id, user_id, action) VALUES (?, ?, ?)"
        )->execute([$taskId, $_SESSION['user_id'], "Task Created"]);
        
        echo json_encode(['success' => true, 'id' => $taskId]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Title is required']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
