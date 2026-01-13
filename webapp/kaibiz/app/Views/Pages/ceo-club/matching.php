<?php
/**
 * CEO 클럽 - 정책 매칭 페이지
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 2.0 - 레이아웃 시스템 통합
 */
?>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .matching-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
    }
    
    .matching-header {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    
    .matching-score {
        font-size: 3rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .filters-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .policy-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .policy-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    .match-score-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .score-high {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }
    
    .score-medium {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }
    
    .score-low {
        background: linear-gradient(135deg, #a8c0ff 0%, #3f2b96 100%);
        color: white;
    }
    
    .match-reason-tag {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 50px;
        font-size: 0.875rem;
        margin: 0.25rem;
        font-weight: 600;
    }
    
    .urgency-badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .urgency-high {
        background: #ff6b6b;
        color: white;
        animation: pulse 2s infinite;
    }
    
    .urgency-medium {
        background: #ffa502;
        color: white;
    }
    
    .urgency-low {
        background: #2ecc71;
        color: white;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }
    
    .loading-skeleton {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
        border-radius: 10px;
        height: 150px;
    }
    
    @keyframes loading {
        0% {
            background-position: 200% 0;
        }
        100% {
            background-position: -200% 0;
        }
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    
    .empty-state-icon {
        font-size: 5rem;
        color: #ddd;
        margin-bottom: 1rem;
    }
</style>

<div class="matching-container">
    <!-- 헤더 -->
    <div class="matching-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-2">
                    <i class="bi bi-stars"></i>
                    AI 정책 매칭
                </h1>
                <p class="text-muted mb-0">
                    귀사의 프로필과 관심사를 바탕으로 AI가 분석한 맞춤형 정책사업입니다.
                </p>
            </div>
            <div class="col-md-4 text-end">
                <div class="matching-score" id="overallScore">
                    ...
                </div>
                <small class="text-muted">평균 매칭 점수</small>
            </div>
        </div>
    </div>
    
    <!-- 필터 -->
    <div class="filters-card">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">매칭 점수</label>
                <select class="form-select" id="filterScore">
                    <option value="">전체</option>
                    <option value="high">높음 (80점 이상)</option>
                    <option value="medium">중간 (60-79점)</option>
                    <option value="low">낮음 (60점 미만)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">긴급도</label>
                <select class="form-select" id="filterUrgency">
                    <option value="">전체</option>
                    <option value="high">긴급 (7일 이내 마감)</option>
                    <option value="medium">보통 (30일 이내)</option>
                    <option value="low">여유 (30일 이상)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">정책 분야</label>
                <select class="form-select" id="filterCategory">
                    <option value="">전체</option>
                    <option value="AI">AI/빅데이터</option>
                    <option value="R&D">R&D/기술개발</option>
                    <option value="startup">창업/벤처</option>
                    <option value="export">수출/글로벌</option>
                    <option value="finance">자금/투자</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">정렬</label>
                <select class="form-select" id="sortBy">
                    <option value="score">매칭 점수순</option>
                    <option value="deadline">마감일순</option>
                    <option value="latest">최신순</option>
                </select>
            </div>
        </div>
        <div class="mt-3 text-end">
            <button class="btn btn-outline-secondary" id="resetFilters">
                <i class="bi bi-arrow-clockwise"></i>
                필터 초기화
            </button>
            <button class="btn btn-primary" id="applyFilters">
                <i class="bi bi-funnel"></i>
                필터 적용
            </button>
        </div>
    </div>
    
    <!-- 정책 목록 -->
    <div id="policyList">
        <!-- 로딩 스켈레톤 -->
        <div class="loading-skeleton"></div>
        <div class="loading-skeleton mt-3"></div>
        <div class="loading-skeleton mt-3"></div>
    </div>
    
    <!-- 더보기 버튼 -->
    <div class="text-center mt-4" id="loadMoreContainer" style="display: none;">
        <button class="btn btn-lg btn-outline-primary" id="loadMore">
            <i class="bi bi-arrow-down-circle"></i>
            더 많은 정책 보기
        </button>
    </div>
</div>

<script>
    let currentPage = 1;
    let hasMore = true;
    let currentFilters = {};
    
    // 페이지 로드 시 정책 목록 가져오기
    document.addEventListener('DOMContentLoaded', function() {
        loadPolicies();
        
        // 필터 적용 버튼
        document.getElementById('applyFilters').addEventListener('click', function() {
            currentPage = 1;
            currentFilters = {
                score: document.getElementById('filterScore').value,
                urgency: document.getElementById('filterUrgency').value,
                category: document.getElementById('filterCategory').value,
                sort: document.getElementById('sortBy').value
            };
            loadPolicies(true);
        });
        
        // 필터 초기화
        document.getElementById('resetFilters').addEventListener('click', function() {
            document.getElementById('filterScore').value = '';
            document.getElementById('filterUrgency').value = '';
            document.getElementById('filterCategory').value = '';
            document.getElementById('sortBy').value = 'score';
            currentFilters = {};
            currentPage = 1;
            loadPolicies(true);
        });
        
        // 더보기
        document.getElementById('loadMore').addEventListener('click', function() {
            currentPage++;
            loadPolicies(false);
        });
    });
    
    function loadPolicies(reset = false) {
        const params = new URLSearchParams({
            page: currentPage,
            ...currentFilters
        });
        
        fetch(`/api/ceo-club/policy-matching?${params.toString()}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderPolicies(data.data.policies, reset);
                    updateOverallScore(data.data.overall_score);
                    hasMore = data.data.has_more;
                    
                    if (hasMore) {
                        document.getElementById('loadMoreContainer').style.display = 'block';
                    } else {
                        document.getElementById('loadMoreContainer').style.display = 'none';
                    }
                } else {
                    showError(data.message);
                }
            })
            .catch(error => {
                console.error('Error loading policies:', error);
                showError('정책 목록을 불러오는 중 오류가 발생했습니다.');
            });
    }
    
    function renderPolicies(policies, reset = false) {
        const container = document.getElementById('policyList');
        
        if (reset) {
            container.innerHTML = '';
        }
        
        if (policies.length === 0 && reset) {
            container.innerHTML = `
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-inbox"></i>
                    </div>
                    <h3>매칭된 정책이 없습니다</h3>
                    <p class="text-muted">
                        관심사를 업데이트하거나 프로필을 보완하면<br>
                        더 많은 정책이 매칭될 수 있습니다.
                    </p>
                    <a href="/ceo-club/profile" class="btn btn-primary mt-3">
                        프로필 업데이트하기
                    </a>
                </div>
            `;
            return;
        }
        
        policies.forEach(policy => {
            const card = createPolicyCard(policy);
            container.appendChild(card);
        });
    }
    
    function createPolicyCard(policy) {
        const card = document.createElement('div');
        card.className = 'policy-card position-relative';
        
        const scoreClass = policy.matching_score >= 80 ? 'score-high' : 
                         policy.matching_score >= 60 ? 'score-medium' : 'score-low';
        
        const urgencyClass = policy.urgency === 'high' ? 'urgency-high' :
                           policy.urgency === 'medium' ? 'urgency-medium' : 'urgency-low';
        
        const urgencyText = policy.urgency === 'high' ? '🔥 긴급' :
                          policy.urgency === 'medium' ? '⚠️ 보통' : '✅ 여유';
        
        card.innerHTML = `
            <div class="match-score-badge ${scoreClass}">
                <div style="font-size: 1.5rem;">${Math.round(policy.matching_score)}</div>
                <small style="font-size: 0.7rem;">매칭점수</small>
            </div>
            
            <div class="row">
                <div class="col-md-10">
                    <div class="d-flex align-items-center mb-3">
                        <span class="urgency-badge ${urgencyClass} me-2">
                            ${urgencyText}
                        </span>
                        <span class="badge bg-secondary me-2">${policy.agency_name}</span>
                        <span class="badge bg-info">${policy.business_type}</span>
                    </div>
                    
                    <h4 class="mb-3">${policy.title}</h4>
                    
                    <p class="text-muted mb-3">${policy.summary}</p>
                    
                    <div class="mb-3">
                        <strong><i class="bi bi-lightbulb-fill text-warning"></i> 매칭 이유:</strong>
                        <div class="mt-2">
                            ${policy.match_reasons.map(reason => `
                                <span class="match-reason-tag">${reason}</span>
                            `).join('')}
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar-event"></i>
                                신청기간: ${policy.application_period || '상시'}
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-cash-stack"></i>
                                지원규모: ${policy.support_amount || '협의'}
                            </small>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="/ceo-club/policy/${policy.policy_id}" class="btn btn-primary">
                            <i class="bi bi-eye"></i>
                            상세보기
                        </a>
                        <button class="btn btn-outline-primary" onclick="savePolicyBookmark(${policy.policy_id})">
                            <i class="bi bi-bookmark"></i>
                            북마크
                        </button>
                        <button class="btn btn-outline-success" onclick="applyPolicy(${policy.policy_id})">
                            <i class="bi bi-send"></i>
                            신청하기
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        return card;
    }
    
    function updateOverallScore(score) {
        const scoreElement = document.getElementById('overallScore');
        scoreElement.textContent = Math.round(score);
        
        // 애니메이션 효과
        scoreElement.style.transform = 'scale(1.2)';
        setTimeout(() => {
            scoreElement.style.transform = 'scale(1)';
        }, 300);
    }
    
    function savePolicyBookmark(policyId) {
        fetch('/api/ceo-club/bookmark', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ policy_id: policyId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('북마크에 저장되었습니다!');
            } else {
                alert('북마크 저장에 실패했습니다.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('오류가 발생했습니다.');
        });
    }
    
    function applyPolicy(policyId) {
        if (confirm('이 정책에 신청하시겠습니까?')) {
            window.location.href = `/ceo-club/policy/${policyId}/apply`;
        }
    }
    
    function showError(message) {
        const container = document.getElementById('policyList');
        container.innerHTML = `
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle"></i>
                ${message}
            </div>
        `;
    }
</script>
