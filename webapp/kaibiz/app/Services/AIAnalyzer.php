<?php

namespace App\Services;

use App\Services\Core\Database;
use Exception;

/**
 * DeepSeek AI 분석 서비스
 * Phase 3: AI Analysis System
 */
class AIAnalyzer
{
    private Database $db;
    private string $apiKey;
    private string $apiUrl;
    private string $model;

    public function __construct()
    {
        $this->db = new Database();
        $this->apiKey = $_ENV['DEEPSEEK_API_KEY'] ?? '';
        $this->apiUrl = $_ENV['DEEPSEEK_API_URL'] ?? 'https://api.deepseek.com/v1';
        $this->model = $_ENV['DEEPSEEK_MODEL_CHAT'] ?? 'deepseek-chat';
    }

    /**
     * 대기 중인 원본 데이터 분석
     */
    public function analyzeAllPending(): array
    {
        $pendingData = $this->db->query(
            "SELECT * FROM policy_raw_data 
             WHERE status = 'pending' 
             ORDER BY collected_at ASC 
             LIMIT 20"
        )->fetchAll();

        $results = [];
        foreach ($pendingData as $data) {
            $results[] = $this->analyzeRawData($data);
        }

        return $results;
    }

    /**
     * 원본 데이터 분석
     */
    public function analyzeRawData(array $rawData): array
    {
        // 상태를 analyzing으로 변경
        $this->db->query(
            "UPDATE policy_raw_data SET status = 'analyzing' WHERE id = ?",
            [$rawData['id']]
        );

        try {
            // Step 1: 관련성 판단 (0-100점)
            $relevanceResult = $this->checkRelevance($rawData);
            
            if ($relevanceResult['score'] < 50) {
                // 관련성이 낮으면 rejected
                $this->db->query(
                    "UPDATE policy_raw_data SET status = 'rejected' WHERE id = ?",
                    [$rawData['id']]
                );
                
                $this->saveAnalysisResult($rawData['id'], $relevanceResult, false);
                
                return [
                    'raw_data_id' => $rawData['id'],
                    'status' => 'rejected',
                    'relevance_score' => $relevanceResult['score']
                ];
            }

            // Step 2: 정보 추출
            $extractedData = $this->extractInformation($rawData);
            
            // Step 3: 자동 분류
            $categories = $this->classifyPolicy($rawData, $extractedData);
            
            // Step 4: 요약 생성
            $summary = $this->generateSummary($rawData, $extractedData);

            // 분석 결과 저장
            $analysisResult = array_merge($relevanceResult, [
                'extracted_data' => $extractedData,
                'categories' => $categories,
                'summary' => $summary
            ]);
            
            $this->saveAnalysisResult($rawData['id'], $analysisResult, true);
            
            // 상태를 analyzed로 변경
            $this->db->query(
                "UPDATE policy_raw_data SET status = 'analyzed' WHERE id = ?",
                [$rawData['id']]
            );

            return [
                'raw_data_id' => $rawData['id'],
                'status' => 'analyzed',
                'relevance_score' => $relevanceResult['score'],
                'extracted_data' => $extractedData
            ];

        } catch (Exception $e) {
            // 오류 발생 시 pending으로 되돌림
            $this->db->query(
                "UPDATE policy_raw_data SET status = 'pending' WHERE id = ?",
                [$rawData['id']]
            );
            
            throw $e;
        }
    }

    /**
     * 관련성 판단
     */
    private function checkRelevance(array $rawData): array
    {
        $prompt = "다음 내용이 정부/지자체의 기업 지원 정책사업인지 판단하고 관련성 점수(0-100)를 매겨주세요.\n\n";
        $prompt .= "제목: {$rawData['title']}\n";
        $prompt .= "내용: " . mb_substr($rawData['content'] ?? '', 0, 500) . "\n\n";
        $prompt .= "JSON 형식으로 응답: {\"score\": 0-100, \"reason\": \"판단 이유\"}";

        $response = $this->callDeepSeek($prompt, 200);
        
        // JSON 파싱
        $result = json_decode($response['content'], true);
        if (!$result) {
            $result = ['score' => 50, 'reason' => 'Unable to parse AI response'];
        }

        return [
            'score' => $result['score'] ?? 50,
            'reason' => $result['reason'] ?? '',
            'tokens_used' => $response['tokens_used'],
            'cost_usd' => $response['cost_usd']
        ];
    }

    /**
     * 정보 추출
     */
    private function extractInformation(array $rawData): array
    {
        $prompt = "다음 정책사업에서 핵심 정보를 추출해주세요:\n\n";
        $prompt .= "제목: {$rawData['title']}\n";
        $prompt .= "내용: " . mb_substr($rawData['content'] ?? '', 0, 1000) . "\n\n";
        $prompt .= "JSON 형식으로 응답:\n";
        $prompt .= "{\n";
        $prompt .= "  \"사업명\": \"...\",\n";
        $prompt .= "  \"지원기관\": \"...\",\n";
        $prompt .= "  \"지원규모\": \"...\",\n";
        $prompt .= "  \"지원대상\": \"...\",\n";
        $prompt .= "  \"신청기간\": \"...\",\n";
        $prompt .= "  \"마감일\": \"YYYY-MM-DD\",\n";
        $prompt .= "  \"주요내용\": \"...\"\n";
        $prompt .= "}";

        $response = $this->callDeepSeek($prompt, 500);
        $extracted = json_decode($response['content'], true);
        
        return $extracted ?? [];
    }

