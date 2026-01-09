# 📦 K-AIBA 시스템 백업

## 📋 백업 개요

이 디렉토리는 K-AIBA 플랫폼의 전체 시스템 백업을 포함합니다.

---

## 🗂️ 백업 구조

```
backup/
├── backup_YYYYMMDD_HHMMSS/     # 타임스탬프별 백업
│   ├── database/                # 데이터베이스 백업
│   │   └── kaibizdb_full.sql
│   ├── source/                  # 소스 코드 백업
│   │   └── kaibiz_source.tar.gz
│   ├── config/                  # 설정 파일 백업
│   │   ├── env                  # 환경 변수
│   │   ├── *.php                # PHP 설정 파일
│   │   ├── 00-kaiba.kiam.kr.conf # Apache 설정
│   │   └── ssl/                 # SSL 인증서
│   └── BACKUP_INFO.txt          # 백업 정보 파일
└── latest -> backup_YYYYMMDD_HHMMSS/  # 최신 백업 링크
```

---

## 📦 최신 백업 정보

**백업 일시**: 2026-01-08 22:14:25  
**백업 크기**: 7.2M  
**백업 경로**: `/var/www/webapp/kaibiz/backup/backup_20260108_221425/`

### 포함된 내용
1. **데이터베이스** (293K)
   - 전체 테이블 스키마 및 데이터
   - users, projects, payments, ceo_club, policy_sources 등

2. **소스 코드** (6.9M)
   - PHP 애플리케이션 코드
   - 뷰 템플릿, 컨트롤러, 모델
   - 공개 자산 (CSS, JS, 이미지)

3. **설정 파일**
   - 환경 변수 (.env)
   - PHP 설정 파일 (config/*.php)
   - Apache VirtualHost 설정
   - SSL 인증서

---

## 🔄 복원 방법

### 1️⃣ 전체 시스템 복원 (간편 방법)

**롤백 스크립트 사용** (권장):
```bash
# 최신 백업으로 롤백
bash /var/www/webapp/kaibiz/backup/latest/ROLLBACK.sh

# 특정 백업으로 롤백
bash /var/www/webapp/kaibiz/backup/backup_20260108_221425/ROLLBACK.sh
```

**⚠️ 주의**: 롤백 스크립트는 현재 시스템을 완전히 백업 시점으로 복원합니다!

---

### 2️⃣ 수동 복원 (고급)

#### 데이터베이스 복원
```bash
# 백업 파일 위치로 이동
cd /var/www/webapp/kaibiz/backup/latest

# 데이터베이스 복원
mysql -u kaibiz -p kaibizdb < database/kaibizdb_full.sql
```

#### 소스 코드 복원
```bash
# 기존 소스 백업 (선택)
mv /var/www/webapp/kaibiz /var/www/webapp/kaibiz.old

# 소스 코드 복원
cd /var/www/webapp
tar -xzf kaibiz/backup/latest/source/kaibiz_source.tar.gz
```

#### 설정 파일 복원
```bash
cd /var/www/webapp/kaibiz/backup/latest

# 환경 변수 복원
cp config/env /var/www/webapp/kaibiz/.env

# PHP 설정 복원
cp config/*.php /var/www/webapp/kaibiz/config/

# Apache 설정 복원
sudo cp config/00-kaiba.kiam.kr.conf /etc/httpd/conf.d/

# Apache 재시작
sudo systemctl restart httpd
```

---

## 📝 백업 정책

### 자동 백업
- **주기**: 수동 실행
- **보관 기간**: 무제한 (수동 삭제)
- **위치**: `/var/www/webapp/kaibiz/backup/`

### 백업 생성 명령
```bash
# 전체 백업 실행
bash /tmp/full_backup.sh

# 또는 Git 커밋 후 백업
cd /var/www/webapp/kaibiz
git add -A
git commit -m "변경사항 설명"
git push origin genspark_ai_developer
# 백업 스크립트 실행
```

---

## ⚠️ 주의사항

### 백업 시
1. **Git 커밋 확인**: 백업 전 모든 변경사항 커밋
2. **디스크 공간**: 백업 전 충분한 디스크 공간 확인
3. **권한 확인**: root 또는 sudo 권한 필요

### 복원 시
1. **백업 검증**: 복원 전 백업 파일 무결성 확인
2. **서비스 중지**: 복원 중 Apache/MySQL 서비스 영향
3. **테스트 환경**: 가능하면 테스트 환경에서 먼저 복원 테스트

---

## 🔐 보안

- **.env 파일**: 민감한 정보 포함 (DB 비밀번호, API 키)
- **SSL 인증서**: 프라이빗 키 포함
- **접근 권한**: 백업 디렉토리는 root만 접근 가능

```bash
# 백업 디렉토리 권한 설정
sudo chmod 700 /var/www/webapp/kaibiz/backup
sudo chown -R root:root /var/www/webapp/kaibiz/backup
```

---

## 📊 백업 히스토리

| 백업 일시 | 크기 | 타입 | 비고 |
|-----------|------|------|------|
| 2026-01-08 22:14 | 7.2M | 전체 | **[최신]** 정책 소스 자동화 기능 추가 |
| 2026-01-06 01:12 | 7.1M | 전체 | 관리자 이메일 변경 후 |

### 2026-01-08 백업 변경사항
1. ✅ 모바일 햄버거 메뉴 우측 정렬 구현
2. ✅ '고객지원' → '회원지원' 용어 변경 (8개 파일)
3. ✅ 정책 소스 URL 개선 (policy_list_url 우선 사용)
4. ✅ 정책 소스 리스트 URL 자동 발견 기능 추가
5. ✅ 샘플 수집 기능 추가 (각 소스당 3개)
6. ✅ Admin 계정 user_id 변경 (user1 → admin)
7. ✅ 정책 수집 데이터 전체 삭제

---

## 💡 복원 팁

### 부분 복원
특정 파일만 복원이 필요한 경우:

```bash
# 데이터베이스만 복원
mysql -u root -p kaibizdb < backup/latest/database/kaibizdb_full.sql

# 특정 설정 파일만 복원
cp backup/latest/config/app.php /var/www/webapp/kaibiz/config/

# 소스에서 특정 파일 추출
tar -xzf backup/latest/source/kaibiz_source.tar.gz \
    kaibiz/app/Controllers/AdminController.php
```

### 백업 확인
```bash
# 데이터베이스 백업 내용 확인
head -50 backup/latest/database/kaibizdb_full.sql

# 소스 백업 내용 확인
tar -tzf backup/latest/source/kaibiz_source.tar.gz | head -20

# 설정 파일 확인
ls -lh backup/latest/config/
```

---

## 📞 문의

백업/복원 관련 문제 발생 시:
- **관리자**: admin@kaiba.kiam.kr
- **GitHub**: https://github.com/onlyonemain/openserver

---

**마지막 업데이트**: 2026-01-08  
**작성자**: 아리 (AI 개발자)
