<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Professional Application</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <span class="brand-icon">📊</span>
                <span class="brand-text">Professional Dashboard</span>
            </div>
            
            <div class="navbar-menu">
                <div class="navbar-item active">
                    <span>📈</span> Dashboard
                </div>
                <div class="navbar-item">
                    <span>⚙️</span> Settings
                </div>
                <div class="navbar-item">
                    <span>📞</span> Support
                </div>
            </div>
            
            <div class="navbar-user">
                <div class="user-info">
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?></div>
                    <div class="user-details">
                        <div class="user-name"><?php echo htmlspecialchars($_SESSION['name']); ?></div>
                        <div class="user-email"><?php echo htmlspecialchars($_SESSION['email']); ?></div>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Dashboard Content -->
    <div class="dashboard">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="header-content">
                <h1>👋 Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h1>
                <p class="header-subtitle">You have successfully logged into your professional dashboard</p>
            </div>
            <div class="header-date">
                <span id="current-date"></span>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-content">
                    <div class="stat-label">Account Status</div>
                    <div class="stat-value">Active</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-content">
                    <div class="stat-label">Profile Completion</div>
                    <div class="stat-value">100%</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🔐</div>
                <div class="stat-content">
                    <div class="stat-label">Security Status</div>
                    <div class="stat-value">Secured</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⏱️</div>
                <div class="stat-content">
                    <div class="stat-label">Session Status</div>
                    <div class="stat-value">Running</div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="dashboard-content">
            <!-- Profile Card -->
            <div class="card-item card-profile">
                <div class="card-header">
                    <h3>👤 Profile Information</h3>
                    <span class="badge badge-primary">Active</span>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <span class="label">Username:</span>
                        <span class="value"><?php echo htmlspecialchars($_SESSION['user']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Email:</span>
                        <span class="value"><?php echo htmlspecialchars($_SESSION['email']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Full Name:</span>
                        <span class="value"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Member Since:</span>
                        <span class="value">2026</span>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn-secondary">✏️ Edit Profile</button>
                </div>
            </div>

            <!-- Security Card -->
            <div class="card-item card-security">
                <div class="card-header">
                    <h3>🔐 Security Center</h3>
                    <span class="badge badge-success">Secured</span>
                </div>
                <div class="card-body">
                    <p class="card-text">Your account is protected with a secure password. Always keep your login credentials safe and confidential.</p>
                    <ul class="security-checklist">
                        <li>✅ Strong password enabled</li>
                        <li>✅ Email verified</li>
                        <li>✅ Active session detected</li>
                    </ul>
                </div>
                <div class="card-footer">
                    <button class="btn-secondary">🔑 Change Password</button>
                </div>
            </div>

            <!-- Features Card -->
            <div class="card-item card-features">
                <div class="card-header">
                    <h3>✨ Available Features</h3>
                    <span class="badge badge-warning">Premium</span>
                </div>
                <div class="card-body">
                    <div class="feature-list">
                        <div class="feature">
                            <span class="feature-icon">📈</span>
                            <span>Advanced Analytics</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">📊</span>
                            <span>Real-time Reports</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">🎯</span>
                            <span>Goal Tracking</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">📱</span>
                            <span>Mobile Responsive</span>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn-secondary">🚀 Explore Features</button>
                </div>
            </div>

            <!-- Session Info Card -->
            <div class="card-item card-session">
                <div class="card-header">
                    <h3>📅 Session Information</h3>
                    <span class="badge badge-info">Live</span>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <span class="label">Session Status:</span>
                        <span class="value status-active">🟢 Active</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Login Time:</span>
                        <span class="value">Today</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Device:</span>
                        <span class="value">🖥️ Desktop</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Duration:</span>
                        <span class="value">Active</span>
                    </div>
                </div>
            </div>

            <!-- Help Center Card -->
            <div class="card-item card-help">
                <div class="card-header">
                    <h3>📚 Help Center</h3>
                    <span class="badge badge-secondary">Support</span>
                </div>
                <div class="card-body">
                    <p class="card-text">Need help with your account? Our support team is here to assist you 24/7.</p>
                    <div class="help-links">
                        <a href="#" class="help-link">❓ FAQ</a>
                        <a href="#" class="help-link">📖 Documentation</a>
                        <a href="#" class="help-link">💬 Contact Support</a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="card-item card-actions">
                <div class="card-header">
                    <h3>⚡ Quick Actions</h3>
                    <span class="badge badge-accent">Tools</span>
                </div>
                <div class="card-body">
                    <div class="action-buttons">
                        <button class="action-btn">📋 My Documents</button>
                        <button class="action-btn">🎨 Preferences</button>
                        <button class="action-btn">🔔 Notifications</button>
                        <button class="action-btn">💾 Backup Data</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="dashboard-footer">
            <div class="footer-content">
                <p>© 2026 Professional Dashboard. Designed with ❤️ for productivity.</p>
                <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Contact Us</a>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Set current date
        document.getElementById('current-date').textContent = new Date().toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    </script>
</body>
</html>
