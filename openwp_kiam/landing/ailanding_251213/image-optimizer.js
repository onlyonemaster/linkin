// 이미지 최적화 및 압축 유틸리티

/**
 * 이미지를 최적화하여 Base64로 변환
 * @param {File} file - 업로드된 이미지 파일
 * @param {Object} options - 최적화 옵션
 * @returns {Promise<string>} - 압축된 Base64 이미지
 */
function optimizeImage(file, options = {}) {
    const {
        maxWidth = 1200,        // 최대 너비
        maxHeight = 800,        // 최대 높이
        quality = 0.8,          // 압축 품질 (0.1 ~ 1.0)
        format = 'image/jpeg'   // 출력 형식
    } = options;

    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        
        reader.onerror = () => reject(new Error('파일 읽기 실패'));
        
        reader.onload = function(e) {
            const img = new Image();
            
            img.onerror = () => reject(new Error('이미지 로드 실패'));
            
            img.onload = function() {
                try {
                    // 원본 크기
                    let width = img.width;
                    let height = img.height;
                    
                    // 비율 유지하면서 리사이징
                    if (width > maxWidth || height > maxHeight) {
                        const ratio = Math.min(maxWidth / width, maxHeight / height);
                        width = Math.floor(width * ratio);
                        height = Math.floor(height * ratio);
                    }
                    
                    // Canvas에 그리기
                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;
                    
                    const ctx = canvas.getContext('2d');
                    
                    // 이미지 품질 향상 설정
                    ctx.imageSmoothingEnabled = true;
                    ctx.imageSmoothingQuality = 'high';
                    
                    // 배경을 흰색으로 채우기 (PNG 투명도 처리)
                    if (format === 'image/jpeg') {
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillRect(0, 0, width, height);
                    }
                    
                    // 이미지 그리기
                    ctx.drawImage(img, 0, 0, width, height);
                    
                    // Base64로 변환
                    const optimizedBase64 = canvas.toDataURL(format, quality);
                    
                    // 압축 결과 로그
                    const originalSize = e.target.result.length;
                    const optimizedSize = optimizedBase64.length;
                    const reduction = ((1 - optimizedSize / originalSize) * 100).toFixed(1);
                    
                    console.log('🖼️ 이미지 최적화 완료:');
                    console.log(`  원본: ${(originalSize / 1024).toFixed(1)} KB`);
                    console.log(`  최적화: ${(optimizedSize / 1024).toFixed(1)} KB`);
                    console.log(`  감소율: ${reduction}%`);
                    console.log(`  크기: ${img.width}x${img.height} → ${width}x${height}`);
                    
                    resolve(optimizedBase64);
                    
                } catch (error) {
                    reject(error);
                }
            };
            
            img.src = e.target.result;
        };
        
        reader.readAsDataURL(file);
    });
}

/**
 * localStorage 용량 체크
 * @returns {Object} - 사용량 및 가용량 정보
 */
function checkStorageQuota() {
    try {
        const test = 'localStorage quota test';
        let total = 0;
        
        // 현재 저장된 전체 크기 계산
        for (let key in localStorage) {
            if (localStorage.hasOwnProperty(key)) {
                total += localStorage[key].length + key.length;
            }
        }
        
        // 대략적인 가용 용량 (브라우저마다 다름, 보통 5-10MB)
        const quota = 10 * 1024 * 1024; // 10MB 가정
        const used = total;
        const available = quota - used;
        const percentage = ((used / quota) * 100).toFixed(1);
        
        return {
            total: quota,
            used: used,
            available: available,
            percentage: percentage,
            usedMB: (used / 1024 / 1024).toFixed(2),
            availableMB: (available / 1024 / 1024).toFixed(2),
            totalMB: (quota / 1024 / 1024).toFixed(2)
        };
    } catch (error) {
        console.error('Storage quota check failed:', error);
        return null;
    }
}

/**
 * localStorage 공간 확보
 * @param {number} requiredSpace - 필요한 공간 (bytes)
 * @returns {boolean} - 공간 확보 성공 여부
 */
function freeUpStorage(requiredSpace) {
    const quota = checkStorageQuota();
    
    if (!quota) return false;
    
    if (quota.available < requiredSpace) {
        // 오래된 백업 데이터 삭제 등의 로직
        console.warn('⚠️ localStorage 공간 부족');
        return false;
    }
    
    return true;
}

/**
 * 파일 크기를 사람이 읽기 쉬운 형식으로 변환
 * @param {number} bytes - 바이트 크기
 * @returns {string} - 포맷된 문자열
 */
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
}

// Export functions
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        optimizeImage,
        checkStorageQuota,
        freeUpStorage,
        formatFileSize
    };
}
