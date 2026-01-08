// 관리자 모드 진입/종료 개선 스크립트
// 이 스크립트를 HTML 파일의 </body> 바로 위에 추가하세요

(function() {
    'use strict';
    
    // 페이지 로드 시 편집 모드 상태 확인
    window.addEventListener('DOMContentLoaded', function() {
        const isEditMode = localStorage.getItem('editMode') === 'true';
        
        if (isEditMode) {
            document.body.classList.add('edit-mode');
            console.log('✅ 편집 모드 자동 복원됨');
        } else {
            document.body.classList.remove('edit-mode');
            console.log('👤 일반 사용자 모드');
        }
        
        // 관리자 버튼 추가 (일반 모드일 때만)
        if (!isEditMode) {
            addAdminButton();
        }
    });
    
    // 관리자 진입 버튼 추가
    function addAdminButton() {
        // 이미 있으면 추가 안함
        if (document.getElementById('adminEntryBtn')) return;
        
        const adminBtn = document.createElement('button');
        adminBtn.id = 'adminEntryBtn';
        adminBtn.innerHTML = '🔧 관리자';
        adminBtn.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            padding: 15px 30px;
            background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%);
            border: none;
            border-radius: 50px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.4);
            transition: all 0.3s ease;
        `;
        
        adminBtn.onmouseover = function() {
            this.style.transform = 'translateY(-3px)';
            this.style.boxShadow = '0 15px 40px rgba(139, 92, 246, 0.6)';
        };
        
        adminBtn.onmouseout = function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 10px 30px rgba(139, 92, 246, 0.4)';
        };
        
        adminBtn.onclick = function() {
            enterAdminMode();
        };
        
        document.body.appendChild(adminBtn);
    }
    
    // 관리자 모드 진입
    function enterAdminMode() {
        const password = prompt('관리자 비밀번호를 입력하세요:');
        
        if (password === 'admin1234') {
            // 편집 모드 상태 저장
            localStorage.setItem('editMode', 'true');
            
            // 페이지 새로고침 (편집 모드로 전환)
            alert('✅ 관리자 모드로 전환합니다.\n\n페이지가 새로고침됩니다.');
            window.location.reload();
        } else if (password !== null) {
            alert('❌ 비밀번호가 올바르지 않습니다.');
        }
    }
    
    // 편집 모드 종료 함수 오버라이드
    window.exitEditMode = function() {
        const confirmed = confirm('편집 모드를 종료하시겠습니까?\n\n변경사항은 자동으로 저장되었습니다.');
        
        if (confirmed) {
            try {
                // 편집 모드 상태 제거
                localStorage.removeItem('editMode');
                
                console.log('🚪 편집 모드 종료');
                
                // 페이지 새로고침 (일반 모드로 전환)
                window.location.reload();
                
            } catch (error) {
                console.error('편집 모드 종료 오류:', error);
                alert('편집 모드 종료 중 오류가 발생했습니다.\n수동으로 새로고침해주세요.');
            }
        }
    };
    
    console.log('🔧 관리자 모드 스크립트 로드 완료');
})();
