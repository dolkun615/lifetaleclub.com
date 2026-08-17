<?php
// crypto_vulnerable/plaintext_passwords.php
// VULNERABILITY: Passwords stored in plain text

session_start();

// VULNERABILITY: Plain text passwords in database simulation
$users_database = [
    ['id' => 1, 'username' => 'admin', 'password' => 'admin123', 'email' => 'admin@securebank.com'],
    ['id' => 2, 'username' => 'john_doe', 'password' => 'john2026!', 'email' => 'john@email.com'],
    ['id' => 3, 'username' => 'jane_smith', 'password' => 'janePass99', 'email' => 'jane@email.com'],
    ['id' => 4, 'username' => 'bob_wilson', 'password' => 'bobSecure#1', 'email' => 'bob@email.com'],
];

$login_message = '';
$login_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    foreach ($users_database as $user) {
        // VULNERABILITY: Plain text comparison
        if ($user['username'] === $username && $user['password'] === $password) {
            $login_success = true;
            $login_message = "Welcome, {$user['username']}!";
            break;
        }
    }
    
    if (!$login_success) {
        $login_message = "Invalid credentials.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Plain Text Passwords - Vulnerable</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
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
        .card {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .database-view {
            background-color: #ffe7e7;
            border: 1px solid #dc3545;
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
            background-color: #dc3545;
            color: white;
        }
        .password-column {
            background-color: #ffcccc;
            font-weight: bold;
            color: #dc3545;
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
            background-color: #007bff;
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
        .vulnerability-box {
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
        ⚠️ <strong>VULNERABILITY:</strong> Passwords stored in plain text!
    </div>

    <h2>🔓 Plain Text Password Storage</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Simulated Database View -->
    <div class="database-view">
        <h3>📊 Database View (What an attacker sees after SQL injection or data breach)</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Email</th>
            </tr>
            <?php foreach ($users_database as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td class="password-column"><?php echo htmlspecialchars($user['password']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p style="margin-top: 10px; color: #dc3545;">
            ⚠️ <strong>DANGER:</strong> All passwords are visible! Anyone with database access can read them instantly.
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
    </div>

    <div class="vulnerability-box">
        <h4>🎯 What's Wrong Here?</h4>
        <ul>
            <li>Passwords stored exactly as users typed them</li>
            <li>If database is breached, ALL passwords are instantly exposed</li>
            <li>Attacker can log into any account immediately</li>
            <li>Users often reuse passwords — attacker can try these on other sites</li>
        </ul>
        
        <h4>✅ How to Fix:</h4>
        <ul>
            <li>Hash passwords with <code>bcrypt</code> or <code>argon2</code></li>
            <li>Use unique salt for each password</li>
            <li>Never store plain text passwords</li>
        </ul>
    </div>
</body>
</html>
