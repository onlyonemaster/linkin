<?php
/**
 * CEO 클럽 - 대시보드
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 2.0 - 레이아웃 시스템 통합
 */

// 대시보드 데이터 (컨트롤러에서 전달)
$stats = $stats ?? [];
$recentBriefings = $recentBriefings ?? [];
$matchedPolicies = $matchedPolicies ?? [];
?>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .dashboard-card {
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.2s;
        background: white;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #0d6efd;
    }
    
    .briefing-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 1rem;
    }
    
    .policy-match-card {
        border-left: 4px solid #0d6efd;
    }
</style>

<div class="container-fluid mt-4">
    <!-- 페이지 헤더 -->
    <div class="row mb-4">
        <div class="col">
            <h2 class="text-white">
                <i class="bi bi-speedometer2"></i>
                CEO 클럽 대시보드
            </h2>
            <p class="text-white-50">귀사의 활동과 맞춤 정보를 한눈에 확인하세요</p>
        </div>
    </div>
    
    <!-- 통계 카드 -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-file-earmark-text display-4 text-primary"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">업로드 문서</h6>
                        <div class="stat-number"><?= $stats['documents'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-bullseye display-4 text-success"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">매칭 정책</h6>
                        <div class="stat-number"><?= $stats['matched_policies'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-newspaper display-4 text-info"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">AI 브리핑</h6>
                        <div class="stat-number"><?= $stats['briefings'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-star-fill display-4 text-warning"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">매칭 점수</h6>
                        <div class="stat-number"><?= $stats['avg_score'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 주요 콘텐츠 -->
    <div class="row">
        <!-- 최신 브리핑 -->
        <div class="col-md-6">
            <div class="dashboard-card">
                <h4 class="mb-3">
                    <i class="bi bi-newspaper"></i>
                    최신 AI 브리핑
                </h4>
                <?php if (!empty($recentBriefings)): ?>
                    <?php foreach (array_slice($recentBriefings, 0, 3) as $briefing): ?>
                        <div class="briefing-card">
                            <h6 class="mb-1"><?= htmlspecialchars($briefing['title'] ?? 'AI 브리핑') ?></h6>
                            <small><?= htmlspecialchars($briefing['created_at'] ?? date('Y-m-d')) ?></small>
                            <p class="mb-0 mt-2 small"><?= htmlspecialchars(substr($briefing['summary'] ?? '', 0, 100)) ?>...</p>
                        </div>
                    <?php endforeach; ?>
                    <a href="/ceo-club/briefing" class="btn btn-outline-primary btn-sm mt-2">
                        전체 브리핑 보기
                    </a>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                        <p class="mt-2">아직 브리핑이 없습니다</p>
                        <a href="/ceo-club/briefing" class="btn btn-primary btn-sm">
                            브리핑 생성하기
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- 맞춤 정책 -->
        <div class="col-md-6">
            <div class="dashboard-card">
                <h4 class="mb-3">
                    <i class="bi bi-stars"></i>
                    맞춤 추천 정책
                </h4>
                <?php if (!empty($matchedPolicies)): ?>
                    <?php foreach (array_slice($matchedPolicies, 0, 3) as $policy): ?>
                        <div class="policy-match-card p-3 mb-2 bg-light rounded">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1"><?= htmlspecialchars($policy['title'] ?? '') ?></h6>
                                    <small class="text-muted"><?= htmlspecialchars($policy['agency_name'] ?? '') ?></small>
                                </div>
                                <span class="badge bg-primary"><?= $policy['matching_score'] ?? 0 ?>점</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <a href="/ceo-club/matching" class="btn btn-outline-primary btn-sm mt-2">
                        전체 매칭 보기
                    </a>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                        <p class="mt-2">매칭된 정책이 없습니다</p>
                        <a href="/ceo-club/profile" class="btn btn-primary btn-sm">
                            프로필 업데이트
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- 빠른 액션 -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="dashboard-card">
                <h4 class="mb-3">
                    <i class="bi bi-lightning"></i>
                    빠른 액션
                </h4>
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="/ceo-club/profile" class="btn btn-outline-primary w-100">
                            <i class="bi bi-person"></i>
                            프로필 수정
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/ceo-club/matching" class="btn btn-outline-primary w-100">
                            <i class="bi bi-bullseye"></i>
                            정책 매칭
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/ceo-club/briefing" class="btn btn-outline-primary w-100">
                            <i class="bi bi-newspaper"></i>
                            AI 브리핑
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/ceo-club/ai-assistant" class="btn btn-outline-primary w-100">
                            <i class="bi bi-robot"></i>
                            AI 비서
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
