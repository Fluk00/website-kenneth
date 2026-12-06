@extends('layouts.v2')
@section('title', 'Tamu')

@php
  $pick = function ($r, array $keys) { foreach ($keys as $k) { if (isset($r->$k) && trim((string) $r->$k) !== '') return trim((string) $r->$k); } return ''; };
  $bukaForm = $errors->any() || request()->query('catat') === '1';
@endphp

@section('content')
  <div class="page-head">
    <div><h1>Tamu</h1><p>Catat tamu yang datang dan cari data tamu.</p></div>
    <button class="btn btn-primary" type="button" id="btn-catat" aria-expanded="{{ $bukaForm ? 'true' : 'false' }}" aria-controls="form-tamu">@include('v2._ic', ['icn' => 'plus', 'isz' => 18])Catat tamu</button>
  </div>

  @if (session('success'))<div class="card tone-soft" role="status" style="padding:14px 18px">{{ session('success') === 'Data tamu dihapus.' ? 'Data tamu dihapus.' : 'Data tamu tersimpan.' }}</div>@endif

  <section class="card" id="form-tamu" @if (!$bukaForm) hidden @endif>
    <h2 class="card-title">Catat tamu baru</h2>
    <form method="POST" action="{{ url('guest/add') }}" class="tamu-form">
      @csrf
      <div class="field"><label for="t-nama">Nama tamu</label><div class="control"><input id="t-nama" name="guestname" required maxlength="100" autocomplete="off"></div></div>
      <div class="field"><label for="t-hp">No. HP</label><div class="control"><input id="t-hp" name="mobile" type="tel" inputmode="tel" required maxlength="30" autocomplete="off"></div></div>
      <div class="field"><label for="t-org">Asal gereja / organisasi</label><div class="control"><select id="t-org" name="id_organization" required>
        <option value="1">Tidak ada / umum</option>
        @foreach ($organizations as $o)
          @if (isset($o->id_church))<option value="{{ $o->id_church }}">{{ $o->namechurch ?? '' }}</option>@endif
        @endforeach
      </select></div></div>
      <div class="field"><label for="t-alamat">Alamat</label><div class="control"><input id="t-alamat" name="address" required maxlength="200" autocomplete="off"></div></div>
      <div class="field"><label for="t-cat">Catatan</label><div class="control"><input id="t-cat" name="remark" required maxlength="200" placeholder="Misalnya: pertama kali datang, diajak keluarga" autocomplete="off"></div></div>
      <div style="display:flex;gap:8px;flex-wrap:wrap"><button class="btn btn-primary" type="submit">Simpan</button><button class="btn btn-secondary" type="button" id="btn-batal">Batal</button></div>
    </form>
  </section>

  <form method="GET" action="{{ url('guest') }}" class="field" style="max-width:480px" role="search">
    <div class="control">@include('v2._ic', ['icn' => 'search', 'isz' => 18])<input id="cari-tamu" name="q" type="search" value="{{ $q }}" placeholder="Cari nama, No. HP, atau alamat" autocomplete="off" aria-label="Cari tamu"></div>
  </form>
  <p class="small muted" style="margin-top:-8px">{{ $q !== '' ? 'Hasil pencarian "' . $q . '": ' . count($data) . ' tamu.' : count($data) . ' tamu. Ketik untuk menyaring, atau tekan Enter untuk mencari lebih luas.' }} @if ($q !== '')<a class="link" href="{{ url('guest') }}">Tampilkan semua</a>@endif</p>

  @if (count($data))
    <div class="member-grid" id="daftar-tamu">
      @foreach ($data as $g)
        @php
          $nm = $pick($g, ['nameguest', 'name']);
          $hp = $pick($g, ['phone', 'mobile']);
          $al = $pick($g, ['address', 'addressguest']);
          $id = $pick($g, ['id_guest', 'id']);
          $wa = preg_replace('/\D+/', '', $hp); if (strpos($wa, '0') === 0) { $wa = '62' . substr($wa, 1); }
        @endphp
        <div class="card member" data-cari="{{ mb_strtolower($nm . ' ' . $hp . ' ' . $al) }}">
          <div class="person">
            @include('v2._foto', ['src' => $pick($g, ['photoguest', 'photo']), 'nama' => $nm])
            <div class="grow"><b>{{ $nm }}</b><span>{{ $al !== '' ? $al : $hp }}</span></div>
          </div>
          <div style="display:flex;gap:8px">
            @if ($id !== '')<a class="btn btn-secondary btn-sm" href="{{ url('profile-guest/' . $id) }}">Lihat data</a>@endif
            @if (strlen($wa) >= 9)<a class="btn btn-secondary btn-sm" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a>@endif
          </div>
        </div>
      @endforeach
    </div>
    <p class="small muted" id="tamu-kosong" hidden>Tidak ada tamu yang cocok di daftar ini. Tekan Enter untuk mencari semua data.</p>
  @else
    <div class="card"><div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'users'])</span><p>{{ $q !== '' ? 'Tidak ada tamu yang cocok.' : 'Belum ada data tamu.' }}</p></div></div>
  @endif

  <script>
    (function () {
      var f = document.getElementById('form-tamu'), b = document.getElementById('btn-catat'), x = document.getElementById('btn-batal');
      function buka(v) { f.hidden = !v; b.setAttribute('aria-expanded', v ? 'true' : 'false'); if (v) { var n = document.getElementById('t-nama'); if (n) n.focus(); } }
      if (b) b.addEventListener('click', function () { buka(f.hidden); });
      if (x) x.addEventListener('click', function () { buka(false); });
      var q = document.getElementById('cari-tamu'), items = document.querySelectorAll('#daftar-tamu .member'), none = document.getElementById('tamu-kosong');
      if (q) q.addEventListener('input', function () {
        var t = q.value.trim().toLowerCase(), n = 0;
        items.forEach(function (el) { var ok = !t || el.getAttribute('data-cari').indexOf(t) >= 0; el.hidden = !ok; if (ok) n++; });
        if (none) none.hidden = n > 0;
      });
    })();
  </script>
@endsection
