@extends('layouts.auth_v2')
@section('title', 'Lupa kata sandi')
@section('content')
  <div>
    <h1>Lupa kata sandi?</h1>
    <p class="muted" style="margin-top:6px">Masukkan email akun inChurch Anda. Kami kirim link untuk membuat kata sandi baru.</p>
  </div>
  <form class="au-form" method="POST" action="{{ url('/passwordforgot') }}" data-sibuk="Mengirim…" novalidate>
    @csrf
    @if ($errors->any())<div class="au-err" role="alert">{{ $errors->first() }}</div>@endif
    <div class="field">
      <label for="emails">Email</label>
      <div class="control">@include('v2._ic', ['icn' => 'mail', 'isz' => 18])
        <input id="emails" name="emails" type="email" autocomplete="email" autocapitalize="none" spellcheck="false" required autofocus placeholder="nama@gereja.org" value="{{ old('emails') }}">
      </div>
    </div>
    <button class="btn btn-primary btn-lg btn-block" type="submit">Kirim link atur ulang</button>
  </form>
  <p class="au-back"><a href="{{ url('login') }}">← Kembali ke halaman masuk</a></p>
@endsection
