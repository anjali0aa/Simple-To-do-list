<?php
require '../includes/db.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taskId = intval($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'Medium';
    $status = $_POST['status'] ?? 'Pending';

    if ($taskId > 0 && $title !== '') {
        // Verify task belongs to user
        $stmt = $pdo->prepare("SELECT user_id FROM tasks WHERE id = ?");
        $stmt->execute([$taskId]);
        $task = $stmt->fetch();
        
        if ($task && $task['user_id'] == $_SESSION['user_id']) {
            $stmt = $pdo->prepare(
                "UPDATE tasks SET title=?, description=?, priority=?, status=? WHERE id=?"
            );
            $stmt->execute([$title, $description, $priority, $status, $taskId]);
            
            // Log history
            $pdo->prepare(
                "INSERT INTO task_history (task_id, user_id, action) VALUES (?, ?, ?)"
            )->execute([$taskId, $_SESSION['user_id'], "Task Updated"]);
            
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Task not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

