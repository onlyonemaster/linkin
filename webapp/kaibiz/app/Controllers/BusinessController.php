<?php
namespace App\Controllers;

use App\Services\Core\Database;

/**
 * K-AIBA Platform - Business Controller
 * 비즈니스 프로젝트 컨트롤러
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-03
 * @version 2.0
 */
class BusinessController extends BaseController {
    private Database $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * 비즈니스 프로젝트 목록 (메인)
     */
    public function index(): void {
        $this->list();
    }
    
    /**
     * 비즈니스 프로젝트 목록
     */
    public function list(): void {
        // 검색 조건
        $search = $this->input('search', '');
        $status = $this->input('status', 'open');
        $workType = $this->input('work_type', '');
        
        // 쿼리 빌더
        $query = $this->db->table('business_projects');
        
        // 상태 필터
        if ($status) {
            $query->where('status', $status);
        }
        
        // 검색어 필터
        if ($search) {
            $query->where('title', 'LIKE', "%{$search}%");
        }
        
        // 근무 형태 필터
        if ($workType) {
            $query->where('work_type', $workType);
        }
        
        // 정렬 및 조회
        $projects = $query->orderBy('created_at', 'DESC')->get();
        
        $this->view('Business.list', [
            'projects' => $projects,
            'pageTitle' => '비즈니스 프로젝트',
            'search' => $search,
            'status' => $status,
            'workType' => $workType,
        ]);
    }
    
    /**
     * 비즈니스 프로젝트 상세
     */
    public function detail(string $id): void {
        // 프로젝트 조회
        $project = $this->db->table('business_projects')
            ->where('id', $id)
            ->first();
        
        if (!$project) {
            $this->error404();
            return;
        }
        
        // 조회수 증가
        $this->db->table('business_projects')
            ->where('id', $id)
            ->update([
                'view_count' => $project['view_count'] + 1,
            ]);
        
        // 클라이언트 정보 조회
        if ($project['client_id']) {
            $client = $this->db->table('users')
                ->where('id', $project['client_id'])
                ->first();
            $project['client_name'] = $client['username'] ?? '익명';
        } else {
            $project['client_name'] = '익명';
        }
        
        // 로그인한 사용자의 제안 내역 확인
        $hasProposed = false;
        $myProposal = null;
        
        if (isset($_SESSION['user_id'])) {
            $myProposal = $this->db->table('match_proposals')
                ->where('project_id', $id)
                ->where('proposer_id', $_SESSION['user_id'])
                ->where('proposal_type', 'business')
                ->first();
            
            $hasProposed = !empty($myProposal);
        }
        
        // 최근 제안 목록 (공개 가능한 정보만)
        $recentProposals = $this->db->table('match_proposals')
            ->select('match_proposals.created_at', 'users.username')
            ->join('users', 'match_proposals.proposer_id', '=', 'users.id')
            ->where('match_proposals.project_id', $id)
            ->where('match_proposals.proposal_type', 'business')
            ->orderBy('match_proposals.created_at', 'DESC')
            ->limit(5)
            ->get();
        
        $this->view('Business.detail', [
            'project' => $project,
            'hasProposed' => $hasProposed,
            'myProposal' => $myProposal,
            'recentProposals' => $recentProposals,
            'pageTitle' => $project['title'],
        ]);
    }
    
    /**
     * 비즈니스 프로젝트 등록 폼
     */
    public function registerForm(): void {
        $this->requireLogin();
        
        $this->view('Business.register', [
            'pageTitle' => '프로젝트 등록',
        ]);
    }
    
