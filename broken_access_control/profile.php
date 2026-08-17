<?php
// broken_access_control/profile.php
// VULNERABLE: User profile page with IDOR vulnerability

session_start();

$users = $_SESSION['db_users'] ?? [];

// VULNERABILITY: Uses user-supplied ID without checking if it belongs to logged-in user
$profile_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// VULNERABILITY: No authorization check - any logged-in user can view any profile
$profile = $users[$profile_id] ?? null;

$message = '';
$messageType = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_email = $_POST['email'] ?? '';
    
    // VULNERABILITY: Updates profile based on POST id, not session user
    $update_id = (int)$_POST['user_id'];
    
    if (isset($users[$update_id])) {
        $users[$update_id]['email'] = $new_email;
        $_SESSION['db_users'] = $users;
        $profile = $users[$update_id];
        $message = "Profile updated successfully!";
        $messageType = 'success';
    }
}

$current_user_id = $_SESSION['user_id'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile - SecureBank</title>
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
        .nav a:hover {
            background-color: #555;
            border-radius: 3px;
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
            background-color: #007bff;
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
        .vulnerability-hint {
            background-color: #ffe7e7;
            border: 1px solid #cc0000;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .url-display {
            background-color: #333;
            color: #0f0;
            padding: 10px;
            border-radius: 4px;
            font-family: monospace;
            margin: 10px 0;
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

    <h2>👤 User Profile</h2>

    <div class="url-display">
        Current URL: profile.php?id=<?php echo $profile_id; ?>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($profile): ?>
    <div class="card">
        <h3>Profile Information</h3>
        <form method="POST">
            <input type="hidden" name="user_id" value="<?php echo $profile_id; ?>">
            
            <div class="form-group">
                <label>User ID:</label>
                <input type="text" value="<?php echo $profile['id']; ?>" readonly>
            </div>
            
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
    <?php else: ?>
        <div class="message error">User not found!</div>
    <?php endif; ?>

    <div class="vulnerability-hint">
        <h4>🎯 IDOR Vulnerability:</h4>
        <p>You are logged in as user ID: <strong><?php echo $current_user_id; ?></strong></p>
        <p>But you're viewing profile ID: <strong><?php echo $profile_id; ?></strong></p>
        <p>Try changing the <code>id</code> parameter in the URL to view other users' profiles!</p>
        <p>Can you also <strong>edit</strong> another user's email?</p>
    </div>
</body>
</html>
