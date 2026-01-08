# 🚀 AI vs CEO 경영대결 - 개발 로드맵
## 6주 완성 계획

---

## 📅 전체 일정

```
Week 1-2: 핵심 기능 개발 (MVP)
Week 3-4: AI 통합 & 투표 시스템
Week 5:   테스트 & UI/UX 개선
Week 6:   베타 런칭 & 첫 라운드 시작
```

---

## 🎯 Week 1: 기반 구축

### Day 1-2: 데이터베이스 설정
```
□ 데이터베이스 마이그레이션 작성
  - battle_seasons
  - battle_rounds
  - battle_strategies
  - battle_votes
  - battle_results
  - battle_user_stats
  - battle_comments

□ 초기 데이터 삽입
  - 시즌 1 생성
  - Week 1-3 라운드 생성
  - 시나리오 작성

□ 뷰(View) 생성
  - view_current_round
  - view_battle_leaderboard
  - view_round_stats

□ 트리거 설정
  - after_strategy_submit
  - after_vote_cast
  - after_result_announcement
```

### Day 3-4: 백엔드 컨트롤러
```
□ BattleController.php
  ✓ index() - 대결 메인 페이지
  ✓ currentRound() - 현재 라운드 조회
  ✓ submitStrategy() - 전략 제출
  ✓ viewStrategy() - 전략 상세 보기
  ✓ vote() - 투표하기

□ BattleService.php
  ✓ getCurrentRound()
  ✓ validateStrategy()
  ✓ submitStrategy()
  ✓ castVote()
  ✓ calculateResults()

□ BattleStatisticsService.php
  ✓ getUserStats()
  ✓ getLeaderboard()
  ✓ getRoundStats()
```

### Day 5: 라우팅 & API
```
□ 라우팅 설정
  GET  /battle
  GET  /battle/round/{id}
  POST /battle/strategy/submit
  GET  /battle/strategy/{id}
  POST /battle/vote
  GET  /battle/leaderboard
  GET  /battle/my-stats

□ API 응답 구조 정의
  {
    "success": true,
    "data": {},
    "message": ""
  }

□ 에러 핸들링
```

---

## 🎯 Week 2: 프론트엔드 & UI

### Day 1-2: 대결 메인 페이지
```
□ 파일: app/Views/Pages/Battle/index.php

□ 화면 구성
  ┌──────────────────────────────────┐
  │  🤖 vs 👨‍💼 AI vs CEO 경영대결    │
  │                                  │
  │  ⏰ 현재: Week 3 전략 제출 중     │
  │  📅 마감: 2026-01-10 18:00       │
  │  ⏳ 남은 시간: 23:45:12          │
  │                                  │
  │  [시나리오 카드]                 │
  │  [전략 제출하기 버튼]            │
  │  [지난 라운드 보기]              │
  │                                  │
  │  📊 현재 상황                    │
  │  - 제출: 47명                    │
  │  - 내 전적: 5승 2패              │
  │  - 순위: 12위                    │
  └──────────────────────────────────┘

□ CSS 스타일링
  - battle.css
  - 게임 느낌 강조
  - 카운트다운 타이머
```

### Day 3: 전략 제출 폼
```
□ 파일: app/Views/Pages/Battle/submit.php

□ 입력 필드
  - 제목 (50자 제한)
  - 즉각 조치 (300자 가이드)
  - 단기 전략 (400자 가이드)
  - 중기 전략 (400자 가이드)
  - 예상 결과 (200자 가이드)
  - 리스크 관리 (300자 가이드)

□ 기능
  - 실시간 글자 수 체크
  - AI 도우미 버튼 (선택)
  - 임시 저장 기능
  - 미리보기 기능

□ 검증
  - 최소 글자 수 체크
  - 필수 항목 체크
  - 제출 전 확인 모달
```

### Day 4: 투표 페이지
```
□ 파일: app/Views/Pages/Battle/vote.php

□ 화면 구성
  ┌──────────────────────────────────┐
  │  🗳️ Week 3 투표                  │
  │  ⏰ 마감: 2026-01-12 23:59       │
  │                                  │
  │  🤖 AI의 전략                    │
  │  득표: 124표 (45%)               │
  │  [전략 내용]                     │
  │  [ 투표하기 ]                    │
  │                                  │
  │  ━━━━━━━━━━━━━━━━━━━━━━━━━━│
  │                                  │
  │  👨‍💼 김철수 대표                 │
  │  득표: 152표 (55%) 🔥            │
  │  [전략 내용]                     │
  │  [ 투표하기 ] ✅ 투표 완료       │
  │                                  │
  │  💬 [댓글 섹션]                  │
  └──────────────────────────────────┘

□ 기능
  - 전략 비교 뷰
  - 투표 버튼
  - 실시간 득표 현황
  - 댓글 작성
```

### Day 5: JavaScript 로직
```
□ 파일: public/js/battle.js

□ 주요 기능
  - 카운트다운 타이머
  - AJAX 전략 제출
  - AJAX 투표
  - 실시간 득표 업데이트
  - 폼 검증
  - 모달 팝업

□ 사용자 경험
  - 로딩 인디케이터
  - 성공/실패 토스트 알림
  - 애니메이션 효과
```

