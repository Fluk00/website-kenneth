@extends('layouts.app')
@section('content')

<!-- Begin page -->
<main class="h-100">

    <!-- Header -->
    <header class="header position-fixed">
        <div class="row">
            <div class="col-auto">
                <a href="{{ url('index') }}" class="btn btn-light">
                    <i class="bi bi-arrow-left"> </i>Home
                </a>
            </div>
            <div class="col align-self-center text-center">
                <h5>Guest Entry</h5>
            </div>
            <div class="col-auto"></div>
        </div>
    </header>
    <!-- Header ends -->

    <div class="main-container container pt-0">

        @if (session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
        <div class="alert alert-danger mb-3">
            @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ url('guest-entry') }}" enctype="multipart/form-data">
            @csrf

            <div class="row mb-3">
                <div class="col">
                    <h6>Welcome! Please fill in your data</h6>
                </div>
            </div>

            <div class="form-group form-floating mb-3">
                <select class="form-control" name="id_organization" id="id_organization">
                    <option value="1">UNDEFINED</option>
                    @foreach ($organizations as $org)
                    @php
                        $oid = $org->id_church ?? ($org->id_organization ?? ($org->id ?? ''));
                        $onm = $org->namechurch ?? ($org->name ?? ($org->organization ?? $oid));
                    @endphp
                    @if ($oid !== '' && $oid != 1)
                    <option value="{{ $oid }}" {{ old('id_organization') == $oid ? 'selected' : '' }}>{{ $onm }}</option>
                    @endif
                    @endforeach
                </select>
                <label for="id_organization">Organization</label>
            </div>

            <div class="form-group form-floating mb-3">
                <input required type="text" class="form-control" name="guestname" id="guestname" placeholder="Name" value="{{ old('guestname') }}">
                <label for="guestname">Guest Name</label>
            </div>

            <div class="form-group form-floating mb-3">
                <input required type="text" class="form-control" name="mobile" id="mobile" placeholder="Mobile phone" value="{{ old('mobile') }}">
                <label for="mobile">Mobile Phone</label>
            </div>

            <div class="form-group form-floating mb-3">
                <input type="text" class="form-control" name="address" id="address" placeholder="Address" value="{{ old('address') }}">
                <label for="address">Address</label>
            </div>

            <div class="form-group form-floating mb-3">
                <input type="text" class="form-control" name="remark" id="remark" placeholder="Remark" value="{{ old('remark') }}">
                <label for="remark">Remark</label>
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Picture (optional)</label>
                <input class="form-control" type="file" name="photo" id="photo" accept="image/*" capture="user">
            </div>

            <div class="row mb-4">
                <div class="col d-grid">
                    <button type="submit" class="btn btn-default btn-lg shadow-sm">SAVE</button>
                </div>
            </div>
        </form>

    </div>
</main>
<!-- Page ends-->

@endsection
