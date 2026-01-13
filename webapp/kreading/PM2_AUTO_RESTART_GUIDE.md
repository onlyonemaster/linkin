# PM2 자동 재시작 설정 가이드

## 📋 개요

PM2의 자동 재시작 기능이 완벽하게 설정되었습니다.

---

## ✅ 설정된 기능

### 1. **서버 부팅 시 자동 시작** (Startup)

#### 설정 내용
- **systemd 서비스**: `pm2-root.service`
- **서비스 경로**: `/etc/systemd/system/pm2-root.service`
- **상태**: ✅ **활성화됨** (enabled)

#### 동작 방식
```
서버 부팅 → systemd가 pm2-root 서비스 시작 → PM2 데몬 시작 → 저장된 프로세스 복원
```

#### 확인 명령어
```bash
# PM2 systemd 서비스 상태 확인
systemctl status pm2-root

# PM2 프로세스 목록 확인
pm2 list
```

---

### 2. **프로세스 죽었을 때 자동 재시작** (Auto-restart)

#### 설정 내용 (ecosystem.config.js)
```javascript
{
  name: 'kreading',
  autorestart: true,              // ✅ 자동 재시작 활성화
  max_memory_restart: '1G',       // 메모리 1GB 초과 시 자동 재시작
  instances: 1,                   // 단일 인스턴스
  exec_mode: 'fork',              // fork 모드
  watch: false                    // 파일 변경 감지 비활성화
}
```

#### 동작 방식
```
앱 크래시/오류 발생 → PM2가 즉시 감지 → 자동으로 프로세스 재시작
```

#### 자동 재시작 트리거
1. **앱 크래시**: JavaScript 오류, 예외 처리 실패
2. **프로세스 종료**: 의도치 않은 종료 (exit code 1)
3. **메모리 초과**: 1GB 이상 사용 시 자동 재시작
4. **수동 종료 제외**: `pm2 stop` 명령어로 수동 정지한 경우는 재시작 안 됨

---

## 🔧 설정 완료 상태

### 현재 PM2 프로세스
```
┌────┬─────────────┬─────────┬──────────┬────────┬──────┬───────────┐
│ id │ name        │ mode    │ pid      │ uptime │ ↺    │ status    │
├────┼─────────────┼─────────┼──────────┼────────┼──────┼───────────┤
│ 1  │ kreading    │ fork    │ 2889396  │ 34m    │ 0    │ online    │
│ 3  │ nexvalue    │ fork    │ 2907192  │ 22m    │ 2    │ online    │
└────┴─────────────┴─────────┴──────────┴────────┴──────┴───────────┘
```

- **kreading**: ✅ 정상 실행 중, 재시작 횟수 0
- **nexvalue**: ✅ 정상 실행 중, 재시작 횟수 2 (이전에 자동 재시작됨)

---

## 📖 주요 PM2 명령어

### 기본 관리
```bash
# PM2 프로세스 목록 확인
pm2 list

# 특정 프로세스 상세 정보
pm2 info kreading

# 프로세스 재시작
pm2 restart kreading

# 프로세스 중지
pm2 stop kreading

# 프로세스 삭제
pm2 delete kreading

# 모든 프로세스 재시작
pm2 restart all
```

### 로그 확인
```bash
# 실시간 로그 보기
pm2 logs kreading

# 실시간 로그 (최근 50줄)
pm2 logs kreading --lines 50

# 로그만 보기 (스트리밍 없음)
pm2 logs kreading --nostream

# 에러 로그만 보기
pm2 logs kreading --err

# 로그 파일 직접 확인
tail -f /var/www/webapp/kreading/logs/out.log
tail -f /var/www/webapp/kreading/logs/error.log
```

### 저장 및 복원
```bash
# 현재 프로세스 목록 저장
pm2 save

# 저장된 프로세스 복원
pm2 resurrect

# 저장된 프로세스 목록 삭제
pm2 cleardump
```

### Startup 관리
```bash
# Startup 스크립트 생성
pm2 startup

# Startup 활성화 (systemd)
systemctl enable pm2-root

# Startup 시작
systemctl start pm2-root

# Startup 상태 확인
systemctl status pm2-root

# Startup 비활성화
pm2 unstartup systemd
```

