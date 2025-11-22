/**
 * N8N Chat Widget Pro - Frontend JavaScript
 * Version: 2.0
 */

(function () {
    'use strict';

    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initChat);
    } else {
        initChat();
    }

    function initChat() {
        // Get all chat widgets on the page
        const widgets = document.querySelectorAll('.n8n-chat-wrapper');

        widgets.forEach(widget => {
            new N8NChatWidget(widget);
        });
    }

    class N8NChatWidget {
        constructor(element) {
            this.widget = element;
            this.isFloating = this.widget.classList.contains('floating');
            this.isOpen = false;
            this.conversationId = this.getOrCreateConversationId();
            this.unreadCount = 0;
            this.hasAcceptedGdpr = localStorage.getItem('n8n_gdpr_accepted') === 'true';
            this.messageCount = 0;
            this.emojiPicker = null;

            // Get settings from PHP
            this.settings = window.n8nSettings || {};

            // Apply custom primary color
            if (this.settings.primaryColor) {
                this.widget.style.setProperty('--n8n-primary', this.settings.primaryColor);
            }

            // Get DOM elements
            this.initElements();

            // Initialize features
            this.initEventListeners();
            this.initEmojiPicker();
            this.loadChatHistory();
            this.showWelcomeMessage();
            this.showQuickReplies();

            // GDPR check
            if (this.settings.enableGdpr && !this.hasAcceptedGdpr) {
                this.showGdprConsent();
            }

            // Proactive chat
            if (this.settings.enableProactive && this.isFloating) {
                this.initProactiveChat();
            }

            // Set agent info
            this.setAgentInfo();
        }

        initElements() {
            // Messages
            this.messagesEl = this.widget.querySelector('#n8n-messages');
            this.inputEl = this.widget.querySelector('#n8n-text-input');
            this.sendBtn = this.widget.querySelector('#n8n-send-btn');
            this.fileInput = this.widget.querySelector('#n8n-file-input');
            this.attachBtn = this.widget.querySelector('#n8n-attach-btn');
            this.emojiBtn = this.widget.querySelector('#n8n-emoji-btn');

            // Floating widget elements
            if (this.isFloating) {
                this.toggleBtn = this.widget.querySelector('#n8n-chat-toggle');
                this.minimizeBtn = this.widget.querySelector('#n8n-minimize-btn');
                this.unreadBadge = this.widget.querySelector('#n8n-unread-badge');
                this.container = this.widget.querySelector('#n8n-chat-container');
            }

            // Other elements
            this.typingIndicator = this.widget.querySelector('#n8n-typing');
            this.quickRepliesEl = this.widget.querySelector('#n8n-quick-replies');
            this.ratingWidget = this.widget.querySelector('#n8n-rating-widget');
            this.gdprConsent = this.widget.querySelector('#n8n-gdpr-consent');
            this.agentAvatar = this.widget.querySelector('#n8n-agent-avatar');
            this.agentName = this.widget.querySelector('#n8n-agent-name');
        }

        initEventListeners() {
            // Send message
            if (this.sendBtn) {
                this.sendBtn.addEventListener('click', () => this.sendMessage());
            }

            if (this.inputEl) {
                this.inputEl.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        this.sendMessage();
                    }
                });

                // Show typing indicator (optional - for future multi-user)
                this.inputEl.addEventListener('input', () => {
                    // Could send typing status to server
                });
            }

            // File attachment
            if (this.attachBtn && this.fileInput) {
                this.attachBtn.addEventListener('click', () => {
                    this.fileInput.click();
                });

                this.fileInput.addEventListener('change', (e) => {
                    if (e.target.files.length > 0) {
                        this.handleFileUpload(e.target.files[0]);
                    }
                });
            }

            // Floating widget toggle
            if (this.isFloating && this.toggleBtn) {
                this.toggleBtn.addEventListener('click', () => this.toggleChat());

                if (this.minimizeBtn) {
                    this.minimizeBtn.addEventListener('click', () => this.toggleChat());
                }
            }

            // Rating
            if (this.ratingWidget) {
                const starBtns = this.ratingWidget.querySelectorAll('.star-btn');
                starBtns.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const rating = parseInt(btn.dataset.rating);
                        this.submitRating(rating);
                    });

                    btn.addEventListener('mouseenter', () => {
                        this.highlightStars(parseInt(btn.dataset.rating));
                    });
                });

                this.ratingWidget.addEventListener('mouseleave', () => {
                    this.highlightStars(0);
                });
            }

            // GDPR Accept
            const gdprAcceptBtn = this.widget.querySelector('#n8n-gdpr-accept');
            if (gdprAcceptBtn) {
                gdprAcceptBtn.addEventListener('click', () => {
                    this.acceptGdpr();
                });
            }
        }

        initEmojiPicker() {
            if (!this.emojiBtn || typeof EmojiButton === 'undefined') return;

            this.emojiPicker = new EmojiButton({
                position: 'top-start',
                theme: 'light'
            });

            this.emojiPicker.on('emoji', selection => {
                this.inputEl.value += selection.emoji;
                this.inputEl.focus();
            });

            this.emojiBtn.addEventListener('click', () => {
                this.emojiPicker.togglePicker(this.emojiBtn);
            });
        }

        toggleChat() {
            this.isOpen = !this.isOpen;

            if (this.isOpen) {
                this.widget.classList.add('open');
                this.unreadCount = 0;
                this.updateUnreadBadge();
                this.inputEl?.focus();
                this.playSound('open');
            } else {
                this.widget.classList.remove('open');
                this.playSound('close');
            }
        }

        setAgentInfo() {
            if (this.agentName) {
                this.agentName.textContent = this.settings.agentName || 'Support Agent';
            }

            if (this.agentAvatar) {
                if (this.settings.agentAvatar) {
                    this.agentAvatar.style.backgroundImage = `url(${this.settings.agentAvatar})`;
                } else {
                    // Use initials
                    const initials = (this.settings.agentName || 'SA').split(' ').map(n => n[0]).join('').toUpperCase();
                    this.agentAvatar.textContent = initials;
                }
            }
        }

        showWelcomeMessage() {
            if (!this.settings.welcomeMessage) return;

            const welcomeMsg = this.createMessageElement(
                this.settings.welcomeMessage,
                'welcome',
                ''
            );
            this.messagesEl.appendChild(welcomeMsg);
            this.scrollToBottom();
        }

        showQuickReplies() {
            if (!this.settings.cannedResponses || !Array.isArray(this.settings.cannedResponses)) return;

            this.quickRepliesEl.innerHTML = '';

            this.settings.cannedResponses.forEach(response => {
                if (!response.trim()) return;

                const btn = document.createElement('button');
                btn.className = 'quick-reply-btn';
                btn.textContent = response.trim();
                btn.addEventListener('click', () => {
                    this.inputEl.value = response.trim();
                    this.sendMessage();
                    this.quickRepliesEl.style.display = 'none';
                });
                this.quickRepliesEl.appendChild(btn);
            });

            if (this.quickRepliesEl.children.length > 0) {
                this.quickRepliesEl.style.display = 'flex';
            }
        }

        showGdprConsent() {
            if (!this.gdprConsent) return;

            const gdprText = this.widget.querySelector('#n8n-gdpr-text');
            if (gdprText) {
                gdprText.textContent = this.settings.gdprMessage || 'By using this chat, you agree to our privacy policy.';
            }

            this.gdprConsent.style.display = 'block';
        }

        acceptGdpr() {
            localStorage.setItem('n8n_gdpr_accepted', 'true');
            this.hasAcceptedGdpr = true;
            if (this.gdprConsent) {
                this.gdprConsent.style.display = 'none';
            }
        }

        initProactiveChat() {
            const delay = (parseInt(this.settings.proactiveDelay) || 10) * 1000;

            setTimeout(() => {
                if (!this.isOpen && this.messageCount === 0) {
                    this.addMessage(
                        this.settings.welcomeMessage || 'Hi! Need any help?',
                        'assistant'
                    );
                    this.unreadCount++;
                    this.updateUnreadBadge();
                    this.playSound('message');
                }
            }, delay);
        }

        async sendMessage() {
            const text = this.inputEl.value.trim();
            const file = this.fileInput.files[0];

            if (!text && !file) return;

            if (!this.settings.webhookUrl) {
                this.addMessage('Error: Webhook URL not configured in settings.', 'system');
                return;
            }

            // Check GDPR
            if (this.settings.enableGdpr && !this.hasAcceptedGdpr) {
                this.addMessage('Please accept our privacy policy to continue.', 'system');
                return;
            }

            // Add user message
            if (text) {
                this.addMessage(text, 'user');
                this.inputEl.value = '';
            }

            // Hide quick replies after first message
            if (this.quickRepliesEl) {
                this.quickRepliesEl.style.display = 'none';
            }

            // Show typing indicator
            this.showTyping(true);

            try {
                const payload = {
                    conversation_id: this.conversationId,
                    user_id: this.getUserId(),
                    message: text || '',
                    timestamp: new Date().toISOString(),
                    user_agent: navigator.userAgent,
                    page_url: window.location.href
                };

                // Handle file upload
                if (file) {
                    const dataUrl = await this.fileToBase64(file);
                    payload.file = dataUrl;
                    payload.file_name = file.name;
                    payload.file_type = file.type;

                    // Reset file input
                    this.fileInput.value = '';
                }

                const headers = {
                    'Content-Type': 'application/json'
                };

                if (this.settings.apiKey) {
                    headers['Authorization'] = this.settings.apiKey;
                }

                const response = await fetch(this.settings.webhookUrl, {
                    method: 'POST',
                    headers: headers,
                    body: JSON.stringify(payload)
                });

                this.showTyping(false);

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();
                const reply = data.response || data.text || data.message || JSON.stringify(data);

                this.addMessage(reply, 'assistant');
                this.playSound('message');

                // Save to history
                this.saveChatHistory();

                // Show rating after some messages
                this.messageCount++;
                if (this.settings.enableRating && this.messageCount >= 5 && !this.hasRated) {
                    setTimeout(() => this.showRating(), 2000);
                }

            } catch (error) {
                this.showTyping(false);
                this.addMessage('Error: ' + error.message, 'system');
                console.error('Chat error:', error);
            }
        }

        addMessage(text, type = 'assistant', meta = '') {
            if (!meta) {
                meta = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            }

            const msgEl = this.createMessageElement(text, type, meta);
            this.messagesEl.appendChild(msgEl);
            this.scrollToBottom();

            // Update unread count if chat is closed
            if (this.isFloating && !this.isOpen && type === 'assistant') {
                this.unreadCount++;
                this.updateUnreadBadge();
            }
        }

        createMessageElement(text, type, meta) {
            const div = document.createElement('div');
            div.className = `msg ${type}`;

            const contentDiv = document.createElement('div');
            contentDiv.innerHTML = this.escapeHtml(text);
            div.appendChild(contentDiv);

            if (meta && type !== 'welcome' && type !== 'system') {
                const metaDiv = document.createElement('div');
                metaDiv.className = 'meta';
                const metaSmall = document.createElement('small');
                metaSmall.textContent = meta;
                metaDiv.appendChild(metaSmall);
                div.appendChild(metaDiv);
            }

            return div;
        }

        showTyping(show) {
            if (!this.typingIndicator) return;
            this.typingIndicator.style.display = show ? 'flex' : 'none';
            if (show) {
                this.scrollToBottom();
            }
        }

        async handleFileUpload(file) {
            // Show preview
            const preview = document.createElement('div');
            preview.className = 'msg user';
            preview.innerHTML = `
                <div>
                    <div class="file-preview">
                        ${file.type.startsWith('image/') ? `<img src="${URL.createObjectURL(file)}" alt="Upload preview">` : `📎 ${file.name}`}
                    </div>
                </div>
            `;
            this.messagesEl.appendChild(preview);
            this.scrollToBottom();

            // Send will be handled in sendMessage()
        }

        showRating() {
            if (!this.ratingWidget || this.hasRated) return;
            this.ratingWidget.style.display = 'block';
        }

        highlightStars(rating) {
            const stars = this.ratingWidget.querySelectorAll('.star-btn');
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
        }

        async submitRating(rating) {
            this.hasRated = true;
            localStorage.setItem(`n8n_rated_${this.conversationId}`, 'true');

            try {
                await fetch(this.settings.webhookUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        conversation_id: this.conversationId,
                        rating: rating,
                        type: 'rating'
                    })
                });

                this.addMessage('Thank you for your feedback! 🙏', 'system');
                this.ratingWidget.style.display = 'none';
            } catch (error) {
                console.error('Rating error:', error);
            }
        }

        updateUnreadBadge() {
            if (!this.unreadBadge) return;

            if (this.unreadCount > 0) {
                this.unreadBadge.textContent = this.unreadCount > 9 ? '9+' : this.unreadCount;
                this.unreadBadge.style.display = 'block';
            } else {
                this.unreadBadge.style.display = 'none';
            }
        }

        playSound(type) {
            if (!this.settings.enableSound) return;

            // Create audio context for notification sounds
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);

            if (type === 'message') {
                oscillator.frequency.value = 800;
                gainNode.gain.value = 0.1;
                oscillator.start();
                oscillator.stop(audioContext.currentTime + 0.1);
            } else if (type === 'open') {
                oscillator.frequency.value = 600;
                gainNode.gain.value = 0.05;
                oscillator.start();
                oscillator.stop(audioContext.currentTime + 0.05);
            }
        }

        scrollToBottom() {
            if (this.messagesEl) {
                this.messagesEl.scrollTop = this.messagesEl.scrollHeight;
            }
        }

        // Utility functions
        getOrCreateConversationId() {
            let convId = localStorage.getItem('n8n_conversation_id');
            if (!convId) {
                convId = 'conv_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
                localStorage.setItem('n8n_conversation_id', convId);
            }
            return convId;
        }

        getUserId() {
            let userId = localStorage.getItem('n8n_user_id');
            if (!userId) {
                userId = 'user_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
                localStorage.setItem('n8n_user_id', userId);
            }
            return userId;
        }

        saveChatHistory() {
            const messages = Array.from(this.messagesEl.children).map(msg => ({
                html: msg.innerHTML,
                className: msg.className
            }));
            localStorage.setItem(`n8n_history_${this.conversationId}`, JSON.stringify(messages));
        }

        loadChatHistory() {
            const history = localStorage.getItem(`n8n_history_${this.conversationId}`);
            if (history) {
                try {
                    const messages = JSON.parse(history);
                    // Load only last 20 messages to avoid clutter
                    messages.slice(-20).forEach(msg => {
                        const div = document.createElement('div');
                        div.className = msg.className;
                        div.innerHTML = msg.html;
                        this.messagesEl.appendChild(div);
                    });
                    this.scrollToBottom();
                } catch (e) {
                    console.error('Error loading chat history:', e);
                }
            }
        }

        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        fileToBase64(file) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = () => resolve(reader.result);
                reader.onerror = reject;
                reader.readAsDataURL(file);
            });
        }
    }

    // Export for potential external use
    window.N8NChatWidget = N8NChatWidget;

})();