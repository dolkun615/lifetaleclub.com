<?php
// protected_config/admin_dashboard.php
// PROTECTED: Secure admin dashboard

// PROTECTION: Same security settings
define('DEBUG_MODE', false);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// PROTECTION: Security headers
header_remove('X-Powered-By');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Content-Security-Policy: default-src \'self\'');
header('Server: Secure');

session_start();

// PROTECTION: Proper authentication check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$username = $_SESSION['username'] ?? 'Unknown';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Protected</title>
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
            background-color: #28a745;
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
            background-color: #28a745;
            color: white;
        }
        .protection-list {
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
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="logout.php" style="float: right;">🚪 Logout</a>
    </div>

    <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>

    <div class="stats">
        <div class="stat-card">
            <h3>1,234</h3>
            <p>Total Users</p>
        </div>
        <div class="stat-card" style="background-color: #007bff;">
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
        </table>
    </div>

    <!-- PROTECTION: No debug information displayed -->

    <div class="protection-list">
        <h4>🛡️ Protections on this page:</h4>
        <ul>
            <li>✅ No debug information displayed</li>
            <li>✅ No server paths or versions exposed</li>
            <li>✅ Session properly validated</li>
            <li>✅ All output properly escaped</li>
        </ul>
    </div>
</body>
</html>
