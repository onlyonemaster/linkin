<?php
/**
 * 신청자 목록 조회 API
 */

require_once 'config.php';

// POST 요청만 허용
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// JSON 입력 받기
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// 비밀번호 확인
if (!isset($data['password']) || $data['password'] !== ADMIN_PASSWORD) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// 데이터베이스 연결
$pdo = getDBConnection();
if (!$pdo) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
    // 검색 조건
    $search = $data['search'] ?? '';
    $status = $data['status'] ?? '';
    
    // SQL 쿼리 구성
    $sql = "SELECT * FROM wp_aimatching_applicants WHERE 1=1";
    $params = [];
    
    // 검색어 필터
    if (!empty($search)) {
        $sql .= " AND (name LIKE ? OR company LIKE ? OR email LIKE ? OR phone LIKE ?)";
        $searchParam = "%{$search}%";
        $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
    }
    
    // 상태 필터
    if (!empty($status)) {
        $sql .= " AND status = ?";
        $params[] = $status;
    }
    
    // 최신순 정렬
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $applicants = $stmt->fetchAll();
    
    // 통계 정보
    $stats = [
        'total' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants")->fetchColumn(),
        'today' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE DATE(created_at) = CURDATE()")->fetchColumn(),
        'pending' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE status = 'pending'")->fetchColumn(),
        'confirmed' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE status = 'confirmed'")->fetchColumn(),
        'attended' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE status = 'attended'")->fetchColumn(),
    ];
    
    // 남은 좌석 계산
    $remainingSeats = SEMINAR_MAX_SEATS - $stats['total'];
    
    // 성공 응답
    echo json_encode([
        'success' => true,
        'applicants' => $applicants,
        'stats' => $stats,
        'remainingSeats' => max(0, $remainingSeats)
    ]);
    
} catch (PDOException $e) {
    error_log("Get applicants error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Query failed']);
}
?>
