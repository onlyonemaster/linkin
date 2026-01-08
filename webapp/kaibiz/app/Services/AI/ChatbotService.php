<?php
namespace App\Services\AI;

use App\Services\Core\Database;

/**
 * K-AIBA Platform - Chatbot Service
 * AI 챗봇 서비스
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */
class ChatbotService {
    private DeepSeekService $deepseek;
    private Database $db;
    
    /**
     * 컨텍스트 윈도우 설정
     */
    private int $maxHistoryMessages;
    private bool $includeUserProfile;
    
    public function __construct() {
        $this->deepseek = new DeepSeekService();
        $this->db = new Database();
        
        // 무한 루프 방지: 하드코딩
        $this->maxHistoryMessages = 10;
        $this->includeUserProfile = true;
    }
    
    /**
     * 챗봇 응답 생성
     * 
     * @param string $userMessage 사용자 메시지
     * @param string $sessionId 세션 ID
     * @param array $context 추가 컨텍스트
     * @return array 응답 데이터
     */
    public function chat(string $userMessage, string $sessionId, array $context = []): array {
        try {
            // 1. 대화 히스토리 로드
            $history = $this->loadConversationHistory($sessionId);
            
            // 2. 시스템 프롬프트 생성
            $systemPrompt = $this->buildSystemPrompt($context);
            
            // 3. 메시지 배열 구성
            $messages = [
                ['role' => 'system', 'content' => $systemPrompt]
            ];
            
            // 최근 대화 이력 추가
            foreach ($history as $msg) {
                $messages[] = [
                    'role' => $msg['role'],
                    'content' => $msg['message']
                ];
            }
            
            // 현재 사용자 메시지 추가
            $messages[] = [
                'role' => 'user',
                'content' => $userMessage
            ];
            
            // 4. DeepSeek API 호출
            $response = $this->deepseek->chat($messages, [
                'temperature' => 0.7,
                'max_tokens' => 2000,
            ]);
            
            $assistantMessage = $response['content'];
            
            // 5. 대화 저장
            $this->saveConversation($sessionId, 'user', $userMessage, $context);
            $this->saveConversation($sessionId, 'assistant', $assistantMessage, [
                'model' => $response['model'],
                'usage' => $response['usage'],
            ]);
            
            return [
                'success' => true,
                'message' => $assistantMessage,
                'session_id' => $sessionId,
                'usage' => $response['usage'],
            ];
            
        } catch (\Exception $e) {
            error_log("Chatbot error: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => '죄송합니다. 일시적인 오류가 발생했습니다. 잠시 후 다시 시도해주세요.',
                'error' => $e->getMessage(),
            ];
        }
    }
    
    /**
     * 시스템 프롬프트 생성
     */
    private function buildSystemPrompt(array $context = []): string {
        $page = $context['page'] ?? 'general';
        $userId = $_SESSION['user_id'] ?? null;
        
        // 기본 시스템 프롬프트
        $systemPrompt = "당신은 한국AI비즈협회(K-AIBA)의 AI 어시스턴트입니다.\n\n";
        $systemPrompt .= "**역할:**\n";
        $systemPrompt .= "- 협회 회원 및 방문자에게 친절하고 정확한 정보를 제공합니다.\n";
        $systemPrompt .= "- 정책사업, 비즈니스 프로젝트, 회원 서비스에 대해 안내합니다.\n";
        $systemPrompt .= "- AI 기술 관련 질문에 전문적으로 답변합니다.\n\n";
        
        $systemPrompt .= "**지침:**\n";
        $systemPrompt .= "- 한국어로 친절하고 공손하게 답변하세요.\n";
        $systemPrompt .= "- 확실하지 않은 정보는 추측하지 말고 관리자 문의를 안내하세요.\n";
        $systemPrompt .= "- 마크다운 형식을 사용하여 가독성 있게 답변하세요.\n";
        $systemPrompt .= "- 링크나 버튼이 필요한 경우 명확히 표시하세요.\n\n";
        
        // 페이지별 맞춤 프롬프트
        $pagePrompts = [
            'home' => "현재 메인 페이지에 있습니다. 협회 소개, 주요 사업, 회원가입 안내를 중점적으로 제공하세요.",
            'policy' => "정책사업 페이지입니다. 정부 지원사업, 신청 방법, 자격 요건에 대해 상세히 안내하세요.",
            'business' => "비즈니스 페이지입니다. 프로젝트 등록, 개발자 매칭, 수수료 정책을 설명하세요.",
            'member' => "회원 페이지입니다. 회원가입, 로그인, 프로필 관리, 혜택을 안내하세요.",
            'ceo-club' => "CEO 클럽 페이지입니다. 멤버십 혜택, 네트워킹 이벤트, 가입 방법을 소개하세요.",
        ];
        
        if (isset($pagePrompts[$page])) {
            $systemPrompt .= "**현재 페이지 컨텍스트:**\n";
            $systemPrompt .= $pagePrompts[$page] . "\n\n";
        }
        
        // 사용자 프로필 정보 추가
        if ($this->includeUserProfile && $userId) {
            $userInfo = $this->getUserProfile($userId);
            if ($userInfo) {
                $systemPrompt .= "**사용자 정보:**\n";
                $systemPrompt .= "- 이름: {$userInfo['username']}\n";
                $systemPrompt .= "- 회원 유형: {$userInfo['user_type']}\n";
                if ($userInfo['user_type'] === 'company' && !empty($userInfo['company_name'])) {
                    $systemPrompt .= "- 기업명: {$userInfo['company_name']}\n";
                }
                $systemPrompt .= "\n";
            }
        }
        
        $systemPrompt .= "**협회 주요 정보:**\n";
        $systemPrompt .= "- 정책사업: 50개 영역의 정부 지원사업 중개\n";
        $systemPrompt .= "- 비즈니스: 50개 영역의 AI 프로젝트 매칭\n";
        $systemPrompt .= "- CEO 클럽: AI 기업 경영자 네트워크\n";
        $systemPrompt .= "- 문의: 02-1234-5678, support@kaiba.kiam.kr\n";
        
        return $systemPrompt;
    }
    
