
    {{-- Chat Box Component --}}
<div id="chat-widget" class="fixed bottom-4 right-4 z-50">
    <!-- Chat Toggle Button -->
    <button
        id="chat-toggle"
        class="bg-gradient-to-r from-pink-500 to-pink-700 text-white p-4 rounded-full shadow-lg hover:from-pink-600 hover:to-pink-800 transition-all duration-300 transform hover:scale-110"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.418 8-9.889 8a9.858 9.858 0 01-4.671-1.196l-4.44.668a.75.75 0 01-.896-.896l.668-4.44A9.858 9.858 0 011.111 12C1.111 7.582 5.53 3.333 12 3.333c6.47 0 11.111 4.249 11.111 8.667z"></path>
        </svg>
    </button>

    <!-- Chat Window -->
    <div
        id="chat-window"
        class="hidden absolute bottom-16 right-0 w-80 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden"
    >
        <!-- Chat Header -->
        <div class="bg-gradient-to-r from-pink-500 to-pink-700 text-white p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 2.98.97 4.29L1 23l6.71-1.97C9.02 21.64 10.46 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-sm">ThaoWendy Support</h3>
                        <p class="text-pink-100 text-xs">Hỗ trợ tư vấn váy thời trang</p>
                    </div>
                </div>
                <button id="chat-close" class="text-pink-100 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Chat Messages -->
        <div id="chat-messages" class="h-64 overflow-y-auto p-4 bg-gray-50 space-y-3">
            <!-- Welcome Message -->
            <div class="flex items-start space-x-2">
                <div class="w-6 h-6 bg-pink-500 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 2.98.97 4.29L1 23l6.71-1.97C9.02 21.64 10.46 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/>
                    </svg>
                </div>
                <div class="max-w-xs">
                    <div class="bg-white rounded-lg rounded-tl-sm px-3 py-2 shadow-sm">
                        <p class="text-sm text-gray-800">Chào bạn! Tôi có thể tư vấn váy fashion cho bạn không? 💕</p>
                    </div>
                    <p class="text-xs text-gray-500 mt-1" id="welcome-time"></p>
                </div>
            </div>
        </div>

        <!-- Typing Indicator -->
        <div id="typing-indicator" class="hidden px-4 py-2 bg-gray-50">
            <div class="flex items-center space-x-2">
                <div class="w-6 h-6 bg-pink-500 rounded-full flex items-center justify-center">
                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 2.98.97 4.29L1 23l6.71-1.97C9.02 21.64 10.46 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/>
                    </svg>
                </div>
                <div class="bg-white rounded-lg px-3 py-2 shadow-sm">
                    <div class="flex space-x-1">
                        <div class="w-1.5 h-1.5 bg-pink-400 rounded-full animate-bounce"></div>
                        <div class="w-1.5 h-1.5 bg-pink-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                        <div class="w-1.5 h-1.5 bg-pink-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Questions -->
        <div id="quick-questions" class="px-4 py-2 bg-gray-50 border-t border-gray-200">
            <p class="text-xs text-gray-600 mb-2">Câu hỏi thường gặp:</p>
            <div class="space-y-1">
                <button class="quick-question w-full text-left text-xs bg-white hover:bg-pink-50 px-2 py-1 rounded border text-gray-700 hover:text-pink-700 transition-colors">
                    Giá váy như thế nào?
                </button>
                <button class="quick-question w-full text-left text-xs bg-white hover:bg-pink-50 px-2 py-1 rounded border text-gray-700 hover:text-pink-700 transition-colors">
                    Có dịch vụ may đo không?
                </button>
                <button class="quick-question w-full text-left text-xs bg-white hover:bg-pink-50 px-2 py-1 rounded border text-gray-700 hover:text-pink-700 transition-colors">
                    Thời gian giao hàng?
                </button>
            </div>
        </div>

        <!-- Chat Input -->
        <div class="p-4 bg-white border-t border-gray-200">
            <form id="chat-form" class="flex items-center space-x-2">
                <input
                    type="text"
                    id="message-input"
                    placeholder="Nhập tin nhắn..."
                    class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                    autocomplete="off"
                >
                <button
                    type="submit"
                    class="bg-pink-500 text-white p-2 rounded-lg hover:bg-pink-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatToggle = document.getElementById('chat-toggle');
    const chatWindow = document.getElementById('chat-window');
    const chatClose = document.getElementById('chat-close');
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    const chatMessages = document.getElementById('chat-messages');
    const typingIndicator = document.getElementById('typing-indicator');
    const quickQuestions = document.querySelectorAll('.quick-question');
    const welcomeTime = document.getElementById('welcome-time');

    // Set welcome time
    welcomeTime.textContent = getCurrentTime();

    // Toggle chat window
    chatToggle.addEventListener('click', function() {
        chatWindow.classList.toggle('hidden');
        if (!chatWindow.classList.contains('hidden')) {
            messageInput.focus();
        }
    });

    // Close chat window
    chatClose.addEventListener('click', function() {
        chatWindow.classList.add('hidden');
    });

    // Handle form submission
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        sendMessage();
    });

    // Handle quick questions
    quickQuestions.forEach(button => {
        button.addEventListener('click', function() {
            const question = this.textContent.trim();
            messageInput.value = question;
            sendMessage();
        });
    });

    function sendMessage() {
        const message = messageInput.value.trim();
        if (!message) return;

        // Add user message
        addMessage(message, 'user');
        messageInput.value = '';

        // Show typing indicator
        showTypingIndicator();

        // Hide quick questions after first message
        document.getElementById('quick-questions').style.display = 'none';

        // Simulate bot response
        setTimeout(() => {
            hideTypingIndicator();
            const response = generateResponse(message);
            addMessage(response, 'bot');
        }, 1000 + Math.random() * 2000);
    }

    function addMessage(message, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `flex items-start space-x-2 ${sender === 'user' ? 'flex-row-reverse space-x-reverse' : ''}`;

        const time = getCurrentTime();
        const isUser = sender === 'user';

        messageDiv.innerHTML = `
            <div class="w-6 h-6 ${isUser ? 'bg-green-500' : 'bg-pink-500'} rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                    ${isUser ?
                        '<path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>' :
                        '<path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 2.98.97 4.29L1 23l6.71-1.97C9.02 21.64 10.46 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/>'
                    }
                </svg>
            </div>
            <div class="max-w-xs">
                <div class="${isUser ? 'bg-green-500 text-white rounded-lg rounded-tr-sm' : 'bg-white rounded-lg rounded-tl-sm shadow-sm'} px-3 py-2">
                    <p class="text-sm ${isUser ? 'text-white' : 'text-gray-800'}">${escapeHtml(message)}</p>
                </div>
                <p class="text-xs text-gray-500 mt-1 ${isUser ? 'text-right' : ''}">${time}</p>
            </div>
        `;

        chatMessages.appendChild(messageDiv);
        scrollToBottom();
    }

    function generateResponse(userMessage) {
        const message = userMessage.toLowerCase();

        // Wedding dress specific responses
        if (message.includes('giá') || message.includes('price') || message.includes('bao nhiêu')) {
            return 'Giá váy  từ 2-7 trăm tùy theo thiết kế. Bạn có thể xem bộ sưu tập hoặc đặt lịch tư vấn để biết thêm chi tiết! 💕';
        }

        if (message.includes('may đo') || message.includes('size') || message.includes('vừa vặn')) {
            return 'Chúng tôi có dịch vụ may đo theo yêu cầu để váy vừa vặn hoàn hao! Thời gian may đo khoảng 15-20 ngày. Bạn có muốn đặt lịch thử váy không? ✨';
        }

        if (message.includes('giao hàng') || message.includes('ship') || message.includes('thời gian')) {
            return 'Thời gian giao hàng 3-7 ngày tùy khu vực. Váy may đo mất 15-20 ngày. Chúng tôi có giao hàng tận nơi và hỗ trợ thử váy tại nhà! 🚚';
        }

        if (message.includes('tư vấn') || message.includes('phong cách') || message.includes('kiểu váy')) {
            return 'Tôi sẽ tư vấn phong cách váy phù hợp với dáng người và sở thích của bạn. Bạn thích kiểu váy cổ điển, hiện đại hay công chúa? 👗';
        }

        if (message.includes('xin chào') || message.includes('hello') || message.includes('hi')) {
            return 'Xin chào! Rất vui được hỗ trợ bạn. Bạn đang tìm hiểu về váy ạ? Tôi có thể tư vấn phong cách và giá cả phù hợp! 💖';
        }

        if (message.includes('cảm ơn') || message.includes('thanks')) {
            return 'Không có gì ạ! Nếu cần thêm thông tin gì về váy , hãy liên hệ hotline 1900.2812 nhé! Chúc bạn có một ngày vui vẻ! 💕';
        }

        // Default responses
        const responses = [
            'Cảm ơn bạn đã quan tâm đến ThaoWendy! Tôi có thể tư vấn thêm về váy  cho bạn. 💕',
            'Bạn có thể xem bộ sưu tập váy  của chúng tôi hoặc đặt lịch hẹn tư vấn trực tiếp! ✨',
            'Chúng tôi có nhiều mẫu váy đẹp từ cổ điển đến hiện đại. Bạn thích phong cách nào? 👗',
            'Hotline tư vấn 24/7: 1900.2812. Tôi luôn sẵn sàng hỗ trợ bạn! 💖'
        ];

        return responses[Math.floor(Math.random() * responses.length)];
    }

    function showTypingIndicator() {
        typingIndicator.classList.remove('hidden');
        scrollToBottom();
    }

    function hideTypingIndicator() {
        typingIndicator.classList.add('hidden');
    }

    function scrollToBottom() {
        setTimeout(() => {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }, 100);
    }

    function getCurrentTime() {
        const now = new Date();
        return now.getHours().toString().padStart(2, '0') + ':' +
               now.getMinutes().toString().padStart(2, '0');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});
</script>

