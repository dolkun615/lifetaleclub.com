<?php
// vulnerable_auth/index.php
// Login page with multiple authentication vulnerabilities

session_start();

// Simulated user database (in real app, this would be a database)
$users = [
    'dolkun' => ['password' => '123456', 'email' => 'dolkun@lifetale.com', 'balance' => 1500],
    'ahmed' => ['password' => 'password', 'email' => 'ahmed@lifetale.com', 'balance' => 2300],
    'sarah' => ['password' => 'sarah123', 'email' => 'sarah@lifetale.com', 'balance' => 890],
    'admin' => ['password' => 'admin', 'email' => 'admin@lifetale.com', 'balance' => 999999],
];

$_SESSION['db_users'] = $users;

$error = '';
$attempts_message = '';

// VULNERABILITY: No account lockout - unlimited login attempts
// VULNERABILITY: No rate limiting
// VULNERABILITY: Verbose error messages

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Track attempts (but don't actually block - just for display)
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
    }
    $_SESSION['login_attempts']++;
    
    if (isset($users[$username])) {
        // VULNERABILITY: Tells attacker the username exists
        if ($users[$username]['password'] === $password) {
            // VULNERABILITY: Session fixation - not regenerating session ID
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['login_attempts'] = 0;
            header('Location: dashboard.php');
            exit;
        } else {
            // VULNERABILITY: Confirms username exists, only password wrong
            $error = "Incorrect password for user '$username'";
        }
    } else {
        // VULNERABILITY: Tells attacker username doesn't exist
        $error = "User '$username' does not exist";
    }
    
    $attempts_message = "Login attempts: " . $_SESSION['login_attempts'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vulnerable Auth - Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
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
        }
        .attempts {
            background-color: #e7f3ff;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .vulnerability-hints {
            background-color: #ffe7e7;
            border: 1px solid #cc0000;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .links {
            margin-top: 15px;
            text-align: center;
        }
        .links a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ <strong>WARNING:</strong> This login system is intentionally vulnerable!
    </div>

    <h2>🔐 SecureBank Login</h2>
    
    <div class="login-box">
        <?php if ($error): ?>
            <div class="error">❌ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($attempts_message): ?>
            <div class="attempts">📊 <?php echo $attempts_message; ?> (no lockout!)</div>
        <?php endif; ?>
        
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
        
        <div class="links">
            <a href="forgot_password.php">Forgot Password?</a> | 
            <a href="register.php">Register</a>
        </div>
    </div>

    <div class="vulnerability-hints">
        <h4>🎯 Vulnerabilities to Find:</h4>
        <ul>
            <li><strong>Username Enumeration:</strong> Can you tell which usernames exist?</li>
            <li><strong>No Account Lockout:</strong> How many times can you try?</li>
            <li><strong>Weak Passwords:</strong> Try common passwords</li>
            <li><strong>Brute Force:</strong> Nothing stops automated attacks</li>
            <li><strong>Insecure Password Recovery:</strong> Check forgot_password.php</li>
        </ul>
    </div>
</body>
</html>
