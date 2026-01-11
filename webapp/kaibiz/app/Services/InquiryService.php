<?php
/**
 * 문의 관리 서비스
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

class InquiryService
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * 문의 생성
     * 
     * @param array $data 문의 데이터
     * @return array 생성된 문의 정보
     */
    public function createInquiry(array $data): array
    {
        try {
            // 필수 필드 검증
            $requiredFields = ['category', 'title', 'content', 'name', 'email'];
            foreach ($requiredFields as $field) {
                if (empty($data[$field])) {
                    throw new Exception("필수 항목({$field})이 누락되었습니다.");
                }
            }

            // 이메일 형식 검증
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                throw new Exception('유효하지 않은 이메일 형식입니다.');
            }

            // 문의 삽입
            $inquiryId = $this->db->table('inquiries')->insert([
                'user_id' => $data['user_id'] ?? null,
                'category' => $data['category'],
                'title' => $data['title'],
                'content' => $data['content'],
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'status' => '대기',
                'priority' => $data['priority'] ?? '보통'
            ]);

            // 파일 업로드 처리
            if (!empty($data['attachments'])) {
                $this->saveAttachments($inquiryId, $data['attachments']);
            }

            return [
                'success' => true,
                'inquiry_id' => $inquiryId,
                'message' => '문의가 정상적으로 등록되었습니다. 빠른 시일 내에 답변 드리겠습니다.'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * 문의 목록 조회 (사용자)
     * 
     * @param int|null $userId 사용자 ID
     * @param array $filters 필터 조건
     * @param int $page 페이지 번호
     * @param int $perPage 페이지당 항목 수
     * @return array 문의 목록 및 페이지네이션 정보
     */
    public function getUserInquiries(?int $userId, array $filters = [], int $page = 1, int $perPage = 10): array
    {
        try {
            $offset = ($page - 1) * $perPage;

            // 기본 쿼리
            $query = "SELECT 
                i.*,
                (SELECT COUNT(*) FROM inquiry_replies WHERE inquiry_id = i.id) as reply_count,
                (SELECT created_at FROM inquiry_replies WHERE inquiry_id = i.id ORDER BY created_at DESC LIMIT 1) as last_reply_at
            FROM inquiries i
            WHERE 1=1";

            $params = [];

            // 사용자 필터
            if ($userId) {
                $query .= " AND i.user_id = :user_id";
                $params['user_id'] = $userId;
            } else {
                // 비로그인 사용자는 빈 결과 반환
                return [
                    'success' => true,
                    'inquiries' => [],
                    'pagination' => [
                        'total' => 0,
                        'current_page' => $page,
                        'per_page' => $perPage,
                        'total_pages' => 0
                    ]
                ];
            }

            // 카테고리 필터
            if (!empty($filters['category'])) {
                $query .= " AND i.category = :category";
                $params['category'] = $filters['category'];
            }

            // 상태 필터
            if (!empty($filters['status'])) {
                $query .= " AND i.status = :status";
                $params['status'] = $filters['status'];
            }

            // 검색어 필터
            if (!empty($filters['search'])) {
                $query .= " AND (i.title LIKE :search OR i.content LIKE :search2)";
                $params['search'] = '%' . $filters['search'] . '%';
                $params['search2'] = '%' . $filters['search'] . '%';
            }

            // 전체 개수 조회
            $countQuery = "SELECT COUNT(*) as total FROM ($query) as count_query";
            $countResult = $this->db->execute($countQuery, $params);
            $total = $countResult[0]['total'] ?? 0;

            // 정렬 및 페이지네이션
            $query .= " ORDER BY i.created_at DESC LIMIT :limit OFFSET :offset";
            $params['limit'] = $perPage;
            $params['offset'] = $offset;

            $inquiries = $this->db->execute($query, $params);

            return [
                'success' => true,
                'inquiries' => $inquiries,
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
                'inquiries' => [],
                'pagination' => []
            ];
        }
    }

    /**
     * 문의 상세 조회
     * 
     * @param int $inquiryId 문의 ID
     * @param int|null $userId 사용자 ID (권한 체크용)
     * @return array 문의 상세 정보
     */
    public function getInquiry(int $inquiryId, ?int $userId = null): array
    {
        try {
            // 문의 조회
            $query = "SELECT * FROM inquiries WHERE id = :id";
            $params = ['id' => $inquiryId];

            $inquiry = $this->db->execute($query, $params);
            
            if (empty($inquiry)) {
                throw new Exception('문의를 찾을 수 없습니다.');
            }

            $inquiry = $inquiry[0];

            // 권한 체크 (본인 또는 관리자만)
            if ($userId && $inquiry['user_id'] != $userId) {
                throw new Exception('해당 문의를 조회할 권한이 없습니다.');
            }

            // 답변 조회
            $repliesQuery = "SELECT 
                r.*,
                a.username as admin_name
            FROM inquiry_replies r
            LEFT JOIN users a ON r.admin_id = a.id
            WHERE r.inquiry_id = :inquiry_id
            ORDER BY r.created_at ASC";

            $replies = $this->db->execute($repliesQuery, ['inquiry_id' => $inquiryId]);

            // 첨부파일 조회
            $attachmentsQuery = "SELECT * FROM inquiry_attachments WHERE inquiry_id = :inquiry_id";
            $attachments = $this->db->execute($attachmentsQuery, ['inquiry_id' => $inquiryId]);

            return [
                'success' => true,
                'inquiry' => $inquiry,
                'replies' => $replies,
                'attachments' => $attachments
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * 답변 추가 (관리자)
     * 
     * @param int $inquiryId 문의 ID
     * @param int $adminId 관리자 ID
     * @param string $content 답변 내용
     * @return array 처리 결과
     */
    public function addReply(int $inquiryId, int $adminId, string $content): array
    {
        try {
            // 답변 삽입
            $replyId = $this->db->table('inquiry_replies')->insert([
                'inquiry_id' => $inquiryId,
                'admin_id' => $adminId,
                'content' => $content
            ]);

            // 문의 상태 업데이트
            $this->db->table('inquiries')
                ->where('id', '=', $inquiryId)
                ->update([
                    'status' => '답변완료',
                    'replied_at' => date('Y-m-d H:i:s')
                ]);

            return [
                'success' => true,
                'reply_id' => $replyId,
                'message' => '답변이 등록되었습니다.'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * 첨부파일 저장
     * 
     * @param int $inquiryId 문의 ID
     * @param array $files 첨부파일 배열
     * @return void
     */
    private function saveAttachments(int $inquiryId, array $files): void
    {
        foreach ($files as $file) {
            $this->db->table('inquiry_attachments')->insert([
                'inquiry_id' => $inquiryId,
                'file_name' => $file['name'],
                'file_path' => $file['path'],
                'file_size' => $file['size'],
                'file_type' => $file['type']
            ]);
        }
    }

    /**
     * 문의 카테고리 목록
     * 
     * @return array 카테고리 목록
     */
    public function getCategories(): array
    {
        return [
            '회원가입/로그인' => '회원가입/로그인',
            '프로젝트 문의' => '프로젝트 문의',
            '결제/환불' => '결제/환불',
            'AI 서비스' => 'AI 서비스',
            '기타 문의' => '기타 문의'
        ];
    }

    /**
     * 문의 통계
     * 
     * @return array 통계 정보
     */
    public function getStatistics(): array
    {
        try {
            $stats = [
                'total' => 0,
                'pending' => 0,
                'in_progress' => 0,
                'completed' => 0,
                'by_category' => []
            ];

            // 전체 통계
            $query = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = '대기' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = '처리중' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status = '답변완료' THEN 1 ELSE 0 END) as completed
            FROM inquiries";

            $result = $this->db->execute($query);
            if (!empty($result)) {
                $stats = array_merge($stats, $result[0]);
            }

            // 카테고리별 통계
            $categoryQuery = "SELECT category, COUNT(*) as count 
                FROM inquiries 
                GROUP BY category 
                ORDER BY count DESC";
            $stats['by_category'] = $this->db->execute($categoryQuery);

            return $stats;

        } catch (Exception $e) {
            return [
                'total' => 0,
                'pending' => 0,
                'in_progress' => 0,
                'completed' => 0,
                'by_category' => []
            ];
        }
    }
}
