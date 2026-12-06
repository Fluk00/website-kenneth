@extends('layouts.v2')
@section('title', 'Scan QR')

@section('content')
  <div class="page-head"><div><h1>Scan QR</h1><p>Scan QR acara untuk mencatat kehadiran.</p></div></div>
  <div class="narrow">
    <section class="card" id="qr-mulai">
      <div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'qr'])</span>
        <p>Arahkan kamera ke QR Code. Kode terbaca otomatis saat gambarnya tajam.</p>
      </div>
      <button class="btn btn-primary btn-lg btn-block" type="button" id="qr-nyala">Nyalakan kamera</button>
      <p class="small muted" style="text-align:center">Browser akan meminta izin memakai kamera. Pilih Izinkan.</p>
    </section>

    <section class="card" id="qr-kamera" hidden>
      <div id="reader" class="qr-reader"></div>
      <button class="btn btn-secondary btn-block" type="button" id="qr-stop">Batal</button>
    </section>

    <section class="card" id="qr-konfirmasi" hidden>
      <h2 class="card-title">Kirim data scan?</h2>
      <p id="qr-info" class="muted"></p>
      <div style="display:flex;gap:8px;flex-wrap:wrap"><button class="btn btn-primary" type="button" id="qr-kirim">Ya, kirim</button><button class="btn btn-secondary" type="button" id="qr-batal">Batal</button></div>
    </section>

    <section class="card" id="qr-hasil" hidden>
      <div class="empty"><span class="ib" id="qr-hasil-ikon">@include('v2._ic', ['icn' => 'check'])</span><p id="qr-hasil-teks"></p></div>
      <button class="btn btn-primary btn-block" type="button" id="qr-lagi">Scan lagi</button>
    </section>
  </div>

  <script src="{{ asset('assets/js/html5-qrcode.min.js') }}"></script>
  <script>
    (function () {
      var $ = function (id) { return document.getElementById(id); };
      var token = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
      var scanner = null, idqr = '';

      function tampil(id) { ['qr-mulai', 'qr-kamera', 'qr-konfirmasi', 'qr-hasil'].forEach(function (k) { $(k).hidden = (k !== id); }); }
      function hasil(ok, teks) { $('qr-hasil-teks').textContent = teks; $('qr-hasil').classList.toggle('tone-soft', ok); tampil('qr-hasil'); }
      function stop() { if (scanner) { var s = scanner; scanner = null; s.stop().catch(function () {}); } }

      function kirim() {
        $('qr-kirim').disabled = true;
        var body = new URLSearchParams(); body.append('_token', token); body.append('id_qr', idqr);
        fetch('{{ url('scan-qr') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, body: body, credentials: 'same-origin' })
          .then(function (r) { return r.json(); })
          .then(function (res) { hasil(!!(res && res.status), res && res.status ? 'Kehadiran tercatat. Terima kasih!' : 'Gagal menyimpan scan. Silakan coba lagi.'); })
          .catch(function () { hasil(false, 'Gagal terhubung ke server. Periksa internet lalu coba lagi.'); })
          .then(function () { $('qr-kirim').disabled = false; });
      }

      function terbaca(teks) {
        stop();
        var p = String(teks).split('#');
        if (p.length < 2) {
          if (/^https?:\/\//i.test(teks)) { hasil(false, 'QR ini berisi link, bukan QR acara: ' + teks); }
          else { hasil(false, 'QR ini bukan QR acara inChurch.'); }
          return;
        }
        idqr = p[0];
        if (p[5] === '1') {
          $('qr-info').textContent = [p[1], p[2], p[3]].filter(Boolean).join(', ') + (p[4] ? ' · ' + p[4] : '');
          tampil('qr-konfirmasi');
        } else {
          kirim();
        }
      }

      $('qr-nyala').addEventListener('click', function () {
        if (typeof Html5Qrcode === 'undefined') { hasil(false, 'Pemindai QR gagal dimuat. Muat ulang halaman.'); return; }
        tampil('qr-kamera');
        scanner = new Html5Qrcode('reader');
        scanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: { width: 240, height: 240 } }, terbaca)
          .catch(function () { scanner = null; hasil(false, 'Kamera tidak bisa dibuka. Pastikan izin kamera diberikan, lalu coba lagi.'); });
      });
      $('qr-stop').addEventListener('click', function () { stop(); tampil('qr-mulai'); });
      $('qr-kirim').addEventListener('click', kirim);
      $('qr-batal').addEventListener('click', function () { tampil('qr-mulai'); });
      $('qr-lagi').addEventListener('click', function () { tampil('qr-mulai'); $('qr-nyala').click(); });
    })();
  </script>
@endsection
