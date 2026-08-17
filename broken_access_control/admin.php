<?php
// broken_access_control/admin.php
// VULNERABLE: Admin page with no authorization check

session_start();

$users = $_SESSION['db_users'] ?? [];
$orders = $_SESSION['db_orders'] ?? [];

// VULNERABILITY: No check for admin role!
// Should verify: if ($_SESSION['role'] !== 'admin') { deny access }

$current_user_id = $_SESSION['user_id'] ?? 0;
$current_role = $_SESSION['role'] ?? 'guest';

// Calculate totals
$total_users = count($users);
$total_orders = count($orders);
$total_revenue = array_sum(array_column($orders, 'amount'));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - SecureBank</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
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
        .admin-banner {
            background-color: #dc3545;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        .stat-card {
            background-color: #007bff;
            color: white;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .stat-card h3 {
            margin: 0;
            font-size: 36px;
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
            background-color: #dc3545;
            color: white;
        }
        .vulnerability-hint {
            background-color: #ffe7e7;
            border: 1px solid #cc0000;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .role-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
        }
        .role-admin {
            background-color: #dc3545;
            color: white;
        }
        .role-user {
            background-color: #28a745;
            color: white;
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

    <div class="admin-banner">
        ⚙️ <strong>ADMIN PANEL</strong> - Restricted Area
    </div>

    <p>Your current role: <span class="role-badge role-<?php echo $current_role; ?>"><?php echo $current_role; ?></span></p>

    <div class="stats">
        <div class="stat-card">
            <h3><?php echo $total_users; ?></h3>
            <p>Total Users</p>
        </div>
        <div class="stat-card" style="background-color: #28a745;">
            <h3><?php echo $total_orders; ?></h3>
            <p>Total Orders</p>
        </div>
        <div class="stat-card" style="background-color: #ffc107; color: #333;">
            <h3>$<?php echo number_format($total_revenue, 2); ?></h3>
            <p>Total Revenue</p>
        </div>
    </div>

    <div class="card">
        <h3>👥 All Users</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Balance</th>
                <th>Password</th>
            </tr>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><span class="role-badge role-<?php echo $user['role']; ?>"><?php echo $user['role']; ?></span></td>
                <td>$<?php echo number_format($user['balance'], 2); ?></td>
                <td><?php echo htmlspecialchars($user['password']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="card">
        <h3>📦 All Orders</h3>
        <table>
            <tr>
                <th>Order ID</th>
                <th>User ID</th>
                <th>Customer</th>
                <th>Item</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo $order['user_id']; ?></td>
                <td><?php echo htmlspecialchars($users[$order['user_id']]['username'] ?? 'Unknown'); ?></td>
                <td><?php echo htmlspecialchars($order['item']); ?></td>
                <td>$<?php echo $order['amount']; ?></td>
                <td><?php echo $order['status']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="vulnerability-hint">
        <h4>🎯 Vertical Privilege Escalation:</h4>
        <p>Your role is: <strong><?php echo $current_role; ?></strong></p>
        <p>But you can see this admin page! The application doesn't check if you're actually an admin.</p>
        <p>You can see:</p>
        <ul>
            <li>All users' personal information</li>
            <li>All users' passwords (in plaintext!)</li>
            <li>All users' account balances</li>
            <li>All orders across the system</li>
        </ul>
    </div>
</body>
</html>
