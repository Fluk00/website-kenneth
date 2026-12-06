@extends('layouts.v2')
@section('title', 'Riwayat & pelayanan')

{{-- /myprofile (tampilan baru): pendidikan, pekerjaan, keahlian, pelayanan, komisi. Tambah & ubah lewat satu dialog. --}}
@php
  $aksiTambah = ['education' => 'myprofile/education/add', 'occupation' => 'myprofile/occupation/add', 'expertise' => 'myprofile/expertise/add', 'ministry' => 'myprofile/ministry/add', 'commission' => 'myprofile/commission/add'];
  $aksiUbah = ['education' => 'myprofile/education/store', 'occupation' => 'myprofile/occupation', 'expertise' => 'myprofile/expertise', 'ministry' => 'myprofile/ministry', 'commission' => 'myprofile/commission'];
  $tahunIni = (int) date('Y');
  // Data untuk dialog (diisi lewat JS); semua nilai di-escape oleh json_encode
  $dataJs = [];
  foreach ($bagian as $kode => $b) {
    $dataJs[$kode] = ['judul' => $b['judul'], 'tambah' => url($aksiTambah[$kode]), 'ubah' => url($aksiUbah[$kode]), 'item' => (object) array_combine(array_column($b['item'], 'id'), array_column($b['item'], 'nilai'))];
  }
@endphp

