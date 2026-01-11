#!/bin/bash

# AI Pin & Fit Browser - 배포 패키지 생성 스크립트

echo "=== AI Pin & Fit Browser - Deployment Package Creator ==="
echo ""

# 변수 설정
VERSION="1.0.0"
PACKAGE_NAME="ai-pin-fit-browser-${VERSION}"
OUTPUT_DIR="deploy"
BROWSER_DIR="."

# 출력 디렉토리 생성
mkdir -p ${OUTPUT_DIR}

echo "1. 소스 코드 패키징..."
tar -czf ${OUTPUT_DIR}/${PACKAGE_NAME}-source.tar.gz \
  --exclude='node_modules' \
  --exclude='dist' \
  --exclude='deploy' \
  --exclude='.git' \
  ${BROWSER_DIR}

echo "✓ Source package created: ${PACKAGE_NAME}-source.tar.gz"
echo ""

echo "2. 설치 가이드 생성..."
cat > ${OUTPUT_DIR}/INSTALL.txt << 'INSTALL_GUIDE'
AI Pin & Fit Browser - 설치 가이드
=====================================

시스템 요구사항
--------------
- Node.js 16.x 이상
- npm 8.x 이상
- 4GB RAM 이상
- 500MB 디스크 공간

설치 방법
---------

1. 소스 코드 압축 해제
   tar -xzf ai-pin-fit-browser-1.0.0-source.tar.gz
   cd ai-pin-fit-browser-1.0.0

2. 의존성 설치
   npm install

3. 개발 모드 실행
   npm run dev

4. 프로덕션 빌드 (선택사항)
   
   Linux:
   npm run build:linux
   
   Windows (Windows 환경에서):
   npm run build:win
   
   macOS (macOS 환경에서):
   npm run build:mac

5. 빌드된 파일은 dist/ 디렉토리에 생성됩니다.

서버 설정
---------
브라우저는 다음 서버와 통신합니다:
- API Server: https://aiweb.kiam.kr

로그인 정보
----------
웹사이트에서 회원가입 후 브라우저에서 로그인하세요.

문제 해결
---------
1. Electron 실행 오류
   - Display 환경 변수 확인
   - X11 포워딩 설정 확인

2. 빌드 오류
   - Node.js 버전 확인
   - npm 캐시 삭제: npm cache clean --force
   - node_modules 재설치: rm -rf node_modules && npm install

3. API 연결 오류
   - 네트워크 연결 확인
   - 방화벽 설정 확인
   - 서버 상태 확인: https://aiweb.kiam.kr

지원
----
이메일: support@aiweb.kiam.kr
웹사이트: https://aiweb.kiam.kr

INSTALL_GUIDE

echo "✓ Installation guide created"
echo ""

echo "3. 릴리스 노트 생성..."
cat > ${OUTPUT_DIR}/RELEASE_NOTES.txt << 'RELEASE'
AI Pin & Fit Browser v1.0.0 - Release Notes
============================================

릴리스 날짜: 2026-01-12

주요 기능
--------

✅ Chromium 기반 웹 브라우저
   - 빠르고 안정적인 브라우징
   - Chrome 100% 호환
   - 주소창, 뒤로/앞으로, 새로고침, 홈 버튼

✅ AI 채팅
   - DeepSeek AI 연동
   - 실시간 대화형 어시스턴트
   - 현재 페이지 컨텍스트 인식

✅ FIT 매칭 (적합성 기반 추천)
   - 4가지 매칭 타입 (콘텐츠/도구/솔루션/일반)
   - 신뢰도 점수 제공
   - 개인화된 추천

✅ PIN 매칭 (정확성 기반 검색)
   - 정확한 키워드 매칭
   - 타이밍 정확도 및 타겟 정밀도
   - 3가지 매칭 타입 × 3가지 타겟 타입

✅ 사용자 프로필 관리
   - JWT 기반 인증
   - 프로필 정보 표시
   - 사용량 통계 (AI 상호작용, FIT/PIN 매칭, 방문 사이트)

✅ 현대적인 UI/UX
   - 그라데이션 디자인
   - 반응형 레이아웃
   - 사이드바 토글

기술 스택
---------
- Electron 28.0
- Chromium Engine
- Node.js
- JavaScript (Vanilla)
- HTML5/CSS3
- PHP 8.0 Backend
- MariaDB
- DeepSeek AI API

알려진 제한사항
--------------
- 현재 버전은 단일 탭만 지원 (다음 버전에서 멀티 탭 추가 예정)
- 북마크 기능은 다음 버전에서 추가 예정
- 확장 프로그램 지원은 추후 추가 예정

다음 버전 계획 (v1.1.0)
----------------------
- 멀티 탭 지원
- 북마크 관리
- 히스토리 관리
- 다운로드 관리
- 확장 프로그램 기본 지원

버그 리포트
----------
버그나 기능 요청은 다음으로 연락주세요:
- 이메일: support@aiweb.kiam.kr
- 웹사이트: https://aiweb.kiam.kr

감사합니다!
-----------
AI Pin & Fit Browser를 사용해주셔서 감사합니다.

© 2026 AI Pin & Fit Team
RELEASE

echo "✓ Release notes created"
echo ""

echo "4. 배포 패키지 요약..."
ls -lh ${OUTPUT_DIR}/

echo ""
echo "=== Deployment Package Created ==="
echo "Location: ${OUTPUT_DIR}/"
echo "Files:"
echo "  - ${PACKAGE_NAME}-source.tar.gz (소스 코드)"
echo "  - INSTALL.txt (설치 가이드)"
echo "  - RELEASE_NOTES.txt (릴리스 노트)"
echo ""
echo "다음 단계:"
echo "  1. 사용자에게 ${PACKAGE_NAME}-source.tar.gz 배포"
echo "  2. INSTALL.txt와 RELEASE_NOTES.txt도 함께 제공"
echo "  3. 사용자는 자신의 환경에서 빌드"
echo ""
echo "또는:"
echo "  npm run build:linux  # Linux 빌드 (AppImage, DEB)"
echo "  npm run build:win    # Windows 빌드 (NSIS)"
echo "  npm run build:mac    # macOS 빌드 (DMG)"
