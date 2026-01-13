# 국민AI역량진흥문화원 개발 일정표 (Quick Reference)

**도메인**: https://krcc.kiam.kr  
**총 개발 기간**: 7-11주  
**시작일**: 2025-12-28  

---

## 📅 Phase별 요약

| Phase | 기간 | 주요 작업 | 우선순위 |
|-------|------|-----------|----------|
| **Phase 0** | 1일 | 환경 점검 & 에러 해결 | 🔴 긴급 |
| **Phase 1** | 1-2주 | 기본 구조 완성 | 🔴 높음 |
| **Phase 2** | 2-3주 | 핵심 기능 개발 | 🟡 보통 |
| **Phase 3** | 2-3주 | 고급 기능 개발 | 🟢 보통 |
| **Phase 4** | 1-2주 | 콘텐츠 & 테스트 | 🟡 높음 |
| **Phase 5** | 1주 | 최종 배포 & 운영 | 🔴 높음 |

---

## 🔴 Phase 0: 환경 점검 (1일)

### 목표
- Next.js 에러 해결
- DB 연결 검증

### 체크리스트
- [ ] PM2 로그 확인
- [ ] DB 연결 테스트
- [ ] 환경 변수 확인
- [ ] 테스트 페이지 생성

### 명령어
```bash
cd /var/www/webapp/kreading
pm2 logs kreading --lines 50
npm run dev
```

---

## 🟡 Phase 1: 기본 구조 (1-2주)

### Week 1: 프론트엔드
- Day 1-2: Header, Footer, Layout
- Day 3-4: 메뉴 시스템
- Day 5: 기본 페이지 (홈/소개/연혁/연락처)

### Week 2: 인증
- Day 1-2: NextAuth 설정
- Day 3-4: 권한 관리
- Day 5: 관리자 대시보드

### 체크리스트
- [ ] 레이아웃 완성
- [ ] 동적 메뉴 작동
- [ ] 로그인 성공
- [ ] 관리자 페이지 접근

---

## 🟢 Phase 2: 핵심 기능 (2-3주)

### Week 1: 페이지 관리
- Day 1-2: CRUD
- Day 3-4: WYSIWYG 에디터
- Day 5: 미리보기

### Week 2: 배너 관리
- Day 1-2: 배너 CRUD
- Day 3-4: 노출 관리
- Day 5: 파일 관리

### Week 3: 메뉴 관리
- Day 1-3: 메뉴 트리
- Day 4-5: 권한 & 테스트

### 체크리스트
- [ ] 페이지 생성/수정
- [ ] 배너 업로드
- [ ] 메뉴 드래그앤드롭
- [ ] 파일 업로드

---

## 🔵 Phase 3: 고급 기능 (2-3주)

### Week 1: 미리보기
- 24시간 토큰
- 미리보기 URL
- 접근 로그

### Week 2: 알림
- 6가지 알림 타입
- 알림 벨 UI
- 이메일 알림 (선택)

### Week 3: 검색 & 사용자
- 전체 검색
- 사용자 관리

### 체크리스트
- [ ] 토큰 생성
- [ ] 알림 작동
- [ ] 검색 기능
- [ ] 사용자 CRUD

---

## 📝 Phase 4: 콘텐츠 & 테스트 (1-2주)

### Week 1: 콘텐츠
- Day 1: 협회 소개
- Day 2: 활동 소개
- Day 3: 실적/연혁
- Day 4: 배너 제작
- Day 5: 메뉴 확정

### Week 2: 테스트
- Day 1: 기능 테스트
- Day 2: 반응형 테스트
- Day 3: 성능 최적화
- Day 4: 보안 점검
- Day 5: 버그 수정

### 체크리스트
- [ ] 모든 페이지 완성
- [ ] 테스트 100% 통과
- [ ] Lighthouse 90+
- [ ] 보안 취약점 0

---

## 🚀 Phase 5: 배포 & 운영 (1주)

### Day 1-2: 배포
- 프로덕션 빌드
- PM2 설정
- Apache reload

### Day 3: 모니터링
- PM2 Plus
- 로그 로테이션
- 슬로우 쿼리

### Day 4: 백업
- 자동 백업 스크립트
- Cron 설정

### Day 5: 매뉴얼
- 운영 매뉴얼
- 관리자 교육

### 체크리스트
- [ ] 배포 완료
- [ ] 모니터링 작동
- [ ] 자동 백업 설정
- [ ] 매뉴얼 작성

---

## ⚡ 매일 해야 할 일

### 아침 (시작 전)
```bash
cd /var/www/webapp/kreading
./quick_check.sh
git pull
pm2 list
```

### 중간 (1-2시간마다)
```bash
git add .
git commit -m "작업 내용"
npm run dev  # 테스트
```

### 저녁 (종료 전)
```bash
npm run build
git push
./backup.sh
```

---

## 🚫 절대 하지 말 것

1. ❌ 직접 DB 수정
2. ❌ npm install 무분별하게
3. ❌ PM2 stop (reload 사용)
4. ❌ Apache 설정 후 즉시 reload

---

## ✅ 반드시 할 것

1. ✅ 변경 전 백업
2. ✅ 테스트 후 배포
3. ✅ 에러 로그 확인
4. ✅ Git 커밋 명확하게

---

## 🆘 긴급 상황

### 사이트 다운
```bash
systemctl status httpd
pm2 list
sudo systemctl restart httpd
pm2 restart kreading
```

### DB 오류
```bash
systemctl status mariadb
mysql -uroot -ponlyOpen12dbdb kreadingdb < backup.sql
```

### PM2 죽음
```bash
pm2 delete kreading
pm2 start npm --name "kreading" -- start
pm2 save
```

---

## 📞 빠른 명령어

```bash
# 상태 확인
./quick_check.sh

# 개발
npm run dev

# 빌드 & 재시작
npm run build && pm2 reload kreading

# 로그
pm2 logs kreading
tail -f /var/log/httpd/error_log

# 백업
./backup.sh

# Apache
sudo httpd -t && sudo systemctl reload httpd
```

---

## 🎯 성공 지표

- 로딩 속도: **2초 이내**
- Lighthouse: **90점 이상**
- 가동률: **99.9%**
- 보안 취약점: **0개**

---

**현재 Phase**: Phase 0 (환경 점검)  
**다음 작업**: Next.js 에러 해결  
**예상 완료일**: 2026년 2월 말  

**상세 문서**: DEVELOPMENT_MASTER_PLAN.md
