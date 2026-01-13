<?php

namespace App\Services;

use App\Services\Core\Database;

/**
 * K-AIBA 마스터 수집기
 * 
 * 모든 AI 기반 수집 컴포넌트를 통합하여 완전한 정책사업 수집 프로세스를 실행합니다.
 * 
 * 워크플로우:
 * 1. ConfigLoader: 설정 및 소스 로드
 * 2. ContentCrawler: policy_list_url 페이지 크롤링
 * 3. DeepSeekLinkExtractor: AI 기반 링크 추출
 * 4. PolicyPageValidator: 링크 검증 (하이브리드)
 * 5. ContentCrawler: 상세 페이지 크롤링
 * 6. PolicyAnalyzer: AI 분석 (진위 판별 + 점수)
 * 7. AutoApprovalEngine: 자동 승인/거절
 * 8. policy_projects 자동 생성 (승인 시)
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 * @version 1.0
 */
class MasterCollector
{
    private ConfigLoader $config;
    private DeepSeekLinkExtractor $linkExtractor;
    private ContentCrawler $crawler;
    private PolicyAnalyzer $analyzer;
    private AutoApprovalEngine $approval;
    private PolicyPageValidator $validator;
    private Database $db;
    
    private array $results = [];
    private float $startTime;
    
    public function __construct()
    {
        $this->config = new ConfigLoader();
        $this->db = new Database();
        
        // 모든 컴포넌트 초기화 (하이브리드 검증 포함)
        $this->validator = new PolicyPageValidator($this->config);
        $this->linkExtractor = new DeepSeekLinkExtractor($this->config);
        $this->crawler = new ContentCrawler($this->config, $this->validator); // Validator 전달
        $this->analyzer = new PolicyAnalyzer($this->config);
        $this->approval = new AutoApprovalEngine($this->config, $this->db);
        
        // 결과 초기화
        $this->initResults();
    }
    
    /**
     * 결과 초기화
     */
    private function initResults(): void
    {
        $this->results = [
            'sources_total' => 0,
            'sources_processed' => 0,
            'sources_failed' => 0,
            'items_searched' => 0,
            'items_fetched' => 0,
            'items_analyzed' => 0,
            'items_approved' => 0,
            'items_rejected' => 0,
            'items_pending' => 0,
            'items_duplicate' => 0,
            'errors' => [],
            'details' => []
        ];
    }
    
    /**
     * 전체 수집 프로세스 실행
     * 
     * @return array 수집 결과 통계
     */
    public function run(): array
    {
        $this->startTime = microtime(true);
        
        $this->log("========================================");
        $this->log("🚀 K-AIBA AI 정책사업 수집 시작");
        $this->log("시작 시간: " . date('Y-m-d H:i:s'));
        $this->log("========================================\n");
        
        try {
            // 설정 로드
            $this->config->load();
            
            // 활성 소스 가져오기
            $sources = $this->config->getSources();
            $this->results['sources_total'] = count($sources);
            
            $this->log("📋 활성 소스: {$this->results['sources_total']}개\n");
            
            if (empty($sources)) {
                $this->log("⚠️  활성화된 소스가 없습니다.");
                return $this->getResults();
            }
            
            // 각 소스 처리
            foreach ($sources as $source) {
                try {
                    $this->processSource($source);
                    $this->results['sources_processed']++;
                    
                } catch (\Exception $e) {
                    $this->results['sources_failed']++;
                    $this->addError($source['name'], 'Source Error', $e->getMessage());
                }
            }
            
            // 최종 결과
            $this->printSummary();
            
        } catch (\Exception $e) {
            $this->addError('System', 'Fatal Error', $e->getMessage());
            $this->log("❌ 치명적 오류: " . $e->getMessage());
        }
        
        return $this->getResults();
    }
    
