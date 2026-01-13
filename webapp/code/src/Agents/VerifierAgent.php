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
