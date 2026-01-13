<?php
header('Content-Type: application/json; charset=utf-8');

// POST 요청 확인
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '허용되지 않는 요청입니다.']);
    exit;
}

// 파라미터 확인
$imageId = $_POST['imageId'] ?? null;
$imageBase64 = $_POST['imageData'] ?? null;

if (!$imageId || !$imageBase64) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '필수 파라미터가 부족합니다.']);
    exit;
}

try {
    // Base64 데이터에서 MIME 타입과 데이터 분리
    if (preg_match('/^data:([a-zA-Z0-9\-\/]+);base64,(.+)$/', $imageBase64, $matches)) {
        $mimeType = $matches[1];
        $base64Data = $matches[2];
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => '잘못된 Base64 형식입니다.']);
        exit;
    }

    // MIME 타입에서 파일 확장자 결정
    $mimeToExt = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];

    $ext = $mimeToExt[$mimeType] ?? 'jpg';

    // 업로드 디렉토리 확인 및 생성
    $uploadDir = __DIR__ . '/../img/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // 파일명 생성
    $fileName = $imageId . '_' . uniqid() . '.' . $ext;
    $filePath = $uploadDir . $fileName;
    $fileUrl = '/landing/ailanding_251213/img/' . $fileName;

    // Base64 디코드 및 파일 저장
    $imageData = base64_decode($base64Data, true);
    if ($imageData === false) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Base64 디코드 실패']);
        exit;
    }

    if (!file_put_contents($filePath, $imageData)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => '파일 저장 실패']);
        exit;
    }

    // 파일 권한 설정
    chmod($filePath, 0644);

    // 성공 응답
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => '이미지가 저장되었습니다.',
        'data' => [
            'fileName' => $fileName,
            'fileUrl' => $fileUrl,
            'imageId' => $imageId
        ]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '오류가 발생했습니다: ' . $e->getMessage()
    ]);
}
?>
