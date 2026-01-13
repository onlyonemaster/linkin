# 🚀 국민AI역량진흥문화원 '아리' - 시작 가이드

**⚡ 빠른 시작**: 이 문서 하나만 읽으면 됩니다!

---

## 📌 핵심 정보

| 항목 | 내용 |
|------|------|
| **프로젝트명** | 국민AI역량진흥문화원 웹사이트 '아리' |
| **메인 도메인** | https://krcc.kiam.kr |
| **관리자** | 조은님 |
| **현재 상태** | ✅ Phase 0 완료 (인프라 정비) |
| **다음 단계** | Phase 1 시작 (2025-12-29 월요일) |
| **예상 완료** | 2026년 2월 28일 (약 9주) |

---

## ✅ 오늘까지 완료된 것 (2025-12-28)

### 🎉 인프라 정비 100% 완료!

1. ✅ **Nginx 완전 제거**
   - Nginx 중지 및 비활성화
   - 3중 차단 시스템 구축 (AI가 재설치 못함)
   - 백업 완료: `/var/backups/nginx_final_20251228_185500/`

2. ✅ **Apache 단독 운영 확립**
   - 10개 도메인 모두 Apache로 통합
   - SSL 인증서 정리 (Wildcard + Let's Encrypt)
   - HTTPS 100% 정상 작동

3. ✅ **문제 도메인 수정 완료**
   - openwp.kiam.kr → Wildcard 인증서 적용
   - airich.kr → Let's Encrypt 적용
   - aifeex-rich.kr → Let's Encrypt 적용
   - iamstore.kr → Let's Encrypt 적용

4. ✅ **개발 문서 11개 생성**
   - 전체 로드맵, 일정표, 체크리스트 등

### 🌐 정상 작동 중인 사이트 (10개)

| 도메인 | 백엔드 | 상태 |
|--------|--------|------|
| krcc.kiam.kr | Next.js (3007) | ✅ 정상 |
| mis.kiam.kr | PHP-FPM | ✅ 정상 |
| makeup.kiam.kr | PHP-FPM | ✅ 정상 |
| openwp.kiam.kr | PHP + Node.js (3100) | ✅ 정상 |
| cleanpad.kiam.kr | PHP | ✅ 정상 |
| open.kiam.kr | Node.js (3001) | ✅ 정상 |
| onlyreader.kiam.kr | Node.js (4000) + WebSocket | ✅ 정상 |
| airich.kr | PHP + Python (8000) | ✅ 정상 |
| aifeex-rich.kr | PHP | ✅ 정상 |
| iamstore.kr | Node.js (3000) | ✅ 정상 |

---

## 📅 내일부터 할 일 (Phase 1: 2025-12-29 ~ 2026-01-03)

### 🎯 Phase 1 목표: 설계 문서 분석 및 요구사항 정리

#### Day 1 (2025-12-29 월요일)
- [ ] KRCCI_홈페이지_설계서_v2.1_CMS제거본.md 완독
- [ ] 메뉴 구조도 작성
- [ ] 필수 페이지 15개 이상 목록화
- [ ] 기능 요구사항 20개 이상 추출

#### Day 2 (2025-12-30 화요일)
- [ ] 150619 PPT 콘텐츠 추출
- [ ] 251226 PPT 콘텐츠 추출
- [ ] 251228 PPT 콘텐츠 추출
- [ ] 이미지 파일 30개 이상 추출/정리

#### Day 3 (2025-12-31 수요일)
- [ ] 데이터베이스 스키마 설계
- [ ] 스키마 SQL 작성
- [ ] 초기 데이터 SQL 작성

#### Day 4 (2026-01-02 목요일) ⚠️ 신정 다음날
- [ ] 주요 페이지 와이어프레임 작성
- [ ] 모바일 반응형 체크

#### Day 5 (2026-01-03 금요일)
- [ ] Phase 1 산출물 최종 검토
- [ ] 조은님께 검토 요청
- [ ] Phase 2 준비

---

## 📚 중요 문서 (반드시 읽어야 할 것)

### 🔴 최우선 (지금 바로 읽기)
1. **이 문서** - `START_HERE.md` ← 지금 읽는 중!
2. **프로젝트 로드맵** - `PROJECT_ROADMAP_2025.md` ← 전체 계획
3. **오늘 할 일** - `TODAY_TODO.md` ← 내일 시작할 때 읽기

### 🟡 중요 (이번 주 내 읽기)
4. **개발 마스터플랜** - `DEVELOPMENT_MASTER_PLAN.md`
5. **개발 일정표** - `DEVELOPMENT_SCHEDULE.md`
6. **최종 검증 리포트** - `FINAL_VERIFICATION_REPORT.md`

### 🟢 참고 (필요할 때 읽기)
7. **서버 분석 리포트** - `SERVER_ANALYSIS_REPORT.md`
8. **SSL 인증서 매핑** - `SSL_CERTIFICATE_MAPPING.md`
9. **Nginx 제거 분석** - `NGINX_REMOVAL_ANALYSIS.md`
10. **Nginx 제거 요약** - `NGINX_REMOVAL_SUMMARY.md`
11. **서버 비주얼 맵** - `SERVER_VISUAL_MAP.md`

---

## 🛠️ 매일 해야 할 것 (일과 루틴)

### 아침 (작업 시작 전)
```bash
cd /var/www/webapp/kreading

# 1. 백업
./backup.sh

# 2. 상태 확인
./quick_check.sh

# 3. Git 업데이트
git pull

# 4. 오늘의 목표 확인
cat TODAY_TODO.md
```

### 저녁 (작업 종료 전)
```bash
# 1. 테스트
npm run build

# 2. 커밋
git add .
git commit -m "2025-12-29: Phase 1 Day 1 완료 - 설계 문서 분석"
git push

# 3. 배포 (필요시)
pm2 reload kreading

# 4. 최종 확인
curl -I https://krcc.kiam.kr

# 5. 내일 할 일 확인
cat TOMORROW_TODO.md
```

---

## 🚨 절대 하지 말 것 ❌

1. ❌ **백업 없이 DB 수정** → 반드시 `./backup.sh` 먼저!
2. ❌ **프로덕션에서 직접 코드 수정** → 로컬에서 테스트 후 배포
3. ❌ **테스트 없이 배포** → `npm run build` 성공 확인 후
4. ❌ **Nginx 재설치** → 이미 차단됨, 재설치하면 안 됨!
5. ❌ **Apache 설정 무단 변경** → 반드시 백업 후 변경

---

## 📞 긴급 상황 대응

### 🔴 사이트가 안 열려요!
```bash
# 1. 서비스 확인
pm2 status kreading
systemctl status httpd

# 2. 재시작
pm2 restart kreading
sudo systemctl restart httpd

# 3. 로그 확인
pm2 logs kreading --lines 50
tail -f /var/log/httpd/error_log
```

### 🔴 데이터베이스 오류!
```bash
# 1. DB 연결 확인
mysql -uroot -ponlyOpen12dbdb -e "SELECT 1"

# 2. 백업 확인
ls -lt backups/

# 3. 복구 (필요시)
# 최신 백업 파일로 복구
```

### 🔴 롤백이 필요해요!
```bash
# 1. Git 이력 확인
git log --oneline -10

# 2. 이전 커밋으로 되돌리기
git revert HEAD

# 3. 재배포
pm2 reload kreading
```

---

## 📊 전체 진행 상황

```
Phase 0: ████████████████████ 100% ✅ (완료)
Phase 1: ░░░░░░░░░░░░░░░░░░░░   0% ⏳ (2025-12-29 시작)
Phase 2: ░░░░░░░░░░░░░░░░░░░░   0% ⏳ (2026-01-06 시작)
Phase 3: ░░░░░░░░░░░░░░░░░░░░   0% ⏳ (2026-01-13 시작)
Phase 4: ░░░░░░░░░░░░░░░░░░░░   0% ⏳ (2026-02-03 시작)
Phase 5: ░░░░░░░░░░░░░░░░░░░░   0% ⏳ (2026-02-17 시작)

전체 진행률: ████░░░░░░░░░░░░░░░░ 17% (1/6 단계)
```

**예상 완료일**: 2026년 2월 28일 (금요일)  
**남은 기간**: 약 9주 (62일)

---

## 🎯 최종 목표

### 기술 목표
- ✅ 안정성: 99.9% 가동률
- ✅ 성능: 페이지 로딩 2초 이내
- ✅ 보안: SSL A+ 등급
- ✅ SEO: 검색 엔진 점수 90점 이상

### 관리 목표
- ✅ 쉬운 콘텐츠 업데이트
- ✅ 직관적인 관리자 페이지
- ✅ 자동 백업 시스템

### 비즈니스 목표
- ✅ 기관 이미지 제고
- ✅ 온라인 홍보 효과
- ✅ 활동 투명성 강화

---

## 💡 빠른 명령어 치트시트

```bash
# 상태 확인
./quick_check.sh

# 개발 서버 시작
npm run dev

# 프로덕션 빌드
npm run build

# PM2 재시작
pm2 reload kreading

# 로그 확인
pm2 logs kreading

# Apache 재시작
sudo httpd -t && sudo systemctl reload httpd

# 백업
./backup.sh

# Git 커밋
git add . && git commit -m "메시지" && git push

# HTTPS 테스트
curl -I https://krcc.kiam.kr
```

---

## 🎓 학습 자료 (참고용)

### 필요한 기술 스택
- **프론트엔드**: Next.js 14, React, Tailwind CSS
- **백엔드**: Node.js, Express (API)
- **데이터베이스**: MySQL (MariaDB)
- **서버**: Apache 2.4, PM2
- **기타**: Git, Linux, SSL/TLS

### 유용한 링크
- Next.js 공식 문서: https://nextjs.org/docs
- Tailwind CSS: https://tailwindcss.com/docs
- Apache 설정: https://httpd.apache.org/docs/2.4/

---

## 📧 문의 및 지원

**프로젝트 관리자**: 조은님  
**개발 시작일**: 2025-12-28  
**예상 완료일**: 2026-02-28  
**현재 단계**: Phase 0 완료, Phase 1 대기 중

---

## 🎉 다음 단계

### ✨ 내일 (2025-12-29 월요일)부터 시작!

1. **아침에 할 것**:
   ```bash
   cd /var/www/webapp/kreading
   cat TODAY_TODO.md
   ```

2. **Phase 1 Day 1 목표**:
   - KRCCI_홈페이지_설계서_v2.1_CMS제거본.md 읽기
   - 메뉴 구조 정리
   - 페이지 목록 작성

3. **저녁에 할 것**:
   - 진행 상황 Git 커밋
   - 내일 할 일 정리

---

**🚀 조은님, 준비되셨나요?**

**오늘 완료한 것**: Phase 0 (인프라 정비) 100%  
**내일 시작할 것**: Phase 1 (설계 문서 분석)  
**최종 목표**: 2026년 2월 28일 완성된 웹사이트 런칭

**화이팅! 💪**

---

*문서 생성: 2025-12-28 19:35 KST*  
*마지막 업데이트: 2025-12-28 19:35 KST*  
*버전: 1.0*
