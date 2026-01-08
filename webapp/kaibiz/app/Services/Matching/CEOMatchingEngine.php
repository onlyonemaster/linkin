<?php
/**
 * CEO 맞춤 정책 매칭 엔진
 * 
 * CEO의 프로필, 관심사, 문서 분석 결과를 종합하여
 * 최적의 정책사업을 AI로 자동 매칭합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 1.0
 */

namespace App\Services\Matching;

use App\Services\Core\Database;
use App\Services\AI\DeepSeekService;

class CEOMatchingEngine
{
    private $db;
    private $deepseek;
    
    // 매칭 요소별 가중치
    private $weights = [
        'industry' => 0.25,      // 산업 분야 (25%)
        'keywords' => 0.30,      // 키워드 (30%)
        'policy_type' => 0.20,   // 정책 유형 (20%)
        'company_size' => 0.10,  // 기업 규모 (10%)
        'budget' => 0.10,        // 예산 범위 (10%)
        'ai_readiness' => 0.05   // AI 준비도 (5%)
    ];
    
    public function __construct($db = null, $deepseek = null)
    {
        if ($db) {
            $this->db = $db;
        } else {
            $dbInstance = new Database();
            $this->db = $dbInstance->getConnection();
        }
        
        $this->deepseek = $deepseek ?? new DeepSeekService();
    }
    
    /**
     * CEO에게 맞춤 정책 추천
     * 
     * @param int $ceoMemberId CEO 회원 ID
     * @param int $limit 추천 개수
     * @return array 매칭된 정책 목록
     */
    public function findMatchingPolicies($ceoMemberId, $limit = 10)
    {
        // 1. CEO 프로필 로드
        $ceoProfile = $this->loadCEOProfile($ceoMemberId);
        
        if (!$ceoProfile) {
            return [];
        }
        
        // 2. 최신 관심사 로드
        $currentInterests = $this->loadCurrentInterests($ceoMemberId);
        
        // 3. 활성 정책사업 조회
        $activePolicies = $this->getActivePolicies();
        
        // 4. 각 정책과 매칭 스코어 계산
        $matches = [];
        foreach ($activePolicies as $policy) {
            $score = $this->calculateMatchingScore($ceoProfile, $currentInterests, $policy);
            
            if ($score['total_score'] >= 70) {  // 70점 이상만
                $matches[] = [
                    'policy_id' => $policy['id'],
                    'title' => $policy['title'],
                    'summary' => $policy['summary'] ?? '',
                    'funding' => $policy['support_amount'] ?? '미정',
                    'deadline' => $policy['deadline'] ?? null,
                    'matching_score' => $score['total_score'],
                    'match_reasons' => $score['detailed_scores'],
                    'urgency' => $this->calculateUrgency($policy),
                    'ai_recommendation' => $this->generateAIRecommendation($score, $ceoProfile)
                ];
            }
        }
        
        // 5. 스코어 순 정렬
        usort($matches, function($a, $b) {
            // 긴급도가 high면 우선순위
            if ($a['urgency'] === 'high' && $b['urgency'] !== 'high') return -1;
            if ($b['urgency'] === 'high' && $a['urgency'] !== 'high') return 1;
            
            // 그 외에는 매칭 스코어 순
            return $b['matching_score'] - $a['matching_score'];
        });
        
        // 6. 상위 N개 반환
        $matches = array_slice($matches, 0, $limit);
        
        // 7. 매칭 이력 저장
        $this->saveMatchingHistory($ceoMemberId, $matches);
        
        return $matches;
    }
    
    /**
     * 매칭 스코어 계산 (다차원 알고리즘)
     * 
     * @param array $ceoProfile CEO 프로필
     * @param array $interests 관심사
     * @param array $policy 정책사업
     * @return array 스코어 정보
     */
    private function calculateMatchingScore($ceoProfile, $interests, $policy)
    {
        $scores = [];
        
        // Factor 1: 산업 분야 매칭
        $scores['industry'] = $this->matchIndustry(
            $ceoProfile['industry'], 
            $policy['target_industries']
        );
        
        // Factor 2: 키워드 매칭
        $ceoKeywords = array_merge(
            json_decode($ceoProfile['document_insights'] ?? '[]', true)['keywords'] ?? [],
            $interests['technologies'] ?? []
        );
        $scores['keywords'] = $this->matchKeywords($ceoKeywords, $policy['keywords']);
        
        // Factor 3: 정책 유형 매칭
        $scores['policy_type'] = $this->matchPolicyType(
            $interests['policy_types'] ?? [], 
            $policy['category']
        );
        
        // Factor 4: 기업 규모 적합성
        $scores['company_size'] = $this->matchCompanySize(
            $ceoProfile['company_size'], 
            $policy['target_company_size']
        );
        
        // Factor 5: 예산 범위
        $scores['budget'] = $this->matchBudget(
            $ceoProfile['revenue_range'], 
            $policy['support_amount']
        );
        
        // Factor 6: AI 준비도
        $scores['ai_readiness'] = $this->matchAIReadiness(
            $ceoProfile['ai_readiness_level'], 
            $policy['required_ai_level'] ?? 0
        );
        
        // 가중 평균 계산
        $totalScore = 0;
        $detailedScores = [];
        
        foreach ($scores as $factor => $score) {
            $weightedScore = $score * $this->weights[$factor] * 100;
            $totalScore += $weightedScore;
            
            $detailedScores[] = [
                'factor' => $factor,
                'score' => round($score * 100),
                'weight' => $this->weights[$factor],
                'detail' => $this->getMatchDetail($factor, $score, $ceoProfile, $policy)
            ];
        }
        
        return [
            'total_score' => round($totalScore),
            'detailed_scores' => $detailedScores
        ];
    }
    
