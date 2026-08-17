<?php
// 1. Database connection
$servername = "localhost";
$username = "root";
$password = "Dndd1979$";
$dbname = "security_lab";

$conn = new mysqli($servername, $username, $password, $dbname);

// 2. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// 3. If form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    
    // TODO: Write prepared statement here
     $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
     $stmt->bind_param("ss", $user, $pass);
     $stmt->execute();
     $result = $stmt->get_result();
    
    // TODO: Check if login successful and set $message
    if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $message = "<p style='color:green;'>Login Successful! Welcome " . htmlspecialchars($row['username']) . " (Role: " . htmlspecialchars($row['role']) . ")</p>";
} else {
    $message = "<p style='color:red;'>Login Failed! Invalid credentials.</p>";
}

echo "<p style='color:blue;'>Searched for username: " . htmlspecialchars($user) . "</p>";
}

// 4. HTML form (same as before)
?>
<!DOCTYPE html>
<html>
<head>
    <title>Secure Login</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 50px auto; padding: 20px; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
        .secure { background: #d4edda; padding: 15px; border: 1px solid #28a745; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="secure">
        ✅ <strong>SECURE:</strong> This login uses prepared statements and is protected against SQL injection!
    </div>
    
    <h2>Secure Login System</h2>
    
    <?php echo $message; ?>
    
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>
        
        <label>Password:</label>
        <input type="text" name="password" required>
        
        <button type="submit">Login</button>
    </form>
    
    <hr>
    <h3>Test Accounts:</h3>
    <ul>
        <li>admin / admin123</li>
        <li>dolkun / mypassword</li>
        <li>testuser / test123</li>
    </ul>
</body>
</html>

