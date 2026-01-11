<?php
namespace App\Controllers;

use App\Services\Core\Database;

/**
 * K-AIBA Platform - Admin Controller
 * 관리자 컨트롤러
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-03
 * @version 2.0
 */
class AdminController extends BaseController {
    private Database $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * 관리자 대시보드
     */
    public function dashboard(): void {
        $this->requireAdmin();
        
        // dashboard 권한이 없으면 권한 있는 첫 번째 페이지로 리다이렉트
        if (!$this->hasPermission('dashboard')) {
            // 접근 가능한 페이지 순서대로 확인
            if ($this->hasPermission('policy_sources')) {
                $this->redirect('/admin/policy-sources');
                return;
            }
            if ($this->hasPermission('members')) {
                $this->redirect('/admin/members');
                return;
            }
            if ($this->hasPermission('ceo_club')) {
                $this->redirect('/admin/ceo-club');
                return;
            }
            if ($this->hasPermission('projects')) {
                $this->redirect('/admin/projects');
                return;
            }
            if ($this->hasPermission('activity_logs')) {
                $this->redirect('/admin/activity-logs');
                return;
            }
            
            // 아무 권한도 없으면 403
            $this->requirePermission('dashboard');
        }
        
        // 통계 데이터
        $stats = [
            'total_users' => $this->db->table('users')->count(),
            'total_policy_projects' => $this->db->table('policy_projects')->count(),
            'total_business_projects' => $this->db->table('business_projects')->count(),
            'total_ai_usage' => $this->db->table('ai_usage_logs')->count(),
            'new_users_today' => $this->db->table('users')
                ->where('created_at', '>=', date('Y-m-d 00:00:00'))
                ->count(),
            'active_projects' => $this->db->table('business_projects')
                ->where('status', 'open')
                ->count(),
        ];
        
        // 최근 가입 회원
        $recentUsers = $this->db->table('users')
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get();
        
        // AI 사용 통계
        $aiStats = [
            'today' => $this->db->table('ai_usage_logs')
                ->where('created_at', '>=', date('Y-m-d 00:00:00'))
                ->count(),
            'week' => $this->db->table('ai_usage_logs')
                ->where('created_at', '>=', date('Y-m-d 00:00:00', strtotime('-7 days')))
                ->count(),
            'month' => $this->db->table('ai_usage_logs')
                ->where('created_at', '>=', date('Y-m-d 00:00:00', strtotime('-30 days')))
                ->count(),
        ];
        
        // 자동 정책사업 수집 시스템 통계
        $collectionStats = [
            // 정책 소스 통계
            'total_sources' => $this->db->table('policy_sources')->count(),
            'active_sources' => $this->db->table('policy_sources')->where('is_active', 1)->count(),
            
            // 수집 데이터 통계
            'total_collected' => $this->db->table('policy_raw_data')->count(),
            'pending_analysis' => $this->db->table('policy_raw_data')->where('status', 'pending')->count(),
            'analyzed' => $this->db->table('policy_raw_data')->where('status', 'analyzed')->count(),
            'duplicate' => $this->db->table('policy_raw_data')->where('status', 'duplicate')->count(),
            
            // 최근 수집 로그 (오늘)
            'today_collections' => $this->db->table('policy_collection_logs')
                ->where('collected_at', '>=', date('Y-m-d 00:00:00'))
                ->count(),
            'today_success' => $this->db->table('policy_collection_logs')
                ->where('collected_at', '>=', date('Y-m-d 00:00:00'))
                ->where('status', 'success')
                ->count(),
            'today_items_new' => $this->db->execute("
                SELECT COALESCE(SUM(items_new), 0) as total
                FROM policy_collection_logs
                WHERE collected_at >= ?
            ", [date('Y-m-d 00:00:00')])[0]['total'] ?? 0,
            
            // AI 분석 결과 통계
            'total_analyzed' => $this->db->table('policy_analysis_results')->count(),
            'relevant_policies' => $this->db->table('policy_analysis_results')->where('is_relevant', 1)->count(),
            
            // 핀매칭 통계
            'active_pinmatching' => $this->db->table('pinmatching_applications')->where('status', 'active')->count(),
            'total_pinmatching_results' => $this->db->table('pinmatching_results')->count(),
        ];
        
        // 최근 수집 로그 (최근 5건)
        $recentCollections = $this->db->execute("
            SELECT pcl.*, ps.name as source_name
            FROM policy_collection_logs pcl
            LEFT JOIN policy_sources ps ON pcl.source_id = ps.id
            ORDER BY pcl.collected_at DESC
            LIMIT 5
        ");
        
        // 최근 수집 데이터 (최근 10건)
        $recentPolicyData = $this->db->execute("
            SELECT prd.*, ps.name as source_name
            FROM policy_raw_data prd
            LEFT JOIN policy_sources ps ON prd.source_id = ps.id
            ORDER BY prd.collected_at DESC
            LIMIT 10
        ");
        
        $this->view('Admin.dashboard', [
            'pageTitle' => '관리자 대시보드',
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'aiStats' => $aiStats,
            'collectionStats' => $collectionStats,
            'recentCollections' => $recentCollections,
            'recentPolicyData' => $recentPolicyData,
        ], 'admin');
    }
    
    /**
     * 관리자 로그인 폼
     */
    public function loginForm(): void {
        if (isset($_SESSION['user_id'])) {
            $user = $this->getCurrentUser();
            if ($user && in_array($user['role'], ['admin', 'super_admin'])) {
                $this->redirect('/admin');
            }
        }
        
        $this->view('Admin.login', [
            'pageTitle' => '관리자 로그인',
        ], 'admin');
    }
    
    /**
     * 관리자 로그인 처리
     */
    public function login(): void {
        $email = $this->input('email');
        $password = $this->input('password');
        
        $user = $this->db->table('users')
            ->where('email', $email)
            ->whereIn('role', ['admin', 'super_admin'])
            ->where('status', 'active')
            ->first();
        
        if (!$user || !password_verify($password, $user['password'])) {
            // 로그인 실패 로그 (선택사항)
            $this->json(['success' => false, 'message' => '인증 실패'], 401);
            return;
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['last_activity'] = time(); // 세션 타임아웃용
        
        // 로그인 성공 로그
        $this->logActivity('admin_login', null, null, "관리자 로그인: {$user['username']}");
        
        $this->json(['success' => true, 'redirect' => '/admin']);
    }
    
    /**
     * 관리자 로그아웃
     */
    public function logout(): void {
        $this->logActivity('admin_logout', null, null, '관리자 로그아웃');
        session_destroy();
        $this->redirect('/admin/login');
    }
    
    /**
     * 회원 관리
     */
    public function members(): void {
        $this->requireAdmin();
        $this->requirePermission('members');
        
        // 검색 및 필터
        $search = $this->input('search', '');
        $role = $this->input('role', '');
        $status = $this->input('status', '');
        
        $query = $this->db->table('users');
        
        if ($search) {
            $query->where('username', 'LIKE', "%{$search}%");
        }
        
        if ($role) {
            $query->where('role', $role);
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $users = $query->orderBy('created_at', 'DESC')->get();
        
        $this->view('Admin.members', [
            'pageTitle' => '회원 관리',
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'status' => $status,
        ], 'admin');
    }
    
    /**
     * 회원 상세
     */
    public function memberDetail(string $id): void {
        $this->requireAdmin();
        
        $user = $this->db->table('users')
            ->where('id', $id)
            ->first();
        
        if (!$user) {
            $this->error404();
            return;
        }
        
        // 사용자 활동 통계
        $userStats = [
            'policy_applications' => $this->db->table('policy_applications')
                ->where('applicant_id', $id)
                ->count(),
            'business_proposals' => $this->db->table('match_proposals')
                ->where('proposer_id', $id)
                ->count(),
            'ai_usage' => $this->db->table('ai_usage_logs')
                ->where('user_id', $id)
                ->count(),
        ];
        
        $this->view('Admin.member_detail', [
            'pageTitle' => '회원 상세',
            'user' => $user,
            'userStats' => $userStats,
        ], 'admin');
    }
    
    /**
     * 회원 정보 수정 (AJAX)
     */
    public function updateMember(string $id): void {
        $this->requireAdmin();
        
        // 회원 존재 확인
        $user = $this->db->table('users')->where('id', $id)->first();
        if (!$user) {
            $this->json(['success' => false, 'message' => '회원을 찾을 수 없습니다'], 404);
            return;
        }
        
        // 수정 데이터 수집
        $data = [];
        
        if ($this->input('username')) {
            $data['username'] = $this->input('username');
        }
        
        if ($this->input('email')) {
            // 이메일 중복 확인 (자기 자신 제외)
            $existingEmail = $this->db->table('users')
                ->where('email', $this->input('email'))
                ->where('id', '!=', $id)
                ->first();
            
            if ($existingEmail) {
                $this->json(['success' => false, 'message' => '이미 사용 중인 이메일입니다'], 400);
                return;
            }
            
            $data['email'] = $this->input('email');
        }
        
        if ($this->input('phone') !== null) {
            $data['phone'] = $this->input('phone');
        }
        
        if ($this->input('role')) {
            $data['role'] = $this->input('role');
        }
        
        if ($this->input('status')) {
            $data['status'] = $this->input('status');
        }
        
        if ($this->input('user_type')) {
            $data['user_type'] = $this->input('user_type');
        }
        
        // 데이터가 없으면 에러
        if (empty($data)) {
            $this->json(['success' => false, 'message' => '수정할 데이터가 없습니다'], 400);
            return;
        }
        
        // 수정 실행
        $result = $this->db->table('users')
            ->where('id', $id)
            ->update($data);
        
        if ($result !== false) {
            // 활동 로그
            $this->logActivity('member_update', "회원 정보 수정: {$user['username']}", $id);
            
            $this->json([
                'success' => true,
                'message' => '회원 정보가 수정되었습니다',
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => '회원 정보 수정에 실패했습니다',
            ], 500);
        }
    }
    
    /**
     * 프로젝트 통합 관리
     */
    public function projects(): void {
        $this->requireAdmin();
        
        // 정책사업 통계
        $policyStats = [
            'total' => $this->db->table('policy_projects')->count(),
            'open' => $this->db->table('policy_projects')->where('status', 'open')->count(),
            'closed' => $this->db->table('policy_projects')->where('status', 'closed')->count(),
            'applications' => $this->db->table('policy_applications')->count(),
        ];
        
        // 비즈니스 프로젝트 통계
        $businessStats = [
            'total' => $this->db->table('business_projects')->count(),
            'open' => $this->db->table('business_projects')->where('status', 'open')->count(),
            'in_progress' => $this->db->table('business_projects')->where('status', 'in_progress')->count(),
            'proposals' => $this->db->table('match_proposals')->where('proposal_type', 'business')->count(),
        ];
        
        // 최근 정책사업 5개
        $recentPolicyProjects = $this->db->table('policy_projects')
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get();
        
        // 최근 비즈니스 프로젝트 5개
        $recentBusinessProjects = $this->db->table('business_projects')
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get();
        
        $this->view('Admin.projects', [
            'pageTitle' => '프로젝트 통합 관리',
            'policyStats' => $policyStats,
            'businessStats' => $businessStats,
            'recentPolicyProjects' => $recentPolicyProjects,
            'recentBusinessProjects' => $recentBusinessProjects,
        ], 'admin');
    }
    
    /**
     * 정책사업 관리
     */
    public function policyProjects(): void {
        $this->requireAdmin();
        
        $search = $this->input('search', '');
        $status = $this->input('status', '');
        
        $query = $this->db->table('policy_projects');
        
        if ($search) {
            $query->where('title', 'LIKE', "%{$search}%");
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $projects = $query->orderBy('created_at', 'DESC')->get();
        
        $this->view('Admin.policy_projects', [
            'pageTitle' => '정책사업 관리',
            'projects' => $projects,
            'search' => $search,
            'status' => $status,
        ], 'admin');
    }
    
    /**
     * 비즈니스 프로젝트 관리
     */
    public function businessProjects(): void {
        $this->requireAdmin();
        
        $search = $this->input('search', '');
        $status = $this->input('status', '');
        
        $query = $this->db->table('business_projects');
        
        if ($search) {
            $query->where('title', 'LIKE', "%{$search}%");
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $projects = $query->orderBy('created_at', 'DESC')->get();
        
        $this->view('Admin.business_projects', [
            'pageTitle' => '비즈니스 프로젝트 관리',
            'projects' => $projects,
            'search' => $search,
            'status' => $status,
        ], 'admin');
    }
    
    /**
     * AI 로그 관리
     */
    public function aiLogs(): void {
        $this->requireAdmin();
        
        $feature = $this->input('feature', '');
        $status = $this->input('status', '');
        
        $query = $this->db->table('ai_usage_logs')
            ->select('ai_usage_logs.*', 'users.username')
            ->leftJoin('users', 'ai_usage_logs.user_id', '=', 'users.id');
        
        if ($feature) {
            $query->where('ai_usage_logs.ai_feature', $feature);
        }
        
        if ($status) {
            $query->where('ai_usage_logs.status', $status);
        }
        
        $logs = $query->orderBy('ai_usage_logs.created_at', 'DESC')
            ->limit(100)
            ->get();
        
        $this->view('Admin.ai_logs', [
            'pageTitle' => 'AI 사용 로그',
            'logs' => $logs,
            'feature' => $feature,
            'status' => $status,
        ], 'admin');
    }
    
    /**
     * AI 비용 분석
     */
    public function aiCost(): void {
        $this->requireAdmin();
        
        // 총 비용
        $totalCostResult = $this->db->execute(
            "SELECT SUM(cost_usd) as total FROM ai_usage_logs WHERE status = 'success'"
        );
        $totalCost = $totalCostResult[0]['total'] ?? 0;
        
        // 오늘 비용
        $todayCostResult = $this->db->execute(
            "SELECT SUM(cost_usd) as total FROM ai_usage_logs 
             WHERE status = 'success' AND created_at >= ?",
            [date('Y-m-d 00:00:00')]
        );
        $todayCost = $todayCostResult[0]['total'] ?? 0;
        
        // 이번 달 비용
        $monthCostResult = $this->db->execute(
            "SELECT SUM(cost_usd) as total FROM ai_usage_logs 
             WHERE status = 'success' AND created_at >= ?",
            [date('Y-m-01 00:00:00')]
        );
        $monthCost = $monthCostResult[0]['total'] ?? 0;
        
        // 기능별 비용
        $costByFeature = $this->db->execute(
            "SELECT ai_feature, COUNT(*) as count, SUM(cost_usd) as total_cost 
             FROM ai_usage_logs 
             WHERE status = 'success'
             GROUP BY ai_feature
             ORDER BY total_cost DESC"
        );
        
        $this->view('Admin.ai_cost', [
            'pageTitle' => 'AI 비용 분석',
            'totalCost' => $totalCost,
            'todayCost' => $todayCost,
            'monthCost' => $monthCost,
            'costByFeature' => $costByFeature,
        ], 'admin');
    }
    
    /**
     * 결제 관리
     */
    public function payments(): void {
        $this->requireAdmin();
        
        $this->view('Admin.payments', [
            'pageTitle' => '결제 관리',
            'message' => '결제 기능은 준비중입니다.',
        ], 'admin');
    }
    
    /**
     * 정산 관리
     */
    public function settlements(): void {
        $this->requireAdmin();
        
        $this->view('Admin.settlements', [
            'pageTitle' => '정산 관리',
            'message' => '정산 기능은 준비중입니다.',
        ], 'admin');
    }
    
    /**
     * 회원 상태 변경
     */
    public function updateUserStatus(string $id): void {
        $this->requireAdmin();
        
        $status = $this->input('status');
        
        if (!in_array($status, ['active', 'inactive', 'suspended', 'withdrawn'])) {
            $this->json(['success' => false, 'message' => '잘못된 상태값입니다'], 400);
            return;
        }
        
        // 기존 상태 조회
        $user = $this->db->table('users')->where('id', $id)->first();
        $oldStatus = $user['status'] ?? '';
        
        $updated = $this->db->table('users')
            ->where('id', $id)
            ->update(['status' => $status]);
        
        if ($updated !== false) {
            // 활동 로그 기록
            $this->logActivity(
                'update_user_status',
                'user',
                $id,
                "회원 상태 변경: {$oldStatus} → {$status}"
            );
            
            $this->json(['success' => true, 'message' => '회원 상태가 변경되었습니다']);
        } else {
            $this->json(['success' => false, 'message' => '상태 변경에 실패했습니다'], 500);
        }
    }
    
    /**
     * 관리자 활동 로그 기록
     */
    private function logActivity(
        string $action,
        ?string $targetType = null,
        ?int $targetId = null,
        ?string $description = null
    ): void {
        $adminId = $_SESSION['user_id'] ?? null;
        
        if (!$adminId) {
            return;
        }
        
        $this->db->table('admin_activity_logs')->insert([
            'admin_id' => $adminId,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'description' => $description,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);
    }
    
    /**
     * 관리자 활동 로그 조회
     */
    public function activityLogs(): void {
        $this->requireAdmin();
        
        $logs = $this->db->table('admin_activity_logs')
            ->select([
                'admin_activity_logs.*',
                'users.username as admin_name'
            ])
            ->leftJoin('users', 'users.id', '=', 'admin_activity_logs.admin_id')
            ->orderBy('admin_activity_logs.created_at', 'DESC')
            ->limit(100)
            ->get();
        
        $this->view('Admin.activity_logs', [
            'pageTitle' => '관리자 활동 로그',
            'logs' => $logs,
        ], 'admin');
    }
    
    /**
     * 정책사업 상세 페이지
     */
    public function policyProjectDetail(int $id): void {
        $this->requireAdmin();
        
        // 정책사업 정보
        $project = $this->db->table('policy_projects')
            ->where('id', $id)
            ->first();
        
        if (!$project) {
            $this->error404();
            return;
        }
        
        // 신청 목록
        $applications = $this->db->table('policy_applications')
            ->select('policy_applications.*', 'users.username', 'users.email')
            ->join('users', 'policy_applications.applicant_id', '=', 'users.id')
            ->where('policy_applications.project_id', $id)
            ->orderBy('policy_applications.created_at', 'DESC')
            ->get();
        
        // 통계
        $stats = [
            'total_applications' => count($applications),
            'pending' => count(array_filter($applications, fn($a) => $a['status'] === 'pending')),
            'approved' => count(array_filter($applications, fn($a) => $a['status'] === 'approved')),
            'rejected' => count(array_filter($applications, fn($a) => $a['status'] === 'rejected')),
        ];
        
        $this->view('Admin.policy_project_detail', [
            'pageTitle' => '정책사업 상세',
            'project' => $project,
            'applications' => $applications,
            'stats' => $stats,
        ], 'admin');
    }
    
    /**
     * 비즈니스 프로젝트 상세 페이지
     */
    public function businessProjectDetail(int $id): void {
        $this->requireAdmin();
        
        // 프로젝트 정보
        $project = $this->db->table('business_projects')
            ->where('id', $id)
            ->first();
        
        if (!$project) {
            $this->error404();
            return;
        }
        
        // 제안 목록
        $proposals = $this->db->table('match_proposals')
            ->select('match_proposals.*', 'users.username', 'users.email')
            ->join('users', 'match_proposals.proposer_id', '=', 'users.id')
            ->where('match_proposals.project_id', $id)
            ->where('match_proposals.proposal_type', 'business')
            ->orderBy('match_proposals.created_at', 'DESC')
            ->get();
        
        // 통계
        $stats = [
            'total_proposals' => count($proposals),
            'pending_proposals' => count(array_filter($proposals, fn($p) => $p['status'] === 'pending')),
            'approved_proposals' => count(array_filter($proposals, fn($p) => ($p['status'] === 'approved' || $p['status'] === 'accepted'))),
            'rejected_proposals' => count(array_filter($proposals, fn($p) => $p['status'] === 'rejected')),
        ];
        
        $this->view('Admin.business_project_detail', [
            'pageTitle' => '비즈니스 프로젝트 상세',
            'project' => $project,
            'proposals' => $proposals,
            'stats' => $stats,
        ], 'admin');
    }
    
    /**
     * 정책사업 신청 상태 변경
     */
    public function updateApplicationStatus(): void {
        $this->requireAdmin();
        
        $applicationId = $this->input('application_id');
        $status = $this->input('status');
        $adminNote = $this->input('admin_note', '');
        
        if (!in_array($status, ['pending', 'approved', 'rejected'])) {
            $this->json(['success' => false, 'message' => '잘못된 상태값입니다'], 400);
            return;
        }
        
        $updated = $this->db->table('policy_applications')
            ->where('id', $applicationId)
            ->update([
                'status' => $status,
                'admin_note' => $adminNote,
                'reviewed_at' => date('Y-m-d H:i:s'),
            ]);
        
        if ($updated !== false) {
            // 활동 로그
            $this->logActivity('update_application_status', 'policy_application', $applicationId, 
                "정책사업 신청 상태 변경: {$status}");
            
            $this->json(['success' => true, 'message' => '상태가 변경되었습니다']);
        } else {
            $this->json(['success' => false, 'message' => '상태 변경에 실패했습니다'], 500);
        }
    }
    
    /**
     * 비즈니스 제안 상태 변경
     */
    public function updateProposalStatus(): void {
        $this->requireAdmin();
        
        $proposalId = $this->input('proposal_id');
        $status = $this->input('status');
        $adminNote = $this->input('admin_note', '');
        
        if (!in_array($status, ['pending', 'accepted', 'rejected'])) {
            $this->json(['success' => false, 'message' => '잘못된 상태값입니다'], 400);
            return;
        }
        
        $updated = $this->db->table('match_proposals')
            ->where('id', $proposalId)
            ->update([
                'status' => $status,
                'admin_note' => $adminNote,
                'reviewed_at' => date('Y-m-d H:i:s'),
            ]);
        
        if ($updated !== false) {
            // 활동 로그
            $this->logActivity('update_proposal_status', 'match_proposal', $proposalId, 
                "비즈니스 제안 상태 변경: {$status}");
            
            $this->json(['success' => true, 'message' => '상태가 변경되었습니다']);
        } else {
            $this->json(['success' => false, 'message' => '상태 변경에 실패했습니다'], 500);
        }
    }
    
    /**
     * AI 프롬프트 관리 페이지
     */
    public function aiPrompts(): void {
        $this->requireAdmin();
        
        $aiService = new \App\Services\AI\AIService();
        $prompts = $aiService->getPrompts();
        
        $this->view('Admin.ai_prompts', [
            'pageTitle' => 'AI 프롬프트 관리',
            'prompts' => $prompts,
        ], 'admin');
    }
    
    // ============================================
    // 자동 정책사업 수집 시스템
    // ============================================
    
    /**
     * 정책 소스 관리 목록
     */
    public function policySources(): void {
        $this->requireAdmin();
        $this->requirePermission('policy_sources');
        
        $sources = $this->db->table('policy_sources')
            ->orderBy('created_at', 'DESC')
            ->get();
        
        // 각 소스별 최근 수집 통계
        foreach ($sources as &$source) {
            $source['recent_logs'] = $this->db->table('policy_collection_logs')
                ->where('source_id', $source['id'])
                ->orderBy('collected_at', 'DESC')
                ->limit(5)
                ->get();
        }
        
        $this->view('Admin.policy_sources', [
            'pageTitle' => '정책 소스 관리',
            'sources' => $sources,
        ], 'admin');
    }
    
    /**
     * 정책 소스 생성 폼
     */
    public function policySourceCreateForm(): void {
        $this->requireAdmin();
        $this->requirePermission('policy_sources');
        
        $this->view('Admin.policy_source_form', [
            'pageTitle' => '정책 소스 추가',
            'source' => null,
        ], 'admin');
    }
    
    /**
     * 정책 소스 생성 처리
     */
    public function policySourceCreate(): void {
        $this->requireAdmin();
        $this->requirePermission('policy_sources');
        
        $data = [
            'name' => $this->input('name'),
            'type' => $this->input('type'),
            'url' => $this->input('url'),
            'keywords' => json_encode($this->input('keywords', [])),
            'config' => $this->input('config') ? json_encode($this->input('config')) : null,
            'is_active' => $this->input('is_active', 1),
            'collect_interval' => $this->input('collect_interval', 86400),
        ];
        
        $sourceId = $this->db->table('policy_sources')->insert($data);
        
        if ($sourceId) {
            $this->logActivity('create_policy_source', 'policy_source', $sourceId, 
                "정책 소스 추가: {$data['name']}");
            
            $this->json(['success' => true, 'message' => '정책 소스가 추가되었습니다', 'id' => $sourceId]);
        } else {
            $this->json(['success' => false, 'message' => '정책 소스 추가에 실패했습니다'], 500);
        }
    }
    
    /**
     * 정책 소스 상세 정보
     */
    public function policySourceDetail(int $id): void {
        $this->requireAdmin();
        $this->requirePermission('policy_sources');
        
        $source = $this->db->table('policy_sources')
            ->where('id', $id)
            ->first();
        
        if (!$source) {
            $this->redirect('/admin/policy-sources');
            return;
        }
        
        // 수집 로그
        $logs = $this->db->table('policy_collection_logs')
            ->where('source_id', $id)
            ->orderBy('collected_at', 'DESC')
            ->limit(20)
            ->get();
        
        $this->view('Admin.policy_source_detail', [
            'pageTitle' => '정책 소스 상세',
            'source' => $source,
            'logs' => $logs,
        ], 'admin');
    }
    
    /**
     * 정책 소스 수정 폼
     */
    public function policySourceEditForm(int $id): void {
        $this->requireAdmin();
        $this->requirePermission('policy_sources');
        
        $source = $this->db->table('policy_sources')
            ->where('id', $id)
            ->first();
        
        if (!$source) {
            $this->redirect('/admin/policy-sources');
            return;
        }
        
        $this->view('Admin.policy_source_edit', [
            'pageTitle' => '정책 소스 수정',
            'source' => $source,
        ], 'admin');
    }
    
    /**
     * 정책 소스 수정 처리
     */
    public function policySourceUpdate(int $id): void {
        $this->requireAdmin();
        $this->requirePermission('policy_sources');
        
        $source = $this->db->table('policy_sources')
            ->where('id', $id)
            ->first();
        
        if (!$source) {
            $this->json(['success' => false, 'message' => '정책 소스를 찾을 수 없습니다'], 404);
            return;
        }
        
        // 입력 데이터 검증
        $data = [
            'name' => $_POST['name'] ?? '',
            'type' => $_POST['type'] ?? '',
            'url' => $_POST['url'] ?? '',
            'policy_list_url' => $_POST['policy_list_url'] ?? '',
        ];
        
        // 필수 필드 검증
        if (empty($data['name']) || empty($data['policy_list_url'])) {
            $this->json(['success' => false, 'message' => '이름과 정책 리스트 URL은 필수입니다'], 400);
            return;
        }
        
        // 업데이트
        $updated = $this->db->table('policy_sources')
            ->where('id', $id)
            ->update($data);
        
        if ($updated !== false) {
            $this->logActivity('update_policy_source', 'policy_source', $id, 
                "정책 소스 수정: {$data['name']}");
            
            $this->json(['success' => true, 'message' => '정책 소스가 수정되었습니다']);
        } else {
            $this->json(['success' => false, 'message' => '정책 소스 수정에 실패했습니다'], 500);
        }
    }
    
    /**
     * 정책 소스 활성화/비활성화 토글
     */
    public function policySourceToggle(int $id): void {
        $this->requireAdmin();
        $this->requirePermission('policy_collection');
        
        $source = $this->db->table('policy_sources')
            ->where('id', $id)
            ->first();
        
        if (!$source) {
            $this->json(['success' => false, 'message' => '정책 소스를 찾을 수 없습니다'], 404);
            return;
        }
        
        $newStatus = $source['is_active'] ? 0 : 1;
        
        $updated = $this->db->table('policy_sources')
            ->where('id', $id)
            ->update(['is_active' => $newStatus]);
        
        if ($updated !== false) {
            $statusText = $newStatus ? '활성화' : '비활성화';
            $this->logActivity('toggle_policy_source', 'policy_source', $id, 
                "정책 소스 {$statusText}: {$source['name']}");
            
            $this->json(['success' => true, 'message' => '상태가 변경되었습니다', 'is_active' => $newStatus]);
        } else {
            $this->json(['success' => false, 'message' => '상태 변경에 실패했습니다'], 500);
        }
    }
    
    /**
     * 정책 소스 수동 수집 실행
     */
    public function policySourceCollect(int $id): void {
        $this->requireAdmin();
        $this->requirePermission('policy_collection');
        
        $source = $this->db->table('policy_sources')
            ->where('id', $id)
            ->first();
        
        if (!$source) {
            $this->json(['success' => false, 'message' => '정책 소스를 찾을 수 없습니다'], 404);
            return;
        }
        
        // 수집 작업 비동기 실행 (백그라운드)
        $command = sprintf(
            'cd %s && php bin/auto-collection-cron.php --source-id=%d > /dev/null 2>&1 &',
            dirname(__DIR__, 2),
            $id
        );
        
        exec($command);
        
        $this->logActivity('manual_collect', 'policy_source', $id, 
            "수동 수집 실행: {$source['name']}");
        
        $this->json(['success' => true, 'message' => '수집 작업이 시작되었습니다']);
    }
    
    /**
     * 정책 소스 삭제
     */
    public function policySourceDelete(int $id): void {
        $this->requireAdmin();
        $this->requirePermission('policy_sources');
        
        $source = $this->db->table('policy_sources')
            ->where('id', $id)
            ->first();
        
        if (!$source) {
            $this->json(['success' => false, 'message' => '정책 소스를 찾을 수 없습니다'], 404);
            return;
        }
        
        try {
            // 관련 데이터 삭제 (cascade)
            // 1. 수집 로그 삭제
            $this->db->table('policy_collection_logs')
                ->where('source_id', $id)
                ->delete();
            
            // 2. 수집 데이터 삭제
            $this->db->table('policy_raw_data')
                ->where('source_id', $id)
                ->delete();
            
            // 3. 소스 삭제
            $this->db->table('policy_sources')
                ->where('id', $id)
                ->delete();
            
            $this->logActivity('delete', 'policy_source', $id, 
                "정책 소스 삭제: {$source['name']}");
            
            $this->json(['success' => true, 'message' => '정책 소스가 삭제되었습니다']);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => '삭제 중 오류가 발생했습니다: ' . $e->getMessage()], 500);
        }
    }
    
    /**
     * 모든 소스의 리스트 URL 자동 발견
     * POST /admin/policy-sources/find-all-list-urls
     */
    public function findAllListUrls(): void {
        $this->requireAdmin();
        
        set_time_limit(600); // 10분
        
        try {
            // 리스트 URL이 없는 활성 소스 조회
            $sources = $this->db->table('policy_sources')
                ->whereRaw("(policy_list_url IS NULL OR policy_list_url = '')")
                ->where('is_active', 1)
                ->get();
            
            if (empty($sources)) {
                $this->json([
                    'success' => true,
                    'message' => '모든 활성 소스에 리스트 URL이 설정되어 있습니다',
                    'found' => 0,
                    'failed' => 0
                ]);
                return;
            }
            
            $config = new \App\Services\ConfigLoader();
            $crawler = new \App\Services\ContentCrawler($config);
            $finder = new \App\Services\PolicyListFinder($config, $crawler);
            
            $results = [
                'total' => count($sources),
                'found' => 0,
                'failed' => 0,
                'details' => []
            ];
            
            foreach ($sources as $source) {
                try {
                    $result = $finder->findPolicyListPage($source);
                    
                    if ($result && $result['url']) {
                        // DB 업데이트
                        $this->db->table('policy_sources')
                            ->where('id', $source['id'])
                            ->update([
                                'policy_list_url' => $result['url'],
                                'list_url_found_at' => date('Y-m-d H:i:s'),
                                'list_url_confidence' => $result['confidence'] ?? 70
                            ]);
                        
                        $results['found']++;
                        $results['details'][] = [
                            'name' => $source['name'],
                            'url' => $result['url'],
                            'confidence' => $result['confidence'] ?? 70,
                            'status' => 'found'
                        ];
                        
                        $this->logActivity('find_list_url', 'policy_source', $source['id'],
                            "리스트 URL 발견: {$result['url']} (신뢰도: {$result['confidence']}%)");
                    } else {
                        $results['failed']++;
                        $results['details'][] = [
                            'name' => $source['name'],
                            'status' => 'failed'
                        ];
                    }
                    
                    // API 제한 방지
                    sleep(2);
                    
                } catch (\Exception $e) {
                    $results['failed']++;
                    $results['details'][] = [
                        'name' => $source['name'],
                        'status' => 'error',
                        'error' => $e->getMessage()
                    ];
                }
            }
            
            $this->json([
                'success' => true,
                'message' => "리스트 URL 발견 완료: 성공 {$results['found']}개, 실패 {$results['failed']}개",
                'data' => $results
            ]);
            
        } catch (\Exception $e) {
            $this->json([
                'success' => false,
                'message' => '리스트 URL 발견 중 오류: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * 샘플 수집 (각 소스별 3개)
     * POST /admin/policy-sources/collect-samples
     */
    public function collectSamples(): void {
        $this->requireAdmin();
        
        set_time_limit(900); // 15분
        
        try {
            // 활성 소스 중 리스트 URL이 있는 것만
            $sources = $this->db->table('policy_sources')
                ->whereRaw("policy_list_url IS NOT NULL AND policy_list_url != ''")
                ->where('is_active', 1)
                ->orderBy('id')
                ->get();
            
            if (empty($sources)) {
                $this->json([
                    'success' => false,
                    'message' => '수집 가능한 소스가 없습니다'
                ]);
                return;
            }
            
            $collector = new \App\Services\PolicyCollector();
            
            $results = [
                'total_sources' => count($sources),
                'total_collected' => 0,
                'total_duplicates' => 0,
                'details' => []
            ];
            
            foreach ($sources as $source) {
                try {
                    // 샘플 3개만 수집하도록 제한
                    $source['sample_mode'] = true;
                    $source['sample_limit'] = 3;
                    
                    $result = $collector->collectFromSource($source);
                    
                    $results['total_collected'] += $result['items_new'];
                    $results['total_duplicates'] += $result['items_duplicate'];
                    $results['details'][] = [
                        'source_name' => $source['name'],
                        'found' => $result['items_found'],
                        'new' => $result['items_new'],
                        'duplicate' => $result['items_duplicate'],
                        'status' => $result['status']
                    ];
                    
                    // API 제한 방지
                    sleep(1);
                    
                } catch (\Exception $e) {
                    $results['details'][] = [
                        'source_name' => $source['name'],
                        'status' => 'error',
                        'error' => $e->getMessage()
                    ];
                }
            }
            
            $this->json([
                'success' => true,
                'message' => "샘플 수집 완료: 총 {$results['total_collected']}개 수집, {$results['total_duplicates']}개 중복",
                'data' => $results
            ]);
            
        } catch (\Exception $e) {
            $this->json([
                'success' => false,
                'message' => '샘플 수집 중 오류: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * 수집 데이터 목록
     */
    public function policyCollection(): void {
        $this->requireAdmin();
        
        $page = (int)$this->input('page', 1);
        $perPage = 50;
        
        // 필터
        $filters = [
            'status' => $this->input('status', ''),
            'source_id' => $this->input('source_id', ''),
            'search' => $this->input('search', ''),
        ];
        
        // 통계
        $stats = [
            'total' => $this->db->table('policy_raw_data')->count(),
            'pending' => $this->db->table('policy_raw_data')->where('status', 'pending')->count(),
            'analyzed' => $this->db->table('policy_raw_data')->where('status', 'analyzed')->count(),
            'duplicate' => $this->db->table('policy_raw_data')->where('status', 'duplicate')->count(),
        ];
        
        // 소스 목록
        $sources = $this->db->table('policy_sources')->orderBy('name', 'ASC')->get();
        
        // 데이터 조회 - count를 위한 쿼리
        $countQuery = $this->db->table('policy_raw_data')
            ->leftJoin('policy_sources', 'policy_raw_data.source_id', '=', 'policy_sources.id');
        
        if (!empty($filters['status'])) {
            $countQuery->where('policy_raw_data.status', $filters['status']);
        }
        
        if (!empty($filters['source_id'])) {
            $countQuery->where('policy_raw_data.source_id', $filters['source_id']);
        }
        
        if (!empty($filters['search'])) {
            $countQuery->where('policy_raw_data.title', 'LIKE', '%' . $filters['search'] . '%');
        }
        
        $total = $countQuery->count();
        
        // 데이터 조회 - 실제 데이터 조회
        $dataQuery = $this->db->table('policy_raw_data')
            ->select('policy_raw_data.*', 'policy_sources.name as source_name')
            ->leftJoin('policy_sources', 'policy_raw_data.source_id', '=', 'policy_sources.id');
        
        if (!empty($filters['status'])) {
            $dataQuery->where('policy_raw_data.status', $filters['status']);
        }
        
        if (!empty($filters['source_id'])) {
            $dataQuery->where('policy_raw_data.source_id', $filters['source_id']);
        }
        
        if (!empty($filters['search'])) {
            $dataQuery->where('policy_raw_data.title', 'LIKE', '%' . $filters['search'] . '%');
        }
        
        $data = $dataQuery
            ->orderBy('policy_raw_data.collected_at', 'DESC')
            ->limit($perPage)
            ->offset(($page - 1) * $perPage)
            ->get();
        
        $this->view('Admin.policy_collection', [
            'pageTitle' => '수집 데이터 관리',
            'data' => $data,
            'stats' => $stats,
            'sources' => $sources,
            'filters' => $filters,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => ceil($total / $perPage),
                'total_items' => $total,
            ],
        ], 'admin');
    }
    
    /**
     * 수집 데이터 상세
     */
    public function policyCollectionDetail(int $id): void {
        $this->requireAdmin();
        
        $data = $this->db->table('policy_raw_data')
            ->select('policy_raw_data.*', 'policy_sources.name as source_name', 'policy_sources.type as source_type')
            ->leftJoin('policy_sources', 'policy_raw_data.source_id', '=', 'policy_sources.id')
            ->where('policy_raw_data.id', $id)
            ->first();
        
        if (!$data) {
            $this->redirect('/admin/policy-collection');
            return;
        }
        
        // AI 분석 결과
        $analysis = $this->db->table('policy_analysis_results')
            ->where('raw_data_id', $id)
            ->first();
        
        $this->view('Admin.policy_collection_detail', [
            'pageTitle' => '수집 데이터 상세',
            'data' => $data,
            'analysis' => $analysis,
        ], 'admin');
    }
    
    /**
     * 수집 데이터 AI 분석 실행
     */
    public function policyCollectionAnalyze(int $id): void {
        $this->requireAdmin();
        
        $data = $this->db->table('policy_raw_data')
            ->where('id', $id)
            ->first();
        
        if (!$data) {
            $this->json(['success' => false, 'message' => '데이터를 찾을 수 없습니다'], 404);
            return;
        }
        
        if ($data['status'] !== 'pending') {
            $this->json(['success' => false, 'message' => '대기 상태의 데이터만 분석할 수 있습니다'], 400);
            return;
        }
        
        // 상태를 analyzing으로 변경
        $this->db->table('policy_raw_data')
            ->where('id', $id)
            ->update(['status' => 'analyzing']);
        
        // AI 분석 백그라운드 실행
        $command = sprintf(
            'cd %s && php bin/run-ai-analysis.php --id=%d > /dev/null 2>&1 &',
            dirname(__DIR__, 2),
            $id
        );
        
        exec($command);
        
        $this->logActivity('ai_analyze', 'policy_raw_data', $id, 
            "AI 분석 실행: {$data['title']}");
        
        $this->json(['success' => true, 'message' => 'AI 분석이 시작되었습니다']);
    }
    
    /**
     * 수집 데이터 상태 변경
     */
    public function policyCollectionStatus(int $id): void {
        $this->requireAdmin();
        
        $status = $this->input('status', '');
        $allowedStatuses = ['approved', 'rejected', 'duplicate'];
        
        if (!in_array($status, $allowedStatuses)) {
            $this->json(['success' => false, 'message' => '잘못된 상태입니다'], 400);
            return;
        }
        
        $data = $this->db->table('policy_raw_data')
            ->where('id', $id)
            ->first();
        
        if (!$data) {
            $this->json(['success' => false, 'message' => '데이터를 찾을 수 없습니다'], 404);
            return;
        }
        
        // 승인 상태로 변경 시 policy_projects로 복사
        if ($status === 'approved') {
            // AI 분석 결과 조회
            $analysis = $this->db->table('policy_analysis_results')
                ->where('raw_data_id', $id)
                ->first();
            
            // policy_projects에 이미 존재하는지 확인
            $existingProject = $this->db->table('policy_projects')
                ->where('raw_data_id', $id)
                ->first();
            
            if (!$existingProject) {
                // 메타데이터 파싱
                $metadata = json_decode($data['metadata'] ?? '{}', true);
                
                // 종료일 계산 (메타데이터에서 가져오거나 기본값)
                $endDate = $metadata['end_date'] ?? date('Y-m-d', strtotime('+6 months'));
                $applicationEnd = $metadata['application_end'] ?? date('Y-m-d', strtotime('+1 month'));
                
                // policy_projects에 삽입
                $projectId = $this->db->table('policy_projects')->insert([
                    'category_id' => 1, // 기본 카테고리
                    'title' => $data['title'],
                    'description' => $data['content'] ?? $data['title'],
                    'objectives' => $analysis['summary'] ?? '자동 수집된 정책사업입니다.',
                    'start_date' => date('Y-m-d'),
                    'end_date' => $endDate,
                    'application_start' => date('Y-m-d'),
                    'application_end' => $applicationEnd,
                    'status' => 'open', // 신청 가능 상태
                    'source_type' => 'auto', // 자동 수집
                    'raw_data_id' => $id,
                    'analysis_id' => $analysis['id'] ?? null,
                    'contact_email' => $metadata['contact_email'] ?? 'admin@kaiba.kiam.kr',
                    'created_by' => $_SESSION['user_id'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                
                if (!$projectId) {
                    $this->json(['success' => false, 'message' => 'policy_projects 복사에 실패했습니다'], 500);
                    return;
                }
            }
        }
        
        $updated = $this->db->table('policy_raw_data')
            ->where('id', $id)
            ->update(['status' => $status]);
        
        if ($updated !== false) {
            $statusText = [
                'approved' => '승인',
                'rejected' => '거절',
                'duplicate' => '중복 처리'
            ][$status];
            
            $this->logActivity('change_status', 'policy_raw_data', $id, 
                "{$statusText}: {$data['title']}");
            
            $this->json(['success' => true, 'message' => '상태가 변경되었습니다']);
        } else {
            $this->json(['success' => false, 'message' => '상태 변경에 실패했습니다'], 500);
        }
    }
    
    /**
     * 수집 데이터 삭제
     */
    public function policyCollectionDelete(int $id): void {
        $this->requireAdmin();
        
        $data = $this->db->table('policy_raw_data')
            ->where('id', $id)
            ->first();
        
        if (!$data) {
            $this->json(['success' => false, 'message' => '데이터를 찾을 수 없습니다'], 404);
            return;
        }
        
        // AI 분석 결과도 함께 삭제
        $this->db->table('policy_analysis_results')
            ->where('raw_data_id', $id)
            ->delete();
        
        // 원본 데이터 삭제
        $deleted = $this->db->table('policy_raw_data')
            ->where('id', $id)
            ->delete();
        
        if ($deleted) {
            $this->logActivity('delete_data', 'policy_raw_data', $id, 
                "수집 데이터 삭제: {$data['title']}");
            
            $this->json(['success' => true, 'message' => '삭제되었습니다']);
        } else {
            $this->json(['success' => false, 'message' => '삭제에 실패했습니다'], 500);
        }
    }
    
    /**
     * AI 분석 결과 목록
     */
    public function policyAnalysis(): void {
        $this->requireAdmin();
        
        $page = (int)$this->input('page', 1);
        $perPage = 50;
        
        // 필터
        $filters = [
            'is_relevant' => $this->input('is_relevant', ''),
            'score_range' => $this->input('score_range', ''),
            'search' => $this->input('search', ''),
        ];
        
        // 통계
        $avgResult = $this->db->execute("SELECT AVG(relevance_score) as avg FROM policy_analysis_results", []);
        $costResult = $this->db->execute("SELECT SUM(cost_usd) as total FROM policy_analysis_results", []);
        
        $stats = [
            'total' => $this->db->table('policy_analysis_results')->count(),
            'relevant' => $this->db->table('policy_analysis_results')->where('is_relevant', 1)->count(),
            'avg_score' => $avgResult[0]->avg ?? 0,
            'total_cost' => $costResult[0]->total ?? 0,
        ];
        
        // 데이터 조회 - count용 쿼리
        $countQuery = $this->db->table('policy_analysis_results')
            ->leftJoin('policy_raw_data', 'policy_analysis_results.raw_data_id', '=', 'policy_raw_data.id')
            ->leftJoin('policy_sources', 'policy_raw_data.source_id', '=', 'policy_sources.id');
        
        if (!empty($filters['is_relevant'])) {
            $countQuery->where('policy_analysis_results.is_relevant', (int)$filters['is_relevant']);
        }
        
        if (!empty($filters['score_range'])) {
            $ranges = explode('-', $filters['score_range']);
            if (count($ranges) === 2) {
                $countQuery->where('policy_analysis_results.relevance_score', '>=', (int)$ranges[0])
                      ->where('policy_analysis_results.relevance_score', '<=', (int)$ranges[1]);
            }
        }
        
        if (!empty($filters['search'])) {
            $countQuery->where('policy_raw_data.title', 'LIKE', '%' . $filters['search'] . '%');
        }
        
        $total = $countQuery->count();
        
        // 데이터 조회 - 실제 데이터 조회
        $dataQuery = $this->db->table('policy_analysis_results')
            ->select('policy_analysis_results.*', 'policy_raw_data.title', 'policy_sources.name as source_name')
            ->leftJoin('policy_raw_data', 'policy_analysis_results.raw_data_id', '=', 'policy_raw_data.id')
            ->leftJoin('policy_sources', 'policy_raw_data.source_id', '=', 'policy_sources.id');
        
        if (!empty($filters['is_relevant'])) {
            $dataQuery->where('policy_analysis_results.is_relevant', (int)$filters['is_relevant']);
        }
        
        if (!empty($filters['score_range'])) {
            $ranges = explode('-', $filters['score_range']);
            if (count($ranges) === 2) {
                $dataQuery->where('policy_analysis_results.relevance_score', '>=', (int)$ranges[0])
                      ->where('policy_analysis_results.relevance_score', '<=', (int)$ranges[1]);
            }
        }
        
        if (!empty($filters['search'])) {
            $dataQuery->where('policy_raw_data.title', 'LIKE', '%' . $filters['search'] . '%');
        }
        
        $results = $dataQuery
            ->orderBy('policy_analysis_results.analyzed_at', 'DESC')
            ->limit($perPage)
            ->offset(($page - 1) * $perPage)
            ->get();
        
        $this->view('Admin.policy_analysis', [
            'pageTitle' => 'AI 분석 결과',
            'results' => $results,
            'stats' => $stats,
            'filters' => $filters,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => ceil($total / $perPage),
                'total_items' => $total,
            ],
        ], 'admin');
    }
    
    /**
     * AI 분석 결과 상세
     */
    public function policyAnalysisDetail(int $id): void {
        $this->requireAdmin();
        
        $analysis = $this->db->table('policy_analysis_results')
            ->select('policy_analysis_results.*', 'policy_raw_data.*', 'policy_sources.name as source_name')
            ->leftJoin('policy_raw_data', 'policy_analysis_results.raw_data_id', '=', 'policy_raw_data.id')
            ->leftJoin('policy_sources', 'policy_raw_data.source_id', '=', 'policy_sources.id')
            ->where('policy_analysis_results.id', $id)
            ->first();
        
        if (!$analysis) {
            $this->redirect('/admin/policy-analysis');
            return;
        }
        
        $this->view('Admin.policy_analysis_detail', [
            'pageTitle' => 'AI 분석 결과 상세',
            'analysis' => $analysis,
        ], 'admin');
    }
    
    /**
     * 핀매칭 관리
     */
    public function pinmatching(): void {
        $this->requireAdmin();
        
        $page = (int)$this->input('page', 1);
        $perPage = 50;
        
        // 필터
        $filters = [
            'status' => $this->input('status', ''),
            'is_active' => $this->input('is_active', ''),
            'search' => $this->input('search', ''),
        ];
        
        // 통계
        $avgScoreResult = $this->db->execute("SELECT AVG(match_score) as avg FROM pinmatching_results", []);
        
        $stats = [
            'total' => $this->db->table('pinmatching_applications')->count(),
            'active' => $this->db->table('pinmatching_applications')->where('status', 'active')->count(),
            'results' => $this->db->table('pinmatching_results')->count(),
            'avg_score' => $avgScoreResult[0]->avg ?? 0,
        ];
        
        // 데이터 조회
        $query = $this->db->table('pinmatching_applications');
        
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        
        if (!empty($filters['status'])) {
            // status 필터는 이미 위에서 처리됨
        }
        
        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('company_name', 'LIKE', '%' . $filters['search'] . '%')
                  ->orWhere('email', 'LIKE', '%' . $filters['search'] . '%');
            });
        }
        
        $total = $query->count();
        $applications = $query
            ->orderBy('created_at', 'DESC')
            ->limit($perPage)
            ->offset(($page - 1) * $perPage)
            ->get();
        
        // 각 신청에 대한 매칭 결과 수
        $applicationsWithCount = [];
        foreach ($applications as $app) {
            $app['result_count'] = $this->db->table('pinmatching_results')
                ->where('application_id', $app['id'])
                ->count();
            $applicationsWithCount[] = $app;
        }
        $applications = $applicationsWithCount;
        
        $this->view('Admin.pinmatching', [
            'pageTitle' => '핀매칭 관리',
            'applications' => $applications,
            'stats' => $stats,
            'filters' => $filters,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => ceil($total / $perPage),
                'total_items' => $total,
            ],
        ], 'admin');
    }
    
    /**
     * 핀매칭 상세
     */
    public function pinmatchingDetail(int $id): void {
        $this->requireAdmin();
        
        $application = $this->db->table('pinmatching_applications')
            ->select('pinmatching_applications.*', 'users.username', 'users.email', 'users.phone')
            ->leftJoin('users', 'pinmatching_applications.user_id', '=', 'users.id')
            ->where('pinmatching_applications.id', $id)
            ->first();
        
        if (!$application) {
            $this->redirect('/admin/pinmatching');
            return;
        }
        
        // 매칭 결과
        $results = $this->db->table('pinmatching_results')
            ->select('pinmatching_results.*', 'policy_projects.title as policy_title')
            ->leftJoin('policy_projects', 'pinmatching_results.policy_project_id', '=', 'policy_projects.id')
            ->where('pinmatching_results.application_id', $id)
            ->orderBy('pinmatching_results.match_score', 'DESC')
            ->get();
        
        $this->view('Admin.pinmatching_detail', [
            'pageTitle' => '핀매칭 상세',
            'application' => $application,
            'results' => $results,
        ], 'admin');
    }
    
    /**
     * 수집 로그 목록
     */
    public function collectionLogs(): void {
        $this->requireAdmin();
        
        $page = (int)$this->input('page', 1);
        $perPage = 50;
        
        // 필터
        $filters = [
            'status' => $this->input('status', ''),
            'source_id' => $this->input('source_id', ''),
            'period' => $this->input('period', ''),
        ];
        
        // 통계
        $stats = [
            'total' => $this->db->table('policy_collection_logs')->count(),
            'success' => $this->db->table('policy_collection_logs')->where('status', 'success')->count(),
            'failed' => $this->db->table('policy_collection_logs')->where('status', 'failed')->count(),
            'today' => $this->db->table('policy_collection_logs')
                ->where('collected_at', '>=', date('Y-m-d 00:00:00'))
                ->count(),
        ];
        
        // 소스 목록
        $sources = $this->db->table('policy_sources')->orderBy('name', 'ASC')->get();
        
        // 데이터 조회 - count용 쿼리
        $countQuery = $this->db->table('policy_collection_logs')
            ->leftJoin('policy_sources', 'policy_collection_logs.source_id', '=', 'policy_sources.id');
        
        if (!empty($filters['status'])) {
            $countQuery->where('policy_collection_logs.status', $filters['status']);
        }
        
        if (!empty($filters['source_id'])) {
            $countQuery->where('policy_collection_logs.source_id', $filters['source_id']);
        }
        
        if (!empty($filters['period'])) {
            switch ($filters['period']) {
                case 'today':
                    $countQuery->where('policy_collection_logs.collected_at', '>=', date('Y-m-d 00:00:00'));
                    break;
                case 'week':
                    $countQuery->where('policy_collection_logs.collected_at', '>=', date('Y-m-d 00:00:00', strtotime('-7 days')));
                    break;
                case 'month':
                    $countQuery->where('policy_collection_logs.collected_at', '>=', date('Y-m-d 00:00:00', strtotime('-30 days')));
                    break;
            }
        }
        
        $total = $countQuery->count();
        
        // 데이터 조회 - 실제 데이터 조회
        $dataQuery = $this->db->table('policy_collection_logs')
            ->select('policy_collection_logs.*', 'policy_sources.name as source_name')
            ->leftJoin('policy_sources', 'policy_collection_logs.source_id', '=', 'policy_sources.id');
        
        if (!empty($filters['status'])) {
            $dataQuery->where('policy_collection_logs.status', $filters['status']);
        }
        
        if (!empty($filters['source_id'])) {
            $dataQuery->where('policy_collection_logs.source_id', $filters['source_id']);
        }
        
        if (!empty($filters['period'])) {
            switch ($filters['period']) {
                case 'today':
                    $dataQuery->where('policy_collection_logs.collected_at', '>=', date('Y-m-d 00:00:00'));
                    break;
                case 'week':
                    $dataQuery->where('policy_collection_logs.collected_at', '>=', date('Y-m-d 00:00:00', strtotime('-7 days')));
                    break;
                case 'month':
                    $dataQuery->where('policy_collection_logs.collected_at', '>=', date('Y-m-d 00:00:00', strtotime('-30 days')));
                    break;
            }
        }
        
        $logs = $dataQuery
            ->orderBy('policy_collection_logs.collected_at', 'DESC')
            ->limit($perPage)
            ->offset(($page - 1) * $perPage)
            ->get();
        
        $this->view('Admin.collection_logs', [
            'pageTitle' => '수집 로그',
            'logs' => $logs,
            'stats' => $stats,
            'sources' => $sources,
            'filters' => $filters,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => ceil($total / $perPage),
                'total_items' => $total,
            ],
        ], 'admin');
    }
    
    /**
     * 시스템 설정
     */
    public function systemSettings(): void {
        $this->requireAdmin();
        
        // 모든 설정 조회
        $settings = $this->db->table('system_settings')
            ->orderBy('id', 'ASC')
            ->get();
        
        // 설정을 키-값 배열로 변환
        $settingsArray = [];
        foreach ($settings as $setting) {
            $settingsArray[$setting['setting_key']] = $setting;
        }
        
        $this->view('Admin.system_settings', [
            'pageTitle' => '시스템 설정',
            'settings' => $settingsArray,
        ], 'admin');
    }
    
    /**
     * 시스템 설정 저장
     */
    public function saveSystemSettings(): void {
        $this->requireAdmin();
        
        $updates = $this->input('settings', []);
        
        if (empty($updates)) {
            $this->json(['success' => false, 'message' => '설정 데이터가 없습니다'], 400);
            return;
        }
        
        $successCount = 0;
        $failCount = 0;
        
        foreach ($updates as $key => $value) {
            try {
                $updated = $this->db->table('system_settings')
                    ->where('setting_key', $key)
                    ->update(['setting_value' => $value]);
                
                if ($updated !== false) {
                    $successCount++;
                } else {
                    $failCount++;
                }
            } catch (Exception $e) {
                $failCount++;
            }
        }
        
        $this->logActivity('update_settings', 'system_settings', 0, 
            "시스템 설정 업데이트: {$successCount}건 성공, {$failCount}건 실패");
        
        $this->json([
            'success' => true,
            'message' => "설정이 저장되었습니다 ({$successCount}건 성공)",
        ]);
    }
    
    /**
     * API 키 테스트
     */
    public function testApiKey(): void {
        $this->requireAdmin();
        
        $apiKey = $this->input('api_key', '');
        $provider = $this->input('provider', 'openai');
        
        if (empty($apiKey)) {
            $this->json(['success' => false, 'message' => 'API 키를 입력하세요'], 400);
            return;
        }
        
        try {
            $result = $this->validateApiKey($apiKey, $provider);
            
            if ($result['valid']) {
                $this->json([
                    'success' => true,
                    'message' => $result['message'] ?? '유효한 API 키입니다',
                ]);
            } else {
                $this->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'API 키가 유효하지 않습니다',
                ]);
            }
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => '테스트 실패: ' . $e->getMessage(),
            ]);
        }
    }
    
    /**
     * API 키 유효성 검증
     */
    private function validateApiKey(string $apiKey, string $provider): array {
        switch ($provider) {
            case 'openai':
                return $this->validateOpenAIKey($apiKey);
            case 'claude':
                return $this->validateClaudeKey($apiKey);
            case 'gemini':
                return $this->validateGeminiKey($apiKey);
            case 'deepseek':
                return $this->validateDeepSeekKey($apiKey);
            default:
                return ['valid' => false, 'message' => '지원하지 않는 제공자입니다'];
        }
    }
    
    /**
     * OpenAI API 키 검증
     */
    private function validateOpenAIKey(string $apiKey): array {
        $ch = curl_init('https://api.openai.com/v1/models');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
            ],
            CURLOPT_TIMEOUT => 10,
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            return ['valid' => true, 'message' => 'OpenAI API 키가 유효합니다'];
        } elseif ($httpCode === 401) {
            return ['valid' => false, 'message' => '인증 실패: 잘못된 API 키입니다'];
        } else {
            return ['valid' => false, 'message' => 'API 연결 실패 (HTTP ' . $httpCode . ')'];
        }
    }
    
    /**
     * Claude API 키 검증
     */
    private function validateClaudeKey(string $apiKey): array {
        // Claude API는 단순 키 검증 엔드포인트가 없으므로 형식만 확인
        if (preg_match('/^sk-ant-[a-zA-Z0-9-_]+$/', $apiKey)) {
            return ['valid' => true, 'message' => 'Claude API 키 형식이 유효합니다'];
        }
        return ['valid' => false, 'message' => '잘못된 API 키 형식입니다'];
    }
    
    /**
     * Gemini API 키 검증
     */
    private function validateGeminiKey(string $apiKey): array {
        $ch = curl_init('https://generativelanguage.googleapis.com/v1/models?key=' . $apiKey);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            return ['valid' => true, 'message' => 'Gemini API 키가 유효합니다'];
        } elseif ($httpCode === 400 || $httpCode === 403) {
            return ['valid' => false, 'message' => '인증 실패: 잘못된 API 키입니다'];
        } else {
            return ['valid' => false, 'message' => 'API 연결 실패 (HTTP ' . $httpCode . ')'];
        }
    }
    
    /**
     * DeepSeek API 키 검증
     */
    private function validateDeepSeekKey(string $apiKey): array {
        $ch = curl_init('https://api.deepseek.com/v1/models');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
            ],
            CURLOPT_TIMEOUT => 10,
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            return ['valid' => true, 'message' => 'DeepSeek API 키가 유효합니다'];
        } elseif ($httpCode === 401) {
            return ['valid' => false, 'message' => '인증 실패: 잘못된 API 키입니다'];
        } else {
            return ['valid' => false, 'message' => 'API 연결 실패 (HTTP ' . $httpCode . ')'];
        }
    }
    
    /**
     * 수동 정책 수집 실행 (AI 기반)
     */
    public function runManualCollection(): void {
        $this->requireAdmin();
        
        try {
            // MasterCollector 사용 (AI 기반 수집)
            require_once __DIR__ . '/../Services/MasterCollector.php';
            require_once __DIR__ . '/../Services/ConfigLoader.php';
            require_once __DIR__ . '/../Services/AISearchEngine.php';
            require_once __DIR__ . '/../Services/ContentCrawler.php';
            require_once __DIR__ . '/../Services/PolicyAnalyzer.php';
            require_once __DIR__ . '/../Services/AutoApprovalEngine.php';
            
            // 백그라운드로 수집 실행
            $command = sprintf(
                'cd %s && php %s > %s/storage/logs/collection.log 2>&1 &',
                escapeshellarg(dirname(__DIR__, 2)),
                escapeshellarg(dirname(__DIR__, 2) . '/bin/run-ai-collection.php'),
                escapeshellarg(dirname(__DIR__, 2))
            );
            
            exec($command);
            
            // 로그 기록
            $this->logActivity('ai_collection_started', 'AI 기반 정책 수집 시작');
            
            $this->json([
                'success' => true,
                'message' => 'AI 기반 정책 수집이 시작되었습니다. 수집 로그 페이지에서 진행 상황을 확인하세요.',
            ]);
            
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => '수집 시작 실패: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * 정책 수집 데이터 AI 요약 생성
     */
    public function policyCollectionSummarize(int $id): void {
        $this->requireAdmin();
        
        try {
            // 데이터 조회
            $data = $this->db->table('policy_raw_data')
                ->where('id', '=', $id)
                ->first();
                
            if (!$data) {
                $this->json(['success' => false, 'message' => '데이터를 찾을 수 없습니다'], 404);
                return;
            }
            
            $content = $data['content'] ?? '';
            $title = $data['title'] ?? '';
            
            // AI 요약 생성 (간단한 구현 - 실제로는 AI API 사용)
            $summary = $this->generateSimpleSummary($content, $title);
            
            $this->json([
                'success' => true,
                'summary' => $summary,
            ]);
            
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => '요약 생성 실패: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * 간단한 요약 생성 (더미 구현)
     * TODO: 실제 AI API로 교체
     */
    private function generateSimpleSummary(string $content, string $title): string {
        // 제목과 내용을 기반으로 간단한 요약 생성
        $cleanContent = strip_tags($content);
        
        // 키워드 추출
        $keywords = [];
        $importantWords = ['AI', '인공지능', '스타트업', '지원', '사업', '기술', '혁신', '개발', '보조금', '융자'];
        
        foreach ($importantWords as $word) {
            if (mb_stripos($cleanContent, $word) !== false) {
                $keywords[] = $word;
            }
        }
        
        // 첫 100자 추출
        $excerpt = mb_substr($cleanContent, 0, 100);
        
        // 키워드가 있으면 포함
        if (!empty($keywords)) {
            $keywordStr = implode(', ', array_slice($keywords, 0, 3));
            return "이 정책은 {$keywordStr} 관련 지원사업입니다. " . $excerpt . "...";
        }
        
        return $excerpt . "...";
    }
    
    /**
     * CEO 클럽 대시보드
     */
    public function ceoClubDashboard()
    {
        if (!$this->isAdmin()) {
            $this->redirect('/admin/login');
            return;
        }
        
        // 통계 데이터
        $stats = [
            'total_members' => $this->getCeoMemberCount(),
            'pending_applications' => $this->getPendingApplicationCount(),
            'active_members' => $this->getActiveMemberCount(),
            'total_documents' => $this->getTotalDocumentCount(),
            'total_briefings' => $this->getTotalBriefingCount(),
            'avg_matching_score' => $this->getAvgMatchingScore()
        ];
        
        // 검토 대기 신청
        $pendingApplications = $this->getPendingApplications(5);
        
        // 최근 가입 회원
        $recentMembers = $this->getRecentMembers(5);
        
        // 인기 정책 매칭
        $topMatchedPolicies = $this->getTopMatchedPolicies(10);
        
        include __DIR__ . '/../Views/Pages/admin/ceo-club-dashboard.php';
    }
    
    /**
     * CEO 클럽 신청 검토 API
     */
    public function reviewCeoApplication($id)
    {
        if (!$this->isAdmin()) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
            return;
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';
        
        if (!in_array($action, ['approve', 'reject'])) {
            $this->json(['success' => false, 'message' => 'Invalid action'], 400);
            return;
        }
        
        try {
            $newStatus = $action === 'approve' ? 'APPROVED' : 'REJECTED';
            
            $stmt = $this->db->getConnection()->prepare("
                UPDATE ceo_club_members 
                SET status = ?, 
                    reviewed_at = NOW(),
                    reviewed_by = ?
                WHERE id = ?
            ");
            $stmt->execute([$newStatus, $_SESSION['user_id'], $id]);
            
            $this->json([
                'success' => true,
                'message' => $action === 'approve' ? '승인되었습니다.' : '거절되었습니다.'
            ]);
            
        } catch (Exception $e) {
            error_log("CEO application review error: " . $e->getMessage());
            $this->json([
                'success' => false,
                'message' => '처리 중 오류가 발생했습니다.'
            ], 500);
        }
    }
    
    // Helper methods for CEO Club
    
    private function getCeoMemberCount()
    {
        $stmt = $this->db->getConnection()->query("SELECT COUNT(*) FROM ceo_club_members");
        return $stmt->fetchColumn();
    }
    
    private function getPendingApplicationCount()
    {
        $stmt = $this->db->getConnection()->query("SELECT COUNT(*) FROM ceo_club_members WHERE status = 'PENDING'");
        return $stmt->fetchColumn();
    }
    
    private function getActiveMemberCount()
    {
        $stmt = $this->db->getConnection()->query("SELECT COUNT(*) FROM ceo_club_members WHERE status = 'APPROVED'");
        return $stmt->fetchColumn();
    }
    
    private function getTotalDocumentCount()
    {
        $stmt = $this->db->getConnection()->query("SELECT COUNT(*) FROM ceo_documents WHERE analysis_status = 'COMPLETED'");
        return $stmt->fetchColumn();
    }
    
    private function getTotalBriefingCount()
    {
        $stmt = $this->db->getConnection()->query("SELECT COUNT(*) FROM ceo_ai_briefings");
        return $stmt->fetchColumn();
    }
    
    private function getAvgMatchingScore()
    {
        $stmt = $this->db->getConnection()->query("SELECT AVG(matching_score) FROM ceo_matching_history");
        return $stmt->fetchColumn() ?? 0;
    }
    
    private function getPendingApplications($limit = 5)
    {
        $stmt = $this->db->getConnection()->prepare("
            SELECT 
                ccm.*,
                COUNT(cd.id) as document_count
            FROM ceo_club_members ccm
            LEFT JOIN ceo_documents cd ON ccm.id = cd.ceo_member_id
            WHERE ccm.status = 'PENDING'
            GROUP BY ccm.id
            ORDER BY ccm.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getRecentMembers($limit = 5)
    {
        $stmt = $this->db->getConnection()->prepare("
            SELECT * FROM ceo_club_members
            WHERE status = 'APPROVED'
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getTopMatchedPolicies($limit = 10)
    {
        $stmt = $this->db->getConnection()->prepare("
            SELECT 
                p.id,
                p.title,
                COUNT(DISTINCT mh.id) as match_count,
                AVG(mh.matching_score) as avg_score,
                COUNT(DISTINCT CASE WHEN mh.ceo_action = 'APPLIED' THEN mh.id END) as application_count
            FROM policy_raw_data p
            LEFT JOIN ceo_matching_history mh ON p.id = mh.policy_id
            WHERE mh.id IS NOT NULL
            GROUP BY p.id, p.title
            ORDER BY match_count DESC, avg_score DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * 관리자 권한 체크 (Helper 메서드)
     */
    private function isAdmin(): bool
    {
        if (!isset($_SESSION['user_id'])) {
            return false;
        }
        
        $stmt = $this->db->getConnection()->prepare("
            SELECT role FROM users WHERE id = ? LIMIT 1
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        return $user && in_array($user['role'], ['admin', 'super_admin']);
    }
    
    /**
     * CEO 클럽 신청 관리 페이지
     */
    public function ceoClubApplications()
    {
        $this->requireAdmin();
        
        // 필터링
        $status = $_GET['status'] ?? 'all';
        $search = $_GET['search'] ?? '';
        
        // 신청 목록 조회
        $query = "SELECT * FROM ceo_club_members WHERE 1=1";
        $params = [];
        
        if ($status !== 'all') {
            $query .= " AND status = ?";
            $params[] = strtoupper($status);
        }
        
        if ($search) {
            $query .= " AND (company_name LIKE ? OR ceo_name LIKE ? OR email LIKE ?)";
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $query .= " ORDER BY created_at DESC";
        
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->execute($params);
        $applications = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->view('admin/ceo-club/applications', [
            'applications' => $applications,
            'status' => $status,
            'search' => $search
        ], 'admin');
    }
    
    /**
     * CEO 클럽 회원 관리 페이지
     */
    public function ceoClubMembers()
    {
        $this->requireAdmin();
        
        // 승인된 회원만 조회
        $stmt = $this->db->getConnection()->prepare("
            SELECT 
                ccm.*,
                u.username,
                u.email as user_email,
                COUNT(DISTINCT cd.id) as document_count,
                COUNT(DISTINCT cmh.id) as matching_count
            FROM ceo_club_members ccm
            LEFT JOIN users u ON ccm.user_id = u.id
            LEFT JOIN ceo_documents cd ON ccm.id = cd.ceo_member_id
            LEFT JOIN ceo_matching_history cmh ON ccm.id = cmh.ceo_member_id
            WHERE ccm.status = 'APPROVED'
            GROUP BY ccm.id
            ORDER BY ccm.created_at DESC
        ");
        $stmt->execute();
        $members = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->view('admin/ceo-club/members', [
            'members' => $members
        ], 'admin');
    }
    
    /**
     * CEO 클럽 문서 관리 페이지
     */
    public function ceoClubDocuments()
    {
        $this->requireAdmin();
        
        // 문서 목록 조회
        $stmt = $this->db->getConnection()->prepare("
            SELECT 
                cd.*,
                ccm.company_name,
                u.username as ceo_name
            FROM ceo_documents cd
            LEFT JOIN ceo_club_members ccm ON cd.ceo_member_id = ccm.id
            LEFT JOIN users u ON ccm.user_id = u.id
            ORDER BY cd.uploaded_at DESC
            LIMIT 100
        ");
        $stmt->execute();
        $documents = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->view('admin/ceo-club/documents', [
            'documents' => $documents
        ], 'admin');
    }
    
    /**
     * CEO 클럽 브리핑 관리 페이지
     */
    public function ceoClubBriefings()
    {
        $this->requireAdmin();
        
        // 브리핑 목록 조회
        $stmt = $this->db->getConnection()->prepare("
            SELECT 
                cab.*,
                ccm.company_name,
                u.username as ceo_name
            FROM ceo_ai_briefings cab
            LEFT JOIN ceo_club_members ccm ON cab.ceo_member_id = ccm.id
            LEFT JOIN users u ON ccm.user_id = u.id
            ORDER BY cab.created_at DESC
            LIMIT 100
        ");
        $stmt->execute();
        $briefings = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->view('admin/ceo-club/briefings', [
            'briefings' => $briefings
        ], 'admin');
    }
    
    /**
     * CEO 클럽 통계 페이지
     */
    public function ceoClubStatistics()
    {
        $this->requireAdmin();
        
        // 전체 통계
        $stats = [
            'total_members' => $this->getCeoMemberCount(),
            'active_members' => $this->getActiveMemberCount(),
            'pending_applications' => $this->getPendingApplicationCount(),
            'total_documents' => $this->getTotalDocumentCount(),
            'total_briefings' => $this->getTotalBriefingCount(),
            'total_matches' => $this->getTotalMatchCount(),
            'avg_matching_score' => $this->getAvgMatchingScore()
        ];
        
        // 월별 가입 통계
        $monthlyStats = $this->getMonthlyMemberStats();
        
        // 업종별 분포
        $industryStats = $this->getIndustryStats();
        
        // 기업 규모별 분포
        $companySizeStats = $this->getCompanySizeStats();
        
        $this->view('admin/ceo-club/statistics', [
            'stats' => $stats,
            'monthlyStats' => $monthlyStats,
            'industryStats' => $industryStats,
            'companySizeStats' => $companySizeStats
        ], 'admin');
    }
    
    // 통계 헬퍼 메서드들
    private function getTotalMatchCount()
    {
        $stmt = $this->db->getConnection()->prepare("SELECT COUNT(*) as count FROM ceo_matching_history");
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC)['count'] ?? 0;
    }
    
    private function getMonthlyMemberStats()
    {
        $stmt = $this->db->getConnection()->prepare("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                COUNT(*) as count
            FROM ceo_club_members
            WHERE status = 'APPROVED'
            GROUP BY month
            ORDER BY month DESC
            LIMIT 12
        ");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getIndustryStats()
    {
        $stmt = $this->db->getConnection()->prepare("
            SELECT 
                industry,
                COUNT(*) as count
            FROM ceo_club_members
            WHERE status = 'APPROVED'
            GROUP BY industry
            ORDER BY count DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getCompanySizeStats()
    {
        $stmt = $this->db->getConnection()->prepare("
            SELECT 
                company_size,
                COUNT(*) as count
            FROM ceo_club_members
            WHERE status = 'APPROVED'
            GROUP BY company_size
            ORDER BY count DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}

