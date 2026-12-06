@extends('layouts.v2')
@section('title', 'Pengaturan')

@php
  $baris = [
    ['configisnotifdevotional', 'Renungan harian', 'Kirim pemberitahuan renungan setiap hari.', $set['notif'], false],
    ['configisprofilepublic', 'Tampilkan profil ke jemaat lain', 'Muncul di halaman Jemaat. Data lain tetap rahasia.', $set['publik'], false],
    ['configisusherenabled', 'Saya petugas penyambut tamu', 'Membuka menu Tamu dan Scan QR untuk mencatat tamu.', $set['usher'], false],
    ['configisdarkmode', 'Mode gelap', 'Tampilan gelap yang nyaman di mata, terutama malam hari.', $set['gelap'], false],
  ];
@endphp

@section('content')
  <div class="page-head"><div><h1>Pengaturan</h1></div></div>
  @if (session('ok'))<div class="card tone-soft" role="status" style="padding:14px 18px">{{ session('ok') }}</div>@endif
  <div class="narrow">
    <section class="card">
      <h2 class="card-title">Profil</h2>
      <div class="person">
        @include('v2._foto', ['src' => $fotoSaya ?? '', 'nama' => trim(Auth::guard('admin')->user()->namemember ?? ''), 'ukuran' => 'lg'])
        <div class="grow"><b style="font-size:17px">{{ trim(Auth::guard('admin')->user()->namemember ?? '') }}</b><span>{{ Auth::guard('admin')->user()->email ?? '' }}</span></div>
        <a class="btn btn-secondary btn-sm" href="{{ url('profil/ubah') }}">Ubah</a>
      </div>
    </section>
    <form class="card" method="POST" action="{{ url('mysetting') }}">
      @csrf
      <h2 class="card-title">Setelan</h2>
      @foreach ($baris as [$nm, $judul, $desk, $on, $mati])
        <label class="set-row"><span class="grow"><b>{{ $judul }}</b><span>{{ $desk }}</span></span><input type="checkbox" class="switch" name="{{ $nm }}" value="on" @if ($on) checked @endif></label>
      @endforeach
      <button class="btn btn-primary btn-lg btn-block" type="submit">Simpan perubahan</button>
    </form>
    <script>
      (function () {
        var t = document.querySelector('input[name="configisdarkmode"]'), h = document.documentElement;
        if (!t) return;
        t.addEventListener('change', function () {
          h.classList.add('ganti-tema');
          h.setAttribute('data-theme', t.checked ? 'dark' : 'light');
          setTimeout(function () { h.classList.remove('ganti-tema'); }, 300);
        });
      })();
    </script>
  </div>
@endsection
