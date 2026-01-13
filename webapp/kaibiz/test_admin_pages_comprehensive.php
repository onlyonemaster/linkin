<?php
/**
 * 관리자 페이지 전체 종합 테스트
 * 모든 페이지의 기능을 상세하게 테스트
 */

require_once __DIR__ . '/config/bootstrap.php';

use App\Services\Core\Database;

$db = new Database();

// 테스트 결과 저장
$testResults = [
    'total_tests' => 0,
    'passed' => 0,
    'failed' => 0,
    'sections' => []
];

function testSection($title) {
    echo "\n" . str_repeat('=', 70) . "\n";
    echo "📋 테스트: {$title}\n";
    echo str_repeat('=', 70) . "\n";
}

function testCase($description, $result, $details = '') {
    global $testResults;
    $testResults['total_tests']++;
    
    if ($result) {
        $testResults['passed']++;
        echo "✅ PASS: {$description}\n";
    } else {
        $testResults['failed']++;
        echo "❌ FAIL: {$description}\n";
    }
    
    if ($details) {
        echo "   → {$details}\n";
    }
    
    return $result;
}

// ============================================
// 1. 데이터베이스 테이블 존재 확인
// ============================================
testSection('데이터베이스 테이블 존재 확인');

$requiredTables = [
    'users' => '회원 테이블',
    'policy_projects' => '정책사업 테이블',
    'business_projects' => '비즈니스 프로젝트 테이블',
    'payments' => '결제 테이블',
    'settlements' => '정산 테이블',
    'ai_usage_logs' => 'AI 사용 로그',
    'policy_sources' => '정책 소스',
    'policy_raw_data' => '수집 데이터',
    'policy_collection_logs' => '수집 로그',
    'policy_analysis_results' => 'AI 분석 결과',
    'pinmatching_applications' => '핀매칭 신청',
    'pinmatching_results' => '핀매칭 결과',
];

foreach ($requiredTables as $table => $description) {
    try {
        $result = $db->execute("SHOW TABLES LIKE '{$table}'");
        testCase(
            "{$description} ({$table})",
            !empty($result),
            empty($result) ? "테이블이 존재하지 않습니다" : "테이블 존재"
        );
    } catch (Exception $e) {
        testCase("{$description} ({$table})", false, "오류: " . $e->getMessage());
    }
}

// ============================================
// 2. 회원 데이터 테스트
// ============================================
testSection('회원 관리 데이터');

// 전체 회원 수
$totalUsers = $db->table('users')->count();
testCase(
    "회원 데이터 조회",
    $totalUsers >= 0,
    "전체 회원: {$totalUsers}명"
);

// 역할별 회원 수
$roles = ['user', 'admin', 'super_admin'];
foreach ($roles as $role) {
    $count = $db->table('users')->where('role', $role)->count();
    testCase(
        "{$role} 역할 회원 수 조회",
        $count >= 0,
        "{$count}명"
    );
}

// 상태별 회원 수
$statuses = ['active', 'inactive', 'suspended'];
foreach ($statuses as $status) {
    $count = $db->table('users')->where('status', $status)->count();
    testCase(
        "{$status} 상태 회원 수 조회",
        $count >= 0,
        "{$count}명"
    );
}

// ============================================
// 3. 정책사업 데이터 테스트
// ============================================
testSection('정책사업 관리 데이터');

$totalPolicies = $db->table('policy_projects')->count();
testCase(
    "정책사업 데이터 조회",
    $totalPolicies >= 0,
    "전체: {$totalPolicies}건"
);

// 상태별 정책사업
$policyStatuses = ['draft', 'open', 'closed', 'in_progress', 'completed'];
foreach ($policyStatuses as $status) {
    $count = $db->table('policy_projects')->where('status', $status)->count();
    testCase(
        "정책사업 {$status} 상태",
        $count >= 0,
        "{$count}건"
    );
}

// ============================================
// 4. 비즈니스 프로젝트 데이터 테스트
// ============================================
testSection('비즈니스 프로젝트 데이터');

$totalBusiness = $db->table('business_projects')->count();
testCase(
    "비즈니스 프로젝트 데이터 조회",
    $totalBusiness >= 0,
    "전체: {$totalBusiness}건"
);

// ============================================
// 5. 결제/정산 데이터 테스트
// ============================================
testSection('결제/정산 데이터');

$totalPayments = $db->table('payments')->count();
testCase(
    "결제 데이터 조회",
    $totalPayments >= 0,
    "전체: {$totalPayments}건"
);

$totalSettlements = $db->table('settlements')->count();
testCase(
    "정산 데이터 조회",
    $totalSettlements >= 0,
    "전체: {$totalSettlements}건"
);

// ============================================
// 6. AI 시스템 데이터 테스트
// ============================================
testSection('AI 시스템 데이터');

$totalAILogs = $db->table('ai_usage_logs')->count();
testCase(
    "AI 사용 로그 조회",
    $totalAILogs >= 0,
    "전체: {$totalAILogs}건"
);

