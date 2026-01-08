<?php
/**
 * K-AIBA 관리자 - 시스템 설정
 * AI 자동 수집 시스템 설정
 */
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">⚙️ 시스템 설정</h2>
                    <p class="text-muted">AI 자동 수집 시스템 설정을 관리합니다</p>
                </div>
                <div>
                    <button type="button" class="btn btn-success" onclick="saveSettings()">
                        <i class="bi bi-save"></i> 저장
                    </button>
                </div>
            </div>
        </div>
    </div>

    <form id="settingsForm">
        <!-- 1. 기본 설정 -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-dark border-primary">
                    <div class="card-header bg-transparent border-primary">
                        <h5 class="mb-0 text-white">
                            <i class="bi bi-gear"></i> 1. 기본 설정
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- AI API 제공자 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">AI API 제공자 (우선순위)</label>
                                <select name="settings[ai_api_provider]" class="form-select bg-dark text-white border-secondary">
                                    <option value="deepseek" <?= ($settings['ai_api_provider']['setting_value'] ?? 'deepseek') === 'deepseek' ? 'selected' : '' ?>>DeepSeek (기본값)</option>
                                    <option value="openai" <?= ($settings['ai_api_provider']['setting_value'] ?? '') === 'openai' ? 'selected' : '' ?>>OpenAI (GPT-4, GPT-3.5)</option>
                                    <option value="claude" <?= ($settings['ai_api_provider']['setting_value'] ?? '') === 'claude' ? 'selected' : '' ?>>Anthropic (Claude)</option>
                                    <option value="gemini" <?= ($settings['ai_api_provider']['setting_value'] ?? '') === 'gemini' ? 'selected' : '' ?>>Google (Gemini)</option>
                                </select>
                                <small class="text-muted">첫 번째 제공자가 실패하면 자동으로 다음 순서로 시도합니다</small>
                            </div>

                            <!-- AI API 키 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">AI API 키</label>
                                <div class="input-group">
                                    <input type="password" name="settings[ai_api_key]" id="apiKeyInput"
                                           class="form-control bg-dark text-white border-secondary" 
                                           value="<?= htmlspecialchars($settings['ai_api_key']['setting_value'] ?? '') ?>"
                                           placeholder="sk-...">
                                    <button type="button" class="btn btn-outline-info" onclick="testApiKey()">
                                        <i class="bi bi-check-circle"></i> 테스트
                                    </button>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">API 키를 입력하세요 (비공개)</small>
                                    <small id="apiTestResult" class="text-muted"></small>
                                </div>
                            </div>

                            <!-- 수집 모드 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">수집 모드</label>
                                <select name="settings[collection_mode]" class="form-select bg-dark text-white border-secondary">
                                    <option value="auto" <?= ($settings['collection_mode']['setting_value'] ?? '') === 'auto' ? 'selected' : '' ?>>자동 (스케줄)</option>
                                    <option value="manual" <?= ($settings['collection_mode']['setting_value'] ?? '') === 'manual' ? 'selected' : '' ?>>수동 (버튼 클릭)</option>
                                </select>
                                <small class="text-muted">자동: 매일 지정된 시간에 수집, 수동: 버튼 클릭 시 수집</small>
                            </div>

                            <!-- 자동 수집 시간 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">자동 수집 시간</label>
                                <input type="time" name="settings[collection_time]" 
                                       class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($settings['collection_time']['setting_value'] ?? '02:00') ?>">
                                <small class="text-muted">매일 이 시간에 자동 수집 (자동 모드 시)</small>
                            </div>

                            <!-- 수집 개수 제한 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">한 번에 수집할 최대 개수</label>
                                <input type="number" name="settings[collection_limit]" 
                                       class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($settings['collection_limit']['setting_value'] ?? '50') ?>"
                                       min="10" max="500">
                                <small class="text-muted">10 ~ 500개 (권장: 50개)</small>
                            </div>

                            <!-- 수동 수집 버튼 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">수동 수집</label>
                                <button type="button" class="btn btn-warning w-100" onclick="runManualCollection()">
                                    <i class="bi bi-play-circle"></i> 지금 수집 시작
                                </button>
                                <small class="text-muted">즉시 수집을 시작합니다 (백그라운드 실행)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. AI 분석 설정 -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-dark border-success">
                    <div class="card-header bg-transparent border-success">
                        <h5 class="mb-0 text-white">
                            <i class="bi bi-cpu"></i> 2. AI 분석 설정
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- 자동 분석 활성화 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">수집 후 자동 AI 분석</label>
                                <select name="settings[auto_analysis]" class="form-select bg-dark text-white border-secondary">
                                    <option value="true" <?= ($settings['auto_analysis']['setting_value'] ?? '') === 'true' ? 'selected' : '' ?>>활성화</option>
                                    <option value="false" <?= ($settings['auto_analysis']['setting_value'] ?? '') === 'false' ? 'selected' : '' ?>>비활성화</option>
                                </select>
                                <small class="text-muted">수집 직후 자동으로 AI 분석을 실행합니다</small>
                            </div>

                            <!-- 분석 모델 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">AI 분석 모델 (우선순위)</label>
                                <select name="settings[analysis_model]" class="form-select bg-dark text-white border-secondary">
                                    <option value="deepseek-chat" <?= ($settings['analysis_model']['setting_value'] ?? 'deepseek-chat') === 'deepseek-chat' ? 'selected' : '' ?>>DeepSeek Chat (기본값, 저렴)</option>
                                    <option value="gpt-4" <?= ($settings['analysis_model']['setting_value'] ?? '') === 'gpt-4' ? 'selected' : '' ?>>GPT-4 (높은 정확도)</option>
                                    <option value="gpt-3.5-turbo" <?= ($settings['analysis_model']['setting_value'] ?? '') === 'gpt-3.5-turbo' ? 'selected' : '' ?>>GPT-3.5 Turbo (빠름)</option>
                                    <option value="claude-3" <?= ($settings['analysis_model']['setting_value'] ?? '') === 'claude-3' ? 'selected' : '' ?>>Claude 3</option>
                                    <option value="gemini-pro" <?= ($settings['analysis_model']['setting_value'] ?? '') === 'gemini-pro' ? 'selected' : '' ?>>Gemini Pro</option>
                                </select>
                                <small class="text-muted">첫 번째 모델이 실패하면 자동으로 다음 순서로 시도합니다</small>
                            </div>

                            <!-- 자동 승인 점수 -->
                            <div class="col-md-4">
                                <label class="form-label text-white">자동 승인 점수 임계값</label>
                                <input type="number" name="settings[auto_approve_threshold]" 
                                       class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($settings['auto_approve_threshold']['setting_value'] ?? '80') ?>"
                                       min="0" max="100">
                                <small class="text-muted">이 점수 이상이면 자동 승인 (0=비활성화)</small>
                            </div>

                            <!-- 일일 비용 제한 -->
                            <div class="col-md-4">
                                <label class="form-label text-white">일일 비용 제한 (USD)</label>
                                <input type="number" name="settings[daily_cost_limit]" 
                                       class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($settings['daily_cost_limit']['setting_value'] ?? '10') ?>"
                                       min="0" step="0.1">
                                <small class="text-muted">하루 최대 AI API 비용</small>
                            </div>

                            <!-- 월간 비용 제한 -->
                            <div class="col-md-4">
                                <label class="form-label text-white">월간 비용 제한 (USD)</label>
                                <input type="number" name="settings[monthly_cost_limit]" 
                                       class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($settings['monthly_cost_limit']['setting_value'] ?? '300') ?>"
                                       min="0" step="1">
                                <small class="text-muted">한 달 최대 AI API 비용</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. 필터링 설정 -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-dark border-warning">
                    <div class="card-header bg-transparent border-warning">
                        <h5 class="mb-0 text-white">
                            <i class="bi bi-funnel"></i> 3. 필터링 설정
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- 포함 키워드 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">포함할 키워드</label>
                                <textarea name="settings[include_keywords]" 
                                          class="form-control bg-dark text-white border-secondary" 
                                          rows="3"><?= htmlspecialchars($settings['include_keywords']['setting_value'] ?? '') ?></textarea>
                                <small class="text-muted">JSON 배열 형식 (예: ["AI", "인공지능", "스타트업"])</small>
                            </div>

                            <!-- 제외 키워드 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">제외할 키워드</label>
                                <textarea name="settings[exclude_keywords]" 
                                          class="form-control bg-dark text-white border-secondary" 
                                          rows="3"><?= htmlspecialchars($settings['exclude_keywords']['setting_value'] ?? '') ?></textarea>
                                <small class="text-muted">JSON 배열 형식 (예: ["폐업", "불법"])</small>
                            </div>

                            <!-- 최소 콘텐츠 길이 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">최소 콘텐츠 길이 (글자)</label>
                                <input type="number" name="settings[min_content_length]" 
                                       class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($settings['min_content_length']['setting_value'] ?? '50') ?>"
                                       min="0">
                                <small class="text-muted">이 길이보다 짧은 콘텐츠는 제외</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. 고급 설정 -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-dark border-info">
                    <div class="card-header bg-transparent border-info">
                        <h5 class="mb-0 text-white">
                            <i class="bi bi-sliders"></i> 4. 고급 설정
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- 재시도 횟수 -->
                            <div class="col-md-4">
                                <label class="form-label text-white">수집 실패 시 재시도 횟수</label>
                                <input type="number" name="settings[retry_count]" 
                                       class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($settings['retry_count']['setting_value'] ?? '3') ?>"
                                       min="0" max="10">
                                <small class="text-muted">0 ~ 10회</small>
                            </div>

                            <!-- 타임아웃 -->
                            <div class="col-md-4">
                                <label class="form-label text-white">타임아웃 (초)</label>
                                <input type="number" name="settings[timeout]" 
                                       class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($settings['timeout']['setting_value'] ?? '30') ?>"
                                       min="5" max="120">
                                <small class="text-muted">5 ~ 120초</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. 알림 설정 -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-dark border-secondary">
                    <div class="card-header bg-transparent border-secondary">
                        <h5 class="mb-0 text-white">
                            <i class="bi bi-bell"></i> 5. 알림 설정
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- 이메일 알림 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">이메일 알림 활성화</label>
                                <select name="settings[email_notification]" class="form-select bg-dark text-white border-secondary">
                                    <option value="true" <?= ($settings['email_notification']['setting_value'] ?? '') === 'true' ? 'selected' : '' ?>>활성화</option>
                                    <option value="false" <?= ($settings['email_notification']['setting_value'] ?? '') === 'false' ? 'selected' : '' ?>>비활성화</option>
                                </select>
                                <small class="text-muted">수집/분석 결과를 이메일로 받습니다</small>
                            </div>

                            <!-- 알림 이메일 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">알림 받을 이메일</label>
                                <input type="email" name="settings[notification_email]" 
                                       class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($settings['notification_email']['setting_value'] ?? '') ?>"
                                       placeholder="admin@kaiba.kiam.kr">
                                <small class="text-muted">알림을 받을 이메일 주소</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 저장 버튼 (하단) -->
        <div class="row">
            <div class="col-12 text-end">
                <button type="button" class="btn btn-success btn-lg" onclick="saveSettings()">
                    <i class="bi bi-save"></i> 설정 저장
                </button>
            </div>
        </div>
    </form>
