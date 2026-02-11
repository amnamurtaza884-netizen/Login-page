<?php
$success = false;
$error = "";

if(isset($_POST['signup'])){
    // Validate inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    
    // Check if passwords match
    if($password !== $confirm_password){
        $error = "❌ Passwords do not match";
    }
    // Check password length
    else if(strlen($password) < 6){
        $error = "❌ Password must be at least 6 characters";
    }
    // Check if username already exists
    else if(file_exists("users.txt")){
        $users = file("users.txt");
        foreach($users as $user){
            $u = explode("|", trim($user));
            if($u[2] == $username){
                $error = "❌ Username already taken";
                break;
            }
        }
    }
    
    if(!$error){
        $data = $name."|".$email."|".$username."|".$password."|".$phone."\n";
        file_put_contents("users.txt", $data, FILE_APPEND);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Professional Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-branding">
                <h1>🎯 Join Us Today</h1>
                <p>Start your productivity journey</p>
            </div>
            <div class="auth-features">
                <div class="feature-item">
                    <span class="feature-icon">🌟</span>
                    <span>Free Account</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">⚙️</span>
                    <span>Easy Setup</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">💼</span>
                    <span>Professional</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">🎉</span>
                    <span>Instant Access</span>
                </div>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-card auth-card-signup">
                <div class="auth-header">
                    <h2>✍️ Create Your Account</h2>
                    <p>Join our community of professionals</p>
                </div>

                <?php if($success): ?>
                    <div class="success-message">
                        ✅ Account created successfully! Redirecting to login...
                    </div>
                    <script>
                        setTimeout(function() {
                            window.location.href = 'login.php';
                        }, 2000);
                    </script>
                <?php else: ?>
                    <?php if(!empty($error)): ?>
                        <div class="error-message"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="post" class="auth-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">👤 Full Name</label>
                                <input type="text" id="name" name="name" placeholder="John Doe" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">📧 Email Address</label>
                                <input type="email" id="email" name="email" placeholder="john@example.com" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="username">👥 Username</label>
                                <input type="text" id="username" name="username" placeholder="johndoe" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">📱 Phone Number</label>
                                <input type="tel" id="phone" name="phone" placeholder="+1 (555) 000-0000" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="password">🔐 Password</label>
                                <input type="password" id="password" name="password" placeholder="Min 6 characters" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password">✓ Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="signup" class="btn-primary btn-full">
                            <span>🎉</span> Create Account
                        </button>
                    </form>
                    
                    <div class="auth-divider">
                        <span>Already have an account?</span>
                    </div>
                    
                    <div class="auth-link">
                        Already registered? <a href="login.php">Sign in here →</a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="auth-footer">
                <p>© 2026 Professional Dashboard. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>

