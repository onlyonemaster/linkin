/**
 * 서버 이미지 업로드 핸들러
 */

async function handleImageUploadNew(event, imageId) {
    const file = event.target.files[0];
    if (!file) return;

    if (!file.type.startsWith('image/')) {
        alert('이미지 파일만 업로드 가능합니다.');
        return;
    }

    const fileSizeMB = file.size / 1024 / 1024;
    if (fileSizeMB > 10) {
        alert('파일이 너무 큽니다. 최대 10MB까지 업로드 가능합니다.');
        return;
    }

    const container = document.querySelector('[data-image-id="' + imageId + '"]');
    if (!container) {
        alert('이미지 컨테이너를 찾을 수 없습니다.');
        return;
    }

    const overlay = container.querySelector('.image-upload-overlay p');
    const originalText = overlay ? overlay.textContent : '';
    if (overlay) {
        overlay.textContent = '이미지 업로드 중...';
    }

    try {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('section_id', imageId);
        formData.append('alt_text', '랜딩페이지 이미지');

        const response = await fetch('/landing/aimaker/upload', {
            method: 'POST',
            body: formData
        });

        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.error || '업로드 실패');
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.error || '업로드 실패');
        }

        const imageUrl = result.data.url;

        if (imageId === 'instructor-image') {
            const imgDiv = container.querySelector('.instructor-image');
            if (imgDiv) {
                imgDiv.style.backgroundImage = 'url(' + imageUrl + ')';
            }
        } else {
            const img = container.querySelector('img');
            if (img) {
                img.src = imageUrl;
            }
        }

        if (overlay) overlay.textContent = '업로드 완료!';
        setTimeout(function() {
            if (overlay) overlay.textContent = originalText;
        }, 2000);

        console.log('이미지 업로드 완료:', result.data);
        alert('이미지가 성공적으로 업로드되었습니다!');

    } catch (error) {
        console.error('이미지 업로드 오류:', error);
        if (overlay) overlay.textContent = originalText;
        alert('이미지 업로드 중 오류가 발생했습니다: ' + error.message);
    }
}

// 기존 handleImageUpload 함수를 새 함수로 교체
if (window.handleImageUpload) {
    window.handleImageUpload = handleImageUploadNew;
}
