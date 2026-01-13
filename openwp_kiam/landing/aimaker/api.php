<?php
require_once __DIR__ . '/config.php';

// 요청 메서드 확인
$method = $_SERVER['REQUEST_METHOD'];

// 쿼리 문자열에서 action 파라미터 추출
// GET 요청: ?action=list&page=1
// POST 요청: body에서 JSON 읽음
// DELETE 요청: ?action=delete&id=xxxx

if ($method === 'POST') {
    handleCreateApplicant();
} elseif ($method === 'GET') {
    handleGetApplicants();
} elseif ($method === 'DELETE') {
    handleDeleteApplicant();
} else {
    http_response_code(405);
    echo json_encode(['error' => '지원하지 않는 메서드입니다']);
}

/**
 * ISO 형식 날짜를 MySQL datetime 형식으로 변환
 */
function convertToMySQLDateTime($iso_string) {
    try {
        $date = new DateTime($iso_string);
        return $date->format('Y-m-d H:i:s');
    } catch (Exception $e) {
        return date('Y-m-d H:i:s');
    }
}

/**
 * 신청 데이터 저장 (POST)
 */
function handleCreateApplicant() {
    global $pdo;
    
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // 필수 필드 검증
        $required_fields = ['name', 'phone', 'email', 'participation_method', 'status'];
        foreach ($required_fields as $field) {
            if (empty($data[$field])) {
                http_response_code(400);
                echo json_encode(['error' => "필수 필드 누락: {$field}"]);
                return;
            }
        }
        
        // ID 생성 (UUID 형식)
        $id = generateUUID();
        
        // timestamp 형식 변환
        $timestamp = isset($data['timestamp']) ? convertToMySQLDateTime($data['timestamp']) : date('Y-m-d H:i:s');
        
        // 데이터 삽입
        $sql = "INSERT INTO applicants (id, name, phone, email, participation_method, region, interest, timestamp, status) 
                VALUES (:id, :name, :phone, :email, :participation_method, :region, :interest, :timestamp, :status)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':phone' => $data['phone'],
            ':email' => $data['email'],
            ':participation_method' => $data['participation_method'],
            ':region' => $data['region'] ?? '-',
            ':interest' => $data['interest'] ?? '',
            ':timestamp' => $timestamp,
            ':status' => $data['status']
        ]);
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => '신청이 성공적으로 저장되었습니다',
            'data' => [
                'id' => $id,
                'name' => $data['name'],
                'email' => $data['email'],
                'created_at' => date('Y-m-d H:i:s')
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => '신청 저장 중 오류 발생: ' . $e->getMessage()]);
    }
}

/**
 * 신청자 목록 조회 (GET)
 */
function handleGetApplicants() {
    global $pdo;
    
    try {
        // GET 파라미터 추출
        $page = intval($_GET['page'] ?? 1);
        $limit = intval($_GET['limit'] ?? 100);
        $sort = $_GET['sort'] ?? '-created_at';
        
        // 정렬 기준 파싱
        $sort_field = ltrim($sort, '-');
        $sort_order = str_starts_with($sort, '-') ? 'DESC' : 'ASC';
        
        // 안전한 필드명만 허용
        $allowed_fields = ['id', 'name', 'email', 'phone', 'created_at', 'participation_method', 'status', 'timestamp'];
        if (!in_array($sort_field, $allowed_fields)) {
            $sort_field = 'created_at';
        }
        
        $offset = ($page - 1) * $limit;
        
        // 총 개수 조회
        $count_sql = "SELECT COUNT(*) as total FROM applicants";
        $count_result = $pdo->query($count_sql)->fetch();
        $total = $count_result['total'];
        
        // 데이터 조회
        $sql = "SELECT * FROM applicants ORDER BY {$sort_field} {$sort_order} LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        $data = $stmt->fetchAll();
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $data,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => ceil($total / $limit)
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => '조회 중 오류 발생: ' . $e->getMessage()]);
    }
}

/**
 * 신청자 삭제 (DELETE)
 */
function handleDeleteApplicant() {
    global $pdo;
    
    try {
        // GET 파라미터에서 ID 추출 또는 BODY에서 추출
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;
        }
        
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID가 필요합니다']);
            return;
        }
        
        $sql = "DELETE FROM applicants WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => '신청자를 찾을 수 없습니다']);
            return;
        }
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => '신청자가 삭제되었습니다'
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => '삭제 중 오류 발생: ' . $e->getMessage()]);
    }
}

/**
 * UUID v4 생성
 */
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
?>
