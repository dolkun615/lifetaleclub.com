<?php
// vulnerable_auth/register.php
// VULNERABLE: Weak password policy

session_start();

$users = $_SESSION['db_users'] ?? [];
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = $_POST['email'] ?? '';
    
    // VULNERABILITY: No password strength requirements
    // VULNERABILITY: Accepts any password including "1", "a", "123456"
    
    if (empty($username) || empty($password) || empty($email)) {
        $message = "All fields are required.";
        $messageType = 'error';
    } elseif (isset($users[$username])) {
        $message = "Username '$username' already exists.";
        $messageType = 'error';
    } else {
        // VULNERABILITY: Storing password in plain text
        $users[$username] = [
            'password' => $password,
            'email' => $email,
            'balance' => 100
        ];
        $_SESSION['db_users'] = $users;
        
        $message = "Account created successfully! Your password is: $password";
        $messageType = 'success';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Vulnerable</title>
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
        .vulnerability-hints {
            background-color: #ffe7e7;
            border: 1px solid #cc0000;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        a {
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ <strong>WARNING:</strong> This registration has weak password policy!
    </div>

    <h2>📝 Create Account</h2>
    
    <div class="box">
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <small style="color: #666;">No requirements - any password accepted!</small>
            </div>
            <button type="submit">Create Account</button>
        </form>
        
        <p style="margin-top: 15px; text-align: center;">
            <a href="index.php">← Back to Login</a>
        </p>
    </div>

    <div class="vulnerability-hints">
        <h4>🎯 Vulnerabilities in Registration:</h4>
        <ul>
            <li><strong>No Password Policy:</strong> Try creating an account with password "1"</li>
            <li><strong>Plain Text Storage:</strong> Password stored without hashing</li>
            <li><strong>Password Echo:</strong> Shows password in confirmation message</li>
            <li><strong>Username Enumeration:</strong> Tells you if username exists</li>
        </ul>
    </div>
</body>
</html>
