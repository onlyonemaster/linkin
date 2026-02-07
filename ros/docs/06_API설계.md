# API 설계서
# ROS API Design

**작성일**: 2026-02-07  
**문서 버전**: 1.0.0  
**Base URL**: `https://ros.kiam.kr/api/v1`

---

## 1. API 개요

### 1.1 인증 방식

**Session 기반 인증** (MVP)
- 로그인 시 세션 생성
- 모든 API 요청에 세션 쿠키 포함

**향후**: JWT Token 방식

---

## 2. 엔드포인트 목록

### 2.1 인증 (Authentication)

#### POST /auth/register
**목적**: 회원가입

**Request**:
```json
{
  "email": "user@example.com",
  "password": "password123",
  "name": "홍길동",
  "phone": "010-1234-5678"
}
```

**Response (200)**:
```json
{
  "success": true,
  "user": {
    "id": 1,
    "email": "user@example.com",
    "name": "홍길동"
  }
}
```

---

#### POST /auth/login
**목적**: 로그인

**Request**:
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response (200)**:
```json
{
  "success": true,
  "user": {
    "id": 1,
    "name": "홍길동"
  },
  "session_id": "..."
}
```

---

### 2.2 인물 관리 (Persons)

#### GET /persons
**목적**: 인물 목록 조회

**Query Parameters**:
- `page`: 페이지 번호 (기본값: 1)
- `per_page`: 페이지당 개수 (기본값: 20)
- `search`: 검색어
- `stage`: 관계 단계 필터

**Response (200)**:
```json
{
  "data": [
    {
      "id": 1,
      "name": "김철수",
      "company": "ABC 스타트업",
      "relationship_stage": "friend",
      "last_interaction_at": "2026-02-01T10:30:00Z"
    }
  ],
  "pagination": {
    "total": 50,
    "page": 1,
    "per_page": 20
  }
}
```

---

#### POST /persons
**목적**: 새 인물 등록

**Request**:
```json
{
  "name": "김철수",
  "phone": "010-1111-2222",
  "email": "kim@example.com",
  "company": "ABC 스타트업",
  "position": "CEO",
  "tags": ["고객", "투자자"],
  "notes": "첫 미팅에서..."
}
```

**Response (201)**:
```json
{
  "success": true,
  "person": {
    "id": 1,
    "name": "김철수",
    ...
  }
}
```

---

#### GET /persons/{id}
**목적**: 인물 상세 조회

**Response (200)**:
```json
{
  "person": {
    "id": 1,
    "name": "김철수",
    "company": "ABC 스타트업",
    "relationship_stage": "friend",
    ...
  },
  "recent_interactions": [
    {
      "id": 10,
      "type": "meeting",
      "content": "...",
      "interaction_at": "2026-02-01T10:30:00Z"
    }
  ],
  "ai_summary": "김철수는 IT 스타트업 대표로..."
}
```

---

### 2.3 AI 메시지 생성 (Trigger)

#### POST /trigger
**목적**: AI 메시지 생성 요청 (ROP 실행)

**Request**:
```json
{
  "person_id": 1,
  "intent": "greeting",
  "context_note": "오랜만에 안부 전하기"
}
```

**Response (200)**:
```json
{
  "success": true,
  "result": {
    "message": "철수님, 오랜만입니다. 지난번 논의했던 프로젝트는 진행 상황이 어떠신가요?",
    "reasoning": "마지막 접촉 후 45일 경과. 과거 프로젝트 논의를 자연스럽게 언급.",
    "relationship_analysis": {
      "stage": "friend",
      "temperature": "warm",
      "tone": "friendly_professional"
    }
  },
  "trigger_id": 123
}
```

---

### 2.4 상호작용 (Interactions)

#### POST /interactions
**목적**: 상호작용 기록 (메시지 전송 후)

**Request**:
```json
{
  "person_id": 1,
  "trigger_id": 123,
  "type": "message",
  "direction": "outbound",
  "ai_generated_message": "...",
  "user_edited_message": "...",
  "executed": true
}
```

**Response (201)**:
```json
{
  "success": true,
  "interaction": {
    "id": 10,
    "person_id": 1,
    "type": "message",
    "created_at": "2026-02-07T10:30:00Z"
  }
}
```

---

#### GET /persons/{id}/interactions
**목적**: 인물별 상호작용 히스토리

**Response (200)**:
```json
{
  "data": [
    {
      "id": 10,
      "type": "meeting",
      "content": "프로젝트 협업 논의",
      "interaction_at": "2026-02-01T10:30:00Z"
    }
  ]
}
```

---

### 2.5 대시보드 (Dashboard)

#### GET /dashboard/summary
**목적**: 대시보드 요약 데이터

**Response (200)**:
```json
{
  "total_persons": 50,
  "recent_interactions": 15,
  "pending_reminders": 3,
  "relationship_distribution": {
    "friend": 20,
    "collaboration": 10,
    "acquaintance": 20
  }
}
```

---

## 3. 에러 응답

### 3.1 표준 에러 포맷

```json
{
  "success": false,
  "error": {
    "code": "PERSON_NOT_FOUND",
    "message": "해당 인물을 찾을 수 없습니다.",
    "details": {}
  }
}
```

### 3.2 HTTP 상태 코드

| 코드 | 의미 | 사용 예시 |
|------|------|----------|
| 200 | 성공 | 조회 성공 |
| 201 | 생성 성공 | POST 성공 |
| 400 | 잘못된 요청 | 유효성 검증 실패 |
| 401 | 인증 실패 | 로그인 필요 |
| 403 | 권한 없음 | 다른 사용자 데이터 접근 |
| 404 | 없음 | 리소스 없음 |
| 500 | 서버 에러 | 내부 오류 |

---

## 4. Rate Limiting

### 4.1 제한 정책 (향후)

- 일반 API: 100 req/min
- AI 생성 API: 10 req/min
- 인증 API: 5 req/min

---

**문서 버전**: 1.0.0  
**최종 수정**: 2026-02-07
