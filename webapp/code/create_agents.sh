#!/bin/bash

# PlannerAgent
cat > src/Agents/PlannerAgent.php << 'EOF'
<?php
namespace OnlyCode\Agents;

use OnlyCode\AI\DeepSeekClient;

class PlannerAgent
{
    private $ai;
    
    public function __construct()
    {
        $this->ai = new DeepSeekClient();
    }
    
    public function createPlan(array $understanding): array
    {
        $prompt = "작업 계획을 생성하세요.\n\n";
        $prompt .= "요구사항: " . json_encode($understanding['requirements']) . "\n";
        $prompt .= "복잡도: {$understanding['complexity']}\n\n";
        $prompt .= "JSON 형식으로 응답: {\"steps\": [{\"step\": int, \"action\": string, \"agent\": string}], \"estimated_time\": int}";
        
        $response = $this->ai->complete($prompt);
        return json_decode($response, true);
    }
}
EOF

# CodeAgent
cat > src/Agents/CodeAgent.php << 'EOF'
<?php
namespace OnlyCode\Agents;

use OnlyCode\AI\DeepSeekClient;

class CodeAgent
{
    private $ai;
    
    public function __construct()
    {
        $this->ai = new DeepSeekClient();
    }
    
    public function execute(array $plan): array
    {
        $code = '';
        $logs = [];
        
        foreach ($plan['steps'] as $step) {
            if ($step['agent'] === 'code') {
                $prompt = "다음 작업을 수행하는 코드를 생성하세요:\n{$step['action']}";
                $result = $this->ai->complete($prompt);
                $code .= $result . "\n\n";
                $logs[] = "Step {$step['step']} 완료";
            }
        }
        
        return [
            'code' => $code,
            'logs' => $logs,
            'completed_steps' => count($plan['steps']),
        ];
    }
}
EOF

# VerifierAgent
cat > src/Agents/VerifierAgent.php << 'EOF'
<?php
namespace OnlyCode\Agents;

use OnlyCode\AI\DeepSeekClient;

class VerifierAgent
{
    private $ai;
    
    public function __construct()
    {
        $this->ai = new DeepSeekClient();
    }
    
    public function verify(array $execution): array
    {
        $code = $execution['code'] ?? '';
        
        if (empty($code)) {
            return [
                'passed' => false,
                'needs_help' => true,
                'issues' => ['No code generated'],
                'context' => $execution,
            ];
        }
        
        // 기본 구문 검사
        $syntaxCheck = $this->checkSyntax($code);
        
        if (!$syntaxCheck['valid']) {
            return [
                'passed' => false,
                'needs_help' => true,
                'issues' => $syntaxCheck['errors'],
                'context' => $execution,
            ];
        }
        
        return [
            'passed' => true,
            'needs_help' => false,
            'quality_score' => 85,
            'issues' => [],
        ];
    }
    
    private function checkSyntax(string $code): array
    {
        // 간단한 구문 검사 (실제로는 더 정교해야 함)
        $tempFile = tempnam(sys_get_temp_dir(), 'code_');
        file_put_contents($tempFile, "<?php\n" . $code);
        
        exec("php -l $tempFile 2>&1", $output, $returnCode);
        unlink($tempFile);
        
        return [
            'valid' => $returnCode === 0,
            'errors' => $returnCode !== 0 ? $output : [],
        ];
    }
}
EOF

# GeneralistAgent
cat > src/Agents/GeneralistAgent.php << 'EOF'
<?php
namespace OnlyCode\Agents;

use OnlyCode\Core\Application;

class GeneralistAgent
{
    public function assist(array $handoffPacket): array
    {
        // Claude API 호출 (실제 구현 필요)
        $apiKey = Application::getInstance()->config('api.claude_key');
        
        $suggestion = [
            'revised_plan' => [
                'steps' => [
                    ['step' => 1, 'action' => 'Revised action based on issue', 'agent' => 'code']
                ],
                'estimated_time' => 300
            ],
            'advice' => 'Try a different approach...',
        ];
        
        return $suggestion;
    }
}
EOF

echo "✅ 4개 에이전트 생성 완료!"
