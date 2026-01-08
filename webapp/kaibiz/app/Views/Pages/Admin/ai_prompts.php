<style>
    .prompt-card {
        transition: all 0.3s ease;
        border-left: 4px solid #6c757d;
    }
    .prompt-card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    .prompt-card.chatbot { border-left-color: #0d6efd; }
    .prompt-card.signup_assistant { border-left-color: #198754; }
    .prompt-card.policy_analysis { border-left-color: #ffc107; }
    .prompt-card.business_matching { border-left-color: #dc3545; }
    .prompt-card.copilot { border-left-color: #6f42c1; }
    .prompt-content {
        max-height: 150px;
        overflow-y: auto;
        background-color: #f8f9fa;
        padding: 10px;
        border-radius: 5px;
        font-family: 'Courier New', monospace;
        font-size: 0.9em;
        white-space: pre-wrap;
        color: #212529;
    }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-robot text-primary"></i> AI 프롬프트 관리
        </h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPromptModal">
            <i class="bi bi-plus-circle"></i> 새 프롬프트 추가
        </button>
    </div>

    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> 
        <strong>정보:</strong> AI 프롬프트는 시스템의 AI 응답 품질과 특성을 결정합니다. 
        신중하게 수정하시고, 변경 후 충분히 테스트하세요.
    </div>

    <!-- 프롬프트 목록 -->
    <div class="row">
        <?php if (!empty($prompts)): ?>
            <?php foreach ($prompts as $key => $prompt): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card prompt-card <?= htmlspecialchars($key) ?> border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <?php
                            $names = [
                                'chatbot' => '💬 AI 챗봇',
                                'signup_assistant' => '👤 회원가입 어시스턴트',
                                'policy_analysis' => '📋 정책사업 분석',
                                'business_matching' => '🤝 비즈니스 매칭',
                                'copilot' => '🚀 관리자 코파일럿'
                            ];
                            echo $names[$key] ?? ucfirst($key);
                            ?>
                        </h6>
                        <span class="badge bg-secondary"><?= htmlspecialchars($key) ?></span>
                    </div>
                    <div class="card-body">
                        <div class="prompt-content mb-3"><?= htmlspecialchars($prompt) ?></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                길이: <?= strlen($prompt) ?> 자
                            </small>
                            <div>
                                <button class="btn btn-sm btn-outline-primary edit-prompt" 
                                        data-key="<?= htmlspecialchars($key) ?>"
                                        data-prompt="<?= htmlspecialchars($prompt, ENT_QUOTES) ?>">
                                    <i class="bi bi-pencil"></i> 수정
                                </button>
                                <button class="btn btn-sm btn-outline-success test-prompt" 
                                        data-key="<?= htmlspecialchars($key) ?>">
                                    <i class="bi bi-play-circle"></i> 테스트
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
        <div class="col-12">
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> 프롬프트가 설정되지 않았습니다.
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- 사용 가이드 -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold"><i class="bi bi-book text-primary"></i> 프롬프트 작성 가이드</h5>
        </div>
        <div class="card-body">
            <h6 class="fw-bold">각 프롬프트의 역할:</h6>
            <ul>
                <li><strong>AI 챗봇 (chatbot):</strong> 사용자와의 일반 대화 시 사용되는 기본 성격 및 역할 정의</li>
                <li><strong>회원가입 어시스턴트 (signup_assistant):</strong> 회원가입 과정에서 사용자 질문에 답변</li>
                <li><strong>정책사업 분석 (policy_analysis):</strong> 정책사업 신청서를 분석하고 평가</li>
                <li><strong>비즈니스 매칭 (business_matching):</strong> 프로젝트와 제안자의 매칭도를 분석</li>
                <li><strong>관리자 코파일럿 (copilot):</strong> 관리자의 의사결정을 지원하는 AI 어시스턴트</li>
            </ul>
            
            <h6 class="fw-bold mt-3">작성 팁:</h6>
            <ul>
                <li>명확하고 구체적인 역할과 목표를 정의하세요</li>
                <li>응답 톤과 스타일을 명시하세요 (예: 친절함, 전문성)</li>
                <li>제한사항이나 주의사항을 명확히 하세요</li>
                <li>예시를 포함하면 더 일관된 응답을 얻을 수 있습니다</li>
                <li>너무 길면 토큰 비용이 증가하니 적절한 길이를 유지하세요</li>
            </ul>
        </div>
    </div>
</div>

<!-- 프롬프트 수정 모달 -->
<div class="modal fade" id="editPromptModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">프롬프트 수정</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit-prompt-key">
                <div class="mb-3">
                    <label class="form-label fw-bold">프롬프트 키</label>
                    <input type="text" class="form-control" id="edit-prompt-key-display" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">프롬프트 내용</label>
                    <textarea class="form-control" id="edit-prompt-content" rows="10" 
                              style="font-family: 'Courier New', monospace;"></textarea>
                    <small class="text-muted">현재 길이: <span id="prompt-length">0</span> 자</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                <button type="button" class="btn btn-primary" id="save-prompt">저장</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // 프롬프트 수정 버튼 클릭
    $('.edit-prompt').on('click', function() {
        const key = $(this).data('key');
        const prompt = $(this).data('prompt');
        
        $('#edit-prompt-key').val(key);
        $('#edit-prompt-key-display').val(key);
        $('#edit-prompt-content').val(prompt);
        $('#prompt-length').text(prompt.length);
        
        new bootstrap.Modal(document.getElementById('editPromptModal')).show();
    });
    
    // 프롬프트 길이 실시간 업데이트
    $('#edit-prompt-content').on('input', function() {
        $('#prompt-length').text($(this).val().length);
    });
    
    // 프롬프트 저장
    $('#save-prompt').on('click', function() {
        const key = $('#edit-prompt-key').val();
        const content = $('#edit-prompt-content').val();
        
        if (!content.trim()) {
            alert('프롬프트 내용을 입력해주세요.');
            return;
        }
        
        // TODO: 실제 구현 시 API를 통해 저장
        alert('프롬프트 저장 기능은 곧 구현됩니다.\n\n' +
              '키: ' + key + '\n' +
              '길이: ' + content.length + ' 자');
        
        // 임시: 모달 닫기
        bootstrap.Modal.getInstance(document.getElementById('editPromptModal')).hide();
    });
    
    // 프롬프트 테스트
    $('.test-prompt').on('click', function() {
        const key = $(this).data('key');
        
        // TODO: 실제 구현 시 테스트 인터페이스로 이동
        alert('프롬프트 테스트 기능은 곧 구현됩니다.\n\n' +
              '테스트할 프롬프트: ' + key);
    });
});
</script>
