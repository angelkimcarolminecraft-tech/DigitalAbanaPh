<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  <style>
    body {
      background: #e9edf5;
      margin: 0;
      font-family: 'Poppins', sans-serif;
    }
    .container {
      max-width: 950px;
      margin: 48px auto;
      display: flex;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 8px 40px #0001;
      min-height: 600px;
    }
    .login-left {
      flex: 1.1;
      background: #fff;
      padding: 54px 50px 52px 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      border-radius:20px 0 0 20px;
    }
    .login-logo {
      display: flex;
      align-items: center;
      gap: 9px;
      margin-bottom: 11px;
    }
    .login-logo img {
      height: 34px;
      width: 34px;
      object-fit: contain;
    }
    .login-logo span {
      font-size: 1.3em;
      font-weight: 700;
      color: #1976d2;
      letter-spacing:0.3px;
      vertical-align:middle;
    }
    .login-title {
      font-size: 1.6em;
      font-weight: 700;
      margin-bottom: 8px;
      color: #18244d;
      margin-top: 6px;
    }
    .login-desc {
      color: #7a849c;
      margin-bottom: 22px;
      font-size: 1.04em;
    }
    .login-socials {
      display: flex;
      gap: 14px;
      margin-bottom: 22px;
    }
    .login-socials button {
      flex: 1;
      font: inherit;
      border: 1px solid #e6eaf2;
      border-radius: 7px;
      background: #fff;
      color: #232956;
      height: 40px;
      display: flex;
      align-items: center;
      gap: 10px;
      justify-content: center;
      cursor: pointer;
      transition: .14s;
      font-weight: 500;
      font-size: 1.11em;
      box-shadow:0 1px 1px #0001;
    }
    .login-socials button img {
      width: 20px; height: 20px; display:block;
    }
    .login-socials button:hover { background:#f2f7fe; }
    .login-sep {
      color:#b7bccd; text-align:center; margin:23px 0 8px 0; font-size:0.97em; position:relative;
      letter-spacing: 0.02em;
    }
    .login-sep:before,
    .login-sep:after {
      content:""; position:absolute; top:50%; width:36%; height:1px; background:#e7eaf0;
    }
    .login-sep:before { left:0; }
    .login-sep:after { right:0; }
    form { display: flex; flex-direction: column; gap: 13px; margin-top:12px;}
    .input-wrap {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }
    .input-label {
      font-weight: 500;
      color: #1d2443;
      margin-bottom: 2px;
      font-size: 1.04em;
      padding-left: 2px;
    }
    .input-bar {
      display: flex;
      align-items: center;
      background: #f7faff;
      border-radius: 8px;
      border: 1.2px solid #dae3f3;
      transition: border-color 0.18s;
    }
    .input-bar:focus-within {
      border-color: #1976d2;
    }
    .input-bar svg {
      flex-shrink:0;
      width: 22px;
      height: 22px;
      margin-left: 13px;
      margin-right: 8px;
      color: #b6b9c4;
    }
    .input-bar input[type="email"],
    .input-bar input[type="password"] {
      font: inherit;
      background: transparent;
      outline: none;
      border: none;
      padding: 13px 10px 13px 0;
      font-size: 1.10em;
      width: 100%;
      color:#252748;
    }
    .input-bar input::placeholder { color: #b2b7c0; }
    .input-bar .toggle-pwd {
      background: none; border: none; color: #b2b7c0; font-size: 1.16em;
      cursor: pointer; margin-right: 14px;
      display: flex; align-items:center;
    }
    .form-links {
      display: flex; justify-content: space-between; align-items: center; margin: 2px 0 7px 0; font-size: 0.99em;
    }
    .form-links a { color: #1976d2; text-decoration: none; }
    .form-links label { display: flex; align-items: center; gap: 6px; font-weight: 400; }
    .btn-main {
      background: #1976d2; color: #fff; border: none; border-radius: 8px;
      padding: 12px 0; font-size: 1.13em; font-weight: 600; cursor: pointer;
      margin-top: 5px; transition: background 0.11s;
    }
    .btn-main:hover { background: #155bb1; }
    .bottom-link {
      text-align: center; margin-top: 26px; color: #757fa3; font-size: 1.01em;
    }
    .bottom-link a { color: #1976d2; text-decoration: none; font-weight: 500;}
    /* Right Side */
    .login-right {
      flex: 1;
      background: #1976d2;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius:0 20px 20px 0;
    }
    .info-block { width:78%; }
    .info-block h2 { font-weight:700; font-size:1.43em; max-width:460px; margin-bottom:20px;}
    .info-block p { margin:16px 0; color:#e9f0fc; font-size:1.08em;}
    .info-icons { display: flex; gap: 22px; margin-top:24px;}
    .info-icons img { width:36px; }
    @media (max-width:900px) {
      .container{ width:99vw;}
    }
    @media (max-width:760px) {
      .container { flex-direction:column; max-width:97vw;}
      .login-right { display:none;}
      .login-left { border-radius:20px;}
    }
  </style>
</head>
<body>
<div class="container">
  <div class="login-left">
    <div class="login-logo">
    <img src="http://localhost/DigitalStoreAbana/assets/images/logo.png" alt="Abana Logo" />
      <span>AbanaPh</span>
    </div>
    <div class="login-title">Log in to your Account</div>
    <div class="login-desc">Welcome back! Select method to log in:</div>
    <div class="login-socials">
      <button type="button"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/google.svg" /> Google</button>
      <button type="button"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/facebook.svg" /> Facebook</button>
    </div>
    <div class="login-sep">or continue with email</div>
    <form method="post" action="login-process.php" autocomplete="on">
      <div class="input-wrap">
        <span class="input-label">Email</span>
        <div class="input-bar">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="3"/><path d="M2 7l10 6 10-6"/></svg>
          <input type="email" id="email" name="email" autocomplete="email" required placeholder="Enter your email" />
        </div>
      </div>
      <div class="input-wrap">
        <span class="input-label">Password</span>
        <div class="input-bar">
          <svg fill="currentColor" viewBox="0 0 24 24"><rect width="14" height="10" x="5" y="7" rx="3"/><circle cx="12" cy="12" r="2.3"/></svg>
          <input type="password" id="password" name="password" required minlength="6" autocomplete="current-password" placeholder="Enter your password" />
          <button type="button" class="toggle-pwd" tabindex="-1" aria-label="Show Password" onclick="const pwd=this.previousElementSibling;pwd.type=pwd.type==='password'?'text':'password';this.innerHTML=pwd.type==='password'?'&#128065;':'&#128064;'">&#128065;</button>
        </div>
      </div>
      <div class="form-links">
        <label><input type="checkbox" name="remember" /> Remember me</label>
        <a href="#">Forgot Password?</a>
      </div>
      <button class="btn-main" type="submit">Log in</button>
    </form>
    <div class="bottom-link">Don't have an account? <a href="register.php">Create an account</a></div>
  </div>
  <div class="login-right">
    <div class="info-block">
      <h2>ABANA ONLINE SHOP</h2>
      <p>.....</p>
      <div class="info-icons">
   
      </div>
    </div>
  </div>
</div>
<script>
  document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault();
    // Optionally, add field validation here
    window.location.href = 'index.php';
  });
</script>

</body>
</html>
