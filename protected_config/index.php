<?php
// protected_config/index.php
// PROTECTED: Secure configuration

// PROTECTION: Debug mode disabled in production
define('DEBUG_MODE', false);

// PROTECTION: Errors logged to file, not displayed
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/var/log/php_errors.log'); // Outside web root
error_reporting(E_ALL);

// PROTECTION: Remove PHP version header
header_remove('X-Powered-By');

// PROTECTION: Add security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Content-Security-Policy: default-src \'self\'');
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');

// PROTECTION: Hide server information
header('Server: Secure');

session_start();

// PROTECTION: Credentials from environment variables (simulated)
// In real system: $admin_username = getenv('ADMIN_USER');
// In real system: $admin_password_hash = getenv('ADMIN_PASS_HASH');

// PROTECTION: Strong unique password, stored as hash
$admin_username = 'secureadmin';
$admin_password_hash = password_hash('Str0ng&Un1qu3P@ssw0rd!2026', PASSWORD_BCRYPT);

$login_error = '';
$login_success = false;

// PROTECTION: Rate limiting
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['first_attempt_time'] = time();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reset after 15 minutes
    if (time() - $_SESSION['first_attempt_time'] > 900) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['first_attempt_time'] = time();
    }
    
    $_SESSION['login_attempts']++;
    
    // PROTECTION: Block after too many attempts
    if ($_SESSION['login_attempts'] > 5) {
        $login_error = "Too many attempts. Please try again later.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // PROTECTION: Use password_verify for hashed passwords
        // PROTECTION: Generic error message - no username enumeration
        if ($username === $admin_username && password_verify($password, $admin_password_hash)) {
            // PROTECTION: Regenerate session ID
            session_regenerate_id(true);
            
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['login_attempts'] = 0;
            $login_success = true;
        } else {
            // PROTECTION: Generic error - doesn't reveal if username exists
            $login_error = "Invalid credentials.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SecureBank Admin - Protected</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .protected-banner {
            background-color: #d4edda;
            border: 1px solid #28a745;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .login-box {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 5px;
            max-width: 400px;
            margin: 0 auto;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #218838;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .protection-list {
            background-color: #d4edda;
            border: 1px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .test-info {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> This application has proper security configuration!
    </div>

    <h2>🔐 SecureBank Admin Panel</h2>
    
    <div class="login-box">
        <?php if ($login_error): ?>
            <div class="error">❌ <?php echo htmlspecialchars($login_error); ?></div>
        <?php endif; ?>
        
        <?php if ($login_success): ?>
            <div class="success">✅ Login successful! <a href="admin_dashboard.php">Go to Dashboard</a></div>
        <?php else: ?>
            <form method="POST">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">Login</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="test-info">
        <h4>📋 Test Account:</h4>
        <p><strong>Username:</strong> secureadmin</p>
        <p><strong>Password:</strong> Str0ng&Un1qu3P@ssw0rd!2026</p>
    </div>

    <div class="protection-list">
        <h4>🛡️ Security Configurations Applied:</h4>
        <ul>
            <li>✅ Strong unique credentials (not default)</li>
            <li>✅ Passwords hashed with bcrypt</li>
            <li>✅ Debug mode disabled</li>
            <li>✅ Errors logged to file, not displayed</li>
            <li>✅ PHP version header removed</li>
            <li>✅ Security headers added (X-Frame-Options, CSP, etc.)</li>
            <li>✅ Generic error messages</li>
            <li>✅ Rate limiting on login</li>
            <li>✅ Session regeneration on login</li>
        </ul>
    </div>
</body>
</html>
