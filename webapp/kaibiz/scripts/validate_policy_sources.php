<?php
/**
 * 정책 소스 URL 검증 스크립트
 * 
 * 각 소스의 policy_list_url이 실제로 정책사업 리스트 페이지인지 확인합니다.
 */

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../app/Services/Core/Database.php';

$db = new App\Services\Core\Database();

// 모든 활성 소스 조회
$sources = $db->execute('
    SELECT id, name, type, policy_list_url, is_active
    FROM policy_sources
    WHERE is_active = 1
    ORDER BY id ASC
');

echo "=== 정책 소스 URL 검증 시작 ===" . PHP_EOL;
echo "총 " . count($sources) . "개 소스를 검증합니다." . PHP_EOL;
echo PHP_EOL;

$results = [];
$valid = 0;
$invalid = 0;
$unknown = 0;

foreach ($sources as $source) {
    echo "[{$source['id']}] {$source['name']}" . PHP_EOL;
    echo "  URL: {$source['policy_list_url']}" . PHP_EOL;
    
    $url = $source['policy_list_url'];
    
    // URL 접근 시도
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; K-AIBA Bot/1.0)');
    
    $html = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    // 결과 분석
    $result = [
        'id' => $source['id'],
        'name' => $source['name'],
        'url' => $url,
        'http_code' => $httpCode,
        'status' => 'unknown',
        'reason' => '',
        'indicators' => []
    ];
    
    // HTTP 상태 코드 확인
    if ($httpCode == 403 || $httpCode == 404 || $httpCode == 500) {
        $result['status'] = 'invalid';
        $result['reason'] = "HTTP {$httpCode} 오류";
        echo "  ❌ 잘못된 URL: HTTP {$httpCode}" . PHP_EOL;
        $invalid++;
    } elseif ($httpCode == 200 && !empty($html)) {
        // HTML 분석
        $htmlLower = mb_strtolower($html, 'UTF-8');
        
        // 정책사업 관련 키워드 확인
        $policyKeywords = [
            '공고', '모집', '사업', '정책', '지원', '신청', '접수',
            '공모', '선정', '과제', '프로그램', '지원사업'
        ];
        
        $foundKeywords = [];
        foreach ($policyKeywords as $keyword) {
            if (mb_strpos($htmlLower, $keyword) !== false) {
                $foundKeywords[] = $keyword;
            }
        }
        
        // 목록 구조 확인
        $hasTable = (strpos($htmlLower, '<table') !== false);
        $hasList = (strpos($htmlLower, '<ul') !== false || strpos($htmlLower, '<li') !== false);
        $hasArticle = (strpos($htmlLower, '<article') !== false);
        $hasDiv = (preg_match('/<div[^>]*class=["\'][^"\']*list[^"\']*["\']/', $htmlLower));
        
        $result['indicators'] = [
            'keywords' => $foundKeywords,
            'has_table' => $hasTable,
            'has_list' => $hasList,
            'has_article' => $hasArticle,
            'has_div_list' => $hasDiv
        ];
        
        // 판단 기준
        $keywordCount = count($foundKeywords);
        $hasListStructure = ($hasTable || $hasList || $hasArticle || $hasDiv);
        
        if ($keywordCount >= 3 && $hasListStructure) {
            $result['status'] = 'valid';
            $result['reason'] = "정책 키워드 {$keywordCount}개, 목록 구조 있음";
            echo "  ✅ 유효한 정책 리스트: " . implode(', ', array_slice($foundKeywords, 0, 5)) . PHP_EOL;
            $valid++;
        } elseif ($keywordCount >= 1) {
            $result['status'] = 'likely_valid';
            $result['reason'] = "정책 키워드 {$keywordCount}개";
            echo "  ⚠️  정책 리스트 가능성: " . implode(', ', array_slice($foundKeywords, 0, 3)) . PHP_EOL;
            $unknown++;
        } else {
            $result['status'] = 'invalid';
            $result['reason'] = "정책 관련 키워드 없음";
            echo "  ❌ 정책 리스트 아님: 키워드 없음" . PHP_EOL;
            $invalid++;
        }
        
        // HTML 길이
        $htmlLength = strlen($html);
        echo "  📄 페이지 크기: " . number_format($htmlLength) . " bytes" . PHP_EOL;
    } else {
        $result['status'] = 'error';
        $result['reason'] = $error ?: "접근 실패";
        echo "  ❌ 접근 오류: " . ($error ?: "알 수 없는 오류") . PHP_EOL;
        $invalid++;
    }
    
    $results[] = $result;
    echo PHP_EOL;
    
    // 서버 부하 방지
    sleep(2);
}

echo PHP_EOL;
echo "=== 검증 완료 ===" . PHP_EOL;
echo "총: " . count($sources) . "개" . PHP_EOL;
echo "유효: {$valid}개 ✅" . PHP_EOL;
echo "의심: {$unknown}개 ⚠️" . PHP_EOL;
echo "무효: {$invalid}개 ❌" . PHP_EOL;
echo PHP_EOL;

// 상세 결과 저장
$reportFile = __DIR__ . '/../storage/logs/source_validation_' . date('Ymd_His') . '.json';
file_put_contents($reportFile, json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "📊 상세 보고서: {$reportFile}" . PHP_EOL;

// 무효한 소스 목록
echo PHP_EOL;
echo "=== 무효한 소스 목록 ===" . PHP_EOL;
foreach ($results as $result) {
    if ($result['status'] == 'invalid' || $result['status'] == 'error') {
        echo "  [{$result['id']}] {$result['name']}" . PHP_EOL;
        echo "      이유: {$result['reason']}" . PHP_EOL;
        echo "      URL: {$result['url']}" . PHP_EOL;
    }
}
