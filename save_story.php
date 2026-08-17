<?php
header('Content-Type: application/json');

// Database connection
$host = 'localhost';
$db = 'lifetale_db';
$user = 'lifetale_user';
$pass = 'Dilare601$';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Insert story into database
$sql = "INSERT INTO stories (name, email, title, story) VALUES (:name, :email, :title, :story)";
$stmt = $pdo->prepare($sql);
try {
    $stmt->execute([
        ':name' => $input['name'],
        ':email' => $input['email'],
        ':title' => $input['title'],
        ':story' => $input['story']
    ]);

 // Get total stories count
    $count = $pdo->query("SELECT COUNT(*) FROM stories")->fetchColumn();
    
    echo json_encode([
        'success' => true,
        'message' => 'Story saved successfully!',
        'story_number' => $pdo->lastInsertId(),
        'total_stories' => $count
    ]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Failed to save story']);
}
?>