    /**
     * 대화 히스토리 로드
     */
    private function loadConversationHistory(string $sessionId): array {
        return $this->db->table('ai_conversations')
            ->where('session_id', $sessionId)
            ->where('ai_feature', 'chatbot')
            ->orderBy('created_at', 'DESC')
            ->limit($this->maxHistoryMessages)
            ->get();
    }
    
    /**
     * 대화 저장
     */
    private function saveConversation(string $sessionId, string $role, string $message, array $metadata = []): void {
        $this->db->table('ai_conversations')->insert([
            'user_id' => $_SESSION['user_id'] ?? null,
            'session_id' => $sessionId,
            'ai_feature' => 'chatbot',
            'role' => $role,
            'message' => $message,
            'context' => json_encode($metadata),
        ]);
    }
    
    /**
     * 사용자 프로필 정보 가져오기
     */
    private function getUserProfile(int $userId): ?array {
        $user = $this->db->table('users')
            ->where('id', $userId)
            ->first();
        
        if (!$user) {
            return null;
        }
        
        $profile = [
            'username' => $user['username'],
            'user_type' => $user['user_type'],
        ];
        
        // 기업 정보
        if ($user['user_type'] === 'company') {
            $company = $this->db->table('user_companies')
                ->where('user_id', $userId)
                ->first();
            
            if ($company) {
                $profile['company_name'] = $company['company_name'];
            }
        }
        
        return $profile;
    }
    
    /**
     * 대화 히스토리 조회
     */
    public function getHistory(string $sessionId, int $limit = 50): array {
        return $this->db->table('ai_conversations')
            ->where('session_id', $sessionId)
            ->where('ai_feature', 'chatbot')
            ->orderBy('created_at', 'ASC')
            ->limit($limit)
            ->get();
    }
    
    /**
     * 세션 ID 생성
     */
    public static function generateSessionId(): string {
        return uniqid('chatbot_', true) . '_' . bin2hex(random_bytes(8));
    }
    
    /**
     * 추천 질문 생성
     */
    public function suggestQuestions(array $context = []): array {
        $page = $context['page'] ?? 'general';
        
        $suggestions = [
            'home' => [
                '한국AI비즈협회는 어떤 일을 하나요?',
                '회원가입 방법을 알려주세요.',
                'AI 사업을 시작하려면 어떻게 해야 하나요?',
            ],
            'policy' => [
                '정책사업 신청 자격이 어떻게 되나요?',
                '지원금은 얼마나 받을 수 있나요?',
                '신청 마감일은 언제인가요?',
            ],
            'business' => [
                '프로젝트를 등록하려면 어떻게 하나요?',
                '개발자 매칭은 어떻게 진행되나요?',
                '수수료는 얼마인가요?',
            ],
            'member' => [
                '회원 혜택은 무엇인가요?',
                '프로필을 수정하고 싶어요.',
                '탈퇴는 어떻게 하나요?',
            ],
            'ceo-club' => [
                'CEO 클럽 가입 조건은 무엇인가요?',
                '멤버십 등급별 혜택을 알려주세요.',
                '네트워킹 이벤트는 언제 열리나요?',
            ],
        ];
        
        return $suggestions[$page] ?? $suggestions['home'];
    }
}
