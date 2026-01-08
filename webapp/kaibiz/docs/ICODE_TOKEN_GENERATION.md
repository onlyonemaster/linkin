# 🔑 아이코드 토큰 키 발급 및 설정 가이드

## 📋 개요

Kaiba 시스템에서 실제 SMS 발송을 위해서는 **아이코드 토큰 키**가 필요합니다.  
이 문서는 kiam.kr 시스템에서 토큰 키를 발급받고 설정하는 전체 프로세스를 설명합니다.

---

## 🎯 토큰 키란?

**아이코드 JSON API(토큰 기반)**를 사용하기 위한 인증 키입니다.

### 📊 구식 vs 신식 비교

| 항목 | 구버전 (ID/PW) | 신버전 (토큰 키) |
|------|---------------|-----------------|
| 인증 방식 | 아이디 + 비밀번호 | 토큰 키 |
| 포트 | 7295 / 7296 | 9201 |
| 프로토콜 | 바이너리 | JSON |
| 문자 길이 | SMS 80byte | SMS 90byte, LMS 2000byte |
| 권장 여부 | ❌ 구식 | ✅ **권장** |

---

## 🔐 토큰 키 발급 방법

### 방법 1: 아이코드 웹사이트에서 직접 발급 ⭐ (권장)

#### Step 1: 아이코드 로그인
```
URL: https://www.icodekorea.com
또는: http://icodekorea.com/res/join_company_fix_a.php?sellid=sir2
```

#### Step 2: 토큰키 관리 메뉴 접근
```
로그인 → 마이페이지 → 토큰키 관리
또는
상단 메뉴 → SMS 관리 → 토큰키 관리
```

#### Step 3: 토큰 키 생성
1. **"토큰키 생성" 버튼 클릭**
2. **서버 IP 입력 필수**: `서버 IP를 입력해야 합니다`
   ```
   Kaiba 서버 IP: (실제 서버 IP 확인 필요)
   예시: 211.172.232.XXX
   ```
3. **생성된 토큰 키 복사**
   ```
   형식 예시: xxxxxxxxxxxxxxxxxxxxxxxxxxxx (32자리 이상)
   ```

⚠️ **주의사항:**
- 토큰 키는 **서버 IP와 연동**됩니다
- IP가 다르면 인증 실패합니다
- 토큰 키는 생성 후 다시 볼 수 없으므로 **반드시 저장**하세요

---

### 방법 2: kiam.kr 관리자 페이지에서 설정

#### Step 1: SMS 설정 페이지 접근

```
URL: https://kiam.kr/app/adm/sms_admin/config.php
또는: kiam.kr 관리자 페이지 → SMS 관리 → SMS 기본설정
```

#### Step 2: 화면 구성

```php
┌─────────────────────────────────────────┐
│ SMS 기본설정                             │
├─────────────────────────────────────────┤
│                                         │
│ SMS 전송유형: [SMS ▼] 또는 [LMS ▼]      │
│                                         │
│ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ │
│ 🔘 구버전 (아이디/비밀번호)              │
│ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ │
│ 아이코드 회원아이디: [___________]      │
│ 아이코드 비밀번호:   [___________]      │
│                                         │
│ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ │
│ 🔑 JSON버전 (토큰키) ⭐ 권장             │
│ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ │
│ 아이코드 토큰키:     [___________]      │
│ (JSON버전)                              │
│                                         │
│ 💡 아이코드 사이트 → 토큰키관리 메뉴에서│
│    생성한 토큰키를 입력합니다.           │
│                                         │
│ 서버아이피: 211.172.232.XXX             │
│                                         │
│ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ │
│ 회신번호: [010-2528-2697]               │
│                                         │
│           [확인]                         │
└─────────────────────────────────────────┘
```

#### Step 3: 토큰 키 입력 및 저장

1. **"아이코드 토큰키(JSON버전)" 필드에 발급받은 토큰 키 입력**
2. **회신번호 입력**: `010-2528-2697` (온리원연구소)
3. **"확인" 버튼 클릭**

#### Step 4: DB 저장 프로세스

```php
// config_update.php 처리 로직
$cf_icode_token_key = $_REQUEST['cf_icode_token_key'];

// g5_config 테이블에 저장
UPDATE g5_config SET 
    cf_icode_token_key = '$cf_icode_token_key'
WHERE ...;
```

---

## 🔍 토큰 키 확인 방법

### 방법 1: kiam.kr DB에서 직접 조회

```bash
# MySQL 접속
mysql -h localhost -u [DB_USER] -p gnuboard

# 토큰 키 조회
SELECT cf_icode_token_key FROM g5_config LIMIT 1;
```

### 방법 2: PHP 스크립트로 조회

```php
<?php
define('_GNUBOARD_', true);
include '/var/www/html/app/data/dbconfig.php';

$conn = mysqli_connect(G5_MYSQL_HOST, G5_MYSQL_USER, G5_MYSQL_PASSWORD, G5_MYSQL_DB);
$result = mysqli_query($conn, "SELECT cf_icode_token_key FROM g5_config LIMIT 1");
$row = mysqli_fetch_assoc($result);

echo "토큰 키: " . $row['cf_icode_token_key'];
?>
```

