#!/usr/bin/env php
<?php
/**
 * MySMS 문자 인증 전체 테스트
 */

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/bootstrap.php';
require_once BASE_PATH . '/app/Services/PhoneVerificationService.php';

use App\Services\PhoneVerificationService;

echo "===== MySMS 문자 인증 전체 테스트 =====\n\n";

$service = new PhoneVerificationService();
$testPhone = '010-6733-0456';

echo "1. 설정 확인\n";
echo "   - API URL: " . getenv('MYSMS_API_URL') . "\n";
echo "   - API Key: " . substr(getenv('MYSMS_API_KEY'), 0, 20) . "...\n";
echo "   - Timeout: " . getenv('MYSMS_TIMEOUT') . "초\n\n";

echo "2. 인증번호 발송 테스트 (전화번호: {$testPhone})\n";
try {
    $result = $service->sendVerificationCode($testPhone, 'register');
    
    if ($result['success']) {
        echo "   ✅ 발송 성공!\n";
        echo "   - Request ID: {$result['request_id']}\n";
        echo "   - 만료 시간: " . date('Y-m-d H:i:s', strtotime($result['expires_at'])) . "\n";
        
        // 실제 인증번호 확인 (테스트용 - 실제로는 사용자가 입력)
        echo "\n3. 인증번호 확인 테스트\n";
        echo "   SMS로 받은 인증번호를 입력하세요: ";
        $code = trim(fgets(STDIN));
        
        $verifyResult = $service->verifyCode($result['request_id'], $testPhone, $code);
        
        if ($verifyResult['success']) {
            echo "   ✅ 인증 성공!\n";
        } else {
            echo "   ❌ 인증 실패: {$verifyResult['message']}\n";
        }
        
    } else {
        echo "   ❌ 발송 실패: {$result['message']}\n";
        
        if (isset($result['error'])) {
            echo "   에러 코드: {$result['error']['code']}\n";
            echo "   에러 메시지: {$result['error']['message']}\n";
        }
    }
    
} catch (Exception $e) {
    echo "   ❌ 예외 발생: " . $e->getMessage() . "\n";
}

echo "\n===== 테스트 완료 =====\n";