    /**
     * 단일 소스 처리
     * 
     * @param array $source 소스 정보
     */
    private function processSource(array $source): void
    {
        $sourceName = $source['name'];
        $sourceId = $source['id'];
        
        $this->log("📡 처리 중: {$sourceName}");
        
        $sourceDetail = [
            'source_id' => $sourceId,
            'source_name' => $sourceName,
            'searched' => 0,
            'fetched' => 0,
            'analyzed' => 0,
            'approved' => 0,
            'rejected' => 0,
            'pending' => 0,
            'duplicate' => 0,
            'errors' => []
        ];
        
        try {
            // 1. policy_list_url 확인
            $listUrl = $source['policy_list_url'] ?? null;
            
            if (empty($listUrl)) {
                $this->log("   ⚠️  policy_list_url 없음 (스킵)\n");
                $this->results['details'][] = $sourceDetail;
                return;
            }
            
            $this->log("   📋 리스트 페이지: {$listUrl}");
            
            // 2. 리스트 페이지 크롤링
            $listPage = $this->crawler->fetch($listUrl, $source);
            
            if (!$listPage) {
                $this->log("   ❌ 리스트 페이지 크롤링 실패\n");
                $this->results['details'][] = $sourceDetail;
                return;
            }
            
            $this->log("   ✅ 리스트 페이지 크롤링 완료 (길이: " . number_format($listPage['length']) . "자)");
            
            // 3. DeepSeek AI로 링크 추출
            $links = $this->linkExtractor->extractLinks($listPage['html'], $source);
            
            if (empty($links)) {
                $this->log("   ⚠️  추출된 링크 없음\n");
                $this->results['details'][] = $sourceDetail;
                return;
            }
            
            $this->log("   🔗 추출된 링크: " . count($links) . "개");
            
            // 4. 수집 제한 적용
            $limits = $this->config->getCollectionLimits();
            $links = array_slice($links, 0, $limits['max_items']);
            
            $sourceDetail['searched'] = count($links);
            $this->results['items_searched'] += count($links);
            
            $this->log("   🎯 처리할 링크: " . count($links) . "개");
            
            // 5. 각 링크 처리
            foreach ($links as $index => $url) {
                try {
                    $item = ['title' => 'Link ' . ($index + 1), 'url' => $url];
                    $itemResult = $this->processItem($source, $item, $index + 1);
                    
                    // 통계 업데이트
                    if ($itemResult['status'] === 'fetched') {
                        $sourceDetail['fetched']++;
                    }
                    if ($itemResult['status'] === 'analyzed') {
                        $sourceDetail['analyzed']++;
                    }
                    if ($itemResult['decision'] === 'APPROVED') {
                        $sourceDetail['approved']++;
                    } elseif ($itemResult['decision'] === 'REJECTED') {
                        $sourceDetail['rejected']++;
                    } elseif ($itemResult['decision'] === 'PENDING') {
                        $sourceDetail['pending']++;
                    }
                    if ($itemResult['duplicate']) {
                        $sourceDetail['duplicate']++;
                    }
                    
                } catch (\Exception $e) {
                    $sourceDetail['errors'][] = sprintf(
                        "[Link %d] %s",
                        $index + 1,
                        $e->getMessage()
                    );
                    $this->addError($sourceName, "Link " . ($index + 1), $e->getMessage());
                }
            }
            
            $this->log("   ✅ 완료: 승인={$sourceDetail['approved']}, 거절={$sourceDetail['rejected']}, 보류={$sourceDetail['pending']}\n");
            
        } catch (\Exception $e) {
            $sourceDetail['errors'][] = $e->getMessage();
            throw $e;
        }
        
        $this->results['details'][] = $sourceDetail;
    }
    
    /**
     * 단일 항목 처리
     * 
     * @param array $source 소스 정보
     * @param array $item 검색 결과 항목
     * @param int $index 항목 인덱스
     * @return array 처리 결과
     */
    private function processItem(array $source, array $item, int $index): array
    {
        $result = [
            'status' => 'none',
            'decision' => null,
            'duplicate' => false
        ];
        
        $title = $this->truncate($item['title'] ?? 'No title', 50);
        $url = $item['url'] ?? '';
        
        $this->log("   [{$index}] 처리: {$title}");
        
        // 1. URL 중복 체크
        if ($this->isDuplicate($url)) {
            $this->log("      ⚠️  중복 (이미 수집됨)");
            $result['duplicate'] = true;
            $this->results['items_duplicate']++;
            return $result;
        }
        
        // 2. 콘텐츠 크롤링 (하이브리드 검증 포함)
        $content = $this->crawler->fetch($url, $source);
        
        if (!$content) {
            $this->log("      ❌ 크롤링 실패");
            return $result;
        }
        
        $this->results['items_fetched']++;
        $result['status'] = 'fetched';
        
        $this->log("      📥 크롤링 완료 (길이: " . number_format($content['length']) . "자)");
        
        // 3. DB 저장 (raw_data)
        $rawDataId = $this->saveRawData($source, $item, $content);
        
        if (!$rawDataId) {
            $this->log("      ⚠️  저장 실패");
            return $result;
        }
        
        // 4. AI 분석 (자동 분석이 활성화된 경우)
        if (!$this->config->getBool('auto_analysis', true)) {
            $this->log("      ⏸️  자동 분석 비활성화");
            return $result;
        }
        
        try {
            $rawData = array_merge($content, [
                'id' => $rawDataId,
                'source_name' => $source['name'],
                'original_url' => $url
            ]);
            
            $analysis = $this->analyzer->analyze($rawData);
            
            $this->results['items_analyzed']++;
            $result['status'] = 'analyzed';
            
            $score = $analysis['relevance_score'];
            $genuine = $analysis['is_genuine'] ? 'Yes' : 'No';
            
            $this->log("      🤖 분석 완료: 점수={$score}, 진위={$genuine}");
            
            // 5. 분석 결과 저장
            $this->saveAnalysis($rawDataId, $analysis);
            
            // 6. 자동 승인/거절
            $decision = $this->approval->process($rawDataId, $analysis);
            $result['decision'] = $decision;
            
            switch ($decision) {
                case 'APPROVED':
                    $this->results['items_approved']++;
                    $this->log("      ✅ 승인");
                    break;
                    
                case 'REJECTED':
                    $this->results['items_rejected']++;
                    $this->log("      ❌ 거절");
                    break;
                    
                case 'PENDING':
                    $this->results['items_pending']++;
                    $this->log("      ⏳ 보류 (수동 검토)");
                    break;
            }
            
        } catch (\Exception $e) {
            $this->log("      ⚠️  분석 오류: " . $e->getMessage());
            throw $e;
        }
        
        return $result;
    }
    
