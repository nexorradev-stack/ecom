<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Change Password — Guley Threads</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/Auth.css') }}">

  <style>
    .auth-section { background:#fff; }
    .auth-forms {
      display:flex; align-items:center; justify-content:center;
      min-height: 64vh; padding: 30px 12px;
    }
    .auth-box {
      width:100%; max-width: 420px;
      background:#ffffff; border-radius: 14px;
      box-shadow: 0 12px 30px rgba(0,0,0,.08);
      padding: 24px 20px;
      border: 1px solid #f0f0f0;
    }
    .auth-box h3 { text-align:center; margin-bottom:12px; font-weight:800; letter-spacing:.06em; }
    .auth-box .sub { text-align:center; color:#6b6b6b; margin-bottom:16px; font-size:13px; }
    .auth-box form { display:flex; flex-direction:column; gap:12px; }

    .auth-box input[type="password"]{
      height: 44px; border-radius: 10px; border:1px solid #e6e6e6; background:#fafafa;
      padding: 0 14px; font-size: 14px; outline: none; transition: box-shadow .18s, border-color .18s;
    }
    .auth-box input:focus{
      border-color:#d7a469;
      box-shadow: 0 0 0 3px rgba(215,164,105,.18);
      background:#fff;
    }

    .auth-box .btn{
      height:46px; border-radius:10px; border:none; cursor:pointer;
      background:#6f1d37; color:#fff; font-weight:700; letter-spacing:.08em;
      transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
    }
    .auth-box .btn:hover{
      transform: translateY(-1px);
      filter:brightness(1.06);
      box-shadow: 0 10px 22px rgba(111,29,55,.25);
    }

    /* Alerts same as forgot/reset */
    .alert{position:relative;padding:14px 18px;margin:15px 0;border-radius:8px;font-weight:500;display:flex;align-items:flex-start;gap:10px}
    .alert-success{background:#e8f5e9;color:#1b5e20;border:1px solid #c8e6c9}
    .alert-error{background:#ffebee;color:#b71c1c;border:1px solid #ffcdd2}
    .alert-close{position:absolute;top:8px;right:12px;font-size:18px;font-weight:bold;color:inherit;cursor:pointer;opacity:.7}
    .alert-close:hover{opacity:1}
  </style>
</head>
<body>

<section class="auth-section">
  <div class="container auth-forms">
    <div class="auth-box">
      <h3>Change Password</h3>
      <p class="sub">Enter your current and new password</p>

      @if(session('success'))
        <div class="alert alert-success">
          {{ session('success') }}
          <span class="alert-close" onclick="this.parentElement.remove()">&times;</span>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-error">
          <div>
            <strong>Oops!</strong>
            <ul style="margin:6px 0 0 18px;">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          <span class="alert-close" onclick="this.parentElement.remove()">&times;</span>
        </div>
      @endif

      <form method="POST" action="{{ route('password.update.user') }}">
        @csrf
        <input type="password" name="current_password" placeholder="Current Password" required>
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm New Password" required>
        <button class="btn" type="submit">Update Password</button>
      </form>
    </div>
  </div>
</section>

<script>
  // auto-hide alerts
  document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
      alert.style.animation = "fadeOut 0.5s forwards";
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });
</script>
</body>
</html>
