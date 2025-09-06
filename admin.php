// admin.php - Simple admin panel to view all stories with metadata

// Simple password protection
$admin_password = 'lifetale2025'; // Change this password!

session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_POST['password'] ?? '' === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Life Tale Club - Admin Login</title>
            <style>
                body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 50px; }
                .login-box { max-width: 300px; margin: 100px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
                input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
                button { width: 100%; padding: 10px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
            </style>
        </head>
        <body>
            <div class="login-box">
                <h2>Admin Login</h2>
                <form method="post">
                    <input type="password" name="password" placeholder="Enter admin password" required>
                    <button type="submit">Login</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// Logout functionality
if ($_GET['logout'] ?? false) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Load stories
$storiesFile = 'lifetale_stories.json';
$stories = [];
if (file_exists($storiesFile)) {
    $existing = file_get_contents($storiesFile);
    $stories = json_decode($existing, true) ?: [];
}
?>
