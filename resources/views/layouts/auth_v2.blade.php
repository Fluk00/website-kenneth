{{-- Kerangka halaman akun tanpa login (lupa / atur ulang kata sandi), tampilan baru 4 Des 2026 --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#001f3d">
<meta name="robots" content="noindex, nofollow">
<meta name="referrer" content="no-referrer">
<title>@yield('title') — inChurch</title>
<link rel="icon" href="{{ asset('assets/v2/favicon-64.png') }}" type="image/png">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/v2/app.css') }}?v=9">
<style>
  body { background: var(--bg, #f5f7fa); }
  .au { min-height: 100vh; display: grid; place-items: center; padding: 32px 18px; }
  .au-box { width: 100%; max-width: 420px; display: flex; flex-direction: column; gap: 20px; }
  .au-logo { display: flex; align-items: center; gap: 10px; font-family: Manrope, Inter, sans-serif; font-weight: 800; font-size: 21px; color: var(--navy-900); text-decoration: none; }
  .au-box h1 { font-family: Manrope, Inter, sans-serif; font-size: 26px; font-weight: 800; color: var(--navy-900); line-height: 1.25; }
  .au-form { display: flex; flex-direction: column; gap: 14px; }
  .au-err { background: #fdecec; color: #b42318; border-radius: 12px; padding: 12px 14px; font-size: 14px; font-weight: 600; }
  .au-ic { width: 56px; height: 56px; border-radius: 50%; display: grid; place-items: center; }
  .au-ic.ok { background: #e7f6ee; color: #15803d; }
  .au-ic.info { background: var(--navy-50, #eaf1f8); color: var(--navy-900); }
  .au-ic.bad { background: #fdecec; color: #b42318; }
  .au-rules { font-size: 13px; color: var(--ink-soft); }
  .au-rules li { margin-left: 18px; }
  .au-back { text-align: center; font-size: 14px; }
  .au-back a { color: var(--navy-700, #1e4f86); font-weight: 600; text-decoration: none; }
  @media (max-width: 760px) { .control input { font-size: 16px; } }
</style>
</head>
<body>
<main class="au"><div class="au-box">
  <a class="au-logo" href="{{ url('login') }}"><img src="{{ asset('assets/v2/logo-inch.png') }}" alt="" width="28" height="30">@include('v2._brand')</a>
  @yield('content')
</div></main>
<script>
  document.querySelectorAll('[data-lihat]').forEach(function (b) {
    b.addEventListener('click', function () {
      var p = document.getElementById(b.getAttribute('data-lihat')); if (!p) return;
      var show = p.type === 'password'; p.type = show ? 'text' : 'password';
      b.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
  });
  document.querySelectorAll('form[data-sibuk]').forEach(function (f) {
    f.addEventListener('submit', function () { var s = f.querySelector('button[type=submit]'); if (s) { s.classList.add('is-loading'); s.textContent = f.getAttribute('data-sibuk'); } });
  });
</script>
</body>
</html>
