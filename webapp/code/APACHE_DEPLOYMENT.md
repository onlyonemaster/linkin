# Apache 배포 가이드

## ✅ 완료 사항

### 1. VirtualHost 설정 완료
- **파일 위치**: `/etc/httpd/conf.d/onlycode.kiam.kr.conf`
- **도메인**: onlycode.kiam.kr
- **SSL**: ✅ 인증서 적용 완료 (/var/www/kiam_ssl/)
- **HTTP → HTTPS 리다이렉트**: ✅ 설정 완료

### 2. SSL 인증서 설정
```
SSLCertificateFile /var/www/kiam_ssl/cert.pem
SSLCertificateKeyFile /var/www/kiam_ssl/key.pem
SSLCertificateChainFile /var/www/kiam_ssl/chain.pem
```

### 3. 보안 헤더 설정
- HSTS (Strict-Transport-Security)
- X-Content-Type-Options
- X-Frame-Options
- X-XSS-Protection

## 🚀 Apache 시작 방법

### 방법 1: 수동 시작 (현재 작동 중)
```bash
sudo /usr/sbin/httpd
```

### 방법 2: systemd 시작 (이슈 있음)
```bash
# ⚠️ 현재 systemd 타임아웃 이슈 있음
sudo systemctl start httpd
```

**현재 상태**: Apache가 수동으로 실행 중
- 포트 80: ✅ 리스닝
- 포트 443: ✅ 리스닝 (SSL)

## 🧪 테스트 방법

### 로컬 테스트
```bash
# Host 헤더로 테스트
curl -H "Host: onlycode.kiam.kr" http://localhost/api/health

# 또는 실제 도메인으로
curl http://onlycode.kiam.kr/api/health
```

### API 엔드포인트
- `GET /api/health` - 헬스 체크
- `GET /api/v1/agents/status` - 에이전트 상태
- `POST /api/v1/projects` - 프로젝트 생성
- `GET /api/v1/projects/{id}` - 프로젝트 조회

## 📊 현재 상태

- ✅ VirtualHost 설정 완료
- ✅ SSL 인증서 설정 완료
- ✅ Apache 실행 중 (수동)
- ⏳ systemd 설정 이슈 (별도 해결 필요)

## 🔧 다음 단계

1. **systemd 타임아웃 이슈 해결**
   - /etc/systemd/system/httpd.service.d/ 오버라이드 설정
   - TimeoutStartSec 증가

2. **DNS 설정 확인**
   - onlycode.kiam.kr → 서버 IP 매핑 확인

3. **방화벽 설정**
   - 포트 80, 443 개방 확인

## 📝 참고 사항

- Apache 설정 파일: `/etc/httpd/conf.d/onlycode.kiam.kr.conf`
- SSL 인증서: `/var/www/kiam_ssl/`
- 프로젝트 루트: `/var/www/webapp/code/public`
- 로그: `/var/www/webapp/code/storage/logs/`

---

*Updated: 2026-01-14*
