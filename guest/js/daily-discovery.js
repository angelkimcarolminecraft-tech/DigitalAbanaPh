const products = [
    { id: 1, name: "..", price: 180, oldPrice: 240, category: 'Skin Care', skinType:["All"], rating: 4, reviews: 149, promotion:["Sale"], availability:"In Stock", badge: "Sale", badgeClass:"", brand: "ABC", image:"im1.jpg" },
    { id: 2, name: "Wireless Headphones", price: 590, oldPrice: 890, category: 'Electronics', skinType:["All"], rating: 5, reviews: 320, promotion:["New"], availability:"In Stock", badge: "New", badgeClass:"new", brand: "DEF", image:"im3.jpg" },
    { id: 3, name: "Leather Handbag", price: 750, oldPrice: 900, category: 'Fashion', skinType:["All"], rating: 4, reviews: 87, promotion:[], availability:"In Stock", badge: "", brand: "GHI", image:"im2.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 5, name: "Mikup", price: 600, oldPrice: 1000, category: 'Makeup', skinType:["All"], rating: 5, reviews: 3, promotion:["Sale","Best"], availability:"In Stock", badge: "-15%", badgeClass:"sale", brand: "ABC", image:"vegi.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
     { id: 4, name: "Modern Chair", price: 850, oldPrice: 1000, category: 'Home Design', skinType:["All"], rating: 3, reviews: 42, promotion:["Sale"], availability:"Out of Stock", badge: "-15%", badgeClass:"", brand: "DEF", image:"im4.jpg" },
    // Add more products as needed to test 20+ per page
  ];

  // Shuffle the array once on page load
  function shuffleArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      [array[i], array[j]] = [array[j], array[i]];
    }
    return array;
  }
  const shuffledProducts = shuffleArray(products.slice());

  const productsPerPage = 20;
  let currentPage = 1;
  const productGrid = document.querySelector('.cards-grid');

  function renderStars(rating) {
    let stars = '';
    for (let i = 0; i < 5; i++) {
      stars += (i < Math.floor(rating)) ? '★' : '☆';
    }
    return stars;
  }

  function renderProducts(productSubset) {
    productGrid.innerHTML = '';
    if (productSubset.length === 0) {
      productGrid.innerHTML = '<p>No products found.</p>';
      return;
    }
    productSubset.forEach(p => {
      const card = document.createElement('article');
      card.className = 'card';
      card.innerHTML = `
        ${p.badge ? `<div class="card-badge ${p.badgeClass}">${p.badge}</div>` : ''}
        <div class="img-hover-wrap">
          <img src="${p.image}" alt="${p.name}" class="img-wrap" />
          <div class="hover-icons">
            <button title="Quick View" class="icon-eye"><i class="fa-regular fa-eye"></i></button>
            <button title="Wishlist" class="icon-heart"><i class="fa-regular fa-heart"></i></button>
          </div>
        </div>
        <div class="card-info">
          <p class="category">${p.category}</p>
          <h3 class="product-title">${p.name}</h3>
          <p><strong>Brand:</strong> ${p.brand}</p>
          <div class="rating">${renderStars(p.rating)} <span class="count">(${p.reviews})</span></div>
          <div class="price-row">
            <div class="price-labels">
              <span class="price">₱${p.price}</span>
              ${p.oldPrice ? `<span class="old-price">₱${p.oldPrice}</span>` : ''}
            </div>
            <button class="add-btn"><span>+</span> Add</button>
          </div>
        </div>
      `;
      productGrid.appendChild(card);
    });
  }

  function renderProductsPage(page) {
    const start = (page - 1) * productsPerPage;
    const end = start + productsPerPage;
    renderProducts(shuffledProducts.slice(start, end));
  }

  function updatePaginationButtons(totalPages, current) {
    document.getElementById('prev-btn').disabled = current === 1;
    document.getElementById('next-btn').disabled = current === totalPages;

    document.querySelectorAll('.page-btn').forEach(btn => btn.classList.remove('active'));

    if (totalPages >= 1) {
      const p1 = document.getElementById('page1-btn');
      p1.style.display = 'inline-block';
      p1.textContent = '1';
      if (current === 1) p1.classList.add('active');
    } else {
      document.getElementById('page1-btn').style.display = 'none';
    }
    if (totalPages >= 2) {
      const p2 = document.getElementById('page2-btn');
      p2.style.display = 'inline-block';
      p2.textContent = '2';
      if (current === 2) p2.classList.add('active');
    } else {
      document.getElementById('page2-btn').style.display = 'none';
    }
  }

  document.getElementById('prev-btn').onclick = () => {
    if (currentPage > 1) {
      currentPage--;
      renderProductsPage(currentPage);
      updatePaginationButtons(Math.ceil(shuffledProducts.length / productsPerPage), currentPage);
    }
  };

  document.getElementById('next-btn').onclick = () => {
    const totalPages = Math.ceil(shuffledProducts.length / productsPerPage);
    if (currentPage < totalPages) {
      currentPage++;
      renderProductsPage(currentPage);
      updatePaginationButtons(totalPages, currentPage);
    }
  };

  document.getElementById('page1-btn').onclick = () => {
    currentPage = 1;
    renderProductsPage(currentPage);
    updatePaginationButtons(Math.ceil(shuffledProducts.length / productsPerPage), currentPage);
  };

  document.getElementById('page2-btn').onclick = () => {
    currentPage = 2;
    renderProductsPage(currentPage);
    updatePaginationButtons(Math.ceil(shuffledProducts.length / productsPerPage), currentPage);
  };

  // Initialize page display & pagination on load
  renderProductsPage(currentPage);
  updatePaginationButtons(Math.ceil(shuffledProducts.length / productsPerPage), currentPage);


  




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


