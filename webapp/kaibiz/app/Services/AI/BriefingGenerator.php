<?php
/**
 * AI 브리핑 생성 서비스
 * 
 * CEO 맞춤형 일일/주간 브리핑 자동 생성
 * - 관심사 기반 뉴스 큐레이션
 * - 정책 업데이트 요약
 * - 업계 트렌드 분석
 * - AI 인사이트 제공
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 1.0
 */

namespace App\Services\AI;

use PDO;

class BriefingGenerator
{
    private $db;
    private $deepseekService;
    
    public function __construct($db, $deepseekService)
    {
        $this->db = $db;
        $this->deepseekService = $deepseekService;
    }
    
    /**
     * CEO 맞춤형 브리핑 생성
     * 
     * @param int $ceoMemberId CEO 회원 ID
     * @param string $type 브리핑 유형 (daily, weekly)
     * @return array 브리핑 데이터
     */
    public function generateBriefing($ceoMemberId, $type = 'daily')
    {
        // 1. CEO 프로필 및 관심사 로드
        $ceoProfile = $this->loadCeoProfile($ceoMemberId);
        $interests = $this->loadCeoInterests($ceoMemberId);
        
        // 2. 콘텐츠 수집
        $news = $this->collectRelevantNews($interests, $type);
        $policyUpdates = $this->collectPolicyUpdates($ceoMemberId, $type);
        $trends = $this->analyzeTrends($interests, $type);
        
        // 3. AI 기반 인사이트 생성
        $aiInsights = $this->generateAIInsights($ceoProfile, $interests, $news, $policyUpdates, $trends);
        
        // 4. 브리핑 구조화
        $briefing = [
            'ceo_member_id' => $ceoMemberId,
            'briefing_type' => $type,
            'generated_at' => date('Y-m-d H:i:s'),
            'sections' => [
                'summary' => $this->generateSummary($news, $policyUpdates, $trends),
                'news' => $news,
                'policy_updates' => $policyUpdates,
                'trends' => $trends,
                'ai_insights' => $aiInsights,
                'recommendations' => $this->generateRecommendations($ceoProfile, $interests, $aiInsights)
            ],
            'metadata' => [
                'news_count' => count($news),
                'policy_count' => count($policyUpdates),
                'trend_count' => count($trends),
                'reading_time_minutes' => $this->estimateReadingTime($news, $policyUpdates, $trends)
            ]
        ];
        
        // 5. 데이터베이스에 저장
        $briefingId = $this->saveBriefing($briefing);
        $briefing['id'] = $briefingId;
        
        return $briefing;
    }
    
