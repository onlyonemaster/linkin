<?php
/**
 * K-AIBA 관리자 - 정책 소스 추가/수정
 */
$isEdit = isset($source) && $source;
$formAction = $isEdit ? "/admin/policy-sources/{$source['id']}/update" : "/admin/policy-sources/create";
$submitText = $isEdit ? '수정' : '추가';
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">
                        <i class="bi bi-<?= $isEdit ? 'pencil' : 'plus-circle' ?>"></i> 
                        정책 소스 <?= $submitText ?>
                    </h2>
                    <p class="text-muted">자동 수집할 정책사업 소스를 <?= $isEdit ? '수정' : '등록' ?>합니다</p>
                </div>
                <div>
                    <a href="/admin/policy-sources" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> 목록으로
                    </a>
                </div>
            </div>
        </div>
    </div>

    <form action="<?= $formAction ?>" method="POST" id="sourceForm">
        <div class="row">
            <!-- 기본 정보 -->
            <div class="col-lg-8">
                <div class="card bg-dark border-primary mb-4">
                    <div class="card-header bg-transparent border-primary">
                        <h5 class="mb-0 text-white">
                            <i class="bi bi-info-circle"></i> 기본 정보
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- 소스 이름 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">소스 이름 <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($source['name'] ?? '') ?>" 
                                       placeholder="예: 중소벤처기업부" required>
                                <small class="text-muted">정책 소스를 식별할 수 있는 이름</small>
                            </div>

                            <!-- 소스 타입 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">소스 타입 <span class="text-danger">*</span></label>
                                <select name="type" class="form-select bg-dark text-white border-secondary" required>
                                    <option value="">선택하세요</option>
                                    <option value="crawling" <?= ($source['type'] ?? 'crawling') === 'crawling' ? 'selected' : '' ?>>크롤링 (Crawling)</option>
                                    <option value="api" <?= ($source['type'] ?? '') === 'api' ? 'selected' : '' ?>>API</option>
                                    <option value="rss" <?= ($source['type'] ?? '') === 'rss' ? 'selected' : '' ?>>RSS</option>
                                    <option value="search" <?= ($source['type'] ?? '') === 'search' ? 'selected' : '' ?>>검색 (Search)</option>
                                </select>
                                <small class="text-muted">데이터 수집 방식</small>
                            </div>

                            <!-- URL -->
                            <div class="col-12">
                                <label class="form-label text-white">URL</label>
                                <input type="url" name="url" class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($source['url'] ?? '') ?>" 
                                       placeholder="https://example.com">
                                <small class="text-muted">수집할 페이지 또는 API 엔드포인트 URL</small>
                            </div>

                            <!-- 정책 리스트 URL -->
                            <div class="col-12">
                                <label class="form-label text-white">정책 리스트 URL <span class="text-danger">*</span></label>
                                <input type="url" name="policy_list_url" class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($source['policy_list_url'] ?? '') ?>" 
                                       placeholder="https://example.com/policies/list" required>
                                <small class="text-muted">정책 목록을 수집할 실제 페이지 URL (필수)</small>
                            </div>

                            <!-- 키워드 -->
                            <div class="col-12">
                                <label class="form-label text-white">키워드</label>
                                <textarea name="keywords_text" class="form-control bg-dark text-white border-secondary" 
                                          rows="5" placeholder="AI, 인공지능, 스타트업, 기술 (쉼표로 구분)"><?php
                                    if (isset($source['keywords'])) {
                                        $keywords = json_decode($source['keywords'], true);
                                        echo htmlspecialchars(is_array($keywords) ? implode(', ', $keywords) : '');
                                    } else {
                                        // AI/인공지능 관련 디폴트 키워드 (50+개)
                                        $defaultKeywords = [
                                            // 핵심 키워드
                                            'AI', '인공지능', 'Artificial Intelligence', '에이아이',
                                            '머신러닝', '기계학습', 'Machine Learning', 'ML',
                                            '딥러닝', '심층학습', 'Deep Learning', 'DL',
                                            '빅데이터', 'Big Data', '데이터분석', '데이터사이언스',
                                            
                                            // 기술 키워드
                                            '자연어처리', 'NLP', '언어모델', 'LLM',
                                            '컴퓨터비전', 'Computer Vision', '이미지인식', '영상분석',
                                            '음성인식', '음성합성', 'TTS', 'STT',
                                            '챗봇', 'Chatbot', '대화형AI', '대화시스템',
                                            '생성AI', 'Generative AI', 'GPT', 'ChatGPT',
                                            '신경망', 'Neural Network', '강화학습', 'Reinforcement Learning',
                                            
                                            // 산업/응용 키워드
                                            '지능형서비스', '스마트팩토리', '스마트제조',
                                            'AI플랫폼', 'AI모델', 'AI솔루션', 'AI시스템',
                                            'AI스타트업', 'AI기업', 'AI개발', 'AI연구',
                                            '디지털전환', 'DX', '디지털혁신', '디지털트랜스포메이션',
                                            '4차산업혁명', 'Industry 4.0', '인더스트리4.0',
                                            
                                            // 지원/육성 키워드
                                            'AI육성', 'AI지원사업', 'AI바우처', 'AI예산',
                                            'AI교육', 'AI인재양성', 'AI전문가', 'AI개발자',
                                            'AI실증', 'AI테스트베드', 'AI검증', 'AI실험',
                                            'AI규제샌드박스', 'AI안전', 'AI윤리', 'AI법률',
                                            
                                            // 추가 유사어
                                            '지능형', '스마트', 'Smart', 'Intelligent',
                                            '자동화', 'Automation', '최적화', 'Optimization',
                                            '예측', 'Prediction', '추천', 'Recommendation',
                                            '분류', 'Classification', '군집', 'Clustering'
                                        ];
                                        echo htmlspecialchars(implode(', ', $defaultKeywords));
                                    }
                                ?></textarea>
                                <small class="text-muted">필터링할 키워드 (쉼표로 구분) - AI/인공지능 관련 키워드가 기본으로 입력되어 있습니다</small>
                            </div>

                            <!-- 수집 간격 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">수집 간격 (초)</label>
                                <input type="number" name="collect_interval" class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($source['collect_interval'] ?? '86400') ?>" 
                                       min="3600" step="3600">
                                <small class="text-muted">기본: 86400초 (24시간)</small>
                            </div>

                            <!-- 상태 -->
                            <div class="col-md-6">
                                <label class="form-label text-white">상태</label>
                                <select name="is_active" class="form-select bg-dark text-white border-secondary">
                                    <option value="1" <?= ($source['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>활성</option>
                                    <option value="0" <?= ($source['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>비활성</option>
                                </select>
                                <small class="text-muted">비활성 시 자동 수집에서 제외됩니다</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 고급 설정 -->
                <div class="card bg-dark border-secondary mb-4">
                    <div class="card-header bg-transparent border-secondary">
                        <h5 class="mb-0 text-white">
                            <i class="bi bi-gear"></i> 고급 설정
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- CSS 셀렉터 (크롤링용) -->
                            <div class="col-12" id="crawlingOptions" style="display: none;">
                                <label class="form-label text-white">CSS 셀렉터</label>
                                <input type="text" name="config[selector]" class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($source['config']['selector'] ?? '.notice-list .item, .board-list li, .policy-list .row') ?>" 
                                       placeholder=".article-list > .item">
                                <small class="text-muted">크롤링 대상 요소의 CSS 셀렉터 - 일반적인 정책 페이지 셀렉터가 기본으로 입력되어 있습니다</small>
                            </div>

                            <!-- API 키 (API용) -->
                            <div class="col-12" id="apiOptions" style="display: none;">
                                <label class="form-label text-white">API 키</label>
                                <input type="text" name="config[api_key]" class="form-control bg-dark text-white border-secondary" 
                                       value="<?= htmlspecialchars($source['config']['api_key'] ?? '') ?>" 
                                       placeholder="API 인증 키">
                                <small class="text-muted">API 인증이 필요한 경우</small>
                            </div>

                            <!-- 기타 설정 (JSON) -->
                            <div class="col-12">
                                <label class="form-label text-white">기타 설정 (JSON)</label>
                                <textarea name="config_json" class="form-control bg-dark text-white border-secondary font-monospace" 
                                          rows="8" placeholder='{"timeout": 30, "headers": {...}}'><?php
                                    if (isset($source['config']) && is_string($source['config'])) {
                                        echo htmlspecialchars($source['config']);
                                    } elseif (isset($source['config']) && is_array($source['config'])) {
                                        echo htmlspecialchars(json_encode($source['config'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                                    } else {
                                        // AI 정책사업 수집에 최적화된 디폴트 설정
                                        $defaultConfig = [
                                            'timeout' => 30,
                                            'retry_count' => 3,
                                            'user_agent' => 'Mozilla/5.0 (compatible; K-AIBA-Bot/1.0; +https://kaiba.kiam.kr)',
                                            'headers' => [
                                                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                                                'Accept-Language' => 'ko-KR,ko;q=0.9,en;q=0.8',
                                                'Accept-Encoding' => 'gzip, deflate, br',
                                                'Cache-Control' => 'no-cache'
                                            ],
                                            'selector' => '.notice-list .item, .board-list li, .policy-list .row',
                                            'title_selector' => '.title, .subject, h3, h4',
                                            'content_selector' => '.content, .description, .summary',
                                            'link_selector' => 'a',
                                            'date_selector' => '.date, .regdate, time',
                                            'pagination' => [
                                                'enabled' => true,
                                                'max_pages' => 5,
                                                'selector' => '.pagination a, .paging a'
                                            ],
                                            'filter' => [
                                                'min_title_length' => 10,
                                                'min_content_length' => 50,
                                                'exclude_keywords' => [
                                                    '테스트', '점검', '공사', '중단', '종료', 
                                                    '마감', '취소', '연기', '폐지'
                                                ],
                                                'include_ai_keywords' => true,
                                                'keyword_match_mode' => 'any'
                                            ],
                                            'ai_analysis' => [
                                                'enabled' => true,
                                                'auto_analyze' => true,
                                                'min_relevance_score' => 60
                                            ]
                                        ];
                                        echo htmlspecialchars(json_encode($defaultConfig, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                                    }
                                ?></textarea>
                                <small class="text-muted">추가 설정을 JSON 형식으로 입력 - AI 정책사업 수집에 최적화된 설정이 기본으로 입력되어 있습니다</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 버튼 -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-circle"></i> <?= $submitText ?>
                    </button>
                    <a href="/admin/policy-sources" class="btn btn-secondary btn-lg">
                        <i class="bi bi-x-circle"></i> 취소
                    </a>
                </div>
            </div>

            <!-- 도움말 -->
            <div class="col-lg-4">
                <div class="card bg-dark border-info">
                    <div class="card-header bg-transparent border-info">
                        <h5 class="mb-0 text-white">
                            <i class="bi bi-question-circle"></i> 도움말
                        </h5>
                    </div>
                    <div class="card-body">
                        <h6 class="text-white">소스 타입 설명</h6>
                        <ul class="text-muted small">
                            <li><strong>크롤링</strong>: 웹페이지를 직접 크롤링하여 데이터 추출</li>
                            <li><strong>API</strong>: REST API를 통해 JSON/XML 데이터 수집</li>
                            <li><strong>RSS</strong>: RSS/Atom 피드를 파싱하여 수집</li>
                            <li><strong>검색</strong>: 검색 엔진을 통해 정책 검색</li>
                        </ul>

                        <hr class="border-secondary">

                        <h6 class="text-white">키워드 필터링</h6>
                        <p class="text-muted small">
                            수집된 데이터에서 지정한 키워드가 포함된 항목만 저장합니다.
                            여러 키워드를 쉼표(,)로 구분하여 입력하세요.
                        </p>

                        <hr class="border-secondary">

                        <h6 class="text-white">수집 간격</h6>
                        <p class="text-muted small">
                            자동 수집 시 이 소스를 확인하는 주기입니다.
                            기본값은 86400초(24시간)입니다.
                        </p>

                        <hr class="border-secondary">

                        <h6 class="text-white">URL 예시</h6>
                        <div class="text-muted small">
                            <p class="mb-1"><strong>크롤링:</strong><br>https://www.mss.go.kr/site/smba/main.do</p>
                            <p class="mb-1"><strong>API:</strong><br>https://api.example.com/v1/policies</p>
                            <p class="mb-0"><strong>RSS:</strong><br>https://example.com/feed.xml</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// 소스 타입에 따라 고급 설정 표시/숨김
document.querySelector('select[name="type"]').addEventListener('change', function() {
    const type = this.value;
    
    // 모든 옵션 숨김
    document.getElementById('crawlingOptions').style.display = 'none';
    document.getElementById('apiOptions').style.display = 'none';
    
    // 선택된 타입에 맞는 옵션 표시
    if (type === 'crawling') {
        document.getElementById('crawlingOptions').style.display = 'block';
    } else if (type === 'api') {
        document.getElementById('apiOptions').style.display = 'block';
    }
});

// 페이지 로드 시 초기화
window.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.querySelector('select[name="type"]');
    if (typeSelect.value) {
        typeSelect.dispatchEvent(new Event('change'));
    }
});

// 폼 제출 처리 (AJAX)
document.getElementById('sourceForm').addEventListener('submit', function(e) {
    e.preventDefault(); // 기본 폼 제출 막기
    
    // 키워드 텍스트를 배열로 변환
    const keywordsText = document.querySelector('textarea[name="keywords_text"]').value;
    const keywordsArray = keywordsText.split(',').map(k => k.trim()).filter(k => k.length > 0);
    
    // config JSON 처리
    const configJson = document.querySelector('textarea[name="config_json"]').value;
    let configData = null;
    if (configJson.trim()) {
        try {
            configData = JSON.parse(configJson); // 유효성 검사
        } catch (err) {
            alert('기타 설정의 JSON 형식이 올바르지 않습니다.');
            return false;
        }
    }
    
    // FormData 수집
    const formData = new FormData(this);
    formData.set('keywords', JSON.stringify(keywordsArray));
    if (configData) {
        formData.set('config', configJson);
    }
    
    // 제출 버튼 비활성화
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> 처리중...';
    
    // AJAX 제출
    fetch(this.action, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
        
        if (data.success) {
            alert(data.message);
            // 목록 페이지로 이동
            window.location.href = '/admin/policy-sources';
        } else {
            alert('오류: ' + data.message);
        }
    })
    .catch(err => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
        console.error(err);
        alert('오류가 발생했습니다.');
    });
});
</script>
