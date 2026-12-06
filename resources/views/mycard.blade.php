@extends('layouts.app')



@section('content')

<!-- Begin page -->
<main class="h-100">

    <!-- Header -->
    <header class="header position-fixed">
        <div class="row">
            <div class="col-auto">
                <a href="javascript:void(0)" target="_self" class="btn btn-light btn-44 menu-btn">
                    <i class="bi bi-list"></i>
                </a>
            </div>
            <div class="col align-self-center text-center">
                @include('layouts.logo')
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
    <div class="main-container container">

        <!-- Blogs -->

        <div class="row">
            <div class="col-12 col-md-6 col-lg-4">
                <a href="blog-details.html" class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="shadow-sm rounded-10 mb-3">
                                    <img src="{{ './public/img/profile/' . $data[0]->photomember }}" alt="gambar" style="width: 100%">
                                </div>
                            </div>
                            <div class="col align-self-center">
                                <p class="text-color-theme mb-1">{{ $data[0]->namemember }}</p>
                                <p class="text-muted small">{{ $data[0]->numbermember.' '.$data[0]->membership.' '.$data[0]->status }}</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="blog-details.html" class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="h-190 shadow-sm rounded-10 coverimg mb-3">
                                    <img src="assets/img/news1.jpg" alt="">
                                </div>
                            </div>
                            <div class="col align-self-center">
                                <p class="text-color-theme mb-1">Passport</p>
                                <p class="text-muted small">Get $10 instant as reward while your friend or invited
                                    member join FiMobile</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="blog-details.html" class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="h-190 shadow-sm rounded-10 coverimg mb-3">
                                    <img src="{{ './public/img/profile/' . $data[0]->photomember }}" alt="">
                                </div>
                            </div>
                            <div class="col align-self-center">
                                <p class="text-color-theme mb-1">Walmart news latest picks</p>
                                <p class="text-muted small">Get $10 instant as reward while your friend or invited
                                    member join FiMobile</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col d-grid">
                <a href="{{ url('cetak_card1') }}" target="_blank" class="btn btn-primary btn-lg shadow-sm">PRINT ID CARD 1!!!!</a>
            </div>
            <div class="col d-grid">
                <a href="{{ url('cetak_card1') }}" target="_blank" class="btn btn-primary btn-lg shadow-sm">PRINT ID CARD 2</a>
            </div>
        </div>


    </div>
    <!-- main page content ends -->


</main>
<!-- Page ends-->

@endsection