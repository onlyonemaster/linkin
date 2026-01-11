<?php
/**
 * CEO 클럽 컨트롤러
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 1.0
 */

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\Core\Database;
use App\Services\AI\DeepSeekService;
use App\Services\Matching\CEOMatchingEngine;

class CeoClubController extends BaseController
{
    private $db;
    private $deepseek;
    private $matchingEngine;
    
    public function __construct()
    {
        $dbInstance = new Database();
        $this->db = $dbInstance->getConnection();
        $this->deepseek = new DeepSeekService();
        $this->matchingEngine = new CEOMatchingEngine($this->db, $this->deepseek);
    }
    
    // ============================================
    // 메인 & 소개
    // ============================================
    
    /**
     * CEO 클럽 메인 페이지
     */
    public function index()
    {
        // CEO 클럽 통계
        $stats = $this->getCeoClubStats();
        
        // 최신 브리핑
        $latestBriefings = $this->getLatestBriefings(3);
        
        // 예정된 모임
        $upcomingMeetings = $this->getUpcomingMeetings(3);
        
        // 진행중인 프로젝트
        $activeProjects = $this->getActiveProjects(3);
        
        $this->view('ceo-club/index', [
            'title' => 'CEO 클럽',
            'stats' => $stats,
            'latestBriefings' => $latestBriefings,
            'upcomingMeetings' => $upcomingMeetings,
            'activeProjects' => $activeProjects
        ]);
    }
    
    /**
     * CEO 클럽 소개 페이지
     */
    public function about()
    {
        $this->view('ceo-club/about', [
            'title' => 'CEO 클럽 소개'
        ]);
    }
    
    // ============================================
    // 신청 프로세스
    // ============================================
    
    /**
     * CEO 클럽 신청 폼
     */
    public function applyForm()
    {
        // 이미 신청했거나 회원인 경우 체크
        if ($this->isLoggedIn()) {
            $userId = $_SESSION['user_id'];
            $existingMember = $this->getCeoMemberByUserId($userId);
            
            if ($existingMember) {
                if ($existingMember['status'] === 'ACTIVE') {
                    // 이미 활성 회원
                    $this->redirect('/ceo-club/dashboard');
                    return;
                } elseif ($existingMember['status'] === 'PENDING') {
                    // 승인 대기중
                    $this->view('ceo-club/apply-pending', [
                        'title' => '승인 대기중',
                        'application' => $existingMember
                    ]);
                    return;
                }
            }
        }
        
        $this->view('ceo-club/apply', [
            'title' => 'CEO 클럽 신청',
            'user' => $this->isLoggedIn() ? $this->getUser($_SESSION['user_id']) : null
        ]);
    }
    
