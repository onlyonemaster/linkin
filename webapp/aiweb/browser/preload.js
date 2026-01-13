const { contextBridge, ipcRenderer } = require('electron');

/**
 * Preload 스크립트
 * 렌더러 프로세스에 안전한 API 노출
 */

// API를 window 객체에 노출
contextBridge.exposeInMainWorld('electronAPI', {
  // 브라우저 내비게이션
  loadUrl: (url) => ipcRenderer.send('load-url', url),
  goBack: () => ipcRenderer.send('go-back'),
  goForward: () => ipcRenderer.send('go-forward'),
  reload: () => ipcRenderer.send('reload'),
  goHome: () => ipcRenderer.send('go-home'),
  
  // 정보 가져오기
  getCurrentUrl: () => ipcRenderer.invoke('get-current-url'),
  getPageTitle: () => ipcRenderer.invoke('get-page-title'),
  getServerUrl: () => ipcRenderer.invoke('get-server-url'),
  
  // 설정
  saveSetting: (key, value) => ipcRenderer.invoke('save-setting', key, value),
  getSetting: (key, defaultValue) => ipcRenderer.invoke('get-setting', key, defaultValue),
  
  // 북마크
  addBookmark: (bookmark) => ipcRenderer.invoke('add-bookmark', bookmark),
  getBookmarks: () => ipcRenderer.invoke('get-bookmarks'),
  deleteBookmark: (id) => ipcRenderer.invoke('delete-bookmark', id),
  
  // UI 제어
  toggleSidebar: () => ipcRenderer.send('toggle-sidebar'),
  
  // 이벤트 리스너
  onNavigationChanged: (callback) => {
    ipcRenderer.on('navigation-changed', (event, data) => callback(data));
  },
  
  // 이벤트 리스너 제거
  removeNavigationListener: () => {
    ipcRenderer.removeAllListeners('navigation-changed');
  }
});

console.log('Preload script loaded - electronAPI exposed');
