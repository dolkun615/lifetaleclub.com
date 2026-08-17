<?php
// protected_access_control/profile.php
// PROTECTED: Profile page with ownership check

session_start();
require_once 'auth_check.php';

// PROTECTION: Must be logged in
require_login();

$users = $_SESSION['db_users'] ?? [];
$current_user_id = $_SESSION['user_id'];

// PROTECTION: Don't use ID from URL - use session ID instead
// This eliminates IDOR completely
$profile = $users[$current_user_id] ?? null;

$message = '';
$messageType = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_email = $_POST['email'] ?? '';
    
    // PROTECTION: Always update the logged-in user's profile, not from POST data
    if (filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $users[$current_user_id]['email'] = $new_email;
        $_SESSION['db_users'] = $users;
        $profile = $users[$current_user_id];
        $message = "Profile updated successfully!";
        $messageType = 'success';
    } else {
        $message = "Invalid email format.";
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile - SecureBank (Protected)</title>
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
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="email"], input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[readonly] {
            background-color: #e9ecef;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .message {
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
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

    <h2>👤 My Profile</h2>

    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo $messageType === 'success' ? '✅' : '❌'; ?> <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>Profile Information</h3>
        <form method="POST">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" value="<?php echo htmlspecialchars($profile['username']); ?>" readonly>
            </div>
            
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($profile['email']); ?>">
            </div>
            
            <div class="form-group">
                <label>Role:</label>
                <input type="text" value="<?php echo htmlspecialchars($profile['role']); ?>" readonly>
            </div>
            
            <div class="form-group">
                <label>Account Balance:</label>
                <input type="text" value="$<?php echo number_format($profile['balance'], 2); ?>" readonly>
            </div>
            
            <button type="submit">Update Email</button>
        </form>
    </div>

    <div class="protection-note">
        <h4>🛡️ Protections Applied:</h4>
        <ul>
            <li>✅ No user ID in URL — uses session ID only</li>
            <li>✅ Cannot view other users' profiles</li>
            <li>✅ Cannot edit other users' data</li>
            <li>✅ Authentication required</li>
        </ul>
        <p><strong>Try it:</strong> Even if you add <code>?id=2</code> to the URL, you'll still only see your own profile!</p>
    </div>
</body>
</html>
