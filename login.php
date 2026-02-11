<?php
session_start();

if(isset($_POST['login'])){
    $users = file("users.txt");
    foreach($users as $user){
        $u = explode("|", trim($user));
        if($u[2] == $_POST['username'] && $u[3] == $_POST['password']){
            $_SESSION['user'] = $_POST['username'];
            $_SESSION['email'] = $u[1];
            $_SESSION['name'] = $u[0];
            header("Location: dashboard.php");
            exit();
        }
    }
    $error = "❌ Invalid username or password";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Professional Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-branding">
                <h1>📊 Professional Dashboard</h1>
                <p>Your gateway to productivity</p>
            </div>
            <div class="auth-features">
                <div class="feature-item">
                    <span class="feature-icon">✨</span>
                    <span>Sleek Design</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">🔒</span>
                    <span>Secure Access</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">⚡</span>
                    <span>Lightning Fast</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">📱</span>
                    <span>Responsive</span>
                </div>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-card">
                <div class="auth-header">
                    <h2>👋 Welcome Back</h2>
                    <p>Sign in to access your dashboard</p>
                </div>
                
                <?php if(isset($error)): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="post" class="auth-form">
                    <div class="form-group">
                        <label for="username">👤 Username</label>
                        <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">🔐 Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn-primary">
                        <span>🚀</span> Sign In
                    </button>
                </form>
                
                <div class="auth-divider">
                    <span>New to us?</span>
                </div>
                
                <div class="auth-link">
                    Don't have an account? <a href="signup.php">Create one now →</a>
                </div>
            </div>

            <div class="auth-footer">
                <p>© 2026 Professional Dashboard. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
