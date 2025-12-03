<template>
  <div class="chatbox-wrapper" :class="{ 'open': isOpen }">
      <!-- Toggle Button -->
      <div class="chatbox-toggle" @click="toggleChatbox">
          <div class="toggle-icon">
              <i class="fa-solid fa-headset"></i>
          </div>
          <div class="toggle-glow"></div>
          <span class="notification-badge" v-if="unreadMessages > 0">{{ unreadMessages }}</span>
      </div>

      <!-- Chat Container -->
      <div class="chatbox-container">
          <!-- Header -->
          <div class="chatbox-header">
              <div class="header-content">
                  <div class="brand-logo">
                      <i class="fa-solid fa-store"></i>
                  </div>
                  <div class="header-text">
                      <h5>Công Cụ Store</h5>
                      <span class="status-indicator">
                          <span class="status-dot"></span>
                          Hỗ trợ 24/7
                      </span>
                  </div>
              </div>
              <button class="btn-close" @click="toggleChatbox">
                  <i class="fa-solid fa-times"></i>
              </button>
          </div>

          <!-- Chat Body -->
          <div class="chatbox-body" ref="chatBody">
              <div class="chat-background"></div>
              <div v-for="(message, index) in messages" :key="index"
                  :class="{ 'message-right': message.sender === 'user', 'message-left': message.sender === 'bot' }">
                  <div class="message-avatar" v-if="message.sender === 'bot'">
                      <i class="fa-solid fa-store"></i>
                  </div>
                  <div class="message-content">
                      <div class="message-bubble">
                          <p>{{ message.text }}</p>
                      </div>
                      <span class="message-time">{{ message.time }}</span>
                  </div>
                  <div class="message-avatar user-avatar" v-if="message.sender === 'user'">
                      <i class="fa-solid fa-user"></i>
                  </div>
              </div>
          </div>

          <!-- Footer -->
          <div class="chatbox-footer">
              <!-- Quick Actions -->
              <div class="quick-actions-section">
                  <div class="quick-actions-label">
                      <i class="fa-solid fa-bolt"></i>
                      <span>Hành động nhanh</span>
                  </div>
                  <div class="quick-chips">
                      <button v-for="(action, index) in quickActions" :key="index" class="action-chip"
                          :disabled="isSending" @click="onQuick(action)">
                          <i :class="'fa-solid ' + (action.icon || 'fa-sparkles')"></i>
                          <span>{{ action.label }}</span>
                      </button>
                  </div>
              </div>

              <!-- Input Section -->
              <div class="input-section">
                  <div class="input-container">
                      <div class="input-wrapper">
                          <input type="text" class="message-input" placeholder="Tìm kiếm sản phẩm, hỏi về đơn hàng..."
                              v-model="newMessage" @keyup.enter="sendMessage">
                          <div class="input-decoration"></div>
                      </div>
                      <button class="send-button" @keyup.enter="sendMessage()" @click="sendMessage()"
                          :disabled="isSending">
                          <div class="send-icon">
                              <i class="fa-solid fa-paper-plane"></i>
                          </div>
                          <div class="send-glow"></div>
                      </button>
                  </div>
              </div>
          </div>
      </div>
  </div>
</template>

