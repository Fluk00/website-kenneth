@extends('layouts.app')



@section('content')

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
        <!-- wallet balance -->
        <!-- offers banner -->

        <div class="row mb-4">

            <div class="col-12">

                <div class="card theme-bg text-center">

                    <div class="card-body">

                        <div class="row">

                            <div class="col align-self-center">

                                <h1>Events & News</h1>

                                <p class="size-12 text-muted">

                                    Events are information about incoming agenda, while news are about event that has happened.

                                </p>

                                <div class="tag border-dashed border-opac">

                                    EVENT & NEWS MANAGEMENT

                                </div>

                            </div>

                            <div class="col-6 align-self-center ps-0">

                                <img src="{{ asset('assets/img/offergraphics.png') }}" alt="" class="mw-100">

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>




        <!-- tabs structure -->
        <ul class="nav nav-pills nav-justified tabs mb-3" id="assetstabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#cards" type="button" role="tab" aria-controls="cards" aria-selected="true" onclick="document.getElementById('statistic_events').style.display = 'flex';document.getElementById('statistic_sector').style.display = 'none';document.getElementById('statistic_pooling').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">EVENT REGULAR</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#eventnonreg" type="button" role="tab" aria-controls="eventnonreg" aria-selected="false" onclick="document.getElementById('statistic_events').style.display = 'none';document.getElementById('statistic_sector').style.display = 'flex';document.getElementById('statistic_pooling').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">EVENT NON REGULAR</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#news" type="button" role="tab" aria-controls="news" aria-selected="false" onclick="document.getElementById('statistic_events').style.display = 'none';document.getElementById('statistic_sector').style.display = 'flex';document.getElementById('statistic_pooling').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">NEWS</button>
            </li>
            <!--
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#pooling"
                        type="button" role="tab" aria-controls="pooling" aria-selected="false"  onclick="document.getElementById('statistic_events').style.display = 'none';document.getElementById('statistic_sector').style.display = 'none';document.getElementById('statistic_pooling').style.display = 'flex';document.getElementById('statistic_compass').style.display = 'none';">POOL</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#compass"
                        type="button" role="tab" aria-controls="compass" aria-selected="false" onclick="document.getElementById('statistic_events').style.display = 'none';document.getElementById('statistic_sector').style.display = 'none';document.getElementById('statistic_pooling').style.display = 'none';document.getElementById('statistic_compass').style.display = 'flex';">COMPS</button>
                </li>
                -->
        </ul>

        <div class="swiper-container ">
            <div class="summayswiper">
                <!-- STATISTIC news  -->
                <div class="swiper-wrapper" id="statistic_sector">
                    <div class="swiper-slide">
                        <a class="statistik_all" id="events-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_sector[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_active" id="events-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_sector[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_inactived" id="events-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_sector[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_used" id="events-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_sector[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_unused" id="events-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_sector[0]->Unused }}</h6>
                                            <p class="text-muted small">Unused</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

            </div>

            <div class="summayswiper">
                <!-- STATISTIC news -->
                <div class="swiper-wrapper" id="statistic_sector" style="display: none;">
                    <div class="swiper-slide">
                        <a class="statistik_all" id="news-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_sector[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_active" id="news-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_sector[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_inactived" id="news-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_sector[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_used" id="news-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_sector[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_unused" id="news-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_sector[0]->Unused }}</h6>
                                            <p class="text-muted small">Unused</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>



            <div class="summayswiper">
                <!-- STATISTIC POOLING -->
                <div class="swiper-wrapper" id="statistic_pooling" style="display: none;">
                    <div class="swiper-slide">
                        <a class="statistik_all" id="pooling-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_pooling[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_active" id="pooling-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_pooling[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_inactived" id="pooling-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_pooling[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_used" id="pooling-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_pooling[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_unused" id="pooling-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_pooling[0]->Unused }}</h6>
                                            <p class="text-muted small">Unused</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

            </div>

            <div class="summayswiper">
                <!-- STATISTIC COMPASS -->
                <div class="swiper-wrapper" id="statistic_compass" style="display: none;">
                    <div class="swiper-slide">
                        <a class="statistik_all" id="wind-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_compass[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_active" id="wind-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_compass[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_inactived" id="wind-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_compass[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_used" id="wind-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_compass[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_unused" id="wind-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_compass[0]->Unused }}</h6>
                                            <p class="text-muted small">Unused</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <div class="tab-content" id="assetstabsContent">
            <div class="tab-pane fade show active" id="cards" role="tabpanel">

                <!-- swiper credit cards -->


                <!-- Transactions -->
                <div class="row mb-3">
                    <div class="col">
                        <h6 class="title">Transactions</h6>
                    </div>
                    <div class="col-auto bg-default">
                        <a href="{{ url('events/add') }}" class="small"><span class="badge bg-primary fw-light">Add Event Regular</span></a>
                        <!-- <a href="#" class="small">Add New</a> -->
                    </div>
                </div>
                <div class="form-group form-floating mb-3 mt-3" id="search1">
                    <input type="text" class="form-control " id="searchevents" placeholder="Search">
                    <label class="form-control-label" for="search">Search eventregular</label>
                    <button type="button" class="text-color-theme tooltip-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <div class="row mb-4">
                    <div class="col-12 px-0">
                        <ul class="list-group list-group-flush bg-none">
                            <div id="tevents">
                                @foreach($eventregular as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('events/detail/'.$item->id_qrcode)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php
                                                    $thumbnail = "";
                                                    $teks = $item->eventregularname;
                                                    // code...
                                                    if ($item->thumbnail == "") {
                                                        // code...
                                                        $teks = explode(",", $teks);

                                                        foreach ($teks as $t) {
                                                            $kata = substr($t, 0, 1);
                                                            $thumbnail .= $kata . " ";
                                                        }
                                                        if (isset($teks[0])) {
                                                            echo substr($teks[0], 0, 1);
                                                        }
                                                        if (isset($teks[1])) {
                                                            echo substr($teks[1], 0, 1);
                                                        }
                                                    } else {
                                                        echo '<img src="' . url($item->thumbnail) . '" alt="">';
                                                    }
                                                    ?>
                                                    <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                </div>
                                            </div>
                                            <div class="col align-self-center ps-0">
                                                <p class="text-color-theme mb-0">{{ $item->eventregularname }}</p>
                                                <p class="text-muted size-12">{{ $item->keterangan }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0 size-12">{{ $item->tanggal }}</p>
                                                <p class="size-12">
                                                    {{ ' Used ' }}
                                                    @if($item->isused == 1)
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                    {{ ' Active ' }}
                                                    @if($item->isactivated == 1)
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                @endforeach
                            </div>

                        </ul>
                    </div>
                </div>

            </div>
            <div class="tab-pane fade" id="eventnonreg" role="tabpanel">


                <!-- Transactions -->
                <div class="row mb-3">
                    <div class="col">
                        <h6 class="title">Transactions</h6>
                    </div>
                    <div class="col-auto bg-default">

                        <a onclick="document.getElementById('newsTambah').style.display = 'block';" class="small"><span class="badge bg-primary fw-light">Add Event Non Regular</span></a>
                        <!-- <a href="#" class="small">Add New</a> -->
                    </div>
                </div>

                <div class="form-group form-floating mb-3 mt-3" id="search2">
                    <input type="text" class="form-control " id="searchnews" name="searchnews" placeholder="Search">
                    <label class="form-control-label" for="search">Search news</label>
                    <button type="button" class="text-color-theme tooltip-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <div class="row mb-4">
                    <div class="col-12 px-0">
                        <ul class="list-group list-group-flush bg-none">
                            <div id="tnews">
                                @foreach($eventnonregular as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('schedule/news/detail/'.$item->id_news)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php
                                                    $thumbnail = "";
                                                    $teks = $item->title;
                                                    if ($item->thumbnail == "") {
                                                        // code...
                                                        $teks = explode(",", $teks);

                                                        foreach ($teks as $t) {
                                                            $kata = substr($t, 0, 1);
                                                            $thumbnail .= $kata . " ";
                                                        }
                                                        if (isset($teks[0])) {
                                                            echo substr($teks[0], 0, 1);
                                                        }
                                                        if (isset($teks[1])) {
                                                            echo substr($teks[1], 0, 1);
                                                        }
                                                    } else {
                                                        echo '<img src="' . url($item->thumbnail) . '" alt="">';
                                                    }
                                                    ?>
                                                    <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                </div>
                                            </div>
                                            <div class="col align-self-center ps-0">
                                                <p class="text-color-theme mb-0">{{ $item->title }}</p>
                                                <p class="text-muted size-12">{{ $item->content1 }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                <p class="size-12">
                                                    {{ ' Used ' }}
                                                    @if($item->isused == 1)
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                    {{ ' Active ' }}
                                                    @if($item->isactivated == 1)
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                @endforeach
                            </div>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="news" role="tabpanel">


                <!-- Transactions -->
                <div class="row mb-3">
                    <div class="col">
                        <h6 class="title">Transactions</h6>
                    </div>
                    <div class="col-auto bg-default">

                        <a onclick="document.getElementById('newsTambah').style.display = 'block';" class="small"><span class="badge bg-primary fw-light">Add News</span></a>
                        <!-- <a href="#" class="small">Add New</a> -->
                    </div>
                </div>

                <div class="form-group form-floating mb-3 mt-3" id="search2">
                    <input type="text" class="form-control " id="searchnews" name="searchnews" placeholder="Search">
                    <label class="form-control-label" for="search">Search news</label>
                    <button type="button" class="text-color-theme tooltip-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <div class="row mb-4">
                    <div class="col-12 px-0">
                        <ul class="list-group list-group-flush bg-none">
                            <div id="tnews">
                                @foreach($news as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('schedule/news/detail/'.$item->id_news)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php
                                                    $thumbnail = "";
                                                    $teks = $item->title;
                                                    if ($item->thumbnail == "") {
                                                        // code...
                                                        $teks = explode(",", $teks);

                                                        foreach ($teks as $t) {
                                                            $kata = substr($t, 0, 1);
                                                            $thumbnail .= $kata . " ";
                                                        }
                                                        if (isset($teks[0])) {
                                                            echo substr($teks[0], 0, 1);
                                                        }
                                                        if (isset($teks[1])) {
                                                            echo substr($teks[1], 0, 1);
                                                        }
                                                    } else {
                                                        echo '<img src="' . url($item->thumbnail) . '" alt="">';
                                                    }
                                                    ?>
                                                    <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                </div>
                                            </div>
                                            <div class="col align-self-center ps-0">
                                                <p class="text-color-theme mb-0">{{ $item->title }}</p>
                                                <p class="text-muted size-12">{{ $item->content1 }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                <p class="size-12">
                                                    {{ ' Used ' }}
                                                    @if($item->isused == 1)
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                    {{ ' Active ' }}
                                                    @if($item->isactivated == 1)
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                @endforeach
                            </div>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- POOLING -->
            <div class="tab-pane fade" id="pooling" role="tabpanel">

                <!-- Transactions -->
                <div class="row mb-3">
                    <div class="col">
                        <h6 class="title">Transactions</h6>
                    </div>
                    <div class="col-auto bg-default">

                        <a onclick="document.getElementById('poolingTambah').style.display = 'block';" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                        <!-- <a href="#" class="small">Add New</a> -->
                    </div>
                </div>
                <div class="row card card-body" id="poolingTambah" style="display: none;">
                    <h5 class="title mb-3">Tambah Data Pooling</h5>
                    <form class="was-validated needs-validation" method="POST" action="{{ route('pooling.store') }}">

                        @csrf

                        <div class="form-group form-floating mb-3 mt-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" required name="namepooling" id="namepooling" placeholder="Name events : ">
                            <label class="form-control-label" for="namepooling">Pooling Name </label>
                            <p id="namepooling1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('poolingname')
                            <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip" data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                <i class="bi bi-info-circle"></i>
                            </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('notepooling') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="notepooling" id="notepooling" placeholder="notepooling">
                            <label class="form-control-label" for="notepooling">Note Pooling </label>
                            <p id="notepooling1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('notepooling')
                            <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip" data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                <i class="bi bi-info-circle"></i>
                            </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating is-valid @error('prefixpooling') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="prefixpooling" id="prefixpooling" placeholder="prefixpooling">
                            <label class="form-control-label" for="prefixpooling">Prefix Pooling </label>
                            <p id="prefixpooling1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('prefixpooling')
                            <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip" data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                <i class="bi bi-info-circle"></i>
                            </button>
                            @enderror
                        </div>
                        <!-- <div class="form-group form-floating is-valid @error('prefixevents') is-invalid @enderror mb-3">
                            <select required name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                                <p id="isactivated1" class="text-danger" style="display: none;">Please fill in this field</p>
                            </select>
                            <label class="form-control-label" for="prefixevents">Status </label>
                            @error('prefixevents')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div> -->

                        <div class="row">
                            <div class="col-6">
                                <button type="button" onclick="savepooling()" class="btn btn-lg btn-default  w-100 mb-2 shadow">Save</button>
                            </div>
                            <div class="col-6">
                                <button type="reset" class="btn btn-lg btn-danger w-100  shadow text-white" onclick="document.getElementById('poolingTambah').style.display = 'none'">Cancel</button>
                            </div>
                        </div>
                        <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                            <div class="toast toast-save-pooling mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
                                <div class="toast-header">
                                    <img src="{{ asset('assets/img/logo_inch.png') }}" width="20px" class="rounded me-2" alt="...">
                                    <strong class="me-auto">PERHATIAN!</strong>
                                    <!-- <small>now</small> -->
                                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                </div>
                                <div class="toast-body">
                                    <div class="row">
                                        <div class="col save">
                                            Apakah Anda yakin ingin menyimpan ini?
                                        </div>
                                        <div class="col-auto align-self-center ps-0">
                                            <button class="btn btn-sm btn-default btn-save" type="submit">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="form-group form-floating mb-3 mt-3" id="search3">
                    <input type="text" class="form-control " id="searchpooling" name="searchPooling" placeholder="Search">
                    <label class="form-control-label" for="search">Search Pooling</label>
                    <button type="button" class="text-color-theme tooltip-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <div class="row mb-4">
                    <div class="col-12 px-0">
                        <ul class="list-group list-group-flush bg-none">
                            <div id="tpooling">
                                @foreach($pooling as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('pooling/detail/'.$item->id_pooling)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php
                                                    $thumbnail = "";
                                                    $teks = $item->namepooling;
                                                    if ($item->thumbnail == "") {
                                                        // code...
                                                        $teks = explode(",", $teks);

                                                        foreach ($teks as $t) {
                                                            $kata = substr($t, 0, 1);
                                                            $thumbnail .= $kata . " ";
                                                        }
                                                        if (isset($teks[0])) {
                                                            echo substr($teks[0], 0, 1);
                                                        }
                                                        if (isset($teks[1])) {
                                                            echo substr($teks[1], 0, 1);
                                                        }
                                                    } else {
                                                        echo '<img src="' . url($item->thumbnail) . '" alt="">';
                                                    }
                                                    ?>
                                                    <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                </div>
                                            </div>
                                            <div class="col align-self-center ps-0">
                                                <p class="text-color-theme mb-0">{{ $item->namepooling }}</p>
                                                <p class="text-muted size-12">{{ $item->notepooling }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                <p class="size-12">
                                                    {{ ' Used ' }}
                                                    @if($item->isused == 1)
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                    {{ ' Active ' }}
                                                    @if($item->isactivated == 1)
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                @endforeach
                            </div>

                        </ul>
                    </div>
                </div>

            </div>

            <div class="tab-pane fade" id="compass" role="tabpanel">

                <!-- Transactions -->
                <div class="row mb-3">
                    <div class="col">
                        <h6 class="title">Transactions</h6>
                    </div>
                </div>
                <div class="form-group form-floating mb-3 mt-3" id="search">
                    <input type="text" class="form-control " id="searchcompass" name="searchcompass" placeholder="Search">
                    <label class="form-control-label" for="search">Search Compass</label>
                    <button type="button" class="text-color-theme tooltip-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <div class="row mb-4">
                    <div class="col-12 px-0">
                        <ul class="list-group list-group-flush bg-none">
                            <div id="twind">
                                @foreach($compass as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('compass/detail/'.$item->id_wind)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php
                                                    $thumbnail = "";
                                                    $teks = $item->namewind;
                                                    if ($item->thumbnail == "") {
                                                        // code...
                                                        $teks = explode(",", $teks);

                                                        foreach ($teks as $t) {
                                                            $kata = substr($t, 0, 1);
                                                            $thumbnail .= $kata . " ";
                                                        }
                                                        if (isset($teks[0])) {
                                                            echo substr($teks[0], 0, 1);
                                                        }
                                                        if (isset($teks[1])) {
                                                            echo substr($teks[1], 0, 1);
                                                        }
                                                    } else {
                                                        echo '<img src="' . url($item->thumbnail) . '" alt="">';
                                                    }
                                                    ?>
                                                    <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                </div>
                                            </div>
                                            <div class="col align-self-center ps-0">
                                                <p class="text-color-theme mb-0">{{ $item->namewind }}</p>
                                                <p class="text-muted size-12">{{ $item->notewind }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                <p class="size-12">
                                                    {{ ' Used ' }}
                                                    @if($item->isused == 1)
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                    {{ ' Active ' }}
                                                    @if($item->isactivated == 1)
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                @endforeach
                            </div>

                        </ul>
                    </div>
                </div>

            </div>

        </div>

    </div>
    <!-- main page content ends -->


</main>


@endsection


@section('script')
<script type="text/javascript">
    // $( document ).ready(function() {
    // function statistik_all(data){
    //     console.log(data)
    //     $.ajax({
    //         type : 'get',
    //         url : '{{ url("filter_statistik") }}',
    //         data:{'filter':$value},
    //         success:function(tampil){
    //         var table = "#t".data;
    //         $(table).html(tampil);
    //     }
    // }
    // })

    $(document).on('click', '.statistik_all', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[0])
        var tfilter = filter[0];
        $.ajax({
            type: 'get',
            url: '{{ url("filter_statistik") }}',
            data: {
                'filter': tfilter,
                'data': 'all'
            },
            success: function(tampil) {

                var table = "#t" + tfilter;
                console.log(table);
                $(table).html(tampil);
            }
        })
        // $('#confirmModal').modal('show');
    });

    $(document).on('click', '.statistik_active', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[0])
        var tfilter = filter[0];
        $.ajax({
            type: 'get',
            url: '{{ url("filter_statistik") }}',
            data: {
                'filter': tfilter,
                'data': 'active'
            },
            success: function(tampil) {

                var table = "#t" + tfilter;
                console.log(table);
                $(table).html(tampil);
            }
        })
        // $('#confirmModal').modal('show');
    });

    $(document).on('click', '.statistik_inactived', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[0])
        var tfilter = filter[0];
        $.ajax({
            type: 'get',
            url: '{{ url("filter_statistik") }}',
            data: {
                'filter': tfilter,
                'data': 'inactived'
            },
            success: function(tampil) {

                var table = "#t" + tfilter;
                console.log(table);
                $(table).html(tampil);
            }
        })
        // $('#confirmModal').modal('show');
    });

    $(document).on('click', '.statistik_used', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[0])
        var tfilter = filter[0];
        $.ajax({
            type: 'get',
            url: '{{ url("filter_statistik") }}',
            data: {
                'filter': tfilter,
                'data': 'used'
            },
            success: function(tampil) {

                var table = "#t" + tfilter;
                console.log(table);
                $(table).html(tampil);
            }
        })
        // $('#confirmModal').modal('show');
    });

    $(document).on('click', '.statistik_unused', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[0])
        var tfilter = filter[0];
        $.ajax({
            type: 'get',
            url: '{{ url("filter_statistik") }}',
            data: {
                'filter': tfilter,
                'data': 'unused'
            },
            success: function(tampil) {

                var table = "#t" + tfilter;
                console.log(table);
                $(table).html(tampil);
            }
        })
        // $('#confirmModal').modal('show');
    });

    $('#searchnews').on('keyup', function() {
        // console.log('ok')
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("schedule/news/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#tnews').html(data);
            }
        });
    })
    $('#searchevents').on('keyup', function() {
        // console.log('ok')
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("events/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#tevents').html(data);
            }
        });
    })
    $('#searchpooling').on('keyup', function() {
        // console.log('ok')
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("pooling/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#tpooling').html(data);
            }
        });
    })

    $('#searchcompass').on('keyup', function() {
        // console.log('ok')
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("compass/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#twind').html(data);
            }
        });
    })

    function saveevents() {
        // console.log('ok')
        if ($('#eventregularname').val().length == 0) {
            $("#eventregularname1").css("display", "");
        } else if ($('#noteevents').val().length == 0) {
            $("#noteevents1").css("display", "");
        } else if ($('#prefixevents').val().length == 0) {
            $("#prefixevents1").css("display", "");
        } else {
            $('.toast-save-events').toast('show');
            $(".save").show();
        }
    }

    function savenews() {
        // console.log('ok')
        if ($('#namenews').val().length == 0) {
            $("#namenews1").css("display", "");
        } else if ($('#notenews').val().length == 0) {
            $("#notenews1").css("display", "");
        } else if ($('#prefixnews').val().length == 0) {
            $("#prefixnews1").css("display", "");
        } else {
            $('.toast-save-news').toast('show');
            $(".save").show();
        }
    }

    function savepooling() {
        // console.log('ok')
        if ($('#namepooling').val().length == 0) {
            $("#namepooling1").css("display", "");
        } else if ($('#notepooling').val().length == 0) {
            $("#notepooling1").css("display", "");
        } else if ($('#prefixpooling').val().length == 0) {
            $("#prefixpooling1").css("display", "");
        } else {
            $('.toast-save-pooling').toast('show');
            $(".save").show();
        }
    }


    // $( document ).ready(function() {
    //     console.log('ok')
    //     $.ajax({
    //         type : 'get',
    //         url : '{{ url("news/search") }}',
    //         data:{'search':'no'},
    //         success:function(data){
    //         $('#tnews').html(data);
    //     }
    // })
</script>
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'csrftoken': '{{ csrf_token() }}'
        }
    });
</script>

@endsection