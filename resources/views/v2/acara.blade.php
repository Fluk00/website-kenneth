@extends('layouts.v2')
@section('title', 'Acara')

@section('content')
  <div class="page-head"><div><h1>Acara</h1><p>Ibadah dan kegiatan gereja.</p></div></div>
  <section class="card">
    @if (count($events))
      <div class="ev-list">
        @foreach ($events as $ev)
          @include('v2._acara', ['ev' => $ev])
        @endforeach
      </div>
    @else
      <div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'calendar'])</span><p>Belum ada acara.</p></div>
    @endif
  </section>
@endsection
