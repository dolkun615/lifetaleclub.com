?php
// get_stories.php - Retrieve all life stories

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$storiesFile = 'lifetale_stories.json';

if (!file_exists($storiesFile)) {
    echo json_encode([
        'success' => true,
        'stories' => [],
        'total' => 0
    ]);
    exit;
}

$stories = file_get_contents($storiesFile);
$data = json_decode($stories, true) ?: [];

// Remove sensitive server data before sending to client
$cleanedStories = array_map(function($story) {
    unset($story['ip_address']);
    unset($story['user_agent']);
    return $story;
}, $data);

echo json_encode([
    'success' => true,
    'stories' => $cleanedStories,
    'total' => count($cleanedStories)
]);
?>

---

<?php
