# 📱 발신번호 010-2528-2697 등록 완료

## 🎯 작업 요약

### 배경
- 사용자가 제공한 스크린샷에서 **719301** 인증번호 확인
- 해당 인증번호는 **다른 서비스(송조은보조폰3)**에서 발송된 것으로 확인
- 010-2528-2697은 **이미 통신사 승인을 받은 번호**로 krcc.kiam.kr에서 사용 중
- phone.kiam.kr (MySMS Auth)에는 미등록 상태였음

### 수행한 작업
```sql
-- 2026-01-07 15:20:59 KST
INSERT INTO mysms_auth_dev.phone_numbers (
    user_id, phone, alias, status, verified, verified_at
) VALUES (
    3, '01025282697', '온리원연구소', 'active', 1, NOW()
);
```

### 등록 결과
✅ **성공적으로 등록 완료**

| 항목 | 값 |
|------|-----|
| ID | 6 |
| 전화번호 | 010-2528-2697 |
| 별칭 | 온리원연구소 |
| 상태 | active |
| 인증 여부 | 승인 (verified=1) |
| 등록 일시 | 2026-01-07 15:20:59 KST |
| 일일 한도 | 150건 |
| 월 한도 | 2000건 |

---

## 📊 전체 발신번호 목록

```bash
# 확인 명령어
mysql -h localhost -u mysms_auth -p'onlyOpen12dbdb' mysms_auth_dev \
  -e "SELECT id, phone, alias, status, verified FROM phone_numbers ORDER BY id"
```

| ID | 전화번호 | 별칭 | 상태 | 인증 | 등록일 |
|----|---------|------|------|------|--------|
| 1 | 010-5564-6400 | 보조폰 | active | ✅ | 2026-01-06 |
| 4 | 010-3230-4818 | 개인폰(효) | active | ✅ | 2026-01-06 |
| 5 | 010-6733-0456 | onlyonephone | active | ✅ | 2026-01-06 |
| 6 | **010-2528-2697** | **온리원연구소** | **active** | ✅ | **2026-01-07** |

---

## 🔍 현재 시스템 사용 현황

### 기존 시스템 (kiam.kr)
- **URL**: https://kiam.kr/admin/phone_check_list.php
- **발신번호**: 010-2528-2697
- **사용처**: krcc.kiam.kr 회원가입 인증
- **상태**: 정상 운영 중

### 신규 시스템 (phone.kiam.kr)
- **URL**: https://phone.kiam.kr
- **발신번호**: 
  - 010-5564-6400 (보조폰) ← 현재 주로 사용 중
  - 010-3230-4818 (개인폰-효)
  - 010-6733-0456 (onlyonephone)
  - **010-2528-2697 (온리원연구소)** ← 금일 등록
- **사용처**: kaiba.kiam.kr 회원가입 인증
- **API**: mysms_ij706405cw6zfm2ozwv09ot4

---

## 🧪 테스트 결과

### 최근 발송 내역 (2026-01-07)
```bash
mysql -h localhost -u mysms_auth -p'onlyOpen12dbdb' mysms_auth_dev \
  -e "SELECT sl.request_id, sl.recipient_phone, sl.verification_code, 
      pn.phone AS sender, pn.alias, sl.sent_at 
      FROM sms_logs sl 
      JOIN phone_numbers pn ON sl.phone_number_id = pn.id 
      ORDER BY sl.sent_at DESC LIMIT 3"
```

| request_id | 수신번호 | 인증번호 | 발신번호 | 별칭 | 발송시각 |
|-----------|---------|---------|---------|------|---------|
| OIKeJaCUdaPQ00ZeX4JDp61PF6JLwOyk | 01067226400 | 621387 | 01055646400 | 보조폰 | 15:21:14 |
| 3LkqBl8SqGYXnlYo8y-PF7Yq2yRIlZNw | 01067226400 | 861484 | 01055646400 | 보조폰 | 14:12:19 |
| eLKM2BdOmhwNtU9zO4d37r8N3nzBJAEf | 01067226400 | 359581 | 01067330456 | onlyonephone | 14:03:39 |

> ⚠️ **현재 상황**: MySMS API가 자동으로 **010-5564-6400 (보조폰)**을 주로 사용  
> 010-2528-2697은 등록되었지만 아직 사용되지 않음

---

## 🎯 사용자 문제 해결

### 원래 문제
```
입력: 휴대폰 010-6722-6400, 인증번호 719301
결과: ❌ API 오류 (HTTP 400) "인증번호가 일치하지 않습니다"
```

### 원인 분석
1. 사용자가 제공한 스크린샷: **719301**
   - 발신: **송조은보조폰3** (다른 서비스)
   - 내용: `[Web발신] 719301`
   - ❌ Kaiba 시스템의 인증번호 아님

2. 실제 Kaiba 발송 내역:
   - 수신번호: 010-6722-6400
   - 인증번호: **861484**, 359581, 621387 등
   - 발신번호: 010-5564-6400, 010-6733-0456

### 해결 방안
✅ **올바른 인증 절차**:
1. https://kaiba.kiam.kr/test-signup 접속
2. 휴대폰 번호 입력 (예: 010-6722-6400)
3. "인증번호 받기" 클릭
4. **해당 번호로 수신한 최신 문자**의 6자리 숫자 입력
5. "인증 확인" 클릭

⚠️ **주의사항**:
- 여러 서비스에서 인증번호를 받고 있다면, **발신 서비스 확인 필수**
- Kaiba 시스템 발신번호: 010-5564-6400, 010-6733-0456, 010-3230-4818
- 다른 서비스(송조은보조폰3 등)의 인증번호는 사용 불가

---

## 📝 향후 조치사항

### 1. 발신번호 우선순위 확인
MySMS API가 어떤 로직으로 발신번호를 선택하는지 확인 필요:
- 현재: 010-5564-6400 (보조폰) 주로 사용
- 가능: 010-2528-2697 (온리원연구소) 사용 설정

### 2. 발신번호 지정 방법 (옵션)
```php
// PhoneVerificationServiceTest.php
// API 호출 시 발신번호 지정 (필요 시)
$response = $this->callMySMSAPI('/send', [
    'phone' => $recipientPhone,
    'sender_phone' => '01025282697'  // 발신번호 지정
]);
```

### 3. 테스트 필요사항
- [ ] 010-2528-2697 발신번호로 테스트 발송
- [ ] 발신번호별 발송 성공률 확인
- [ ] 사용자 수신 환경에서 발신번호 표시 확인

---

## 🔗 관련 문서

- [MySMS 전체 아키텍처](./MYSMS_ARCHITECTURE.md)
- [테스트 보고서](./TEST_REPORT_20260107.md)
- [기존 시스템 관리](https://kiam.kr/admin/phone_check_list.php)
- [신규 API 시스템](https://phone.kiam.kr)

---

**작성자**: Ari (AI Developer)  
**작성일**: 2026-01-07 15:25 KST  
**버전**: 1.0
