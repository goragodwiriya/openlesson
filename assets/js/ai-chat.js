/**
 * AI Chat Component using Gemini 2.0 Flash
 */
class AIChat {
  constructor() {
    this.apiKey = null;
    this.messages = [];
    this.isOpen = false;
    this.isTyping = false;

    this.init();
  }

  init() {
    this.createChatUI();
    this.attachEventListeners();
    this.loadApiKey();
    this.restoreChatState();
  }

  createChatUI() {
    // Create chat button
    const button = document.createElement('button');
    button.className = 'ai-chat-button';
    button.innerHTML = '<i class="bi bi-chat-dots"></i>';
    button.setAttribute('aria-label', 'เปิดแชทกับ AI');
    document.body.appendChild(button);

    // Create chat window
    const chatWindow = document.createElement('div');
    chatWindow.className = 'ai-chat-window';
    chatWindow.innerHTML = `
            <div class="ai-chat-header">
                <h3>
                    <i class="bi bi-robot"></i>
                    AI Assistant
                </h3>
                <button class="ai-chat-close" aria-label="ปิดแชท">
                    <i class="bi bi-x"></i>
                </button>
            </div>
            <div class="ai-chat-messages">
                <div class="ai-chat-welcome">
                    <i class="bi bi-stars"></i>
                    <h4>สวัสดีครับ! 👋</h4>
                    <p>ผมเป็น AI Assistant พร้อมช่วยตอบคำถามเกี่ยวกับการเขียนโปรแกรมและเนื้อหาในเว็บไซต์นี้</p>
                </div>
            </div>
            <div class="ai-chat-input-area">
                <div class="ai-chat-input-wrapper">
                    <input
                        type="text"
                        class="ai-chat-input"
                        placeholder="พิมพ์คำถามของคุณ..."
                        aria-label="พิมพ์ข้อความ"
                    >
                    <button class="ai-chat-send" aria-label="ส่งข้อความ">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </div>
        `;
    document.body.appendChild(chatWindow);

    this.button = button;
    this.chatWindow = chatWindow;
    this.messagesContainer = chatWindow.querySelector('.ai-chat-messages');
    this.input = chatWindow.querySelector('.ai-chat-input');
    this.sendButton = chatWindow.querySelector('.ai-chat-send');
    this.closeButton = chatWindow.querySelector('.ai-chat-close');
  }

