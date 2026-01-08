<?php
/**
 * 🚀 phone.kiam.kr FCM 토큰 완전 자동 동기화
 * 
 * IAM 서버 kiam DB → phone.kiam.kr mysms_auth_dev DB
 * 
 * 실행: php sync_fcm_complete.php
 */

// 색상 출력 함수
function colorLog($message, $color = 'green') {
    $colors = [
        'green' => "\033[0;32m",
        'red' => "\033[0;31m",
        'yellow' => "\033[1;33m",
        'blue' => "\033[0;34m",
        'nc' => "\033[0m"
    ];
    
    $timestamp = date('[Y-m-d H:i:s]');
    echo $colors[$color] . $timestamp . $colors['nc'] . " $message\n";
}

colorLog("=========================================", 'green');
colorLog("  FCM 토큰 완전 자동 동기화", 'green');
colorLog("=========================================", 'green');

// IAM 서버 설정
$iam_config = [
    'host' => '222.239.248.226',
    'port' => 10022,
    'user' => 'root',
    'pass' => 'onlykiam12#$',
    'db' => 'kiam'
];

// phone.kiam.kr DB 설정
$phone_config = [
    'host' => 'localhost',
    'user' => 'mysms_auth',
    'pass' => 'onlyOpen12dbdb',
    'db' => 'mysms_auth_dev'
];

