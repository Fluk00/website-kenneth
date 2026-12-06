@extends('emails.billing.layout')
@section('isi')
<h3 style="margin-top:0;">Pembayaran diterima</h3>
<p>Terima kasih. Invoice <b>{{ $number }}</b> sebesar Rp{{ number_format($total, 0, ',', '.') }} sudah lunas dan periode berikutnya aktif.</p>
<p>Periode berjalan sampai <b>{{ $period_end }}</b>.</p>
@endsection
