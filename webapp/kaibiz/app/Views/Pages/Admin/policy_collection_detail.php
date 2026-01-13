<?php
/**
 * 수집 데이터 상세 페이지
 */
?>
<div class="container-fluid py-4">
    <!-- 헤더 -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-white mb-0">수집 데이터 상세</h2>
            <p class="text-muted mb-0">자동 수집된 정책사업 원본 데이터</p>
        </div>
        <a href="/admin/policy-collection" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> 목록으로
        </a>
    </div>

    <!-- 기본 정보 -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-transparent border-secondary">
                    <h5 class="mb-0 text-white">기본 정보</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">ID</label>
                            <div class="text-white"><?= $data['id'] ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">상태</label>
                            <div>
                                <?php
                                $badges = [
                                    'pending' => '<span class="badge bg-secondary">대기</span>',
                                    'analyzing' => '<span class="badge bg-info">분석중</span>',
                                    'analyzed' => '<span class="badge bg-success">분석완료</span>',
                                    'approved' => '<span class="badge bg-primary">승인</span>',
                                    'rejected' => '<span class="badge bg-danger">거절</span>',
                                    'duplicate' => '<span class="badge bg-warning">중복</span>',
                                ];
                                echo $badges[$data['status']] ?? '<span class="badge bg-dark">알수없음</span>';
                                ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">소스</label>
                            <div class="text-white"><?= htmlspecialchars($data['source_name'] ?? '알 수 없음') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">수집 시간</label>
                            <div class="text-white"><?= date('Y-m-d H:i:s', strtotime($data['collected_at'])) ?></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">제목</label>
                        <div class="text-white fs-5"><?= htmlspecialchars($data['title']) ?></div>
                    </div>

                    <?php if (!empty($data['original_url'])): ?>
                    <div class="mb-3">
                        <label class="text-muted small">원문 URL</label>
                        <div>
                            <a href="<?= htmlspecialchars($data['original_url']) ?>" target="_blank" class="text-primary">
                                <?= htmlspecialchars($data['original_url']) ?>
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 수집정보요약 -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-transparent border-secondary d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-file-text"></i> 수집정보요약
                    </h5>
                    <button type="button" class="btn btn-sm btn-outline-info" onclick="showOriginalContent()">
                        <i class="bi bi-file-earmark-text"></i> 내용원본보기
                    </button>
                </div>
                <div class="card-body">
                    <!-- AI 요약 -->
                    <div class="mb-3">
                        <label class="text-muted small d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-stars"></i> AI 요약 (100자 내외)</span>
                            <button type="button" class="btn btn-xs btn-outline-primary" onclick="generateAISummary(<?= $data['id'] ?>)">
                                <i class="bi bi-arrow-repeat"></i> 재생성
                            </button>
                        </label>
                        <div id="aiSummary" class="alert alert-info mb-0">
                            <?php
                            $content = $data['content'] ?? '';
                            // 간단한 요약 (실제로는 AI API 사용)
                            $summary = mb_substr(strip_tags($content), 0, 100) . '...';
                            echo htmlspecialchars($summary);
                            ?>
                        </div>
                    </div>

                    <!-- 추가 정보 -->
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleFullContent()">
                            <i class="bi bi-chevron-down"></i> 전체 내용 보기
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="extractKeywords()">
                            <i class="bi bi-tags"></i> 키워드 분석
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="downloadContent()">
                            <i class="bi bi-download"></i> 원본 다운로드
                        </button>
                    </div>

                    <!-- 전체 내용 (토글) -->
                    <div id="fullContent" class="mt-3" style="display: none;">
                        <hr class="border-secondary">
                        <label class="text-muted small">전체 내용</label>
                        <div class="text-white-50" style="white-space: pre-wrap; max-height: 400px; overflow-y: auto; font-size: 0.9rem;">
                            <?= htmlspecialchars($data['content'] ?? '내용 없음') ?>
                        </div>
                    </div>

                    <!-- 키워드 분석 결과 (토글) -->
                    <div id="keywordAnalysis" class="mt-3" style="display: none;">
                        <hr class="border-secondary">
                        <label class="text-muted small"><i class="bi bi-tags"></i> 추출된 키워드</label>
                        <div id="keywordsList" class="d-flex flex-wrap gap-2 mt-2">
                            <!-- JavaScript로 동적 생성 -->
                        </div>
                    </div>

                    <!-- HTML 원본 -->
                    <?php if (!empty($data['html'])): ?>
                    <div class="mt-3">
                        <hr class="border-secondary">
                        <label class="text-muted small"><i class="bi bi-filetype-html"></i> HTML 원본</label>
                        <pre class="bg-black p-3 rounded text-white-50" style="max-height: 300px; overflow-y: auto; font-size: 0.85rem;"><code><?= htmlspecialchars($data['html']) ?></code></pre>
                    </div>
                    <?php endif; ?>

                    <!-- Metadata (JSON) -->
                    <?php if (!empty($data['metadata'])): ?>
                    <div class="mt-3">
                        <hr class="border-secondary">
                        <label class="text-muted small"><i class="bi bi-file-code"></i> 메타데이터 (JSON)</label>
                        <pre class="bg-black p-3 rounded text-white-50" style="max-height: 300px; overflow-y: auto; font-size: 0.85rem;"><code><?= htmlspecialchars($data['metadata']) ?></code></pre>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 원본 내용 모달 -->
    <div class="modal fade" id="originalContentModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content bg-dark text-white">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">
                        <i class="bi bi-file-earmark-text"></i> 내용 원본
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-info" onclick="adjustTextSize('increase')">
                                <i class="bi bi-zoom-in"></i> 크게
                            </button>
                            <button type="button" class="btn btn-outline-info" onclick="adjustTextSize('decrease')">
                                <i class="bi bi-zoom-out"></i> 작게
                            </button>
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-success" onclick="copyToClipboard()">
                                <i class="bi bi-clipboard"></i> 복사
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="downloadAsText()">
                                <i class="bi bi-download"></i> 다운로드
                            </button>
                        </div>
                    </div>
                    <div id="modalContent" class="text-white" style="white-space: pre-wrap; font-size: 1rem; line-height: 1.6;">
                        <?= htmlspecialchars($data['content'] ?? '내용 없음') ?>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <span class="text-muted small me-auto">
                        <i class="bi bi-info-circle"></i> 총 <?= mb_strlen($data['content'] ?? '') ?>자
                    </span>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">닫기</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // 원본 내용 모달 표시
    function showOriginalContent() {
        const modal = new bootstrap.Modal(document.getElementById('originalContentModal'));
        modal.show();
    }

    // 전체 내용 토글
    function toggleFullContent() {
        const content = document.getElementById('fullContent');
        const btn = event.target.closest('button');
        
        if (content.style.display === 'none') {
            content.style.display = 'block';
            btn.innerHTML = '<i class="bi bi-chevron-up"></i> 전체 내용 숨기기';
        } else {
            content.style.display = 'none';
            btn.innerHTML = '<i class="bi bi-chevron-down"></i> 전체 내용 보기';
        }
    }

    // 키워드 분석
    function extractKeywords() {
        const analysis = document.getElementById('keywordAnalysis');
        const list = document.getElementById('keywordsList');
        const btn = event.target.closest('button');
        
        if (analysis.style.display === 'none') {
            // 키워드 추출 (간단한 구현)
            const content = <?= json_encode($data['content'] ?? '') ?>;
            const keywords = ['AI', '인공지능', '스타트업', '지원', '사업', '기술', '혁신', '개발'];
            
            list.innerHTML = '';
            keywords.forEach(keyword => {
                if (content.includes(keyword)) {
                    const count = (content.match(new RegExp(keyword, 'g')) || []).length;
                    const badge = document.createElement('span');
                    badge.className = 'badge bg-primary';
                    badge.innerHTML = `${keyword} <span class="badge bg-light text-dark">${count}</span>`;
                    list.appendChild(badge);
                }
            });
            
            analysis.style.display = 'block';
            btn.innerHTML = '<i class="bi bi-tags"></i> 키워드 숨기기';
        } else {
            analysis.style.display = 'none';
            btn.innerHTML = '<i class="bi bi-tags"></i> 키워드 분석';
        }
    }

    // AI 요약 재생성
    function generateAISummary(dataId) {
        const summaryEl = document.getElementById('aiSummary');
        const btn = event.target.closest('button');
        
        // 로딩 표시
        const originalHTML = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> 생성 중...';
        summaryEl.innerHTML = '<i class="bi bi-hourglass-split"></i> AI가 요약을 생성하고 있습니다...';
        
        // API 호출
        fetch(`/admin/api/policy-collection/${dataId}/summarize`, {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                summaryEl.innerHTML = data.summary;
            } else {
                summaryEl.innerHTML = '<span class="text-danger">요약 생성 실패: ' + data.message + '</span>';
            }
        })
        .catch(error => {
            summaryEl.innerHTML = '<span class="text-danger">요약 생성 중 오류 발생</span>';
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalHTML;
        });
    }

    // 텍스트 크기 조절
    let currentFontSize = 1;
    function adjustTextSize(action) {
        const content = document.getElementById('modalContent');
        
        if (action === 'increase') {
            currentFontSize += 0.1;
        } else if (action === 'decrease' && currentFontSize > 0.5) {
            currentFontSize -= 0.1;
        }
        
        content.style.fontSize = currentFontSize + 'rem';
    }

    // 클립보드 복사
    function copyToClipboard() {
        const content = document.getElementById('modalContent').textContent;
        navigator.clipboard.writeText(content).then(() => {
            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check"></i> 복사됨';
            setTimeout(() => {
                btn.innerHTML = originalHTML;
            }, 2000);
        });
    }

    // 텍스트 파일로 다운로드
    function downloadAsText() {
        const content = <?= json_encode($data['content'] ?? '') ?>;
        const title = <?= json_encode($data['title'] ?? 'content') ?>;
        const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `${title}.txt`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    // 원본 다운로드 (버튼용)
    function downloadContent() {
        downloadAsText();
    }
    </script>

    <!-- AI 분석 결과 -->
    <?php if ($analysis): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-dark border-success">
                <div class="card-header bg-transparent border-success">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-robot"></i> AI 분석 결과
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="text-muted small">관련성</label>
                            <div>
                                <?php if ($analysis['is_relevant']): ?>
                                    <span class="badge bg-success">관련 있음</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">관련 없음</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">관련성 점수</label>
                            <div class="text-white"><?= $analysis['relevance_score'] ?? 0 ?>점</div>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">분석 시간</label>
                            <div class="text-white"><?= date('Y-m-d H:i:s', strtotime($analysis['analyzed_at'])) ?></div>
                        </div>
                    </div>

                    <?php if (!empty($analysis['analysis_result'])): ?>
                    <div class="mb-3">
                        <label class="text-muted small">분석 내용</label>
                        <div class="text-white" style="white-space: pre-wrap;"><?= htmlspecialchars($analysis['analysis_result']) ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($analysis['reason'])): ?>
                    <div class="mb-3">
                        <label class="text-muted small">판단 근거</label>
                        <div class="text-white" style="white-space: pre-wrap;"><?= htmlspecialchars($analysis['reason']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 작업 버튼 -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-transparent border-secondary">
                    <h5 class="mb-0 text-white">작업</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-2 flex-wrap">
                        <?php if ($data['status'] === 'pending'): ?>
                            <button type="button" class="btn btn-primary" onclick="analyzeData(<?= $data['id'] ?>)">
                                <i class="bi bi-robot"></i> AI 분석 실행
                            </button>
                            <button type="button" class="btn btn-success" onclick="changeStatus(<?= $data['id'] ?>, 'approved')">
                                <i class="bi bi-check-circle"></i> 승인
                            </button>
                            <button type="button" class="btn btn-warning" onclick="changeStatus(<?= $data['id'] ?>, 'duplicate')">
                                <i class="bi bi-files"></i> 중복 처리
                            </button>
                            <button type="button" class="btn btn-danger" onclick="deleteData(<?= $data['id'] ?>)">
                                <i class="bi bi-trash"></i> 삭제
                            </button>
                        <?php elseif ($data['status'] === 'analyzed'): ?>
                            <button type="button" class="btn btn-success" onclick="changeStatus(<?= $data['id'] ?>, 'approved')">
                                <i class="bi bi-check-circle"></i> 승인
                            </button>
                            <button type="button" class="btn btn-danger" onclick="changeStatus(<?= $data['id'] ?>, 'rejected')">
                                <i class="bi bi-x-circle"></i> 거절
                            </button>
                        <?php endif; ?>
                        
                        <a href="/admin/policy-collection" class="btn btn-outline-secondary ms-auto">
                            <i class="bi bi-arrow-left"></i> 목록으로
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function analyzeData(id) {
    if (!confirm('AI 분석을 실행하시겠습니까?')) {
        return;
    }

    fetch(`/admin/policy-collection/${id}/analyze`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'AI 분석이 시작되었습니다.');
            location.reload();
        } else {
            alert(data.message || 'AI 분석 실행에 실패했습니다.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('오류가 발생했습니다.');
    });
}

function changeStatus(id, status) {
    const messages = {
        'approved': '승인',
        'rejected': '거절',
        'duplicate': '중복 처리'
    };
    
    if (!confirm(`${messages[status]}하시겠습니까?`)) {
        return;
    }

    fetch(`/admin/policy-collection/${id}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message || '상태가 변경되었습니다.');
            location.reload();
        } else {
            alert(data.message || '상태 변경에 실패했습니다.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('오류가 발생했습니다.');
    });
}

function deleteData(id) {
    if (!confirm('정말 삭제하시겠습니까? 이 작업은 되돌릴 수 없습니다.')) {
        return;
    }

    fetch(`/admin/policy-collection/${id}/delete`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message || '삭제되었습니다.');
            location.href = '/admin/policy-collection';
        } else {
            alert(data.message || '삭제에 실패했습니다.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('오류가 발생했습니다.');
    });
}
</script>
