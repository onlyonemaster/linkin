<?php
/**
 * OnlyCode Application Entry Point
 */

// Error reporting (개발 중에는 켜두기)
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Autoload
require_once __DIR__ . '/../src/Core/Application.php';
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/API/AgentController.php';
require_once __DIR__ . '/../src/API/ProjectController.php';
require_once __DIR__ . '/../src/API/CodeController.php';
require_once __DIR__ . '/../src/Agents/Orchestrator.php';
require_once __DIR__ . '/../src/Agents/PlannerAgent.php';
require_once __DIR__ . '/../src/Agents/CodeAgent.php';
require_once __DIR__ . '/../src/Agents/VerifierAgent.php';
require_once __DIR__ . '/../src/Agents/GeneralistAgent.php';
require_once __DIR__ . '/../src/Memory/MemoryManager.php';
require_once __DIR__ . '/../src/AI/DeepSeekClient.php';

// CORS 헤더 (개발용)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 애플리케이션 실행
$app = \OnlyCode\Core\Application::getInstance();
$app->run();
