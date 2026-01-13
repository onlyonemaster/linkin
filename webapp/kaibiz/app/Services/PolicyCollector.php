<?php

namespace App\Services;

use App\Services\Core\Database;
use Exception;

/**
 * 정책사업 자동 수집 서비스
 * Phase 2: Auto Collection System
 */
class PolicyCollector
{
    private Database $db;
    private array $config;

    public function __construct()
    {
        $this->db = new Database();
        $this->config = [
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            'timeout' => 30,
            'max_retries' => 3
        ];
    }

    /**
     * 모든 활성화된 소스에서 수집
     */
    public function collectAll(): array
    {
        $sources = $this->getActiveSources();

        $results = [];
        foreach ($sources as $source) {
            $results[] = $this->collectFromSource($source);
        }

        return $results;
    }
    
    /**
     * 활성 소스 조회
     */
    public function getActiveSources(): array
    {
        return $this->db->table('policy_sources')
            ->where('is_active', 1)
            ->orderBy('last_collected_at', 'ASC')
            ->get();
    }

    /**
     * 특정 소스에서 수집
     */
    public function collectFromSource(array $source): array
    {
        $startTime = microtime(true);
        $result = [
            'source_id' => $source['id'],
            'source_name' => $source['name'],
            'status' => 'success',
            'items_found' => 0,
            'items_new' => 0,
            'items_duplicate' => 0,
            'error_message' => null
        ];

        try {
            // 수집 타입별 처리
            switch ($source['type']) {
                case 'crawling':
                    $items = $this->crawlWebsite($source);
                    break;
                case 'api':
                    $items = $this->fetchFromAPI($source);
                    break;
                case 'rss':
                    $items = $this->fetchFromRSS($source);
                    break;
                case 'search':
                    $items = $this->searchWeb($source);
                    break;
                default:
                    throw new Exception("Unknown source type: {$source['type']}");
            }

            $result['items_found'] = count($items);

            // 각 항목 처리
            foreach ($items as $item) {
                if ($this->saveRawData($source['id'], $item)) {
                    $result['items_new']++;
                } else {
                    $result['items_duplicate']++;
                }
            }

            // 수집 성공 업데이트
            $this->updateSourceSuccess($source['id']);

        } catch (Exception $e) {
            $result['status'] = 'failed';
            $result['error_message'] = $e->getMessage();
            $this->updateSourceFailure($source['id']);
        }

        // 수집 로그 저장
        $executionTime = (microtime(true) - $startTime);
        $this->saveCollectionLog($result, (int)$executionTime);
        
        // 실행 시간 추가
        $result['execution_time'] = $executionTime;

        return $result;
    }

    /**
     * 웹사이트 크롤링
     */
    private function crawlWebsite(array $source): array
    {
        $items = [];
        // policy_list_url이 있으면 우선 사용, 없으면 url 사용
        $url = !empty($source['policy_list_url']) ? $source['policy_list_url'] : $source['url'];
        $keywords = json_decode($source['keywords'] ?? '[]', true);

        // HTML 가져오기
        $html = $this->fetchHTML($url);
        if (!$html) {
            return $items;
        }

        // 간단한 파싱 (실제로는 더 정교한 파서 필요)
        // 제목과 링크 추출
        $matches = [];
        preg_match_all('/<a[^>]+href=["\']([^"\']+)["\'][^>]*>([^<]+)<\/a>/i', $html, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $link = $match[1];
            $title = trim(strip_tags($match[2]));

            // 키워드 필터링
            if ($this->matchesKeywords($title, $keywords)) {
                // 절대 URL로 변환
                $absoluteUrl = $this->makeAbsoluteUrl($link, $url);
                
                $items[] = [
                    'url' => $absoluteUrl,
                    'title' => $title,
                    'content' => null,  // 상세 페이지는 별도로 크롤링
                    'metadata' => json_encode(['source_url' => $url])
                ];
            }
        }

        // 샘플 모드인 경우 제한
        $limit = isset($source['sample_mode']) && $source['sample_mode'] 
            ? ($source['sample_limit'] ?? 3) 
            : 50;
        
        return array_slice($items, 0, $limit);
    }

    /**
     * API에서 데이터 가져오기
     */
    private function fetchFromAPI(array $source): array
    {
        $items = [];
        $url = $source['url'];
        $config = json_decode($source['config'] ?? '{}', true);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->config['timeout'],
            CURLOPT_USERAGENT => $this->config['user_agent'],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => $config['headers'] ?? []
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            // API 응답 구조에 따라 파싱 (예시)
            if (isset($data['items'])) {
                foreach ($data['items'] as $item) {
                    $items[] = [
                        'url' => $item['link'] ?? $item['url'] ?? '',
                        'title' => $item['title'] ?? '',
                        'content' => $item['description'] ?? $item['content'] ?? null,
                        'metadata' => json_encode($item)
                    ];
                }
            }
        }

