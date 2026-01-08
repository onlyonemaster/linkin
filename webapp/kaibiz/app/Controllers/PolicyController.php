<?php
namespace App\Controllers;

use App\Services\Core\Database;

/**
 * K-AIBA Platform - Policy Controller
 * 정책사업 컨트롤러
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-03
 * @version 2.0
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
     * 신청 가능한 정책사업 목록
     */
    public function applyList(): void {
        // 신청 가능한 정책사업만 보여주기 위해 status='open'으로 필터링
        $_GET['status'] = 'open';
        $this->list();
    }
    
    /**
     * 정책사업 목록
     */
    public function list(): void {
        // 검색 조건
        $search = $this->input('search', '');
        $category = $this->input('category', '');
        $status = $this->input('status', 'open');
        
        // 쿼리 빌더
        $query = $this->db->table('policy_projects');
        
        // 상태 필터
        if ($status) {
            $query->where('status', $status);
        }
        
        // 검색어 필터
        if ($search) {
            $query->where('title', 'LIKE', "%{$search}%");
        }
        
        // 카테고리 필터
        if ($category) {
            $query->where('category_id', $category);
        }
        
        // 정렬 및 조회
        $projects = $query->orderBy('created_at', 'DESC')->get();
        
        // 카테고리 목록 조회 (테이블이 존재하는 경우)
        $categories = [];
        try {
            $categories = $this->db->table('policy_categories')
                ->orderBy('sort_order', 'ASC')
                ->get();
        } catch (\Exception $e) {
            // 카테고리 테이블이 없으면 빈 배열 사용
        }
        
        $this->view('Policy.list', [
            'projects' => $projects,
            'categories' => $categories,
            'pageTitle' => '정책사업',
            'search' => $search,
            'category' => $category,
            'status' => $status,
        ]);
    }
    
    /**
     * 정책사업 상세
     */
    public function detail(string $id): void {
        // 프로젝트 조회
        $project = $this->db->table('policy_projects')
            ->where('id', $id)
            ->first();
        
        if (!$project) {
            $this->error404();
            return;
        }
        
        // 조회수 증가
        $this->db->table('policy_projects')
            ->where('id', $id)
            ->update([
                'view_count' => $project['view_count'] + 1,
            ]);
        
        // 카테고리 정보 조회
        $project['category_name'] = '기타';
        if ($project['category_id']) {
            try {
                $category = $this->db->table('policy_categories')
                    ->where('id', $project['category_id'])
                    ->first();
                if ($category) {
                    $project['category_name'] = $category['category_name'];
                }
            } catch (\Exception $e) {
                // 카테고리 테이블이 없으면 기타 사용
            }
        }
        
        // 로그인한 사용자의 신청 내역 확인
        $hasApplied = false;
        $myApplication = null;
        
        if (isset($_SESSION['user_id'])) {
            $myApplication = $this->db->table('policy_applications')
                ->where('project_id', $id)
                ->where('applicant_id', $_SESSION['user_id'])
                ->first();
            
            $hasApplied = !empty($myApplication);
        }
        
        $this->view('Policy.detail', [
            'project' => $project,
            'hasApplied' => $hasApplied,
            'myApplication' => $myApplication,
            'pageTitle' => $project['title'],
        ]);
    }
    
    /**
     * 정책사업 신청 폼
     */
    public function applyForm(string $id): void {
        $this->requireLogin();
        
        // 프로젝트 조회
        $project = $this->db->table('policy_projects')
            ->where('id', $id)
            ->first();
        
        if (!$project) {
            $this->error404();
            return;
        }
        
        // 이미 신청했는지 확인
        $existingApplication = $this->db->table('policy_applications')
            ->where('project_id', $id)
            ->where('applicant_id', $_SESSION['user_id'])
            ->first();
        
        if ($existingApplication) {
            $_SESSION['flash_error'] = '이미 신청한 프로젝트입니다.';
            $this->redirect("/policy/{$id}");
            return;
        }
        
        // 신청 기간 확인
        $today = date('Y-m-d');
        if ($project['application_start'] && $today < $project['application_start']) {
            $_SESSION['flash_error'] = '아직 신청 기간이 아닙니다.';
            $this->redirect("/policy/{$id}");
            return;
        }
        
        if ($project['application_end'] && $today > $project['application_end']) {
            $_SESSION['flash_error'] = '신청 기간이 종료되었습니다.';
            $this->redirect("/policy/{$id}");
            return;
        }
        
        // 카테고리 정보 조회
        $project['category_name'] = '기타';
        if ($project['category_id']) {
            try {
                $category = $this->db->table('policy_categories')
                    ->where('id', $project['category_id'])
                    ->first();
                if ($category) {
                    $project['category_name'] = $category['category_name'];
                }
            } catch (\Exception $e) {
                // 카테고리 테이블이 없으면 기타 사용
            }
        }
        
        $this->view('Policy.apply', [
            'project' => $project,
            'pageTitle' => '정책사업 신청',
        ]);
    }
    
    /**
     * 정책사업 신청 처리
     */
    public function apply(string $id): void {
        $this->requireLogin();
        
        // 프로젝트 확인
        $project = $this->db->table('policy_projects')
            ->where('id', $id)
            ->first();
        
        if (!$project) {
            $this->json(['success' => false, 'message' => '프로젝트를 찾을 수 없습니다'], 404);
            return;
        }
        
        // 중복 신청 확인
        $existingApplication = $this->db->table('policy_applications')
            ->where('project_id', $id)
            ->where('applicant_id', $_SESSION['user_id'])
            ->first();
        
        if ($existingApplication) {
            $this->json(['success' => false, 'message' => '이미 신청한 프로젝트입니다'], 400);
            return;
        }
        
        // 신청 데이터 준비
        $applicationData = [
            'company_name' => $this->input('company_name'),
            'business_number' => $this->input('business_number'),
            'representative' => $this->input('representative'),
            'contact_person' => $this->input('contact_person'),
            'contact_phone' => $this->input('contact_phone'),
            'contact_email' => $this->input('contact_email'),
            'project_overview' => $this->input('project_overview'),
            'project_goal' => $this->input('project_goal'),
            'expected_outcome' => $this->input('expected_outcome'),
            'budget_plan' => $this->input('budget_plan'),
        ];
        
        // JSON 인코딩
        $applicationDataJson = json_encode($applicationData, JSON_UNESCAPED_UNICODE);
        
        // 신청서 저장
        $applicationId = $this->db->table('policy_applications')->insert([
            'project_id' => $id,
            'applicant_id' => $_SESSION['user_id'],
            'application_data' => $applicationDataJson,
            'status' => 'submitted',
            'submitted_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        
        if ($applicationId) {
            // 프로젝트 신청 수 증가
            $this->db->table('policy_projects')
                ->where('id', $id)
                ->update([
                    'application_count' => $project['application_count'] + 1,
                ]);
            
            $this->json([
                'success' => true,
                'message' => '신청이 완료되었습니다',
                'redirect' => "/policy/{$id}",
            ]);
        } else {
            $this->json(['success' => false, 'message' => '신청 처리 중 오류가 발생했습니다'], 500);
        }
    }
    
    /**
     * 내 신청 내역
     */
    public function myApplications(): void {
        $this->requireLogin();
        
        $applications = $this->db->table('policy_applications')
            ->select('policy_applications.*', 'policy_projects.title as project_title')
            ->join('policy_projects', 'policy_applications.project_id', '=', 'policy_projects.id')
            ->where('policy_applications.applicant_id', $_SESSION['user_id'])
            ->orderBy('policy_applications.created_at', 'DESC')
            ->get();
        
        $this->view('Policy.my_applications', [
            'applications' => $applications,
            'pageTitle' => '내 신청 내역',
        ]);
    }
}
