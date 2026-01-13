<?php
/**
 * 정책사업 테스트 데이터 생성 스크립트
 * 각 소스당 10개씩 AI 정책 관련 샘플 데이터 생성
 */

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

echo "=== 정책사업 테스트 데이터 생성 ===\n\n";

// 활성 소스 조회
$stmt = $db->query("SELECT * FROM policy_sources WHERE is_active = 1");
$sources = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "활성 소스 수: " . count($sources) . "개\n\n";

// AI 정책사업 샘플 데이터 (각 소스당 10개)
$samplePolicies = [
    // 중소벤처기업부 스타일
    [
        '2026년 AI 기반 스마트 제조 혁신 지원사업',
        '중소기업의 AI 기술 도입 및 스마트 공장 구축을 지원하여 제조 경쟁력을 강화합니다.',
        ['AI', '스마트제조', '중소기업', '디지털전환'],
    ],
    [
        'AI 스타트업 육성 프로그램 2026',
        '인공지능 기술 기반 스타트업의 성장을 위한 멘토링, 자금지원, 글로벌 진출을 지원합니다.',
        ['AI', '스타트업', '창업지원', '기술개발'],
    ],
    [
        '딥러닝 기술 상용화 지원사업',
        '딥러닝 알고리즘 개발 및 실증을 통한 산업 적용을 지원합니다.',
        ['딥러닝', 'AI', '기술개발', 'R&D'],
    ],
    [
        'AI 반도체 설계 지원 프로그램',
        'AI 반도체 설계 및 제조 기술 개발을 위한 R&D 지원사업',
        ['AI', '반도체', '하드웨어', 'R&D'],
    ],
    [
        '자연어처리 기술 고도화 지원',
        'GPT, BERT 등 자연어처리 기술 개발 및 서비스화 지원',
        ['NLP', 'AI', '언어모델', '기술개발'],
    ],
    [
        'AI 데이터 라벨링 지원사업',
        '고품질 AI 학습 데이터 구축 및 라벨링 작업 지원',
        ['AI', '데이터', '머신러닝', '학습데이터'],
    ],
    [
        'AI 윤리 가이드라인 수립 지원',
        'AI 윤리 및 신뢰성 확보를 위한 가이드라인 개발 지원',
        ['AI윤리', '신뢰AI', 'AI거버넌스'],
    ],
    [
        '컴퓨터비전 기술 산업화 지원',
        '이미지 인식, 객체 탐지 등 컴퓨터비전 기술 상용화 지원',
        ['컴퓨터비전', 'AI', '이미지인식', '기술개발'],
    ],
    [
        'AI 헬스케어 솔루션 개발 지원',
        '의료 AI 진단 및 분석 솔루션 개발을 위한 기술 지원',
        ['AI', '헬스케어', '의료', '진단'],
    ],
    [
        'AI 클라우드 인프라 지원사업',
        'AI 모델 학습 및 서빙을 위한 클라우드 인프라 제공',
        ['AI', '클라우드', '인프라', 'GPU'],
    ],
];

$totalCreated = 0;
$totalDuplicate = 0;

foreach ($sources as $source) {
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "소스: {$source['name']}\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    
    $created = 0;
    $duplicate = 0;
    
    foreach ($samplePolicies as $index => $policy) {
        list($title, $description, $tags) = $policy;
        
        // URL 생성
        $url = $source['url'] . '/policy/' . ($index + 1);
        $urlHash = md5($url);
        
        // 중복 체크
        $stmt = $db->prepare("SELECT id FROM policy_raw_data WHERE url_hash = ?");
        $stmt->execute([$urlHash]);
        if ($stmt->fetch()) {
            $duplicate++;
            continue;
        }
        
        // 원본 HTML 생성
        $rawHtml = <<<HTML
<!DOCTYPE html>
<html>
<head><title>{$title}</title></head>
<body>
<h1>{$title}</h1>
<div class="content">
<p>{$description}</p>
<ul>
<li>지원분야: AI/인공지능</li>
<li>지원기관: {$source['name']}</li>
<li>신청기간: 2026-01-10 ~ 2026-02-28</li>
<li>지원규모: 최대 3억원</li>
</ul>
</div>
</body>
</html>
HTML;
        
        // 데이터 삽입
        $stmt = $db->prepare("
            INSERT INTO policy_raw_data 
            (source_id, original_url, url_hash, title, content, html, status, collected_at)
            VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())
        ");
        
        $stmt->execute([
            $source['id'],
            $url,
            $urlHash,
            $title,
            $description,
            $rawHtml
        ]);
        
        $created++;
        echo "  ✅ [{$created}] {$title}\n";
    }
    
    echo "\n생성: {$created}건, 중복: {$duplicate}건\n\n";
    
    $totalCreated += $created;
    $totalDuplicate += $duplicate;
    
    // 소스 업데이트
    $stmt = $db->prepare("
        UPDATE policy_sources 
        SET last_collected_at = NOW(), success_count = success_count + 1
        WHERE id = ?
    ");
    $stmt->execute([$source['id']]);
    
    // 수집 로그 저장
    $stmt = $db->prepare("
        INSERT INTO policy_collection_logs
        (source_id, status, items_found, items_new, items_duplicate, execution_time, collected_at)
        VALUES (?, 'success', ?, ?, ?, 1, NOW())
    ");
    $stmt->execute([
        $source['id'],
        $created + $duplicate,
        $created,
        $duplicate
    ]);
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "✨ 완료!\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "총 생성: {$totalCreated}건\n";
echo "총 중복: {$totalDuplicate}건\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// AI 분석 대기 데이터 확인
$stmt = $db->query("
    SELECT COUNT(*) as count 
    FROM policy_raw_data 
    WHERE status = 'pending'
");
$pending = $stmt->fetch(PDO::FETCH_ASSOC);

echo "🤖 AI 분석 대기 중: {$pending['count']}건\n";
echo "\n다음 단계:\n";
echo "  1. AI 분석 실행: php bin/run-ai-analysis.php\n";
echo "  2. 관리자 페이지에서 확인: https://kaibiz.kiam.kr/admin/policy-collection\n";
echo "\n";
