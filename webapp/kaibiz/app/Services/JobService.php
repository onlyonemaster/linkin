<?php
/**
 * 채용 서비스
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

class JobService
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * 채용 공고 목록 조회
     * 
     * @param array $filters 필터 조건
     * @param int $page 페이지 번호
     * @param int $perPage 페이지당 항목 수
     * @return array 채용 공고 목록 및 페이지네이션
     */
    public function getJobs(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        try {
            $offset = ($page - 1) * $perPage;

            // 기본 쿼리
            $query = "SELECT 
                j.*,
                u.username as recruiter_name,
                DATEDIFF(j.deadline, NOW()) as days_left
            FROM jobs j
            LEFT JOIN users u ON j.recruiter_id = u.id
            WHERE j.is_published = 1 
            AND (j.deadline IS NULL OR j.deadline >= CURDATE())";

            $params = [];

            // 부서 필터
            if (!empty($filters['department'])) {
                $query .= " AND j.department = :department";
                $params['department'] = $filters['department'];
            }

            // 고용 형태 필터
            if (!empty($filters['employment_type'])) {
                $query .= " AND j.employment_type = :employment_type";
                $params['employment_type'] = $filters['employment_type'];
            }

            // 지역 필터
            if (!empty($filters['location'])) {
                $query .= " AND j.location LIKE :location";
                $params['location'] = '%' . $filters['location'] . '%';
            }

            // 경력 필터
            if (!empty($filters['experience'])) {
                $query .= " AND j.experience = :experience";
                $params['experience'] = $filters['experience'];
            }

            // 검색어 필터
            if (!empty($filters['search'])) {
                $query .= " AND (j.title LIKE :search OR j.description LIKE :search2 OR j.requirements LIKE :search3)";
                $params['search'] = '%' . $filters['search'] . '%';
                $params['search2'] = '%' . $filters['search'] . '%';
                $params['search3'] = '%' . $filters['search'] . '%';
            }

            // 전체 개수 조회
            $countQuery = "SELECT COUNT(*) as total FROM ($query) as count_query";
            $countResult = $this->db->execute($countQuery, $params);
            $total = $countResult[0]['total'] ?? 0;

            // 정렬 (긴급채용 우선, 그 다음 최신순)
            $query .= " ORDER BY j.is_urgent DESC, j.created_at DESC LIMIT :limit OFFSET :offset";
            $params['limit'] = $perPage;
            $params['offset'] = $offset;

            $jobs = $this->db->execute($query, $params);

            return [
                'success' => true,
                'jobs' => $jobs,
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
                'jobs' => [],
                'pagination' => []
            ];
        }
    }

    /**
     * 채용 공고 상세 조회
     * 
     * @param int $jobId 채용 공고 ID
     * @return array 채용 공고 상세 정보
     */
    public function getJob(int $jobId): array
    {
        try {
            $query = "SELECT 
                j.*,
                u.username as recruiter_name,
                u.email as recruiter_email,
                DATEDIFF(j.deadline, NOW()) as days_left
            FROM jobs j
            LEFT JOIN users u ON j.recruiter_id = u.id
            WHERE j.id = :id AND j.is_published = 1";

            $job = $this->db->execute($query, ['id' => $jobId]);

            if (empty($job)) {
                throw new Exception('채용 공고를 찾을 수 없습니다.');
            }

            // 조회수 증가
            $this->incrementViewCount($jobId);

            // 관련 채용 공고
            $relatedJobs = $this->getRelatedJobs($job[0]['department'], $job[0]['position'], $jobId);

            return [
                'success' => true,
                'job' => $job[0],
                'related_jobs' => $relatedJobs
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * 채용 지원
     * 
     * @param int $jobId 채용 공고 ID
     * @param array $data 지원 데이터
     * @return array 지원 결과
     */
    public function applyJob(int $jobId, array $data): array
    {
        try {
            // 필수 필드 검증
            $requiredFields = ['name', 'email', 'phone', 'education', 'experience'];
            foreach ($requiredFields as $field) {
                if (empty($data[$field])) {
                    throw new Exception("필수 항목({$field})이 누락되었습니다.");
                }
            }

            // 이메일 형식 검증
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                throw new Exception('유효하지 않은 이메일 형식입니다.');
            }

            // 중복 지원 체크
            if ($this->hasDuplicateApplication($jobId, $data['email'])) {
                throw new Exception('이미 지원한 공고입니다.');
            }

            // 지원서 삽입
            $applicationId = $this->db->table('job_applications')->insert([
                'job_id' => $jobId,
                'user_id' => $data['user_id'] ?? null,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'birth_date' => $data['birth_date'] ?? null,
                'address' => $data['address'] ?? null,
                'education' => $data['education'],
                'major' => $data['major'] ?? null,
                'experience' => $data['experience'],
                'career_description' => $data['career_description'] ?? null,
                'cover_letter' => $data['cover_letter'] ?? null,
                'resume_file' => $data['resume_file'] ?? null,
                'portfolio_url' => $data['portfolio_url'] ?? null,
                'status' => '접수완료'
            ]);

            // 채용 공고 지원자 수 증가
            $this->db->execute(
                "UPDATE jobs SET application_count = application_count + 1 WHERE id = :id",
                ['id' => $jobId]
            );

            return [
                'success' => true,
                'application_id' => $applicationId,
                'message' => '지원이 완료되었습니다. 검토 후 연락 드리겠습니다.'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * 내 지원 내역 조회
     * 
     * @param int $userId 사용자 ID
     * @return array 지원 내역
     */
    public function getMyApplications(int $userId): array
    {
        try {
            $query = "SELECT 
                ja.*,
                j.title as job_title,
                j.department,
                j.position,
                j.deadline
            FROM job_applications ja
            LEFT JOIN jobs j ON ja.job_id = j.id
            WHERE ja.user_id = :user_id OR ja.email = (SELECT email FROM users WHERE id = :user_id2)
            ORDER BY ja.created_at DESC";

            $applications = $this->db->execute($query, [
                'user_id' => $userId,
                'user_id2' => $userId
            ]);

            return [
                'success' => true,
                'applications' => $applications
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'applications' => []
            ];
        }
    }

    /**
     * 긴급 채용 공고 조회
     * 
     * @param int $limit 조회 개수
     * @return array 긴급 채용 공고 목록
     */
    public function getUrgentJobs(int $limit = 3): array
    {
        try {
            $query = "SELECT * FROM jobs 
                WHERE is_published = 1 AND is_urgent = 1 
                AND (deadline IS NULL OR deadline >= CURDATE())
                ORDER BY created_at DESC 
                LIMIT :limit";

            $jobs = $this->db->execute($query, ['limit' => $limit]);

            return [
                'success' => true,
                'jobs' => $jobs
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'jobs' => []
            ];
        }
    }

    /**
     * 관련 채용 공고 조회
     * 
     * @param string $department 부서
     * @param string $position 직책
     * @param int $excludeJobId 제외할 채용 공고 ID
     * @return array 관련 채용 공고
     */
    private function getRelatedJobs(string $department, string $position, int $excludeJobId): array
    {
        try {
            $query = "SELECT * FROM jobs 
                WHERE is_published = 1 
                AND id != :exclude_id
                AND (department = :department OR position = :position)
                AND (deadline IS NULL OR deadline >= CURDATE())
                ORDER BY created_at DESC 
                LIMIT 3";

            return $this->db->execute($query, [
                'exclude_id' => $excludeJobId,
                'department' => $department,
                'position' => $position
            ]);

        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * 중복 지원 체크
     * 
     * @param int $jobId 채용 공고 ID
     * @param string $email 이메일
     * @return bool 중복 여부
     */
    private function hasDuplicateApplication(int $jobId, string $email): bool
    {
        try {
            $query = "SELECT COUNT(*) as count FROM job_applications 
                WHERE job_id = :job_id AND email = :email";

            $result = $this->db->execute($query, [
                'job_id' => $jobId,
                'email' => $email
            ]);

            return ($result[0]['count'] ?? 0) > 0;

        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * 조회수 증가
     * 
     * @param int $jobId 채용 공고 ID
     * @return void
     */
    private function incrementViewCount(int $jobId): void
    {
        try {
            $this->db->execute(
                "UPDATE jobs SET view_count = view_count + 1 WHERE id = :id",
                ['id' => $jobId]
            );
        } catch (Exception $e) {
            // 조회수 증가 실패는 무시
        }
    }

    /**
     * 채용 통계
     * 
     * @return array 통계 정보
     */
    public function getStatistics(): array
    {
        try {
            $stats = [
                'total_jobs' => 0,
                'total_applications' => 0,
                'by_department' => [],
                'by_employment_type' => []
            ];

            // 전체 공고 수
            $jobCountQuery = "SELECT COUNT(*) as count FROM jobs WHERE is_published = 1";
            $jobCount = $this->db->execute($jobCountQuery);
            $stats['total_jobs'] = $jobCount[0]['count'] ?? 0;

            // 전체 지원자 수
            $appCountQuery = "SELECT COUNT(*) as count FROM job_applications";
            $appCount = $this->db->execute($appCountQuery);
            $stats['total_applications'] = $appCount[0]['count'] ?? 0;

            // 부서별 통계
            $deptQuery = "SELECT department, COUNT(*) as count FROM jobs WHERE is_published = 1 GROUP BY department";
            $stats['by_department'] = $this->db->execute($deptQuery);

            // 고용 형태별 통계
            $typeQuery = "SELECT employment_type, COUNT(*) as count FROM jobs WHERE is_published = 1 GROUP BY employment_type";
            $stats['by_employment_type'] = $this->db->execute($typeQuery);

            return $stats;

        } catch (Exception $e) {
            return [
                'total_jobs' => 0,
                'total_applications' => 0,
                'by_department' => [],
                'by_employment_type' => []
            ];
        }
    }
}