<script>
export default {
  name: 'ChatboxComponent',
  data() {
      return {
          isOpen: false,
          newMessage: '',
          unreadMessages: 0,
          isSending: false,
          apiBase: 'http://127.0.0.1:8000',
          messages: [
              { sender: 'bot', text: '👋 Xin chào! Chào mừng bạn đến với Công Cụ Store!\n\nTôi có thể giúp bạn:\n🔍 Tìm kiếm sản phẩm\n📱 Xem danh mục sản phẩm\n⚡ Thông tin Flash Sale\n🚚 Giao hàng & Thanh toán\n🛡️ Chính sách bảo hành\n\nBạn cần hỗ trợ gì hôm nay?', time: this.getCurrentTime() }
          ],
          quickActions: [
              { label: 'Tìm kiếm sản phẩm', message: 'cách tìm kiếm sản phẩm', icon: 'fa-search' },
              { label: 'Danh mục', message: 'danh mục sản phẩm', icon: 'fa-list' },
              { label: 'Flash Sale', message: 'flash sale', icon: 'fa-bolt' },
              { label: 'Giao hàng', message: 'thông tin giao hàng', icon: 'fa-truck' },
              { label: 'Thanh toán', message: 'phương thức thanh toán', icon: 'fa-credit-card' },
              { label: 'Bảo hành', message: 'chính sách bảo hành', icon: 'fa-shield-halved' }
          ]
      }
  },
  methods: {
      toggleChatbox() {
          this.isOpen = !this.isOpen;
          if (this.isOpen) { this.unreadMessages = 0; this.scrollToBottom(); }
      },

      async sendMessage(textArg = null) {
          const text = (textArg ?? this.newMessage).trim();
          if (!text || this.isSending) return;

          this.messages.push({ sender: 'user', text, time: this.getCurrentTime() });
          this.newMessage = '';
          this.scrollToBottom();

          const typingId = Date.now();
          this.messages.push({ sender: 'bot', text: '...', time: 'đang soạn', _typing: typingId });
          this.scrollToBottom();

          this.isSending = true;
          try {
              const res = await fetch(`${this.apiBase}/api/chat`, {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/json' },
                  body: JSON.stringify({ message: text })
              });
              const data = await res.json();

              const i = this.messages.findIndex(m => m._typing === typingId);
              if (i !== -1) this.messages.splice(i, 1);

              this.messages.push({
                  sender: 'bot',
                  text: data.reply || 'Xin lỗi, mình chưa rõ câu này.',
                  time: this.getCurrentTime()
              });
              this.scrollToBottom();
              if (!this.isOpen) this.unreadMessages++;
          } catch (e) {
              const i = this.messages.findIndex(m => m._typing === typingId);
              if (i !== -1) this.messages.splice(i, 1);
              this.messages.push({ sender: 'bot', text: 'Hệ thống bận, vui lòng thử lại!', time: this.getCurrentTime() });
              this.scrollToBottom();
          } finally {
              this.isSending = false;
          }
      },

      getCurrentTime() {
          const d = new Date();
          return `${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}`;
      },
      scrollToBottom() {
          this.$nextTick(() => {
              const el = this.$refs.chatBody; if (el) el.scrollTop = el.scrollHeight;
          });
      },
      onQuick(a) {
          this.sendMessage(a.message);
      },
  }
}
</script>

<style scoped>
:root {
    /* Màu xanh dương chuyên nghiệp */
    --primary-gold: #2196F3;
    --secondary-gold: #42A5F5;
    --dark-gold: #1976D2;
    --accent-gold: #E3F2FD;
    --light-gold: #F5F9FF;

    /* Màu text dễ đọc */
    --primary-black: #1A1A1A;
    --secondary-black: #2C2C2C;
    --accent-black: #4A4A4A;
    --light-black: #6B6B6B;
    --text-muted: #8E8E8E;

    /* Màu nền sáng và dễ nhìn */
    --bg-primary: #FAFAFA;
    --bg-secondary: #FFFFFF;
    --bg-dark: #F5F5F5;
    --bg-light: #FEFEFE;

    /* Shadows tinh tế với màu xanh */
    --luxury-shadow: 0 12px 40px rgba(0, 0, 0, 0.15), 0 4px 12px rgba(33, 150, 243, 0.2);
    --soft-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    --hover-shadow: 0 8px 25px rgba(33, 150, 243, 0.25);
    --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);

    /* Border radius */
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 20px;
    --radius-xl: 25px;
    --radius-full: 999px;
}

/* Base Container */
.chatbox-container {
    color: var(--secondary-black);
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}

/* Message Text Colors - Đảm bảo contrast tốt */
.message-left .message-bubble,
.message-left .message-bubble p {
    color: var(--primary-black) !important;
}

.message-right .message-bubble,
.message-right .message-bubble p {
    color: #FFFFFF !important;
    font-weight: 600 !important;
}

.message-bubble p {
    margin: 0 !important;
    line-height: 1.6 !important;
    word-break: break-word !important;
    white-space: pre-line !important;
    font-size: 14px !important;
    letter-spacing: 0.01em !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

.message-right .message-bubble p {
    color: #FFFFFF !important;
    font-weight: 600 !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

/* ===== Canh giữa nhóm "Hành động nhanh" ===== */
/* Quick Actions */
/* === Quick Actions (final) === */
.quick-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: flex-start;
    /* canh nhóm về bên trái */
    padding-left: 8px;
    /* thụt vào bên trái */
}

.action-chip {
    background: #FFFFFF;
    border: 2px solid var(--primary-gold);
    color: var(--secondary-black);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 125px;
    height: 44px;
    padding: 0 20px;
    box-sizing: border-box;
    text-align: center;
    line-height: 1;
    border-radius: var(--radius-full);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    gap: 9px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    position: relative;
    overflow: hidden;
}

.action-chip::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

.action-chip:hover::before {
    left: 100%;
}

.action-chip i {
    font-size: 13.5px;
    color: var(--primary-gold);
    transition: all 0.3s ease;
    z-index: 1;
}

.action-chip span {
    z-index: 1;
    position: relative;
}

.action-chip:hover:not(:disabled) {
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--secondary-gold) 100%);
    color: var(--primary-black);
    border-color: var(--dark-gold);
    transform: translateY(-4px) scale(1.03);
    box-shadow: var(--hover-shadow);
}

