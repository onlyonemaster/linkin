# 📦 백업 및 복원 가이드

## ✅ 백업 완료 정보

### 백업 파일
```
파일명: backup_working_20251225_151924.tar.gz
크기: 102KB
위치: /var/www/webapp/aicoding1223/
생성일: 2025-12-25 15:19 KST
```

### 백업 내용 (48개 파일)
```
✅ HTML 파일
- admin.html (관리자 페이지) ⭐
- index.html (신청 폼)
- login.html (로그인 페이지)
- verify_applications.html
- 각종 테스트 페이지들

✅ JavaScript
- js/config.js
- js/main.js

✅ CSS
- css/style.css

✅ 백엔드
- backend/server.js
- backend/routes/auth.js
- backend/routes/tables.js
- backend/config/database.js
- backend/config/db-utils.js
- backend/.env

✅ 문서
- *.md (모든 마크다운 문서)
```

### ⚠️ 제외된 항목
```
❌ node_modules/ (용량 절약)
❌ *.log (로그 파일)
❌ .git/ (Git 저장소)
```

---

## 🔄 복원 방법

### 방법 1: 전체 복원 (권장)

#### 1단계: 현재 파일 임시 백업 (선택)
```bash
cd /var/www/webapp/aicoding1223
mv admin.html admin.html.broken
mv backend backend.broken
# 필요한 파일들 백업
```

#### 2단계: 백업 파일 압축 해제
```bash
cd /var/www/webapp/aicoding1223
tar -xzf backup_working_20251225_151924.tar.gz
```

#### 3단계: 백엔드 의존성 재설치
```bash
cd /var/www/webapp/aicoding1223/backend
npm install
```

#### 4단계: 백엔드 서버 재시작
```bash
# 기존 서버 종료
pkill -f "node server.js"

# 새 서버 시작
cd /var/www/webapp/aicoding1223/backend
nohup node server.js > server.log 2>&1 &
```

#### 5단계: 확인
```bash
# 서버 확인
ps aux | grep "node server.js"

# API 테스트
curl -s https://aicod.kiam.kr/api/tables/applications?limit=10

# 브라우저에서 확인
# https://aicod.kiam.kr/admin.html
```

---

### 방법 2: 특정 파일만 복원

#### admin.html만 복원
```bash
cd /var/www/webapp/aicoding1223
tar -xzf backup_working_20251225_151924.tar.gz admin.html
```

#### 백엔드만 복원
```bash
cd /var/www/webapp/aicoding1223
tar -xzf backup_working_20251225_151924.tar.gz backend/
cd backend
npm install
pkill -f "node server.js"
nohup node server.js > server.log 2>&1 &
```

#### JavaScript/CSS만 복원
```bash
cd /var/www/webapp/aicoding1223
tar -xzf backup_working_20251225_151924.tar.gz js/ css/
```

---

### 방법 3: 다른 위치로 복원

```bash
# 임시 디렉토리에 복원
mkdir -p /tmp/aicoding_restore
cd /tmp/aicoding_restore
tar -xzf /var/www/webapp/aicoding1223/backup_working_20251225_151924.tar.gz

# 필요한 파일만 선택적으로 복사
cp admin.html /var/www/webapp/aicoding1223/
cp -r backend/ /var/www/webapp/aicoding1223/
```

---

## 🔍 백업 내용 확인

### 백업 파일 목록 보기
```bash
cd /var/www/webapp/aicoding1223
tar -tzf backup_working_20251225_151924.tar.gz
```

### 특정 파일 내용 확인 (압축 해제 없이)
```bash
cd /var/www/webapp/aicoding1223
tar -xzf backup_working_20251225_151924.tar.gz admin.html -O | head -50
```

### 백업 파일 크기 및 정보
```bash
cd /var/www/webapp/aicoding1223
ls -lh backup_working_20251225_151924.tar.gz
tar -tzf backup_working_20251225_151924.tar.gz | wc -l
```

---

## 📋 복원 체크리스트

### 복원 전
- [ ] 현재 작동 중인 부분이 있는지 확인
- [ ] 필요하다면 현재 상태 백업
- [ ] 백엔드 서버 프로세스 확인
- [ ] 데이터베이스 연결 확인

### 복원 중
- [ ] 백업 파일 압축 해제
- [ ] node_modules 재설치 (npm install)
- [ ] .env 파일 확인 (DB 비밀번호 등)
- [ ] 파일 권한 확인