        return $items;
    }

    /**
     * RSS 피드에서 가져오기
     */
    private function fetchFromRSS(array $source): array
    {
        $items = [];
        $url = $source['url'];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->config['timeout'],
            CURLOPT_USERAGENT => $this->config['user_agent']
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        if ($response) {
            $xml = simplexml_load_string($response);
            if ($xml && isset($xml->channel->item)) {
                foreach ($xml->channel->item as $item) {
                    $items[] = [
                        'url' => (string)$item->link,
                        'title' => (string)$item->title,
                        'content' => (string)$item->description,
                        'metadata' => json_encode([
                            'pubDate' => (string)$item->pubDate,
                            'category' => (string)$item->category
                        ])
                    ];
                }
            }
        }

        return $items;
    }

    /**
     * 웹 검색
     */
    private function searchWeb(array $source): array
    {
        // 실제로는 검색 API 사용 (Naver, Google Custom Search 등)
        // 여기서는 기본 구조만 제공
        return [];
    }

    /**
     * HTML 가져오기
     */
    private function fetchHTML(string $url): ?string
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->config['timeout'],
            CURLOPT_USERAGENT => $this->config['user_agent'],
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($httpCode === 200 && $response) ? $response : null;
    }

    /**
     * 키워드 매칭
     */
    private function matchesKeywords(string $text, array $keywords): bool
    {
        if (empty($keywords)) {
            return true;
        }

        $text = mb_strtolower($text);
        foreach ($keywords as $keyword) {
            if (mb_strpos($text, mb_strtolower($keyword)) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * 절대 URL 생성
     */
    private function makeAbsoluteUrl(string $link, string $baseUrl): string
    {
        if (preg_match('/^https?:\/\//i', $link)) {
            return $link;
        }

        $parsedBase = parse_url($baseUrl);
        $scheme = $parsedBase['scheme'] ?? 'https';
        $host = $parsedBase['host'] ?? '';

        if (strpos($link, '/') === 0) {
            return "{$scheme}://{$host}{$link}";
        }

        $path = rtrim(dirname($parsedBase['path'] ?? '/'), '/');
        return "{$scheme}://{$host}{$path}/{$link}";
    }

    /**
     * 원본 데이터 저장
     */
    private function saveRawData(int $sourceId, array $item): bool
    {
        $urlHash = hash('sha256', $item['url']);

        // 중복 체크
        $existing = $this->db->execute(
            "SELECT id FROM policy_raw_data WHERE url_hash = ?",
            [$urlHash]
        );

        if (!empty($existing)) {
            return false;  // 중복
        }

        // 새 데이터 삽입
        $this->db->execute(
            "INSERT INTO policy_raw_data 
             (source_id, url_hash, original_url, title, content, metadata, collected_at) 
             VALUES (?, ?, ?, ?, ?, ?, NOW())",
            [
                $sourceId,
                $urlHash,
                $item['url'],
                $item['title'],
                $item['content'],
                $item['metadata']
            ]
        );

        // 🆕 마지막 삽입 ID 가져오기
        $result = $this->db->execute("SELECT LAST_INSERT_ID() as id");
        $policyId = (int)$result[0]['id'];

        // 🆕 AI 분야 자동 분류 실행
        $this->classifyPolicy($policyId, $item['title'], $item['content'] ?? '');

        return true;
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

            error_log("[PolicyCollector] AI 분류 완료: Policy ID {$policyId} - " . 
                     implode(', ', array_column($result['categories'], 'name')));

        } catch (\Exception $e) {
            error_log("[PolicyCollector] AI 분류 실패: " . $e->getMessage());
        }
    }

    /**
     * 수집 로그 저장
     */
    private function saveCollectionLog(array $result, int $executionTime): void
    {
        $this->db->execute(
            "INSERT INTO policy_collection_logs 
             (source_id, status, items_found, items_new, items_duplicate, error_message, execution_time, collected_at) 
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW())",
            [
                $result['source_id'],
                $result['status'],
                $result['items_found'],
                $result['items_new'],
                $result['items_duplicate'],
                $result['error_message'],
                $executionTime
            ]
        );
    }

    /**
     * 소스 성공 업데이트
     */
    private function updateSourceSuccess(int $sourceId): void
    {
        $this->db->execute(
            "UPDATE policy_sources 
             SET last_collected_at = NOW(), success_count = success_count + 1 
             WHERE id = ?",
            [$sourceId]
        );
    }

    /**
     * 소스 실패 업데이트
     */
    private function updateSourceFailure(int $sourceId): void
    {
        $this->db->execute(
            "UPDATE policy_sources 
             SET fail_count = fail_count + 1 
             WHERE id = ?",
            [$sourceId]
        );
    }
}
