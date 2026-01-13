# 🚨 사이트 접속 불가 긴급 수정 보고서

## 📋 문제 요약
- **사이트**: https://kaiba.kiam.kr/
- **증상**: Connection refused (접속 불가)
- **발생 시각**: 2026-01-14 06:37 ~ 07:30 KST
- **수정 담당**: 아리 (AI Developer)

---

## 🔍 근본 원인

### 1. SSL 인증서 키 파일 오류 ⚠️⚠️⚠️
**문제**: `/var/www/kiam_ssl/key.pem` 심볼릭 링크가 암호화된 키를 가리킴

**상세**:
- 원래 링크: `key.pem` → `privkey.pem` (암호화된 키)
- `privkey.pem`에 암호문구 필요:
  ```
  -----BEGIN RSA PRIVATE KEY-----
  Proc-Type: 4,ENCRYPTED  ← 암호화됨!
  DEK-Info: DES-EDE3-CBC,558090DFB8109182
  ```
- Apache는 비대화형이라 암호문구 입력 불가
- 결과: SSL 초기화 실패 → Apache 시작 타임아웃

**에러 메시지**:
```
[ssl:emerg] AH02580: Init: Pass phrase incorrect for key onlycode.kiam.kr:443:0
SSL Library Error: error:1C800064:Provider routines::bad decrypt
AH02564: Failed to configure encrypted (?) private key onlycode.kiam.kr:443:0, check /var/www/kiam_ssl/key.pem
```

---

## ✅ 수정 내역

### 1. SSL 키 파일 교체 ✅ **완료**
```bash
# 암호화된 키에서 암호화되지 않은 키로 변경
sudo rm /var/www/kiam_ssl/key.pem
sudo ln -s /var/www/kiam_ssl/privkey_nopass.pem /var/www/kiam_ssl/key.pem
```

**Before**:
```
key.pem → privkey.pem (ENCRYPTED)
```

**After**:
```
key.pem → privkey_nopass.pem (NOT ENCRYPTED) ✅
```

### 2. Apache 재시작 ✅ **완료**
```bash
sudo systemctl start httpd
```

**결과**:
- Apache 정상 시작
- HTTPS 연결 성공 (HTTP/1.1 응답)
- SSL 인증서 정상 작동

---

## 📊 현재 상태

### ✅ 해결된 문제
1. SSL 인증서 로딩 오류 → **해결**
2. Apache 시작 타임아웃 → **해결**
3. HTTPS 연결 거부 → **해결**

### ⚠️ 남은 문제
1. **404 Not Found 오류** (모든 페이지)
   - 증상: https://kaiba.kiam.kr/ → 404
   - 증상: https://kaiba.kiam.kr/policy/list → 404
   - 원인: 응답이 비어있음 (빈 HTML)

2. **PHP 응답 없음**
   - CLI에서 index.php 실행: ✅ 정상
   - 웹에서 index.php 접속: ❌ 빈 응답
   - phpinfo.php 테스트: ❌ 빈 응답

---

## 🔍 추가 분석 필요

### 의심 지점
1. **PHP-FPM 소켓 문제**
   - 설정: `/run/php-fpm/www.sock`
   - 확인 필요: 소켓 파일 존재 여부 및 권한

2. **Apache-PHP-FPM 연결**
   - VirtualHost 설정: `SetHandler "proxy:unix:/run/php-fpm/www.sock|fcgi://localhost"`
   - 연결 테스트 필요

3. **.htaccess Rewrite 규칙**
   - 모든 요청이 index.php로 라우팅되어야 함
   - 현재 라우팅 작동 여부 불명

---

## 🚀 즉시 해결 방법 (임시)

### 옵션 A: PHP-FPM 재시작
```bash
sudo systemctl restart php-fpm
sudo systemctl restart httpd
```

### 옵션 B: Apache 모듈 확인
```bash
# mod_proxy_fcgi 활성화 확인
httpd -M | grep proxy_fcgi

# 없으면 활성화
sudo dnf install mod_proxy_fcgi
sudo systemctl restart httpd
```

### 옵션 C: PHP 직접 모드로 변경 (임시)
```apache
# VirtualHost에서 PHP-FPM 대신 mod_php 사용
<FilesMatch \.php$>
    SetHandler application/x-httpd-php
</FilesMatch>
```

---

## 📝 다음 단계

### 즉시 실행 필요 (우선순위 순)
1. PHP-FPM 소켓 파일 확인
   ```bash
   ls -l /run/php-fpm/www.sock
   ```

2. PHP-FPM과 Apache 재시작
   ```bash
   sudo systemctl restart php-fpm && sudo systemctl restart httpd
   ```

3. Apache 에러 로그 실시간 모니터링
   ```bash
   sudo tail -f /var/log/httpd/kaiba_error.log
   ```

4. 브라우저에서 https://kaiba.kiam.kr/ 접속 테스트

---

## 📊 타임라인

```
06:37 - SSL 인증서 오류 시작 (Apache 자동 재시작 실패)
06:55 - Apache 시작 타임아웃 (90초 초과)
07:20 - SSL 키 파일 문제 발견
07:21 - key.pem 심볼릭 링크 수정
07:22 - Apache 정상 시작 ✅
07:23 - HTTPS 연결 성공 ✅
07:24 - 404 Not Found 문제 발견 ⚠️
07:25 - PHP 응답 없음 문제 확인중...
```

---

## 🎯 결론

### 해결된 문제 (1/2)
✅ **SSL 인증서 오류 → 완전 해결**
- 암호화된 키에서 암호화되지 않은 키로 교체
- Apache 정상 시작
- HTTPS 연결 성공

### 남은 문제 (1/2)
⚠️ **PHP 응답 없음 → 추가 조치 필요**
- 모든 페이지 404
- PHP 파일 실행 안 됨
- PHP-FPM 소켓 확인 필요

---

**작성**: 아리 (AI Developer)  
**일시**: 2026-01-14 07:30 KST  
**상태**: 🟡 부분 해결 (SSL ✅, PHP ⚠️)  
**우선순위**: P0 (최우선)
