<?php
// MySMS API 테스트
$apiKey = 'mysms_nrttcoy3w9hr8dt1vqun9imu';
$phone = '010-6733-0456';

$ch = curl_init('https://phone.kiam.kr/api/v1/send');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(['phone' => $phone]),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'X-API-Key: ' . $apiKey
    ],
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

$data = json_decode($response, true);
echo "\nParsed:\n";
print_r($data);
