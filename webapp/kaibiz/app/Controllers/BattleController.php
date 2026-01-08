<?php
/**
 * AI vs CEO 경영대결 - Battle Controller
 * 
 * 대결 시스템의 컨트롤러
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-08
 * @version 1.0
 */

namespace App\Controllers;

use App\Services\BattleService;
use App\Services\AIStrategyService;

class BattleController extends BaseController {
    
    private $battleService;
    private $aiStrategyService;
    
    public function __construct() {
        $this->battleService = new BattleService();
        $this->aiStrategyService = new AIStrategyService();
    }
    
    /**
     * 대결 메인 페이지
     * GET /battle
     */
    public function index() {
        // 현재 라운드 조회
        $currentRound = $this->battleService->getCurrentRound();
        
        // 사용자 전적 조회
        $currentUser = $this->getCurrentUser();
        $userStats = null;
        if ($currentUser) {
            $userStats = $this->battleService->getUserStats($currentUser['id']);
        }
        
        // 리더보드 TOP 10
        $leaderboard = $this->battleService->getLeaderboard(10);
        
        $this->view('Battle/index', [
            'pageTitle' => 'AI vs CEO 경영대결',
            'currentRound' => $currentRound,
            'userStats' => $userStats,
            'leaderboard' => $leaderboard
        ]);
    }
    
    /**
     * 전략 제출 페이지
     * GET /battle/submit
     */
    public function submit() {
        // 로그인 체크
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            $this->redirect('/member/login?redirect=/battle/submit');
            return;
        }
        
        // 현재 라운드 조회
        $currentRound = $this->battleService->getCurrentRound();
        
        if (!$currentRound) {
            $_SESSION['error'] = '현재 진행 중인 라운드가 없습니다.';
            $this->redirect('/battle');
            return;
        }
        
        if ($currentRound['current_status'] !== 'submission') {
            $_SESSION['error'] = '현재 전략 제출 기간이 아닙니다.';
            $this->redirect('/battle');
            return;
        }
        
