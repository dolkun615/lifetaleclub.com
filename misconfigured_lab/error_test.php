<?php
// misconfigured_lab/error_test.php
// MISCONFIGURATION: Verbose error messages

ini_set('display_errors', 1);
error_reporting(E_ALL);

// This will cause an error and display sensitive information
$user_id = $_GET['id'] ?? '';

// MISCONFIGURATION: No input validation, will show SQL error
$query = "SELECT * FROM users WHERE id = " . $user_id;

// Simulate database error display
if (!is_numeric($user_id) && !empty($user_id)) {
    // Trigger a fake detailed error message
    trigger_error("MySQL Error: You have an error in your SQL syntax near '$user_id' at line 1. Query: $query. Database: securebank. Table: users. Server: localhost", E_USER_WARNING);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Lookup - Error Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        .card {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }
        input, button {
            padding: 10px;
            margin: 5px 0;
        }
        input {
            width: 200px;
        }
    </style>
</head>
<body>
    <h2>User Lookup</h2>
    <div class="card">
        <form method="GET">
            <label>Enter User ID:</label><br>
            <input type="text" name="id" placeholder="Enter ID">
            <button type="submit">Lookup</button>
        </form>
        <p><small>Try entering: <code>abc</code> or <code>1' OR '1'='1</code></small></p>
    </div>

    <?php if (!empty($user_id) && is_numeric($user_id)): ?>
        <div class="card" style="margin-top: 20px;">
            <h3>User Found</h3>
            <p>User ID: <?php echo htmlspecialchars($user_id); ?></p>
            <p>Name: John Doe (simulated)</p>
        </div>
    <?php endif; ?>
</body>
</html>
