@extends('layouts.v2')
@section('title', 'Ubah profil')

@php
  // Nilai bawaan akun baru dari sp_reg_user ('UNDEFINED', 'UNDFINEDD', ...) dianggap kosong
  $g = function ($k) use ($p) { $v = $p ? trim((string) ($p->$k ?? '')) : ''; return preg_match('/^UNDE?FINE?D+$/i', $v) ? '' : $v; };
  $lama = [
    ['Data diri (nama, tanggal lahir, wilayah)', 'user', 'myprofile/info'],
    ['Alamat & peta', 'pin', 'myprofile/address'],
    ['Keanggotaan (No. anggota, tanggal baptis/sidi)', 'card', 'myprofile/member'],
    ['Keluarga', 'users', 'myprofile/family'],
    ['Media sosial', 'sparkles', 'myprofile/socialmedia'],
    ['Privasi: data yang terlihat jemaat lain', 'eye', 'myprofile/privasi'],
    ['Pendidikan, pekerjaan, keahlian, pelayanan, komisi', 'book', 'myprofile'],
  ];
  // Akun baru: email belum tersimpan di profil, sedangkan username login = email
  $__un = trim((string) (Auth::guard('admin')->user()->username ?? ''));
  $emailAwal = $g('email') !== '' ? $g('email') : (filter_var($__un, FILTER_VALIDATE_EMAIL) ? $__un : '');
@endphp

