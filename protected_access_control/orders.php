<?php
// protected_access_control/orders.php
// PROTECTED: Orders page - users can only see their own orders

session_start();
require_once 'auth_check.php';

// PROTECTION: Must be logged in
require_login();

$users = $_SESSION['db_users'] ?? [];
$orders = $_SESSION['db_orders'] ?? [];

$current_user_id = $_SESSION['user_id'];
$current_user = $users[$current_user_id];

// PROTECTION: Always use session user ID, ignore URL parameters
$user_orders = array_filter($orders, function($order) use ($current_user_id) {
    return $order['user_id'] === $current_user_id;
});
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - SecureBank (Protected)</title>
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
        .protection-note {
            background-color: #d4edda;
            border: 1px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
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

    <h2>📦 My Orders</h2>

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

    <div class="protection-note">
        <h4>🛡️ Protections Applied:</h4>
        <ul>
            <li>✅ No user_id parameter in URL</li>
            <li>✅ Orders filtered by session user ID only</li>
            <li>✅ Cannot view other users' orders</li>
        </ul>
        <p><strong>Try it:</strong> Adding <code>?user_id=2</code> to the URL does nothing — you still only see your own orders!</p>
    </div>
</body>
</html>
