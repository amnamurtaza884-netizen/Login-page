<?php
session_start();
if(isset($_SESSION['user'])){
    session_unset();
    session_destroy();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged Out - Professional Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body logout-page">
    <div class="logout-container">
        <div class="logout-card">
            <div class="logout-icon">👋</div>
            <h1>You've Been Logged Out</h1>
            <p class="logout-message">Thank you for using Professional Dashboard. Your session has been securely terminated.</p>
            
            <div class="logout-info">
                <div class="info-row">
                    <span>✅</span>
                    <span>Session ended safely</span>
                </div>
                <div class="info-row">
                    <span>🔒</span>
                    <span>Your data is secure</span>
                </div>
                <div class="info-row">
                    <span>⏱️</span>
                    <span>Redirecting in 3 seconds...</span>
                </div>
            </div>
            
            <a href="login.php" class="btn-primary logout-btn">🚀 Sign In Again</a>
            
            <p class="logout-footer">
                Don't have an account? <a href="signup.php">Create one</a>
            </p>
        </div>
    </div>

    <script>
        setTimeout(function() {
            window.location.href = 'login.php';
        }, 3000);
    </script>
</body>
</html>
