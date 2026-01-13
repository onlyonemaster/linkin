/**
 * AI Sidebar Script
 */

// DOM 요소
const tabs = document.querySelectorAll('.tab');
const tabContents = document.querySelectorAll('.tab-content');
const chatInput = document.getElementById('chat-input');
const btnSendChat = document.getElementById('btn-send-chat');
const chatMessages = document.getElementById('chat-messages');
const fitQuery = document.getElementById('fit-query');
const fitType = document.getElementById('fit-type');
const btnFitMatch = document.getElementById('btn-fit-match');
const fitResults = document.getElementById('fit-results');
const pinQuery = document.getElementById('pin-query');
const pinMatchType = document.getElementById('pin-match-type');
const pinTargetType = document.getElementById('pin-target-type');
const btnPinMatch = document.getElementById('btn-pin-match');
const pinResults = document.getElementById('pin-results');

/**
 * 초기화
 */
function init() {
  console.log('Sidebar initialized');
  
  setupEventListeners();
}

/**
 * 이벤트 리스너 설정
 */
function setupEventListeners() {
  // 탭 전환
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const tabName = tab.dataset.tab;
      switchTab(tabName);
    });
  });

  // AI 채팅 전송
  btnSendChat.addEventListener('click', sendChatMessage);
  
  chatInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      sendChatMessage();
    }
  });

  // FIT 매칭
  btnFitMatch.addEventListener('click', performFitMatching);
  
  fitQuery.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      performFitMatching();
    }
  });

  // PIN 매칭
  btnPinMatch.addEventListener('click', performPinMatching);
  
  pinQuery.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      performPinMatching();
    }
  });
}

/**
 * 탭 전환
 */
function switchTab(tabName) {
  // 모든 탭 비활성화
  tabs.forEach(t => t.classList.remove('active'));
  tabContents.forEach(c => c.classList.remove('active'));

  // 선택된 탭 활성화
  document.querySelector(`.tab[data-tab="${tabName}"]`).classList.add('active');
  document.getElementById(`tab-${tabName}`).classList.add('active');
}

/**
 * AI 채팅 메시지 전송
 */
async function sendChatMessage() {
  const message = chatInput.value.trim();
  
  if (!message) return;

  // 인증 확인
  if (!window.apiClient || !window.apiClient.isAuthenticated()) {
    alert('AI 채팅을 사용하려면 먼저 로그인해주세요.');
    return;
  }

  // 환영 메시지 제거
  const welcomeMessage = chatMessages.querySelector('.welcome-message');
  if (welcomeMessage) {
    welcomeMessage.remove();
  }

  // 사용자 메시지 추가
  addMessage('user', message);
  
  // 입력 필드 초기화
  chatInput.value = '';
  
  // 전송 버튼 비활성화
  btnSendChat.disabled = true;

  try {
    // AI 응답 요청
    const response = await window.apiClient.chat(message, {
      current_page: await window.electronAPI.getCurrentUrl()
    });

    if (response.success) {
      // AI 응답 메시지 추가
      addMessage('ai', response.data.content);
    } else {
      throw new Error(response.error || 'AI 응답 실패');
    }
  } catch (error) {
    console.error('Chat error:', error);
    addMessage('ai', '죄송합니다. 오류가 발생했습니다: ' + error.message);
  } finally {
    btnSendChat.disabled = false;
    chatInput.focus();
  }
}

/**
 * 메시지 추가
 */
