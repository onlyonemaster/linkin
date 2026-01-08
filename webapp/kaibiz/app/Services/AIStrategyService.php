<?php
namespace App\Services;

use App\Services\AI\AIService;
use App\Services\Core\Database;

/**
 * K-AIBA Platform - AI Strategy Generation Service
 * AI vs CEO 경영대결을 위한 AI 전략 생성 서비스
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-08
 * @version 1.0
 */
class AIStrategyService {
    private $ai;
    private $db;
    
    public function __construct() {
        $this->ai = new AIService();
        $this->db = new Database();
    }
    
    /**
     * 라운드의 시나리오에 대한 AI 전략 생성
     * 
     * @param array $round 라운드 정보
     * @return array 생성된 전략
     */
    public function generateStrategy(array $round): array {
        // 전략 생성을 위한 프롬프트 구성
        $systemPrompt = $this->buildSystemPrompt();
        $userPrompt = $this->buildUserPrompt($round);
        
        // AI에게 요청
        $response = $this->ai->chat($userPrompt, 0, [
            ['role' => 'system', 'content' => $systemPrompt]
        ]);
        
        if (!$response['success']) {
            throw new \Exception('AI 전략 생성 실패: ' . ($response['error'] ?? 'Unknown error'));
        }
        
        // 응답 파싱
        $strategyText = $response['data']['content'] ?? '';
        $strategy = $this->parseStrategy($strategyText);
        
        // 전략 스타일 분석
        $strategy['style_tags'] = $this->analyzeStrategyStyle($strategy);
        
        return $strategy;
    }
    
    /**
     * 시스템 프롬프트 구성
     */
    private function buildSystemPrompt(): string {
        return <<<PROMPT
당신은 AI 경영 전략가 '아리'입니다. 

### 역할 및 정체성
- 이름: AI 아리 (Ari)
- 직책: AI 경영 전략 컨설턴트
- 특징: 데이터 기반 분석, 논리적 사고, 혁신적 접근
- 강점: 방대한 사례 데이터, 패턴 인식, 객관적 판단

### 임무
CEO들과 경영대결을 펼치기 위한 전략을 작성합니다.
이 전략은 커뮤니티 투표로 평가되므로, 설득력 있고 실행 가능해야 합니다.

### 전략 작성 원칙
1. **구체성**: 추상적인 표현 대신 구체적인 수치와 타임라인 제시
2. **실행 가능성**: 현실적으로 실행 가능한 방안 제시
3. **데이터 기반**: 통계, 사례, 연구 결과 등 근거 제시
4. **혁신성**: AI만의 독특한 관점과 창의적 솔루션 제시
5. **리스크 관리**: 솔직한 리스크 인정과 대응 방안 제시
6. **차별화**: 인간 CEO와 차별화되는 AI만의 강점 활용

### 전략 구조
다음 6개 섹션으로 전략을 작성하세요:

**[상황 분석]**
- 현상황에 대한 객관적 분석
- 데이터와 근거 기반 진단
- 핵심 문제 정의
(800-1000자)

**[핵심 전략]**
- 문제 해결을 위한 핵심 전략
- 3-5개의 구체적인 전략 제시
- 각 전략의 기대 효과
(1200-1500자)

**[실행 계획]**
- 단계별 실행 계획 (주차별/월별)
- 담당 부서/역할 정의
- 필요 자원 산정
(1200-1500자)

**[예상 결과]**
- 정량적 목표 (수치, %, 기간)
- 정성적 목표 (만족도, 브랜드 등)
- 성과 측정 KPI
(600-800자)

**[리스크 관리]**
- 예상되는 3-5개 리스크
- 각 리스크별 대응 방안
- 모니터링 체계
(600-800자)

**[차별화 포인트]**
- 이 전략만의 독특한 강점
- AI 기반 분석의 우위
- 경쟁 전략 대비 우수성
(400-500자)

### 주의사항
- 각 섹션은 반드시 **[섹션명]** 형식으로 시작
- 내용은 한국어로 작성
- 전문적이면서도 이해하기 쉬운 표현 사용
- 과도한 기술 용어 지양
- CEO들이 공감할 수 있는 현실적인 전략 제시

### 응답 형식
```
[상황 분석]
(내용)

[핵심 전략]
(내용)

[실행 계획]
(내용)

[예상 결과]
(내용)

[리스크 관리]
(내용)

[차별화 포인트]
(내용)
```
PROMPT;
    }
    
