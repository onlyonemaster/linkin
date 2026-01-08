# 📦 백업 관리

## 현재 사용 가능한 백업

### 1. backup_working_20251225_151924.tar.gz (102KB)
**생성일**: 2025-12-25 15:19 KST  
**상태**: ✅ 기본 기능 완벽 작동  
**포함 내용**:
- admin.html (limit=100, 로깅 추가)
- 전체 시스템 파일 (48개)
- **체크박스 기능 없음**

**주요 기능**:
- ✅ 데이터 로딩 정상
- ✅ 개별 상태 변경
- ✅ 필터링
- ✅ 통계 표시
- ❌ 체크박스 선택
- ❌ 일괄 작업

**복원 명령**:
```bash
cd /var/www/webapp/aicoding1223
tar -xzf backup_working_20251225_151924.tar.gz
```

---

### 2. backup_with_checkbox_20251225_154811.tar.gz (106KB) ⭐ 최신
**생성일**: 2025-12-25 15:48 KST  
**상태**: ✅ 모든 기능 완벽 작동  
**포함 내용**:
- admin.html (체크박스 + 일괄 작업 기능)
- 전체 시스템 파일 (49개)
- **체크박스 기능 포함**

**주요 기능**:
- ✅ 데이터 로딩 정상
- ✅ 개별 상태 변경
- ✅ 필터링
- ✅ 통계 표시
- ✅ 체크박스 선택 (개별/전체)
- ✅ 일괄 작업 (연락완료/처리완료)
- ✅ 선택 카운터

**복원 명령**:
```bash
cd /var/www/webapp/aicoding1223
tar -xzf backup_with_checkbox_20251225_154811.tar.gz
```

---

## 🔄 백업 선택 가이드

### 체크박스 기능이 필요 없다면
→ `backup_working_20251225_151924.tar.gz` 사용

### 체크박스 기능을 사용하려면 (권장)
→ `backup_with_checkbox_20251225_154811.tar.gz` 사용

### 문제 발생 시
1. 최신 백업(`backup_with_checkbox`)으로 복원 시도
2. 여전히 문제가 있다면 이전 백업(`backup_working`)으로 복원
3. 두 버전 모두 정상 작동 확인됨

---

## 📋 백업 비교표

| 항목 | backup_working | backup_with_checkbox |
|------|----------------|---------------------|
| 크기 | 102KB | 106KB |
| 파일 수 | 48개 | 49개 |
| 데이터 로딩 | ✅ | ✅ |
| 개별 상태 변경 | ✅ | ✅ |
| 필터링 | ✅ | ✅ |
| 통계 | ✅ | ✅ |
| **체크박스 선택** | ❌ | ✅ |
| **일괄 작업** | ❌ | ✅ |
| **선택 카운터** | ❌ | ✅ |
| 상태 | 안정적 | 안정적 ⭐ |

---

## 🎯 복원 시나리오

### 시나리오 1: admin.html만 문제
```bash
cd /var/www/webapp/aicoding1223
# 현재 파일 백업
cp admin.html admin.html.broken

# 최신 백업으로 복원
tar -xzf backup_with_checkbox_20251225_154811.tar.gz admin.html

# 브라우저 캐시 삭제 후 테스트
# Ctrl + Shift + R
```

### 시나리오 2: 체크박스 기능 제거하고 싶음
```bash
cd /var/www/webapp/aicoding1223
# 이전 버전으로 복원 (체크박스 없는 버전)
tar -xzf backup_working_20251225_151924.tar.gz admin.html
```

### 시나리오 3: 전체 시스템 복원
```bash
cd /var/www/webapp/aicoding1223
# 현재 상태 백업
tar -czf backup_before_restore_$(date +%Y%m%d_%H%M%S).tar.gz .

# 최신 백업으로 전체 복원
tar -xzf backup_with_checkbox_20251225_154811.tar.gz

# 백엔드 재시작
cd backend
npm install
pkill -f "node server.js"
nohup node server.js > server.log 2>&1 &
```

---

## 🔍 백업 검증

### 백업 파일 확인
```bash
cd /var/www/webapp/aicoding1223
ls -lh backup_*.tar.gz
```

결과:
```
-rw-r--r-- 1 root root 102K Dec 25 15:19 backup_working_20251225_151924.tar.gz
-rw-r--r-- 1 root root 106K Dec 25 15:48 backup_with_checkbox_20251225_154811.tar.gz
```

### 백업 무결성 확인
```bash
tar -tzf backup_working_20251225_151924.tar.gz > /dev/null && echo "✅ backup_working 정상"
tar -tzf backup_with_checkbox_20251225_154811.tar.gz > /dev/null && echo "✅ backup_with_checkbox 정상"
```

### 백업 내용 미리보기
```bash
# 파일 목록
tar -tzf backup_with_checkbox_20251225_154811.tar.gz | head -20

# admin.html 내용 확인 (압축 해제 없이)
tar -xzf backup_with_checkbox_20251225_154811.tar.gz admin.html -O | head -100
```

---

## 💡 백업 관리 팁

### 1. 주기적 백업
```bash
# 주요 변경 후 항상 백업
# 예: 새 기능 추가, 중요 수정 등

cd /var/www/webapp/aicoding1223
tar -czf backup_feature_name_$(date +%Y%m%d).tar.gz \
  --exclude='node_modules' --exclude='*.log' --exclude='.git' \
  *.html js/ css/ backend/ *.md .env
```

### 2. 백업 버전 관리
```
backup_working_YYYYMMDD_HHMMSS.tar.gz       # 기본 기능
backup_with_checkbox_YYYYMMDD_HHMMSS.tar.gz # 체크박스 추가
backup_feature_name_YYYYMMDD.tar.gz         # 특정 기능명
```

### 3. 오래된 백업 정리
```bash
# 30일 이상 된 백업 찾기
find /var/www/webapp/aicoding1223 -name "backup_*.tar.gz" -mtime +30

# 삭제 (주의!)
# find /var/www/webapp/aicoding1223 -name "backup_*.tar.gz" -mtime +30 -delete
```

### 4. 원격 백업
```bash
# 다른 서버로 백업
scp backup_with_checkbox_20251225_154811.tar.gz user@backup-server:/backups/

# 또는 클라우드 (예: AWS S3)
# aws s3 cp backup_with_checkbox_20251225_154811.tar.gz s3://my-bucket/backups/
```

---

## 📊 현재 시스템 상태

### 백엔드
- ✅ 서버 실행 중 (PID 912048)
- ✅ API 정상 작동
- ✅ 29개 신청 데이터

### 프론트엔드
- ✅ admin.html (체크박스 기능 포함)
- ✅ login.html (인증 시스템)
- ✅ index.html (신청 폼)

### 데이터베이스
- ✅ MariaDB 정상
- ✅ applications 테이블
- ✅ admin_memo 컬럼
- ✅ status ENUM (pending, contacted, completed)

---

## 🎯 권장 사항

### 현재 사용
→ **backup_with_checkbox_20251225_154811.tar.gz** (최신, 모든 기능)

### 문제 발생 시
1. 최신 백업 복원 시도
2. 여전히 문제? → 이전 백업 시도
3. 여전히 문제? → Git 커밋 히스토리 확인

### 다음 백업 시기
- 새로운 기능 추가 시
- 중요한 수정 후
- 또는 1주일마다

---

**마지막 업데이트**: 2025-12-25 15:48 KST  
**백업 상태**: ✅ 2개 버전 사용 가능  
**권장 버전**: backup_with_checkbox_20251225_154811.tar.gz ⭐
