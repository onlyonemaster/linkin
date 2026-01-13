<?php
namespace App\Controllers;

use App\Services\Core\Database;

/**
 * K-AIBA Platform - Policy Controller
 * 정책사업 컨트롤러 (크롤링 데이터 기반)
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-08
 * @version 3.0 - 카드형 UI + iframe 모달 방식으로 전면 개편
 */
class PolicyController extends BaseController {
    private Database $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * 정책사업 목록 (메인)
     */
    public function index(): void {
        $this->list();
    }
    
    /**
     * 정책사업 목록 - 카드형 레이아웃
     */
    public function list(): void {
        // 검색 조건
        $search = $this->input('search', '');
        $category = $this->input('category', ''); // 🆕 분야 필터
        $organization = $this->input('organization', '');
        $page = (int)$this->input('page', 1);
        $perPage = 12; // 페이지당 12개 (3x4 그리드)
        
        // 분야 필터가 있는 경우 JOIN 쿼리 사용
        if ($category) {
            $pdo = $this->db->getConnection();
            
            // 분야 필터 적용된 쿼리
            $whereConditions = ["p.title != ''"];
            $params = [];
            
            // 🆕 마감된 공모 필터링 추가
            $whereConditions[] = "(p.end_date IS NULL OR p.end_date >= CURDATE())";
            
            if ($search) {
                $whereConditions[] = "p.title LIKE :search";
                $params[':search'] = "%{$search}%";
            }
            
            if ($organization) {
                $whereConditions[] = "p.organization LIKE :organization";
                $params[':organization'] = "%{$organization}%";
            }
            
            $whereConditions[] = "c.name = :category";
            $params[':category'] = $category;
            
            $whereClause = implode(' AND ', $whereConditions);
            
            // 전체 개수 조회
            $countQuery = "
                SELECT COUNT(DISTINCT p.id) as total
                FROM policy_raw_data p
                INNER JOIN policy_category_mappings m ON p.id = m.policy_id
                INNER JOIN policy_categories c ON m.category_id = c.id
                WHERE {$whereClause}
            ";
            $countStmt = $pdo->prepare($countQuery);
            $countStmt->execute($params);
            $total = $countStmt->fetchColumn();
            
            // 페이징 적용
            $offset = ($page - 1) * $perPage;
            $params[':limit'] = $perPage;
            $params[':offset'] = $offset;
            
            // 정책 조회
            $query = "
                SELECT DISTINCT p.*
                FROM policy_raw_data p
                INNER JOIN policy_category_mappings m ON p.id = m.policy_id
                INNER JOIN policy_categories c ON m.category_id = c.id
                WHERE {$whereClause}
                ORDER BY p.collected_at DESC
                LIMIT :limit OFFSET :offset
            ";
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            $policies = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
        } else {
            // 분야 필터가 없는 경우 기존 쿼리 사용
            $query = $this->db->table('policy_raw_data');
            
            // 기본 필터: title이 있고 승인된 것들만
            $query->where('title', '!=', '');
            $query->where('status', '=', 'approved');
            
            // 🆕 마감된 공모 필터링 (raw SQL 사용)
            $pdo = $this->db->getConnection();
            
            // Raw SQL로 변경
            $sql = "SELECT * FROM policy_raw_data 
                    WHERE title != '' 
                      AND status = 'approved'
                      AND (end_date IS NULL OR end_date >= CURDATE())";
            
            // 검색어 추가
            $params = [];
            if ($search) {
                $sql .= " AND title LIKE ?";
                $params[] = "%{$search}%";
            }
            
            // 담당기관 추가
            if ($organization) {
                $sql .= " AND organization LIKE ?";
                $params[] = "%{$organization}%";
            }
            
            // 총 개수 조회
            $countSql = "SELECT COUNT(*) as total FROM policy_raw_data 
                         WHERE title != '' 
                           AND status = 'approved'
                           AND (end_date IS NULL OR end_date >= CURDATE())";
            if ($search) {
                $countSql .= " AND title LIKE ?";
            }
            if ($organization) {
                $countSql .= " AND organization LIKE ?";
            }
            
            $countStmt = $pdo->prepare($countSql);
            $countStmt->execute($params);
            $total = $countStmt->fetchColumn();
            
            // 페이징 적용
            $offset = ($page - 1) * $perPage;
            $sql .= " ORDER BY collected_at DESC LIMIT ? OFFSET ?";
            $params[] = $perPage;
            $params[] = $offset;
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $policies = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
        
        // 담당기관 목록 조회 (필터용)
        $organizations = $this->db->table('policy_raw_data')
            ->select('DISTINCT organization')
            ->where('organization', '!=', '')
            ->orderBy('organization', 'ASC')
            ->get();
        
        // 🆕 분야 목록 조회 (필터용)
        $categories = $this->db->table('policy_categories')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->get();
        
        // 소스 정보 조회
        $sources = [];
        foreach ($policies as &$policy) {
            if (!isset($sources[$policy['source_id']])) {
                $source = $this->db->table('policy_sources')
                    ->where('id', $policy['source_id'])
                    ->first();
                $sources[$policy['source_id']] = $source;
            }
            $policy['source'] = $sources[$policy['source_id']];
            
            // 🆕 각 정책의 분야 정보 조회
            $policyCategories = [];
            $pdo = $this->db->getConnection();
            $catStmt = $pdo->prepare("
                SELECT c.name, c.icon, c.color, m.is_primary
                FROM policy_category_mappings m
                INNER JOIN policy_categories c ON m.category_id = c.id
                WHERE m.policy_id = :policy_id
                ORDER BY m.is_primary DESC, c.sort_order ASC
                LIMIT 2
            ");
            $catStmt->execute([':policy_id' => $policy['id']]);
            $policy['categories'] = $catStmt->fetchAll(\PDO::FETCH_ASSOC);
            
            // 🆕 모집 상태 계산
            $now = new \DateTime();
            $policy['recruitment_status'] = 'ongoing'; // 기본값: 연중 모집
            $policy['days_remaining'] = null;
            
            if ($policy['end_date']) {
                $endDate = new \DateTime($policy['end_date']);
                $interval = $now->diff($endDate);
                $daysRemaining = (int)$interval->format('%R%a'); // 부호 포함 일수
                
                if ($daysRemaining < 0) {
                    // 마감됨
                    $policy['recruitment_status'] = 'closed';
                } elseif ($daysRemaining === 0) {
                    // 오늘 마감
                    $policy['recruitment_status'] = 'closing_today';
                    $policy['days_remaining'] = 0;
                } elseif ($daysRemaining <= 7) {
                    // 7일 이내 마감
                    $policy['recruitment_status'] = 'closing_soon';
                    $policy['days_remaining'] = $daysRemaining;
                } else {
                    // 모집 중
                    $policy['recruitment_status'] = 'open';
                    $policy['days_remaining'] = $daysRemaining;
                }
            }
        }
        
        // 페이징 정보 계산
        $totalPages = ceil($total / $perPage);
        
        // 로그인 여부 확인
        $isLoggedIn = isset($_SESSION['user_id']);
        
        // 내가 신청한 정책 ID 목록 조회
        $userId = $_SESSION['user_id'] ?? 0;
        $myApplications = [];
        if ($userId) {
            try {
                $applications = $this->db->table('policy_applications')
                    ->where('applicant_id', $userId)
                    ->get();
                foreach ($applications as $app) {
                    $myApplications[$app['project_id']] = true;
                }
            } catch (\Exception $e) {
                // 테이블이 없으면 빈 배열 유지
                $myApplications = [];
            }
        }
        
        $this->view('policies/list', [
            'policies' => $policies,
            'categories' => $categories, // 🆕
            'organizations' => $organizations,
            'pageTitle' => '정책사업',
            'search' => $search,
            'category' => $category, // 🆕
            'organization' => $organization,
            'page' => $page,
            'perPage' => $perPage,
            'total' => $total,
            'totalPages' => $totalPages,
            'isLoggedIn' => $isLoggedIn,
            'myApplications' => $myApplications,
        ]);
    }
    
    /**
     * 정책사업 상세 - 원본 URL로 리다이렉트 (모달에서 사용)
     * 또는 간단한 요약 정보 표시
     */
    public function detail(string $id): void {
        // 정책 조회
        $policy = $this->db->table('policy_raw_data')
            ->where('id', $id)
            ->first();
        
        if (!$policy) {
            $this->error404();
            return;
        }
        
        // 소스 정보 조회
        $source = $this->db->table('policy_sources')
            ->where('id', $policy['source_id'])
            ->first();
        
        $policy['source'] = $source;
        
        // 원본 URL로 리다이렉트 (새 탭)
        // 또는 요약 페이지 표시
        $this->view('Policy.detail', [
            'policy' => $policy,
            'pageTitle' => $policy['title'],
        ]);
    }
    
    /**
     * API: 정책사업 원본 URL 가져오기 (모달용)
     */
    public function getOriginalUrl(string $id): void {
        $policy = $this->db->table('policy_raw_data')
            ->select('original_url', 'title')
            ->where('id', $id)
            ->first();
        
        if (!$policy) {
            $this->json(['success' => false, 'message' => '정책을 찾을 수 없습니다'], 404);
            return;
        }
        
        $this->json([
            'success' => true,
            'url' => $policy['original_url'],
            'title' => $policy['title'],
        ]);
    }
    
    /**
     * 정책사업 원본 페이지의 본문만 추출하여 표시 (헤더/푸터 제거)
     * 서버사이드 프록시 방식
     */
    public function getCleanContent(string $id): void {
        // 정책 조회
        $policy = $this->db->table('policy_raw_data')
            ->where('id', $id)
            ->first();
        
        if (!$policy) {
            http_response_code(404);
            echo '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><h1>정책을 찾을 수 없습니다</h1></body></html>';
            return;
        }
        
        $url = $policy['original_url'];
        
        // User-Agent 설정하여 원본 페이지 가져오기
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36\r\n" .
                           "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8\r\n" .
                           "Accept-Language: ko-KR,ko;q=0.9,en;q=0.8\r\n",
                'timeout' => 30,
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ]);
        
        $html = @file_get_contents($url, false, $context);
        
        if ($html === false) {
            http_response_code(500);
            echo '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><h1>페이지를 불러올 수 없습니다</h1><p>원본 사이트에 접속할 수 없습니다.</p></body></html>';
            return;
        }
        
        // 본문만 추출 (헤더/푸터 제거)
        $cleanHtml = $this->extractMainContent($html, $url);
        
        // HTML 응답
        header('Content-Type: text/html; charset=UTF-8');
        echo $cleanHtml;
    }
    
