{{-- Layout baru inChurch (redesign 2026). Dipakai oleh halaman di resources/views/v2/. --}}
@php
  $__u = Auth::guard('admin')->user();
  $__nama = trim($__u->namemember ?? $__u->username ?? '');
  // Nama gereja dari sp_login('sel_version') saat login (LoginController@adminLogin)
  $__gereja = trim((string) session('namechurch', ''));
  // Akun login hanya menyimpan nama file foto (mis. 65ab12.png) di public/img/profile/ (lihat MyProfileController@picturestore)
  // fotoSaya (dari sel_profile, lewat shareFoto) adalah sumber utama; foto di akun login hanya cadangan bila fotoSaya tidak dibagikan.
  // Dengan begitu akun tanpa foto selalu tampil inisial, tidak berganti-ganti dengan gambar bawaan.
  $__foto = trim((string) (isset($fotoSaya) ? $fotoSaya : ($__u->photomember ?? '')));
  if (preg_match('/^(UNDE?FINE?D+|null|-+)$/i', $__foto)) { $__foto = ''; }
  if ($__foto !== '' && strpos($__foto, '/') === false) { $__foto = 'public/img/profile/' . $__foto; }
  $__ini = collect(preg_split('/\s+/', $__nama))->filter()->take(2)->map(function ($w) { return mb_strtoupper(mb_substr($w, 0, 1)); })->implode('') ?: 'IC';
  $__nav = [
    ['beranda', 'Beranda', 'home'],
    ['renungan', 'Renungan', 'book'],
    ['acara', 'Acara', 'calendar'],
    ['video', 'Video', 'play'],
    ['jemaat', 'Jemaat', 'users'],
    ['guest', 'Tamu', 'users', '11202'],
    ['myqrscan', 'Scan QR', 'qr', null],
  ];
  // Hak akses menu dari middleware CekHakAkses ($menuSaya). Halaman tanpa middleware: menu berkode akses disembunyikan (4 Des 2026, dulu justru ditampilkan).
  $__boleh = function ($kode) use (&$menuSaya) { return $kode === null || (isset($menuSaya) && in_array((string) $kode, (array) $menuSaya, true)); };
  $__nav = array_values(array_filter($__nav, function ($n) use ($__boleh) { return $__boleh($n[3] ?? null); }));
  $__akun = [
    ['profil', 'Profil saya', 'user'],
    ['mysetting', 'Pengaturan', 'settings'],
    ['contact', 'Kontak & bantuan', 'mail'],
    ['privacy', 'Kebijakan privasi', 'shield'],
    ['myhelp', 'Bantuan', 'help'],
    ['index', 'Dashboard lama', 'refresh'],
  ];
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="{{ !empty($modeGelap) ? 'dark' : 'light' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Beranda') — inChurch</title>
<meta name="theme-color" content="{{ !empty($modeGelap) ? '#121d2b' : '#001f3d' }}">
<link rel="icon" href="{{ asset('assets/v2/favicon-64.png') }}" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/v2/app.css') }}?v=9">
</head>
<body data-page="app">
<div class="shell">
  <aside class="sidebar" aria-label="Menu utama">
    <div class="side-top">
      <a class="logo" href="{{ url('beranda') }}"><img src="{{ asset('assets/v2/logo-inch.png') }}" alt="" width="28" height="30">@include('v2._brand')</a>
      <nav class="nav">
        @foreach ($__nav as [$r, $l, $i])
          <a href="{{ url($r) }}" class="{{ request()->is($r) ? 'on' : '' }}" @if (request()->is($r)) aria-current="page" @endif>@include('v2._ic', ['icn' => $i, 'isz' => 19])<span>{{ $l }}</span></a>
        @endforeach
        <div class="nav-label">AKUN</div>
        @foreach ($__akun as [$r, $l, $i])
          <a href="{{ url($r) }}" class="{{ request()->is($r) ? 'on' : '' }}">@include('v2._ic', ['icn' => $i, 'isz' => 19])<span>{{ $l }}</span></a>
        @endforeach
      </nav>
    </div>
    <div class="me">
      @include('v2._foto', ['src' => $__foto, 'nama' => $__nama, 'ukuran' => 'sm'])
      <div class="grow"><b>{{ $__nama }}</b>@if ($__gereja !== '')<span style="display:block">{{ $__gereja }}</span>@endif<span>{{ $__u->username ?? '' }}</span></div>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="icon-btn" type="submit" aria-label="Keluar" title="Keluar">@include('v2._ic', ['icn' => 'logout', 'isz' => 18])</button></form>
    </div>
  </aside>
  <div class="main">
    <header class="topbar">
      <a class="logo" href="{{ url('beranda') }}"><img src="{{ asset('assets/v2/logo-inch.png') }}" alt="" width="26" height="28">@include('v2._brand')</a>
      <div class="grow"></div>
      <a href="{{ url('profil') }}" aria-label="Profil saya" style="display:inline-flex;border-radius:50%">@include('v2._foto', ['src' => $__foto, 'nama' => $__nama])</a>
    </header>
    <main class="content" id="view">
      @if (session('akses_ditolak'))<div class="alert alert-error" role="alert" style="margin-bottom:16px">{{ session('akses_ditolak') }}</div>@endif
      @yield('content')
    </main>
  </div>
</div>
<nav class="bottom-nav" aria-label="Navigasi bawah">
  <a href="{{ url('beranda') }}" class="{{ request()->is('beranda') ? 'on' : '' }}">@include('v2._ic', ['icn' => 'home', 'isz' => 22])Beranda</a>
  <a href="{{ url('renungan') }}" class="{{ request()->is('renungan') ? 'on' : '' }}">@include('v2._ic', ['icn' => 'book', 'isz' => 22])Renungan</a>
  @if ($__boleh(null))<a href="{{ url('myqrscan') }}" class="center"><span class="fab">@include('v2._ic', ['icn' => 'qr', 'isz' => 22])</span>Scan QR</a>@endif
  <a href="{{ url('acara') }}" class="{{ request()->is('acara') ? 'on' : '' }}">@include('v2._ic', ['icn' => 'calendar', 'isz' => 22])Acara</a>
  <a href="{{ url('profil') }}" class="{{ request()->is('profil') ? 'on' : '' }}">@include('v2._ic', ['icn' => 'user', 'isz' => 22])Akun</a>
</nav>
</body>
</html>
