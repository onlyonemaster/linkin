<?php
/**
 * ROS Application Configuration
 * 
 * General application settings
 * 
 * @package ROS
 * @version 1.0.0
 * @date 2026-02-07
 */

return [
    'name' => 'ROS - Relationship Operating System',
    'version' => '1.0.0',
    'env' => 'development', // development, staging, production
    'debug' => true,
    'timezone' => 'Asia/Seoul',
    'locale' => 'ko',
    
    // Paths
    'base_path' => dirname(__DIR__),
    'public_path' => dirname(__DIR__) . '/public',
    'logs_path' => dirname(__DIR__) . '/logs',
    
    // Logging
    'log' => [
        'enabled' => true,
        'level' => 'debug', // debug, info, warning, error
        'file' => 'app.log',
        'max_size' => 10485760, // 10MB
    ],
    
    // Session
    'session' => [
        'name' => 'ROS_SESSION',
        'lifetime' => 7200, // 2 hours
        'path' => '/',
        'domain' => '.kiam.kr',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ],
    
    // CORS
    'cors' => [
        'enabled' => true,
        'allowed_origins' => ['https://ros.kiam.kr'],
        'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'allowed_headers' => ['Content-Type', 'Authorization'],
        'max_age' => 3600
    ],
    
    // Rate Limiting
    'rate_limit' => [
        'enabled' => true,
        'max_requests' => 100,
        'window' => 60 // seconds
    ]
];