function addMessage(type, content) {
  const messageEl = document.createElement('div');
  messageEl.className = `message ${type}`;
  
  const now = new Date();
  const timeStr = `${now.getHours()}:${String(now.getMinutes()).padStart(2, '0')}`;
  
  messageEl.innerHTML = `
    <div class="message-bubble">${escapeHtml(content)}</div>
    <div class="message-time">${timeStr}</div>
  `;
  
  chatMessages.appendChild(messageEl);
  
  // 스크롤을 최하단으로
  chatMessages.scrollTop = chatMessages.scrollHeight;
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
 * FIT 매칭 수행
 */
async function performFitMatching() {
  const query = fitQuery.value.trim();
  const matchType = fitType.value;
  
  if (!query) {
    alert('검색어를 입력해주세요.');
    return;
  }

  // 인증 확인
  if (!window.apiClient || !window.apiClient.isAuthenticated()) {
    alert('FIT 매칭을 사용하려면 먼저 로그인해주세요.');
    return;
  }

  btnFitMatch.disabled = true;
  fitResults.innerHTML = '<div class="loading">매칭 중...</div>';

  try {
    const response = await window.apiClient.fitMatching(query, matchType, {
      current_page: await window.electronAPI.getCurrentUrl()
    });

    if (response.success) {
      displayFitResults(response.data);
    } else {
      throw new Error(response.error || 'FIT 매칭 실패');
    }
  } catch (error) {
    console.error('FIT matching error:', error);
    fitResults.innerHTML = `<p class="text-muted text-center">오류가 발생했습니다: ${error.message}</p>`;
  } finally {
    btnFitMatch.disabled = false;
  }
}

/**
 * FIT 결과 표시
 */
function displayFitResults(data) {
  const suggestions = data.suggestions || [];
  const score = data.confidence_score;
  const explanation = data.explanation;

  if (suggestions.length === 0) {
    fitResults.innerHTML = '<p class="text-muted text-center">매칭 결과가 없습니다.</p>';
    return;
  }

  let html = `
    <div class="result-header" style="margin-bottom: 15px; padding: 12px; background: #f0f7ff; border-radius: 8px;">
      <div style="font-size: 13px; color: #667eea; font-weight: 600; margin-bottom: 5px;">
        신뢰도: ${score}%
      </div>
      <div style="font-size: 12px; color: #666;">
        ${escapeHtml(explanation)}
      </div>
    </div>
  `;

  suggestions.forEach(suggestion => {
    const relevance = Math.round((suggestion.relevance || 0.5) * 100);
    
    html += `
      <div class="result-card">
        <div class="result-title">${escapeHtml(suggestion.title)}</div>
        <div class="result-description">${escapeHtml(suggestion.description)}</div>
        <div class="result-meta">
          <span class="result-type">${escapeHtml(suggestion.type)}</span>
          <span class="result-score">${relevance}%</span>
        </div>
      </div>
    `;
  });

  fitResults.innerHTML = html;
}

/**
 * PIN 매칭 수행
 */
async function performPinMatching() {
  const query = pinQuery.value.trim();
  const matchType = pinMatchType.value;
  const targetType = pinTargetType.value;
  
  if (!query) {
    alert('검색어를 입력해주세요.');
    return;
  }

  // 인증 확인
  if (!window.apiClient || !window.apiClient.isAuthenticated()) {
    alert('PIN 매칭을 사용하려면 먼저 로그인해주세요.');
    return;
  }

  btnPinMatch.disabled = true;
  pinResults.innerHTML = '<div class="loading">매칭 중...</div>';

  try {
    const response = await window.apiClient.pinMatching(query, matchType, targetType, {
      current_page: await window.electronAPI.getCurrentUrl()
    });

    if (response.success) {
      displayPinResults(response.data);
    } else {
      throw new Error(response.error || 'PIN 매칭 실패');
    }
  } catch (error) {
    console.error('PIN matching error:', error);
    pinResults.innerHTML = `<p class="text-muted text-center">오류가 발생했습니다: ${error.message}</p>`;
  } finally {
    btnPinMatch.disabled = false;
  }
}

/**
 * PIN 결과 표시
 */
function displayPinResults(data) {
  const results = data.results || [];
  const pinScore = data.pin_score;
  const timingAccuracy = data.timing_accuracy;
  const targetPrecision = data.target_precision;
  const explanation = data.explanation;

  if (results.length === 0) {
    pinResults.innerHTML = '<p class="text-muted text-center">매칭 결과가 없습니다.</p>';
    return;
  }

  let html = `
    <div class="result-header" style="margin-bottom: 15px; padding: 12px; background: #f9f0ff; border-radius: 8px;">
      <div style="font-size: 13px; color: #7b1fa2; font-weight: 600; margin-bottom: 8px;">
        PIN 점수: ${pinScore}% | 타이밍: ${timingAccuracy}% | 정밀도: ${targetPrecision}%
      </div>
      <div style="font-size: 12px; color: #666;">
        ${escapeHtml(explanation)}
      </div>
    </div>
  `;

  results.forEach(result => {
    const precision = Math.round((result.precision || 0.5) * 100);
    
    html += `
      <div class="result-card">
        <div class="result-title">${escapeHtml(result.title)}</div>
        <div class="result-description">${escapeHtml(result.description)}</div>
        <div class="result-meta">
          <span class="result-type">${escapeHtml(result.type)}</span>
          <span class="result-score">${precision}%</span>
        </div>
      </div>
    `;
  });

  pinResults.innerHTML = html;
}

// 페이지 로드 시 초기화
document.addEventListener('DOMContentLoaded', init);

console.log('Sidebar script loaded');
