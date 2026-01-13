<?php
/**
 * CEO 클럽 - 회원 신청 페이지
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-05
 * @version 3.0 - 레이아웃 시스템 완전 통합
 */
?>

    <style>
        .upload-area {
            border: 3px dashed #0d6efd;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            background: rgba(13, 110, 253, 0.05);
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-area:hover {
            background: rgba(13, 110, 253, 0.1);
            border-color: #0b5ed7;
        }
        .upload-area.dragover {
            background: rgba(13, 110, 253, 0.2);
            border-color: #0a58ca;
        }
        .file-item {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
        }
        .file-item .progress {
            height: 6px;
            margin-top: 10px;
        }
        .analysis-badge {
            font-size: 12px;
            padding: 4px 8px;
        }
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .step {
            flex: 1;
            text-align: center;
            padding: 10px;
            position: relative;
        }
        .step::after {
            content: '';
            position: absolute;
            top: 20px;
            right: -50%;
            width: 100%;
            height: 2px;
            background: #dee2e6;
        }
        .step:last-child::after {
            display: none;
        }
        .step.active {
            color: #0d6efd;
            font-weight: bold;
        }
        .step.active::after {
            background: #0d6efd;
        }
        .step.completed {
            color: #198754;
        }
        .step.completed::after {
            background: #198754;
        }
        .ai-extracted-info {
            background: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 15px;
            margin-bottom: 15px;
        }
    </style>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- 헤더 -->
                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bold">
                        <i class="bi bi-briefcase-fill text-primary"></i>
                        K-AIBA CEO 클럽 신청
                    </h1>
                    <p class="lead text-muted">
                        문서를 업로드하면 AI가 자동으로 정보를 추출합니다
                    </p>
                </div>

                <!-- Step Indicator -->
                <div class="step-indicator">
                    <div class="step active" id="step1-indicator">
                        <div class="step-number">1</div>
                        <div class="step-label">문서 업로드</div>
                    </div>
                    <div class="step" id="step2-indicator">
                        <div class="step-number">2</div>
                        <div class="step-label">정보 확인</div>
                    </div>
                    <div class="step" id="step3-indicator">
                        <div class="step-number">3</div>
                        <div class="step-label">신청 완료</div>
                    </div>
                </div>

                <!-- Step 1: 문서 업로드 -->
                <div id="step1" class="card shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h3 class="mb-4">
                            <i class="bi bi-file-earmark-arrow-up"></i>
                            Step 1. 문서 업로드 (AI 자동 분석)
                        </h3>

                        <!-- 업로드 영역 -->
                        <div class="upload-area" id="uploadArea">
                            <i class="bi bi-cloud-upload display-1 text-primary"></i>
                            <h5 class="mt-3">파일을 드래그하거나 클릭하세요</h5>
                            <p class="text-muted mb-3">
                                • 회사소개서 (권장)<br>
                                • 사업계획서 (권장)<br>
                                • 정책사업 제안서<br>
                                • 이력서/경력기술서<br>
                                • 기타 관련 문서
                            </p>
                            <p class="text-info">
                                <i class="bi bi-info-circle"></i>
                                여러 파일 동시 업로드 가능 | 최대 50MB | PDF, DOCX, PPTX, HWP
                            </p>
                            <input type="file" id="fileInput" multiple accept=".pdf,.doc,.docx,.ppt,.pptx,.hwp" style="display: none;">
                        </div>

                        <!-- 업로드된 파일 목록 -->
                        <div id="fileList" class="mt-4"></div>

                        <div class="text-center mt-4">
                            <button class="btn btn-primary btn-lg" id="proceedToStep2" disabled>
                                <i class="bi bi-arrow-right"></i>
                                다음 단계로
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Step 2: AI 추출 정보 확인/수정 -->
                <div id="step2" class="card shadow-sm mb-4" style="display: none;">
                    <div class="card-body p-4">
                        <h3 class="mb-4">
                            <i class="bi bi-robot"></i>
                            Step 2. AI 추출 정보 확인/수정
                        </h3>

                        <form id="applicationForm">
                            <!-- AI 추출 정보 표시 -->
                            <div class="ai-extracted-info mb-4">
                                <h6 class="mb-3">
                                    <i class="bi bi-cpu-fill"></i>
                                    🤖 AI가 다음 정보를 찾았습니다:
                                </h6>
                                <div id="aiExtractedData"></div>
                            </div>

                            <!-- 기업 정보 -->
                            <div class="mb-4">
                                <h5><i class="bi bi-building"></i> 기업 정보</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">회사명 *</label>
                                        <input type="text" class="form-control" id="company_name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">산업 분야 *</label>
                                        <select class="form-select" id="industry" required>
                                            <option value="">선택하세요</option>
                                            <option value="IT/소프트웨어">IT/소프트웨어</option>
                                            <option value="제조/생산">제조/생산</option>
                                            <option value="바이오/헬스케어">바이오/헬스케어</option>
                                            <option value="금융/핀테크">금융/핀테크</option>
                                            <option value="교육/에듀테크">교육/에듀테크</option>
                                            <option value="유통/이커머스">유통/이커머스</option>
                                            <option value="기타">기타</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">직원 수</label>
                                        <input type="number" class="form-control" id="employee_count">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">설립년도</label>
                                        <input type="number" class="form-control" id="founded_year" min="1900" max="2026">
                                    </div>
                                </div>
                            </div>

                            <!-- 관심사 -->
                            <div class="mb-4">
                                <h5><i class="bi bi-stars"></i> 주요 관심사 (복수 선택)</h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="interests[]" value="AI 기술 도입" id="interest1">
                                            <label class="form-check-label" for="interest1">AI 기술 도입</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="interests[]" value="R&D 지원" id="interest2">
                                            <label class="form-check-label" for="interest2">R&D 지원</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="interests[]" value="수출 지원" id="interest3">
                                            <label class="form-check-label" for="interest3">수출 지원</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="interests[]" value="인력 양성" id="interest4">
                                            <label class="form-check-label" for="interest4">인력 양성</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="interests[]" value="투자 유치" id="interest5">
                                            <label class="form-check-label" for="interest5">투자 유치</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="interests[]" value="특허/지재권" id="interest6">
                                            <label class="form-check-label" for="interest6">특허/지재권</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="interests[]" value="마케팅 지원" id="interest7">
                                            <label class="form-check-label" for="interest7">마케팅 지원</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="interests[]" value="네트워킹" id="interest8">
                                            <label class="form-check-label" for="interest8">네트워킹</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 경영 과제 -->
                            <div class="mb-4">
                                <h5><i class="bi bi-exclamation-circle"></i> 경영 과제 (AI 분석)</h5>
                                <div id="challengesList" class="alert alert-info">
                                    <small>업로드한 문서에서 AI가 자동으로 경영 과제를 추출합니다.</small>
                                </div>
                            </div>

                            <!-- 필수 입력 사항 -->
                            <div class="mb-4">
                                <h5><i class="bi bi-person-fill"></i> 필수 입력 사항</h5>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">이름 *</label>
                                        <input type="text" class="form-control" id="name" value="<?= $user['username'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">이메일 *</label>
                                        <input type="email" class="form-control" id="email" value="<?= $user['email'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">연락처 *</label>
                                        <input type="tel" class="form-control" id="phone" value="<?= $user['phone'] ?? '' ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="button" class="btn btn-secondary me-2" id="backToStep1">
                                    <i class="bi bi-arrow-left"></i>
                                    이전
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle"></i>
                                    신청 완료
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        class CEOClubApplication {
            constructor() {
                this.uploadedFiles = [];
                this.analysisResults = {};
                this.currentStep = 1;
                
                this.initFileUpload();
                this.initFormHandling();
            }
            
            initFileUpload() {
                const uploadArea = document.getElementById('uploadArea');
                const fileInput = document.getElementById('fileInput');
                
                // 클릭으로 파일 선택
                uploadArea.addEventListener('click', () => {
                    fileInput.click();
                });
                
                // 파일 선택 시
                fileInput.addEventListener('change', (e) => {
                    this.handleFiles(e.target.files);
                });
                
                // 드래그 앤 드롭
                uploadArea.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    uploadArea.classList.add('dragover');
                });
                
                uploadArea.addEventListener('dragleave', () => {
                    uploadArea.classList.remove('dragover');
                });
                
                uploadArea.addEventListener('drop', (e) => {
                    e.preventDefault();
                    uploadArea.classList.remove('dragover');
                    this.handleFiles(e.dataTransfer.files);
                });
            }
            
            async handleFiles(files) {
                for (let file of files) {
                    if (this.validateFile(file)) {
                        await this.uploadFile(file);
                    }
                }
            }
            
            validateFile(file) {
                const allowedTypes = [
                    'application/pdf',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/msword',
                    'application/vnd.ms-powerpoint',
                    'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                ];
                
                const maxSize = 50 * 1024 * 1024; // 50MB
                
                if (!allowedTypes.includes(file.type) && !file.name.endsWith('.hwp')) {
                    alert(`${file.name}: 지원하지 않는 파일 형식입니다.`);
                    return false;
                }
                
                if (file.size > maxSize) {
                    alert(`${file.name}: 파일 크기는 50MB 이하여야 합니다.`);
                    return false;
                }
                
                return true;
            }
            
            async uploadFile(file) {
                const fileId = Date.now() + '_' + Math.random();
                
                // 파일 아이템 HTML 생성
                const fileItem = document.createElement('div');
                fileItem.className = 'file-item';
                fileItem.id = 'file-' + fileId;
                fileItem.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-file-earmark-text fs-4 me-2"></i>
                            <strong>${file.name}</strong>
                            <span class="text-muted ms-2">(${this.formatFileSize(file.size)})</span>
                        </div>
                        <span class="analysis-badge badge bg-warning">분석중...</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%"></div>
                    </div>
                `;
                
                document.getElementById('fileList').appendChild(fileItem);
                
                // 업로드 시작
                const formData = new FormData();
                formData.append('document', file);
                formData.append('document_type', this.guessDocumentType(file.name));
                
                try {
                    const response = await fetch('/api/ceo-club/upload-document', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        this.uploadedFiles.push({
                            id: result.document_id,
                            name: file.name,
                            fileId: fileId
                        });
                        
                        // 분석 상태 체크 시작
                        this.checkAnalysisStatus(result.document_id, fileId);
                        
                        // "다음 단계로" 버튼 활성화
                        document.getElementById('proceedToStep2').disabled = false;
                    } else {
                        throw new Error(result.message);
                    }
                } catch (error) {
                    console.error('Upload error:', error);
                    fileItem.querySelector('.analysis-badge').className = 'analysis-badge badge bg-danger';
                    fileItem.querySelector('.analysis-badge').textContent = '업로드 실패';
                }
            }
            
            async checkAnalysisStatus(documentId, fileId) {
                const checkInterval = setInterval(async () => {
                    try {
                        const response = await fetch(`/api/ceo-club/document-analysis-status/${documentId}`);
                        const result = await response.json();
                        
                        const fileItem = document.getElementById('file-' + fileId);
                        const progressBar = fileItem.querySelector('.progress-bar');
                        const badge = fileItem.querySelector('.analysis-badge');
                        
                        if (result.status === 'COMPLETED') {
                            clearInterval(checkInterval);
                            progressBar.style.width = '100%';
                            progressBar.classList.remove('progress-bar-animated');
                            progressBar.classList.add('bg-success');
                            badge.className = 'analysis-badge badge bg-success';
                            badge.innerHTML = '<i class="bi bi-check-circle"></i> 분석완료';
                            
                            // 분석 결과 저장
                            this.analysisResults[documentId] = result.results;
                            
                            // 모든 분석 완료 시 정보 병합
                            if (this.allAnalysisComplete()) {
                                this.mergeAnalysisResults();
                            }
                        } else if (result.status === 'FAILED') {
                            clearInterval(checkInterval);
                            badge.className = 'analysis-badge badge bg-danger';
                            badge.textContent = '분석 실패';
                        } else {
                            progressBar.style.width = result.progress + '%';
                        }
                    } catch (error) {
                        console.error('Status check error:', error);
                    }
                }, 2000); // 2초마다 체크
            }
            
            allAnalysisComplete() {
                return this.uploadedFiles.every(file => 
                    this.analysisResults.hasOwnProperty(file.id)
                );
            }
            
            mergeAnalysisResults() {
                const merged = {
                    company_name: null,
                    industry: null,
                    employee_count: null,
                    founded_year: null,
                    interests: [],
                    challenges: []
                };
                
                // 모든 분석 결과 병합
                for (let docId in this.analysisResults) {
                    const result = this.analysisResults[docId];
                    
                    if (result.company_name && !merged.company_name) {
                        merged.company_name = result.company_name;
                    }
                    if (result.industry && !merged.industry) {
                        merged.industry = result.industry;
                    }
                    if (result.employee_count && !merged.employee_count) {
                        merged.employee_count = result.employee_count;
                    }
                    if (result.founded_year && !merged.founded_year) {
                        merged.founded_year = result.founded_year;
                    }
                    
                    if (result.interests) {
                        merged.interests = [...new Set([...merged.interests, ...result.interests])];
                    }
                    if (result.challenges) {
                        merged.challenges = [...new Set([...merged.challenges, ...result.challenges])];
                    }
                }
                
                this.mergedResults = merged;
            }
            
            initFormHandling() {
                // Step 1 -> Step 2
                document.getElementById('proceedToStep2').addEventListener('click', () => {
                    if (!this.allAnalysisComplete()) {
                        alert('모든 문서 분석이 완료될 때까지 기다려주세요.');
                        return;
                    }
                    
                    this.moveToStep2();
                });
                
                // Step 2 -> Step 1
                document.getElementById('backToStep1').addEventListener('click', () => {
                    this.moveToStep1();
                });
                
                // 폼 제출
                document.getElementById('applicationForm').addEventListener('submit', async (e) => {
                    e.preventDefault();
                    await this.submitApplication();
                });
            }
            
            moveToStep2() {
                document.getElementById('step1').style.display = 'none';
                document.getElementById('step2').style.display = 'block';
                
                document.getElementById('step1-indicator').classList.remove('active');
                document.getElementById('step1-indicator').classList.add('completed');
                document.getElementById('step2-indicator').classList.add('active');
                
                this.currentStep = 2;
                
                // AI 추출 정보 채우기
                this.fillExtractedData();
            }
            
            moveToStep1() {
                document.getElementById('step2').style.display = 'none';
                document.getElementById('step1').style.display = 'block';
                
                document.getElementById('step2-indicator').classList.remove('active');
                document.getElementById('step1-indicator').classList.remove('completed');
                document.getElementById('step1-indicator').classList.add('active');
                
                this.currentStep = 1;
            }
            
            fillExtractedData() {
                if (!this.mergedResults) return;
                
                const aiDataDiv = document.getElementById('aiExtractedData');
                let html = '<ul class="mb-0">';
                
                if (this.mergedResults.company_name) {
                    html += `<li>회사명: <strong>${this.mergedResults.company_name}</strong></li>`;
                    document.getElementById('company_name').value = this.mergedResults.company_name;
                }
                if (this.mergedResults.industry) {
                    html += `<li>산업 분야: <strong>${this.mergedResults.industry}</strong></li>`;
                    document.getElementById('industry').value = this.mergedResults.industry;
                }
                if (this.mergedResults.employee_count) {
                    html += `<li>직원 수: <strong>${this.mergedResults.employee_count}명</strong></li>`;
                    document.getElementById('employee_count').value = this.mergedResults.employee_count;
                }
                if (this.mergedResults.founded_year) {
                    html += `<li>설립년도: <strong>${this.mergedResults.founded_year}</strong></li>`;
                    document.getElementById('founded_year').value = this.mergedResults.founded_year;
                }
                
                html += '</ul>';
                aiDataDiv.innerHTML = html;
                
                // 관심사 체크
                if (this.mergedResults.interests && this.mergedResults.interests.length > 0) {
                    const checkboxes = document.querySelectorAll('input[name="interests[]"]');
                    checkboxes.forEach(checkbox => {
                        if (this.mergedResults.interests.includes(checkbox.value)) {
                            checkbox.checked = true;
                        }
                    });
                }
                
                // 경영 과제 표시
                if (this.mergedResults.challenges && this.mergedResults.challenges.length > 0) {
                    const challengesDiv = document.getElementById('challengesList');
                    let challengesHtml = '<ul>';
                    this.mergedResults.challenges.forEach(challenge => {
                        challengesHtml += `<li>${challenge}</li>`;
                    });
                    challengesHtml += '</ul>';
                    challengesDiv.innerHTML = challengesHtml;
                }
            }
            
            async submitApplication() {
                const formData = {
                    name: document.getElementById('name').value,
                    email: document.getElementById('email').value,
                    phone: document.getElementById('phone').value,
                    company_name: document.getElementById('company_name').value,
                    industry: document.getElementById('industry').value,
                    employee_count: document.getElementById('employee_count').value || null,
                    founded_year: document.getElementById('founded_year').value || null,
                    interests: Array.from(document.querySelectorAll('input[name="interests[]"]:checked')).map(el => el.value),
                    challenges: this.mergedResults?.challenges || [],
                    document_ids: this.uploadedFiles.map(f => f.id)
                };
                
                try {
                    const response = await fetch('/ceo-club/apply', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(formData)
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        window.location.href = result.redirect;
                    } else {
                        alert(result.message);
                    }
                } catch (error) {
                    console.error('Submit error:', error);
                    alert('신청 처리 중 오류가 발생했습니다.');
                }
            }
            
            formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
            }
            
            guessDocumentType(filename) {
                const lower = filename.toLowerCase();
                if (lower.includes('회사소개') || lower.includes('company')) return 'COMPANY_INTRO';
                if (lower.includes('사업계획') || lower.includes('business')) return 'BUSINESS_PLAN';
                if (lower.includes('정책') || lower.includes('policy')) return 'POLICY_PROPOSAL';
                if (lower.includes('이력서') || lower.includes('resume')) return 'RESUME';
                if (lower.includes('pitch') || lower.includes('피칭')) return 'PITCH_DECK';
                return 'OTHER';
            }
        }
        
        // 초기화
        document.addEventListener('DOMContentLoaded', () => {
            new CEOClubApplication();
        });
    </script>
