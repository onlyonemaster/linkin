<?php
/**
 * K-AIBA AI 분석 및 핀매칭 기능 테스트
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
set_time_limit(120);

require_once 'config/bootstrap.php';
require_once 'app/Services/AIAnalyzer.php';

$db = new PDO("mysql:host=127.0.0.1;dbname=kaibizdb;charset=utf8mb4", "root", "onlyOpen12dbdb");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "========================================\n";
echo "AI 분석 및 핀매칭 기능 테스트\n";
echo "테스트 시작: " . date('Y-m-d H:i:s') . "\n";
echo "========================================\n\n";

$totalTests = 0;
$passedTests = 0;
$failedTests = 0;

function testResult($testName, $result, $details = '') {
    global $totalTests, $passedTests, $failedTests;
    $totalTests++;
    if ($result) {
        $passedTests++;
        echo "✅ PASS: {$testName}\n";
        if ($details) echo "   → {$details}\n";
    } else {
        $failedTests++;
        echo "❌ FAIL: {$testName}\n";
        if ($details) echo "   → {$details}\n";
    }
}

echo "==========================================\n";
echo "1. AI 분석 시스템 테스트 (DeepSeek)\n";
echo "==========================================\n";

// DeepSeek API 연결 테스트
try {
    $analyzer = new \App\Services\AIAnalyzer();
    testResult("AIAnalyzer 인스턴스 생성", true, "성공");
    
    // 대기 중인 데이터 조회
    $pendingData = $db->query("SELECT * FROM policy_raw_data WHERE status = 'pending' LIMIT 1")->fetch();
    
    if ($pendingData) {
        echo "\n테스트 대상 데이터:\n";
        echo "  ID: {$pendingData['id']}\n";
        echo "  제목: {$pendingData['title']}\n";
        echo "  내용: " . mb_substr($pendingData['content'], 0, 100) . "...\n";
        
        // 실제 AI 분석 실행 (시간이 걸림, 10-15초)
        echo "\n🤖 AI 분석 시작... (10-15초 소요)\n";
        
        try {
            $result = $analyzer->analyzeRawData($pendingData);
            
            testResult("AI 분석 실행", isset($result['status']), "상태: " . ($result['status'] ?? '알 수 없음'));
            testResult("관련성 점수 반환", isset($result['relevance_score']), "점수: " . ($result['relevance_score'] ?? 0));
            
            // 분석 결과 확인
            $analysisResult = $db->query("SELECT * FROM policy_analysis_results WHERE raw_data_id = {$pendingData['id']}")->fetch();
            
            if ($analysisResult) {
                echo "\n📊 AI 분석 결과:\n";
                echo "  관련성 점수: {$analysisResult['relevance_score']}점\n";
                echo "  관련성 여부: " . ($analysisResult['is_relevant'] ? 'O' : 'X') . "\n";
                echo "  사용 토큰: {$analysisResult['tokens_used']}개\n";
                echo "  비용: $" . number_format($analysisResult['cost_usd'], 6) . "\n";
                echo "  AI 모델: {$analysisResult['ai_model']}\n";
                
                // 추출된 데이터
                $extracted = json_decode($analysisResult['extracted_data'], true);
                if ($extracted) {
                    echo "\n  추출된 정보:\n";
                    foreach ($extracted as $key => $value) {
                        echo "    - {$key}: {$value}\n";
                    }
                }
                
                // 카테고리
                $categories = json_decode($analysisResult['categories'], true);
                if ($categories) {
                    echo "\n  분류 카테고리: " . implode(', ', $categories) . "\n";
                }
                
                // 요약
                if ($analysisResult['summary']) {
                    echo "\n  AI 요약:\n";
                    echo "    " . $analysisResult['summary'] . "\n";
                }
                
                testResult("분석 결과 저장", true, "DB에 저장 완료");
            }
            
        } catch (Exception $e) {
            testResult("AI 분석 실행", false, $e->getMessage());
        }
        
    } else {
        echo "⚠️ 테스트할 대기 데이터가 없습니다.\n";
    }
    
} catch (Exception $e) {
    testResult("AIAnalyzer 인스턴스 생성", false, $e->getMessage());
}

echo "\n==========================================\n";
echo "2. 핀매칭 알고리즘 테스트\n";
echo "==========================================\n";

// 핀매칭 신청 조회
$application = $db->query("SELECT * FROM pinmatching_applications WHERE status = 'active' LIMIT 1")->fetch();

if ($application) {
    echo "\n핀매칭 신청 정보:\n";
    echo "  업체명: {$application['company_name']}\n";
    echo "  담당자: {$application['contact_name']}\n";
    echo "  연락처: {$application['contact_phone']}\n";
    
    $needsInfo = json_decode($application['needs_info'], true);
    $interestInfo = json_decode($application['interest_info'], true);
    
    echo "  필요정보: " . implode(', ', $needsInfo ?? []) . "\n";
    echo "  관심정보: " . implode(', ', $interestInfo ?? []) . "\n";
    
    // 정책사업 조회
    $policies = $db->query("SELECT * FROM policy_projects WHERE status = 'open' LIMIT 3")->fetchAll();
    
    if (!empty($policies)) {
        echo "\n🎯 매칭 테스트 (Top 3 정책):\n";
        
        foreach ($policies as $policy) {
            echo "\n  [{$policy['id']}] {$policy['title']}\n";
            
            // AI 매칭 점수 계산 (시간 소요 5-10초)
            try {
                $score = $analyzer->calculatePinMatchingScore($application, $policy);
                $matchStatus = $score >= 70 ? '✅ 매칭 성공' : '❌ 매칭 실패';
                echo "    → 매칭 점수: {$score}점 {$matchStatus}\n";
                
                testResult("핀매칭 점수 계산", $score >= 0 && $score <= 100, "점수: {$score}");
                
            } catch (Exception $e) {
                echo "    → 오류: " . $e->getMessage() . "\n";
            }
        }
    } else {
        echo "⚠️ 테스트할 정책사업이 없습니다.\n";
    }
    
} else {
    echo "⚠️ 테스트할 핀매칭 신청이 없습니다.\n";
}

echo "\n==========================================\n";
echo "3. SMS 발송 로그 테스트\n";
echo "==========================================\n";

// SMS 로그 생성 테스트
try {
    $userId = $db->query("SELECT id FROM users LIMIT 1")->fetchColumn();
    
    if ($userId) {
        $stmt = $db->prepare("INSERT INTO sms_logs 
            (user_id, phone_number, message, type, reference_id, status, sent_at) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())");
        
        $testMessage = "[K-AIBA] 테스트 메시지입니다. 매칭된 정책사업 3건을 확인하세요.";
        
        $stmt->execute([
            $userId,
            '010-1234-5678',
            $testMessage,
            'pinmatching',
            1,
            'sent'
        ]);
        
        testResult("SMS 로그 생성", true, "테스트 메시지 로그 생성");
        
        // 생성된 로그 조회
        $smsLog = $db->query("SELECT * FROM sms_logs ORDER BY id DESC LIMIT 1")->fetch();
        echo "\n  최근 SMS 로그:\n";
        echo "    전화번호: {$smsLog['phone_number']}\n";
        echo "    메시지: " . mb_substr($smsLog['message'], 0, 50) . "...\n";
        echo "    유형: {$smsLog['type']}\n";
        echo "    상태: {$smsLog['status']}\n";
        echo "    발송시간: {$smsLog['sent_at']}\n";
        
    } else {
        testResult("SMS 로그 생성", false, "사용자 없음");
    }
    
} catch (Exception $e) {
    testResult("SMS 로그 생성", false, $e->getMessage());
}

echo "\n==========================================\n";
echo "4. 데이터 흐름 검증\n";
echo "==========================================\n";

// 전체 데이터 흐름 확인
$stats = [
    'policy_sources' => $db->query("SELECT COUNT(*) FROM policy_sources WHERE is_active = 1")->fetchColumn(),
    'policy_raw_data_pending' => $db->query("SELECT COUNT(*) FROM policy_raw_data WHERE status = 'pending'")->fetchColumn(),
    'policy_raw_data_analyzed' => $db->query("SELECT COUNT(*) FROM policy_raw_data WHERE status = 'analyzed'")->fetchColumn(),
    'policy_analysis_results' => $db->query("SELECT COUNT(*) FROM policy_analysis_results")->fetchColumn(),
    'pinmatching_applications' => $db->query("SELECT COUNT(*) FROM pinmatching_applications WHERE status = 'active'")->fetchColumn(),
    'sms_logs' => $db->query("SELECT COUNT(*) FROM sms_logs")->fetchColumn(),
];

echo "\n📊 시스템 현황:\n";
foreach ($stats as $key => $count) {
    $label = str_replace('_', ' ', ucfirst($key));
    echo "  {$label}: {$count}건\n";
}

testResult("데이터 흐름", 
    $stats['policy_sources'] > 0 && 
    ($stats['policy_raw_data_pending'] > 0 || $stats['policy_raw_data_analyzed'] > 0),
    "정상 작동 중"
);

echo "\n==========================================\n";
echo "📊 테스트 결과 요약\n";
echo "==========================================\n";
echo "전체 테스트: {$totalTests}개\n";
echo "✅ 통과: {$passedTests}개\n";
echo "❌ 실패: {$failedTests}개\n";
$successRate = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 2) : 0;
echo "성공률: {$successRate}%\n";
echo "==========================================\n";

if ($failedTests === 0) {
    echo "\n🎉 AI 분석 및 핀매칭 테스트 완료!\n\n";
    exit(0);
} else {
    echo "\n⚠️ 일부 테스트가 실패했습니다.\n\n";
    exit(1);
}
