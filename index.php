<?php
require_once 'functions.php';

// If already logged in, redirect
if (isLoggedIn()) {
    if (hasRole('admin')) {
        redirect('admin.php');
    } elseif (hasRole('faculty')) {
        // Check if faculty is approved
        $stmt = $pdo->prepare("SELECT status FROM users WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if ($user['status'] == 'approved') {
            $_SESSION['faculty_status'] = 'approved';
            redirect('faculty.php');
        } else {
            session_destroy();
            $error = "Your faculty account is pending approval.";
        }
    } else {
        redirect('student.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Notice Board - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="home-page">
    <div class="navbar">
        <a href="index.php" class="logo">
            <i class="fas fa-bullhorn"></i> Digital Notice Board
        </a>
        <div class="nav-links">
            <a href="login.php" class="nav-link login"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="register.php" class="nav-link register"><i class="fas fa-user-plus"></i> Register</a>
        </div>
    </div>
    
    <div class="hero">
        <div class="hero-content">
            <h1 class="hero-title">
                Welcome to <span>Digital Notice Board</span>
            </h1>
            <p class="hero-subtitle">
                Your centralized platform for college announcements, events, and important updates. 
                Stay connected with your institution in real-time.
            </p>
            
            <div class="features">
                <div class="feature-item">
                    <i class="fas fa-bell"></i>
                    <h3>Real-time Updates</h3>
                </div>
                <div class="feature-item">
                    <i class="fas fa-filter"></i>
                    <h3>Smart Filtering</h3>
                </div>
                <div class="feature-item">
                    <i class="fas fa-calendar"></i>
                    <h3>Event Scheduling</h3>
                </div>
                <div class="feature-item">
                    <i class="fas fa-history"></i>
                    <h3>Notice History</h3>
                </div>
            </div>
            
            <div class="hero-buttons">
                <a href="login.php" class="hero-btn primary">
                    <i class="fas fa-sign-in-alt"></i> Get Started
                </a>
                <a href="register.php" class="hero-btn secondary">
                    <i class="fas fa-user-plus"></i> Create Account
                </a>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>