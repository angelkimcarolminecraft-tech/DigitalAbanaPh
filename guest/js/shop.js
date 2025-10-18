  /* -------------------------
     Utilities + responsive page size
     ------------------------- */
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
    
      /* -------------------------
         Products dataset
         ------------------------- */
      const products = [
        { id: 1, name: "Fresh Cow Milk 1L", price: 120, oldPrice: 150, category: "Dairy", sub: "Milk", brand: "ABC", rating: 5, reviews: 25, promotion: ["New"], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Milk+1" },
        { id: 2, name: "Organic Soy Milk 1L", price: 140, oldPrice: 0, category: "Dairy", sub: "Milk", brand: "DEF", rating: 4, reviews: 12, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Soy+Milk" },
        { id: 3, name: "Greek Yogurt 400g", price: 180, oldPrice: 220, category: "Dairy", sub: "Curd & Yogurt", brand: "GHI", rating: 5, reviews: 40, promotion: ["Sale"], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Yogurt" },
        { id: 4, name: "Plain Curd 500g", price: 90, oldPrice: 0, category: "Dairy", sub: "Curd & Yogurt", brand: "ABC", rating: 4, reviews: 6, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Curd" },
        { id: 5, name: "Classic Potato Chips 80g", price: 65, oldPrice: 0, category: "Snacks & Munchies", sub: "Chips", brand: "JKL", rating: 4, reviews: 80, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Chips" },
        { id: 6, name: "Salted Mixed Nuts 200g", price: 220, oldPrice: 250, category: "Snacks & Munchies", sub: "Nuts & Seeds", brand: "DEF", rating: 5, reviews: 32, promotion: ["Best"], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Nuts" },
        { id: 7, name: "Spicy Tortilla Chips 90g", price: 75, oldPrice: 0, category: "Snacks & Munchies", sub: "Chips", brand: "GHI", rating: 4, reviews: 24, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Tortilla" },
        { id: 8, name: "Honey Roasted Peanuts 150g", price: 110, oldPrice: 0, category: "Snacks & Munchies", sub: "Nuts & Seeds", brand: "ABC", rating: 4, reviews: 14, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Peanuts" },
        { id: 9, name: "Organic Bananas (bunch)", price: 85, oldPrice: 0, category: "Fruits & Vegetables", sub: "Fruits", brand: "GHI", rating: 5, reviews: 60, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Bananas" },
        { id: 10, name: "Red Apples (kg)", price: 160, oldPrice: 190, category: "Fruits & Vegetables", sub: "Fruits", brand: "DEF", rating: 4, reviews: 22, promotion: ["Sale"], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Apples" },
        { id: 11, name: "Fresh Broccoli (head)", price: 95, oldPrice: 0, category: "Fruits & Vegetables", sub: "Vegetables", brand: "ABC", rating: 4, reviews: 12, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Broccoli" },
        { id: 12, name: "Cherry Tomatoes 400g", price: 120, oldPrice: 0, category: "Fruits & Vegetables", sub: "Vegetables", brand: "JKL", rating: 5, reviews: 40, promotion: ["Best"], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Tomatoes" },
        { id: 13, name: "Sparkling Cola 1.5L", price: 85, oldPrice: 0, category: "Cold Drinks & Juices", sub: "Soft Drinks", brand: "DEF", rating: 4, reviews: 130, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Cola" },
        { id: 14, name: "Orange Juice 1L", price: 140, oldPrice: 170, category: "Cold Drinks & Juices", sub: "Fruit Juices", brand: "ABC", rating: 5, reviews: 28, promotion: ["New"], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=OJ" },
        { id: 15, name: "Lemonade 1L", price: 130, oldPrice: 0, category: "Cold Drinks & Juices", sub: "Soft Drinks", brand: "GHI", rating: 4, reviews: 16, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Lemonade" },
        { id: 16, name: "Apple Juice 1L", price: 150, oldPrice: 0, category: "Cold Drinks & Juices", sub: "Fruit Juices", brand: "JKL", rating: 5, reviews: 20, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Apple+Juice" },
        { id: 17, name: "Corn Flakes 350g", price: 120, oldPrice: 0, category: "Breakfast & Instant Food", sub: "Cereals", brand: "ABC", rating: 4, reviews: 44, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Corn+Flakes" },
        { id: 18, name: "Instant Noodles 5-pack", price: 95, oldPrice: 120, category: "Breakfast & Instant Food", sub: "Instant Meals", brand: "DEF", rating: 3, reviews: 54, promotion: ["Sale"], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Noodles" },
        { id: 19, name: "Oatmeal 400g", price: 160, oldPrice: 0, category: "Breakfast & Instant Food", sub: "Cereals", brand: "GHI", rating: 5, reviews: 18, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Oats" },
        { id: 20, name: "Cup Soup Instant", price: 75, oldPrice: 0, category: "Breakfast & Instant Food", sub: "Instant Meals", brand: "JKL", rating: 4, reviews: 10, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Cup+Soup" },
        { id: 21, name: "Whole Wheat Bread", price: 55, oldPrice: 0, category: "Bakery & Biscuits", sub: "Bread & Bakery", brand: "ABC", rating: 4, reviews: 14, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Bread" },
        { id: 22, name: "Chocolate Biscuits 200g", price: 90, oldPrice: 0, category: "Bakery & Biscuits", sub: "Biscuits", brand: "DEF", rating: 5, reviews: 72, promotion: ["Best"], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Biscuits" },
        { id: 23, name: "Fresh Chicken - Whole (kg)", price: 160, oldPrice: 0, category: "Chicken, Meat & Fish", sub: "Chicken", brand: "GHI", rating: 4, reviews: 18, promotion: [], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Chicken" },
        { id: 24, name: "Salmon Fillet (250g)", price: 390, oldPrice: 450, category: "Chicken, Meat & Fish", sub: "Fish", brand: "JKL", rating: 5, reviews: 55, promotion: ["New"], availability: "In Stock", image: "https://via.placeholder.com/400x300?text=Salmon" }
      ];
    
      /* -------------------------
         DOM references
         ------------------------- */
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
      const categoriesAccordion = document.getElementById('categories-accordion');
    
      function allFilterCheckboxes() {
        return Array.from(document.querySelectorAll('input[type="checkbox"]'));
      }
    
      const activeFilterOrder = [];
      let moreDropdownOpen = false;
    
      function updateActiveFilterOrder(key) {
        const idx = activeFilterOrder.indexOf(key);
        if (idx !== -1) activeFilterOrder.splice(idx, 1);
        activeFilterOrder.unshift(key);
      }
    
      function renderStars(rating) {
        let stars = '';
        for (let i = 0; i < 5; i++) stars += (i < Math.floor(rating)) ? '★' : '☆';
        return stars;
      }
    
      /* -------------------------
         Render products (cards) - design matched to old code exactly
         ------------------------- */
      function renderProducts(productsArr) {
        productGrid.innerHTML = '';
        if (!productsArr || productsArr.length === 0) {
          productGrid.innerHTML = '<p>No products found with current filter.</p>';
          paginationControls.innerHTML = '';
          if (productCount) productCount.innerHTML = `<strong>0</strong> Products found`;
          return;
        }
    
        const startIndex = (currentPage - 1) * PRODUCTS_PER_PAGE;
        const endIndex = startIndex + PRODUCTS_PER_PAGE;
        const paginatedProducts = productsArr.slice(startIndex, endIndex);
    
        paginatedProducts.forEach(p => {
          const card = document.createElement('article');
          card.className = 'card';
          card.dataset.productId = p.id;
          const badge = (p.promotion && p.promotion.length) ? p.promotion[0]
                       : (p.oldPrice && p.oldPrice > p.price) ? `-${Math.round((1 - (p.price / p.oldPrice)) * 100)}%`
                       : '';
          card.innerHTML = `
            ${badge ? `<div class="card-badge">${badge}</div>` : ''}
            <div class="img-hover-wrap">
              <img src="${p.image}" alt="${p.name}" class="img-wrap" onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'"/>
              <div class="hover-icons" aria-hidden="true">
                <button title="Quick View" class="icon-eye"><i class="fa-regular fa-eye"></i></button>
                <button title="Wishlist" class="icon-heart"><i class="fa-regular fa-heart"></i></button>
              </div>
            </div>
            <div class="card-info">
              <div>
                <div class="category">${p.category} ${p.sub ? '› ' + p.sub : ''}</div>
                <h3 class="product-title">${p.name}</h3>
                <div class="brand"><strong>Brand:</strong> ${p.brand}</div>
                <div class="rating"><span class="star">${renderStars(p.rating)}</span> <span class="count">(${p.reviews})</span></div>
              </div>
              <div class="price-row">
                <div>
                  <span class="price">₱${p.price}</span>
                  ${p.oldPrice ? `<span class="old-price">₱${p.oldPrice}</span>` : ''}
                </div>
                <button class="add-btn" aria-label="Add ${p.name}">+ Add</button>
              </div>
            </div>
          `;
          // Card click navigates to product view except on button clicks
          card.addEventListener('click', function(e) {
            if (e.target.closest('button') || e.target.closest('.hover-icons')) return;
            const pname = p.name.toLowerCase().replace(/'/g,'').replace(/ & /g,'-').replace(/\s+/g,'-');
            window.location.href = 'product-view.php?product=' + encodeURIComponent(pname);
          });
    
          // Add button behavior
          const addBtn = card.querySelector('.add-btn');
          addBtn.addEventListener('click', (ev) => {
            ev.stopPropagation();
            addBtn.textContent = 'Added';
            setTimeout(()=> addBtn.innerHTML = '+ Add', 900);
          });
    
          // hover-icons wishlist toggle (works without modal)
          const wishBtn = card.querySelector('.icon-heart');
          if (wishBtn) {
            wishBtn.addEventListener('click', function(e) {
              e.stopPropagation();
              const icon = wishBtn.querySelector('i');
              if (icon) icon.classList.toggle('fa-regular'), icon.classList.toggle('fa-solid');
            });
          }
    
          // quick view left inert (modal removed)
          const qBtn = card.querySelector('.icon-eye');
          if (qBtn) {
            qBtn.addEventListener('click', function(e) {
              e.stopPropagation();
              // No quick-view modal: intentionally left as no-op
            });
          }
    
          productGrid.appendChild(card);
        });
    
        renderPaginationControls(productsArr.length);
        if (productCount) productCount.innerHTML = `<strong>${productsArr.length}</strong> Products found`;
      }
    
      /* -------------------------
         Pagination
         ------------------------- */
      function renderPaginationControls(totalProducts) {
        paginationControls.innerHTML = '';
        const totalPages = Math.ceil(totalProducts / PRODUCTS_PER_PAGE);
        if (totalPages <= 1) return;
    
        const prevBtn = document.createElement('button');
        prevBtn.className = 'pagination-btn';
        prevBtn.textContent = 'Prev';
        prevBtn.disabled = currentPage === 1;
        prevBtn.addEventListener('click', () => { if (currentPage > 1) { currentPage--; filterProducts(); } });
        paginationControls.appendChild(prevBtn);
    
        let windowSize = 5;
        let startPage = Math.max(1, currentPage - Math.floor(windowSize / 2));
        let endPage = startPage + windowSize - 1;
        const total = totalPages;
        if (endPage > total) { endPage = total; startPage = Math.max(1, endPage - windowSize + 1); }
        for (let i = startPage; i <= endPage; i++) {
          const pageBtn = document.createElement('button');
          pageBtn.className = 'pagination-btn';
          pageBtn.textContent = i;
          if (i === currentPage) { pageBtn.disabled = true; pageBtn.classList.add('disabled'); }
          pageBtn.addEventListener('click', () => { currentPage = i; filterProducts(); });
          paginationControls.appendChild(pageBtn);
        }
    
        const nextBtn = document.createElement('button');
        nextBtn.className = 'pagination-btn';
        nextBtn.textContent = 'Next';
        nextBtn.disabled = currentPage === totalPages;
        nextBtn.addEventListener('click', () => { if (currentPage < totalPages) { currentPage++; filterProducts(); } });
        paginationControls.appendChild(nextBtn);
      }
    
      /* -------------------------
         Filtering logic (dynamic)
         ------------------------- */
      function filterProducts() {
        const checkboxes = allFilterCheckboxes();
        const anyChecked = checkboxes.some(chk => chk.checked);
        const filters = {
          categories: [], // subcategory values (e.g. "Milk", "Fruits")
          brands: [],
          stars: [],
          promotions: [],
          availability: [],
          maxPrice: priceRange ? Number(priceRange.value) : Infinity,
          search: (searchInput && searchInput.value) ? searchInput.value.toLowerCase() : ''
        };
    
        checkboxes.forEach(chk => {
          if (!chk.checked) return;
          const t = chk.dataset.type;
          if (t === 'category') filters.categories.push(chk.value);
          else if (t === 'brand') filters.brands.push(chk.value);
          else if (t === 'star') filters.stars.push(Number(chk.value));
        });
    
        if (promotionsSelect && promotionsSelect.value) filters.promotions.push(promotionsSelect.value);
        if (availabilitySelect && availabilitySelect.value) filters.availability.push(availabilitySelect.value);
    
        const priceAtMax = priceRange && Number(priceRange.value) >= Number(priceRange.max);
        const noSelections = !anyChecked && !promotionsSelect.value && !availabilitySelect.value && !filters.search && priceAtMax && !sortSelect.value;
        let filtered = products.slice();
    
        if (noSelections) {
          const firstAccordion = categoriesAccordion && categoriesAccordion.querySelector('.accordion-item');
          if (firstAccordion) {
            const categoryName = firstAccordion.dataset.category;
            filtered = filtered.filter(p => p.category === categoryName);
          }
        }
    
        // Apply normal filters
        filtered = filtered.filter(p => {
          if (filters.categories.length && !filters.categories.includes(p.sub)) return false;
          if (filters.brands.length && !filters.brands.includes(p.brand)) return false;
          if (filters.stars.length && !filters.stars.includes(Math.floor(p.rating))) return false;
          if (filters.promotions.length && !filters.promotions.some(pr => p.promotion.includes(pr))) return false;
          if (filters.availability.length && !filters.availability.includes(p.availability)) return false;
          if (p.price > filters.maxPrice) return false;
          if (filters.search && !p.name.toLowerCase().includes(filters.search)) return false;
          return true;
        });
    
        // sorting
        if (sortSelect && sortSelect.value) {
          if (sortSelect.value === 'lowest') filtered.sort((a,b)=>a.price-b.price);
          if (sortSelect.value === 'highest') filtered.sort((a,b)=>b.price-a.price);
          if (sortSelect.value === 'latest') filtered.sort((a,b)=>b.id - a.id);
        }
    
        currentFilteredProducts = filtered;
        const totalPages = Math.ceil(filtered.length / PRODUCTS_PER_PAGE) || 1;
        if (currentPage > totalPages) currentPage = 1;
        renderProducts(filtered);
        renderActiveFilters();
      }
    
      /* -------------------------
         Active filter chips (dynamic)
         ------------------------- */
      function getActiveFilterEntries() {
        const entriesMap = new Map();
        const checkboxes = allFilterCheckboxes();
    
        checkboxes.forEach(chk => {
          if (!chk.checked) return;
          const type = chk.dataset.type;
          const key = `${type}:${chk.value}`;
          if (type === 'category') {
            entriesMap.set(key, { key, label: chk.value, uncheck: () => { chk.checked = false; } });
          } else if (type === 'brand') {
            entriesMap.set(key, { key, label: chk.value, uncheck: () => { chk.checked = false; } });
          } else if (type === 'star') {
            entriesMap.set(key, { key, label: `${chk.value} Star`, uncheck: () => { chk.checked = false; } });
          }
        });
    
        if (priceRange && Number(priceRange.value) < Number(priceRange.max)) {
          const key = `price<=${priceRange.value}`;
          entriesMap.set(key, { key, label: `≤ ₱${priceRange.value}`, uncheck: () => { priceRange.value = priceRange.max; currentPriceSpan.textContent = `₱${priceRange.max}`; } });
        }
        if (promotionsSelect && promotionsSelect.value) {
          const key = `promoSel:${promotionsSelect.value}`;
          entriesMap.set(key, { key, label: promotionsSelect.value, uncheck: () => { promotionsSelect.value = ''; } });
        }
        if (availabilitySelect && availabilitySelect.value) {
          const key = `availSel:${availabilitySelect.value}`;
          entriesMap.set(key, { key, label: availabilitySelect.value, uncheck: () => { availabilitySelect.value = ''; } });
        }
        if (searchInput && searchInput.value.trim().length) {
          const key = `q:${searchInput.value.trim()}`;
          entriesMap.set(key, { key, label: `“${searchInput.value.trim()}”`, uncheck: () => { searchInput.value = ''; } });
        }
    
        // Respect previously stored order then append remaining
        const ordered = [];
        for (const k of activeFilterOrder) {
          if (entriesMap.has(k)) { ordered.push(entriesMap.get(k)); entriesMap.delete(k); }
        }
        for (const v of entriesMap.values()) ordered.push(v);
    
        // Sync activeFilterOrder
        activeFilterOrder.length = 0;
        ordered.forEach(e => activeFilterOrder.push(e.key));
    
        return ordered;
      }
    
      function makeChip(entry) {
        const chip = document.createElement('span');
        chip.className = 'filter-chip';
        chip.setAttribute('data-key', entry.key);
        chip.textContent = entry.label;
        const btn = document.createElement('button');
        btn.className = 'remove-chip';
        btn.type = 'button';
        btn.setAttribute('aria-label','Remove filter');
        btn.textContent = '×';
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          entry.uncheck();
          currentPage = 1;
          filterProducts();
        });
        chip.appendChild(btn);
        return chip;
      }
    
      function makeDropdownItem(entry) {
        return makeChip(entry);
      }
    
      function renderActiveFilters() {
        const entries = getActiveFilterEntries();
        activeFiltersWrap.innerHTML = '';
        hiddenDropdown.innerHTML = '';
        toggleHiddenBtn.style.display = 'none';
        hiddenDropdown.style.display = 'none';
    
        const visible = entries.slice(0, 4);
        const hidden = entries.slice(4);
    
        visible.forEach(entry => activeFiltersWrap.appendChild(makeChip(entry)));
    
        if (hidden.length > 0) {
          toggleHiddenBtn.style.display = 'inline-flex';
          hidden.forEach(entry => hiddenDropdown.appendChild(makeDropdownItem(entry)));
          activeFiltersWrap.appendChild(toggleHiddenBtn);
    
          toggleHiddenBtn.onclick = e => {
            e.stopPropagation();
            if (hiddenDropdown.style.display === 'flex') {
              moreDropdownOpen = false; hiddenDropdown.style.display = 'none';
            } else {
              moreDropdownOpen = true; hiddenDropdown.style.display = 'flex';
              setTimeout(()=> { document.addEventListener('click', closeHiddenDropdown, { once: true }); }, 0);
            }
          };
          function closeHiddenDropdown(event) {
            if (!hiddenDropdown.contains(event.target) && event.target !== toggleHiddenBtn) {
              moreDropdownOpen = false; hiddenDropdown.style.display = 'none';
            }
          }
    
          if (moreDropdownOpen) {
            hiddenDropdown.style.display = 'flex';
            setTimeout(()=> { document.addEventListener('click', closeHiddenDropdown, { once: true }); }, 0);
          }
        } else {
          moreDropdownOpen = false;
          toggleHiddenBtn.onclick = null;
        }
      }
    
      /* -------------------------
         Event binding for filters
         ------------------------- */
      function filterListener(event) {
        const target = event.target;
        let key = null;
        if (target.matches('input[type="checkbox"]') && target.checked) {
          const t = target.dataset.type;
          key = `${t}:${target.value}`;
        } else if (target === priceRange) {
          if (Number(target.value) < Number(target.max)) key = `price<=${target.value}`;
        } else if (target === searchInput) {
          if (target.value.trim().length > 0) key = `q:${target.value.trim()}`;
        } else if (target === promotionsSelect && target.value) key = `promoSel:${target.value}`;
        else if (target === availabilitySelect && target.value) key = `availSel:${target.value}`;
    
        if (key) updateActiveFilterOrder(key);
        currentPage = 1;
        filterProducts();
        renderActiveFilters();
      }
    
      function bindFilterEvents() {
        const checkboxes = allFilterCheckboxes();
        checkboxes.forEach(chk => {
          chk.removeEventListener('change', filterListener);
          chk.addEventListener('change', filterListener);
        });
        if (priceRange) {
          priceRange.removeEventListener('input', filterListener);
          priceRange.addEventListener('input', filterListener);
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
      }
    
      /* -------------------------
         Clear filters button
         ------------------------- */
      if (clearBtn) {
        clearBtn.addEventListener('click', () => {
          allFilterCheckboxes().forEach(chk => chk.checked = false);
          if (promotionsSelect) promotionsSelect.value = '';
          if (availabilitySelect) availabilitySelect.value = '';
          if (priceRange) { priceRange.value = priceRange.max; currentPriceSpan.textContent = `₱${priceRange.max}`; }
          if (searchInput) searchInput.value = '';
          currentPage = 1;
          filterProducts();
          renderActiveFilters();
        });
      }
    
      /* -------------------------
         Accordion behaviour for categories
         ------------------------- */
      (function setupAccordion() {
        if (!categoriesAccordion) return;
        categoriesAccordion.querySelectorAll('.accordion-header').forEach(header => {
          header.addEventListener('click', function() {
            const parent = header.parentElement;
            const body = header.nextElementSibling;
            const currentlyOpen = parent.classList.contains('open');
            // close all
            categoriesAccordion.querySelectorAll('.accordion-item').forEach(item => {
              item.classList.remove('open');
              const b = item.querySelector('.accordion-body');
              if (b) b.classList.remove('active');
            });
            if (!currentlyOpen) {
              parent.classList.add('open');
              if (body) body.classList.add('active');
            }
          });
          header.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); header.click(); }
          });
        });
      })();
    
      /* -------------------------
         Ready: initial binding + render
         ------------------------- */
      bindFilterEvents();
      // initialize price label
      if (priceRange && currentPriceSpan) currentPriceSpan.textContent = `₱${priceRange.value}`;
      // initial filtering/render
      filterProducts();
    
      // re-render on resize (keeps grid sizing consistent)
      window.addEventListener('resize', () => {
        // debounce quick resize events
        clearTimeout(window._renderResizeTimeout);
        window._renderResizeTimeout = setTimeout(() => {
          renderProducts(currentFilteredProducts);
        }, 120);
      });
    
      // ensure keyboard accessibility for add buttons & hover icons
      document.addEventListener('click', function(e) {
        const add = e.target.closest('.add-btn');
        if (add) {
          const card = add.closest('.card');
          if (card) {
            add.textContent = 'Added';
            setTimeout(()=> add.innerHTML = '+ Add', 900);
          }
        }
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
    
      // simple wishlist toggle (delegated)
      document.addEventListener('click', function(e) {
        const wish = e.target.closest('.icon-heart');
        if (wish) {
          e.preventDefault();
          const icon = wish.querySelector('i');
          if (icon) icon.classList.toggle('fa-regular'), icon.classList.toggle('fa-solid');
        }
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
    });
    
  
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
      
      

      document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('button.add-btn').forEach(button => {
          button.addEventListener('click', () => {
            window.location.href = 'shopping-cart.php';
          });
        });
      });
      