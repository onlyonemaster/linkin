const { app, BrowserWindow, BrowserView, ipcMain, session } = require('electron');
const path = require('path');
const Store = require('electron-store');

// 설정 저장소
const store = new Store();

// 전역 변수
let mainWindow = null;
let browserView = null;
let sidebarView = null;

// 서버 설정
const SERVER_URL = 'https://aiweb.kiam.kr';

/**
 * 메인 윈도우 생성
 */
function createMainWindow() {
  mainWindow = new BrowserWindow({
    width: 1400,
    height: 900,
    minWidth: 1000,
    minHeight: 600,
    title: 'AI Pin & Fit Browser',
    webPreferences: {
      preload: path.join(__dirname, 'preload.js'),
      nodeIntegration: false,
      contextIsolation: true,
      webSecurity: true,
      sandbox: false
    },
    frame: true,
    show: false
  });

  // 메인 페이지 로드
  mainWindow.loadFile(path.join(__dirname, 'renderer', 'index.html'));

  // 윈도우가 준비되면 표시
  mainWindow.once('ready-to-show', () => {
    mainWindow.show();
  });

  // 브라우저 뷰 생성
  createBrowserView();

  // 개발 도구 (개발 모드에서만)
  if (process.argv.includes('--dev')) {
    mainWindow.webContents.openDevTools();
  }

  // 윈도우 닫기 이벤트
  mainWindow.on('closed', () => {
    mainWindow = null;
    browserView = null;
    sidebarView = null;
  });
}

/**
 * 브라우저 뷰 생성 (Chromium 엔진)
 */
function createBrowserView() {
  // 사이드바 뷰 (AI 채팅, FIT/PIN 매칭)
  sidebarView = new BrowserView({
    webPreferences: {
      preload: path.join(__dirname, 'preload.js'),
      nodeIntegration: false,
      contextIsolation: true
    }
  });

  mainWindow.addBrowserView(sidebarView);
  
  // 사이드바 크기 설정 (오른쪽 300px)
  const { width, height } = mainWindow.getContentBounds();
  sidebarView.setBounds({
    x: width - 350,
    y: 80,
    width: 350,
    height: height - 80
  });

  sidebarView.setAutoResize({
    width: false,
    height: true,
    horizontal: false,
    vertical: true
  });

  // 사이드바 페이지 로드
  sidebarView.webContents.loadFile(path.join(__dirname, 'renderer', 'sidebar.html'));

  // 메인 브라우저 뷰
  browserView = new BrowserView({
    webPreferences: {
      preload: path.join(__dirname, 'preload.js'),
      nodeIntegration: false,
      contextIsolation: true,
      webSecurity: true,
      partition: 'persist:browser'
    }
  });

  mainWindow.addBrowserView(browserView);

  // 브라우저 뷰 크기 설정
  updateBrowserViewBounds();

  // 홈페이지 로드 (AI Pin & Fit 사이트)
  const homepage = store.get('homepage', SERVER_URL);
  browserView.webContents.loadURL(homepage);

  // 윈도우 리사이즈 이벤트
  mainWindow.on('resize', updateBrowserViewBounds);
}

/**
 * 브라우저 뷰 크기 업데이트
 */
function updateBrowserViewBounds() {
  if (!browserView || !mainWindow) return;

  const { width, height } = mainWindow.getContentBounds();
  
  browserView.setBounds({
    x: 0,
    y: 80, // 상단 툴바 공간
    width: width - 350, // 사이드바 제외
    height: height - 80
  });

  browserView.setAutoResize({
    width: true,
    height: true
  });

  // 사이드바 위치도 업데이트
  if (sidebarView) {
    sidebarView.setBounds({
      x: width - 350,
      y: 80,
      width: 350,
      height: height - 80
    });
  }
}

/**
 * 앱 준비 완료
 */
app.whenReady().then(() => {
  // 세션 설정
  session.defaultSession.webRequest.onBeforeSendHeaders((details, callback) => {
    details.requestHeaders['User-Agent'] = 'AI Pin & Fit Browser/1.0.0 (Chromium)';
    callback({ requestHeaders: details.requestHeaders });
  });

  createMainWindow();

  app.on('activate', () => {
    if (BrowserWindow.getAllWindows().length === 0) {
      createMainWindow();
    }
  });
});

/**
 * 모든 윈도우가 닫힐 때
 */
app.on('window-all-closed', () => {
  if (process.platform !== 'darwin') {
    app.quit();
  }
});

// ===========================================
// IPC 통신 핸들러
// ===========================================

/**
 * URL 로드
 */
