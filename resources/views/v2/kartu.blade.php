@extends('layouts.v2')
@section('title', 'Kartu anggota')

@php
  $g = function ($k2) use ($k) { $v = $k ? trim((string) ($k->$k2 ?? '')) : ''; return preg_match('/^UNDE?FINE?D+$/i', $v) ? '' : $v; };
  $gereja = '';
  foreach (['namechurch', 'churchname', 'nameorganization', 'organization'] as $__c) { if ($g($__c) !== '') { $gereja = $g($__c); break; } }
@endphp

@section('content')
  <div class="page-head no-print">
    <div><a class="crumb" href="{{ url('profil') }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Profil saya</a><h1>Kartu anggota</h1></div>
  </div>

  @if (!$k)
    <div class="card"><div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'card'])</span><p>Data kartu anggota belum tersedia.</p></div></div>
  @else
  <div class="narrow">
    <div class="idc" id="kartu">
      <div class="idc-top">
        <span class="idc-brand"><img src="{{ asset('assets/v2/logo-inch.png') }}" alt="" width="22" height="24">@include('v2._brand')</span>
        <span class="idc-tag">Kartu anggota</span>
      </div>
      <div class="idc-body">
        <span class="idc-foto">@include('v2._foto', ['src' => $g('photomember'), 'nama' => $g('namemember'), 'ukuran' => 'xl'])</span>
        <div class="idc-info">
          <b class="idc-nama">{{ $g('namemember') ?: '—' }}</b>
          @if ($gereja !== '')<span class="idc-gereja">{{ $gereja }}</span>@endif
          <dl>
            @if ($g('numbermember') !== '')<div><dt>No. anggota</dt><dd>{{ $g('numbermember') }}</dd></div>@endif
            @if ($g('membership') !== '')<div><dt>Keanggotaan</dt><dd>{{ $g('membership') }}</dd></div>@endif
            @if ($g('status') !== '')<div><dt>Status</dt><dd>{{ $g('status') }}</dd></div>@endif
          </dl>
        </div>
        @if ($qr !== '')<div class="idc-qr" aria-label="Kode QR anggota">{!! $qr !!}</div>@endif
      </div>
    </div>

    <div class="idc-act no-print">
      <button type="button" class="btn btn-primary" onclick="window.print()">@include('v2._ic', ['icn' => 'download', 'isz' => 18])Cetak / simpan PDF</button>
      <a class="btn btn-secondary" href="{{ url('profil/ubah') }}#foto">Ganti foto</a>
    </div>
    <p class="small muted no-print">Tunjukkan kartu ini saat diminta petugas gereja. Data kartu mengikuti profil Anda; hubungi admin gereja bila nomor anggota atau status belum sesuai.</p>
  </div>
  @endif

  <style>
    .idc { position: relative; overflow: hidden; border-radius: 20px; padding: 20px; color: #fff; background: linear-gradient(140deg, #001f3d 0%, #0b3a66 60%, #14629b 100%); box-shadow: 0 12px 30px rgba(0, 31, 61, .25); aspect-ratio: 1.586 / 1; max-width: 460px; display: flex; flex-direction: column; justify-content: space-between; gap: 14px; }
    .idc::after { content: ""; position: absolute; right: -60px; top: -60px; width: 220px; height: 220px; border-radius: 50%; background: rgba(255,255,255,.07); pointer-events: none; }
    .idc-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; position: relative; z-index: 1; }
    .idc-brand { display: inline-flex; align-items: center; gap: 8px; font-family: Manrope, Inter, sans-serif; font-weight: 800; font-size: 17px; }
    .idc-tag { font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; background: rgba(255,255,255,.14); padding: 5px 10px; border-radius: 999px; }
    .idc-body { display: flex; align-items: center; gap: 16px; position: relative; z-index: 1; }
    .idc-foto .avatar { width: 84px; height: 84px; font-size: 28px; border: 3px solid rgba(255,255,255,.85); background: #14629b; }
    .idc-info { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 4px; }
    .idc-nama { font-family: Manrope, Inter, sans-serif; font-size: 20px; font-weight: 800; line-height: 1.2; overflow-wrap: anywhere; }
    .idc-gereja { font-size: 13px; color: rgba(255,255,255,.8); }
    .idc dl { display: flex; flex-wrap: wrap; gap: 6px 16px; margin-top: 6px; }
    .idc dt { font-size: 10.5px; text-transform: uppercase; letter-spacing: .05em; color: rgba(255,255,255,.65); }
    .idc dd { font-size: 14px; font-weight: 700; margin: 0; overflow-wrap: anywhere; }
    .idc-qr { background: #fff; border-radius: 12px; padding: 8px; line-height: 0; flex-shrink: 0; }
    .idc-qr svg { width: 92px; height: 92px; display: block; }
    .idc-act { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 16px; }
    @media (max-width: 480px) {
      .idc { aspect-ratio: auto; padding: 16px; }
      .idc-body { gap: 12px; }
      .idc-foto .avatar { width: 64px; height: 64px; font-size: 22px; }
      .idc-nama { font-size: 17px; }
      .idc dl { gap: 4px 12px; }
      .idc dd { font-size: 13px; }
      .idc-qr { padding: 6px; border-radius: 10px; }
      .idc-qr svg { width: 64px; height: 64px; }
    }
    @media print {
      .sidebar, .topbar, .bottom-nav, .no-print { display: none !important; }
      @page { size: A4; margin: 10mm; }
      html, body { height: auto !important; min-height: 0 !important; }
      .shell { display: block !important; min-height: 0 !important; }
      body, .main, .content { background: #fff !important; padding: 0 !important; margin: 0 !important; min-height: 0 !important; height: auto !important; }
      .idc { break-inside: avoid; page-break-inside: avoid; }
      .idc ~ *, .page-head, .crumb { display: none !important; }
      .idc { width: 85.6mm; height: 54mm; aspect-ratio: auto; padding: 4mm; border-radius: 3mm; box-shadow: none; -webkit-print-color-adjust: exact; print-color-adjust: exact; margin: 0 auto; }
      .idc-top { gap: 2mm; } .idc-brand { font-size: 10pt; } .idc-tag { font-size: 6pt; padding: 1mm 2mm; }
      .idc-body { gap: 3mm; }
      .idc-foto .avatar { width: 15mm; height: 15mm; font-size: 12pt; border-width: 2px; }
      .idc-nama { font-size: 11pt; } .idc-gereja { font-size: 7pt; }
      .idc dl { gap: 1mm 3mm; margin-top: 1mm; } .idc dt { font-size: 5.5pt; } .idc dd { font-size: 8pt; }
      .idc-qr { padding: 1.5mm; border-radius: 2mm; } .idc-qr svg { width: 15mm; height: 15mm; }
    }
  </style>
@endsection