.action-chip:hover:not(:disabled) i {
    color: var(--primary-black);
    transform: scale(1.15) rotate(5deg);
}

.action-chip:disabled {
    opacity: .4;
    cursor: not-allowed;
}




/* Main Wrapper */
.chatbox-wrapper {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

/* Toggle Button */
.chatbox-toggle {
    width: 70px;
    height: 70px;
    position: relative;
    cursor: pointer;
    transition: all 0.4s ease;
}

.toggle-icon {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--secondary-gold) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    color: #FFFFFF;
    border: 3px solid var(--dark-gold);
    box-shadow: 0 6px 20px rgba(33, 150, 243, 0.4), 0 2px 8px rgba(0, 0, 0, 0.15);
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
}

.toggle-glow {
    position: absolute;
    top: -5px;
    left: -5px;
    right: -5px;
    bottom: -5px;
    background: radial-gradient(circle, var(--accent-gold) 0%, transparent 70%);
    border-radius: 50%;
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 1;
}

.chatbox-toggle:hover .toggle-glow {
    opacity: 0.4;
    animation: pulse-glow 2s infinite;
}

.chatbox-toggle:hover .toggle-icon {
    transform: scale(1.08) rotate(5deg);
    box-shadow: 0 8px 25px rgba(33, 150, 243, 0.5), 0 4px 12px rgba(0, 0, 0, 0.2);
    border-color: var(--primary-gold);
}

@keyframes pulse-glow {

    0%,
    100% {
        transform: scale(1);
        opacity: 0.4;
    }

    50% {
        transform: scale(1.1);
        opacity: 0.6;
    }
}

/* Notification Badge */
.notification-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    min-width: 28px;
    height: 28px;
    background: linear-gradient(135deg, #FF5252 0%, #E53935 100%);
    color: white;
    border-radius: var(--radius-full);
    font-size: 12px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px solid var(--bg-secondary);
    box-shadow: 0 4px 12px rgba(229, 57, 53, 0.4), 0 2px 6px rgba(0, 0, 0, 0.2);
    animation: bounce-notification 2s infinite;
    z-index: 3;
    padding: 0 8px;
}

@keyframes bounce-notification {

    0%,
    20%,
    50%,
    80%,
    100% {
        transform: translateY(0) scale(1);
    }

    40% {
        transform: translateY(-8px) scale(1.05);
    }

    60% {
        transform: translateY(-4px) scale(1.02);
    }
}

/* Chat Container */
.chatbox-container {
    width: 420px;
    height: 600px;
    background: #FFFFFF;
    border-radius: var(--radius-xl);
    border: 2px solid var(--primary-gold);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15), 0 2px 8px rgba(33, 150, 243, 0.2);
    overflow: hidden;
    transform: translateY(50px) scale(0.8);
    opacity: 0;
    visibility: hidden;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: absolute;
    bottom: 90px;
    right: 0;
    display: flex;
    flex-direction: column;
}

.chatbox-wrapper.open .chatbox-container {
    transform: translateY(0) scale(1);
    opacity: 1;
    visibility: visible;
}

/* Header */
.chatbox-header {
    background: linear-gradient(135deg, #1565C0 0%, #1976D2 100%);
    padding: 22px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 3px solid var(--primary-gold);
    position: relative;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.chatbox-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--primary-gold), transparent);
    animation: header-shimmer 3s infinite;
}

@keyframes header-shimmer {
    0% {
        transform: translateX(-100%);
    }

    100% {
        transform: translateX(100%);
    }
}

.header-content {
    display: flex;
    align-items: center;
    gap: 15px;
}

