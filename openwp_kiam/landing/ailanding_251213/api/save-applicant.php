<?php
/**
 * 신청자 정보 저장 API
 * POST /api/save-applicant.php
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'POST 요청만 허용됩니다']);
    exit;
}

// JSON 데이터 파싱
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'JSON 형식의 요청 본문이 필요합니다']);
    exit;
}

// 필수 필드 검증
$required_fields = ['name', 'phone', 'email', 'participation_method'];
foreach ($required_fields as $field) {
    if (empty($input[$field])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $field . ' 필드가 필요합니다'
        ]);
        exit;
    }
}

try {
    // 데이터베이스 연결
    $db_host = 'localhost';
    $db_user = 'root';
    $db_password = 'onlyOpen12dbdb';
    $db_name = 'aimaker';
    
    $pdo = new PDO(
        'mysql:host=' . $db_host . ';dbname=' . $db_name . ';charset=utf8mb4',
        $db_user,
        $db_password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    // applicants 테이블 존재 확인 및 생성
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS applicants (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            email VARCHAR(100) NOT NULL,
            participation_method VARCHAR(50) NOT NULL,
            region VARCHAR(100),
            interest VARCHAR(100),
            status VARCHAR(50) DEFAULT "대기",
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_status (status),
            INDEX idx_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ');

    // 신청자 정보 저장
    $stmt = $pdo->prepare(
        'INSERT INTO applicants (
            name, 
            phone, 
            email, 
            participation_method, 
            region, 
            interest, 
            status, 
            created_at
        ) VALUES (
            :name,
            :phone,
            :email,
            :participation_method,
            :region,
            :interest,
            :status,
            NOW()
        )'
    );

    $stmt->execute([
        ':name' => $input['name'],
        ':phone' => $input['phone'],
        ':email' => $input['email'],
        ':participation_method' => $input['participation_method'],
        ':region' => $input['region'] ?? '-',
        ':interest' => $input['interest'] ?? '기타',
        ':status' => '대기'
    ]);

    // 저장된 ID 가져오기
    $applicant_id = $pdo->lastInsertId();

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => '신청자 정보가 저장되었습니다',
        'data' => [
            'id' => $applicant_id,
            'name' => $input['name'],
            'email' => $input['email'],
            'status' => '대기',
            'created_at' => date('Y-m-d H:i:s')
        ]
    ]);

} catch (PDOException $e) {
    error_log('데이터베이스 오류: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '신청자 정보 저장 중 오류가 발생했습니다',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('오류: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '예상치 못한 오류가 발생했습니다',
        'error' => $e->getMessage()
    ]);
}
?>