</div>

<script>
// 설정 저장
function saveSettings() {
    const form = document.getElementById('settingsForm');
    const formData = new FormData(form);
    
    const settings = {};
    formData.forEach((value, key) => {
        // settings[key_name] 형식을 key_name: value로 변환
        const match = key.match(/settings\[(.+)\]/);
        if (match) {
            settings[match[1]] = value;
        }
    });
    
    console.log('Settings to save:', settings); // 디버깅
    
    if (Object.keys(settings).length === 0) {
        alert('저장할 설정이 없습니다');
        return;
    }
    
    fetch('/admin/system-settings/save', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ settings })
    })
    .then(response => {
        console.log('Response status:', response.status); // 디버깅
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data); // 디버깅
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('저장 실패: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Save error:', error); // 디버깅
        alert('저장 중 오류가 발생했습니다: ' + error.message);
    });
}

// 수동 수집 실행
function runManualCollection() {
    if (!confirm('지금 수집을 시작하시겠습니까?')) {
        return;
    }
    
    fetch('/admin/system-settings/run-collection', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            // 수집 로그 페이지로 이동
            window.location.href = '/admin/collection-logs';
        } else {
            alert('수집 시작 실패: ' + data.message);
        }
    })
    .catch(error => {
        alert('수집 시작 중 오류가 발생했습니다');
        console.error(error);
    });
}

