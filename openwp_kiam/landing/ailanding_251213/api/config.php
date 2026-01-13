<?php
/**
 * AI 공개강좌 랜딩 페이지 - API 설정 파일
 * 데이터베이스 연결 및 기본 설정
 */

// 데이터베이스 설정
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', 'onlyOpen12dbdb');
define('DB_NAME', 'aimaker');

// 파일 업로드 설정
define('UPLOAD_DIR', __DIR__ . '/../img/');
define('UPLOAD_URL', '/landing/ailanding_251213/img/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml']);

// PDO 연결
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'code' => 'DB_CONNECTION_ERROR',
        'message' => '데이터베이스 연결 실패',
        'error' => $e->getMessage()
    ]);
    exit;
}

// HTTP 헤더 설정
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// OPTIONS 요청 처리
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 유틸리티 함수
function generateUUID() {
    return sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

function sendResponse($success, $code, $message, $data = null, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode([
        'success' => $success,
        'code' => $code,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
}

function sendError($code, $message, $statusCode = 400, $errors = null) {
    http_response_code($statusCode);
    $response = [
        'success' => false,
        'code' => $code,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    if ($errors) {
        $response['errors'] = $errors;
    }
    echo json_encode($response);
    exit;
}

// 로깅 함수
function logEdit($pdo, $pageId, $sectionKey, $changeType, $fieldName, $oldValue, $newValue, $editedBy = 'api') {
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO landing_edits (id, page_id, section_key, change_type, field_name, old_value, new_value, edited_by, editor_ip, edited_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([
            generateUUID(),
            $pageId,
            $sectionKey,
            $changeType,
            $fieldName,
            $oldValue,
            $newValue,
            $editedBy,
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
        ]);
    } catch (Exception $e) {
        error_log('로깅 실패: ' . $e->getMessage());
    }
}
?>
