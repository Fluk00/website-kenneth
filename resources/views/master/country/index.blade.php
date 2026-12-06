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

                                    <h1>Country, Province, City</h1>

                                    <p class="size-12 text-muted">

                                        Country is immutable, while province and city are mutable. Use these to describe your data member more complete. 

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
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#cards" type="button" 
                        role="tab" aria-controls="cards" aria-selected="true" 
                        onclick="document.getElementById('statistic_country').style.display = 'flex';
                        document.getElementById('statistic_city').style.display = 'none';
                        document.getElementById('statistic_province').style.display = 'none';
                        document.getElementById('statistic_compass').style.display = 'none';">
                        <span class="d-inline d-sm-none"><i class="bi bi-flag fill"></i></span>
                        <span class="d-none d-sm-inline d-md-none">CNTRY</span>
                        <span class="d-none d-md-inline">COUNTRY</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#province" type="button" 
                        role="tab" aria-controls="city" aria-selected="false"  
                        onclick="document.getElementById('statistic_country').style.display = 'none';
                        document.getElementById('statistic_city').style.display = 'none';
                        document.getElementById('statistic_province').style.display = 'flex';
                        document.getElementById('statistic_compass').style.display = 'none';">
                        <span class="d-inline d-sm-none"><i class="bi bi-geo fill"></i></span>
                        <span class="d-none d-sm-inline d-md-none">PROV</span>
                        <span class="d-none d-md-inline">PROVINCE</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#city" type="button" 
                        role="tab" aria-controls="city" aria-selected="false"  
                        onclick="document.getElementById('statistic_country').style.display = 'none';
                        document.getElementById('statistic_city').style.display = 'flex';
                        document.getElementById('statistic_province').style.display = 'none';
                        document.getElementById('statistic_compass').style.display = 'none';">
                        <span class="d-inline d-sm-none"><i class="bi bi-building"></i></span>
                        <span class="d-none d-sm-inline d-md-none">CITY</span>
                        <span class="d-none d-md-inline">CITY</span>
                    </button>
                </li>
            </ul>

            <div class="swiper-container ">
                <div class="summayswiper">
                <!-- STATISTIC city  -->
                    <div class="swiper-wrapper" id="statistic_country">
                        <div class="swiper-slide">
                            <a class="statistik_all" id="country-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_country[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_active" id="country-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_country[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div> 
                        <div class="swiper-slide">
                            <a class="statistik_inactived" id="country-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_country[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_used" id="country-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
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
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_unused" id="country-1">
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
                            </a>
                        </div>
                    </div>

                </div>

                <div class="summayswiper">
                <!-- STATISTIC city -->
                    <div class="swiper-wrapper" id="statistic_city" style="display: none;">
                        <div class="swiper-slide">
                            <a class="statistik_all" id="city-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_city[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_active" id="city-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_city[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_inactived" id="city-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_city[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_used" id="city-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_city[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_unused" id="city-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_city[0]->Unused }}</h6>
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
                <!-- STATISTIC city -->
                    <div class="swiper-wrapper" id="statistic_province" style="display: none;">
                        <div class="swiper-slide">
                            <a class="statistik_all" id="province-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_province[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_active" id="province-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_province[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_inactived" id="province-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_province[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_used" id="province-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_province[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_unused" id="province-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_province[0]->Unused }}</h6>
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
                <div class="tab-pane fade show active" id="cards" role="tabpanel" >
                    
                    <!-- swiper credit cards -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>  
                    </div>
                    <!-- Transactions -->
                    
                    <div class="form-group form-floating mb-3 mt-3" id="search1">
                        <input type="text" class="form-control " id="searchcountry" placeholder="Search">
                        <label class="form-control-label" for="search">Search country</label>
                            <p id="search1" class="text-danger" style="display: none;">Please fill in this field</p>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tcountry">
                                @foreach($country as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('country/detail/'.$item->id_country)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php 
                                                        $thumbnail = "";
                                                        $teks = $item->namecountry;
                                                        if ($item->thumbnail == "") {
                                                            // code...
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
                                                             
                                                            }else{
                                                                echo '<img src="'.url($item->thumbnail).'" alt="">';
                                                            }
                                                    ?>
                                                    <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                </div>
                                            </div>
                                            <div class="col align-self-center ps-0">
                                                <p class="text-color-theme mb-0">{{ $item->namecountry }}</p>
                                                <p class="text-muted size-12">{{ $item->notecountry }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                <p class="size-12">
                                                	@if($item->isused == 1) {{ 'Used' }} 
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>  
                                                    @endif 
                                                    @if($item->isactivated == 1) {{ 'Active' }}
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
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

                <div class="tab-pane fade" id="city" role="tabpanel">
                    

                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>                        
                        <div class="col-auto bg-default"> 
                            
                            <a onclick="document.getElementById('cityTambah').style.display = 'block';" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div>
                    </div>
                    <div class="row card card-body" id="cityTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data city</h5>
                        <form class="was-validated needs-validation" method="POST" action="{{ route('city.store') }}">

                        @csrf
                        <div class="form-group form-floating mb-3 is-valid @error('id_country') is-invalid @enderror">
                            <select class="form-control" required name="id_country">
                                @foreach($select_country as $item)
                                    <option value="{{ $item->id_country }}">{{ $item->namecountry }}</option>
                                @endforeach
                            </select>
                            <label class="form-control-label" for="nameprovince">Country </label>
                            @error('id_country')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating mb-3 is-valid @error('id_province') is-invalid @enderror">
                            <select class="form-control" required name="id_province">
                                @foreach($select_province as $item)
                                    <option value="{{ $item->id_province }}">{{ $item->nameprovince }}</option>
                                @endforeach
                            </select>
                            <label class="form-control-label" for="nameprovince">province </label>
                            @error('id_province')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" required name="namecity" id="namecity" placeholder="Name country : ">
                            <label class="form-control-label" for="namecity">city Name </label>
                            <p id="namecity1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('cityname')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('notecity') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="notecity"  id="notecity" placeholder="notecity">
                            <label class="form-control-label" for="notecity">Note city </label>
                            <p id="notecity1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('notecity')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating is-valid @error('prefixcity') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="prefixcity"  id="prefixcity" placeholder="prefixcity">
                            <label class="form-control-label" for="prefixcity">Prefix city </label>
                            <p id="prefixcity1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('prefixcity')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <!-- <div class="form-group form-floating is-valid @error('prefixcountry') is-invalid @enderror mb-3">
                            <select required name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <label class="form-control-label" for="prefixcountry">Status </label>
                            <p id="prefixcountry1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('prefixcountry')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div> -->
                        <div class="row">
                            <div class="col-6">
                                <button type="button" onclick="savecity()" class="btn btn-lg btn-default  w-100 mb-2 shadow">Save</button>
                            </div>
                            <div class="col-6">
                                <button type="reset" class="btn btn-lg btn-danger w-100  shadow text-white" onclick="document.getElementById('cityTambah').style.display = 'none';">Cancel</button>
                            </div>
                        </div>
                        <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                            <div class="toast toast-save-city mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
                                <div class="toast-header">
                                    <img src="{{ asset('assets/img/logo_inch.png') }}"  width="20px" class="rounded me-2" alt="...">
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
                        <input type="text" class="form-control " id="searchcity" name="searchcity" placeholder="Search">
                        <label class="form-control-label" for="search">Search city</label>
                            <p id="search1" class="text-danger" style="display: none;">Please fill in this field</p>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tcity">
                                    @foreach($city as $item)
                                    <li class="list-group-item"> 
                                        <a href="{{ url('city/detail/'.$item->id_city)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $item->namecity;
                                                            if ($item->thumbnail == "") {
                                                            // code...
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
                                                             
                                                            }else{
                                                                echo '<img src="'.url($item->thumbnail).'" alt="">';
                                                            }
                                                        ?>
                                                        <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                    </div>
                                                </div>
                                                <div class="col align-self-center ps-0">
                                                    <p class="text-color-theme mb-0">{{ $item->namecity }}</p>
                                                    <p class="text-muted size-12">{{ $item->notecity }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                    <p class="size-12">
                                                    @if($item->isused == 1) {{ 'Used' }} 
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>  
                                                    @endif 
                                                    @if($item->isactivated == 1) {{ 'Active' }}
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                    @endif
	                                                </p>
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

                <!-- PROVINCE -->
                <div class="tab-pane fade" id="province" role="tabpanel" >
                    
                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>                        
                        <div class="col-auto bg-default"> 
                            
                            <a onclick="document.getElementById('provinceTambah').style.display = 'block';" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div>
                    </div>
                    <div class="row card card-body" id="provinceTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data province</h5>
                        <form class="was-validated needs-validation" method="POST" action="{{ route('province.store') }} ">

                        @csrf

                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <select class="form-control" required name="id_country">
                                @foreach($select_country as $item)
                                    <option value="{{ $item->id_country }}">{{ $item->namecountry }}</option>
                                @endforeach
                            </select>
                            <label class="form-control-label" for="namecountry">Country </label>
                            <p id="namecountry1" class="text-danger" style="display: none;">Please fill in this field</p> 
                            @error('provincename')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" required name="nameprovince" id="nameprovince" placeholder="Name country : ">
                            <label class="form-control-label" for="nameprovince">province Name </label>
                            <p id="nameprovince1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('provincename')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('noteprovince') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="noteprovince"  id="noteprovince" placeholder="noteprovince">
                            <label class="form-control-label" for="noteprovince">Note province </label>
                            <p id="noteprovince1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('noteprovince')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating is-valid @error('prefixprovince') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="prefixprovince"  id="prefixprovince" placeholder="prefixprovince">
                            <label class="form-control-label" for="prefixprovince">Prefix province </label>
                            <p id="prefixprovince1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('prefixprovince')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <!-- <div class="form-group form-floating is-valid @error('prefixcountry') is-invalid @enderror mb-3">
                            <select required name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <label class="form-control-label" for="prefixcountry">Status </label>
                            <p id="prefixcountry1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('prefixcountry')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div> -->
                        <div class="row">
                            <div class="col-6">
                                <button type="button" onclick="saveprovince()" class="btn btn-lg btn-default  w-100 mb-2 shadow">Save</button>
                            </div>
                            <div class="col-6">
                                <button type="reset" class="btn btn-lg btn-danger w-100  shadow text-white" onclick="document.getElementById('provinceTambah').style.display = 'none';">Cancel</button>
                            </div>
                        </div>
                        <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                            <div class="toast toast-save-province mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
                                <div class="toast-header">
                                    <img src="{{ asset('assets/img/logo_inch.png') }}"  width="20px" class="rounded me-2" alt="...">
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
                    <div class="form-group form-floating mb-3 mt-3" id="search2">
                        <input type="text" class="form-control " id="searchprovince" name="searchprovince" placeholder="Search">
                        <label class="form-control-label" for="search">Search province</label>
                            <p id="search1" class="text-danger" style="display: none;">Please fill in this field</p>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tprovince">
                                    @foreach($province as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('province/detail/'.$item->id_province)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $item->nameprovince;
                                                            if ($item->thumbnail == "") {
                                                            // code...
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
                                                             
                                                            }else{
                                                                echo '<img src="'.url($item->thumbnail).'" alt="">';
                                                            }
                                                        ?>
                                                        <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                    </div>
                                                </div>
                                                <div class="col align-self-center ps-0">
                                                    <p class="text-color-theme mb-0">{{ $item->nameprovince }}</p>
                                                    <p class="text-muted size-12">{{ $item->noteprovince }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                    <p class="size-12">
                                                    	@if($item->isused == 1) {{ 'Used' }} 
	                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>  
	                                                    @endif 
	                                                    @if($item->isactivated == 1) {{ 'Active' }}
	                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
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
            $('#searchcity').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("city/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tcity').html(data);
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
            $('#searchprovince').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("province/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tprovince').html(data);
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

            function saveprovince(){
                // console.log('ok')
                if($('#nameprovince').val().length == 0) {
                    $("#nameprovince1").css("display", "");
                } else if($('#noteprovince').val().length == 0) {
                    $("#noteprovince1").css("display", "");
                }else if($('#prefixprovince').val().length == 0) {
                    $("#prefixprovince1").css("display", "");
                }else{
                    $('.toast-save-province').toast('show');
                    $(".save").show();
                }
            }

            function savecity(){
                // console.log('ok')
                if($('#namecity').val().length == 0) {
                    $("#namecity1").css("display", "");
                } else if($('#notecity').val().length == 0) {
                    $("#notecity1").css("display", "");
                }else if($('#prefixcity').val().length == 0) {
                    $("#prefixcity1").css("display", "");
                }else{
                    $('.toast-save-city').toast('show');
                    $(".save").show();
                }
            }


            // $( document ).ready(function() {
            //     console.log('ok')
            //     $.ajax({
            //         type : 'get',
            //         url : '{{ url("city/search") }}',
            //         data:{'search':'no'},
            //         success:function(data){
            //         $('#tcity').html(data);
            //     }
            // })
        </script>
        <script type="text/javascript">
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
        </script>

    @endsection