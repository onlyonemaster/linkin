<?php
/**
 * 남은 좌석 조회 API (공개)
 * 비밀번호 없이 남은 좌석 수만 반환
 */

require_once 'config.php';

// CORS 헤더는 config.php에서 설정됨
header('Content-Type: application/json; charset=utf-8');

// 데이터베이스 연결
$pdo = getDBConnection();
if (!$pdo) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
    // 총 신청자 수 조회 (취소 제외)
    $stmt = $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE status != 'cancelled'");
    $totalApplicants = $stmt->fetchColumn();
    
    // 남은 좌석 계산
    $remainingSeats = SEMINAR_MAX_SEATS - $totalApplicants;
    $remainingSeats = max(0, $remainingSeats); // 음수 방지
    
    // 성공 응답
    echo json_encode([
        'success' => true,
        'remainingSeats' => $remainingSeats,
        'totalApplicants' => $totalApplicants,
        'maxSeats' => SEMINAR_MAX_SEATS
    ]);
    
} catch (PDOException $e) {
    error_log("Get remaining seats error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Query failed']);
}
?>