---

## 🎯 Week 3: AI 통합

### Day 1-2: AI 서비스 구축
```
□ AIStrategyService.php 구현
  ✓ generateStrategy()
  ✓ buildPrompt()
  ✓ callGPT4()
  ✓ parseResponse()
  ✓ validateStrategy()

□ OpenAI API 설정
  - API 키 설정 (.env)
  - 에러 핸들링
  - 재시도 로직

□ 테스트
  - 실제 시나리오로 AI 전략 생성
  - 품질 검증
  - 응답 시간 측정
```

### Day 3: AI 품질 분석
```
□ AIStrategyAnalyzer.php 구현
  ✓ analyzeQuality()
  ✓ scoreFeasibility()
  ✓ scoreSpecificity()
  ✓ scoreCreativity()
  ✓ scoreRiskManagement()
  ✓ generateFeedback()

□ 테스트
  - 여러 전략 분석
  - 점수 타당성 검증
```

### Day 4: 자동화 스크립트
```
□ scripts/generate_ai_strategy.php
  - 크론잡으로 실행
  - 다음 주 라운드 조회
  - AI 전략 생성
  - DB 저장
  - 로그 기록

□ 크론잡 설정
  - 매주 금요일 18:00 실행
  - 알림 발송 (관리자)
```

### Day 5: AI 전략 페이지
```
□ AI 전략 상세 페이지
  - 전략 내용 표시
  - 품질 점수 표시
  - AI 분석 표시
  - 공유 기능
```

---

## 🎯 Week 4: 투표 & 결과

### Day 1-2: 투표 시스템 완성
```
□ 투표 로직
  ✓ 중복 투표 방지
  ✓ 본인 전략 투표 방지
  ✓ 투표 수정 가능
  ✓ 투표 가중치 (Master CEO: 1.5배)

□ 실시간 집계
  - WebSocket 연동 (선택)
  - AJAX 폴링
  - 득표수 자동 업데이트

□ 통계
  - 득표율 계산
  - 투표 참여율
  - 카테고리별 분석
```

### Day 3: 결과 발표 시스템
```
□ 결과 집계 로직
  ✓ 최다 득표 전략 선정
  ✓ AI vs 인간 비교
  ✓ 승패 판정
  ✓ battle_results 테이블 저장

□ 보상 지급
  ✓ XP 지급
  ✓ 다이아 지급
  ✓ 배지 부여
  ✓ 사용자 전적 업데이트

□ 알림 발송
  - 승자 축하 알림
  - 참가자 결과 알림
  - 이메일 발송
```

### Day 4: 결과 페이지
```
□ 파일: app/Views/Pages/Battle/result.php

□ 화면
  ┌──────────────────────────────────┐
  │  🎉 Week 3 결과 발표!             │
  │                                  │
  │  👨‍💼 김철수 대표 승리! 🏆        │
  │                                  │
  │  🤖 AI: 124표 (45%)              │
  │  👨‍💼 김철수: 152표 (55%)         │
  │                                  │
  │  🎁 보상                         │
  │  +500 XP                         │
  │  +20 다이아                      │
  │  "마케팅 승자" 배지               │
  │                                  │
  │  📊 전적 업데이트                │
  │  6승 2패 (승률 75%)              │
  │  순위: 12위 → 8위 (↑4)          │
  │                                  │
  │  [다음 라운드 보기]              │
  └──────────────────────────────────┘
```

### Day 5: 리더보드 & 통계
```
□ 파일: app/Views/Pages/Battle/leaderboard.php

□ 리더보드
  - TOP 10 표시
  - 실시간 순위
  - 전적 상세
  - 배지 표시

□ 개인 통계
  - 카테고리별 승률
  - 득표 추이 그래프
  - 전략 스타일 분석
  - AI 인사이트
```

---

## 🎯 Week 5: 테스트 & 개선

### Day 1-2: 기능 테스트
```
□ 전체 플로우 테스트
  1. 라운드 시작
  2. 전략 제출
  3. AI 전략 생성
  4. 투표
  5. 결과 발표
  6. 보상 지급

□ 엣지 케이스 테스트
  - 동일 득표 (무승부)
  - 투표 없음
  - AI 전략 생성 실패
  - 동시 투표

□ 버그 수정
```

### Day 3: UI/UX 개선
```
□ 디자인 개선
  - 게임 느낌 강화
  - 색상 조정
  - 타이포그래피
  - 아이콘 추가

□ 애니메이션
  - 페이지 전환
  - 투표 애니메이션
  - 승리 애니메이션
  - 로딩 애니메이션

□ 반응형
  - 모바일 최적화
  - 태블릿 대응
```

### Day 4: 성능 최적화
```
□ 쿼리 최적화
  - 인덱스 확인
  - N+1 문제 해결
  - 캐싱 전략

□ 프론트엔드 최적화
  - 이미지 압축
  - CSS/JS 번들링
  - Lazy Loading

□ 로드 테스트
  - 100명 동시 접속
  - 투표 집중 시나리오
```

