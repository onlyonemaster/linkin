<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/Services/PhoneVerificationService.php';

use App\Services\PhoneVerificationService;

$service = new PhoneVerificationService();

echo "=== MySMS Auth 수정 테스트 ===\n\n";

// 테스트 번호
$testPhone = '010-6722-6400';

echo "1. 인증번호 발송 테스트\n";
echo "   휴대폰: {$testPhone}\n";

$result = $service->sendVerificationCode($testPhone, 'register');

echo "   결과: " . ($result['success'] ? '✅ 성공' : '❌ 실패') . "\n";
echo "   메시지: {$result['message']}\n";

if ($result['success']) {
    echo "   request_id: {$result['request_id']}\n";
    echo "   만료 시간: {$result['expires_at']}\n\n";
    
    // 사용자에게 인증번호 입력 받기
    echo "2. 인증번호 확인 테스트\n";
    echo "   받은 인증번호를 입력하세요 (6자리): ";
    $code = trim(fgets(STDIN));
    
    if (strlen($code) === 6) {
        $verifyResult = $service->verifyCode($testPhone, $code);
        
        echo "   결과: " . ($verifyResult['success'] ? '✅ 성공' : '❌ 실패') . "\n";
        echo "   메시지: {$verifyResult['message']}\n";
        
        if ($verifyResult['success']) {
            echo "\n✅ 모든 테스트 성공!\n";
        }
    } else {
        echo "   ❌ 6자리 숫자를 입력해야 합니다\n";
    }
} else {
    echo "\n❌ 인증번호 발송 실패\n";
}
