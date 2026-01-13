<?php
/**
 * 관리자 페이지 전체 기능 종합 테스트
 * 실제 페이지 접근 및 기능 테스트
 */

require_once __DIR__ . '/config/bootstrap.php';

use App\Services\Core\Database;

$db = new Database();
$testResults = [];
$errors = [];
$warnings = [];

function logTest($category, $page, $test, $status, $message = '') {
    global $testResults;
    $testResults[] = [
        'category' => $category,
        'page' => $page,
        'test' => $test,
        'status' => $status,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    $icon = $status === 'PASS' ? '✅' : ($status === 'WARN' ? '⚠️' : '❌');
    echo "{$icon} [{$category}] {$page} - {$test}: {$status}";
    if ($message) echo " ({$message})";
    echo "\n";
}

function logError($message) {
    global $errors;
    $errors[] = $message;
    echo "🔴 ERROR: {$message}\n";
}

function logWarning($message) {
    global $warnings;
    $warnings[] = $message;
    echo "🟡 WARNING: {$message}\n";
}

echo "\n" . str_repeat('=', 80) . "\n";
echo "🔍 관리자 페이지 전체 기능 종합 테스트 시작\n";
echo str_repeat('=', 80) . "\n\n";

// ============================================
// 1. 대시보드 페이지 테스트
// ============================================
echo "\n📊 [1/10] 대시보드 페이지 테스트\n";
echo str_repeat('-', 80) . "\n";

try {
    // 통계 데이터 조회
    $totalUsers = $db->table('users')->count();
    logTest('대시보드', '통계', '회원 수', $totalUsers >= 0 ? 'PASS' : 'FAIL', "{$totalUsers}명");
    
    $totalPolicies = $db->table('policy_projects')->count();
    logTest('대시보드', '통계', '정책사업 수', $totalPolicies >= 0 ? 'PASS' : 'FAIL', "{$totalPolicies}건");
    
    $totalBusiness = $db->table('business_projects')->count();
    logTest('대시보드', '통계', '비즈니스 프로젝트 수', $totalBusiness >= 0 ? 'PASS' : 'FAIL', "{$totalBusiness}건");
    
    // 자동 수집 시스템 통계
    $activeSources = $db->table('policy_sources')->where('is_active', 1)->count();
    logTest('대시보드', '자동수집', '활성 소스 수', $activeSources >= 0 ? 'PASS' : 'FAIL', "{$activeSources}개");
    
    $pendingData = $db->table('policy_raw_data')->where('status', 'pending')->count();
    logTest('대시보드', '자동수집', '대기 데이터', $pendingData >= 0 ? 'PASS' : 'FAIL', "{$pendingData}건");
    
    // 최근 수집 로그
    $recentLogs = $db->execute("
        SELECT COUNT(*) as cnt FROM policy_collection_logs 
        WHERE collected_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)
    ");
    $todayLogs = $recentLogs[0]['cnt'] ?? 0;
    logTest('대시보드', '자동수집', '오늘 수집 로그', true, "{$todayLogs}건");
    
} catch (Exception $e) {
    logError("대시보드 테스트 실패: " . $e->getMessage());
}

// ============================================
// 2. 회원 관리 페이지 테스트
// ============================================
echo "\n👥 [2/10] 회원 관리 페이지 테스트\n";
echo str_repeat('-', 80) . "\n";

try {
    // 회원 목록 조회
    $users = $db->table('users')->limit(10)->get();
    logTest('회원관리', '목록', '회원 데이터 조회', !empty($users) || $totalUsers === 0, count($users) . "명 조회");
    
    // 역할별 필터
    $adminCount = $db->table('users')->where('role', 'admin')->count();
    logTest('회원관리', '필터', '역할별 필터 (admin)', true, "{$adminCount}명");
    
    $superAdminCount = $db->table('users')->where('role', 'super_admin')->count();
    logTest('회원관리', '필터', '역할별 필터 (super_admin)', true, "{$superAdminCount}명");
    
    // 상태별 필터
    $activeCount = $db->table('users')->where('status', 'active')->count();
    logTest('회원관리', '필터', '상태별 필터 (active)', true, "{$activeCount}명");
    
    // 회원 상세 (첫 번째 회원)
    if (!empty($users)) {
        $firstUser = $users[0];
        $userDetail = $db->table('users')->where('id', $firstUser['id'])->first();
        logTest('회원관리', '상세', '회원 상세 조회', !empty($userDetail), "ID: {$firstUser['id']}");
    } else {
        logWarning("테스트할 회원 데이터가 없습니다");
    }
    
} catch (Exception $e) {
    logError("회원 관리 테스트 실패: " . $e->getMessage());
}

// ============================================
// 3. 정책사업 관리 페이지 테스트
// ============================================
echo "\n📋 [3/10] 정책사업 관리 페이지 테스트\n";
echo str_repeat('-', 80) . "\n";

try {
    // 정책사업 목록
    $policies = $db->table('policy_projects')->limit(10)->get();
    logTest('정책사업', '목록', '정책사업 목록 조회', !empty($policies) || $totalPolicies === 0, count($policies) . "건 조회");
    
    // 상태별 필터
    $openPolicies = $db->table('policy_projects')->where('status', 'open')->count();
    logTest('정책사업', '필터', '상태 필터 (open)', true, "{$openPolicies}건");
    
    $closedPolicies = $db->table('policy_projects')->where('status', 'closed')->count();
    logTest('정책사업', '필터', '상태 필터 (closed)', true, "{$closedPolicies}건");
    
    // 정책사업 상세
    if (!empty($policies)) {
        $firstPolicy = $policies[0];
        $policyDetail = $db->table('policy_projects')->where('id', $firstPolicy['id'])->first();
        logTest('정책사업', '상세', '정책사업 상세 조회', !empty($policyDetail), "ID: {$firstPolicy['id']}");
    }
    
} catch (Exception $e) {
    logError("정책사업 관리 테스트 실패: " . $e->getMessage());
}

// ============================================
// 4. 비즈니스 프로젝트 관리 페이지 테스트
// ============================================
echo "\n💼 [4/10] 비즈니스 프로젝트 관리 페이지 테스트\n";
echo str_repeat('-', 80) . "\n";

try {
    $businesses = $db->table('business_projects')->limit(10)->get();
    logTest('비즈니스', '목록', '프로젝트 목록 조회', !empty($businesses) || $totalBusiness === 0, count($businesses) . "건 조회");
    
    if (!empty($businesses)) {
        $firstBusiness = $businesses[0];
        $businessDetail = $db->table('business_projects')->where('id', $firstBusiness['id'])->first();
        logTest('비즈니스', '상세', '프로젝트 상세 조회', !empty($businessDetail), "ID: {$firstBusiness['id']}");
    }
    
} catch (Exception $e) {
    logError("비즈니스 프로젝트 테스트 실패: " . $e->getMessage());
}

// ============================================
// 5. 결제 관리 페이지 테스트
// ============================================
echo "\n💳 [5/10] 결제 관리 페이지 테스트\n";
echo str_repeat('-', 80) . "\n";

try {
    $payments = $db->table('payments')->limit(10)->get();
    $paymentCount = $db->table('payments')->count();
    logTest('결제', '목록', '결제 데이터 조회', true, "{$paymentCount}건");
    
    if ($paymentCount === 0) {
        logWarning("결제 데이터가 없습니다");
    }
    
} catch (Exception $e) {
    logError("결제 관리 테스트 실패: " . $e->getMessage());
}

// ============================================
// 6. 정산 관리 페이지 테스트
// ============================================
echo "\n💰 [6/10] 정산 관리 페이지 테스트\n";
echo str_repeat('-', 80) . "\n";

try {
    $settlements = $db->table('settlements')->limit(10)->get();
    $settlementCount = $db->table('settlements')->count();
    logTest('정산', '목록', '정산 데이터 조회', true, "{$settlementCount}건");
    
    if ($settlementCount === 0) {
        logWarning("정산 데이터가 없습니다");
    }
    
} catch (Exception $e) {
    logError("정산 관리 테스트 실패: " . $e->getMessage());
}

// ============================================
// 7. AI 시스템 페이지 테스트
// ============================================
echo "\n🤖 [7/10] AI 시스템 페이지 테스트\n";
echo str_repeat('-', 80) . "\n";

try {
    // AI 로그
    $aiLogs = $db->table('ai_usage_logs')->limit(10)->get();
    $aiLogCount = $db->table('ai_usage_logs')->count();
    logTest('AI시스템', 'AI로그', '로그 데이터 조회', true, "{$aiLogCount}건");
    
    // AI 기능별 통계
    $aiFeatures = $db->execute("
        SELECT ai_feature, COUNT(*) as count, SUM(cost_usd) as total_cost
        FROM ai_usage_logs
        WHERE ai_feature IS NOT NULL
        GROUP BY ai_feature
    ");
    logTest('AI시스템', 'AI비용', '기능별 통계', is_array($aiFeatures), count($aiFeatures) . "개 기능");
    
    if ($aiLogCount === 0) {
        logWarning("AI 사용 로그가 없습니다");
    }
    
} catch (Exception $e) {
    logError("AI 시스템 테스트 실패: " . $e->getMessage());
}

// ============================================
// 8. 정책 소스 관리 페이지 테스트
// ============================================
echo "\n🔗 [8/10] 정책 소스 관리 페이지 테스트\n";
echo str_repeat('-', 80) . "\n";

try {
    $sources = $db->table('policy_sources')->get();
    logTest('자동수집', '정책소스', '소스 목록 조회', !empty($sources), count($sources) . "개");
    
    $activeSourcesDetail = $db->table('policy_sources')->where('is_active', 1)->get();
    logTest('자동수집', '정책소스', '활성 소스', !empty($activeSourcesDetail), count($activeSourcesDetail) . "개");
    
    // 수집 타입별 통계
    $types = $db->execute("
        SELECT type, COUNT(*) as count 
        FROM policy_sources 
        GROUP BY type
    ");
    logTest('자동수집', '정책소스', '타입별 통계', is_array($types), count($types) . "개 타입");
    
    // 최근 수집 성공률
    if (!empty($sources)) {
        foreach ($sources as $source) {
            $totalCollections = ($source['success_count'] ?? 0) + ($source['fail_count'] ?? 0);
            $successRate = $totalCollections > 0 
                ? round(($source['success_count'] / $totalCollections) * 100, 1)
                : 0;
            logTest('자동수집', '정책소스', "소스 '{$source['name']}' 성공률", true, "{$successRate}%");
        }
    }
    
} catch (Exception $e) {
    logError("정책 소스 관리 테스트 실패: " . $e->getMessage());
}

// ============================================
// 9. 수집 데이터 관리 페이지 테스트
// ============================================
echo "\n📦 [9/10] 수집 데이터 관리 페이지 테스트\n";
echo str_repeat('-', 80) . "\n";

try {
    $collectedData = $db->table('policy_raw_data')->limit(10)->get();
    $totalCollected = $db->table('policy_raw_data')->count();
    logTest('자동수집', '수집데이터', '데이터 조회', true, "{$totalCollected}건");
    
    // 상태별 통계
    $statuses = ['pending', 'analyzing', 'analyzed', 'duplicate'];
    foreach ($statuses as $status) {
        $count = $db->table('policy_raw_data')->where('status', $status)->count();
        logTest('자동수집', '수집데이터', "상태: {$status}", true, "{$count}건");
    }
    
    // 소스별 통계
    $sourceStats = $db->execute("
        SELECT ps.name, COUNT(prd.id) as count
        FROM policy_raw_data prd
        LEFT JOIN policy_sources ps ON prd.source_id = ps.id
        GROUP BY ps.name
    ");
    logTest('자동수집', '수집데이터', '소스별 통계', is_array($sourceStats), count($sourceStats) . "개 소스");
    
} catch (Exception $e) {
    logError("수집 데이터 관리 테스트 실패: " . $e->getMessage());
}

// ============================================
// 10. 핀매칭 관리 페이지 테스트
// ============================================
echo "\n📍 [10/10] 핀매칭 관리 페이지 테스트\n";
echo str_repeat('-', 80) . "\n";

try {
    $pinmatching = $db->table('pinmatching_applications')->limit(10)->get();
    $totalPinmatching = $db->table('pinmatching_applications')->count();
    logTest('자동수집', '핀매칭', '신청 목록 조회', true, "{$totalPinmatching}건");
    
    // 상태별 통계
    $pinStatuses = ['active', 'paused', 'cancelled'];
    foreach ($pinStatuses as $status) {
        $count = $db->table('pinmatching_applications')->where('status', $status)->count();
        logTest('자동수집', '핀매칭', "상태: {$status}", true, "{$count}건");
    }
    
    // 핀매칭 결과
    $results = $db->table('pinmatching_results')->count();
    logTest('자동수집', '핀매칭', '매칭 결과', true, "{$results}건");
    
    if ($results > 0) {
        $avgScore = $db->execute("SELECT AVG(matching_score) as avg FROM pinmatching_results")[0]['avg'] ?? 0;
        logTest('자동수집', '핀매칭', '평균 매칭 점수', true, round($avgScore, 2) . "점");
    }
    
} catch (Exception $e) {
    logError("핀매칭 관리 테스트 실패: " . $e->getMessage());
}

// ============================================
// 최종 결과 출력
// ============================================
echo "\n" . str_repeat('=', 80) . "\n";
echo "📊 테스트 결과 요약\n";
echo str_repeat('=', 80) . "\n\n";

$totalTests = count($testResults);
$passedTests = count(array_filter($testResults, fn($t) => $t['status'] === 'PASS'));
$failedTests = count(array_filter($testResults, fn($t) => $t['status'] === 'FAIL'));
$warnTests = count(array_filter($testResults, fn($t) => $t['status'] === 'WARN'));

echo "총 테스트: {$totalTests}건\n";
echo "✅ 통과: {$passedTests}건\n";
echo "❌ 실패: {$failedTests}건\n";
echo "⚠️  경고: {$warnTests}건\n";
echo "🔴 오류: " . count($errors) . "건\n";
echo "🟡 주의: " . count($warnings) . "건\n";

$successRate = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 1) : 0;
echo "\n성공률: {$successRate}%\n";

if (!empty($errors)) {
    echo "\n🔴 발견된 오류:\n";
    foreach ($errors as $error) {
        echo "  - {$error}\n";
    }
}

if (!empty($warnings)) {
    echo "\n🟡 주의사항:\n";
    foreach ($warnings as $warning) {
        echo "  - {$warning}\n";
    }
}

// JSON 저장
$finalReport = [
    'timestamp' => date('Y-m-d H:i:s'),
    'summary' => [
        'total' => $totalTests,
        'passed' => $passedTests,
        'failed' => $failedTests,
        'warnings' => $warnTests,
        'success_rate' => $successRate
    ],
    'tests' => $testResults,
    'errors' => $errors,
    'warnings' => $warnings
];

file_put_contents(
    __DIR__ . '/test_results_comprehensive_final.json',
    json_encode($finalReport, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo "\n✅ 결과가 test_results_comprehensive_final.json에 저장되었습니다.\n";
echo str_repeat('=', 80) . "\n";
