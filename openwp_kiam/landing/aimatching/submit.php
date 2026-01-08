<?php
/**
 * AI코딩 매칭세미나 신청 처리 API
 */

require_once 'config.php';

// CORS 허용
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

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

// JSON 입력 받기
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// 유효성 검사
$errors = [];

// 필수 필드 검증
$required_fields = ['name', 'company', 'position', 'phone', 'email', 'seminar_date', 'participation_method'];
foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        $errors[] = ucfirst($field) . ' is required';
    }
}

// 이메일 형식 검증
if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format';
}

// 전화번호 형식 검증 (010-0000-0000)
if (!empty($data['phone']) && !preg_match('/^01[0-9]-[0-9]{4}-[0-9]{4}$/', $data['phone'])) {
    $errors[] = 'Invalid phone format (use: 010-0000-0000)';
}

// 에러가 있으면 반환
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Validation failed', 'errors' => $errors]);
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
    // 중복 신청 확인 (동일 이메일)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE email = ?");
    $stmt->execute([$data['email']]);
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => '이미 신청하신 이메일입니다.']);
        exit;
    }
    
    // 관심 분야 JSON 변환
    $interests = isset($data['interests']) ? json_encode($data['interests'], JSON_UNESCAPED_UNICODE) : null;
    
    // 신청 정보 삽입
    $sql = "INSERT INTO wp_aimatching_applicants 
            (name, company, position, phone, email, seminar_date, participation_method, interests, expectations, ip_address, user_agent, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $data['name'],
        $data['company'],
        $data['position'],
        $data['phone'],
        $data['email'],
        $data['seminar_date'],
        $data['participation_method'],
        $interests,
        $data['expectations'] ?? '',
        $_SERVER['REMOTE_ADDR'] ?? '',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    ]);
    
    $applicant_id = $pdo->lastInsertId();
    
    // 이메일 발송 (카페24 SMTP 사용)
    $email_sent = false;
    try {
        require_once 'send_email_smtp.php';
        $email_data = [
            'name' => $data['name'],
            'company' => $data['company'],
            'position' => $data['position'],
            'email' => $data['email'],
            'seminar_date' => $data['seminar_date'],
            'participation_method' => $data['participation_method']
        ];
        $email_sent = send_email_via_cafe24_smtp($email_data);
    } catch (Exception $e) {
        error_log("Email sending error: " . $e->getMessage());
    }
    
    // 성공 응답
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => '신청이 완료되었습니다!',
        'applicant_id' => $applicant_id,
        'email_sent' => $email_sent
    ]);
    
} catch (PDOException $e) {
    error_log("Submission error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Submission failed']);
}
?>
