<?php
/**
 * FAQ 서비스
 * 
 * @package    K-AIBA
 * @subpackage Services
 * @author     아리
 * @version    1.0
 * @date       2026-01-08
 */

namespace App\Services;

use App\Services\Core\Database;
use Exception;

class FAQService
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * FAQ 목록 조회
     * 
     * @param string|null $category 카테고리 필터
     * @param string|null $search 검색어
     * @return array FAQ 목록
     */
    public function getFAQs(?string $category = null, ?string $search = null): array
    {
        try {
            $query = "SELECT * FROM faqs WHERE is_active = 1";
            $params = [];

            // 카테고리 필터
            if ($category) {
                $query .= " AND category = :category";
                $params['category'] = $category;
            }

            // 검색어 필터
            if ($search) {
                $query .= " AND (question LIKE :search OR answer LIKE :search2)";
                $params['search'] = '%' . $search . '%';
                $params['search2'] = '%' . $search . '%';
            }

            // 정렬
            $query .= " ORDER BY sort_order ASC, created_at DESC";

            $faqs = $this->db->execute($query, $params);

            // 카테고리별 그룹화
            $grouped = [];
            foreach ($faqs as $faq) {
                $cat = $faq['category'];
                if (!isset($grouped[$cat])) {
                    $grouped[$cat] = [];
                }
                $grouped[$cat][] = $faq;
            }

            return [
                'success' => true,
                'faqs' => $faqs,
                'grouped' => $grouped
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'faqs' => [],
                'grouped' => []
            ];
        }
    }

    /**
     * FAQ 상세 조회 및 조회수 증가
     * 
     * @param int $faqId FAQ ID
     * @return array FAQ 상세 정보
     */
    public function getFAQ(int $faqId): array
    {
        try {
            $query = "SELECT * FROM faqs WHERE id = :id AND is_active = 1";
            $faq = $this->db->execute($query, ['id' => $faqId]);

            if (empty($faq)) {
                throw new Exception('FAQ를 찾을 수 없습니다.');
            }

            // 조회수 증가
            $this->incrementViewCount($faqId);

            return [
                'success' => true,
                'faq' => $faq[0]
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * 인기 FAQ 조회
     * 
     * @param int $limit 조회 개수
     * @return array 인기 FAQ 목록
     */
    public function getPopularFAQs(int $limit = 5): array
    {
        try {
            $query = "SELECT * FROM faqs 
                WHERE is_active = 1 
                ORDER BY view_count DESC, created_at DESC 
                LIMIT :limit";

            $faqs = $this->db->execute($query, ['limit' => $limit]);

            return [
                'success' => true,
                'faqs' => $faqs
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'faqs' => []
            ];
        }
    }

    /**
     * FAQ 카테고리 목록
     * 
     * @return array 카테고리 목록 및 개수
     */
    public function getCategories(): array
    {
        try {
            $query = "SELECT 
                category,
                COUNT(*) as count
            FROM faqs
            WHERE is_active = 1
            GROUP BY category
            ORDER BY sort_order ASC";

            $categories = $this->db->execute($query);

            return [
                'success' => true,
                'categories' => $categories
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'categories' => []
            ];
        }
    }

    /**
     * 조회수 증가
     * 
     * @param int $faqId FAQ ID
     * @return void
     */
    private function incrementViewCount(int $faqId): void
    {
        try {
            $this->db->execute(
                "UPDATE faqs SET view_count = view_count + 1 WHERE id = :id",
                ['id' => $faqId]
            );
        } catch (Exception $e) {
            // 조회수 증가 실패는 무시
        }
    }

    /**
     * FAQ 검색
     * 
     * @param string $keyword 검색 키워드
     * @return array 검색 결과
     */
    public function search(string $keyword): array
    {
        try {
            $query = "SELECT * FROM faqs 
                WHERE is_active = 1 
                AND (question LIKE :keyword OR answer LIKE :keyword2)
                ORDER BY view_count DESC, created_at DESC
                LIMIT 20";

            $params = [
                'keyword' => '%' . $keyword . '%',
                'keyword2' => '%' . $keyword . '%'
            ];

            $results = $this->db->execute($query, $params);

            return [
                'success' => true,
                'results' => $results,
                'count' => count($results)
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'results' => [],
                'count' => 0
            ];
        }
    }
}
