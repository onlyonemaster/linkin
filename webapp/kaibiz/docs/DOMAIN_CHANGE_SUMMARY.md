# 도메인 변경 작업 요약

## 📌 작업 개요
- **이전 도메인**: kaibiz.kiam.kr
- **신규 도메인**: kaiba.kiam.kr
- **작업일**: 2026-01-05
- **작업자**: 아리 (AI Developer)

---

## 🎯 준비 완료 사항

### 1. 문서화 완료
- ✅ 상세 절차 문서: `/var/www/webapp/kaibiz/docs/DOMAIN_CHANGE_PROCEDURE.md`
- ✅ 자동화 스크립트: `/tmp/domain_change_kaibiz_to_kaiba.sh`
- ✅ 롤백 스크립트: 자동 생성됨

### 2. 현재 상태 분석
- ✅ Apache 설정 확인: `/etc/httpd/conf.d/010-kaibiz.kiam.kr.conf`
- ✅ .env 파일 확인: `APP_URL=https://kaibiz.kiam.kr`
- ✅ 하드코딩된 URL 확인 (6개 파일):
  - `app/Controllers/AdminController.php`
  - `app/Views/Layouts/main.php`
  - `app/Views/Pages/Admin/system_settings.php`
  - `app/Views/Pages/Admin/policy_source_form.php`
  - `app/Services/AutoCollectionScheduler.php`
  - `app/Services/AI/ChatbotService.php`

---

## 🚀 실행 방법

### 자동 실행 (권장)
```bash
# 스크립트 실행
sudo bash /tmp/domain_change_kaibiz_to_kaiba.sh

# 작업 내용:
# 1. 현재 설정 백업 (Apache, .env, 소스)
# 2. 새 VirtualHost 생성
# 3. 구 도메인 리다이렉트 설정
# 4. .env 파일 업데이트
# 5. 하드코딩된 URL 수정
# 6. Apache 재시작
# 7. 자동 테스트
```

### 수동 실행 (세밀한 제어 필요 시)
```bash
# 1. 백업
sudo cp /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf \
        /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf.backup
cp /var/www/webapp/kaibiz/.env \
   /var/www/webapp/kaibiz/.env.backup

# 2. DNS 설정 (먼저!)
# - kaiba.kiam.kr A 레코드 추가
# - 서버 IP 주소로 설정
# - DNS 전파 대기 (5분~1시간)

# 3. SSL 인증서 발급
sudo certbot --apache -d kaiba.kiam.kr -d www.kaiba.kiam.kr

# 4. 자동화 스크립트 실행
sudo bash /tmp/domain_change_kaibiz_to_kaiba.sh

# 5. 브라우저 테스트
# - https://kaiba.kiam.kr
# - https://kaiba.kiam.kr/admin
# - https://kaiba.kiam.kr/ceo-club
```

---

## 🛡️ 안전 장치

### 백업 자동 생성
- **위치**: `/var/www/webapp/domain_change_backup_[TIMESTAMP]/`
- **내용**:
  - Apache 설정 파일
  - .env 파일
  - 소스 코드
  - 백업 정보 문서

### 롤백 방법
```bash
# 자동 롤백 (스크립트 실행 시 자동 생성됨)
bash /var/www/webapp/rollback_domain_change.sh

# 수동 롤백
sudo cp /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf.backup \
        /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf
sudo rm -f /etc/httpd/conf.d/010-kaiba.kiam.kr.conf
cp /var/www/webapp/kaibiz/.env.backup /var/www/webapp/kaibiz/.env
sudo systemctl restart httpd
```

---

## ✅ 작업 후 체크리스트

### 즉시 확인
- [ ] https://kaiba.kiam.kr 접속 확인
- [ ] https://kaiba.kiam.kr/admin 로그인 테스트
- [ ] https://kaiba.kiam.kr/ceo-club 정상 작동 확인
- [ ] http://kaibiz.kiam.kr → https://kaiba.kiam.kr 리다이렉트 확인
- [ ] 세션/쿠키 정상 작동 확인

### 모니터링 (48시간)
```bash
# 에러 로그 모니터링
tail -f /var/log/httpd/kaiba_error.log

# 접속 로그 모니터링
tail -f /var/log/httpd/kaiba_access.log

# Apache 상태 확인
sudo systemctl status httpd
```