### 방법 3: 관리자 페이지에서 확인

```
kiam.kr 관리자 → SMS 기본설정 → 아이코드 토큰키(JSON버전) 필드 확인
```

---

## ⚙️ Kaiba 시스템 설정

### 1. 토큰 키를 .env에 설정

```bash
cd /var/www//webapp/kaibiz
vi .env
```

### 2. .env 파일 수정

```env
# 아이코드 SMS 설정 (kiam.kr 기존 시스템)
ICODE_TOKEN_KEY=실제_토큰_키를_여기에_붙여넣기
ICODE_SENDER_PHONE=01025282697
```

**예시:**
```env
ICODE_TOKEN_KEY=abc123def456ghi789jkl012mno345pq
ICODE_SENDER_PHONE=01025282697
```

### 3. 적용 확인

```bash
# PHP-FPM 재시작 (필요시)
sudo systemctl restart php-fpm

# 또는 Nginx reload
sudo systemctl reload nginx
```

---

## 🧪 테스트

### 1. API 테스트

```bash
curl -X POST https://kaiba.kiam.kr/test-signup/send-verification-code \
  -H "Content-Type: application/json" \
  -d '{"phone": "010-2356-5329"}'
```

### 2. 로그 확인

```bash
tail -f /var/log/php-fpm/kaibiz_error.log | grep -i "icode\|sms"
```

### 3. 성공 로그 예시

```
[IcodeSmsServiceV2] Initialized with token key and sender: 01025282697
[IcodeSmsServiceV2] Socket connected to 211.172.232.124:9201
[IcodeSmsServiceV2] Sent 156 bytes
[IcodeSmsServiceV2] Response received: 0225  0001023565329...
[IcodeSmsServiceV2] SMS sent successfully: from=01025282697, to=01023565329, result=47022497
```

### 4. 실패 로그 예시

```
[IcodeSmsServiceV2] Warning: ICODE_TOKEN_KEY not set in .env
[IcodeSmsServiceV2] Error: ICODE_TOKEN_KEY not configured
[IcodeSmsServiceV2] Socket connection failed: Connection refused
[IcodeSmsServiceV2] Error: SMS send failed: Error(02)
```

---

## 📊 전체 흐름 다이어그램

```
┌─────────────────────────────────────────────────────────┐
│                  토큰 키 발급 프로세스                    │
└─────────────────────────────────────────────────────────┘

1. 아이코드 웹사이트
   ↓
   [로그인] → [토큰키 관리] → [토큰키 생성]
   ↓
   서버 IP 입력: 211.172.232.XXX
   ↓
   토큰 키 발급: abc123def456...
   
2. kiam.kr 관리자 페이지
   ↓
   [SMS 기본설정] → [아이코드 토큰키 입력]
   ↓
   UPDATE g5_config SET cf_icode_token_key = 'abc123def456...'
   
3. Kaiba 시스템 설정
   ↓
   /var/www//webapp/kaibiz/.env
   ICODE_TOKEN_KEY=abc123def456...
   ↓
   IcodeSmsServiceV2.php
   ↓
   아이코드 JSON API (211.172.232.124:9201)
   ↓
   실제 SMS 발송 ✅
```

---

## 🚨 트러블슈팅

### 문제 1: 토큰 키가 없어요

**해결:**
```bash
# kiam.kr DB에서 확인
mysql -u root -p gnuboard -e "SELECT cf_icode_token_key FROM g5_config"

# 빈 값이면 → 아이코드 웹사이트에서 발급 필요
```

### 문제 2: Connection refused / Timeout

**원인:**
- 토큰 키가 설정되지 않음
- 서버 IP가 토큰과 연동되지 않음
- 방화벽 차단

**해결:**
1. .env 파일에 토큰 키 확인
2. 아이코드에서 서버 IP 확인
3. 방화벽 9201 포트 허용 확인

### 문제 3: Error(02) 응답

**원인:** 인증 실패

**해결:**
1. 토큰 키 정확성 확인 (공백, 특수문자 포함 여부)
2. 서버 IP가 아이코드에 등록된 IP와 일치하는지 확인
3. 아이코드 계정 상태 확인 (요금 충전, 정액제 등)

---

## ✅ 체크리스트

- [ ] 아이코드 계정 보유
- [ ] 아이코드 웹사이트에서 토큰 키 발급
- [ ] kiam.kr DB에 토큰 키 저장 확인
- [ ] Kaiba .env 파일에 토큰 키 설정
- [ ] 서버 IP 확인 및 아이코드에 등록
- [ ] 테스트 SMS 발송 성공
- [ ] 로그에서 성공 메시지 확인

---

**작성자:** Ari (AI Developer)  
**작성일:** 2026-01-07  
**버전:** 2.0  
**우선순위:** 🔴 긴급

**참고 파일:**
- `/var/www/html/app/adm/sms_admin/config.php` - 토큰 키 설정 화면
- `/var/www/html/app/adm/sms_admin/config_update.php` - 토큰 키 저장 로직
- `/var/www//webapp/kaibiz/app/Services/IcodeSmsServiceV2.php` - 토큰 기반 SMS 발송
- `/var/www//webapp/kaibiz/.env` - 환경변수 설정
