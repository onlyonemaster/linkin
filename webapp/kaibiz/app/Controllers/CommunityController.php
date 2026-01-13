<?php
namespace App\Controllers;

use App\Services\Core\Database;

/**
 * K-AIBA Platform - Community Controller
 * 커뮤니티 컨트롤러
 */
class CommunityController extends BaseController {
    private Database $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function index(): void {
        $this->view('Community.index', [
            'pageTitle' => '커뮤니티',
        ]);
    }
    
    public function list(): void {
        $category = $_GET['category'] ?? 'notice';
        
        $posts = $this->db->table('posts')
            ->where('category', $category)
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->get();
        
        $this->view('Community.list', [
            'posts' => $posts,
            'category' => $category,
            'pageTitle' => '커뮤니티',
        ]);
    }
    
    public function detail(string $category, string $id): void {
        echo "<h1>게시글 상세 (준비중)</h1>";
    }
    
    public function writeForm(): void {
        $this->requireLogin();
        echo "<h1>게시글 작성 (준비중)</h1>";
    }
    
    public function write(): void {
        $this->requireLogin();
        $this->json(['success' => false, 'message' => '준비중입니다']);
    }
}
