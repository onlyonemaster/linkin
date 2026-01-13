/**
 * AI 공개강좌 랜딩 페이지 - 데이터베이스 동기화 시스템
 * localStorage ↔ 서버 동기화
 *
 * 용도: 기존 autoSaveContent() 함수와 함께 작동하여
 * localStorage 저장과 동시에 서버에도 저장
 */

class LandingSyncSystem {
    constructor(options = {}) {
        this.pageKey = options.pageKey || 'ai_coding_landing_v5.6';
        this.apiBaseUrl = '/landing/ailanding_251213/api';
        this.syncInterval = options.syncInterval || 60000; // 60초
        this.maxRetries = options.maxRetries || 3;
        this.retryDelay = options.retryDelay || 5000; // 5초
        this.isOnline = navigator.onLine;

        this.init();
    }

    init() {
        console.log('💾 LandingSyncSystem 초기화 중...');

        // 온라인/오프라인 감지
        window.addEventListener('online', () => this.handleOnline());
        window.addEventListener('offline', () => this.handleOffline());

        // 자동 동기화 시작
        this.startAutoSync();

        // localStorage 변경 감지
        this.setupStorageListener();

        console.log('✅ LandingSyncSystem 초기화 완료');
    }

    /**
     * 페이지 콘텐츠를 서버에 저장
     */
    savePage(pageHtml, editedBy = 'web-editor') {
        const payload = {
            page_key: this.pageKey,
            page_html: pageHtml,
            edited_by: editedBy
        };

        return this.fetchWithRetry('/save-page.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
    }

    /**
     * 섹션 콘텐츠를 서버에 저장
     */
    saveSection(sectionKey, content) {
        const payload = {
            page_key: this.pageKey,
            section_key: sectionKey,
            content: content,
            edited_by: 'web-editor'
        };

        return this.fetchWithRetry('/save-section.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
    }

    /**
     * 서버에서 페이지 콘텐츠를 가져오기
     */
    getPage() {
        return this.fetchWithRetry(
            '/get-page.php?page_key=' + this.pageKey
        );
    }

    /**
     * localStorage에서 저장된 콘텐츠를 가져와서 서버에 업로드
     */
    syncFromLocalStorage() {
        try {
            const savedContent = localStorage.getItem('landingPageContent');
            if (!savedContent) {
                console.log('💡 localStorage에 저장된 콘텐츠가 없습니다');
                return Promise.resolve(null);
            }

            const saveData = JSON.parse(savedContent);

            console.log('🔄 localStorage → 서버 동기화 중...');
            return this.savePage(
                this.reconstructHtml(saveData),
                'localStorage-sync'
            );
        } catch (err) {
            console.error('localStorage 동기화 오류:', err);
            return Promise.reject(err);
        }
    }

    /**
     * 서버에서 콘텐츠를 가져와서 localStorage에 저장
     */
    syncToLocalStorage() {
        return this.getPage()
            .then(data => {
                if (data.success) {
                    localStorage.setItem(
                        'landingPageContent',
                        JSON.stringify({
                            date: new Date().toLocaleString('ko-KR'),
                            html: data.data.page_html,
                            version: data.data.version,
                            source: 'server'
                        })
                    );
                    console.log('✅ 서버 → localStorage 동기화 완료');
                    return data.data;
                }
                throw new Error('페이지 조회 실패');
            });
    }

    /**
     * 기존 autoSaveContent() 함수의 저장 데이터를 가져와서 서버에 저장
     */
    syncAutoSaveData() {
        try {
            const savedData = localStorage.getItem('landingPageContent');
            if (!savedData) return Promise.resolve(null);

            const data = JSON.parse(savedData);

            // 서버에 저장
            console.log('🔄 자동 저장 데이터를 서버와 동기화 중...');

            // 간단한 HTML 재구성 (완전한 재구성이 필요하면 더 정교한 로직 필요)
            const htmlContent = data.html || JSON.stringify(data);

            return this.savePage(htmlContent, 'auto-save-sync')
                .then(res => {
                    if (res.success) {
                        console.log('✅ 자동 저장 데이터 동기화 완료');
                        this.addSyncLog('success', 'auto-save 데이터 동기화');
                    } else {
                        throw new Error(res.message);
                    }
                    return res;
                });
        } catch (err) {
            console.error('자동 저장 데이터 동기화 오류:', err);
            this.addSyncLog('error', err.message);
            return Promise.reject(err);
        }
    }

    /**
     * 재시도 기능이 있는 fetch
     */
    fetchWithRetry(path, options = {}, retryCount = 0) {
        const url = this.apiBaseUrl + path;

        return fetch(url, options)
            .then(res => res.json())
            .then(data => {
                if (!data.success && retryCount < this.maxRetries) {
                    console.warn('⚠️ 재시도 중... (' + (retryCount + 1) + '/' + this.maxRetries + ')');
                    return new Promise((resolve, reject) => {
                        setTimeout(() => {
                            this.fetchWithRetry(path, options, retryCount + 1)
                                .then(resolve)
                                .catch(reject);
                        }, this.retryDelay);
                    });
                }
                return data;
            })
            .catch(err => {
                if (retryCount < this.maxRetries && this.isOnline) {
                    console.warn('⚠️ 네트워크 오류, 재시도 중... (' + (retryCount + 1) + '/' + this.maxRetries + ')');
                    return new Promise((resolve, reject) => {
                        setTimeout(() => {
                            this.fetchWithRetry(path, options, retryCount + 1)
                                .then(resolve)
                                .catch(reject);
                        }, this.retryDelay);
                    });
                }
                console.error('❌ 동기화 실패:', err);
                this.addSyncLog('error', err.message);
                throw err;
            });
    }

    /**
     * 자동 동기화 시작
     */
    startAutoSync() {
        console.log('⏱️ 자동 동기화 시작 (' + this.syncInterval + 'ms 간격)');

        setInterval(() => {
            if (this.isOnline) {
                this.syncAutoSaveData().catch(err => {
                    console.warn('자동 동기화 실패 (localStorage 사용 중):', err);
                });
            }
        }, this.syncInterval);
    }

    /**
     * 온라인 상태 처리
     */
    handleOnline() {
        this.isOnline = true;
        console.log('🟢 온라인 상태로 전환');

        // 온라인 복구 시 데이터 동기화
        this.syncAutoSaveData()
            .then(() => {
                console.log('✅ 오프라인 동안의 변경사항 동기화 완료');
                this.showNotification('데이터가 서버와 동기화되었습니다', 'success');
            })
            .catch(err => {
                console.error('동기화 실패:', err);
                this.showNotification('데이터 동기화에 실패했습니다', 'error');
            });
    }

    /**
     * 오프라인 상태 처리
     */
    handleOffline() {
        this.isOnline = false;
        console.log('🔴 오프라인 상태로 전환 (localStorage 사용 중)');
        this.showNotification('오프라인 상태입니다. 변경사항은 localStorage에 저장됩니다', 'warning');
    }

    /**
     * localStorage 변경 감지
     */
    setupStorageListener() {
        window.addEventListener('storage', (e) => {
            if (e.key === 'landingPageContent' && e.newValue) {
                console.log('📝 localStorage 변경 감지됨');
                if (this.isOnline) {
                    // 비동기 동기화 (자동 저장과 충돌 방지)
                    setTimeout(() => this.syncAutoSaveData(), 2000);
                }
            }
        });
    }

    /**
     * HTML 재구성 (간단한 버전)
     */
    reconstructHtml(saveData) {
        if (typeof saveData === 'string') {
            return saveData;
        }

        // 실제로는 saveData의 texts와 images를 조합하여 완전한 HTML 생성 필요
        return JSON.stringify(saveData);
    }

    /**
     * 동기화 로그 추가
     */
    addSyncLog(status, message) {
        try {
            const logs = JSON.parse(localStorage.getItem('landingSyncLogs') || '[]');
            logs.unshift({
                timestamp: new Date().toISOString(),
                status: status,
                message: message
            });
            // 최대 50개 로그만 유지
            if (logs.length > 50) logs.pop();
            localStorage.setItem('landingSyncLogs', JSON.stringify(logs));
        } catch (err) {
            console.warn('로그 저장 실패:', err);
        }
    }

    /**
     * 알림 표시
     */
    showNotification(message, type) {
        type = type || 'info';
        // 기존 알림 시스템이 있으면 사용, 없으면 console.log 사용
        if (window.landingEditorNotify) {
            window.landingEditorNotify(message, type);
        } else {
            console.log('[' + type.toUpperCase() + '] ' + message);
        }
    }

    /**
     * 동기화 상태 가져오기
     */
    getSyncStatus() {
        return {
            isOnline: this.isOnline,
            pageKey: this.pageKey,
            apiBaseUrl: this.apiBaseUrl,
            syncInterval: this.syncInterval
        };
    }
}

// 전역 변수로 인스턴스 생성
let landingSync = null;

// 페이지 로드 시 초기화
document.addEventListener('DOMContentLoaded', () => {
    landingSync = new LandingSyncSystem({
        pageKey: 'ai_coding_landing_v5.6',
        syncInterval: 60000, // 60초마다 동기화
        maxRetries: 3
    });

    console.log('💾 LandingSyncSystem이 활성화되었습니다');
    console.log('📖 사용: landingSync.getSyncStatus()');
});

// 윈도우 언로드 시 최종 저장
window.addEventListener('beforeunload', () => {
    if (landingSync && navigator.onLine) {
        landingSync.syncAutoSaveData().catch(() => {
            console.warn('페이지 언로드 시 동기화 실패 (localStorage 유지)');
        });
    }
});
