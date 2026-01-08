<?php
header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "POST 요청만 허용"]);
    exit;
}

// FormData에서 파일과 imageId 받음
if (!isset($_FILES["file"]) || !isset($_POST["imageId"])) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "파일과 imageId가 필요합니다"]);
    exit;
}

$file = $_FILES["file"];
$imageId = $_POST["imageId"];

// 파일 유효성 검사
if ($file["error"] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "파일 업로드 오류: " . $file["error"]]);
    exit;
}

// 파일 타입 검사
$allowedMimes = ["image/jpeg", "image/png", "image/gif", "image/webp"];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file["tmp_name"]);
finfo_close($finfo);

if (!in_array($mimeType, $allowedMimes)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "허용되지 않는 파일 타입: $mimeType"]);
    exit;
}

// 파일 크기 검사 (10MB 제한)
if ($file["size"] > 10 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "파일 크기가 너무 큽니다 (최대 10MB)"]);
    exit;
}

// MIME 타입에 따른 확장자
$mimeToExt = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/gif" => "gif",
    "image/webp" => "webp"
];
$ext = $mimeToExt[$mimeType] ?? "jpg";

// 업로드 디렉토리
$uploadDir = __DIR__ . "/img/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// 파일 저장
$fileName = $imageId . "_" . time() . "." . $ext;
$filePath = $uploadDir . $fileName;
$fileUrl = "/landing/ailanding_251213/img/" . $fileName;

if (!move_uploaded_file($file["tmp_name"], $filePath)) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "파일 저장 실패"]);
    exit;
}

chmod($filePath, 0644);

// 사용자 페이지(index.html) 업데이트
$userPagePath = __DIR__ . "/index.html";
$userPageUpdated = false;

if (file_exists($userPagePath)) {
    $content = file_get_contents($userPagePath);
    
    // data-image-id 위치 찾기
    $searchStr = 'data-image-id="' . $imageId . '"';
    $divPos = strpos($content, $searchStr);

    if ($divPos !== false) {
        // div 이후의 첫 번째 <img 태그 찾기
        $imgStart = strpos($content, '<img', $divPos);
        
        if ($imgStart !== false) {
            // src=" 시작 위치 찾기
            $srcStart = strpos($content, 'src="', $imgStart);
            
            if ($srcStart !== false && $srcStart < $imgStart + 100) {
                $srcStart += 5; // 'src="' 길이
                
                // src 값 끝 위치 찾기 (다음 " 찾기)
                $srcEnd = strpos($content, '"', $srcStart);
                
                if ($srcEnd !== false) {
                    // 새로운 콘텐츠 생성
                    $newContent = substr($content, 0, $srcStart) . $fileUrl . substr($content, $srcEnd);
                    
                    // 파일 저장
                    if (file_put_contents($userPagePath, $newContent) !== false) {
                        $userPageUpdated = true;
                    }
                }
            }
        }
    }
}

echo json_encode([
    "success" => true,
    "message" => "이미지가 저장되었습니다",
    "data" => [
        "fileName" => $fileName,
        "fileUrl" => $fileUrl,
        "imageId" => $imageId,
        "userPageUpdated" => $userPageUpdated
    ]
]);
?>
