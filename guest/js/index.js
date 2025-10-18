let currentIndex = 0;
const slides = document.querySelector(".slides");
const slideCount = document.querySelectorAll(".slide").length;
const dots = document.querySelectorAll(".dots button");
let autoSlide = null;

// --- Go to specific slide ---
function goToSlide(index) {
  currentIndex = (index + slideCount) % slideCount;
  slides.style.transition = "transform 0.4s ease-in-out";
  slides.style.transform = `translateX(-${currentIndex * 100}%)`;

  dots.forEach(dot => dot.classList.remove("active"));
  dots[currentIndex].classList.add("active");
}

// --- Autoplay ---
function startAutoSlide() {
  stopAutoSlide(); // ✅ clear first, so it never stacks
  autoSlide = setInterval(() => {
    goToSlide(currentIndex + 1);
  }, 4000);
}
function stopAutoSlide() {
  if (autoSlide) {
    clearInterval(autoSlide);
    autoSlide = null;
  }
}

// --- Dot navigation ---
dots.forEach((dot, index) => {
  dot.addEventListener("click", () => {
    stopAutoSlide();
    goToSlide(index);
    startAutoSlide();
  });
});

// --- Hover pause/resume ---
const heroSlider = document.querySelector(".hero-slider");
heroSlider.addEventListener("mouseenter", stopAutoSlide);
heroSlider.addEventListener("mouseleave", startAutoSlide);

// --- Drag/swipe (important part) ---
let startX = 0;
let isDragging = false;
let moveX = 0;

slides.addEventListener("mousedown", startDrag);
slides.addEventListener("touchstart", startDrag);

slides.addEventListener("mousemove", dragMove);
slides.addEventListener("touchmove", dragMove);

slides.addEventListener("mouseup", endDrag);
slides.addEventListener("mouseleave", endDrag);
slides.addEventListener("touchend", endDrag);

function startDrag(e) {
  stopAutoSlide(); // ✅ stop while dragging
  isDragging = true;
  startX = e.type.includes("mouse") ? e.pageX : e.touches[0].pageX;
  slides.style.transition = "none";
}

function dragMove(e) {
  if (!isDragging) return;
  let currentX = e.type.includes("mouse") ? e.pageX : e.touches[0].pageX;
  moveX = currentX - startX;
  slides.style.transform = `translateX(-${currentIndex * 100 - (moveX / slides.clientWidth) * 100}%)`;
}

function endDrag() {
  if (!isDragging) return;
  isDragging = false;

  // swipe threshold (25% of slide width)
  if (Math.abs(moveX) > slides.clientWidth * 0.25) {
    if (moveX > 0) {
      goToSlide(currentIndex - 1);
    } else {
      goToSlide(currentIndex + 1);
    }
  } else {
    goToSlide(currentIndex); // snap back
  }

  moveX = 0;
  startAutoSlide(); // ✅ restart clean autoplay after drag ends
}

// --- Init ---
goToSlide(0);
startAutoSlide();

    document.querySelectorAll(".add-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      // Redirect to another site (replace with your link)
      window.location.href = "product-view.html";
    });
  });



  const fcTrack = document.getElementById("fcSliderTrack");
let fcCards = Array.from(fcTrack.children);
const fcPrevBtn = document.querySelector(".fc-nav-btn.left");
const fcNextBtn = document.querySelector(".fc-nav-btn.right");
let fcIndex = 0, fcAutoPlayInterval;

function fcGetVisibleCards() {
  if (window.innerWidth <= 600) return 2;
  if (window.innerWidth <= 900) return 3;
  return 4;  // ✅ show 5 on desktop
}

function fcGetCardWidth() { return fcCards[0].offsetWidth; }
function fcUpdateSlider(animate = true) {
  const cardWidth = fcGetCardWidth();
  fcTrack.style.transition = animate ? "transform 0.8s ease" : "none";
  fcTrack.style.transform = `translateX(-${fcIndex * cardWidth}px)`;
}
function fcCloneCards() {
  const visible = fcGetVisibleCards();
  const total = fcCards.length;
  for (let i = total - visible; i < total; i++) fcTrack.insertBefore(fcCards[i].cloneNode(true), fcTrack.firstChild);
  for (let i = 0; i < visible; i++) fcTrack.appendChild(fcCards[i].cloneNode(true));
  fcCards = Array.from(fcTrack.children);
  fcIndex = visible;
  fcUpdateSlider(false);
}
function fcNextSlide() {
  fcIndex++; fcUpdateSlider();
  if (fcIndex >= fcCards.length - fcGetVisibleCards()) {
    setTimeout(() => { fcIndex = fcGetVisibleCards(); fcUpdateSlider(false); }, 800);
  }
}
function fcPrevSlide() {
  fcIndex--; fcUpdateSlider();
  if (fcIndex < fcGetVisibleCards()) {
    setTimeout(() => { fcIndex = fcCards.length - fcGetVisibleCards()*2; fcUpdateSlider(false); }, 800);
  }
}
function fcStartAutoPlay() { fcStopAutoPlay(); fcAutoPlayInterval = setInterval(fcNextSlide, 4000); }
function fcStopAutoPlay() { clearInterval(fcAutoPlayInterval); }

