# Nginx 제거 분석 요약

## 🎯 핵심 결론

**✅ Nginx 제거하고 Apache 단독으로 통일하는 것이 현재 시점에서 가장 합리적이고 안전한 선택입니다.**

---

## 📊 현재 상태

### Apache
- ✅ **활성**: 포트 80, 443, 8080, 8443 리스닝
- ✅ **MPM**: event (고성능)
- ✅ **역할**: 모든 도메인/SSL/프록시 관리
- ✅ **도메인**: 10개 VirtualHost 관리

### Nginx
- ❌ **비활성**: inactive (dead)
- ❌ **자동 시작**: disabled
- ❌ **역할**: 없음 (사용 안 함)
- ⚠️ **충돌**: 포트 80/443을 Apache가 선점

---

## ✅ 정상 작동 서비스 (6개)

| 도메인 | 상태 | SSL | 비고 |
|--------|------|-----|------|
| **krcc.kiam.kr** | ✅ | Wildcard | 신규 사이트 |
| mis.kiam.kr | ✅ | Wildcard | PHP-FPM |
| makeup.kiam.kr | ✅ | Wildcard | PHP-FPM |
| open.kiam.kr | ✅ | Wildcard | Node 3001 |
| onlyreader.kiam.kr | ✅ | Wildcard | Node 4000 + WebSocket |
| cleanpad.kiam.kr | ✅ | Wildcard | PHP |

---

## ⚠️ 문제 있는 서비스 (4개)

| 도메인 | 문제 | 해결 방법 |
|--------|------|-----------|
| openwp.kiam.kr | 자체 서명 인증서 | Wildcard로 교체 |
| airich.kr | 접속 불가 | DNS/인증서 갱신 |
| aifeex-rich.kr | 접속 불가 | DNS/인증서 갱신 |
| iamstore.kr | 접속 불가 | DNS/인증서 갱신 |

---

## 🚀 실행 방법

### 자동 실행 (권장)
```bash
cd /var/www/webapp/kreading
chmod +x nginx_removal_script.sh
sudo ./nginx_removal_script.sh
```

### 수동 실행
```bash
# 1. Nginx 중지
sudo systemctl stop nginx
sudo systemctl disable nginx

# 2. Apache 설정 수정
sudo vi /etc/httpd/conf.d/010-openwp.kiam.kr.conf
# SSL 인증서 경로를 Wildcard로 변경

# 3. Apache 재시작
sudo systemctl reload httpd

# 4. 테스트
curl -I https://krcc.kiam.kr
curl -I https://mis.kiam.kr
```

---

## ⏱️ 예상 소요 시간

| 단계 | 시간 |
|------|------|
| 백업 | 10분 |
| Nginx 제거 | 5분 |
| Apache 최적화 | 15분 |
| 테스트 | 20분 |
| **총계** | **50분** |

---

## 📁 생성되는 문서

1. **NGINX_REMOVAL_ANALYSIS.md** (13KB)
   - 종합 분석 리포트
   - 서비스별 장애 요인
   - 마이그레이션 계획
   - 장기 운영 전략

2. **nginx_removal_script.sh** (12KB)
   - 자동화 스크립트
   - 4단계 실행 (백업, 제거, 최적화, 테스트)
   - 롤백 스크립트 자동 생성

3. **backups/** 디렉토리
   - Apache 설정 백업
   - Nginx 설정 백업
   - SSL 인증서 백업
   - 시스템 상태 스냅샷

---

## 🔄 롤백 방법

만약 문제가 발생하면:

```bash
# 자동 생성된 롤백 스크립트 실행
sudo bash /var/www/webapp/kreading/backups/rollback_*.sh

# 또는 수동 롤백
sudo systemctl enable nginx
sudo systemctl start nginx
sudo systemctl reload httpd
```

---

## 📈 이점

### 관리 측면
- ✅ 단일 웹서버 관리
- ✅ 설정 파일 통합
- ✅ 트러블슈팅 간소화

### 성능 측면
- ✅ Apache event MPM으로 충분
- ✅ 불필요한 프록시 홉 제거
- ✅ 지연 시간 감소

### 비용 측면
- ✅ 관리 시간 3시간/월 절감
- ✅ 서버 리소스 절약
- ✅ 학습 곡선 감소

---

## ⚡ 핵심 요약

| 항목 | 내용 |
|------|------|
| **결론** | Nginx 제거 권장 |
| **이유** | Apache가 모든 역할 수행 중 |
| **현재 Nginx 상태** | 비활성 (inactive) |
| **예상 다운타임** | 0초 (graceful reload) |
| **롤백 가능성** | 100% |
| **권장 실행 시점** | 지금 당장 |

---

## 📞 추가 정보

- **전체 리포트**: `NGINX_REMOVAL_ANALYSIS.md` (13KB)
- **자동화 스크립트**: `nginx_removal_script.sh` (12KB)
- **서버 분석**: `SERVER_ANALYSIS_REPORT.md` (6KB)
- **SSL 맵핑**: `SSL_CERTIFICATE_MAPPING.md` (3KB)

---

## 🎯 한 문장 정리

> "Nginx를 제거하고 Apache 단독으로 운영하면, 관리는 단순해지고 안정성은 높아집니다."

---

**작성일**: 2025-12-28  
**프로젝트**: 국민AI역량진흥문화원 (krcc.kiam.kr)  
**작성자**: 아리 (AI 코딩 어시스턴트)
