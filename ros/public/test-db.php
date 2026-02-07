<?php
/**
 * Database Connection Test
 * 
 * Test if database connection works properly
 * Access: https://ros.kiam.kr/test-db.php
 */

// Load Database class
require_once dirname(__DIR__) . '/core/Database.php';

use ROS\Core\Database;

header('Content-Type: application/json; charset=utf-8');

try {
    // Get database instance
    $db = Database::getInstance();
    
    // Test connection
    $connected = $db->testConnection();
    
    if (!$connected) {
        throw new Exception("Connection test failed");
    }
    
    // Get database info
    $info = $db->getInfo();
    
    // Get table count
    $tables = $db->fetchAll("SHOW TABLES");
    $tableCount = count($tables);
    
    // Get user count
    $userCount = $db->fetch("SELECT COUNT(*) as count FROM users");
    
    // Get person count
    $personCount = $db->fetch("SELECT COUNT(*) as count FROM persons");
    
    // Success response
    echo json_encode([
        'status' => 'success',
        'message' => 'Database connection successful',
        'database' => $info,
        'statistics' => [
            'tables' => $tableCount,
            'users' => $userCount['count'],
            'persons' => $personCount['count']
        ],
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
