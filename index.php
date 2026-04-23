<?php
/**
 * BijuAsks Backend API
 * Entry point for the API
 */

// Get the request URI and remove query strings
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Route requests to appropriate handler
$routes = [
    '/submit_score' => 'submit_score.php',
    '/leaderboard'  => 'leaderboard.php',
    '/questions'    => 'questions.php',
];

foreach ($routes as $path => $file) {
    if (strpos($requestUri, $path) !== false) {
        require __DIR__ . '/' . $file;
        exit;
    }
}

// No matching route - return API info
header("Content-Type: application/json");
echo json_encode([
    'name' => 'BijuAsks API',
    'status' => 'running',
    'endpoints' => [
        'POST /submit_score' => 'Submit a score',
        'GET /leaderboard'  => 'Get top scores',
        'GET /questions'    => 'Get quiz questions'
    ]
]);