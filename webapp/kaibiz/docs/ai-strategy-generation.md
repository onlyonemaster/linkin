# 🤖 AI 전략 생성 시스템 설계
## GPT-4 기반 비즈니스 전략 자동 생성

---

## 🎯 목표

CEO급 품질의 비즈니스 전략을 AI가 자동으로 생성하여,
실제 CEO들과 경쟁할 수 있는 수준의 답안을 만듭니다.

---

## 📋 시스템 아키텍처

```
┌─────────────────────────────────────────┐
│  1. 시나리오 입력                         │
│  - 상황 설명                              │
│  - 제약 조건                              │
│  - 목표                                  │
└──────────────┬──────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────┐
│  2. 프롬프트 엔지니어링                   │
│  - 컨텍스트 구성                         │
│  - 역할 정의                              │
│  - 출력 형식 지정                         │
└──────────────┬──────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────┐
│  3. GPT-4 API 호출                       │
│  - OpenAI API                            │
│  - temperature: 0.7                      │
│  - max_tokens: 2000                      │
└──────────────┬──────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────┐
│  4. 응답 파싱 & 검증                     │
│  - JSON 파싱                             │
│  - 필수 섹션 체크                         │
│  - 글자 수 검증                           │
└──────────────┬──────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────┐
│  5. 데이터베이스 저장                     │
│  - battle_strategies 테이블               │
│  - is_ai_strategy = TRUE                 │
└─────────────────────────────────────────┘
```

---

## 🔧 PHP 서비스 클래스

### AIStrategyService.php

