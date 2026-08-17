<?php
// broken_access_control/orders.php
// VULNERABLE: Orders list with IDOR vulnerability

session_start();

$users = $_SESSION['db_users'] ?? [];
$orders = $_SESSION['db_orders'] ?? [];

// VULNERABILITY: Uses user_id from URL parameter instead of session
$view_user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

$current_user_id = $_SESSION['user_id'] ?? 0;

// VULNERABILITY: Gets orders for ANY user specified in URL
$user_orders = array_filter($orders, function($order) use ($view_user_id) {
    return $order['user_id'] === $view_user_id;
});

$view_user = $users[$view_user_id] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders - SecureBank</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
        }
        .nav {
            background-color: #333;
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
            background-color: #007bff;
            color: white;
        }
        .url-display {
            background-color: #333;
            color: #0f0;
            padding: 10px;
            border-radius: 4px;
            font-family: monospace;
            margin: 10px 0;
        }
        .vulnerability-hint {
            background-color: #ffe7e7;
            border: 1px solid #cc0000;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="nav">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="profile.php?id=<?php echo $current_user_id; ?>">👤 My Profile</a>
        <a href="orders.php?user_id=<?php echo $current_user_id; ?>">📦 My Orders</a>
        <a href="admin.php">⚙️ Admin Panel</a>
        <a href="logout.php" style="float: right;">🚪 Logout</a>
    </div>

    <h2>📦 Orders for <?php echo htmlspecialchars($view_user['username'] ?? 'Unknown'); ?></h2>

    <div class="url-display">
        Current URL: orders.php?user_id=<?php echo $view_user_id; ?>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>Order ID</th>
                <th>Item</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php if (empty($user_orders)): ?>
            <tr>
                <td colspan="5" style="text-align: center;">No orders found</td>
            </tr>
            <?php else: ?>
            <?php foreach ($user_orders as $order): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['item']); ?></td>
                <td>$<?php echo $order['amount']; ?></td>
                <td><?php echo $order['status']; ?></td>
                <td><a href="order_detail.php?id=<?php echo $order['id']; ?>">View</a></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>

    <div class="vulnerability-hint">
        <h4>🎯 IDOR Vulnerability:</h4>
        <p>You are logged in as user ID: <strong><?php echo $current_user_id; ?></strong></p>
        <p>But viewing orders for user ID: <strong><?php echo $view_user_id; ?></strong></p>
        <p>Try these URLs:</p>
        <ul>
            <li><code>orders.php?user_id=1</code> - Dolkun's orders</li>
            <li><code>orders.php?user_id=2</code> - Ahmed's orders</li>
            <li><code>orders.php?user_id=3</code> - Sarah's orders</li>
        </ul>
    </div>
</body>
</html>
