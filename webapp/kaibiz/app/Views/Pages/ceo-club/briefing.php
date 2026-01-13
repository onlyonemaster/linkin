<?php
/**
 * CEO 클럽 - AI 브리핑 페이지
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 2.0 - 레이아웃 시스템 통합
 */

// 브리핑 데이터 (컨트롤러에서 전달)
$briefing = $briefing ?? null;
?>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .briefing-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
    }
    
    .briefing-header {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    
    .briefing-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .briefing-section {
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .briefing-section:last-child {
        border-bottom: none;
    }
</style>

<div class="briefing-container mt-4">
    <!-- 헤더 -->
    <div class="briefing-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-2">
                    <i class="bi bi-newspaper"></i>
                    AI 브리핑
                </h1>
                <p class="text-muted mb-0">
                    AI가 분석한 맞춤형 일일/주간 브리핑을 확인하세요
                </p>
            </div>
            <div class="col-md-4 text-end">
                <select class="form-select" id="briefingType" onchange="loadBriefing(this.value)">
                    <option value="daily">일일 브리핑</option>
                    <option value="weekly">주간 브리핑</option>
                    <option value="monthly">월간 브리핑</option>
                </select>
            </div>
        </div>
    </div>
    
    <!-- 브리핑 내용 -->
    <div class="briefing-card" id="briefingContent">
        <?php if ($briefing): ?>
            <div class="briefing-section">
                <h3><i class="bi bi-stars"></i> 주요 정책</h3>
                <p><?= htmlspecialchars($briefing['policy_summary'] ?? '최신 정책 정보가 준비 중입니다.') ?></p>
            </div>
            
            <div class="briefing-section">
                <h3><i class="bi bi-graph-up"></i> 산업 트렌드</h3>
                <p><?= htmlspecialchars($briefing['trend_analysis'] ?? '트렌드 분석이 준비 중입니다.') ?></p>
            </div>
            
            <div class="briefing-section">
                <h3><i class="bi bi-lightbulb"></i> 맞춤 추천</h3>
                <p><?= htmlspecialchars($briefing['recommendations'] ?? '맞춤 추천이 준비 중입니다.') ?></p>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-hourglass-split" style="font-size: 4rem; color: #ddd;"></i>
                <h3 class="mt-3">브리핑 준비 중</h3>
                <p class="text-muted">AI가 귀사를 위한 맞춤 브리핑을 준비하고 있습니다.</p>
                <button class="btn btn-primary mt-3" onclick="generateBriefing()">
                    <i class="bi bi-lightning-charge"></i>
                    즉시 생성하기
                </button>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- 이전 브리핑 목록 -->
    <div class="briefing-card">
        <h3 class="mb-3">
            <i class="bi bi-clock-history"></i>
            이전 브리핑
        </h3>
        <div class="list-group" id="previousBriefings">
            <div class="text-center text-muted py-3">
                <small>이전 브리핑이 없습니다</small>
            </div>
        </div>
    </div>
</div>

<script>
    function loadBriefing(type) {
        fetch(`/api/ceo-club/briefing?type=${type}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateBriefingContent(data.data);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('브리핑을 불러오는 중 오류가 발생했습니다.');
            });
    }
    
    function generateBriefing() {
        if (!confirm('새로운 브리핑을 생성하시겠습니까?')) return;
        
        fetch('/api/ceo-club/briefing/generate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('브리핑이 생성되었습니다!');
                location.reload();
            } else {
                alert('브리핑 생성에 실패했습니다.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('오류가 발생했습니다.');
        });
    }
    
    function updateBriefingContent(briefing) {
        const content = document.getElementById('briefingContent');
        content.innerHTML = `
            <div class="briefing-section">
                <h3><i class="bi bi-stars"></i> 주요 정책</h3>
                <p>${briefing.policy_summary}</p>
            </div>
            
            <div class="briefing-section">
                <h3><i class="bi bi-graph-up"></i> 산업 트렌드</h3>
                <p>${briefing.trend_analysis}</p>
            </div>
            
            <div class="briefing-section">
                <h3><i class="bi bi-lightbulb"></i> 맞춤 추천</h3>
                <p>${briefing.recommendations}</p>
            </div>
        `;
    }
</script>
