<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>HR ChatBot</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: rgb(228, 236, 124);
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    .chat-container {
      width: 100%;
      max-width: 600px;
      margin: 0 auto;
      background: #fff;
      border-radius: 10px 10px 0 0;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      height: 100vh;
    }

    .chat-header {
      background-color: #25D366;
      color: white;
      padding: 15px;
      text-align: center;
      font-size: 18px;
    }

    #chat-box {
      flex: 1;
      overflow-y: auto;
      background: #f5f5f5;
      padding: 10px;
    }

    .chat-message {
      display: flex;
      margin-bottom: 15px;
      padding: 0 10px;
      animation: fadeInSlide 0.3s ease;
    }

    .chat-message.bot {
      flex-direction: row;
    }

    .chat-message.user {
      flex-direction: row-reverse;
    }

    .chat-avatar {
      width: 40px;
      height: 40px;
      background: #ccc;
      border-radius: 50%;
      margin: 0 10px;
      overflow: hidden;
    }

    .chat-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .chat-bubble {
      padding: 10px 15px;
      border-radius: 20px;
      max-width: 75%;
      position: relative;
      word-break: break-word;
    }

    .bot .chat-bubble {
      background: #f0f0f0;
    }

    .user .chat-bubble {
      background: #dcf8c6;
      text-align: right;
    }

    .chat-timestamp {
      font-size: 10px;
      color: #777;
      margin-top: 3px;
    }

    .chat-input {
      display: flex;
      border-top: 1px solid #ccc;
      background: #fff;
    }

    .chat-input input {
      flex: 1;
      border: none;
      padding: 12px;
      font-size: 14px;
    }

    .chat-input button {
      background: #25D366;
      color: white;
      border: none;
      padding: 0 20px;
    }

    #quick-questions {
      padding: 10px;
      border-top: 1px solid #ddd;
      background: #fff;
      overflow-x: auto;
    }

    @keyframes fadeInSlide {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media screen and (max-width: 480px) {
      .chat-bubble {
        max-width: 85%;
      }

      .chat-header {
        font-size: 16px;
        padding: 10px;
      }

      .chat-input input {
        padding: 10px;
        font-size: 13px;
      }

      .chat-input button {
        padding: 0 15px;
        font-size: 13px;
      }
    }
  </style>
</head>
<body>

<div class="chat-container">
  <div class="chat-header">
    🤖 HR POYYOU ChatBot<br>
    <small class="text-white-50">Online • Aktif sekarang</small>
  </div>

  <div id="chat-box" class="d-flex flex-column"></div>

  <div id="quick-questions" class="d-flex flex-nowrap gap-2">
    <button class="btn btn-outline-secondary btn-sm">Sisa cuti saya?</button>
    <button class="btn btn-outline-secondary btn-sm">Kapan gaji cair?</button>
    <button class="btn btn-outline-secondary btn-sm">Bagaimana absen koreksi?</button>
  </div>

  <form id="chat-form" class="chat-input">
    <input type="text" name="message" id="message" placeholder="Tulis pertanyaan Anda..." autocomplete="off" required>
    <button type="submit">Send</button>
  </form>
</div>

<script>
  const form = document.getElementById('chat-form');
  const chatBox = document.getElementById('chat-box');
  const quickButtons = document.querySelectorAll('#quick-questions button');

  function getTimeNow() {
    return new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  }

  function addUserMessage(message) {
    const time = getTimeNow();
    chatBox.insertAdjacentHTML('beforeend', `
      <div class="chat-message user">
        <div class="chat-avatar">
          <img src="man.png" alt="user">
        </div>
        <div class="chat-bubble">
          ${message}
          <div class="chat-timestamp">${time}</div>
        </div>
      </div>
    `);
  }

  function addBotTyping() {
    chatBox.insertAdjacentHTML('beforeend', `
      <div id="typing" class="chat-message bot text-muted">
        <div class="chat-avatar">
          <img src="bot.png" alt="bot">
        </div>
        <div class="chat-bubble">🤖 sedang mengetik...</div>
      </div>
    `);
  }

  function addBotMessage(data) {
    const time = getTimeNow();
    const typingBubble = document.getElementById('typing');
    if (typingBubble) typingBubble.remove();

    chatBox.insertAdjacentHTML('beforeend', `
      <div class="chat-message bot">
        <div class="chat-avatar">
          <img src="bot.png" alt="bot">
        </div>
        <div class="chat-bubble">
           ${data}
          <div class="chat-timestamp">${time}</div>
        </div>
      </div>
    `);
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const messageInput = document.getElementById('message');
    const message = messageInput.value.trim();
    if (!message) return;

    addUserMessage(message);
    addBotTyping();
    chatBox.scrollTop = chatBox.scrollHeight;
    messageInput.value = '';
    messageInput.focus();

    fetch('chat.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'question=' + encodeURIComponent(message)
    })
    .then(res => res.text())
    .then(data => addBotMessage(data));
  });

  quickButtons.forEach(button => {
    button.addEventListener('click', () => {
      document.getElementById('message').value = button.textContent;
      form.dispatchEvent(new Event('submit'));
    });
  });
</script>

</body>
</html>
