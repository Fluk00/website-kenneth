@extends('layouts.v2')
@section('title', 'Jemaat')

@php
  $pick = function ($r, array $keys) { foreach ($keys as $k) { if (isset($r->$k) && trim((string) $r->$k) !== '') return trim((string) $r->$k); } return ''; };
@endphp

@section('content')
  <div class="page-head">
    <div><h1>Jemaat</h1><p>{{ count($data) }} jemaat yang bersedia profilnya ditampilkan.</p></div>
  </div>
  <div class="field" style="max-width:420px"><div class="control">@include('v2._ic', ['icn' => 'search', 'isz' => 18])<input id="cari-jemaat" type="search" placeholder="Cari nama, No. HP, atau email" autocomplete="off" aria-label="Cari jemaat"></div></div>

  @if (count($data))
    <div class="member-grid" id="daftar-jemaat">
      @foreach ($data as $m)
        @php
          $nm = $pick($m, ['namemember', 'name', 'nama']);
          $hp = $pick($m, ['phone1', 'phone', 'hp']);
          $em = $pick($m, ['email']);
          $id = $pick($m, ['id_member', 'id']);
          $wa = preg_replace('/\D+/', '', $hp); if (strpos($wa, '0') === 0) { $wa = '62' . substr($wa, 1); }
        @endphp
        <div class="card member" data-cari="{{ mb_strtolower($nm . ' ' . $hp . ' ' . $em) }}">
          <div class="person">
            @include('v2._foto', ['src' => $pick($m, ['photomember', 'photo']), 'nama' => $nm])
            <div class="grow">
              <b>{{ $nm }}</b>
              <span>{{ $hp !== '' ? $hp : $em }}</span>
            </div>
          </div>
          <div style="display:flex;gap:8px">
            @if ($id !== '')<a class="btn btn-secondary btn-sm" href="{{ url('mymemberprofile/' . $id) }}">Lihat profil</a>@endif
            @if (strlen($wa) >= 9)<a class="btn btn-secondary btn-sm" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a>@endif
          </div>
        </div>
      @endforeach
    </div>
    <p class="small muted" id="jemaat-kosong" hidden>Tidak ada jemaat yang cocok.</p>
  @else
    <div class="card"><div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'users'])</span><p>Belum ada jemaat yang bisa ditampilkan.</p></div></div>
  @endif

  <script>
    (function () {
      var q = document.getElementById('cari-jemaat'), items = document.querySelectorAll('#daftar-jemaat .member'), none = document.getElementById('jemaat-kosong');
      if (!q) return;
      q.addEventListener('input', function () {
        var t = q.value.trim().toLowerCase(), n = 0;
        items.forEach(function (el) { var ok = !t || el.getAttribute('data-cari').indexOf(t) >= 0; el.hidden = !ok; if (ok) n++; });
        if (none) none.hidden = n > 0;
      });
    })();
  </script>
@endsection