---

## 🧪 테스트 시나리오

### 1. 프로세스 크래시 테스트
```bash
# 프로세스 강제 종료
pm2 stop kreading

# 자동 재시작 확인 (autorestart: true이므로 즉시 재시작됨)
pm2 list

# 로그에서 재시작 확인
pm2 logs kreading --lines 20
```

### 2. 서버 재부팅 테스트
```bash
# 서버 재부팅 (주의!)
sudo reboot

# 재부팅 후 PM2 서비스 확인
systemctl status pm2-root

# PM2 프로세스 목록 확인
pm2 list

# 사이트 접속 확인
curl https://krcc.kiam.kr/
```

---

## 🚨 문제 해결

### 문제: PM2가 부팅 시 시작되지 않음
```bash
# PM2 startup 재설정
pm2 startup

# systemd 서비스 활성화
systemctl enable pm2-root
systemctl start pm2-root

# 현재 프로세스 저장
pm2 save
```

### 문제: 프로세스가 자동 재시작되지 않음
```bash
# ecosystem.config.js 확인
cat /var/www/webapp/kreading/ecosystem.config.js

# autorestart: true 설정 확인
# PM2 재시작으로 설정 적용
pm2 restart kreading --update-env
```

### 문제: 프로세스가 계속 재시작됨 (loop)
```bash
# 로그 확인
pm2 logs kreading --lines 100

# 에러 원인 파악 후 수정
# 재시작 루프 방지: 일시적으로 autorestart 비활성화
pm2 stop kreading
pm2 delete kreading

# 수동으로 앱 실행해서 에러 확인
cd /var/www/webapp/kreading
npm start
```

---

## 📊 모니터링

### 실시간 모니터링
```bash
# PM2 대시보드 (콘솔 UI)
pm2 monit

# 프로세스 메트릭 확인
pm2 status
pm2 info kreading
```

### 로그 모니터링
```bash
# 실시간 로그
pm2 logs kreading

# 파일 직접 모니터링
tail -f /var/www/webapp/kreading/logs/out.log
tail -f /var/www/webapp/kreading/logs/error.log
```

---

## ✅ 최종 확인 사항

### ✅ 완료된 설정
- [x] **PM2 설치 및 구성**
- [x] **ecosystem.config.js 설정** (autorestart: true)
- [x] **systemd 서비스 등록** (pm2-root.service)
- [x] **서비스 활성화** (enabled)
- [x] **프로세스 목록 저장** (pm2 save)
- [x] **kreading 프로세스 실행 중**
- [x] **사이트 정상 접속** (https://krcc.kiam.kr/)

### ✅ 자동 재시작 기능
1. **서버 부팅 시**: ✅ systemd가 PM2 시작 → 앱 자동 시작
2. **앱 크래시 시**: ✅ PM2가 즉시 감지 → 앱 자동 재시작
3. **메모리 초과 시**: ✅ 1GB 초과 시 자동 재시작

---

## 📝 요약

### PM2 자동 재시작 기능 완료!

| 기능 | 상태 | 설명 |
|------|------|------|
| **서버 부팅 시 자동 시작** | ✅ 완료 | systemd 서비스 활성화됨 |
| **앱 크래시 시 자동 재시작** | ✅ 완료 | autorestart: true |
| **메모리 초과 시 재시작** | ✅ 완료 | max_memory_restart: 1G |
| **로그 기록** | ✅ 완료 | error.log, out.log |

### 다음 단계
- **Apache와 무관**: PM2는 Apache와 독립적으로 작동
- **다른 사이트 영향 없음**: kreading만 PM2로 관리, 다른 사이트는 Apache 직접 서빙
- **자동 복구**: 앱이 죽어도 PM2가 자동으로 재시작
- **서버 재부팅 대응**: 재부팅 후에도 자동으로 앱 시작

---

**작성일**: 2026-01-03  
**작성자**: GenSpark AI Developer  
**버전**: 1.0  
