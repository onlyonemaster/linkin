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
        $organization = $this->input('organization', '');
        $page = (int)$this->input('page', 1);
        $perPage = 12; // 페이지당 12개 (3x4 그리드)
        
        // 쿼리 빌더
        $query = $this->db->table('policy_raw_data');
        
        // 기본 필터: status가 pending이 아닌 것들만 (분석 완료된 것만)
        // 또는 title이 있는 것들만
        $query->where('title', '!=', '');
        
        // 검색어 필터
        if ($search) {
            $query->where('title', 'LIKE', "%{$search}%");
        }
        
        // 담당기관 필터
        if ($organization) {
            $query->where('organization', 'LIKE', "%{$organization}%");
        }
        
        // 전체 개수 조회
        $totalQuery = clone $query;
        $total = $totalQuery->count();
        
        // 페이징 적용
        $offset = ($page - 1) * $perPage;
        $policies = $query
            ->orderBy('collected_at', 'DESC')
            ->limit($perPage)
            ->offset($offset)
            ->get();
        
        // 담당기관 목록 조회 (필터용)
        $organizations = $this->db->table('policy_raw_data')
            ->select('DISTINCT organization')
            ->where('organization', '!=', '')
            ->orderBy('organization', 'ASC')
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
        }
        
        // 페이징 정보 계산
        $totalPages = ceil($total / $perPage);
        
        $this->view('policies/list', [
            'policies' => $policies,
            'organizations' => $organizations,
            'pageTitle' => '정책사업',
            'search' => $search,
            'organization' => $organization,
            'page' => $page,
            'perPage' => $perPage,
            'total' => $total,
            'totalPages' => $totalPages,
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
        $this->view('policies/detail', [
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
}
