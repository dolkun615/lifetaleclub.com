<?php
// misconfigured_lab/server_status.php
// MISCONFIGURATION: Exposes sensitive server information

define('DEBUG_MODE', true);
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Server Status - Misconfigured</title>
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
        .sensitive {
            background-color: #f8d7da;
            border: 1px solid #dc3545;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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
            background-color: #dc3545;
            color: white;
        }
        code {
            background-color: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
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

    <h2>📊 Server Status</h2>

    <!-- MISCONFIGURATION: Exposing sensitive server details -->
    <div class="sensitive">
        <h3>⚠️ Sensitive Server Information (Should Never Be Exposed!)</h3>
        <table>
            <tr>
                <th>Setting</th>
                <th>Value</th>
            </tr>
            <tr>
                <td>PHP Version</td>
                <td><?php echo phpversion(); ?></td>
            </tr>
            <tr>
                <td>Operating System</td>
                <td><?php echo php_uname(); ?></td>
            </tr>
            <tr>
                <td>Server Software</td>
                <td><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></td>
            </tr>
            <tr>
                <td>Document Root</td>
                <td><?php echo $_SERVER['DOCUMENT_ROOT']; ?></td>
            </tr>
            <tr>
                <td>Current Script</td>
                <td><?php echo $_SERVER['SCRIPT_FILENAME']; ?></td>
            </tr>
            <tr>
                <td>Server IP</td>
                <td><?php echo $_SERVER['SERVER_ADDR'] ?? 'Unknown'; ?></td>
            </tr>
            <tr>
                <td>Server Name</td>
                <td><?php echo $_SERVER['SERVER_NAME']; ?></td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h3>📁 Loaded PHP Extensions</h3>
        <p><?php echo implode(', ', get_loaded_extensions()); ?></p>
    </div>

    <div class="card">
        <h3>🔧 PHP Configuration</h3>
        <table>
            <tr>
                <th>Setting</th>
                <th>Value</th>
            </tr>
            <tr>
                <td>display_errors</td>
                <td><?php echo ini_get('display_errors') ? 'On' : 'Off'; ?></td>
            </tr>
            <tr>
                <td>max_execution_time</td>
                <td><?php echo ini_get('max_execution_time'); ?> seconds</td>
            </tr>
            <tr>
                <td>memory_limit</td>
                <td><?php echo ini_get('memory_limit'); ?></td>
            </tr>
            <tr>
                <td>upload_max_filesize</td>
                <td><?php echo ini_get('upload_max_filesize'); ?></td>
            </tr>
            <tr>
                <td>allow_url_fopen</td>
                <td><?php echo ini_get('allow_url_fopen') ? 'On' : 'Off'; ?></td>
            </tr>
        </table>
    </div>

    <div class="sensitive">
        <h3>🔑 Environment Variables (NEVER expose these!)</h3>
        <p><strong>PATH:</strong> <?php echo getenv('PATH'); ?></p>
        <p><strong>USER:</strong> <?php echo getenv('USER') ?: 'www-data'; ?></p>
        <p><strong>HOME:</strong> <?php echo getenv('HOME') ?: '/var/www'; ?></p>
    </div>
</body>
</html>
