<?php
// MySMS API 직접 테스트

$apiUrl = 'https://phone.kiam.kr/api/v1';
$apiKey = getenv('MYSMS_API_KEY') ?: 'mysms_ij706405cw6zfm2ozwv09ot4';
$phone = '010-6722-6400';

echo "=== MySMS API 직접 호출 테스트 ===\n\n";

// 1. 인증번호 발송
echo "1. 인증번호 발송\n";
echo "   휴대폰: {$phone}\n";

$ch = curl_init($apiUrl . '/send');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(['phone' => $phone]),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'X-API-Key: ' . $apiKey
    ]
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "   HTTP Code: {$httpCode}\n";
echo "   응답: {$response}\n\n";

$result = json_decode($response, true);

if ($result && $result['success']) {
    echo "   ✅ 발송 성공!\n";
    echo "   request_id: {$result['data']['request_id']}\n";
    echo "   expires_in: {$result['data']['expires_in']}초\n\n";
    
    $requestId = $result['data']['request_id'];
    
    // 실제 인증번호는 MySMS 서버에만 있음
    echo "2. 실제 인증번호 확인 (DB에서)\n";
    
    $dbHost = 'localhost';
    $dbUser = 'root';
    $dbPass = 'onlyOpen12dbdb';
    $dbName = 'mysms_auth_dev';
    
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    
    if ($conn->connect_error) {
        echo "   ❌ DB 연결 실패\n";
    } else {
        $stmt = $conn->prepare("SELECT verification_code FROM sms_logs WHERE request_id = ? LIMIT 1");
        $stmt->bind_param("s", $requestId);
        $stmt->execute();
        $stmt->bind_result($code);
        
        if ($stmt->fetch()) {
            echo "   인증번호: {$code}\n\n";
            
            $stmt->close();
            $conn->close();
            
            // 3. 인증번호 확인 API 호출
            echo "3. 인증번호 확인\n";
            
            $ch2 = curl_init($apiUrl . '/verify');
            curl_setopt_array($ch2, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode([
                    'request_id' => $requestId,
                    'phone' => $phone,
                    'code' => $code
                ]),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'X-API-Key: ' . $apiKey
                ]
            ]);
            
            $verifyResponse = curl_exec($ch2);
            $verifyHttpCode = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
            curl_close($ch2);
            
            echo "   HTTP Code: {$verifyHttpCode}\n";
            echo "   응답: {$verifyResponse}\n\n";
            
            $verifyResult = json_decode($verifyResponse, true);
            
            if ($verifyResult && $verifyResult['success']) {
                echo "   ✅ 인증 성공!\n\n";
                echo "✅ 모든 테스트 성공!\n";
            } else {
                echo "   ❌ 인증 실패\n";
            }
        } else {
            echo "   ❌ DB에서 인증번호를 찾을 수 없습니다\n";
            $stmt->close();
            $conn->close();
        }
    }
} else {
    echo "   ❌ 발송 실패\n";
}
