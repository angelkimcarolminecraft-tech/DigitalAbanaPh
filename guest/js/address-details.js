function generateBarangays(start, end) {
    let arr = [];
    for(let i=start;i<=end;i++) arr.push("Barangay " + i);
    return arr;
  }
  
  // PRODUCTS FOR ORDER SUMMARY
  const summaryProducts = [
    { name: "Product A", price: 15.99, qty: 2, color: "RED", size: 32, img: "https://dummyimage.com/50x56/ededed/dedede&text=A" },
    { name: "Product B", price: 10.99, qty: 1, color: "BLUE", size: 34, img: "https://dummyimage.com/50x56/ededed/dedede&text=B" },
    { name: "Product C", price: 5.99, qty: 3, color: "GREEN", size: 28, img: "https://dummyimage.com/50x56/ededed/dedede&text=C" }
  ];
  const shippingCost = 8.99;
  function renderSummary() {
    let tbody = document.getElementById('summary-body');
    let subtotal = 0;
    let count = 0;
    tbody.innerHTML = '';
    for(let item of summaryProducts) {
      subtotal += item.price * item.qty;
      count += item.qty;
      let tr = document.createElement('tr');
      tr.innerHTML = `<td><div class="summary-item-row"><img class="summary-img" src="${item.img}"><div class="summary-product-info">${item.name}<br><span style="font-size:12px; color:#888;">Color: ${item.color}<br>Size: ${item.size}</span></div></div></td><td>${item.qty}</td><td>${item.price.toFixed(2)}₱</td>`;
      tbody.appendChild(tr);
    }
    document.getElementById('summary-items').textContent = count;
    document.getElementById('summary-subtotal').textContent = subtotal.toFixed(2) + " ₱";
    document.getElementById('summary-shipping').textContent = shippingCost.toFixed(2) + " ₱";
    document.getElementById('summary-total').textContent = (subtotal + shippingCost).toFixed(2) + " ₱";
  }
  renderSummary();
  document.getElementById('address-form').onsubmit = function (e) {
    e.preventDefault();
    alert('Address saved. Proceeding to payment...');
  };
  
  const phData = {
    "Metro Manila": {
      "Manila": {
        "Sampaloc": ["Brgy 400", "Brgy 401"],
        "Tondo": generateBarangays(287, 300)
      },
      "Quezon City": { "Cubao": ["Brgy 101", "Brgy 102"], "Diliman": ["Brgy 301", "Brgy 302"] }
    },
    "Mindanao": { "Davao del Sur": { "Davao City": ["Brgy Talomo", "Brgy Buhangin"] } },
    "Visayas": { "Cebu": { "Cebu City": ["Brgy Lahug", "Brgy Guadalupe"] } },
    "North Luzon": { "Ilocos Norte": { "Laoag": ["Brgy 1", "Brgy 2"] } },
    "South Luzon": { "Laguna": { "Calamba": ["Brgy Real", "Brgy Lecheria"] } }
  };
  
  let picked = { region:'', province:'', city:'', brgy:'' };
  
  function showCityDropdown() {
    document.getElementById('city-modal-dropdown').classList.remove('hidden');
    citySwitchTab('Region');
    document.addEventListener('mousedown', cityOutsideClickListener);
  }
  function hideCityDropdown() {
    document.getElementById('city-modal-dropdown').classList.add('hidden');
    document.removeEventListener('mousedown', cityOutsideClickListener);
  }
  function cityOutsideClickListener(event) {
    const modal = document.getElementById('city-modal-dropdown');
    const field = document.getElementById('city-picker-input');
    if (!modal.contains(event.target) && event.target !== field) hideCityDropdown();
  }
  function citySwitchTab(tab) {
    ["Region","Province","City","Barangay"].forEach(id=>{
      document.getElementById('tab'+id).classList.remove('active');
      document.getElementById('panel'+id).classList.add('hidden');
    });
    document.getElementById('tab'+tab).classList.add('active');
    document.getElementById('panel'+tab).classList.remove('hidden');
    cityRenderTab(tab);
  }
  function cityRenderTab(tab) {
    if(tab==='Region') {
      let html = '';
      Object.keys(phData).forEach(region => {
        html += `<div class="tab-list-item${picked.region===region?' selected':''}" onclick="citySelectRegion('${region}')">${region}</div>`;
      });
      document.getElementById('panelRegion').innerHTML = html;
    }
    else if(tab==='Province' && picked.region) {
      let html = '';
      Object.keys(phData[picked.region]).forEach(prov => {
        html += `<div class="tab-list-item${picked.province===prov?' selected':''}" onclick="citySelectProvince('${prov}')">${prov}</div>`;
      });
      document.getElementById('panelProvince').innerHTML = html;
    }
    else if(tab==='City' && picked.region && picked.province) {
      let html = '';
      Object.keys(phData[picked.region][picked.province]).forEach(city => {
        html += `<div class="tab-list-item${picked.city===city?' selected':''}" onclick="citySelectCity('${city}')">${city}</div>`;
      });
      document.getElementById('panelCity').innerHTML = html;
    }
    else if(tab==='Barangay') {
      if(picked.region && picked.province && picked.city) {
        let html = '';
        let list = phData[picked.region][picked.province][picked.city];
        if(Array.isArray(list)) {
          list.forEach(brgy => {
            html += `<div class="tab-list-item${picked.brgy===brgy?' selected':''}" onclick="citySelectBrgy('${brgy}')">${brgy}</div>`;
          });
          document.getElementById('panelBarangay').innerHTML = html;
        } else {
          document.getElementById('panelBarangay').innerHTML = '<div style="padding:12px;color:#888;">No barangays found</div>';
        }
      } else {
        document.getElementById('panelBarangay').innerHTML = '<div style="padding:12px;color:#888;">Please select Region, Province, and City first.</div>';
      }
    }
  }
  function citySelectRegion(region) {
    picked.region = region; picked.province=""; picked.city=""; picked.brgy="";
    citySwitchTab("Province");
  }
  function citySelectProvince(prov) {
    picked.province = prov; picked.city=""; picked.brgy="";
    citySwitchTab("City");
  }
  function citySelectCity(city) {
    picked.city=city;picked.brgy="";
    citySwitchTab("Barangay");
  }
  function citySelectBrgy(brgy) {
    picked.brgy=brgy;
    document.getElementById('city-picker-input').value = [picked.region,picked.province,picked.city,picked.brgy].join(", ");
    hideCityDropdown();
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


  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('address-form');
    if (form) {
      form.addEventListener('submit', function (event) {
        event.preventDefault(); // prevent form from auto submitting
        // Optionally do validation here
        window.location.href = 'payment.php'; // redirect to payment page
      });
    }
  });
  
  