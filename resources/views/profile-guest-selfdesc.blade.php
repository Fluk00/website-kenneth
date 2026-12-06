@extends('layouts.app')
@section('content')

<!-- Begin page -->
<main class="h-100">

    <!-- Header -->
    <header class="header position-fixed">
        <div class="row">
            <div class="col-auto">
                <a href="{{ url('profile-guest/' . $id_guest) }}" class="btn btn-light">
                    <i class="bi bi-arrow-left"> </i>Cancel
                </a>
            </div>
            <div class="col align-self-center text-center">
                <h5>Self Description Information</h5>
            </div>
            <div class="col-auto">
                <a href="notifications.html" target="_self" class="btn btn-light btn-44">
                    <i class="bi bi-bell"></i>
                    <span class="count-indicator"></span>
                </a>
            </div>
        </div>
    </header>
    <!-- Header ends -->

    <!-- main page content -->
    <div class="main-container container pt-0">

        @foreach ($data as $item)
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="row">
                    <div class="col-auto">
                        <figure class="avatar avatar-60 rounded-10">
                            <img src="{{ '../../' . $item->photoguest }}" alt="pict">
                        </figure>
                    </div>
                    <div class="col align-self-center">
                        <h3 class="col px-0 align-self-center text-color-theme">{{ $item->nameguest }}</h3>
                        <p class="text-muted size-12">{{ $item->phone }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        @php
            $row = $desc[0] ?? null;
            $isi = '';
            if ($row) {
                foreach (['description', 'selfdescription', 'self_description', 'desc', 'noteguest'] as $col) {
                    if (isset($row->$col) && $row->$col !== '') { $isi = $row->$col; break; }
                }
            }
        @endphp

        <form method="POST" action="{{ url('profile-guest/self_desc/' . $id_guest) }}">
            @csrf
            <div class="row mb-3">
                <div class="col">
                    <h6>Self Description Info</h6>
                </div>
            </div>

            <div class="form-group form-floating mb-4">
                <textarea class="form-control" name="description" id="description" placeholder="Description" style="height: 200px">{{ $isi }}</textarea>
                <label for="description">Description</label>
            </div>

            <div class="row mb-4">
                <div class="col d-grid">
                    <button type="submit" class="btn btn-default btn-lg shadow-sm">SAVE</button>
                </div>
                <div class="col d-grid">
                    <a href="{{ url('profile-guest/self_desc/delete/' . $id_guest) }}" class="btn btn-danger btn-lg shadow-sm text-white" onclick="return confirm('Hapus description ini?')">DELETE</a>
                </div>
            </div>
        </form>

    </div>
    <!-- main page content ends -->

</main>
<!-- Page ends-->

@endsection