  attachEventListeners() {
    this.button.addEventListener('click', () => this.toggleChat());
    this.closeButton.addEventListener('click', () => this.toggleChat());
    this.sendButton.addEventListener('click', () => this.sendMessage());
    this.input.addEventListener('keypress', (e) => {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        this.sendMessage();
      }
    });
  }

  toggleChat() {
    this.isOpen = !this.isOpen;
    this.chatWindow.classList.toggle('open', this.isOpen);

    if (this.isOpen) {
      this.input.focus();
      this.button.style.display = 'none';
    } else {
      this.button.style.display = 'flex';
    }

    // บันทึกสถานะ
    this.saveChatState();
  }

  saveChatState() {
    localStorage.setItem('ai_chat_open', this.isOpen ? '1' : '0');
  }

  restoreChatState() {
    const savedState = localStorage.getItem('ai_chat_open');
    if (savedState === '1') {
      // เปิดแชทถ้าเคยเปิดค้างไว้
      this.isOpen = false; // ตั้งเป็น false ก่อนเพื่อให้ toggleChat ทำงาน
      this.toggleChat();
    }

    // โหลดประวัติการสนทนา
    this.loadMessages();
  }

  saveMessages() {
    try {
      // บันทึกเฉพาะ 20 ข้อความล่าสุด
      const recentMessages = this.messages.slice(-20);
      localStorage.setItem('ai_chat_messages', JSON.stringify(recentMessages));
    } catch (e) {
      console.error('Failed to save messages:', e);
    }
  }

  loadMessages() {
    try {
      const saved = localStorage.getItem('ai_chat_messages');
      if (saved) {
        this.messages = JSON.parse(saved);

        // แสดงข้อความที่บันทึกไว้
        this.messages.forEach(msg => {
          const role = msg.role === 'model' ? 'assistant' : 'user';
          const text = msg.parts[0].text;
          this.addMessage(role, text, false); // false = ไม่ scroll
        });

        // Scroll ไปล่างสุดหลังโหลดเสร็จ
        if (this.messages.length > 0) {
          this.scrollToBottom();
        }
      }
    } catch (e) {
      console.error('Failed to load messages:', e);
    }
  }

  async loadApiKey() {
    // Try to load API key from localStorage or prompt user
    this.apiKey = localStorage.getItem('gemini_api_key');

    if (!this.apiKey) {
      // Show message about API key
      this.addMessage('assistant',
        'เพื่อใช้งานฟีเจอร์แชท คุณต้องตั้งค่า Gemini API Key ก่อน\n\n' +
        'วิธีการ:\n' +
        '- ไปที่ https://aistudio.google.com/apikey\n' +
        '- สร้าง API Key (ฟรี!)\n' +
        '- พิมพ์: `/setkey YOUR_API_KEY`\n\n' +
        'อ่านคู่มือเพิ่มเติม: https://ai.google.dev/gemini-api/docs/api-key'
      );
    }
  }

  async sendMessage() {
    const text = this.input.value.trim();
    if (!text || this.isTyping) return;

    // Check for special commands
    if (text.startsWith('/setkey ')) {
      const key = text.substring(8).trim();
      if (key) {
        localStorage.setItem('gemini_api_key', key);
        this.apiKey = key;
        this.addMessage('assistant', '✅ ตั้งค่า API Key เรียบร้อยแล้ว! ตอนนี้คุณสามารถถามคำถามได้เลย');
      }
      this.input.value = '';
      return;
    }

    if (text === '/clear') {
      this.clearMessages();
      this.input.value = '';
      return;
    }

    if (!this.apiKey) {
      this.addMessage('assistant', '⚠️ กรุณาตั้งค่า API Key ก่อน พิมพ์: /setkey YOUR_API_KEY');
      return;
    }

    // Add user message
    this.addMessage('user', text);
    this.input.value = '';
    this.messages.push({role: 'user', parts: [{text}]});

    // Show typing indicator
    this.showTyping();

    try {
      const response = await this.callGeminiAPI(text);
      this.hideTyping();
      this.addMessage('assistant', response);
      this.messages.push({role: 'model', parts: [{text: response}]});

      // บันทึกประวัติการสนทนา
      this.saveMessages();
    } catch (error) {
      this.hideTyping();
      console.error('Gemini API Error:', error);
      this.addMessage('assistant', '❌ เกิดข้อผิดพลาด: ' + error.message);
    }
  }

  async callGeminiAPI(userMessage) {
    const API_URL = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash-exp:generateContent';

    const systemPrompt = `คุณเป็น AI Assistant ที่ช่วยตอบคำถามเกี่ยวกับการเขียนโปรแกรมเว็บไซต์
รวมถึง HTML, CSS, JavaScript, PHP, MySQL, Responsive Web Design และ Web Security.
ตอบคำถามเป็นภาษาไทยที่เข้าใจง่าย ชัดเจน และเป็นมิตร.
ถ้ามีโค้ดตัวอย่าง ให้ใส่ในรูปแบบ markdown code block.`;

    const contents = [
      {
        role: 'user',
        parts: [{text: systemPrompt}]
      },
      ...this.messages.slice(-10), // Keep last 10 messages for context
      {
        role: 'user',
        parts: [{text: userMessage}]
      }
    ];

    const response = await fetch(`${API_URL}?key=${this.apiKey}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        contents: contents,
        generationConfig: {
          temperature: 0.7,
          topK: 40,
          topP: 0.95,
          maxOutputTokens: 2048,
        }
      })
    });

    if (!response.ok) {
      const error = await response.json();
      throw new Error(error.error?.message || 'API request failed');
    }

    const data = await response.json();
    return data.candidates[0].content.parts[0].text;
  }

  addMessage(role, text, shouldScroll = true) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `ai-message ${role}`;

    const avatar = document.createElement('div');
    avatar.className = 'ai-message-avatar';
    avatar.innerHTML = role === 'user' ? '<i class="bi bi-person"></i>' : '<i class="bi bi-robot"></i>';

    const content = document.createElement('div');
    content.className = 'ai-message-content';
    content.innerHTML = this.formatMessage(text);

    messageDiv.appendChild(avatar);
    messageDiv.appendChild(content);

    // Remove welcome message if exists
    const welcome = this.messagesContainer.querySelector('.ai-chat-welcome');
    if (welcome) {
      welcome.remove();
    }

    this.messagesContainer.appendChild(messageDiv);

    if (shouldScroll) {
      this.scrollToBottom();
    }
  }

  formatMessage(text) {
    // Enhanced markdown-like formatting
    let formatted = text;

    // Code blocks (ต้องทำก่อน inline code)
    formatted = formatted.replace(/```(\w+)?\n([\s\S]+?)```/g, function(match, lang, code) {
      const language = lang ? ` class="language-${lang}"` : '';
      return `<pre><code${language}>${this.escapeHtml(code.trim())}</code></pre>`;
    }.bind(this));

    // Inline code (ต้องทำก่อน auto-link เพื่อไม่ให้ URL ใน code กลายเป็นลิงก์)
    formatted = formatted.replace(/`([^`]+)`/g, '<code>$1</code>');

    // Bold text
    formatted = formatted.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');

    // Italic text
    formatted = formatted.replace(/\*(.+?)\*/g, '<em>$1</em>');

    // Markdown links [text](url)
    formatted = formatted.replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>');

    // Auto-link URLs (ทำหลัง markdown links)
    // จับ URL ที่ไม่อยู่ใน <a>, <code>, หรือ <pre> tag
    formatted = formatted.replace(
      /(?<!href="|<code>|<pre>)(https?:\/\/[^\s<>"]+)/gi,
      '<a href="$1" target="_blank" rel="noopener noreferrer" class="auto-link">$1</a>'
    );

    // Lists (unordered)
    formatted = formatted.replace(/^\- (.+)$/gm, '<li>$1</li>');
    formatted = formatted.replace(/(<li>.*<\/li>)/s, '<ul>$1</ul>');

    // Lists (ordered)
    formatted = formatted.replace(/^\d+\. (.+)$/gm, '<li>$1</li>');

    // Headers
    formatted = formatted.replace(/^### (.+)$/gm, '<h4>$1</h4>');
    formatted = formatted.replace(/^## (.+)$/gm, '<h3>$1</h3>');
    formatted = formatted.replace(/^# (.+)$/gm, '<h3>$1</h3>');

    // Line breaks
    formatted = formatted.replace(/\n\n/g, '</p><p>');
    formatted = formatted.replace(/\n/g, '<br>');

    // Wrap in paragraph if not already wrapped
    if (!formatted.startsWith('<')) {
      formatted = '<p>' + formatted + '</p>';
    }

    return formatted;
  }

  escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  showTyping() {
    this.isTyping = true;
    this.sendButton.disabled = true;

    const typingDiv = document.createElement('div');
    typingDiv.className = 'ai-message assistant';
    typingDiv.innerHTML = `
            <div class="ai-message-avatar">
                <i class="bi bi-robot"></i>
            </div>
            <div class="ai-message-content">
                <div class="ai-typing-indicator">
                    <div class="ai-typing-dot"></div>
                    <div class="ai-typing-dot"></div>
                    <div class="ai-typing-dot"></div>
                </div>
            </div>
        `;
    typingDiv.id = 'typing-indicator';
    this.messagesContainer.appendChild(typingDiv);
    this.scrollToBottom();
  }

  hideTyping() {
    this.isTyping = false;
    this.sendButton.disabled = false;
    const typing = document.getElementById('typing-indicator');
    if (typing) {
      typing.remove();
    }
  }

  clearMessages() {
    this.messages = [];
    this.messagesContainer.innerHTML = `
            <div class="ai-chat-welcome">
                <i class="bi bi-stars"></i>
                <h4>ข้อความถูกล้างแล้ว</h4>
                <p>เริ่มการสนทนาใหม่ได้เลย</p>
            </div>
        `;

    // ลบประวัติที่บันทึกไว้
    localStorage.removeItem('ai_chat_messages');
  }

  scrollToBottom() {
    this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
  }
}

// Initialize AI Chat when DOM is ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    window.aiChat = new AIChat();
  });
} else {
  window.aiChat = new AIChat();
}
