# AI Pin & Fit 브라우저 설치 매뉴얼 📖

**버전**: 1.0.0  
**최종 업데이트**: 2026-01-12  
**난이도**: 초급 ~ 중급

---

## 📋 목차

1. [시작하기 전에](#시작하기-전에)
2. [시스템 요구사항](#시스템-요구사항)
3. [설치 방법](#설치-방법)
4. [빌드 방법](#빌드-방법)
5. [실행 및 사용](#실행-및-사용)
6. [문제 해결](#문제-해결)
7. [FAQ](#faq)

---

## 🎯 시작하기 전에

### 이 브라우저는?

**AI Pin & Fit 브라우저**는 Electron 기반의 데스크톱 웹 브라우저입니다:
- 🌐 Chromium 엔진 기반 - Chrome과 100% 호환
- 🤖 AI 채팅 - DeepSeek 실시간 대화
- 🎯 FIT 매칭 - 적합성 기반 추천
- 📍 PIN 매칭 - 정확성 기반 검색
- 👤 프로필 관리 - 사용자 맞춤 서비스

### 필요한 것

- ✅ 컴퓨터 (Windows, macOS, Linux)
- ✅ 인터넷 연결
- ✅ Node.js (자동 설치 가능)
- ✅ 약 30분의 시간

---

## 💻 시스템 요구사항

### 최소 사양

| 항목 | 요구사항 |
|------|----------|
| **운영체제** | Windows 10/11, macOS 10.13+, Linux (Ubuntu 18.04+) |
| **프로세서** | Intel Core i3 이상 또는 동급 |
| **메모리** | 4GB RAM |
| **저장공간** | 500MB 이상 여유 공간 |
| **네트워크** | 인터넷 연결 필수 |
| **Node.js** | 16.x 이상 |
| **npm** | 8.x 이상 |

### 권장 사양

| 항목 | 권장사항 |
|------|----------|
| **메모리** | 8GB RAM 이상 |
| **저장공간** | 1GB 이상 |
| **네트워크** | 광대역 인터넷 |

---

## 📥 설치 방법

### Step 1: Node.js 설치 확인

#### Windows/macOS/Linux

터미널(명령 프롬프트)을 열고 다음 명령어를 입력:

```bash
node --version
npm --version
```

**결과 예시**:
```
v16.20.0
8.19.0
```

#### Node.js가 설치되지 않은 경우

1. **공식 웹사이트 방문**: https://nodejs.org/
2. **LTS 버전 다운로드** (왼쪽 버튼)
3. **설치 프로그램 실행** 및 기본 옵션으로 설치
4. **설치 확인**: 터미널을 다시 열고 `node --version` 실행

---

### Step 2: 브라우저 소스 코드 다운로드

#### 방법 1: 웹사이트에서 다운로드 (권장)

1. 브라우저로 접속: https://aiweb.kiam.kr/download.html
2. **"다운로드"** 버튼 클릭
3. `ai-pin-fit-browser-1.0.0-source.tar.gz` 파일 다운로드

#### 방법 2: 직접 URL 접속

```bash
# Linux/macOS
wget https://aiweb.kiam.kr/downloads/ai-pin-fit-browser-1.0.0-source.tar.gz

# Windows (PowerShell)
Invoke-WebRequest -Uri "https://aiweb.kiam.kr/downloads/ai-pin-fit-browser-1.0.0-source.tar.gz" -OutFile "ai-pin-fit-browser-1.0.0-source.tar.gz"
```

---

### Step 3: 압축 해제

#### Linux/macOS

```bash
# 다운로드한 위치로 이동 (예: 다운로드 폴더)
cd ~/Downloads

# 압축 해제
tar -xzf ai-pin-fit-browser-1.0.0-source.tar.gz

# 디렉토리 이동
cd browser
```

#### Windows

**방법 1: 7-Zip 사용**
1. 7-Zip 설치 (https://www.7-zip.org/)
2. 파일 우클릭 → **7-Zip** → **압축 풀기**
3. 압축 해제된 `browser` 폴더로 이동

**방법 2: PowerShell 사용**
```powershell
# 다운로드한 위치로 이동
cd $HOME\Downloads

# 압축 해제 (tar 명령어 사용)
tar -xzf ai-pin-fit-browser-1.0.0-source.tar.gz

# 디렉토리 이동
cd browser
```

---

### Step 4: 의존성 설치

터미널에서 다음 명령어 실행:

```bash
npm install
```

**예상 소요 시간**: 2-5분 (인터넷 속도에 따라 다름)

**출력 예시**:
```
added 339 packages in 24s
```

⚠️ **경고 메시지가 나타나도 정상입니다**:
- `deprecated` 경고는 무시 가능
- `vulnerability` 경고는 개발 환경에서는 영향 없음

---

### Step 5: 설치 확인

다음 명령어로 파일 구조 확인:

```bash
ls -la
```

**확인해야 할 파일들**:
- ✅ `main.js` - 메인 프로세스
- ✅ `preload.js` - 프리로드 스크립트
- ✅ `package.json` - 프로젝트 설정
- ✅ `renderer/` - 렌더러 파일들
- ✅ `node_modules/` - 의존성 패키지

---

## 🚀 실행 방법

### 개발 모드 실행 (권장)

```bash
npm run dev
```

**또는**

```bash
npm start
```

**실행 결과**:
- AI Pin & Fit 브라우저 창이 자동으로 열립니다
- 로그인 화면이 표시됩니다

### 첫 실행 시 화면

![브라우저 첫 화면]
```
┌─────────────────────────────────────────┐
│   🔮 AI Pin & Fit 브라우저              │
│                                         │
│   환영합니다!                           │
│                                         │
│   [로그인]  [회원가입]                  │
│                                         │
└─────────────────────────────────────────┘
```

---

## 🔨 빌드 방법 (선택사항)

프로덕션용 실행 파일을 만들고 싶다면 빌드를 수행하세요.

### Linux용 빌드

```bash
npm run build:linux
```

**생성되는 파일** (dist 폴더):
- `ai-pin-fit-browser-1.0.0.AppImage` (실행 파일)
- `ai-pin-fit-browser_1.0.0_amd64.deb` (설치 패키지)

### Windows용 빌드

⚠️ **Windows 환경에서만 실행 가능**

```bash
npm run build:win
```

**생성되는 파일** (dist 폴더):
- `AI Pin & Fit Browser Setup 1.0.0.exe` (설치 프로그램)

### macOS용 빌드

⚠️ **macOS 환경에서만 실행 가능**

```bash
npm run build:mac
```

**생성되는 파일** (dist 폴더):
- `AI Pin & Fit Browser-1.0.0.dmg` (설치 이미지)

---

## 📱 사용 방법

### 1️⃣ 회원가입

처음 사용자는 회원가입이 필요합니다:

1. 브라우저 실행
2. **"회원가입"** 클릭
3. 정보 입력:
   - 이메일 주소
   - 사용자명
   - 비밀번호 (8자 이상)
4. **"가입하기"** 클릭
5. 이메일 확인 (인증 메일 수신)

### 2️⃣ 로그인

#### 테스트 계정 (즉시 사용 가능)

```
이메일: verified@example.com
비밀번호: Test1234!
```

#### 본인 계정

회원가입 후 이메일 인증을 완료하면 로그인 가능합니다.

### 3️⃣ 브라우징

로그인 후:
- **주소창**: URL 입력 또는 검색어 입력
- **탐색 버튼**: 뒤로, 앞으로, 새로고침, 홈
- **AI 사이드바**: 오른쪽 패널에서 AI 채팅 사용

### 4️⃣ AI 기능 사용

#### AI 채팅
1. 오른쪽 사이드바의 **"AI 채팅"** 탭 클릭
2. 질문 입력
3. Enter 또는 **"전송"** 클릭
4. AI 응답 확인

#### FIT 매칭
1. 사이드바의 **"FIT 매칭"** 탭 클릭
2. 검색어 입력
3. 매칭 타입 선택 (콘텐츠/도구/솔루션/학습)
4. **"매칭"** 버튼 클릭

#### PIN 매칭
1. 사이드바의 **"PIN 매칭"** 탭 클릭
2. 정확한 키워드 입력
3. 매칭 타입 선택 (정확/기술/API)
4. **"매칭"** 버튼 클릭

---

## 🔧 문제 해결

### 문제 1: Node.js 버전 오류

**증상**:
```
Error: Node.js version 14.x is not supported
```

**해결 방법**:
1. Node.js 16.x 이상 설치: https://nodejs.org/
2. 터미널 재시작
3. `node --version`으로 확인

---

### 문제 2: npm install 실패

**증상**:
```
npm ERR! code EACCES
```

**해결 방법 (Linux/macOS)**:
```bash
# npm 캐시 삭제
npm cache clean --force

# 권한 문제 해결
sudo chown -R $USER ~/.npm
sudo chown -R $USER /usr/local/lib/node_modules

# 재시도
npm install
```

**해결 방법 (Windows)**:
1. 관리자 권한으로 PowerShell 실행
2. `npm cache clean --force`
3. `npm install` 재시도

---

### 문제 3: Electron 실행 오류

**증상** (Linux):
```
Error: Cannot open display
```

**해결 방법**:
```bash
# X11 설치 (Ubuntu/Debian)
sudo apt-get install xvfb

# Display 설정
export DISPLAY=:0

# 재실행
npm run dev
```

**증상** (Windows/macOS):
```
Electron failed to start
```

**해결 방법**:
1. 안티바이러스 일시 중지
2. node_modules 재설치:
   ```bash
   rm -rf node_modules
   npm install
   ```

---

### 문제 4: API 연결 오류

**증상**:
```
API Error: Cannot connect to server
```

**해결 방법**:
1. 인터넷 연결 확인
2. 서버 상태 확인: https://aiweb.kiam.kr
3. 방화벽 설정 확인:
   - Windows: Windows Defender 방화벽
   - macOS: 시스템 환경설정 → 보안 및 개인 정보 보호
   - Linux: `sudo ufw status`

---

### 문제 5: 로그인 실패

**증상**:
```
로그인 실패: 잘못된 이메일 또는 비밀번호
```

**해결 방법**:
1. 이메일 주소 확인 (오타 확인)
2. 비밀번호 대소문자 확인
3. 이메일 인증 완료 확인
4. 테스트 계정 사용:
   ```
   verified@example.com / Test1234!
   ```

---

### 문제 6: 빌드 오류

**증상**:
```
Error: electron-builder error
```

**해결 방법**:

#### Linux
```bash
# 필요한 패키지 설치 (Ubuntu/Debian)
sudo apt-get install -y rpm

# 재빌드
npm run build:linux
```

#### Windows
```powershell
# 관리자 권한으로 실행
npm install --global windows-build-tools

# 재빌드
npm run build:win
```

#### macOS
```bash
# Xcode Command Line Tools 설치
xcode-select --install

# 재빌드
npm run build:mac
```

---

## ❓ FAQ (자주 묻는 질문)

### Q1: 무료인가요?
**A**: 네, AI Pin & Fit 브라우저는 완전 무료입니다.

### Q2: 인터넷 연결이 필요한가요?
**A**: 네, AI 기능과 사용자 인증을 위해 인터넷 연결이 필요합니다.

### Q3: Chrome 확장 프로그램을 사용할 수 있나요?
**A**: 현재 버전(1.0.0)에서는 지원하지 않습니다. 향후 업데이트 예정입니다.

### Q4: 북마크를 가져올 수 있나요?
**A**: 현재는 브라우저 내에서 새로 만들어야 합니다.

### Q5: 여러 탭을 열 수 있나요?
**A**: 현재 버전은 싱글 탭입니다. 멀티 탭은 v1.1.0에서 지원 예정입니다.

### Q6: 데이터는 안전한가요?
**A**: 네, 모든 통신은 HTTPS로 암호화되며, 비밀번호는 bcrypt로 해싱됩니다.

### Q7: macOS에서 "확인되지 않은 개발자" 경고가 뜹니다.
**A**: 
```
시스템 환경설정 → 보안 및 개인 정보 보호 → "확인 없이 열기" 클릭
```

### Q8: 언어를 변경할 수 있나요?
**A**: 현재는 한국어만 지원합니다. 영어 버전은 추후 추가 예정입니다.

### Q9: 업데이트는 어떻게 하나요?
**A**: 
1. 새 버전 다운로드: https://aiweb.kiam.kr/download.html
2. 압축 해제 및 재설치
3. 자동 업데이트는 향후 지원 예정

### Q10: 삭제는 어떻게 하나요?
**A**:
```bash
# 설치 디렉토리 삭제
rm -rf ~/Downloads/browser

# 또는 빌드된 앱 삭제 (Linux)
sudo rm /usr/bin/ai-pin-fit-browser
```

---

## 📞 지원 및 문의

### 이메일 지원
📧 support@aiweb.kiam.kr

### 웹사이트
🌐 https://aiweb.kiam.kr

### 문서
📚 https://aiweb.kiam.kr/docs/

### API 문서
📡 https://aiweb.kiam.kr/api

---

## 📝 추가 리소스

### 관련 문서
- [사용자 가이드](https://aiweb.kiam.kr/docs/)
- [개발자 문서](https://aiweb.kiam.kr/docs/)
- [API 레퍼런스](https://aiweb.kiam.kr/docs/)
- [계정 정보](/ACCOUNTS.md)

### 프로젝트 정보
- **버전**: 1.0.0
- **라이선스**: MIT (예정)
- **기술 스택**: Electron, Chromium, Node.js, PHP, MariaDB

---

## 🎉 설치 완료!

축하합니다! AI Pin & Fit 브라우저 설치가 완료되었습니다.

이제 다음을 시도해보세요:
1. ✅ 회원가입 또는 테스트 계정으로 로그인
2. ✅ 원하는 웹사이트 방문
3. ✅ AI 채팅으로 질문하기
4. ✅ FIT/PIN 매칭 기능 사용하기
5. ✅ 프로필에서 사용 통계 확인하기

**즐거운 브라우징 되세요!** 🚀

---

**문서 버전**: 1.0.0  
**최종 업데이트**: 2026-01-12  
**작성자**: AI Pin & Fit Team
