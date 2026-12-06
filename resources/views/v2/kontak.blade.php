@extends('layouts.v2')
@section('title', 'Kontak & bantuan')

@section('content')
  <div class="page-head"><div><h1>Kontak &amp; bantuan</h1><p>Kami siap membantu.</p></div></div>
  <div class="narrow">
    <section class="card">
      <h2 class="card-title">Hubungi kami</h2>
      <div class="set-row"><span class="grow"><span>Email layanan pelanggan</span><b>cc@integrated.church</b></span><a class="btn btn-secondary btn-sm" href="mailto:cc@integrated.church">Kirim email</a></div>
      <div class="set-row"><span class="grow"><span>Pusat bantuan &amp; panduan</span><b>helpdesk.integrated.church</b></span><a class="btn btn-secondary btn-sm" href="https://www.helpdesk.integrated.church" target="_blank" rel="noopener">Buka</a></div>
      <div class="set-row"><span class="grow"><span>Pertanyaan umum</span><b>FAQ inChurch</b></span><a class="btn btn-secondary btn-sm" href="{{ url('myhelp') }}">Lihat</a></div>
    </section>
    <form class="card" id="f-kontak" novalidate>
      <h2 class="card-title">Kirim pesan</h2>
      <div class="field"><label for="ct-topik">Topik</label><div class="control"><select id="ct-topik"><option value="">Pilih topik</option><option>Akun &amp; masuk</option><option>Tagihan &amp; pembayaran</option><option>Data jemaat</option><option>Fitur aplikasi</option><option>Lainnya</option></select></div><span class="err" id="ct-err"></span></div>
      <div class="field"><label for="ct-pesan">Pesan</label><div class="control"><textarea id="ct-pesan" rows="5" placeholder="Ceritakan kendala atau pertanyaan Anda"></textarea></div></div>
      <button class="btn btn-primary btn-lg btn-block" type="submit">Kirim pesan</button>
      <p class="small muted">Tombol ini membuka aplikasi email Anda dengan pesan yang sudah terisi. Balasan dikirim ke email akun Anda, biasanya dalam 1 hari kerja.</p>
    </form>
    <p class="small muted" style="text-align:center">Integrated Charge · Bandung, Jawa Barat</p>
  </div>
  <script>
    (function () {
      var f = document.getElementById('f-kontak'); if (!f) return;
      f.addEventListener('submit', function (e) {
        e.preventDefault();
        var t = document.getElementById('ct-topik').value, m = document.getElementById('ct-pesan').value.trim(), err = document.getElementById('ct-err');
        if (!t) { err.textContent = 'Pilih topik pesan.'; err.style.display = 'block'; return; }
        if (m.length < 10) { err.textContent = 'Tulis pesan minimal 10 karakter.'; err.style.display = 'block'; return; }
        err.textContent = '';
        location.href = 'mailto:cc@integrated.church?subject=' + encodeURIComponent('[inChurch] ' + t + ' — ' + {!! json_encode(trim(Auth::guard('admin')->user()->namemember ?? ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}) + '&body=' + encodeURIComponent(m);
      });
    })();
  </script>
@endsection
