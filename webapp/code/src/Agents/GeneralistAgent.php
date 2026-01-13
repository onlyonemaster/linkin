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
