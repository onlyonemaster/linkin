<?php
namespace App\Controllers;

use App\Services\AI\AIService;

/**
 * K-AIBA Platform - AI Controller
 * AI 기능 API 엔드포인트
 */
class AIController extends BaseController {
    /**
     * AI 챗봇 API
     */
    public function chat(): void {
        $aiService = new AIService();
        
        // JSON 입력 처리
        $input = json_decode(file_get_contents('php://input'), true);
        $message = $input['message'] ?? $this->input('message');
        $context = $input['context'] ?? $this->input('context', []);
        $sessionId = $input['session_id'] ?? $this->input('session_id');
        $page = $input['page'] ?? $this->input('page', 'home');
        
        if (empty($message)) {
            $this->json(['success' => false, 'message' => '메시지를 입력해주세요'], 400);
            return;
        }
        
        $userId = $_SESSION['user_id'] ?? null;
        
        // 세션 ID 생성 (없으면)
        if (empty($sessionId)) {
            $sessionId = uniqid('chat_', true);
        }
        
        // 페이지별 컨텍스트 추가
        $context['page'] = $page;
        $context['session_id'] = $sessionId;
        
        $result = $aiService->chat($message, $userId, $context);
        
        if ($result['success']) {
            // 페이지별 추천 질문
            $suggestions = $this->getSuggestionsByPage($page);
            
            $this->json([
                'success' => true,
                'message' => $result['content'], // JavaScript가 'message' 키를 기대함
                'response' => $result['content'], // 하위 호환성
                'session_id' => $sessionId,
                'suggestions' => $suggestions,
                'tokens' => $result['tokens'],
                'cost' => $result['cost'],
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'AI 응답 생성에 실패했습니다',
                'error' => $result['error'],
            ], 500);
        }
    }
    
    /**
     * 페이지별 추천 질문 가져오기
     */
    private function getSuggestionsByPage(string $page): array {
        $suggestions = [
            'home' => [
                '한국AI비즈협회에 대해 설명해주세요',
                '회원 혜택은 무엇인가요?',
                '어떤 정책사업이 있나요?',
            ],
            'policy' => [
                '어떤 정책사업에 지원할 수 있나요?',
                '정책사업 신청 방법을 알려주세요',
                '지원금은 얼마나 받을 수 있나요?',
            ],
            'business' => [
                '비즈니스 매칭은 어떻게 하나요?',
                '협업 기회를 찾고 싶어요',
                '투자 연결 서비스가 있나요?',
            ],
            'member' => [
                '회원 등급은 어떻게 나뉘나요?',
                '멤버십 혜택을 알려주세요',
                '회원가입 방법을 알려주세요',
            ],
            'ceo-club' => [
                'CEO 클럽은 무엇인가요?',
                '가입 조건이 있나요?',
                '어떤 혜택을 받을 수 있나요?',
            ],
        ];
        
        return $suggestions[$page] ?? $suggestions['home'];
    }
    
    /**
     * 정책사업 분석 API
     */
    public function analyzePolicyApplication(): void {
        $this->requireLogin();
        $aiService = new AIService();
        
        $projectId = $this->input('project_id');
        $applicationId = $this->input('application_id');
        
        if (empty($projectId) || empty($applicationId)) {
            $this->json(['success' => false, 'message' => '필수 파라미터가 누락되었습니다'], 400);
            return;
        }
        
        // 정책사업 정보 조회
        $project = $this->db->table('policy_projects')
            ->where('id', $projectId)
            ->first();
            
        if (!$project) {
            $this->json(['success' => false, 'message' => '정책사업을 찾을 수 없습니다'], 404);
            return;
        }
        
        // 신청 정보 조회
        $application = $this->db->table('policy_applications')
            ->where('id', $applicationId)
            ->first();
            
        if (!$application) {
            $this->json(['success' => false, 'message' => '신청 정보를 찾을 수 없습니다'], 404);
            return;
        }
        
        // AI 분석 실행
        $result = $aiService->analyzePolicyProject($project, $application);
        
        if ($result['success']) {
            // 분석 결과 저장
            $this->db->table('policy_applications')->where('id', $applicationId)->update([
                'ai_analysis' => $result['content'],
                'ai_analyzed_at' => date('Y-m-d H:i:s'),
            ]);
            
            $this->json([
                'success' => true,
                'analysis' => $result['content'],
                'tokens' => $result['tokens'],
                'cost' => $result['cost'],
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'AI 분석에 실패했습니다',
                'error' => $result['error'],
            ], 500);
        }
    }
    
    /**
     * 비즈니스 매칭 분석 API
     */
    public function matchBusinessProposal(): void {
        $this->requireLogin();
        $aiService = new AIService();
        
        $projectId = $this->input('project_id');
        $proposalId = $this->input('proposal_id');
        
        if (empty($projectId) || empty($proposalId)) {
            $this->json(['success' => false, 'message' => '필수 파라미터가 누락되었습니다'], 400);
            return;
        }
        
        // 프로젝트 정보 조회
        $project = $this->db->table('business_projects')
            ->where('id', $projectId)
            ->first();
            
        if (!$project) {
            $this->json(['success' => false, 'message' => '프로젝트를 찾을 수 없습니다'], 404);
            return;
        }
        
        // 제안 정보 조회
        $proposal = $this->db->table('match_proposals')
            ->where('id', $proposalId)
            ->first();
            
        if (!$proposal) {
            $this->json(['success' => false, 'message' => '제안 정보를 찾을 수 없습니다'], 404);
            return;
        }
        
        // AI 매칭 분석 실행
        $result = $aiService->matchBusiness($project, $proposal);
        
        if ($result['success']) {
            // 분석 결과 저장
            $this->db->table('match_proposals')->where('id', $proposalId)->update([
                'ai_analysis' => $result['content'],
                'ai_analyzed_at' => date('Y-m-d H:i:s'),
            ]);
            
            $this->json([
                'success' => true,
                'analysis' => $result['content'],
                'tokens' => $result['tokens'],
                'cost' => $result['cost'],
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'AI 매칭 분석에 실패했습니다',
                'error' => $result['error'],
            ], 500);
        }
    }
    
    /**
     * 회원가입 어시스턴트 API
     */
    public function signupAssistant(): void {
        $aiService = new AIService();
        $question = $this->input('question');
        $userData = $this->input('user_data', []);
        
        if (empty($question)) {
            $this->json(['success' => false, 'message' => '질문을 입력해주세요'], 400);
            return;
        }
        
        $result = $aiService->signupAssistant($question, $userData);
        
        if ($result['success']) {
            $this->json([
                'success' => true,
                'response' => $result['content'],
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'AI 응답 생성에 실패했습니다',
                'error' => $result['error'],
            ], 500);
        }
    }
    
    /**
     * 프롬프트 조회 API (관리자 전용)
     */
    public function getPrompts(): void {
        $this->requireAdmin();
        $aiService = new AIService();
        
        $prompts = $aiService->getPrompts();
        
        $this->json([
            'success' => true,
            'prompts' => $prompts,
        ]);
    }
    
    /**
     * AI 사용 내역 조회 API
     */
    public function getUsageHistory(): void {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        $limit = $this->input('limit', 20);
        
        $history = $this->db->table('ai_usage_logs')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->get();
        
        $this->json([
            'success' => true,
            'history' => $history,
        ]);
    }
}
