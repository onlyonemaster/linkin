# KeyMaster - AI 기반 스마트 한영 변환

## 개요

KeyMaster는 Windows에서 한영 변환 실수를 즉시 고쳐주는 스마트 변환 프로그램입니다.

## 주요 기능

- **한영 자동 변환**: Ctrl+Space 단축키로 즉시 변환
- **AI 기반 감지**: 입력 패턴을 학습하여 자동 감지
- **클라우드 동기화**: 웹 서버와 연동하여 사용량 추적
- **시스템 트레이 상주**: 백그라운드에서 항상 실행

## 설치 방법

1. KeyMaster_Setup.exe 다운로드
2. 실행하여 설치
3. 프로그램 시작
4. 로그인 (웹사이트에서 회원가입 필요)

## 사용 방법

1. 변환하려는 텍스트를 선택하여 복사 (Ctrl+C)
2. Ctrl+Space 누르기
3. 변환된 텍스트가 클립보드에 저장됨
4. Ctrl+V로 붙여넣기

## 개발 환경 설정

### 요구사항

- Python 3.9 이상
- Windows 10 이상

### 설치



### 실행



### 빌드



## 프로젝트 구조



## 기술 스택

- **GUI**: PyQt6
- **키보드 후킹**: pynput
- **클립보드**: pyperclip
- **HTTP 통신**: requests
- **빌드**: PyInstaller

## API 엔드포인트

- 베이스 URL: https://keyon.kiam.kr/api/v1
- 로그인: POST /auth/login
- 사용자 정보: GET /users/me
- 사용 통계: GET /users/stats
- 사용 로그: POST /users/log-usage

## 라이선스

Copyright (c) 2026 KeyMaster Team

## 지원

- 웹사이트: https://keyon.kiam.kr
- 이메일: support@kiam.kr
