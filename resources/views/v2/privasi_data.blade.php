@extends('layouts.v2')
@section('title', 'Privasi data')

@php
  $kelompok = [
    ['Data diri', ['phone', 'email', 'alamat', 'darah', 'tentang', 'riwayat']],
    ['Media sosial', ['instagram', 'facebook', 'tiktok', 'twitter', 'linkedin']],
  ];
@endphp

@section('content')
  <div class="page-head">
    <div><a class="crumb" href="{{ url('profil/ubah') }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Ubah profil</a><h1>Privasi data</h1><p class="muted">Pilih data yang boleh dilihat jemaat lain saat membuka profil Anda. Nama, foto, nomor anggota, dan jenis kelamin selalu terlihat. Admin gereja tetap bisa melihat semua data.</p></div>
  </div>

  <div class="narrow">
    @if (session('ok'))<div class="alert alert-ok" role="status">@include('v2._ic', ['icn' => 'check', 'isz' => 18]){{ session('ok') }}</div>@endif
    @if (session('gagal'))<div class="alert alert-error" role="alert">{{ session('gagal') }}</div>@endif

    <form method="POST" action="{{ url('myprofile/privasi') }}" class="pv-form">
      @csrf
      @foreach ($kelompok as [$judul, $kunci])
        <section class="card">
          <h2 class="card-title">{{ $judul }}</h2>
          @foreach ($kunci as $k)
            <label class="set-row">
              <span class="grow"><b>{{ $daftar[$k][0] }}</b><span>{{ $tampil[$k] ? 'Terlihat oleh jemaat lain' : 'Hanya Anda dan admin' }}</span></span>
              <input type="hidden" name="t_{{ $k }}" value="0">
              <input type="checkbox" class="switch" name="t_{{ $k }}" value="1" @if ($tampil[$k]) checked @endif>
            </label>
          @endforeach
        </section>
      @endforeach
      <button class="btn btn-primary btn-lg btn-block" type="submit">Simpan</button>
      <a class="btn btn-ghost btn-block" href="{{ url('myprofile/socialmedia') }}">Isi atau ubah akun media sosial</a>
    </form>
  </div>

  <style>
    .pv-form { display: flex; flex-direction: column; gap: 14px; }
    .pv-form .card { display: flex; flex-direction: column; }
  </style>
  <script>
    document.querySelectorAll('.pv-form .switch').forEach(function (c) {
      c.addEventListener('change', function () {
        var s = c.closest('.set-row').querySelector('.grow > span');
        if (s) s.textContent = c.checked ? 'Terlihat oleh jemaat lain' : 'Hanya Anda dan admin';
      });
    });
  </script>
@endsection
