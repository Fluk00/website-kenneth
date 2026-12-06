{{-- Renungan untuk tamu / tautan yang dibagikan (tanpa login), tampilan baru 4 Des 2026 --}}
@php
  $adaIsi = $d && trim((string) ($d->namedevotional ?? '')) !== '';
  $judul = $adaIsi ? $d->namedevotional : 'Renungan';
  $ringkas = $adaIsi ? mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) ($d->versecontent ?? $d->description ?? ''))))), 0, 160) : '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#001f3d">
<title>{{ $judul }} — inChurch</title>
<meta property="og:title" content="{{ $judul }}">
@if ($ringkas !== '')<meta name="description" content="{{ $ringkas }}"><meta property="og:description" content="{{ $ringkas }}">@endif
@if ($adaIsi && !empty($d->picturelink))<meta property="og:image" content="{{ $d->picturelink }}">@endif
<link rel="icon" href="{{ asset('assets/v2/favicon-64.png') }}" type="image/png">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/v2/app.css') }}?v=9">
<style>
  body { background: var(--bg, #f5f7fa); }
  .rt-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 20px; background: var(--surface, #fff); border-bottom: 1px solid var(--line-soft, #eef0f4); }
  .rt-logo { display: flex; align-items: center; gap: 10px; font-family: Manrope, Inter, sans-serif; font-weight: 800; font-size: 19px; color: var(--navy-900); text-decoration: none; }
  .rt-main { max-width: 760px; margin: 0 auto; padding: 28px 18px 48px; display: flex; flex-direction: column; gap: 18px; }
  .rt-cta { background: var(--navy-900, #001f3d); color: #fff; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 10px; }
  .rt-cta p { opacity: .85; }
  .rt-cta .btn { align-self: flex-start; background: #fff; color: var(--navy-900); }
</style>
</head>
<body>
<header class="rt-top">
  <a class="rt-logo" href="{{ url('login') }}"><img src="{{ asset('assets/v2/logo-inch.png') }}" alt="" width="26" height="28">@include('v2._brand')</a>
  <a class="btn btn-secondary btn-sm" href="{{ url('login') }}">Masuk</a>
</header>
<main class="rt-main">
  <article class="article">
    <div class="row-between" style="flex-wrap:wrap;gap:10px">
      <span class="badge blue">Renungan</span>
      @if ($adaIsi && !empty($d->datedisplay))<span class="small muted">{{ $d->datedisplay }}</span>@endif
    </div>
    @include('v2._renungan_isi', ['d' => $d])
    @if ($adaIsi)
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a class="btn btn-secondary btn-sm" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode($judul . ' — ' . url()->current()) }}">Bagikan ke WhatsApp</a>
      </div>
    @endif
  </article>
  <section class="rt-cta">
    <b style="font-size:17px">Renungan harian dari gereja Anda</b>
    <p>Masuk ke inChurch untuk membaca renungan setiap hari, menyimpan renungan favorit, dan melihat acara gereja.</p>
    <a class="btn" href="{{ url('login') }}">Masuk ke inChurch</a>
  </section>
</main>
</body>
</html>
