#!/usr/bin/env php
<?php
/**
 * 정책 데이터 자동 수집 스크립트
 * 
 * 사용법:
 *   php bin/run-collection.php              # 모든 활성 소스에서 수집
 *   php bin/run-collection.php --source=1   # 특정 소스에서만 수집
 *   php bin/run-collection.php --limit=10   # 수집 개수 제한
 */

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../app/Services/PolicyCollector.php';

use App\Services\Core\Database;
use App\Services\PolicyCollector;

// CLI 옵션 파싱
$options = getopt('', ['source:', 'limit:']);
$sourceId = $options['source'] ?? null;
$limit = isset($options['limit']) ? (int)$options['limit'] : null;

echo "\n";
echo "========================================\n";
echo "  정책 데이터 자동 수집 시작\n";
echo "========================================\n";
echo "시작 시간: " . date('Y-m-d H:i:s') . "\n";

try {
    $db = new Database();
    
    // 시스템 설정 로드
    $settings = [];
    $settingsResult = $db->execute("SELECT setting_key, setting_value, setting_type FROM system_settings");
    
    foreach ($settingsResult as $row) {
        $value = $row['setting_value'];
        
        // 타입에 따라 값 변환
        switch ($row['setting_type']) {
            case 'number':
                $value = is_numeric($value) ? (int)$value : 0;
                break;
            case 'boolean':
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                break;
            case 'json':
                $value = json_decode($value, true) ?? [];
                break;
        }
        
        $settings[$row['setting_key']] = $value;
    }
    
    // 수집 제한 적용 (CLI 옵션 > 시스템 설정)
    if ($limit === null && isset($settings['collection_limit'])) {
        $limit = (int)$settings['collection_limit'];
    }
    
    echo "\n수집 설정:\n";
    echo "- 수집 제한: " . ($limit ?? '제한 없음') . "건\n";
    echo "- 포함 키워드: " . count($settings['include_keywords'] ?? []) . "개\n";
    echo "- 제외 키워드: " . count($settings['exclude_keywords'] ?? []) . "개\n";
    echo "\n";
    
    // PolicyCollector 인스턴스 생성
    $collector = new PolicyCollector();
    
    // 수집 실행
    if ($sourceId) {
        echo "특정 소스(ID: {$sourceId})에서 수집 중...\n";
        
        // 소스 정보 조회
        $source = $db->table('policy_sources')
            ->where('id', '=', $sourceId)
            ->first();
            
        if (!$source) {
            echo "[오류] 소스 ID {$sourceId}를 찾을 수 없습니다.\n";
            exit(1);
        }
        
        $result = $collector->collectFromSource($source);
        
        echo "\n수집 결과:\n";
        echo "- 발견: {$result['items_found']}건\n";
        echo "- 신규: {$result['items_new']}건\n";
        echo "- 중복: {$result['items_duplicate']}건\n";
        echo "- 실행 시간: {$result['execution_time']}초\n";
        
    } else {
        echo "모든 활성 소스에서 수집 중...\n\n";
        $results = $collector->collectAll();
        
        $totalFound = 0;
        $totalNew = 0;
        $totalDuplicate = 0;
        $totalTime = 0;
        $successCount = 0;
        $failCount = 0;
        
        foreach ($results as $result) {
            $status = $result['status'] === 'success' ? '✓' : '✗';
            echo "{$status} {$result['source_name']}\n";
            
            if ($result['status'] === 'success') {
                echo "  - 발견: {$result['items_found']}건\n";
                echo "  - 신규: {$result['items_new']}건\n";
                echo "  - 중복: {$result['items_duplicate']}건\n";
                echo "  - 실행 시간: {$result['execution_time']}초\n";
                
                $totalFound += $result['items_found'];
                $totalNew += $result['items_new'];
                $totalDuplicate += $result['items_duplicate'];
                $totalTime += $result['execution_time'];
                $successCount++;
            } else {
                echo "  - 오류: {$result['error_message']}\n";
                $failCount++;
            }
            
            echo "\n";
        }
        
        echo "========================================\n";
        echo "  수집 완료 요약\n";
        echo "========================================\n";
        echo "총 발견: {$totalFound}건\n";
        echo "총 신규: {$totalNew}건\n";
        echo "총 중복: {$totalDuplicate}건\n";
        echo "총 실행 시간: " . number_format($totalTime, 2) . "초\n";
        echo "성공: {$successCount}개 소스\n";
        echo "실패: {$failCount}개 소스\n";
    }
    
    echo "\n완료 시간: " . date('Y-m-d H:i:s') . "\n";
    echo "========================================\n\n";
    
    // 자동 AI 분석 실행 여부 확인
    if (!empty($settings['auto_analysis']) && $settings['auto_analysis']) {
        echo "자동 AI 분석이 활성화되어 있습니다.\n";
        echo "AI 분석을 시작합니다...\n\n";
        
        // AI 분석 스크립트 실행
        $analysisCommand = sprintf(
            'php %s --limit=%d',
            escapeshellarg(__DIR__ . '/run-ai-analysis.php'),
            $limit ?? 100
        );
        
        passthru($analysisCommand);
    }
    
    exit(0);
    
} catch (Exception $e) {
    echo "\n[오류] 수집 실패: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