    /**
     * URL 중복 체크
     * 
     * @param string $url
     * @return bool
     */
    private function isDuplicate(string $url): bool
    {
        $urlHash = md5($url);
        
        $result = $this->db->execute(
            "SELECT COUNT(*) as count FROM policy_raw_data WHERE url_hash = ?",
            [$urlHash]
        );
        
        return ($result[0]['count'] ?? 0) > 0;
    }
    
    /**
     * Raw 데이터 저장
     * 
     * @param array $source 소스 정보
     * @param array $item 검색 결과 항목
     * @param array $content 크롤링된 콘텐츠
     * @return int|null Raw 데이터 ID
     */
    private function saveRawData(array $source, array $item, array $content): ?int
    {
        $url = $item['url'] ?? '';
        $urlHash = md5($url);
        
        try {
            $this->db->execute(
                "INSERT INTO policy_raw_data 
                 (source_id, url_hash, original_url, title, content, html, metadata, status, collected_at, created_at) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW(), NOW())",
                [
                    $source['id'],
                    $urlHash,
                    $url,
                    $content['title'],
                    $content['content'],
                    $content['html'] ?? null,  // 🔥 수정: $item['html'] → $content['html']
                    json_encode([
                        'snippet' => $item['snippet'] ?? '',
                        'length' => $content['length'],
                        'fetched_at' => $content['fetched_at']
                    ]),
                ]
            );
            
            // 마지막 삽입 ID 반환
            $result = $this->db->execute("SELECT LAST_INSERT_ID() as id");
            $policyId = (int)$result[0]['id'];

            // 🆕 AI 분야 자동 분류 실행
            $this->classifyPolicy($policyId, $content['title'], $content['content']);

            return $policyId;
            
        } catch (\Exception $e) {
            error_log("[MasterCollector] Failed to save raw data: " . $e->getMessage());
            return null;
        }
    }

    /**
     * 🆕 정책 AI 분야 분류
     */
    private function classifyPolicy(int $policyId, string $title, string $content): void
    {
        try {
            $classifier = new PolicyCategoryClassifier();
            $result = $classifier->classify($title, $content);

            if (empty($result['categories'])) {
                return;
            }

            // 분야 매핑 저장
            $pdo = $this->db->getConnection();
            foreach ($result['categories'] as $index => $category) {
                $categoryId = $classifier->getCategoryId($category['name']);
                
                if (!$categoryId) {
                    continue;
                }

                $isPrimary = ($index === 0) ? 1 : 0;
                
                $stmt = $pdo->prepare("
                    INSERT INTO policy_category_mappings 
                    (policy_id, category_id, confidence, is_primary) 
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE 
                    confidence = VALUES(confidence), 
                    is_primary = VALUES(is_primary)
                ");
                
                $stmt->execute([
                    $policyId,
                    $categoryId,
                    $category['confidence'],
                    $isPrimary
                ]);
            }

            error_log("[MasterCollector] AI 분류 완료: Policy ID {$policyId} - " . 
                     implode(', ', array_column($result['categories'], 'name')));

        } catch (\Exception $e) {
            error_log("[MasterCollector] AI 분류 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 분석 결과 저장
     * 
     * @param int $rawDataId Raw 데이터 ID
     * @param array $analysis 분석 결과
     */
    private function saveAnalysis(int $rawDataId, array $analysis): void
    {
        try {
            // 1. policy_analysis_results에 저장
            $this->db->execute(
                "INSERT INTO policy_analysis_results 
                 (raw_data_id, is_genuine, relevance_score, category, support_type, 
                  budget, deadline, eligibility, contact, summary, reason, keywords, analyzed_at) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
                [
                    $rawDataId,
                    $analysis['is_genuine'] ? 1 : 0,
                    $analysis['relevance_score'],
                    $analysis['category'] ?? 'AI',
                    $analysis['support_type'] ?? '기타',
                    $analysis['budget'] ?? null,
                    $analysis['deadline'] ?? null,
                    $analysis['eligibility'] ?? null,
                    $analysis['contact'] ?? null,
                    $analysis['summary'] ?? '',
                    $analysis['reason'] ?? '',
                    json_encode($analysis['keywords'] ?? []),
                ]
            );
            
            // 🆕 2. policy_raw_data의 start_date, end_date 업데이트
            $startDate = $analysis['start_date'] ?? null;
            $endDate = $analysis['end_date'] ?? $analysis['deadline'] ?? null;
            
            // 날짜 정규화
            $startDate = $this->normalizeDateValue($startDate);
            $endDate = $this->normalizeDateValue($endDate);
            
            if ($startDate || $endDate) {
                $this->db->execute(
                    "UPDATE policy_raw_data 
                     SET start_date = ?, end_date = ? 
                     WHERE id = ?",
                    [$startDate, $endDate, $rawDataId]
                );
                
                error_log("[MasterCollector] 날짜 업데이트: Policy ID {$rawDataId} - Start: {$startDate}, End: {$endDate}");
            }
            
        } catch (\Exception $e) {
            error_log("[MasterCollector] Failed to save analysis: " . $e->getMessage());
        }
    }
    
    /**
     * 🆕 날짜 값 정규화
     */
    private function normalizeDateValue($date): ?string
    {
        if (empty($date) || $date === 'null' || $date === 'NULL') {
            return null;
        }
        
        $date = trim($date);
        
        // '정보 없음', '미정' 등은 null로
        if (in_array($date, ['정보 없음', '없음', '미정', '확인 불가', 'N/A', '상시모집', '연중모집'])) {
            return null;
        }
        
        // YYYY-MM-DD 형식 검증
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            error_log("[MasterCollector] 잘못된 날짜 형식: {$date}");
            return null;
        }
        
        return $date;
    }
    
    /**
     * 오류 추가
     * 
     * @param string $source 소스명
     * @param string $context 컨텍스트
     * @param string $message 오류 메시지
     */
    private function addError(string $source, string $context, string $message): void
    {
        $this->results['errors'][] = sprintf(
            "[%s] %s: %s",
            $source,
            $context,
            $message
        );
    }
    
    /**
     * 최종 결과 가져오기
     * 
     * @return array
     */
    private function getResults(): array
    {
        $executionTime = microtime(true) - $this->startTime;
        
        return array_merge($this->results, [
            'execution_time' => round($executionTime, 2),
            'finished_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * 요약 출력
     */
    private function printSummary(): void
    {
        $executionTime = microtime(true) - $this->startTime;
        
        $this->log("\n========================================");
        $this->log("✅ 수집 완료!");
        $this->log("========================================");
        $this->log("처리 소스: {$this->results['sources_processed']}/{$this->results['sources_total']}개");
        $this->log("검색 결과: {$this->results['items_searched']}개");
        $this->log("크롤링 완료: {$this->results['items_fetched']}개");
        $this->log("AI 분석: {$this->results['items_analyzed']}개");
        $this->log("자동 승인: {$this->results['items_approved']}개 ✅");
        $this->log("자동 거절: {$this->results['items_rejected']}개 ❌");
        $this->log("수동 검토: {$this->results['items_pending']}개 ⏳");
        $this->log("중복 제외: {$this->results['items_duplicate']}개");
        
        if (!empty($this->results['errors'])) {
            $this->log("\n⚠️  오류: " . count($this->results['errors']) . "개");
            foreach (array_slice($this->results['errors'], 0, 5) as $error) {
                $this->log("  - {$error}");
            }
            
            if (count($this->results['errors']) > 5) {
                $remaining = count($this->results['errors']) - 5;
                $this->log("  ... 외 {$remaining}개");
            }
        }
        
        $this->log("\n실행 시간: " . round($executionTime, 2) . "초");
        $this->log("종료 시간: " . date('Y-m-d H:i:s'));
        $this->log("========================================\n");
    }
    
    /**
     * 로그 출력
     * 
     * @param string $message
     */
    private function log(string $message): void
    {
        echo $message . "\n";
        error_log("[MasterCollector] " . $message);
    }
    
    /**
     * 문자열 자르기
     * 
     * @param string $text
     * @param int $length
     * @return string
     */
    private function truncate(string $text, int $length): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        
        return mb_substr($text, 0, $length) . '...';
    }
}
