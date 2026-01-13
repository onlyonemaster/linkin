# 푸터 이메일 변경 완료 보고서

## 📅 작업 일시
- **완료 시간**: 2026-01-03 23:15 KST
- **담당**: GenSpark AI Developer

## ✅ 완료된 변경사항

### 이메일 주소 변경
**변경 전**: `contact@krcc.kiam.kr`  
**변경 후**: `1pagebook@naver.com`

## 🔧 변경 위치

### 1. 데이터베이스
**테이블**: `settings`
```sql
UPDATE settings 
SET setting_value = '1pagebook@naver.com' 
WHERE setting_key = 'contact_email';
```

**확인**:
```sql
SELECT setting_key, setting_value 
FROM settings 
WHERE setting_key = 'contact_email';

-- Result:
-- contact_email | 1pagebook@naver.com
```

### 2. 설정 파일 (Fallback 값)
**파일**: `/app/lib/config/site.ts`

변경된 3개 위치:
- Line 60: `email: contactEmail?.setting_value || '1pagebook@naver.com'`
- Line 77: `email: '1pagebook@naver.com'` (에러 처리)
- Line 93: `email: '1pagebook@naver.com'` (정적 설정)

## 📝 수정 파일 목록

| 파일 경로 | 변경 내용 | 라인 번호 |
|----------|---------|----------|
| `kreadingdb.settings` (DB) | 이메일 업데이트 | - |
| `/app/lib/config/site.ts` | Fallback 이메일 3곳 | 60, 77, 93 |

## 🌐 배포 정보

### 빌드 상태
- ✅ 빌드 성공
- 소요 시간: ~24초

### PM2 프로세스 상태
```
kreading
├── PID: 3131883
├── 메모리: 46.5 MB
├── 상태: online
└── Restart: 11회
```

### Git 커밋
- **커밋 해시**: e117bda9
- **커밋 메시지**: `feat: Update footer email to 1pagebook@naver.com`
- **변경 통계**: 2 files changed, 14 insertions(+), 9 deletions(-)

## 🔍 변경 확인

### 푸터에서 표시되는 위치
```html
<!-- 푸터 연락처 섹션 -->
<p>
  <span class="font-medium text-gray-300">이메일:</span>
  <a href="mailto:1pagebook@naver.com" class="hover:text-white transition-colors">
    1pagebook@naver.com
  </a>
</p>
```

### 실시간 사이트 확인
```bash
curl -s https://krcc.kiam.kr/ | grep -o "mailto:[^\"]*"
# Output: mailto:1pagebook@naver.com
```

✅ **확인 완료**: 라이브 사이트에서 새 이메일 주소가 정상적으로 표시됨

## 🔗 확인 URL

모든 페이지의 푸터에서 새 이메일 확인 가능:
- 메인: https://krcc.kiam.kr/
- 기관소개: https://krcc.kiam.kr/about
- 프로그램: https://krcc.kiam.kr/programs
- 참여방법: https://krcc.kiam.kr/participation
- 문의하기: https://krcc.kiam.kr/contact
- FAQ: https://krcc.kiam.kr/faq
- 사이트맵: https://krcc.kiam.kr/sitemap

## 📊 전체 연락처 정보 (현재 상태)

### 푸터에 표시되는 정보
- **조직명**: (사)국민독서인지문화원
- **부제**: 문화체육관광부 산하법인
- **주소**: 서울시 송파구 양재대로 60길 3-17
- **전화**: 031-764-1883
- **이메일**: 1pagebook@naver.com ✅ (변경됨)
- **사업자등록번호**: 140-82-03053

## 💡 기술 상세

### 데이터 흐름
```
1. Database Query (settings.contact_email)
   ↓
2. site.ts (getSettingsFromDB)
   ↓
3. Footer.tsx (Server Component)
   ↓
4. FooterClient.tsx (Client Component)
   ↓
5. Browser (Rendered mailto: link)
```

### 캐싱 정보
- **TTL**: 1분 (60,000ms)
- **캐시 키**: `contact_email`
- **새 값 반영**: PM2 재시작 후 즉시 반영됨

## ✅ 최종 상태

모든 변경사항이 완료되었으며, 라이브 사이트에서 정상적으로 **1pagebook@naver.com** 이메일이 표시되고 있습니다.

---

**작성자**: GenSpark AI Developer  
**최종 업데이트**: 2026-01-03 23:15 KST  
**커밋**: e117bda9