        $this->view('Battle/submit', [
            'pageTitle' => '전략 제출 - AI vs CEO 경영대결',
            'round' => $currentRound
        ]);
    }
    
    /**
     * 전략 제출 처리
     * POST /battle/strategy/submit
     */
    public function submitStrategy() {
        header('Content-Type: application/json');
        
        // 로그인 체크
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            echo json_encode([
                'success' => false,
                'message' => '로그인이 필요합니다.'
            ]);
            return;
        }
        
        // POST 데이터 받기
        $data = [
            'round_id' => $_POST['round_id'] ?? null,
            'title' => $_POST['title'] ?? '',
            'immediate_action' => $_POST['immediate_action'] ?? '',
            'short_term_strategy' => $_POST['short_term_strategy'] ?? '',
            'mid_term_strategy' => $_POST['mid_term_strategy'] ?? '',
            'expected_results' => $_POST['expected_results'] ?? '',
            'risk_management' => $_POST['risk_management'] ?? ''
        ];
        
        // 전략 제출
        $result = $this->battleService->submitStrategy($data, $currentUser['id']);
        
        echo json_encode($result);
    }
    
    /**
     * 투표 페이지
     * GET /battle/vote
     */
    public function vote() {
        // 현재 라운드 조회
        $currentRound = $this->battleService->getCurrentRound();
        
        if (!$currentRound) {
            $_SESSION['error'] = '현재 진행 중인 라운드가 없습니다.';
            $this->redirect('/battle');
            return;
        }
        
        if ($currentRound['current_status'] !== 'voting') {
            $_SESSION['error'] = '현재 투표 기간이 아닙니다.';
            $this->redirect('/battle');
            return;
        }
        
        // 라운드 전략 목록
        $strategies = $this->battleService->getRoundStrategies($currentRound['id']);
        
        // 사용자 투표 확인
        $currentUser = $this->getCurrentUser();
        $userVote = null;
        if ($currentUser) {
            $userVote = $this->getUserVote($currentRound['id'], $currentUser['id']);
        }
        
        $this->view('Battle/vote', [
            'pageTitle' => '투표 - AI vs CEO 경영대결',
            'round' => $currentRound,
            'strategies' => $strategies,
            'userVote' => $userVote
        ]);
    }
    
    /**
     * 투표 처리
     * POST /battle/vote
     */
    public function castVote() {
        header('Content-Type: application/json');
        
        // 로그인 체크
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            echo json_encode([
                'success' => false,
                'message' => '로그인이 필요합니다.'
            ]);
            return;
        }
        
        $roundId = $_POST['round_id'] ?? null;
        $strategyId = $_POST['strategy_id'] ?? null;
        
        if (!$roundId || !$strategyId) {
            echo json_encode([
                'success' => false,
                'message' => '필수 파라미터가 없습니다.'
            ]);
            return;
        }
        
        // 투표 처리
        $result = $this->battleService->castVote($roundId, $strategyId, $currentUser['id']);
        
        echo json_encode($result);
    }
    
    /**
     * 전략 상세 보기
     * GET /battle/strategy/{id}
     */
    public function viewStrategy($strategyId) {
        $strategy = $this->getStrategy($strategyId);
        
        if (!$strategy) {
            $_SESSION['error'] = '존재하지 않는 전략입니다.';
            $this->redirect('/battle');
            return;
        }
        
        // 조회수 증가
        $this->incrementViews($strategyId);
        
        // 댓글 조회
        $comments = $this->getStrategyComments($strategyId);
        
        $this->view('Battle/strategy', [
            'pageTitle' => $strategy['title'] . ' - AI vs CEO 경영대결',
            'strategy' => $strategy,
            'comments' => $comments
        ]);
    }
    
    /**
     * 리더보드 페이지
     * GET /battle/leaderboard
     */
    public function leaderboard() {
        $leaderboard = $this->battleService->getLeaderboard(50);
        
        // 현재 사용자 순위
        $currentUser = $this->getCurrentUser();
        $myRank = null;
        if ($currentUser) {
            $userStats = $this->battleService->getUserStats($currentUser['id']);
            if ($userStats) {
                $myRank = $userStats['current_rank'];
            }
        }
        
        $this->view('Battle/leaderboard', [
            'pageTitle' => '리더보드 - AI vs CEO 경영대결',
            'leaderboard' => $leaderboard,
            'myRank' => $myRank
        ]);
    }
    
    /**
     * 내 전적 페이지
     * GET /battle/my-stats
     */
    public function myStats() {
        // 로그인 체크
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            $this->redirect('/member/login?redirect=/battle/my-stats');
            return;
        }
        
        $userStats = $this->battleService->getUserStats($currentUser['id']);
        
        // 대결 이력 조회 (최근 10개)
        $history = $this->getUserBattleHistory($currentUser['id'], 10);
        
        $this->view('Battle/my-stats', [
            'pageTitle' => '내 전적 - AI vs CEO 경영대결',
            'stats' => $userStats,
            'history' => $history
        ]);
    }
    
    /**
     * API: 현재 라운드 정보
     * GET /api/battle/current-round
     */
    public function apiCurrentRound() {
        header('Content-Type: application/json');
        
        $currentRound = $this->battleService->getCurrentRound();
        
        echo json_encode([
            'success' => true,
            'data' => $currentRound
        ]);
    }
    
    /**
     * API: 실시간 득표 현황
     * GET /api/battle/round/{id}/votes
     */
    public function apiRoundVotes($roundId) {
        header('Content-Type: application/json');
        
        $strategies = $this->battleService->getRoundStrategies($roundId);
        
        $votes = [];
        foreach ($strategies as $strategy) {
            $votes[] = [
                'strategy_id' => $strategy['id'],
                'username' => $strategy['is_ai_strategy'] ? 'AI' : $strategy['username'],
                'is_ai' => $strategy['is_ai_strategy'],
                'votes' => $strategy['votes']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'data' => $votes
        ]);
    }
    
    // ============================================
    // 헬퍼 메서드
    // ============================================
    
    /**
     * 사용자 투표 조회
     */
    private function getUserVote($roundId, $userId) {
        $db = new \App\Services\Core\Database();
        $vote = $db->query("
            SELECT * FROM battle_votes 
            WHERE round_id = ? AND voter_user_id = ?
            LIMIT 1
        ", [$roundId, $userId]);
        
        return !empty($vote) ? $vote[0] : null;
    }
    
    /**
     * 전략 조회
     */
    private function getStrategy($strategyId) {
        $db = new \App\Services\Core\Database();
        $strategy = $db->query("
            SELECT 
                s.*,
                u.username,
                u.user_id as user_display_id
            FROM battle_strategies s
            LEFT JOIN users u ON s.user_id = u.id
            WHERE s.id = ?
            LIMIT 1
        ", [$strategyId]);
        
        return !empty($strategy) ? $strategy[0] : null;
    }
    
    /**
     * 조회수 증가
     */
    private function incrementViews($strategyId) {
        $db = new \App\Services\Core\Database();
        $db->query("
            UPDATE battle_strategies 
            SET views = views + 1 
            WHERE id = ?
        ", [$strategyId]);
    }
    
    /**
     * 전략 댓글 조회
     */
    private function getStrategyComments($strategyId) {
        $db = new \App\Services\Core\Database();
        $comments = $db->query("
            SELECT 
                c.*,
                u.username,
                u.user_id as user_display_id
            FROM battle_comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.strategy_id = ? AND c.status = 'active'
            ORDER BY c.created_at ASC
        ", [$strategyId]);
        
        return $comments ?? [];
    }
    
    /**
     * 사용자 대결 이력 조회
     */
    private function getUserBattleHistory($userId, $limit = 10) {
        $db = new \App\Services\Core\Database();
        
        $sql = "
            SELECT 
                r.id as round_id,
                r.round_number,
                r.title,
                s.id as strategy_id,
                s.votes,
                br.winner_user_id,
                br.ai_votes,
                br.announced_at as date,
                CASE 
                    WHEN br.winner_user_id = ? THEN 'win'
                    ELSE 'lose'
                END as result,
                ROUND((s.votes / (s.votes + br.ai_votes) * 100), 1) as vote_percentage
            FROM battle_strategies s
            JOIN battle_rounds r ON s.round_id = r.id
            LEFT JOIN battle_results br ON r.id = br.round_id
            WHERE s.user_id = ?
            AND r.status = 'completed'
            ORDER BY br.announced_at DESC
            LIMIT ?
        ";
        
        try {
            $result = $db->execute($sql, [$userId, $userId, $limit]);
            return $result ?? [];
        } catch (\Exception $e) {
            error_log("Error fetching battle history: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * AI 전략 자동 생성 (Admin only)
     * POST /api/battle/generate-ai-strategy/{roundId}
     */
    public function generateAIStrategy($roundId) {
        header('Content-Type: application/json');
        
        // 로그인 및 권한 체크
        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['role'] !== 'admin') {
            echo json_encode([
                'success' => false,
                'message' => '권한이 없습니다.'
            ]);
            return;
        }
        
        try {
            // AI 전략 생성
            $result = $this->aiStrategyService->autoGenerateStrategyForRound($roundId);
            
            echo json_encode($result);
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * AI 전략 수동 생성 트리거 (테스트용)
     * GET /battle/admin/generate-ai/{roundId}
     */
    public function adminGenerateAI($roundId) {
        // 로그인 및 권한 체크
        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['role'] !== 'admin') {
            $_SESSION['error'] = '권한이 없습니다.';
            $this->redirect('/battle');
            return;
        }
        
        try {
            // AI 전략 생성
            $result = $this->aiStrategyService->autoGenerateStrategyForRound($roundId);
            
            if ($result['success']) {
                $_SESSION['success'] = 'AI 전략이 생성되었습니다.';
            } else {
                $_SESSION['error'] = $result['message'];
            }
            
        } catch (\Exception $e) {
            $_SESSION['error'] = 'AI 전략 생성 실패: ' . $e->getMessage();
        }
        
        $this->redirect('/battle');
    }
}