    /**
     * 산업 분야 매칭
     */
    private function matchIndustry($ceoIndustry, $policyIndustries)
    {
        if (empty($policyIndustries)) return 0.8;  // 제한 없으면 높은 점수
        
        $policyIndustries = is_string($policyIndustries) 
            ? json_decode($policyIndustries, true) 
            : $policyIndustries;
        
        if (!is_array($policyIndustries)) return 0.5;
        
        // 정확히 일치
        if (in_array($ceoIndustry, $policyIndustries)) {
            return 1.0;
        }
        
        // 유사 산업군 체크 (키워드 포함)
        foreach ($policyIndustries as $industry) {
            if (strpos($ceoIndustry, $industry) !== false || strpos($industry, $ceoIndustry) !== false) {
                return 0.8;
            }
        }
        
        return 0.3;  // 불일치
    }
    
    /**
     * 키워드 매칭 (Jaccard 유사도)
     */
    private function matchKeywords($ceoKeywords, $policyKeywords)
    {
        if (empty($ceoKeywords) || empty($policyKeywords)) return 0;
        
        $policyKeywords = is_string($policyKeywords) 
            ? json_decode($policyKeywords, true) 
            : $policyKeywords;
        
        if (!is_array($policyKeywords)) return 0;
        
        // 대소문자 통일
        $ceoKeywords = array_map('strtolower', $ceoKeywords);
        $policyKeywords = array_map('strtolower', $policyKeywords);
        
        // Jaccard 유사도
        $intersection = count(array_intersect($ceoKeywords, $policyKeywords));
        $union = count(array_unique(array_merge($ceoKeywords, $policyKeywords)));
        
        if ($union == 0) return 0;
        
        return $intersection / $union;
    }
    
    /**
     * 정책 유형 매칭
     */
    private function matchPolicyType($ceoPreferences, $policyCategory)
    {
        if (empty($ceoPreferences)) return 0.5;  // 관심사 없으면 중립
        
        // 정책 카테고리 키워드 매칭
        foreach ($ceoPreferences as $pref) {
            if (strpos($policyCategory, $pref) !== false || strpos($pref, $policyCategory) !== false) {
                return 1.0;
            }
        }
        
        return 0.3;
    }
    
    /**
     * 기업 규모 적합성
     */
    private function matchCompanySize($ceoSize, $policyTargetSize)
    {
        if (empty($policyTargetSize)) return 0.8;  // 제한 없으면 높은 점수
        
        $policyTargetSize = is_string($policyTargetSize) 
            ? json_decode($policyTargetSize, true) 
            : $policyTargetSize;
        
        if (!is_array($policyTargetSize)) return 0.5;
        
        // 정확히 일치
        if (in_array($ceoSize, $policyTargetSize)) {
            return 1.0;
        }
        
        // 인접 규모
        $sizeOrder = ['STARTUP', 'SMALL', 'MEDIUM', 'LARGE'];
        $ceoIndex = array_search($ceoSize, $sizeOrder);
        
        foreach ($policyTargetSize as $targetSize) {
            $targetIndex = array_search($targetSize, $sizeOrder);
            if ($targetIndex !== false && abs($ceoIndex - $targetIndex) <= 1) {
                return 0.7;
            }
        }
        
        return 0.3;
    }
    
    /**
     * 예산 범위 매칭
     */
    private function matchBudget($ceoRevenue, $policySupportAmount)
    {
        // TODO: 매출 규모와 지원금 규모의 적정성 판단
        // 현재는 단순화
        return 0.8;
    }
    
    /**
     * AI 준비도 매칭
     */
    private function matchAIReadiness($ceoLevel, $requiredLevel)
    {
        if ($requiredLevel == 0) return 0.8;  // 요구사항 없으면 높은 점수
        
        $diff = $ceoLevel - $requiredLevel;
        
        if ($diff >= 0) {
            return 1.0;  // 요구사항 충족
        } else if ($diff >= -20) {
            return 0.7;  // 약간 부족
        } else {
            return 0.4;  // 많이 부족
        }
    }
    
