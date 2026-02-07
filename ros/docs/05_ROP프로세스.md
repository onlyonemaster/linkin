# ROP 프로세스 설계서
# Relationship Operating Process Design

**작성일**: 2026-02-07  
**문서 버전**: 1.0.0

---

## 1. ROP 개념

### 1.1 정의

ROP(Relationship Operating Process)는 ROS의 핵심 동작 프로세스로, 모든 관계 운영 작업이 따르는 표준화된 절차입니다.

```
Trigger → Recognize → Understand → Decide → Plan → Generate → Execute → Learn
```

### 1.2 4차원 좌표계

하나의 사건은 4개의 축에서 동시에 처리됩니다:

```
[Human Trigger]  사용자의 상황/의도
      ↓
[Time Flow]      시간 순서에 따른 처리
      ↓
[Agent Action]   각 단계별 담당 에이전트
      ↓
[System Layer]   실제 기술 구현 위치
```

---

## 2. ROP 7단계

### 2.1 Stage 1: Trigger (트리거)

**입력**: 사용자 이벤트
- 인물 선택
- 연락 의도 (안부/비즈니스/약속)
- 상황 노트 (선택)

**처리**: TriggerController
```php
$trigger = [
    'user_id' => $userId,
    'person_id' => $personId,
    'intent' => 'greeting',
    'context_note' => '오랜만에 연락'
];
```

---

### 2.2 Stage 2: Recognize (인식)

**에이전트**: RecognitionAgent

**처리 절차**:
1. Person 정보 로드
2. 최근 상호작용 로드
3. AI 메모리 로드

**출력**:
```json
{
  "person": {...},
  "recent_interactions": [...],
  "ai_summary": "..."
}
```

---

### 2.3 Stage 3: Understand (이해)

**에이전트**: UnderstandingAgent

**분석 항목**:
- 마지막 접촉 경과 시간
- 관계 단계 (Stage)
- 상호작용 빈도
- 관계 온도 (Warm/Cool/Cold)

**출력**:
```json
{
  "relationship_temperature": "warm",
  "days_since_last_contact": 45,
  "recommended_tone": "friendly_professional"
}
```

---

### 2.4 Stage 4: Decide (판단)

**에이전트**: DecisionAgent

**판단 기준**:
- 연락 적절성
- 타이밍
- 우선순위

**출력**:
```json
{
  "should_contact": true,
  "urgency": "medium",
  "reasoning": "..."
}
```

---

### 2.5 Stage 5: Plan (계획)

**에이전트**: StrategyAgent (향후)

**전략 선택**:
- 대화 주제 선택
- 접근 방식 결정
- 후속 계획 수립

---

### 2.6 Stage 6: Generate (생성)

**에이전트**: GenerationAgent

**LLM 호출**:
```php
$prompt = $this->buildPrompt($context, $state, $decision);
$message = $this->openai->generate($prompt);
```

**출력**:
```json
{
  "message": "철수님, 오랜만입니다. 지난번 논의했던 프로젝트는 진행 상황이 어떠신가요?",
  "reasoning": "과거 대화 맥락 반영, 자연스러운 후속 질문"
}
```

---

### 2.7 Stage 7: Execute (실행)

**에이전트**: ExecutionAgent

**처리**:
1. 메시지 UI 표시
2. 사용자 액션 (복사/전송/예약)
3. Interaction 저장
4. Memory 업데이트

---

### 2.8 Stage 8: Learn (학습)

**에이전트**: LearningAgent

**학습 데이터**:
- 사용자 수정 여부
- 전송 여부
- 응답 결과

---

## 3. 데이터 흐름

### 3.1 전체 플로우

```
[사용자] "김철수에게 안부"
    ↓
[TriggerController] trigger_event 생성
    ↓
[AIReasoningService] 파이프라인 시작
    ↓
[RecognitionAgent] 컨텍스트 로드
    ↓
[UnderstandingAgent] 관계 분석
    ↓
[DecisionAgent] 연락 필요성 판단
    ↓
[GenerationAgent] OpenAI 메시지 생성
    ↓
[MemoryService] 결과 저장
    ↓
[JSON Response] 클라이언트 전달
    ↓
[JavaScript] UI 업데이트
```

### 3.2 저장 플로우

```
[사용자] "전송" 클릭
    ↓
[ExecutionAgent] 실행 처리
    ↓
[InteractionRepository] 상호작용 저장
    ↓
[MemoryService] AI 요약 생성 및 벡터 저장
    ↓
[PersonRepository] 최근 접촉일 업데이트
```

---

## 4. MVP 구현 범위

### 4.1 간소화 버전

MVP는 **4단계 ROP**로 축소:

```
Trigger → Recognize → Understand → Generate → Execute
```

**생략 항목**:
- Decide (간단한 규칙 기반 판단)
- Plan (전략 단계 생략)
- Learn (향후 구현)

### 4.2 코드 구조

```php
// AIReasoningService.php
public function processMessage($triggerEvent) {
    // 1. Recognize
    $context = $this->recognitionAgent->execute($triggerEvent);
    
    // 2. Understand
    $state = $this->understandingAgent->execute($context);
    
    // 3. Generate (Decide 통합)
    $result = $this->generationAgent->execute($state);
    
    // 4. Save Memory
    $this->memoryService->save($context, $result);
    
    return $result;
}
```

---

## 5. 에러 핸들링

### 5.1 에러 시나리오

| 시나리오 | 처리 |
|---------|------|
| OpenAI API 실패 | 재시도 3회, 실패 시 에러 메시지 |
| DB 연결 실패 | 500 에러 반환 |
| 인물 정보 없음 | 404 에러 |
| 권한 없음 | 403 에러 |

### 5.2 Fallback 전략

```php
try {
    $message = $this->openai->generate($prompt);
} catch (OpenAIException $e) {
    // Fallback: 템플릿 기반 메시지
    $message = $this->templateEngine->generate($context);
}
```

---

## 6. 성능 최적화

### 6.1 캐싱

- 인물 기본 정보: 5분
- AI 요약: 1시간
- 프롬프트 템플릿: 무기한

### 6.2 비동기 처리 (향후)

- 벡터 임베딩 생성
- 이메일/SMS 발송
- 통계 업데이트

---

**문서 버전**: 1.0.0  
**최종 수정**: 2026-02-07
