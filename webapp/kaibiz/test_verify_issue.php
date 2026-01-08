<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/app/Services/PhoneVerificationService.php';

use App\Services\PhoneVerificationService;

$service = new PhoneVerificationService();

echo "=== 인증번호 확인 테스트 ===\n\n";

// 최근 발송한 번호 조회
$phone = '010-8888-9999';
$code = '408579'; // 실제 코드

echo "테스트 정보:\n";
echo "  휴대폰: {$phone}\n";
echo "  코드: {$code}\n\n";

$result = $service->verifyCode($phone, $code);

echo "결과:\n";
echo "  success: " . ($result['success'] ? 'true' : 'false') . "\n";
echo "  message: {$result['message']}\n";

if (isset($result['verified'])) {
    echo "  verified: " . ($result['verified'] ? 'true' : 'false') . "\n";
}

