@extends('layouts.v2')
@section('title', 'Formulir tamu')
{{-- /guest-entry (pengurus mencatat tamu dari perangkat gereja), tampilan baru 4 Des 2026. Variabel dari GuestController@guestentry: $organizations --}}
@section('content')
  <div class="page-head">
    <div><a class="crumb" href="{{ url('guest') }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Tamu</a><h1>Formulir tamu</h1><p>Isi data tamu yang datang hari ini.</p></div>
  </div>
  <div class="narrow">
    <section class="card">
      @include('v2._form_tamu', ['aksiForm' => url('guest-entry')])
    </section>
  </div>
@endsection
