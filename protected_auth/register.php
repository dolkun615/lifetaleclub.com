<?php
// protected_auth/register.php
// PROTECTED: Secure registration with password policy

session_start();

$users = $_SESSION['db_users_protected'] ?? [];
$message = '';
$messageType = '';
$password_errors = [];

// PROTECTION: Password strength requirements
function validate_password($password) {
    $errors = [];
    
    if (strlen($password) < 12) {
        $errors[] = "At least 12 characters long";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "At least one uppercase letter";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "At least one lowercase letter";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "At least one number";
    }
    if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
        $errors[] = "At least one special character (!@#$%^&*...)";
    }
    
    // PROTECTION: Check against common passwords
    $common_passwords = ['password', '123456', 'password123', 'admin', 'letmein', 'welcome', 'monkey', 'dragon', 'master', 'qwerty'];
    if (in_array(strtolower($password), $common_passwords)) {
        $errors[] = "Password is too common — choose something unique";
    }
    
    return $errors;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    
    // Validate all fields
    if (empty($username) || empty($password) || empty($email)) {
        $message = "All fields are required.";
        $messageType = 'error';
    } elseif (strlen($username) < 4) {
        $message = "Username must be at least 4 characters.";
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = 'error';
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $messageType = 'error';
    } else {
        // PROTECTION: Validate password strength
        $password_errors = validate_password($password);
        
        if (!empty($password_errors)) {
            $message = "Password does not meet requirements:";
            $messageType = 'error';
        } elseif (isset($users[$username])) {
            // PROTECTION: Don't reveal if username exists in some implementations
            // For this demo, we show it to help with testing
            $message = "Username already taken. Please choose another.";
            $messageType = 'error';
        } else {
            // PROTECTION: Hash password with bcrypt
            $users[$username] = [
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'email' => $email,
                'balance' => 100,
                'failed_attempts' => 0,
                'lockout_until' => null
            ];
            $_SESSION['db_users_protected'] = $users;
            
            // PROTECTION: Don't echo password back
            $message = "Account created successfully! You can now login.";
            $messageType = 'success';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Protected</title>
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
        .box {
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
        input {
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
        .message {
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .password-requirements {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 14px;
        }
        .password-requirements ul {
            margin: 10px 0 0 0;
            padding-left: 20px;
        }
        .password-requirements li {
            margin-bottom: 5px;
        }
        .password-requirements li.error {
            color: #dc3545;
            background: none;
            padding: 0;
        }
        .password-requirements li.valid {
            color: #28a745;
        }
        .protection-list {
            background-color: #d4edda;
            border: 1px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        a {
            color: #28a745;
        }
    </style>
</head>
<body>
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> This registration has strong password requirements!
    </div>

    <h2>📝 Create Account</h2>
    
    <div class="box">
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
                <?php if (!empty($password_errors)): ?>
                    <ul>
                        <?php foreach ($password_errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required minlength="4">
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit">Create Account</button>
        </form>
        
        <div class="password-requirements">
            <strong>Password Requirements:</strong>
            <ul>
                <li>At least 12 characters long</li>
                <li>At least one uppercase letter (A-Z)</li>
                <li>At least one lowercase letter (a-z)</li>
                <li>At least one number (0-9)</li>
                <li>At least one special character (!@#$%^&*...)</li>
                <li>Not a commonly used password</li>
            </ul>
        </div>
        
        <p style="margin-top: 15px; text-align: center;">
            <a href="index.php">← Back to Login</a>
        </p>
    </div>

    <div class="protection-list">
        <h4>🛡️ Protections Implemented:</h4>
        <ul>
            <li>✅ Strong password policy enforced</li>
            <li>✅ Common password blacklist</li>
            <li>✅ Password confirmation required</li>
            <li>✅ Passwords hashed with bcrypt</li>
            <li>✅ Password never echoed back</li>
            <li>✅ Email validation</li>
        </ul>
    </div>
</body>
</html>
