<?php
// save_story.php - Save life stories to JSON file

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Only POST method allowed']);
    exit;
}

// Get JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid JSON data']);
    exit;
}

// Validate required fields
if (empty($data['name']) || empty($data['title']) || empty($data['story'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Name, title, and story are required']);
    exit;
}

// Sanitize input data
$data['name'] = htmlspecialchars(trim($data['name']), ENT_QUOTES, 'UTF-8');
$data['title'] = htmlspecialchars(trim($data['title']), ENT_QUOTES, 'UTF-8');
$data['story'] = htmlspecialchars(trim($data['story']), ENT_QUOTES, 'UTF-8');
$data['email'] = !empty($data['email']) ? filter_var($data['email'], FILTER_SANITIZE_EMAIL) : '';

// Add server-side timestamp and metadata
$data['server_timestamp'] = date('Y-m-d H:i:s');
$data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$data['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

// Files for stories and counter
$storiesFile = 'lifetale_stories.json';
$counterFile = 'story_counter.txt';

// Load existing stories
$stories = [];
if (file_exists($storiesFile)) {
    $existing = file_get_contents($storiesFile);
    $stories = json_decode($existing, true) ?: [];
}

// Get and increment story counter
$counter = 1;
if (file_exists($counterFile)) {
    $counter = intval(file_get_contents($counterFile)) + 1;
} else {
    // If no counter file, count existing stories
    $counter = count($stories) + 1;
}

// Add story number and save new counter
$data['number'] = $counter;
file_put_contents($counterFile, $counter);

// Add new story to beginning of array (newest first)
array_unshift($stories, $data);

// Keep only last 100 stories to prevent file from getting too large
$stories = array_slice($stories, 0, 100);

// Save stories to file
if (file_put_contents($storiesFile, json_encode($stories, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    echo json_encode([
        'success' => true,
        'message' => 'Story saved successfully!',
        'story_number' => $data['number'],
        'total_stories' => count($stories)
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to save story']);
}
?>

---

<?php