// API 키 테스트
function testApiKey() {
    const apiKeyInput = document.querySelector('input[name="settings[ai_api_key]"]');
    const apiKey = apiKeyInput.value.trim();
    const provider = document.querySelector('select[name="settings[ai_api_provider]"]').value;
    const resultElement = document.getElementById('apiTestResult');
    
    console.log('API Key:', apiKey); // 디버깅
    console.log('Provider:', provider);
    
    if (!apiKey) {
        resultElement.innerHTML = '<span class="text-danger">❌ API 키를 입력하세요</span>';
        return;
    }
    
    resultElement.innerHTML = '<span class="text-info"><i class="spinner-border spinner-border-sm"></i> 테스트 중...</span>';
    
    fetch('/admin/system-settings/test-api-key', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            api_key: apiKey,
            provider: provider
        })
    })
    .then(response => response.json())
    .then(data => {
        console.log('Response:', data); // 디버깅
        if (data.success) {
            resultElement.innerHTML = '<span class="text-success">✅ ' + data.message + '</span>';
        } else {
            resultElement.innerHTML = '<span class="text-danger">❌ ' + data.message + '</span>';
        }
    })
    .catch(error => {
        console.error('Error:', error); // 디버깅
        resultElement.innerHTML = '<span class="text-danger">❌ 테스트 실패</span>';
    });
}
</script>
