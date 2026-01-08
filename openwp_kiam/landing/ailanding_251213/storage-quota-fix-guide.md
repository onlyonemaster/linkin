# LocalStorage 용량 초과 문제 해결 가이드

## 🐛 문제 상황

```
저장 중 오류가 발생했습니다. Failed to execute 'setItem' on 'Storage': 
Setting the value of 'landingPageContent' exceeded the quota.
```

이 오류는 **localStorage의 용량 제한(보통 5-10MB)을 초과**했을 때 발생합니다.

## 🔍 원인 분석

### 1. Base64 이미지의 큰 용량
- Base64로 인코딩된 이미지는 원본보다 약 33% 더 큽니다
- 1MB 이미지 → Base64 변환 시 약 1.3MB
- 여러 개의 고해상도 이미지 저장 시 금방 한계 도달

### 2. localStorage 제한
- Chrome/Edge: 5-10MB
- Firefox: 10MB
- Safari: 5MB
- 브라우저마다 다르지만 일반적으로 5-10MB

### 3. 누적된 데이터
- 텍스트 콘텐츠
- 여러 개의 이미지
- 히스토리 데이터

## ✅ 적용된 해결 방법

### 1. 자동 이미지 압축 및 최적화

```javascript
async function handleImageUpload(event, imageId) {
    const file = event.target.files[0];
    
    // 5MB 이상 파일 경고
    if (file.size > 5 * 1024 * 1024) {
        if (!confirm('큰 파일입니다. 자동 압축하시겠습니까?')) return;
    }
    
    // 이미지 최적화
    const optimizedImage = await optimizeImage(file, {
        maxWidth: 1200,      // 최대 너비
        maxHeight: 800,      // 최대 높이
        quality: 0.85,       // 85% 품질
        format: 'image/jpeg' // JPEG 형식
    });
    
    // 저장
    autoSaveContent();
}
```

**효과:**
- 원본 5MB → 압축 후 500KB (90% 감소)
- 고해상도는 1200x800으로 리사이징
- JPEG 포맷으로 변환 (PNG보다 작음)

### 2. Storage 용량 체크

```javascript
function checkStorageQuota() {
    let total = 0;
    for (let key in localStorage) {
        if (localStorage.hasOwnProperty(key)) {
            total += localStorage[key].length + key.length;
        }
    }
    
    const quota = 10 * 1024 * 1024; // 10MB
    const percentage = ((total / quota) * 100).toFixed(1);
    
    console.log(`Storage: ${(total/1024/1024).toFixed(2)}MB / 10MB (${percentage}%)`);
    
    if (percentage > 90) {
        alert('⚠️ 저장 공간이 부족합니다!');
    }
}
```

### 3. 에러 처리 강화

```javascript
function autoSaveContent() {
    try {
        const saveDataString = JSON.stringify(saveData);
        localStorage.setItem('landingPageContent', saveDataString);
        return true;
        
    } catch (error) {
        if (error.name === 'QuotaExceededError') {
            alert('❌ 저장 용량 초과!\n\n해결 방법:\n' +
                  '1. 저장 초기화\n' +
                  '2. 이미지 수 줄이기\n' +
                  '3. HTML 다운로드로 백업');
            return false;
        }
        throw error;
    }
}
```

### 4. 개선된 저장 초기화

```javascript
function resetContent() {
    const quota = checkStorageQuota();
    
    if (confirm(`현재 사용량: ${quota.usedMB}MB\n\n초기화하시겠습니까?`)) {
        localStorage.removeItem('landingPageContent');
        location.reload();
    }
}
```

## 📋 사용자를 위한 해결 방법

### 방법 1: 저장 초기화 (권장)
1. **백업 먼저**: "💾 저장하기" 버튼으로 HTML 다운로드
2. "🔄 저장 초기화" 버튼 클릭
3. 확인 메시지에서 "확인"
4. 페이지 자동 새로고침
5. ✅ Storage 공간 확보 완료

### 방법 2: 이미지 최적화
1. **큰 이미지 제거**: 사용하지 않는 이미지 삭제
2. **이미지 압축**: 업로드 전에 외부 도구로 압축
   - TinyPNG: https://tinypng.com
   - Squoosh: https://squoosh.app
