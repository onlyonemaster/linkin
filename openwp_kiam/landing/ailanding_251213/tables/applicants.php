<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// OPTIONS 요청 처리
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 데이터베이스 연결
$host = 'localhost';
$dbname = 'wp_aicodinglanding';
$username = 'root';
$password = 'onlyOpen12dbdb';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '데이터베이스 연결 실패: ' . $e->getMessage()]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// GET: 신청자 목록 조회
if ($method === 'GET') {
    try {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
        $offset = ($page - 1) * $limit;
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        // 전체 개수 조회
        $countSql = "SELECT COUNT(*) as total FROM applicants";
        if ($search) {
            $countSql .= " WHERE name LIKE :search OR email LIKE :search OR phone LIKE :search";
        }
        $countStmt = $pdo->prepare($countSql);
        if ($search) {
            $countStmt->bindValue(':search', "%$search%");
        }
        $countStmt->execute();
        $total = $countStmt->fetch()['total'];

        // 데이터 조회
        $sql = "SELECT * FROM applicants";
        if ($search) {
            $sql .= " WHERE name LIKE :search OR email LIKE :search OR phone LIKE :search";
        }
        $sql .= " ORDER BY timestamp DESC LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        if ($search) {
            $stmt->bindValue(':search', "%$search%");
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $applicants = $stmt->fetchAll();

        // 오늘 신청자 수
        $todaySql = "SELECT COUNT(*) as today_count FROM applicants WHERE DATE(timestamp) = CURDATE()";
        $todayStmt = $pdo->query($todaySql);
        $todayCount = $todayStmt->fetch()['today_count'];

        echo json_encode([
            'success' => true,
            'data' => $applicants,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'totalPages' => ceil($total / $limit)
            ],
            'stats' => [
                'total' => $total,
                'today' => $todayCount
            ]
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => '조회 실패: ' . $e->getMessage()]);
    }
}

// POST: 신청자 데이터 저장
elseif ($method === 'POST') {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['name']) || !isset($input['phone']) || !isset($input['email'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => '필수 항목을 입력해주세요.']);
            exit;
        }

        $sql = "INSERT INTO applicants (name, phone, email, participation_method, region, interest, status, timestamp) 
                VALUES (:name, :phone, :email, :participation_method, :region, :interest, :status, :timestamp)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $input['name'],
            ':phone' => $input['phone'],
            ':email' => $input['email'],
            ':participation_method' => $input['participation_method'] ?? '',
            ':region' => $input['region'] ?? '-',
            ':interest' => $input['interest'] ?? '',
            ':status' => $input['status'] ?? '대기',
            ':timestamp' => $input['timestamp'] ?? date('Y-m-d H:i:s')
        ]);

        $lastId = $pdo->lastInsertId();

        echo json_encode([
            'success' => true,
            'message' => '신청이 완료되었습니다.',
            'data' => [
                'id' => $lastId
            ]
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => '저장 실패: ' . $e->getMessage()]);
    }
}

// DELETE: 신청자 삭제
elseif ($method === 'DELETE') {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID가 필요합니다.']);
            exit;
        }

        $sql = "DELETE FROM applicants WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $input['id']]);

        echo json_encode([
            'success' => true,
            'message' => '삭제되었습니다.'
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => '삭제 실패: ' . $e->getMessage()]);
    }
}

else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '지원하지 않는 메소드입니다.']);
}
?>
