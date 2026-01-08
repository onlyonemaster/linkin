<!-- AI 챗봇 컴포넌트 -->
<style>
/* AI 챗봇 스타일 */
.ai-chatbot-button {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    z-index: 9999;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* 모바일에서는 버튼 크기 조정 */
@media (max-width: 768px) {
    .ai-chatbot-button {
        bottom: 20px;
        right: 20px;
        width: 56px;
        height: 56px;
        font-size: 22px;
    }
}

.ai-chatbot-button:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

.ai-chatbot-button.active {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

.ai-chatbot-window {
    position: fixed;
    bottom: 100px;
    right: 30px;
    width: 380px;
    height: 550px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    display: none;
    flex-direction: column;
    z-index: 10000;
    overflow: hidden;
}

.ai-chatbot-window.active {
    display: flex;
    animation: slideUp 0.3s ease;
}

/* 모바일에서는 전체 화면으로 */
@media (max-width: 768px) {
    .ai-chatbot-window {
        bottom: 0;
        right: 0;
        left: 0;
        width: 100%;
        height: 100%;
        max-height: 100vh;
        border-radius: 0;
    }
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

.chatbot-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.chatbot-header-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.chatbot-avatar {
    width: 40px;
    height: 40px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.chatbot-title h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}

.chatbot-title p {
    margin: 0;
    font-size: 12px;
    opacity: 0.9;
}

.chatbot-close {
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    opacity: 0.8;
    transition: opacity 0.3s;
}

.chatbot-close:hover {
    opacity: 1;
}

.chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    background: #f8f9fa;
}

.chatbot-message {
    margin-bottom: 16px;
    display: flex;
    gap: 10px;
}

.chatbot-message.user {
    flex-direction: row-reverse;
}

.message-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #667eea;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}

.chatbot-message.user .message-avatar {
    background: #28a745;
}

.message-content {
    max-width: 70%;
    padding: 12px 16px;
    border-radius: 16px;
    background: white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    word-wrap: break-word;
}

.chatbot-message.user .message-content {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.message-time {
    font-size: 11px;
    color: #6c757d;
    margin-top: 4px;
}

.chatbot-typing {
    display: none;
    align-items: center;
    gap: 4px;
    padding: 12px 16px;
}

.chatbot-typing.active {
    display: flex;
}

.typing-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #667eea;
    animation: typing 1.4s infinite;
}

.typing-dot:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-dot:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typing {
    0%, 60%, 100% {
        transform: translateY(0);
    }
    30% {
        transform: translateY(-10px);
    }
}

.chatbot-input-area {
    padding: 16px;
    border-top: 1px solid #dee2e6;
    background: white;
}

.chatbot-input-form {
    display: flex;
    gap: 8px;
}

.chatbot-input {
    flex: 1;
    padding: 12px 16px;
    border: 1px solid #dee2e6;
    border-radius: 24px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s;
}

.chatbot-input:focus {
    border-color: #667eea;
}

.chatbot-send-btn {
    width: 44px;
    height: 44px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    transition: transform 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chatbot-send-btn:hover {
    transform: scale(1.1);
}

.chatbot-send-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>

<!-- AI 챗봇 버튼 -->
<button class="ai-chatbot-button" id="aiChatbotButton" title="AI 챗봇">
    <i class="bi bi-robot"></i>
</button>

<!-- AI 챗봇 창 -->
<div class="ai-chatbot-window" id="aiChatbotWindow">
    <!-- 헤더 -->
    <div class="chatbot-header">
        <div class="chatbot-header-info">
            <div class="chatbot-avatar">
                <i class="bi bi-robot"></i>
            </div>
            <div class="chatbot-title">
                <h3>아리 AI 어시스턴트</h3>
                <p>무엇이든 물어보세요!</p>
            </div>
        </div>
        <button class="chatbot-close" id="chatbotClose">
            <i class="bi bi-x"></i>
        </button>
    </div>
    
    <!-- 메시지 영역 -->
    <div class="chatbot-messages" id="chatbotMessages">
        <div class="chatbot-message">
            <div class="message-avatar">
                <i class="bi bi-robot"></i>
            </div>
            <div class="message-content">
                안녕하세요! 저는 한국AI비즈협회의 AI 어시스턴트 아리입니다. 😊<br><br>
                협회 서비스, 정책사업, 비즈니스 매칭 등에 대해 궁금하신 점이 있으시면 언제든지 물어보세요!
            </div>
        </div>
        
        <!-- 타이핑 인디케이터 -->
        <div class="chatbot-typing" id="chatbotTyping">
            <div class="message-avatar">
                <i class="bi bi-robot"></i>
            </div>
            <div class="message-content">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        </div>
    </div>
    
    <!-- 입력 영역 -->
    <div class="chatbot-input-area">
        <form class="chatbot-input-form" id="chatbotForm">
            <input 
                type="text" 
                class="chatbot-input" 
                id="chatbotInput" 
                placeholder="메시지를 입력하세요..."
                autocomplete="off"
            >
            <button type="submit" class="chatbot-send-btn" id="chatbotSendBtn">
                <i class="bi bi-send-fill"></i>
            </button>
        </form>
    </div>
</div>

<script>
// AI 챗봇 기능
(function() {
    const chatbotButton = document.getElementById('aiChatbotButton');
    const chatbotWindow = document.getElementById('aiChatbotWindow');
    const chatbotClose = document.getElementById('chatbotClose');
    const chatbotForm = document.getElementById('chatbotForm');
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotMessages = document.getElementById('chatbotMessages');
    const chatbotTyping = document.getElementById('chatbotTyping');
    const chatbotSendBtn = document.getElementById('chatbotSendBtn');
    
    let conversationContext = [];
    
    // 🆕 화면 크기 확인 함수
    function isMobile() {
        return window.innerWidth <= 768;
    }
    
    // 🆕 초기 상태 설정: PC에서는 자동으로 펼침, 모바일에서는 숨김
    function initChatbot() {
        if (!isMobile()) {
            // PC: 자동으로 챗봇 펼치기
            chatbotWindow.classList.add('active');
            chatbotButton.classList.add('active');
        } else {
            // 모바일: 숨김 (버튼만 표시)
            chatbotWindow.classList.remove('active');
            chatbotButton.classList.remove('active');
        }
    }
    
    // 🆕 페이지 로드 시 초기화
    window.addEventListener('DOMContentLoaded', initChatbot);
    
    // 🆕 화면 크기 변경 시 재초기화
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            initChatbot();
        }, 250);
    });
    
    // 챗봇 토글
    chatbotButton.addEventListener('click', function() {
        chatbotWindow.classList.toggle('active');
        chatbotButton.classList.toggle('active');
        if (chatbotWindow.classList.contains('active')) {
            chatbotInput.focus();
        }
    });
    
    // 챗봇 닫기
    chatbotClose.addEventListener('click', function() {
        chatbotWindow.classList.remove('active');
        chatbotButton.classList.remove('active');
    });
    
    // 메시지 전송
    chatbotForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const message = chatbotInput.value.trim();
        if (!message) return;
        
        // 사용자 메시지 추가
        addMessage(message, 'user');
        chatbotInput.value = '';
        
        // 컨텍스트에 추가
        conversationContext.push({
            role: 'user',
            content: message
        });
        
        // 타이핑 인디케이터 표시
        chatbotTyping.classList.add('active');
        chatbotSendBtn.disabled = true;
        scrollToBottom();
        
        try {
            const response = await fetch('/api/ai/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    message: message,
                    context: conversationContext.slice(-5) // 최근 5개 대화만 전송
                })
            });
            
            const data = await response.json();
            
            // 타이핑 인디케이터 숨기기
            chatbotTyping.classList.remove('active');
            chatbotSendBtn.disabled = false;
            
            if (data.success) {
                // AI 응답 추가
                addMessage(data.response, 'assistant');
                
                // 컨텍스트에 추가
                conversationContext.push({
                    role: 'assistant',
                    content: data.response
                });
                
                // 컨텍스트 크기 제한 (최대 10개 대화)
                if (conversationContext.length > 10) {
                    conversationContext = conversationContext.slice(-10);
                }
            } else {
                addMessage('죄송합니다. 일시적인 오류가 발생했습니다. 잠시 후 다시 시도해주세요.', 'assistant');
            }
        } catch (error) {
            console.error('Chatbot error:', error);
            chatbotTyping.classList.remove('active');
            chatbotSendBtn.disabled = false;
            addMessage('네트워크 오류가 발생했습니다. 인터넷 연결을 확인해주세요.', 'assistant');
        }
    });
    
    // 메시지 추가 함수
    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chatbot-message ${sender}`;
        
        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.innerHTML = sender === 'user' ? '<i class="bi bi-person-fill"></i>' : '<i class="bi bi-robot"></i>';
        
        const content = document.createElement('div');
        content.className = 'message-content';
        content.innerHTML = text.replace(/\n/g, '<br>');
        
        messageDiv.appendChild(avatar);
        messageDiv.appendChild(content);
        
        // 타이핑 인디케이터 앞에 삽입
        chatbotMessages.insertBefore(messageDiv, chatbotTyping);
        scrollToBottom();
    }
    
    // 스크롤 하단으로 이동
    function scrollToBottom() {
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }
})();
</script>
