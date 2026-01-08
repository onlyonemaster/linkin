# 서버 사양 정보

## 📋 개요
이 문서는 현재 서버의 하드웨어 및 소프트웨어 사양을 정리한 문서입니다.

**문서 생성일**: 2025-12-14

---

## 🖥️ 운영체제 정보

- **OS 이름**: Rocky Linux
- **버전**: 9.7 (Blue Onyx)
- **커널**: Linux 6.14.3-x86_64-linode168
- **아키텍처**: x86_64 (64-bit)
- **플랫폼**: RHEL 계열 (Red Hat Enterprise Linux)
- **지원 종료**: 2032-05-31

---

## 💻 CPU 사양

- **프로세서**: AMD EPYC 7713 64-Core Processor
- **물리 코어 수**: 4 코어
- **소켓 수**: 1
- **스레드/코어**: 1 (Hyper-Threading 비활성화)
- **총 CPU 수**: 4
- **클럭 속도**: 3999.99 MHz (BogoMIPS)
- **가상화 유형**: KVM (Full Virtualization)

### CPU 캐시
- **L1d 캐시**: 256 KiB (4 instances)
- **L1i 캐시**: 256 KiB (4 instances)
- **L2 캐시**: 2 MiB (4 instances)
- **L3 캐시**: 64 MiB (4 instances)

### 지원 기능
- SSE, SSE2, SSE4.1, SSE4.2, SSSE3
- AVX, AVX2
- AES-NI (하드웨어 암호화)
- SHA-NI
- RDRAND (하드웨어 난수 생성기)
- Virtualization Extensions

---

## 🧠 메모리 사양

- **총 메모리**: 7.7 GiB (약 8GB)
- **사용 중**: 3.6 GiB
- **여유 메모리**: 462 MiB
- **버퍼/캐시**: 4.2 GiB
- **사용 가능**: 4.1 GiB
- **스왑 메모리**: 511 MiB
  - 사용 중: 51 MiB
  - 여유: 460 MiB

---

## 💾 디스크 사양

- **파일시스템**: /dev/root
- **총 용량**: 157 GB
- **사용 중**: 39 GB (26%)
- **여유 공간**: 111 GB
- **마운트 포인트**: /

### 주요 특징
- Overlay 파일시스템 사용 (Docker 컨테이너 환경)
- 다수의 Docker overlay2 마운트 확인됨

---

## 🛠️ 개발 도구 버전

### 프로그래밍 언어 & 런타임
- **Python**: 3.9.23
- **Node.js**: v23.11.0
- **npm**: 10.9.2

### 버전 관리
- **Git**: 2.47.3

---

## 🐳 컨테이너 환경

- **컨테이너화**: Docker 사용 확인
- **스토리지 드라이버**: overlay2
- 다수의 Docker 컨테이너가 실행 중

---

## 🔒 보안 기능

### CPU 취약점 완화
- ✅ Meltdown: 영향 없음
- ✅ Spectre v1: 완화됨 (usercopy/swapgs barriers)
- ✅ Spectre v2: 완화됨 (Retpolines, IBPB, IBRS_FW)
- ⚠️ Spec rstack overflow: 취약 (Safe RET, 마이크로코드 없음)
- ✅ L1tf, MDS, MMIO stale data: 영향 없음

---

## 📊 시스템 특성

### 장점
1. **최신 CPU**: AMD EPYC 7713 (Zen 3 아키텍처) - 고성능 서버급 프로세서
2. **충분한 메모리**: 8GB RAM으로 중소규모 애플리케이션 실행 가능
3. **넉넉한 디스크**: 157GB 스토리지 (74% 여유)
4. **최신 개발 도구**: Python 3.9, Node.js v23, Git 2.47
5. **컨테이너 지원**: Docker 환경 구성됨
6. **안정적인 OS**: Rocky Linux 9.7 (RHEL 클론, 장기 지원)

### 권장 사용 사례
- 웹 애플리케이션 개발 및 호스팅
- API 서버 운영
- 마이크로서비스 아키텍처 (Docker 기반)
- CI/CD 파이프라인
- 중소규모 데이터베이스 서버
- Node.js/Python 기반 애플리케이션

### 주의사항
- 메모리 집약적인 작업 시 스왑 사용 모니터링 필요
- 4코어로 대규모 병렬 처리에는 제한적
- CPU 취약점 일부 존재 (정기 커널 업데이트 권장)

---

## 📝 추가 정보

### 하이퍼바이저
- **유형**: KVM (Kernel-based Virtual Machine)
- **공급자**: Linode (추정)

### NUMA 구성
- **NUMA 노드**: 1개
- **CPU 할당**: 모든 CPU가 NUMA node0에 할당

---

**문서 작성**: GenSpark AI Developer  
**마지막 업데이트**: 2025-12-14
