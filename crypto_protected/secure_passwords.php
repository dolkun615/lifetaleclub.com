<?php
// crypto_protected/secure_passwords.php
// PROTECTED: Passwords properly hashed with bcrypt

session_start();

// PROTECTION: Passwords hashed with bcrypt (salt included automatically)
$users_database = [
    ['id' => 1, 'username' => 'admin', 'password_hash' => password_hash('admin123', PASSWORD_BCRYPT), 'email' => 'admin@securebank.com'],
    ['id' => 2, 'username' => 'john_doe', 'password_hash' => password_hash('john2026!', PASSWORD_BCRYPT), 'email' => 'john@email.com'],
    ['id' => 3, 'username' => 'jane_smith', 'password_hash' => password_hash('janePass99', PASSWORD_BCRYPT), 'email' => 'jane@email.com'],
    ['id' => 4, 'username' => 'bob_wilson', 'password_hash' => password_hash('bobSecure#1', PASSWORD_BCRYPT), 'email' => 'bob@email.com'],
];

$login_message = '';
$login_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    foreach ($users_database as $user) {
        if ($user['username'] === $username) {
            // PROTECTION: Use password_verify() for secure comparison
            if (password_verify($password, $user['password_hash'])) {
                $login_success = true;
                $login_message = "Welcome, {$user['username']}!";
            }
            break;
        }
    }
    
    if (!$login_success) {
        $login_message = "Invalid credentials.";
    }
}

// Generate new hashes for demonstration
$demo_hashes = [
    'admin123' => password_hash('admin123', PASSWORD_BCRYPT),
    'admin123_again' => password_hash('admin123', PASSWORD_BCRYPT),
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Password Storage - Protected</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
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
        .database-view {
            background-color: #d4edda;
            border: 1px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #28a745;
            color: white;
        }
        .hash-column {
            font-family: monospace;
            font-size: 11px;
            background-color: #e8f5e9;
            word-break: break-all;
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
        .demo-box {
            background-color: #e7f3ff;
            border: 1px solid #007bff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .protection-box {
            background-color: #d4edda;
            border: 1px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        a {
            color: #28a745;
        }
        code {
            background-color: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> Passwords hashed with bcrypt!
    </div>

    <h2>🔐 Secure Password Storage</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Database View with Hashed Passwords -->
    <div class="database-view">
        <h3>📊 Database View (What attacker sees after breach)</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password Hash (bcrypt)</th>
                <th>Email</th>
            </tr>
            <?php foreach ($users_database as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td class="hash-column"><?php echo htmlspecialchars($user['password_hash']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p style="margin-top: 10px; color: #155724;">
            ✅ <strong>SECURE:</strong> Even if database is breached, passwords cannot be easily recovered!
        </p>
    </div>

    <!-- Same Password, Different Hashes Demo -->
    <div class="demo-box">
        <h3>🔬 Same Password → Different Hashes (Salt in Action!)</h3>
        <p>Both hashes below are for the password "<strong>admin123</strong>":</p>
        <table>
            <tr>
                <th>Attempt</th>
                <th>bcrypt Hash</th>
            </tr>
            <tr>
                <td>First hash</td>
                <td class="hash-column"><?php echo $demo_hashes['admin123']; ?></td>
            </tr>
            <tr>
                <td>Second hash</td>
                <td class="hash-column"><?php echo $demo_hashes['admin123_again']; ?></td>
            </tr>
        </table>
        <p style="margin-top: 10px;">
            ✅ <strong>Notice:</strong> Same password, but hashes are DIFFERENT! This is because bcrypt automatically adds a unique random salt each time.
        </p>
    </div>

    <!-- Login Form -->
    <div class="card">
        <h3>Login Form</h3>
        
        <?php if ($login_message): ?>
            <div class="message <?php echo $login_success ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($login_message); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <p style="margin-top: 10px; font-size: 14px;">
            <strong>Test account:</strong> admin / admin123
        </p>
    </div>

    <div class="protection-box">
        <h4>🛡️ Why bcrypt is Secure:</h4>
        <ul>
            <li>✅ <strong>Automatic salt:</strong> Each password gets unique random salt</li>
            <li>✅ <strong>Slow by design:</strong> Takes ~100ms to hash (MD5 takes microseconds)</li>
            <li>✅ <strong>Adjustable cost:</strong> Can increase difficulty as hardware improves</li>
            <li>✅ <strong>Salt stored in hash:</strong> No separate salt storage needed</li>
            <li>✅ <strong>Rainbow tables useless:</strong> Pre-computed tables don't work</li>
        </ul>
        
        <h4>📝 PHP Code Used:</h4>
        <p>
            <strong>Registration:</strong> <code>$hash = password_hash($password, PASSWORD_BCRYPT);</code><br>
            <strong>Login:</strong> <code>if (password_verify($password, $stored_hash)) { ... }</code>
        </p>
    </div>
</body>
</html>