    /**
     * 자동 분류
     */
    private function classifyPolicy(array $rawData, array $extractedData): array
    {
        $prompt = "다음 정책사업을 적절한 카테고리로 분류해주세요:\n\n";
        $prompt .= "사업명: " . ($extractedData['사업명'] ?? $rawData['title']) . "\n";
        $prompt .= "내용: " . mb_substr($rawData['content'] ?? '', 0, 500) . "\n\n";
        $prompt .= "카테고리 옵션: R&D지원, 창업지원, 자금지원, 수출지원, 인력지원, 컨설팅, 기타\n";
        $prompt .= "JSON 배열로 응답: [\"카테고리1\", \"카테고리2\", ...]";

        $response = $this->callDeepSeek($prompt, 100);
        $categories = json_decode($response['content'], true);
        
        return is_array($categories) ? $categories : ['기타'];
    }

    /**
     * 요약 생성
     */
    private function generateSummary(array $rawData, array $extractedData): string
    {
        $prompt = "다음 정책사업을 2-3문장으로 간단히 요약해주세요:\n\n";
        $prompt .= "사업명: " . ($extractedData['사업명'] ?? $rawData['title']) . "\n";
        $prompt .= "내용: " . mb_substr($rawData['content'] ?? '', 0, 800) . "\n\n";
        $prompt .= "요약문만 작성해주세요.";

        $response = $this->callDeepSeek($prompt, 200);
        
        return trim($response['content']);
    }

    /**
     * DeepSeek API 호출
     */
    private function callDeepSeek(string $prompt, int $maxTokens = 500): array
    {
        $data = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful assistant for analyzing Korean government policy projects.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'max_tokens' => $maxTokens,
            'temperature' => 0.7
        ];

        $ch = curl_init("{$this->apiUrl}/chat/completions");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                "Authorization: Bearer {$this->apiKey}"
            ],
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$response) {
            throw new Exception("DeepSeek API error: HTTP {$httpCode}");
        }

        $result = json_decode($response, true);
        $content = $result['choices'][0]['message']['content'] ?? '';
        $tokensUsed = $result['usage']['total_tokens'] ?? 0;
        
        // 비용 계산 (DeepSeek: $0.14 per 1M input tokens, $0.28 per 1M output tokens, 평균 $0.21)
        $costUsd = ($tokensUsed / 1000000) * 0.21;

        return [
            'content' => $content,
            'tokens_used' => $tokensUsed,
            'cost_usd' => $costUsd
        ];
    }

    /**
     * 분석 결과 저장
     */
    private function saveAnalysisResult(int $rawDataId, array $result, bool $isRelevant): void
    {
        $this->db->query(
            "INSERT INTO policy_analysis_results 
             (raw_data_id, relevance_score, is_relevant, extracted_data, categories, summary, 
              ai_model, tokens_used, cost_usd, analyzed_at) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
            [
                $rawDataId,
                $result['score'] ?? 0,
                $isRelevant ? 1 : 0,
                json_encode($result['extracted_data'] ?? []),
                json_encode($result['categories'] ?? []),
                $result['summary'] ?? null,
                $this->model,
                $result['tokens_used'] ?? 0,
                $result['cost_usd'] ?? 0
            ]
        );
    }

    /**
     * 핀매칭 점수 계산
     */
    public function calculatePinMatchingScore(array $application, array $policyProject): float
    {
        $needsInfo = json_decode($application['needs_info'] ?? '{}', true);
        $interestInfo = json_decode($application['interest_info'] ?? '{}', true);
        
        $prompt = "다음 기업과 정책사업의 매칭 점수(0-100)를 계산해주세요:\n\n";
        $prompt .= "기업정보:\n";
        $prompt .= "- 업체명: {$application['company_name']}\n";
        $prompt .= "- 필요정보: " . json_encode($needsInfo, JSON_UNESCAPED_UNICODE) . "\n";
        $prompt .= "- 관심정보: " . json_encode($interestInfo, JSON_UNESCAPED_UNICODE) . "\n\n";
        $prompt .= "정책사업:\n";
        $prompt .= "- 사업명: {$policyProject['title']}\n";
        $prompt .= "- 내용: " . mb_substr($policyProject['description'] ?? '', 0, 500) . "\n\n";
        $prompt .= "JSON 형식으로 응답: {\"score\": 0-100, \"reason\": \"매칭 이유\"}";

        $response = $this->callDeepSeek($prompt, 300);
        $result = json_decode($response['content'], true);
        
        return (float)($result['score'] ?? 0);
    }
}