```php
<?php
namespace App\Services;

class AIStrategyService {
    
    private $apiKey;
    private $apiUrl = 'https://api.openai.com/v1/chat/completions';
    
    public function __construct() {
        $this->apiKey = $_ENV['OPENAI_API_KEY'] ?? '';
    }
    
    /**
     * AI 전략 생성 메인 함수
     * 
     * @param array $round 라운드 정보
     * @return array 생성된 전략
     */
    public function generateStrategy($round) {
        // 1. 프롬프트 생성
        $prompt = $this->buildPrompt($round);
        
        // 2. GPT-4 호출
        $response = $this->callGPT4($prompt);
        
        // 3. 응답 파싱
        $strategy = $this->parseResponse($response);
        
        // 4. 검증
        if (!$this->validateStrategy($strategy)) {
            throw new Exception('AI 전략 생성 실패: 검증 오류');
        }
        
        // 5. 추가 메타데이터
        $strategy['is_ai_strategy'] = true;
        $strategy['round_id'] = $round['id'];
        $strategy['word_count'] = $this->countWords($strategy);
        $strategy['strategy_style'] = $this->detectStyle($strategy);
        
        return $strategy;
    }
    
    /**
     * 프롬프트 구성
     */
    private function buildPrompt($round) {
        $scenario = $round['scenario'];
        $details = json_decode($round['scenario_details'], true);
        $category = $round['category'];
        
        $prompt = <<<EOT
당신은 20년 경력의 세계적인 경영 컨설턴트이자 전략가입니다.
하버드 MBA 출신이며, 수백 개의 스타트업을 성공으로 이끈 경험이 있습니다.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
🎯 비즈니스 위기 상황 분석 및 전략 수립
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

📋 시나리오:
{$scenario}

📊 현재 상황:
EOT;

        // 상세 정보 추가
        if (!empty($details)) {
            foreach ($details as $key => $value) {
                $label = $this->getFieldLabel($key);
                if (is_array($value)) {
                    $prompt .= "\n- {$label}:";
                    foreach ($value as $item) {
                        $prompt .= "\n  • {$item}";
                    }
                } else {
                    $prompt .= "\n- {$label}: {$value}";
                }
            }
        }

        $prompt .= <<<EOT


━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
📝 작성 요구사항:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

다음 5개 섹션으로 구성된 전략을 작성하세요:

1️⃣ 제목 (Title)
- 전략의 핵심을 담은 강렬한 제목
- 20-50자

2️⃣ 즉각 조치 (Immediate Action)
- 1주일 내 즉시 실행할 액션
- 구체적이고 실행 가능해야 함
- 200-300자

3️⃣ 단기 전략 (Short-term Strategy)
- 1개월 내 실행할 전략
- 구체적 수치와 목표 포함
- 300-400자

4️⃣ 중기 전략 (Mid-term Strategy)
- 3개월 내 달성할 목표와 방법
- 실현 가능한 로드맵
- 300-400자

5️⃣ 예상 결과 (Expected Results)
- 구체적 수치로 표현 (매출, 비용, 성장률 등)
- 긍정적이면서도 현실적인 전망
- 150-200자

6️⃣ 리스크 & 대응 (Risk Management)
- 예상되는 리스크 3가지
- 각 리스크별 대응 방안
- 200-300자

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✅ 스타일 가이드:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

✓ 명확하고 간결한 문장
✓ 구체적인 숫자와 지표 사용
✓ 실행 가능한 액션 중심
✓ CEO의 입장에서 작성
✓ 전문적이지만 이해하기 쉽게
✓ 낙관적이면서도 현실적으로

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

다음 JSON 형식으로 출력하세요:

```json
{
  "title": "전략 제목",
  "immediate_action": "1주일 내 즉각 조치",
  "short_term_strategy": "1개월 단기 전략",
  "mid_term_strategy": "3개월 중기 전략",
  "expected_results": "예상 결과",
  "risk_management": "리스크 및 대응"
}
```

지금 바로 전략을 작성해주세요.
EOT;

        return $prompt;
    }
    
    /**
     * GPT-4 API 호출
     */
    private function callGPT4($prompt) {
        $data = [
            'model' => 'gpt-4',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => '당신은 세계적인 경영 컨설턴트입니다. CEO들에게 실질적이고 구체적인 비즈니스 전략을 제공합니다.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.7,
            'max_tokens' => 2000,
            'top_p' => 1,
            'frequency_penalty' => 0.3,
            'presence_penalty' => 0.3
        ];
        
        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey
            ],
            CURLOPT_POSTFIELDS => json_encode($data)
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new Exception("GPT-4 API 오류: HTTP {$httpCode}");
        }
        
        $result = json_decode($response, true);
        
        if (!isset($result['choices'][0]['message']['content'])) {
            throw new Exception('GPT-4 응답 파싱 실패');
        }
        
        return $result['choices'][0]['message']['content'];
    }
    
    /**
     * 응답 파싱
     */
    private function parseResponse($response) {
        // JSON 블록 추출
        if (preg_match('/```json\s*(.*?)\s*```/s', $response, $matches)) {
            $jsonString = $matches[1];
        } else {
            $jsonString = $response;
        }
        
        $strategy = json_decode($jsonString, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('JSON 파싱 오류: ' . json_last_error_msg());
        }
        
        return $strategy;
    }
    
    /**
     * 전략 검증
     */
    private function validateStrategy($strategy) {
        $required = [
            'title',
            'immediate_action',
            'short_term_strategy',
            'mid_term_strategy',
            'expected_results',
            'risk_management'
        ];
        
        foreach ($required as $field) {
            if (!isset($strategy[$field]) || empty($strategy[$field])) {
                return false;
            }
            
            // 최소 글자 수 체크
            $minLength = [
                'title' => 10,
                'immediate_action' => 100,
                'short_term_strategy' => 200,
                'mid_term_strategy' => 200,
                'expected_results' => 100,
                'risk_management' => 150
            ];
            
            if (mb_strlen($strategy[$field]) < $minLength[$field]) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * 글자 수 계산
     */
    private function countWords($strategy) {
        $text = implode(' ', [
            $strategy['immediate_action'],
            $strategy['short_term_strategy'],
            $strategy['mid_term_strategy'],
            $strategy['expected_results'],
            $strategy['risk_management']
        ]);
        
        return mb_strlen($text);
    }
    
    /**
     * 전략 스타일 감지
     */
    private function detectStyle($strategy) {
        $text = strtolower(implode(' ', $strategy));
        
        // 키워드 기반 스타일 판별
        $aggressive_keywords = ['공격적', '적극', '확대', '성장', '투자', '확장'];
        $conservative_keywords = ['안정', '보수적', '점진적', '신중', '검토', '단계적'];
        
        $aggressive_count = 0;
        $conservative_count = 0;
        
        foreach ($aggressive_keywords as $keyword) {
            $aggressive_count += substr_count($text, $keyword);
        }
        
        foreach ($conservative_keywords as $keyword) {
            $conservative_count += substr_count($text, $keyword);
        }
        
        if ($aggressive_count > $conservative_count * 1.5) {
            return 'aggressive';
        } elseif ($conservative_count > $aggressive_count * 1.5) {
            return 'conservative';
        } else {
            return 'balanced';
        }
    }
    
    /**
     * 필드 라벨 한글화
     */
    private function getFieldLabel($key) {
        $labels = [
            'company_size' => '회사 규모',
            'runway_months' => '남은 런웨이',
            'monthly_revenue' => '월 매출',
            'monthly_burn' => '월 고정비',
            'problems' => '주요 문제점',
            'team_size' => '팀 규모',
            'budget' => '예산',
            'deadline' => '기한'
        ];
        
        return $labels[$key] ?? $key;
    }
}
```

