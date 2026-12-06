@extends('layouts.auth_v2')
@section('title', 'Kata sandi')
@section('content')
  <div class="card" style="align-items:flex-start;gap:14px">
    @if (!empty($success))
      <span class="au-ic ok">@include('v2._ic', ['icn' => 'check', 'isz' => 28])</span>
      <h1>Kata sandi tersimpan</h1>
      <p class="muted">Silakan masuk memakai kata sandi baru Anda.</p>
      <a class="btn btn-primary btn-lg btn-block" href="{{ url('login') }}">Masuk</a>
    @elseif (!empty($failed))
      <span class="au-ic bad">@include('v2._ic', ['icn' => 'x', 'isz' => 28])</span>
      <h1>Kata sandi belum tersimpan</h1>
      <p class="muted">Terjadi kendala saat menyimpan. Coba lagi beberapa saat, atau hubungi <b>cc@integrated.church</b>.</p>
      <a class="btn btn-primary btn-lg btn-block" href="{{ url('passwordforgot') }}">Coba lagi</a>
    @else
      <span class="au-ic info">@include('v2._ic', ['icn' => 'mail', 'isz' => 28])</span>
      <h1>Cek email Anda</h1>
      <p class="muted">Bila <b>{{ $sent ?? 'email itu' }}</b> terdaftar di inChurch, link untuk membuat kata sandi baru sudah kami kirim. Link berlaku {{ \App\Http\Controllers\Auth\ForgotPasswordController::LINK_MINUTES }} menit. Tidak ada di kotak masuk? Periksa folder Spam atau Promosi.</p>
      <a class="btn btn-secondary btn-lg btn-block" href="{{ url('login') }}">Kembali ke halaman masuk</a>
    @endif
  </div>
@endsection
