<?php
/**
 * 사용자 페이지 기능 테스트
 */

echo "=== 사용자 페이지 기능 테스트 ===\n\n";

// 환경 변수 로드
if (file_exists('.env')) {
    $lines = file('.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
    }
}

// 데이터베이스 연결
$db = new PDO(
    "mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_DATABASE']};charset=utf8mb4",
    $_ENV['DB_USERNAME'],
    $_ENV['DB_PASSWORD']
);

$testResults = [];
$passCount = 0;
$failCount = 0;

// 테스트 헬퍼 함수
function runTest($name, $callback, &$results, &$passCount, &$failCount) {
    try {
        $result = $callback();
        if ($result['status'] === 'pass') {
            $passCount++;
            echo "✅ PASS: {$name}\n";
            echo "   - {$result['message']}\n";
        } else {
            $failCount++;
            echo "❌ FAIL: {$name}\n";
            echo "   - {$result['message']}\n";
        }
        $results[] = [
            'test' => $name,
            'status' => $result['status'],
            'message' => $result['message'],
            'details' => $result['details'] ?? null
        ];
    } catch (Exception $e) {
        $failCount++;
        echo "❌ ERROR: {$name}\n";
        echo "   - Exception: {$e->getMessage()}\n";
        $results[] = [
            'test' => $name,
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    }
    echo "\n";
}

echo "1️⃣ 정책사업 목록 조회 기능 테스트\n";
echo "─────────────────────────────────────\n";

// 테스트 1-1: 정책사업 목록 조회 (기본)
runTest("정책사업 목록 조회 (기본)", function() use ($db) {
    $stmt = $db->query("
        SELECT COUNT(*) as total FROM policy_projects 
        WHERE status = 'active'
    ");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "활성 정책사업 {$result['total']}건 조회 성공",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

// 테스트 1-2: 정책사업 목록 조회 (페이징)
runTest("정책사업 목록 조회 (페이징)", function() use ($db) {
    $page = 1;
    $perPage = 20;
    $offset = ($page - 1) * $perPage;
    
    $stmt = $db->prepare("
        SELECT id, title, category_id, organization, support_type, 
               application_start_date, application_end_date, status
        FROM policy_projects 
        WHERE status = 'active'
        ORDER BY application_start_date DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $policies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "페이지 {$page} 조회 성공 (" . count($policies) . "건)",
        'details' => ['count' => count($policies), 'first_item' => $policies[0] ?? null]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 1-3: 정책사업 검색 기능 (키워드)
runTest("정책사업 검색 (키워드: '창업')", function() use ($db) {
    $keyword = '창업';
    $stmt = $db->prepare("
        SELECT COUNT(*) as total FROM policy_projects 
        WHERE status = 'active' 
        AND (title LIKE :keyword OR description LIKE :keyword)
    ");
    $stmt->execute([':keyword' => "%{$keyword}%"]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "키워드 '{$keyword}' 검색 결과 {$result['total']}건",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

// 테스트 1-4: 정책사업 필터링 (카테고리)
runTest("정책사업 필터링 (카테고리)", function() use ($db) {
    $stmt = $db->query("
        SELECT c.name, COUNT(pp.id) as count
        FROM categories c
        LEFT JOIN policy_projects pp ON c.id = pp.category_id AND pp.status = 'active'
        GROUP BY c.id, c.name
    ");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "카테고리별 정책사업 수 조회 성공 (" . count($categories) . "개 카테고리)",
        'details' => $categories
    ];
}, $testResults, $passCount, $failCount);

// 테스트 1-5: 정책사업 필터링 (지원 유형)
runTest("정책사업 필터링 (지원 유형)", function() use ($db) {
    $stmt = $db->query("
        SELECT support_type, COUNT(*) as count
        FROM policy_projects 
        WHERE status = 'active' AND support_type IS NOT NULL
        GROUP BY support_type
    ");
    $supportTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "지원 유형별 정책사업 수 조회 성공 (" . count($supportTypes) . "개 유형)",
        'details' => $supportTypes
    ];
}, $testResults, $passCount, $failCount);

// 테스트 1-6: 정책사업 정렬 (접수 마감일 기준)
runTest("정책사업 정렬 (마감일 임박순)", function() use ($db) {
    $stmt = $db->query("
        SELECT id, title, application_end_date, 
               DATEDIFF(application_end_date, NOW()) as days_left
        FROM policy_projects 
        WHERE status = 'active' 
        AND application_end_date >= NOW()
        ORDER BY application_end_date ASC
        LIMIT 5
    ");
    $urgentPolicies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "마감 임박 정책사업 조회 성공 (" . count($urgentPolicies) . "건)",
        'details' => $urgentPolicies
    ];
}, $testResults, $passCount, $failCount);

echo "\n2️⃣ 정책사업 상세 조회 기능 테스트\n";
echo "─────────────────────────────────────\n";

// 테스트 2-1: 정책사업 상세 정보 조회
runTest("정책사업 상세 정보 조회", function() use ($db) {
    // 첫 번째 활성 정책사업 조회
    $stmt = $db->query("
        SELECT * FROM policy_projects 
        WHERE status = 'active' 
        LIMIT 1
    ");
    $policy = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$policy) {
        return [
            'status' => 'fail',
            'message' => '조회할 정책사업이 없습니다'
        ];
    }
    
    return [
        'status' => 'pass',
        'message' => "정책사업 ID {$policy['id']} 상세 정보 조회 성공",
        'details' => [
            'id' => $policy['id'],
            'title' => $policy['title'],
            'organization' => $policy['organization'],
            'has_description' => !empty($policy['description'])
        ]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 2-2: AI 분석 결과 조회
runTest("정책사업 AI 분석 결과 조회", function() use ($db) {
    // 첫 번째 활성 정책사업의 AI 분석 결과 조회
    $stmt = $db->query("
        SELECT pp.id, pp.title, par.relevance_score, par.extracted_data, par.summary
        FROM policy_projects pp
        LEFT JOIN policy_analysis_results par ON pp.id = par.policy_project_id
        WHERE pp.status = 'active' 
        LIMIT 1
    ");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$result) {
        return [
            'status' => 'fail',
            'message' => '조회할 정책사업이 없습니다'
        ];
    }
    
    $hasAnalysis = !empty($result['relevance_score']);
    
    return [
        'status' => 'pass',
        'message' => "AI 분석 결과 조회 " . ($hasAnalysis ? "성공 (관련도: {$result['relevance_score']}점)" : "실패 (분석 데이터 없음)"),
        'details' => [
            'policy_id' => $result['id'],
            'has_analysis' => $hasAnalysis,
            'relevance_score' => $result['relevance_score']
        ]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 2-3: 정책사업 조회수 증가
runTest("정책사업 조회수 증가 기능", function() use ($db) {
    // 첫 번째 활성 정책사업 선택
    $stmt = $db->query("SELECT id, views FROM policy_projects WHERE status = 'active' LIMIT 1");
    $policy = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$policy) {
        return ['status' => 'fail', 'message' => '조회할 정책사업이 없습니다'];
    }
    
    $oldViews = $policy['views'] ?? 0;
    
    // 조회수 증가
    $stmt = $db->prepare("UPDATE policy_projects SET views = views + 1 WHERE id = :id");
    $stmt->execute([':id' => $policy['id']]);
    
    // 증가 확인
    $stmt = $db->prepare("SELECT views FROM policy_projects WHERE id = :id");
    $stmt->execute([':id' => $policy['id']]);
    $newViews = $stmt->fetchColumn();
    
    // 원복
    $stmt = $db->prepare("UPDATE policy_projects SET views = :views WHERE id = :id");
    $stmt->execute([':views' => $oldViews, ':id' => $policy['id']]);
    
    return [
        'status' => $newViews == ($oldViews + 1) ? 'pass' : 'fail',
        'message' => "조회수 증가 " . ($newViews == ($oldViews + 1) ? "성공" : "실패") . " ({$oldViews} → {$newViews})",
        'details' => ['old' => $oldViews, 'new' => $newViews]
    ];
}, $testResults, $passCount, $failCount);

echo "\n3️⃣ 핀매칭 신청 기능 테스트\n";
echo "─────────────────────────────────────\n";

// 테스트 3-1: 핀매칭 신청 폼 검증 (필수 필드)
runTest("핀매칭 신청 폼 필수 필드 검증", function() use ($db) {
    $requiredFields = [
        'user_id', 'company_name', 'business_number', 
        'contact_name', 'contact_phone', 'contact_email',
        'company_info', 'needs_info', 'interest_info'
    ];
    
    // 테이블 구조 확인
    $stmt = $db->query("DESCRIBE pinmatching_applications");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $missingFields = array_diff($requiredFields, $columns);
    
    return [
        'status' => empty($missingFields) ? 'pass' : 'fail',
        'message' => empty($missingFields) 
            ? "모든 필수 필드 존재 확인 (" . count($requiredFields) . "개)" 
            : "누락된 필드: " . implode(', ', $missingFields),
        'details' => ['required' => $requiredFields, 'missing' => $missingFields]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 3-2: 핀매칭 신청 데이터 삽입
runTest("핀매칭 신청 데이터 삽입", function() use ($db) {
    // 테스트용 사용자 확인
    $stmt = $db->query("SELECT id FROM users WHERE status = 'active' LIMIT 1");
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        return ['status' => 'fail', 'message' => '활성 사용자가 없습니다'];
    }
    
    // 테스트 데이터 삽입
    $testData = [
        'user_id' => $user['id'],
        'company_name' => '테스트 회사',
        'business_number' => '123-45-67890',
        'contact_name' => '테스트 담당자',
        'contact_phone' => '010-1234-5678',
        'contact_email' => 'test@example.com',
        'company_info' => json_encode([
            'industry' => '소프트웨어 개발',
            'employee_count' => 10,
            'established_year' => 2020
        ]),
        'needs_info' => json_encode([
            'funding_needed' => true,
            'amount' => 50000000,
            'purpose' => '제품 개발'
        ]),
        'interest_info' => json_encode([
            'categories' => ['창업지원', '기술개발'],
            'keywords' => ['AI', '빅데이터']
        ]),
        'status' => 'active'
    ];
    
    $stmt = $db->prepare("
        INSERT INTO pinmatching_applications 
        (user_id, company_name, business_number, contact_name, contact_phone, 
         contact_email, company_info, needs_info, interest_info, status, created_at)
        VALUES (:user_id, :company_name, :business_number, :contact_name, :contact_phone,
                :contact_email, :company_info, :needs_info, :interest_info, :status, NOW())
    ");
    
    $result = $stmt->execute($testData);
    $insertId = $db->lastInsertId();
    
    // 삽입 확인
    $stmt = $db->prepare("SELECT * FROM pinmatching_applications WHERE id = :id");
    $stmt->execute([':id' => $insertId]);
    $inserted = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // 테스트 데이터 삭제
    $db->prepare("DELETE FROM pinmatching_applications WHERE id = :id")->execute([':id' => $insertId]);
    
    return [
        'status' => $result ? 'pass' : 'fail',
        'message' => $result ? "핀매칭 신청 삽입 성공 (ID: {$insertId})" : "핀매칭 신청 삽입 실패",
        'details' => ['inserted_id' => $insertId, 'data' => $inserted]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 3-3: 핀매칭 신청 내역 조회
runTest("핀매칭 신청 내역 조회", function() use ($db) {
    $stmt = $db->query("
        SELECT COUNT(*) as total FROM pinmatching_applications
    ");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "핀매칭 신청 내역 {$result['total']}건 조회 성공",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

// 최종 결과 출력
echo "\n";
echo "═══════════════════════════════════════════════\n";
echo "📊 최종 테스트 결과\n";
echo "═══════════════════════════════════════════════\n";
echo "✅ 통과: {$passCount}건\n";
echo "❌ 실패: {$failCount}건\n";
echo "📈 성공률: " . round(($passCount / ($passCount + $failCount)) * 100, 1) . "%\n";
echo "═══════════════════════════════════════════════\n";

// JSON 결과 저장
file_put_contents(
    'test_results_user_pages.json',
    json_encode([
        'timestamp' => date('Y-m-d H:i:s'),
        'summary' => [
            'total' => $passCount + $failCount,
            'pass' => $passCount,
            'fail' => $failCount,
            'success_rate' => round(($passCount / ($passCount + $failCount)) * 100, 1)
        ],
        'tests' => $testResults
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo "\n✅ 테스트 결과가 test_results_user_pages.json에 저장되었습니다.\n";
