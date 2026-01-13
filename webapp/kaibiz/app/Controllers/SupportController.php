<?php
/**
 * 회원지원 컨트롤러
 * 
 * @package    K-AIBA
 * @subpackage Controllers
 * @author     아리
 * @version    1.0
 * @date       2026-01-08
 */

namespace App\Controllers;

use App\Services\InquiryService;
use App\Services\FAQService;
use App\Services\NoticeService;
use App\Services\JobService;

class SupportController extends BaseController
{
    private InquiryService $inquiryService;
    private FAQService $faqService;
    private NoticeService $noticeService;
    private JobService $jobService;

    public function __construct()
    {
        $this->inquiryService = new InquiryService();
        $this->faqService = new FAQService();
        $this->noticeService = new NoticeService();
        $this->jobService = new JobService();
    }

    // =====================================================================
    // 문의하기
    // =====================================================================

    /**
     * 문의하기 목록
     * GET /support/inquiry
     */
    public function inquiry(): void
    {
        // 로그인 확인
        if (!$this->isLoggedIn()) {
            $this->redirect('/member/login?redirect=' . urlencode('/support/inquiry'));
            return;
        }
        
        $currentUser = $_SESSION['user'] ?? null;
        $userId = $currentUser['id'] ?? null;

        // 필터 및 페이지네이션
        $filters = [
            'category' => $_GET['category'] ?? '',
            'status' => $_GET['status'] ?? '',
            'search' => $_GET['search'] ?? ''
        ];
        $page = (int)($_GET['page'] ?? 1);

        // 문의 목록 조회
        $result = $this->inquiryService->getUserInquiries($userId, $filters, $page);

        // 카테고리 목록
        $categories = $this->inquiryService->getCategories();

        $this->view('Support/inquiry', [
            'pageTitle' => '문의하기 - K-AIBA 회원지원',
            'result' => $result,
            'filters' => $filters,
            'categories' => $categories
        ]);
    }

    /**
     * 문의하기 등록 폼
     * GET /support/inquiry/form
     */
    public function inquiryForm(): void
    {
        $currentUser = $_SESSION['user'] ?? null;

        // 카테고리 목록
        $categories = $this->inquiryService->getCategories();

        $this->view('Support/inquiry-form', [
            'pageTitle' => '문의 등록 - K-AIBA 회원지원',
            'categories' => $categories
        ]);
    }

    /**
     * 문의하기 등록 처리
     * POST /support/inquiry/submit
     */
    public function submitInquiry(): void
    {
        header('Content-Type: application/json');

        $currentUser = $_SESSION['user'] ?? null;

        $data = [
            'user_id' => $currentUser['id'] ?? null,
            'category' => $_POST['category'] ?? '',
            'title' => $_POST['title'] ?? '',
            'content' => $_POST['content'] ?? '',
            'name' => $_POST['name'] ?? ($currentUser['username'] ?? ''),
            'email' => $_POST['email'] ?? ($currentUser['email'] ?? ''),
            'phone' => $_POST['phone'] ?? '',
            'priority' => $_POST['priority'] ?? '보통'
        ];

        $result = $this->inquiryService->createInquiry($data);

        echo json_encode($result, JSON_UNESCAPED_UNICODE);
    }

    /**
     * 문의 상세 조회
     * GET /support/inquiry/{id}
     */
    public function inquiryDetail(string $id): void
    {
        $inquiryId = (int)$id;
        $currentUser = $_SESSION['user'] ?? null;
        $userId = $currentUser['id'] ?? null;

        $result = $this->inquiryService->getInquiry($inquiryId, $userId);

        if (!$result['success']) {
            http_response_code(404);
            echo $result['message'];
            return;
        }

        $inquiry = $result['inquiry'];
        $replies = $result['replies'];
        $attachments = $result['attachments'];

        $this->view('Support/inquiry-detail', [
            'pageTitle' => '문의 상세 - K-AIBA 회원지원',
            'inquiry' => $inquiry,
            'replies' => $replies,
            'attachments' => $attachments
        ]);
    }

