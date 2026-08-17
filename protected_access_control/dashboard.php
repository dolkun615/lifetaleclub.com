<?php
// protected_access_control/dashboard.php
// PROTECTED: User dashboard with authentication check

session_start();
require_once 'auth_check.php';

// PROTECTION: Must be logged in
require_login();

$users = $_SESSION['db_users'] ?? [];
$orders = $_SESSION['db_orders'] ?? [];

$current_user_id = $_SESSION['user_id'];
$current_user = $users[$current_user_id] ?? null;

// Get only the logged-in user's orders
$user_orders = array_filter($orders, function($order) use ($current_user_id) {
    return $order['user_id'] === $current_user_id;
});

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - SecureBank (Protected)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
        }
        .nav {
            background-color: #28a745;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            padding: 5px 10px;
        }
        .nav a:hover {
            background-color: #218838;
            border-radius: 3px;
        }
        .welcome-box {
            background-color: #d4edda;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .card {
            background-color: #f8f9fa;
            padding: 20px;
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
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .protection-note {
            background-color: #d4edda;
            border: 1px solid #28a745;
            padding: 10px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="nav">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="profile.php">👤 My Profile</a>
        <a href="orders.php">📦 My Orders</a>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin.php">⚙️ Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php" style="float: right;">🚪 Logout</a>
    </div>

    <?php if ($error): ?>
        <div class="error">❌ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="welcome-box">
        <h2>Welcome, <?php echo htmlspecialchars($current_user['username']); ?>!</h2>
        <p>Role: <?php echo htmlspecialchars($current_user['role']); ?></p>
    </div>

    <div class="card">
        <h3>💰 Account Balance</h3>
        <p style="font-size: 24px; color: #28a745;">$<?php echo number_format($current_user['balance'], 2); ?></p>
    </div>

    <div class="card">
        <h3>📦 Your Recent Orders</h3>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Item</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach ($user_orders as $order): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['item']); ?></td>
                <td>$<?php echo $order['amount']; ?></td>
                <td><?php echo $order['status']; ?></td>
                <td><a href="order_detail.php?id=<?php echo $order['id']; ?>">View</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="protection-note">
        🛡️ <strong>Protection:</strong> This page requires authentication. Try accessing it without logging in — you'll be redirected to login.
    </div>
</body>
</html>
