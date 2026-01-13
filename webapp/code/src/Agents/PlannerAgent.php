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
