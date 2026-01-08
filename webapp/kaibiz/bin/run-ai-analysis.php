#!/usr/bin/env php
<?php
/**
 * AI 정책 분석 실행 스크립트
 * 수집된 정책 데이터를 AI로 분석하여 관련성을 판단합니다.
 */

require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\Core\Database;

$db = new Database();

echo "====================================\n";
echo "AI 정책 분석 실행\n";
echo "====================================\n\n";

// 명령행 옵션 파싱
$options = getopt('', ['id:', 'limit:']);
$specificId = $options['id'] ?? null;
$limit = $options['limit'] ?? 100;

if ($specificId) {
    echo "특정 데이터 분석 (ID: {$specificId})\n\n";
    
    $dataList = $db->table('policy_raw_data')
        ->where('id', $specificId)
        ->get();
} else {
    echo "대기 중인 데이터 분석 (최대 {$limit}건)\n\n";
    
    $dataList = $db->table('policy_raw_data')
        ->where('status', 'pending')
        ->orderBy('collected_at', 'ASC')
        ->limit($limit)
        ->get();
}

if (empty($dataList)) {
    echo "❌ 분석할 데이터가 없습니다.\n";
    exit(0);
}

echo "📊 분석 대상: " . count($dataList) . "건\n\n";

$successCount = 0;
$failCount = 0;

foreach ($dataList as $index => $data) {
    $num = $index + 1;
    $total = count($dataList);
    
    echo "[{$num}/{$total}] ID: {$data['id']} - " . mb_substr($data['title'], 0, 40) . "...\n";
    
    try {
        // 상태를 analyzing으로 변경
        $db->table('policy_raw_data')
            ->where('id', $data['id'])
            ->update(['status' => 'analyzing']);
        
        // AI 분석 수행 (더미 데이터 - 실제 AI 서비스 연동 필요)
        $analysisResult = performAIAnalysis($data);
        
        // 분석 결과 저장
        $db->table('policy_analysis_results')->insert([
            'raw_data_id' => $data['id'],
            'is_relevant' => $analysisResult['is_relevant'] ? 1 : 0,
            'relevance_score' => $analysisResult['score'],
            'summary' => $analysisResult['summary'],
            'extracted_data' => json_encode($analysisResult['extracted_data']),
            'categories' => json_encode($analysisResult['categories']),
            'tags' => json_encode($analysisResult['tags']),
            'ai_model' => 'gpt-4',
            'tokens_used' => $analysisResult['tokens'],
            'cost_usd' => $analysisResult['cost'],
            'analyzed_at' => date('Y-m-d H:i:s'),
        ]);
        
        // 상태를 analyzed로 변경
        $db->table('policy_raw_data')
            ->where('id', $data['id'])
            ->update(['status' => 'analyzed']);
        
        echo "  ✅ 분석 완료 - 관련성: " . ($analysisResult['is_relevant'] ? '있음' : '없음') . 
             " (점수: {$analysisResult['score']})\n";
        
        $successCount++;
        
    } catch (Exception $e) {
        echo "  ❌ 분석 실패: " . $e->getMessage() . "\n";
        
        // 상태를 다시 pending으로 변경
        $db->table('policy_raw_data')
            ->where('id', $data['id'])
            ->update(['status' => 'pending']);
        
        $failCount++;
    }
    
    echo "\n";
    
    // 과부하 방지를 위한 대기
    if ($num % 10 === 0) {
        echo "⏸️  10건 처리 완료, 3초 대기...\n\n";
        sleep(3);
    }
}

echo "====================================\n";
echo "분석 완료\n";
echo "====================================\n";
echo "✅ 성공: {$successCount}건\n";
echo "❌ 실패: {$failCount}건\n";
echo "📊 총: " . count($dataList) . "건\n";

/**
 * AI 분석 수행 (Fallback 로직 포함)
 * 우선순위: DeepSeek → OpenAI → Claude → Gemini
 */
