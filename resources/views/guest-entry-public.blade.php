{{-- Formulir tamu publik lewat QR (/guest-form), tampilan baru 4 Des 2026. Variabel dari GuestController@publicentry: $organizations, $formAction, $ts --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#001f3d">
<title>Selamat datang — inChurch</title>
<link rel="icon" href="{{ asset('assets/v2/favicon-64.png') }}" type="image/png">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/v2/app.css') }}?v=9">
<style>
  body { background: var(--bg, #f5f7fa); }
  .gp { min-height: 100vh; display: flex; justify-content: center; padding: 28px 18px 40px; }
  .gp-box { width: 100%; max-width: 460px; display: flex; flex-direction: column; gap: 18px; }
  .gp-logo { display: flex; align-items: center; gap: 10px; font-family: Manrope, Inter, sans-serif; font-weight: 800; font-size: 20px; color: var(--navy-900); }
  .gp-box h1 { font-family: Manrope, Inter, sans-serif; font-size: 26px; font-weight: 800; color: var(--navy-900); line-height: 1.25; }
  .gp-card { background: var(--surface, #fff); border-radius: 18px; padding: 20px; box-shadow: 0 1px 2px rgba(0,0,0,.04); }
  .gp-foot { text-align: center; font-size: 12.5px; color: var(--ink-muted, #8a93a3); }
</style>
</head>
<body>
<main class="gp"><div class="gp-box">
  <div class="gp-logo"><img src="{{ asset('assets/v2/logo-inch.png') }}" alt="" width="28" height="30">@include('v2._brand')</div>
  <div>
    <h1>Selamat datang!</h1>
    <p class="muted" style="margin-top:6px">Terima kasih sudah beribadah bersama kami. Isi data singkat ini supaya kami bisa mengenal dan menyapa Anda.</p>
  </div>
  <div class="gp-card">
    @include('v2._form_tamu', ['aksiForm' => $formAction ?? url('guest-form')])
  </div>
  <p class="gp-foot">Data Anda hanya dipakai oleh gereja untuk keperluan pelayanan.</p>
</div></main>
</body>
</html>
