<?php
declare(strict_types=1);

// Database settings. Defaults match a local XAMPP install.
// For deployment, set DB_HOST, DB_PORT, DB_NAME, DB_USER and DB_PASS as environment
// variables instead of editing this file, and never use the root account with no password.
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('DB_PORT') ?: '3306';
$dbName = getenv('DB_NAME') ?: 'cvsu_navigator';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

/**
 * Send a JSON response and stop. Use this in api.php and other API endpoints.
 */
function json_out(array $data, int $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // The real reason goes to the PHP error log (XAMPP: xampp/apache/logs/error.log),
    // never to the browser.
    error_log('DB connection failed: ' . $e->getMessage());
    json_out(['message' => 'Database connection failed. Check local configuration.'], 500);
}