.brand-logo {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #FFFFFF 0%, #E3F2FD 100%);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-gold);
    font-size: 22px;
    box-shadow: 0 4px 12px rgba(33, 150, 243, 0.3);
    animation: logo-pulse 3s ease-in-out infinite;
    transition: transform 0.3s ease;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.brand-logo:hover {
    transform: scale(1.05) rotate(5deg);
}

@keyframes logo-pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 4px 12px rgba(33, 150, 243, 0.3);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(33, 150, 243, 0.4);
    }
}

.header-text h5 {
    margin: 0 0 4px 0;
    color: #FFFFFF;
    font-weight: 700;
    font-size: 19px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    letter-spacing: 0.3px;
}

.status-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #81C784;
    font-size: 12px;
    font-weight: 600;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}

.status-dot {
    width: 10px;
    height: 10px;
    background: #81C784;
    border-radius: 50%;
    animation: status-pulse 2s infinite;
    box-shadow: 0 0 8px rgba(129, 199, 132, 0.6);
}

@keyframes status-pulse {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0.6;
    }
}

.btn-close {
    width: 42px;
    height: 42px;
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.5);
    border-radius: 50%;
    color: #FFFFFF;
    font-size: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.btn-close:hover {
    background: rgba(255, 255, 255, 0.3);
    color: #FFFFFF;
    border-color: #FFFFFF;
    transform: rotate(90deg) scale(1.1);
    box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);
}

/* Chat Body */
.chatbox-body {
    flex: 1;
    padding: 28px 22px;
    overflow-y: auto;
    background: #FFFFFF;
    position: relative;
}

.chat-background {
    display: none;
}

/* Messages */
.message-left,
.message-right {
    margin-bottom: 20px;
    display: flex;
    align-items: flex-end;
    gap: 12px;
    animation: message-slide-in 0.5s ease-out;
}

@keyframes message-slide-in {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.message-left {
    justify-content: flex-start;
}

.message-right {
    justify-content: flex-end;
    flex-direction: row-reverse;
}

.message-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    box-shadow: var(--card-shadow);
    transition: transform 0.3s ease;
}

.message-avatar:hover {
    transform: scale(1.1);
}

.message-avatar:not(.user-avatar) {
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--secondary-gold) 100%);
    color: var(--primary-black);
    border: 2.5px solid var(--primary-black);
}

.user-avatar {
    background: linear-gradient(135deg, #4A4A4A 0%, #2C2C2C 100%);
    color: #FFFFFF;
    border: 2.5px solid var(--primary-gold);
}

.message-content {
    max-width: 70%;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.message-bubble {
    padding: 15px 20px;
    border-radius: 20px;
    position: relative;
    box-shadow: var(--soft-shadow);
}

.message-left .message-bubble {
    background: #F5F5F5;
    color: var(--primary-black);
    border: 1.5px solid #E0E0E0;
    border-bottom-left-radius: 6px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.message-right .message-bubble {
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--secondary-gold) 100%) !important;
    color: #FFFFFF !important;
    border-bottom-right-radius: 6px;
    font-weight: 600 !important;
    box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3) !important;
    border: 1.5px solid var(--dark-gold) !important;
}

.message-right .message-bubble * {
    color: #FFFFFF !important;
}

.message-bubble p {
    margin: 0;
    line-height: 1.5;
    word-break: break-word;
    white-space: pre-line;
}

.message-time {
    font-size: 11px;
    opacity: 0.75;
    text-align: right;
    color: var(--text-muted);
    font-weight: 500;
    margin-top: 2px;
    padding: 0 4px;
}

.message-right .message-time {
    color: rgba(255, 255, 255, 0.8);
    opacity: 0.9;
    text-align: left;
}

/* Footer */
.chatbox-footer {
    background: #FFFFFF;
    border-top: 2px solid #E0E0E0;
    padding: 22px;
    box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.08);
}

/* Quick Actions */
.quick-actions-section {
    margin-bottom: 20px;
}

.quick-actions-label {
    color: var(--secondary-black);
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.quick-actions-label i {
    color: var(--primary-gold);
    font-size: 15px;
    animation: icon-bounce 2s ease-in-out infinite;
    filter: drop-shadow(0 2px 4px rgba(33, 150, 243, 0.3));
}

@keyframes icon-bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-2px); }
}

.quick-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}


.action-chip:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

/* Input Section */
.input-container {
    display: flex;
    align-items: center;
    gap: 15px;
}

.input-wrapper {
    flex: 1;
    position: relative;
}

