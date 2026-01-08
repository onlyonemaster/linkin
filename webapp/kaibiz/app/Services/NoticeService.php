<?php
/**
 * 공지사항 서비스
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

class NoticeService
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * 공지사항 목록 조회
     * 
     * @param array $filters 필터 조건
     * @param int $page 페이지 번호
     * @param int $perPage 페이지당 항목 수
     * @return array 공지사항 목록 및 페이지네이션
     */
    public function getNotices(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        try {
            $offset = ($page - 1) * $perPage;

            // 기본 쿼리
            $query = "SELECT 
                n.*,
                u.username as author_name
            FROM notices n
            LEFT JOIN users u ON n.author_id = u.id
            WHERE n.is_published = 1";

            $params = [];

            // 카테고리 필터
            if (!empty($filters['category'])) {
                $query .= " AND n.category = :category";
                $params['category'] = $filters['category'];
            }

            // 검색어 필터
            if (!empty($filters['search'])) {
                $query .= " AND (n.title LIKE :search OR n.content LIKE :search2 OR n.summary LIKE :search3)";
                $params['search'] = '%' . $filters['search'] . '%';
                $params['search2'] = '%' . $filters['search'] . '%';
                $params['search3'] = '%' . $filters['search'] . '%';
            }

            // 전체 개수 조회
            $countQuery = "SELECT COUNT(*) as total FROM ($query) as count_query";
            $countResult = $this->db->execute($countQuery, $params);
            $total = $countResult[0]['total'] ?? 0;

            // 정렬 (고정 공지 우선, 그 다음 발행일 기준)
            $query .= " ORDER BY n.is_pinned DESC, n.published_at DESC LIMIT :limit OFFSET :offset";
            $params['limit'] = $perPage;
            $params['offset'] = $offset;

            $notices = $this->db->execute($query, $params);

            return [
                'success' => true,
                'notices' => $notices,
                'pagination' => [
                    'total' => $total,
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total_pages' => ceil($total / $perPage)
                ]
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'notices' => [],
                'pagination' => []
            ];
        }
    }

    /**
     * 공지사항 상세 조회
     * 
     * @param int $noticeId 공지사항 ID
     * @return array 공지사항 상세 정보
     */
    public function getNotice(int $noticeId): array
    {
        try {
            $query = "SELECT 
                n.*,
                u.username as author_name,
                u.email as author_email
            FROM notices n
            LEFT JOIN users u ON n.author_id = u.id
            WHERE n.id = :id AND n.is_published = 1";

            $notice = $this->db->execute($query, ['id' => $noticeId]);

            if (empty($notice)) {
                throw new Exception('공지사항을 찾을 수 없습니다.');
            }

            // 조회수 증가
            $this->incrementViewCount($noticeId);

            // 이전/다음 공지사항
            $prevNext = $this->getPrevNextNotices($noticeId, $notice[0]['published_at']);

            return [
                'success' => true,
                'notice' => $notice[0],
                'prev' => $prevNext['prev'],
                'next' => $prevNext['next']
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * 고정 공지사항 조회
     * 
     * @return array 고정 공지사항 목록
     */
    public function getPinnedNotices(): array
    {
        try {
            $query = "SELECT * FROM notices 
                WHERE is_published = 1 AND is_pinned = 1 
                ORDER BY published_at DESC 
                LIMIT 3";

            $notices = $this->db->execute($query);

            return [
                'success' => true,
                'notices' => $notices
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'notices' => []
            ];
        }
    }

    /**
     * 중요 공지사항 조회
     * 
     * @param int $limit 조회 개수
     * @return array 중요 공지사항 목록
     */
    public function getImportantNotices(int $limit = 5): array
    {
        try {
            $query = "SELECT * FROM notices 
                WHERE is_published = 1 AND is_important = 1 
                ORDER BY published_at DESC 
                LIMIT :limit";

            $notices = $this->db->execute($query, ['limit' => $limit]);

            return [
                'success' => true,
                'notices' => $notices
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'notices' => []
            ];
        }
    }

    /**
     * 카테고리별 공지사항 개수
     * 
     * @return array 카테고리별 개수
     */
    public function getCategoryCounts(): array
    {
        try {
            $query = "SELECT 
                category,
                COUNT(*) as count
            FROM notices
            WHERE is_published = 1
            GROUP BY category
            ORDER BY count DESC";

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
     * 이전/다음 공지사항 조회
     * 
     * @param int $noticeId 현재 공지사항 ID
     * @param string $publishedAt 현재 공지사항 발행일
     * @return array 이전/다음 공지사항
     */
    private function getPrevNextNotices(int $noticeId, string $publishedAt): array
    {
        try {
            // 이전 공지사항
            $prevQuery = "SELECT id, title FROM notices 
                WHERE is_published = 1 
                AND published_at < :published_at 
                ORDER BY published_at DESC 
                LIMIT 1";
            $prev = $this->db->execute($prevQuery, ['published_at' => $publishedAt]);

            // 다음 공지사항
            $nextQuery = "SELECT id, title FROM notices 
                WHERE is_published = 1 
                AND published_at > :published_at 
                ORDER BY published_at ASC 
                LIMIT 1";
            $next = $this->db->execute($nextQuery, ['published_at' => $publishedAt]);

            return [
                'prev' => !empty($prev) ? $prev[0] : null,
                'next' => !empty($next) ? $next[0] : null
            ];

        } catch (Exception $e) {
            return [
                'prev' => null,
                'next' => null
            ];
        }
    }

    /**
     * 조회수 증가
     * 
     * @param int $noticeId 공지사항 ID
     * @return void
     */
    private function incrementViewCount(int $noticeId): void
    {
        try {
            $this->db->execute(
                "UPDATE notices SET view_count = view_count + 1 WHERE id = :id",
                ['id' => $noticeId]
            );
        } catch (Exception $e) {
            // 조회수 증가 실패는 무시
        }
    }

    /**
     * 최근 공지사항 조회
     * 
     * @param int $limit 조회 개수
     * @return array 최근 공지사항 목록
     */
    public function getRecentNotices(int $limit = 5): array
    {
        try {
            $query = "SELECT id, title, category, published_at 
                FROM notices 
                WHERE is_published = 1 
                ORDER BY published_at DESC 
                LIMIT :limit";

            $notices = $this->db->execute($query, ['limit' => $limit]);

            return [
                'success' => true,
                'notices' => $notices
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'notices' => []
            ];
        }
    }
}
