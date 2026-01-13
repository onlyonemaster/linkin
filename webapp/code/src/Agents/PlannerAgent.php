<?php
/**
 * OnlyCode - Planner Agent
 * Phase 3: 작업 분해 및 계획 수립
 */

namespace OnlyCode\Agents;

use OnlyCode\AI\DeepSeekClient;

class PlannerAgent
{
    private $ai;
    
    public function __construct()
    {
        $this->ai = new DeepSeekClient();
    }
    
    /**
     * 요구사항을 분석하여 실행 가능한 계획 수립
     */
    public function createPlan(array $understanding): array
    {
        $this->log('info', "Planner Agent 시작");
        
        try {
            $requirements = $this->extractRequirements($understanding);
            $complexity = $understanding['complexity'] ?? 'medium';
            $similarTasks = $understanding['similar_tasks'] ?? [];
            
            $this->log('info', "Complexity: $complexity");
            
            // DeepSeek AI로 작업 분해
            $context = [
                'similar_tasks' => $similarTasks,
                'complexity' => $complexity,
            ];
            
            $plan = $this->ai->decomposeTasks($requirements, $context);
            
            // 계획 검증 및 보완
            $plan = $this->validateAndEnhancePlan($plan, $understanding);
            
            $this->log('info', "Plan created with " . count($plan['steps'] ?? []) . " steps");
            
            return $plan;
            
        } catch (\Exception $e) {
            $this->log('error', "Planning failed: " . $e->getMessage());
            
            // Fallback: 기본 계획 생성
            return $this->createBasicPlan($understanding);
        }
    }
    
    /**
     * 요구사항 추출
     */
    private function extractRequirements(array $understanding): string
    {
        $requirements = "";
        
        if (isset($understanding['description'])) {
            $requirements .= $understanding['description'] . "\n\n";
        }
        
        if (isset($understanding['requirements']) && is_array($understanding['requirements'])) {
            $requirements .= "Requirements:\n";
            foreach ($understanding['requirements'] as $req) {
                $requirements .= "- " . $req . "\n";
            }
        }
        
        if (isset($understanding['features']) && is_array($understanding['features'])) {
            $requirements .= "\nFeatures:\n";
            foreach ($understanding['features'] as $feature) {
                $requirements .= "- " . $feature . "\n";
            }
        }
        
        return $requirements;
    }
    
    /**
     * 계획 검증 및 보완
     */
    private function validateAndEnhancePlan(array $plan, array $understanding): array
    {
        // 기본 구조 확인
        if (!isset($plan['steps']) || !is_array($plan['steps'])) {
            $plan['steps'] = [];
        }
        
        // 각 단계에 필수 정보 추가
        foreach ($plan['steps'] as $index => &$step) {
            if (!isset($step['step'])) {
                $step['step'] = $index + 1;
            }
            
            if (!isset($step['agent'])) {
                $step['agent'] = 'code'; // 기본 에이전트
            }
            
            if (!isset($step['estimated_time'])) {
                $step['estimated_time'] = $this->estimateStepTime($step);
            }
            
            if (!isset($step['dependencies'])) {
                $step['dependencies'] = [];
            }
        }
        
        // 전체 예상 시간 계산
        if (!isset($plan['estimated_time'])) {
            $plan['estimated_time'] = $this->calculateTotalTime($plan['steps']);
        }
        
        // 메타데이터 추가
        $plan['language'] = $understanding['language'] ?? 'php';
        $plan['framework'] = $understanding['framework'] ?? '';
        $plan['complexity'] = $understanding['complexity'] ?? 'medium';
        $plan['description'] = $understanding['description'] ?? '';
        $plan['requirements'] = $understanding['requirements'] ?? [];
        
        return $plan;
    }
    
    /**
     * 단계별 예상 시간 계산 (초)
     */
    private function estimateStepTime(array $step): int
    {
        $action = $step['action'] ?? '';
        $description = $step['description'] ?? '';
        $text = strtolower($action . ' ' . $description);
        
        // 키워드 기반 추정
        if (strpos($text, 'database') !== false || strpos($text, 'schema') !== false) {
            return 120; // 2분
        }
        
        if (strpos($text, 'authentication') !== false || strpos($text, 'login') !== false) {
            return 180; // 3분
        }
        
        if (strpos($text, 'api') !== false || strpos($text, 'endpoint') !== false) {
            return 90; // 1.5분
        }
        
        if (strpos($text, 'ui') !== false || strpos($text, 'interface') !== false) {
            return 150; // 2.5분
        }
        
        // 기본값
        return 60; // 1분
    }
    
    /**
     * 전체 예상 시간 계산
     */
    private function calculateTotalTime(array $steps): int
    {
        $total = 0;
        foreach ($steps as $step) {
            $total += $step['estimated_time'] ?? 60;
        }
        return $total;
    }
    
    /**
     * 기본 계획 생성 (Fallback)
     */
    private function createBasicPlan(array $understanding): array
    {
        $this->log('warning', "Using fallback basic plan");
        
        $description = $understanding['description'] ?? 'Generate code';
        $language = $understanding['language'] ?? 'php';
        
        return [
            'steps' => [
                [
                    'step' => 1,
                    'action' => 'Analyze requirements',
                    'description' => 'Understand the requirements and plan the implementation',
                    'agent' => 'planner',
                    'estimated_time' => 30,
                    'dependencies' => [],
                ],
                [
                    'step' => 2,
                    'action' => 'Generate code',
                    'description' => $description,
                    'agent' => 'code',
                    'estimated_time' => 120,
                    'dependencies' => [1],
                ],
                [
                    'step' => 3,
                    'action' => 'Verify code',
                    'description' => 'Check for errors and validate against requirements',
                    'agent' => 'verifier',
                    'estimated_time' => 60,
                    'dependencies' => [2],
                ],
            ],
            'estimated_time' => 210,
            'language' => $language,
            'framework' => $understanding['framework'] ?? '',
            'complexity' => $understanding['complexity'] ?? 'medium',
            'description' => $description,
            'requirements' => $understanding['requirements'] ?? [],
        ];
    }
    
    /**
     * 계획을 실행 가능한 형태로 변환
     */
    public function optimizePlan(array $plan): array
    {
        // 의존성에 따라 단계 재정렬
        $steps = $plan['steps'];
        $optimized = $this->topologicalSort($steps);
        
        $plan['steps'] = $optimized;
        return $plan;
    }
    
    /**
     * 의존성 그래프 정렬 (위상 정렬)
     */
    private function topologicalSort(array $steps): array
    {
        // 간단한 정렬: step 번호 순서대로
        usort($steps, function($a, $b) {
            return ($a['step'] ?? 0) - ($b['step'] ?? 0);
        });
        
        return $steps;
    }
    
    /**
     * 로깅
     */
    private function log(string $level, string $message): void
    {
        $logFile = __DIR__ . '/../../storage/logs/planner_agent.log';
        $timestamp = date('Y-m-d H:i:s');
        $logLine = "[$timestamp] [$level] $message\n";
        @file_put_contents($logFile, $logLine, FILE_APPEND);
    }
}
