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

                                    <h1>Country, blood, Pool & Compass</h1>

                                    <p class="size-12 text-muted">

                                        Use these grouping-option configuration to determine groups of your church member. You may group all your member freely into various grouping options: country, blood, pool, compass or apply multiple option simultaneously.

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
           

            

            <!-- tabs structure -->
            <ul class="nav nav-pills nav-justified tabs mb-3" id="assetstabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#cards"
                        type="button" role="tab" aria-controls="cards" aria-selected="true" onclick="document.getElementById('statistic_country').style.display = 'flex';document.getElementById('statistic_blood').style.display = 'none';document.getElementById('statistic_blood').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">COUNTRY</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#blood"
                        type="button" role="tab" aria-controls="blood" aria-selected="false"  onclick="document.getElementById('statistic_country').style.display = 'none';document.getElementById('statistic_blood').style.display = 'flex';document.getElementById('statistic_blood').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">blood</button>
                </li>
            </ul>

            <div class="swiper-container ">
                <div class="summayswiper">
                <!-- STATISTIC blood  -->
                    <div class="swiper-wrapper" id="statistic_country">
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
                                            <h6 class="mb-0">{{ $statistic_country[0] }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_country[0]->Active }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_country[0]->Inactive }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_country[0]->Used }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_country[0]->Unused }}</h6>
                                            <p class="text-muted small">Unused</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="summayswiper">
                <!-- STATISTIC blood -->
                    <div class="swiper-wrapper" id="statistic_blood" style="display: none;">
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
                                            <h6 class="mb-0">{{ $statistic_blood[0]->All }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_blood[0]->Active }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_blood[0]->Inactive }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_blood[0]->Used }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_blood[0]->Unused }}</h6>
                                            <p class="text-muted small">Unused</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
            
            <div class="tab-content" id="assetstabsContent">
                <div class="tab-pane fade show active" id="cards" role="tabpanel" >
                    
                    <!-- swiper credit cards -->
                    

                    <!-- Transactions -->
                    
                    <div class="form-group form-floating mb-3">
                        <input type="text" class="form-control " id="searchcountry" placeholder="Search">
                        <label class="form-control-label" for="search">Search country</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tcountry">
                                @foreach($country as $d)
                                <li class="list-group-item">
                                    <a href="{{ url('country/detail/'.$d->id_country)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php 
                                                        $thumbnail = "";
                                                        $teks = $d->namecountry;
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
                                                <p class="text-color-theme mb-0">{{ $d->namecountry }}</p>
                                                <p class="text-muted size-12">{{ $d->notecountry }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0">{{ $d->createddate }}</p>
                                                <p class="text-muted size-12">@if($d->isactivated == 1) {{ 'Active' }} @endif</p>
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

                <div class="tab-pane fade" id="blood" role="tabpanel">
                    

                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>                        
                        <div class="col-auto bg-default"> 
                            
                            <a onclick="document.getElementById('bloodTambah').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div>
                    </div>
                    <div class="row card card-body" id="bloodTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data blood</h5>
                        <form class="was-validated needs-validation" novalidate method="POST" action="">

                        @csrf

                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" name="nameblood" id="nameblood" placeholder="Name country : ">
                            <label class="form-control-label" for="nameblood">blood Name </label>
                            @error('bloodname')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('noteblood') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " name="noteblood"  id="noteblood" placeholder="noteblood">
                            <label class="form-control-label" for="noteblood">Note blood </label>
                            @error('noteblood')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating is-valid @error('prefixblood') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " name="prefixblood"  id="prefixblood" placeholder="prefixblood">
                            <label class="form-control-label" for="prefixblood">Prefix blood </label>
                            @error('prefixblood')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <!-- <div class="form-group form-floating is-valid @error('prefixcountry') is-invalid @enderror mb-3">
                            <select name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <label class="form-control-label" for="prefixcountry">Status </label>
                            @error('prefixcountry')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div> -->

                        <button type="submit" class="btn btn-lg btn-default  w-100 mb-2 shadow">Simpan</button>
                        <button type="reset" class="btn btn-lg btn-danger w-100  shadow" onclick="document.getElementById('bloodTambah').style.display = 'none'">Cancel</button>

                    </form>
                    </div>
                    <div class="form-group form-floating mb-3">
                        <input type="text" class="form-control " id="searchblood" name="searchblood" placeholder="Search">
                        <label class="form-control-label" for="search">Search blood</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tbody">
                                    @foreach($blood as $s)
                                    <li class="list-group-item">
                                        <a href="{{ url('country/detail/'.$s->id_sector)}}">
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
                                </div>
                                
                            </ul>
                        </div>
                    </div>

                </div>

                <!-- blood -->
                <div class="tab-pane fade" id="blood" role="tabpanel" >
                    
                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>                        
                        <div class="col-auto bg-default"> 
                            
                            <a onclick="document.getElementById('bloodTambah').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div>
                    </div>
                    <div class="row card card-body" id="bloodTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data blood</h5>
                        <form class="was-validated needs-validation" novalidate method="POST" action="{{ route('blood.store') }}">

                        @csrf

                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" name="nameblood" id="nameblood" placeholder="Name country : ">
                            <label class="form-control-label" for="nameblood">blood Name </label>
                            @error('bloodname')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('noteblood') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " name="noteblood"  id="noteblood" placeholder="noteblood">
                            <label class="form-control-label" for="noteblood">Note blood </label>
                            @error('noteblood')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating is-valid @error('prefixblood') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " name="prefixblood"  id="prefixblood" placeholder="prefixblood">
                            <label class="form-control-label" for="prefixblood">Prefix blood </label>
                            @error('prefixblood')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <!-- <div class="form-group form-floating is-valid @error('prefixcountry') is-invalid @enderror mb-3">
                            <select name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <label class="form-control-label" for="prefixcountry">Status </label>
                            @error('prefixcountry')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div> -->

                        <button type="submit" class="btn btn-lg btn-default  w-100 mb-2 shadow">Simpan</button>
                        <button type="reset" class="btn btn-lg btn-danger w-100  shadow" onclick="document.getElementById('bloodTambah').style.display = 'none'">Cancel</button>

                    </form>
                    </div>
                    <div class="form-group form-floating mb-3">
                        <input type="text" class="form-control " id="searchblood" name="searchblood" placeholder="Search">
                        <label class="form-control-label" for="search">Search blood</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tblood">
                                    @foreach($blood as $p)
                                    <li class="list-group-item">
                                        <a href="{{ url('blood/detail/'.$p->id_blood)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $p->nameblood;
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
                                                    <p class="text-color-theme mb-0">{{ $p->nameblood }}</p>
                                                    <p class="text-muted size-12">{{ $p->noteblood }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="mb-0">{{ $p->createddate }}</p>
                                                    <p class="text-muted size-12">@if($p->isactivated == 1) {{ 'Active' }} @endif</p>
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

                <div class="tab-pane fade" id="compass" role="tabpanel" >
                    
                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>    
                    </div>
                    <div class="form-group form-floating mb-3">
                        <input type="text" class="form-control " id="searchcompass" name="searchcompass" placeholder="Search">
                        <label class="form-control-label" for="search">Search Compass</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tcompass">
                                    @foreach($compass as $c)
                                    <li class="list-group-item">
                                        <a href="{{ url('compass/detail/'.$c->id_wind)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $c->namewind;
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
                                                    <p class="text-color-theme mb-0">{{ $c->namewind }}</p>
                                                    <p class="text-muted size-12">{{ $c->notewind }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="mb-0">{{ $c->createddate }}</p>
                                                    <p class="text-muted size-12">@if($c->isactivated == 1) {{ 'Active' }} @endif</p>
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


    @section('script')
        <script type="text/javascript">
            $('#searchblood').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("blood/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tbody').html(data);
                    }
                });
            })
            $('#searchcountry').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("country/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tcountry').html(data);
                    }
                });
            })
            $('#searchblood').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("blood/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tblood').html(data);
                    }
                });
            })

            $('#searchcompass').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("compass/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tcompass').html(data);
                    }
                });
            })


            // $( document ).ready(function() {
            //     console.log('ok')
            //     $.ajax({
            //         type : 'get',
            //         url : '{{ url("blood/search") }}',
            //         data:{'search':'no'},
            //         success:function(data){
            //         $('#tbody').html(data);
            //     }
            // })
        </script>
        <script type="text/javascript">
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
        </script>

    @endsection