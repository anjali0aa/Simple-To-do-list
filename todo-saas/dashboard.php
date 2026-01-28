<?php 
require 'includes/auth.php'; 
require 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TodoSaaS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-body">
    <?php require 'views/header.php'; ?>
    <?php require 'views/dashboard_stats.php'; ?>
    <?php require 'views/dashboard.php'; ?>
    <?php require 'views/task_modal.php'; ?>
    <?php require 'views/footer.php'; ?>
</body>
</html>

