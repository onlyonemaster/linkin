<?php
/**
 * 신청자 삭제 API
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

// 필수 파라미터 확인
if (empty($data['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing applicant ID']);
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
    // 신청자 삭제
    $sql = "DELETE FROM wp_aimatching_applicants WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$data['id']]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Applicant deleted successfully']);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Applicant not found']);
    }
    
} catch (PDOException $e) {
    error_log("Delete applicant error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Delete failed']);
}
?>