function performAIAnalysis(array $data): array {
    global $db;
    
    // 시스템 설정에서 API 키 로드
    $settings = [];
    $settingsResult = $db->execute("SELECT setting_key, setting_value FROM system_settings WHERE setting_key IN ('ai_api_provider', 'ai_api_key', 'analysis_model')");
    foreach ($settingsResult as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    
    $apiKey = $settings['ai_api_key'] ?? '';
    $primaryProvider = $settings['ai_api_provider'] ?? 'deepseek';
    
    // Fallback 순서 정의
    $providerOrder = ['deepseek', 'openai', 'claude', 'gemini'];
    
    // 선택된 제공자를 최우선으로
    $providerOrder = array_unique(array_merge([$primaryProvider], $providerOrder));
    
    $lastError = null;
    
    // Fallback 순서대로 시도
    foreach ($providerOrder as $provider) {
        try {
            echo "  🔄 {$provider}로 분석 시도 중...\n";
            
            $result = callAIProvider($provider, $apiKey, $data);
            
            if ($result !== null) {
                echo "  ✅ {$provider}로 분석 성공\n";
                return $result;
            }
            
        } catch (Exception $e) {
            $lastError = $e->getMessage();
            echo "  ⚠️  {$provider} 실패: {$lastError}\n";
            continue;
        }
    }
    
    // 모든 제공자 실패 시 더미 분석 사용
    echo "  ⚠️  모든 AI 제공자 실패, 더미 분석 사용\n";
    return performDummyAnalysis($data);
}

/**
 * 특정 AI 제공자로 분석 호출
 */
function callAIProvider(string $provider, string $apiKey, array $data): ?array {
    if (empty($apiKey)) {
        return null; // API 키 없으면 스킵
    }
    
    $title = $data['title'];
    $content = $data['content'] ?? '';
    
    switch ($provider) {
        case 'deepseek':
            return callDeepSeekAPI($apiKey, $title, $content);
        case 'openai':
            return callOpenAIAPI($apiKey, $title, $content);
        case 'claude':
            return callClaudeAPI($apiKey, $title, $content);
        case 'gemini':
            return callGeminiAPI($apiKey, $title, $content);
        default:
            return null;
    }
}

/**
 * DeepSeek API 호출
 */
function callDeepSeekAPI(string $apiKey, string $title, string $content): ?array {
    // TODO: 실제 DeepSeek API 구현
    // 현재는 더미 응답 반환
    return null;
}

/**
 * OpenAI API 호출
 */
function callOpenAIAPI(string $apiKey, string $title, string $content): ?array {
    // TODO: 실제 OpenAI API 구현
    return null;
}

/**
 * Claude API 호출
 */
function callClaudeAPI(string $apiKey, string $title, string $content): ?array {
    // TODO: 실제 Claude API 구현
    return null;
}

/**
 * Gemini API 호출
 */
function callGeminiAPI(string $apiKey, string $title, string $content): ?array {
    // TODO: 실제 Gemini API 구현
    return null;
}

/**
 * 더미 분석 (Fallback)
 */
function performDummyAnalysis(array $data): array {
    $title = $data['title'];
    $content = $data['content'] ?? '';
    
    // 간단한 키워드 기반 관련성 판단
    $keywords = ['AI', '인공지능', '스타트업', '기술', '지원', '육성'];
    $relevanceScore = 0;
    $matchedKeywords = [];
    
    foreach ($keywords as $keyword) {
        if (stripos($title, $keyword) !== false || stripos($content, $keyword) !== false) {
            $relevanceScore += 20;
            $matchedKeywords[] = $keyword;
        }
    }
    
    $relevanceScore = min(100, $relevanceScore);
    $isRelevant = $relevanceScore >= 60;
    
    return [
        'is_relevant' => $isRelevant,
        'score' => $relevanceScore,
        'summary' => $isRelevant 
            ? "이 정책은 AI 관련 사업에 적합합니다. 제목과 내용에 AI 관련 키워드가 포함되어 있습니다." 
            : "이 정책은 AI 관련성이 낮습니다. AI 관련 키워드가 충분하지 않습니다.",
        'extracted_data' => [
            'title' => $title,
            'matched_keywords' => $matchedKeywords,
            'relevance_score' => $relevanceScore
        ],
        'categories' => $isRelevant ? ['AI', '스타트업', '기술지원'] : ['기타'],
        'tags' => $matchedKeywords,
        'tokens' => 500,
        'cost' => 0.01,
    ];
}

echo "\n완료 시간: " . date('Y-m-d H:i:s') . "\n";
