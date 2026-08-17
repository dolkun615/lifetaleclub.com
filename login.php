<?php
header('Content-Type: application/json');

// Get the JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Simple username/password check (you can change these)
$valid_username = 'admin';
$valid_password = 'password123';

if ($input['username'] === $valid_username && $input['password'] === $valid_password) {
    echo json_encode([
        'success' => true,
        'message' => 'Login successful!'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid username or password'
    ]);
}
?>
