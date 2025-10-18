// Chat open/close
const chatIcon = document.getElementById('chat-icon');
const chatWindow = document.getElementById('chat-window');
const closeChat = document.getElementById('close-chat');
const sendBtn = document.getElementById('send-btn');
const chatInput = document.getElementById('chat-input');
const chatMessages = document.getElementById('chat-messages');

chatIcon.addEventListener('click', () => {
  chatWindow.style.display = 'flex';
  loadMessages();
});

closeChat.addEventListener('click', () => {
  chatWindow.style.display = 'none';
});

// Load chat messages
function loadMessages() {
  fetch('customer/chat_api.php')
    .then(res => res.json())
    .then(data => {
      chatMessages.innerHTML = '';
      data.forEach(msg => {
        const div = document.createElement('div');
        div.className = `msg ${msg.sender === 'customer' ? 'sent' : 'received'}`;
        div.innerHTML = `<p>${msg.message}</p><small>${msg.date}</small>`;
        chatMessages.appendChild(div);
      });
      chatMessages.scrollTop = chatMessages.scrollHeight;
    });
}

// Send message
sendBtn.addEventListener('click', sendMessage);
chatInput.addEventListener('keypress', e => {
  if (e.key === 'Enter') sendMessage();
});

function sendMessage() {
  const message = chatInput.value.trim();
  if (!message) return;

  fetch('customer/chat_api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ message })
  })
    .then(res => res.json())
    .then(() => {
      chatInput.value = '';
      loadMessages();
    });
}

// Auto-refresh messages every 5 seconds
setInterval(loadMessages, 5000);
document.addEventListener('DOMContentLoaded', function() {
  // Cart icon button
  const cartBtn = document.querySelector('.icon-btn.cart-btn');
  if (cartBtn) {
    cartBtn.addEventListener('click', function(e) {
      e.preventDefault();
      window.location.href = 'cart.php';
    });
  }

  // Favorites (wishlist) icon button
  const favBtn = document.querySelector('.icon-btn[title="favorites"]');
  if (favBtn) {
    favBtn.addEventListener('click', function(e) {
      e.preventDefault();
      window.location.href = 'customer/my_wishlist.php';
    });
  }

  // Avatar/profile icon
  const avatarLink = document.querySelector('.avatar a');
  if (avatarLink) {
    avatarLink.addEventListener('click', function(e) {
      e.preventDefault();
      window.location.href = 'customer/my_account.php';
    });
  }

  // (Optional) Notifications icon - redirect or modal as you wish
  const notifBtn = document.querySelector('.icon-btn[title="notifications"]');
  if (notifBtn) {
    notifBtn.addEventListener('click', function(e) {
      e.preventDefault();
      // Example: window.location.href = 'notifications.php'; or open a modal
    });
  }
});
