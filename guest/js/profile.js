let latestProfileImgDataUrl = null; 
let savedProfileImgDataUrl = null;

function saveProfile(event) {
  event.preventDefault();
  let name = document.getElementById('profile-input-name').value;
  let fullname = document.getElementById('profile-input-fullname').value;
  let location = document.getElementById('profile-input-location').value;
  document.getElementById('profile-name').textContent = name + " " + fullname;
  document.getElementById('profile-location').textContent = location;
  document.getElementById('profile-name-side').textContent = name + " " + fullname;
  document.getElementById('profile-location-side').textContent = location;

  if (latestProfileImgDataUrl) {
    document.getElementById('profile-img-side').src = latestProfileImgDataUrl;
    document.getElementById('profile-img-side').style.display = 'block';
    document.getElementById('profile-temp-icon-side').style.display = 'none';
    savedProfileImgDataUrl = latestProfileImgDataUrl;
  }
  alert("Profile saved!");
}

document.getElementById('profile-img-input').addEventListener('change', function(event) {
  const input = event.target;
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      latestProfileImgDataUrl = e.target.result;
      document.getElementById('profile-img').src = latestProfileImgDataUrl;
      document.getElementById('profile-img').style.display = 'block';
      document.getElementById('profile-temp-icon').style.display = 'none';
    };
    reader.readAsDataURL(input.files[0]);
  }
});

window.addEventListener('DOMContentLoaded', () => {
  if(savedProfileImgDataUrl) {
    document.getElementById('profile-img-side').src = savedProfileImgDataUrl;
    document.getElementById('profile-img-side').style.display = 'block';
    document.getElementById('profile-temp-icon-side').style.display = 'none';
  }
});

function showProfile() {
  document.getElementById('orders-section').style.display = 'none';
  document.getElementById('profile-section').style.display = 'block';
  document.getElementById('settings-section').style.display = 'none';
  document.getElementById('sidebar-userinfo').classList.add('active');
  document.getElementById('sidebar-orders').classList.remove('active');
  document.getElementById('sidebar-accountsettings').classList.remove('active');
}
function showOrders() {
  document.getElementById('profile-section').style.display = 'none';
  document.getElementById('orders-section').style.display = 'block';
  document.getElementById('settings-section').style.display = 'none';
  document.getElementById('sidebar-orders').classList.add('active');
  document.getElementById('sidebar-userinfo').classList.remove('active');
  document.getElementById('sidebar-accountsettings').classList.remove('active');
}
function showSettings() {
  document.getElementById('profile-section').style.display = 'none';
  document.getElementById('orders-section').style.display = 'none';
  document.getElementById('settings-section').style.display = 'block';
  document.getElementById('sidebar-accountsettings').classList.add('active');
  document.getElementById('sidebar-orders').classList.remove('active');
  document.getElementById('sidebar-userinfo').classList.remove('active');
}
document.getElementById('sidebar-userinfo').addEventListener('click', showProfile);
document.getElementById('sidebar-orders').addEventListener('click', showOrders);
document.getElementById('sidebar-accountsettings').addEventListener('click', showSettings);

const orders = [
  {
    productImage: 'vegi.jpg',
    productName: "Haldiram's Nagpur Aloo Bhujia (400g)",
    order: "#14899",
    date: "2023-03-05",
    items: 1,
    status: "Processing",
    amount: "$15.00",
  },
  {
    productImage: 'image.jpg',
    productName: "Nutri Choise Biscuit (2Pkt)",
    order: "#14658",
    date: "2023-07-09",
    items: 2,
    status: "Completed",
    amount: "$45.00",
  },
  {
    productImage: 'image.jpg',
    productName: "Cadbury Dairy Milk 5 Star Bites (202g)",
    order: "#13778",
    date: "2023-10-03",
    items: 4,
    status: "Completed",
    amount: "$99.00",
  },
  {
    productImage: 'image.jpg',
    productName: "Onion Flavour Potato (100g)",
    order: "#13746",
    date: "2023-03-05",
    items: 1,
    status: "Completed",
    amount: "$12.00",
  },
  {
    productImage: 'image.jpg',
    productName: "Salted Instant Popcorn (500g)",
    order: "#13566",
    date: "2023-07-09",
    items: 2,
    status: "Cancel",
    amount: "$6.00",
  },
  {
    productImage: 'image.jpg',
    productName: "Blueberry Greek Yogurt (500g)",
    order: "#12094",
    date: "2023-10-03",
    items: 4,
    status: "Completed",
    amount: "$18.00",
  }
];

function renderOrdersTable() {
  const statusFilter = document.getElementById('order-status-filter').value;
  const dateFilter = document.getElementById('order-date-filter').value;
  const sortFilter = document.getElementById('order-sort-filter').value;
  let filtered = orders.filter(o => {
    let statusOk = (statusFilter === 'all') || (o.status === statusFilter);
    let dateOk = !dateFilter || (o.date === dateFilter);
    return statusOk && dateOk;
  });
  filtered.sort((a, b) => {
    return sortFilter === 'newest' 
      ? new Date(b.date) - new Date(a.date)
      : new Date(a.date) - new Date(b.date);
  });
  const tbody = document.querySelector('#orders-table tbody');
  tbody.innerHTML = '';
  filtered.forEach(o => {
    let statusColor = "#ff7b2c";
    if (o.status === "Completed") statusColor = "#4CAF50";
    if (o.status === "Cancel") statusColor = "#F44336";
    let orderAgainButton = `<button class="order-again-btn" onclick="orderAgain('${o.productName.replace(/'/g, "\\'")}')">Order Again</button>`;
    tbody.innerHTML += `
      <tr>
        <td style="text-align:center;">
          <div>
            <img src="${o.productImage}" alt="${o.productName}" style="display:block;width:80px;height:80px;border-radius:7px;object-fit:cover;margin:0 auto 6px auto;">
            <span style="display:block;">${o.productName}</span>
          </div>
        </td>
        <td>${o.order}</td>
        <td>${formatTableDate(o.date)}</td>
        <td>${o.items}</td>
        <td>
          <span style="background:${statusColor};color:white;padding:2px 10px;border-radius:7px;">${o.status}</span>
        </td>
        <td>
          <div class="amount-btn-flex">
            <span>${o.amount}</span>
            ${orderAgainButton}
          </div>
        </td>
      </tr>
    `;
  });
}
function orderAgain(productName) {
  alert("Reordering: " + productName);
}
function formatTableDate(dateStr) {
  const date = new Date(dateStr);
  const opts = { year: 'numeric', month: 'short', day: 'numeric' };
  return date.toLocaleDateString(undefined, opts);
}
document.addEventListener('DOMContentLoaded', renderOrdersTable);
document.getElementById('order-status-filter').addEventListener('change', renderOrdersTable);
document.getElementById('order-date-filter').addEventListener('change', renderOrdersTable);
document.getElementById('order-sort-filter').addEventListener('change', renderOrdersTable);

// Account settings save/delete logic
document.getElementById('settings-form').onsubmit = function(e) {
  e.preventDefault();
  alert("Settings saved");
};
function deleteAccount() {
  if(confirm("Are you sure you want to delete your account?")) {
    alert("Account deleted!");
  }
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