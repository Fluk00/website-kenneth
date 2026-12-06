@extends('emails.billing.layout')
@section('isi')
<h3 style="margin-top:0;">Masa percobaan berakhir {{ $days_left }} hari lagi</h3>
<p>Terima kasih sudah mencoba inChurch. Masa percobaan gereja Anda berakhir pada <b>{{ $trial_end }}</b>.</p>
<p>Tidak ada biaya sebelum tanggal itu. Setelah itu, periode berbayar pertama dimulai dan tagihan terbit di akhir periode (bayar setelah pakai).</p>
<p>Pilih atau ganti paket kapan saja di halaman Tagihan: <a href="{{ url('/billing') }}">{{ url('/billing') }}</a></p>
@endsection