fcNextBtn.addEventListener("click", fcNextSlide);
fcPrevBtn.addEventListener("click", fcPrevSlide);
window.addEventListener("resize", () => fcUpdateSlider(false));
document.getElementById("fcSliderContainer").addEventListener("mouseenter", fcStopAutoPlay);
document.getElementById("fcSliderContainer").addEventListener("mouseleave", fcStartAutoPlay);

fcCloneCards(); 
fcStartAutoPlay();


 







 // Build slide content from data attributes
 document.querySelectorAll('.swiper-slide').forEach(slide => {
      const title = slide.dataset.title || "Promo Item";
      const discount = slide.dataset.discount || "";
      const link = slide.dataset.link || "#";
      const image = slide.dataset.image || "https://via.placeholder.com/600x400";

      slide.innerHTML = `
        <div class="promo-card" style="background-image: url('${image}')">
          <div class="promo-text">
            <h2>${title}</h2>
            <p>Get Upto <span>${discount}</span></p>
            <a href="${link}" class="btn">Shop Now</a>
          </div>
        </div>
      `;
    });

    // Initialize each slider independently (no autoplay, no sync)
    const swiper1 = new Swiper('.swiper1', {
      loop: false,
      pagination: { el: '.swiper-pagination1', clickable: true },
      grabCursor: true,
    });

    const swiper2 = new Swiper('.swiper2', {
      loop: false,
      pagination: { el: '.swiper-pagination2', clickable: true },
      grabCursor: true,
    });

    // Hide dots if only 1 slide
    [swiper1, swiper2].forEach(swiper => {
      if (swiper.slides.length <= 1) {
        swiper.pagination.el.style.display = "none";
        swiper.allowTouchMove = false;
      }
    });




// Featured Categories (cat-nav-buttons)
function catScrollLeft() {
  const slider = document.getElementById("catSlider");
  slider.scrollBy({
    left: -slider.clientWidth, // scroll left by container width
    behavior: "smooth"
  });
}

function catScrollRight() {
  const slider = document.getElementById("catSlider");
  slider.scrollBy({
    left: slider.clientWidth, // scroll right by container width
    behavior: "smooth"
  });
}

    
const catSlider = document.getElementById("catSlider");
let isDown = false;

let scrollLeft;

catSlider.addEventListener("mousedown", (e) => {
  isDown = true;
  startX = e.pageX - catSlider.offsetLeft;
  scrollLeft = catSlider.scrollLeft;
  catSlider.style.scrollBehavior = "auto"; // disable smooth while dragging
});

catSlider.addEventListener("mouseleave", () => { isDown = false; });
catSlider.addEventListener("mouseup", () => {
  isDown = false;
  catSlider.style.scrollBehavior = "smooth"; // re-enable smooth
});
catSlider.addEventListener("mousemove", (e) => {
  if (!isDown) return;
  e.preventDefault();
  const x = e.pageX - catSlider.offsetLeft;
  const walk = (x - startX) * 1.5; // drag speed multiplier
  catSlider.scrollLeft = scrollLeft - walk;
});

// --- Touch support ---
catSlider.addEventListener("touchstart", (e) => {
  isDown = true;
  startX = e.touches[0].pageX - catSlider.offsetLeft;
  scrollLeft = catSlider.scrollLeft;
  catSlider.style.scrollBehavior = "auto";
}, { passive: true });

catSlider.addEventListener("touchend", () => {
  isDown = false;
  catSlider.style.scrollBehavior = "smooth";
}, { passive: true });

catSlider.addEventListener("touchmove", (e) => {
  if (!isDown) return;
  const x = e.touches[0].pageX - catSlider.offsetLeft;
  const walk = (x - startX) * 1.5;
  catSlider.scrollLeft = scrollLeft - walk;
}, { passive: true });





/* CHAT */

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
  document.querySelectorAll('.category-card').forEach(function(card) {
    card.style.cursor = 'pointer';
    card.addEventListener('click', function() {
      var category = card.querySelector('h4').textContent.trim()
        .toLowerCase()
        .replace(/ & /g, '-')
        .replace(/\s+/g, '-');
      window.location.href = 'product-page.php?category=' + encodeURIComponent(category);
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
});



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


document.addEventListener('click', function(e) {
    const addBtn = e.target.closest('.add-btn');
    if (!addBtn) return;
    e.preventDefault();
    window.location.href = 'shopping-cart.php';
  });
  
