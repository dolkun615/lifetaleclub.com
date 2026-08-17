<?php
// misconfigured_lab/admin_dashboard.php
// Admin dashboard with misconfigurations

// MISCONFIGURATION: Debug mode
define('DEBUG_MODE', true);
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// MISCONFIGURATION: Weak session check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

$username = $_SESSION['username'] ?? 'Unknown';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Misconfigured</title>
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
        }
        .card {
            background-color: #f8f9fa;
            padding: 20px;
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
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #333;
            color: white;
        }
        .debug-info {
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-family: monospace;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="nav">
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="server_status.php">📊 Server Status</a>
        <a href="backup/">📁 Backups</a>
        <a href="uploads/">📤 Uploads</a>
        <a href="logs/">📋 Logs</a>
        <a href="logout.php" style="float: right;">🚪 Logout</a>
    </div>

    <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>

    <div class="stats">
        <div class="stat-card">
            <h3>1,234</h3>
            <p>Total Users</p>
        </div>
        <div class="stat-card" style="background-color: #28a745;">
            <h3>$45,678</h3>
            <p>Total Deposits</p>
        </div>
        <div class="stat-card" style="background-color: #ffc107; color: #333;">
            <h3>56</h3>
            <p>Pending Requests</p>
        </div>
    </div>

    <div class="card">
        <h3>Recent Transactions</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Amount</th>
                <th>Type</th>
                <th>Date</th>
            </tr>
            <tr>
                <td>1001</td>
                <td>john_doe</td>
                <td>$500.00</td>
                <td>Deposit</td>
                <td>2026-02-07</td>
            </tr>
            <tr>
                <td>1002</td>
                <td>jane_smith</td>
                <td>$1,200.00</td>
                <td>Withdrawal</td>
                <td>2026-02-07</td>
            </tr>
            <tr>
                <td>1003</td>
                <td>bob_wilson</td>
                <td>$350.00</td>
                <td>Transfer</td>
                <td>2026-02-06</td>
            </tr>
        </table>
    </div>

    <?php if (DEBUG_MODE): ?>
    <div class="debug-info">
        <h4>🔧 Debug: Server Environment</h4>
        <p><strong>Memory Usage:</strong> <?php echo round(memory_get_usage() / 1024 / 1024, 2); ?> MB</p>
        <p><strong>Session Data:</strong> <?php print_r($_SESSION); ?></p>
        <p><strong>Server Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
    </div>
    <?php endif; ?>
</body>
</html>