try {
    // Step 1: phone.kiam.kr DB 연결
    colorLog("Step 1: phone.kiam.kr DB 연결...", 'blue');
    $phone_db = new mysqli(
        $phone_config['host'],
        $phone_config['user'],
        $phone_config['pass'],
        $phone_config['db']
    );
    
    if ($phone_db->connect_error) {
        throw new Exception("Phone DB 연결 실패: " . $phone_db->connect_error);
    }
    
    $phone_db->set_charset("utf8mb4");
    colorLog("✅ phone.kiam.kr DB 연결 성공!", 'green');
    
    // Step 2: 등록된 전화번호 목록 가져오기
    colorLog("Step 2: 등록된 전화번호 목록 조회...", 'blue');
    $result = $phone_db->query("SELECT phone FROM phone_numbers WHERE status = 'active'");
    
    $phones = [];
    while ($row = $result->fetch_assoc()) {
        $phones[] = $row['phone'];
    }
    
    if (empty($phones)) {
        // 기본 전화번호 목록
        $phones = ['01055646400', '01025282697', '01067330456', '01032304818', '01067226400'];
        colorLog("등록된 전화번호가 없어 기본 목록을 사용합니다.", 'yellow');
    }
    
    colorLog("조회 대상: " . count($phones) . "개 전화번호", 'blue');
    
    // Step 3: IAM 서버에서 FCM 토큰 조회
    colorLog("Step 3: IAM 서버에서 FCM 토큰 조회...", 'blue');
    
    $phone_list = "'" . implode("','", $phones) . "'";
    
    $ssh_command = sprintf(
        "sshpass -p '%s' ssh -o StrictHostKeyChecking=no -p %d %s@%s \"mysql -u root -p'onlyKiamdb12!@' %s -e \\\"SELECT sendnum, mem_id, pkey, app_ver, act_time FROM Gn_MMS_Number WHERE sendnum IN (%s) AND pkey IS NOT NULL AND pkey != '' ORDER BY act_time DESC\\\" 2>&1 | grep -v '^mysql:'\" 2>&1",
        $iam_config['pass'],
        $iam_config['port'],
        $iam_config['user'],
        $iam_config['host'],
        $iam_config['db'],
        $phone_list
    );
    
    exec($ssh_command, $output, $return_code);
    
    if ($return_code !== 0) {
        throw new Exception("IAM 서버 조회 실패!");
    }
    
    // TSV 데이터 파싱
    $fcm_tokens = [];
    $header_skipped = false;
    
    foreach ($output as $line) {
        if (empty(trim($line))) continue;
        
        // 헤더 라인 건너뛰기
        if (!$header_skipped && strpos($line, 'sendnum') !== false) {
            $header_skipped = true;
            continue;
        }
        
        $parts = explode("\t", $line);
        if (count($parts) >= 5) {
            $fcm_tokens[] = [
                'phone' => trim($parts[0]),
                'mem_id' => trim($parts[1]),
                'fcm_token' => trim($parts[2]),
                'app_ver' => trim($parts[3]),
                'last_activity' => trim($parts[4])
            ];
        }
    }
    
    colorLog("✅ FCM 토큰 " . count($fcm_tokens) . "개 조회 완료!", 'green');
    
    // Step 4: phone.kiam.kr DB 업데이트
    colorLog("Step 4: phone.kiam.kr DB 업데이트...", 'blue');
    
    $updated_count = 0;
    $failed_count = 0;
    $phone_groups = [];
    
    foreach ($fcm_tokens as $token_data) {
        $phone = $token_data['phone'];
        $mem_id = $phone_db->real_escape_string($token_data['mem_id']);
        $fcm_token = $phone_db->real_escape_string($token_data['fcm_token']);
        $app_ver = $phone_db->real_escape_string($token_data['app_ver']);
        
        // 최신 토큰만 사용 (전화번호당 첫 번째)
        if (isset($phone_groups[$phone])) {
            continue;
        }
        $phone_groups[$phone] = true;
        
        colorLog("  업데이트: $phone ($mem_id)", 'blue');
        
        // UPDATE
        $update_sql = "
UPDATE phone_numbers 
SET 
    fcm_token = '$fcm_token',
    fcm_token_updated_at = NOW(),
    fcm_verified = 1,
    fcm_last_sync_at = NOW(),
    kiam_member_id = '$mem_id',
    kiam_app_version = '$app_ver'
WHERE phone = '$phone'
        ";
        
        if ($phone_db->query($update_sql) && $phone_db->affected_rows > 0) {
            colorLog("    ✅ 성공 (FCM: " . substr($fcm_token, 0, 30) . "...)", 'green');
            $updated_count++;
            
            // 로그 저장
            $log_sql = "
INSERT INTO fcm_sync_log (
    phone_number_id,
    phone,
    sync_type,
    kiam_member_id,
    fcm_token,
    app_version,
    sync_status,
    created_at
) VALUES (
    (SELECT id FROM phone_numbers WHERE phone = '$phone' LIMIT 1),
    '$phone',
    'auto',
    '$mem_id',
    '$fcm_token',
    '$app_ver',
    'success',
    NOW()
)
            ";
            $phone_db->query($log_sql);
        } else {
            colorLog("    ⚠️  실패 (전화번호 미등록)", 'yellow');
            $failed_count++;
        }
    }
    
    // Step 5: 결과 요약
    colorLog("=========================================", 'green');
    colorLog("  FCM 토큰 동기화 완료", 'green');
    colorLog("=========================================", 'green');
    echo "\n";
    colorLog("📊 동기화 결과:", 'green');
    colorLog("  - 조회된 토큰: " . count($fcm_tokens) . "개", 'blue');
    colorLog("  - 업데이트 성공: $updated_count 개", 'green');
    colorLog("  - 업데이트 실패: $failed_count 개", 'yellow');
    echo "\n";
    
    // Step 6: 업데이트된 목록 출력
    colorLog("📋 업데이트된 전화번호 목록:", 'blue');
    
    $result = $phone_db->query("
SELECT 
    phone,
    LEFT(fcm_token, 40) AS fcm_token_preview,
    fcm_verified,
    kiam_member_id,
    kiam_app_version,
    fcm_last_sync_at
FROM phone_numbers
WHERE fcm_token IS NOT NULL
ORDER BY fcm_last_sync_at DESC
LIMIT 10
    ");
    
    echo "\n";
    printf("%-15s %-45s %-10s %-15s %-15s %s\n", 
        "전화번호", "FCM토큰(앞40자)", "인증", "회원ID", "앱버전", "최종동기화");
    echo str_repeat("-", 140) . "\n";
    
    while ($row = $result->fetch_assoc()) {
        printf("%-15s %-45s %-10s %-15s %-15s %s\n",
            $row['phone'],
            $row['fcm_token_preview'],
            $row['fcm_verified'] ? 'Y' : 'N',
            $row['kiam_member_id'],
            $row['kiam_app_version'],
            $row['fcm_last_sync_at']
        );
    }
    
    echo "\n";
    colorLog("🎉 모든 작업이 완료되었습니다!", 'green');
    
    $phone_db->close();
    exit(0);
    
} catch (Exception $e) {
    colorLog("❌ 오류 발생: " . $e->getMessage(), 'red');
    exit(1);
}
?>
