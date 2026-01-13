# 🔥 내일 할 일 (Phase 1 Day 2)

**날짜**: 2025-12-29 (월요일)  
**목표**: PPT 콘텐츠 추출 및 이미지 정리  
**예상 시간**: 3-4시간  
**상태**: ⏳ 준비 완료

---

## 🎯 핵심 목표

### 주요 작업 3가지
1. ✅ PPT 파일 3개에서 텍스트 콘텐츠 추출
2. ✅ 이미지 파일 30개 이상 추출 및 정리
3. ✅ 콘텐츠 문서 3개 작성

---

## 📋 상세 체크리스트

### 준비 단계 (10분)
```bash
# 1. 작업 디렉토리로 이동
cd /var/www/webapp/kreading

# 2. 백업 실행
./backup.sh

# 3. 오늘의 상태 확인
cat TODAY_TODO.md

# 4. Git 최신 상태 확인
git pull
git status
```

- [ ] 백업 완료
- [ ] 현재 상태 확인
- [ ] Git 업데이트 완료

---

### 1단계: PPT 파일 위치 확인 (5분)

```bash
# PPT 파일 확인
ls -lh docs/*.pptx

# 예상 출력:
# 150619_(사)국민독서인재개발(활동소개)v11.pptx (6.55 MB)
# 251226_(사)국서원소개서(실적2512)v11.pptx (22.71 MB)
# 251228_(사)국민독서인지문화원v11 1.pptx
```

- [ ] PPT 파일 3개 위치 확인

---

### 2단계: PPT 콘텐츠 추출 (2시간)

#### 방법 A: 자동 추출 (Python 사용)
```bash
# Python 라이브러리 설치 (필요시)
pip install python-pptx pillow

# 추출 스크립트 실행 (추후 작성 예정)
# python extract_ppt_content.py
```

#### 방법 B: 수동 추출
1. PPT 파일을 열어서 각 슬라이드 내용 확인
2. 텍스트 내용을 Markdown으로 정리
3. 이미지는 별도로 저장

#### 작업 순서

**2-1. 활동 소개 PPT (150619)**
```bash
# 파일: 150619_(사)국민독서인재개발(활동소개)v11.pptx
# 목표: 조직 활동 및 프로그램 정보 추출

# 추출 대상:
# - 조직 소개
# - 주요 활동
# - 프로그램 목록
# - 이미지 5-10개
```

- [ ] 텍스트 콘텐츠 추출
- [ ] 이미지 5-10개 저장
- [ ] ACTIVITIES.md 초안 작성

**2-2. 실적 보고서 PPT (251226)**
```bash
# 파일: 251226_(사)국서원소개서(실적2512)v11.pptx
# 목표: 2025년 실적 및 성과 데이터 추출

# 추출 대상:
# - 실적 데이터
# - 성과 지표
# - 통계 자료
# - 이미지/차트 10-15개
```

- [ ] 텍스트 콘텐츠 추출
- [ ] 이미지/차트 10-15개 저장
- [ ] ACHIEVEMENTS.md 초안 작성

**2-3. 조직 소개 PPT (251228)**
```bash
# 파일: 251228_(사)국민독서인지문화원v11 1.pptx
# 목표: 최신 조직 소개 정보 추출

# 추출 대상:
# - 조직 개요
# - 비전/미션
# - 조직도
# - 연혁
# - 이미지 5-10개
```

- [ ] 텍스트 콘텐츠 추출
- [ ] 이미지 5-10개 저장
- [ ] ORGANIZATION_INFO.md 초안 작성

---

### 3단계: 이미지 정리 및 최적화 (1시간)

```bash
# 이미지 저장 디렉토리 확인
ls -lh assets/images/

# 예상 구조:
# assets/images/
# ├── intro/          (조직 소개 이미지)
# ├── activities/     (활동 이미지)
# └── achievements/   (실적 이미지)
```

#### 이미지 최적화 (선택)
```bash
# ImageMagick 사용 (크기 조정 및 압축)
# mogrify -resize 1920x1080\> -quality 85 assets/images/**/*.jpg
# mogrify -resize 1920x1080\> assets/images/**/*.png
```

