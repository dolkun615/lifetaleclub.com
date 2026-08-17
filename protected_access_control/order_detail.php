<?php
// protected_access_control/order_detail.php
// PROTECTED: Order detail with ownership verification

session_start();
require_once 'auth_check.php';

// PROTECTION: Must be logged in
require_login();

$users = $_SESSION['db_users'] ?? [];
$orders = $_SESSION['db_orders'] ?? [];

$current_user_id = $_SESSION['user_id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$order = $orders[$order_id] ?? null;

// PROTECTION: Verify the order belongs to the logged-in user
if ($order && $order['user_id'] !== $current_user_id && $_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php?error=Access denied. This order does not belong to you.');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Detail - SecureBank (Protected)</title>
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
        .order-info {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 10px;
        }
        .order-info dt {
            font-weight: bold;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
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

    <h2>📦 Order Detail</h2>

    <?php if ($order): ?>
    <div class="card">
        <h3>Order #<?php echo $order['id']; ?></h3>
        <dl class="order-info">
            <dt>Order ID:</dt>
            <dd>#<?php echo $order['id']; ?></dd>
            
            <dt>Item:</dt>
            <dd><?php echo htmlspecialchars($order['item']); ?></dd>
            
            <dt>Amount:</dt>
            <dd>$<?php echo $order['amount']; ?></dd>
            
            <dt>Status:</dt>
            <dd><?php echo $order['status']; ?></dd>
        </dl>
    </div>
    <?php else: ?>
        <div class="error">Order not found!</div>
    <?php endif; ?>

    <div class="protection-note">
        <h4>🛡️ Protections Applied:</h4>
        <ul>
            <li>✅ Authentication required</li>
            <li>✅ Ownership verified — order must belong to logged-in user</li>
            <li>✅ Admins can view all orders (legitimate business need)</li>
        </ul>
        <p><strong>Try it:</strong> Change the order ID in the URL to another user's order — you'll be denied access!</p>
    </div>
</body>
</html>