    /**
     * HTML에서 본문 영역만 추출 (헤더/푸터 제거)
     */
    private function extractMainContent(string $html, string $baseUrl): string {
        // DOMDocument로 파싱
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        libxml_clear_errors();
        
        $xpath = new \DOMXPath($dom);
        
        // 1. 불필요한 요소 제거 (헤더, 네비게이션, 푸터, 관련글 등)
        $removeSelectors = [
            '//header',
            '//nav',
            '//footer',
            '//*[contains(@class, "header")]',
            '//*[contains(@class, "gnb")]',
            '//*[contains(@class, "lnb")]',
            '//*[contains(@class, "snb")]',
            '//*[contains(@class, "footer")]',
            '//*[contains(@class, "top-menu")]',
            '//*[contains(@class, "bottom-menu")]',
            '//*[contains(@class, "side-menu")]',
            '//*[@id="header"]',
            '//*[@id="nav"]',
            '//*[@id="footer"]',
            '//*[@id="gnb"]',
            '//*[@id="lnb"]',
            '//*[contains(@class, "skip")]',
            '//*[contains(@class, "util")]',
            // 관련글/다음글/이전글 섹션 제거 (고용노동부)
            '//*[contains(@class, "prevnext")]',
            '//*[contains(@class, "prev-next")]',
            '//*[contains(@class, "relate")]',
            '//*[contains(@class, "related")]',
            '//*[contains(@class, "relation")]',
            '//*[contains(@class, "board_relate")]',
            '//*[contains(@class, "board-relate")]',
            '//*[@id="relate"]',
            '//*[@id="related"]',
            '//*[@id="prevnext"]',
            // 목록 버튼 및 기타 네비게이션 제거
            '//*[contains(@class, "board_btns")]',
            '//*[contains(@class, "board-btns")]',
            '//*[contains(@class, "btn_list")]',
            '//*[contains(@class, "blist")]',
            '//button[contains(@class, "blist")]',  // 목록 버튼 (button.btn.blist)
            '//*[contains(@class, "move_top")]',
            '//*[contains(@class, "btn_top")]',
        ];
        
        foreach ($removeSelectors as $selector) {
            $nodes = $xpath->query($selector);
            foreach ($nodes as $node) {
                if ($node->parentNode) {
                    $node->parentNode->removeChild($node);
                }
            }
        }
        
        // 2. 본문 영역 찾기 (우선순위: 특정 클래스 → body 전체)
        $mainContentSelectors = [
            '//*[contains(@class, "board_view_wrap")]',
            '//*[contains(@class, "view-content")]',
            '//*[contains(@class, "content-area")]',
            '//*[contains(@class, "main-content")]',
            '//main',
            '//article',
            '//*[@id="content"]',
            '//*[@id="contents"]',
        ];
        
        $mainContent = null;
        foreach ($mainContentSelectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes->length > 0) {
                $mainContent = $nodes->item(0);
                break;
            }
        }
        
