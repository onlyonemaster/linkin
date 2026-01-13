<?php
/**
 * AI 채팅 API
 * POST /api/ai/chat.php
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/ai-gateway.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        errorResponse('POST 요청만 허용됩니다', 405);
    }
    
    // 인증 확인
    $auth = new Auth();
    $authHeader = Auth::getAuthorizationHeader();
    
    if (!$authHeader) {
        errorResponse('인증 헤더가 필요합니다', 401);
    }
    
    $userId = $auth->validateToken($authHeader);
    
    if (!$userId) {
        errorResponse('인증이 필요합니다', 401);
    }
    
    // 요청 데이터 파싱
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['prompt'])) {
        errorResponse('프롬프트가 필요합니다', 400);
    }
    
    $prompt = $data['prompt'];
    $context = $data['context'] ?? [];
    $provider = $data['provider'] ?? DEFAULT_AI_PROVIDER;
    
    // AI Gateway 호출
    $gateway = new AIGateway();
    $response = $gateway->chat($userId, $prompt, $context);
    
    successResponse([
        'content' => $response['content'],
        'provider' => $response['provider'],
        'model' => $response['model'],
        'tokensUsed' => $response['usage']
    ]);
    
} catch (Exception $e) {
    writeLog('AI chat error: ' . $e->getMessage(), 'error');
    errorResponse($e->getMessage(), 500);
}
