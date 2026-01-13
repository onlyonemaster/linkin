<?php
/**
 * AI Pin & Fit 브라우저 - 메인 설정 파일
 * 
 * 이 파일은 프로젝트 전체의 설정을 관리합니다.
 * 프로덕션 환경에서는 환경변수를 사용하는 것을 권장합니다.
 */

// 에러 리포팅 (개발 환경)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 타임존 설정
date_default_timezone_set('Asia/Seoul');

// ============================================
// 데이터베이스 설정
// ============================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'aiwebdb');
define('DB_USER', 'aiwebuser');
define('DB_PASS', 'AiWeb2026!');
define('DB_CHARSET', 'utf8mb4');

// ============================================
// 도메인 및 URL 설정
// ============================================
define('BASE_URL', 'https://aiweb.kiam.kr');
define('API_URL', BASE_URL . '/api');
define('ASSETS_URL', BASE_URL . '/assets');
define('DOWNLOADS_URL', BASE_URL . '/downloads');

// ============================================
// SSL 인증서 경로
// ============================================
define('SSL_CERT_PATH', '/var/www/kiam_ssl');

// ============================================
// AI API 설정
// ============================================

// DeepSeek API (테스트용 - 개발 완료까지 사용)
define('DEEPSEEK_API_KEY', 'sk-50bd9958ccc546b7a8307019c36a0524');
define('DEEPSEEK_ENDPOINT', 'https://api.deepseek.com/v1/chat/completions');
define('DEEPSEEK_MODEL', 'deepseek-chat');

// Claude API (추후 설정)
define('CLAUDE_API_KEY', '');
define('CLAUDE_ENDPOINT', 'https://api.anthropic.com/v1/messages');
define('CLAUDE_MODEL', 'claude-3-5-sonnet-20241022');

// ChatGPT API (추후 설정)
define('CHATGPT_API_KEY', '');
define('CHATGPT_ENDPOINT', 'https://api.openai.com/v1/chat/completions');
define('CHATGPT_MODEL', 'gpt-4');

// 기본 AI Provider
define('DEFAULT_AI_PROVIDER', 'deepseek');

// ============================================
// JWT 인증 설정
// ============================================
// 프로덕션에서는 반드시 안전한 랜덤 문자열로 변경하세요!
define('JWT_SECRET', 'pin-fit-browser-jwt-secret-change-in-production-2026');
define('JWT_ALGORITHM', 'HS256');
define('JWT_EXPIRY', 60 * 60 * 24); // 24시간 (초 단위)
define('JWT_REFRESH_EXPIRY', 60 * 60 * 24 * 30); // 30일

// ============================================
// Rate Limiting 설정
// ============================================
define('API_RATE_LIMIT_PER_MINUTE', 60);
define('AI_RATE_LIMIT_PER_MINUTE', 10);
define('AUTH_RATE_LIMIT_PER_HOUR', 20);

// ============================================
// 기능 플래그 (기본값)
// ============================================
define('ENABLE_VOICE_INPUT', true);
define('ENABLE_AUTO_TRANSLATION', true);
define('ENABLE_ADVANCED_ANALYTICS', true);
define('ENABLE_PROJECT_MANAGEMENT', true);
define('ENABLE_AUTOMATION_SCRIPTS', true);
define('ENABLE_FIT_PIN_MATCHING', true);

// ============================================
// 로깅 설정
// ============================================
define('LOG_LEVEL', 'info'); // debug, info, warning, error
define('LOG_PATH', '/var/log/aiweb');
define('LOG_TO_FILE', true);
define('LOG_TO_DATABASE', false);

// 로그 디렉토리 생성
if (!is_dir(LOG_PATH)) {
    @mkdir(LOG_PATH, 0755, true);
}

// ============================================
// 파일 업로드 설정
// ============================================
define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);

// ============================================
// 캐싱 설정
// ============================================
define('ENABLE_CACHE', true);
define('CACHE_TTL', 3600); // 1시간

// ============================================
// 세션 설정
// ============================================
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);

// ============================================
// CORS 설정
// ============================================
define('CORS_ALLOWED_ORIGINS', [
    'https://aiweb.kiam.kr',
    'http://localhost:3000', // 개발용
]);

// ============================================
// 프로젝트 정보
// ============================================
define('PROJECT_NAME', 'AI Pin & Fit Browser');
define('PROJECT_VERSION', '1.0.0');
define('PROJECT_DESC', '나를 대신해 세상과 일하는 디지털 분신');

// ============================================
// 개발/프로덕션 모드
// ============================================
define('ENV', 'development'); // development, production

if (ENV === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ============================================
// 헬퍼 함수
// ============================================

/**
 * 환경 변수 가져오기 (폴백 지원)
 */
function env($key, $default = null) {
    $value = getenv($key);
    return $value !== false ? $value : $default;
}

/**
 * 디버그 모드 여부
 */
function isDebug() {
    return ENV === 'development';
}

/**
 * 로그 작성
 */
function writeLog($message, $level = 'info') {
    if (!LOG_TO_FILE) return;
    
    $logFile = LOG_PATH . '/app_' . date('Y-m-d') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] [$level] $message" . PHP_EOL;
    
    @file_put_contents($logFile, $logMessage, FILE_APPEND);
}

/**
 * JSON 응답 출력
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * 에러 응답
 */
function errorResponse($message, $statusCode = 400, $errorCode = null) {
    jsonResponse([
        'success' => false,
        'error' => $message,
        'errorCode' => $errorCode
    ], $statusCode);
}

/**
 * 성공 응답
 */
function successResponse($data = null, $message = null) {
    $response = ['success' => true];
    
    if ($message) {
        $response['message'] = $message;
    }
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    jsonResponse($response, 200);
}
