<?php
/**
 * Database configuration
 * Uses environment variables for secure credentials
 * Supports SSL connections for cloud databases (Aiven, etc.)
 */

// Always send CORS headers first (before any potential exit)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Load .env file if it exists
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') === false) continue;
        list($key, $value) = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
        putenv(trim($key) . '=' . trim($value));
    }
}

// Get environment variables
$db_host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?? 'localhost';
$db_name = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?? 'bijuasks';
$db_user = $_ENV['DB_USER'] ?? getenv('DB_USER') ?? 'root';
$db_pass = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?? getenv('DB_PASS') ?? '';
$db_port = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?? '3306';
$db_ssl_ca = $_ENV['DB_SSL_CA_PATH'] ?? getenv('DB_SSL_CA_PATH') ?? __DIR__ . '/ca.pem';

// SSL connection options for cloud databases
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

// Add SSL if CA file exists
if (file_exists($db_ssl_ca)) {
    $options[PDO::MYSQL_ATTR_SSL_CA] = $db_ssl_ca;
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
}

try {
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}