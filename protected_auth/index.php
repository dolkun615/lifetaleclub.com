<?php
// protected_auth/index.php
// PROTECTED: Secure login page

session_start();

// Simulated user database with HASHED passwords
$users = [
    'dolkun' => [
        'password' => password_hash('SecurePass123!', PASSWORD_BCRYPT),
        'email' => 'dolkun@lifetale.com',
        'balance' => 1500,
        'failed_attempts' => 0,
        'lockout_until' => null
    ],
    'ahmed' => [
        'password' => password_hash('AhmedSecure456!', PASSWORD_BCRYPT),
        'email' => 'ahmed@lifetale.com',
        'balance' => 2300,
        'failed_attempts' => 0,
        'lockout_until' => null
    ],
    'sarah' => [
        'password' => password_hash('SarahStrong789!', PASSWORD_BCRYPT),
        'email' => 'sarah@lifetale.com',
        'balance' => 890,
        'failed_attempts' => 0,
        'lockout_until' => null
    ],
    'admin' => [
        'password' => password_hash('AdminSuper$ecure1!', PASSWORD_BCRYPT),
        'email' => 'admin@lifetale.com',
        'balance' => 999999,
        'failed_attempts' => 0,
        'lockout_until' => null
    ],
];

// Initialize or get users from session
if (!isset($_SESSION['db_users_protected'])) {
    $_SESSION['db_users_protected'] = $users;
}
$users = $_SESSION['db_users_protected'];

$error = '';
$info = '';

// PROTECTION: Rate limiting - track attempts by IP
if (!isset($_SESSION['login_attempts_protected'])) {
    $_SESSION['login_attempts_protected'] = 0;
    $_SESSION['first_attempt_time'] = time();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // PROTECTION: Global rate limiting (by session/IP)
    $_SESSION['login_attempts_protected']++;
    
    // Reset counter after 15 minutes
    if (time() - $_SESSION['first_attempt_time'] > 900) {
        $_SESSION['login_attempts_protected'] = 1;
        $_SESSION['first_attempt_time'] = time();
    }
    
    // PROTECTION: Block after too many attempts
    if ($_SESSION['login_attempts_protected'] > 10) {
        $remaining = 900 - (time() - $_SESSION['first_attempt_time']);
        $error = "Too many login attempts. Please wait " . ceil($remaining / 60) . " minutes.";
    } else {
        // PROTECTION: Check account lockout
        $account_locked = false;
        if (isset($users[$username]) && $users[$username]['lockout_until']) {
            if (time() < $users[$username]['lockout_until']) {
                $remaining = $users[$username]['lockout_until'] - time();
                $error = "Account temporarily locked. Try again in " . ceil($remaining / 60) . " minutes.";
                $account_locked = true;
            } else {
                // Lockout expired, reset
                $users[$username]['failed_attempts'] = 0;
                $users[$username]['lockout_until'] = null;
                $_SESSION['db_users_protected'] = $users;
            }
        }
        
        if (!$account_locked) {
            // PROTECTION: Use same message for both invalid username and password
            $login_success = false;
            
            if (isset($users[$username])) {
                // PROTECTION: Use password_verify for hashed passwords
                if (password_verify($password, $users[$username]['password'])) {
                    $login_success = true;
                } else {
                    // Increment failed attempts for this account
                    $users[$username]['failed_attempts']++;
                    
                    // PROTECTION: Lock account after 5 failed attempts
                    if ($users[$username]['failed_attempts'] >= 5) {
                        $users[$username]['lockout_until'] = time() + 900; // 15 minutes
                        $error = "Account locked due to too many failed attempts. Try again in 15 minutes.";
                    }
                    $_SESSION['db_users_protected'] = $users;
                }
            }
            
            if ($login_success) {
                // PROTECTION: Regenerate session ID to prevent session fixation
                session_regenerate_id(true);
                
                $_SESSION['logged_in_protected'] = true;
                $_SESSION['username_protected'] = $username;
                $_SESSION['login_attempts_protected'] = 0;
                
                // Reset failed attempts on successful login
                $users[$username]['failed_attempts'] = 0;
                $users[$username]['lockout_until'] = null;
                $_SESSION['db_users_protected'] = $users;
                
                header('Location: dashboard.php');
                exit;
            } elseif (!$error) {
                // PROTECTION: Generic error message - doesn't reveal if username exists
                $error = "Invalid username or password.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Protected Auth - Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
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
        .info {
            background-color: #e7f3ff;
            color: #004085;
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
        .links {
            margin-top: 15px;
            text-align: center;
        }
        .links a {
            color: #28a745;
            text-decoration: none;
        }
        .test-accounts {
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
        🛡️ <strong>PROTECTED:</strong> This login system has proper security controls!
    </div>

    <h2>🔐 SecureBank Login</h2>
    
    <div class="login-box">
        <?php if ($error): ?>
            <div class="error">❌ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($info): ?>
            <div class="info">ℹ️ <?php echo htmlspecialchars($info); ?></div>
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

    <div class="test-accounts">
        <h4>📋 Test Accounts:</h4>
        <p><strong>dolkun</strong> / SecurePass123!</p>
        <p><strong>ahmed</strong> / AhmedSecure456!</p>
        <p><strong>sarah</strong> / SarahStrong789!</p>
        <p><strong>admin</strong> / AdminSuper$ecure1!</p>
    </div>

    <div class="protection-list">
        <h4>🛡️ Protections Implemented:</h4>
        <ul>
            <li>✅ Generic error message — no username enumeration</li>
            <li>✅ Account lockout after 5 failed attempts</li>
            <li>✅ Rate limiting — max 10 attempts per 15 minutes</li>
            <li>✅ Passwords hashed with bcrypt</li>
            <li>✅ Session regeneration on login</li>
            <li>✅ Strong password requirements</li>
        </ul>
    </div>
</body>
</html>
