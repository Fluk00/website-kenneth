@extends('emails.billing.layout')
@section('isi')
<h3 style="margin-top:0;">Invoice {{ $number }} terbit</h3>
<table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;">
  <tr><td>Harga paket</td><td align="right">Rp{{ number_format($base, 0, ',', '.') }}</td></tr>
  <tr><td>Kelebihan jemaat</td><td align="right">Rp{{ number_format($overage, 0, ',', '.') }}</td></tr>
  <tr style="border-top:1px solid #ddd;font-weight:bold;"><td>Total</td><td align="right">Rp{{ number_format($total, 0, ',', '.') }}</td></tr>
</table>
<p>Mohon dibayar hari ini. Jika pembayaran belum terverifikasi dalam 1 hari, akun masuk mode hanya-baca (data tetap aman).</p>
<p><a href="{{ $pay_url }}" style="display:inline-block;background:#1f3a5f;color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none;">Bayar sekarang</a></p>
@endsection
