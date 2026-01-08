#!/usr/bin/env php
<?php
/**
 * ConfigLoader 테스트 스크립트
 * 
 * 설정 로더가 제대로 작동하는지 확인합니다.
 * 
 * 사용법:
 * cd /var/www/webapp/kaibiz && php bin/test-config-loader.php
 */

// 환경 설정
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/bootstrap.php';

use App\Services\ConfigLoader;

echo "========================================\n";
echo "ConfigLoader 테스트\n";
echo "========================================\n\n";

try {
    // ConfigLoader 인스턴스 생성
    $config = new ConfigLoader();
    
    echo "✅ ConfigLoader 인스턴스 생성 완료\n\n";
    
    // 1. 기본 설정값 테스트
    echo "📋 1. 기본 설정값 테스트\n";
    echo "----------------------------------------\n";
    
    $aiProvider = $config->get('ai_api_provider', 'unknown');
    echo "AI API Provider: {$aiProvider}\n";
    
    $collectionMode = $config->get('collection_mode', 'unknown');
    echo "Collection Mode: {$collectionMode}\n";
    
    $collectionTime = $config->get('collection_time', 'unknown');
    echo "Collection Time: {$collectionTime}\n";
    
    $collectionLimit = $config->getInt('collection_limit', 0);
    echo "Collection Limit: {$collectionLimit}개\n";
    
    $autoAnalysis = $config->getBool('auto_analysis', false);
    echo "Auto Analysis: " . ($autoAnalysis ? 'Yes' : 'No') . "\n";
    
    echo "\n";
    
    // 2. JSON 설정값 테스트
    echo "📋 2. JSON 설정값 테스트\n";
    echo "----------------------------------------\n";
    
    $includeKeywords = $config->getJson('include_keywords', []);
    echo "Include Keywords: " . implode(', ', $includeKeywords) . "\n";
    
    $excludeKeywords = $config->getExcludeKeywords();
    echo "Exclude Keywords: " . implode(', ', $excludeKeywords) . "\n";
    
    echo "\n";
    
    // 3. AI 설정 테스트
    echo "📋 3. AI 설정 테스트\n";
    echo "----------------------------------------\n";
    
    $aiConfig = $config->getAIConfig();
    echo "Provider: {$aiConfig['provider']}\n";
    echo "Model: {$aiConfig['model']}\n";
    echo "Timeout: {$aiConfig['timeout']}초\n";
    echo "Retry Count: {$aiConfig['retry_count']}회\n";
    echo "API Key: " . (empty($aiConfig['api_key']) ? '❌ 없음' : '✅ 설정됨') . "\n";
    
    echo "\n";
    
    // 4. 수집 제한 테스트
    echo "📋 4. 수집 제한 테스트\n";
    echo "----------------------------------------\n";
    
    $limits = $config->getCollectionLimits();
    echo "Max Items: {$limits['max_items']}개\n";
    echo "Daily Cost Limit: \${$limits['daily_cost_limit']}\n";
    echo "Monthly Cost Limit: \${$limits['monthly_cost_limit']}\n";
    echo "Min Content Length: {$limits['min_content_length']}자\n";
    
    echo "\n";
    
    // 5. 자동 승인 설정 테스트
    echo "📋 5. 자동 승인 설정 테스트\n";
    echo "----------------------------------------\n";
    
    $approval = $config->getAutoApprovalConfig();
    echo "Enabled: " . ($approval['enabled'] ? 'Yes' : 'No') . "\n";
    echo "Threshold: {$approval['threshold']}점\n";
    echo "Auto Analysis: " . ($approval['auto_analysis'] ? 'Yes' : 'No') . "\n";
    
    echo "\n";
    
    // 6. 정책 소스 테스트
    echo "📋 6. 정책 소스 테스트\n";
    echo "----------------------------------------\n";
    
    $sources = $config->getSources();
    echo "Total Active Sources: " . count($sources) . "개\n\n";
    
    if (!empty($sources)) {
        echo "첫 5개 소스:\n";
        foreach (array_slice($sources, 0, 5) as $source) {
            echo sprintf(
                "  [%d] %s (%s)\n",
                $source['id'],
                $source['name'],
                $source['type']
            );
            
            // 키워드 테스트
            $keywords = $config->getIncludeKeywords($source);
            echo "      Keywords: " . implode(', ', array_slice($keywords, 0, 3)) . "\n";
        }
    }
    
    echo "\n";
    
    // 7. 설정 요약
    echo "📋 7. 설정 요약\n";
    echo "----------------------------------------\n";
    
    $summary = $config->getSummary();
    echo json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    echo "\n\n";
    
    // 최종 결과
    echo "========================================\n";
    echo "✅ 모든 테스트 통과!\n";
    echo "========================================\n";
    
    exit(0);
    
} catch (\Exception $e) {
    echo "\n========================================\n";
    echo "❌ 테스트 실패\n";
    echo "========================================\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
    
    exit(1);
}
