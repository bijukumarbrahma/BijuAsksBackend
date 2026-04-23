<?php
/**
 * Questions API
 * Endpoint: /questions.php
 * Method: GET
 * Returns quiz questions, optionally filtered by category
 */

require_once 'config.php';

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get optional parameters
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$limit = max(1, min($limit, 50)); // Clamp between 1 and 50

// Validate category
$allowed_categories = ['all', 'tech', 'science', 'general', 'math'];
if (!in_array($category, $allowed_categories)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid category']);
    exit;
}

// Fetch questions using prepared statement
try {
    if ($category === 'all') {
        $stmt = $pdo->prepare("
            SELECT question, option_a, option_b, option_c, option_d, correct_answer, category
            FROM questions
            ORDER BY RAND()
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare("
            SELECT question, option_a, option_b, option_c, option_d, correct_answer, category
            FROM questions
            WHERE category = ?
            ORDER BY RAND()
            LIMIT ?
        ");
        $stmt->bindValue(1, $category, PDO::PARAM_STR);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    $questions = $stmt->fetchAll();
    
    if (empty($questions)) {
        echo json_encode([
            'success' => true,
            'questions' => [],
            'message' => 'No questions found in database'
        ]);
        exit;
    }
    
    // Format the response
    $formatted_questions = array_map(function($q) {
        return [
            'q' => htmlspecialchars($q['question'], ENT_QUOTES, 'UTF-8'),
            'options' => [
                htmlspecialchars($q['option_a'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($q['option_b'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($q['option_c'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($q['option_d'], ENT_QUOTES, 'UTF-8')
            ],
            'answer' => intval($q['correct_answer']),
            'category' => $q['category']
        ];
    }, $questions);
    
    echo json_encode([
        'success' => true,
        'questions' => $formatted_questions,
        'count' => count($formatted_questions)
    ]);
} catch (PDOException $e) {
    error_log("Failed to fetch questions: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch questions']);
}