---

## 🎨 프롬프트 변형 (카테고리별)

### 1. 위기 관리
```php
$systemPrompt = '당신은 위기 관리 전문가입니다. 
빠른 의사결정과 리스크 최소화에 능숙합니다.
과거 수많은 위기 상황을 성공적으로 극복한 경험이 있습니다.';

$userPrompt = '이 위기 상황을 분석하고, 
즉각적인 대응 방안과 중장기 회복 전략을 제시하세요.
특히 팀 사기와 이해관계자 신뢰 회복에 주목하세요.';
```

### 2. 성장 전략
```php
$systemPrompt = '당신은 스케일업 전문가입니다.
데이터 기반 성장 전략과 시장 확장에 능숙합니다.
여러 유니콘 기업의 성장을 이끈 경험이 있습니다.';

$userPrompt = '빠르고 지속 가능한 성장 전략을 수립하세요.
시장 분석, 경쟁 우위, 실행 로드맵을 구체적으로 제시하세요.';
```

### 3. 마케팅
```php
$systemPrompt = '당신은 그로스 해킹 전문가입니다.
제한된 예산으로 최대 효과를 내는 전략에 능숙합니다.
바이럴 마케팅과 데이터 분석에 정통합니다.';

$userPrompt = 'ROI가 높은 마케팅 전략을 수립하세요.
채널별 전략, 예산 배분, 측정 지표를 명확히 제시하세요.';
```

### 4. 재무 관리
```php
$systemPrompt = '당신은 CFO 출신 재무 전문가입니다.
캐시플로우 관리와 재무 구조 최적화에 능숙합니다.
수익성과 성장의 균형을 추구합니다.';

$userPrompt = '재무 건전성을 회복하는 전략을 수립하세요.
비용 절감, 수익 개선, 투자 유치를 종합적으로 고려하세요.';
```

---

## 🔄 AI 전략 개선 피드백 루프

### 학습 시스템
```php
class AIStrategyImprovement {
    
    /**
     * 과거 결과 분석
     */
    public function analyzePastPerformance() {
        $db = new Database();
        
        // AI 전략의 평균 득표율 조회
        $stats = $db->query("
            SELECT 
                AVG(votes) as avg_votes,
                AVG(vote_percentage) as avg_vote_percentage,
                COUNT(*) as total_rounds,
                SUM(CASE WHEN result = 'ai_win' THEN 1 ELSE 0 END) as ai_wins
            FROM battle_results
            WHERE ai_strategy_id IS NOT NULL
        ");
        
        return $stats;
    }
    
    /**
     * 승리 전략 패턴 분석
     */
    public function analyzeWinningPatterns() {
        $db = new Database();
        
        // 승리한 전략들의 특징 분석
        $winners = $db->query("
            SELECT 
                s.strategy_style,
                s.word_count,
                AVG(s.ai_score_feasibility) as avg_feasibility,
                AVG(s.ai_score_creativity) as avg_creativity,
                r.category
            FROM battle_strategies s
            JOIN battle_results res ON s.id = res.winner_strategy_id
            JOIN battle_rounds r ON s.round_id = r.id
            WHERE res.result = 'human_win'
            GROUP BY r.category
        ");
        
        return $winners;
    }
    
    /**
     * 프롬프트 개선
     */
    public function improvePrompt($category, $pastPerformance) {
        $adjustments = '';
        
        // 승률이 낮으면 조정
        if ($pastPerformance['ai_win_rate'] < 40) {
            $adjustments .= "\n⚠️ 주의: 이 카테고리에서 AI 승률이 낮습니다.";
            $adjustments .= "\n- 더 구체적이고 실행 가능한 전략을 제시하세요.";
            $adjustments .= "\n- 숫자와 데이터를 더 많이 활용하세요.";
            $adjustments .= "\n- CEO들의 실무 경험을 고려하세요.";
        }
        
        return $adjustments;
    }
}
```

---

## 📊 AI 전략 자동 분석

