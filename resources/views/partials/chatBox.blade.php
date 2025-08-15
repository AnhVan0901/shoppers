<!-- Chat Floating Container -->
<div id="chat-container" class="position-fixed" style="bottom: 20px; right: 20px; z-index: 1050;">
  <!-- Nút bật -->
  <button id="chat-toggle" class="btn rounded-circle shadow-lg position-relative"
    style="width: 60px; height: 60px; background-color: #007bff; border: none;">
    <i class="fas fa-comment-dots fa-lg text-white"></i>
    <span id="chat-indicator" class="position-absolute bg-danger border border-white rounded-circle"
      style="top: 6px; right: 6px; width: 12px; height: 12px; display: none;"></span>
  </button>

  <!-- Chat Box -->
  <div id="chat-box" class="card border-0 shadow rounded" style="width: 360px; display: none;">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-2 px-3">
      <div class="d-flex align-items-center">
        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
          style="width: 32px; height: 32px;">
          <i class="fas fa-comment-alt"></i>
        </div>
        <span class="ml-2 font-weight-bold">Hỗ trợ trực tuyến</span>
      </div>
      <div class="d-flex">
        <button class="btn btn-sm btn-outline-secondary border-0 mr-2" onclick="clearChat()" title="Xoá đoạn chat">
          <i class="fas fa-broom"></i>
        </button>
        <button class="btn btn-sm btn-outline-secondary border-0" onclick="closeChat()" title="Đóng">
          <i class="fas fa-times"></i>
        </button>
      </div>
    </div>

    <div class="card-body px-3 py-2 bg-light" id="chatBox" style="height: 300px; overflow-y: auto; font-size: 14px;">
    </div>

    <div class="card-footer bg-white px-3 py-2 border-top">
      <div class="input-group">
        <input type="text" id="message" class="form-control border rounded-pill" placeholder="Nhập tin nhắn..."
          onkeydown="handleKey(event)">
        <div class="input-group-append ml-2">
          <button id="sendBtn" class="btn btn-outline-primary rounded-pill px-3" onclick="sendMessage()">
            <i class="fas fa-paper-plane"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  let lastActivity = Date.now();
  let isWaiting = false;
  const chatBox = document.getElementById('chatBox');

  function scrollToBottom(smooth = true) {
    chatBox.scrollTo({
      top: chatBox.scrollHeight,
      behavior: smooth ? 'smooth' : 'auto'
    });
  }

  if (localStorage.getItem('chat_history')) {
    chatBox.innerHTML = localStorage.getItem('chat_history');
    document.getElementById('chat-indicator').style.display = 'block';
    setTimeout(() => scrollToBottom(false), 100);
  }

  document.getElementById('chat-toggle').addEventListener('click', () => {
    document.getElementById('chat-box').style.display = 'block';
    document.getElementById('chat-toggle').style.display = 'none';
    document.getElementById('chat-indicator').style.display = 'none';
    setTimeout(scrollToBottom, 100);
  });

  function closeChat() {
    document.getElementById('chat-box').style.display = 'none';
    document.getElementById('chat-toggle').style.display = 'inline-block';
  }

  function clearChat() {
    chatBox.innerHTML = '';
    localStorage.removeItem('chat_history');

    fetch('/chat', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ reset: '1' })
    })
      .then(() => {
        // 👉 Sau khi xóa session, hiển thị lời chào mặc định
        const chao = `<div class="text-left mb-2">
      <span class="badge badge-info">Bot</span>
      <div class="bg-white border rounded p-2 d-inline-block mt-1">
        Chào bạn! Bạn cần tư vấn quần áo gì? Hãy cho tôi biết chiều cao, cân nặng, giới tính hoặc phong cách bạn thích để tôi gợi ý chính xác nhé.
      </div>
    </div>`;
        chatBox.innerHTML = chao;
        scrollToBottom();
        localStorage.setItem('chat_history', chatBox.innerHTML);
      });
  }

  function handleKey(event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      sendMessage();
    }
  }

  function sendMessage() {
    if (isWaiting) return;
    const messageInput = document.getElementById('message');
    const sendBtn = document.getElementById('sendBtn');
    const message = messageInput.value.trim();
    if (!message) return;
    const loadingId = 'loading-dots-' + Date.now();

    chatBox.innerHTML += `<div class="text-right mb-2">
      <span class="badge badge-success">Bạn</span>
      <div class="bg-white border rounded p-2 d-inline-block mt-1">${message}</div>
    </div>`;
    chatBox.innerHTML += `<div id="${loadingId}" class="mb-2">
      <span class="badge badge-info">Bot</span>
      <div class="bg-white border rounded p-2 d-inline-block mt-1 dots">Đang trả lời</div>
    </div>`;
    scrollToBottom();
    localStorage.setItem('chat_history', chatBox.innerHTML);
    messageInput.value = '';
    isWaiting = true;
    sendBtn.disabled = true;

    fetch('http://127.0.0.1:8000/chat', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ message })
    })
      .then(res => res.json())
      .then(data => {
        document.getElementById(loadingId)?.remove();
        let replyContent = data.reply;
        replyContent = replyContent.replace(/ - (\d{3,}[.,]?\d*)đ/g, '<br><b>Giá:</b> $1đ');
        const isProductList = replyContent.includes('<ul>') && replyContent.includes('<li>');
        const formatted = isProductList
          ? `<div class="card border mt-2 p-2 bg-white">${replyContent}</div>`
          : `<div class="bg-white border rounded p-2 d-inline-block mt-1">${replyContent}</div>`;

        chatBox.innerHTML += `<div class="text-left mb-2">
          <span class="badge badge-info">Bot</span>
          ${formatted}
        </div>`;
        scrollToBottom();
        localStorage.setItem('chat_history', chatBox.innerHTML);
        isWaiting = false;
        sendBtn.disabled = false;
      })
      .catch(() => {
        const loading = document.getElementById(loadingId);
        if (loading) loading.innerHTML = `<span class="badge badge-danger">Bot</span><div class="text-danger mt-1">Đã xảy ra lỗi, vui lòng thử lại.</div>`;
        isWaiting = false;
        sendBtn.disabled = false;
      });
  }

  setInterval(() => {
    if (Date.now() - lastActivity >= 600000) {
      fetch('/chat', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ reset: '1' })
      }).then(() => {
        chatBox.innerHTML = '';
        localStorage.removeItem('chat_history');
      });
    }
  }, 60000);

  document.getElementById('message').addEventListener('input', () => {
    lastActivity = Date.now();
  });

  const style = document.createElement('style');
  style.innerHTML = `
    .dots::after {
      content: '';
      animation: dots 1.5s steps(3, end) infinite;
      display: inline-block;
      width: 1em;
    }
    @keyframes dots {
      0% { content: ''; }
      33% { content: '.'; }
      66% { content: '..'; }
      100% { content: '...'; }
    }
    #chatBox ul {
      padding-left: 1rem;
      margin-bottom: 0;
    }
    #chatBox li {
      margin-bottom: 0.75rem;
      list-style-type: disc;
    }
    #chatBox img {
      max-width: 80px;
      height: auto;
      margin-right: 10px;
      vertical-align: middle;
      border-radius: 6px;
    }
    #chatBox li a {
      text-decoration: none;
      color: #007bff;
    }
  `;
  document.head.appendChild(style);
</script>