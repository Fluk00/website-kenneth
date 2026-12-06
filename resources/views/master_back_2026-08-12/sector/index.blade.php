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
                    <div class="logo-small">
                        <img src="assets/img/logo_inch.png" alt="">
                        <h5 style="font-family: 'Roboto';font-weight: normal;"><b>in</b>Church</h5>
                    </div>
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

                                    <h1>Region, Sector, Pool & Compass</h1>

                                    <p class="size-12 text-muted">

                                        Use these grouping-option configuration to determine groups of your church member. You may group all your member freely into various grouping options: region, sector, pool, compass or apply multiple option simultaneously.

                                    </p>

                                    <div class="tag border-dashed border-opac">

                                        MASTER CONFIGURATION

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

            <div class="row">
                <div class="col-12 px-0">
                    <div class="swiper-container summayswiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="card shadow-sm mb-4 alert-primary">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                    <i class="bi bi-clock"></i>
                                                </div>
                                            </div>
                                            <div class="col px-0">
                                                <h6 class="mb-0">{{ $statistic_sector[0]->All }}</h6>
                                                <p class="text-muted small">All</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card shadow-sm mb-4 alert-warning">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                    <i class="bi bi-cpu"></i>
                                                </div>
                                            </div>
                                            <div class="col px-0">
                                                <h6 class="mb-0">{{ $statistic_sector[0]->Active }}</h6>
                                                <p class="text-muted small">Active</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card shadow-sm mb-4 alert-success">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                    <i class="bi bi-folder"></i>
                                                </div>
                                            </div>
                                            <div class="col px-0">
                                                <h6 class="mb-0">{{ $statistic_sector[0]->Inactive }}</h6>
                                                <p class="text-muted small">Inactive</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card shadow-sm mb-4 alert-danger">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-40 bg-danger text-white rounded-circle">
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
                            </div>
                            <div class="swiper-slide">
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>




            <!-- Dark mode switch -->

            <!-- <div class="row mb-4">

                <div class="col-12">

                    <div class="card shadow-sm">

                        <div class="card-body">

                            <div class="form-check form-switch">

                                <input class="form-check-input" type="checkbox" id="darkmodeswitch">

                                <label class="form-check-label text-muted px-2 " for="darkmodeswitch">Activate Dark

                                    Mode</label>

                            </div>

                        </div>

                    </div>

                </div>

            </div> -->
            <!-- <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-auto">
                            <figure class="avatar avatar-44 rounded-10">
                                <img src="assets/img/user1.jpg" alt="">
                            </figure>
                        </div>
                        <div class="col px-0 align-self-center">
                            <p class="mb-0 text-color-theme">Maxartkiller</p>
                            <p class="text-muted size-12">New York City, US</p>
                        </div>
                        <div class="col-auto">
                            <a href="addmoney.html" class="btn btn-44 btn-light shadow-sm">
                                <i class="bi bi-plus-circle"></i>
                            </a>
                            <a href="withdraw.html" class="btn btn-44 btn-default shadow-sm ms-1">
                                <i class="bi bi-arrow-down-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card theme-bg text-white border-0 text-center">
                    <div class="card-body">
                        <h1 class="display-1 my-2">100.00</h1>
                        <p class="text-muted mb-2">Wallet Balance in USD</p>
                    </div>
                </div>
            </div> -->

            <!-- summary -->
            <!--
            <div class="row mb-3">
                <div class="col-6 col-md-4">
                    <div class="card shadow-sm mb-2">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto px-0">
                                    <div class="avatar avatar-40 bg-warning text-white shadow-sm rounded-10-end">
                                        <i class="bi bi-star"></i>
                                    </div>
                                </div>
                                <div class="col">
                                    <p class="text-muted size-12 mb-0">Bonus Points</p>
                                    <p>48546 pts</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="card shadow-sm mb-2">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto px-0">
                                    <div class="avatar avatar-40 bg-success text-white shadow-sm rounded-10-end">
                                        <i class="bi bi-cash-stack"></i>
                                    </div>
                                </div>
                                <div class="col">
                                    <p class="text-muted size-12 mb-0">Cashback</p>
                                    <p>15 USD</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            -->

            <!-- tabs structure -->
            <ul class="nav nav-pills nav-justified tabs mb-3" id="assetstabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#cards"
                        type="button" role="tab" aria-controls="cards" aria-selected="true">REGN</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#sector"
                        type="button" role="tab" aria-controls="sector" aria-selected="false">SECT</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#currency"
                        type="button" role="tab" aria-controls="currency" aria-selected="false">POOL</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#currency"
                        type="button" role="tab" aria-controls="currency" aria-selected="false">COMPS</button>
                </li>
            </ul>
            
            <div class="tab-content" id="assetstabsContent">
                <div class="tab-pane fade show active" id="cards" role="tabpanel" >
                    <!-- swiper credit cards -->
                    
                    <!--
                    <div class="row mb-3">
                        <div class="col-12 px-0">
                            <div class="swiper-container cardswiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="card dark-bg">
                                            <div class="card-body">
                                                <div class="row mb-3">
                                                    <div class="col-auto align-self-center">
                                                        <img src="assets/img/masterocard.png" alt="">
                                                    </div>
                                                    <div class="col align-self-center text-end">
                                                        <p class="small">
                                                            <span class="text-uppercase size-10">Validity</span><br>
                                                            <span class="text-muted">06/25</span>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <h4 class="fw-normal mb-2">
                                                            56040.00
                                                            <span class="small text-muted">USD</span>
                                                        </h4>
                                                        <p class="mb-0 text-muted size-12">10141 0021 0001 0154</p>
                                                        <p class="text-muted size-12">Debit Card</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="card theme-radial-gradient border-0">
                                            <div class="card-body">
                                                <div class="row mb-3">
                                                    <div class="col-auto align-self-center">
                                                        <i class="bi bi-wallet2"></i> Wallet
                                                    </div>
                                                    <div class="col align-self-center text-end">
                                                        <p class="small">
                                                            <span class="text-uppercase size-10">Validity</span><br>
                                                            <span class="text-muted">Unlimited</span>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <h4 class="fw-normal mb-2">
                                                            100.00
                                                            <span class="small text-muted">USD</span>
                                                        </h4>
                                                        <p class="mb-0 text-muted size-12">10141 0021 0001 0154</p>
                                                        <p class="text-muted size-12">Debit Card</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row mb-3">
                                                    <div class="col-auto align-self-center">
                                                        <img src="assets/img/masterocard.png" alt="">
                                                    </div>
                                                    <div class="col align-self-center text-end">
                                                        <p class="small">
                                                            <span class="text-uppercase size-10">Validity</span><br>
                                                            <span class="text-muted">09/24</span>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <h4 class="fw-normal mb-2">
                                                            150540.00
                                                            <span class="small text-muted">USD</span>
                                                        </h4>
                                                        <p class="mb-0 text-muted size-12">10141 0021 0001 0154</p>
                                                        <p class="text-muted size-12">Debit Card</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    -->

                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>                        
                        <div class="col-auto bg-default"> 
                            <a onclick="document.getElementById('cardTambah').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div>
                    </div>
                    <div class="row card card-body" id="cardTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data Area</h5>
                        <form class="was-validated needs-validation" novalidate method="POST" action="{{ route('area.store') }}">

                        @csrf

                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" name="namearea" id="namearea" placeholder="Name Area : ">
                            <label class="form-control-label" for="namearea">Name Area </label>
                            @error('namearea')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('notearea') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " name="notearea"  id="notearea" placeholder="notearea">
                            <label class="form-control-label" for="notearea">Note Area </label>
                            @error('notearea')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('prefixarea') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " name="prefixarea"  id="prefixarea" placeholder="prefixarea">
                            <label class="form-control-label" for="prefixarea">Prefix Area </label>
                            @error('prefixarea')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-lg btn-default  w-100 mb-2 shadow">Simpan</button>
                        <button type="reset" class="btn btn-lg btn-danger w-100  shadow">Cencel</button>

                    </form>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                @foreach($area as $d)
                                <li class="list-group-item">
                                    <a href="{{ url('area/detail/'.$d->id_area)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php 
                                                        $thumbnail = "";
                                                        $teks = $d->namearea;
                                                        $teks = explode(",", $teks);

                                                        foreach($teks as $t){
                                                            $kata = substr($t,0,1);
                                                            $thumbnail .= $kata." ";
                                                        }
                                                        if (isset($teks[0])) {
                                                            echo substr($teks[0],0,1);
                                                        }
                                                        if (isset($teks[1])) {
                                                            echo substr($teks[1],0,1);
                                                        }
                                                    ?>
                                                    <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                </div>
                                            </div>
                                            <div class="col align-self-center ps-0">
                                                <p class="text-color-theme mb-0">{{ $d->namearea }}</p>
                                                <p class="text-muted size-12">{{ $d->notearea }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0">{{ $d->createddate }}</p>
                                                <p class="text-muted size-12">@if($d->isactivated == 1) {{ 'Active' }} @endif</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                @endforeach
                                
                            </ul>
                        </div>
                    </div>

                </div>

                <div class="tab-pane fade show active" id="sector" role="tabpanel" >
                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>                        
                        <div class="col-auto bg-default"> 
                            
                            <a onclick="document.getElementById('sectorTambah').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div>
                    </div>
                    <div class="row card card-body" id="sectorTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data Sector</h5>
                        <form class="was-validated needs-validation" novalidate method="POST" action="{{ route('sector.store') }}">

                        @csrf

                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" name="sectorname" id="sectorname" placeholder="Name Area : ">
                            <label class="form-control-label" for="sectorname">Sector Name </label>
                            @error('sectorname')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('notesector') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " name="notesector"  id="notesector" placeholder="notesector">
                            <label class="form-control-label" for="notesector">Note Sector </label>
                            @error('notesector')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('prefixarea') is-invalid @enderror mb-3">
                            <select name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <label class="form-control-label" for="prefixarea">Status </label>
                            @error('prefixarea')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-lg btn-default  w-100 mb-2 shadow">Simpan</button>
                        <button type="reset" class="btn btn-lg btn-danger w-100  shadow">Cencel</button>

                    </form>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                @foreach($sector as $s)
                                <li class="list-group-item">
                                    <a href="{{ url('sector/detail/'.$s->id_sector)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php 
                                                        $thumbnail = "";
                                                        $teks = $s->namesector;
                                                        $teks = explode(",", $teks);

                                                        foreach($teks as $t){
                                                            $kata = substr($t,0,1);
                                                            $thumbnail .= $kata." ";
                                                        }
                                                        if (isset($teks[0])) {
                                                            echo substr($teks[0],0,1);
                                                        }
                                                        if (isset($teks[1])) {
                                                            echo substr($teks[1],0,1);
                                                        }
                                                    ?>
                                                    <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                </div>
                                            </div>
                                            <div class="col align-self-center ps-0">
                                                <p class="text-color-theme mb-0">{{ $s->namesector }}</p>
                                                <p class="text-muted size-12">{{ $s->notesector }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0">{{ $s->createddate }}</p>
                                                <p class="text-muted size-12">@if($s->isactivated == 1) {{ 'Active' }} @endif</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                @endforeach
                                
                            </ul>
                        </div>
                    </div>

                </div>


                <div class="tab-pane fade" id="currency" role="tabpanel" aria-labelledby="currency-tab">
                    <div class="row">
                        <div class="col-12 col-md-6 align-self-center">
                            <div class="chartdoughnut mb-4">
                                <div class="datadisplay text-center shadow">
                                    <h1 class="fw-normal">15.56k</h1>
                                    <p class="text-muted">Expense</p>
                                </div>
                                <canvas id="doughnutchart"></canvas>
                            </div>
                        </div>
                    </div>
                        
                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Currencies</h6>
                        </div>                        
                        <div class="col-auto">
                            <a href="" class="small">Add Currency</a>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-50 shadow rounded-10 bg-warning text-white">
                                                <span class="vm d-inline-block">$</span>
                                            </div>
                                        </div>
                                        <div class="col align-self-center ps-0">
                                            <p class="text-color-theme mb-0">US Dollar</p>
                                            <p class="text-muted size-12">USD</p>
                                        </div>
                                        <div class="col align-self-center text-end">
                                            <p class="mb-0 fw-bold">25485.00</p>
                                            <p class="text-muted size-12 text-success">2.4 EUR (0.15%)</p>
                                        </div>
                                    </div>
                                </li>

                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-50 shadow rounded-10 bg-success text-white">
                                                <span class="vm d-inline-block">O</span>
                                            </div>
                                        </div>
                                        <div class="col align-self-center ps-0">
                                            <p class="text-color-theme mb-0">Other</p>
                                            <p class="text-muted size-12">DGC, DRC, FIT</p>
                                        </div>
                                        <div class="col align-self-center text-end">
                                            <p class="mb-0 fw-bold">1001.36</p>
                                            <p class="text-muted size-12 text-success">1.65 USD (0.10%)</p>
                                        </div>
                                    </div>
                                </li>

                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-50 shadow rounded-10">
                                                <img src="assets/img/company6.png" alt="">
                                            </div>
                                        </div>
                                        <div class="col align-self-center ps-0">
                                            <p class="text-color-theme mb-0">BitCoin</p>
                                            <p class="text-muted size-12">BTC</p>
                                        </div>
                                        <div class="col align-self-center text-end">
                                            <p class="mb-0 fw-bold">150.00</p>
                                            <p class="text-muted size-12 text-danger">1.65 USD (0.08%)</p>
                                        </div>
                                    </div>
                                </li>

                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-50 shadow rounded-10">
                                                <img src="assets/img/company7.jpg" alt="">
                                            </div>
                                        </div>
                                        <div class="col align-self-center ps-0">
                                            <p class="text-color-theme mb-0">Etherium</p>
                                            <p class="text-muted size-12">ETH</p>
                                        </div>
                                        <div class="col align-self-center text-end">
                                            <p class="mb-0 fw-bold">146.00</p>
                                            <p class="text-muted size-12 text-success">2.65 USD (0.16%)</p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- main page content ends -->


    </main>
    
    
    @endsection