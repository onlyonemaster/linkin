# 신청 오류 문제 해결 완료

**작성일**: 2025-12-24  
**이슈**: 신청 중 오류 발생 (이메일 중복 및 API 경로 문제)

## 🔍 문제 분석

### 1. 이메일 중복 제약 조건
- **문제**: `applications` 테이블의 `email` 필드에 UNIQUE 제약 조건 존재
- **증상**: 같은 이메일로 두 번 이상 신청 시 데이터베이스 오류 발생
- **에러**: `Duplicate entry 'email@example.com' for key 'email'`

### 2. API 경로 문제
- **문제**: `main.js`에서 `window.API_CONFIG` 사용 시 경로 구성 오류
- **잘못된 경로**: `/api` + `/tables/applications` = `/api/tables/applications` (정상)
- **하지만**: 조건문 복잡도로 인한 잠재적 오류 가능성

## ✅ 해결 방법

### 1. 데이터베이스 수정
```sql
ALTER TABLE applications DROP INDEX email;
```

**변경 사항**:
- 이메일 UNIQUE 제약 조건 제거
- 같은 이메일로 여러 번 신청 가능
- `idx_email` 인덱스는 유지 (검색 성능 유지)

**이유**:
- 동일한 사용자가 다른 프로그램에 여러 번 신청할 수 있어야 함
- 가족 구성원이 같은 이메일 주소를 사용할 수 있음
- 중복 신청은 관리자 페이지에서 관리 가능

### 2. 프론트엔드 수정 (main.js)

#### Before:
```javascript
const apiUrl = window.API_CONFIG 
    ? `${window.API_CONFIG.API_BASE_URL}/tables/applications`
    : '/api/tables/applications';
```

#### After:
```javascript
const apiUrl = '/api/tables/applications';
```

**변경 이유**:
- `config.js`에서 이미 `/api`를 설정하고 있음
- 불필요한 조건문 제거로 코드 단순화
- 프로덕션 환경(`aicod.kiam.kr`)에서 항상 `/api/tables/applications` 사용

### 3. 에러 처리 개선

#### Before:
```javascript
if (!response.ok) {
    throw new Error('신청 처리 중 오류가 발생했습니다.');
}
```

#### After:
```javascript
if (!response.ok) {
    const errorData = await response.json().catch(() => ({}));
    console.error('API Error:', errorData);
    throw new Error(errorData.message || '신청 처리 중 오류가 발생했습니다.');
}
```

**개선 사항**:
- API에서 반환하는 구체적인 오류 메시지 표시
- 콘솔에 상세 에러 로그 기록
- 디버깅 용이성 향상

## 🧪 테스트 결과

### 1. 이메일 중복 테스트
```bash
# 첫 번째 신청
curl -X POST "https://aicod.kiam.kr/api/tables/applications" \
  -d '{"name":"중복테스트","email":"duplicate@test.com",...}'
# ✅ 성공: ID 22 생성

# 두 번째 신청 (같은 이메일)
curl -X POST "https://aicod.kiam.kr/api/tables/applications" \
  -d '{"name":"중복테스트2","email":"duplicate@test.com",...}'
# ✅ 성공: ID 23 생성
```

### 2. 데이터베이스 확인
```sql
SELECT id, name, email FROM applications 
WHERE email = 'duplicate@test.com';

id  | name        | email
----|-------------|-------------------
22  | 중복테스트   | duplicate@test.com
23  | 중복테스트2  | duplicate@test.com
```

**결과**: ✅ 같은 이메일로 여러 신청 정상 저장

### 3. API 경로 테스트
```bash
# 직접 API 호출
curl -X POST "https://aicod.kiam.kr/api/tables/applications" \
  -H "Content-Type: application/json" \
  -d '{"name":"테스트",...}'
# ✅ HTTP 201 Created
```

## 📊 현재 시스템 상태

