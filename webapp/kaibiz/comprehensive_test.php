<?php
/**
 * K-AIBA 자동 수집 시스템 종합 테스트
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/bootstrap.php';

$db = new PDO("mysql:host=127.0.0.1;dbname=kaibizdb;charset=utf8mb4", "root", "onlyOpen12dbdb");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "========================================\n";
echo "K-AIBA 자동 수집 시스템 종합 테스트\n";
echo "테스트 시작: " . date('Y-m-d H:i:s') . "\n";
echo "========================================\n\n";

// 테스트 카운터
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
echo "1. 데이터베이스 테이블 구조 검증\n";
echo "==========================================\n";

// 1.1 테이블 존재 확인
$requiredTables = [
    'policy_sources' => '정책 수집 소스',
    'policy_raw_data' => '원본 데이터',
    'policy_analysis_results' => 'AI 분석 결과',
    'policy_collection_logs' => '수집 로그',
    'pinmatching_applications' => '핀매칭 신청',
    'pinmatching_results' => '핀매칭 결과',
    'sms_logs' => 'SMS 발송 로그',
    'policy_projects' => '정책사업 (기존)'
];

foreach ($requiredTables as $table => $desc) {
    try {
        $result = $db->query("SELECT COUNT(*) as cnt FROM {$table}")->fetch();
        testResult("테이블 존재: {$table}", true, "{$desc} - {$result['cnt']}건");
    } catch (Exception $e) {
        testResult("테이블 존재: {$table}", false, "테이블 없음");
    }
}

// 1.2 policy_sources 데이터 확인
echo "\n------------------------------------------\n";
echo "1.2 정책 수집 소스 데이터 확인\n";
echo "------------------------------------------\n";
$sources = $db->query("SELECT id, name, type, is_active FROM policy_sources ORDER BY id")->fetchAll();
testResult("정책 소스 개수", count($sources) >= 4, count($sources) . "개 등록");

foreach ($sources as $source) {
    $status = $source['is_active'] ? '활성' : '비활성';
    echo "  [{$source['id']}] {$source['name']} ({$source['type']}) - {$status}\n";
}

// 1.3 테이블 구조 확인
echo "\n------------------------------------------\n";
echo "1.3 핵심 필드 존재 확인\n";
echo "------------------------------------------\n";

// policy_raw_data 필수 필드
$rawDataCols = $db->query("DESCRIBE policy_raw_data")->fetchAll(PDO::FETCH_COLUMN);
$requiredCols = ['url_hash', 'status', 'collected_at'];
foreach ($requiredCols as $col) {
    testResult("policy_raw_data.{$col}", in_array($col, $rawDataCols), "필드 존재");
}

// policy_analysis_results 필수 필드
$analysisCols = $db->query("DESCRIBE policy_analysis_results")->fetchAll(PDO::FETCH_COLUMN);
$requiredCols = ['relevance_score', 'is_relevant', 'extracted_data', 'tokens_used'];
foreach ($requiredCols as $col) {
    testResult("policy_analysis_results.{$col}", in_array($col, $analysisCols), "필드 존재");
}

// pinmatching_applications 필수 필드
$pinmatchingCols = $db->query("DESCRIBE pinmatching_applications")->fetchAll(PDO::FETCH_COLUMN);
$requiredCols = ['user_id', 'company_name', 'needs_info', 'interest_info'];
foreach ($requiredCols as $col) {
    testResult("pinmatching_applications.{$col}", in_array($col, $pinmatchingCols), "필드 존재");
}

echo "\n==========================================\n";
echo "2. 서비스 클래스 로딩 테스트\n";
echo "==========================================\n";

// 2.1 PolicyCollector 클래스 로딩
try {
    require_once 'app/Services/PolicyCollector.php';
    $collector = new \App\Services\PolicyCollector();
    testResult("PolicyCollector 클래스 로딩", true, "성공");
} catch (Exception $e) {
    testResult("PolicyCollector 클래스 로딩", false, $e->getMessage());
}

// 2.2 AIAnalyzer 클래스 로딩
try {
    require_once 'app/Services/AIAnalyzer.php';
    $analyzer = new \App\Services\AIAnalyzer();
    testResult("AIAnalyzer 클래스 로딩", true, "성공");
} catch (Exception $e) {
    testResult("AIAnalyzer 클래스 로딩", false, $e->getMessage());
}

// 2.3 AutoCollectionScheduler 클래스 로딩
try {
    require_once 'app/Services/AutoCollectionScheduler.php';
    $scheduler = new \App\Services\AutoCollectionScheduler();
    testResult("AutoCollectionScheduler 클래스 로딩", true, "성공");
} catch (Exception $e) {
    testResult("AutoCollectionScheduler 클래스 로딩", false, $e->getMessage());
}

echo "\n==========================================\n";
echo "3. 환경 변수 및 설정 확인\n";
echo "==========================================\n";

// 3.1 DeepSeek API 키 확인
$apiKey = $_ENV['DEEPSEEK_API_KEY'] ?? '';
testResult("DeepSeek API 키", !empty($apiKey), strlen($apiKey) > 0 ? "설정됨 (" . substr($apiKey, 0, 10) . "...)" : "미설정");

// 3.2 SMS 설정 확인
$smsProvider = $_ENV['SMS_PROVIDER'] ?? '';
testResult("SMS 제공사 설정", !empty($smsProvider), $smsProvider ?: "미설정");

echo "\n==========================================\n";
echo "4. 테스트 데이터 생성\n";
echo "==========================================\n";

// 4.1 테스트용 원본 데이터 삽입
try {
    $db->exec("DELETE FROM policy_raw_data WHERE title LIKE '%테스트%'");
    
    $testData = [
        [
            'source_id' => 1,
            'url_hash' => hash('sha256', 'test_url_1_' . time()),
            'original_url' => 'https://test.example.com/policy/1',
            'title' => '2026 AI 스타트업 지원사업 테스트',
            'content' => '중소벤처기업부에서 AI 기술 기반 스타트업을 대상으로 최대 5억원까지 지원합니다. 2026년 2월 28일까지 신청 가능합니다.',
            'status' => 'pending',
            'collected_at' => date('Y-m-d H:i:s')
        ],
        [
            'source_id' => 2,
            'url_hash' => hash('sha256', 'test_url_2_' . time()),
            'original_url' => 'https://test.example.com/policy/2',
            'title' => 'R&D 연구개발 지원사업 테스트',
            'content' => 'NIPA에서 정보통신 분야 R&D 과제를 지원합니다. 지원규모는 과제당 최대 3억원이며, 2026년 3월 15일이 마감입니다.',
            'status' => 'pending',
            'collected_at' => date('Y-m-d H:i:s')
        ]
    ];
    
    $inserted = 0;
    foreach ($testData as $data) {
        $stmt = $db->prepare("INSERT INTO policy_raw_data 
            (source_id, url_hash, original_url, title, content, status, collected_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['source_id'],
            $data['url_hash'],
            $data['original_url'],
            $data['title'],
            $data['content'],
            $data['status'],
            $data['collected_at']
        ]);
        $inserted++;
    }
    
    testResult("테스트 데이터 생성", $inserted === 2, "{$inserted}건 삽입");
} catch (Exception $e) {
    testResult("테스트 데이터 생성", false, $e->getMessage());
}

// 4.2 생성된 데이터 확인
$rawCount = $db->query("SELECT COUNT(*) FROM policy_raw_data WHERE status = 'pending'")->fetchColumn();
echo "  → 대기 중인 원본 데이터: {$rawCount}건\n";

// 4.3 테스트용 핀매칭 신청 생성
try {
    $db->exec("DELETE FROM pinmatching_applications WHERE company_name LIKE '%테스트%'");
    
    // 기존 사용자 ID 조회
    $userId = $db->query("SELECT id FROM users ORDER BY id ASC LIMIT 1")->fetchColumn();
    
    if ($userId) {
        $stmt = $db->prepare("INSERT INTO pinmatching_applications 
            (user_id, company_name, business_number, contact_name, contact_phone, contact_email, 
             company_info, needs_info, interest_info, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $userId,
            '테스트 스타트업',
            '123-45-67890',
            '홍길동',
            '010-1234-5678',
            'test@startup.com',
            json_encode(['업종' => 'AI/소프트웨어', '규모' => '소기업']),
            json_encode(['자금지원', 'R&D지원']),
            json_encode(['AI기술', '창업지원']),
            'active'
        ]);
        
        testResult("테스트 핀매칭 신청 생성", true, "1건 생성");
    } else {
        testResult("테스트 핀매칭 신청 생성", false, "사용자 없음");
    }
} catch (Exception $e) {
    testResult("테스트 핀매칭 신청 생성", false, $e->getMessage());
}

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
    echo "\n🎉 모든 테스트를 통과했습니다!\n\n";
    exit(0);
} else {
    echo "\n⚠️ 일부 테스트가 실패했습니다.\n\n";
    exit(1);
}