    /**
     * CEO 프로필 로드
     */
    private function loadCeoProfile($ceoMemberId)
    {
        $stmt = $this->db->prepare("
            SELECT cm.*, u.email, u.username
            FROM ceo_club_members cm
            JOIN users u ON cm.user_id = u.id
            WHERE cm.id = ?
        ");
        $stmt->execute([$ceoMemberId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * CEO 관심사 로드
     */
    private function loadCeoInterests($ceoMemberId)
    {
        $stmt = $this->db->prepare("
            SELECT interests, priority_scores
            FROM ceo_interests_tracking
            WHERE ceo_member_id = ? 
            AND (expires_at IS NULL OR expires_at > NOW())
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmt->execute([$ceoMemberId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            return [
                'interests' => json_decode($result['interests'], true),
                'priority_scores' => json_decode($result['priority_scores'], true)
            ];
        }
        
        return ['interests' => [], 'priority_scores' => []];
    }
    
    /**
     * 관련 뉴스 수집
     */
    private function collectRelevantNews($interests, $type = 'daily')
    {
        $days = $type === 'daily' ? 1 : 7;
        
        // 관심사 키워드 추출
        $keywords = [];
        if (!empty($interests['interests'])) {
            foreach ($interests['interests'] as $category => $items) {
                $keywords = array_merge($keywords, $items);
            }
        }
        
        // 외부 뉴스 API 호출 (예: NewsAPI, Naver News API 등)
        // TODO: 실제 뉴스 API 연동
        
        // 임시 데이터 (실제로는 API에서 가져옴)
        $newsData = $this->fetchNewsFromAPI($keywords, $days);
        
        // AI 기반 관련도 점수 계산
        $scoredNews = [];
        foreach ($newsData as $news) {
            $relevanceScore = $this->calculateNewsRelevance($news, $interests);
            if ($relevanceScore > 0.5) { // 관련도 50% 이상만
                $news['relevance_score'] = $relevanceScore;
                $scoredNews[] = $news;
            }
        }
        
        // 관련도 순 정렬
        usort($scoredNews, function($a, $b) {
            return $b['relevance_score'] <=> $a['relevance_score'];
        });
        
        // 상위 N개만 반환
        $limit = $type === 'daily' ? 5 : 10;
        return array_slice($scoredNews, 0, $limit);
    }
    
    /**
     * 정책 업데이트 수집
     */
    private function collectPolicyUpdates($ceoMemberId, $type = 'daily')
    {
        $days = $type === 'daily' ? 1 : 7;
        $dateFrom = date('Y-m-d', strtotime("-{$days} days"));
        
        // 1. 신규 등록된 정책
        $stmt = $this->db->prepare("
            SELECT 
                id as policy_id,
                title,
                summary,
                agency_name,
                business_type,
                created_at,
                'NEW' as update_type
            FROM policy_raw_data
            WHERE created_at >= ?
            AND status = 'ACTIVE'
            ORDER BY created_at DESC
            LIMIT 5
        ");
        $stmt->execute([$dateFrom]);
        $newPolicies = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 2. 마감 임박 정책 (7일 이내)
        $stmt = $this->db->prepare("
            SELECT 
                id as policy_id,
                title,
                summary,
                agency_name,
                business_type,
                deadline,
                DATEDIFF(deadline, NOW()) as days_left,
                'DEADLINE_APPROACHING' as update_type
            FROM policy_raw_data
            WHERE deadline BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)
            AND status = 'ACTIVE'
            ORDER BY deadline ASC
            LIMIT 5
        ");
        $stmt->execute();
        $urgentPolicies = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 3. CEO에게 매칭된 새로운 정책
        require_once __DIR__ . '/../Matching/CEOMatchingEngine.php';
        $matchingEngine = new \CEOMatchingEngine($this->db, $this->deepseekService);
        $matchedPolicies = $matchingEngine->getMatchedPolicies($ceoMemberId, [
            'min_score' => 70,
            'page' => 1,
            'per_page' => 5,
            'sort_by' => 'score'
        ]);
        
        foreach ($matchedPolicies as &$policy) {
            $policy['update_type'] = 'MATCHED';
        }
        
        // 통합 및 중복 제거
        $allUpdates = array_merge($newPolicies, $urgentPolicies, $matchedPolicies);
        $uniqueUpdates = [];
        $seen = [];
        
        foreach ($allUpdates as $update) {
            $policyId = $update['policy_id'];
            if (!isset($seen[$policyId])) {
                $seen[$policyId] = true;
                $uniqueUpdates[] = $update;
            }
        }
        
        return array_slice($uniqueUpdates, 0, 10);
    }
    
    /**
     * 트렌드 분석
     */
    private function analyzeTrends($interests, $type = 'daily')
    {
        // AI 업계 트렌드 분석
        $trends = [];
        
        // 관심사 기반 트렌드 키워드
        $trendKeywords = [];
        if (!empty($interests['interests']['technologies'])) {
            $trendKeywords = array_merge($trendKeywords, $interests['interests']['technologies']);
        }
        
        // DeepSeek AI를 활용한 트렌드 분석
        if (!empty($trendKeywords)) {
            $prompt = $this->buildTrendAnalysisPrompt($trendKeywords, $type);
            $aiResponse = $this->deepseekService->chat($prompt);
            
            if ($aiResponse && isset($aiResponse['content'])) {
                $trends = $this->parseTrendAnalysis($aiResponse['content']);
            }
        }
        
        return $trends;
    }
    
    /**
     * AI 인사이트 생성
     */
    private function generateAIInsights($ceoProfile, $interests, $news, $policyUpdates, $trends)
    {
        // DeepSeek AI를 활용한 인사이트 생성
        $prompt = $this->buildInsightsPrompt($ceoProfile, $interests, $news, $policyUpdates, $trends);
        $aiResponse = $this->deepseekService->chat($prompt);
        
        if ($aiResponse && isset($aiResponse['content'])) {
            return $this->parseInsights($aiResponse['content']);
        }
        
        return [];
    }
    
    /**
     * 추천사항 생성
     */
    private function generateRecommendations($ceoProfile, $interests, $aiInsights)
    {
        $recommendations = [];
        
        // 1. 정책 신청 추천
        $recommendations['policies'] = [
            'title' => '신청 추천 정책',
            'items' => [],
            'priority' => 'high'
        ];
        
        // 2. 네트워킹 추천
        $recommendations['networking'] = [
            'title' => '추천 네트워킹',
            'items' => [],
            'priority' => 'medium'
        ];
        
        // 3. 학습 콘텐츠 추천
        $recommendations['learning'] = [
            'title' => '추천 학습 콘텐츠',
            'items' => [],
            'priority' => 'low'
        ];
        
        // AI 인사이트 기반 추천 생성
        // TODO: 구체적인 추천 로직 구현
        
        return $recommendations;
    }
    
    /**
     * 요약 생성
     */
    private function generateSummary($news, $policyUpdates, $trends)
    {
        $summary = [
            'headline' => '',
            'key_points' => [],
            'action_items' => []
        ];
        
        // DeepSeek AI를 활용한 요약 생성
        $prompt = "다음 정보를 바탕으로 CEO를 위한 간결한 브리핑 요약을 작성해주세요:\n\n";
        $prompt .= "뉴스: " . json_encode($news, JSON_UNESCAPED_UNICODE) . "\n\n";
        $prompt .= "정책 업데이트: " . json_encode($policyUpdates, JSON_UNESCAPED_UNICODE) . "\n\n";
        $prompt .= "트렌드: " . json_encode($trends, JSON_UNESCAPED_UNICODE) . "\n\n";
        $prompt .= "요약 형식:\n1. 헤드라인 (한 줄)\n2. 핵심 포인트 (3-5개)\n3. 액션 아이템 (2-3개)";
        
        $aiResponse = $this->deepseekService->chat($prompt);
        
        if ($aiResponse && isset($aiResponse['content'])) {
            $summary = $this->parseSummary($aiResponse['content']);
        }
        
        return $summary;
    }
    
    /**
     * 브리핑 저장
     */
    private function saveBriefing($briefing)
    {
        $stmt = $this->db->prepare("
            INSERT INTO ceo_ai_briefings 
            (ceo_member_id, briefing_type, content, generated_at, metadata)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $briefing['ceo_member_id'],
            $briefing['briefing_type'],
            json_encode($briefing['sections'], JSON_UNESCAPED_UNICODE),
            $briefing['generated_at'],
            json_encode($briefing['metadata'], JSON_UNESCAPED_UNICODE)
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * 뉴스 API에서 데이터 가져오기 (임시)
     */
    private function fetchNewsFromAPI($keywords, $days)
    {
        // TODO: 실제 뉴스 API 연동
        // 예: NewsAPI, Naver News API, Google News API 등
        
        // 임시 더미 데이터
        return [
            [
                'title' => 'AI 반도체 시장, 2026년 500억 달러 돌파 전망',
                'summary' => '글로벌 AI 반도체 시장이 급성장하며 2026년 500억 달러를 돌파할 것으로 전망됩니다...',
                'source' => '전자신문',
                'published_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
                'url' => 'https://example.com/news/1',
                'keywords' => ['AI', '반도체', '시장전망']
            ],
            [
                'title' => '중소기업 디지털 전환 지원, 정부 예산 2배 증액',
                'summary' => '정부가 중소기업의 디지털 전환을 위해 올해 예산을 작년 대비 2배로 증액했습니다...',
                'source' => '매일경제',
                'published_at' => date('Y-m-d H:i:s', strtotime('-5 hours')),
                'url' => 'https://example.com/news/2',
                'keywords' => ['중소기업', '디지털전환', '정부지원']
            ]
        ];
    }
    
    /**
     * 뉴스 관련도 계산
     */
    private function calculateNewsRelevance($news, $interests)
    {
        $score = 0.0;
        $totalWeight = 0.0;
        
        if (empty($interests['interests'])) {
            return 0.5; // 기본 관련도
        }
        
        // 키워드 매칭
        $newsKeywords = $news['keywords'] ?? [];
        foreach ($interests['interests'] as $category => $items) {
            foreach ($items as $interest) {
                foreach ($newsKeywords as $keyword) {
                    if (stripos($keyword, $interest) !== false || stripos($interest, $keyword) !== false) {
                        $weight = $interests['priority_scores'][$interest] ?? 1.0;
                        $score += $weight;
                        $totalWeight += $weight;
                    }
                }
            }
        }
        
        return $totalWeight > 0 ? min($score / $totalWeight, 1.0) : 0.5;
    }
    
    /**
     * 트렌드 분석 프롬프트 생성
     */
    private function buildTrendAnalysisPrompt($keywords, $type)
    {
        $period = $type === 'daily' ? '오늘' : '이번 주';
        $keywordStr = implode(', ', $keywords);
        
        return "다음 키워드들과 관련된 {$period}의 주요 트렌드를 분석해주세요: {$keywordStr}\n\n" .
               "각 트렌드에 대해 다음 형식으로 제공해주세요:\n" .
               "1. 트렌드 제목\n" .
               "2. 간단한 설명 (2-3줄)\n" .
               "3. 영향도 (상/중/하)\n" .
               "4. 관련 키워드\n\n" .
               "최대 3개의 트렌드를 제공해주세요.";
    }
    
    /**
     * 인사이트 프롬프트 생성
     */
    private function buildInsightsPrompt($ceoProfile, $interests, $news, $policyUpdates, $trends)
    {
        $companyName = $ceoProfile['company_name'] ?? 'CEO님의 회사';
        $industry = $ceoProfile['industry'] ?? '업계';
        
        return "CEO를 위한 맞춤형 인사이트를 생성해주세요.\n\n" .
               "회사 정보:\n" .
               "- 회사명: {$companyName}\n" .
               "- 산업: {$industry}\n" .
               "- 관심사: " . json_encode($interests, JSON_UNESCAPED_UNICODE) . "\n\n" .
               "최근 뉴스: " . json_encode($news, JSON_UNESCAPED_UNICODE) . "\n\n" .
               "정책 업데이트: " . json_encode($policyUpdates, JSON_UNESCAPED_UNICODE) . "\n\n" .
               "트렌드: " . json_encode($trends, JSON_UNESCAPED_UNICODE) . "\n\n" .
               "다음 형식으로 인사이트를 제공해주세요:\n" .
               "1. 핵심 인사이트 (3-5개, 각 1-2줄)\n" .
               "2. 기회 요소 (2-3개)\n" .
               "3. 주의사항 (1-2개)";
    }
    
    /**
     * 트렌드 분석 결과 파싱
     */
    private function parseTrendAnalysis($content)
    {
        // AI 응답 파싱
        // TODO: 실제 파싱 로직 구현
        return [
            [
                'title' => 'AI 반도체 시장 급성장',
                'description' => 'AI 반도체 시장이 급성장하며 2026년 500억 달러를 돌파할 전망입니다.',
                'impact' => 'high',
                'keywords' => ['AI', '반도체', '시장']
            ]
        ];
    }
    
    /**
     * 인사이트 파싱
     */
    private function parseInsights($content)
    {
        // AI 응답 파싱
        // TODO: 실제 파싱 로직 구현
        return [
            'key_insights' => [
                'AI 기술 투자 확대 필요',
                '디지털 전환 지원 정책 적극 활용',
                '글로벌 시장 진출 타이밍'
            ],
            'opportunities' => [
                '정부 지원 정책 신청',
                '신기술 도입 검토',
                '파트너십 구축'
            ],
            'warnings' => [
                '마감 임박 정책 신청 서두르기',
                '경쟁사 동향 모니터링'
            ]
        ];
    }
    
    /**
     * 요약 파싱
     */
    private function parseSummary($content)
    {
        // AI 응답 파싱
        // TODO: 실제 파싱 로직 구현
        return [
            'headline' => 'AI 반도체 시장 급성장, 디지털 전환 지원 확대',
            'key_points' => [
                'AI 반도체 시장 500억 달러 돌파 전망',
                '중소기업 디지털 전환 지원 예산 2배 증액',
                '정부 정책 신청 마감 임박 (3건)'
            ],
            'action_items' => [
                '마감 임박 정책 신청 검토',
                'AI 기술 투자 계획 수립',
                '디지털 전환 로드맵 작성'
            ]
        ];
    }
    
    /**
     * 읽기 시간 예상
     */
    private function estimateReadingTime($news, $policyUpdates, $trends)
    {
        $wordCount = 0;
        
        // 뉴스
        foreach ($news as $item) {
            $wordCount += str_word_count($item['title'] ?? '');
            $wordCount += str_word_count($item['summary'] ?? '');
        }
        
        // 정책
        foreach ($policyUpdates as $item) {
            $wordCount += str_word_count($item['title'] ?? '');
            $wordCount += str_word_count($item['summary'] ?? '');
        }
        
        // 트렌드
        foreach ($trends as $item) {
            $wordCount += str_word_count($item['title'] ?? '');
            $wordCount += str_word_count($item['description'] ?? '');
        }
        
        // 평균 읽기 속도: 분당 200단어
        return max(ceil($wordCount / 200), 1);
    }
}
