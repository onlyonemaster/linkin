<?php
/**
 * AI vs CEO 경영대결 - Battle Service
 * 
 * 대결 시스템의 핵심 비즈니스 로직을 처리합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-08
 * @version 1.0
 */

namespace App\Services;

use App\Services\Core\Database;
use Exception;

class BattleService {
    
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * 현재 진행 중인 라운드 조회
     * 
     * @return array|null 현재 라운드 정보
     */
    public function getCurrentRound() {
        try {
            $round = $this->db->execute("SELECT * FROM view_current_round LIMIT 1");
            
            if (empty($round)) {
                return null;
            }
            
            $round = $round[0];
            
            // 시나리오 상세 정보 파싱
            if (!empty($round['scenario_details'])) {
                $round['scenario_details'] = json_decode($round['scenario_details'], true);
            }
            
            return $round;
            
        } catch (Exception $e) {
            error_log("getCurrentRound 오류: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * 특정 라운드 조회
     * 
     * @param int $roundId 라운드 ID
     * @return array|null 라운드 정보
     */
    public function getRound($roundId) {
        try {
            $round = $this->db->table('battle_rounds')
                             ->where('id', $roundId)
                             ->first();
            
            if ($round && !empty($round['scenario_details'])) {
                $round['scenario_details'] = json_decode($round['scenario_details'], true);
            }
            
            return $round;
            
        } catch (Exception $e) {
            error_log("getRound 오류: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * 전략 제출 검증
     * 
     * @param array $data 전략 데이터
     * @return array 검증 결과
     */
    public function validateStrategy($data) {
        $errors = [];
        
        // 필수 필드 체크
        $required = [
            'round_id' => '라운드',
            'title' => '제목',
            'immediate_action' => '즉각 조치',
            'short_term_strategy' => '단기 전략',
            'mid_term_strategy' => '중기 전략',
            'expected_results' => '예상 결과',
            'risk_management' => '리스크 관리'
        ];
        
        foreach ($required as $field => $label) {
            if (empty($data[$field])) {
                $errors[] = "{$label}은(는) 필수 항목입니다.";
            }
        }
        
        // 글자 수 체크
        $minLength = [
            'title' => 10,
            'immediate_action' => 100,
            'short_term_strategy' => 200,
            'mid_term_strategy' => 200,
            'expected_results' => 100,
            'risk_management' => 150
        ];
        
        foreach ($minLength as $field => $min) {
            if (!empty($data[$field]) && mb_strlen($data[$field]) < $min) {
                $label = $required[$field] ?? $field;
                $errors[] = "{$label}은(는) 최소 {$min}자 이상이어야 합니다.";
            }
        }
        
        // 라운드 상태 체크
        if (!empty($data['round_id'])) {
            $round = $this->getRound($data['round_id']);
            
            if (!$round) {
                $errors[] = "존재하지 않는 라운드입니다.";
            } elseif ($round['status'] !== 'submission') {
                $errors[] = "현재 전략 제출 기간이 아닙니다.";
            } elseif (strtotime($round['submission_end']) < time()) {
                $errors[] = "전략 제출 기간이 종료되었습니다.";
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * 전략 제출
     * 
     * @param array $data 전략 데이터
     * @param int $userId 사용자 ID
     * @return array 결과
     */
    public function submitStrategy($data, $userId) {
        try {
            // 검증
            $validation = $this->validateStrategy($data);
            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'errors' => $validation['errors']
                ];
            }
            
            // 중복 제출 체크
            $existing = $this->db->execute("
                SELECT id FROM battle_strategies 
                WHERE round_id = ? AND user_id = ? AND status != 'draft'
                LIMIT 1
            ", [$data['round_id'], $userId]);
            
            if (!empty($existing)) {
                return [
                    'success' => false,
                    'errors' => ['이미 이 라운드에 전략을 제출하셨습니다.']
                ];
            }
            
            // 글자 수 계산
            $wordCount = mb_strlen(
                $data['immediate_action'] .
                $data['short_term_strategy'] .
                $data['mid_term_strategy'] .
                $data['expected_results'] .
                $data['risk_management']
            );
            
            // 전략 스타일 감지
            $strategyStyle = $this->detectStrategyStyle($data);
            
            // 데이터베이스 저장
            $strategyId = $this->db->table('battle_strategies')->insert([
                'round_id' => $data['round_id'],
                'user_id' => $userId,
                'title' => $data['title'],
                'immediate_action' => $data['immediate_action'],
                'short_term_strategy' => $data['short_term_strategy'],
                'mid_term_strategy' => $data['mid_term_strategy'],
                'expected_results' => $data['expected_results'],
                'risk_management' => $data['risk_management'],
                'word_count' => $wordCount,
                'strategy_style' => $strategyStyle,
                'status' => 'submitted',
                'submitted_at' => date('Y-m-d H:i:s')
            ]);
            
            // XP 보상
            $this->db->execute("
                UPDATE users 
                SET xp = COALESCE(xp, 0) + 100 
                WHERE id = ?
            ", [$userId]);
            
            return [
                'success' => true,
                'strategy_id' => $strategyId,
                'message' => '전략이 성공적으로 제출되었습니다! +100 XP'
            ];
            
        } catch (Exception $e) {
            error_log("submitStrategy 오류: " . $e->getMessage());
            return [
                'success' => false,
                'errors' => ['전략 제출 중 오류가 발생했습니다.']
            ];
        }
    }
    
    /**
     * 전략 스타일 감지
     * 
     * @param array $data 전략 데이터
     * @return string 스타일 (aggressive/balanced/conservative)
     */
    private function detectStrategyStyle($data) {
        $text = strtolower(implode(' ', [
            $data['immediate_action'] ?? '',
            $data['short_term_strategy'] ?? '',
            $data['mid_term_strategy'] ?? ''
        ]));
        
        // 키워드 기반 판별
        $aggressive_keywords = ['공격적', '적극', '확대', '성장', '투자', '확장', '빠른', '대담'];
        $conservative_keywords = ['안정', '보수적', '점진적', '신중', '검토', '단계적', '안전', '리스크'];
        
        $aggressive_count = 0;
        $conservative_count = 0;
        
        foreach ($aggressive_keywords as $keyword) {
            $aggressive_count += substr_count($text, $keyword);
        }
        
        foreach ($conservative_keywords as $keyword) {
            $conservative_count += substr_count($text, $keyword);
        }
        
        if ($aggressive_count > $conservative_count * 1.5) {
            return 'aggressive';
        } elseif ($conservative_count > $aggressive_count * 1.5) {
            return 'conservative';
        } else {
            return 'balanced';
        }
    }
    
    /**
     * 투표하기
     * 
     * @param int $roundId 라운드 ID
     * @param int $strategyId 전략 ID
     * @param int $userId 투표자 ID
     * @return array 결과
     */
    public function castVote($roundId, $strategyId, $userId) {
        try {
            // 라운드 상태 체크
            $round = $this->getRound($roundId);
            if (!$round) {
                return ['success' => false, 'message' => '존재하지 않는 라운드입니다.'];
            }
            
            if ($round['status'] !== 'voting') {
                return ['success' => false, 'message' => '현재 투표 기간이 아닙니다.'];
            }
            
            // 본인 전략 체크
            $ownStrategy = $this->db->execute("
                SELECT id FROM battle_strategies 
                WHERE id = ? AND user_id = ?
                LIMIT 1
            ", [$strategyId, $userId]);
            
            if (!empty($ownStrategy)) {
                return ['success' => false, 'message' => '본인의 전략에는 투표할 수 없습니다.'];
            }
            
            // 전략 타입 확인
            $strategy = $this->db->table('battle_strategies')
                                 ->where('id', $strategyId)
                                 ->first();
            
            if (!$strategy) {
                return ['success' => false, 'message' => '존재하지 않는 전략입니다.'];
            }
            
            $voteType = $strategy['is_ai_strategy'] ? 'ai' : 'human';
            
            // 중복 투표 체크 (UPDATE 또는 INSERT)
            $existing = $this->db->execute("
                SELECT id FROM battle_votes 
                WHERE round_id = ? AND voter_user_id = ?
                LIMIT 1
            ", [$roundId, $userId]);
            
            if (!empty($existing)) {
                // 기존 투표 업데이트
                $this->db->execute("
                    UPDATE battle_votes 
                    SET strategy_id = ?, vote_type = ?, updated_at = NOW()
                    WHERE round_id = ? AND voter_user_id = ?
                ", [$strategyId, $voteType, $roundId, $userId]);
                
                $message = '투표가 변경되었습니다!';
            } else {
                // 새 투표
                $this->db->table('battle_votes')->insert([
                    'round_id' => $roundId,
                    'voter_user_id' => $userId,
                    'strategy_id' => $strategyId,
                    'vote_type' => $voteType,
                    'vote_weight' => 1.00
                ]);
                
                // XP 보상
                $this->db->execute("
                    UPDATE users 
                    SET xp = COALESCE(xp, 0) + 10 
                    WHERE id = ?
                ", [$userId]);
                
                $message = '투표가 완료되었습니다! +10 XP';
            }
            
            return [
                'success' => true,
                'message' => $message
            ];
            
        } catch (Exception $e) {
            error_log("castVote 오류: " . $e->getMessage());
            return [
                'success' => false,
                'message' => '투표 중 오류가 발생했습니다.'
            ];
        }
    }
    
    /**
     * 라운드의 모든 전략 조회
     * 
     * @param int $roundId 라운드 ID
     * @return array 전략 목록
     */
    public function getRoundStrategies($roundId) {
        try {
            $strategies = $this->db->execute("
                SELECT 
                    s.*,
                    u.username,
                    u.user_id as user_display_id,
                    (SELECT COUNT(*) FROM battle_comments WHERE strategy_id = s.id AND status = 'active') as comments_count
                FROM battle_strategies s
                LEFT JOIN users u ON s.user_id = u.id
                WHERE s.round_id = ? 
                  AND s.status = 'published'
                ORDER BY s.is_ai_strategy DESC, s.votes DESC, s.created_at ASC
            ", [$roundId]);
            
            return $strategies ?? [];
            
        } catch (Exception $e) {
            error_log("getRoundStrategies 오류: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * 사용자 전적 조회
     * 
     * @param int $userId 사용자 ID
     * @return array|null 전적 정보
     */
    public function getUserStats($userId) {
        try {
            $stats = $this->db->table('battle_user_stats')
                             ->where('user_id', $userId)
                             ->first();
            
            if ($stats) {
                // JSON 필드 파싱
                if (!empty($stats['category_stats'])) {
                    $stats['category_stats'] = json_decode($stats['category_stats'], true);
                }
                if (!empty($stats['badges_earned'])) {
                    $stats['badges_earned'] = json_decode($stats['badges_earned'], true);
                }
            }
            
            return $stats;
            
        } catch (Exception $e) {
            error_log("getUserStats 오류: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * 리더보드 조회
     * 
     * @param int $limit 제한 수
     * @return array 리더보드
     */
    public function getLeaderboard($limit = 10) {
        try {
            $leaderboard = $this->db->execute("
                SELECT * FROM view_battle_leaderboard 
                LIMIT ?
            ", [$limit]);
            
            return $leaderboard ?? [];
            
        } catch (Exception $e) {
            error_log("getLeaderboard 오류: " . $e->getMessage());
            return [];
        }
    }
}
