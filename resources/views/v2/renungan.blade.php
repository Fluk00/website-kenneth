@extends('layouts.v2')
@section('title', 'Renungan')

@php
  $tabs = ['' => 'Hari ini', 'terpopuler' => 'Terpopuler', 'dibagikan' => 'Paling dibagikan', 'tersimpan' => 'Tersimpan'];
  $adaIsi = $d && trim((string) ($d->namedevotional ?? '')) !== '' && trim((string) ($d->id_devotional ?? '')) !== '';
  $tautan = $adaIsi ? url('guestdevotional/' . $d->id_devotional) : '';
@endphp

@section('content')
  <div class="rn-tabs" role="tablist">
    @foreach ($tabs as $k => $l)
      <a href="{{ url('renungan') . ($k !== '' ? '?tampil=' . $k : '') }}" class="{{ $tampil === $k ? 'on' : '' }}" @if ($tampil === $k) aria-current="page" @endif>{{ $l }}</a>
    @endforeach
  </div>

  @if (session('ok'))<div class="alert alert-ok" role="status" style="margin-bottom:12px">{{ session('ok') }}</div>@endif

  @if ($tampil === 'tersimpan' && !$d)
    <section class="card">
      <h2 class="card-title">Renungan tersimpan</h2>
      @if (count($daftar))
        <ul class="rn-list">
          @foreach ($daftar as $b)
            @php
              $bid = trim((string) ($b->id_devotional ?? $b->id_devotion ?? $b->id ?? ''));
              $bjudul = trim((string) ($b->namedevotional ?? $b->title ?? 'Renungan'));
              $btgl = trim((string) ($b->datedisplay ?? $b->datedevotional ?? ''));
            @endphp
            @if ($bid !== '')
              <li><a href="{{ url('renungan') }}?tampil=tersimpan&id={{ urlencode($bid) }}"><b>{{ $bjudul }}</b>@if ($btgl !== '')<span>{{ $btgl }}</span>@endif</a></li>
            @endif
          @endforeach
        </ul>
      @else
        <div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'book'])</span><p>Belum ada renungan yang disimpan. Tekan "Simpan" pada renungan untuk menyimpannya di sini.</p></div>
      @endif
    </section>
  @else
    <article class="article">
      <div class="row-between" style="flex-wrap:wrap;gap:10px">
        <span class="badge blue">{{ $label }}</span>
        @if ($tanggalTeks !== '')<span class="small muted">{{ $tanggalTeks }}</span>@endif
      </div>

      @include('v2._renungan_isi', ['d' => $d])

      @if ($adaIsi)
        <div class="rn-act">
          <form method="POST" action="{{ url('renungan/simpan') }}">@csrf<input type="hidden" name="id" value="{{ $d->id_devotional }}"><input type="hidden" name="kembali" value="{{ url()->full() }}"><button class="btn btn-secondary btn-sm" type="submit">@include('v2._ic', ['icn' => 'book', 'isz' => 16])Simpan</button></form>
          <a class="btn btn-secondary btn-sm" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode(($d->namedevotional ?? 'Renungan') . ' — ' . $tautan) }}">Bagikan ke WhatsApp</a>
          <button class="btn btn-ghost btn-sm" type="button" id="rn-salin" data-url="{{ $tautan }}">Salin tautan</button>
          @if (isset($d->ctrread) || isset($d->ctrshare))<span class="small muted" style="margin-left:auto">{{ (int) ($d->ctrread ?? 0) }} kali dibaca · {{ (int) ($d->ctrshare ?? 0) }} kali dibagikan</span>@endif
        </div>
      @endif

      @if ($tampil === '')
        <div class="row-between" style="margin-top:8px">
          <a class="btn btn-secondary" href="{{ url('renungan') }}?tanggal={{ $sebelum }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Sebelumnya</a>
          @if ($sesudah)
            <a class="btn btn-secondary" href="{{ url('renungan') }}{{ $sesudah === now('Asia/Jakarta')->format('Y-m-d') ? '' : '?tanggal=' . $sesudah }}">Berikutnya @include('v2._ic', ['icn' => 'chev', 'isz' => 16])</a>
          @endif
        </div>
      @elseif ($tampil === 'tersimpan')
        <a class="btn btn-secondary" style="align-self:flex-start" href="{{ url('renungan') }}?tampil=tersimpan">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Semua yang tersimpan</a>
      @endif
    </article>
  @endif

  <style>
    .rn-tabs { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 16px; }
    .rn-tabs a { padding: 8px 14px; border-radius: 999px; background: var(--subtle, #eef2f7); color: var(--ink-soft); font-weight: 600; font-size: 14px; text-decoration: none; }
    .rn-tabs a.on { background: var(--navy-900, #001f3d); color: #fff; }
    .rn-act { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-top: 4px; }
    .rn-act form { margin: 0; }
    .rn-list { list-style: none; margin: 0; padding: 0; }
    .rn-list li a { display: flex; flex-direction: column; gap: 2px; padding: 12px 0; border-top: 1px solid var(--line-soft, #eef0f4); color: inherit; text-decoration: none; }
    .rn-list li:first-child a { border-top: 0; }
    .rn-list span { font-size: 13px; color: var(--ink-soft); }
  </style>
  <script>
    (function () {
      var b = document.getElementById('rn-salin'); if (!b) return;
      b.addEventListener('click', function () {
        var u = b.getAttribute('data-url');
        (navigator.clipboard ? navigator.clipboard.writeText(u) : Promise.reject()).then(function () { b.textContent = 'Tautan disalin'; }, function () { prompt('Salin tautan ini:', u); });
      });
    })();
  </script>
@endsection
