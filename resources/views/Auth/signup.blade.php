<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Guley Threads — Register</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/Auth.css') }}">

  <style>
    /* Center the single auth box without affecting header/footer */
    .auth-section { background:#fff; }
    .auth-forms {
      display:flex; align-items:center; justify-content:center;
      min-height: 64vh; /* keeps it centered in view */
      padding: 30px 12px;
    }
    .auth-box {
      width:100%; max-width: 440px;
      background:#ffffff; border-radius: 14px;
      box-shadow: 0 12px 30px rgba(0,0,0,.08);
      padding: 24px 20px;
      border: 1px solid #f0f0f0;
    }
    .auth-box h3 {
      margin: 0 0 12px;
      font-weight: 800; letter-spacing: .06em;
      text-align:center;
    }
    .auth-box .sub {
      text-align:center; color:#6b6b6b; margin-bottom: 14px; font-size: 13px;
    }
    .auth-box form { display:flex; flex-direction:column; gap:12px; }
    .auth-box input[type="text"],
    .auth-box input[type="email"],
    .auth-box input[type="password"]{
      height: 44px; border-radius: 10px; border:1px solid #e6e6e6; background:#fafafa;
      padding: 0 14px; font-size: 14px; outline: none; transition: box-shadow .18s, border-color .18s;
    }
    .auth-box input:focus{
      border-color:#d7a469;
      box-shadow: 0 0 0 3px rgba(215,164,105,.18);
      background:#fff;
    }
    .auth-box .checkbox{
      display:flex; gap:10px; align-items:flex-start;
      color:#6b6b6b; font-size: 13px; line-height:1.5;
    }
    .auth-box .btn{
      height:46px; border-radius:10px; border:none; cursor:pointer;
      background:#6f1d37; color:#fff; font-weight:700; letter-spacing:.08em;
      transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
    }
    .auth-box .btn:hover{ transform: translateY(-1px); filter:brightness(1.06);
      box-shadow: 0 10px 22px rgba(111,29,55,.25);
    }
    .switch-auth{ text-align:center; margin-top:10px; color:#6b6b6b; }
    .switch-auth a{ color:#6f1d37; font-weight:700; text-decoration:none; }
    .switch-auth a:hover{ text-decoration:underline; }

    /* Alerts (kept exactly as your style logic) */
    .alert { position: relative; padding: 14px 18px; margin: 15px 0; border-radius: 8px; font-weight: 500; display: flex; align-items: flex-start; gap: 10px; animation: fadeIn .4s ease-in-out; }
    .alert svg { flex-shrink: 0; width: 22px; height: 22px; margin-top: 2px; }
    .alert ul { margin: 6px 0 0 20px; padding: 0; }
    .alert strong { display: block; margin-bottom: 4px; }
    .alert-success { background: #e8f5e9; color: #1b5e20; border: 1px solid #c8e6c9; }
    .alert-error { background: #ffebee; color: #b71c1c; border: 1px solid #ffcdd2; }
    .alert-close { position: absolute; top: 8px; right: 12px; font-size: 18px; font-weight: bold; color: inherit; cursor: pointer; opacity: .7; transition: opacity .2s; }
    .alert-close:hover { opacity: 1; }
    @keyframes fadeIn { from {opacity: 0; transform: translateY(-5px);} to {opacity: 1; transform: translateY(0);} }
    @keyframes fadeOut { from {opacity: 1; transform: translateY(0);} to {opacity: 0; transform: translateY(-5px);} }
  </style>
</head>
<body>

<!-- Top strip -->
<div class="strip">
  <div class="container inner">
    <div class="reveal">Currency : PKR</div>
    <div class="reveal">
      <a href="{{ route('signup') }}">Register</a>
      <a href="{{ route('login') }}">Sign In</a>
      <span class="cart-pill">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4m10 0a2 2 0 1 0 .001 4.001A2 2 0 0 0 17 18M7.2 6l.31 2H21l-2 7H8.5l-.2-1H18l1-3H7.3l-.8-5H3V4h3.2l1 2Z"/></svg>
        empty <span class="caret">v</span>
      </span>
    </div>
  </div>
</div>

<!-- Header -->
<header>
  <div class="container hd">
    <div class="brand reveal">
      <div class="logo"></div>
      <h1>Guley<br><small>Threads</small></h1>
    </div>
    <nav class="nav reveal">
      <a href="#">THE BRAND</a>
      <a href="#">WOMEN</a>
      <a href="#">CONTACT US</a>
    </nav>
    <div class="search reveal">
      <input type="search" placeholder="Search.." aria-label="Search">
    </div>
  </div>
</header>

<!-- Hero -->
<section class="hero">
  <div class="wrap">
    <h2 class="reveal">WELCOME TO <span>GULEY THREADS</span></h2>
    <p class="reveal">CREATE YOUR ACCOUNT</p>
  </div>
</section>

<!-- ✅ GLOBAL SUCCESS MESSAGE -->
<div class="container" style="max-width:960px;margin:20px auto;">
  @if (session('success'))
    <div class="alert alert-success">
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg>
      {{ session('success') }}
      <span class="alert-close" onclick="this.parentElement.remove()">&times;</span>
    </div>
  @endif
</div>

<!-- Register Form (centered) -->
<section class="auth-section">
  <div class="container auth-forms">
    <div class="auth-box">
      <h3>REGISTER</h3>
      <div class="sub">Join us for exclusive updates, drops & perks</div>

      {{-- Register Errors --}}
      @if ($errors->register->any())
        <div class="alert alert-error">
          <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M11 15h2v2h-2zm0-8h2v6h-2zm1-5C6.48 2 2 6.48 2 12s4.48 10 10 10
                     10-4.48 10-10S17.52 2 12 2z"/>
          </svg>
          <div>
            <strong>Oops!</strong> Please fix the following:
            <ul>
              @foreach ($errors->register->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          <span class="alert-close" onclick="this.parentElement.remove()">&times;</span>
        </div>
      @endif

      <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Your Name (optional)..">
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Your Email.." required>
        <input type="password" name="password" placeholder="Your password.." required>
        <input type="password" name="password_confirmation" placeholder="Confirm password.." required>

        <label class="checkbox">
          <input type="checkbox" name="marketing_opt_in" {{ old('marketing_opt_in') ? 'checked' : '' }}>
          Sign up for exclusive updates, discounts, new arrivals, contests, and more!
        </label>

        <button class="btn" type="submit">CREATE ACCOUNT</button>
      </form>

      <p class="switch-auth">
        Already have an account?
        <a href="{{ route('login') }}">Sign in</a>
      </p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="site-footer">
  <div class="wrap">
    <div class="foot-grid">
      <div class="f-brand reveal">
        <div><div class="logo"></div></div>
        <div>
          <h3>Guley<br><small>Threads</small></h3>
          <p>We’d love to hear from you! Whether you have questions about our collections, need assistance with an order, or simply want to share your thoughts, feel free to reach out.</p>
        </div>
      </div>
      <div class="f-col reveal">
        <h4>INFORMATION</h4>
        <a href="#">The Brand</a>
        <a href="#">Privacy Policy</a>
        <a href="#">Payments</a>
      </div>
      <div class="f-col reveal">
        <h4>CUSTOMER CARE</h4>
        <a href="#">Exchange &amp; return policy</a>
        <a href="#">FAQs</a>
        <a href="#">Contact us</a>
      </div>
      <div class="f-col reveal">
        <h4>YOUR ACCOUNT</h4>
        <a href="{{ route('login') }}">Sign in</a>
        <a href="#">View cart</a>
        <a href="#">Track an order</a>
        <a href="#">Update information</a>
      </div>
      <div class="f-col contact reveal">
        <h4>CONTACT DETAILS</h4>
        <p>Telephone: +92 333 1234567</p>
        <p>Whatsapp: +92 300 7654321</p>
        <p>Email: gullmaryam1@gmail.com</p>
        <div class="email-band">
          <span class="email-text">gullmaryam1@gmail.com</span>
          <span class="social-pill">
            <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M13.5 22v-8h2.4l.6-3h-3V9.6c0-.9.3-1.6 1.7-1.6H17V5.2c-.3 0-1.2-.2-2.3-.2-2.7 0-4.2 1.6-4.2 4.2V11H8v3h2.5v8h3z"/></svg></a>
            <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5m5 5.5A5.5 5.5 0 1 1 6.5 13 5.5 5.5 0 0 1 12 7.5"/></svg></a>
            <a href="#" aria-label="Google Plus"><svg viewBox="0 0 24 24"><path d="M10.5 10.2v2.4h3.9c-.2 1-.4 1.6-1.1 2.3-.7.7-1.9 1.5-3.8 1.5A5.5 5.5 0 1 1 10 4.5c1.6 0 2.7.6 3.6 1.4l1.6-1.6C14 2.8 12.4 2 10 2a8 8 0 1 0 0 16c2.4 0 4.2-.8 5.6-2.3 1.4-1.4 1.8-3.4 1.8-4.9 0-.5 0-.9-.1-1.2h-6.8Z"/><path d="M22 11h-2v-2h-2v2h-2v2h2v2h2v-2h2v-2z"/></svg></a>
          </span>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="{{ asset('assets/js/auth.js') }}"></script>
<script>
  document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
      alert.style.animation = "fadeOut 0.5s forwards";
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });
</script>
</body>
</html>