    /**
     * 긴급도 계산
     */
    private function calculateUrgency($policy)
    {
        if (empty($policy['deadline'])) return 'normal';
        
        $deadline = strtotime($policy['deadline']);
        $now = time();
        $daysLeft = ($deadline - $now) / 86400;
        
        if ($daysLeft <= 7) {
            return 'high';
        } else if ($daysLeft <= 14) {
            return 'medium';
        } else {
            return 'normal';
        }
    }
    
    /**
     * AI 추천 메시지 생성
     */
    private function generateAIRecommendation($score, $ceoProfile)
    {
        $totalScore = $score['total_score'];
        
        if ($totalScore >= 95) {
            return "강력 추천: 귀사의 프로필과 {$totalScore}% 일치합니다!";
        } else if ($totalScore >= 85) {
            return "추천: 귀사에 적합한 정책입니다 (매칭도 {$totalScore}%)";
        } else if ($totalScore >= 75) {
            return "검토 권장: 관심사와 부분적으로 일치합니다 (매칭도 {$totalScore}%)";
        } else {
            return "참고: 일부 조건이 맞습니다 (매칭도 {$totalScore}%)";
        }
    }
    
    /**
     * 매칭 상세 정보 생성
     */
    private function getMatchDetail($factor, $score, $ceoProfile, $policy)
    {
        $percentage = round($score * 100);
        
        switch ($factor) {
            case 'industry':
                return "산업 분야 일치도: {$percentage}%";
            case 'keywords':
                return "키워드 일치도: {$percentage}%";
            case 'policy_type':
                return "정책 유형 적합도: {$percentage}%";
            case 'company_size':
                return "기업 규모 적합도: {$percentage}%";
            case 'budget':
                return "예산 범위 적합도: {$percentage}%";
            case 'ai_readiness':
                return "AI 준비도 적합도: {$percentage}%";
            default:
                return "{$percentage}%";
        }
    }
    
    /**
     * CEO 프로필 로드
     */
    private function loadCEOProfile($ceoMemberId)
    {
        $stmt = $this->db->prepare("SELECT * FROM ceo_club_members WHERE id = ?");
        $stmt->execute([$ceoMemberId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    /**
     * 최신 관심사 로드
     */
    private function loadCurrentInterests($ceoMemberId)
    {
        $stmt = $this->db->prepare("
            SELECT interests 
            FROM ceo_interests_tracking 
            WHERE ceo_member_id = ? 
            AND is_active = 1 
            ORDER BY created_at DESC 
            LIMIT 1
        ");
        $stmt->execute([$ceoMemberId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        return $result ? json_decode($result['interests'], true) : [];
    }
    
    /**
     * 활성 정책사업 조회
     */
    private function getActivePolicies()
    {
        // TODO: 실제 정책사업 테이블 구조에 맞게 수정
        $stmt = $this->db->query("
            SELECT 
                id,
                title,
                category,
                summary,
                support_amount,
                deadline,
                target_industries,
                target_company_size,
                keywords,
                status
            FROM policy_projects
            WHERE status = 'active'
            AND (deadline IS NULL OR deadline >= CURDATE())
            ORDER BY created_at DESC
            LIMIT 100
        ");
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * 매칭 이력 저장
     */
    private function saveMatchingHistory($ceoMemberId, $matches)
    {
        foreach ($matches as $match) {
            try {
                $stmt = $this->db->prepare("
                    INSERT INTO ceo_matching_history 
                    (ceo_member_id, policy_id, matching_type, matching_score, match_reasons, created_at)
                    VALUES (?, ?, 'AUTO', ?, ?, NOW())
                    ON DUPLICATE KEY UPDATE 
                        matching_score = VALUES(matching_score),
                        match_reasons = VALUES(match_reasons),
                        created_at = NOW()
                ");
                
                $stmt->execute([
                    $ceoMemberId,
                    $match['policy_id'],
                    $match['matching_score'],
                    json_encode($match['match_reasons'], JSON_UNESCAPED_UNICODE)
                ]);
            } catch (\Exception $e) {
                error_log('매칭 이력 저장 오류: ' . $e->getMessage());
            }
        }
    }
    
    /**
     * 매칭 통계 조회
     */
    public function getMatchingStats($ceoMemberId)
    {
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(*) as total_matches,
                AVG(matching_score) as avg_score,
                MAX(matching_score) as max_score,
                COUNT(CASE WHEN ceo_action = 'APPLIED' THEN 1 END) as applied_count,
                COUNT(CASE WHEN ceo_action = 'SAVED' THEN 1 END) as saved_count
            FROM ceo_matching_history
            WHERE ceo_member_id = ?
        ");
        $stmt->execute([$ceoMemberId]);
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
