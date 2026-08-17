<?php
session_start();

// Generate CSRF token if one doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Simulate user data (in real app, this would come from database)
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = [
        'username' => 'dolkun',
        'email' => 'dolkun@lifetale.com'
    ];
}

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_email'])) {
    
    // CSRF token validation - THIS IS THE KEY PROTECTION
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = "CSRF token validation failed! This request was blocked.";
        $messageType = 'error';
    } else {
        // Token is valid, process the request
        $newEmail = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        if (filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['user']['email'] = $newEmail;
            $message = "Email updated to: " . htmlspecialchars($newEmail);
            $messageType = 'success';
            
            // Regenerate token after successful form submission (prevents reuse)
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } else {
            $message = "Invalid email format.";
            $messageType = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile - Protected from CSRF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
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
        .profile-box {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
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
        }
        button:hover {
            background-color: #218838;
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
        .protection-info {
            background-color: #e7f3ff;
            border: 1px solid #0066cc;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .protection-info h4 {
            margin-top: 0;
            color: #0066cc;
        }
        .token-display {
            background-color: #f1f1f1;
            padding: 10px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 12px;
            word-break: break-all;
            margin-top: 10px;
        }
        .logout-btn {
            background-color: #6c757d;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> This page is secured against CSRF attacks!
    </div>

    <h2>User Profile (CSRF Protected)</h2>
    
    <div class="profile-box">
        <h3>Profile Information</h3>
        <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['user']['username']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user']['email']); ?></p>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo $messageType === 'success' ? '✅' : '❌'; ?> <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="profile-box">
        <h3>Update Email</h3>
        <form method="POST" action="">
            <!-- CSRF Token - Hidden field that attacker cannot guess -->
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            
            <div class="form-group">
                <label for="email">New Email Address:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['user']['email']); ?>" required>
            </div>
            <button type="submit" name="update_email" value="1">Update Email</button>
        </form>
    </div>

    <div class="protection-info">
        <h4>✅ Why This Is Protected:</h4>
        <ul>
            <li>✔️ CSRF token generated per session</li>
            <li>✔️ Token validated on every form submission</li>
            <li>✔️ Token regenerated after successful submission</li>
            <li>✔️ Attacker cannot guess the random token</li>
        </ul>
        
        <p><strong>Current CSRF Token:</strong></p>
        <div class="token-display"><?php echo htmlspecialchars($_SESSION['csrf_token']); ?></div>
        <p><small>This token is unique to your session. An attacker on a different site cannot access it.</small></p>
    </div>

    <form method="POST" action="logout.php">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</body>
</html>
