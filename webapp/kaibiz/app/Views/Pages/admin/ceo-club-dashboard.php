<?php
/**
 * 관리자 - CEO 클럽 관리 페이지
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 1.0
 */
$pageTitle = 'CEO 클럽 관리 | 관리자';
$pageDescription = 'CEO 회원 관리, 신청 검토, 통계 대시보드';

// 통계 데이터 (컨트롤러에서 전달)
$stats = $stats ?? [
    'total_members' => 0,
    'pending_applications' => 0,
    'active_members' => 0,
    'total_documents' => 0,
    'total_briefings' => 0,
    'avg_matching_score' => 0
];

$pendingApplications = $pendingApplications ?? [];
$recentMembers = $recentMembers ?? [];
$topMatchedPolicies = $topMatchedPolicies ?? [];
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f8f9fa;
        }
        
        .admin-header {
            background: white;
            padding: 1.5rem 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1rem;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.875rem;
        }
        
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .application-item {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
            transition: background 0.3s ease;
        }
        
        .application-item:last-child {
            border-bottom: none;
        }
        
        .application-item:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-approved {
            background: #d1e7dd;
            color: #0f5132;
        }
        
        .status-rejected {
            background: #f8d7da;
            color: #842029;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <!-- 헤더 -->
    <div class="admin-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">
                    <i class="bi bi-building"></i>
                    CEO 클럽 관리
                </h1>
                <div>
                    <a href="/admin" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> 관리자 홈
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
        <!-- 통계 카드 -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="stat-value"><?= number_format($stats['total_members']) ?></div>
                    <div class="stat-label">전체 CEO 회원</div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="stat-value"><?= number_format($stats['pending_applications']) ?></div>
                    <div class="stat-label">검토 대기 신청</div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-value"><?= number_format($stats['active_members']) ?></div>
                    <div class="stat-label">활성 회원</div>
                </div>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div class="stat-value"><?= number_format($stats['total_documents']) ?></div>
                    <div class="stat-label">분석 완료 문서</div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
                        <i class="bi bi-newspaper"></i>
                    </div>
                    <div class="stat-value"><?= number_format($stats['total_briefings']) ?></div>
                    <div class="stat-label">생성된 브리핑</div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333;">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <div class="stat-value"><?= round($stats['avg_matching_score'], 1) ?></div>
                    <div class="stat-label">평균 매칭 점수</div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- 검토 대기 신청 -->
            <div class="col-md-6">
                <div class="content-card">
                    <h5 class="mb-3">
                        <i class="bi bi-clock-history"></i>
                        검토 대기 신청 (<?= count($pendingApplications) ?>)
                    </h5>
                    
                    <?php if (empty($pendingApplications)): ?>
                        <div class="text-center py-4 text-muted">
                            검토 대기 중인 신청이 없습니다.
                        </div>
                    <?php else: ?>
                        <?php foreach ($pendingApplications as $app): ?>
                        <div class="application-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1"><?= htmlspecialchars($app['company_name']) ?></h6>
                                    <small class="text-muted">
                                        <i class="bi bi-person"></i> <?= htmlspecialchars($app['ceo_name']) ?> |
                                        <i class="bi bi-calendar"></i> <?= date('Y-m-d', strtotime($app['created_at'])) ?>
                                    </small>
                                    <div class="mt-2">
                                        <span class="badge bg-secondary"><?= htmlspecialchars($app['industry']) ?></span>
                                        <span class="badge bg-info"><?= htmlspecialchars($app['company_size']) ?></span>
                                        <span class="badge bg-warning text-dark"><?= $app['document_count'] ?>개 문서</span>
                                    </div>
                                </div>
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-success" onclick="reviewApplication(<?= $app['id'] ?>, 'approve')">
                                        <i class="bi bi-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="reviewApplication(<?= $app['id'] ?>, 'reject')">
                                        <i class="bi bi-x"></i>
                                    </button>
                                    <button class="btn btn-sm btn-info" onclick="viewApplication(<?= $app['id'] ?>)">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <?php if (count($pendingApplications) > 5): ?>
                        <div class="text-center mt-3">
                            <a href="/admin/ceo-club/applications" class="btn btn-outline-primary">
                                전체 보기
                            </a>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- 최근 가입 회원 -->
            <div class="col-md-6">
                <div class="content-card">
                    <h5 class="mb-3">
                        <i class="bi bi-person-check"></i>
                        최근 가입 회원 (<?= count($recentMembers) ?>)
                    </h5>
                    
                    <?php if (empty($recentMembers)): ?>
                        <div class="text-center py-4 text-muted">
                            최근 가입한 회원이 없습니다.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>회사명</th>
                                        <th>CEO</th>
                                        <th>가입일</th>
                                        <th>상태</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentMembers as $member): ?>
                                    <tr onclick="viewMember(<?= $member['id'] ?>)" style="cursor: pointer;">
                                        <td><?= htmlspecialchars($member['company_name']) ?></td>
                                        <td><?= htmlspecialchars($member['ceo_name']) ?></td>
                                        <td><?= date('Y-m-d', strtotime($member['created_at'])) ?></td>
                                        <td>
                                            <span class="status-badge status-<?= strtolower($member['status']) ?>">
                                                <?= $member['status'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="/admin/ceo-club/members" class="btn btn-outline-primary">
                                전체 회원 보기
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- 인기 정책 매칭 -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="content-card">
                    <h5 class="mb-3">
                        <i class="bi bi-trophy"></i>
                        인기 정책 매칭 TOP 10
                    </h5>
                    
                    <?php if (empty($topMatchedPolicies)): ?>
                        <div class="text-center py-4 text-muted">
                            매칭 데이터가 없습니다.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>정책명</th>
                                        <th>기관</th>
                                        <th>매칭 횟수</th>
                                        <th>평균 점수</th>
                                        <th>신청 수</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topMatchedPolicies as $i => $policy): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= htmlspecialchars($policy['title']) ?></td>
                                        <td><?= htmlspecialchars($policy['agency_name']) ?></td>
                                        <td><span class="badge bg-primary"><?= $policy['match_count'] ?></span></td>
                                        <td><span class="badge bg-success"><?= round($policy['avg_score'], 1) ?></span></td>
                                        <td><span class="badge bg-info"><?= $policy['application_count'] ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- 빠른 링크 -->
        <div class="row mt-4 mb-5">
            <div class="col-12">
                <div class="content-card">
                    <h5 class="mb-3">
                        <i class="bi bi-link-45deg"></i>
                        빠른 링크
                    </h5>
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="/admin/ceo-club/members" class="btn btn-outline-primary w-100">
                                <i class="bi bi-people"></i> 회원 관리
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="/admin/ceo-club/applications" class="btn btn-outline-warning w-100">
                                <i class="bi bi-file-earmark-check"></i> 신청 검토
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="/admin/ceo-club/documents" class="btn btn-outline-info w-100">
                                <i class="bi bi-file-earmark-text"></i> 문서 관리
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="/admin/ceo-club/statistics" class="btn btn-outline-success w-100">
                                <i class="bi bi-graph-up"></i> 상세 통계
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function reviewApplication(id, action) {
            const actionText = action === 'approve' ? '승인' : '거절';
            
            if (!confirm(`이 신청을 ${actionText}하시겠습니까?`)) {
                return;
            }
            
            fetch(`/api/admin/ceo-club/applications/${id}/review`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ action: action })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`신청이 ${actionText}되었습니다.`);
                    location.reload();
                } else {
                    alert('오류: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('처리 중 오류가 발생했습니다.');
            });
        }
        
        function viewApplication(id) {
            window.location.href = `/admin/ceo-club/applications/${id}`;
        }
        
        function viewMember(id) {
            window.location.href = `/admin/ceo-club/members/${id}`;
        }
    </script>
</body>
</html>
