# 🎯 AI Pin & Fit 브라우저 - 간편 설치 가이드

> **Node.js 설치 불필요!** 다운로드 → 압축 해제 → 실행!

## 📥 다운로드

**웹사이트**: https://aiweb.kiam.kr/download.html

### Windows 사용자
- **파일**: AI-Pin-Fit-Browser-1.0.0-Portable-Win.zip (104 MB)
- **다운로드**: https://aiweb.kiam.kr/downloads/AI-Pin-Fit-Browser-1.0.0-Portable-Win.zip

### Linux 사용자
- **AppImage**: AI-Pin-Fit-Browser-1.0.0.AppImage (101 MB)
  - https://aiweb.kiam.kr/downloads/AI-Pin-Fit-Browser-1.0.0.AppImage
- **DEB 패키지**: ai-pin-fit-browser_1.0.0_amd64.deb (70 MB)
  - https://aiweb.kiam.kr/downloads/ai-pin-fit-browser_1.0.0_amd64.deb

---

## 🪟 Windows 설치 (추천!)

### 1️⃣ 다운로드
```
AI-Pin-Fit-Browser-1.0.0-Portable-Win.zip 다운로드
```

### 2️⃣ 압축 해제
- ZIP 파일 우클릭 → "압축 풀기" 또는 "Extract All"
- 원하는 폴더에 압축 해제 (예: `C:\Programs\AI-Browser`)

### 3️⃣ 실행
```
압축 해제한 폴더 → win-unpacked 폴더 열기
→ "AI Pin & Fit Browser.exe" 더블클릭!
```

### 4️⃣ 로그인
- 웹사이트에서 먼저 회원가입: https://aiweb.kiam.kr
- 브라우저에서 같은 계정으로 로그인

---

## 🐧 Linux 설치

### 방법 1: AppImage (더 간단!)

```bash
# 다운로드
wget https://aiweb.kiam.kr/downloads/AI-Pin-Fit-Browser-1.0.0.AppImage

# 실행 권한 부여
chmod +x AI-Pin-Fit-Browser-1.0.0.AppImage

# 실행
./AI-Pin-Fit-Browser-1.0.0.AppImage
```

### 방법 2: DEB 패키지 (Ubuntu/Debian)

```bash
# 다운로드
wget https://aiweb.kiam.kr/downloads/ai-pin-fit-browser_1.0.0_amd64.deb

# 설치
sudo dpkg -i ai-pin-fit-browser_1.0.0_amd64.deb

# 실행 (시작 메뉴 또는 터미널)
ai-pin-fit-browser
```

---

## 💡 특징

✅ **Node.js 설치 불필요** - 즉시 실행 가능!
✅ **Chrome/Edge와 함께 사용** - 충돌 없음
✅ **간편한 제거** - 폴더 삭제로 완전 제거
✅ **보안** - JWT 기반 안전한 인증
✅ **AI 기능** - DeepSeek AI 채팅
✅ **매칭 엔진** - FIT & PIN 매칭

---

## 🔧 문제 해결

### Windows: "Windows에서 PC를 보호했습니다" 메시지

1. "추가 정보" 클릭
2. "실행" 클릭
3. *(정상적인 보안 경고입니다)*

### Linux: AppImage가 실행되지 않음

```bash
# FUSE 설치 (필요한 경우)
sudo apt install fuse libfuse2

# 다시 실행
./AI-Pin-Fit-Browser-1.0.0.AppImage
```

### 로그인 실패

1. 먼저 웹사이트에서 회원가입: https://aiweb.kiam.kr
2. 이메일 인증 확인
3. 같은 계정으로 브라우저 로그인

---

## 🗑️ 제거 방법

### Windows
1. 브라우저 종료
2. 설치 폴더 삭제 (예: `C:\Programs\AI-Browser`)
3. 바탕화면 바로가기 삭제 (있는 경우)

### Linux (AppImage)
1. AppImage 파일 삭제
```bash
rm AI-Pin-Fit-Browser-1.0.0.AppImage
```

### Linux (DEB)
```bash
sudo apt remove ai-pin-fit-browser
```

---

## 📞 지원

- **웹사이트**: https://aiweb.kiam.kr
- **이메일**: support@aiweb.kiam.kr
- **설치 가이드**: https://aiweb.kiam.kr/docs/install.html
- **60가지 핵심 기능**: https://aiweb.kiam.kr/docs/features.html

---

## 📋 시스템 요구사항

| 항목 | 요구사항 |
|------|----------|
| OS | Windows 10/11 (64비트), Linux (64비트) |
| RAM | 4GB 이상 권장 |
| 디스크 | 500MB 이상 여유 공간 |
| 네트워크 | 인터넷 연결 필수 |
| Node.js | **설치 불필요!** ✅ |

---

## 🚀 빠른 시작

```bash
# Windows
1. ZIP 다운로드
2. 압축 해제
3. AI Pin & Fit Browser.exe 실행

# Linux (AppImage)
wget https://aiweb.kiam.kr/downloads/AI-Pin-Fit-Browser-1.0.0.AppImage
chmod +x AI-Pin-Fit-Browser-1.0.0.AppImage
./AI-Pin-Fit-Browser-1.0.0.AppImage
```

---

## 🎉 완료!

이제 AI Pin & Fit 브라우저를 사용할 준비가 되었습니다!

**첫 실행 시**:
1. 웹사이트에서 회원가입: https://aiweb.kiam.kr
2. 브라우저에서 로그인
3. AI 채팅, FIT 매칭 등 60가지 기능 활용!

---

© 2026 AI Pin & Fit Team. All rights reserved.