### Git 커밋
```bash
cd /var/www/webapp/kaibiz

git add .
git commit -m "feat: 도메인 변경 kaibiz.kiam.kr → kaiba.kiam.kr

- Apache VirtualHost 설정 업데이트
- .env 파일 도메인 변경
- 하드코딩된 URL 수정 (6개 파일)
- 구 도메인 리다이렉트 설정 추가
- SSL 인증서 재발급

도메인 변경일: 2026-01-05"

git push origin genspark_ai_developer
```

---

## ⚠️ 주의사항

### 1. DNS 설정 우선
- **반드시** DNS 설정을 먼저 완료하고 전파를 대기하세요
- DNS 전파 확인: `nslookup kaiba.kiam.kr`

### 2. SSL 인증서
- Let's Encrypt 인증서를 새로 발급받아야 합니다
- 명령어: `sudo certbot --apache -d kaiba.kiam.kr -d www.kaiba.kiam.kr`

### 3. 사용자 영향
- 도메인 변경 후 **모든 사용자가 자동 로그아웃**됩니다
- 세션 쿠키가 도메인별로 관리되기 때문입니다

### 4. 구 도메인 유지
- 구 도메인(kaibiz.kiam.kr)은 **최소 1개월간** 유지하세요
- 301 리다이렉트로 신규 도메인으로 자동 이동
- 검색엔진 인덱스 업데이트 시간 필요

### 5. 외부 서비스 업데이트
다음 외부 서비스의 설정을 업데이트해야 할 수 있습니다:
- [ ] 소셜 로그인 리다이렉트 URL (구글, 카카오, 네이버 등)
- [ ] 외부 API 콜백 URL
- [ ] 이메일 발송 서비스 설정
- [ ] Google Analytics, Search Console
- [ ] 결제 서비스 (있는 경우)

---

## 📞 문제 발생 시

### 즉시 롤백 필요 시
```bash
bash /var/www/webapp/rollback_domain_change.sh
```

### 로그 확인
```bash
# Apache 에러 로그
sudo tail -100 /var/log/httpd/kaiba_error.log

# Apache 접속 로그
sudo tail -100 /var/log/httpd/kaiba_access.log

# PHP-FPM 로그
sudo tail -100 /var/log/php-fpm/error.log
```

### Apache 재시작
```bash
sudo systemctl restart httpd
sudo systemctl status httpd
```

---

## 📊 예상 작업 시간

| 단계 | 소요 시간 |
|------|-----------|
| 1. DNS 설정 및 전파 대기 | 5분 ~ 1시간 |
| 2. SSL 인증서 발급 | 2~5분 |
| 3. 스크립트 실행 (백업+설정+재시작) | 2~3분 |
| 4. 테스트 및 검증 | 10~15분 |
| 5. Git 커밋 및 문서화 | 5분 |
| **총 예상 시간** | **약 30분 ~ 1.5시간** |

---

## 🎉 완료 후 확인 사항

### 성공 기준
- ✅ https://kaiba.kiam.kr 정상 접속
- ✅ https://kaiba.kiam.kr/admin 로그인 성공
- ✅ https://kaiba.kiam.kr/ceo-club 정상 작동
- ✅ http://kaibiz.kiam.kr → https://kaiba.kiam.kr 리다이렉트 정상
- ✅ SSL 인증서 유효 (녹색 자물쇠 표시)
- ✅ 에러 로그에 치명적 오류 없음

### 문서 업데이트
- [ ] README.md 업데이트
- [ ] 배포 문서 업데이트
- [ ] API 문서 업데이트 (도메인 정보)

---

## 📚 참고 문서

- 상세 절차: `/var/www/webapp/kaibiz/docs/DOMAIN_CHANGE_PROCEDURE.md`
- 자동화 스크립트: `/tmp/domain_change_kaibiz_to_kaiba.sh`
- 백업 위치: `/var/www/webapp/domain_change_backup_[TIMESTAMP]/`
- 프로젝트 저장소: https://github.com/onlyonemain/openserver.git
- 브랜치: genspark_ai_developer

---

**작성일**: 2026-01-05
**작성자**: 아리 (AI Developer)
**프로젝트**: K-AIBA Platform (한국AI비즈협회)
