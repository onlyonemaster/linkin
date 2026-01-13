<?php
/**
 * OnlyCode - Generalist Agent (Phase 3 Complete)
 * 문제 해결 전문가 Agent - Never Stuck 구현
 * 
 * @version 1.0
 * @date 2026-01-14
 */

namespace OnlyCode\Agents;

use OnlyCode\AI\DeepSeekClient;

class GeneralistAgent
{
    private $ai;
    
    public function __construct()
    {
        $this->ai = new DeepSeekClient();
    }
    
    /**
     * Verifier로부터 넘어온 문제 해결
     * Never Stuck 핵심 로직
     * 
     * @param array $handoffPacket Verifier가 넘긴 패킷 {context, issues, verification}
     * @return array {success, revised_plan, advice, confidence}
     */
    public function assist(array $handoffPacket): array
    {
        $this->log('info', "Generalist Agent 실행 시작 - Never Stuck!");
        $this->log('info', "Handoff packet: " . json_encode($handoffPacket, JSON_UNESCAPED_UNICODE));
        
        try {
            // 1. 문제 상황 분석
            $context = $handoffPacket['context'] ?? [];
            $issues = $handoffPacket['issues'] ?? [];
            $verification = $handoffPacket['verification'] ?? [];
            
            if (empty($issues)) {
                return [
                    'success' => false,
                    'error' => 'No issues provided to resolve',
                ];
            }
            
            $this->log('info', count($issues) . " issues to resolve");
            
            // 2. DeepSeek AI로 문제 분석 및 해결 방안 도출
            $analysisResult = $this->analyzeAndSolve($context, $issues, $verification);
            
            // 3. 수정된 계획 생성
            $revisedPlan = $this->createRevisedPlan($analysisResult, $context);
            
            // 4. 구체적인 조언 생성
            $advice = $this->generateAdvice($analysisResult, $issues);
            
            // 5. 신뢰도 평가
            $confidence = $this->evaluateConfidence($analysisResult);
            
            $this->log('info', "Problem resolution completed with confidence: $confidence%");
            
            return [
                'success' => true,
                'revised_plan' => $revisedPlan,
                'advice' => $advice,
                'confidence' => $confidence,
                'analysis' => $analysisResult['summary'] ?? '',
                'alternative_approaches' => $analysisResult['alternatives'] ?? [],
            ];
            
        } catch (\Exception $e) {
            $this->log('error', "Generalist failed: " . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'fallback_advice' => $this->getFallbackAdvice($handoffPacket),
            ];
        }
    }
    
    /**
     * DeepSeek AI로 문제 분석 및 해결
     */
    private function analyzeAndSolve(array $context, array $issues, array $verification): array
    {
        $prompt = $this->buildAnalysisPrompt($context, $issues, $verification);
        
        $this->log('info', "Calling DeepSeek for problem analysis...");
        
        $response = $this->ai->structuredComplete($prompt, [
            'model' => 'deepseek-chat',
            'temperature' => 0.8, // 창의적 해결을 위해 높은 temperature
            'max_tokens' => 3000
        ]);
        
        return $response;
    }
    
