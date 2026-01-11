<?php
namespace App\Services;

/**
 * 정책사업 AI 분야 분류기 (DeepSeek API 사용)
 * 
 * @author 아리
 * @version 1.0
 * @date 2026-01-12
 */
class PolicyCategoryClassifier {
    
    private $apiKey;
    private $apiEndpoint = 'https://api.deepseek.com/v1/chat/completions';
    private $model = 'deepseek-chat';
    
    private $categories = [
        '창업지원' => '창업, 스타트업, 신규사업, 사업화, 기업설립',
        '자금지원' => '융자, 대출, 투자, 자금, 보조금, 지원금',
        'R&D/기술개발' => '연구개발, R&D, 기술개발, 특허, 신기술',
        '인력양성/교육' => '교육, 인력, 양성, 훈련, 연수, 역량강화',
        '판로지원/마케팅' => '판로, 마케팅, 홍보, 수출, 해외진출',
        '시설/공간' => '사무공간, 인큐베이터, 시설, 공간, 입주',
        '컨설팅/멘토링' => '컨설팅, 멘토링, 자문, 코칭',
        '세제혜택' => '세금, 세제, 감면, 공제',
        '글로벌진출' => '해외진출, 글로벌, 수출, 해외',
        '기타' => '기타 정책사업'
    ];
    
    public function __construct() {
        $this->apiKey = getenv('DEEPSEEK_API_KEY') ?: '';
        
        if (empty($this->apiKey)) {
            error_log('[PolicyCategoryClassifier] DEEPSEEK_API_KEY가 설정되지 않았습니다.');
        }
    }
    
    /**
     * 정책 제목과 내용을 분석하여 분야 분류
     * 
     * @param string $title 정책 제목
     * @param string $content 정책 내용
     * @return array ['categories' => [분야배열], 'confidence' => 신뢰도]
     */
    public function classify(string $title, string $content): array {
        // API 키가 없으면 키워드 기반 분류 사용
        if (empty($this->apiKey)) {
            return $this->classifyByKeyword($title, $content);
        }
        
        try {
            return $this->classifyWithDeepSeek($title, $content);
        } catch (\Exception $e) {
            error_log('[PolicyCategoryClassifier] DeepSeek API 오류: ' . $e->getMessage());
            // API 오류 시 키워드 기반 분류로 폴백
            return $this->classifyByKeyword($title, $content);
        }
    }
    
    /**
     * DeepSeek API를 사용한 AI 분류
     */
    private function classifyWithDeepSeek(string $title, string $content): array {
        $categoryList = implode(', ', array_keys($this->categories));
        
        // 내용이 너무 길면 앞부분만 사용
        $contentSnippet = mb_substr(strip_tags($content), 0, 1000);
        
        $prompt = <<<PROMPT
다음은 중소기업 정책사업의 제목과 내용입니다. 이 정책이 가장 적합한 분야를 최대 2개 선택해주세요.

**선택 가능한 분야:**
{$categoryList}

**정책 제목:** {$title}

**정책 내용:** {$contentSnippet}

**응답 형식:**
JSON 배열로 답변하세요. 각 분야마다 신뢰도(0-1)를 포함하세요.
예시: [{"category": "창업지원", "confidence": 0.95}, {"category": "자금지원", "confidence": 0.80}]

반드시 JSON 형식으로만 응답하세요. 다른 설명은 포함하지 마세요.
PROMPT;

        $data = [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => '당신은 중소기업 정책사업 분류 전문가입니다. 정책의 제목과 내용을 분석하여 가장 적합한 분야를 정확하게 분류합니다.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.3,
            'max_tokens' => 500
        ];
        
        $ch = curl_init($this->apiEndpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            throw new \Exception('cURL 오류: ' . curl_error($ch));
        }
        
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new \Exception("API 오류 (HTTP {$httpCode}): " . $response);
        }
        
        $result = json_decode($response, true);
        
        if (!isset($result['choices'][0]['message']['content'])) {
            throw new \Exception('잘못된 API 응답 형식');
        }
        
        $aiResponse = $result['choices'][0]['message']['content'];
        
        // JSON 추출 (마크다운 코드 블록 제거)
        $aiResponse = preg_replace('/```json\s*|\s*```/', '', $aiResponse);
        $aiResponse = trim($aiResponse);
        
        $classifications = json_decode($aiResponse, true);
        
        if (!is_array($classifications)) {
            throw new \Exception('AI 응답 파싱 실패');
        }
        
        // 결과 정규화
        $categories = [];
        foreach ($classifications as $item) {
            if (isset($item['category']) && isset($item['confidence'])) {
                $categories[] = [
                    'name' => $item['category'],
                    'confidence' => (float)$item['confidence']
                ];
            }
        }
        
        return [
            'categories' => $categories,
            'method' => 'deepseek'
        ];
    }
    
    /**
     * 키워드 기반 분류 (폴백 방식)
     */
    private function classifyByKeyword(string $title, string $content): array {
        $text = $title . ' ' . strip_tags($content);
        $scores = [];
        
        foreach ($this->categories as $category => $keywords) {
            $score = 0;
            $keywordList = explode(', ', $keywords);
            
            foreach ($keywordList as $keyword) {
                // 키워드 출현 횟수 계산
                $count = mb_substr_count($text, $keyword);
                $score += $count;
            }
            
            if ($score > 0) {
                $scores[$category] = $score;
            }
        }
        
        // 점수가 없으면 '기타'로 분류
        if (empty($scores)) {
            $scores['기타'] = 1;
        }
        
        // 점수 높은 순으로 정렬
        arsort($scores);
        
        // 상위 2개 선택
        $topCategories = array_slice($scores, 0, 2, true);
        $totalScore = array_sum($scores);
        
        $categories = [];
        foreach ($topCategories as $category => $score) {
            $confidence = $totalScore > 0 ? round($score / $totalScore, 2) : 0.5;
            $categories[] = [
                'name' => $category,
                'confidence' => $confidence
            ];
        }
        
        return [
            'categories' => $categories,
            'method' => 'keyword'
        ];
    }
    
    /**
     * 분야 ID 조회
     */
    public function getCategoryId(string $categoryName): ?int {
        $db = new \App\Services\Core\Database();
        
        $category = $db->table('policy_categories')
            ->where('name', $categoryName)
            ->first();
        
        return $category ? (int)$category['id'] : null;
    }
    
    /**
     * 사용 가능한 분야 목록 조회
     */
    public function getAvailableCategories(): array {
        return array_keys($this->categories);
    }
}