### Day 5: 문서화
```
□ 사용자 가이드
  - 참가 방법
  - 전략 작성 팁
  - FAQ

□ 관리자 매뉴얼
  - 라운드 관리
  - AI 전략 생성
  - 결과 집계

□ 개발 문서
  - API 문서
  - 데이터베이스 스키마
  - 배포 가이드
```

---

## 🎯 Week 6: 베타 런칭

### Day 1: 베타 준비
```
□ 시즌 1 Week 1 라운드 설정
  - 시나리오 최종 확정
  - 일정 확정
  - 보상 확정

□ AI 전략 사전 생성
  - Week 1 AI 전략 생성
  - 품질 검수
  - 승인

□ 알림 준비
  - 이메일 템플릿
  - 푸시 알림 설정
```

### Day 2: 베타 테스트
```
□ CEO 10명 초대
  - 베타 테스터 선발
  - 초대 이메일 발송
  - 테스트 가이드 제공

□ 베타 테스트 진행
  - 전략 제출 (3일)
  - 투표 (2일)
  - 피드백 수집
```

### Day 3-4: 피드백 반영
```
□ 피드백 분석
  - 사용성 이슈
  - 버그 리포트
  - 개선 제안

□ 긴급 수정
  - 크리티컬 버그 수정
  - UI/UX 개선
  - 성능 이슈 해결
```

### Day 5: 정식 오픈 🎉
```
□ 최종 점검
  - 모든 기능 테스트
  - 성능 확인
  - 보안 점검

□ 런칭
  - 시즌 1 Week 1 시작
  - 전체 CEO 알림 발송
  - SNS 공지

□ 모니터링
  - 실시간 에러 모니터링
  - 사용자 활동 추적
  - 즉각 대응 체계
```

---

## 📊 개발 체크리스트

### 필수 기능 ✅
```
□ 라운드 관리 시스템
□ 전략 제출 폼
□ AI 전략 자동 생성
□ 투표 시스템
□ 결과 집계 & 발표
□ 보상 지급
□ 리더보드
□ 개인 통계
□ 댓글 시스템
□ 알림 시스템
```

### 선택 기능 (Phase 2) 📝
```
□ 실시간 채팅
□ 팔로워 시스템
□ 전략 템플릿
□ 리플레이 & 학습
□ 실시간 관전 모드
□ SNS 공유 기능
□ 푸시 알림
□ 다크 모드
```

---

## 🛠️ 기술 스택

### Backend
```
- PHP 8.0+
- MySQL 8.0+
- OpenAI GPT-4 API
- Redis (캐싱, 선택)
```

### Frontend
```
- HTML5 + CSS3
- JavaScript (ES6+)
- Bootstrap 5.3
- Chart.js (통계 그래프)
```

### Tools
```
- Git (버전 관리)
- Composer (PHP 패키지)
- npm (JS 패키지)
- Postman (API 테스트)
```

---

## 📂 파일 구조

```
kaibiz/
├── app/
│   ├── Controllers/
│   │   └── BattleController.php
│   │
│   ├── Services/
│   │   ├── BattleService.php
│   │   ├── AIStrategyService.php
│   │   ├── AIStrategyAnalyzer.php
│   │   └── BattleStatisticsService.php
│   │
│   └── Views/Pages/Battle/
│       ├── index.php
│       ├── submit.php
│       ├── vote.php
│       ├── result.php
│       └── leaderboard.php
│
├── public/
│   ├── css/
│   │   └── battle.css
│   │
│   └── js/
│       └── battle.js
│
├── database/
│   └── migrations/
│       └── battle_system.sql
│
└── scripts/
    └── generate_ai_strategy.php
```

---

## 🚀 배포 체크리스트

### 환경 설정
```
□ .env 파일 설정
  - OPENAI_API_KEY
  - DB 설정
  - APP_URL

□ 크론잡 설정
  - AI 전략 생성

□ 알림 설정
  - 이메일 SMTP
  - 푸시 알림 (선택)
```

### 보안
```
□ HTTPS 적용
□ CSRF 토큰
□ XSS 방어
□ SQL Injection 방어
□ Rate Limiting
```

### 모니터링
```
□ 에러 로깅
□ 성능 모니터링
□ 사용자 활동 추적
```

---

## 📈 성공 지표

### Week 1 목표
```
- 참가자: 50명+
- 전략 제출: 30개+
- 투표 참여율: 70%+
- 평균 체류 시간: 10분+
```

### Month 1 목표
```
- 참가자: 100명+
- 주간 참가율: 60%+
- 재참가율: 80%+
- 평균 득표수: 50표+
```

---

## 🎉 다음 단계

개발 완료 후:
1. ✅ 시즌 1 완료 (12주)
2. ⏳ 피드백 수집 & 개선
3. ⏳ Phase 2 기능 개발
4. ⏳ 시즌 2 기획

---

**작성**: 아리 (AI Developer)  
**날짜**: 2026-01-07  
**버전**: 1.0  
**상태**: 개발 로드맵 완성

**개발 시작 준비 완료!** 🚀
