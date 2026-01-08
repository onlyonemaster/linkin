<?php
/**
 * 페이지 조회수 추적 API
 * 랜딩 페이지 방문 시 호출되어 조회수를 기록합니다
 */

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

// OPTIONS 요청 처리
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// POST 요청만 허용
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $pdo = getDBConnection();
    if (!$pdo) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    // 요청 데이터 받기
    $input = json_decode(file_get_contents('php://input'), true);
    $page_url = $input['page_url'] ?? $_SERVER['HTTP_REFERER'] ?? 'unknown';
    
    // IP 주소 가져오기 (프록시 고려)
    $ip_address = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip_address = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
    
    // User Agent 가져오기
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    // 조회수 기록
    $stmt = $pdo->prepare("
        INSERT INTO wp_aimatching_page_views 
        (page_url, ip_address, user_agent) 
        VALUES (?, ?, ?)
    ");
    
    $stmt->execute([$page_url, $ip_address, $user_agent]);
    
    // 현재까지의 총 조회수 조회
    $total_views = $pdo->query("SELECT COUNT(*) FROM wp_aimatching_page_views")->fetchColumn();
    
    echo json_encode([
        'success' => true,
        'message' => '조회수가 기록되었습니다',
        'total_views' => (int)$total_views
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
