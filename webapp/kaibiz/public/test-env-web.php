<?php
require_once __DIR__ . '/config/bootstrap.php';

header('Content-Type: application/json');

echo json_encode([
    'DB_HOST_ENV' => $_ENV['DB_HOST'] ?? 'NOT SET',
    'DB_HOST_GETENV' => getenv('DB_HOST') ?: 'NOT SET',
    'DB_DATABASE' => $_ENV['DB_DATABASE'] ?? 'NOT SET',
    'DB_USERNAME' => $_ENV['DB_USERNAME'] ?? 'NOT SET',
    'DB_PASSWORD' => isset($_ENV['DB_PASSWORD']) ? '***' : 'NOT SET',
], JSON_PRETTY_PRINT);
