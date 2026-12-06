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

                                <h1>Events & Personnel</h1>

                                <p class="size-12 text-muted">

                                    Events are information about incoming agenda, while eventreg are about event that has happened.

                                </p>

                                <div class="tag border-dashed border-opac">

                                    SCHEDULES MANAGEMENT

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
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#eventreg" type="button" role="tab" aria-controls="eventreg" aria-selected="true" onclick="document.getElementById('statistic_events').style.display = 'flex';document.getElementById('statistic_eventreg').style.display = 'none';document.getElementById('statistic_eventsnonreg').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">Events Regular</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#eventsnonreg" type="button" role="tab" aria-controls="eventsnonreg" aria-selected="false" onclick="document.getElementById('statistic_events').style.display = 'none';document.getElementById('statistic_eventreg').style.display = 'none';document.getElementById('statistic_eventsnonreg').style.display = 'flex';document.getElementById('statistic_compass').style.display = 'none';">Events Non Regular</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#personnel" type="button" role="tab" aria-controls="personnel" aria-selected="false" onclick="document.getElementById('statistic_events').style.display = 'none';document.getElementById('statistic_eventreg').style.display = 'flex';document.getElementById('statistic_eventsnonreg').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">Personnels</button>
            </li>
        </ul>

        <div class="swiper-container ">

            <div class="summayswiper">
                <!-- STATISTIC eventreg  -->
                <div class="swiper-wrapper" id="statistic_eventreg">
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
                                            <h6 class="mb-0">{{ $statistic_eventreg[0]->All }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_eventreg[0]->Active }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_eventreg[0]->Inactive }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_eventreg[0]->Used }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_eventreg[0]->Unused }}</h6>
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
                <!-- STATISTIC eventreg -->
                <div class="swiper-wrapper" id="statistic_eventreg" style="display: none;">
                    <div class="swiper-slide">
                        <a class="statistik_all" id="eventreg-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_eventreg[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_active" id="eventreg-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_eventreg[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_inactived" id="eventreg-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_eventreg[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_used" id="eventreg-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_eventreg[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_unused" id="eventreg-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_eventreg[0]->Unused }}</h6>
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
                <!-- STATISTIC personnel -->
                <div class="swiper-wrapper" id="statistic_eventsnonreg" style="display: none;">
                    <div class="swiper-slide">
                        <a class="statistik_all" id="personnel-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_eventsnonreg[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_active" id="personnel-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_eventsnonreg[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_inactived" id="personnel-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_eventsnonreg[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_used" id="personnel-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_eventsnonreg[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="statistik_unused" id="personnel-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_eventsnonreg[0]->Unused }}</h6>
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

        <div class="tab-content">
            <div class="tab-pane fade" id="eventsnonreg" role="tabpanel">

                <!-- swiper credit cards -->


                <!-- Transactions -->
                <div class="row mb-3">
                    <div class="col">
                        <h6 class="title">Transactions</h6>
                    </div>
                    <div class="col-auto bg-default">
                        <a href="{{ url('schedule/personnels/eventnonreg/add') }}" class="small"><span class="badge bg-primary fw-light">Add Personnel</span></a>
                    </div>
                </div>
                <div class="form-group form-floating mb-3 mt-3" id="search1">
                    <input type="text" class="form-control " id="searcheventnonreg" placeholder="Search">
                    <label class="form-control-label" for="search">Search Event Non Regular</label>
                    <button type="button" class="text-color-theme tooltip-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <div class="row mb-4">
                    <div class="col-12 px-0">
                        <ul class="list-group list-group-flush bg-none">
                            <div id="tevents">
                                @foreach($eventsnonreg as $item)
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                <?php
                                                $thumbnail = "";
                                                $teks = $item->nameeventnonregular;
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
                                            <a href="{{ url('schedule/personnels/eventnonreg/detail/'.$item->id_eventnonregular)}}">
                                                <p class="text-color-theme mb-0">{{ $item->nameeventnonregular }}</p>
                                                <p class="text-muted size-12">{{ $item->description }}</p>
                                            </a>
                                        </div>
                                        <div class="col align-self-top text-end">
                                            <p class="mb-0 size-12">{{ $item->datefrom }}</p>
                                            <p class="size-12">
                                                <?php if ($item->ishaspersonnel == 0) : ?>
                                                    <span class="avatar avatar-40 rounded icon detail_user" id="eventnonreg-0" style="color:#E74C3C;border: 1px solid #E74C3C;border-radius: 99em !important;margin: 2px;"><i style="" class="bi bi-person"></i></span>
                                                <?php else : ?>
                                                    <span class="avatar avatar-40 rounded icon detail_user" id="eventnonreg-{{ $item->id_eventnonregular }}" style="color:#3ac79b;border: 1px solid #3ac79b;border-radius: 99em !important;margin: 2px;"><i style="" class="bi bi-person"></i></span>
                                                <?php endif ?>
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
                                    <!-- </a> -->
                                </li>
                                @endforeach
                            </div>

                        </ul>
                    </div>
                </div>

            </div>

            <div class="tab-pane fade show active" id="eventreg" role="tabpanel">


                <!-- Transactions -->
                <div class="row mb-3">
                    <div class="col">
                        <h6 class="title">Transactions</h6>
                    </div>
                    <div class="col-auto bg-default">

                        <a href="{{ url('schedule/personnels/eventreg/add') }}" class="small"><span class="badge bg-primary fw-light">Add Personnel</span></a>
                        <!-- <a href="#" class="small">Add New</a> -->
                    </div>
                </div>

                <div class="form-group form-floating mb-3 mt-3">
                    <input type="text" class="form-control " id="searcheventreg" name="searcheventreg" placeholder="Search">
                    <label class="form-control-label" for="search">Search Event Regular</label>
                    <button type="button" class="text-color-theme tooltip-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <div class="row mb-4">
                    <div class="col-12 px-0">
                        <ul class="list-group list-group-flush bg-none">
                            <div id="teventreg">
                                @foreach($eventreg as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('schedule/personnels/eventreg/detail/'.$item->id_qrcode)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php
                                                    $thumbnail = "";
                                                    $teks = $item->eventregularname;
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
                                                <!-- <a href="{{ url('schedule/personnels/detail/'.$item->id_qrcode)}}"> -->
                                                <p class="text-color-theme mb-0">{{ $item->eventregularname }}</p>
                                                <p class="text-muted size-12">{{ $item->keterangan }}</p>
                                                <!-- </a> -->
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0 size-12">{{ $item->tanggal }}</p>
                                                <p class="size-12">
                                                    <?php if ($item->insideoroutside == 0) : ?>
                                                        <span class="avatar avatar-40 rounded icon detail_user" id="eventreg-0" style="color:#E74C3C;border: 1px solid #E74C3C;border-radius: 99em !important;margin: 2px;"><i style="" class="bi bi-person"></i></span>
                                                    <?php else : ?>
                                                        <span class="avatar avatar-40 rounded icon detail_user" id="eventreg-{{ $item->id_eventregular }}" style="color:#3ac79b;border: 1px solid #3ac79b;border-radius: 99em !important;margin: 2px;"><i style="" class="bi bi-person"></i></span>
                                                    <?php endif ?>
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

            <!-- personnel -->
            <div class="tab-pane fade " id="personnel" role="tabpanel">

                <!-- Transactions -->
                <div class="row mb-3">
                    <div class="col">
                        <h6 class="title">Transactions</h6>
                    </div>
                    <div class="col-auto bg-default">

                        <a href="{{ url('schedule/personnels/add') }}" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                        <!-- <a href="#" class="small">Add New</a> -->
                    </div>
                </div>
                <div class="form-group form-floating mb-3 mt-3" id="search3">
                    <input type="text" class="form-control " id="searchpersonnel" name="searchpersonnel" placeholder="Search">
                    <label class="form-control-label" for="search">Search personnel</label>
                    <button type="button" class="text-color-theme tooltip-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <div class="row mb-4">
                    <div class="col-12 px-0">
                        <ul class="list-group list-group-flush bg-none">
                            <div id="tpersonnel">
                                @foreach($personnel as $item)
                                <li class="list-group-item">
                                    <a class="personnel_detail" id="personnel-{{ $item->id_eventregularrolemember }}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php
                                                    $thumbnail = "";
                                                    $teks = $item->namemember;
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
                                                <p class="text-color-theme mb-0">{{ $item->namemember }}</p>
                                                <p class="text-muted size-12">{{ $item->nameeventregular }}</p>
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

    <div class="modal fade" id="modal_detail" role="dialog">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h4 class="modal-title">User List</h4>

                </div>

                <div class="modal-body">

                    <div class="row mb-4">
                        <div class="col-12">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="user_list_data"></div>
                            </ul>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6" id="button-modal"></div>
                        <div class="col-md-6">
                            <button type="button" class="text-white btn btn-danger w-100 shadow btn-lg" onclick="$('#modal_detail').modal('hide')">Tutup</button>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="modal_personnel" role="dialog">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h4 class="modal-title">User List</h4>

                </div>

                <div class="modal-body">

                    <div class="row mb-4">
                        <div class="col-12">
                            <div id="tampil_detail_personnel"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6" id="button-modal"></div>
                        <div class="col-md-6">
                            <button type="button" class="text-white btn btn-danger w-100 shadow btn-lg" onclick="$('#modal_personnel').modal('hide')">Tutup</button>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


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

    $(document).on('click', '.detail_user', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[1])
        var tfilter = filter[1];
        var link = filter[0];
        if (tfilter == 0) {
            $('#user_list_data').html("<h5>Pengaturan Personnel Belum Di lakukan</h5>");
            $('#modal_detail').modal('show');
        } else {
            $.ajax({
                type: 'get',
                url: '{{ url("schedule/personnels/user_list") }}',
                data: {
                    'filter': tfilter
                },
                success: function(tampil) {

                    if (link == "eventreg") {
                        $('#button-modal').html('<a href="{{ url("schedule/personnels/eventreg/edit/") }}' + '/' + tfilter + '" class="btn btn-default w-100 shadow btn-lg">Edit</a>');
                    } else {
                        $('#button-modal').html('<a href="{{ url("schedule/personnels/eventnonreg/edit/") }}' + '/' + tfilter + '" class="btn btn-default w-100 shadow btn-lg">Edit</a>');
                    }
                    $('#user_list_data').html(tampil);
                    $('#modal_detail').modal('show');
                }
            })
        }
        // $('#confirmModal').modal('show');
    });

    $(document).on('click', '.personnel_detail', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[1])
        var tfilter = filter[1];
        var link = filter[0];
        // console.log(filter);
        if (tfilter == 0) {
            // $('#personnel_data').html("<h5>Pengaturan Personnel Belum Di lakukan</h5>");
            $('#modal_personnel').modal('show');
        } else {
            $.ajax({
                type: 'get',
                url: '{{ url("schedule/personnels/personnel_modal") }}',
                data: {
                    'filter': tfilter
                },
                success: function(tampil) {

                    $('#tampil_detail_personnel').html(tampil);
                    $('#modal_personnel').modal('show');
                }
            })
        }
        // $('#confirmModal').modal('show');
    });


    $('#searcheventreg').on('keyup', function() {
        // console.log('ok')
        // alert('Please');
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("schedule/personnels/eventreg/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#teventreg').html(data);
            }
        });
    })
    $('#searcheventnonreg').on('keyup', function() {
        // console.log('ok')
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("schedule/personnels/eventnonreg/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#tevents').html(data);
            }
        });
    })
    $('#searchpersonnel').on('keyup', function() {
        // console.log('ok')
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("schedule/personnels/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#tpersonnel').html(data);
            }
        });
    })
</script>
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'csrftoken': '{{ csrf_token() }}'
        }
    });
    $(document).ready(function() {
                function openmodal(id) {
                    $value = id;
                    $.ajax({
                            type: 'get',
                            url: '{{ url("schedule/personnels/user_list") }}',
                            data: {
                                'search': $value
                            },
                            success: function(data) {

                            })
                    }
                });
</script>

@endsection