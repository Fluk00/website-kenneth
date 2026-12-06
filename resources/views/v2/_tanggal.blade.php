@php
  $__b = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  $__h = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
@endphp{{ $__h[$tgl->dayOfWeek] }}, {{ $tgl->day }} {{ $__b[$tgl->month - 1] }} {{ $tgl->year }}