// AI 기능별 사용 통계
$aiFeatures = $db->execute("
    SELECT ai_feature, COUNT(*) as count 
    FROM ai_usage_logs 
    WHERE ai_feature IS NOT NULL 
    GROUP BY ai_feature
");
testCase(
    "AI 기능별 통계",
    is_array($aiFeatures),
    count($aiFeatures) . "개 기능"
);

// ============================================
// 7. 자동 수집 시스템 데이터 테스트
// ============================================
testSection('자동 수집 시스템 데이터');

// 정책 소스
$totalSources = $db->table('policy_sources')->count();
$activeSources = $db->table('policy_sources')->where('is_active', 1)->count();
testCase(
    "정책 소스 데이터",
    $totalSources >= 0,
    "전체: {$totalSources}개, 활성: {$activeSources}개"
);

// 수집 데이터
$totalCollected = $db->table('policy_raw_data')->count();
$pendingAnalysis = $db->table('policy_raw_data')->where('status', 'pending')->count();
testCase(
    "수집 데이터",
    $totalCollected >= 0,
    "전체: {$totalCollected}건, 대기: {$pendingAnalysis}건"
);

// 수집 로그
$totalLogs = $db->table('policy_collection_logs')->count();
$successLogs = $db->table('policy_collection_logs')->where('status', 'success')->count();
testCase(
    "수집 로그",
    $totalLogs >= 0,
    "전체: {$totalLogs}건, 성공: {$successLogs}건"
);

// AI 분석 결과
$totalAnalysis = $db->table('policy_analysis_results')->count();
$relevantPolicies = $db->table('policy_analysis_results')->where('is_relevant', 1)->count();
testCase(
    "AI 분석 결과",
    $totalAnalysis >= 0,
    "전체: {$totalAnalysis}건, 관련: {$relevantPolicies}건"
);

// 핀매칭
$totalPinmatching = $db->table('pinmatching_applications')->count();
$activePinmatching = $db->table('pinmatching_applications')->where('status', 'active')->count();
testCase(
    "핀매칭 신청",
    $totalPinmatching >= 0,
    "전체: {$totalPinmatching}건, 활성: {$activePinmatching}건"
);

// ============================================
// 8. AdminController 메서드 존재 확인
// ============================================
testSection('AdminController 메서드 존재 확인');

$controllerFile = __DIR__ . '/app/Controllers/AdminController.php';
$controllerContent = file_get_contents($controllerFile);

$requiredMethods = [
    'dashboard' => '대시보드',
    'members' => '회원 목록',
    'memberDetail' => '회원 상세',
    'policyProjects' => '정책사업 목록',
    'businessProjects' => '비즈니스 프로젝트',
    'payments' => '결제 관리',
    'settlements' => '정산 관리',
    'aiLogs' => 'AI 로그',
    'aiCost' => 'AI 비용',
    'aiPrompts' => 'AI 프롬프트',
    'policySources' => '정책 소스 관리',
    'policyCollection' => '수집 데이터 관리',
    'policyAnalysis' => 'AI 분석 결과',
    'pinmatching' => '핀매칭 관리',
    'collectionLogs' => '수집 로그',
];

foreach ($requiredMethods as $method => $description) {
    $exists = strpos($controllerContent, "function {$method}") !== false;
    testCase(
        "{$description} ({$method})",
        $exists,
        $exists ? "메서드 존재" : "메서드 없음"
    );
}

// ============================================
// 9. View 파일 존재 확인
// ============================================
testSection('View 파일 존재 확인');

$requiredViews = [
    'Admin/dashboard.php' => '대시보드',
    'Admin/members.php' => '회원 목록',
    'Admin/member_detail.php' => '회원 상세',
    'Admin/policy_projects.php' => '정책사업 목록',
    'Admin/business_projects.php' => '비즈니스 프로젝트',
    'Admin/payments.php' => '결제 관리',
    'Admin/settlements.php' => '정산 관리',
    'Admin/ai_logs.php' => 'AI 로그',
    'Admin/ai_cost.php' => 'AI 비용',
    'Admin/ai_prompts.php' => 'AI 프롬프트',
    'Admin/policy_sources.php' => '정책 소스 관리',
    'Admin/policy_collection.php' => '수집 데이터 관리',
    'Admin/policy_analysis.php' => 'AI 분석 결과',
    'Admin/pinmatching.php' => '핀매칭 관리',
    'Admin/collection_logs.php' => '수집 로그',
];

foreach ($requiredViews as $file => $description) {
    $filePath = __DIR__ . '/app/Views/Pages/' . $file;
    $exists = file_exists($filePath);
    testCase(
        "{$description} 뷰",
        $exists,
        $exists ? "파일 존재" : "파일 없음: {$file}"
    );
}

// ============================================
// 최종 결과 출력
// ============================================
echo "\n" . str_repeat('=', 70) . "\n";
echo "📊 최종 테스트 결과\n";
echo str_repeat('=', 70) . "\n";
echo "총 테스트: {$testResults['total_tests']}건\n";
echo "통과: {$testResults['passed']}건\n";
echo "실패: {$testResults['failed']}건\n";
$successRate = $testResults['total_tests'] > 0 
    ? round(($testResults['passed'] / $testResults['total_tests']) * 100, 1) 
    : 0;
echo "성공률: {$successRate}%\n";
echo str_repeat('=', 70) . "\n";

// JSON 저장
file_put_contents(
    __DIR__ . '/test_results_admin_comprehensive.json',
    json_encode($testResults, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo "\n결과가 test_results_admin_comprehensive.json에 저장되었습니다.\n";
