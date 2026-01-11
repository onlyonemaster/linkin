# 개발 시작 가이드

## 🚀 빠른 시작

### 1. 서버 설정 및 데이터베이스 초기화

```bash
# 프로젝트 디렉토리로 이동
cd /var/www/webapp/aiweb

# 설치 스크립트 실행
./install.sh
```

설치 스크립트는 다음 작업을 자동으로 수행합니다:
- 데이터베이스 `aiwebdb` 생성
- 스키마 적용 (테이블 생성 및 초기 데이터 삽입)
- 디렉토리 권한 설정
- Apache 설정 확인

### 2. Apache 가상 호스트 설정 (필요시)

설치 스크립트 실행 시 안내에 따라 `/etc/httpd/conf.d/aiweb.kiam.kr.conf` 파일을 생성하세요.

```bash
# Apache 설정 테스트
apachectl configtest

# Apache 재시작
systemctl restart httpd
```

### 3. API 테스트

#### 사용자 등록 테스트

```bash
curl -X POST https://aiweb.kiam.kr/api/auth/register.php \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "Test1234!",
    "username": "testuser"
  }'
```

#### 로그인 테스트

```bash
curl -X POST https://aiweb.kiam.kr/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "Test1234!"
  }'
```

응답에서 `token`을 저장하세요.

#### AI 채팅 테스트

```bash
TOKEN="your-token-here"

curl -X POST https://aiweb.kiam.kr/api/ai/chat.php \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "prompt": "안녕하세요. 브라우저 사용 방법을 알려주세요.",
    "context": {
      "currentPage": "https://example.com"
    }
  }'
```

---

## 🖥️ 브라우저 소프트웨어 개발

### 기술 스택

- **플랫폼**: Electron.js
- **UI 프레임워크**: React + TypeScript
- **스타일링**: TailwindCSS
- **상태 관리**: Zustand 또는 Redux
- **API 통신**: Axios
- **로컬 DB**: SQLite, IndexedDB

### 개발 환경 설정

```bash
# 브라우저 디렉토리 생성
cd /var/www/webapp/aiweb
mkdir -p browser
cd browser

# package.json 생성
cat > package.json << 'EOF'
{
  "name": "pin-fit-browser",
  "version": "1.0.0",
  "description": "AI Pin & Fit Browser - Digital Assistant Browser",
  "main": "dist/main/index.js",
  "scripts": {
    "dev": "concurrently \"npm run dev:main\" \"npm run dev:renderer\"",
    "dev:main": "webpack --config webpack.main.config.js --watch",
    "dev:renderer": "webpack serve --config webpack.renderer.config.js",
    "build": "npm run build:main && npm run build:renderer",
    "build:main": "webpack --config webpack.main.config.js --mode production",
    "build:renderer": "webpack --config webpack.renderer.config.js --mode production",
    "build:win": "electron-builder --win",
    "build:mac": "electron-builder --mac",
    "start": "electron ."
  },
  "author": "AI Pin & Fit Team",
  "license": "MIT",
  "dependencies": {
    "electron": "^28.0.0",
    "react": "^18.2.0",
    "react-dom": "^18.2.0",
    "axios": "^1.6.0",
    "sqlite3": "^5.1.6"
  },
  "devDependencies": {
    "@types/node": "^20.10.0",
    "@types/react": "^18.2.0",
    "@types/react-dom": "^18.2.0",
    "typescript": "^5.3.0",
    "webpack": "^5.89.0",
    "webpack-cli": "^5.1.4",
    "webpack-dev-server": "^4.15.1",
    "electron-builder": "^24.9.0",
    "concurrently": "^8.2.2",
    "ts-loader": "^9.5.1"
  }
}
EOF

# 의존성 설치
npm install
```

### 프로젝트 구조 생성

```bash
# 디렉토리 생성
mkdir -p src/{main,renderer,services,utils}
mkdir -p src/renderer/{pages,components,stores}
mkdir -p resources/icons/{win,mac}

# TypeScript 설정
cat > tsconfig.json << 'EOF'
{
  "compilerOptions": {
    "target": "ES2020",
    "module": "commonjs",
    "lib": ["ES2020", "DOM"],
    "jsx": "react",
    "strict": true,
    "esModuleInterop": true,
    "skipLibCheck": true,
    "forceConsistentCasingInFileNames": true,
    "resolveJsonModule": true,
    "outDir": "./dist",
    "rootDir": "./src"
  },
  "include": ["src/**/*"],
  "exclude": ["node_modules", "dist"]
}
EOF
```

### 메인 프로세스 구현 예시

