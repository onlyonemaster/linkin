<?php
namespace App\Controllers;

use App\Services\Core\Database;
use App\Services\PhoneVerificationService;

/**
 * K-AIBA Platform - Member Controller
 * 회원 컨트롤러 (아이디 기반 + 휴대폰 인증)
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 */
class MemberController extends BaseController {
    private Database $db;
    private PhoneVerificationService $phoneService;
    
    public function __construct() {
        $this->db = new Database();
        $this->phoneService = new PhoneVerificationService();
    }
    
    public function loginForm(): void {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/member/mypage');
        }
        
        $this->view('Member.login', [
            'pageTitle' => '로그인',
        ]);
    }
    
    public function login(): void {
        $userId = $this->input('user_id');  // email → user_id
        $password = $this->input('password');
        
        if (!$userId || !$password) {
            $this->json(['success' => false, 'message' => '아이디와 비밀번호를 입력하세요'], 400);
        }
        
        $user = $this->db->table('users')
            ->where('user_id', $userId)  // email → user_id
            ->where('status', 'active')
            ->first();
        
        if (!$user || !password_verify($password, $user['password'])) {
            $this->json(['success' => false, 'message' => '아이디 또는 비밀번호가 올바르지 않습니다'], 401);
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // 최근 로그인 시각 업데이트
        $this->db->table('users')
            ->where('id', $user['id'])
            ->update(['last_login_at' => date('Y-m-d H:i:s')]);
        
        $this->json(['success' => true, 'redirect' => '/member/mypage']);
    }
    
    public function logout(): void {
        session_destroy();
        $this->redirect('/');
    }
    
    public function registerForm(): void {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/member/mypage');
        }
        
        $this->view('Member.register', [
            'pageTitle' => '회원가입',
        ]);
    }
    
    public function register(): void {
        // 1. 입력 데이터 검증
        $errors = $this->validate([
            'user_id' => 'required|min:4',     // 아이디 4자 이상
            'username' => 'required|min:2',    // 이름 2자 이상
            'password' => 'required|min:8',    // 비밀번호 8자 이상
        ]);
        
        if (!empty($errors)) {
            $this->json(['success' => false, 'errors' => $errors], 400);
        }
        
        $userId = $this->input('user_id');
        $username = $this->input('username');
        $phone = $this->input('phone') ? $this->phoneService->normalizePhone($this->input('phone')) : null;
        $password = $this->input('password');
        
        // 2. 휴대폰 인증 체크 임시 비활성화 (선택사항으로 변경)
        // if (!$this->phoneService->isVerified($phone)) {
        //     $this->json(['success' => false, 'message' => '휴대폰 인증이 필요합니다'], 400);
        // }
        
        // 3. 아이디 중복 확인
        $exists = $this->db->table('users')
            ->where('user_id', $userId)
            ->first();
        
        if ($exists) {
            $this->json(['success' => false, 'message' => '이미 사용중인 아이디입니다'], 400);
        }
        
        // 4. 회원 등록
        $userData = [
            'user_id' => $userId,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user',
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'),
        ];
        
        // 휴대폰 번호가 있으면 추가
        if ($phone) {
            $userData['phone'] = $phone;
        }
        
        $newUserId = $this->db->table('users')->insert($userData);
        
        if ($newUserId) {
            // 세션 생성
            $_SESSION['user_id'] = $newUserId;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'user';
            
            $this->json(['success' => true, 'redirect' => '/member/mypage']);
        } else {
            $this->json(['success' => false, 'message' => '회원가입에 실패했습니다'], 500);
        }
    }
    
    /**
     * 아이디 중복 확인 API
     * GET /member/check-userid?user_id=test123
     */
    public function checkUserId(): void {
        $userId = $this->input('user_id');
        
        // 유효성 검사
        if (empty($userId)) {
            $this->json(['available' => false, 'message' => '아이디를 입력하세요']);
        }
        
        if (strlen($userId) < 4) {
            $this->json(['available' => false, 'message' => '아이디는 4자 이상이어야 합니다']);
        }
        
        // 중복 확인
        $exists = $this->db->table('users')
            ->where('user_id', $userId)
            ->first();
        
        $this->json([
            'available' => !$exists,
            'message' => $exists ? '이미 사용중인 아이디입니다' : '사용 가능한 아이디입니다'
        ]);
    }
    
    /**
     * 휴대폰 인증번호 발송 API
     * POST /member/send-verification-code
     * body: { phone: "010-1234-5678" }
     */
    public function sendVerificationCode(): void {
        $phone = $this->input('phone');
        
        if (empty($phone)) {
            $this->json(['success' => false, 'message' => '휴대폰 번호를 입력하세요'], 400);
        }
        
        // 휴대폰 번호 정규화
        $phone = $this->phoneService->normalizePhone($phone);
        
        // 인증번호 발송
        $result = $this->phoneService->sendVerificationCode($phone, 'register');
        
        $this->json($result);
    }
    
    /**
     * 휴대폰 인증번호 확인 API
     * POST /member/verify-phone
     * body: { phone: "010-1234-5678", code: "123456" }
     */
    public function verifyPhone(): void {
        $phone = $this->input('phone');
        $code = $this->input('code');
        
        if (empty($phone) || empty($code)) {
            $this->json(['success' => false, 'message' => '휴대폰 번호와 인증번호를 입력하세요'], 400);
        }
        
        // 휴대폰 번호 정규화
        $phone = $this->phoneService->normalizePhone($phone);
        
        // 인증번호 확인
        $result = $this->phoneService->verifyCode($phone, $code);
        
        $this->json($result);
    }
    
    public function mypage(): void {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // 사용자 정보 조회
        $user = $this->db->table('users')
            ->where('id', $userId)
            ->first();
        
        // 활동 통계
        $stats = [
            'policy_applications' => $this->db->table('policy_applications')
                ->where('applicant_id', $userId)
                ->count(),
            'business_proposals' => $this->db->table('match_proposals')
                ->where('proposer_id', $userId)
                ->count(),
            'ai_chat_count' => $this->db->table('ai_usage_logs')
                ->where('user_id', $userId)
                ->where('ai_feature', 'chatbot')
                ->count(),
        ];
        
        // 최근 정책사업 신청
        $recentPolicyApplications = $this->db->table('policy_applications')
            ->select('policy_applications.*', 'policy_projects.title as project_name')
            ->join('policy_projects', 'policy_applications.project_id', '=', 'policy_projects.id')
            ->where('policy_applications.applicant_id', $userId)
            ->orderBy('policy_applications.created_at', 'DESC')
            ->limit(5)
            ->get();
        
        // 최근 비즈니스 제안
        $recentBusinessProposals = $this->db->table('match_proposals')
            ->select('match_proposals.*', 'business_projects.title as project_name')
            ->join('business_projects', 'match_proposals.project_id', '=', 'business_projects.id')
            ->where('match_proposals.proposer_id', $userId)
            ->where('match_proposals.proposal_type', 'business')
            ->orderBy('match_proposals.created_at', 'DESC')
            ->limit(5)
            ->get();
        
        $this->view('Member.mypage', [
            'pageTitle' => '마이페이지',
            'user' => $user,
            'stats' => $stats,
            'recentPolicyApplications' => $recentPolicyApplications,
            'recentBusinessProposals' => $recentBusinessProposals,
        ]);
    }
    
    public function profile(): void {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // 사용자 정보 조회
        $user = $this->db->table('users')
            ->where('id', $userId)
            ->first();
        
        $this->view('Member.profile', [
            'pageTitle' => '프로필 수정',
            'currentUser' => $user,
        ]);
    }
    
    public function updateProfile(): void {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        $updateData = [
            'email' => $this->input('email') ?: null,  // 이메일 추가 (빈 값이면 NULL)
            'username' => $this->input('username'),
            'phone' => $this->input('phone'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        $updated = $this->db->table('users')
            ->where('id', $userId)
            ->update($updateData);
        
        if ($updated !== false) {
            // 세션 업데이트
            $_SESSION['username'] = $this->input('username');
            
            $this->json(['success' => true, 'message' => '프로필이 수정되었습니다']);
        } else {
            $this->json(['success' => false, 'message' => '프로필 수정에 실패했습니다'], 500);
        }
    }
    
    public function passwordForm(): void {
        $this->requireLogin();
        
        $this->view('Member.password', [
            'pageTitle' => '비밀번호 변경'
        ]);
    }
    
    public function updatePassword(): void {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        $currentPassword = $this->input('current_password');
        $newPassword = $this->input('new_password');
        
        // 현재 비밀번호 확인
        $user = $this->db->table('users')
            ->where('id', $userId)
            ->first();
        
        if (!password_verify($currentPassword, $user['password'])) {
            $this->json(['success' => false, 'message' => '현재 비밀번호가 올바르지 않습니다'], 400);
        }
        
        // 새 비밀번호로 업데이트
        $updated = $this->db->table('users')
            ->where('id', $userId)
            ->update([
                'password' => password_hash($newPassword, PASSWORD_DEFAULT),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        
        if ($updated) {
            $this->json(['success' => true, 'message' => '비밀번호가 변경되었습니다']);
        } else {
            $this->json(['success' => false, 'message' => '비밀번호 변경에 실패했습니다'], 500);
        }
    }
    
    public function resetPasswordForm(): void {
        echo "<h1>비밀번호 재설정 (준비중)</h1>";
    }
    
    public function resetPassword(): void {
        $this->json(['success' => false, 'message' => '준비중입니다']);
    }
}