    /**
     * CEO 클럽 신청 처리
     */
    public function apply()
    {
        try {
            // 로그인 확인
            if (!$this->isLoggedIn()) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '로그인이 필요합니다.'
                ], 401);
                return;
            }
            
            $userId = $_SESSION['user_id'];
            
            // JSON 데이터 파싱
            $data = json_decode(file_get_contents('php://input'), true);
            
            // 유효성 검증
            if (empty($data['name']) || empty($data['email']) || empty($data['phone'])) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '필수 정보를 입력해주세요.'
                ], 400);
                return;
            }
            
            // 중복 신청 체크
            $existing = $this->getCeoMemberByUserId($userId);
            if ($existing) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '이미 신청하셨습니다.'
                ], 400);
                return;
            }
            
            // CEO 회원 레코드 생성
            $stmt = $this->db->prepare("
                INSERT INTO ceo_club_members (
                    user_id, status, company_name, industry, employee_count, founded_year,
                    main_challenges, business_goals, preferred_policy_types,
                    ai_readiness_level, business_maturity, created_at
                ) VALUES (?, 'PENDING', ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([
                $userId,
                $data['company_name'] ?? null,
                $data['industry'] ?? null,
                $data['employee_count'] ?? null,
                $data['founded_year'] ?? null,
                json_encode($data['challenges'] ?? [], JSON_UNESCAPED_UNICODE),
                json_encode($data['business_goals'] ?? [], JSON_UNESCAPED_UNICODE),
                json_encode($data['interests'] ?? [], JSON_UNESCAPED_UNICODE),
                $data['ai_readiness_level'] ?? 0,
                $data['business_maturity'] ?? 'EARLY'
            ]);
            
            $ceoMemberId = $this->db->lastInsertId();
            
            // 업로드된 문서 연결
            if (!empty($data['document_ids'])) {
                $this->linkDocumentsToCeoMember($ceoMemberId, $data['document_ids']);
            }
            
            // AI 프로필 요약 생성 (비동기)
            $this->generateAIProfileSummary($ceoMemberId);
            
            // 이메일 발송 (관리자에게)
            $this->sendAdminNotificationEmail($ceoMemberId);
            
            $this->jsonResponse([
                'success' => true,
                'message' => '신청이 완료되었습니다. 검토 후 연락드리겠습니다.',
                'application_id' => $ceoMemberId,
                'redirect' => '/ceo-club/application-success'
            ]);
            
        } catch (\Exception $e) {
            error_log('CEO 클럽 신청 오류: ' . $e->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => '신청 처리 중 오류가 발생했습니다.'
            ], 500);
        }
    }
    
    /**
     * 신청 완료 페이지
     */
    public function applicationSuccess()
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/member/login');
            return;
        }
        
        $this->view('ceo-club/application-success', [
            'title' => '신청 완료'
        ]);
    }
    
    // ============================================
    // 문서 업로드 & AI 분석
    // ============================================
    
    /**
     * 문서 업로드 & AI 분석 시작
     */
    public function uploadDocument()
    {
        try {
            // 로그인 확인
            if (!$this->isLoggedIn()) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '로그인이 필요합니다.'
                ], 401);
                return;
            }
            
            $userId = $_SESSION['user_id'];
            
            // CEO 회원 조회 또는 임시 생성
            $ceoMember = $this->getCeoMemberByUserId($userId);
            if (!$ceoMember) {
                // 임시 CEO 회원 레코드 생성
                $ceoMemberId = $this->createTempCeoMember($userId);
            } else {
                $ceoMemberId = $ceoMember['id'];
            }
            
            // 파일 업로드 처리
            if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '파일 업로드 실패'
                ], 400);
                return;
            }
            
            $file = $_FILES['document'];
            $documentType = $_POST['document_type'] ?? 'OTHER';
            
            // 파일 검증
            $allowedTypes = [
                'application/pdf',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/msword',
                'application/vnd.ms-powerpoint',
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'application/x-hwp',
                'application/haansofthwp'
            ];
            
            $maxSize = 50 * 1024 * 1024; // 50MB
            
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            
            if (!in_array($mimeType, $allowedTypes)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '지원하지 않는 파일 형식입니다. (PDF, DOCX, PPTX, HWP만 가능)'
                ], 400);
                return;
            }
            
            if ($file['size'] > $maxSize) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '파일 크기는 50MB 이하여야 합니다.'
                ], 400);
                return;
            }
            
            // 파일 저장
            $uploadDir = __DIR__ . '/../../public/uploads/ceo-documents/' . date('Y/m') . '/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
            $filePath = $uploadDir . $fileName;
            
            if (!move_uploaded_file($file['tmp_name'], $filePath)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '파일 저장 실패'
                ], 500);
                return;
            }
            
            // DB에 문서 정보 저장
            $relativePath = '/uploads/ceo-documents/' . date('Y/m') . '/' . $fileName;
            
            $stmt = $this->db->prepare("
                INSERT INTO ceo_documents (
                    ceo_member_id, document_type, file_name, file_path, 
                    file_size, mime_type, analysis_status, uploaded_at
                ) VALUES (?, ?, ?, ?, ?, ?, 'PENDING', NOW())
            ");
            
            $stmt->execute([
                $ceoMemberId,
                $documentType,
                $file['name'],
                $relativePath,
                $file['size'],
                $mimeType
            ]);
            
            $documentId = $this->db->lastInsertId();
            
            // 비동기 AI 분석 시작
            $this->queueDocumentAnalysis($documentId);
            
            $this->jsonResponse([
                'success' => true,
                'document_id' => $documentId,
                'file_name' => $file['name'],
                'file_size' => $file['size'],
                'analysis_status' => 'PROCESSING',
                'estimated_time' => 30
            ]);
            
        } catch (\Exception $e) {
            error_log('문서 업로드 오류: ' . $e->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => '파일 업로드 중 오류가 발생했습니다.'
            ], 500);
        }
    }
    
    /**
     * 문서 분석 상태 조회
     */
    public function documentAnalysisStatus($id)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    id, analysis_status, extracted_info, 
                    ai_summary, confidence_score, analyzed_at
                FROM ceo_documents 
                WHERE id = ?
            ");
            $stmt->execute([$id]);
            $document = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$document) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '문서를 찾을 수 없습니다.'
                ], 404);
                return;
            }
            
            $response = [
                'success' => true,
                'document_id' => $document['id'],
                'status' => $document['analysis_status'],
                'progress' => $this->calculateProgress($document['analysis_status'])
            ];
            
            if ($document['analysis_status'] === 'COMPLETED') {
                $extractedInfo = json_decode($document['extracted_info'], true);
                $response['results'] = $extractedInfo;
                $response['confidence_score'] = $document['confidence_score'];
            }
            
            $this->jsonResponse($response);
            
        } catch (\Exception $e) {
            error_log('문서 상태 조회 오류: ' . $e->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => '상태 조회 중 오류가 발생했습니다.'
            ], 500);
        }
    }
    
    // ============================================
    // CEO 대시보드
    // ============================================
    
    /**
     * CEO 대시보드
     */
    public function dashboard()
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/member/login');
            return;
        }
        
        $userId = $_SESSION['user_id'];
        $ceoMember = $this->getCeoMemberByUserId($userId);
        
        if (!$ceoMember || $ceoMember['status'] !== 'ACTIVE') {
            $this->redirect('/ceo-club/apply');
            return;
        }
        
        // 관심사 업데이트 확인 (7일 이상 경과)
        $needsInterestUpdate = $this->needsInterestUpdate($ceoMember['id']);
        
        // 최신 브리핑
        $briefing = $this->getPersonalizedBriefing($ceoMember['id']);
        
        // 추천 정책 매칭
        $matchedPolicies = $this->getMatchedPolicies($ceoMember['id'], 5);
        
        // 큐레이션 콘텐츠
        $curatedContent = $this->getCuratedContent($ceoMember['id'], 3);
        
        $this->view('ceo-club/dashboard', [
            'title' => 'CEO 클럽 대시보드',
            'ceoMember' => $ceoMember,
            'needsInterestUpdate' => $needsInterestUpdate,
            'briefing' => $briefing,
            'matchedPolicies' => $matchedPolicies,
            'curatedContent' => $curatedContent
        ]);
    }
    
    /**
     * CEO 프로필
     */
    public function profile()
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/member/login');
            return;
        }
        
        $userId = $_SESSION['user_id'];
        $ceoMember = $this->getCeoMemberByUserId($userId);
        
        if (!$ceoMember) {
            $this->redirect('/ceo-club/apply');
            return;
        }
        
        // 업로드된 문서
        $documents = $this->getCeoDocuments($ceoMember['id']);
        
        // 관심사 이력
        $interestHistory = $this->getInterestHistory($ceoMember['id']);
        
        $this->view('ceo-club/profile', [
            'title' => 'CEO 프로필',
            'ceoMember' => $ceoMember,
            'documents' => $documents,
            'interestHistory' => $interestHistory
        ]);
    }
    
    // ============================================
    // 헬퍼 메서드
    // ============================================
    
    private function getCeoClubStats()
    {
        $stmt = $this->db->query("
            SELECT 
                COUNT(*) as total_members,
                SUM(CASE WHEN status = 'ACTIVE' THEN 1 ELSE 0 END) as active_members,
                SUM(CASE WHEN status = 'PENDING' THEN 1 ELSE 0 END) as pending_members
            FROM ceo_club_members
        ");
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    private function getLatestBriefings($limit = 3)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM ceo_ai_briefings
            WHERE ceo_member_id IS NULL
            ORDER BY published_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getUpcomingMeetings($limit = 3)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM ceo_meetings
            WHERE meeting_date > NOW()
            AND status IN ('SCHEDULED', 'OPEN')
            ORDER BY meeting_date ASC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getActiveProjects($limit = 3)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM ceo_projects
            WHERE status IN ('RECRUITING', 'IN_PROGRESS')
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getCeoMemberByUserId($userId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM ceo_club_members WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    private function getUser($userId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM users WHERE id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    private function createTempCeoMember($userId)
    {
        $stmt = $this->db->prepare("
            INSERT INTO ceo_club_members (user_id, status, created_at)
            VALUES (?, 'PENDING', NOW())
        ");
        $stmt->execute([$userId]);
        return $this->db->lastInsertId();
    }
    
    private function linkDocumentsToCeoMember($ceoMemberId, $documentIds)
    {
        if (empty($documentIds)) return;
        
        $placeholders = implode(',', array_fill(0, count($documentIds), '?'));
        $stmt = $this->db->prepare("
            UPDATE ceo_documents 
            SET ceo_member_id = ? 
            WHERE id IN ($placeholders)
        ");
        
        $params = array_merge([$ceoMemberId], $documentIds);
        $stmt->execute($params);
    }
    
    private function queueDocumentAnalysis($documentId)
    {
        // 비동기 처리 - 백그라운드 워커 실행
        $command = sprintf(
            'php %s/../../bin/analyze-ceo-document.php %d > /dev/null 2>&1 &',
            __DIR__,
            $documentId
        );
        exec($command);
    }
    
    private function generateAIProfileSummary($ceoMemberId)
    {
        // 비동기 처리
        $command = sprintf(
            'php %s/../../bin/generate-ceo-profile.php %d > /dev/null 2>&1 &',
            __DIR__,
            $ceoMemberId
        );
        exec($command);
    }
    
    private function sendAdminNotificationEmail($ceoMemberId)
    {
        // TODO: 이메일 발송 구현
    }
    
    private function calculateProgress($status)
    {
        switch ($status) {
            case 'PENDING': return 0;
            case 'PROCESSING': return 50;
            case 'COMPLETED': return 100;
            case 'FAILED': return -1;
            default: return 0;
        }
    }
    
    private function needsInterestUpdate($ceoMemberId)
    {
        $stmt = $this->db->prepare("
            SELECT last_interest_update FROM ceo_club_members WHERE id = ?
        ");
        $stmt->execute([$ceoMemberId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$result || !$result['last_interest_update']) {
            return true;
        }
        
        $lastUpdate = strtotime($result['last_interest_update']);
        $daysSince = (time() - $lastUpdate) / 86400;
        
        return $daysSince >= 7;
    }
    
    private function getPersonalizedBriefing($ceoMemberId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM ceo_ai_briefings
            WHERE (ceo_member_id = ? OR ceo_member_id IS NULL)
            AND briefing_type = 'DAILY'
            ORDER BY published_at DESC
            LIMIT 1
        ");
        $stmt->execute([$ceoMemberId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    private function getMatchedPolicies($ceoMemberId, $limit = 5)
    {
        // CEOMatchingEngine 인스턴스 생성
        require_once __DIR__ . '/../Services/Matching/CEOMatchingEngine.php';
        $matchingEngine = new CEOMatchingEngine($this->db, $this->deepseekService);
        
        // 매칭된 정책 가져오기
        return $matchingEngine->getMatchedPolicies($ceoMemberId, [
            'min_score' => 60, // 최소 60점 이상만
            'page' => 1,
            'per_page' => $limit,
            'sort_by' => 'score'
        ]);
    }
    
    private function getCuratedContent($ceoMemberId, $limit = 3)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM ceo_content
            WHERE status = 'PUBLISHED'
            ORDER BY published_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getCeoDocuments($ceoMemberId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM ceo_documents
            WHERE ceo_member_id = ?
            ORDER BY uploaded_at DESC
        ");
        $stmt->execute([$ceoMemberId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getInterestHistory($ceoMemberId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM ceo_interests_tracking
            WHERE ceo_member_id = ?
            ORDER BY created_at DESC
            LIMIT 10
        ");
        $stmt->execute([$ceoMemberId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    // ============================================
    // 관심사 트래킹
    // ============================================
    
    /**
     * 관심사 설문 데이터 조회
     */
    public function getInterestSurvey()
    {
        try {
            if (!$this->isLoggedIn()) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '로그인이 필요합니다.'
                ], 401);
                return;
            }
            
            $userId = $_SESSION['user_id'];
            $ceoMember = $this->getCeoMemberByUserId($userId);
            
            if (!$ceoMember) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'CEO 회원이 아닙니다.'
                ], 403);
                return;
            }
            
            // 관심사 업데이트 필요 여부 확인
            $needsUpdate = $this->needsInterestUpdate($ceoMember['id']);
            
            // AI 기반 개인화 질문 생성
            $questions = $this->generatePersonalizedQuestions($ceoMember);
            
            $this->jsonResponse([
                'success' => true,
                'needs_update' => $needsUpdate,
                'survey' => [
                    'ceo_name' => $ceoMember['company_name'],
                    'last_updated' => $ceoMember['last_interest_update'],
                    'questions' => $questions
                ]
            ]);
            
        } catch (\Exception $e) {
            error_log('관심사 설문 조회 오류: ' . $e->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => '설문 조회 중 오류가 발생했습니다.'
            ], 500);
        }
    }
    
    /**
     * 관심사 업데이트 저장
     */
    public function updateInterests()
    {
        try {
            if (!$this->isLoggedIn()) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '로그인이 필요합니다.'
                ], 401);
                return;
            }
            
            $userId = $_SESSION['user_id'];
            $ceoMember = $this->getCeoMemberByUserId($userId);
            
            if (!$ceoMember) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'CEO 회원이 아닙니다.'
                ], 403);
                return;
            }
            
            // JSON 데이터 파싱
            $data = json_decode(file_get_contents('php://input'), true);
            $interests = $data['interests'] ?? [];
            
            // 관심사 저장
            $stmt = $this->db->prepare("
                INSERT INTO ceo_interests_tracking (
                    ceo_member_id, update_type, interests, 
                    priority_scores, survey_responses, 
                    is_active, expires_at, created_at
                ) VALUES (?, 'LOGIN_SURVEY', ?, ?, ?, 1, DATE_ADD(NOW(), INTERVAL 30 DAY), NOW())
            ");
            
            // 우선순위 스코어 계산
            $priorityScores = $this->calculatePriorityScores($interests, $ceoMember);
            
            $stmt->execute([
                $ceoMember['id'],
                json_encode($interests, JSON_UNESCAPED_UNICODE),
                json_encode($priorityScores, JSON_UNESCAPED_UNICODE),
                json_encode($interests, JSON_UNESCAPED_UNICODE)
            ]);
            
            $trackingId = $this->db->lastInsertId();
            
            // 기존 관심사 비활성화
            $this->db->prepare("
                UPDATE ceo_interests_tracking 
                SET is_active = 0 
                WHERE ceo_member_id = ? AND id != ?
            ")->execute([$ceoMember['id'], $trackingId]);
            
            // CEO 회원 테이블 업데이트
            $this->db->prepare("
                UPDATE ceo_club_members 
                SET 
                    last_interest_update = NOW(),
                    preferred_policy_types = ?
                WHERE id = ?
            ")->execute([
                json_encode($interests['policy_types'] ?? [], JSON_UNESCAPED_UNICODE),
                $ceoMember['id']
            ]);
            
            $this->jsonResponse([
                'success' => true,
                'message' => '관심사가 업데이트되었습니다.',
                'tracking_id' => $trackingId,
                'expires_at' => date('Y-m-d', strtotime('+30 days'))
            ]);
            
        } catch (\Exception $e) {
            error_log('관심사 업데이트 오류: ' . $e->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => '업데이트 중 오류가 발생했습니다.'
            ], 500);
        }
    }
    
    /**
     * AI 기반 개인화 질문 생성
     */
    private function generatePersonalizedQuestions($ceoMember)
    {
        // 기본 질문 템플릿
        $questions = [
            'technologies' => [
                ['value' => 'AI', 'label' => '인공지능/머신러닝', 'recommended' => false],
                ['value' => 'BigData', 'label' => '빅데이터/클라우드', 'recommended' => false],
                ['value' => 'IoT', 'label' => 'IoT/스마트팩토리', 'recommended' => false],
                ['value' => 'Blockchain', 'label' => '블록체인/NFT', 'recommended' => false],
                ['value' => 'Bio', 'label' => '바이오/헬스케어', 'recommended' => false],
                ['value' => 'Metaverse', 'label' => '메타버스/VR/AR', 'recommended' => false],
            ],
            'policy_types' => [
                ['value' => 'R&D지원', 'label' => 'R&D 개발지원', 'recommended' => false],
                ['value' => '창업지원', 'label' => '창업/초기투자', 'recommended' => false],
                ['value' => '수출지원', 'label' => '수출/해외진출', 'recommended' => false],
                ['value' => '인력양성', 'label' => '인력양성/채용', 'recommended' => false],
                ['value' => '특허지원', 'label' => '특허/지식재산권', 'recommended' => false],
                ['value' => '마케팅지원', 'label' => '마케팅/홍보', 'recommended' => false],
            ],
            'challenges' => [
                ['value' => '자금조달', 'label' => '자금 조달', 'recommended' => false],
                ['value' => '인재확보', 'label' => '인재 확보', 'recommended' => false],
                ['value' => '마케팅', 'label' => '마케팅/홍보', 'recommended' => false],
                ['value' => '글로벌확장', 'label' => '글로벌 확장', 'recommended' => false],
                ['value' => '기술개발', 'label' => '기술 개발', 'recommended' => false],
                ['value' => '생산효율', 'label' => '생산 효율화', 'recommended' => false],
            ],
            'goals' => [
                ['value' => '매출증대', 'label' => '매출 증대', 'recommended' => false],
                ['value' => '투자유치', 'label' => '투자 유치 (Series A/B)', 'recommended' => false],
                ['value' => '해외진출', 'label' => '해외 시장 진출', 'recommended' => false],
                ['value' => 'IPO', 'label' => 'IPO 준비', 'recommended' => false],
                ['value' => '조직확대', 'label' => '조직 확대', 'recommended' => false],
                ['value' => '신사업', 'label' => '신사업 진출', 'recommended' => false],
            ]
        ];
        
        // AI 준비도에 따른 추천
        if ($ceoMember['ai_readiness_level'] > 50) {
            $questions['technologies'][0]['recommended'] = true; // AI
            $questions['technologies'][1]['recommended'] = true; // BigData
        }
        
        // 산업 분야에 따른 추천
        if (strpos($ceoMember['industry'], '제조') !== false) {
            $questions['technologies'][2]['recommended'] = true; // IoT
        }
        
        // 기업 규모에 따른 추천
        if ($ceoMember['company_size'] === 'STARTUP') {
            $questions['policy_types'][1]['recommended'] = true; // 창업지원
            $questions['goals'][1]['recommended'] = true; // 투자유치
        }
        
        // 과거 관심사 반영
        $pastInterests = $this->getPastInterests($ceoMember['id']);
        if (!empty($pastInterests)) {
            foreach ($pastInterests as $interest) {
                // 과거에 선택한 항목을 추천으로 표시
                foreach ($questions as $category => &$items) {
                    foreach ($items as &$item) {
                        if (in_array($item['value'], $interest)) {
                            $item['recommended'] = true;
                        }
                    }
                }
            }
        }
        
        return $questions;
    }
    
    /**
     * 정책 매칭 API (GET /api/ceo-club/policy-matching)
     */
    public function getPolicyMatching()
    {
        try {
            // CEO 회원 확인
            $userId = $_SESSION['user_id'] ?? null;
            if (!$userId) {
                return $this->jsonResponse(false, 'Login required', null, 401);
            }
            
            $stmt = $this->db->prepare("
                SELECT * FROM ceo_club_members 
                WHERE user_id = ? AND status = 'APPROVED'
            ");
            $stmt->execute([$userId]);
            $ceoMember = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$ceoMember) {
                return $this->jsonResponse(false, 'CEO 클럽 회원만 이용 가능합니다.', null, 403);
            }
            
            // 필터 파라미터
            $page = $_GET['page'] ?? 1;
            $perPage = $_GET['per_page'] ?? 10;
            $scoreFilter = $_GET['score'] ?? '';
            $urgencyFilter = $_GET['urgency'] ?? '';
            $categoryFilter = $_GET['category'] ?? '';
            $sortBy = $_GET['sort'] ?? 'score';
            
            // CEOMatchingEngine 인스턴스 생성
            require_once __DIR__ . '/../Services/Matching/CEOMatchingEngine.php';
            $matchingEngine = new CEOMatchingEngine($this->db, $this->deepseekService);
            
            // 매칭 정책 가져오기
            $matchedPolicies = $matchingEngine->getMatchedPolicies($ceoMember['id'], [
                'min_score' => $scoreFilter === 'high' ? 80 : ($scoreFilter === 'medium' ? 60 : 0),
                'max_score' => $scoreFilter === 'low' ? 60 : 100,
                'urgency' => $urgencyFilter,
                'category' => $categoryFilter,
                'sort_by' => $sortBy,
                'page' => $page,
                'per_page' => $perPage
            ]);
            
            // 평균 매칭 점수 계산
            $overallScore = 0;
            if (!empty($matchedPolicies)) {
                $totalScore = array_sum(array_column($matchedPolicies, 'matching_score'));
                $overallScore = $totalScore / count($matchedPolicies);
            }
            
            return $this->jsonResponse(true, 'OK', [
                'policies' => $matchedPolicies,
                'overall_score' => round($overallScore, 1),
                'has_more' => count($matchedPolicies) === $perPage,
                'current_page' => $page,
                'per_page' => $perPage
            ]);
            
        } catch (Exception $e) {
            error_log("Policy matching error: " . $e->getMessage());
            return $this->jsonResponse(false, 'Error loading matched policies', [
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * 북마크 저장 API (POST /api/ceo-club/bookmark)
     */
    public function saveBookmark()
    {
        try {
            $userId = $_SESSION['user_id'] ?? null;
            if (!$userId) {
                return $this->jsonResponse(false, 'Login required', null, 401);
            }
            
            $stmt = $this->db->prepare("
                SELECT id FROM ceo_club_members 
                WHERE user_id = ? AND status = 'APPROVED'
            ");
            $stmt->execute([$userId]);
            $ceoMember = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$ceoMember) {
                return $this->jsonResponse(false, 'CEO 클럽 회원만 이용 가능합니다.', null, 403);
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            $policyId = $input['policy_id'] ?? null;
            
            if (!$policyId) {
                return $this->jsonResponse(false, 'Policy ID is required', null, 400);
            }
            
            // 중복 체크
            $stmt = $this->db->prepare("
                SELECT id FROM ceo_matching_history 
                WHERE ceo_member_id = ? AND policy_id = ? AND ceo_action = 'BOOKMARKED'
            ");
            $stmt->execute([$ceoMember['id'], $policyId]);
            
            if ($stmt->fetch()) {
                return $this->jsonResponse(true, '이미 북마크되어 있습니다.');
            }
            
            // 북마크 저장
            $stmt = $this->db->prepare("
                INSERT INTO ceo_matching_history 
                (ceo_member_id, policy_id, matching_type, matching_score, ceo_action, actioned_at)
                VALUES (?, ?, 'BOOKMARK', 0, 'BOOKMARKED', NOW())
            ");
            $stmt->execute([$ceoMember['id'], $policyId]);
            
            return $this->jsonResponse(true, '북마크에 저장되었습니다.');
            
        } catch (Exception $e) {
            error_log("Bookmark error: " . $e->getMessage());
            return $this->jsonResponse(false, 'Error saving bookmark', [
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * 매칭 페이지 렌더링
     */
    public function matchingPage()
    {
        // 로그인 확인
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: /login');
            exit;
        }
        
        // 관리자 또는 CEO 회원 확인
        if (!$this->isAdminOrCeoMember()) {
            header('Location: /ceo-club/apply');
            exit;
        }
        
        $this->view('ceo-club/matching', [
            'title' => 'AI 정책 매칭 | CEO 클럽'
        ]);
    }
    
    /**
     * 우선순위 스코어 계산
     */
    private function calculatePriorityScores($interests, $ceoMember)
    {
        $scores = [];
        
        // 기본 가중치
        $baseWeight = 1.0;
        
        // 각 카테고리별 가중치
        $categoryWeights = [
            'technologies' => 1.2,  // 기술 분야가 중요
            'policy_types' => 1.5,  // 정책 유형이 가장 중요
            'challenges' => 1.3,    // 경영 과제도 중요
            'goals' => 1.0          // 목표는 기본 가중치
        ];
        
        foreach ($interests as $category => $items) {
            $weight = $categoryWeights[$category] ?? 1.0;
            
            foreach ($items as $item) {
                $scores[$item] = $weight * $baseWeight;
            }
        }
        
        // AI 준비도에 따른 가중치 조정
        if ($ceoMember['ai_readiness_level'] > 70) {
            if (isset($scores['AI'])) {
                $scores['AI'] *= 1.5;
            }
        }
        
        // 최근 업로드된 문서 키워드와의 일치도 반영
        // TODO: 문서 키워드 분석 결과 반영
        
        return $scores;
    }
    
    /**
     * 과거 관심사 조회
     */
    private function getPastInterests($ceoMemberId)
    {
        $stmt = $this->db->prepare("
            SELECT interests 
            FROM ceo_interests_tracking 
            WHERE ceo_member_id = ? 
            ORDER BY created_at DESC 
            LIMIT 3
        ");
        $stmt->execute([$ceoMemberId]);
        
        $results = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $interests = json_decode($row['interests'], true);
            if ($interests) {
                $results[] = $interests;
            }
        }
        
        return $results;
    }
    // ============================================
    // 정책 매칭
    // ============================================
    
    /**
     * 정책 매칭 페이지
     */
    public function matching()
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/member/login');
            return;
        }
        
        $userId = $_SESSION['user_id'];
        $ceoMember = $this->getCeoMemberByUserId($userId);
        
        if (!$ceoMember || $ceoMember['status'] !== 'ACTIVE') {
            $this->redirect('/ceo-club/apply');
            return;
        }
        
        // 맞춤 정책 매칭
        $matchedPolicies = $this->matchingEngine->findMatchingPolicies($ceoMember['id'], 20);
        
        // 매칭 통계
        $matchingStats = $this->matchingEngine->getMatchingStats($ceoMember['id']);
        
        $this->view('ceo-club/matching', [
            'title' => 'CEO 맞춤 정책 매칭',
            'ceoMember' => $ceoMember,
            'matchedPolicies' => $matchedPolicies,
            'matchingStats' => $matchingStats
        ]);
    }
    
    /**
     * 정책 액션 처리 (조회, 저장, 신청 등)
     */
    public function policyAction($policyId)
    {
        try {
            if (!$this->isLoggedIn()) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => '로그인이 필요합니다.'
                ], 401);
                return;
            }
            
            $userId = $_SESSION['user_id'];
            $ceoMember = $this->getCeoMemberByUserId($userId);
            
            if (!$ceoMember) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'CEO 회원이 아닙니다.'
                ], 403);
                return;
            }
            
            // JSON 데이터 파싱
            $data = json_decode(file_get_contents('php://input'), true);
            $action = $data['action'] ?? 'VIEWED';  // VIEWED, SAVED, APPLIED, IGNORED, REJECTED
            
            // 매칭 이력 업데이트
            $stmt = $this->db->prepare("
                UPDATE ceo_matching_history 
                SET 
                    ceo_action = ?,
                    action_date = NOW()
                WHERE ceo_member_id = ? AND policy_id = ?
            ");
            
            $stmt->execute([$action, $ceoMember['id'], $policyId]);
            
            $this->jsonResponse([
                'success' => true,
                'message' => '액션이 기록되었습니다.',
                'action' => $action
            ]);
            
        } catch (\Exception $e) {
            error_log('정책 액션 오류: ' . $e->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => '처리 중 오류가 발생했습니다.'
            ], 500);
        }
    }
    /**
     * 브리핑 페이지 (GET /ceo-club/briefing)
     */
    public function briefingPage()
    {
        try {
            $userId = $_SESSION['user_id'] ?? null;
            if (!$userId) {
                header('Location: /login');
                exit;
            }
            
            // 관리자 또는 CEO 회원 확인
            if (!$this->isAdminOrCeoMember()) {
                header('Location: /ceo-club/apply');
                exit;
            }
            
            // CEO 회원 정보 조회 (관리자는 null 가능)
            $stmt = $this->db->prepare("
                SELECT * FROM ceo_club_members 
                WHERE user_id = ? AND status = 'APPROVED'
            ");
            $stmt->execute([$userId]);
            $ceoMember = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            // 브리핑 데이터 (없으면 null)
            $briefing = null;
            if ($ceoMember) {
                $briefingType = $_GET['type'] ?? 'daily';
                $briefing = $this->getLatestBriefing($ceoMember['id'], $briefingType);
            }
            
            $this->view('ceo-club/briefing', [
                'title' => 'AI 브리핑 | CEO 클럽',
                'briefing' => $briefing
            ]);
        } catch (\Exception $e) {
            error_log("브리핑 페이지 오류: " . $e->getMessage());
            $this->view('ceo-club/briefing', [
                'title' => 'AI 브리핑 | CEO 클럽',
                'briefing' => null
            ]);
        }
    }
    
    
    /**
     * 브리핑 API (GET /api/ceo-club/briefing)
     */
    public function getBriefing()
    {
        try {
            $userId = $_SESSION['user_id'] ?? null;
            if (!$userId) {
                return $this->jsonResponse(false, 'Login required', null, 401);
            }
            
            $stmt = $this->db->prepare("
                SELECT * FROM ceo_club_members 
                WHERE user_id = ? AND status = 'APPROVED'
            ");
            $stmt->execute([$userId]);
            $ceoMember = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$ceoMember) {
                return $this->jsonResponse(false, 'CEO 클럽 회원만 이용 가능합니다.', null, 403);
            }
            
            $briefingType = $_GET['type'] ?? 'daily';
            $briefing = $this->getLatestBriefing($ceoMember['id'], $briefingType);
            
            if (!$briefing) {
                return $this->jsonResponse(false, '브리핑이 아직 생성되지 않았습니다.', null, 404);
            }
            
            return $this->jsonResponse(true, 'OK', $briefing);
            
        } catch (Exception $e) {
            error_log("Get briefing error: " . $e->getMessage());
            return $this->jsonResponse(false, 'Error loading briefing', [
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * 최신 브리핑 조회
     */
    private function getLatestBriefing($ceoMemberId, $type = 'daily')
    {
        $stmt = $this->db->prepare("
            SELECT * FROM ceo_ai_briefings
            WHERE ceo_member_id = ? 
            AND briefing_type = ?
            ORDER BY generated_at DESC
            LIMIT 1
        ");
        $stmt->execute([$ceoMemberId, $type]);
        $briefing = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($briefing) {
            return [
                'id' => $briefing['id'],
                'ceo_member_id' => $briefing['ceo_member_id'],
                'briefing_type' => $briefing['briefing_type'],
                'generated_at' => $briefing['generated_at'],
                'sections' => json_decode($briefing['content'], true),
                'metadata' => json_decode($briefing['metadata'], true)
            ];
        }
        
        return null;
    }
    
    /**
     * AI 비서 페이지 (GET /ceo-club/ai-assistant)
     */
    public function aiAssistantPage()
    {
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: /login');
            exit;
        }
        
        // 관리자 또는 CEO 회원 확인
        if (!$this->isAdminOrCeoMember()) {
            header('Location: /ceo-club/apply');
            exit;
        }
        
        $this->view('ceo-club/ai-assistant', [
            'title' => 'AI 비서 | CEO 클럽'
        ]);
    }
    
    /**
     * AI 비서 API (POST /api/ceo-club/ai-assistant)
     */
    public function aiAssistant()
    {
        try {
            $userId = $_SESSION['user_id'] ?? null;
            if (!$userId) {
                return $this->jsonResponse(false, 'Login required', null, 401);
            }
            
            $stmt = $this->db->prepare("
                SELECT * FROM ceo_club_members 
                WHERE user_id = ? AND status = 'APPROVED'
            ");
            $stmt->execute([$userId]);
            $ceoMember = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$ceoMember) {
                return $this->jsonResponse(false, 'CEO 클럽 회원만 이용 가능합니다.', null, 403);
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            $message = $input['message'] ?? '';
            $sessionId = $input['session_id'] ?? uniqid('chat_', true);
            
            if (empty($message)) {
                return $this->jsonResponse(false, 'Message is required', null, 400);
            }
            
            // AI 비서 서비스 초기화
            require_once __DIR__ . '/../Services/AI/AIAssistant.php';
            $assistant = new \App\Services\AI\AIAssistant($this->db, $this->deepseekService);
            
            // 대화 처리
            $response = $assistant->chat($ceoMember['id'], $message, $sessionId);
            
            return $this->jsonResponse(true, 'OK', $response);
            
        } catch (Exception $e) {
            error_log("AI Assistant error: " . $e->getMessage());
            return $this->jsonResponse(false, 'Error processing request', [
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function projects() { 
        echo "Projects page - Coming soon"; 
    }
    
    public function projectDetail($id) { 
        echo "Project detail page - Coming soon"; 
    }
    
    public function createProject() { 
        $this->jsonResponse(false, 'Coming soon', null, 501);
    }
    
    public function joinProject($id) { 
        $this->jsonResponse(false, 'Coming soon', null, 501);
    }
    
    public function meetings() { 
        echo "Meetings page - Coming soon"; 
    }
    
    public function meetingDetail($id) { 
        echo "Meeting detail page - Coming soon"; 
    }
    
    public function registerMeeting($id) { 
        $this->jsonResponse(false, 'Coming soon', null, 501);
    }
    
    public function content() { 
        echo "Content page - Coming soon"; 
    }
    
    public function contentDetail($id) { 
        echo "Content detail page - Coming soon"; 
    }
    
    // ============================================
    // Helper Methods
    // ============================================
    
    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * 관리자 또는 CEO 클럽 회원인지 확인
     */
    private function isAdminOrCeoMember()
    {
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            return false;
        }
        
        // 관리자 체크
        $stmt = $this->db->prepare("
            SELECT role FROM users WHERE id = ?
        ");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($user && in_array($user['role'], ['admin', 'super_admin'])) {
            return true;
        }
        
        // CEO 클럽 회원 체크
        $stmt = $this->db->prepare("
            SELECT id FROM ceo_club_members 
            WHERE user_id = ? AND status = 'APPROVED'
        ");
        $stmt->execute([$userId]);
        return (bool) $stmt->fetch();
    }
    
    private function jsonResponse($success, $message, $data = null, $code = 200)
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
