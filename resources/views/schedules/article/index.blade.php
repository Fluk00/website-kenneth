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

                                    <h1>Devotional & Article</h1>

                                    <p class="size-12 text-muted">

                                        Devotional section guides all your member in their relationship with X, post your passage for daily reading. Article is used to post interesting readings.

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
                        type="button" role="tab" aria-controls="cards" aria-selected="true" onclick="document.getElementById('statistic_devotional').style.display = 'flex';document.getElementById('statistic_sector').style.display = 'none';document.getElementById('statistic_pooling').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">DEVO</button>
                </li>
                
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#article"
                        type="button" role="tab" aria-controls="sector" aria-selected="false"  onclick="document.getElementById('statistic_devotional').style.display = 'none';document.getElementById('statistic_sector').style.display = 'flex';document.getElementById('statistic_pooling').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">ARTICLE</button>
                </li>
                
                <!--
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#pooling"
                        type="button" role="tab" aria-controls="pooling" aria-selected="false"  onclick="document.getElementById('statistic_devotional').style.display = 'none';document.getElementById('statistic_sector').style.display = 'none';document.getElementById('statistic_pooling').style.display = 'flex';document.getElementById('statistic_compass').style.display = 'none';">POOL</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#compass"
                        type="button" role="tab" aria-controls="compass" aria-selected="false" onclick="document.getElementById('statistic_devotional').style.display = 'none';document.getElementById('statistic_sector').style.display = 'none';document.getElementById('statistic_pooling').style.display = 'none';document.getElementById('statistic_compass').style.display = 'flex';">COMPS</button>
                </li>
                -->
                
            </ul>

            <div class="swiper-container ">
                <div class="summayswiper">
                <!-- STATISTIC SECTOR  -->
                    <div class="swiper-wrapper" id="statistic_devotional">
                        <div class="swiper-slide">
                        <a class="statistik_all" id="devotional-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_devotional[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>
                        <div class="swiper-slide">
                        <a class="statistik_active" id="devotional-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_devotional[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>
                        <div class="swiper-slide">
                        <a class="statistik_inactived" id="devotional-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i> 
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_devotional[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>
                        <div class="swiper-slide">
                        <a class="statistik_used" id="devotional-1">
                            <div class="card shadow-sm mb-4 alert-info" >
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_devotional[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>
                        <div class="swiper-slide">
                        <a class="statistik_unused" id="devotional-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_devotional[0]->Unused }}</h6>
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
                <!-- STATISTIC SECTOR -->
                    <div class="swiper-wrapper" id="statistic_sector" style="display: none;">
                        <div class="swiper-slide">
                        <a class="statistik_all" id="sector-1">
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
                        <a class="statistik_active" id="sector-1">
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
                        <a class="statistik_inactived" id="sector-1">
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
                        <a class="statistik_used" id="sector-1">
                            <div class="card shadow-sm mb-4 alert-info" >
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
                        <a class="statistik_unused" id="sector-1">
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
                            <div class="card shadow-sm mb-4 alert-info" >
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
                            <div class="card shadow-sm mb-4 alert-info" >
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
                <div class="tab-pane fade show active" id="cards" role="tabpanel" >
                    
                    <!-- swiper credit cards -->
                    

                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>                        
                        <div class="col-auto bg-default"> 
                            <a href="{{ url('devotional/add') }}" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div>
                    </div>
                    <div class="form-group form-floating mb-3 mt-3"  id="search1">
                        <input type="text" class="form-control " id="searchdevotional" placeholder="Search">
                        <label class="form-control-label" for="search">Search devotional</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tdevotional">
                                @foreach($devotional as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('devotional/detail/'.$item->id_devotional)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php 
                                                        $thumbnail = "";
                                                        $teks = $item->namedevotional;
                                                            // code...
                                                            if ($item->authorpicture == "") {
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
                                                                echo '<img src="'.url($item->authorpicture).'" alt="">';
                                                            }
                                                    ?>
                                                    <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                </div>
                                            </div>
                                            <div class="col align-self-center ps-0">
                                                <p class="text-color-theme mb-0">{{ $item->namedevotional }}</p>
                                                <p class="text-muted size-12">{{ $item->descriptionend1 }}</p>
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

                <div class="tab-pane fade" id="article" role="tabpanel">
                    

                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>                        
                        <div class="col-auto bg-default"> 
                            
                            <a onclick="document.getElementById('articleTambah').style.display = 'block';" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div>
                    </div>
                    <div class="row card card-body" id="articleTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data article</h5>
                        <form class="was-validated needs-validation" method="POST" action="{{ url('article/store') }}">

                        @csrf

                        <div class="form-group form-floating mb-3 mt-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" required name="namearticle" id="namearticle" placeholder="Name devotional : ">
                            <label class="form-control-label" for="namearticle">article Name </label>
                            <p id="namearticle1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('articlename')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('notearticle') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="notearticle"  id="notearticle" placeholder="notearticle">
                            <label class="form-control-label" for="notearticle">Note article </label>
                            <p id="notearticle1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('notearticle')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating is-valid @error('prefixarticle') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="prefixarticle"  id="prefixarticle" placeholder="prefixarticle">
                            <label class="form-control-label" for="prefixarticle">Prefix article </label>
                            <p id="prefixarticle1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('prefixarticle')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <!-- <div class="form-group form-floating is-valid @error('prefixdevotional') is-invalid @enderror mb-3">
                            <select required name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                                <p id="isactivated1" class="text-danger" style="display: none;">Please fill in this field</p>
                            </select>
                            <label class="form-control-label" for="prefixdevotional">Status </label>
                            @error('prefixdevotional')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div> -->
                        <div class="row">
                            <div class="col-6">
                                <button type="button" onclick="savearticle()" class="btn btn-lg btn-default  w-100 mb-2 shadow">Save</button>
                            </div>
                            <div class="col-6">
                                <button type="reset" class="btn btn-lg btn-danger w-100  shadow text-white" onclick="document.getElementById('articleTambah').style.display = 'none';">Cancel</button>
                            </div>
                        </div>
                        <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                    <div class="toast toast-save-article mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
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
                    <div class="form-group form-floating mb-3 mt-3"  id="search2">
                        <input type="text" class="form-control " id="searcharticle" name="searcharticle" placeholder="Search">
                        <label class="form-control-label" for="search">Search article</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tarticle">
                                    @foreach($article as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('article/detail/'.$item->id_article)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $item->namearticle;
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
                                                    <p class="text-color-theme mb-0">{{ $item->namearticle }}</p>
                                                    <p class="text-muted size-12">{{ $item->description }}</p>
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
                <div class="tab-pane fade" id="pooling" role="tabpanel" >
                    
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
                            <input type="text" class="form-control" required name="namepooling" id="namepooling" placeholder="Name devotional : ">
                            <label class="form-control-label" for="namepooling">Pooling Name </label>
                            <p id="namepooling1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('poolingname')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('notepooling') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="notepooling"  id="notepooling" placeholder="notepooling">
                            <label class="form-control-label" for="notepooling">Note Pooling </label>
                            <p id="notepooling1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('notepooling')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating is-valid @error('prefixpooling') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="prefixpooling"  id="prefixpooling" placeholder="prefixpooling">
                            <label class="form-control-label" for="prefixpooling">Prefix Pooling </label>
                            <p id="prefixpooling1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('prefixpooling')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <!-- <div class="form-group form-floating is-valid @error('prefixdevotional') is-invalid @enderror mb-3">
                            <select required name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                                <p id="isactivated1" class="text-danger" style="display: none;">Please fill in this field</p>
                            </select>
                            <label class="form-control-label" for="prefixdevotional">Status </label>
                            @error('prefixdevotional')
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
                    <div class="form-group form-floating mb-3 mt-3"  id="search3">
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

                <div class="tab-pane fade" id="compass" role="tabpanel" >
                    
                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>    
                    </div>
                    <div class="form-group form-floating mb-3 mt-3"  id="search">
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

            $(document).on('click', '.statistik_all', function(){
                let filter = $(this).attr('id'); 
                filter = filter.split("-");
                // console.log(filter[0])
                var tfilter = filter[0];
                $.ajax({ 
                    type : 'get',
                    url : '{{ url("filter_statistik") }}',
                    data:{'filter':tfilter,'data':'all'}, 
                    success:function(tampil){

                        var table = "#t"+tfilter;
                        console.log(table); 
                        $(table).html(tampil);
                    } 
                })
                // $('#confirmModal').modal('show');
            });

            $(document).on('click', '.statistik_active', function(){
                let filter = $(this).attr('id'); 
                filter = filter.split("-");
                // console.log(filter[0])
                var tfilter = filter[0];
                $.ajax({ 
                    type : 'get',
                    url : '{{ url("filter_statistik") }}',
                    data:{'filter':tfilter,'data':'active'}, 
                    success:function(tampil){

                        var table = "#t"+tfilter;
                        console.log(table); 
                        $(table).html(tampil);
                    } 
                })
                // $('#confirmModal').modal('show');
            });

            $(document).on('click', '.statistik_inactived', function(){
                let filter = $(this).attr('id'); 
                filter = filter.split("-");
                // console.log(filter[0])
                var tfilter = filter[0];
                $.ajax({ 
                    type : 'get',
                    url : '{{ url("filter_statistik") }}',
                    data:{'filter':tfilter,'data':'inactived'}, 
                    success:function(tampil){

                        var table = "#t"+tfilter;
                        console.log(table); 
                        $(table).html(tampil);
                    } 
                })
                // $('#confirmModal').modal('show');
            });

            $(document).on('click', '.statistik_used', function(){
                let filter = $(this).attr('id'); 
                filter = filter.split("-");
                // console.log(filter[0])
                var tfilter = filter[0];
                $.ajax({ 
                    type : 'get',
                    url : '{{ url("filter_statistik") }}',
                    data:{'filter':tfilter,'data':'used'}, 
                    success:function(tampil){

                        var table = "#t"+tfilter;
                        console.log(table); 
                        $(table).html(tampil);
                    } 
                })
                // $('#confirmModal').modal('show');
            });

            $(document).on('click', '.statistik_unused', function(){
                let filter = $(this).attr('id'); 
                filter = filter.split("-");
                // console.log(filter[0])
                var tfilter = filter[0];
                $.ajax({ 
                    type : 'get',
                    url : '{{ url("filter_statistik") }}',
                    data:{'filter':tfilter,'data':'unused'}, 
                    success:function(tampil){

                        var table = "#t"+tfilter;
                        console.log(table); 
                        $(table).html(tampil);
                    } 
                })
                // $('#confirmModal').modal('show');
            });

            $('#searcharticle').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("article/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tarticle').html(data);
                    }
                });
            })
            $('#searchdevotional').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("devotional/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tdevotional').html(data);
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

            $('#searchcompass').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("compass/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#twind').html(data);
                    }
                });
            })

            function savedevotional(){
                // console.log('ok')
                if($('#namedevotional').val().length == 0) {
                    $("#namedevotional1").css("display", "");
                } else if($('#notedevotional').val().length == 0) {
                    $("#notedevotional1").css("display", "");
                }else if($('#prefixdevotional').val().length == 0) {
                    $("#prefixdevotional1").css("display", "");
                }else{
                    $('.toast-save-devotional').toast('show');
                    $(".save").show();
                }
            }

            function savearticle(){
                // console.log('ok')
                if($('#namearticle').val().length == 0) {
                    $("#namearticle1").css("display", "");
                } else if($('#notearticle').val().length == 0) {
                    $("#notearticle1").css("display", "");
                }else if($('#prefixarticle').val().length == 0) {
                    $("#prefixarticle1").css("display", "");
                }else{
                    $('.toast-save-article').toast('show');
                    $(".save").show();
                }
            }

            function savepooling(){
                // console.log('ok')
                if($('#namepooling').val().length == 0) {
                    $("#namepooling1").css("display", "");
                } else if($('#notepooling').val().length == 0) {
                    $("#notepooling1").css("display", "");
                }else if($('#prefixpooling').val().length == 0) {
                    $("#prefixpooling1").css("display", "");
                }else{
                    $('.toast-save-pooling').toast('show');
                    $(".save").show();
                }
            }


            // $( document ).ready(function() {
            //     console.log('ok')
            //     $.ajax({
            //         type : 'get',
            //         url : '{{ url("article/search") }}',
            //         data:{'search':'no'},
            //         success:function(data){
            //         $('#tarticle').html(data);
            //     }
            // })
        </script>
        <script type="text/javascript">
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
        </script>

    @endsection