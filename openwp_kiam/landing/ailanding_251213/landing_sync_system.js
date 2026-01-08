/**
 * Landing Page Sync System v1.0
 * 모든 랜딩페이지에서 콘텐츠를 DB와 동기화
 */

const LandingSyncSystem = {
    // 콘텐츠 DB에 저장
    async saveContentToDB() {
        try {
            console.log('🔄 콘텐츠를 DB에 저장 중...');
            
            const sections = document.querySelectorAll('.section-wrapper');
            const contentData = [];
            
            sections.forEach((section, index) => {
                const sectionId = `section_${index}`;
                const contentHTML = section.outerHTML;
                
                contentData.push({
                    section_id: sectionId,
                    content_html: contentHTML,
                    last_modified: new Date().toISOString(),
                    version: 1
                });
            });
            
            // 기존 콘텐츠 삭제 후 새로 저장
            const existingContent = await fetch('tables/landing_content').then(r => r.json());
            
            if (existingContent.data && existingContent.data.length > 0) {
                // 기존 데이터 삭제
                for (const item of existingContent.data) {
                    await fetch(`tables/landing_content/${item.id}`, {
                        method: 'DELETE'
                    });
                }
            }
            
            // 새 콘텐츠 저장
            for (const content of contentData) {
                await fetch('tables/landing_content', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(content)
                });
            }
            
            console.log('✅ DB 저장 완료!');
            return true;
        } catch (error) {
            console.error('❌ DB 저장 실패:', error);
            return false;
        }
    },
    
    // DB에서 콘텐츠 불러오기
    async loadContentFromDB() {
        try {
            console.log('🔄 DB에서 콘텐츠 로드 중...');
            
            const response = await fetch('tables/landing_content?limit=100');
            const data = await response.json();
            
            if (data.data && data.data.length > 0) {
                console.log(`✅ ${data.data.length}개 섹션 로드됨`);
                
                // 콘텐츠 적용
                const mainContent = document.querySelector('main') || document.body;
                mainContent.innerHTML = '';
                
                data.data
                    .sort((a, b) => a.section_id.localeCompare(b.section_id))
                    .forEach(item => {
                        mainContent.insertAdjacentHTML('beforeend', item.content_html);
                    });
                
                console.log('✅ 콘텐츠 적용 완료!');
                return true;
            } else {
                console.log('ℹ️ DB에 저장된 콘텐츠가 없습니다. 기본 콘텐츠 사용');
                return false;
            }
        } catch (error) {
            console.error('❌ DB 로드 실패:', error);
            return false;
        }
    },
    
    // 자동 저장 (편집 관리자용)
    setupAutoSave() {
        let saveTimeout;
        const autoSave = () => {
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(() => {
                this.saveContentToDB();
            }, 2000); // 2초 후 자동 저장
        };
        
        // contenteditable 요소 변경 감지
        document.addEventListener('input', (e) => {
            if (e.target.hasAttribute('contenteditable')) {
                autoSave();
            }
        });
        
        console.log('✅ 자동 저장 활성화');
    }
};

// 전역으로 사용 가능하도록
window.LandingSyncSystem = LandingSyncSystem;
