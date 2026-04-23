<?php
/**
 * Submit Score API
 * Endpoint: /submit_score.php
 * Method: POST
 * Input: player_name, score, total (optional, defaults to 10)
 */

require_once 'config.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get and validate input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    // Try form data as fallback
    $input = $_POST;
}

$player_name = isset($input['player_name']) ? trim($input['player_name']) : '';
$score = isset($input['score']) ? intval($input['score']) : 0;
$total = isset($input['total']) ? intval($input['total']) : 10;

// Validate inputs
if (empty($player_name)) {
    http_response_code(400);
    echo json_encode(['error' => 'Player name is required']);
    exit;
}

if (strlen($player_name) > 50) {
    http_response_code(400);
    echo json_encode(['error' => 'Player name too long (max 50 characters)']);
    exit;
}

if ($score < 0 || $score > $total) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid score']);
    exit;
}

// Insert score using prepared statement
try {
    $stmt = $pdo->prepare("INSERT INTO scores (player_name, score, total_questions) VALUES (?, ?, ?)");
    $stmt->execute([$player_name, $score, $total]);
    
    $insert_id = $pdo->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'id' => $insert_id,
        'message' => 'Score saved successfully'
    ]);
} catch (PDOException $e) {
    error_log("Failed to save score: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save score']);
}