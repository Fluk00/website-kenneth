@extends('emails.billing.layout')
@section('isi')
<h3 style="margin-top:0;">Akses dibatasi: mode hanya-baca</h3>
<p>Pembayaran invoice <b>{{ $number }}</b> belum terverifikasi, jadi akun gereja Anda sekarang hanya bisa dibaca.</p>
<ul>
  <li>Data Anda aman dan disimpan 6 bulan.</li>
  <li>Anda tetap bisa melihat data dan mengunduh ekspor.</li>
  <li>Akses penuh kembali otomatis setelah pembayaran terverifikasi.</li>
</ul>
<p><a href="{{ url('/billing') }}">Buka halaman Tagihan</a></p>
@endsection
