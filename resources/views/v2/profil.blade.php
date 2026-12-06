@extends('layouts.v2')
@section('title', 'Profil saya')

@php
  // Nilai bawaan akun baru dari sp_reg_user ('UNDEFINED', 'UNDFINEDD', ...) dianggap kosong
  $g = function ($k) use ($p) { $v = $p ? trim((string) ($p->$k ?? '')) : ''; return preg_match('/^UNDE?FINE?D+$/i', $v) ? '' : $v; };
  $alamat = implode(', ', array_filter([$g('address'), $g('namecityaddress'), $g('nameprovinceaddress'), $g('zipcode')]));
  $wa = preg_replace('/\D+/', '', $g('phone1'));
  if (strpos($wa, '0') === 0) { $wa = '62' . substr($wa, 1); }
  $tahun = function ($r) { $a = trim((string) ($r->yearfrom ?? '')); $b = (int) ($r->iscurrentlyhere ?? 0) ? 'sekarang' : trim((string) ($r->yearto ?? '')); return trim($a . ($a !== '' || $b !== '' ? ' – ' : '') . $b, ' –'); };
  $daftar = [
    ['Pendidikan', 'book', $education, function ($r) use ($tahun) { return [trim(($r->nameeducation ?? '') . ' ' . ($r->nameuniversity ?? '')), $tahun($r)]; }],
    ['Pekerjaan', 'building', $occupation, function ($r) use ($tahun) { return [trim(($r->nameoccupation ?? '') . (!empty($r->namecompany) ? ' · ' . $r->namecompany : '')), $tahun($r)]; }],
    ['Keahlian', 'sparkles', $expertise, function ($r) { return [$r->nameexpertise ?? '', $r->noteexpertise ?? '']; }],
    ['Pelayanan', 'heart', $ministry, function ($r) { return [$r->nameministry ?? '', $r->notememberministry ?? '']; }],
    ['Komisi', 'users', $commission, function ($r) { return [$r->namecommission ?? '', $r->notemembercommission ?? '']; }],
  ];
@endphp

@section('content')
  @if (session('ok'))<div class="card tone-soft" role="status" style="padding:14px 18px">{{ session('ok') }}</div>@endif
  @if (!$p)
    <div class="card"><div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'user'])</span><p>Data profil belum tersedia.</p></div></div>
  @else
  <div class="page-head">
    <div class="person" style="gap:16px">
      @include('v2._foto', ['src' => $g('photomember'), 'nama' => $g('namemember'), 'ukuran' => 'lg'])
      <div class="grow">
        <h1 style="font-size:26px">{{ $g('namemember') }}</h1>
        <span>{{ implode(' · ', array_filter([$g('typemember'), $g('numbermember') !== '' ? 'No. ' . $g('numbermember') : ''])) }}</span>
      </div>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <a class="btn btn-secondary" href="{{ url('mycard') }}">@include('v2._ic', ['icn' => 'card', 'isz' => 18])Kartu anggota</a>
      <a class="btn btn-primary" href="{{ url('profil/ubah') }}">Ubah profil</a>
    </div>
  </div>

  <section class="two">
    <div class="card">
      <div class="card-head"><h2>Data diri</h2></div>
      <div class="info-list">
        @foreach ([['Nama panggilan', $g('nickname')], ['Jenis kelamin', $g('namegender')], ['Golongan darah', $g('nameblood') !== '' ? $g('nameblood') . ((int) $g('isallowasblooddonor') ? ' · bersedia donor' : '') : ''], ['No. induk', $g('numberregistermember')]] as [$l, $v])
          @if (trim($v) !== '')<div><span>{{ $l }}</span><b>{{ $v }}</b></div>@endif
        @endforeach
      </div>
      @if ($g('selfdescription') !== '')<p class="muted" style="line-height:1.6">{{ $g('selfdescription') }}</p>@endif
    </div>
    <div class="card">
      <div class="card-head"><h2>Kontak</h2></div>
      <div class="info-list">
        @if ($g('phone1') !== '')<div><span>No. HP</span><b>{{ $g('phone1') }}</b></div>@endif
        @if ($g('email') !== '')<div><span>Email</span><b style="overflow-wrap:anywhere">{{ $g('email') }}</b></div>@endif
        @if ($alamat !== '')<div><span>Alamat</span><b>{{ $alamat }}</b></div>@endif
      </div>
      @if ($g('latitude') !== '' && $g('longitude') !== '')
        <a class="btn btn-secondary btn-sm" style="align-self:flex-start" target="_blank" rel="noopener" href="https://www.google.com/maps?q={{ urlencode($g('latitude') . ',' . $g('longitude')) }}">@include('v2._ic', ['icn' => 'pin', 'isz' => 16])Lihat di peta</a>
      @endif
    </div>
  </section>

  <section class="card">
    <div class="profile-grid">
      @foreach ($daftar as [$judul, $ikon, $rows, $fmt])
        <div>
          <h3 class="card-title" style="display:flex;align-items:center;gap:8px"><span class="ib sm tone-blue">@include('v2._ic', ['icn' => $ikon, 'isz' => 16])</span>{{ $judul }}</h3>
          @forelse ($rows as $r)
            @php($__ab = $fmt($r))
            @if (trim((string) $__ab[0]) !== '')<div class="pf-row"><b>{{ $__ab[0] }}</b>@if (!in_array(trim((string) $__ab[1]), ['', '-', '--', '.'], true))<span>{{ $__ab[1] }}</span>@endif</div>@endif
          @empty
            <p class="small muted">Belum diisi.</p>
          @endforelse
        </div>
      @endforeach
    </div>
  </section>
  @endif
  {{-- Menu Akun untuk HP: di HP sidebar tersembunyi, jadi menu Akun ada di sini --}}
  <section class="card hp-only" aria-label="Menu akun">
    <h2 class="card-title">Menu lainnya</h2>
    <nav class="menu-list">
      @foreach ([['jemaat', 'Jemaat', 'users'], ['guest', 'Tamu', 'users'], ['mysetting', 'Pengaturan', 'settings'], ['contact', 'Kontak & bantuan', 'mail'], ['privacy', 'Kebijakan privasi', 'shield'], ['myhelp', 'Bantuan', 'help'], ['index', 'Dashboard lama', 'refresh']] as $__m)
        <a href="{{ url($__m[0]) }}"><span class="ib sm tone-blue">@include('v2._ic', ['icn' => $__m[2], 'isz' => 16])</span><span class="grow">{{ $__m[1] }}</span>@include('v2._ic', ['icn' => 'chev', 'isz' => 16])</a>
      @endforeach
      <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><span class="ib sm tone-blue">@include('v2._ic', ['icn' => 'logout', 'isz' => 16])</span><span class="grow">Keluar</span></button></form>
    </nav>
  </section>
@endsection
