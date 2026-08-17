<?php
// broken_access_control/order_detail.php
// VULNERABLE: Order detail page with IDOR vulnerability

session_start();

$users = $_SESSION['db_users'] ?? [];
$orders = $_SESSION['db_orders'] ?? [];

// VULNERABILITY: Uses order ID from URL without checking ownership
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// VULNERABILITY: No check if this order belongs to logged-in user
$order = $orders[$order_id] ?? null;

$current_user_id = $_SESSION['user_id'] ?? 0;

// Get order owner info
$order_owner = null;
if ($order) {
    $order_owner = $users[$order['user_id']] ?? null;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Detail - SecureBank</title>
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
        .order-info {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 10px;
        }
        .order-info dt {
            font-weight: bold;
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
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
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

    <h2>📦 Order Detail</h2>

    <div class="url-display">
        Current URL: order_detail.php?id=<?php echo $order_id; ?>
    </div>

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
            
            <dt>Customer:</dt>
            <dd><?php echo htmlspecialchars($order_owner['username'] ?? 'Unknown'); ?> (ID: <?php echo $order['user_id']; ?>)</dd>
            
            <dt>Customer Email:</dt>
            <dd><?php echo htmlspecialchars($order_owner['email'] ?? 'Unknown'); ?></dd>
        </dl>
    </div>
    <?php else: ?>
        <div class="error">Order not found!</div>
    <?php endif; ?>

    <div class="vulnerability-hint">
        <h4>🎯 IDOR Vulnerability:</h4>
        <p>You are logged in as user ID: <strong><?php echo $current_user_id; ?></strong></p>
        <?php if ($order): ?>
        <p>This order belongs to user ID: <strong><?php echo $order['user_id']; ?></strong></p>
        <?php endif; ?>
        <p>Try changing the <code>id</code> parameter to view other orders!</p>
        <p>Order IDs in the system: 101, 102, 103, 104, 105, 106</p>
    </div>
</body>
</html>
