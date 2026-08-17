<?php
// protected_access_control/index.php
// Login page - same as before, this is the entry point

session_start();

// Initialize fake database of users
$users = [
    1 => ['id' => 1, 'username' => 'dolkun', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'role' => 'user', 'email' => 'dolkun@lifetale.com', 'balance' => 1500],
    2 => ['id' => 2, 'username' => 'ahmed', 'password' => password_hash('ahmed456', PASSWORD_DEFAULT), 'role' => 'user', 'email' => 'ahmed@lifetale.com', 'balance' => 2300],
    3 => ['id' => 3, 'username' => 'sarah', 'password' => password_hash('sarah789', PASSWORD_DEFAULT), 'role' => 'user', 'email' => 'sarah@lifetale.com', 'balance' => 890],
    4 => ['id' => 4, 'username' => 'admin', 'password' => password_hash('adminpass', PASSWORD_DEFAULT), 'role' => 'admin', 'email' => 'admin@lifetale.com', 'balance' => 999999],
];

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
        // PROTECTED: Using password_verify instead of plain text comparison
        if ($user['username'] === $username && password_verify($password, $user['password'])) {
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
    <title>Protected Access Control Lab - Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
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
        .users-hint {
            background-color: #e7f3ff;
            border: 1px solid #0066cc;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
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
            background-color: #28a745;
            color: white;
        }
    </style>
</head>
<body>
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> This application has proper access controls!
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
        <h4>📋 Test Accounts:</h4>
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

    <div class="users-hint" style="margin-top: 15px; background-color: #d4edda; border-color: #28a745;">
        <h4>🛡️ Protections Implemented:</h4>
        <ul>
            <li>✅ Authentication check on all protected pages</li>
            <li>✅ Authorization check - users can only view their own data</li>
            <li>✅ Role-based access control for admin pages</li>
            <li>✅ Passwords hashed with bcrypt</li>
            <li>✅ No sensitive data exposed in URLs</li>
        </ul>
    </div>
</body>
</html>
