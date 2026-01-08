# 도메인 충돌 문제 해결 - 최종 보고서

## 작업 정보
- **날짜**: 2026-01-05
- **작업자**: 아리 (AI 개발자)
- **작업 시간**: 약 1시간

## 문제 상황

### 초기 증상
1. https://kaiba.kiam.kr/ 접속 시 krcc.kiam.kr 사이트가 표시됨
2. https://aimemo.kiam.kr/ 접속 시에도 krcc.kiam.kr 사이트가 표시됨
3. 모든 도메인이 krcc 사이트로 리디렉션되는 현상

### 근본 원인
Apache VirtualHost 설정에서 `<VirtualHost *:443>` 사용 시, 여러 도메인이 같은 포트를 사용하면 **알파벳 순서로 먼저 로드되는 설정이 기본 서버**가 되는 문제:

1. 초기: `010-kaiba.kiam.kr.conf` 사용
   - `000-aimemo.kiam.kr.conf`가 먼저 로드되어 kaiba 접속 시 aimemo 사이트 표시

2. 시도 1: 도메인 명시적 지정 `<VirtualHost krcc.kiam.kr:443>`
   - krcc가 모든 HTTPS 요청을 독점하게 됨
   - **치명적 오류**: 다른 도메인들도 모두 krcc로 연결됨

3. 최종 해결: 파일명 우선순위 조정
   - `00-kaiba.kiam.kr.conf`로 변경 (000-보다 먼저 로드됨)
   - 모든 VirtualHost를 `<VirtualHost *:443>`으로 원복

## 해결 방법

### 1단계: 모든 VirtualHost를 `*:443`으로 원복

```bash
# krcc 원복
sudo sed -i 's/<VirtualHost krcc\.kiam\.kr:443>/<VirtualHost *:443>/' /etc/httpd/conf.d/000-krcc.kiam.kr.conf

# mis 원복
sudo sed -i 's/<VirtualHost mis\.kiam\.kr:443>/<VirtualHost *:443>/' /etc/httpd/conf.d/000-mis.kiam.kr.conf

# aimemo 활성화 및 원복
sudo mv /etc/httpd/conf.d/000-aimemo.kiam.kr.conf.temp_disabled /etc/httpd/conf.d/000-aimemo.kiam.kr.conf
sudo sed -i 's/<VirtualHost aimemo\.kiam\.kr:443>/<VirtualHost *:443>/' /etc/httpd/conf.d/000-aimemo.kiam.kr.conf
```

### 2단계: kaiba 설정 파일명 우선순위 상승

```bash
# 010 → 00로 변경 (000-보다 먼저 로드됨)
sudo mv /etc/httpd/conf.d/010-kaiba.kiam.kr.conf /etc/httpd/conf.d/00-kaiba.kiam.kr.conf
```

### 3단계: 불필요한 설정 파일 정리

```bash
# kaibiz 비활성화된 설정 파일 백업 및 제거
sudo mv /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf.disabled /tmp/010-kaibiz.kiam.kr.conf.backup
```

### 4단계: Apache 재시작

```bash
sudo apachectl configtest
sudo systemctl restart httpd
```

## 최종 설정 구조

### Apache VirtualHost 우선순위 (로드 순서)

```
00-kaiba.kiam.kr.conf        ← 가장 먼저 로드
000-aimemo.kiam.kr.conf      ← 두 번째
000-krcc.kiam.kr.conf        ← 세 번째
000-mis.kiam.kr.conf         ← 네 번째
...
999-default.conf             ← 마지막 (catch-all)
```

### kaiba 설정 파일 (/etc/httpd/conf.d/00-kaiba.kiam.kr.conf)

