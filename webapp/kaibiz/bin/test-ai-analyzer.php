#!/usr/bin/env php
<?php
/**
 * AI 분석 테스트 스크립트
 * 
 * policy_raw_data의 데이터를 AI로 분석하여
 * policy_analysis_results에 저장합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 */

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/bootstrap.php';
require_once BASE_PATH . '/app/Services/Core/Database.php';
require_once BASE_PATH . '/app/Services/ConfigLoader.php';
require_once BASE_PATH . '/app/Services/PolicyAnalyzer.php';

use App\Services\ConfigLoader;
use App\Services\PolicyAnalyzer;
use App\Services\Core\Database;

echo "========================================\n";
echo "🤖 AI 분석 테스트\n";
echo "========================================\n\n";

// 설정 로드
$config = new ConfigLoader();
$config->load();
$analyzer = new PolicyAnalyzer($config);
$db = new Database();

// AI 설정 확인
$aiConfig = $config->getAIConfig();
echo "📊 AI 설정:\n";
echo "   Provider: {$aiConfig['provider']}\n";
echo "   Model: {$aiConfig['model']}\n";
echo "   API Key: " . (strlen($aiConfig['api_key']) > 0 ? '설정됨' : '없음') . "\n\n";

if (empty($aiConfig['api_key'])) {
    echo "❌ AI API 키가 설정되지 않았습니다!\n";
    echo "   관리자 페이지에서 API 키를 설정하세요.\n\n";
    exit(1);
}

// 분석할 데이터 조회 (content가 있고 길이가 충분한 것만)
$rawDataList = $db->execute("
    SELECT * FROM policy_raw_data 
    WHERE status = 'pending' 
    AND content IS NOT NULL 
    AND LENGTH(content) >= 100
    ORDER BY id
    LIMIT 5
");

if (empty($rawDataList)) {
    echo "❌ 분석할 데이터가 없습니다.\n\n";
    exit(1);
}

echo "📋 분석 대상: " . count($rawDataList) . "개\n\n";

// 통계
$stats = [
    'total' => count($rawDataList),
    'success' => 0,
    'failed' => 0,
    'genuine' => 0,
    'fake' => 0,
];

// 각 데이터 분석
foreach ($rawDataList as $index => $rawData) {
    $num = $index + 1;
    $rawDataId = $rawData['id'];
    $title = $rawData['title'];
    
    echo "[{$num}/{$stats['total']}] ID={$rawDataId}\n";
    echo "   제목: {$title}\n";
    echo "   길이: " . number_format(strlen($rawData['content'])) . "자\n";
    
    try {
        // 소스 정보 조회
        $source = $db->execute(
            "SELECT * FROM policy_sources WHERE id = ?",
            [$rawData['source_id']]
        )[0] ?? null;
        
        if (!$source) {
            echo "   ❌ 소스 정보 없음\n\n";
            $stats['failed']++;
            continue;
        }
        
        // AI 분석 실행
        echo "   🤖 AI 분석 중...\n";
        
        $analysisInput = [
            'id' => $rawDataId,
            'title' => $rawData['title'],
            'content' => $rawData['content'],
            'source_name' => $source['name'],
            'original_url' => $rawData['original_url'],
        ];
        
        $analysis = $analyzer->analyze($analysisInput);
        
        // 결과 표시
        $score = $analysis['relevance_score'];
        $genuine = $analysis['is_genuine'] ? 'Yes' : 'No';
        
        echo "   ✅ 분석 완료\n";
        echo "      진위: {$genuine}\n";
        echo "      점수: {$score}/100\n";
        echo "      카테고리: " . ($analysis['category'] ?? '없음') . "\n";
        echo "      요약: " . mb_substr($analysis['summary'] ?? '', 0, 50) . "...\n";
        
        // DB 저장
        $db->execute(
            "INSERT INTO policy_analysis_results 
             (raw_data_id, is_genuine, relevance_score, category, support_type, 
              budget, deadline, eligibility, contact, summary, reason, keywords, analyzed_at) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
            [
                $rawDataId,
                $analysis['is_genuine'] ? 1 : 0,
                $analysis['relevance_score'],
                $analysis['category'] ?? 'AI',
                $analysis['support_type'] ?? '기타',
                $analysis['budget'] ?? null,
                $analysis['deadline'] ?? null,
                $analysis['eligibility'] ?? null,
                $analysis['contact'] ?? null,
                $analysis['summary'] ?? '',
                $analysis['reason'] ?? '',
                json_encode($analysis['keywords'] ?? []),
            ]
        );
        
        // 상태 업데이트
        $db->execute(
            "UPDATE policy_raw_data SET status = 'analyzed' WHERE id = ?",
            [$rawDataId]
        );
        
        $stats['success']++;
        if ($analysis['is_genuine']) {
            $stats['genuine']++;
        } else {
            $stats['fake']++;
        }
        
        echo "   💾 저장 완료\n\n";
        
        // API 부하 방지
        sleep(2);
        
    } catch (\Exception $e) {
        echo "   ❌ 오류: " . $e->getMessage() . "\n\n";
        $stats['failed']++;
    }
}

// 최종 통계
echo "========================================\n";
echo "✅ 분석 완료!\n";
echo "========================================\n";
echo "전체: {$stats['total']}개\n";
echo "성공: {$stats['success']}개 ✅\n";
echo "실패: {$stats['failed']}개 ❌\n";
echo "진짜: {$stats['genuine']}개\n";
echo "가짜: {$stats['fake']}개\n";
echo "========================================\n\n";

echo "💡 다음 단계:\n";
echo "   1. 자동 승인 실행: php bin/test-auto-approval.php\n";
echo "   2. 관리자 페이지 확인: https://kaiba.kiam.kr/admin/policy-analysis\n\n";

exit(0);