    // =====================================================================
    // FAQ
    // =====================================================================

    /**
     * FAQ 목록
     * GET /support/faq
     */
    public function faq(): void
    {
        $category = $_GET['category'] ?? '';
        $search = $_GET['search'] ?? '';

        // FAQ 목록 조회
        $result = $this->faqService->getFAQs($category, $search);
        $faqs = $result['faqs'];
        $grouped = $result['grouped'];

        // 카테고리 목록
        $categoriesResult = $this->faqService->getCategories();
        $categories = $categoriesResult['categories'];

        // 인기 FAQ
        $popularResult = $this->faqService->getPopularFAQs(5);
        $popularFAQs = $popularResult['faqs'];

        $this->view('Support/faq', [
            'pageTitle' => 'FAQ - K-AIBA 회원지원',
            'result' => $result,
            'faqs' => $faqs,
            'grouped' => $grouped,
            'categories' => $categories,
            'popularFAQs' => $popularFAQs,
            'category' => $category,
            'search' => $search
        ]);
    }

    /**
     * FAQ 검색 API
     * GET /api/support/faq/search
     */
    public function searchFAQ(): void
    {
        header('Content-Type: application/json');

        $keyword = $_GET['q'] ?? '';

        $result = $this->faqService->search($keyword);

        echo json_encode($result, JSON_UNESCAPED_UNICODE);
    }

    // =====================================================================
    // 공지사항
    // =====================================================================

    /**
     * 공지사항 목록
     * GET /support/notices
     */
    public function notices(): void
    {
        $filters = [
            'category' => $_GET['category'] ?? '',
            'search' => $_GET['search'] ?? ''
        ];
        $page = (int)($_GET['page'] ?? 1);

        // 공지사항 목록 조회
        $result = $this->noticeService->getNotices($filters, $page);
        $notices = $result['notices'];
        $pagination = $result['pagination'];

        // 고정 공지사항
        $pinnedResult = $this->noticeService->getPinnedNotices();
        $pinnedNotices = $pinnedResult['notices'];

        // 카테고리별 개수
        $categoriesResult = $this->noticeService->getCategoryCounts();
        $categories = $categoriesResult['categories'];

        $this->view('Support/notices', [
            'pageTitle' => '공지사항 - K-AIBA',
            'result' => $result,
            'notices' => $notices,
            'pagination' => $pagination,
            'pinnedNotices' => $pinnedNotices,
            'categories' => $categories
        ]);
    }

    /**
     * 공지사항 상세
     * GET /support/notices/{id}
     */
    public function noticeDetail(string $id): void
    {
        $noticeId = (int)$id;

        $result = $this->noticeService->getNotice($noticeId);

        if (!$result['success']) {
            http_response_code(404);
            echo $result['message'];
            return;
        }

        $notice = $result['notice'];
        $prev = $result['prev'];
        $next = $result['next'];

        $this->view('Support/notice-detail', [
            'pageTitle' => htmlspecialchars($notice['title']) . ' - 공지사항',
            'notice' => $notice,
            'prev' => $prev,
            'next' => $next
        ]);
    }

    // =====================================================================
    // 채용
    // =====================================================================

    /**
     * 채용 공고 목록
     * GET /support/jobs
     */
    public function jobs(): void
    {
        $filters = [
            'department' => $_GET['department'] ?? '',
            'employment_type' => $_GET['employment_type'] ?? '',
            'location' => $_GET['location'] ?? '',
            'experience' => $_GET['experience'] ?? '',
            'search' => $_GET['search'] ?? ''
        ];
        $page = (int)($_GET['page'] ?? 1);

        // 채용 공고 목록 조회
        $result = $this->jobService->getJobs($filters, $page);
        $jobs = $result['jobs'];
        $pagination = $result['pagination'];

        // 긴급 채용
        $urgentResult = $this->jobService->getUrgentJobs(3);
        $urgentJobs = $urgentResult['jobs'];

        // 통계
        $stats = $this->jobService->getStatistics();

        $this->view('Support/jobs', [
            'pageTitle' => '채용 - K-AIBA',
            'result' => $result,
            'jobs' => $jobs,
            'pagination' => $pagination,
            'urgentJobs' => $urgentJobs,
            'stats' => $stats
        ]);
    }

