<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>User Profile - AbanaPh</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  <link rel="stylesheet" href="../css/profile.css" />
</head>
<body>
<div class="page-bg">
  <main>
    <header class="topbar" role="banner" aria-label="Primary header">
      <div class="nav-logo">
      <img src="http://localhost/DigitalStoreAbana/assets/images/logo.png" alt="Abana Logo" />
        <span>AbanaPh</span>
      </div>
      <div class="searchwrap">
        <input type="text" id="search-input" placeholder="Search products" aria-label="Search products" />
        <button class="search-btn" title="Search">
          <i class="fa fa-search"></i>
        </button>
      </div>
      <div class="top-actions">
        <button class="icon-btn cart-btn" title="cart" aria-label="Cart">
          <svg viewBox="0 0 24 24">
            <path d="M3 3h2l1 12h12l1-7H8"
              stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
          </svg>
          <span class="badge">6</span>
        </button>
        
        <button class="icon-btn" title="favorites" aria-label="Favorites">
          <i class="fa-regular fa-heart" style="font-size:20px;"></i>
        </button>
        <button class="icon-btn" title="notifications" aria-label="Notifications">
          <i class="fa-regular fa-bell" style="font-size:20px;"></i>
        </button>
        
        <div class="avatar">
          <a href="#"><i class="fa-solid fa-user"></i></a>
        </div>
      </div>
    </header>
    <div class="main-menu-bar">
      <div class="dropdown">
        <button class="menu-btn">
          <i class="fa fa-th-large"></i> Browse All Categories <i class="fa fa-chevron-down"></i>
        </button>
        <div class="dropdown-content">
          <a href="product-page.php">Fruits</a>
          <a href="product-page.php">Vegetables</a>
          <a href="product-page.php">Dairy</a>
          <a href="product-page.php">Snacks</a>
        </div>
      </div>
      <div class="menu-links-right">
        <a href="index.php" class="menu-link">Home</a>
        <a href="shop.php" class="menu-link">Shop</a>
        <a href="#" class="menu-link">About</a>
        <a href="#" class="menu-link">Contact</a>
      </div>
    </div>
    <div class="container">
      <div class="profile-main-wrapper">
        <aside class="profile-sidebar">
          <div class="profile-sidebar-items">
            <div class="profile-photo-block-sidebar">
              <div class="profile-img-wrap-sidebar">
                <i id="profile-temp-icon-side" class="fa fa-user-circle fa-user-circle-sidebar"></i>
                <img id="profile-img-side" alt="Profile Image"/>
              </div>
              <div class="profile-sidebar-name" id="profile-name-side">Sara Tancredi</div>
              <div class="profile-sidebar-location" id="profile-location-side">New York, USA</div>
            </div>
            <ul class="profile-sidebar-list">
              <li id="sidebar-userinfo" class="active"><i class="fa fa-user"></i>User info</li>
              <li id="sidebar-orders"><i class="fa fa-box"></i>My Orders</li>
              <li id="sidebar-accountsettings"><i class="fa fa-cog"></i>Account Settings</li>
            </ul>
            <div class="profile-sidebar-logout">
              <i class="fa fa-sign-out"></i> Log out
            </div>
          </div>
        </aside>
        <section class="profile-content-main" id="profile-section">
          <div class="profile-photo-block">
            <div class="profile-img-wrap">
              <i id="profile-temp-icon" class="fa fa-user-circle"></i>
              <img id="profile-img" alt="Profile Image"/>
              <input type="file" id="profile-img-input" accept="image/*" style="display:none" />
              <button class="profile-img-edit" type="button" title="Change photo" onclick="document.getElementById('profile-img-input').click()">
                <i class="fa fa-pencil"></i>
              </button>
            </div>
            <div class="profile-content-title" id="profile-name">Sara Tancredi</div>
            <div class="profile-content-location" id="profile-location">New York, USA</div>
          </div>
          <form id="profile-form" onsubmit="saveProfile(event)">
            <div class="profile-form-table">
              <div class="profile-form-group">
                <label class="profile-form-label">Name</label>
                <input class="profile-form-input" id="profile-input-name" type="text" value="Sara" />
              </div>
              <div class="profile-form-group">
                <label class="profile-form-label">Full Name</label>
                <input class="profile-form-input" id="profile-input-fullname" type="text" value="Tancredi" />
              </div>
              <div class="profile-form-group">
                <label class="profile-form-label">Email Address</label>
                <input class="profile-form-input" id="profile-input-email" type="email" value="SaraTancredi@gmail.com" />
              </div>
              <div class="profile-form-group">
                <label class="profile-form-label">Phone Number</label>
                <input class="profile-form-input" id="profile-input-phone" type="tel" value="(+98) 9123728167" />
              </div>
              <div class="profile-form-group">
                <label class="profile-form-label">Location</label>
                <input class="profile-form-input" id="profile-input-location" type="text" value="New York, USA" />
              </div>
              <div class="profile-form-group">
                <label class="profile-form-label">Postal Code</label>
                <input class="profile-form-input" id="profile-input-postal" type="text" value="23728167" />
              </div>
            </div>
            <div class="profile-form-action-row">
              <button class="profile-save-btn" type="submit">Save Changes</button>
            </div>
          </form>
        </section>
        <section class="profile-content-main" id="orders-section" style="display:none">
          <div style="display:flex;justify-content:space-between;align-items:center;">
            <h2>Your Orders</h2>
            <div style="display:flex;gap:10px;">
              <select id="order-status-filter">
                <option value="all">All Status</option>
                <option value="Processing">Processing</option>
                <option value="Completed">Completed</option>
                <option value="Cancel">Cancel</option>
              </select>
              <input type="date" id="order-date-filter">
              <select id="order-sort-filter">
                <option value="newest">Newest</option>
                <option value="oldest">Oldest</option>
              </select>
            </div>
          </div>
          <table class="orders-table" id="orders-table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Order</th>
                <th>Date</th>
                <th>Items</th>
                <th>Status</th>
                <th>Amount</th>
              </tr>
            </thead>
            <tbody>
              <!-- JS will fill rows here -->
            </tbody>
          </table>
        </section>
        <section class="profile-content-main" id="settings-section" style="display:none">
          <h2>Account Settings</h2>
          <form id="settings-form" style="margin-top: 36px;">
         <div class="profile-form-table">
            <div class="profile-form-group">
              <label class="profile-form-label">Change Email</label>
              <input class="profile-form-input" type="email" id="settings-email" value="SaraTancredi@gmail.com" />
            </div>
            <div class="profile-form-group">
              <label class="profile-form-label">Change Phone</label>
              <input class="profile-form-input" type="tel" id="settings-phone" value="(+98) 9123728167" />
            </div>
            <div class="profile-form-group">
              <label class="profile-form-label">Change Password</label>
              <input class="profile-form-input" type="password" id="settings-password" placeholder="New password" />
            </div>
            <div class="profile-form-group">
              <label class="profile-form-label">Confirm Password</label>
              <input class="profile-form-input" type="password" id="settings-password-confirm" placeholder="Confirm password" />
            </div>
            <div class="profile-form-group">
              <label class="profile-form-label">Notifications</label>
              <div style="display:flex;gap:12px;">
                <label><input type="checkbox" checked /> Order Updates</label>
                <label><input type="checkbox" /> Promotions</label>
                <label><input type="checkbox" checked /> Wishlist Alerts</label>
              </div>
            </div>
          </div>
          <div class="profile-form-action-row">
            <button class="profile-save-btn" type="submit">Save Settings</button>
            <button class="profile-save-btn" type="button" style="background:#e6492d;margin-left:16px;" onclick="deleteAccount()">Delete Account</button>
          </div>
        </form>
      </section>
    </div>
  </div>
</main>
<footer>
  <p>© 2025 Abana Digital Store. All rights reserved.</p>
</footer>
</div>
<script src="../js/profile.js"></script>
</body>
</html>
