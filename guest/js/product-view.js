
     // Product image thumbnail switching
     const thumbnails = document.querySelectorAll('.thumbnail');
     const mainImage = document.getElementById('main-image');
     thumbnails.forEach(thumb => {
       thumb.addEventListener('click', function() {
         document.querySelector('.thumbnail.selected').classList.remove('selected');
         thumb.classList.add('selected');
         const img = thumb.querySelector('img');
         mainImage.src = img.src;
       });
     });
     
     // Quantity stepper
     let qty = 1;
     const qtyElem = document.getElementById('qty');
     document.getElementById('increment').onclick = () => { qty++; qtyElem.textContent = qty; };
     document.getElementById('decrement').onclick = () => { if (qty > 1) qty--; qtyElem.textContent = qty; };
     
     // Product image zoom
     const mainImageContainer = document.getElementById('main-image-container');
     mainImageContainer.addEventListener('mousemove', function(e) {
       const rect = mainImageContainer.getBoundingClientRect();
       const x = ((e.clientX - rect.left) / rect.width) * 100;
       const y = ((e.clientY - rect.top) / rect.height) * 100;
       mainImage.style.transform = `scale(1.23)`;
       mainImage.style.transformOrigin = `${x}% ${y}%`;
     });
     mainImageContainer.addEventListener('mouseleave', function() {
       mainImage.style.transform = '';
       mainImage.style.transformOrigin = 'center center';
     });
     
     // Add to wishlist + copy link
     document.getElementById('wishlist-btn').addEventListener('click', function() {
       this.classList.toggle('active');
       this.querySelector('i').classList.toggle('fa-regular');
       this.querySelector('i').classList.toggle('fa-solid');
     });
     document.getElementById('copylink-btn').addEventListener('click', function() {
       navigator.clipboard.writeText(window.location.href)
         .then(() => alert('Link copied to clipboard!'), err => alert('Failed to copy: ' + err));
     });
     
     // Tab switching logic
     const tabs = document.querySelectorAll(".tab-btn");
     const tabContents = {
       tabDetails: document.getElementById("tabDetails"),
       tabInfo: document.getElementById("tabInfo"),
       tabReviews: document.getElementById("tabReviews"),
     };
     tabs.forEach((tab) => {
       tab.addEventListener("click", () => {
         tabs.forEach((t) => {
           t.classList.remove("active");
           t.setAttribute("aria-selected", "false");
           t.setAttribute("tabindex", "-1");
         });
         Object.values(tabContents).forEach((content) => {
           content.hidden = true;
         });
         tab.classList.add("active");
         tab.setAttribute("aria-selected", "true");
         tab.setAttribute("tabindex", "0");
         const id = tab.getAttribute("aria-controls");
         tabContents[id].hidden = false;
         tabContents[id].focus();
       });
     });
     
     
     
     
     
     // =======================
     // REVIEW DATA AND STATE
     // =======================
     let reviewArr = [];
     let editingIndex = -1;
     let replyingToReviewIndex = null;
     let replyingToReplyIndex = null;
     let filesArray = [];
     let starRating = 0;
     
     // =======================
     // DOM ELEMENTS
     // =======================
     const reviewsContainer = document.getElementById('reviewsContainer');
     const readMoreBtn = document.getElementById('readMoreBtn');
     const openReviewBtn = document.getElementById('openReviewModal');
     const reviewModal = document.getElementById('reviewModal');
     const modalBackdrop = document.getElementById('modalBackdrop');
     const cancelModalBtn = document.getElementById('cancelModal');
     const reviewForm = document.getElementById('modalForm');
     const starContainer = document.getElementById('starContainer');
     const dropzone = document.getElementById('dropzone');
     const previewImages = document.getElementById('previewImages');
     const dropzoneText = document.getElementById('dropzoneText');
     const replyModal = document.getElementById('replyModal');
     const replyModalBackdrop = document.getElementById('replyModalBackdrop');
     const replyForm = document.getElementById('replyForm');
     const cancelReplyModal = document.getElementById('cancelReplyModal');
     const replyTextarea = document.getElementById('replyTextarea');
     
     // =======================
     // RENDER REVIEWS
     // =======================
     function renderReviews() {
       reviewsContainer.classList.remove('scrollable-reviews');
       reviewsContainer.innerHTML = '';
       let shown = Math.min(5, reviewArr.length);
       for (let i = 0; i < shown; i++) {
         reviewsContainer.appendChild(renderReviewItem(reviewArr[i], i));
       }
       readMoreBtn.style.display = reviewArr.length > 5 ? 'block' : 'none';
     }
     readMoreBtn.addEventListener('click', function () {
       reviewsContainer.classList.add('scrollable-reviews');
       reviewsContainer.innerHTML = '';
       reviewArr.forEach((review, index) => {
         reviewsContainer.appendChild(renderReviewItem(review, index));
       });
       readMoreBtn.style.display = 'none';
     });
     
     // =======================
     // REVIEW ITEM (INCLUDES REPLY RENDERING)
     // =======================
     function renderReviewItem(review, index) {
       const { name, dateTime, stars, headline, text, images = [], replies = [] } = review;
       const div = document.createElement('div');
       div.className = 'review-item';
     
       const showRepliesBtn = replies.length
         ? `<button class="show-replies-btn" type="button">Show Replies (${replies.length})</button>`
         : '';
     
       div.innerHTML = `
         <div class="review-profile-name-row">
           <div class="review-user-pic" style="background-image:url('https://via.placeholder.com/48/19bf38/FFFFFF?text=U')"></div>
           <div style="display: flex; flex-direction: column">
             <span class="review-user-name">${escapeHtml(name)}</span>
             <span class="review-date">${escapeHtml(dateTime)}</span>
           </div>
         </div>
         <div class="review-body">
           <div class="review-stars">${'★'.repeat(stars)}${'☆'.repeat(5 - stars)}</div>
           <div class="review-title">${escapeHtml(headline)}</div>
           <div class="review-text">${escapeHtml(text)}</div>
           <div class="review-images">
             ${images.map(url => `<img src="${url}" alt="review image">`).join('')}
           </div>
           <div class="review-actions-row">
             <button class="reply-btn review-action" type="button">Reply</button>
             <button class="review-action edit-btn" type="button">Edit</button>
             <button class="review-action delete-btn" type="button">Delete</button>
             ${showRepliesBtn}
           </div>
           <div class="review-replies"></div>
         </div>
       `;
     
       // ---- RENDER REPLIES (UI-FIXED MARKUP) ----
       const repliesContainer = div.querySelector('.review-replies');
       if (replies && replies.length) {
         replies.forEach((reply, rIdx) => {
           const replyDiv = document.createElement('div');
           replyDiv.className = 'review-reply';
           replyDiv.innerHTML = `
             <div class="reply-avatar-col">
               <div class="reply-user-pic" style="background-image:url('https://via.placeholder.com/32/19bf38/FFFFFF?text=U')"></div>
             </div>
             <div class="reply-main-col">
               <span class="reply-user-name">${escapeHtml(reply.name)}</span>
               <div class="reply-text">${escapeHtml(reply.text)}</div>
               <div class="reply-action-col">
                 <button class="reply-edit-btn reply-action" type="button">Edit</button>
                 <button class="reply-delete-btn reply-action" type="button">Delete</button>
               </div>
             </div>
           `;
           replyDiv.querySelector('.reply-edit-btn').addEventListener('click', function () {
             editReply(index, rIdx);
           });
           replyDiv.querySelector('.reply-delete-btn').addEventListener('click', function () {
             deleteReply(index, rIdx);
           });
           repliesContainer.appendChild(replyDiv);
         });
       }
     
       div.querySelector('.reply-btn').addEventListener('click', function () {
         openReplyModal(index);
       });
     
       if (replies && replies.length > 0) {
         const showRepliesButton = div.querySelector('.show-replies-btn');
         showRepliesButton.addEventListener('click', function () {
           if (repliesContainer.style.display === 'flex' || repliesContainer.style.display === '') {
             repliesContainer.style.display = 'none';
             showRepliesButton.textContent = `Show Replies (${replies.length})`;
           } else {
             repliesContainer.style.display = 'flex';
             showRepliesButton.textContent = `Hide Replies (${replies.length})`;
           }
         });
       }
     
       div.querySelector('.delete-btn').addEventListener('click', function () {
         if (confirm('Are you sure you want to delete this review?')) {
           reviewArr.splice(index, 1);
           renderReviews();
           updateRatings();
         }
       });
     
       div.querySelector('.edit-btn').addEventListener('click', function () {
         openModal();
         document.getElementById('headlineInput').value = headline;
         document.getElementById('reviewTextarea').value = text;
         starRating = stars;
         updateStars();
         editingIndex = index;
         filesArray = images.slice();
         renderPreviews();
       });
     
       return div;
     }
     
     // =======================
     // REPLY EDIT & DELETE LOGIC
     // =======================
     function editReply(reviewIdx, replyIdx) {
       const reply = reviewArr[reviewIdx].replies[replyIdx];
       openReplyModal(reviewIdx);
       replyTextarea.value = reply.text;
       replyingToReplyIndex = replyIdx;
     }
     function deleteReply(reviewIdx, replyIdx) {
       if (confirm('Are you sure you want to delete this reply?')) {
         reviewArr[reviewIdx].replies.splice(replyIdx, 1);
         renderReviews();
         updateRatings();
       }
     }
     
     // =======================
     // STAR RATING (CLICKABLE)
     // =======================
     function updateStars() {
       const stars = starContainer.querySelectorAll('.star-input');
       stars.forEach((star, idx) => {
         star.classList.toggle('selected', idx < starRating);
       });
     }
     starContainer.addEventListener('mouseover', function (e) {
       if (e.target.classList.contains('star-input')) {
         const val = parseInt(e.target.getAttribute('data-value'));
         starContainer.querySelectorAll('.star-input').forEach((s, i) => {
           s.classList.toggle('hover', i < val);
         });
       }
     });
     starContainer.addEventListener('mouseleave', function () {
       starContainer.querySelectorAll('.star-input').forEach(s => s.classList.remove('hover'));
     });
     starContainer.addEventListener('click', function (e) {
       if (e.target.classList.contains('star-input')) {
         starRating = parseInt(e.target.getAttribute('data-value'));
         updateStars();
       }
     });
     
     // =======================
     // IMAGE PREVIEW/UPLOAD AREA
     // =======================
     dropzone.addEventListener('dragover', function (e) {
       e.preventDefault();
       dropzone.classList.add('active');
     });
     dropzone.addEventListener('dragleave', function () {
       dropzone.classList.remove('active');
     });
     dropzone.addEventListener('drop', function (e) {
       e.preventDefault();
       dropzone.classList.remove('active');
       handleFiles(e.dataTransfer.files);
     });
     dropzone.addEventListener('click', function () {
       const input = document.createElement('input');
       input.type = 'file';
       input.multiple = true;
       input.accept = 'image/*';
       input.onchange = function (e) {
         handleFiles(e.target.files);
       };
       input.click();
     });
     function handleFiles(files) {
       for (let file of files) {
         if (file.type.startsWith('image')) {
           if (filesArray.length < 5) filesArray.push(file);
         }
       }
       renderPreviews();
     }
     function renderPreviews() {
       previewImages.innerHTML = '';
       if (filesArray.length) {
         dropzoneText.textContent = '';
       } else {
         dropzoneText.textContent = 'Drop files here to upload';
       }
       filesArray.forEach(file => {
         const url = URL.createObjectURL(file);
         const img = document.createElement('img');
         img.src = url;
         img.onload = () => URL.revokeObjectURL(url);
         previewImages.appendChild(img);
       });
     }
     
     // =======================
     // REVIEW FORM MODAL LOGIC
     // =======================
     function openModal() {
       reviewModal.classList.add('active');
       modalBackdrop.classList.add('active');
       document.body.style.overflow = 'hidden';
     }
     function closeModal() {
       reviewModal.classList.remove('active');
       modalBackdrop.classList.remove('active');
       document.body.style.overflow = '';
       reviewForm.reset();
       starRating = 0;
       updateStars();
       filesArray = [];
       previewImages.innerHTML = '';
       dropzoneText.textContent = 'Drop files here to upload';
       editingIndex = -1;
     }
     openReviewBtn.addEventListener('click', openModal);
     cancelModalBtn.addEventListener('click', closeModal);
     modalBackdrop.addEventListener('click', closeModal);
     
     // =======================
     // REVIEW FORM SUBMISSION
     // =======================
     reviewForm.addEventListener('submit', function (e) {
       e.preventDefault();
       if (starRating === 0) {
         alert('Please select a rating.');
         return;
       }
       const headline = document.getElementById('headlineInput').value.trim();
       const text = document.getElementById('reviewTextarea').value.trim();
       if (!headline || !text) return;
     
       let images = [];
       if (filesArray.length) {
         images = filesArray.map(f => URL.createObjectURL(f));
       }
     
       const now = new Date();
       const dateTime = now.toLocaleDateString() + ' ' +
                        now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
     
       if (editingIndex !== -1) {
         reviewArr[editingIndex] = {
           ...reviewArr[editingIndex],
           stars: starRating,
           headline,
           text,
           images,
           dateTime
         };
         editingIndex = -1;
       } else {
         reviewArr.unshift({
           name: 'You',
           dateTime,
           stars: starRating,
           headline,
           text,
           images,
           replies: []
         });
       }
       closeModal();
       renderReviews();
       updateRatings();
     });
     
     // =======================
     // REPLY MODAL LOGIC
     // =======================
     function openReplyModal(reviewIndex) {
       replyingToReviewIndex = reviewIndex;
       replyModal.classList.add('active');
       replyModalBackdrop.classList.add('active');
       document.body.style.overflow = 'hidden';
       replyTextarea.value = '';
       replyingToReplyIndex = null;
     }
     function closeReplyModal() {
       replyModal.classList.remove('active');
       replyModalBackdrop.classList.remove('active');
       document.body.style.overflow = '';
       replyForm.reset();
       replyingToReviewIndex = null;
       replyingToReplyIndex = null;
     }
     cancelReplyModal.addEventListener('click', closeReplyModal);
     replyModalBackdrop.addEventListener('click', closeReplyModal);
     
     replyForm.addEventListener('submit', function (e) {
       e.preventDefault();
       const text = replyTextarea.value.trim();
       if (!text) return;
       if (replyingToReviewIndex !== null) {
         if (typeof replyingToReplyIndex === 'number') {
           reviewArr[replyingToReviewIndex].replies[replyingToReplyIndex].text = text;
         } else {
           if (!reviewArr[replyingToReviewIndex].replies)
             reviewArr[replyingToReviewIndex].replies = [];
           reviewArr[replyingToReviewIndex].replies.push({
             name: 'User',
             text
           });
         }
       }
       closeReplyModal();
       renderReviews();
       updateRatings();
     });
     
     // =======================
     // CUSTOMER GENERAL RATING/AVERAGE UPDATE
     // =======================
     function updateRatings() {
       const total = reviewArr.length;
       let counts = [0, 0, 0, 0, 0, 0]; // counts[1] to counts[5], ignore [0]
       reviewArr.forEach(r => counts[r.stars]++);
       let avg = total > 0 ? reviewArr.map(r => r.stars).reduce((a, b) => a + b, 0) / total : 0;
     
       // Average rating text
       const avgScore = document.getElementById('avgScore');
       if (avgScore) avgScore.textContent = `${avg.toFixed(1)} out of 5`;
     
       // Total ratings
       const totalCount = document.getElementById('totalCount');
       if (totalCount) totalCount.textContent = `${total} global ratings`;
     
       // Big visual average stars
       const starVisuals = document.getElementById('starVisuals');
       if (starVisuals)
         starVisuals.textContent =
           total === 0 ? '☆☆☆☆☆' : '★'.repeat(Math.round(avg)) + '☆'.repeat(5 - Math.round(avg));
     
       // Rating bars and percents
       for (let i = 5; i >= 1; i--) {
         const percent = total === 0 ? 0 : Math.round((counts[i] * 100) / total);
         const percentElem = document.getElementById(`percent${i}`);
         const barElem = document.getElementById(`bar${i}`);
         if (percentElem) percentElem.textContent = `${percent}%`;
         if (barElem) barElem.style.width = `${percent}%`;
       }
     
       // Main product star rating (near main product title, if present)
       const mainStar = document.getElementById('mainStarRating');
       if (mainStar) {
         mainStar.textContent =
           total === 0 ? '☆☆☆☆☆' : '★'.repeat(Math.round(avg)) + '☆'.repeat(5 - Math.round(avg));
       }
     }
     
     // =======================
     // UTILITY
     // =======================
     function escapeHtml(txt) {
       const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
       return txt.replace(/[&<>"']/g, m => map[m]);
     }
     
     window.addEventListener('DOMContentLoaded', function () {
       renderReviews();
       updateRatings();
     });
     
     
     
     
     
     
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


     document.addEventListener('DOMContentLoaded', () => {
        // Add to cart buttons redirect
        document.querySelectorAll('button.add-cart-btn').forEach(button => {
          button.addEventListener('click', () => {
            window.location.href = 'shopping-cart.php';
          });
        });
      
        // Wishlist buttons redirect
        document.querySelectorAll('button.wishlist-btn').forEach(button => {
          button.addEventListener('click', () => {
            window.location.href = 'wishlist.php';
          });
        });
      });
      


     
     