const products = [
    { id: 1, name: "WINDBREAKER", price: 600, qty: 1, img: "vegi.jpg", code: "4587926", size: "XL", color: "Black", selected: true },
    { id: 2, name: "CARLA PARKA", price: 400, qty: 1, img: "https://dummyimage.com/60x80/cfcfcf/666666&text=Carla+Parka", code: "4587926", size: "XL", color: "Black", selected: true },
    { id: 3, name: "CARLA PARKA", price: 400, qty: 1, img: "https://dummyimage.com/60x80/cfcfcf/666666&text=Carla+Parka", code: "4587926", size: "XL", color: "Black", selected: true },
    { id: 4, name: "CARLA PARKA", price: 400, qty: 1, img: "https://dummyimage.com/60x80/cfcfcf/666666&text=Carla+Parka", code: "4587926", size: "XL", color: "Black", selected: true },
    { id: 5, name: "CARLA PARKA", price: 400, qty: 1, img: "https://dummyimage.com/60x80/cfcfcf/666666&text=Carla+Parka", code: "4587926", size: "XL", color: "Black", selected: true },
  ];
  const sellerCoupons = [
    { code: "WINTER10", label: "WINTER10 - 10% OFF", discount: 0.10 },
    { code: "FREESHIP", label: "FREESHIP - $50 OFF", discount: 50 },
    { code: "VIP30", label: "VIP30 - 30% OFF", discount: 0.30 }
  ];
  let appliedCoupon = null;
  function renderCoupons() {
    const select = document.getElementById('coupon-select');
    select.innerHTML = '<option value="">Select Coupon</option>';
    sellerCoupons.forEach(coupon => {
      const opt = document.createElement('option');
      opt.value = coupon.code;
      opt.textContent = coupon.label;
      select.appendChild(opt);
    });
  }

  function getCartSubtotal() {
    return products.filter(p=>p.selected).reduce((sum, prod) => sum + (prod.price * prod.qty), 0);
  }
  function calculateDiscount(subtotal) {
    if (!appliedCoupon) return 0;
    if (appliedCoupon.discount < 1) {
      return subtotal * appliedCoupon.discount;
    } else {
      return Math.min(subtotal, appliedCoupon.discount);
    }
  }
  function renderCart() {
    const tbody = document.getElementById('cart-body');
    tbody.innerHTML = '';
    products.forEach((product, i) => {
      const tr = document.createElement('tr');
      // Checkbox cell
      const checkboxCell = document.createElement('td');
      checkboxCell.className = 'checkbox-cell';
      checkboxCell.innerHTML = `<input type="checkbox" class="cart-select-checkbox" ${product.selected ? "checked" : ""} data-id="${product.id}" onclick="toggleProductSelect(${product.id}, this.checked)" />`;
      tr.appendChild(checkboxCell);

      const productCell = document.createElement('td');
      productCell.className = 'product-cell';
      productCell.innerHTML = `<img src="${product.img}" alt="${product.name}"><div><div style="font-weight:700;letter-spacing:1px;font-size:17px">${product.name}</div><div style="font-size:13px;">Product Code: ${product.code}<br>Size: XL<br>Color: Black</div></div>`;
      tr.appendChild(productCell);
      const priceCell = document.createElement('td');
      priceCell.textContent = `₱${product.price}`;
      tr.appendChild(priceCell);

      const qtyCell = document.createElement('td');
      qtyCell.innerHTML = `<div class="qty-box"><button onclick="updateQty(${product.id}, ${product.qty - 1})"><i class="fas fa-minus"></i></button><input type="number" min="1" value="${product.qty}" onchange="updateQty(${product.id}, this.value)"><button onclick="updateQty(${product.id}, ${product.qty + 1})"><i class="fas fa-plus"></i></button></div>`;
      tr.appendChild(qtyCell);

      const totalCell = document.createElement('td');
      const line = product.price * product.qty;
      totalCell.textContent = `₱${line}`;
      tr.appendChild(totalCell);

      const delCell = document.createElement('td');
      delCell.innerHTML = `<button class="delete-btn" onclick="deleteItem(${product.id})"><i class="fas fa-times"></i></button>`;
      tr.appendChild(delCell);

      tbody.appendChild(tr);
    });
    let subtotal = getCartSubtotal();
    let discount = calculateDiscount(subtotal);
    let finalTotal = subtotal - discount;
    document.getElementById('cart-total').textContent = `₱${finalTotal.toFixed(2)}`;
  }

  window.toggleProductSelect = function(id, checked) {
    for (let prod of products) {
      if (prod.id === id) {
        prod.selected = !!checked;
        break;
      }
    }
    renderCart();
  }

  window.updateQty = function(id, qty) {
    for (let prod of products) {
      if (prod.id === id) {
        prod.qty = Math.max(1, parseInt(qty));
        break;
      }
    }
    renderCart();
  };
  window.deleteItem = function(id) {
    const index = products.findIndex(p => p.id === id);
    if (index > -1) products.splice(index, 1);
    renderCart();
  };
  document.getElementById('checkout').onclick = function() {
    const selectedCount = products.filter(p=>p.selected).length;
    if (selectedCount === 0) {
      alert("Please select at least one product to checkout.");
      return;
    }
    alert('Proceed to checkout for selected items');
  };
  document.getElementById('coupon-select').onchange = function() {
    const selectedCode = this.value;
    document.getElementById('promo').value = selectedCode;
  };
  document.getElementById('apply-promo').onclick = function() {
    const code = document.getElementById('promo').value.trim().toUpperCase();
    const msg = document.getElementById('promo-msg');
    const match = sellerCoupons.find(c => c.code.toUpperCase() === code);
    if (match) {
      appliedCoupon = match;
      msg.textContent = `Coupon "${match.code}" applied!`;
      msg.style.color = "#0b8d3a";
    } else if (code.length === 0) {
      appliedCoupon = null;
      msg.textContent = "";
    } else {
      appliedCoupon = null;
      msg.textContent = "Invalid or unavailable coupon code.";
      msg.style.color = "#e03a3c";
    }
    renderCart();
  };
  renderCoupons();
  renderCart();

  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('article.card').forEach(function(card) {
      card.style.cursor = 'pointer';
      card.addEventListener('click', function(e) {
        if (e.target.closest('button')) return;
        var pnameEl = card.querySelector('.product-title');
        var pname = pnameEl ? pnameEl.textContent.trim().toLowerCase().replace(/'/g, '').replace(/ & /g, '-').replace(/\s+/g, '-') : 'product';
        window.location.href = 'product-view.php?product=' + encodeURIComponent(pname);
      });
    });
    document.querySelectorAll('.hover-icons button[title="Wishlist"]').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.stopPropagation(); window.location.href = 'wishlist.php';
      });
    });
    var cartBtn = document.querySelector('.icon-btn.cart-btn');
    if (cartBtn) {
      cartBtn.style.cursor = 'pointer';
      cartBtn.addEventListener('click', function(e) { e.stopPropagation(); window.location.href = 'shopping-cart.php'; });
    }
    var favBtn = document.querySelector('.icon-btn[title="favorites"]');
    if (favBtn) {
      favBtn.style.cursor = 'pointer';
      favBtn.addEventListener('click', function(e) { e.stopPropagation(); window.location.href = 'wishlist.php'; });
    }
    var avatarLink = document.querySelector('.avatar a');
    if (avatarLink) {
      avatarLink.style.cursor = 'pointer';
      avatarLink.addEventListener('click', function(e) { e.preventDefault(); e.stopPropagation(); window.location.href = 'profile.php'; });
    }
  });

  document.addEventListener('DOMContentLoaded', function() {
    const checkoutBtn = document.getElementById('checkout');
    if (checkoutBtn) {
      checkoutBtn.addEventListener('click', function() {
        window.location.href = 'address-details.php';
      });
    }
  });
  