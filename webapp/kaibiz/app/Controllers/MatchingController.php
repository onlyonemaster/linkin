<?php
namespace App\Controllers;

use App\Services\Core\Database;

/**
 * K-AIBA Platform - Matching Controller
 * 비즈니스 매칭 컨트롤러
 */
class MatchingController extends BaseController {
    private Database $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function index(): void {
        $this->view('Matching.index', [
            'pageTitle' => '비즈니스 매칭',
        ]);
    }
    
    public function proposals(): void {
        $this->requireLogin();
        
        $proposals = $this->db->table('match_proposals')
            ->where('developer_id', $_SESSION['user_id'])
            ->orderBy('created_at', 'DESC')
            ->get();
        
        $this->view('Matching.proposals', [
            'proposals' => $proposals,
            'pageTitle' => '나의 제안',
        ]);
    }
    
    public function propose(): void {
        $this->requireLogin();
        $this->json(['success' => false, 'message' => '준비중입니다']);
    }
}
