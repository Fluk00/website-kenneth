@extends('layouts.v2')
@section('title', $judul)

{{-- Form detail profil (data diri, alamat, keanggotaan, keluarga, media sosial). Kolom disusun di BerandaController::f(). --}}
@section('content')
  <div class="page-head">
    <div><a class="crumb" href="{{ url('profil/ubah') }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Ubah profil</a><h1>{{ $judul }}</h1>
      @if ($keterangan !== '')<p>{{ $keterangan }}</p>@endif</div>
  </div>

  <div class="narrow">
    @if (session('ok'))<div class="alert alert-ok" role="status">@include('v2._ic', ['icn' => 'check', 'isz' => 18]){{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error" role="alert">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ url($aksi) }}" class="pf-form" novalidate>
      @csrf
      @foreach ($bagian as [$judulBagian, $kolom])
        <section class="card">
          <h2 class="card-title">{{ $judulBagian }}</h2>
          @foreach ($kolom as $k)
            @php
              $nm = $k['nama']; $jn = $k['jenis'];
              $val = $nm !== '' ? old($nm, $k['nilai']) : $k['nilai'];
              $req = !empty($k['wajib']);
              $err = $nm !== '' && $errors->has($nm);
            @endphp
            @if ($jn === 'tampil')
              <div class="pf-show"><span>{{ $k['label'] }}</span><b>{{ $val !== '' ? $val : '—' }}</b></div>
            @elseif ($jn === 'check')
              <label class="check"><input type="checkbox" name="{{ $nm }}" value="1" @if(old('_token') ? old($nm) === '1' : in_array(strtolower($k['nilai']), ['1', 'y', 'yes', 'true'], true)) checked @endif>{{ $k['label'] }}</label>
            @elseif ($jn === 'lokasi')
              @php $lat = old('latitude', $k['lat']); $lng = old('longitude', $k['lng']); $gg = old('addressgoogle', $k['google']); @endphp
              <input type="hidden" name="latitude" id="pf-lat" value="{{ $lat }}">
              <input type="hidden" name="longitude" id="pf-lng" value="{{ $lng }}">
              <input type="hidden" name="addressgoogle" id="pf-gg" value="{{ $gg }}">
              <p class="small muted" id="pf-lok-teks">
                @if ($lat !== '' && $lng !== '') Lokasi tersimpan: {{ $lat }}, {{ $lng }} @else Lokasi belum diatur. @endif
              </p>
              <div class="pf-actions">
                <button type="button" class="btn btn-secondary btn-sm" id="pf-lok-btn">@include('v2._ic', ['icn' => 'pin', 'isz' => 16])Pakai lokasi saya sekarang</button>
                <a class="btn btn-ghost btn-sm" id="pf-lok-lihat" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($lat . ',' . $lng) }}" @if($lat === '' || $lng === '') hidden @endif>Lihat di Google Maps</a>
              </div>
              <p class="small muted">Tekan saat Anda berada di rumah, supaya petugas perlawatan bisa menemukan alamat Anda.</p>
            @else
              <div class="field">
                <label for="pf-{{ $nm }}">{{ $k['label'] }}@if(!$req) <span class="opt">(opsional)</span>@endif</label>
                <div class="control">
                  @if ($jn === 'select')
                    <select id="pf-{{ $nm }}" name="{{ $nm }}" @if($req) required @endif>
                      <option value="">Pilih {{ strtolower($k['label']) }}</option>
                      @foreach ($k['opsi'] as $ov => $ol)
                        <option value="{{ $ov }}" @if((string) $ov === (string) $val) selected @endif>{{ $ol }}</option>
                      @endforeach
                    </select>
                  @elseif ($jn === 'textarea')
                    <textarea id="pf-{{ $nm }}" name="{{ $nm }}" rows="3" @if($req) required @endif maxlength="{{ $k['max'] ?? 500 }}">{{ $val }}</textarea>
                  @else
                    <input id="pf-{{ $nm }}" name="{{ $nm }}" type="{{ $jn === 'date' ? 'date' : 'text' }}" value="{{ $val }}"
                      @if($req) required @endif @if(!empty($k['max'])) maxlength="{{ $k['max'] }}" @endif
                      @if(!empty($k['mode'])) inputmode="{{ $k['mode'] }}" @endif @if(!empty($k['contoh'])) placeholder="{{ $k['contoh'] }}" @endif
                      @if($jn === 'date') max="{{ now('Asia/Jakarta')->toDateString() }}" @endif>
                  @endif
                </div>
                @if (!empty($k['petunjuk']))<span class="hint">{{ $k['petunjuk'] }}</span>@endif
                @if ($err)<span class="err">{{ $errors->first($nm) }}</span>@endif
              </div>
            @endif
          @endforeach
        </section>
      @endforeach

      <div class="pf-save">
        <a class="btn btn-secondary" href="{{ url('profil/ubah') }}">Batal</a>
        <button class="btn btn-primary" type="submit" id="pf-simpan">Simpan</button>
      </div>
    </form>
  </div>

  <style>
    .pf-form { display: flex; flex-direction: column; gap: 16px; }
    .pf-form .card { display: flex; flex-direction: column; gap: 14px; }
    .pf-show { display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-bottom: 1px solid var(--line, #e6e9ef); font-size: 14px; }
    .pf-show:last-child { border-bottom: 0; }
    .pf-show span { color: var(--ink-soft, #5b6474); }
    .pf-show b { text-align: right; word-break: break-word; }
    .pf-actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .pf-save { display: flex; justify-content: flex-end; gap: 10px; position: sticky; bottom: 0; padding: 12px 0; background: linear-gradient(transparent, var(--bg, #f6f7fb) 30%); }
    .control select { appearance: auto; }
    @media (max-width: 760px) { .pf-save { bottom: 72px; } .pf-save .btn { flex: 1; justify-content: center; } }
  </style>

  <script>
  (function () {
    var form = document.querySelector('.pf-form');
    // Validasi ringan di browser: tandai kolom wajib yang masih kosong lalu fokus ke kolom pertama
    form.addEventListener('submit', function (e) {
      var kosong = null;
      form.querySelectorAll('[required]').forEach(function (el) {
        var f = el.closest('.field'); var m = f && f.querySelector('.err.js');
        if (!el.value.trim()) {
          if (!kosong) kosong = el;
          if (f && !m) { m = document.createElement('span'); m.className = 'err js'; f.appendChild(m); }
          if (m) m.textContent = 'Wajib diisi.';
        } else if (m) { m.remove(); }
      });
      if (kosong) { e.preventDefault(); kosong.focus(); return; }
      var b = document.getElementById('pf-simpan'); b.disabled = true; b.textContent = 'Menyimpan…';
    });

    var btn = document.getElementById('pf-lok-btn');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var t = document.getElementById('pf-lok-teks');
      if (!navigator.geolocation) { t.textContent = 'Browser ini tidak mendukung lokasi.'; return; }
      btn.disabled = true; t.textContent = 'Mengambil lokasi…';
      navigator.geolocation.getCurrentPosition(function (pos) {
        var lat = pos.coords.latitude.toFixed(7), lng = pos.coords.longitude.toFixed(7);
        document.getElementById('pf-lat').value = lat;
        document.getElementById('pf-lng').value = lng;
        document.getElementById('pf-gg').value = '';
        t.textContent = 'Lokasi baru: ' + lat + ', ' + lng + ' (tekan Simpan untuk menyimpan).';
        var a = document.getElementById('pf-lok-lihat'); a.hidden = false;
        a.href = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(lat + ',' + lng);
        btn.disabled = false;
      }, function () {
        t.textContent = 'Lokasi tidak bisa diambil. Izinkan akses lokasi di browser lalu coba lagi.';
        btn.disabled = false;
      }, { enableHighAccuracy: true, timeout: 15000 });
    });
  })();
  </script>
@endsection