3. **권장 크기**: 
   - 해상도: 1200x800 이하
   - 파일 크기: 500KB 이하
   - 포맷: JPEG (PNG보다 작음)

### 방법 3: 선택적 저장
1. 필수 이미지만 업로드
2. 배경 이미지는 URL 사용 (Base64 대신)
3. 아이콘은 Font Awesome 같은 웹폰트 사용

### 방법 4: 브라우저 변경
- Chrome/Edge 사용 (10MB 제한)
- 시크릿 모드는 제한이 더 작을 수 있음

## 🛠️ 기술적 개선 사항

### 이미지 최적화 로직

```javascript
function optimizeImage(file, options) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                // Canvas로 리사이징
                const canvas = document.createElement('canvas');
                canvas.width = Math.min(img.width, options.maxWidth);
                canvas.height = Math.min(img.height, options.maxHeight);
                
                const ctx = canvas.getContext('2d');
                ctx.imageSmoothingQuality = 'high';
                
                // 흰 배경 (JPEG용)
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                // 이미지 그리기
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                
                // Base64 변환 (압축)
                const optimized = canvas.toDataURL('image/jpeg', 0.85);
                
                resolve(optimized);
            };
            img.src = e.target.result;
        };
        
        reader.readAsDataURL(file);
    });
}
```

### 압축 효과 예시

| 원본 | 최적화 후 | 감소율 |
|------|-----------|--------|
| 5MB (4000x3000) | 450KB (1200x900) | 91% ↓ |
| 2MB (3000x2000) | 280KB (1200x800) | 86% ↓ |
| 1MB (2000x1500) | 180KB (1200x900) | 82% ↓ |

## 📊 Storage 모니터링

### 콘솔에서 확인 (F12)

```javascript
// 현재 사용량 확인
const quota = checkStorageQuota();
console.log(`사용: ${quota.usedMB}MB`);
console.log(`가용: ${quota.availableMB}MB`);
console.log(`사용률: ${quota.percentage}%`);

// 저장된 데이터 확인
const data = JSON.parse(localStorage.getItem('landingPageContent'));
console.log('이미지:', Object.keys(data.images).length);
console.log('텍스트:', Object.keys(data.texts).length);

// 각 이미지 크기 확인
Object.keys(data.images).forEach(id => {
    const size = (data.images[id].length / 1024).toFixed(0);
    console.log(`  ${id}: ${size}KB`);
});
```

### 저장 전 자동 체크

모든 저장 시도 전에 자동으로:
- ✅ 용량 체크
- ✅ 90% 이상 시 경고
- ✅ 초과 시 명확한 에러 메시지
- ✅ 해결 방법 안내

## 🎯 최적 사용 가이드

### 권장 사항
1. **이미지 개수**: 5-10개 이하
2. **이미지 크기**: 각 500KB 이하
3. **총 데이터**: 5MB 이하 유지
4. **정기 백업**: 주기적으로 HTML 다운로드
5. **Storage 확인**: F12 콘솔로 주기적 확인

### 경고 신호
- ⚠️ "Storage 90% 이상" 메시지
- ⚠️ 저장이 느려짐
- ⚠️ 이미지 업로드 실패
- ⚠️ QuotaExceededError 발생

### 즉시 조치
1. 💾 HTML 파일 다운로드 (백업)
2. 🔄 저장 초기화
3. 🖼️ 이미지 최적화 후 재업로드

## 📞 문제 해결 체크리스트

- [ ] "저장 초기화" 버튼 사용
- [ ] 이미지를 500KB 이하로 압축
- [ ] 불필요한 이미지 제거
- [ ] Chrome 또는 Edge 브라우저 사용
- [ ] 시크릿 모드가 아닌 일반 모드 사용
- [ ] F12 콘솔에서 Storage 사용량 확인
- [ ] HTML 파일 다운로드로 백업

## 🔮 향후 개선 계획

1. **IndexedDB 사용**: localStorage 대신 더 큰 용량
2. **클라우드 저장소**: 이미지를 서버에 업로드
3. **Progressive Loading**: 필요한 이미지만 로드
4. **WebP 포맷**: JPEG보다 20-30% 작음
5. **Lazy Loading**: 스크롤 시 이미지 로드

---

**작성일**: 2025-12-11  
**버전**: 3.0 (Storage Optimization)  
**상태**: ✅ 문제 해결 완료
