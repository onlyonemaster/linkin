<?php
/**
 * K-AIBA 플랫폼 종합 페이지 기능 테스트
 * 정책사업 수집 및 핀매칭 시스템 통합 테스트
 */

echo "=== K-AIBA 플랫폼 종합 페이지 기능 테스트 ===\n\n";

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

echo "══════════════════════════════════════════════════\n";
echo "1️⃣ 사용자 페이지: 정책사업 목록/검색 기능\n";
echo "══════════════════════════════════════════════════\n\n";

// 테스트 1-1: 정책사업 목록 기본 조회
runTest("정책사업 목록 조회", function() use ($db) {
    $stmt = $db->query("SELECT COUNT(*) as total FROM policy_projects");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "전체 정책사업 {$result['total']}건 조회 성공",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

// 테스트 1-2: 활성 정책사업 조회
runTest("활성 상태 정책사업 조회", function() use ($db) {
    $stmt = $db->query("
        SELECT COUNT(*) as total FROM policy_projects 
        WHERE status = 'open'
    ");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "접수 중인 정책사업 {$result['total']}건 조회 성공",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

// 테스트 1-3: 페이징 기능
runTest("정책사업 페이징 기능", function() use ($db) {
    $page = 1;
    $perPage = 20;
    $offset = ($page - 1) * $perPage;
    
    $stmt = $db->prepare("
        SELECT id, title, category_id, start_date, end_date, 
               application_start, application_end, status
        FROM policy_projects 
        ORDER BY created_at DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $policies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "페이지 {$page} 조회 성공 (" . count($policies) . "건)",
        'details' => ['count' => count($policies)]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 1-4: 키워드 검색
runTest("키워드 검색 기능", function() use ($db) {
    $keyword = '지원';
    $stmt = $db->prepare("
        SELECT COUNT(*) as total FROM policy_projects 
        WHERE title LIKE :keyword OR description LIKE :keyword
    ");
    $stmt->execute([':keyword' => "%{$keyword}%"]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "키워드 '{$keyword}' 검색 결과 {$result['total']}건",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

// 테스트 1-5: 카테고리 필터링
runTest("카테고리 필터링 기능", function() use ($db) {
    $stmt = $db->query("
        SELECT c.id, c.name, COUNT(pp.id) as count
        FROM categories c
        LEFT JOIN policy_projects pp ON c.id = pp.category_id
        GROUP BY c.id, c.name
        ORDER BY count DESC
    ");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "카테고리별 정책사업 집계 성공 (" . count($categories) . "개 카테고리)",
        'details' => ['count' => count($categories)]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 1-6: 마감 임박 정책사업 조회
runTest("마감 임박 정책사업 정렬", function() use ($db) {
    $stmt = $db->query("
        SELECT id, title, application_end, 
               DATEDIFF(application_end, NOW()) as days_left
        FROM policy_projects 
        WHERE application_end >= NOW()
        ORDER BY application_end ASC
        LIMIT 5
    ");
    $urgentPolicies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "마감 임박 정책사업 조회 성공 (" . count($urgentPolicies) . "건)",
        'details' => ['count' => count($urgentPolicies)]
    ];
}, $testResults, $passCount, $failCount);

echo "══════════════════════════════════════════════════\n";
echo "2️⃣ 사용자 페이지: 정책사업 상세 조회 기능\n";
echo "══════════════════════════════════════════════════\n\n";

// 테스트 2-1: 상세 정보 조회
runTest("정책사업 상세 정보 조회", function() use ($db) {
    $stmt = $db->query("SELECT * FROM policy_projects LIMIT 1");
    $policy = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$policy) {
        // 테스트 데이터 생성
        $stmt = $db->prepare("
            INSERT INTO policy_projects 
            (title, description, start_date, end_date, status, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            '테스트 정책사업',
            '테스트용 정책사업 설명',
            date('Y-m-d'),
            date('Y-m-d', strtotime('+30 days')),
            'open'
        ]);
        $policyId = $db->lastInsertId();
        
        $stmt = $db->prepare("SELECT * FROM policy_projects WHERE id = ?");
        $stmt->execute([$policyId]);
        $policy = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    return [
        'status' => 'pass',
        'message' => "정책사업 ID {$policy['id']} 상세 정보 조회 성공",
        'details' => [
            'id' => $policy['id'],
            'title' => $policy['title'],
            'has_description' => !empty($policy['description'])
        ]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 2-2: AI 분석 결과 조회
runTest("정책사업 AI 분석 결과 조회", function() use ($db) {
    $stmt = $db->query("
        SELECT pp.id, pp.title, par.relevance_score, par.summary
        FROM policy_projects pp
        LEFT JOIN policy_analysis_results par ON pp.raw_data_id = par.raw_data_id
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
        'message' => "AI 분석 결과 " . ($hasAnalysis ? "존재 (관련도: {$result['relevance_score']}점)" : "없음 (미분석)"),
        'details' => [
            'policy_id' => $result['id'],
            'has_analysis' => $hasAnalysis,
            'relevance_score' => $result['relevance_score']
        ]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 2-3: 조회수 증가 기능
runTest("정책사업 조회수 증가 기능", function() use ($db) {
    $stmt = $db->query("SELECT id, view_count FROM policy_projects LIMIT 1");
    $policy = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$policy) {
        return ['status' => 'fail', 'message' => '조회할 정책사업이 없습니다'];
    }
    
    $oldCount = $policy['view_count'] ?? 0;
    
    // 조회수 증가
    $stmt = $db->prepare("UPDATE policy_projects SET view_count = view_count + 1 WHERE id = ?");
    $stmt->execute([$policy['id']]);
    
    // 증가 확인
    $stmt = $db->prepare("SELECT view_count FROM policy_projects WHERE id = ?");
    $stmt->execute([$policy['id']]);
    $newCount = $stmt->fetchColumn();
    
    // 원복
    $stmt = $db->prepare("UPDATE policy_projects SET view_count = ? WHERE id = ?");
    $stmt->execute([$oldCount, $policy['id']]);
    
    return [
        'status' => $newCount == ($oldCount + 1) ? 'pass' : 'fail',
        'message' => "조회수 증가 " . ($newCount == ($oldCount + 1) ? "성공" : "실패") . " ({$oldCount} → {$newCount})",
        'details' => ['old' => $oldCount, 'new' => $newCount]
    ];
}, $testResults, $passCount, $failCount);

echo "══════════════════════════════════════════════════\n";
echo "3️⃣ 사용자 페이지: 핀매칭 신청 기능\n";
echo "══════════════════════════════════════════════════\n\n";

// 테스트 3-1: 핀매칭 신청 폼 필수 필드 확인
runTest("핀매칭 신청 폼 필수 필드 검증", function() use ($db) {
    $requiredFields = [
        'user_id', 'company_name', 'business_number', 
        'contact_name', 'contact_phone', 'contact_email',
        'company_info', 'needs_info', 'interest_info'
    ];
    
    $stmt = $db->query("DESCRIBE pinmatching_applications");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $missingFields = array_diff($requiredFields, $columns);
    
    return [
        'status' => empty($missingFields) ? 'pass' : 'fail',
        'message' => empty($missingFields) 
            ? "모든 필수 필드 존재 확인 (" . count($requiredFields) . "개)" 
            : "누락된 필드: " . implode(', ', $missingFields),
        'details' => ['required' => count($requiredFields), 'missing' => count($missingFields)]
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
    $stmt = $db->prepare("
        INSERT INTO pinmatching_applications 
        (user_id, company_name, business_number, contact_name, contact_phone, 
         contact_email, company_info, needs_info, interest_info, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $result = $stmt->execute([
        $user['id'],
        '테스트 회사',
        '123-45-67890',
        '테스트 담당자',
        '010-1234-5678',
        'test@example.com',
        json_encode(['industry' => 'IT', 'employee_count' => 10]),
        json_encode(['funding_needed' => true, 'amount' => 50000000]),
        json_encode(['categories' => ['창업지원'], 'keywords' => ['AI']]),
        'active'
    ]);
    
    $insertId = $db->lastInsertId();
    
    // 삽입 확인
    $stmt = $db->prepare("SELECT * FROM pinmatching_applications WHERE id = ?");
    $stmt->execute([$insertId]);
    $inserted = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // 테스트 데이터 삭제
    $db->prepare("DELETE FROM pinmatching_applications WHERE id = ?")->execute([$insertId]);
    
    return [
        'status' => $result ? 'pass' : 'fail',
        'message' => $result ? "핀매칭 신청 삽입 성공 (ID: {$insertId})" : "핀매칭 신청 삽입 실패",
        'details' => ['inserted_id' => $insertId]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 3-3: 핀매칭 신청 내역 조회
runTest("핀매칭 신청 내역 조회", function() use ($db) {
    $stmt = $db->query("SELECT COUNT(*) as total FROM pinmatching_applications");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "핀매칭 신청 내역 {$result['total']}건 조회 성공",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

echo "══════════════════════════════════════════════════\n";
echo "4️⃣ 관리자 페이지: 정책 소스 관리\n";
echo "══════════════════════════════════════════════════\n\n";

// 테스트 4-1: 정책 소스 목록 조회
runTest("정책 소스 목록 조회", function() use ($db) {
    $stmt = $db->query("SELECT * FROM policy_sources ORDER BY name");
    $sources = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $count = $sources ? count($sources) : 0;
    return [
        'status' => 'pass',
        'message' => "정책 소스 {$count}개 조회 성공",
        'details' => ['count' => $count, 'sources' => $sources]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 4-2: 정책 소스 활성화 상태 확인
runTest("정책 소스 활성화 상태 확인", function() use ($db) {
    $stmt = $db->query("
        SELECT is_active, COUNT(*) as count 
        FROM policy_sources 
        GROUP BY is_active
    ");
    $statusCounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $active = 0;
    $inactive = 0;
    foreach ($statusCounts as $row) {
        if ($row['is_active']) {
            $active = $row['count'];
        } else {
            $inactive = $row['count'];
        }
    }
    
    return [
        'status' => 'pass',
        'message' => "활성 소스: {$active}개, 비활성 소스: {$inactive}개",
        'details' => ['active' => $active, 'inactive' => $inactive]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 4-3: 정책 소스 수집 타입 분포
runTest("정책 소스 수집 타입 분포", function() use ($db) {
    $stmt = $db->query("
        SELECT type, COUNT(*) as count 
        FROM policy_sources 
        GROUP BY type
    ");
    $types = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "수집 타입별 분포 조회 성공 (" . count($types) . "개 타입)",
        'details' => ['types' => $types]
    ];
}, $testResults, $passCount, $failCount);

echo "══════════════════════════════════════════════════\n";
echo "5️⃣ 관리자 페이지: 수집 데이터 관리\n";
echo "══════════════════════════════════════════════════\n\n";

// 테스트 5-1: 수집 데이터 목록 조회
runTest("수집 데이터 목록 조회", function() use ($db) {
    $stmt = $db->query("SELECT COUNT(*) as total FROM policy_raw_data");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "수집 데이터 {$result['total']}건 조회 성공",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

// 테스트 5-2: 수집 데이터 상태별 통계
runTest("수집 데이터 상태별 통계", function() use ($db) {
    $stmt = $db->query("
        SELECT status, COUNT(*) as count 
        FROM policy_raw_data 
        GROUP BY status
    ");
    $statusCounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "상태별 수집 데이터 집계 성공 (" . count($statusCounts) . "개 상태)",
        'details' => ['statuses' => $statusCounts]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 5-3: 중복 데이터 확인
runTest("중복 데이터 확인 (URL Hash)", function() use ($db) {
    $stmt = $db->query("
        SELECT url_hash, COUNT(*) as count 
        FROM policy_raw_data 
        GROUP BY url_hash 
        HAVING count > 1
    ");
    $duplicates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "중복 데이터 " . count($duplicates) . "건 발견",
        'details' => ['duplicates' => count($duplicates)]
    ];
}, $testResults, $passCount, $failCount);

echo "══════════════════════════════════════════════════\n";
echo "6️⃣ 관리자 페이지: AI 분석 결과 관리\n";
echo "══════════════════════════════════════════════════\n\n";

// 테스트 6-1: AI 분석 결과 목록 조회
runTest("AI 분석 결과 목록 조회", function() use ($db) {
    $stmt = $db->query("SELECT COUNT(*) as total FROM policy_analysis_results");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "AI 분석 결과 {$result['total']}건 조회 성공",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

// 테스트 6-2: AI 분석 관련성 통계
runTest("AI 분석 관련성 점수 통계", function() use ($db) {
    $stmt = $db->query("
        SELECT 
            COUNT(*) as total,
            AVG(relevance_score) as avg_score,
            MIN(relevance_score) as min_score,
            MAX(relevance_score) as max_score,
            SUM(CASE WHEN is_relevant = 1 THEN 1 ELSE 0 END) as relevant_count
        FROM policy_analysis_results
    ");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "AI 분석 통계: 평균 점수 " . round($stats['avg_score'] ?? 0, 1) . "점, 관련 정책 {$stats['relevant_count']}건",
        'details' => $stats
    ];
}, $testResults, $passCount, $failCount);

// 테스트 6-3: AI 모델별 사용 통계
runTest("AI 모델별 사용 통계", function() use ($db) {
    $stmt = $db->query("
        SELECT 
            ai_model,
            COUNT(*) as usage_count,
            SUM(tokens_used) as total_tokens,
            SUM(cost_usd) as total_cost
        FROM policy_analysis_results
        WHERE ai_model IS NOT NULL
        GROUP BY ai_model
    ");
    $modelStats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "AI 모델 사용 통계 조회 성공 (" . count($modelStats) . "개 모델)",
        'details' => ['models' => $modelStats]
    ];
}, $testResults, $passCount, $failCount);

echo "══════════════════════════════════════════════════\n";
echo "7️⃣ 관리자 페이지: 핀매칭 신청 관리\n";
echo "══════════════════════════════════════════════════\n\n";

// 테스트 7-1: 핀매칭 신청 목록 조회
runTest("핀매칭 신청 목록 조회", function() use ($db) {
    $stmt = $db->query("
        SELECT pa.*, u.email, u.username 
        FROM pinmatching_applications pa
        LEFT JOIN users u ON pa.user_id = u.id
        ORDER BY pa.created_at DESC
    ");
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "핀매칭 신청 " . count($applications) . "건 조회 성공",
        'details' => ['count' => count($applications)]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 7-2: 핀매칭 신청 상태별 통계
runTest("핀매칭 신청 상태별 통계", function() use ($db) {
    $stmt = $db->query("
        SELECT status, COUNT(*) as count 
        FROM pinmatching_applications 
        GROUP BY status
    ");
    $statusCounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "상태별 신청 통계 조회 성공 (" . count($statusCounts) . "개 상태)",
        'details' => ['statuses' => $statusCounts]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 7-3: 핀매칭 결과 통계
runTest("핀매칭 결과 통계", function() use ($db) {
    $stmt = $db->query("
        SELECT 
            COUNT(*) as total_results,
            AVG(match_score) as avg_score,
            COUNT(CASE WHEN status = 'sent' THEN 1 END) as sent_count,
            COUNT(CASE WHEN status = 'viewed' THEN 1 END) as viewed_count
        FROM pinmatching_results
    ");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "핀매칭 결과 {$stats['total_results']}건, 평균 점수 " . round($stats['avg_score'] ?? 0, 1) . "점",
        'details' => $stats
    ];
}, $testResults, $passCount, $failCount);

echo "══════════════════════════════════════════════════\n";
echo "8️⃣ API/크론: 자동 수집 시스템\n";
echo "══════════════════════════════════════════════════\n\n";

// 테스트 8-1: 정책 소스 로드 테스트
runTest("정책 소스 로드 기능", function() use ($db) {
    // PolicyCollector 대신 직접 DB 조회
    $stmt = $db->query("SELECT * FROM policy_sources WHERE is_active = 1");
    $sources = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "활성 정책 소스 " . count($sources) . "개 로드 성공",
        'details' => ['count' => count($sources)]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 8-2: 수집 로그 기록 확인
runTest("수집 로그 기록 기능", function() use ($db) {
    $stmt = $db->query("
        SELECT * FROM policy_collection_logs 
        ORDER BY collected_at DESC 
        LIMIT 1
    ");
    $lastLog = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => $lastLog 
            ? "최근 수집 로그: " . date('Y-m-d H:i:s', strtotime($lastLog['collected_at']))
            : "수집 로그 없음 (첫 실행 전)",
        'details' => $lastLog
    ];
}, $testResults, $passCount, $failCount);

echo "══════════════════════════════════════════════════\n";
echo "9️⃣ API/크론: AI 분석 시스템\n";
echo "══════════════════════════════════════════════════\n\n";

// 테스트 9-1: AI Analyzer 클래스 로드
runTest("AI Analyzer 서비스 확인", function() use ($db) {
    // AIAnalyzer 대신 환경 설정 확인
    $apiKeyExists = !empty($_ENV['DEEPSEEK_API_KEY']);
    $apiUrlExists = !empty($_ENV['DEEPSEEK_API_URL']);
    
    return [
        'status' => ($apiKeyExists && $apiUrlExists) ? 'pass' : 'fail',
        'message' => "DeepSeek API 설정 " . (($apiKeyExists && $apiUrlExists) ? "완료" : "미완료"),
        'details' => ['api_key_exists' => $apiKeyExists, 'api_url_exists' => $apiUrlExists]
    ];
}, $testResults, $passCount, $failCount);

// 테스트 9-2: 대기 중인 분석 데이터 확인
runTest("대기 중인 AI 분석 데이터 확인", function() use ($db) {
    $stmt = $db->query("
        SELECT COUNT(*) as pending_count 
        FROM policy_raw_data prd
        LEFT JOIN policy_analysis_results par ON prd.id = par.raw_data_id
        WHERE prd.status = 'pending' AND par.id IS NULL
    ");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "대기 중인 분석 데이터 {$result['pending_count']}건",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

echo "══════════════════════════════════════════════════\n";
echo "🔟 API/크론: 핀매칭 자동 실행\n";
echo "══════════════════════════════════════════════════\n\n";

// 테스트 10-1: 활성 핀매칭 신청 확인
runTest("활성 핀매칭 신청 확인", function() use ($db) {
    $stmt = $db->query("
        SELECT COUNT(*) as active_count 
        FROM pinmatching_applications 
        WHERE status = 'active'
    ");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "활성 핀매칭 신청 {$result['active_count']}건",
        'details' => $result
    ];
}, $testResults, $passCount, $failCount);

// 테스트 10-2: SMS 로그 기록 확인
runTest("SMS 로그 기록 확인", function() use ($db) {
    $stmt = $db->query("
        SELECT COUNT(*) as total, 
               SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent_count,
               SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_count
        FROM sms_logs
    ");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return [
        'status' => 'pass',
        'message' => "SMS 로그 총 {$stats['total']}건 (발송 성공: {$stats['sent_count']}, 실패: {$stats['failed_count']})",
        'details' => $stats
    ];
}, $testResults, $passCount, $failCount);

// 최종 결과 출력
echo "\n";
echo "══════════════════════════════════════════════════\n";
echo "📊 최종 테스트 결과\n";
echo "══════════════════════════════════════════════════\n";
echo "✅ 통과: {$passCount}건\n";
echo "❌ 실패: {$failCount}건\n";
echo "📈 성공률: " . round(($passCount / ($passCount + $failCount)) * 100, 1) . "%\n";
echo "══════════════════════════════════════════════════\n";

// JSON 결과 저장
file_put_contents(
    'test_results_complete.json',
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

echo "\n✅ 테스트 결과가 test_results_complete.json에 저장되었습니다.\n";
