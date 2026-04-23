<?php
/**
 * Leaderboard API
 * Endpoint: /leaderboard.php
 * Method: GET
 * Returns top scores sorted by score percentage (descending)
 */

require_once 'config.php';

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get optional limit parameter (default 20)
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 20;
$limit = max(1, min($limit, 100)); // Clamp between 1 and 100

// Get optional category filter
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Fetch top scores using prepared statement
try {
    // Calculate percentage for proper ranking
    $stmt = $pdo->prepare("
        SELECT 
            id,
            player_name,
            score,
            total_questions,
            created_at,
            (score / total_questions * 100) as percentage
        FROM scores
        ORDER BY percentage DESC, score DESC, created_at DESC
        LIMIT ?
    ");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    
    $scores = $stmt->fetchAll();
    
    // Format the response
    $leaderboard = array_map(function($entry) {
        return [
            'id' => intval($entry['id']),
            'name' => htmlspecialchars($entry['player_name'], ENT_QUOTES, 'UTF-8'),
            'score' => intval($entry['score']),
            'total' => intval($entry['total_questions']),
            'percentage' => round($entry['percentage'], 0),
            'timestamp' => strtotime($entry['created_at']) * 1000 // Convert to milliseconds for JS
        ];
    }, $scores);
    
    echo json_encode([
        'success' => true,
        'leaderboard' => $leaderboard,
        'count' => count($leaderboard)
    ]);
} catch (PDOException $e) {
    error_log("Failed to fetch leaderboard: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch leaderboard']);
}