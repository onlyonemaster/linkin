<?php
/**
 * ROS Health Check API
 * 
 * Endpoint: GET /api/health
 * Check system health and database connectivity
 * 
 * @package ROS\API
 * @version 1.0.0
 * @date 2026-02-07
 */

// Load required classes
require_once dirname(__DIR__) . '/core/Database.php';
require_once dirname(__DIR__) . '/core/Response.php';
require_once dirname(__DIR__) . '/config/app.php';

use ROS\Core\Database;
use ROS\Core\Response;

try {
    // Load app config
    $appConfig = require dirname(__DIR__) . '/config/app.php';
    
    // Test database connection
    $db = Database::getInstance();
    $dbConnected = $db->testConnection();
    $dbInfo = $db->getInfo();
    
    // Get table counts
    $tables = $db->fetchAll("SHOW TABLES");
    $tableCount = count($tables);
    
    // Get data statistics
    $stats = [
        'users' => $db->fetch("SELECT COUNT(*) as count FROM users")['count'] ?? 0,
        'persons' => $db->fetch("SELECT COUNT(*) as count FROM persons")['count'] ?? 0,
        'interactions' => $db->fetch("SELECT COUNT(*) as count FROM interactions")['count'] ?? 0,
        'ai_memories' => $db->fetch("SELECT COUNT(*) as count FROM ai_memories")['count'] ?? 0,
        'reminders' => $db->fetch("SELECT COUNT(*) as count FROM reminders")['count'] ?? 0
    ];
    
    // System info
    $systemInfo = [
        'php_version' => PHP_VERSION,
        'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
        'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
        'server_time' => date('Y-m-d H:i:s'),
        'timezone' => date_default_timezone_get()
    ];
    
    // Overall health status
    $healthy = $dbConnected && $tableCount === 7;
    
    // Build response
    $responseData = [
        'app' => [
            'name' => $appConfig['name'],
            'version' => $appConfig['version'],
            'env' => $appConfig['env']
        ],
        'health' => [
            'status' => $healthy ? 'healthy' : 'unhealthy',
            'database' => $dbConnected ? 'connected' : 'disconnected',
            'tables' => $tableCount
        ],
        'database' => $dbInfo,
        'statistics' => $stats,
        'system' => $systemInfo
    ];
    
    Response::success($responseData, 'System is operational');
    
} catch (Exception $e) {
    Response::serverError('Health check failed: ' . $e->getMessage());
}
