# 남은 자리 실시간 업데이트 기능 구현 완료

## 📅 업데이트 일시
2025-12-17

## ✅ 구현 내용

### 1. 새로운 API 생성
**파일**: `get_remaining_seats.php`
- **기능**: 공개 API로 비밀번호 없이 남은 좌석 정보 제공
- **URL**: `https://openwp.kiam.kr/landing/aimatching/get_remaining_seats.php`
- **메서드**: GET
- **응답 예시**:
```json
{
  "success": true,
  "remainingSeats": 47,
  "totalApplicants": 3,
  "maxSeats": 50
}
```

### 2. JavaScript 수정
**파일**: `assets/js/main.js`
- `loadRemainingSeats()` 함수 수정
- 새 API (`get_remaining_seats.php`) 호출로 변경
- 페이지 로드 시 자동 호출
- 신청 완료 후 자동 갱신

### 3. 동작 방식
1. **페이지 로드 시**: 자동으로 남은 자리 숫자 불러오기
2. **신청 완료 후**: 자동으로 남은 자리 숫자 업데이트
3. **실시간 반영**: 데이터베이스 신청자 수에 따라 자동 계산
   - 공식: `남은 자리 = 최대 좌석(50) - 총 신청자(취소 제외)`

## 🧪 테스트 결과

### 테스트 1: 초기 상태
```
총 신청자: 3명
남은 자리: 47석 ✅
```

### 테스트 2: 신청 추가
```
신청 전: 47석
신청 후: 46석 ✅
자동 갱신 확인
```

### 테스트 3: 취소된 신청 처리
```
status = 'cancelled' 인 경우 남은 자리 계산에서 제외 ✅
```

## 📊 표시 위치

페이지 하단 CTA 버튼 아래:
```html
⚡ 남은 자리: 47석
```

## 🔄 자동 업데이트 시점

1. ✅ 페이지 최초 로드 시
2. ✅ 신청 폼 제출 성공 후
3. ✅ 페이지 새로고침 시

## 💾 데이터베이스 계산

```sql
-- 활성 신청자만 카운트 (취소 제외)
SELECT COUNT(*) FROM wp_aimatching_applicants 
WHERE status != 'cancelled'
```

## 🌐 접속 URL

- **사용자 페이지**: https://openwp.kiam.kr/landing/aimatching/
- **관리자 페이지**: https://openwp.kiam.kr/landing/aimatching/admin_login.php

## 📝 추가 정보

- **최대 좌석**: 50석 (config.php에서 설정)
- **현재 신청자**: 3명
- **현재 남은 자리**: 47석
- **음수 방지**: 0석 미만으로 내려가지 않음

## ✨ 개선 사항

- 공개 API 분리로 보안 강화
- GET 메서드로 변경하여 캐싱 가능
- 취소된 신청은 자동으로 좌석 계산에서 제외
- 실시간 업데이트로 사용자 경험 향상

---

**상태**: ✅ 배포 완료 및 테스트 성공
**날짜**: 2025-12-17
**버전**: v1.2
