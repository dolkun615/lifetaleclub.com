<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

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

// Get all stories from database
$sql = "SELECT id, name, story, created_at FROM stories ORDER BY created_at DESC";
$stmt = $pdo->query($sql);
$stories = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'stories' => $stories,
    'total' => count($stories)
]);
?>