@section('content')
  <div class="page-head">
    <div><a class="crumb" href="{{ url('profil') }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Profil saya</a><h1>Ubah profil</h1></div>
  </div>

  @if (session('ok'))<div class="card tone-soft" role="status" style="padding:14px 18px">{{ session('ok') }}</div>@endif
  @if ($errors->any())<div class="card" role="alert" style="padding:14px 18px;background:#fdecec;border-color:#f5c2c2;color:#b42318">{{ $errors->first() }}</div>@endif

  @if (!$p)
    <div class="card"><div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'user'])</span><p>Data profil belum tersedia.</p></div></div>
  @else
  <div class="narrow">
    <section class="card" id="foto">
      <h2 class="card-title">Foto profil</h2>
      <div class="person" style="gap:16px">
        <span id="foto-wrap">@include('v2._foto', ['src' => $g('photomember'), 'nama' => $g('namemember'), 'ukuran' => 'lg'])</span>
        <div class="grow"><span>JPG atau PNG. Setelah dipilih, foto bisa digeser dan diperbesar sebelum disimpan.</span></div>
        <label class="btn btn-secondary btn-sm" style="cursor:pointer">Pilih foto<input type="file" id="foto-file" accept="image/*" hidden></label>
      </div>
      <p class="small muted" id="foto-status" role="status"></p>
    </section>

    <form class="card" id="tentang" method="POST" action="{{ url('profil/ubah/tentang') }}">
      @csrf
      <h2 class="card-title">Tentang saya</h2>
      <div class="field"><div class="control"><textarea name="description" maxlength="2000" rows="4" placeholder="Ceritakan sedikit tentang diri Anda">{{ old('description', $g('selfdescription')) }}</textarea></div></div>
      <button class="btn btn-primary" type="submit" style="align-self:flex-start">Simpan</button>
    </form>

    <form class="card" id="kontak" method="POST" action="{{ url('profil/ubah/kontak') }}">
      @csrf
      <h2 class="card-title">Kontak</h2>
      <div class="field"><label for="email">Email</label><div class="control"><input id="email" name="email" type="email" required value="{{ old('email', $emailAwal) }}" autocomplete="email"></div></div>
      <div class="field"><label for="phone1">No. HP utama (WhatsApp)</label><div class="control"><input id="phone1" name="phone1" type="tel" inputmode="tel" value="{{ old('phone1', $g('phone1')) }}" placeholder="08xx xxxx xxxx"></div></div>
      <div class="field"><label for="phone2">No. HP kedua <span class="opt">(opsional)</span></label><div class="control"><input id="phone2" name="phone2" type="tel" inputmode="tel" value="{{ old('phone2', $g('phone2')) }}"></div></div>
      <div class="field"><label for="phone3">Telepon lain <span class="opt">(opsional)</span></label><div class="control"><input id="phone3" name="phone3" type="tel" inputmode="tel" value="{{ old('phone3', $g('phone3')) }}"></div></div>
      <button class="btn btn-primary" type="submit" style="align-self:flex-start">Simpan kontak</button>
    </form>

    <section class="card">
      <h2 class="card-title">Data lainnya</h2>
      
      <div class="menu-list">
        @foreach ($lama as [$l, $i, $u])
          <a href="{{ url($u) }}"><span class="ib sm tone-blue">@include('v2._ic', ['icn' => $i, 'isz' => 16])</span><span class="grow">{{ $l }}</span>@include('v2._ic', ['icn' => 'chev', 'isz' => 18])</a>
        @endforeach
      </div>
    </section>
  </div>

  <dialog class="crop-dlg" id="crop-dlg" aria-labelledby="crop-judul">
    <div class="crop-card">
      <h2 class="card-title" id="crop-judul">Atur foto profil</h2>
      <div class="crop-stage" id="crop-stage"><img id="crop-img" alt="" draggable="false"><span class="crop-ring" aria-hidden="true"></span></div>
      <div class="crop-zoom">
        <span aria-hidden="true">−</span><input type="range" id="crop-zoom" min="1" max="4" step="0.01" value="1" aria-label="Perbesar foto"><span aria-hidden="true">+</span>
      </div>
      <p class="small muted">Geser foto untuk mengatur posisi wajah di dalam lingkaran.</p>
      <div class="crop-act">
        <button type="button" class="btn btn-secondary" id="crop-batal">Batal</button>
        <button type="button" class="btn btn-primary" id="crop-simpan">Simpan foto</button>
      </div>
    </div>
  </dialog>
  <style>
    .crop-dlg { border: 0; padding: 0; margin: auto; background: transparent; max-width: 100vw; max-height: 100vh; }
    .crop-dlg::backdrop { background: rgba(0, 20, 40, .55); }
    .crop-card { background: var(--surface, #fff); border-radius: 18px; padding: 20px; width: min(92vw, 380px); display: flex; flex-direction: column; gap: 14px; }
    .crop-stage { position: relative; width: 100%; aspect-ratio: 1 / 1; overflow: hidden; border-radius: 14px; background: #0b1b2b; touch-action: none; cursor: grab; user-select: none; }
    .crop-stage.drag { cursor: grabbing; }
    .crop-stage img { position: absolute; left: 0; top: 0; max-width: none; pointer-events: none; }
    .crop-ring { position: absolute; inset: 0; border-radius: 50%; box-shadow: 0 0 0 999px rgba(0, 20, 40, .45); outline: 2px solid rgba(255,255,255,.85); outline-offset: -2px; pointer-events: none; }
    .crop-zoom { display: flex; align-items: center; gap: 10px; color: var(--ink-soft); font-weight: 700; }
    .crop-zoom input { flex: 1; accent-color: var(--navy-900); }
    .crop-act { display: flex; gap: 10px; justify-content: flex-end; }
  </style>
  <script>
    (function () {
      var input = document.getElementById('foto-file'), status = document.getElementById('foto-status');
      var tokenMeta = document.querySelector('meta[name="csrf-token"]'); var token = tokenMeta ? tokenMeta.getAttribute('content') : '';
      var dlg = document.getElementById('crop-dlg'), stage = document.getElementById('crop-stage'), img = document.getElementById('crop-img');
      var zoom = document.getElementById('crop-zoom'), btnSimpan = document.getElementById('crop-simpan'), btnBatal = document.getElementById('crop-batal');
      if (!input || !dlg) return;
      var st = { w: 0, h: 0, S: 0, base: 1, z: 1, x: 0, y: 0, url: null };

      function scale() { return st.base * st.z; }
      function clamp() {
        var k = scale(), W = st.w * k, H = st.h * k;
        st.x = Math.min(0, Math.max(st.S - W, st.x)); st.y = Math.min(0, Math.max(st.S - H, st.y));
      }
      function draw() {
        clamp(); var k = scale();
        img.style.width = (st.w * k) + 'px'; img.style.height = (st.h * k) + 'px';
        img.style.transform = 'translate(' + st.x + 'px,' + st.y + 'px)';
      }
      function tutup() { if (dlg.open) dlg.close(); if (st.url) { URL.revokeObjectURL(st.url); st.url = null; } input.value = ''; }
      function buka() { if (dlg.showModal) dlg.showModal(); else dlg.setAttribute('open', ''); }

      input.addEventListener('change', function () {
        var f = input.files && input.files[0]; if (!f) return;
        if (!/^image\//.test(f.type)) { status.textContent = 'File harus berupa gambar.'; input.value = ''; return; }
        status.textContent = '';
        st.url = URL.createObjectURL(f);
        img.onload = function () {
          buka();
          st.w = img.naturalWidth; st.h = img.naturalHeight; st.S = stage.clientWidth;
          st.base = st.S / Math.min(st.w, st.h); st.z = 1; zoom.value = 1;
          st.x = (st.S - st.w * st.base) / 2; st.y = (st.S - st.h * st.base) / 2;
          draw();
        };
        img.onerror = function () { status.textContent = 'Gambar tidak bisa dibaca. Coba foto lain (JPG atau PNG).'; tutup(); };
        img.src = st.url;
      });

      // perbesar dengan menjaga titik tengah
      function setZoom(z) {
        var k0 = scale(), cx = (st.S / 2 - st.x) / k0, cy = (st.S / 2 - st.y) / k0;
        st.z = Math.min(4, Math.max(1, z)); zoom.value = st.z;
        var k1 = scale(); st.x = st.S / 2 - cx * k1; st.y = st.S / 2 - cy * k1; draw();
      }
      zoom.addEventListener('input', function () { setZoom(parseFloat(zoom.value)); });
      stage.addEventListener('wheel', function (e) { e.preventDefault(); setZoom(st.z * (e.deltaY < 0 ? 1.06 : 1 / 1.06)); }, { passive: false });

      // geser (mouse & sentuh), cubit dua jari untuk perbesar
      var pts = {}, last = null, pinch = null;
      stage.addEventListener('pointerdown', function (e) { stage.setPointerCapture(e.pointerId); pts[e.pointerId] = { x: e.clientX, y: e.clientY }; stage.classList.add('drag'); last = { x: e.clientX, y: e.clientY }; pinch = null; });
      stage.addEventListener('pointermove', function (e) {
        if (!pts[e.pointerId]) return; pts[e.pointerId] = { x: e.clientX, y: e.clientY };
        var ids = Object.keys(pts);
        if (ids.length === 2) {
          var a = pts[ids[0]], b = pts[ids[1]], d = Math.hypot(a.x - b.x, a.y - b.y);
          if (pinch) setZoom(st.z * d / pinch); pinch = d; return;
        }
        if (last) { st.x += e.clientX - last.x; st.y += e.clientY - last.y; last = { x: e.clientX, y: e.clientY }; draw(); }
      });
      function lepas(e) { delete pts[e.pointerId]; if (!Object.keys(pts).length) { stage.classList.remove('drag'); last = null; pinch = null; } else { var r = pts[Object.keys(pts)[0]]; last = { x: r.x, y: r.y }; pinch = null; } }
      stage.addEventListener('pointerup', lepas); stage.addEventListener('pointercancel', lepas);
      window.addEventListener('resize', function () { if (!dlg.open) return; var S = stage.clientWidth; if (!S || S === st.S) return; var f = S / st.S; st.x *= f; st.y *= f; st.base *= f; st.S = S; draw(); });

      btnBatal.addEventListener('click', tutup);
      dlg.addEventListener('cancel', function () { tutup(); });

      btnSimpan.addEventListener('click', function () {
        var k = scale(), out = 512, c = document.createElement('canvas'); c.width = out; c.height = out;
        c.getContext('2d').drawImage(img, -st.x / k, -st.y / k, st.S / k, st.S / k, 0, 0, out, out);
        var data = c.toDataURL('image/png');
        btnSimpan.classList.add('is-loading'); btnSimpan.textContent = 'Menyimpan…';
        fetch('{{ url('myprofile/change_picture') }}', {
          method: 'POST', credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
          body: JSON.stringify({ image: data })
        }).then(function (r) { return r.json().catch(function () { return {}; }).then(function (b) { return [r.ok, b]; }); })
          .then(function (res) {
            btnSimpan.classList.remove('is-loading'); btnSimpan.textContent = 'Simpan foto';
            var ok = res[0] && !(res[1] && (res[1].success === false || res[1].success === 0 || res[1].success === '0'));
            if (ok) {
              tutup(); status.textContent = 'Foto diperbarui.';
              setTimeout(function () { window.location.reload(); }, 900); // muat ulang supaya foto di semua halaman ikut baru
              document.querySelectorAll('#foto-wrap .avatar, .sidebar .me .avatar, .topbar .avatar').forEach(function (a) {
                var x = a.querySelector('img'); if (!x) { x = document.createElement('img'); x.alt = ''; x.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;object-fit:cover'; a.appendChild(x); } x.src = data;
              });
            } else { status.textContent = (res[1] && res[1].message) || 'Foto gagal disimpan. Coba lagi.'; tutup(); }
          }).catch(function () { btnSimpan.classList.remove('is-loading'); btnSimpan.textContent = 'Simpan foto'; status.textContent = 'Koneksi terputus. Coba lagi.'; tutup(); });
      });
    })();
  </script>
  @endif
@endsection
