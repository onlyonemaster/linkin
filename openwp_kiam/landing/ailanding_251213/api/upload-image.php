<?php
/**
 * 이미지 업로드 API (간단한 버전)
 */

header('Content-Type: application/json; charset=utf-8');

try {
    // 파일 확인
    if (!isset($_FILES['image'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'code' => 'FILE_ERROR',
            'message' => '파일이 업로드되지 않았습니다.'
        ]);
        exit;
    }

    $file = $_FILES['image'];

    // 업로드 오류 확인
    if ($file['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'code' => 'FILE_ERROR',
            'message' => '파일 업로드 오류: ' . $file['error']
        ]);
        exit;
    }

    // 파라미터 확인
    $imageId = $_POST['imageId'] ?? null;
    $pageId = $_POST['pageId'] ?? 'ailanding_251213';

    if (!$imageId) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'code' => 'MISSING_IMAGE_ID',
            'message' => 'imageId 파라미터가 필요합니다.'
        ]);
        exit;
    }

    // 파일 타입 확인
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowed_types)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'code' => 'INVALID_FILE_TYPE',
            'message' => '지원하지 않는 파일 타입입니다: ' . $file['type']
        ]);
        exit;
    }

    // 파일명 생성
    $upload_dir = __DIR__ . '/../img/';
    $upload_url = '/landing/ailanding_251213/img/';

    // 디렉토리 확인 및 생성
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // UUID 생성 함수
    $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('img_', true) . '.' . $fileExt;
    $filePath = $upload_dir . $fileName;
    $fileUrl = $upload_url . $fileName;

    // 파일 이동
    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'code' => 'FILE_SAVE_ERROR',
            'message' => '파일을 저장할 수 없습니다.'
        ]);
        exit;
    }

    // 파일 권한 설정
    chmod($filePath, 0644);

    // 성공 응답
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'code' => 'UPLOAD_SUCCESS',
        'message' => '이미지가 성공적으로 저장되었습니다.',
        'data' => [
            'fileName' => $fileName,
            'fileUrl' => $fileUrl,
            'fileSize' => $file['size'],
            'imageId' => $imageId
        ],
        'timestamp' => date('Y-m-d H:i:s')
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'code' => 'UPLOAD_ERROR',
        'message' => '이미지 업로드 중 오류가 발생했습니다: ' . $e->getMessage()
    ]);
}
?>
