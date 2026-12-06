@extends('layouts.v2')
@section('title', 'Kebijakan privasi')

@php
  $sec = [
    ['Data yang disimpan', ['Data jemaat yang diisi admin gereja: nama, kontak, keluarga, kehadiran', 'Akun masuk: email', 'Data teknis untuk keamanan: alamat IP dan jenis perangkat']],
    ['Untuk apa dipakai', ['Menjalankan fitur inChurch untuk gereja Anda', 'Mengirim pemberitahuan dan tagihan', 'Menjaga keamanan akun']],
    ['Siapa yang bisa melihat', ['Admin gereja Anda', 'Jemaat lain hanya melihat profil yang Anda izinkan di Pengaturan']],
  ];
@endphp

@section('content')
  <div class="page-head"><div><h1>Kebijakan privasi</h1><p>Ringkasan · berlaku untuk semua gereja</p></div></div>
  <div class="narrow">
    <section class="card tone-soft"><b style="font-size:16px">Data gereja dan jemaat adalah milik gereja. inChurch hanya memakainya untuk menjalankan layanan.</b></section>
    @foreach ($sec as [$judul, $isi])
      <section class="card"><h2 class="card-title">{{ $judul }}</h2><ul class="plain-list">@foreach ($isi as $x)<li>{{ $x }}</li>@endforeach</ul></section>
    @endforeach
    <section class="card"><h2 class="card-title">Hak Anda</h2><p class="muted">Minta salinan, perbaikan, atau penghapusan data lewat admin gereja atau <a class="link" href="mailto:cc@integrated.church">cc@integrated.church</a>. Atur siapa yang bisa melihat profil Anda di <a class="link" href="{{ url('mysetting') }}">Pengaturan</a>.</p></section>
    <a class="btn btn-secondary btn-lg btn-block" href="{{ url('webinchurch/privasi.html') }}" target="_blank" rel="noopener">Baca kebijakan lengkap</a>
  </div>
@endsection
