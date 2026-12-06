@extends('layouts.v2')
@section('title', 'Beranda')

@php
  $bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  $now = now('Asia/Jakarta');
  $tanggal = $hari[$now->dayOfWeek] . ', ' . $now->day . ' ' . $bulan[$now->month - 1] . ' ' . $now->year;
  $off = function ($i, $f) use ($offering) { return isset($offering[$i]) ? ($offering[$i]->$f ?? '') : ''; };
  $rp = function ($v) { $t = trim((string) $v); return preg_match('/^\d+(\.\d+)?$/', $t) ? 'Rp ' . number_format((float) $t, 0, ',', '.') : $t; };
  $pct = is_numeric($off(2, 'p2')) ? max(0, min(100, (float) $off(2, 'p2'))) : null;
  $ringkas = function ($t, $n = 140) { return \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $t)))), $n); };
@endphp

@section('content')
  <section class="greet">
    <div>
      @if (trim((string) session('namechurch', '')) !== '')<p style="font-weight:600;margin-bottom:4px">{{ session('namechurch') }}</p>@endif
      <h1>{{ $salam }}{{ $namaDepan !== '' ? ', ' . $namaDepan : '' }}</h1>
      <p>{{ $tanggal }}</p>
    </div>
    @if (true)<a class="btn btn-primary" href="{{ url('myqrscan') }}">@include('v2._ic', ['icn' => 'qr', 'isz' => 18])Scan QR kehadiran</a>@endif
  </section>

  @if (count($slide))
  <section>
    <div class="card-head" style="margin-bottom:14px"><h2 style="font-size:19px">Informasi</h2></div>
    <div class="ann-grid">
      @foreach (array_slice($slide, 0, 3) as $k => $s)
        <div class="ann{{ $k % 3 === 1 ? ' v2' : ($k % 3 === 2 ? ' v3' : '') }}">
          @if (!empty($s->p4))<span class="tag">{{ $s->p4 }}</span>@endif
          <h3>{{ $s->p1 ?? '' }}</h3>
          @if (!empty($s->p5))<span class="when">{{ $s->p5 }}</span>@endif
          <p>{{ trim(($s->p2 ?? '') . ' ' . ($s->p3 ?? '')) }}</p>
        </div>
      @endforeach
    </div>
  </section>
  @endif

  <section class="two">
    <div class="card">
      <div class="card-head"><h2>Persembahan saya</h2></div>
      @if (count($offering))
        <div class="stats">
          @foreach ([0 => ['calendar', 'tone-blue'], 1 => ['building', 'tone-green']] as $i => [$icn, $tone])
            @if (isset($offering[$i]))
            <div class="stat"><span class="ib {{ $tone }}">@include('v2._ic', ['icn' => $icn])</span><div><span>{{ $off($i, 'p1') }}</span><b>{{ $rp($off($i, 'p2')) }}</b></div></div>
            @endif
          @endforeach
        </div>
        @if (isset($offering[2]))
        <div class="goal">
          <div class="row-between"><b>{{ $off(2, 'p1') }}</b><b class="link">{{ $off(2, 'p2') }}%</b></div>
          <div class="bar"><i style="width:{{ $pct ?? 0 }}%"></i></div>
          <span class="small muted">{{ $off(2, 'p3') }} {{ $off(2, 'p4') }}</span>
        </div>
        @endif
      @else
        <div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'wallet'])</span><p>Belum ada persembahan tercatat.</p></div>
      @endif
    </div>

    <div class="card">
      <div class="card-head"><h2>Anniversary</h2></div>
      @forelse (array_slice($aniv, 0, 5) as $a)
        @php
          $__v = get_object_vars($a);
          $__pick = function (array $keys) use ($__v) { foreach ($keys as $k) { if (isset($__v[$k]) && trim((string) $__v[$k]) !== '') return trim((string) $__v[$k]); } return ''; };
          $__nm = $__pick(['namemember', 'nama', 'name', 'fullname', 'p1']);
          $__bd = $__pick(['birthdate', 'tgllahir', 'tanggal', 'p2']);
          $__im = $__pick(['image', 'photomember', 'photo', 'foto']);
          if ($__nm === '') { foreach ($__v as $__val) { if (is_string($__val) && trim($__val) !== '' && !preg_match('/^[\d\-\/: .]+$/', $__val) && !preg_match('#^(https?:)?/#', $__val)) { $__nm = trim($__val); break; } } }
        @endphp
        <div class="person">
          @if ($__im !== '')
            <img class="avatar sm" src="{{ $__im }}" alt="" style="object-fit:cover" onerror="this.style.visibility='hidden'">
          @else
            @if (preg_match('/^\p{L}/u', $__nm))
              <span class="avatar sm">{{ mb_strtoupper(mb_substr($__nm, 0, 1)) }}</span>
            @else
              <span class="ib tone-amber" style="flex:none">@include('v2._ic', ['icn' => 'gift', 'isz' => 18])</span>
            @endif
          @endif
          <div class="grow"><b>{{ $__nm }}</b><span>{{ $__bd }}</span></div>
        </div>
      @empty
        <div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'gift'])</span><p>Belum ada anniversary dalam waktu dekat.</p></div>
      @endforelse
    </div>
  </section>

  <section class="card">
    <div class="card-head"><h2>Acara mendatang</h2><a href="{{ url('acara') }}">Semua acara @include('v2._ic', ['icn' => 'chev', 'isz' => 16])</a></div>
    @if (count($events))
      <div class="ev-list">
        @foreach (array_slice($events, 0, 5) as $ev)
          @include('v2._acara', ['ev' => $ev])
        @endforeach
      </div>
    @else
      <div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'calendar'])</span><p>Belum ada acara.</p></div>
    @endif
  </section>

  @if (count($news))
  <section>
    <div class="card-head" style="margin-bottom:14px"><h2 style="font-size:19px">Berita &amp; artikel</h2></div>
    <div class="news-grid">
      @foreach (array_slice($news, 0, 6) as $n)
        <a class="card news" href="{{ url('berita/' . ($n->id_news ?? '')) }}">
          @if (!empty($n->photonews))<img src="{{ $n->photonews }}" alt="" loading="lazy" onerror="this.remove()">@endif
          <div><b>{{ $n->title ?? '' }}</b><p class="small muted">{{ $ringkas($n->content) }}</p></div>
        </a>
      @endforeach
    </div>
  </section>
  @endif
@endsection