// Open Quick View modal
document.querySelectorAll('.hover-icons button[title="Quick View"]').forEach(btn => {
btn.addEventListener('click', function(e) {
e.preventDefault();
document.getElementById('quickViewBackdrop').classList.add('active');
document.getElementById('quickViewModal').classList.add('active');
document.body.style.overflow = 'hidden';
});
});
// Close modal
document.getElementById('quickViewBackdrop').addEventListener('click', closeQuickViewModal);
document.getElementById('closeQuickView').addEventListener('click', closeQuickViewModal);
function closeQuickViewModal() {
document.getElementById('quickViewBackdrop').classList.remove('active');
document.getElementById('quickViewModal').classList.remove('active');
document.body.style.overflow = '';
}

// Thumbnails switching
document.querySelectorAll('#quickViewModal .thumbnail').forEach(thumb => {
thumb.addEventListener('click', function() {
document.querySelector('#quickViewModal .thumbnail.selected').classList.remove('selected');
thumb.classList.add('selected');
const img = thumb.querySelector('img');
document.getElementById('main-image').src = img.src;
});
});

// Quantity stepper
let qty = 1;
const qtyElem = document.getElementById('qty');
document.getElementById('increment-button').onclick = () => { qty++; qtyElem.textContent = qty; };
document.getElementById('decrement-button').onclick = () => { if(qty > 1) qty--; qtyElem.textContent = qty; };

// Wishlist toggle
document.getElementById('wishlist-btn').addEventListener('click', function() {
this.classList.toggle('active');
this.querySelector('i').classList.toggle('fa-regular');
this.querySelector('i').classList.toggle('fa-solid');
});

// Copy link
document.getElementById('copylink-btn').addEventListener('click', function() {
navigator.clipboard.writeText(window.location.href)
.then(() => alert('Link copied to clipboard!'), err => alert('Failed to copy: ' + err));
});

// Image zoom
const mainImageContainer = document.getElementById('main-image-container');
const mainImage = document.getElementById('main-image');
mainImageContainer.addEventListener('mousemove', function(e) {
const rect = mainImageContainer.getBoundingClientRect();
const x = ((e.clientX - rect.left) / rect.width) * 100;
const y = ((e.clientY - rect.top) / rect.height) * 100;
mainImage.style.transform = 'scale(1.23)';
mainImage.style.transformOrigin = x + '% ' + y + '%';
});
mainImageContainer.addEventListener('mouseleave', function() {
mainImage.style.transform = '';
mainImage.style.transformOrigin = 'center center';
});