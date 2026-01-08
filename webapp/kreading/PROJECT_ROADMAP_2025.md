# 국민AI역량진흥문화원 '아리' 프로젝트 로드맵
**프로젝트명**: 국민AI역량진흥문화원 웹사이트 '아리'  
**메인 도메인**: https://krcc.kiam.kr  
**관리자**: 조은님  
**작성일**: 2025-12-28  
**마지막 업데이트**: 2025-12-28 21:50 KST  
**현재 상태**: Phase 1 Day 2/5 완료 ✅ (40%)

---

## 📋 전체 프로젝트 개요

### 프로젝트 목표
- 기존 CMS 제거 후 순수 코드 기반 웹사이트 구축
- 설계 문서 및 PPT 자료 기반 콘텐츠 구성
- Apache 단독 운영으로 안정성 극대화
- 현대적 Next.js + Node.js 스택

### 주요 참고 자료
1. KRCCI_홈페이지_설계서_v2.1_CMS제거본.md
2. 150619_(사)국민독서인재개발(활동소개)v11.pptx
3. 251226_(사)국서원소개서(실적2512)v11.pptx
4. 251228_(사)국민독서인지문화원v11 1.pptx

---

## ✅ 완료된 작업

### Phase 0: 인프라 정비 (100% 완료 - 2025-12-28)
- ✅ Nginx 전체 설정 분석 및 문서화
- ✅ Apache VirtualHost 10개 도메인 재구성
- ✅ SSL 인증서 정리 (Wildcard + Let's Encrypt)
- ✅ openwp.kiam.kr 와일드카드 인증서 적용
- ✅ airich.kr, aifeex-rich.kr, iamstore.kr DNS/인증서 갱신
- ✅ Nginx 완전 제거 및 재설치 차단 시스템 구축
- ✅ Apache 단독 운영 체제 확립
- ✅ 10개 도메인 HTTPS 100% 정상 작동 확인
- ✅ PM2 프로세스 7개 온라인 확인
- ✅ 개발 계획 문서 10개 생성
- ✅ Git 커밋: a66fa7a

### Phase 1 Day 1: 설계 문서 분석 (100% 완료 - 2025-12-28)
- ✅ 설계 문서 4개 업로드 및 저장 (총 29.26 MB)
  * KRCCI_홈페이지_설계서_v2.1_CMS제거본.md (55.66 KB)
  * 150619_(사)국민독서인재개발(활동소개)v11.pptx (6.55 MB)
  * 251226_(사)국서원소개서(실적2512)v11.pptx (22.71 MB)
  * 251228_(사)국민독서인지문화원v11 1.pptx
- ✅ 분석 문서 3개 생성
  * REQUIREMENTS.md: 프로젝트 요구사항 상세 분석 (18.4 KB)
  * MENU_STRUCTURE.md: 메뉴 구조 및 계층 정의
  * PAGE_LIST.md: 전체 페이지 목록 및 URL 매핑
- ✅ 디렉토리 구조 생성 (docs/analysis, content/extracted, assets/images, database, design)
- ✅ Git 커밋: 82dee20

### Phase 1 Day 2: PPT 콘텐츠 추출 (100% 완료 - 2025-12-28)
- ✅ PPT 3개 파일 처리 (총 152 슬라이드)
  * 150619 활동소개: 14 슬라이드, 14 이미지
  * 251226 실적보고서: 74 슬라이드, 165 이미지
  * 251228 조직소개: 64 슬라이드, 638 이미지
- ✅ 콘텐츠 문서 3개 생성 (총 180.4 KB)
  * ORGANIZATION_INFO.md: 조직 소개 (124KB, 63 슬라이드)
  * ACHIEVEMENTS.md: 실적 및 성과 (52KB, 73 슬라이드)
  * ACTIVITIES.md: 주요 활동 (4.4KB, 14 슬라이드)
- ✅ 이미지 817개 추출 (총 64MB, 목표 30개 대비 27배 초과!)
  * intro: 638개 (조직 소개)
  * achievements: 165개 (실적)
  * activities: 14개 (활동)
- ✅ 자동 추출 스크립트 개발 (extract_ppt_content.py)
- ✅ 이미지 목록 문서 생성 (IMAGE_LIST.md, 106KB)
- ✅ Git 커밋: 20bcfbf

### 생성된 핵심 문서
1. **TODAY_TODO.md** (8.4KB) - 오늘 할 일 체크리스트
2. **DEVELOPMENT_MASTER_PLAN.md** (26KB) - 전체 개발 마스터플랜
3. **DEVELOPMENT_SCHEDULE.md** (4.7KB) - 단계별 일정표
4. **FINAL_VERIFICATION_REPORT.md** (4.7KB) - 최종 검증 리포트
5. **NGINX_REMOVAL_ANALYSIS.md** (19KB) - Nginx 제거 분석
6. **SERVER_ANALYSIS_REPORT.md** (7.9KB) - 서버 분석 리포트
7. **SERVER_VISUAL_MAP.md** (16KB) - 서비스 맵

---

## 🎯 다음 단계 (Phase 1부터 시작)

### 📅 **Phase 1: 설계 문서 분석 및 요구사항 정리** (2025-12-29 ~ 2026-01-03, 5일)

#### Day 1 (2025-12-29 월요일)
**목표**: 설계 문서 완전 분석
```bash
# 1. 설계 문서 읽기
cat KRCCI_홈페이지_설계서_v2.1_CMS제거본.md

# 2. 요구사항 추출
# - 메뉴 구조
# - 필수 페이지 목록
# - 콘텐츠 섹션
# - 기능 요구사항
```

**산출물**:
- `/var/www/webapp/kreading/docs/REQUIREMENTS.md`
- `/var/www/webapp/kreading/docs/MENU_STRUCTURE.md`
- `/var/www/webapp/kreading/docs/PAGE_LIST.md`

**체크리스트**:
- [x] KRCCI_홈페이지_설계서_v2.1_CMS제거본.md 완독
- [x] 메뉴 구조도 작성
- [x] 필수 페이지 15개 이상 목록화
- [x] 기능 요구사항 20개 이상 추출
- [x] Git 커밋 완료 (82dee20)

---

#### Day 2 (2025-12-30 화요일)
**목표**: PPT 콘텐츠 추출 및 정리
```bash
# 1. PPT 파일 위치 확인
ls -lh *pptx

# 2. 이미지/텍스트 추출
# - 조직 소개
# - 활동 내역
# - 실적 데이터
# - 비전/미션
```

**산출물**:
- `/var/www/webapp/kreading/content/ORGANIZATION_INFO.md`
- `/var/www/webapp/kreading/content/ACTIVITIES.md`
- `/var/www/webapp/kreading/content/ACHIEVEMENTS.md`
- `/var/www/webapp/kreading/assets/images/` (추출 이미지)

**체크리스트**:
- [x] 150619 PPT 콘텐츠 추출 완료
- [x] 251226 PPT 콘텐츠 추출 완료
- [x] 251228 PPT 콘텐츠 추출 완료
- [x] 이미지 파일 817개 추출/정리 (목표 초과 달성!)
- [x] Git 커밋 완료 (20bcfbf)

---

#### Day 3 (2025-12-31 수요일)
**목표**: 데이터베이스 스키마 설계
```bash
# 1. DB 연결 테스트
mysql -uroot -ponlyOpen12dbdb kreadingdb -e "SHOW TABLES;"

# 2. 필요한 테이블 설계
# - pages (페이지 관리)
# - content_blocks (콘텐츠 블록)
# - images (이미지 관리)
# - menus (메뉴 관리)
# - settings (사이트 설정)
```

**산출물**:
- `/var/www/webapp/kreading/database/schema.sql`
- `/var/www/webapp/kreading/database/seed_data.sql`
- `/var/www/webapp/kreading/docs/DATABASE_DESIGN.md`

**체크리스트**:
- [ ] 테이블 5개 이상 설계 완료
- [ ] 스키마 SQL 작성
- [ ] 초기 데이터 SQL 작성
- [ ] DB 다이어그램 생성

---

#### Day 4 (2026-01-02 목요일) ⚠️ 신정 다음날
**목표**: 와이어프레임 작성
```bash
# 1. 주요 페이지 와이어프레임
# - 홈페이지
# - 소개 페이지
# - 활동 내역
# - 공지사항
# - 문의하기
```

**산출물**:
- `/var/www/webapp/kreading/design/wireframes/` (페이지별 와이어프레임)
- `/var/www/webapp/kreading/docs/DESIGN_GUIDE.md`

**체크리스트**:
- [ ] 홈페이지 와이어프레임
- [ ] 소개 페이지 와이어프레임
- [ ] 활동 페이지 와이어프레임
- [ ] 게시판 와이어프레임
- [ ] 모바일 반응형 체크

---

#### Day 5 (2026-01-03 금요일)
**목표**: Phase 1 마무리 및 검토
```bash
# 1. 모든 산출물 검토
ls -lR docs/ content/ database/ design/

# 2. 조은님께 검토 요청 문서 작성
cat > PHASE1_REVIEW_REQUEST.md

# 3. 다음 단계 준비
```

**산출물**:
- `/var/www/webapp/kreading/PHASE1_REVIEW_REQUEST.md`
- `/var/www/webapp/kreading/PHASE1_COMPLETE_REPORT.md`

**체크리스트**:
- [ ] 모든 문서 최종 검토
- [ ] 누락 사항 확인
- [ ] 조은님께 검토 요청
- [ ] Phase 2 준비 완료

---

### 📅 **Phase 2: 개발 환경 세팅 및 기본 구조** (2026-01-06 ~ 01-10, 5일)

#### 주요 작업
1. **Next.js 프로젝트 구조 재정비**
2. **컴포넌트 아키텍처 설계**
3. **API 라우트 구조 설계**
4. **스타일 시스템 구축** (Tailwind CSS)
5. **공통 컴포넌트 개발** (Header, Footer, Layout)

#### 예상 산출물
- 재구성된 Next.js 프로젝트
- 컴포넌트 라이브러리 기본 세트
- API 엔드포인트 10개 이상
- 스타일 가이드 문서

---

### 📅 **Phase 3: 핵심 페이지 개발** (2026-01-13 ~ 01-31, 3주)

#### Week 1: 홈페이지 + 소개
- 홈페이지 (메인 배너, 주요 콘텐츠)
- 기관 소개 페이지
- 비전/미션 페이지

#### Week 2: 활동 + 게시판
- 활동 내역 페이지
- 공지사항 게시판
- 자료실 게시판

#### Week 3: 기타 페이지
- 문의하기 폼
- 오시는 길
- 개인정보처리방침

---

### 📅 **Phase 4: 관리자 기능 개발** (2026-02-03 ~ 02-14, 2주)

#### 주요 기능
1. 관리자 로그인
2. 콘텐츠 관리 (CRUD)
3. 이미지 업로드
4. 메뉴 관리
5. 사이트 설정

---

### 📅 **Phase 5: 테스트 및 최적화** (2026-02-17 ~ 02-28, 2주)

#### 주요 작업
1. 단위 테스트
2. 통합 테스트
3. 성능 최적화
4. SEO 최적화
5. 보안 점검
6. 최종 배포

---

## 🚨 중요 원칙 (매일 지킬 것)

### 1. 백업 원칙
```bash
# 매일 작업 시작 전
cd /var/www/webapp/kreading
./backup.sh

# 작업 후
git add .
git commit -m "작업 내용 상세 기록"
git push
```

### 2. 테스트 원칙
```bash
# 코드 변경 후 반드시
npm run test
npm run build
pm2 reload kreading

# 사이트 접속 확인
curl -I https://krcc.kiam.kr
```

### 3. 로그 확인 원칙
```bash
# 에러 발생 시 즉시 확인
pm2 logs kreading --lines 50
tail -f /var/log/httpd/krcc.kiam.kr-error.log
```

### 4. 절대 하지 말 것 ❌
- ❌ 백업 없이 DB 수정
- ❌ 프로덕션에서 직접 코드 수정
- ❌ 테스트 없이 배포
- ❌ Nginx 재설치
- ❌ Apache 설정 무단 변경

---

## 📞 긴급 상황 대응

### 사이트 다운 시
```bash
# 1. 서비스 확인
pm2 status kreading
systemctl status httpd

# 2. 재시작
pm2 restart kreading
sudo systemctl restart httpd

# 3. 로그 확인
pm2 logs kreading --lines 100
tail -f /var/log/httpd/error_log
```

### 데이터베이스 오류 시
```bash
# 1. DB 연결 확인
mysql -uroot -ponlyOpen12dbdb -e "SELECT 1"

# 2. 백업에서 복구
# 최신 백업 확인 후 복구
ls -lt backups/
```

### 롤백 필요 시
```bash
# Git 이력 확인
git log --oneline -10

# 이전 커밋으로 롤백
git revert HEAD
pm2 reload kreading
```

---

## 📊 진행 상황 추적

### 전체 진행률
- **Phase 0**: ✅ 100% 완료 (2025-12-28)
- **Phase 1**: 🚀 40% 진행 중 (Day 2/5 완료 - 2025-12-28)
  - Day 1: ✅ 설계 문서 분석 완료 (2025-12-28)
  - Day 2: ✅ PPT 콘텐츠 추출 완료 (2025-12-28) **← 오늘 완료!**
  - Day 3: ⏳ 데이터베이스 스키마 설계 (2025-12-31 예정)
  - Day 4: ⏳ 와이어프레임 작성 (2026-01-02 예정)
  - Day 5: ⏳ Phase 1 마무리 및 검토 (2026-01-03 예정)
- **Phase 2**: ⏳ 0% (2026-01-06 시작 예정)
- **Phase 3**: ⏳ 0% (2026-01-13 시작 예정)
- **Phase 4**: ⏳ 0% (2026-02-03 시작 예정)
- **Phase 5**: ⏳ 0% (2026-02-17 시작 예정)

### 예상 완료일
- **최종 완료**: 2026년 2월 28일 (금요일)
- **총 소요 기간**: 약 9주 (62일)

---

## 📝 일일 체크리스트 템플릿

### 매일 아침 (작업 시작 시)
```bash
cd /var/www/webapp/kreading

# 1. 백업
./backup.sh

# 2. 상태 확인
./quick_check.sh

# 3. Git 업데이트
git pull

# 4. 개발 서버 시작
npm run dev

# 5. 오늘의 목표 확인
cat TODAY_TODO.md
```

### 매일 저녁 (작업 종료 시)
```bash
# 1. 테스트
npm run test
npm run build

# 2. 커밋
git add .
git commit -m "날짜: 작업 내용 상세 기록"
git push

# 3. 배포
pm2 reload kreading

# 4. 최종 확인
curl -I https://krcc.kiam.kr

# 5. 내일 할 일 정리
cat > TOMORROW_TODO.md << 'TOMORROW'
# 내일 할 일 (날짜)
- [ ] 작업 1
- [ ] 작업 2
- [ ] 작업 3
TOMORROW
```

---

## 🎓 참고 자료

### 프로젝트 문서
- `/var/www/webapp/kreading/DEVELOPMENT_MASTER_PLAN.md`
- `/var/www/webapp/kreading/DEVELOPMENT_SCHEDULE.md`
- `/var/www/webapp/kreading/TODAY_TODO.md`

### 서버 관리 문서
- `/var/www/webapp/kreading/FINAL_VERIFICATION_REPORT.md`
- `/var/www/webapp/kreading/SERVER_ANALYSIS_REPORT.md`
- `/var/www/webapp/kreading/SSL_CERTIFICATE_MAPPING.md`

### 빠른 명령어
```bash
# 상태 확인
./quick_check.sh

# 개발 서버
npm run dev

# 프로덕션 배포
npm run build && pm2 reload kreading

# 로그 확인
pm2 logs kreading

# Apache 재시작
sudo httpd -t && sudo systemctl reload httpd

# 백업
./backup.sh
```

---

## 🎯 최종 목표

### 기술 목표
- ✅ 안정성: 99.9% 가동률
- ✅ 성능: 페이지 로딩 2초 이내
- ✅ 보안: SSL A+ 등급, 취약점 0개
- ✅ SEO: 검색 엔진 점수 90점 이상
- ✅ 접근성: WCAG 2.1 AA 준수

### 관리 목표
- ✅ 쉬운 콘텐츠 업데이트
- ✅ 직관적인 관리자 페이지
- ✅ 자동 백업 시스템
- ✅ 실시간 모니터링

### 비즈니스 목표
- ✅ 기관 이미지 제고
- ✅ 온라인 홍보 효과
- ✅ 회원 관리 효율화
- ✅ 활동 투명성 강화

---

## 📧 문의 및 지원

**관리자**: 조은님  
**개발 시작**: 2025-12-28  
**예상 완료**: 2026-02-28  
**현재 Phase**: Phase 0 완료, Phase 1 대기 중

---

**🎉 조은님, Phase 1 Day 1 완료! 내일(2025-12-29) Day 2로 계속 진행합니다!**

*문서 생성일: 2025-12-28 19:30 KST*  
*마지막 업데이트: 2025-12-28 20:30 KST*  
*현재 진행: Phase 1 Day 1/5 완료 (20%)*
