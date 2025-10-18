function removeRow(btn) {
    var row = btn.closest('tr');
    if(row) {
      row.parentNode.removeChild(row);
      updateProductCount();
    }
  }
  function updateProductCount() {
    var count = document.querySelectorAll('.wishlist-table tbody tr').length;
    document.getElementById('productCount').innerText = count;
  }











  const ownerProfile = "https://i.imgur.com/qIufhof.png";
  const userProfile = "https://randomuser.me/api/portraits/women/68.jpg";

  function createMessageRow(type, name, text, profile, time) {
    return `
      <div class="message-row ${type}">
        ${type === 'owner' ? `<img class="profile-img" src="${profile}" alt="Owner">` : ''}
        <div class="message-bubble">
          <span class="message-name">${name}</span>
          <span>${text}</span>
          <span class="message-time">${time}</span>
        </div>
        ${type === 'user' ? `<img class="profile-img" src="${profile}" alt="Me">` : ''}
      </div>`;
  }

  function formatTime(date) {
    let h = date.getHours(), m = date.getMinutes();
    let ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    m = m < 10 ? '0' + m : m;
    return `${h}:${m} ${ampm}`;
  }

  var chatIcon = document.getElementById('chat-icon');
  var chatWindow = document.getElementById('chat-window');
  var closeChat = document.getElementById('close-chat');
  var chatMessages = document.getElementById('chat-messages');
  var chatInput = document.getElementById('chat-input');
  var sendBtn = document.getElementById('send-btn');
  var faqBar = document.getElementById('faq-bubbles-bar');

  var showWelcome = true;
  var welcomeMessage = createMessageRow(
    'owner',
    'Company',
    "Welcome! Feel free to chat with us about products or questions.",
    ownerProfile,
    formatTime(new Date())
  );

  chatIcon.addEventListener('click', function() {
    if (chatWindow.classList.contains('hidden')) {
      chatWindow.classList.remove('hidden');
      if (chatMessages.innerHTML.trim() === "" && showWelcome) {
        chatMessages.innerHTML = welcomeMessage;
        chatMessages.scrollTop = chatMessages.scrollHeight;
        showWelcome = false;
      }
    } else {
      chatWindow.classList.add('hidden');
    }
  });

  closeChat.addEventListener('click', function() {
    chatWindow.classList.add('hidden');
  });

  // FAQ bubble click = send question and answer to chat
  faqBar.addEventListener('click', function(event) {
    if (event.target.classList.contains('faq-btn')) {
      var userMsg = event.target.textContent;
      var answer = event.target.getAttribute('data-answer');
      chatMessages.innerHTML += createMessageRow(
        'user',
        'Me',
        userMsg,
        userProfile,
        formatTime(new Date())
      );
      chatMessages.scrollTop = chatMessages.scrollHeight;
      setTimeout(function() {
        chatMessages.innerHTML += createMessageRow(
          'owner',
          'Shop Owner',
          answer,
          ownerProfile,
          formatTime(new Date())
        );
        chatMessages.scrollTop = chatMessages.scrollHeight;
      }, 700);
    }
  });

  sendBtn.addEventListener('click', sendUserMessage);
  chatInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') sendUserMessage();
  });

  function sendUserMessage() {
    var text = chatInput.value.trim();
    if (text === '') return;
    chatMessages.innerHTML += createMessageRow(
      'user',
      'Me',
      text,
      userProfile,
      formatTime(new Date())
    );
    chatInput.value = '';
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  document.addEventListener('DOMContentLoaded', function() {
// Make the entire card clickable for product-view, except on buttons
document.querySelectorAll('article.card').forEach(function(card) {
  card.style.cursor = 'pointer';
  card.addEventListener('click', function(e) {
    if (e.target.closest('button')) return; // Ignore clicks on buttons
    var pnameEl = card.querySelector('.product-title');
    var pname = pnameEl ? pnameEl.textContent.trim().toLowerCase().replace(/'/g, '').replace(/ & /g, '-').replace(/\s+/g, '-') : 'product';
    window.location.href = 'product-view.php?product=' + encodeURIComponent(pname);
  });
});

// Make the wishlist button inside the card go to wishlist.php
document.querySelectorAll('.hover-icons button[title="Wishlist"]').forEach(function(btn) {
  btn.addEventListener('click', function(e) {
    e.stopPropagation(); // Prevents the card click event from firing
    window.location.href = 'wishlist.php';
  });
});
});



document.addEventListener('DOMContentLoaded', function() {
// Cart button click
var cartBtn = document.querySelector('.icon-btn.cart-btn');
if (cartBtn) {
  cartBtn.style.cursor = 'pointer';
  cartBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    window.location.href = 'shopping-cart.php';
  });
}
// Favorites button click
var favBtn = document.querySelector('.icon-btn[title="favorites"]');
if (favBtn) {
  favBtn.style.cursor = 'pointer';
  favBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    window.location.href = 'wishlist.php';
  });
}
// Avatar icon click
var avatarLink = document.querySelector('.avatar a');
if (avatarLink) {
  avatarLink.style.cursor = 'pointer';
  avatarLink.addEventListener('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    window.location.href = 'profile.php';
  });
}
})

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('button.action-btn').forEach(button => {
      button.addEventListener('click', () => {
        window.location.href = 'shopping-cart.php';
      });
    });
  });
  
