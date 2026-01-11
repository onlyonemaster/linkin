/**
 * AI Pin & Fit Browser - Main Script
 */

// DOM 요소
const addressBar = document.getElementById('address-bar');
const btnBack = document.getElementById('btn-back');
const btnForward = document.getElementById('btn-forward');
const btnReload = document.getElementById('btn-reload');
const btnHome = document.getElementById('btn-home');
const btnBookmark = document.getElementById('btn-bookmark');
const btnBookmarks = document.getElementById('btn-bookmarks');
const btnSidebar = document.getElementById('btn-sidebar');
const btnProfile = document.getElementById('btn-profile');
const profileModal = document.getElementById('profile-modal');
const bookmarksModal = document.getElementById('bookmarks-modal');
const btnCloseProfile = document.getElementById('btn-close-profile');
const btnCloseBookmarks = document.getElementById('btn-close-bookmarks');
const btnLogin = document.getElementById('btn-login');
const loginEmail = document.getElementById('login-email');
const loginPassword = document.getElementById('login-password');
const fitStatus = document.getElementById('fit-status');
const pinStatus = document.getElementById('pin-status');
const aiStatus = document.getElementById('ai-status');

// 상태
let currentUrl = '';
let canGoBack = false;
let canGoForward = false;

/**
 * 초기화
 */
async function init() {
  console.log('Initializing AI Pin & Fit Browser...');

  // 이벤트 리스너 등록
  setupEventListeners();

  // 네비게이션 이벤트 리스너
  window.electronAPI.onNavigationChanged((data) => {
    currentUrl = data.url;
    canGoBack = data.canGoBack;
    canGoForward = data.canGoForward;
    updateUI();
  });

  // 초기 URL 로드
  updateCurrentUrl();

  // 로그인 상태 확인
  checkAuthStatus();
}

/**
 * 이벤트 리스너 설정
 */
function setupEventListeners() {
  // 주소창 Enter
  addressBar.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      const url = addressBar.value.trim();
      if (url) {
        window.electronAPI.loadUrl(url);
      }
    }
  });

  // 내비게이션 버튼
  btnBack.addEventListener('click', () => {
    window.electronAPI.goBack();
  });

  btnForward.addEventListener('click', () => {
    window.electronAPI.goForward();
  });

  btnReload.addEventListener('click', () => {
    window.electronAPI.reload();
  });

  btnHome.addEventListener('click', () => {
    window.electronAPI.goHome();
  });

  // 사이드바 토글
  btnSidebar.addEventListener('click', () => {
    window.electronAPI.toggleSidebar();
  });

  // 북마크 추가
  btnBookmark.addEventListener('click', async () => {
    await addCurrentPageToBookmarks();
  });

  // 북마크 관리
  btnBookmarks.addEventListener('click', () => {
    openBookmarksModal();
  });

  btnCloseBookmarks.addEventListener('click', () => {
    closeBookmarksModal();
  });

  // 프로필 모달
  btnProfile.addEventListener('click', () => {
    openProfileModal();
  });

  btnCloseProfile.addEventListener('click', () => {
    closeProfileModal();
  });

  // 모달 외부 클릭 시 닫기
  profileModal.addEventListener('click', (e) => {
    if (e.target === profileModal) {
      closeProfileModal();
    }
  });

  bookmarksModal.addEventListener('click', (e) => {
    if (e.target === bookmarksModal) {
      closeBookmarksModal();
    }
  });

  // 로그인 버튼
  btnLogin.addEventListener('click', async () => {
    await handleLogin();
  });

  // 로그인 폼 Enter
  loginPassword.addEventListener('keypress', async (e) => {
    if (e.key === 'Enter') {
      await handleLogin();
    }
  });
}

/**
 * UI 업데이트
 */
function updateUI() {
  // 주소창 업데이트
  addressBar.value = currentUrl;

  // 내비게이션 버튼 상태
  btnBack.disabled = !canGoBack;
  btnForward.disabled = !canGoForward;
}

/**
 * 현재 URL 가져오기
 */
async function updateCurrentUrl() {
  currentUrl = await window.electronAPI.getCurrentUrl();
  addressBar.value = currentUrl;
}

/**
 * 인증 상태 확인
 */
async function checkAuthStatus() {
  if (window.apiClient && window.apiClient.isAuthenticated()) {
    aiStatus.textContent = 'AI 활성화';
    aiStatus.classList.add('active');
  } else {
    aiStatus.textContent = 'AI 준비됨';
    aiStatus.classList.remove('active');
  }
}

/**
 * 현재 페이지를 북마크에 추가
 */
async function addCurrentPageToBookmarks() {
  const url = await window.electronAPI.getCurrentUrl();
  const title = await window.electronAPI.getPageTitle();

  if (!url || url === 'about:blank') {
    alert('북마크할 페이지가 없습니다.');
    return;
  }

  const result = await window.electronAPI.addBookmark({
    url: url,
    title: title || url,
    favicon: null
  });

  if (result.success) {
    alert('북마크에 추가되었습니다!');
  } else {
    alert(result.error || '북마크 추가 실패');
  }
}

/**
 * 북마크 모달 열기
 */
async function openBookmarksModal() {
  await loadBookmarks();
  bookmarksModal.classList.remove('hidden');
}

/**
 * 북마크 모달 닫기
 */
function closeBookmarksModal() {
  bookmarksModal.classList.add('hidden');
}

/**
 * 북마크 로드
 */