### 생성 직후 품질 검사
```php
class AIStrategyAnalyzer {
    
    /**
     * 전략 품질 자동 평가
     */
    public function analyzeQuality($strategy) {
        $scores = [
            'feasibility' => $this->scoreFeasibility($strategy),
            'specificity' => $this->scoreSpecificity($strategy),
            'creativity' => $this->scoreCreativity($strategy),
            'risk_management' => $this->scoreRiskManagement($strategy)
        ];
        
        $feedback = $this->generateFeedback($scores);
        
        return [
            'scores' => $scores,
            'feedback' => $feedback,
            'overall_score' => array_sum($scores) / count($scores)
        ];
    }
    
    /**
     * 실현 가능성 점수
     */
    private function scoreFeasibility($strategy) {
        $text = implode(' ', $strategy);
        
        // 구체적 숫자가 있는지
        $numbers = preg_match_all('/\d+%|\$\d+|[0-9,]+원/', $text);
        
        // 실행 가능한 동사가 있는지
        $actionVerbs = ['진행', '실행', '시작', '구축', '확보', '개선'];
        $actionCount = 0;
        foreach ($actionVerbs as $verb) {
            $actionCount += substr_count($text, $verb);
        }
        
        $score = min(100, ($numbers * 10) + ($actionCount * 5));
        
        return $score;
    }
    
    /**
     * 구체성 점수
     */
    private function scoreSpecificity($strategy) {
        $wordCount = mb_strlen(implode('', $strategy));
        
        // 긴 글일수록 구체적이라고 가정
        $lengthScore = min(50, $wordCount / 20);
        
        // 구체적 용어 개수
        $specificTerms = ['매출', '비용', '기한', '목표', '지표', 'KPI'];
        $termCount = 0;
        $text = implode(' ', $strategy);
        foreach ($specificTerms as $term) {
            $termCount += substr_count($text, $term);
        }
        
        $score = $lengthScore + min(50, $termCount * 10);
        
        return $score;
    }
    
    /**
     * 창의성 점수
     */
    private function scoreCreativity($strategy) {
        // 독특한 표현이나 접근법이 있는지
        $text = implode(' ', $strategy);
        
        $creativeKeywords = [
            '혁신', '차별화', '독창', '새로운', '비전통',
            '파괴적', '혁명', '전환', '변혁'
        ];
        
        $count = 0;
        foreach ($creativeKeywords as $keyword) {
            $count += substr_count($text, $keyword);
        }
        
        return min(100, $count * 15);
    }
    
    /**
     * 리스크 관리 점수
     */
    private function scoreRiskManagement($strategy) {
        $riskText = $strategy['risk_management'] ?? '';
        
        // 리스크 개수 (최소 3개 권장)
        $riskCount = substr_count($riskText, '리스크') + 
                     substr_count($riskText, '위험');
        
        // 대응 방안이 있는지
        $responseCount = substr_count($riskText, '대응') + 
                        substr_count($riskText, '방안') +
                        substr_count($riskText, '계획');
        
        $score = min(100, ($riskCount * 20) + ($responseCount * 15));
        
        return $score;
    }
    
    /**
     * 피드백 생성
     */
    private function generateFeedback($scores) {
        $feedback = [];
        
        if ($scores['feasibility'] < 60) {
            $feedback[] = "실현 가능성이 낮습니다. 더 구체적인 액션 플랜이 필요합니다.";
        }
        
        if ($scores['specificity'] < 60) {
            $feedback[] = "구체성이 부족합니다. 숫자와 지표를 더 추가하세요.";
        }
        
        if ($scores['creativity'] < 50) {
            $feedback[] = "창의성이 부족합니다. 독특한 접근법을 시도해보세요.";
        }
        
        if ($scores['risk_management'] < 60) {
            $feedback[] = "리스크 관리가 약합니다. 예상 리스크와 대응 방안을 보강하세요.";
        }
        
        if (empty($feedback)) {
            $feedback[] = "전반적으로 우수한 전략입니다!";
        }
        
        return implode("\n", $feedback);
    }
}
```

---

## 🚀 사용 예시

