<?php
// protected_config/error_test.php
// PROTECTED: Proper error handling

// PROTECTION: Errors logged, not displayed
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// PROTECTION: Security headers
header_remove('X-Powered-By');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Server: Secure');

$user_id = $_GET['id'] ?? '';
$result = null;
$error_message = '';

// PROTECTION: Input validation
if (!empty($user_id)) {
    if (!is_numeric($user_id)) {
        // PROTECTION: Generic error message - no SQL details
        $error_message = "Invalid user ID format.";
    } elseif ($user_id < 1 || $user_id > 9999) {
        $error_message = "User not found.";
    } else {
        // Simulated successful lookup
        $result = [
            'id' => $user_id,
            'name' => 'John Doe',
            'email' => 'j***@email.com' // PROTECTION: Masked email
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Lookup - Protected</title>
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
        .card {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        input, button {
            padding: 10px;
            margin: 5px 0;
        }
        input {
            width: 200px;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-top: 15px;
        }
        .result {
            background-color: #d4edda;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
        }
        .protection-list {
            background-color: #d4edda;
            border: 1px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> Proper error handling implemented!
    </div>

    <h2>User Lookup</h2>
    
    <div class="card">
        <form method="GET">
            <label>Enter User ID:</label><br>
            <input type="text" name="id" placeholder="Enter numeric ID">
            <button type="submit">Lookup</button>
        </form>
        
        <p><small>Try entering: <code>abc</code> or <code>1' OR '1'='1</code></small></p>

        <?php if ($error_message): ?>
            <div class="error">❌ <?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <?php if ($result): ?>
            <div class="result">
                <h3>✅ User Found</h3>
                <p><strong>ID:</strong> <?php echo htmlspecialchars($result['id']); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($result['name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($result['email']); ?></p>
            </div>
        <?php endif; ?>
    </div>

    <div class="protection-list">
        <h4>🛡️ Protections Applied:</h4>
        <ul>
            <li>✅ Input validated before processing</li>
            <li>✅ Generic error messages — no SQL details</li>
            <li>✅ No database structure revealed</li>
            <li>✅ Errors logged to file, not displayed</li>
            <li>✅ Sensitive data masked (email)</li>
        </ul>
    </div>
</body>
</html>