.message-input {
    width: 100%;
    background: #FFFFFF;
    border: 2px solid #E0E0E0;
    border-radius: var(--radius-full);
    padding: 16px 26px;
    color: var(--primary-black);
    font-size: 14.5px;
    outline: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-weight: 500;
}

.message-input::placeholder {
    color: var(--text-muted);
    font-weight: 400;
}

.message-input:focus {
    border-color: var(--primary-gold);
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.2), 0 2px 8px rgba(0, 0, 0, 0.1);
    transform: translateY(-1px);
}

.input-decoration {
    position: absolute;
    top: 50%;
    right: 15px;
    transform: translateY(-50%);
    width: 6px;
    height: 6px;
    background: var(--primary-gold);
    border-radius: 50%;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.message-input:focus+.input-decoration {
    opacity: 1;
    animation: input-pulse 2s infinite;
}

@keyframes input-pulse {

    0%,
    100% {
        opacity: 1;
        transform: translateY(-50%) scale(1);
    }

    50% {
        opacity: 0.5;
        transform: translateY(-50%) scale(1.2);
    }
}

/* Send Button */
.send-button {
    width: 50px;
    height: 50px;
    position: relative;
    cursor: pointer;
    border: none;
    background: transparent;
    transition: all 0.3s ease;
    opacity: 1 !important;
    visibility: visible !important;
    display: block !important;
}

.send-icon {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--secondary-gold) 100%) !important;
    border-radius: 50%;
    display: flex !important;
    align-items: center;
    justify-content: center;
    color: #FFFFFF !important;
    font-size: 19px;
    border: 2px solid var(--dark-gold) !important;
    box-shadow: 0 4px 12px rgba(33, 150, 243, 0.4) !important;
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
    opacity: 1 !important;
    visibility: visible !important;
}

.send-icon i {
    color: #FFFFFF !important;
    opacity: 1 !important;
    visibility: visible !important;
}

.send-glow {
    position: absolute;
    top: -3px;
    left: -3px;
    right: -3px;
    bottom: -3px;
    background: radial-gradient(circle, var(--accent-gold) 0%, transparent 70%);
    border-radius: 50%;
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 1;
}

.send-button:hover:not(:disabled) .send-glow {
    opacity: 0.4;
    animation: send-pulse 1.5s infinite;
}

.send-button:hover:not(:disabled) .send-icon {
    transform: scale(1.1) rotate(15deg);
    box-shadow: 0 6px 20px rgba(33, 150, 243, 0.4);
    border-color: var(--primary-gold);
}

.send-button:disabled {
    opacity: 0.6 !important;
    cursor: not-allowed;
}

.send-button:disabled .send-icon {
    opacity: 0.6 !important;
    visibility: visible !important;
}

.send-button:disabled .send-icon i {
    opacity: 1 !important;
    visibility: visible !important;
    color: #FFFFFF !important;
}

@keyframes send-pulse {

    0%,
    100% {
        transform: scale(1);
        opacity: 0.4;
    }

    50% {
        transform: scale(1.1);
        opacity: 0.6;
    }
}

/* Custom Scrollbar */
.chatbox-body::-webkit-scrollbar {
    width: 6px;
}

.chatbox-body::-webkit-scrollbar-track {
    background: transparent;
    border-radius: var(--radius-sm);
}

.chatbox-body::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, var(--primary-gold) 0%, var(--dark-gold) 100%);
    border-radius: var(--radius-sm);
    transition: background 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.chatbox-body::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, var(--dark-gold) 0%, var(--primary-gold) 100%);
    box-shadow: 0 0 8px rgba(33, 150, 243, 0.5);
}

/* Responsive Design */
@media (max-width: 576px) {
    .chatbox-container {
        width: calc(100vw - 40px);
        max-width: 380px;
        height: 520px;
    }

    .chatbox-wrapper {
        bottom: 20px;
        right: 20px;
    }

    .chatbox-toggle {
        width: 60px;
        height: 60px;
    }

    .toggle-icon {
        font-size: 24px;
    }

    .message-content {
        max-width: 80%;
    }

    .quick-chips {
        gap: 8px;
    }

    .action-chip {
        padding: 6px 12px;
        font-size: 10px;
    }
}

@media (max-width: 400px) {
    .chatbox-container {
        width: calc(100vw - 30px);
        bottom: 80px;
    }

    .chatbox-toggle {
        width: 55px;
        height: 55px;
    }

    .toggle-icon {
        font-size: 22px;
    }
}
</style>