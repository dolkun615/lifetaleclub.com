<?php
// SECURE GUESTBOOK - XSS PROTECTED
$servername = "localhost";
$username = "root";
$password = "Dndd1979$";
$dbname = "security_lab";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $comment = $_POST['comment'];
    
    // SECURE - Using prepared statements for SQL
    $stmt = $conn->prepare("INSERT INTO comments (name, comment) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $comment);
    
    if ($stmt->execute()) {
        $message = "<p style='color:green;'>Comment posted successfully!</p>";
    } else {
        $message = "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}

// Get all comments
$result = $conn->query("SELECT * FROM comments ORDER BY created_at DESC");

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Guestbook - XSS Protected</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 50px auto; padding: 20px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
        .secure { background: #d4edda; padding: 15px; border: 1px solid #28a745; margin-bottom: 20px; }
        .comment-box { background: #f8f9fa; padding: 15px; margin: 10px 0; border-left: 4px solid #28a745; }
        .comment-name { font-weight: bold; color: #28a745; }
        .comment-time { color: #6c757d; font-size: 0.9em; }
    </style>
</head>
<body>
    <div class="secure">
        ✅ <strong>SECURE:</strong> This guestbook is protected against XSS attacks using htmlspecialchars()!
    </div>
    
    <h2>Guestbook (XSS Protected)</h2>
    
    <?php echo $message; ?>
    
    <form method="POST">
        <label>Your Name:</label>
        <input type="text" name="name" required>
        
        <label>Comment:</label>
        <textarea name="comment" rows="4" required></textarea>
        
        <button type="submit">Post Comment</button>
    </form>
    
    <hr>
    <h3>Comments:</h3>
    
    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // SECURE - Using htmlspecialchars() to escape HTML!
            echo "<div class='comment-box'>";
            echo "<span class='comment-name'>" . htmlspecialchars($row['name']) . "</span> ";
            echo "<span class='comment-time'>(" . htmlspecialchars($row['created_at']) . ")</span>";
            echo "<p>" . htmlspecialchars($row['comment']) . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p>No comments yet. Be the first to post!</p>";
    }
    ?>
</body>
</html>