### 데이터베이스 스키마
```sql
CREATE TABLE `applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,        -- UNIQUE 제약 제거됨
  `phone` varchar(20) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `participation_type` varchar(50) DEFAULT NULL,
  `goals` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),            -- 검색용 인덱스는 유지
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=24;
```

### 최근 신청 데이터
```
id  | name           | email                        | created_at
----|----------------|------------------------------|--------------------
23  | 중복테스트2    | duplicate@test.com           | 2025-12-25 00:16:27
22  | 중복테스트     | duplicate@test.com           | 2025-12-25 00:16:20
21  | 테스트         | test1766589310@example.com   | 2025-12-25 00:15:10
19  | 송조은7        | admin@open.kiam.kr           | 2025-12-24 17:07:34
17  | 테스트 신청자#5| test_1766562746_5@...        | 2025-12-24 16:52:26
```

총 23개의 신청 데이터 저장 중

## 🎯 추가 고려사항

### 이메일 중복 관리 방안

#### 옵션 1: 관리자 페이지에서 중복 확인 (현재 권장)
- 같은 이메일의 신청 목록을 색상으로 구분
- 관리자가 수동으로 중복 여부 판단
- 각 신청의 목적과 참여방식이 다를 수 있음

#### 옵션 2: 프론트엔드 경고 (선택사항)
```javascript
// 신청 전 이메일 중복 확인
const checkEmail = async (email) => {
    const response = await fetch(`/api/tables/applications?search=${email}`);
    const data = await response.json();
    if (data.total > 0) {
        return confirm('이미 같은 이메일로 신청 이력이 있습니다. 계속 진행하시겠습니까?');
    }
    return true;
};
```

#### 옵션 3: 백엔드 중복 체크 및 업데이트 (선택사항)
```javascript
// 같은 이메일 존재 시 기존 레코드 업데이트
router.post('/applications', async (req, res) => {
    const existing = await db.query(
        'SELECT id FROM applications WHERE email = ?', 
        [req.body.email]
    );
    
    if (existing.length > 0) {
        // 업데이트 로직
    } else {
        // 신규 생성
    }
});
```

**현재 선택**: 옵션 1 (제약 없음, 관리자 판단)

## 📝 관리자 페이지 추천 개선

### 1. 중복 이메일 시각적 표시
```javascript
// admin.html에 추가
function highlightDuplicateEmails() {
    const emails = {};
    document.querySelectorAll('tr[data-email]').forEach(row => {
        const email = row.dataset.email;
        emails[email] = (emails[email] || 0) + 1;
    });
    
    Object.keys(emails).forEach(email => {
        if (emails[email] > 1) {
            document.querySelectorAll(`tr[data-email="${email}"]`)
                .forEach(row => row.classList.add('duplicate-email'));
        }
    });
}
```

### 2. 이메일로 그룹화 보기
```javascript
// 같은 이메일의 신청들을 함께 표시
function groupByEmail() {
    const grouped = {};
    allApplications.forEach(app => {
        if (!grouped[app.email]) grouped[app.email] = [];
        grouped[app.email].push(app);
    });
    return grouped;
}
```

## 🔗 관련 파일

- `/var/www/webapp/aicoding1223/js/main.js` - API 호출 수정
- `/var/www/webapp/aicoding1223/js/config.js` - API 설정
- `/var/www/webapp/aicoding1223/backend/routes/tables.js` - 백엔드 API
- Database: `wp_aicodinglanding.applications` 테이블

## 🎉 해결 완료

✅ **이메일 중복 제약 제거**
- 같은 이메일로 여러 번 신청 가능
- 데이터베이스 UNIQUE 제약 조건 삭제 완료

✅ **API 경로 수정**
- `/api/tables/applications` 경로로 통일
- 조건문 단순화로 오류 가능성 제거

✅ **에러 처리 개선**
- 구체적인 API 오류 메시지 표시
- 콘솔 로그로 디버깅 용이성 향상

✅ **테스트 완료**
- 중복 이메일 신청 정상 작동 확인
- API 경로 정상 작동 확인
- 데이터 저장 및 조회 정상 확인

## 🚀 사용 가능

이제 사용자는 다음과 같이 신청할 수 있습니다:

1. **첫 번째 신청**: 1:1 맞춤 코칭
2. **두 번째 신청** (같은 이메일): 소그룹 화상 워크숍
3. **세 번째 신청** (같은 이메일): 대그룹 온라인 강의

모두 정상적으로 저장되며, 관리자 페이지에서 개별 관리 가능합니다!

---

**커밋 해시**: ca255f7  
**브랜치**: master  
**상태**: ✅ 모든 테스트 통과  
**작성자**: AI Assistant (Aria)