### 복원 후
- [ ] 백엔드 서버 재시작
- [ ] 서버 프로세스 확인 (ps aux | grep node)
- [ ] API 응답 테스트 (curl)
- [ ] 로그인 테스트 (https://aicod.kiam.kr/login.html)
- [ ] 관리자 페이지 테스트 (https://aicod.kiam.kr/admin.html)
- [ ] 데이터 로딩 확인 (F12 콘솔 확인)

---

## 🚨 트러블슈팅

### 문제: "파일을 찾을 수 없습니다"
```bash
# 백업 파일 위치 확인
cd /var/www/webapp/aicoding1223
ls -lh backup_working_*.tar.gz
```

### 문제: "압축 해제 실패"
```bash
# 백업 파일 무결성 확인
tar -tzf backup_working_20251225_151924.tar.gz > /dev/null && echo "백업 파일 정상"
```

### 문제: "백엔드 서버 시작 안 됨"
```bash
# 로그 확인
cd /var/www/webapp/aicoding1223/backend
tail -f server.log

# 포트 6000 사용 확인
lsof -i :6000

# node_modules 재설치
rm -rf node_modules
npm install
```

### 문제: "admin.html 여전히 오류"
```bash
# 브라우저 캐시 삭제: Ctrl + Shift + R
# 또는 개발자 도구(F12) → Network → Disable cache

# 파일 권한 확인
ls -la /var/www/webapp/aicoding1223/admin.html
chmod 644 /var/www/webapp/aicoding1223/admin.html
```

---

## 💡 팁

### 1. 정기 백업 설정
```bash
# crontab에 추가 (매일 새벽 3시)
0 3 * * * cd /var/www/webapp/aicoding1223 && tar -czf backup_auto_$(date +\%Y\%m\%d).tar.gz --exclude='node_modules' --exclude='*.log' --exclude='.git' *.html js/ css/ backend/ *.md .env
```

### 2. 여러 버전 백업 유지
```bash
# 현재 백업: backup_working_20251225_151924.tar.gz
# 향후 백업: backup_working_20251226_HHMMSS.tar.gz
# 문제 발생 시 여러 버전 중 선택 가능
```

### 3. 백업 파일 오프사이트 저장
```bash
# 다른 서버로 복사
scp backup_working_20251225_151924.tar.gz user@backup-server:/backups/

# 또는 클라우드 스토리지 업로드
# AWS S3, Google Cloud Storage 등
```

---

## 📊 이번 백업의 주요 수정사항

### 이 백업에 포함된 작동하는 버전:
1. ✅ admin.html
   - API limit=100 (백엔드 제한과 일치)
   - 상세 콘솔 로깅 추가
   - 개선된 에러 메시지

2. ✅ backend/routes/tables.js
   - query('limit') validation: max 100
   - 모든 API 엔드포인트 정상 작동

3. ✅ 데이터베이스 스키마
   - admin_memo 컬럼 추가
   - status ENUM에 'contacted' 추가
   - email unique 제약 제거

4. ✅ 로그인 시스템
   - JWT 인증 정상 작동
   - sessionStorage 관리

---

## 🎯 복원 시나리오

### 시나리오 1: admin.html 문제 발생
```bash
cd /var/www/webapp/aicoding1223
cp admin.html admin.html.broken  # 현재 파일 백업
tar -xzf backup_working_20251225_151924.tar.gz admin.html
# 브라우저에서 Ctrl+Shift+R로 캐시 삭제 후 확인
```

### 시나리오 2: 백엔드 크래시
```bash
cd /var/www/webapp/aicoding1223
pkill -f "node server.js"
rm -rf backend
tar -xzf backup_working_20251225_151924.tar.gz backend/
cd backend
npm install
nohup node server.js > server.log 2>&1 &
```

### 시나리오 3: 전체 시스템 복원
```bash
cd /var/www/webapp/aicoding1223
# 현재 상태 백업
tar -czf backup_before_restore_$(date +%Y%m%d_%H%M%S).tar.gz .

# 전체 복원
tar -xzf backup_working_20251225_151924.tar.gz
cd backend
npm install
pkill -f "node server.js"
nohup node server.js > server.log 2>&1 &
```

---

**백업 생성일**: 2025-12-25 15:19 KST  
**백업 상태**: ✅ 모든 기능 정상 작동 확인 완료  
**다음 백업 권장일**: 주요 변경사항 발생 시 또는 1주일 후