    /**
     * 문제 분석 프롬프트 구성
     */
    private function buildAnalysisPrompt(array $context, array $issues, array $verification): string
    {
        $issuesText = implode("\n", array_map(function($issue, $i) {
            return ($i + 1) . ". " . $issue;
        }, $issues, array_keys($issues)));
        
        $contextText = json_encode($context, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        $verificationText = json_encode($verification, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        
        $prompt = <<<PROMPT
You are an EXPERT problem-solving AI assistant specialized in code debugging and improvement.

A code generation task has encountered issues. Your mission: analyze and solve them.

## CONTEXT
$contextText

## ISSUES FOUND
$issuesText

## VERIFICATION DETAILS
$verificationText

## YOUR TASK
1. Analyze the root cause of each issue
2. Propose concrete solutions
3. Create a revised execution plan
4. Suggest alternative approaches if needed

RESPOND IN JSON FORMAT:
{
  "summary": "Brief analysis of the problems",
  "root_causes": ["cause 1", "cause 2", ...],
  "solutions": [
    {
      "issue": "issue description",
      "solution": "specific fix",
      "explanation": "why this works"
    }
  ],
  "revised_steps": [
    {
      "step": 1,
      "action": "concrete action",
      "agent": "code|planner|verifier",
      "priority": "high|medium|low"
    }
  ],
  "alternatives": ["alternative approach 1", "alternative approach 2"],
  "confidence": 85,
  "recommendations": "additional advice"
}

Be specific, practical, and actionable. This is critical for "Never Stuck" functionality.
PROMPT;

        return $prompt;
    }
    
    /**
     * 수정된 실행 계획 생성
     */
    private function createRevisedPlan(array $analysisResult, array $originalContext): array
    {
        $revisedSteps = $analysisResult['revised_steps'] ?? [];
        
        if (empty($revisedSteps)) {
            // Fallback: 간단한 재시도 계획
            $revisedSteps = [
                [
                    'step' => 1,
                    'action' => 'Retry code generation with fixes',
                    'agent' => 'code',
                    'priority' => 'high'
                ],
                [
                    'step' => 2,
                    'action' => 'Verify the corrected code',
                    'agent' => 'verifier',
                    'priority' => 'high'
                ]
            ];
        }
        
        // 원본 컨텍스트와 병합
        return [
            'steps' => $revisedSteps,
            'estimated_time' => count($revisedSteps) * 60, // 단계당 1분 예상
            'language' => $originalContext['language'] ?? 'php',
            'framework' => $originalContext['framework'] ?? '',
            'description' => 'Revised plan based on Generalist analysis',
            'iteration' => ($originalContext['iteration'] ?? 0) + 1,
        ];
    }
    
    /**
     * 구체적인 조언 생성
     */
    private function generateAdvice(array $analysisResult, array $issues): string
    {
        $advice = "## 🔧 문제 해결 가이드\n\n";
        
        // 요약
        if (isset($analysisResult['summary'])) {
            $advice .= "### 분석 요약\n";
            $advice .= $analysisResult['summary'] . "\n\n";
        }
        
        // 근본 원인
        if (isset($analysisResult['root_causes']) && !empty($analysisResult['root_causes'])) {
            $advice .= "### 근본 원인\n";
            foreach ($analysisResult['root_causes'] as $i => $cause) {
                $advice .= ($i + 1) . ". " . $cause . "\n";
            }
            $advice .= "\n";
        }
        
        // 해결 방법
        if (isset($analysisResult['solutions']) && !empty($analysisResult['solutions'])) {
            $advice .= "### 해결 방법\n";
            foreach ($analysisResult['solutions'] as $solution) {
                $advice .= "**문제**: {$solution['issue']}\n";
                $advice .= "**해결**: {$solution['solution']}\n";
                $advice .= "**설명**: {$solution['explanation']}\n\n";
            }
        }
        
        // 대안
        if (isset($analysisResult['alternatives']) && !empty($analysisResult['alternatives'])) {
            $advice .= "### 대안적 접근\n";
            foreach ($analysisResult['alternatives'] as $i => $alt) {
                $advice .= ($i + 1) . ". " . $alt . "\n";
            }
            $advice .= "\n";
        }
        
        // 추가 권장사항
        if (isset($analysisResult['recommendations'])) {
            $advice .= "### 권장사항\n";
            $advice .= $analysisResult['recommendations'] . "\n";
        }
        
        return $advice;
    }
    
    /**
     * 해결 신뢰도 평가
     */
    private function evaluateConfidence(array $analysisResult): int
    {
        // AI가 제공한 신뢰도
        if (isset($analysisResult['confidence'])) {
            return max(0, min(100, intval($analysisResult['confidence'])));
        }
        
        // 휴리스틱 평가
        $confidence = 50; // 기본값
        
        // 해결책이 구체적인가?
        if (isset($analysisResult['solutions']) && count($analysisResult['solutions']) > 0) {
            $confidence += 20;
        }
        
        // 수정 단계가 명확한가?
        if (isset($analysisResult['revised_steps']) && count($analysisResult['revised_steps']) > 0) {
            $confidence += 15;
        }
        
        // 대안이 제시되었는가?
        if (isset($analysisResult['alternatives']) && count($analysisResult['alternatives']) > 0) {
            $confidence += 10;
        }
        
        // 근본 원인 분석이 있는가?
        if (isset($analysisResult['root_causes']) && count($analysisResult['root_causes']) > 0) {
            $confidence += 5;
        }
        
        return max(0, min(100, $confidence));
    }
    
    /**
     * Fallback 조언 (AI 호출 실패 시)
     */
    private function getFallbackAdvice(array $handoffPacket): string
    {
        $issues = $handoffPacket['issues'] ?? [];
        
        $advice = "## ⚠️ 기본 문제 해결 가이드\n\n";
        $advice .= "AI 분석을 사용할 수 없지만, 다음을 시도해보세요:\n\n";
        
        $advice .= "### 일반적인 해결 방법\n";
        $advice .= "1. **구문 오류**: 코드 구문을 다시 확인하세요\n";
        $advice .= "2. **논리 오류**: 알고리즘 로직을 재검토하세요\n";
        $advice .= "3. **의존성 문제**: 필요한 라이브러리가 모두 설치되었는지 확인하세요\n";
        $advice .= "4. **환경 문제**: PHP/Python 버전을 확인하세요\n\n";
        
        if (!empty($issues)) {
            $advice .= "### 발견된 문제\n";
            foreach ($issues as $i => $issue) {
                $advice .= ($i + 1) . ". " . $issue . "\n";
            }
        }
        
        $advice .= "\n### 다음 단계\n";
        $advice .= "- 요구사항을 더 구체적으로 작성해보세요\n";
        $advice .= "- 더 간단한 버전부터 시작해보세요\n";
        $advice .= "- 외부 문서나 예제를 참고하세요\n";
        
        return $advice;
    }
    
    /**
     * 로깅
     */
    private function log(string $level, string $message): void
    {
        $logFile = __DIR__ . '/../../storage/logs/generalist_agent.log';
        $logDir = dirname($logFile);
        
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $logLine = "[$timestamp] [$level] $message\n";
        @file_put_contents($logFile, $logLine, FILE_APPEND);
    }
}
