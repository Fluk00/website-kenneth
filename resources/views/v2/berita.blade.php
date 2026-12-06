@extends('layouts.v2')
@section('title', trim((string) ($b->title ?? '')) !== '' ? $b->title : 'Berita')

@php
  $bln = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  $tgl = '';
  $t = substr((string) ($b->createddate ?? ''), 0, 10);
  if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $t, $m) && $t !== '0000-00-00') { $tgl = ((int) $m[3]) . ' ' . $bln[(int) $m[2] - 1] . ' ' . $m[1]; }
  $kat = trim((string) ($b->namenewscategory ?? ''));
  $penulis = trim((string) ($b->authorname ?? ''));
  $ig = ltrim(trim((string) ($b->authorig ?? '')), '@');
  $isi1 = trim((string) ($b->content1 ?? ($b->content ?? '')));
  $isi2 = trim((string) ($b->content2 ?? ''));
  $foto = trim((string) ($b->photonews ?? ''));
  if ($foto !== '' && !preg_match('#^https?://#i', $foto)) { $foto = url($foto); }
@endphp

@section('content')
  <div class="page-head">
    <div><a class="crumb" href="{{ url('beranda') }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Beranda</a></div>
  </div>

  <article class="narrow berita">
    @if ($kat !== '')<span class="br-kat">{{ $kat }}</span>@endif
    <h1 class="br-judul">{{ $b->title }}</h1>
    @if ($tgl !== '' || $penulis !== '')
      <p class="br-meta">
        @if ($penulis !== '')<b>{{ $penulis }}</b>@if ($ig !== '') <span>&#64;{{ $ig }}</span>@endif @endif
        @if ($penulis !== '' && $tgl !== '') · @endif
        @if ($tgl !== ''){{ $tgl }}@endif
      </p>
    @endif

    @if ($isi1 !== '')<div class="br-isi">{!! nl2br(e($isi1)) !!}</div>@endif
    @if ($foto !== '')<img class="br-foto" src="{{ $foto }}" alt="" loading="lazy" onerror="this.remove()">@endif
    @if ($isi2 !== '')<div class="br-isi">{!! nl2br(e($isi2)) !!}</div>@endif
  </article>

  <style>
    .berita { display: flex; flex-direction: column; gap: 14px; }
    .br-kat { align-self: flex-start; font-size: 12px; font-weight: 700; letter-spacing: .02em; padding: 4px 10px; border-radius: 999px; background: var(--brand-soft, #e8f1fb); color: var(--brand, #0b5cab); }
    .br-judul { font-size: 28px; line-height: 1.25; margin: 0; }
    .br-meta { color: var(--ink-soft); font-size: 14px; margin: 0; }
    .br-meta span { color: var(--ink-soft); }
    .br-isi { font-size: 16px; line-height: 1.7; word-break: break-word; }
    .br-foto { width: 100%; max-height: 460px; object-fit: cover; border-radius: 14px; }
    @media (max-width: 760px) { .br-judul { font-size: 23px; } .br-isi { font-size: 15px; } }
  </style>
@endsection
