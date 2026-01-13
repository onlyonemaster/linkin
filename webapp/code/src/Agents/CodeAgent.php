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
