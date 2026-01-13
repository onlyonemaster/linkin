<?php
/**
 * CEO 클럽 - 신청 승인 대기 페이지
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-05
 * @version 1.0
 */
?>

<style>
    .pending-container {
        max-width: 800px;
        margin: 100px auto;
        padding: 40px;
        text-align: center;
    }
    
    .pending-icon {
        font-size: 80px;
        color: #FFA500;
        margin-bottom: 30px;
    }
    
    .pending-title {
        font-size: 2rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 20px;
    }
    
    .pending-message {
        font-size: 1.1rem;
        color: #666;
        margin-bottom: 30px;
        line-height: 1.8;
    }
    
    .application-info {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 30px;
        margin: 30px 0;
        text-align: left;
    }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 15px 0;
        border-bottom: 1px solid #dee2e6;
    }
    
    .info-row:last-child {
        border-bottom: none;
    }
    
    .info-label {
        font-weight: 600;
        color: #495057;
    }
    
    .info-value {
        color: #212529;
    }
    
    .status-badge {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
        background: #fff3cd;
        color: #856404;
    }
</style>

<div class="pending-container">
    <div class="pending-icon">
        <i class="bi bi-clock-history"></i>
    </div>
    
    <h1 class="pending-title">신청이 접수되었습니다</h1>
    
    <p class="pending-message">
        CEO 클럽 회원 신청이 성공적으로 접수되었습니다.<br>
        관리자 검토 후 승인 결과를 이메일로 안내해드리겠습니다.<br>
        <strong>일반적으로 1-2 영업일 이내에 처리됩니다.</strong>
    </p>
    
    <div class="application-info">
        <h4 class="mb-4"><i class="bi bi-file-text"></i> 신청 정보</h4>
        
        <div class="info-row">
            <span class="info-label">신청 상태</span>
            <span class="info-value">
                <span class="status-badge">
                    <i class="bi bi-hourglass-split"></i> 승인 대기중
                </span>
            </span>
        </div>
        
        <?php if (isset($application['created_at'])): ?>
        <div class="info-row">
            <span class="info-label">신청 일시</span>
            <span class="info-value"><?= date('Y년 m월 d일 H:i', strtotime($application['created_at'])) ?></span>
        </div>
        <?php endif; ?>
        
        <?php if (isset($application['company_name'])): ?>
        <div class="info-row">
            <span class="info-label">회사명</span>
            <span class="info-value"><?= htmlspecialchars($application['company_name']) ?></span>
        </div>
        <?php endif; ?>
        
        <?php if (isset($application['industry'])): ?>
        <div class="info-row">
            <span class="info-label">산업 분야</span>
            <span class="info-value"><?= htmlspecialchars($application['industry']) ?></span>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="alert alert-info mt-4">
        <i class="bi bi-info-circle"></i>
        <strong>안내사항</strong><br>
        승인 완료 후 CEO 클럽의 모든 서비스를 이용하실 수 있습니다.<br>
        • AI 정책 매칭<br>
        • 맞춤형 일일/주간 브리핑<br>
        • AI 비서 서비스<br>
        • CEO 네트워킹 및 협업 프로젝트
    </div>
    
    <div class="mt-5">
        <a href="/ceo-club" class="btn btn-primary btn-lg">
            <i class="bi bi-house"></i> CEO 클럽 홈으로
        </a>
        <a href="/ceo-club/about" class="btn btn-outline-secondary btn-lg ms-2">
            <i class="bi bi-info-circle"></i> CEO 클럽 소개
        </a>
    </div>
</div>
