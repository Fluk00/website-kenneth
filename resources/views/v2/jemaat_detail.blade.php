@extends('layouts.v2')
@section('title', $n('namemember') !== '' ? $n('namemember') : 'Profil jemaat')

@php
  $nama = $n('namemember') !== '' ? $n('namemember') : $n('name');
  $t = function ($k) use ($tampil) { return !isset($tampil) || !empty($tampil[$k]); };
  $hp = $t('phone') ? $n('phone1') : '';
  $wa = preg_replace('/\D+/', '', $hp); if (strpos($wa, '0') === 0) { $wa = '62' . substr($wa, 1); }
  $em = $t('email') ? $n('email') : '';
  $donor = in_array(strtolower($n('isallowasblooddonor')), ['1', 'y', 'yes', 'true'], true);
  $kota = $t('alamat') ? implode(', ', array_filter([$n('namecityaddress'), $n('nameprovinceaddress')])) : '';
  $lat = $t('alamat') ? $n('latitude') : ''; $lng = $t('alamat') ? $n('longitude') : '';
  $alamat = $t('alamat') ? $n('address') : ''; $patokan = $t('alamat') ? $n('addressremark') : '';
  $sos = isset($sos) ? (array) $sos : [];
  $thn = function ($r, $k) { $v = trim((string) ($r->$k ?? '')); return preg_match('/^(\d{4})/', $v, $m) ? $m[1] : ''; };
@endphp

@section('content')
  <div class="page-head">
    <div><a class="crumb" href="{{ url('jemaat') }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Jemaat</a><h1>Profil jemaat</h1></div>
  </div>

  <div class="narrow">
    @if (!empty($sendiri))<p class="small muted" style="margin:0 0 12px">Ini profil Anda. Atur data yang boleh dilihat jemaat lain di <a href="{{ url('myprofile/privasi') }}">Privasi data</a>.</p>@endif
    <section class="card">
      <div class="person" style="gap:16px">
        @include('v2._foto', ['src' => $n('photomember'), 'nama' => $nama, 'ukuran' => 'lg'])
        <div class="grow">
          <b style="font-size:18px">{{ $nama }}</b>
          @if ($n('numbermember') !== '')<span>No. anggota {{ $n('numbermember') }}</span>@endif
        </div>
      </div>
      @if (strlen($wa) >= 9 || $em !== '')
        <div class="jd-act">
          @if (strlen($wa) >= 9)<a class="btn btn-primary btn-sm" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a>@endif
          @if ($em !== '')<a class="btn btn-secondary btn-sm" href="mailto:{{ $em }}?subject={{ rawurlencode('Salam kenal via inChurch') }}">Email</a>@endif
        </div>
      @endif
    </section>

    @if ($t('tentang') && $n('selfdescription') !== '')
      <section class="card"><h2 class="card-title">Tentang</h2><p style="white-space:pre-line">{{ $n('selfdescription') }}</p></section>
    @endif

    <section class="card">
      <h2 class="card-title">Info</h2>
      <div class="jd-info">
        @if ($hp !== '')<div><span>No. HP</span><b>{{ $hp }}</b></div>@endif
        @if ($em !== '')<div><span>Email</span><b>{{ $em }}</b></div>@endif
        @if ($n('namegender') !== '')<div><span>Jenis kelamin</span><b>{{ $n('namegender') }}</b></div>@endif
        @if ($t('darah') && $n('nameblood') !== '')<div><span>Golongan darah</span><b>{{ $n('nameblood') }}{{ $donor ? ' · bersedia donor' : '' }}</b></div>@endif
        @if ($alamat !== '')<div><span>Alamat</span><b>{{ $alamat }}{{ $n('zipcode') !== '' ? ' ' . $n('zipcode') : '' }}</b></div>@endif
        @if ($kota !== '')<div><span>Kota</span><b>{{ $kota }}</b></div>@endif
        @if ($patokan !== '')<div><span>Patokan</span><b>{{ $patokan }}</b></div>@endif
        @foreach ($sos as $sl => $sv)<div><span>{{ $sl }}</span><b>{{ $sv }}</b></div>@endforeach
      </div>
      @if ($lat !== '' && $lng !== '')
        <a class="btn btn-ghost btn-sm" style="align-self:flex-start" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($lat . ',' . $lng) }}">@include('v2._ic', ['icn' => 'pin', 'isz' => 16])Lihat di Google Maps</a>
      @endif
    </section>

    @foreach ($riwayat as [$judul, $ikon, $rows, $idk, $kol, $per])
      @php $rows = array_values(array_filter((array) $rows, function ($r) use ($idk) { return trim((string) ($r->$idk ?? '')) !== ''; })); @endphp
      @if (count($rows))
        <section class="card">
          <h2 class="card-title" style="display:flex;align-items:center;gap:10px"><span class="ib sm tone-blue">@include('v2._ic', ['icn' => $ikon, 'isz' => 16])</span>{{ $judul }}</h2>
          <ul class="jd-list">
            @foreach ($rows as $r)
              @php
                $t = trim((string) ($r->{$kol[0]} ?? '')); $s = trim((string) ($r->{$kol[1]} ?? ''));
                $pr = $per ? trim($thn($r, $per[0]) . ' – ' . (in_array((string) ($r->iscurrentlyhere ?? ''), ['1'], true) ? 'sekarang' : $thn($r, $per[1])), ' –') : '';
              @endphp
              <li><b>{{ $t !== '' ? $t : $judul }}</b>@if ($s !== '' && $s !== $t)<span>{{ $s }}</span>@endif @if ($pr !== '')<span class="muted">{{ $pr }}</span>@endif</li>
            @endforeach
          </ul>
        </section>
      @endif
    @endforeach
  </div>

  <style>
    .jd-act { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }
    .jd-info { display: flex; flex-direction: column; }
    .jd-info div { display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-top: 1px solid var(--line-soft, #eef0f4); font-size: 14px; }
    .jd-info div:first-child { border-top: 0; }
    .jd-info span { color: var(--ink-soft); flex-shrink: 0; }
    .jd-info b { text-align: right; word-break: break-word; font-weight: 600; }
    .jd-list { list-style: none; margin: 0; padding: 0; }
    .jd-list li { display: flex; flex-direction: column; gap: 2px; padding: 10px 0; border-top: 1px solid var(--line-soft, #eef0f4); }
    .jd-list li:first-child { border-top: 0; }
    .jd-list span { font-size: 13px; color: var(--ink-soft); }
    .narrow .card { display: flex; flex-direction: column; gap: 10px; }
  </style>
@endsection
