/**
 * K-AIBA Platform - AI Chatbot
 * AI 챗봇 프론트엔드
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */

(function() {
    'use strict';
    
    // 챗봇 상태
    // 기본적으로 닫힌 상태, 사용자가 명시적으로 열어야만 열림
    let chatbotOpen = localStorage.getItem('chatbot_open') === 'true';
    let sessionId = localStorage.getItem('chatbot_session_id') || null;
    let currentPage = 'home';
    
    // 현재 페이지 감지
    const detectCurrentPage = () => {
        const path = window.location.pathname;
        if (path.includes('/policy')) return 'policy';
        if (path.includes('/business')) return 'business';
        if (path.includes('/member')) return 'member';
        if (path.includes('/ceo-club')) return 'ceo-club';
        return 'home';
    };
    
    currentPage = detectCurrentPage();
    
    // 챗봇 UI 생성
    const createChatbotUI = () => {
        const container = document.getElementById('ai-chatbot-container');
        if (!container) return;
        
        container.innerHTML = `
            <!-- Chatbot Button -->
            <button id="chatbot-toggle-btn" class="chatbot-toggle-btn">
                <i class="bi bi-robot"></i>
                <span class="badge">✨</span>
            </button>
            
            <!-- Chatbot Window -->
            <div id="chatbot-window" class="chatbot-window">
                <div class="chatbot-header">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-robot me-2"></i>
                        <div>
                            <strong>AI 어시스턴트</strong>
                            <small class="d-block text-white-50">무엇을 도와드릴까요?</small>
                        </div>
                    </div>
                    <button id="chatbot-close-btn" class="btn-close btn-close-white"></button>
                </div>
                
                <div id="chatbot-messages" class="chatbot-messages">
                    <div class="message assistant">
                        <div class="message-content">
                            <strong>AI 어시스턴트</strong>
                            <p>안녕하세요! 한국AI비즈협회 AI 어시스턴트입니다. 😊<br>무엇을 도와드릴까요?</p>
                        </div>
                    </div>
                </div>
                
                <div id="chatbot-suggestions" class="chatbot-suggestions"></div>
                
                <div class="chatbot-input">
                    <input type="text" 
                           id="chatbot-input-field" 
                           class="form-control" 
                           placeholder="메시지를 입력하세요..."
                           autocomplete="off">
                    <button id="chatbot-send-btn" class="btn btn-primary">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </div>
        `;
        
        // 스타일 추가
        addChatbotStyles();
        
        // 이벤트 리스너
        attachEventListeners();
        
        // 추천 질문 로드
        loadSuggestions();
    };
    
    // 스타일 추가
    const addChatbotStyles = () => {
        if (document.getElementById('chatbot-styles')) return;
        
        const style = document.createElement('style');
        style.id = 'chatbot-styles';
        style.textContent = `
            .chatbot-toggle-btn {
                position: fixed;
                bottom: 30px;
                right: 30px;
                width: 60px;
                height: 60px;
                border-radius: 50%;
                background: linear-gradient(135deg, #0066CC, #00D4FF);
                border: none;
                color: white;
                font-size: 24px;
                box-shadow: 0 5px 20px rgba(0, 102, 204, 0.4);
                cursor: pointer;
                transition: all 0.3s;
                z-index: 10000;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .chatbot-toggle-btn:hover {
                transform: scale(1.1);
                box-shadow: 0 8px 30px rgba(0, 102, 204, 0.6);
            }
            
            .chatbot-toggle-btn .badge {
                position: absolute;
                top: -5px;
                right: -5px;
                background: #FF5252;
                font-size: 12px;
                padding: 2px 6px;
                border-radius: 10px;
            }
            
            .chatbot-window {
                position: fixed;
                bottom: 100px;
                right: 30px;
                width: 400px;
                height: 600px;
                background: white;
                border-radius: 15px;
                box-shadow: 0 10px 50px rgba(0, 0, 0, 0.3);
                display: none;
                flex-direction: column;
                z-index: 10001;
                animation: slideUp 0.3s ease-out;
            }
            
            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .chatbot-window.open {
                display: flex;
            }
            
            .chatbot-header {
                background: linear-gradient(135deg, #0066CC, #00D4FF);
                color: white;
                padding: 15px 20px;
                border-radius: 15px 15px 0 0;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .chatbot-messages {
                flex: 1;
                overflow-y: auto;
                padding: 20px;
                background: #f8f9fa;
            }
            
            .message {
                margin-bottom: 15px;
                animation: fadeIn 0.3s;
            }
            
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .message-content {
                padding: 12px 15px;
                border-radius: 10px;
                max-width: 80%;
                word-wrap: break-word;
            }
            
            .message.user .message-content {
                background: #0066CC;
                color: white;
                margin-left: auto;
                text-align: right;
            }
            
            .message.assistant .message-content {
                background: white;
                border: 1px solid #e0e0e0;
            }
            
            .message.assistant strong {
                color: #0066CC;
                font-size: 0.9em;
                display: block;
                margin-bottom: 5px;
            }
            
            .message.loading .message-content {
                background: white;
                border: 1px solid #e0e0e0;
                padding: 15px;
            }
            
            .loading-dots {
                display: inline-flex;
                gap: 5px;
            }
            
            .loading-dots span {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: #0066CC;
                animation: bounce 1.4s infinite ease-in-out both;
            }
            
            .loading-dots span:nth-child(1) { animation-delay: -0.32s; }
            .loading-dots span:nth-child(2) { animation-delay: -0.16s; }
            
            @keyframes bounce {
                0%, 80%, 100% { transform: scale(0); }
                40% { transform: scale(1); }
            }
            
            .chatbot-suggestions {
                padding: 10px 20px;
                background: white;
                border-top: 1px solid #e0e0e0;
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }
            
            .suggestion-btn {
                font-size: 0.85em;
                padding: 5px 12px;
                border-radius: 15px;
                border: 1px solid #0066CC;
                background: white;
                color: #0066CC;
                cursor: pointer;
                transition: all 0.2s;
            }
            
            .suggestion-btn:hover {
                background: #0066CC;
                color: white;
            }
            
            .chatbot-input {
                display: flex;
                gap: 10px;
                padding: 15px 20px;
                background: white;
                border-radius: 0 0 15px 15px;
                border-top: 1px solid #e0e0e0;
            }
            
            .chatbot-input input {
                flex: 1;
                border: 1px solid #ddd;
                border-radius: 25px;
                padding: 10px 20px;
            }
            
            .chatbot-input input:focus {
                outline: none;
                border-color: #0066CC;
                box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
            }
            
            .chatbot-input button {
                width: 45px;
                height: 45px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            @media (max-width: 768px) {
                .chatbot-window {
                    width: calc(100vw - 40px);
                    height: 500px;
                    max-height: 70vh;
                    right: 20px;
                    bottom: 90px;
                    z-index: 9999;
                }
                
                .chatbot-toggle-btn {
                    right: 20px;
                    bottom: 20px;
                    width: 50px;
                    height: 50px;
                    font-size: 20px;
                    z-index: 9998;
                }
            }
        `;
        
        document.head.appendChild(style);
    };
    
    // 이벤트 리스너
    const attachEventListeners = () => {
        const toggleBtn = document.getElementById('chatbot-toggle-btn');
        const closeBtn = document.getElementById('chatbot-close-btn');
        const sendBtn = document.getElementById('chatbot-send-btn');
        const inputField = document.getElementById('chatbot-input-field');
        
        toggleBtn?.addEventListener('click', toggleChatbot);
        closeBtn?.addEventListener('click', toggleChatbot);
        sendBtn?.addEventListener('click', sendMessage);
        inputField?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });
    };
    
    // 챗봇 토글
    const toggleChatbot = () => {
        chatbotOpen = !chatbotOpen;
        const window = document.getElementById('chatbot-window');
        const toggleBtn = document.getElementById('chatbot-toggle-btn');
        
        if (chatbotOpen) {
            window.classList.add('open');
            toggleBtn.style.display = 'none';
            // 열 때는 localStorage에 'open' 상태 저장
            localStorage.setItem('chatbot_open', 'true');
        } else {
            window.classList.remove('open');
            toggleBtn.style.display = 'flex';
            // 닫을 때는 localStorage에서 'open' 상태 제거
            localStorage.removeItem('chatbot_open');
        }
    };
    
    // 메시지 전송
    const sendMessage = async () => {
        const inputField = document.getElementById('chatbot-input-field');
        const message = inputField.value.trim();
        
        if (!message) return;
        
        // 사용자 메시지 표시
        addMessage('user', message);
        inputField.value = '';
        
        // 로딩 표시
        addLoadingMessage();
        
        try {
            const response = await fetch('/api/ai/chatbot', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    message: message,
                    session_id: sessionId || '',
                    page: currentPage,
                })
            });
            
            const data = await response.json();
            
            // 로딩 제거
            removeLoadingMessage();
            
            if (data.success) {
                // 세션 ID 저장
                if (data.session_id) {
                    sessionId = data.session_id;
                    localStorage.setItem('chatbot_session_id', sessionId);
                }
                
                // AI 응답 표시
                addMessage('assistant', data.message);
                
                // 추천 질문 업데이트
                if (data.suggestions) {
                    updateSuggestions(data.suggestions);
                }
            } else {
                addMessage('assistant', '죄송합니다. 오류가 발생했습니다. 잠시 후 다시 시도해주세요.');
            }
            
        } catch (error) {
            console.error('Chatbot error:', error);
            removeLoadingMessage();
            addMessage('assistant', '네트워크 오류가 발생했습니다. 인터넷 연결을 확인해주세요.');
        }
    };
    
    // 메시지 추가
    const addMessage = (role, content) => {
        const messagesDiv = document.getElementById('chatbot-messages');
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${role}`;
        
        if (role === 'assistant') {
            messageDiv.innerHTML = `
                <div class="message-content">
                    <strong>AI 어시스턴트</strong>
                    <p>${content.replace(/\n/g, '<br>')}</p>
                </div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="message-content">
                    ${content.replace(/\n/g, '<br>')}
                </div>
            `;
        }
        
        messagesDiv.appendChild(messageDiv);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    };
    
    // 로딩 메시지 추가
    const addLoadingMessage = () => {
        const messagesDiv = document.getElementById('chatbot-messages');
        const loadingDiv = document.createElement('div');
        loadingDiv.className = 'message loading';
        loadingDiv.id = 'loading-message';
        loadingDiv.innerHTML = `
            <div class="message-content">
                <div class="loading-dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        `;
        messagesDiv.appendChild(loadingDiv);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    };
    
    // 로딩 메시지 제거
    const removeLoadingMessage = () => {
        const loadingMsg = document.getElementById('loading-message');
        if (loadingMsg) {
            loadingMsg.remove();
        }
    };
    
    // 추천 질문 로드
    const loadSuggestions = () => {
        const suggestions = {
            home: [
                '한국AI비즈협회는 어떤 일을 하나요?',
                '회원가입 방법을 알려주세요.',
                'AI 사업을 시작하려면 어떻게 해야 하나요?',
            ],
            policy: [
                '정책사업 신청 자격이 어떻게 되나요?',
                '지원금은 얼마나 받을 수 있나요?',
                '신청 마감일은 언제인가요?',
            ],
            business: [
                '프로젝트를 등록하려면 어떻게 하나요?',
                '개발자 매칭은 어떻게 진행되나요?',
                '수수료는 얼마인가요?',
            ],
        };
        
        updateSuggestions(suggestions[currentPage] || suggestions.home);
    };
    
    // 추천 질문 업데이트
    const updateSuggestions = (suggestions) => {
        const suggestionsDiv = document.getElementById('chatbot-suggestions');
        suggestionsDiv.innerHTML = '';
        
        suggestions.slice(0, 3).forEach(suggestion => {
            const btn = document.createElement('button');
            btn.className = 'suggestion-btn';
            btn.textContent = suggestion;
            btn.onclick = () => {
                document.getElementById('chatbot-input-field').value = suggestion;
                sendMessage();
            };
            suggestionsDiv.appendChild(btn);
        });
    };
    
    // 초기화
    document.addEventListener('DOMContentLoaded', () => {
        createChatbotUI();
        
        // 초기 상태 설정
        const window = document.getElementById('chatbot-window');
        const toggleBtn = document.getElementById('chatbot-toggle-btn');
        
        if (chatbotOpen) {
            // 사용자가 이전에 열었던 경우
            window?.classList.add('open');
            if (toggleBtn) toggleBtn.style.display = 'none';
        } else {
            // 기본적으로 닫힌 상태 (버튼만 표시)
            window?.classList.remove('open');
            if (toggleBtn) toggleBtn.style.display = 'flex';
        }
    });
    
})();