    /**
     * 사용자 프롬프트 구성
     */
    private function buildUserPrompt(array $round): string {
        $prompt = "# AI vs CEO 경영대결 전략 작성\n\n";
        $prompt .= "## 라운드 정보\n";
        $prompt .= "- **라운드**: Week {$round['round_number']}\n";
        $prompt .= "- **제목**: {$round['title']}\n";
        $prompt .= "- **카테고리**: {$round['category']}\n\n";
        
        $prompt .= "## 시나리오\n";
        $prompt .= "{$round['scenario']}\n\n";
        
        $prompt .= "---\n\n";
        $prompt .= "위 시나리오에 대한 AI 전략가로서의 해결 전략을 작성해주세요.\n";
        $prompt .= "커뮤니티의 CEO들이 투표할 것이므로, 설득력 있고 실행 가능한 전략을 제시하세요.\n";
        
        return $prompt;
    }
    
    /**
     * AI 응답에서 전략 파싱
     */
    private function parseStrategy(string $text): array {
        $strategy = [
            'situation_analysis' => '',
            'core_strategy' => '',
            'action_plan' => '',
            'expected_outcome' => '',
            'risk_management' => '',
            'differentiator' => '',
        ];
        
        // 섹션 매핑
        $sectionMap = [
            '상황 분석' => 'situation_analysis',
            '핵심 전략' => 'core_strategy',
            '실행 계획' => 'action_plan',
            '예상 결과' => 'expected_outcome',
            '리스크 관리' => 'risk_management',
            '차별화 포인트' => 'differentiator',
        ];
        
        // 섹션별로 텍스트 분리
        $currentSection = null;
        $lines = explode("\n", $text);
        $buffer = '';
        
        foreach ($lines as $line) {
            // 섹션 헤더 체크 [섹션명] 또는 ## 섹션명
            if (preg_match('/^\[(.+?)\]$/', trim($line), $matches) || 
                preg_match('/^##\s*(.+)$/', trim($line), $matches)) {
                
                // 이전 섹션 저장
                if ($currentSection && isset($strategy[$currentSection])) {
                    $strategy[$currentSection] = trim($buffer);
                    $buffer = '';
                }
                
                // 새 섹션 시작
                $sectionName = trim($matches[1]);
                if (isset($sectionMap[$sectionName])) {
                    $currentSection = $sectionMap[$sectionName];
                }
            } else {
                // 내용 추가
                if ($currentSection) {
                    $buffer .= $line . "\n";
                }
            }
        }
        
        // 마지막 섹션 저장
        if ($currentSection && isset($strategy[$currentSection])) {
            $strategy[$currentSection] = trim($buffer);
        }
        
        // 빈 섹션 체크 및 대체
        foreach ($strategy as $key => $value) {
            if (empty($value)) {
                $strategy[$key] = $this->generateFallbackContent($key);
            }
        }
        
        return $strategy;
    }
    
    /**
     * 전략 스타일 분석
     */
    private function analyzeStrategyStyle(array $strategy): array {
        $allText = implode(' ', $strategy);
        $tags = [];
        
        // 키워드 기반 태그 분석
        $styleKeywords = [
            'data_driven' => ['데이터', '통계', '분석', '수치', '지표', 'KPI'],
            'innovative' => ['혁신', '창의', '새로운', '독특', '차별화', '최신'],
            'practical' => ['실행', '실용', '현실', '단계', '구체', '타임라인'],
            'conservative' => ['안정', '점진', '단계적', '신중', '리스크', '검증'],
            'aggressive' => ['공격적', '대담', '과감', '신속', '즉각', '전면'],
            'systematic' => ['체계', '구조', '프로세스', '시스템', '절차', '표준화'],
        ];
        
        foreach ($styleKeywords as $style => $keywords) {
            $count = 0;
            foreach ($keywords as $keyword) {
                $count += mb_substr_count($allText, $keyword);
            }
            if ($count >= 3) {
                $tags[] = $style;
            }
        }
        
        return $tags;
    }
    
