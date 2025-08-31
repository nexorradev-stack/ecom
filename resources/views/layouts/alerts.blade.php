@if(session('success') || session('error') || session('warning') || session('info') || $errors->any())
  <div class="alerts-wrap">
    @if(session('success'))
      <div class="alert alert-success">
        <div class="alert-icon">✅</div>
        <div class="alert-text">{{ session('success') }}</div>
        <button class="alert-close" type="button" aria-label="Close">&times;</button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-error">
        <div class="alert-icon">⛔</div>
        <div class="alert-text">{{ session('error') }}</div>
        <button class="alert-close" type="button" aria-label="Close">&times;</button>
      </div>
    @endif

    @if(session('warning'))
      <div class="alert alert-warning">
        <div class="alert-icon">⚠️</div>
        <div class="alert-text">{{ session('warning') }}</div>
        <button class="alert-close" type="button" aria-label="Close">&times;</button>
      </div>
    @endif

    @if(session('info'))
      <div class="alert alert-info">
        <div class="alert-icon">ℹ️</div>
        <div class="alert-text">{{ session('info') }}</div>
        <button class="alert-close" type="button" aria-label="Close">&times;</button>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-error">
        <div class="alert-icon">🔎</div>
        <div class="alert-text">
          <strong>Please fix the following:</strong>
          <ul>
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
        <button class="alert-close" type="button" aria-label="Close">&times;</button>
      </div>
    @endif
  </div>
@endif

<style>
  .alerts-wrap { display:grid; gap:10px; margin:12px 0 18px; }
  .alert {
    position: relative;
    display:flex; align-items:flex-start; gap:10px;
    padding:12px 14px; border-radius:12px;
    border:1px solid transparent;
    box-shadow: 0 10px 24px rgba(0,0,0,.06);
    animation: slideIn .25s ease;
  }
  .alert .alert-icon { font-size:18px; line-height:1; margin-top:2px; }
  .alert .alert-text { font-size:14px; color:#111; }
  .alert .alert-text ul { margin:6px 0 0 18px; }
  .alert-close {
    margin-left:auto; border:none; background:transparent; font-size:18px;
    line-height:1; cursor:pointer; color:inherit; opacity:.7;
  }
  .alert-close:hover { opacity:1; }

  .alert-success { background:#ecfdf5; border-color:#A7F3D0; color:#065F46; }
  .alert-error   { background:#FEF2F2; border-color:#FECACA; color:#7F1D1D; }
  .alert-warning { background:#FFFBEB; border-color:#FDE68A; color:#78350F; }
  .alert-info    { background:#EFF6FF; border-color:#BFDBFE; color:#1E3A8A; }

  @keyframes slideIn {
    from { transform:translateY(-4px); opacity:0; }
    to   { transform:translateY(0);     opacity:1; }
  }
</style>

<script>
  // close on click
  document.addEventListener('click', (e) => {
    if (e.target.classList.contains('alert-close')) {
      e.target.closest('.alert').remove();
    }
  });
  // auto-dismiss after 4s (success & info only)
  setTimeout(() => {
    document.querySelectorAll('.alert-success, .alert-info').forEach(el => el.remove());
  }, 4000);
</script>
