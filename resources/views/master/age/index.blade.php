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

                                    <h1>Age, Blood, Ethnic</h1>

                                    <p class="size-12 text-muted">

                                        Age Group and Blood Type are immutable, while Ethnic is mutable. Use these to describe your data member more complete. 
                                        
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
                        onclick="document.getElementById('statistic_age').style.display = 'flex';
                        document.getElementById('statistic_blood').style.display = 'none';
                        document.getElementById('statistic_ethnic').style.display = 'none';">
                        <span class="d-inline d-sm-none"><i class="bi bi-recycle"></i></span>
                        <span class="d-none d-sm-inline d-md-none">AGE</span>
                        <span class="d-none d-md-inline">AGE</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#blood" type="button" 
                        role="tab" aria-controls="blood" aria-selected="false"  
                        onclick="document.getElementById('statistic_age').style.display = 'none';
                        document.getElementById('statistic_blood').style.display = 'flex';
                        document.getElementById('statistic_ethnic').style.display = 'none';">
                        <span class="d-inline d-sm-none"><i class="bi bi-droplet-half"></i></span>
                        <span class="d-none d-sm-inline d-md-none">BLD</span>
                        <span class="d-none d-md-inline">BLOOD</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#ethnic" type="button" 
                        role="tab" aria-controls="ethnic" aria-selected="false" 
                        onclick="document.getElementById('statistic_age').style.display = 'none';
                        document.getElementById('statistic_blood').style.display = 'none';
                        document.getElementById('statistic_ethnic').style.display = 'flex';">
                        <span class="d-inline d-sm-none"><i class="bi bi-people"></i></span>
                        <span class="d-none d-sm-inline d-md-none">ETNC</span>
                        <span class="d-none d-md-inline">ETHNIC</span>
                    </button>
                </li>
            </ul>

            <div class="swiper-container ">
                <div class="summayswiper">
                <!-- STATISTIC blood  -->
                    <div class="swiper-wrapper" id="statistic_age">
                        <div class="swiper-slide">
                            <a class="statistik_all" id="level-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_age[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_active" id="level-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_age[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_inactived" id="level-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_age[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_used" id="level-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_age[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_unused" id="level-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_age[0]->Unused }}</h6>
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
                <!-- STATISTIC ethnic -->
                    <div class="swiper-wrapper" id="statistic_blood" style="display: none;">
                        <div class="swiper-slide">
                            <a class="statistik_all" id="blood-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_blood[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_active" id="blood-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_blood[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_inactived" id="blood-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_blood[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_used" id="blood-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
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
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_unused" id="blood-1">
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
                            </a>
                        </div>
                    </div>

                </div>

                <div class="summayswiper">
                <!-- STATISTIC ethnic -->
                    <div class="swiper-wrapper" id="statistic_ethnic" style="display: none;">
                        <div class="swiper-slide">
                            <a class="statistik_all" id="ethnic-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_ethnic[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_active" id="ethnic-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_ethnic[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_inactived" id="ethnic-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_ethnic[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_used" id="ethnic-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_ethnic[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_unused" id="ethnic-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_ethnic[0]->Unused }}</h6>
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
                    

                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col"> 
                            <h6 class="title">Transactions</h6>
                        </div>
                    </div>
                    <div class="form-group form-floating mt-3 mb-3">
                        <input type="text" class="form-control " id="searchage" placeholder="Search">
                        <label class="form-control-label" for="search">Search age</label>
                        <p id="search1" class="text-danger" style="display: none;">Please fill in this field</p>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tlevel">
                                @foreach($age as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('age/detail/'.$item->id_level)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php 
                                                        $thumbnail = "";
                                                        $teks = $item->namelevel;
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
                                                <p class="text-color-theme mb-0">{{ $item->namelevel }}</p>
                                                <p class="text-muted size-12">{{ $item->notelevel }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="size-12 mb-0">{{ $item->createddate }}</p>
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

                <div class="tab-pane fade" id="blood" role="tabpanel">
                    

                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>     
                    </div>


                    <div class="form-group form-floating mt-3 mb-3">
                        <input type="text" class="form-control " id="searchblood" required name="searchblood" placeholder="Search">
                        <label class="form-control-label" for="search">Search blood</label>
                        <p id="search1" class="text-danger" style="display: none;">Please fill in this field</p>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tblood">
                                    @foreach($blood as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('blood/detail/'.$item->id_blood)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $item->nameblood;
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
                                                    <p class="text-color-theme mb-0">{{ $item->nameblood }}</p>
                                                    <p class="text-muted size-12">{{ $item->noteblood }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="size-12 mb-0">{{ $item->createddate }}</p>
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

                
                <div class="tab-pane fade" id="ethnic" role="tabpanel" >
                    
                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>
                        <div class="col-auto bg-default"> 
                            <a onclick="document.getElementById('cardEthnic').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div> 
                    </div>

                    <div class="row card card-body" id="cardEthnic" style="display: none;">
                        <h5 class="title mb-3">Tambah Data ethnic</h5>
                        <form class="was-validated needs-validation" method="POST" action="{{ route('ethnic.store') }}">

                        @csrf

                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" required name="nameethnic" id="nameethnic" placeholder="Name ethnic : ">
                            <label class="form-control-label" for="nameethnic">Name ethnic </label>
                            <p id="nameethnic1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('nameethnic')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('noteethnic') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="noteethnic"  id="noteethnic" placeholder="noteethnic">
                            <label class="form-control-label" for="noteethnic">Note ethnic </label>
                            <p id="noteethnic1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('noteethnic')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <button type="button" onclick="saveethnic()" class="btn btn-lg btn-default  w-100 mb-2 shadow">Save</button>
                            </div>
                            <div class="col-6">
                                <button type="reset" class="btn btn-lg btn-danger w-100  shadow text-white" onclick="document.getElementById('cardEthnic').style.display = 'none'">Cancel</button>
                            </div>
                        </div>

                        <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                            <div class="toast toast-save-ethnic mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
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
                    <div class="form-group form-floating mt-3 mb-3">
                        <input type="text" class="form-control " id="searchethnic" required name="searchethnic" placeholder="Search">
                        <label class="form-control-label" for="search">Search ethnic</label>
                        <p id="search1" class="text-danger" style="display: none;">Please fill in this field</p>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tethnic">
                                    @foreach($ethnic as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('ethnic/detail/'.$item->id_ethnic)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $item->nameethnic;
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
                                                    <p class="text-color-theme mb-0">{{ $item->nameethnic }}</p>
                                                    <p class="text-muted size-12">{{ $item->noteethnic }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="size-12 mb-0">{{ $item->createddate }}</p>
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
                        $('#tblood').html(data);
                    }
                });
            })
            $('#searchage').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("age/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tlevel').html(data);
                    }
                });
            })
            $('#searchpooling').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("pooling/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tpooling').html(data);
                    }
                });
            })

            $('#searchethnic').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("ethnic/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tethnic').html(data);
                    }
                });
            })

            function saveethnic(){
                // console.log('ok')
                if($('#nameethnic').val().length == 0) {
                    $("#nameethnic1").css("display", "");
                } else if($('#noteethnic').val().length == 0) {
                    $("#noteethnic1").css("display", "");
                }else{
                    $('.toast-save-ethnic').toast('show');
                    $(".save").show();
                }
            }
            // $( document ).ready(function() {
            //     console.log('ok')
            //     $.ajax({
            //         type : 'get',
            //         url : '{{ url("blood/search") }}',
            //         data:{'search':'no'},
            //         success:function(data){
            //         $('#tblood').html(data);
            //     }
            // })
        </script>
        <script type="text/javascript">
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
        </script>

    @endsection