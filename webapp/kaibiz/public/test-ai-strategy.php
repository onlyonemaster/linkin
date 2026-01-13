<?php
/**
 * AI 전략 생성 테스트 스크립트
 * 
 * Usage: php test-ai-strategy.php
 */

// 환경 변수 로드
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        if (strpos($line, '=') === false) {
            continue;
        }
        
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        
        if (!array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
        }
    }
}

// 애플리케이션 설정 로드
define('APP_PATH', __DIR__ . '/../app');
define('CONFIG_PATH', __DIR__ . '/../config');

// PSR-4 오토로더 (간이버전)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = APP_PATH . '/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

use App\Services\AIStrategyService;

echo "===========================================\n";
echo "AI vs CEO 경영대결 - AI 전략 생성 테스트\n";
echo "===========================================\n\n";

try {
    // AIStrategyService 초기화
    echo "[1/4] AIStrategyService 초기화 중...\n";
    $aiStrategy = new AIStrategyService();
    echo "✓ AIStrategyService 초기화 완료\n\n";
    
    // 라운드 ID (테스트용으로 1번 사용)
    $roundId = 1;
    
    // AI 전략이 이미 제출되었는지 확인
    echo "[2/4] AI 전략 제출 여부 확인 중...\n";
    $hasSubmitted = $aiStrategy->hasAIStrategySubmitted($roundId);
    
    if ($hasSubmitted) {
        echo "✓ 이미 AI 전략이 제출되어 있습니다.\n";
        echo "   기존 전략을 조회합니다...\n\n";
        
        $existingStrategy = $aiStrategy->getAIStrategy($roundId);
        
        echo "[4/4] 기존 AI 전략:\n";
        echo "---------------------------------------------\n";
        echo "전략 ID: " . $existingStrategy['id'] . "\n";
        echo "제출 시간: " . $existingStrategy['submitted_at'] . "\n";
        echo "상황 분석: " . mb_substr($existingStrategy['situation_analysis'], 0, 100) . "...\n";
        echo "핵심 전략: " . mb_substr($existingStrategy['core_strategy'], 0, 100) . "...\n";
        echo "---------------------------------------------\n\n";
        
        echo "✓ 테스트 완료!\n";
        echo "\n기존 전략이 있으므로 새로운 전략을 생성하지 않습니다.\n";
        echo "새 전략을 생성하려면 먼저 기존 전략을 삭제하세요:\n";
        echo "  mysql> DELETE FROM battle_strategies WHERE round_id = {$roundId} AND is_ai = 1;\n\n";
        
    } else {
        echo "✓ AI 전략이 아직 제출되지 않았습니다.\n\n";
        
        // AI 전략 자동 생성
        echo "[3/4] AI 전략 생성 중... (30초~1분 소요)\n";
        echo "  - DeepSeek API 호출 중...\n";
        
        $result = $aiStrategy->autoGenerateStrategyForRound($roundId);
        
        if ($result['success']) {
            echo "✓ AI 전략 생성 성공!\n\n";
            
            // 생성된 전략 정보 출력
            echo "[4/4] 생성된 AI 전략:\n";
            echo "---------------------------------------------\n";
            echo "전략 ID: " . $result['strategy_id'] . "\n";
            echo "스타일 태그: " . json_encode($result['strategy']['style_tags'] ?? []) . "\n\n";
            
            echo "상황 분석 (" . mb_strlen($result['strategy']['situation_analysis']) . "자):\n";
            echo mb_substr($result['strategy']['situation_analysis'], 0, 200) . "...\n\n";
            
            echo "핵심 전략 (" . mb_strlen($result['strategy']['core_strategy']) . "자):\n";
            echo mb_substr($result['strategy']['core_strategy'], 0, 200) . "...\n\n";
            
            echo "실행 계획 (" . mb_strlen($result['strategy']['action_plan']) . "자):\n";
            echo mb_substr($result['strategy']['action_plan'], 0, 200) . "...\n";
            echo "---------------------------------------------\n\n";
            
            echo "✓ 테스트 완료!\n";
            echo "\n웹 페이지에서 확인하세요:\n";
            echo "  https://kaiba.kiam.kr/battle\n";
            echo "  https://kaiba.kiam.kr/battle/vote\n\n";
            
        } else {
            echo "✗ AI 전략 생성 실패!\n";
            echo "  오류: " . $result['message'] . "\n\n";
        }
    }
    
} catch (Exception $e) {
    echo "✗ 오류 발생!\n";
    echo "  " . $e->getMessage() . "\n";
    echo "  파일: " . $e->getFile() . ":" . $e->getLine() . "\n\n";
}

echo "===========================================\n";