@section('content')
  <div class="page-head">
    <div><a class="crumb" href="{{ url('profil/ubah') }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Ubah profil</a><h1>Riwayat & pelayanan</h1>
      <p>Pendidikan, pekerjaan, keahlian, pelayanan, dan komisi Anda.</p></div>
  </div>

  <div class="narrow">
    @if (session('ok'))<div class="alert alert-ok" role="status">@include('v2._ic', ['icn' => 'check', 'isz' => 18]){{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error" role="alert">{{ $errors->first() }}</div>@endif

    @foreach ($bagian as $kode => $b)
      <section class="card" id="{{ $kode }}">
        <div class="rw-head">
          <h2 class="card-title"><span class="ib sm tone-blue">@include('v2._ic', ['icn' => $b['ikon'], 'isz' => 16])</span>{{ $b['judul'] }}</h2>
          <button type="button" class="btn btn-secondary btn-sm" data-tambah="{{ $kode }}">@include('v2._ic', ['icn' => 'plus', 'isz' => 16])Tambah</button>
        </div>
        @if (empty($b['item']))
          <p class="small muted">Belum ada data {{ strtolower($b['judul']) }}.</p>
        @else
          <ul class="rw-list">
            @foreach ($b['item'] as $it)
              <li>
                <div class="grow">
                  <b>{{ $it['judul'] }}</b>
                  @if ($it['sub'] !== '')<span>{{ $it['sub'] }}</span>@endif
                  @if ($it['periode'] !== '')<span class="rw-per">{{ $it['periode'] }}</span>@endif
                </div>
                <button type="button" class="btn btn-ghost btn-sm" data-ubah="{{ $kode }}" data-id="{{ $it['id'] }}" aria-label="Ubah {{ $it['judul'] }}">Ubah</button>
                <form method="POST" action="{{ url('myprofile/riwayat/hapus') }}" class="rw-hapus" data-nama="{{ $it['judul'] }}">
                  @csrf
                  <input type="hidden" name="jenis" value="{{ $kode }}"><input type="hidden" name="id_baris" value="{{ $it['id'] }}">
                  <button type="submit" class="icon-btn" aria-label="Hapus {{ $it['judul'] }}" title="Hapus">@include('v2._ic', ['icn' => 'trash', 'isz' => 18])</button>
                </form>
              </li>
            @endforeach
          </ul>
        @endif
      </section>
    @endforeach
  </div>

  {{-- Satu dialog per jenis (kolomnya berbeda); judul & aksi form diganti saat tambah/ubah --}}
  @foreach ($bagian as $kode => $b)
    <dialog class="rw-dlg" id="dlg-{{ $kode }}" aria-labelledby="dlg-{{ $kode }}-judul">
      <form method="POST" class="rw-card" data-jenis="{{ $kode }}" novalidate>
        @csrf
        <input type="hidden" name="id_baris" value="">
        <input type="hidden" name="_jenis" value="{{ $kode }}">
        <h2 class="card-title" id="dlg-{{ $kode }}-judul">{{ $b['judul'] }}</h2>
        @foreach ($b['kolom'] as [$nm, $lbl, $jn, $wajib])
          @if ($jn === 'check')
            <label class="check"><input type="checkbox" name="{{ $nm }}" value="1">{{ $lbl }}</label>
          @else
            <div class="field">
              <label for="{{ $kode }}-{{ $nm }}">{{ $lbl }}@if(!$wajib) <span class="opt">(opsional)</span>@endif</label>
              <div class="control">
                @if ($jn === 'select')
                  <select id="{{ $kode }}-{{ $nm }}" name="{{ $nm }}" @if($wajib) required @endif>
                    <option value="">Pilih {{ strtolower($lbl) }}</option>
                    @foreach ($b['opsi'] as $ov => $ol)<option value="{{ $ov }}">{{ $ol }}</option>@endforeach
                  </select>
                @elseif ($jn === 'tahun')
                  <input id="{{ $kode }}-{{ $nm }}" name="{{ $nm }}" type="number" inputmode="numeric" min="1900" max="{{ $tahunIni + 1 }}" placeholder="mis. {{ $tahunIni - 5 }}">
                @else
                  <input id="{{ $kode }}-{{ $nm }}" name="{{ $nm }}" type="text" maxlength="200" @if($wajib) required @endif>
                @endif
              </div>
            </div>
          @endif
        @endforeach
        <div class="rw-act">
          <button type="button" class="btn btn-secondary" data-tutup>Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </dialog>
  @endforeach

  <style>
    .rw-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .rw-head .card-title { display: flex; align-items: center; gap: 10px; margin: 0; }
    .rw-list { list-style: none; margin: 4px 0 0; padding: 0; display: flex; flex-direction: column; }
    .rw-list li { display: flex; align-items: center; gap: 6px; padding: 12px 0; border-top: 1px solid var(--line-soft, #eef0f4); }
    .rw-list li:first-child { border-top: 0; }
    .rw-list .grow { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
    .rw-list .grow span { font-size: 13px; color: var(--ink-soft); }
    .rw-list .rw-per { color: var(--ink-muted) !important; }
    .rw-hapus { margin: 0; }
    .rw-hapus .icon-btn:hover { color: #b42318; }
    .rw-dlg { border: 0; padding: 0; margin: auto; background: transparent; max-width: 100vw; max-height: 100vh; }
    .rw-dlg::backdrop { background: rgba(0, 20, 40, .55); }
    .rw-card { background: var(--surface, #fff); border-radius: 18px; padding: 22px; width: min(92vw, 460px); max-height: 90vh; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; }
    .rw-act { display: flex; justify-content: flex-end; gap: 10px; margin-top: 4px; }
    .control select { appearance: auto; }
  </style>

  <script>
  (function () {
    var DATA = {!! json_encode($dataJs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!};
    function buka(jenis, id) {
      var dlg = document.getElementById('dlg-' + jenis); if (!dlg) return;
      var f = dlg.querySelector('form'), d = DATA[jenis], nilai = id ? (d.item[id] || {}) : {};
      f.reset();
      f.action = id ? d.ubah : d.tambah;
      f.querySelector('[name=id_baris]').value = id || '';
      dlg.querySelector('.card-title').textContent = (id ? 'Ubah ' : 'Tambah ') + d.judul.toLowerCase();
      f.querySelectorAll('input,select').forEach(function (el) {
        if (!el.name || el.type === 'hidden') return;
        if (el.type === 'checkbox') el.checked = nilai[el.name] === '1';
        else el.value = nilai[el.name] || '';
      });
      f.querySelectorAll('.err.js').forEach(function (m) { m.remove(); });
      if (dlg.showModal) dlg.showModal(); else dlg.setAttribute('open', '');
      var first = f.querySelector('select,input:not([type=hidden])'); if (first) first.focus();
    }
    document.querySelectorAll('[data-tambah]').forEach(function (b) { b.addEventListener('click', function () { buka(b.dataset.tambah, ''); }); });
    document.querySelectorAll('[data-ubah]').forEach(function (b) { b.addEventListener('click', function () { buka(b.dataset.ubah, b.dataset.id); }); });
    document.querySelectorAll('.rw-dlg').forEach(function (dlg) {
      dlg.querySelector('[data-tutup]').addEventListener('click', function () { dlg.close ? dlg.close() : dlg.removeAttribute('open'); });
      dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
      var f = dlg.querySelector('form');
      f.addEventListener('submit', function (e) {
        var kosong = null;
        f.querySelectorAll('[required]').forEach(function (el) {
          var box = el.closest('.field'), m = box && box.querySelector('.err.js');
          if (!el.value.trim()) { if (!kosong) kosong = el; if (box && !m) { m = document.createElement('span'); m.className = 'err js'; m.textContent = 'Wajib diisi.'; box.appendChild(m); } }
          else if (m) m.remove();
        });
        if (kosong) { e.preventDefault(); kosong.focus(); return; }
        var s = f.querySelector('[type=submit]'); s.disabled = true; s.textContent = 'Menyimpan…';
      });
    });
    document.querySelectorAll('.rw-hapus').forEach(function (f) {
      f.addEventListener('submit', function (e) {
        // Konfirmasi lewat dialog bawaan halaman, bukan window.confirm
        if (f.dataset.ok === '1') return;
        e.preventDefault();
        var b = f.querySelector('button');
        var konf = document.createElement('span');
        konf.className = 'rw-konf';
        konf.innerHTML = '<button type="button" class="btn btn-secondary btn-sm">Batal</button> <button type="button" class="btn btn-sm" style="background:#b42318;color:#fff">Hapus</button>';
        b.hidden = true; f.appendChild(konf);
        konf.children[0].onclick = function () { konf.remove(); b.hidden = false; };
        konf.children[1].onclick = function () { f.dataset.ok = '1'; f.submit(); };
      });
    });
    // Setelah validasi gagal: buka lagi dialog yang tadi diisi, dengan isian sebelumnya
    @if (old('_jenis') && $errors->any())
      (function () {
        var jenis = {!! json_encode((string) old('_jenis'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}, lama = {!! json_encode(array_diff_key((array) old(), ['_token' => 1]), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!};
        buka(jenis, lama.id_baris || '');
        var f = document.querySelector('#dlg-' + jenis + ' form');
        Object.keys(lama).forEach(function (k) { var el = f.querySelector('[name="' + k + '"]'); if (el && el.type !== 'hidden') { if (el.type === 'checkbox') el.checked = lama[k] === '1'; else el.value = lama[k]; } });
        if (lama.id_baris) f.action = DATA[jenis].ubah;
      })();
    @endif
  })();
  </script>
@endsection
