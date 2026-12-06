@extends('layouts.auth_v2')
@section('title', 'Atur ulang kata sandi')
@section('content')
  @if (!empty($invalid))
    <div class="card" style="align-items:flex-start;gap:14px">
      <span class="au-ic bad">@include('v2._ic', ['icn' => 'x', 'isz' => 28])</span>
      <h1>Link tidak berlaku</h1>
      <p class="muted">Link atur ulang hanya berlaku {{ \App\Http\Controllers\Auth\ForgotPasswordController::LINK_MINUTES }} menit dan sekali pakai. Minta link baru lewat halaman lupa kata sandi.</p>
      <a class="btn btn-primary btn-lg btn-block" href="{{ url('passwordforgot') }}">Minta link baru</a>
    </div>
  @else
    <div>
      <h1>Buat kata sandi baru</h1>
      <p class="muted" style="margin-top:6px">@if (!empty($nama))Untuk akun <b>{{ $nama }}</b>. @endif Setelah disimpan, masuk memakai kata sandi baru ini.</p>
    </div>
    <form class="au-form" method="POST" action="{{ request()->fullUrl() }}" data-sibuk="Menyimpan…" novalidate>
      @csrf
      @if ($errors->any())<div class="au-err" role="alert">{{ $errors->first() }}</div>@endif
      <div class="field">
        <label for="newpass">Kata sandi baru</label>
        <div class="control">@include('v2._ic', ['icn' => 'lock', 'isz' => 18])
          <input id="newpass" name="newpass" type="password" autocomplete="new-password" required minlength="6" autofocus>
          <button class="icon-btn" type="button" data-lihat="newpass" aria-label="Tampilkan kata sandi">@include('v2._ic', ['icn' => 'eye', 'isz' => 18])</button>
        </div>
      </div>
      <div class="field">
        <label for="newpass_confirmation">Ulangi kata sandi</label>
        <div class="control">@include('v2._ic', ['icn' => 'lock', 'isz' => 18])
          <input id="newpass_confirmation" name="newpass_confirmation" type="password" autocomplete="new-password" required minlength="6">
        </div>
      </div>
      <ul class="au-rules"><li>Minimal 6 karakter</li><li>Berisi huruf dan angka</li></ul>
      <button class="btn btn-primary btn-lg btn-block" type="submit">Simpan kata sandi</button>
    </form>
  @endif
@endsection