    /**
     * 채용 공고 상세
     * GET /support/jobs/{id}
     */
    public function jobDetail(string $id): void
    {
        $jobId = (int)$id;
        $currentUser = $_SESSION['user'] ?? null;

        $result = $this->jobService->getJob($jobId);

        if (!$result['success']) {
            http_response_code(404);
            echo $result['message'];
            return;
        }

        $job = $result['job'];
        $relatedJobs = $result['related_jobs'];

        $this->view('Support/job-detail', [
            'pageTitle' => htmlspecialchars($job['title']) . ' - 채용',
            'job' => $job,
            'relatedJobs' => $relatedJobs
        ]);
    }

    /**
     * 채용 지원 폼
     * GET /support/jobs/{id}/apply
     */
    public function jobApply(string $id): void
    {
        $jobId = (int)$id;
        $currentUser = $_SESSION['user'] ?? null;

        // 채용 공고 조회
        $result = $this->jobService->getJob($jobId);

        if (!$result['success']) {
            http_response_code(404);
            echo $result['message'];
            return;
        }

        $job = $result['job'];

        $this->view('Support/job-apply', [
            'pageTitle' => '지원하기 - ' . htmlspecialchars($job['title']),
            'job' => $job
        ]);
    }

    /**
     * 채용 지원 처리
     * POST /support/jobs/{id}/apply
     */
    public function submitJobApplication(string $id): void
    {
        header('Content-Type: application/json');

        $jobId = (int)$id;
        $currentUser = $_SESSION['user'] ?? null;

        $data = [
            'user_id' => $currentUser['id'] ?? null,
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'birth_date' => $_POST['birth_date'] ?? null,
            'address' => $_POST['address'] ?? null,
            'education' => $_POST['education'] ?? '',
            'major' => $_POST['major'] ?? null,
            'experience' => $_POST['experience'] ?? '',
            'career_description' => $_POST['career_description'] ?? null,
            'cover_letter' => $_POST['cover_letter'] ?? null,
            'portfolio_url' => $_POST['portfolio_url'] ?? null
        ];

        // 이력서 파일 업로드 처리
        if (!empty($_FILES['resume']['name'])) {
            $uploadResult = $this->uploadResume($_FILES['resume']);
            if ($uploadResult['success']) {
                $data['resume_file'] = $uploadResult['file_path'];
            }
        }

        $result = $this->jobService->applyJob($jobId, $data);

        echo json_encode($result, JSON_UNESCAPED_UNICODE);
    }

    /**
     * 내 지원 내역
     * GET /support/my-applications
     */
    public function myApplications(): void
    {
        $currentUser = $_SESSION['user'] ?? null;

        if (!$currentUser) {
            header('Location: /member/login?redirect=/support/my-applications');
            return;
        }

        $userId = $currentUser['id'];
        $result = $this->jobService->getMyApplications($userId);
        $applications = $result['applications'];

        $this->view('Support/my-applications', [
            'pageTitle' => '내 지원 내역 - K-AIBA',
            'applications' => $applications
        ]);
    }

    // =====================================================================
    // 헬퍼 메서드
    // =====================================================================

    /**
     * 이력서 파일 업로드
     * 
     * @param array $file 업로드 파일
     * @return array 업로드 결과
     */
    private function uploadResume(array $file): array
    {
        $uploadDir = __DIR__ . '/../../../uploads/resumes/';
        
        // 디렉토리 생성
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // 파일명 생성
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '_' . time() . '.' . $extension;
        $filePath = $uploadDir . $fileName;

        // 파일 업로드
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return [
                'success' => true,
                'file_path' => '/uploads/resumes/' . $fileName
            ];
        }

        return [
            'success' => false,
            'message' => '파일 업로드에 실패했습니다.'
        ];
    }
}
