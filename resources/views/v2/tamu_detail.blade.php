@extends('layouts.v2')
@section('title', $n('nameguest') !== '' ? $n('nameguest') : 'Data tamu')

@php
  $nama = $n('nameguest');
  $hp = $n('phone');
  $wa = preg_replace('/\D+/', '', $hp); if (strpos($wa, '0') === 0) { $wa = '62' . substr($wa, 1); }
@endphp

@section('content')
  <div class="page-head">
    <div><a class="crumb" href="{{ url('guest') }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Tamu</a><h1>Data tamu</h1></div>
  </div>

  <div class="narrow">
    @if (session('success'))<div class="alert alert-ok" role="status">@include('v2._ic', ['icn' => 'check', 'isz' => 18])Data tamu disimpan.</div>@endif

    <section class="card">
      <div class="person" style="gap:16px">
        @include('v2._foto', ['src' => $n('photoguest'), 'nama' => $nama, 'ukuran' => 'lg'])
        <div class="grow">
          <b style="font-size:18px">{{ $nama !== '' ? $nama : 'Tamu' }}</b>
          @if ($n('numberguest') !== '')<span>No. tamu {{ $n('numberguest') }}</span>@endif
        </div>
      </div>
      <div class="jd-act">
        @if (strlen($wa) >= 9)<a class="btn btn-primary btn-sm" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a>@endif
        <a class="btn btn-secondary btn-sm" href="{{ url('edit-guest/' . $id) }}">Ubah data</a>
      </div>
    </section>

    <section class="card">
      <h2 class="card-title">Info</h2>
      <div class="jd-info">
        <div><span>Nama</span><b>{{ $nama !== '' ? $nama : '—' }}</b></div>
        <div><span>No. HP</span><b>{{ $hp !== '' ? $hp : '—' }}</b></div>
        <div><span>Alamat</span><b>{{ $n('address') !== '' ? $n('address') : '—' }}</b></div>
        <div><span>Asal gereja / organisasi</span><b>{{ $n('namechurch') !== '' ? $n('namechurch') : '—' }}</b></div>
        <div><span>Catatan</span><b>{{ $n('noteguest') !== '' ? $n('noteguest') : '—' }}</b></div>
      </div>
    </section>

    @if ($desc !== '')
      <section class="card"><h2 class="card-title">Keterangan</h2><p style="white-space:pre-line">{{ $desc }}</p></section>
    @endif
  </div>

  <style>
    .jd-act { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }
    .jd-info { display: flex; flex-direction: column; }
    .jd-info div { display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-top: 1px solid var(--line-soft, #eef0f4); font-size: 14px; }
    .jd-info div:first-child { border-top: 0; }
    .jd-info span { color: var(--ink-soft); flex-shrink: 0; }
    .jd-info b { text-align: right; word-break: break-word; font-weight: 600; }
    .narrow .card { display: flex; flex-direction: column; gap: 10px; }
  </style>
@endsection
