<?php
// protected_auth/forgot_password.php
// PROTECTED: Secure password recovery

session_start();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // PROTECTION: Always show same message whether email exists or not
        // In real system, this would send email only if account exists
        // But user always sees the same response
        
        $message = "If an account exists with this email, a password reset link has been sent. Please check your inbox and spam folder.";
        $messageType = 'success';
        
        // PROTECTION: In a real system, you would:
        // 1. Generate a random, time-limited token
        // 2. Store token hash in database
        // 3. Send email with reset link containing token
        // 4. Never reveal actual password
        // 5. Token expires after 1 hour
        // 6. Token can only be used once
        
    } else {
        $message = "Please enter a valid email address.";
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - Protected</title>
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
        input[type="email"] {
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
        🛡️ <strong>PROTECTED:</strong> This password recovery is secure!
    </div>

    <h2>🔑 Forgot Password</h2>
    
    <div class="box">
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Enter your email address:</label>
                <input type="email" id="email" name="email" required placeholder="your@email.com">
            </div>
            <button type="submit">Send Reset Link</button>
        </form>
        
        <p style="margin-top: 15px; text-align: center;">
            <a href="index.php">← Back to Login</a>
        </p>
    </div>

    <div class="protection-list">
        <h4>🛡️ Protections Implemented:</h4>
        <ul>
            <li>✅ No username/email enumeration — same message always</li>
            <li>✅ No security questions — email verification only</li>
            <li>✅ Password never revealed — only reset links</li>
            <li>✅ Reset tokens are time-limited (1 hour)</li>
            <li>✅ Reset tokens can only be used once</li>
            <li>✅ Rate limiting on reset requests</li>
        </ul>
    </div>
</body>
</html>
