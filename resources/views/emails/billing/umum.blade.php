@extends('emails.billing.layout')
@section('isi')
<h3 style="margin-top:0;">{{ $subject }}</h3>
<p>{{ $body }}</p>
@endsection