async function loadBookmarks() {
  const bookmarks = await window.electronAPI.getBookmarks();
  const bookmarksList = document.getElementById('bookmarks-list');

  if (bookmarks.length === 0) {
    bookmarksList.innerHTML = '<p class="text-center text-muted">북마크가 없습니다.</p>';
    return;
  }

  let html = '<div class="bookmarks-container">';
  
  bookmarks.forEach(bookmark => {
    html += `
      <div class="bookmark-item" data-url="${escapeHtml(bookmark.url)}">
        <div class="bookmark-info">
          <div class="bookmark-title">${escapeHtml(bookmark.title)}</div>
          <div class="bookmark-url">${escapeHtml(bookmark.url)}</div>
        </div>
        <div class="bookmark-actions">
          <button class="bookmark-btn" onclick="openBookmark('${escapeHtml(bookmark.url)}')">열기</button>
          <button class="bookmark-btn bookmark-btn-delete" onclick="deleteBookmark(${bookmark.id})">삭제</button>
        </div>
      </div>
    `;
  });

  html += '</div>';
  bookmarksList.innerHTML = html;
}

/**
 * 북마크 열기
 */
function openBookmark(url) {
  window.electronAPI.loadUrl(url);
  closeBookmarksModal();
}

/**
 * 북마크 삭제
 */
async function deleteBookmark(id) {
  if (!confirm('이 북마크를 삭제하시겠습니까?')) {
    return;
  }

  const result = await window.electronAPI.deleteBookmark(id);
  
  if (result.success) {
    await loadBookmarks();
  } else {
    alert('북마크 삭제 실패');
  }
}

/**
 * HTML 이스케이프
 */
function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

/**
 * 프로필 모달 열기
 */
async function openProfileModal() {
  if (window.apiClient && window.apiClient.isAuthenticated()) {
    // 로그인된 경우 - 프로필 표시
    await loadProfile();
  } else {
    // 로그인되지 않은 경우 - 로그인 폼 표시
    showLoginForm();
  }
  
  profileModal.classList.remove('hidden');
}

/**
 * 프로필 모달 닫기
 */
function closeProfileModal() {
  profileModal.classList.add('hidden');
}

/**
 * 로그인 폼 표시
 */
function showLoginForm() {
  const profileContent = document.getElementById('profile-content');
  profileContent.innerHTML = `
    <p class="text-center text-muted">로그인이 필요합니다.</p>
    <div class="login-form">
      <input type="email" id="login-email" placeholder="이메일" class="form-input">
      <input type="password" id="login-password" placeholder="비밀번호" class="form-input">
      <button id="btn-login" class="btn btn-primary">로그인</button>
    </div>
  `;

  // 이벤트 리스너 재등록
  const newBtnLogin = document.getElementById('btn-login');
  const newLoginPassword = document.getElementById('login-password');
  
  newBtnLogin.addEventListener('click', async () => {
    await handleLogin();
  });

  newLoginPassword.addEventListener('keypress', async (e) => {
    if (e.key === 'Enter') {
      await handleLogin();
    }
  });
}

/**
 * 로그인 처리
 */
async function handleLogin() {
  const email = document.getElementById('login-email').value.trim();
  const password = document.getElementById('login-password').value;

  if (!email || !password) {
    alert('이메일과 비밀번호를 입력해주세요.');
    return;
  }

  try {
    const result = await window.apiClient.login(email, password);
    console.log('Login successful:', result);
    
    // 로그인 성공
    alert('로그인 성공!');
    await checkAuthStatus();
    await loadProfile();
  } catch (error) {
    console.error('Login error:', error);
    alert('로그인 실패: ' + error.message);
  }
}

/**
 * 프로필 로드
 */
async function loadProfile() {
  try {
    const response = await window.apiClient.getProfile();
    
    if (response.success) {
      displayProfile(response.data);
    }
  } catch (error) {
    console.error('Failed to load profile:', error);
    alert('프로필 로드 실패: ' + error.message);
  }
}

/**
 * 프로필 표시
 */
function displayProfile(profile) {
  const profileContent = document.getElementById('profile-content');
  
  const stats = profile.usage_statistics || {};
  
  profileContent.innerHTML = `
    <div class="profile-info">
      <div class="profile-field">
        <div class="profile-label">이메일</div>
        <div class="profile-value">${profile.email}</div>
      </div>
      <div class="profile-field">
        <div class="profile-label">사용자명</div>
        <div class="profile-value">${profile.username || '미설정'}</div>
      </div>
      <div class="profile-field">
        <div class="profile-label">상태</div>
        <div class="profile-value">${profile.status === 'active' ? '활성' : profile.status}</div>
      </div>
    </div>

    <div class="profile-stats">
      <div class="stat-card">
        <div class="stat-value">${stats.total_ai_interactions || 0}</div>
        <div class="stat-label">AI 상호작용</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">${stats.total_fit_matches || 0}</div>
        <div class="stat-label">FIT 매칭</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">${stats.total_pin_matches || 0}</div>
        <div class="stat-label">PIN 매칭</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">${stats.total_sites_visited || 0}</div>
        <div class="stat-label">방문 사이트</div>
      </div>
    </div>

    <div style="margin-top: 20px;">
      <button id="btn-logout" class="btn btn-primary" style="width: 100%;">로그아웃</button>
    </div>
  `;

  // 로그아웃 버튼 이벤트
  const btnLogout = document.getElementById('btn-logout');
  btnLogout.addEventListener('click', async () => {
    await window.apiClient.logout();
    await checkAuthStatus();
    closeProfileModal();
    alert('로그아웃되었습니다.');
  });
}

// 페이지 로드 시 초기화
document.addEventListener('DOMContentLoaded', init);

console.log('Main script loaded');