```typescript
// src/main/index.ts
import { app, BrowserWindow } from 'electron';
import * as path from 'path';

let mainWindow: BrowserWindow | null = null;

function createWindow() {
  mainWindow = new BrowserWindow({
    width: 1200,
    height: 800,
    webPreferences: {
      nodeIntegration: true,
      contextIsolation: false,
      preload: path.join(__dirname, 'preload.js')
    }
  });

  if (process.env.NODE_ENV === 'development') {
    mainWindow.loadURL('http://localhost:8080');
  } else {
    mainWindow.loadFile(path.join(__dirname, '../renderer/index.html'));
  }

  mainWindow.on('closed', () => {
    mainWindow = null;
  });
}

app.on('ready', createWindow);

app.on('window-all-closed', () => {
  if (process.platform !== 'darwin') {
    app.quit();
  }
});

app.on('activate', () => {
  if (mainWindow === null) {
    createWindow();
  }
});
```

### API 서비스 구현 예시

```typescript
// src/services/api-service.ts
import axios, { AxiosInstance } from 'axios';

class APIService {
  private api: AxiosInstance;
  private token: string | null = null;

  constructor() {
    this.api = axios.create({
      baseURL: 'https://aiweb.kiam.kr/api',
      timeout: 30000,
      headers: {
        'Content-Type': 'application/json'
      }
    });

    // 요청 인터셉터
    this.api.interceptors.request.use(config => {
      if (this.token) {
        config.headers.Authorization = `Bearer ${this.token}`;
      }
      return config;
    });
  }

  setToken(token: string) {
    this.token = token;
  }

  // 인증
  async register(email: string, password: string, username?: string) {
    const response = await this.api.post('/auth/register.php', {
      email,
      password,
      username
    });
    return response.data;
  }

  async login(email: string, password: string) {
    const response = await this.api.post('/auth/login.php', {
      email,
      password
    });
    
    if (response.data.success) {
      this.setToken(response.data.data.token);
    }
    
    return response.data;
  }

  // AI 채팅
  async chat(prompt: string, context: any = {}) {
    const response = await this.api.post('/ai/chat.php', {
      prompt,
      context
    });
    return response.data;
  }
}

export default new APIService();
```

---

## 📝 개발 워크플로우

### Phase 1: 기반 구축 (현재)
- [x] 프로젝트 구조 설계
- [x] 데이터베이스 스키마 생성
- [x] 기본 API 구현 (인증, AI Gateway)
- [x] 홈페이지 생성
- [ ] Electron 브라우저 기본 틀
- [ ] API 연동 테스트

### Phase 2: 핵심 기능
- [ ] 대시보드 UI
- [ ] AI 채팅 인터페이스
- [ ] FIT & PIN 매칭 엔진
- [ ] 로컬 데이터 금고
- [ ] 프로젝트 단위 관리

### Phase 3: 고급 기능
- [ ] 음성 입력
- [ ] 자동화 스크립트
- [ ] 콘텐츠 필터링
- [ ] 통계 및 분석

### Phase 4: 테스트 & 배포
- [ ] 단위 테스트
- [ ] 통합 테스트
- [ ] 베타 테스트
- [ ] 정식 출시

---

## 🔧 유용한 명령어

### 데이터베이스

```bash
# MySQL 접속
mysql -u root -p aiwebdb

# 특정 테이블 확인
mysql -u root -p -e "SELECT * FROM aiwebdb.users LIMIT 10;"

# 스키마 재적용 (주의: 기존 데이터 삭제)
mysql -u root -p aiwebdb < sql/schema.sql
```

### Apache

```bash
# 로그 확인
tail -f /var/log/httpd/aiweb_error.log
tail -f /var/log/httpd/aiweb_access.log

# 설정 테스트
apachectl configtest

# 재시작
systemctl restart httpd
```

### 애플리케이션 로그

```bash
# 애플리케이션 로그 확인
tail -f /var/log/aiweb/app_$(date +%Y-%m-%d).log
```

---

## 🐛 트러블슈팅

### API 호출 시 CORS 에러
- `includes/config.php`의 `CORS_ALLOWED_ORIGINS` 확인
- 개발 환경에서는 `http://localhost:3000` 추가

### JWT 토큰 만료
- 토큰은 24시간 유효
- Refresh 토큰을 사용하여 갱신
- 필요시 `JWT_EXPIRY` 설정 조정

### DeepSeek API 오류
- API 키 확인: `DEEPSEEK_API_KEY`
- Rate Limit 확인
- 로그 확인: `/var/log/aiweb/app_*.log`

---

## 📚 추가 문서

- [상세 개발 설계서](./AI_PIN_FIT_BROWSER_DETAILED_DESIGN.md)
- [API 레퍼런스](./docs/api-reference.md) (작성 예정)
- [아키텍처 가이드](./docs/architecture.md) (작성 예정)

---

**다음 단계**: Electron 브라우저 기본 틀 구현하기
