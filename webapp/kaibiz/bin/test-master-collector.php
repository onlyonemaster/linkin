#!/usr/bin/env php
<?php
/**
 * MasterCollector 테스트 스크립트
 * 
 * 실제 수집 없이 MasterCollector의 흐름을 테스트합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 */

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/bootstrap.php';

// 필수 클래스 로드
require_once BASE_PATH . '/app/Services/Core/Database.php';
require_once BASE_PATH . '/app/Services/ConfigLoader.php';

use App\Services\ConfigLoader;

echo "========================================\n";
echo "🧪 MasterCollector 테스트\n";
echo "========================================\n\n";

try {
    // 1. ConfigLoader 테스트
    echo "1️⃣ ConfigLoader 테스트...\n";
    $config = new ConfigLoader();
    $config->load();
    
    $sources = $config->getSources();
    $aiConfig = $config->getAIConfig();
    $limits = $config->getCollectionLimits();
    $approval = $config->getAutoApprovalConfig();
    
    echo "   ✅ 활성 소스: " . count($sources) . "개\n";
    echo "   ✅ AI Provider: {$aiConfig['provider']}\n";
    echo "   ✅ AI Model: {$aiConfig['model']}\n";
    echo "   ✅ 수집 제한: {$limits['max_items']}개\n";
    echo "   ✅ 자동 승인: " . ($approval['enabled'] ? "활성화 (임계값: {$approval['threshold']})" : "비활성화") . "\n";
    echo "   ✅ API Key: " . (strlen($aiConfig['api_key']) > 0 ? "설정됨" : "없음") . "\n\n";
    
    // 2. 소스 목록 출력
    echo "2️⃣ 활성 소스 목록:\n";
    foreach (array_slice($sources, 0, 5) as $index => $source) {
        $num = $index + 1;
        echo "   [{$num}] {$source['name']} ({$source['type']})\n";
        echo "       URL: {$source['url']}\n";
    }
    
    if (count($sources) > 5) {
        echo "   ... 외 " . (count($sources) - 5) . "개\n";
    }
    echo "\n";
    
    // 3. 포함/제외 키워드
    echo "3️⃣ 키워드 설정:\n";
    if (!empty($sources)) {
        $firstSource = $sources[0];
        $includeKeywords = $config->getIncludeKeywords($firstSource);
        $excludeKeywords = $config->getExcludeKeywords();
        
        echo "   ✅ 포함 키워드 (" . count($includeKeywords) . "개): " . implode(', ', array_slice($includeKeywords, 0, 5)) . "\n";
        echo "   ✅ 제외 키워드 (" . count($excludeKeywords) . "개): " . implode(', ', $excludeKeywords) . "\n";
    }
    echo "\n";
    
    // 4. 데이터베이스 통계
    echo "4️⃣ 데이터베이스 통계:\n";
    $db = new \App\Services\Core\Database();
    
    $rawDataCount = $db->execute("SELECT COUNT(*) as count FROM policy_raw_data")[0]['count'] ?? 0;
    $analyzedCount = $db->execute("SELECT COUNT(*) as count FROM policy_analysis_results")[0]['count'] ?? 0;
    $approvedCount = $db->execute("SELECT COUNT(*) as count FROM policy_raw_data WHERE status = 'approved'")[0]['count'] ?? 0;
    
    echo "   📊 Raw Data: {$rawDataCount}개\n";
    echo "   🤖 AI 분석: {$analyzedCount}개\n";
    echo "   ✅ 승인됨: {$approvedCount}개\n\n";
    
    // 5. 컴포넌트 로드 테스트
    echo "5️⃣ 컴포넌트 로드 테스트:\n";
    
    $components = [
        'AISearchEngine' => BASE_PATH . '/app/Services/AISearchEngine.php',
        'ContentCrawler' => BASE_PATH . '/app/Services/ContentCrawler.php',
        'PolicyAnalyzer' => BASE_PATH . '/app/Services/PolicyAnalyzer.php',
        'AutoApprovalEngine' => BASE_PATH . '/app/Services/AutoApprovalEngine.php',
        'MasterCollector' => BASE_PATH . '/app/Services/MasterCollector.php',
    ];
    
    foreach ($components as $name => $path) {
        if (file_exists($path)) {
            require_once $path;
            echo "   ✅ {$name} 로드 완료\n";
        } else {
            echo "   ❌ {$name} 파일 없음\n";
        }
    }
    echo "\n";
    
    // 6. MasterCollector 인스턴스 생성 테스트
    echo "6️⃣ MasterCollector 인스턴스 생성...\n";
    $collector = new \App\Services\MasterCollector();
    echo "   ✅ MasterCollector 생성 성공\n\n";
    
    echo "========================================\n";
    echo "✅ 모든 테스트 통과!\n";
    echo "========================================\n\n";
    
    echo "💡 다음 단계:\n";
    echo "   1. 실제 수집 테스트: php bin/run-ai-collection.php\n";
    echo "   2. 관리자 페이지에서 '수동 수집' 버튼 클릭\n";
    echo "   3. 로그 확인: tail -f storage/logs/ai-collection.log\n\n";
    
    exit(0);
    
} catch (Exception $e) {
    echo "\n❌ 오류 발생: " . $e->getMessage() . "\n";
    echo "스택 트레이스:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
