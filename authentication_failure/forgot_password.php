<?php
// vulnerable_auth/forgot_password.php
// VULNERABLE: Insecure password recovery

session_start();

$users = $_SESSION['db_users'] ?? [
    'dolkun' => ['password' => '123456', 'email' => 'dolkun@lifetale.com', 'security_question' => 'What is your favorite color?', 'security_answer' => 'blue'],
    'ahmed' => ['password' => 'password', 'email' => 'ahmed@lifetale.com', 'security_question' => 'What is your favorite color?', 'security_answer' => 'red'],
    'sarah' => ['password' => 'sarah123', 'email' => 'sarah@lifetale.com', 'security_question' => 'What is your favorite color?', 'security_answer' => 'green'],
    'admin' => ['password' => 'admin', 'email' => 'admin@lifetale.com', 'security_question' => 'What is your favorite color?', 'security_answer' => 'black'],
];

$message = '';
$messageType = '';
$show_question = false;
$show_password = false;
$current_user = '';
$recovered_password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['check_username'])) {
        $username = $_POST['username'] ?? '';
        
        if (isset($users[$username])) {
            // VULNERABILITY: Confirms username exists
            $show_question = true;
            $current_user = $username;
            $_SESSION['recovery_user'] = $username;
            $message = "User found! Please answer your security question.";
            $messageType = 'success';
        } else {
            // VULNERABILITY: Tells attacker username doesn't exist
            $message = "User '$username' not found in our system.";
            $messageType = 'error';
        }
    }
    
    if (isset($_POST['check_answer'])) {
        $answer = strtolower($_POST['security_answer'] ?? '');
        $username = $_SESSION['recovery_user'] ?? '';
        
        if (isset($users[$username])) {
            // VULNERABILITY: Weak security question (favorite color - only a few options)
            // VULNERABILITY: No limit on answer attempts
            if ($answer === strtolower($users[$username]['security_answer'])) {
                // VULNERABILITY: Shows password in plain text instead of reset link
                $show_password = true;
                $recovered_password = $users[$username]['password'];
                $message = "Security question answered correctly!";
                $messageType = 'success';
            } else {
                $show_question = true;
                $current_user = $username;
                $message = "Incorrect answer. Try again! (Hint: it's a color)";
                $messageType = 'error';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - Vulnerable</title>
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
        input[type="text"] {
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
        .password-reveal {
            background-color: #d4edda;
            border: 2px solid #28a745;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            margin-top: 15px;
        }
        .password-reveal .password {
            font-size: 24px;
            font-weight: bold;
            color: #dc3545;
            background-color: #fff;
            padding: 10px;
            border-radius: 4px;
            margin-top: 10px;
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
        ⚠️ <strong>WARNING:</strong> This password recovery is intentionally vulnerable!
    </div>

    <h2>🔑 Forgot Password</h2>
    
    <div class="box">
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($show_password): ?>
            <div class="password-reveal">
                <p>Your password is:</p>
                <div class="password"><?php echo htmlspecialchars($recovered_password); ?></div>
            </div>
            <p style="margin-top: 15px; text-align: center;">
                <a href="index.php">← Back to Login</a>
            </p>
        <?php elseif ($show_question): ?>
            <form method="POST">
                <div class="form-group">
                    <label>Security Question:</label>
                    <p style="background: #e9ecef; padding: 10px; border-radius: 4px;">
                        What is your favorite color?
                    </p>
                </div>
                <div class="form-group">
                    <label for="security_answer">Your Answer:</label>
                    <input type="text" id="security_answer" name="security_answer" required>
                </div>
                <button type="submit" name="check_answer" value="1">Verify Answer</button>
            </form>
        <?php else: ?>
            <form method="POST">
                <div class="form-group">
                    <label for="username">Enter your username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <button type="submit" name="check_username" value="1">Find Account</button>
            </form>
        <?php endif; ?>
        
        <p style="margin-top: 15px; text-align: center;">
            <a href="index.php">← Back to Login</a>
        </p>
    </div>

    <div class="vulnerability-hints">
        <h4>🎯 Vulnerabilities in Password Recovery:</h4>
        <ul>
            <li><strong>Username Enumeration:</strong> Tells you if username exists</li>
            <li><strong>Weak Security Question:</strong> "Favorite color" has limited answers</li>
            <li><strong>No Attempt Limit:</strong> Guess colors until you get it right</li>
            <li><strong>Password Revealed:</strong> Shows actual password instead of reset link</li>
            <li><strong>No Email Verification:</strong> Anyone can recover any account</li>
        </ul>
    </div>
</body>
</html>