        // 본문을 찾지 못하면 body 전체 사용
        if (!$mainContent) {
            $mainContent = $dom->getElementsByTagName('body')->item(0);
        }
        
        // 3. 상대 경로를 절대 경로로 변환
        $this->convertRelativeUrls($dom, $baseUrl);
        
        // 4. 본문 HTML 추출
        $bodyContent = '';
        if ($mainContent) {
            foreach ($mainContent->childNodes as $child) {
                $bodyContent .= $dom->saveHTML($child);
            }
        } else {
            $bodyContent = '<p>본문을 찾을 수 없습니다.</p>';
        }
        
        // 5. head 태그 내용 추출 (CSS 등)
        $headContent = '';
        $head = $dom->getElementsByTagName('head')->item(0);
        if ($head) {
            foreach ($head->childNodes as $child) {
                // link, style 태그만 포함
                if ($child->nodeType === XML_ELEMENT_NODE && 
                    ($child->nodeName === 'link' || $child->nodeName === 'style' || $child->nodeName === 'meta')) {
                    $headContent .= $dom->saveHTML($child);
                }
            }
        }
        
        // 6. 최종 HTML 생성
        $style = '<style>
            body { 
                max-width: 1200px; 
                margin: 20px auto; 
                padding: 20px;
                font-family: inherit;
                background: #fff;
            }
            .board_view_wrap,
            .view-content,
            .content-area,
            main,
            article {
                width: 100% !important;
                max-width: 100% !important;
            }
            /* Remix Icon 폰트가 제대로 표시되도록 */
            .ri-download-2-line::before,
            .ri-eye-line::before,
            i[class^="ri-"]::before {
                font-family: "remixicon" !important;
                font-style: normal;
                -webkit-font-smoothing: antialiased;
            }
            /* 스크립트 오류 숨김 */
            .error { display: none; }
        </style>';
        
