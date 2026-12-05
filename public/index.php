<?php

declare(strict_types=1);

// 1. Define the project root path (like __dirname / process.cwd() in Node.js)
define('BASE_PATH', dirname(__DIR__));

// 2. Load Composer's PSR-4 autoloader (like require/import in Node.js)
require BASE_PATH . '/vendor/autoload.php';

// 3. Load .env file into $_ENV (like dotenv.config() in Node.js)
$envFile = BASE_PATH . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, "\"'");
        $_ENV[$key] = $value;
    }
}

// 4. Load configuration files
$appConfig = require BASE_PATH . '/config/app.php';
$dbConfig  = require BASE_PATH . '/config/database.php';

// 5. Configure error reporting based on environment
if ($appConfig['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// 6. Start PHP Session with secure cookie settings (used for Auth & CSRF)
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,  // JS cannot read the session cookie (XSS protection)
        'cookie_samesite' => 'Lax', // Basic CSRF protection
    ]);
}

// --- Phase 1 Sanity Check (we will replace this with Router in Phase 2) ---
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

echo "<h1>" . htmlspecialchars($appConfig['name']) . "</h1>";
echo "<p>Environment: <strong>" . htmlspecialchars($appConfig['env']) . "</strong></p>";
echo "<p>Request: <code>{$requestMethod} {$requestUri}</code></p>";
echo "<p>Phase 1 setup is working! Ready for Phase 2 (Core Router &amp; Database).</p>";
