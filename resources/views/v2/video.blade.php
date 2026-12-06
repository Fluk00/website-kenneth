@extends('layouts.v2')
@section('title', 'Video')

@php $awal = $videos[0] ?? null; @endphp

@section('content')
  <div class="page-head">
    <div><h1>Video</h1><p class="muted">Video panduan memakai inChurch.</p></div>
  </div>

  @if ($awal)
    <section class="card vd-main">
      <div class="vd-frame">
        <iframe id="vd-player" src="https://www.youtube-nocookie.com/embed/{{ $awal['id'] }}" title="{{ $awal['judul'] }}" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
      </div>
      <div class="vd-now"><span class="muted small">Sedang diputar</span><b id="vd-judul">{{ $awal['judul'] }}</b></div>
    </section>

    <section>
      <h2 class="vd-h">Semua video</h2>
      <div class="vd-grid">
        @foreach ($videos as $i => $v)
          <a class="card vd-item{{ $i === 0 ? ' on' : '' }}" href="https://www.youtube.com/watch?v={{ $v['id'] }}" target="_blank" rel="noopener" data-id="{{ $v['id'] }}" data-judul="{{ $v['judul'] }}">
            <span class="vd-thumb"><img src="https://i.ytimg.com/vi/{{ $v['id'] }}/hqdefault.jpg" alt="" loading="lazy"><span class="vd-play">@include('v2._ic', ['icn' => 'play', 'isz' => 22])</span></span>
            <span class="vd-info"><b>{{ $v['judul'] }}</b><span class="muted small">{{ $v['grup'] }}</span></span>
          </a>
        @endforeach
      </div>
    </section>
  @else
    <div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'play'])</span><p>Belum ada video.</p></div>
  @endif

  <style>
    .vd-main { padding: 0; overflow: hidden; }
    .vd-frame { position: relative; aspect-ratio: 16 / 9; background: #0b1220; }
    .vd-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .vd-now { display: flex; flex-direction: column; gap: 2px; padding: 14px 18px; }
    .vd-now b { font-size: 17px; }
    .vd-h { font-size: 19px; margin: 26px 0 12px; }
    .vd-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; }
    .vd-item { padding: 0; overflow: hidden; text-decoration: none; color: inherit; display: flex; flex-direction: column; transition: box-shadow .15s, transform .15s; }
    .vd-item:hover { transform: translateY(-2px); }
    .vd-item.on { outline: 2px solid var(--brand, #0b5cab); outline-offset: -2px; }
    .vd-thumb { position: relative; aspect-ratio: 16 / 9; background: #e9edf3; display: block; }
    .vd-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .vd-play { position: absolute; inset: 0; margin: auto; width: 46px; height: 46px; border-radius: 50%; background: rgba(11, 18, 32, .72); color: #fff; display: flex; align-items: center; justify-content: center; }
    .vd-info { display: flex; flex-direction: column; gap: 2px; padding: 12px 14px; }
    @media (max-width: 760px) { .vd-grid { grid-template-columns: 1fr 1fr; gap: 10px; } .vd-info { padding: 10px 12px; } .vd-now { padding: 12px 14px; } }
  </style>
  <script>
    (function () {
      var player = document.getElementById('vd-player'), judul = document.getElementById('vd-judul');
      if (!player) return;
      document.querySelectorAll('.vd-item').forEach(function (a) {
        a.addEventListener('click', function (e) {
          var id = a.getAttribute('data-id');
          if (!/^[A-Za-z0-9_-]{6,20}$/.test(id || '')) return;
          e.preventDefault();
          player.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1';
          player.title = a.getAttribute('data-judul') || 'Video';
          judul.textContent = a.getAttribute('data-judul') || '';
          document.querySelectorAll('.vd-item.on').forEach(function (x) { x.classList.remove('on'); });
          a.classList.add('on');
          player.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
      });
    })();
  </script>
@endsection
