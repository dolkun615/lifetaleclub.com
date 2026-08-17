<?php
// protected_access_control/admin.php
// PROTECTED: Admin page with role-based access control

session_start();
require_once 'auth_check.php';

// PROTECTION: Must be logged in AND be an admin
require_admin();

$users = $_SESSION['db_users'] ?? [];
$orders = $_SESSION['db_orders'] ?? [];

$total_users = count($users);
$total_orders = count($orders);
$total_revenue = array_sum(array_column($orders, 'amount'));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - SecureBank (Protected)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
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
        .admin-banner {
            background-color: #28a745;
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
        <a href="profile.php">👤 My Profile</a>
        <a href="orders.php">📦 My Orders</a>
        <a href="admin.php">⚙️ Admin Panel</a>
        <a href="logout.php" style="float: right;">🚪 Logout</a>
    </div>

    <div class="admin-banner">
        ⚙️ <strong>ADMIN PANEL</strong> - Authorized Access Only
    </div>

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
            </tr>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><span class="role-badge role-<?php echo $user['role']; ?>"><?php echo $user['role']; ?></span></td>
                <td>$<?php echo number_format($user['balance'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p style="margin-top: 10px; color: #666;"><em>Note: Passwords are not displayed — even admins don't need to see them.</em></p>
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

    <div class="protection-note">
        <h4>🛡️ Protections Applied:</h4>
        <ul>
            <li>✅ Authentication required</li>
            <li>✅ Role check — only users with role "admin" can access</li>
            <li>✅ Passwords NOT displayed (even to admins)</li>
            <li>✅ Regular users are redirected with "Access denied" message</li>
        </ul>
        <p><strong>Try it:</strong> Log in as dolkun and try to access /admin.php — you'll be denied!</p>
    </div>
</body>
</html>
