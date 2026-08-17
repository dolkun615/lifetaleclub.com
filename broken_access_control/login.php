<?php
// broken_access_control/index.php
// Main entry point - Login page

session_start();

// Initialize fake database of users
$users = [
    1 => ['id' => 1, 'username' => 'dolkun', 'password' => 'password123', 'role' => 'user', 'email' => 'dolkun@lifetale.com', 'balance' => 1500],
    2 => ['id' => 2, 'username' => 'ahmed', 'password' => 'ahmed456', 'role' => 'user', 'email' => 'ahmed@lifetale.com', 'balance' => 2300],
    3 => ['id' => 3, 'username' => 'sarah', 'password' => 'sarah789', 'role' => 'user', 'email' => 'sarah@lifetale.com', 'balance' => 890],
    4 => ['id' => 4, 'username' => 'admin', 'password' => 'adminpass', 'role' => 'admin', 'email' => 'admin@lifetale.com', 'balance' => 999999],
];

// Store users in session for other pages to access
$_SESSION['db_users'] = $users;

// Initialize orders
$orders = [
    101 => ['id' => 101, 'user_id' => 1, 'item' => 'Laptop', 'amount' => 999, 'status' => 'Delivered'],
    102 => ['id' => 102, 'user_id' => 1, 'item' => 'Mouse', 'amount' => 25, 'status' => 'Pending'],
    103 => ['id' => 103, 'user_id' => 2, 'item' => 'Keyboard', 'amount' => 75, 'status' => 'Shipped'],
    104 => ['id' => 104, 'user_id' => 2, 'item' => 'Monitor', 'amount' => 300, 'status' => 'Delivered'],
    105 => ['id' => 105, 'user_id' => 3, 'item' => 'Webcam', 'amount' => 80, 'status' => 'Pending'],
    106 => ['id' => 106, 'user_id' => 3, 'item' => 'Headphones', 'amount' => 150, 'status' => 'Delivered'],
];

$_SESSION['db_orders'] = $orders;

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    foreach ($users as $user) {
        if ($user['username'] === $username && $user['password'] === $password) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: dashboard.php');
            exit;
        }
    }
    $error = 'Invalid username or password';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Broken Access Control Lab - Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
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
            max-width: 400px;
            margin: 0 auto;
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
        button:hover {
            background-color: #0056b3;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .users-hint {
            background-color: #e7f3ff;
            border: 1px solid #0066cc;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .users-hint h4 {
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ <strong>WARNING:</strong> This application is intentionally vulnerable to Broken Access Control attacks!
    </div>

    <h2>🔐 SecureBank Portal - Login</h2>
    
    <div class="login-box">
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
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
    </div>

    <div class="users-hint">
        <h4>📋 Test Accounts (for lab purposes):</h4>
        <table>
            <tr>
                <th>Username</th>
                <th>Password</th>
                <th>Role</th>
            </tr>
            <tr>
                <td>dolkun</td>
                <td>password123</td>
                <td>User</td>
            </tr>
            <tr>
                <td>ahmed</td>
                <td>ahmed456</td>
                <td>User</td>
            </tr>
            <tr>
                <td>sarah</td>
                <td>sarah789</td>
                <td>User</td>
            </tr>
            <tr>
                <td>admin</td>
                <td>adminpass</td>
                <td>Admin</td>
            </tr>
        </table>
    </div>

    <div class="users-hint" style="margin-top: 15px; background-color: #ffe7e7; border-color: #cc0000;">
        <h4>🎯 Vulnerabilities to Find:</h4>
        <ul>
            <li><strong>IDOR:</strong> Can you view other users' profiles?</li>
            <li><strong>IDOR:</strong> Can you view other users' orders?</li>
            <li><strong>Horizontal Escalation:</strong> Can you edit another user's profile?</li>
            <li><strong>Vertical Escalation:</strong> Can you access admin pages as a regular user?</li>
            <li><strong>Forced Browsing:</strong> Can you access pages without logging in?</li>
        </ul>
    </div>
</body>
</html>
