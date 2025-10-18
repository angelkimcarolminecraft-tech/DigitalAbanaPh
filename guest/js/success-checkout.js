// Simulated order summary data
const orderInfo = {
    orderNo: "230198",
    date: "October 11, 2025",
    customer: "Juan Dela Cruz",
    email: "juan@email.com",
    shipping: "123 F. Torres St., Sampaloc, Manila, 1008",
    products: [
      {
        name: "Red Apple",
        img: "https://dummyimage.com/60x60/f65c65/fff&text=RA",
        options: "Fresh, 1kg / Bag",
        price: 160,
        qty: 2
      },
      {
        name: "Organic Kale",
        img: "https://dummyimage.com/60x60/8ad46c/fff&text=KA",
        options: "Loose leaf, 500g",
        price: 129,
        qty: 1
      }
    ],
    shippingFee: 40,
    paymentMethod: "Credit Card",
    orderTotal: 489
  };

  function renderOrderSummary() {
    // Order line items
    let tbody = document.getElementById('order-summary-body');
    let tfoot = '';
    tbody.innerHTML = '';
    let subtotal = 0;
    for (let p of orderInfo.products) {
      let line = document.createElement('tr');
      line.innerHTML = `<td><img class="history-img" src="${p.img}"></td>
        <td>
          <div class="history-data-col">${p.name}</div>
          <div style="font-size:13px;color:#909dab;">${p.options}</div>
        </td>
        <td>${p.qty}</td>
        <td>${(p.price * p.qty).toLocaleString()}₱</td>`;
      tbody.appendChild(line);
      subtotal += p.price * p.qty;
    }
    // Summary
    let summaryDiv = document.getElementById('order-summary-text');
    summaryDiv.innerHTML = `
      <span>Subtotal: <strong>${subtotal.toLocaleString()}₱</strong><br>
      Shipping Fee: <strong>${orderInfo.shippingFee.toLocaleString()}₱</strong><br>
      Payment Method: <strong>${orderInfo.paymentMethod}</strong><br>
      <br>
      <span style="font-size:18px;">Total Paid: <strong>${(subtotal+orderInfo.shippingFee).toLocaleString()}₱</strong></span>
      <br><span style="font-size:13px;color:#b3b6be; ">Order placed: ${orderInfo.date}</span>`;
    // Customer/shipping info
    let infoDiv = document.getElementById('customer-info-block');
    infoDiv.innerHTML = `
      <div><label>Customer:</label> ${orderInfo.customer}</div>
      <div><label>Email:</label> ${orderInfo.email}</div>
      <div><label>Shipping Address:</label> ${orderInfo.shipping}</div>
      <div><label>Order number:</label> #${orderInfo.orderNo}</div>
    `;
    document.getElementById('order-no').textContent = orderInfo.orderNo;
  }
  renderOrderSummary();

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