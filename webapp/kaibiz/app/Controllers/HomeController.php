<?php
namespace App\Controllers;

use App\Services\Core\Database;

/**
 * K-AIBA Platform - Home Controller
 * 메인 페이지 컨트롤러
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */
class HomeController extends BaseController {
    private Database $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * 메인 페이지
     */
    public function index(): void {
        // 통계 데이터
        $stats = [
            'total_members' => $this->db->table('users')->count(),
            'total_policy_projects' => $this->db->table('policy_projects')->where('status', 'open')->count(),
            'total_business_projects' => $this->db->table('business_projects')->where('status', 'open')->count(),
            'total_ceo_members' => $this->db->table('ceo_club_members')->where('status', 'active')->count(),
        ];
        
        // 최신 정책사업 (3개)
        $latestPolicyProjects = $this->db->table('policy_projects')
            ->where('status', 'open')
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->get();
        
        // 최신 비즈니스 프로젝트 (3개)
        $latestBusinessProjects = $this->db->table('business_projects')
            ->where('status', 'open')
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->get();
        
        // 공지사항 (3개)
        $notices = $this->db->table('posts')
            ->where('category', 'notice')
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->limit(3)
            ->get();
        
        // 배너
        $banners = $this->db->table('banners')
            ->where('position', 'main_hero')
            ->where('is_active', true)
            ->orderBy('sort_order', 'ASC')
            ->get();
        
        $this->view('Home.index', [
            'stats' => $stats,
            'latestPolicyProjects' => $latestPolicyProjects,
            'latestBusinessProjects' => $latestBusinessProjects,
            'notices' => $notices,
            'banners' => $banners,
            'pageTitle' => '한국AI비즈협회',
            'pageDescription' => 'AI 기반 비즈니스 플랫폼',
        ]);
    }
}