    /**
     * 비즈니스 프로젝트 등록 처리
     */
    public function register(): void {
        $this->requireLogin();
        
        // 유효성 검증
        $errors = $this->validate([
            'title' => 'required|min:10',
            'description' => 'required|min:50',
        ]);
        
        if (!empty($errors)) {
            $this->json(['success' => false, 'errors' => $errors], 400);
            return;
        }
        
        // tech_stack JSON 처리
        $techStackInput = $this->input('tech_stack', '');
        $techStackArray = array_filter(array_map('trim', explode(',', $techStackInput)));
        $techStackJson = json_encode($techStackArray, JSON_UNESCAPED_UNICODE);
        
        // 프로젝트 데이터 준비
        $projectData = [
            'client_id' => $_SESSION['user_id'],
            'title' => $this->input('title'),
            'description' => $this->input('description'),
            'requirements' => $this->input('requirements'),
            'tech_stack' => $techStackJson,
            'budget_min' => $this->input('budget_min') ?: null,
            'budget_max' => $this->input('budget_max') ?: null,
            'start_date' => $this->input('start_date') ?: null,
            'deadline' => $this->input('deadline') ?: null,
            'duration_months' => $this->input('duration_months') ?: null,
            'team_size' => $this->input('team_size') ?: null,
            'work_type' => $this->input('work_type', 'hybrid'),
            'status' => 'open',
            'priority' => $this->input('priority', 'medium'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        // 프로젝트 저장
        $projectId = $this->db->table('business_projects')->insert($projectData);
        
        if ($projectId) {
            $this->json([
                'success' => true,
                'message' => '프로젝트가 등록되었습니다',
                'redirect' => "/business/{$projectId}",
            ]);
        } else {
            $this->json(['success' => false, 'message' => '프로젝트 등록에 실패했습니다'], 500);
        }
    }
    
    /**
     * 프로젝트 제안 폼
     */
    public function proposeForm(string $id): void {
        $this->requireLogin();
        
        // 프로젝트 조회
        $project = $this->db->table('business_projects')
            ->where('id', $id)
            ->first();
        
        if (!$project) {
            $this->error404();
            return;
        }
        
        // 이미 제안했는지 확인
        $existingProposal = $this->db->table('match_proposals')
            ->where('project_id', $id)
            ->where('proposer_id', $_SESSION['user_id'])
            ->where('proposal_type', 'business')
            ->first();
        
        if ($existingProposal) {
            $_SESSION['flash_error'] = '이미 제안한 프로젝트입니다.';
            $this->redirect("/business/{$id}");
            return;
        }
        
        $this->view('Business.propose', [
            'project' => $project,
            'pageTitle' => '프로젝트 제안',
        ]);
    }
    
    /**
     * 프로젝트 제안 처리
     */
    public function propose(string $id): void {
        $this->requireLogin();
        
        // 프로젝트 확인
        $project = $this->db->table('business_projects')
            ->where('id', $id)
            ->first();
        
        if (!$project) {
            $this->json(['success' => false, 'message' => '프로젝트를 찾을 수 없습니다'], 404);
            return;
        }
        
        // 중복 제안 확인
        $existingProposal = $this->db->table('match_proposals')
            ->where('project_id', $id)
            ->where('proposer_id', $_SESSION['user_id'])
            ->where('proposal_type', 'business')
            ->first();
        
        if ($existingProposal) {
            $this->json(['success' => false, 'message' => '이미 제안한 프로젝트입니다'], 400);
            return;
        }
        
        // 제안 데이터 준비
        $proposalData = [
            'project_id' => $id,
            'proposer_id' => $_SESSION['user_id'],
            'proposal_type' => 'business',
            'message' => $this->input('message'),
            'proposed_budget' => $this->input('proposed_budget') ?: null,
            'proposed_duration' => $this->input('proposed_duration') ?: null,
            'portfolio_url' => $this->input('portfolio_url') ?: null,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        // 제안 저장
        $proposalId = $this->db->table('match_proposals')->insert($proposalData);
        
        if ($proposalId) {
            // 프로젝트 제안 수 증가
            $this->db->table('business_projects')
                ->where('id', $id)
                ->update([
                    'proposal_count' => $project['proposal_count'] + 1,
                ]);
            
            $this->json([
                'success' => true,
                'message' => '제안이 완료되었습니다',
                'redirect' => "/business/{$id}",
            ]);
        } else {
            $this->json(['success' => false, 'message' => '제안 처리 중 오류가 발생했습니다'], 500);
        }
    }
    
    /**
     * 내 프로젝트 목록
     */
    public function myProjects(): void {
        $this->requireLogin();
        
        $projects = $this->db->table('business_projects')
            ->where('client_id', $_SESSION['user_id'])
            ->orderBy('created_at', 'DESC')
            ->get();
        
        $this->view('Business.my_projects', [
            'projects' => $projects,
            'pageTitle' => '내 프로젝트',
        ]);
    }
    
    /**
     * 내 제안 목록
     */
    public function myProposals(): void {
        $this->requireLogin();
        
        $proposals = $this->db->table('match_proposals')
            ->select('match_proposals.*', 'business_projects.title as project_title')
            ->join('business_projects', 'match_proposals.project_id', '=', 'business_projects.id')
            ->where('match_proposals.proposer_id', $_SESSION['user_id'])
            ->where('match_proposals.proposal_type', 'business')
            ->orderBy('match_proposals.created_at', 'DESC')
            ->get();
        
        $this->view('Business.my_proposals', [
            'proposals' => $proposals,
            'pageTitle' => '내 제안 내역',
        ]);
    }
}
