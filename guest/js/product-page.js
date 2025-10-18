document.addEventListener('DOMContentLoaded', function() {
    // Responsive products per page
    function getProductsPerPage() {
      if (window.innerWidth < 500) return 2;
      if (window.innerWidth < 900) return 2;
      if (window.innerWidth < 1050) return 4;
      if (window.innerWidth < 1100) return 6;
      if (window.innerWidth < 1300) return 6;
      if (window.innerWidth < 1600) return 8;
      if (window.innerWidth < 1500) return 8;
      if (window.innerWidth < 2000) return 15;
      return 20;
    }
  
    let PRODUCTS_PER_PAGE = getProductsPerPage();
    window.addEventListener('resize', () => {
      PRODUCTS_PER_PAGE = getProductsPerPage();
      currentPage = 1;
      renderProducts(currentFilteredProducts);
    });
  
    let currentPage = 1;
    let currentFilteredProducts = [];
  
    // Category and Subcategory data
    const subcategoryMap = {
      Fruits: ["Citrus", "Berries", "Tropical Fruits", "Apples & Pears"],
      Vegetables: ["Leafy Greens", "Root Vegetables", "Legumes"],
      Dairy: ["Milk", "Cheese", "Yogurt", "Butter"],
      Snacks: ["Chips", "Biscuits", "Nuts", "Chocolates"]
    };
  
    const itemsBySubcategory = {
      "Citrus": ["Orange", "Lemon"],
      "Berries": ["Strawberry", "Blueberry"],
      "Tropical Fruits": ["Mango", "Pineapple"],
      "Apples & Pears": ["Apple", "Pear"],
      "Leafy Greens": ["Spinach", "Lettuce"],
      "Root Vegetables": ["Carrot", "Potato"],
      "Legumes": ["Peas", "Beans"],
      "Milk": ["Whole Milk", "Almond Milk"],
      "Cheese": ["Cheddar", "Mozzarella"],
      "Yogurt": ["Greek Yogurt", "Plain Yogurt"],
      "Butter": ["Salted Butter", "Unsalted Butter"],
      "Chips": ["Potato Chips", "Nachos"],
      "Biscuits": ["Oreo", "Digestive"],
      "Nuts": ["Almonds", "Cashews"],
      "Chocolates": ["Dark Chocolate", "Milk Chocolate"]
    };
  
    // Original products plus dynamically added demo subcategory products
    let products = [
      // Your actual product definitions here, followed by demo products added below
      { id: 1, name: "Hydrating Facial Cleanser", price: 180, oldPrice: 240, category: 'Skin Care', subcategory: null, skinType: ["All"], rating: 4, reviews: 149, promotion: ["Sale"], availability: "In Stock", badge: "Sale", badgeClass: "", brand: "ABC", image: "im1.jpg" },
      { id: 2, name: "Wireless Headphones", price: 590, oldPrice: 890, category: 'Electronics', subcategory: null, skinType: ["All"], rating: 5, reviews: 320, promotion: ["New"], availability: "In Stock", badge: "New", badgeClass: "new", brand: "DEF", image: "im3.jpg" },
      { id: 3, name: "Leather Handbag", price: 750, oldPrice: 900, category: 'Fashion', subcategory: null, skinType: ["All"], rating: 4, reviews: 87, promotion: [], availability: "In Stock", badge: "", brand: "GHI", image: "im2.jpg" }
    ];
    // Add demo products for each subcategory
    let demoId = 1001;
    Object.entries(subcategoryMap).forEach(([cat, subs]) => {
      subs.forEach(sub => {
        (itemsBySubcategory[sub] || []).forEach(item => {
          products.push({
            id: demoId++,
            name: item,
            price: Math.floor(Math.random() * 100 + 80),
            oldPrice: "",
            category: cat,
            subcategory: sub,
            skinType: ["All"],
            rating: 4,
            reviews: 10,
            promotion: [],
            availability: "In Stock",
            badge: "",
            badgeClass: "",
            brand: "Generic",
            image: "im1.jpg"
          });
        });
      });
    });
  
    // DOM element selectors
    const productGrid = document.querySelector('.cards-grid');
    const paginationControls = document.querySelector('.pagination-controls');
    const priceRange = document.getElementById('price-range');
    const searchInput = document.getElementById('search-input');
    const currentPriceSpan = document.getElementById('current-price');
    const productCount = document.getElementById('product-count');
    const sortSelect = document.getElementById('sort-select');
    const promotionsSelect = document.getElementById('promotions-select');
    const availabilitySelect = document.getElementById('availability-select');
    const activeFiltersWrap = document.getElementById('active-filters');
    const toggleHiddenBtn = document.getElementById('toggle-hidden-filters');
    const hiddenDropdown = document.getElementById('hidden-filters-dropdown');
    const clearBtn = document.getElementById('clear-filters');
  
    let sidebarCheckboxes = [];
    const activeFilterOrder = [];
    let moreDropdownOpen = false;
  
    // Helper to render stars in products
    function renderStars(rating) {
      let stars = '';
      for (let i = 0; i < 5; i++) {
        stars += (i < Math.floor(rating)) ? '★' : '☆';
      }
      return stars;
    }
  
    // Render products on screen
    function renderProducts(productsArr) {
      productGrid.innerHTML = '';
      if (!productsArr || productsArr.length === 0) {
        productGrid.innerHTML = '<p>No products found with current filter.</p>';
        paginationControls.innerHTML = '';
        return;
      }
      const startIndex = (currentPage - 1) * PRODUCTS_PER_PAGE;
      const endIndex = startIndex + PRODUCTS_PER_PAGE;
      const paginatedProducts = productsArr.slice(startIndex, endIndex);
      paginatedProducts.forEach(p => {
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
            <p class="category">${p.subcategory ? p.subcategory : p.category}</p>
            <h3 class="product-title">${p.name}</h3>
            <p><strong>Brand:</strong> ${p.brand}</p>
            <div class="rating"><span class="star">${renderStars(p.rating)}</span> <span class="count">(${p.reviews})</span></div>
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
      renderPaginationControls(productsArr.length);
    }
  
    // Pagination UI rendering
    function renderPaginationControls(totalProducts) {
      paginationControls.innerHTML = '';
      const totalPages = Math.ceil(totalProducts / PRODUCTS_PER_PAGE);
      if (totalPages <= 1) return;
  
      const prevBtn = document.createElement('button');
      prevBtn.className = 'pagination-btn';
      prevBtn.textContent = 'Prev';
      prevBtn.disabled = (currentPage === 1);
      prevBtn.addEventListener('click', () => {
        if (currentPage > 1) {
          currentPage--;
          renderProducts(currentFilteredProducts);
        }
      });
      paginationControls.appendChild(prevBtn);
  
      const windowSize = 5;
      let startPage = Math.max(1, currentPage - Math.floor(windowSize / 2));
      let endPage = startPage + windowSize - 1;
      if (endPage > totalPages) {
        endPage = totalPages;
        startPage = Math.max(1, endPage - windowSize + 1);
      }
      for (let i = startPage; i <= endPage; i++) {
        const pageBtn = document.createElement('button');
        pageBtn.className = 'pagination-btn';
        pageBtn.textContent = i;
        if (i === currentPage) {
          pageBtn.disabled = true;
          pageBtn.classList.add('disabled');
        }
        pageBtn.addEventListener('click', () => {
          currentPage = i;
          renderProducts(currentFilteredProducts);
        });
        paginationControls.appendChild(pageBtn);
      }
      const nextBtn = document.createElement('button');
      nextBtn.className = 'pagination-btn';
      nextBtn.textContent = 'Next';
      nextBtn.disabled = (currentPage === totalPages);
      nextBtn.addEventListener('click', () => {
        if (currentPage < totalPages) {
          currentPage++;
          renderProducts(currentFilteredProducts);
        }
      });
      paginationControls.appendChild(nextBtn);
    }
  
    // Sidebar update for chosen category (loads subcategories)
    function updateSidebarForCategory(categoryName) {
      const sidebarGroup = document.querySelector('.categories .filter-group');
      if (!sidebarGroup) return;
      sidebarGroup.innerHTML = `<label class="filter-label">Subcategories for ${categoryName}</label>`;
      const subs = subcategoryMap[categoryName] || [];
      sidebarCheckboxes = [];
      if (subs.length === 0) {
        sidebarGroup.innerHTML += `<div class="filter-item"><label>No subcategories.</label></div>`;
      } else {
        subs.forEach(sub => {
          const safeId = sub.toLowerCase().replace(/\s+/g, '-');
          sidebarGroup.innerHTML += `
            <div class="filter-item">
              <input type="checkbox" id="${safeId}" value="${sub}" data-cat="${categoryName}">
              <label for="${safeId}">${sub}</label>
            </div>`;
        });
        sidebarCheckboxes = Array.from(sidebarGroup.querySelectorAll('input[type="checkbox"]'));
      }
      bindSidebarFilterEvents();
      filterProducts();
      renderActiveFilters();
    }
  
    function bindSidebarFilterEvents() {
      sidebarCheckboxes.forEach(cb => {
        cb.removeEventListener('change', subcategoryFilterListener);
        cb.addEventListener('change', subcategoryFilterListener);
      });
    }
  
    function subcategoryFilterListener(event) {
      let key = `subcat:${event.target.value}`;
      updateActiveFilterOrder(key);
      filterProducts();
      renderActiveFilters();
    }
  
    // Attach main category clicks
    document.querySelectorAll(".dropdown-content a").forEach(catLink => {
      catLink.addEventListener("click", event => {
        event.preventDefault();
        updateSidebarForCategory(catLink.textContent.trim());
      });
    });
  
    // Show first category initially
    const firstCat = document.querySelector(".dropdown-content a")?.textContent.trim();
    if (firstCat) updateSidebarForCategory(firstCat);
  
    // Complete filter function
    function filterProducts() {
      const allCheckboxes = Array.from(document.querySelectorAll('input[type="checkbox"]'));
      const filters = {
        categories: [],
        skinTypes: [],
        reviews: [],
        promotions: [],
        availability: [],
        brands: [],
        subcategories: [],
        maxPrice: priceRange ? priceRange.value : 999999,
        search: (searchInput && searchInput.value) ? searchInput.value.toLowerCase() : ""
      };
      allCheckboxes.forEach(chk => {
        if (chk.checked) {
          if (['skin-care', 'makeup', 'hair-care', 'fragrances', 'nail-care', 'body-care', 'body-care-2', 'body-care-3'].includes(chk.id))
            filters.categories.push(chk.value);
          else if (Object.values(subcategoryMap).flat().includes(chk.value))
            filters.subcategories.push(chk.value);
          else if (['normal', 'oily', 'dry', 'combination', 'sensitive'].includes(chk.id))
            filters.skinTypes.push(chk.value);
          else if (chk.id.startsWith('star-'))
            filters.reviews.push(parseInt(chk.value));
          else if (['new-arrivals', 'best-sellers', 'on-sale'].includes(chk.id))
            filters.promotions.push(chk.value);
          else if (['in-stock', 'out-stock'].includes(chk.id))
            filters.availability.push(chk.value);
          else if (chk.id.startsWith('brand-'))
            filters.brands.push(chk.value);
        }
      });
      if (promotionsSelect && promotionsSelect.value) filters.promotions.push(promotionsSelect.value);
      if (availabilitySelect && availabilitySelect.value) filters.availability.push(availabilitySelect.value);
  
      let filtered = products.filter(p => {
        if (filters.subcategories.length) {
          if (!p.subcategory || !filters.subcategories.includes(p.subcategory)) return false;
        }
        if (filters.categories.length && (!p.category || !filters.categories.includes(p.category))) return false;
        if (filters.skinTypes.length && !filters.skinTypes.some(st => (p.skinType || []).includes(st) || st === "All")) return false;
        if (filters.reviews.length && !filters.reviews.includes(Math.floor(p.rating))) return false;
        if (filters.promotions.length && (!p.promotion || !filters.promotions.some(pr => (p.promotion || []).includes(pr)))) return false;
        if (filters.availability.length && (!filters.availability.includes(p.availability))) return false;
        if (filters.brands.length && (!filters.brands.includes(p.brand))) return false;
        if (p.price > filters.maxPrice) return false;
        if (filters.search && !p.name.toLowerCase().includes(filters.search)) return false;
        return true;
      });
      if (sortSelect) {
        if (sortSelect.value === "lowest") filtered.sort((a, b) => a.price - b.price);
        if (sortSelect.value === "highest") filtered.sort((a, b) => b.price - a.price);
      }
      currentFilteredProducts = filtered;
      currentPage = 1;
      renderProducts(filtered);
      if (productCount) productCount.innerHTML = `<strong>${filtered.length}</strong> Products found`;
      renderActiveFilters();
    }
  
    // Active filter chips management
    function updateActiveFilterOrder(key) {
      const idx = activeFilterOrder.indexOf(key);
      if (idx !== -1) activeFilterOrder.splice(idx, 1);
      activeFilterOrder.unshift(key);
    }
  
    function getActiveFilterEntries() {
      const entriesMap = new Map();
      // Standard categories
      document.querySelectorAll('#skin-care,#makeup,#hair-care,#fragrances,#nail-care,#body-care,#body-care-2,#body-care-3').forEach(chk => {
        if (chk.checked) entriesMap.set(`cat:${chk.value}`, { key: `cat:${chk.value}`, label: chk.value, uncheck: () => { chk.checked = false; } });
      });
      // Skin types etc ...
      document.querySelectorAll('#normal,#oily,#dry,#combination,#sensitive').forEach(chk => {
        if (chk.checked) entriesMap.set(`skin:${chk.value}`, { key: `skin:${chk.value}`, label: chk.value, uncheck: () => { chk.checked = false; } });
      });
      document.querySelectorAll('input[id^="star-"]').forEach(chk => {
        if (chk.checked) entriesMap.set(`rev:${chk.value}`, { key: `rev:${chk.value}`, label: `${chk.value} Star`, uncheck: () => { chk.checked = false; } });
      });
      document.querySelectorAll('#new-arrivals,#best-sellers,#on-sale').forEach(chk => {
        if (chk.checked) entriesMap.set(`promo:${chk.value}`, { key: `promo:${chk.value}`, label: chk.value, uncheck: () => { chk.checked = false; } });
      });
      document.querySelectorAll('#in-stock,#out-stock').forEach(chk => {
        if (chk.checked) entriesMap.set(`avail:${chk.value}`, { key: `avail:${chk.value}`, label: chk.value, uncheck: () => { chk.checked = false; } });
      });
      document.querySelectorAll('input[type="checkbox"][id^="brand-"]').forEach(chk => {
        if (chk.checked) entriesMap.set(`brand:${chk.value}`, { key: `brand:${chk.value}`, label: chk.value, uncheck: () => { chk.checked = false; } });
      });
      // Dynamic subcategories
      Object.values(subcategoryMap).flat().forEach(subcat => {
        const el = document.querySelector(`input[type="checkbox"][value="${subcat}"]`);
        if (el && el.checked) {
          entriesMap.set(`subcat:${subcat}`, { key: `subcat:${subcat}`, label: subcat, uncheck: () => { el.checked = false; filterProducts(); } });
        }
      });
      if (priceRange && Number(priceRange.value) < Number(priceRange.max)) {
        entriesMap.set(`price<=${priceRange.value}`, {
          key: `price<=${priceRange.value}`,
          label: `≤ ₱${priceRange.value}`,
          uncheck: () => {
            priceRange.value = priceRange.max;
            currentPriceSpan.textContent = `₱${priceRange.max}`;
          }
        });
      }
      if (promotionsSelect && promotionsSelect.value) {
        entriesMap.set(`promoSel:${promotionsSelect.value}`, {
          key: `promoSel:${promotionsSelect.value}`,
          label: promotionsSelect.value,
          uncheck: () => { promotionsSelect.value = ''; }
        });
      }
      if (availabilitySelect && availabilitySelect.value) {
        entriesMap.set(`availSel:${availabilitySelect.value}`, {
          key: `availSel:${availabilitySelect.value}`,
          label: availabilitySelect.value,
          uncheck: () => { availabilitySelect.value = ''; }
        });
      }
      if (searchInput && searchInput.value.trim().length) {
        entriesMap.set(`q:${searchInput.value.trim()}`, {
          key: `q:${searchInput.value.trim()}`,
          label: `“${searchInput.value.trim()}”`,
          uncheck: () => { searchInput.value = ''; }
        });
      }
      const orderedEntries = [];
      for (const key of activeFilterOrder) {
        if (entriesMap.has(key)) {
          orderedEntries.unshift(entriesMap.get(key)); // Most recent filters first
          entriesMap.delete(key);
        }
      }
      for (const entry of entriesMap.values()) {
        orderedEntries.unshift(entry);
      }
      activeFilterOrder.length = 0;
      orderedEntries.forEach(entry => activeFilterOrder.push(entry.key));
      return orderedEntries;
    }
  
    function makeChip(entry) {
      const chip = document.createElement('span');
      chip.className = 'filter-chip';
      chip.setAttribute('data-key', entry.key);
      chip.textContent = entry.label;
      const btn = document.createElement('button');
      btn.className = 'remove-chip';
      btn.type = 'button';
      btn.setAttribute('aria-label', 'Remove filter');
      btn.textContent = '×';
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        entry.uncheck();
        filterProducts();
        renderActiveFilters();
        bindFilterEvents();
      });
      chip.appendChild(btn);
      return chip;
    }
  
    function makeDropdownItem(entry) {
      const chip = document.createElement('span');
      chip.className = 'filter-chip';
      chip.setAttribute('data-key', entry.key);
      chip.textContent = entry.label;
      const btn = document.createElement('button');
      btn.className = 'remove-chip';
      btn.type = 'button';
      btn.setAttribute('aria-label', 'Remove filter');
      btn.textContent = '×';
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        entry.uncheck();
        filterProducts();
        moreDropdownOpen = true;
        renderActiveFilters();
        bindFilterEvents();
      });
      chip.appendChild(btn);
      return chip;
    }
  
    function renderActiveFilters() {
      const entries = getActiveFilterEntries();
      activeFiltersWrap.innerHTML = '';
      if (hiddenDropdown) hiddenDropdown.innerHTML = '';
      if (toggleHiddenBtn) toggleHiddenBtn.style.display = 'none';
      if (hiddenDropdown) hiddenDropdown.style.display = 'none';
  
      const visible = entries.slice(0, 4);
      const hidden = entries.slice(4);
  
      visible.forEach(entry => {
        activeFiltersWrap.appendChild(makeChip(entry));
      });
  
      if (toggleHiddenBtn && hidden.length > 0 && hiddenDropdown) {
        toggleHiddenBtn.style.display = 'inline-flex';
        hidden.forEach(entry => {
          hiddenDropdown.appendChild(makeDropdownItem(entry));
        });
        activeFiltersWrap.appendChild(toggleHiddenBtn);
  
        toggleHiddenBtn.onclick = e => {
          e.stopPropagation();
          if (hiddenDropdown.style.display === 'flex') {
            moreDropdownOpen = false;
            hiddenDropdown.style.display = 'none';
          } else {
            moreDropdownOpen = true;
            hiddenDropdown.style.display = 'flex';
            setTimeout(() => {
              document.addEventListener('click', closeHiddenDropdown, { once: true });
            }, 0);
          }
        };
  
        function closeHiddenDropdown(event) {
          if (!hiddenDropdown.contains(event.target) && event.target !== toggleHiddenBtn) {
            moreDropdownOpen = false;
            hiddenDropdown.style.display = 'none';
          }
        }
  
        if (moreDropdownOpen && hidden.length > 0) {
          hiddenDropdown.style.display = 'flex';
          setTimeout(() => {
            document.addEventListener('click', closeHiddenDropdown, { once: true });
          }, 0);
        }
      } else {
        moreDropdownOpen = false;
        if (toggleHiddenBtn) toggleHiddenBtn.onclick = null;
      }
      bindFilterEvents();
    }
  
    function bindFilterEvents() {
      Array.from(document.querySelectorAll('input[type="checkbox"]')).forEach(chk => {
        chk.removeEventListener('change', filterListener);
        chk.addEventListener('change', filterListener);
      });
      if (priceRange) {
        priceRange.removeEventListener('input', priceInputListener);
        priceRange.addEventListener('input', priceInputListener);
      }
      if (searchInput) {
        searchInput.removeEventListener('input', filterListener);
        searchInput.addEventListener('input', filterListener);
      }
      if (sortSelect) {
        sortSelect.removeEventListener('change', filterListener);
        sortSelect.addEventListener('change', filterListener);
      }
      if (promotionsSelect) {
        promotionsSelect.removeEventListener('change', filterListener);
        promotionsSelect.addEventListener('change', filterListener);
      }
      if (availabilitySelect) {
        availabilitySelect.removeEventListener('change', filterListener);
        availabilitySelect.addEventListener('change', filterListener);
      }
      if (sidebarCheckboxes.length) {
        sidebarCheckboxes.forEach(cb => {
          cb.removeEventListener('change', subcategoryFilterListener);
          cb.addEventListener('change', subcategoryFilterListener);
        });
      }
    }
  
    function filterListener(event) {
      const target = event.target;
      let key = null;
  
      if (target.type === 'checkbox' && target.checked) {
        if (['skin-care', 'makeup', 'hair-care', 'fragrances', 'nail-care', 'body-care', 'body-care-2', 'body-care-3'].includes(target.id)) {
          key = `cat:${target.value}`;
        } else if (['normal', 'oily', 'dry', 'combination', 'sensitive'].includes(target.id)) {
          key = `skin:${target.value}`;
        } else if (target.id.startsWith('star-')) {
          key = `rev:${target.value}`;
        } else if (['new-arrivals', 'best-sellers', 'on-sale'].includes(target.id)) {
          key = `promo:${target.value}`;
        } else if (['in-stock', 'out-stock'].includes(target.id)) {
          key = `avail:${target.value}`;
        } else if (target.id.startsWith('brand-')) {
          key = `brand:${target.value}`;
        } else if (sidebarCheckboxes.map(cb => cb.value).includes(target.value)) {
          key = `subcat:${target.value}`;
        }
      } else if (target.matches('select#promotions-select') && target.value) {
        key = `promoSel:${target.value}`;
      } else if (target.matches('select#availability-select') && target.value) {
        key = `availSel:${target.value}`;
      } else if (target.matches('input#price-range')) {
        if (Number(target.value) < Number(target.max)) {
          key = `price<=${target.value}`;
        }
      } else if (target.matches('input#search-input')) {
        if (target.value.trim().length > 0) {
          key = `q:${target.value.trim()}`;
        }
      }
      if (key) {
        updateActiveFilterOrder(key);
      }
      filterProducts();
      renderActiveFilters();
      bindFilterEvents();
    }
  
    function priceInputListener(event) {
      if (currentPriceSpan) {
        currentPriceSpan.textContent = `₱${event.target.value}`;
      }
      filterProducts();
      renderActiveFilters();
      bindFilterEvents();
    }
  
    // Clear All button resets filters
    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        Array.from(document.querySelectorAll('input[type="checkbox"]')).forEach(chk => chk.checked = false);
        if (promotionsSelect) promotionsSelect.value = '';
        if (availabilitySelect) availabilitySelect.value = '';
        if (priceRange) {
          priceRange.value = priceRange.max;
          if (currentPriceSpan) currentPriceSpan.textContent = `₱${priceRange.max}`;
        }
        if (searchInput) searchInput.value = '';
        filterProducts();
        renderActiveFilters();
        bindFilterEvents();
        if (hiddenDropdown) hiddenDropdown.style.display = 'none';
      });
    }
  
    // ------------- QUICK VIEW MODAL -------------
    const quickViewBackdrop = document.getElementById('quickViewBackdrop');
    const quickViewModal = document.getElementById('quickViewModal');
    const closeQuickView = document.getElementById('closeQuickView');
  
    if (!quickViewBackdrop || !quickViewModal || !closeQuickView) {
      console.error("Quick view modal elements missing");
    } else {
      // delegate: attach handler at grid level so newly-rendered cards' icons work
      document.addEventListener('click', function(e) {
        const eyeBtn = e.target.closest('.icon-eye, .icon-eye *');
        if (eyeBtn) {
          // Ensure quick view triggers even for dynamically created buttons
          e.preventDefault();
          quickViewBackdrop.classList.add('active');
          quickViewModal.classList.add('active');
          document.body.style.overflow = 'hidden';
          return;
        }
        // close icon
        if (e.target === closeQuickView || e.target.closest('#closeQuickView')) {
          quickViewBackdrop.classList.remove('active');
          quickViewModal.classList.remove('active');
          document.body.style.overflow = '';
        }
      });
  
      quickViewBackdrop.addEventListener('click', function() {
        quickViewBackdrop.classList.remove('active');
        quickViewModal.classList.remove('active');
        document.body.style.overflow = '';
      });
    }
  
    // ------------- CHAT WIDGET -------------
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
  
    const chatIcon = document.getElementById('chat-icon');
    const chatWindow = document.getElementById('chat-window');
    const closeChat = document.getElementById('close-chat');
    const chatMessages = document.getElementById('chat-messages');
    const chatInput = document.getElementById('chat-input');
    const sendBtn = document.getElementById('send-btn');
    const faqBar = document.getElementById('faq-bubbles-bar');
    let showWelcome = true;
    const welcomeMessage = createMessageRow(
      'owner',
      'Company',
      "Welcome! Feel free to chat with us about products or questions.",
      ownerProfile,
      formatTime(new Date())
    );
  
    if (chatIcon && chatWindow && closeChat && chatMessages && chatInput && sendBtn && faqBar) {
      chatIcon.addEventListener('click', () => {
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
  
      closeChat.addEventListener('click', () => {
        chatWindow.classList.add('hidden');
      });
  
      faqBar.addEventListener('click', (event) => {
        if (event.target.classList.contains('faq-btn')) {
          const userMsg = event.target.textContent;
          const answer = event.target.getAttribute('data-answer');
          chatMessages.innerHTML += createMessageRow(
            'user', 'Me', userMsg, userProfile, formatTime(new Date())
          );
          chatMessages.scrollTop = chatMessages.scrollHeight;
          setTimeout(() => {
            chatMessages.innerHTML += createMessageRow(
              'owner', 'Shop Owner', answer, ownerProfile, formatTime(new Date())
            );
            chatMessages.scrollTop = chatMessages.scrollHeight;
          }, 700);
        }
      });
  
      sendBtn.addEventListener('click', sendUserMessage);
      chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendUserMessage();
      });
  
      function sendUserMessage() {
        const text = chatInput.value.trim();
        if (text === '') return;
        chatMessages.innerHTML += createMessageRow(
          'user', 'Me', text, userProfile, formatTime(new Date())
        );
        chatInput.value = '';
        chatMessages.scrollTop = chatMessages.scrollHeight;
      }
    }
  
    // Initial binding and rendering
    bindFilterEvents();
    filterProducts();
    renderActiveFilters();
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
  

  document.addEventListener('click', function(e) {
    const addBtn = e.target.closest('.add-btn');
    if (!addBtn) return;
    e.preventDefault();
    window.location.href = 'shopping-cart.php';
  });

  document.addEventListener('DOMContentLoaded', () => {
    // Add to cart buttons redirect
    document.querySelectorAll('button.modal-add-cart-btn').forEach(button => {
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
  