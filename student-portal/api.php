<?php
ob_start();
require_once '../global-library/database.php';

// Internal JSON response helper
if (!function_exists('json_response')) {
    function json_response($data, $status = 200)
    {
        if (ob_get_length())
            ob_clean();
        http_response_code($status);
        header('Content-Type: application/json');
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type");
        echo json_encode($data);
        exit;
    }
}

// Get the endpoint from URL
$endpoint = isset($_GET['endpoint']) ? $_GET['endpoint'] : '';

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    json_response(['success' => true]);
}

// Route the request
switch ($endpoint) {
    case 'test_connection':
        testConnection();
        break;
    case 'start_session':
        startSession();
        break;
    case 'save_question':
        saveQuestion();
        break;
    case 'get_stats':
        getStats();
        break;
    default:
        json_response([
            'api' => 'Reading Adventure API',
            'version' => '1.0',
            'endpoints' => [
                '/api.php?endpoint=test_connection' => 'Test database connection',
                '/api.php?endpoint=start_session' => 'Start new session',
                '/api.php?endpoint=save_question' => 'Save question data',
                '/api.php?endpoint=get_stats' => 'Get game statistics'
            ]
        ]);
}

// Test database connection
function testConnection()
{
    global $link;
    $conn = $link;

    if ($conn && !mysqli_connect_errno()) {
        json_response([
            'success' => true,
            'message' => 'Database connected successfully',
            'database' => 'db_bong',
            'tables' => ['sessions', 'questions', 'words_learned', 'progress']
        ]);
    } else {
        $error = mysqli_connect_error();
        json_response([
            'success' => false,
            'message' => 'Database connection failed',
            'error' => $error ?: 'Unknown connection error'
        ], 500);
    }
}

// Start a new session
function startSession()
{
    global $link, $userId;
    $conn = $link;

    if (!$conn) {
        json_response(['success' => false, 'message' => 'Database not connected'], 500);
    }

    // Start new session
    $sql = "INSERT INTO sessions (user_id, start_time) VALUES (" . (int) $userId . ", NOW())";

    if ($conn->query($sql) === TRUE) {
        $session_id = $conn->insert_id;
        json_response([
            'success' => true,
            'session_id' => $session_id,
            'message' => 'Session started'
        ]);
    } else {
        json_response(['success' => false, 'message' => 'Failed to start session: ' . $conn->error], 500);
    }
}

// Save question data
function saveQuestion()
{
    global $link, $userId;
    $conn = $link;

    if (!$conn) {
        json_response(['success' => false, 'message' => 'Database not connected'], 500);
    }

    // Get JSON data
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        json_response(['success' => false, 'message' => 'Invalid data'], 400);
    }

    // Extract data
    $session_id = isset($input['session_id']) ? intval($input['session_id']) : 0;
    $game_type = isset($input['game_type']) ? $conn->real_escape_string($input['game_type']) : '';
    $difficulty = isset($input['difficulty']) ? $conn->real_escape_string($input['difficulty']) : '';
    $word = isset($input['word']) ? $conn->real_escape_string($input['word']) : '';
    $is_correct = isset($input['is_correct']) ? ($input['is_correct'] ? 1 : 0) : 0;
    $time_taken = isset($input['time_taken']) ? floatval($input['time_taken']) : 0;
    $score_earned = isset($input['score_earned']) ? intval($input['score_earned']) : ($is_correct ? 10 : 0);

    // Map game types for database compatibility
    if ($game_type === 'sentencebuilder') {
        $game_type = 'sentences';
    }

    if ($session_id <= 0) {
        json_response(['success' => false, 'message' => 'Invalid session ID'], 400);
    }

    // Save question
    $sql = "INSERT INTO questions (session_id, game_type, difficulty, word, is_correct, time_taken, score_earned)
    VALUES ($session_id, '$game_type', '$difficulty', '$word', $is_correct, $time_taken, $score_earned)";

    if ($conn->query($sql) === TRUE) {
        // Update word stats if word exists
        if (!empty($word)) {
            updateWordStats($conn, $word, $game_type, $difficulty, $is_correct);
        }

        json_response([
            'success' => true,
            'message' => 'Question saved',
            'question_id' => $conn->insert_id
        ]);
    } else {
        json_response(['success' => false, 'message' => 'Failed to save question: ' . $conn->error], 500);
    }
}
// Update word statistics
function updateWordStats($conn, $word, $game_type, $difficulty, $is_correct)
{
    global $userId;
    // Check if word exists
    $sql = "SELECT id FROM words_learned WHERE user_id = " . (int) $userId . " AND word = '$word'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Update existing word
        $sql = "UPDATE words_learned SET
    times_attempted = times_attempted + 1,
    times_correct = times_correct + " . ($is_correct ? 1 : 0) . ",
    last_practiced = NOW()
    WHERE user_id = " . (int) $userId . " AND word = '$word'";
    } else {
        // Insert new word
        $sql = "INSERT INTO words_learned (user_id, word, game_type, difficulty, times_attempted, times_correct,
    last_practiced)
    VALUES (" . (int) $userId . ", '$word', '$game_type', '$difficulty', 1, " . ($is_correct ? 1 : 0) . ", NOW())";
    }

    $conn->query($sql);
}

// Get statistics
function getStats()
{
    global $link, $userId;
    $conn = $link;

    if (!$conn) {
        json_response(['success' => false, 'message' => 'Database not connected'], 500);
    }

    $stats = [];

    // Total sessions
    $result = $conn->query("SELECT COUNT(*) as count FROM sessions WHERE user_id = " . (int) $userId);
    $row = $result->fetch_assoc();
    $stats['total_sessions'] = intval($row['count']);

    // Total questions
    $result = $conn->query("SELECT COUNT(*) as count FROM questions q JOIN sessions s ON q.session_id = s.id WHERE
    s.user_id = " . (int) $userId);
    $row = $result->fetch_assoc();
    $stats['total_questions'] = intval($row['count']);

    // Accuracy
    $result = $conn->query("SELECT
    COUNT(*) as total,
    SUM(is_correct) as correct,
    ROUND(SUM(is_correct) / COUNT(*) * 100, 1) as accuracy
    FROM questions q JOIN sessions s ON q.session_id = s.id
    WHERE s.user_id = " . (int) $userId);
    $row = $result->fetch_assoc();
    $stats['accuracy'] = $row;

    // Recent questions
    $result = $conn->query("SELECT q.* FROM questions q JOIN sessions s ON q.session_id = s.id WHERE s.user_id = " .
        (int) $userId . " ORDER BY q.created_at DESC LIMIT 10");
    $stats['recent_questions'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['recent_questions'][] = $row;
    }

    // $conn->close(); // Global $link shouldn't be closed here

    json_response([
        'success' => true,
        'stats' => $stats,
        'timestamp' => date('Y-m-d H:i:s')
    ]);

}
?>