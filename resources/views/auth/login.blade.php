{{-- Halaman masuk inChurch, tampilan baru (4 Des 2026). Form & alamat kirim sama dengan versi lama (route login.admin). --}}
@php
  $d = (isset($devotional) && is_array($devotional) && isset($devotional[0]) && !isset($devotional[0]->message)) ? $devotional[0] : null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#001f3d">
<title>Masuk — inChurch</title>
<link rel="icon" href="{{ asset('assets/v2/favicon-64.png') }}" type="image/png">
<link rel="apple-touch-icon" href="{{ asset('assets/img/logo_inch.png') }}">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/v2/app.css') }}?v=9">
<style>
  body { background: var(--bg, #f5f7fa); }
  .lg { min-height: 100vh; display: grid; grid-template-columns: 1fr; }
  .lg-main { display: grid; place-items: center; padding: 32px 18px; }
  .lg-box { width: 100%; max-width: 420px; display: flex; flex-direction: column; gap: 20px; }
  .lg-logo { display: flex; align-items: center; gap: 10px; font-family: Manrope, Inter, sans-serif; font-weight: 800; font-size: 21px; color: var(--navy-900); text-decoration: none; }
  .lg-box h1 { font-family: Manrope, Inter, sans-serif; font-size: 28px; font-weight: 800; color: var(--navy-900); line-height: 1.2; }
  .lg-form { display: flex; flex-direction: column; gap: 14px; }
  .lg-err { background: #fdecec; color: #b42318; border-radius: 12px; padding: 12px 14px; font-size: 14px; font-weight: 600; }
  .lg-row { display: flex; justify-content: flex-end; margin-top: -4px; }
  .lg-row a, .lg-foot a { color: var(--navy-700, #1e4f86); font-weight: 600; text-decoration: none; font-size: 14px; }
  .lg-or { display: flex; align-items: center; gap: 12px; color: var(--ink-soft); font-size: 13px; }
  .lg-or::before, .lg-or::after { content: ""; flex: 1; height: 1px; background: var(--line); }
  .lg-foot { text-align: center; font-size: 14px; color: var(--ink-soft); }
  .lg-g { width: 18px; height: 18px; }
  .lg-side { display: none; }
  .lg-dev { margin-top: 4px; background: var(--navy-900); color: #fff; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 10px; text-decoration: none; }
  .lg-dev .tag { align-self: flex-start; font-size: 12px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; background: rgba(255,255,255,.14); padding: 5px 10px; border-radius: 999px; }
  .lg-dev h2 { font-family: Manrope, Inter, sans-serif; font-size: 19px; font-weight: 800; color: #fff; }
  .lg-dev p { color: rgba(255,255,255,.86); line-height: 1.55; font-size: 14.5px; }
  .lg-dev .src { font-weight: 700; color: #fff; }
  .lg-dev .more { font-size: 13.5px; font-weight: 600; color: #9cc7f2; }
  @media (min-width: 960px) {
    .lg { grid-template-columns: 1.05fr 1fr; }
    .lg-side { display: flex; align-items: center; justify-content: center; padding: 48px; background: linear-gradient(160deg, #001f3d 0%, #0b3a66 100%); }
    .lg-side .lg-dev { max-width: 460px; background: transparent; padding: 0; gap: 16px; }
    .lg-side .lg-dev h2 { font-size: 30px; line-height: 1.2; }
    .lg-side .lg-dev p { font-size: 17px; }
    .lg-main .lg-dev { display: none; }
  }
  @media (max-width: 760px) { .control input { font-size: 16px; } }
</style>
</head>
<body>
<div class="lg">
  <main class="lg-main">
    <div class="lg-box">
      <a class="lg-logo" href="{{ url('webinchurch/') }}"><img src="{{ asset('assets/v2/logo-inch.png') }}" alt="" width="28" height="30">@include('v2._brand')</a>
      <div>
        <h1>Selamat datang kembali</h1>
        <p class="muted" style="margin-top:6px">Masuk untuk melihat renungan, acara, dan data jemaat gereja Anda.</p>
      </div>

      @if ($message = Session::get('error'))
        @php
          if (stripos($message, 'Data tidak ditemukan') === 0) { $message = 'Email/username atau kata sandi salah. Coba lagi, atau hubungi admin gereja Anda.'; }
          // Akun nonaktif: sp_login set_login mengembalikan "Your account has been cancelled."
          elseif (preg_match('/account.*(cancel|terminat|inactive|disabled)/i', $message)) { $message = 'Akun Anda sudah dinonaktifkan. Hubungi admin gereja untuk informasi lebih lanjut.'; }
        @endphp
        <div class="lg-err" role="alert">{{ $message }}</div>
      @endif

      <form class="lg-form" method="POST" action="{{ route('login.admin') }}" novalidate>
        @csrf
        <div class="field @error('username') invalid @enderror">
          <label for="username">Email atau username</label>
          <div class="control">@include('v2._ic', ['icn' => 'user', 'isz' => 18])
            <input id="username" name="username" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus placeholder="Email atau username">
          </div>
        </div>
        <div class="field @error('password') invalid @enderror">
          <label for="password">Kata sandi</label>
          <div class="control">@include('v2._ic', ['icn' => 'lock', 'isz' => 18])
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button class="icon-btn" type="button" id="lihat-sandi" aria-label="Tampilkan kata sandi">@include('v2._ic', ['icn' => 'eye', 'isz' => 18])</button>
          </div>
        </div>
        <div class="lg-row"><a href="{{ url('passwordforgot') }}">Lupa kata sandi?</a></div>
        <button class="btn btn-primary btn-lg btn-block" type="submit" id="sign-in">Masuk</button>
      </form>

      <div class="lg-or">atau</div>
      <a class="btn btn-secondary btn-lg btn-block" href="{{ url('login/google') }}">
        <svg class="lg-g" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>
        Masuk dengan Google
      </a>

      <p class="lg-foot">Gereja Anda belum memakai inChurch? <a href="{{ url('webinchurch/daftar.html') }}">Bebas pakai 60 hari</a></p>

      @if ($d)
        <a class="lg-dev" href="{{ url('/guestdevotional/' . $d->id_devotional) }}">
          <span class="tag">Renungan hari ini</span>
          <h2>{{ $d->namedevotional }}</h2>
          <p>{{ $d->versecontent }} <span class="src">— {{ $d->verse }}</span></p>
          <span class="more">Baca renungan →</span>
        </a>
      @endif
    </div>
  </main>

  <aside class="lg-side" aria-label="Renungan hari ini">
    @if ($d)
      <a class="lg-dev" href="{{ url('/guestdevotional/' . $d->id_devotional) }}">
        <span class="tag">Renungan hari ini</span>
        <h2>{{ $d->namedevotional }}</h2>
        <p>{{ $d->versecontent }} <span class="src">— {{ $d->verse }}</span></p>
        <span class="more">Baca renungan →</span>
      </a>
    @else
      <div class="lg-dev"><span class="tag">inChurch</span><h2>Satu aplikasi untuk seluruh pelayanan gereja.</h2></div>
    @endif
  </aside>
</div>
<script>
  (function () {
    var b = document.getElementById('lihat-sandi'), p = document.getElementById('password');
    if (b && p) b.addEventListener('click', function () {
      var show = p.type === 'password'; p.type = show ? 'text' : 'password';
      b.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
    var f = document.querySelector('.lg-form'), s = document.getElementById('sign-in');
    if (f && s) f.addEventListener('submit', function () { s.classList.add('is-loading'); s.textContent = 'Memeriksa…'; });
  })();
</script>
</body>
</html>