ipcMain.on('load-url', (event, url) => {
  if (browserView) {
    // URL 검증 및 보정
    let targetUrl = url.trim();
    
    if (!targetUrl.startsWith('http://') && !targetUrl.startsWith('https://')) {
      // 프로토콜이 없으면 검색 또는 URL로 처리
      if (targetUrl.includes('.') && !targetUrl.includes(' ')) {
        targetUrl = 'https://' + targetUrl;
      } else {
        // 검색어로 처리 (OnlyOne 검색)
        targetUrl = `https://onlyone.com/search?q=${encodeURIComponent(targetUrl)}`;
      }
    }

    browserView.webContents.loadURL(targetUrl);
  }
});

/**
 * 뒤로 가기
 */
ipcMain.on('go-back', () => {
  if (browserView && browserView.webContents.canGoBack()) {
    browserView.webContents.goBack();
  }
});

/**
 * 앞으로 가기
 */
ipcMain.on('go-forward', () => {
  if (browserView && browserView.webContents.canGoForward()) {
    browserView.webContents.goForward();
  }
});

/**
 * 새로고침
 */
ipcMain.on('reload', () => {
  if (browserView) {
    browserView.webContents.reload();
  }
});

/**
 * 홈으로 가기
 */
ipcMain.on('go-home', () => {
  if (browserView) {
    const homepage = store.get('homepage', SERVER_URL);
    browserView.webContents.loadURL(homepage);
  }
});

/**
 * 현재 URL 가져오기
 */
ipcMain.handle('get-current-url', () => {
  if (browserView) {
    return browserView.webContents.getURL();
  }
  return '';
});

/**
 * 페이지 제목 가져오기
 */
ipcMain.handle('get-page-title', () => {
  if (browserView) {
    return browserView.webContents.getTitle();
  }
  return '';
});

/**
 * 설정 저장
 */
ipcMain.handle('save-setting', (event, key, value) => {
  store.set(key, value);
  return true;
});

/**
 * 설정 가져오기
 */
ipcMain.handle('get-setting', (event, key, defaultValue) => {
  return store.get(key, defaultValue);
});

/**
 * 서버 URL 가져오기
 */
ipcMain.handle('get-server-url', () => {
  return SERVER_URL;
});

/**
 * 북마크 추가
 */
ipcMain.handle('add-bookmark', async (event, bookmark) => {
  const bookmarks = store.get('bookmarks', []);
  
  // 중복 확인
  const exists = bookmarks.some(b => b.url === bookmark.url);
  if (exists) {
    return { success: false, error: '이미 북마크에 추가된 페이지입니다' };
  }
  
  bookmarks.push({
    ...bookmark,
    id: Date.now(),
    createdAt: new Date().toISOString()
  });
  
  store.set('bookmarks', bookmarks);
  return { success: true, bookmarks };
});

/**
 * 북마크 목록 가져오기
 */
ipcMain.handle('get-bookmarks', () => {
  return store.get('bookmarks', []);
});

/**
 * 북마크 삭제
 */
ipcMain.handle('delete-bookmark', (event, bookmarkId) => {
  const bookmarks = store.get('bookmarks', []);
  const filtered = bookmarks.filter(b => b.id !== bookmarkId);
  store.set('bookmarks', filtered);
  return { success: true, bookmarks: filtered };
});

/**
 * 사이드바 토글
 */
ipcMain.on('toggle-sidebar', () => {
  if (sidebarView) {
    const visible = sidebarView.webContents.isVisible();
    
    if (visible) {
      // 사이드바 숨기기
      sidebarView.setBounds({ x: 0, y: 0, width: 0, height: 0 });
      
      // 브라우저 뷰 확장
      const { width, height } = mainWindow.getContentBounds();
      browserView.setBounds({
        x: 0,
        y: 80,
        width: width,
        height: height - 80
      });
    } else {
      // 사이드바 표시
      updateBrowserViewBounds();
    }
  }
});

// 브라우저 뷰 내비게이션 이벤트
if (browserView) {
  browserView.webContents.on('did-navigate', (event, url) => {
    if (mainWindow) {
      mainWindow.webContents.send('navigation-changed', {
        url: url,
        canGoBack: browserView.webContents.canGoBack(),
        canGoForward: browserView.webContents.canGoForward()
      });
    }
  });

  browserView.webContents.on('did-navigate-in-page', (event, url) => {
    if (mainWindow) {
      mainWindow.webContents.send('navigation-changed', {
        url: url,
        canGoBack: browserView.webContents.canGoBack(),
        canGoForward: browserView.webContents.canGoForward()
      });
    }
  });
}

console.log('AI Pin & Fit Browser - Main Process Started');
console.log('Server URL:', SERVER_URL);
