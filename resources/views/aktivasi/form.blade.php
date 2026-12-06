{{-- Halaman aktivasi akun inChurch (3 Des 2026). Berdiri sendiri, tanpa login. --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="referrer" content="no-referrer">
<title>Aktivasi akun — inChurch</title>
@if (($state ?? '') === 'done')<meta http-equiv="refresh" content="4;url={{ config('registration.login_url', url('login')) }}">@endif
<link rel="icon" href="{{ asset('assets/v2/favicon-64.png') }}" type="image/png">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/v2/app.css') }}?v=1">
<style>
  body { background: var(--bg, #f5f7fa); }
  .akt-wrap { min-height: 100vh; display: grid; place-items: center; padding: 32px 16px; }
  .akt { width: 100%; max-width: 440px; display: flex; flex-direction: column; gap: 18px; }
  .akt .logo { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 20px; color: var(--navy-900); }
  .akt h1 { font-size: 26px; font-weight: 800; }
  .akt .card { gap: 14px; }
  .akt .field input { width: 100%; }
  .akt .err-box { background: #fdecec; color: #b42318; border-radius: 12px; padding: 12px 14px; font-size: 14px; }
  .akt .ok-ic { width: 56px; height: 56px; border-radius: 50%; display: grid; place-items: center; background: #e7f6ee; color: #15803d; }
  .akt .rules { font-size: 13px; color: var(--ink-soft); }
  .akt .rules li { margin-left: 18px; }
</style>
</head>
<body>
<div class="akt-wrap"><div class="akt">
  <div class="logo"><img src="{{ asset('assets/v2/logo-inch.png') }}" alt="" width="28" height="30">inChurch</div>

  @if ($state === 'form')
    <div>
      <h1>Buat kata sandi</h1>
      <p class="muted">Satu langkah lagi untuk mengaktifkan akun <b>{{ $r->namechurch }}</b>.</p>
    </div>
    <form class="card" method="POST" action="{{ url('aktivasi/' . $token) }}" novalidate>
      @csrf
      @if ($errors->any())
        <div class="err-box">{{ $errors->first() }}</div>
      @endif
      <div class="field"><label>Email untuk masuk</label><div class="control"><input type="email" value="{{ $r->email }}" readonly autocomplete="username"></div></div>
      <div class="field"><label for="password">Kata sandi baru</label><div class="control"><input id="password" name="password" type="password" autocomplete="new-password" required minlength="6" autofocus></div></div>
      <div class="field"><label for="password_confirmation">Ulangi kata sandi</label><div class="control"><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="6"></div></div>
      <ul class="rules"><li>Minimal 6 karakter</li><li>Berisi huruf dan angka</li><li>Tidak sama dengan email</li></ul>
      <button class="btn btn-primary btn-lg btn-block" type="submit">Aktifkan akun</button>
    </form>
    <p class="small muted">Link ini berlaku sampai {{ \Illuminate\Support\Carbon::parse($r->activation_expires_at)->format('d-m-Y H:i') }} dan hanya bisa dipakai sekali.</p>

  @elseif ($state === 'done' || $state === 'done_pending')
    <div class="card" style="align-items:flex-start">
      <span class="ok-ic">@include('v2._ic', ['icn' => 'check', 'isz' => 28])</span>
      <h1>Berhasil, silakan masuk</h1>
      @if ($state === 'done')
        <p class="muted">Kata sandi untuk <b>{{ $r->email }}</b> sudah dibuat. Masuk memakai email ini dan kata sandi baru Anda. Halaman masuk akan terbuka otomatis.</p>
        <a class="btn btn-primary btn-lg btn-block" href="{{ config('registration.login_url', url('login')) }}">Silakan masuk</a>
      @else
        <p class="muted">Kata sandi untuk <b>{{ $r->email }}</b> sudah tersimpan. Tim kami sedang menyiapkan ruang {{ $r->namechurch }}; Anda akan menerima email begitu bisa masuk.</p>
      @endif
    </div>

  @elseif ($state === 'expired' || $state === 'invalid' || $state === 'resent')
    <div class="card">
      @if ($state === 'resent')
        <h1>Cek email Anda</h1>
        <p class="muted">Bila <b>{{ $email }}</b> terdaftar dan belum aktif, link aktivasi baru sudah kami kirim. Link lama tidak berlaku lagi.</p>
        <p class="small muted">Belum masuk? Periksa folder Spam/Promosi, atau coba lagi 2 menit lagi.</p>
      @else
        <h1>{{ $state === 'expired' ? 'Link sudah kedaluwarsa' : 'Link tidak berlaku' }}</h1>
        <p class="muted">{{ $state === 'expired' ? 'Link aktivasi hanya berlaku ' . config('registration.activation_hours', 24) . ' jam.' : 'Link ini sudah dipakai, sudah diganti dengan link baru, atau tidak lengkap.' }} Masukkan email pendaftaran untuk menerima link baru.</p>
        <form method="POST" action="{{ url('aktivasi-ulang') }}" style="display:flex;flex-direction:column;gap:12px" novalidate>
          @csrf
          <div class="field"><label for="email">Email pendaftaran</label><div class="control"><input id="email" name="email" type="email" autocomplete="email" value="{{ $r->email ?? '' }}" required></div></div>
          <button class="btn btn-primary btn-lg btn-block" type="submit">Kirim link baru</button>
        </form>
        <p class="small muted">Sudah pernah membuat kata sandi? <a class="link" href="{{ url('login') }}">Masuk di sini</a>.</p>
      @endif
    </div>
  @endif

  <p class="small muted" style="text-align:center">Butuh bantuan? <a class="link" href="mailto:cc@integrated.church">cc@integrated.church</a></p>
</div></div>
</body>
</html>
