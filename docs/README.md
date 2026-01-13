# 도메인 격리 관리 시스템

## 📚 문서 목록

### 1. 빠른 참조
- **파일**: `QUICK_SUMMARY.md`
- **용도**: 전체 요약 및 빠른 참조
- **대상**: 모든 사용자

### 2. 상세 보고서
- **파일**: `DOMAIN_ISOLATION_REPORT.md`
- **용도**: 기술적 세부사항 및 해결 과정
- **대상**: 개발자, 시스템 관리자

## 🛠️ 스크립트 목록

### 1. 도메인 상태 점검
```bash
/var/www/scripts/domain_health_check.sh
```
- 모든 도메인의 격리 상태 검증
- 보안 헤더 확인
- 실제 HTTP 응답 테스트

### 2. 신규 도메인 사전 점검
```bash
/var/www/scripts/pre_deploy_check.sh <domain> <docroot>
```
- 도메인 중복 검사
- DocumentRoot 확인
- Apache 설정 자동 생성
- 보안 헤더 자동 적용

### 3. 빠른 도움말
```bash
source /var/www/scripts/quick_help.sh
```
- 자주 사용하는 명령어 별칭 제공
- `domain-check`, `domain-new`, `domain-docs` 등

## ⚙️ Apache 설정

### 설정 파일 위치
```
/etc/httpd/conf.d/
├── 010-aicod.kiam.kr.conf     ✅ CSP 적용
├── 000-aimemo.kiam.kr.conf    ✅ CSP 적용
└── 035-aimatch.kiam.kr.conf   ⚠️  개선 필요
```

### 표준 보안 헤더
모든 도메인에 다음 헤더 적용:
- `Content-Security-Policy`: 도메인별 격리
- `Cache-Control`: HTML 캐싱 차단
- `X-Frame-Options`: iframe 방지
- `X-Content-Type-Options`: MIME 스니핑 방지

## 🚨 트러블슈팅

### 문제: 도메인 교차 접근
**증상**: A 도메인 접속 시 B 도메인 내용 표시

**해결**:
1. 서버 확인:
   ```bash
   /var/www/scripts/domain_health_check.sh
   ```
2. 사용자 측 조치:
   - 브라우저 캐시 삭제 (Ctrl+Shift+Delete)
   - Hard Refresh (Ctrl+F5)
   - 시크릿 모드 테스트

### 문제: 새 도메인 추가
**방법**:
```bash
/var/www/scripts/pre_deploy_check.sh newdomain.kiam.kr /var/www/webapp/path
```

## 📞 지원

- **모니터링 로그**: `/var/log/httpd/*_error.log`
- **Apache 설정 테스트**: `httpd -t`
- **VirtualHost 목록**: `httpd -S | grep kiam.kr`

## 📅 업데이트 이력

- **2026-01-06**: 초기 버전 생성
  - CSP 헤더 추가
  - 캐시 방지 설정
  - 자동 모니터링 시스템 구축
