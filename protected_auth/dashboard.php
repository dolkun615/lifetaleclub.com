<?php
// protected_auth/dashboard.php
// PROTECTED: Secure dashboard

session_start();

// PROTECTION: Check authentication
if (!isset($_SESSION['logged_in_protected']) || $_SESSION['logged_in_protected'] !== true) {
    header('Location: index.php');
    exit;
}

$users = $_SESSION['db_users_protected'] ?? [];
$username = $_SESSION['username_protected'] ?? '';
$user = $users[$username] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - SecureBank (Protected)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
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
            margin-right: 15px;
        }
        .welcome {
            background-color: #d4edda;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .card {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }
        .session-info {
            background-color: #d4edda;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="nav">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="logout.php" style="float: right;">🚪 Logout</a>
    </div>

    <div class="welcome">
        <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
    </div>

    <div class="card">
        <h3>💰 Account Balance</h3>
        <p style="font-size: 24px; color: #28a745;">$<?php echo number_format($user['balance'] ?? 0, 2); ?></p>
        <p>Email: <?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
    </div>

    <div class="session-info">
        <h4>🛡️ Session Security:</h4>
        <p><strong>Session ID:</strong> <?php echo substr(session_id(), 0, 10); ?>... (truncated for security)</p>
        <p>✅ Session ID was regenerated on login</p>
        <p>✅ Session ID is random and unpredictable</p>
        <p>✅ Full session ID not exposed in UI</p>
    </div>
</body>
</html>
