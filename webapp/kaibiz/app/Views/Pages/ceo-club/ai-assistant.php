<?php
/**
 * CEO 클럽 - AI 비서 페이지
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 2.0 - 레이아웃 시스템 통합
 */

// 세션 ID 생성
$sessionId = $_GET['session'] ?? uniqid('chat_', true);
?>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .chat-container {
        height: calc(100vh - 80px);
        display: flex;
        flex-direction: column;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .chat-header {
        background: white;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border-radius: 15px 15px 0 0;
    }
    
    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 2rem;
        background: rgba(255, 255, 255, 0.1);
    }
    
    .chat-input-area {
        background: white;
        padding: 1.5rem;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        border-radius: 0 0 15px 15px;
    }
    
    .message {
        margin-bottom: 1.5rem;
        display: flex;
        gap: 1rem;
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .message-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    
    .user-avatar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .assistant-avatar {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }
    
    .message-content {
        flex: 1;
        max-width: 70%;
    }
    
    .message.user {
        flex-direction: row-reverse;
    }
    
    .message.user .message-content {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1rem;
        border-radius: 15px 15px 0 15px;
    }
    
    .message.assistant .message-content {
        background: white;
        padding: 1rem;
        border-radius: 15px 15px 15px 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .quick-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }
    
    .quick-action-btn {
        padding: 0.5rem 1rem;
        border: 2px solid #667eea;
        border-radius: 50px;
        background: white;
        color: #667eea;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .quick-action-btn:hover {
        background: #667eea;
        color: white;
        transform: translateY(-2px);
    }
    
    .typing-indicator {
        display: none;
        padding: 1rem;
        background: white;
        border-radius: 15px;
        width: fit-content;
    }
    
    .typing-indicator span {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #667eea;
        margin: 0 2px;
        animation: typing 1.4s infinite;
    }
    
    .typing-indicator span:nth-child(2) {
        animation-delay: 0.2s;
    }
    
    .typing-indicator span:nth-child(3) {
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
</style>

<div class="chat-container mt-4">
    <!-- 헤더 -->
    <div class="chat-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-1">
                    <i class="bi bi-robot"></i>
                    AI 비서
                </h3>
                <p class="text-muted mb-0 small">
                    정책, 뉴스, 트렌드를 검색하고 분석받으세요
                </p>
            </div>
            <button class="btn btn-outline-danger btn-sm" onclick="clearChat()">
                <i class="bi bi-trash"></i>
                대화 초기화
            </button>
        </div>
        
        <!-- 빠른 액션 -->
        <div class="quick-actions">
            <button class="quick-action-btn" onclick="quickQuestion('최신 AI 정책 알려줘')">
                <i class="bi bi-lightning"></i>
                최신 AI 정책
            </button>
            <button class="quick-action-btn" onclick="quickQuestion('우리 회사에 맞는 지원사업 추천')">
                <i class="bi bi-stars"></i>
                지원사업 추천
            </button>
            <button class="quick-action-btn" onclick="quickQuestion('R&D 트렌드 분석')">
                <i class="bi bi-graph-up"></i>
                R&D 트렌드
            </button>
            <button class="quick-action-btn" onclick="quickQuestion('경쟁사 동향 분석')">
                <i class="bi bi-binoculars"></i>
                경쟁사 동향
            </button>
        </div>
    </div>
    
    <!-- 메시지 영역 -->
    <div class="chat-messages" id="chatMessages">
        <div class="message assistant">
            <div class="message-avatar assistant-avatar">
                <i class="bi bi-robot"></i>
            </div>
            <div class="message-content">
                <strong>AI 비서</strong>
                <p class="mb-0 mt-2">
                    안녕하세요! 무엇을 도와드릴까요?<br>
                    정책 검색, 트렌드 분석, 뉴스 요약 등을 도와드립니다.
                </p>
            </div>
        </div>
        
        <!-- 타이핑 인디케이터 -->
        <div class="typing-indicator" id="typingIndicator">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    
    <!-- 입력 영역 -->
    <div class="chat-input-area">
        <form id="chatForm" onsubmit="sendMessage(event)">
            <div class="input-group">
                <input 
                    type="text" 
                    class="form-control form-control-lg" 
                    id="messageInput" 
                    placeholder="메시지를 입력하세요..."
                    autocomplete="off"
                >
                <button class="btn btn-primary btn-lg" type="submit">
                    <i class="bi bi-send"></i>
                    전송
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const sessionId = '<?= $sessionId ?>';
    
    function sendMessage(event) {
        event.preventDefault();
        
        const input = document.getElementById('messageInput');
        const message = input.value.trim();
        
        if (!message) return;
        
        // 사용자 메시지 표시
        addMessage(message, 'user');
        input.value = '';
        
        // 타이핑 인디케이터 표시
        showTyping();
        
        // API 호출
        fetch('/api/ceo-club/ai-assistant', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                message: message,
                session_id: sessionId
            })
        })
        .then(response => response.json())
        .then(data => {
            hideTyping();
            
            if (data.success) {
                addMessage(data.data.response, 'assistant');
            } else {
                addMessage('죄송합니다. 오류가 발생했습니다.', 'assistant');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            hideTyping();
            addMessage('죄송합니다. 서버와 통신 중 오류가 발생했습니다.', 'assistant');
        });
    }
    
    function quickQuestion(question) {
        document.getElementById('messageInput').value = question;
        document.getElementById('chatForm').dispatchEvent(new Event('submit'));
    }
    
    function addMessage(text, type) {
        const messagesContainer = document.getElementById('chatMessages');
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}`;
        
        const avatarClass = type === 'user' ? 'user-avatar' : 'assistant-avatar';
        const avatarIcon = type === 'user' ? 'bi-person-circle' : 'bi-robot';
        const author = type === 'user' ? '나' : 'AI 비서';
        
        messageDiv.innerHTML = `
            <div class="message-avatar ${avatarClass}">
                <i class="bi ${avatarIcon}"></i>
            </div>
            <div class="message-content">
                <strong>${author}</strong>
                <p class="mb-0 mt-2">${escapeHtml(text)}</p>
            </div>
        `;
        
        messagesContainer.appendChild(messageDiv);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    function showTyping() {
        document.getElementById('typingIndicator').style.display = 'block';
        const messagesContainer = document.getElementById('chatMessages');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    function hideTyping() {
        document.getElementById('typingIndicator').style.display = 'none';
    }
    
    function clearChat() {
        if (confirm('대화 내용을 모두 삭제하시겠습니까?')) {
            const messagesContainer = document.getElementById('chatMessages');
            messagesContainer.innerHTML = `
                <div class="message assistant">
                    <div class="message-avatar assistant-avatar">
                        <i class="bi bi-robot"></i>
                    </div>
                    <div class="message-content">
                        <strong>AI 비서</strong>
                        <p class="mb-0 mt-2">
                            안녕하세요! 무엇을 도와드릴까요?<br>
                            정책 검색, 트렌드 분석, 뉴스 요약 등을 도와드립니다.
                        </p>
                    </div>
                </div>
                
                <div class="typing-indicator" id="typingIndicator">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            `;
        }
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Enter 키로 메시지 전송
    document.getElementById('messageInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage(e);
        }
    });
</script>