        return '<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($this->input('title', '정책사업 상세')) . '</title>
    <!-- Remix Icon for download/view icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet">
    ' . $headContent . '
    ' . $style . '
</head>
<body>
    ' . $bodyContent . '
</body>
</html>';
    }
    
    /**
     * 상대 경로를 절대 경로로 변환
     */
    private function convertRelativeUrls(\DOMDocument $dom, string $baseUrl): void {
        $parsedUrl = parse_url($baseUrl);
        $baseScheme = $parsedUrl['scheme'] ?? 'https';
        $baseHost = $parsedUrl['host'] ?? '';
        $basePath = dirname($parsedUrl['path'] ?? '/');
        
        // 이미지
        foreach ($dom->getElementsByTagName('img') as $img) {
            $src = $img->getAttribute('src');
            if ($src) {
                $img->setAttribute('src', $this->resolveUrl($src, $baseScheme, $baseHost, $basePath));
            }
        }
        
        // 링크
        foreach ($dom->getElementsByTagName('a') as $a) {
            $href = $a->getAttribute('href');
            if ($href) {
                $a->setAttribute('href', $this->resolveUrl($href, $baseScheme, $baseHost, $basePath));
                $a->setAttribute('target', '_blank'); // 새 탭에서 열기
            }
        }
        
        // CSS
        foreach ($dom->getElementsByTagName('link') as $link) {
            if ($link->getAttribute('rel') === 'stylesheet') {
                $href = $link->getAttribute('href');
                if ($href) {
                    $link->setAttribute('href', $this->resolveUrl($href, $baseScheme, $baseHost, $basePath));
                }
            }
        }
        
        // JavaScript
        foreach ($dom->getElementsByTagName('script') as $script) {
            $src = $script->getAttribute('src');
            if ($src) {
                $script->setAttribute('src', $this->resolveUrl($src, $baseScheme, $baseHost, $basePath));
            }
        }
    }
    
    /**
     * URL 해석 (상대 경로 → 절대 경로)
     */
    private function resolveUrl(string $url, string $scheme, string $host, string $path): string {
        // 빈 URL이거나 특수 프로토콜
        if (empty($url) || strpos($url, 'data:') === 0 || strpos($url, 'javascript:') === 0 || $url === '#') {
            return $url;
        }
        
        // 이미 절대 경로 (http:// 또는 https://)
        if (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0) {
            return $url;
        }
        
        // 프로토콜 상대 경로 (//example.com/...)
        if (strpos($url, '//') === 0) {
            return $scheme . ':' . $url;
        }
        
        // 루트 상대 경로 (/path/to/resource)
        if (strpos($url, '/') === 0) {
            return $scheme . '://' . $host . $url;
        }
        
        // 상대 경로 (path/to/resource)
        return $scheme . '://' . $host . $path . '/' . $url;
    }
    
    /**
     * 정책 신청 가능 목록 (리다이렉트)
     * /policy/apply → /policy/list로 301 리다이렉트
     */
    public function applyList(): void {
        // 301 Permanent Redirect
        http_response_code(301);
        header('Location: /policy/list');
        exit;
    }
    
    /**
     * 정책 신청 폼
     */
    public function applyForm(string $id): void {
        // 로그인 확인
        if (!$this->isLoggedIn()) {
            $this->redirect('/member/login?redirect=' . urlencode('/policy/apply/' . $id));
            return;
        }
        
        // 정책 조회
        $policy = $this->db->table('policy_raw_data')
            ->where('id', $id)
            ->first();
        
        if (!$policy) {
            $this->error404();
            return;
        }
        
        // 이미 신청했는지 확인
        $userId = $_SESSION['user_id'] ?? 0;
        $existingApplication = $this->db->table('policy_applications')
            ->where('applicant_id', $userId)
            ->where('project_id', $id)
            ->first();
        
        $this->view('Policy.apply', [
            'policy' => $policy,
            'existingApplication' => $existingApplication,
            'pageTitle' => '정책 신청 - ' . $policy['title'],
        ]);
    }
    
    /**
     * 정책 신청 처리
     */
    public function apply(string $id): void {
        // 로그인 확인
        if (!$this->isLoggedIn()) {
            $this->json(['success' => false, 'message' => '로그인이 필요합니다'], 401);
            return;
        }
        
        // 정책 존재 확인
        $policy = $this->db->table('policy_raw_data')
            ->where('id', $id)
            ->first();
        
        if (!$policy) {
            $this->json(['success' => false, 'message' => '정책을 찾을 수 없습니다'], 404);
            return;
        }
        
        $userId = $_SESSION['user_id'] ?? 0;
        
        // 이미 신청했는지 확인
        $existing = $this->db->table('policy_applications')
            ->where('applicant_id', $userId)
            ->where('project_id', $id)
            ->first();
        
        if ($existing) {
            $this->json(['success' => false, 'message' => '이미 신청한 정책입니다'], 400);
            return;
        }
        
        // 신청 내용 수집
        $data = [
            'applicant_id' => $userId,
            'project_id' => $id,
            'application_data' => json_encode([
                'policy_title' => $policy['title'],
                'organization' => $policy['organization'] ?? '',
                'content' => $this->input('content', ''),
            ]),
            'status' => 'submitted',
            'submitted_at' => date('Y-m-d H:i:s'),
        ];
        
        // 신청 저장
        $result = $this->db->table('policy_applications')->insert($data);
        
        if ($result) {
            // 활동 로그
            $this->logActivity('policy_apply', "정책 신청: {$policy['title']}", $id);
            
            $this->json([
                'success' => true,
                'message' => '정책 신청이 완료되었습니다',
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => '정책 신청에 실패했습니다',
            ], 500);
        }
    }
}
