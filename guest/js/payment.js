let gcashDuration = 30*60; // 30 minutes in seconds
let gcashTimerInterval;
function generateGcashCode() {
  // Generate new code and QR
  let code = String(Math.floor(1000000000 + Math.random()*9000000000));
  let disp = code.substring(0,3) + " " + code.substring(3,6) + " " + code.substring(6);
  document.getElementById('gcash-qr').src = "https://api.qrserver.com/v1/create-qr-code/?data="+code+"&size=150x150";
  document.getElementById('gcash-code').textContent = disp;
  document.getElementById('gcash-gen-btn').style.display = "none";
  document.getElementById('gcash-qr-area').style.display = "";
  gcashDuration = 30*60;
  startGcashTimer();
}
function startGcashTimer() {
  let secLeft = gcashDuration;
  updateGcashTime(secLeft);
  clearInterval(gcashTimerInterval);
  gcashTimerInterval = setInterval(function(){
    secLeft--;
    if (secLeft < 0) { clearInterval(gcashTimerInterval); showGcashExpired(); return; }
    updateGcashTime(secLeft);
  },1000);
}
function updateGcashTime(secLeft) {
  let min = Math.floor(secLeft/60), sec = secLeft%60;
  document.getElementById('gcash-expiry').innerHTML = "Code Expires in <span id='gcash-timer'>" +
    (min<10?'0':'') + min + ":" + (sec<10?'0':'') + sec +
    "</span> Minutes";
}
function showGcashExpired() {
  document.getElementById('gcash-expiry').innerHTML = "<span style='color:#d9534f'>Code expired. <span class='qr-generate' onclick='generateGcashCode()'>Generate Code</span></span>";
  document.getElementById('gcash-gen-btn').style.display = "";
  document.getElementById('gcash-qr-area').style.display = "none";
}

function getCardInputData() {
  const number = document.getElementById('cardnum').value;
  const name = document.getElementById('cardname').value;
  const exp = document.getElementById('cardexp').value;
  return { number, name, exp };
}

function updateSummaryPaymentMethod(method) {
  var html = "";
  if (method === "gcash") {
    html = '<div style="display:flex;align-items:center;padding:16px 0;">' +
           '<i class="fa-solid fa-g" style="font-size:28px;color:#3065d6;margin-right:10px;"></i>' +
           '<span style="font-size:18px;font-weight:600;letter-spacing:1px;">GCash</span></div>';
  } else if (method === "credit") {
    const data = getCardInputData();
    const isFilled = data.number || data.name || data.exp;
    if (isFilled) {
      html = '<div class="cc-preview">' +
               '<div class="cc-title">VISA</div>' +
               `<div class="cc-nums" id="cc-prev-num">${data.number ? data.number : ''}</div>` +
               '<div class="cc-info-rows">'+
                   `<div><span class="cc-label">Name</span><br /><span class="cc-value" id="cc-prev-name">${data.name ? data.name : ''}</span></div>` +
                   `<div><span class="cc-label">Valid</span><br /><span class="cc-value" id="cc-prev-date">${data.exp ? data.exp : ''}</span></div>` +
               '</div></div>';
    } else {
      html = '<div style="display:flex;align-items:center;padding:24px 0;color:#888;font-size:16px;">' +
             '<i class="fa fa-credit-card" style="font-size:28px;margin-right:10px;"></i>' +
             '<span>No card info entered yet.</span></div>';
    }
  } else if (method === "cash") {
    html = '<div style="display:flex;align-items:center;padding:16px 0;">' +
           '<i class="fa fa-money-bill-wave" style="color:#e3bd05;font-size:28px;margin-right:14px;"></i>' +
           '<span style="font-size:18px;font-weight:600;">Cash on Delivery</span></div>';
  }
  document.getElementById("summary-payment-method").innerHTML = html;
}

function setPayMethod(m) {
  ['gcash','credit','cash'].forEach(id=>{
    document.getElementById('pm-'+id).classList.remove('selected');
    document.getElementById('method-'+id).style.display='none';
  });
  document.getElementById('pm-'+m).classList.add('selected');
  document.getElementById('method-'+m).style.display='block';
  if(m === "gcash") {
    document.getElementById('gcash-gen-btn').style.display = "";
    document.getElementById('gcash-qr-area').style.display = "none";
    clearInterval(gcashTimerInterval);
  }
  updateSummaryPaymentMethod(m); // update summary
}

// Update both preview and summary when typing in card form
function updatePreview() {
  document.getElementById('cc-prev-num').textContent = document.getElementById('cardnum').value;
  document.getElementById('cc-prev-name').textContent = document.getElementById('cardname').value;
  document.getElementById('cc-prev-date').textContent = document.getElementById('cardexp').value;
  const ifCreditActive = document.getElementById('pm-credit').classList.contains('selected');
  if (ifCreditActive) updateSummaryPaymentMethod('credit');
}

function formatCard(el) {
  let v=el.value.replace(/\D/g,'').substr(0,16);
  el.value = v.replace(/(\d{4})(?=\d)/g,"$1 ");
  updatePreview();
}

function toggleSum(head){
  var parent=head.parentElement,body=head.nextElementSibling;
  parent.classList.toggle('open');
  body.style.display=parent.classList.contains('open')?"block":"none";
}

window.addEventListener('DOMContentLoaded', function() {
  updateSummaryPaymentMethod('gcash');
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
    // Back button logic
    const backBtn = document.querySelector('.pay-btn.pay-backbtn');
    if (backBtn) {
      backBtn.addEventListener('click', function () {
        window.location.href = 'address-details.php';
      });
    }
  
    // Properly handle payment form SUBMIT ("Finish" button)
    document.querySelector('.pay-finishbtn').addEventListener('click', function(e){
        e.preventDefault(); // Prevents the form from submitting (remove if you want form data sent to server)
        window.location.href = 'success-checkout.php';
      });
  });
  