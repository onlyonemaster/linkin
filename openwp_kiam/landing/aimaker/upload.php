<?php
require_once __DIR__ . '/config.php';

// 업로드 디렉토리 설정
$upload_dir = __DIR__ . '/img/';
$upload_url = '/landing/aimaker/img/';

// 최대 파일 크기 (10MB)
$max_file_size = 10 * 1024 * 1024;

// 요청 메서드 확인
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    handleImageUpload();
} elseif ($method === 'GET') {
    handleGetImages();
} else {
    http_response_code(405);
    echo json_encode(['error' => '지원하지 않는 메서드입니다']);
}

/**
 * 이미지 업로드 처리
 */
function handleImageUpload() {
    global $pdo, $upload_dir, $upload_url, $max_file_size;
    
    try {
        // 파일 업로드 확인
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(['error' => '파일 업로드 실패']);
            return;
        }
        
        $file = $_FILES['image'];
        $section_id = $_POST['section_id'] ?? 'unknown';
        $alt_text = $_POST['alt_text'] ?? '';
        
        // 파일 크기 확인
        if ($file['size'] > $max_file_size) {
            http_response_code(413);
            echo json_encode(['error' => '파일이 너무 큽니다. 최대 10MB까지 허용됩니다.']);
            return;
        }
        
        // 파일 타입 확인 (이미지만 허용)
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        if (!in_array($file['type'], $allowed_types)) {
            http_response_code(400);
            echo json_encode(['error' => '지원하지 않는 파일 형식입니다']);
            return;
        }
        
        // 고유한 파일명 생성
        $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $new_filename = generateUUID() . '.' . $file_ext;
        $file_path = $upload_dir . $new_filename;
        
        // 파일 이동
        if (!move_uploaded_file($file['tmp_name'], $file_path)) {
            http_response_code(500);
            echo json_encode(['error' => '파일 저장 실패']);
            return;
        }
        
        // 이미지 정보 추출
        $image_info = @getimagesize($file_path);
        $width = $image_info[0] ?? null;
        $image_info = @getimagesize($file_path);
        $width = ($image_info !== false) ? ($image_info[0] ?? null) : null;
        $height = ($image_info !== false) ? ($image_info[1] ?? null) : null;

        // getimagesize()가 실패한 경우, 대체 방법 시도
        if ($width === null || $height === null) {
            $image_info = getImageDimensions($file_path, $file["type"]);
            $width = $image_info["width"] ?? null;
            $height = $image_info["height"] ?? null;
        }
        $image_info = @getimagesize($file_path);
        $width = ($image_info !== false) ? ($image_info[0] ?? null) : null;
        $height = ($image_info !== false) ? ($image_info[1] ?? null) : null;

        // getimagesize()가 실패한 경우, 대체 방법 시도
        if ($width === null || $height === null) {
            $image_info = getImageDimensions($file_path, $file["type"]);
            $width = $image_info["width"] ?? null;
            $height = $image_info["height"] ?? null;
        }
        // 데이터베이스에 메타데이터 저장
        $id = generateUUID();
        $sql = "INSERT INTO landing_images (id, section_id, original_filename, saved_filename, file_path, file_type, file_size, width, height, alt_text) 
                VALUES (:id, :section_id, :original_filename, :saved_filename, :file_path, :file_type, :file_size, :width, :height, :alt_text)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':section_id' => $section_id,
            ':original_filename' => $file['name'],
            ':saved_filename' => $new_filename,
            ':file_path' => '/landing/aimaker/img/' . $new_filename,
            ':file_type' => $file['type'],
            ':file_size' => $file['size'],
            ':width' => $width,
            ':height' => $height,
            ':alt_text' => $alt_text
        ]);
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => '이미지가 성공적으로 업로드되었습니다',
            'data' => [
                'id' => $id,
                'filename' => $new_filename,
                'url' => '/landing/aimaker/img/' . $new_filename,
                'width' => $width,
                'height' => $height
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => '업로드 중 오류 발생: ' . $e->getMessage()]);
    }
}

/**
 * 업로드된 이미지 목록 조회
 */

/**
 * 이미지 치수 추출 (대체 방법)
 */
function getImageDimensions($file_path, $mime_type) {
    $dimensions = ["width" => null, "height" => null];
    try {
        $size = filesize($file_path);
        if ($size === 0) return $dimensions;
        if ($mime_type === "image/jpeg") {
            $handle = fopen($file_path, "rb");
            if ($handle) {
                while (!feof($handle)) {
                    $marker = fread($handle, 2);
                    if ($marker[0] === chr(0xFF)) {
                        $marker2 = fread($handle, 1);
                        if (in_array(ord($marker2), [0xC0, 0xC1, 0xC2, 0xC3, 0xC5, 0xC6, 0xC7, 0xC9, 0xCA, 0xCB, 0xCD, 0xCE, 0xCF])) {
                            fread($handle, 2); fread($handle, 1);
                            $height_data = fread($handle, 2);
                            $width_data = fread($handle, 2);
                            $dimensions["height"] = (ord($height_data[0]) << 8) + ord($height_data[1]);
                            $dimensions["width"] = (ord($width_data[0]) << 8) + ord($width_data[1]);
                            break;
                        }
                        $length_data = fread($handle, 2);
                        $length = (ord($length_data[0]) << 8) + ord($length_data[1]);
                        if ($length >= 2) fread($handle, $length - 2);
                    }
                }
                fclose($handle);
            }
        } elseif ($mime_type === "image/png") {
            $handle = fopen($file_path, "rb");
            if ($handle) {
                fread($handle, 8);
                if (fread($handle, 4) === "IHDR") {
                    $width_data = fread($handle, 4);
                    $height_data = fread($handle, 4);
                    $dimensions["width"] = unpack("N", $width_data)[1];
                    $dimensions["height"] = unpack("N", $height_data)[1];
                }
                fclose($handle);
            }
        } elseif ($mime_type === "image/gif") {
            $handle = fopen($file_path, "rb");
            if ($handle) {
                fread($handle, 6);
                $width_data = fread($handle, 2);
                $height_data = fread($handle, 2);
                $dimensions["width"] = unpack("v", $width_data)[1];
                $dimensions["height"] = unpack("v", $height_data)[1];
                fclose($handle);
            }
        }
    } catch (Exception $e) {}
    return $dimensions;
}

function handleGetImages() {
    global $pdo;
    
    try {
        $section_id = $_GET['section_id'] ?? null;
        $page = intval($_GET['page'] ?? 1);
        $limit = intval($_GET['limit'] ?? 50);
        $offset = ($page - 1) * $limit;
        
        // 총 개수 조회
        $count_sql = "SELECT COUNT(*) as total FROM landing_images";
        if ($section_id) {
            $count_sql .= " WHERE section_id = :section_id";
        }
        
        $count_stmt = $pdo->prepare($count_sql);
        if ($section_id) {
            $count_stmt->execute([':section_id' => $section_id]);
        } else {
            $count_stmt->execute();
        }
        $count_result = $count_stmt->fetch();
        $total = $count_result['total'];
        
        // 데이터 조회
        $sql = "SELECT * FROM landing_images";
        if ($section_id) {
            $sql .= " WHERE section_id = :section_id";
        }
        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $pdo->prepare($sql);
        if ($section_id) {
            $stmt->bindValue(':section_id', $section_id);
        }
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
                'total' => intval($total),
                'pages' => ceil($total / $limit)
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => '조회 중 오류 발생: ' . $e->getMessage()]);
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