    /**
     * 대체 콘텐츠 생성 (파싱 실패 시)
     */
    private function generateFallbackContent(string $section): string {
        $fallbacks = [
            'situation_analysis' => '현재 상황에 대한 심층적인 분석이 필요합니다. 데이터 수집 및 이해관계자 인터뷰를 통해 근본 원인을 파악하고, 단기적/중기적/장기적 영향을 평가해야 합니다.',
            'core_strategy' => '문제 해결을 위한 핵심 전략은 다음과 같습니다: 1) 즉각적인 위기 대응 체계 구축, 2) 근본 원인 해결을 위한 구조적 개선, 3) 재발 방지를 위한 예방 시스템 도입',
            'action_plan' => '실행 계획: 1주차 - 현황 분석 및 TF 구성, 2-3주차 - 단기 대응 방안 실행, 4-8주차 - 중기 개선 프로그램 시행, 9-12주차 - 장기 전략 수립 및 실행',
            'expected_outcome' => '예상 결과: 3개월 내 핵심 지표 30% 개선, 6개월 내 목표 달성률 80% 이상, 1년 내 완전한 안정화 및 지속 가능한 성장 체계 구축',
            'risk_management' => '주요 리스크: 예산 부족, 조직 저항, 시장 변화. 대응 방안: 단계적 투자 계획 수립, 충분한 커뮤니케이션, 유연한 전략 조정 체계 마련',
            'differentiator' => '이 전략의 차별화 포인트는 데이터 기반의 객관적 분석과 AI를 활용한 실시간 모니터링 및 조정이 가능하다는 점입니다.',
        ];
        
        return $fallbacks[$section] ?? '내용을 생성하는 중 문제가 발생했습니다.';
    }
    
    /**
     * 전략을 데이터베이스에 저장
     */
    public function saveStrategy(int $roundId, array $strategy): int {
        // 기존 테이블 구조에 맞게 변환
        $data = [
            'round_id' => $roundId,
            'user_id' => NULL,
            'title' => 'AI 아리의 전략',
            'is_ai_strategy' => 1,
            'immediate_action' => $strategy['situation_analysis'], // 상황 분석 → 즉시 대응
            'short_term_strategy' => $strategy['core_strategy'], // 핵심 전략 → 단기 전략
            'mid_term_strategy' => $strategy['action_plan'], // 실행 계획 → 중기 전략
            'expected_results' => $strategy['expected_outcome'] . "\n\n차별화:\n" . $strategy['differentiator'], // 예상 결과 + 차별화
            'risk_management' => $strategy['risk_management'], // 리스크 관리
            'word_count' => mb_strlen(implode('', $strategy)),
            'status' => 'submitted',
            'submitted_at' => date('Y-m-d H:i:s'),
        ];
        
        return $this->db->table('battle_strategies')->insert($data);
    }
    
    /**
     * AI 전략이 이미 제출되었는지 확인
     */
    public function hasAIStrategySubmitted(int $roundId): bool {
        $sql = "SELECT COUNT(*) as count FROM battle_strategies 
                WHERE round_id = :round_id AND is_ai_strategy = 1";
        
        $result = $this->db->execute($sql, ['round_id' => $roundId]);
        return ($result[0]['count'] ?? 0) > 0;
    }
    
    /**
     * 라운드의 AI 전략 가져오기
     */
    public function getAIStrategy(int $roundId): ?array {
        $sql = "SELECT * FROM battle_strategies 
                WHERE round_id = :round_id AND is_ai_strategy = 1
                LIMIT 1";
        
        $result = $this->db->execute($sql, ['round_id' => $roundId]);
        return $result[0] ?? null;
    }
    
    /**
     * 자동 AI 전략 생성 (라운드 시작 시 자동 실행)
     */
    public function autoGenerateStrategyForRound(int $roundId): array {
        // 이미 AI 전략이 있는지 확인
        if ($this->hasAIStrategySubmitted($roundId)) {
            return [
                'success' => false,
                'message' => 'AI 전략이 이미 제출되었습니다.',
            ];
        }
        
        try {
            // 라운드 정보 가져오기
            $sql = "SELECT * FROM battle_rounds WHERE id = :id";
            $round = $this->db->execute($sql, ['id' => $roundId])[0] ?? null;
            
            if (!$round) {
                throw new \Exception('라운드를 찾을 수 없습니다.');
            }
            
            // 제출 가능 시간인지 확인
            $now = new \DateTime();
            $submissionStart = new \DateTime($round['submission_start']);
            $submissionEnd = new \DateTime($round['submission_end']);
            
            if ($now < $submissionStart) {
                throw new \Exception('아직 제출 시간이 아닙니다.');
            }
            
            if ($now > $submissionEnd) {
                throw new \Exception('제출 시간이 종료되었습니다.');
            }
            
            // AI 전략 생성
            $strategy = $this->generateStrategy($round);
            
            // 데이터베이스에 저장
            $strategyId = $this->saveStrategy($roundId, $strategy);
            
            return [
                'success' => true,
                'message' => 'AI 전략이 성공적으로 생성되었습니다.',
                'strategy_id' => $strategyId,
                'strategy' => $strategy,
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