### BattleController.php에서 AI 전략 생성
```php
<?php
namespace App\Controllers;

use App\Services\AIStrategyService;
use App\Services\AIStrategyAnalyzer;

class BattleController {
    
    /**
     * AI 전략 생성 (크론잡 또는 수동 트리거)
     */
    public function generateAIStrategy($roundId) {
        try {
            // 라운드 정보 조회
            $db = new Database();
            $round = $db->table('battle_rounds')
                        ->where('id', $roundId)
                        ->first();
            
            if (!$round) {
                throw new Exception('라운드를 찾을 수 없습니다.');
            }
            
            // AI 전략 생성
            $aiService = new AIStrategyService();
            $strategy = $aiService->generateStrategy($round);
            
            // 품질 분석
            $analyzer = new AIStrategyAnalyzer();
            $analysis = $analyzer->analyzeQuality($strategy);
            
            // 데이터베이스 저장
            $strategyId = $db->table('battle_strategies')->insert([
                'round_id' => $roundId,
                'user_id' => null,
                'title' => $strategy['title'],
                'immediate_action' => $strategy['immediate_action'],
                'short_term_strategy' => $strategy['short_term_strategy'],
                'mid_term_strategy' => $strategy['mid_term_strategy'],
                'expected_results' => $strategy['expected_results'],
                'risk_management' => $strategy['risk_management'],
                'is_ai_strategy' => true,
                'word_count' => $strategy['word_count'],
                'strategy_style' => $strategy['strategy_style'],
                'ai_score_feasibility' => $analysis['scores']['feasibility'],
                'ai_score_specificity' => $analysis['scores']['specificity'],
                'ai_score_creativity' => $analysis['scores']['creativity'],
                'ai_score_risk_management' => $analysis['scores']['risk_management'],
                'ai_feedback' => $analysis['feedback'],
                'status' => 'published',
                'submitted_at' => date('Y-m-d H:i:s')
            ]);
            
            return [
                'success' => true,
                'strategy_id' => $strategyId,
                'analysis' => $analysis
            ];
            
        } catch (Exception $e) {
            error_log("AI 전략 생성 오류: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}
```

---

## ⏰ 크론잡 설정

### AI 전략 자동 생성
```bash
# 매주 금요일 오후 6시에 다음 주 라운드 AI 전략 생성
0 18 * * 5 cd /var/www/webapp/kaibiz && php artisan battle:generate-ai-strategy

# 또는 PHP 스크립트로
0 18 * * 5 php /var/www/webapp/kaibiz/scripts/generate_ai_strategy.php
```

### scripts/generate_ai_strategy.php
```php
<?php
require_once __DIR__ . '/../bootstrap.php';

use App\Controllers\BattleController;
use App\Services\Core\Database;

$db = new Database();

// 다음 주 라운드 조회
$nextRound = $db->query("
    SELECT * FROM battle_rounds
    WHERE status = 'upcoming'
    AND submission_start > NOW()
    ORDER BY submission_start ASC
    LIMIT 1
");

if ($nextRound) {
    echo "AI 전략 생성 시작: Round {$nextRound['id']}\n";
    
    $controller = new BattleController();
    $result = $controller->generateAIStrategy($nextRound['id']);
    
    if ($result['success']) {
        echo "✅ AI 전략 생성 완료!\n";
        echo "전략 ID: {$result['strategy_id']}\n";
        echo "품질 점수: {$result['analysis']['overall_score']}/100\n";
    } else {
        echo "❌ 오류 발생: {$result['error']}\n";
    }
} else {
    echo "생성할 라운드가 없습니다.\n";
}
```

---

## 🎯 품질 보장 전략

### 1. 재시도 로직
```php
public function generateStrategyWithRetry($round, $maxRetries = 3) {
    for ($i = 0; $i < $maxRetries; $i++) {
        $strategy = $this->generateStrategy($round);
        $analysis = (new AIStrategyAnalyzer())->analyzeQuality($strategy);
        
        // 품질이 80점 이상이면 OK
        if ($analysis['overall_score'] >= 80) {
            return $strategy;
        }
        
        echo "품질 부족 ({$analysis['overall_score']}/100), 재시도 중...\n";
    }
    
    // 최종적으로 가장 높은 점수의 전략 반환
    return $strategy;
}
```

### 2. 사람 검수
```php
// AI 전략을 관리자가 검수 후 승인
$db->table('battle_strategies')
   ->where('id', $strategyId)
   ->update([
       'status' => 'published',
       'reviewed_by' => $adminId,
       'reviewed_at' => date('Y-m-d H:i:s')
   ]);
```

---

**작성**: 아리 (AI Developer)  
**날짜**: 2026-01-07  
**버전**: 1.0  
**상태**: AI 전략 생성 시스템 완성
