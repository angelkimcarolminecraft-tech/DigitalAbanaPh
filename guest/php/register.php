<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Register</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="icon" type="image/png" sizes="100x100" href="../assets/images/logo2.png" />
  <style>
    body { background: #f4f4fb; margin:0; font-family: 'Poppins', sans-serif; }
    .register-container {
      max-width: 1050px;
      min-width: 340px;
      margin: 38px auto;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 4px 32px #0002;
      display: flex;
      padding: 0;
      overflow: hidden;
      /* height: 480px;  DON'T USE FIXED HEIGHT! */
    }
    .register-visual {
      background: #ecebf9;
      flex: 0.95;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      min-width: 280px;
      max-width: 380px;
      padding: 22px 10px 22px 26px;
    }
    .register-visual-title {
      color: #382ba7;
      font-size: 1.4em;
      font-weight: 700;
      margin-bottom: 9px;
      text-align: center;
      letter-spacing: 0.4px;
    }
    .register-visual-desc {
      color: #625d91;
      font-size: 1em;
      margin-bottom: 2px;
      text-align: center;
      line-height: 1.55;
      letter-spacing: 0.01em;
    }
    .register-form-wrap {
      flex: 1.4;
      padding: 32px 38px 26px 38px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .register-title {
      font-weight: 700;
      font-size: 2em;
      color: #282156;
      margin-bottom: 5px;
    }
    .register-form {
      display: flex;
      flex-direction: column;
      width: 100%;
      gap: 11px;
      margin: 17px 0 10px 0;
    }
    .register-form label {
      color: #64627b;
      font-weight: 600;
      margin-bottom: 2px;
      font-size: 1em;
    }
    .register-form input[type="text"],
    .register-form input[type="email"],
    .register-form input[type="password"] {
      width: 100%;
      font-size: 1em;
      border: 1px solid #e6e6ec;
      border-radius: 6px;
      padding: 10px 14px 10px 14px;
      background: #f7f4fc;
    }
    .register-btn {
      background: #6144e2;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 1.08em;
      margin-top: 10px;
      padding: 12px 0;
      cursor: pointer;
    }
    .register-btn:hover { background: #4937a5; }
    .register-options {
      margin: 10px 0 4px 0;
      text-align: center;
      color: #a6a1c4;
      font-size: 1em;
    }
    .register-options a {
      color: #6144e2;
      text-decoration: none;
      margin: 0 7px;
      vertical-align: middle
    }
    .terms-row {
      font-size: 0.97em;
      color: #797796;
      margin-top: 6px;
      line-height: 1.4;
    }
    .terms-row input[type="checkbox"] {
      margin-right: 7px;
    }
    .bottom-link {
      margin-top: 20px;
      font-size: 1em;
      text-align: center;
      color: #858199;
    }
    .bottom-link a {
      color: #6144e2;
      text-decoration: none;
    }
    @media (max-width: 1100px) {
      .register-container { max-width: 97vw; }
      .register-visual { min-width: 170px; }
      .register-form-wrap { padding: 30px 12vw 20px 8vw; }
    }
    @media (max-width: 900px) {
      .register-container { flex-direction: column; }
      .register-visual { display: none; }
      .register-form-wrap { padding: 35px 6vw 28px 6vw; }
    }
  </style>
</head>
<body>
<div class="register-container">
  <div class="register-visual">
    <div class="register-visual-title">Welcome to Your Digital Store</div>
    <div class="register-visual-desc">
      Create your free account to shop, save favorites, and enjoy special offers.<br/>
      Fast registration, secure checkout, and personalized experience await!
    </div>
  </div>
  <div class="register-form-wrap">
    <div class="register-title">Create an account</div>
    <form class="register-form" action="register-process.php" method="post">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" required autocomplete="name" />
      <label for="reg-email">Email Address</label>
      <input type="email" id="reg-email" name="email" required autocomplete="email" />
      <label for="reg-password">Password</label>
      <input type="password" id="reg-password" name="password" required autocomplete="new-password" />
      <label for="reg-confirm">Confirm Password</label>
      <input type="password" id="reg-confirm" name="confirm" required autocomplete="new-password" />
      <div class="terms-row">
        <input type="checkbox" id="terms" required />
        By registering your details, you agree to our
        <a href="#">Terms & Conditions</a>,
        and <a href="#">Privacy and Cookie Policy</a>.
      </div>
      <button class="register-btn" type="submit">REGISTER</button>
    </form>
    <div class="register-options">
      Or sign up with:
      <a href="#"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/facebook.svg" width="17" /></a>
      <a href="#"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/google.svg" width="17" /></a>
    </div>
    <div class="bottom-link">
      Already have an account?
      <a href="login.php">Sign in</a>
    </div>
  </div>
</div>
</body>
</html>