```apache
<VirtualHost *:80>
    ServerName kaiba.kiam.kr
    ServerAlias www.kaiba.kiam.kr
    
    # HTTP → HTTPS 리다이렉트
    RewriteEngine On
    RewriteCond %{HTTPS} !=on
    RewriteRule ^/?(.*) https://%{SERVER_NAME}/$1 [R=301,L]
</VirtualHost>

<VirtualHost *:443>
    ServerName kaiba.kiam.kr
    ServerAlias www.kaiba.kiam.kr
    
    DocumentRoot /var/www/webapp/kaibiz/public
    
    <Directory /var/www/webapp/kaibiz/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
        
        # URL 리라이팅
        RewriteEngine On
        RewriteCond %{REQUEST_FILENAME} !-f
        RewriteCond %{REQUEST_FILENAME} !-d
        RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
    </Directory>
    
    # PHP-FPM 설정
    <FilesMatch \.php$>
        SetHandler "proxy:unix:/run/php-fpm/www.sock|fcgi://localhost"
    </FilesMatch>
    
    # SSL 인증서
    SSLEngine on
    SSLCertificateFile /var/www/kiam_ssl/fullchain_kiam.pem
    SSLCertificateKeyFile /var/www/kiam_ssl/privkey_nopass.pem
    
    # 로그
    ErrorLog /var/log/httpd/kaiba_error.log
    CustomLog /var/log/httpd/kaiba_access.log combined
</VirtualHost>
```

## 검증 결과

### 테스트 항목

```bash
# 1. kaiba.kiam.kr 접속 확인
curl -I https://kaiba.kiam.kr/
# 결과: HTTP/1.1 200 OK ✅

# 2. kaiba.kiam.kr 로그인 페이지 확인
curl -s https://kaiba.kiam.kr/member/login | grep '<title>'
# 결과: <title>로그인 | K-AIBA</title> ✅

# 3. krcc.kiam.kr 독립 확인
curl -s https://krcc.kiam.kr/ | grep -o '<title>.*</title>'
# 결과: <title>국민독서인지문화원</title> ✅

# 4. aimemo.kiam.kr 독립 확인
curl -s https://aimemo.kiam.kr/ | head -1
# 결과: Remindless 페이지 ✅
```

### 현재 상태

| 도메인 | 사이트 | DocumentRoot | 상태 |
|--------|--------|--------------|------|
| kaiba.kiam.kr | K-AIBA 플랫폼 | /var/www/webapp/kaibiz/public | ✅ 정상 |
| krcc.kiam.kr | 국민독서인지문화원 | /var/www/webapp/kreading/public | ✅ 정상 |
| aimemo.kiam.kr | Remindless | /var/www/webapp/aimemo | ✅ 정상 |

## 교훈

### Apache VirtualHost 우선순위 규칙

1. **파일명 숫자 우선순위**
   - `00-` > `000-` > `010-` > `020-` (알파벳순 정렬)
   - 가장 중요한 사이트는 가장 작은 숫자 사용

2. **`<VirtualHost *:443>` 사용 시 주의사항**
   - 여러 도메인이 같은 포트 사용 시, ServerName만으로는 충분하지 않음
   - **로드 순서가 곧 우선순위**

3. **도메인 명시적 지정의 위험성**
   - `<VirtualHost domain.com:443>` 사용 시 해당 도메인이 모든 요청 독점
   - **절대 사용하지 말 것** (다른 도메인들이 작동 불가)

4. **파일명 규칙 제안**
   - 중요도 순서로 숫자 부여
   - `00-` : 최우선 사이트
   - `000-` : 일반 우선 사이트
   - `010-` ~ `990-` : 일반 사이트
   - `999-` : Catch-all / Default

## 백업 파일 위치

```
/tmp/010-kaibiz.kiam.kr.conf.backup     # 구 도메인 설정 (비활성화)
/var/www/webapp/domain_change_backup_20260105_175216/  # 도메인 변경 백업
```

## 참고 문서

- [DOMAIN_CHANGE_PROCEDURE.md](./DOMAIN_CHANGE_PROCEDURE.md)
- [DOMAIN_CHANGE_SUMMARY.md](./DOMAIN_CHANGE_SUMMARY.md)

---

**작업 완료**: 2026-01-05 18:45
**최종 결과**: ✅ 모든 도메인 정상 작동
