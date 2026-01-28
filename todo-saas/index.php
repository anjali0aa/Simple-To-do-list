<?php
require 'includes/db.php';
session_start();

// Redirect logged-in users to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoSaaS - Smart Task Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-check-square me-2"></i><strong>TodoSaaS</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto align-items-center">
                    <a class="nav-link" href="login.php">Sign In</a>
                    <a class="nav-link btn-get-started" href="register.php">Get Started</a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero-section-new">
        <div class="hero-background">
            <div class="hero-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>
        </div>
        <div class="container">
            <div class="row align-items-center min-vh-100 py-5">
                <div class="col-lg-7">
                    <div class="hero-content-new">
                        <div class="hero-badge">
                            <i class="fas fa-sparkles me-2"></i>New & Fresh
                        </div>
                        <h1 class="hero-title-new">
                            Your Personal<br>
                            <span class="gradient-text">Task Manager</span>
                        </h1>
                        <p class="hero-subtitle-new">
                            A simple yet powerful task management tool to help you stay organized and productive. 
                            Create, track, and complete your tasks effortlessly.
                        </p>
                        <div class="hero-stats">
                            <div class="stat-box">
                                <div class="stat-number">100%</div>
                                <div class="stat-label">Free to Use</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-number">Easy</div>
                                <div class="stat-label">To Get Started</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-number">Fast</div>
                                <div class="stat-label">Task Management</div>
                            </div>
                        </div>
                        <div class="hero-cta">
                            <a href="register.php" class="btn btn-primary-lg">
                                <i class="fas fa-arrow-right me-2"></i>Get Started Free
                            </a>
                            <a href="login.php" class="btn btn-outline-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-visual">
                        <div class="task-preview-card card-1">
                            <div class="task-preview-header">
                                <i class="fas fa-circle-check text-success"></i>
                                <span>Complete Project Proposal</span>
                            </div>
                            <div class="task-preview-meta">
                                <span class="badge badge-high">High Priority</span>
                                <span class="task-time">Due Today</span>
                            </div>
                        </div>
                        <div class="task-preview-card card-2">
                            <div class="task-preview-header">
                                <i class="fas fa-circle text-warning"></i>
                                <span>Team Meeting Prep</span>
                            </div>
                            <div class="task-preview-meta">
                                <span class="badge badge-medium">Medium</span>
                                <span class="task-time">Tomorrow</span>
                            </div>
                        </div>
                        <div class="task-preview-card card-3">
                            <div class="task-preview-header">
                                <i class="fas fa-circle text-info"></i>
                                <span>Review Documents</span>
                            </div>
                            <div class="task-preview-meta">
                                <span class="badge badge-low">Low</span>
                                <span class="task-time">This Week</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Grid Section -->
    <section class="features-grid-section">
        <div class="container py-5">
            <div class="section-header text-center mb-5">
                <h2 class="section-title-new">Everything You Need to Stay Productive</h2>
                <p class="section-subtitle-new">Powerful features that help you manage tasks efficiently</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card-new">
                        <div class="feature-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <h4>Smart Organization</h4>
                        <p>Organize tasks by priority, status, and category. Keep everything in one place.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card-new">
                        <div class="feature-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <h4>Progress Analytics</h4>
                        <p>Track your productivity with detailed statistics and completion rates.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card-new">
                        <div class="feature-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h4>Smart Reminders</h4>
                        <p>Never miss a deadline with intelligent notifications and reminders.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card-new">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4>Cross-Platform</h4>
                        <p>Access your tasks from any device, anywhere, anytime.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card-new">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Secure & Private</h4>
                        <p>Your data is encrypted and secure. Privacy is our priority.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card-new">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h4>Lightning Fast</h4>
                        <p>Built for speed. Create and manage tasks in seconds.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-box">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h3>Ready to Transform Your Productivity?</h3>
                        <p>Join thousands of users who are already getting more done with TodoSaaS.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="register.php" class="btn btn-primary-lg">
                            <i class="fas fa-arrow-right me-2"></i>Start Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-new">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-check-square me-2"></i>TodoSaaS</h5>
                    <p class="text-muted mb-0">The smart way to manage your tasks and boost productivity.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted mb-0">&copy; <?= date('Y') ?> TodoSaaS. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
