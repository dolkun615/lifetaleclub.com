<?php
// misconfigured_lab/index.php
// Main page with multiple security misconfigurations

// MISCONFIGURATION: Debug mode enabled in production
define('DEBUG_MODE', true);

// MISCONFIGURATION: Displaying PHP errors to users
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// MISCONFIGURATION: Exposing PHP version
header('X-Powered-By: PHP/8.1.0');

// MISCONFIGURATION: Missing security headers
// Should have: X-Frame-Options, X-Content-Type-Options, Content-Security-Policy

// MISCONFIGURATION: Verbose server information
header('Server: Apache/2.4.52 (Ubuntu)');

session_start();

// MISCONFIGURATION: Default credentials
$admin_username = 'admin';
$admin_password = 'admin';

// MISCONFIGURATION: Database credentials in code (should be in environment variables)
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';  // MISCONFIGURATION: Empty password
$db_name = 'securebank';

$login_error = '';
$login_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['username'] = $username;
        $login_success = true;
    } else {
        // MISCONFIGURATION: Verbose error with debug info
        if (DEBUG_MODE) {
            $login_error = "Login failed for user '$username'. Expected password hash: " . md5($admin_password) . ". Debug info: POST data received.";
        } else {
            $login_error = "Invalid credentials.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SecureBank Admin - Misconfigured</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .warning-banner {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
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
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            word-wrap: break-word;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .debug-info {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-family: monospace;
            font-size: 12px;
        }
        .vulnerability-hints {
            background-color: #ffe7e7;
            border: 1px solid #cc0000;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ <strong>WARNING:</strong> This application has multiple security misconfigurations!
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

    <?php if (DEBUG_MODE): ?>
    <!-- MISCONFIGURATION: Debug information exposed -->
    <div class="debug-info">
        <h4>🔧 Debug Information (should not be visible in production!)</h4>
        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
        <p><strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></p>
        <p><strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT']; ?></p>
        <p><strong>Script Path:</strong> <?php echo $_SERVER['SCRIPT_FILENAME']; ?></p>
        <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
        <p><strong>Database Host:</strong> <?php echo $db_host; ?></p>
        <p><strong>Database User:</strong> <?php echo $db_user; ?></p>
        <p><strong>Database Name:</strong> <?php echo $db_name; ?></p>
    </div>
    <?php endif; ?>

    <div class="vulnerability-hints">
        <h4>🎯 Misconfigurations to Find:</h4>
        <ul>
            <li><strong>Default Credentials:</strong> What's the admin password?</li>
            <li><strong>Debug Mode:</strong> What sensitive info is exposed?</li>
            <li><strong>Directory Listing:</strong> Try browsing to /backup/ and /uploads/</li>
            <li><strong>Exposed Files:</strong> Try /config.php.bak and /phpinfo.php</li>
            <li><strong>Missing Headers:</strong> Check response headers in browser dev tools</li>
            <li><strong>Error Messages:</strong> Try causing an error</li>
        </ul>
    </div>
</body>
</html>