**체크리스트**:
- [ ] 이미지 30개 이상 추출
- [ ] 카테고리별 분류 (intro, activities, achievements)
- [ ] 파일명 규칙 적용 (예: intro_001.jpg, activity_001.png)
- [ ] 크기/용량 최적화 (선택)
- [ ] 이미지 목록 문서 작성 (IMAGE_LIST.md)

---

### 4단계: 콘텐츠 문서 작성 (30분)

#### 4-1. ORGANIZATION_INFO.md
```markdown
# 기관 소개

## 개요
- 정식 명칭: (사)국민AI역량진흥문화원
- 영문명: ...
- 설립일: ...

## 비전 및 미션
...

## 조직도
...

## 연혁
...
```

#### 4-2. ACTIVITIES.md
```markdown
# 주요 활동

## 프로그램 목록
1. 프로그램 A
   - 설명: ...
   - 대상: ...
   - 기간: ...

2. 프로그램 B
...
```

#### 4-3. ACHIEVEMENTS.md
```markdown
# 실적 및 성과

## 2025년 주요 성과
- 성과 1: ...
- 성과 2: ...

## 통계
- 참여자 수: ...
- 프로그램 수: ...
```

**체크리스트**:
- [ ] ORGANIZATION_INFO.md 작성 완료
- [ ] ACTIVITIES.md 작성 완료
- [ ] ACHIEVEMENTS.md 작성 완료
- [ ] 각 문서 2KB 이상

---

### 5단계: Git 커밋 (15분)

```bash
# 1. 변경 사항 확인
git status

# 2. 모든 파일 추가
git add content/ assets/

# 3. 커밋
git commit -m "feat(phase1-day2): PPT 콘텐츠 추출 완료

- 3개 PPT 파일 텍스트 콘텐츠 추출
- 이미지 30개 이상 추출 및 분류
- 콘텐츠 문서 3개 작성:
  * ORGANIZATION_INFO.md (조직 소개)
  * ACTIVITIES.md (활동 내역)
  * ACHIEVEMENTS.md (실적 및 성과)

Phase 1 Day 2: 100% 완료
다음: Phase 1 Day 3 - 데이터베이스 스키마 설계"

# 4. 푸시 (선택)
git push origin main
```

- [ ] Git 상태 확인
- [ ] 모든 파일 커밋
- [ ] 커밋 메시지 작성
- [ ] (선택) 원격 푸시

---

### 6단계: 문서 업데이트 (10분)

```bash
# TODAY_TODO.md 업데이트
# PROJECT_ROADMAP_2025.md 업데이트
# Phase 1 Day 2 완료 표시

git add TODAY_TODO.md PROJECT_ROADMAP_2025.md
git commit -m "docs(phase1-day2): 프로젝트 문서 업데이트"
```

- [ ] TODAY_TODO.md 업데이트
- [ ] PROJECT_ROADMAP_2025.md 업데이트
- [ ] Phase 1 Day 2 완료 표시
- [ ] Git 커밋

---

### 7단계: 완료 보고서 작성 (10분)

```bash
# PHASE1_DAY2_COMPLETE.md 작성
cat > PHASE1_DAY2_COMPLETE.md << 'EOF'
# Phase 1 Day 2 완료 보고서
...
EOF

git add PHASE1_DAY2_COMPLETE.md
git commit -m "docs(phase1-day2): Phase 1 Day 2 완료 보고서"
```

- [ ] 완료 보고서 작성
- [ ] Git 커밋
- [ ] 최종 확인

---

## 📊 예상 산출물

### 콘텐츠 문서 (3개)
1. `/var/www/webapp/kreading/content/ORGANIZATION_INFO.md`
2. `/var/www/webapp/kreading/content/ACTIVITIES.md`
3. `/var/www/webapp/kreading/content/ACHIEVEMENTS.md`

### 이미지 파일 (30개 이상)
- `/var/www/webapp/kreading/assets/images/intro/` (5-10개)
- `/var/www/webapp/kreading/assets/images/activities/` (10-15개)
- `/var/www/webapp/kreading/assets/images/achievements/` (10-15개)

### 추가 문서 (1개)
- `/var/www/webapp/kreading/assets/IMAGE_LIST.md` (이미지 목록)

### Git 커밋
- 메인 작업 커밋 1회
- 문서 업데이트 커밋 1회
- 완료 보고서 커밋 1회
- **총 3회**

---

## ⏰ 예상 소요 시간

| 단계 | 작업 | 시간 |
|------|------|------|
| 준비 | 백업, 상태 확인 | 10분 |
| 1 | PPT 파일 확인 | 5분 |
| 2 | PPT 콘텐츠 추출 | 2시간 |
| 3 | 이미지 정리 | 1시간 |
| 4 | 문서 작성 | 30분 |
| 5 | Git 커밋 | 15분 |
| 6 | 문서 업데이트 | 10분 |
| 7 | 완료 보고서 | 10분 |
| **총 예상 시간** | | **3시간 20분 ~ 4시간** |

---

## 🎯 성공 기준

### 필수 항목 (100% 달성 필요)
- [ ] PPT 3개 모두 분석 완료
- [ ] 콘텐츠 문서 3개 작성
- [ ] 이미지 30개 이상 추출
- [ ] Git 커밋 3회 완료
- [ ] 문서 업데이트 완료

### 보너스 항목 (선택)
- [ ] 이미지 최적화 완료
- [ ] 이미지 목록 문서 작성
- [ ] 콘텐츠 검토 및 보완

---

## 💡 팁 및 주의사항

### 작업 팁
1. **PPT 추출 시**: 슬라이드 순서대로 체계적으로 정리
2. **이미지 파일명**: `category_NNN.ext` 형식 사용 (예: intro_001.jpg)
3. **텍스트 정리**: Markdown 형식으로 작성하여 나중에 웹사이트에 쉽게 적용
4. **백업**: 중요한 단계마다 Git 커밋

### 주의사항
- ⚠️ PPT 파일 크기가 크므로 (최대 22MB) 처리 시간 고려
- ⚠️ 이미지 용량 확인 (웹 최적화 필요 여부)
- ⚠️ 저작권 확인 (필요시 이미지 출처 명시)
- ⚠️ Git 커밋 시 대용량 파일 주의

---

## 📞 문제 발생 시

### PPT 파일을 열 수 없는 경우
```bash
# LibreOffice 설치 (CentOS)
sudo yum install -y libreoffice

# PPT를 PDF로 변환
libreoffice --headless --convert-to pdf docs/*.pptx --outdir /tmp/

# 또는 온라인 변환 도구 사용
```

### Python 라이브러리 설치 오류
```bash
# pip 업그레이드
pip install --upgrade pip

# 가상환경 사용 권장
python3 -m venv venv
source venv/bin/activate
pip install python-pptx pillow
```

### Git 커밋 용량 초과
```bash
# 대용량 파일은 Git LFS 사용 고려
# 또는 이미지 압축 후 커밋
```

---

## 🚀 작업 시작하기

### 준비되셨나요?

**작업 시작 명령어**:
```bash
cd /var/www/webapp/kreading
./backup.sh
cat TOMORROW_TODO.md
# 이 문서를 참고하며 단계별로 진행하세요!
```

---

## 📈 진행 상황 추적

**시작 시간**: ___:___  
**종료 시간**: ___:___  
**실제 소요**: ___ 시간  

**Phase 1 진행률**:
- Day 1: ✅ 100%
- Day 2: ⏳ 0% → ___% (작업 중)
- Day 3: ⏳ 0%
- Day 4: ⏳ 0%
- Day 5: ⏳ 0%

---

**내일(2025-12-29) 화이팅! 🚀**

*문서 작성일: 2025-12-28 20:40 KST*  
*작성자: AI 개발 어시스턴트*  
*상태: Phase 1 Day 2 준비 완료*
