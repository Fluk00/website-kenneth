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

                                    <h1>Visitation Request, Schedule, Summary, and Finalization</h1>

                                    <p class="size-12 text-muted">

                                        Use visitation feature to collect all request the needs of visitation of your insitution member. Your insitution member may also post their request personally, they have it in their own application. All cancelled items will be populated on tab CANCEL.

                                    </p>

                                    <div class="tag border-dashed border-opac">

                                        VISITATION MANAGEMENT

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
                        type="button" role="tab" aria-controls="cards" aria-selected="true" onclick="document.getElementById('statistic_request').style.display = 'flex';document.getElementById('statistic_schedule').style.display = 'none';document.getElementById('statistic_summary').style.display = 'none';document.getElementById('statistic_report').style.display = 'none';">REQ</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#sector"
                        type="button" role="tab" aria-controls="sector" aria-selected="false"  onclick="document.getElementById('statistic_request').style.display = 'none';document.getElementById('statistic_schedule').style.display = 'flex';document.getElementById('statistic_summary').style.display = 'none';document.getElementById('statistic_report').style.display = 'none';">SCH</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#pooling"
                        type="button" role="tab" aria-controls="pooling" aria-selected="false"  onclick="document.getElementById('statistic_request').style.display = 'none';document.getElementById('statistic_schedule').style.display = 'none';document.getElementById('statistic_summary').style.display = 'flex';document.getElementById('statistic_report').style.display = 'none';">SUM</button>
                </li>
                
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#report"
                        type="button" role="tab" aria-controls="report" aria-selected="false" onclick="document.getElementById('statistic_request').style.display = 'none';document.getElementById('statistic_schedule').style.display = 'none';document.getElementById('statistic_summary').style.display = 'none';document.getElementById('statistic_report').style.display = 'flex';">FIN</button>
                </li>
                
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" style="background-color:red;" data-bs-toggle="tab" data-bs-target="#cancel"
                        type="button" role="tab" aria-controls="report" aria-selected="false" onclick="document.getElementById('statistic_request').style.display = 'none';document.getElementById('statistic_schedule').style.display = 'none';document.getElementById('statistic_summary').style.display = 'none';document.getElementById('statistic_report').style.display = 'none';">CANC</button>
                </li>
            
            </ul>

            <div class="swiper-container ">
                <div class="summayswiper">
                <!-- STATISTIC SECTOR  -->
                    <div class="swiper-wrapper" id="statistic_request">
                        <div class="swiper-slide">
                        <a class="statistik_all" id="request-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_request[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>
                        <div class="swiper-slide">
                        <a class="statistik_active" id="request-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_request[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>
                        <div class="swiper-slide">
                        <a class="statistik_inactived" id="request-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i> 
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_request[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>
                        <div class="swiper-slide">
                        <a class="statistik_used" id="request-1">
                            <div class="card shadow-sm mb-4 alert-info" >
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_request[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>
                        <div class="swiper-slide">
                        <a class="statistik_unused" id="request-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_request[0]->Unused }}</h6>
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
                    <div class="swiper-wrapper" id="statistic_schedule" style="display: none;">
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
                                            <h6 class="mb-0">{{ $statistic_schedule[0]->All }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_schedule[0]->Active }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_schedule[0]->Inactive }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_schedule[0]->Used }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_schedule[0]->Unused }}</h6>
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
                    <div class="swiper-wrapper" id="statistic_summary" style="display: none;">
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
                                            <h6 class="mb-0">{{ $statistic_summary[0]->All }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_summary[0]->Active }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_summary[0]->Inactive }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_summary[0]->Used }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_summary[0]->Unused }}</h6>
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
                <!-- STATISTIC report -->
                    <div class="swiper-wrapper" id="statistic_report" style="display: none;">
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
                                            <h6 class="mb-0">{{ $statistic_report[0]->All }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_report[0]->Active }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_report[0]->Inactive }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_report[0]->Used }}</h6>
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
                                            <h6 class="mb-0">{{ $statistic_report[0]->Unused }}</h6>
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
                            <a href="{{ url('visit/request/add') }}"  class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                        </div>
                        
                    </div>
                    <div class="form-group form-floating mb-3 mt-3"  id="search1">
                        <input type="text" class="form-control " id="searchrequest" placeholder="Search">
                        <label class="form-control-label" for="search">Search Requests</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="trequest">
                                @foreach($request as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('visit/request/detail/'.$item->id_request)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php 
                                                        $thumbnail = "";
                                                        $teks = $item->namerequest;
                                                            // code...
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
                                            <div class="col col-8 align-self-center ps-0">
                                                <p class="text-color-theme mb-0">{{ $item->namevisreason }} : {{ $item->namerequest }} <sup style="color:red;">[{{ $item->id_request }}]</sup></p>
                                                <p class="text-muted size-12"><strong>Requestor:</strong> {{ $item->namevisitee }} <br> <span class="badge bg-primary fw-light" style="font-size: 1em; color:;">Visitee Name</span> {{ $item->namevisitee }} <span class="badge bg-primary fw-light" style="font-size: 1em; color:;">Phone</span> {{ $item->visiteephonesvisit }} <span class="badge bg-primary fw-light" style="font-size: 1em; color:;">Address</span> {{ $item->visiteeaddressvisit }} <span class="badge bg-primary fw-light" style="font-size: 1em; color:;">Preferable Date</span> {{ $item->datepreferable }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                    <p class="size-12">
                                                   
                                                    @if($item->statusflow == 'REQ') 
                                                    <span class="badge bg-warning fw-light" title="Click to set the schedule." style="font-size: 1em; color:white;">Waiting for schedule</span> 
                                                    @else
                                                    <span class="badge bg-success fw-light"></span>
                                                    @endif
                                                    
                                                    @if($item->iscancelled == 1) 
                                                    <span class="badge bg-danger fw-light"  style="font-size: 1em;">Cancelled</span> 
                                                    @else
                                                    <span class="badge bg-success fw-light"></span>
                                                    @endif
                                                    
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

                <div class="tab-pane fade" id="sector" role="tabpanel">
                    

                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>                        
                        <!--
                        <div class="col-auto bg-default"> 
                            <a onclick="document.getElementById('sectorTambah').style.display = 'block';" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                        </div>
                        -->
                    </div>
                    <div class="row card card-body" id="sectorTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data Sector</h5>
                        <form class="was-validated needs-validation" method="POST" action="{{ route('sector.store') }}">

                        @csrf

                        <div class="form-group form-floating mb-3 mt-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" required name="namesector" id="namesector" placeholder="Name request : ">
                            <label class="form-control-label" for="namesector">Sector Name </label>
                            <p id="namesector1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('sectorname')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('notesector') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="notesector"  id="notesector" placeholder="notesector">
                            <label class="form-control-label" for="notesector">Note Sector </label>
                            <p id="notesector1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('notesector')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="form-group form-floating is-valid @error('prefixsector') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="prefixsector"  id="prefixsector" placeholder="prefixsector">
                            <label class="form-control-label" for="prefixsector">Prefix Sector </label>
                            <p id="prefixsector1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('prefixsector')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <!-- <div class="form-group form-floating is-valid @error('prefixrequest') is-invalid @enderror mb-3">
                            <select required name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                                <p id="isactivated1" class="text-danger" style="display: none;">Please fill in this field</p>
                            </select>
                            <label class="form-control-label" for="prefixrequest">Status </label>
                            @error('prefixrequest')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div> -->
                        <div class="row">
                            <div class="col-6">
                                <button type="button" onclick="savesector()" class="btn btn-lg btn-default  w-100 mb-2 shadow">Save</button>
                            </div>
                            <div class="col-6">
                                <button type="reset" class="btn btn-lg btn-danger w-100  shadow text-white" onclick="document.getElementById('sectorTambah').style.display = 'none';">Cancel</button>
                            </div>
                        </div>
                        <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                    <div class="toast toast-save-sector mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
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
                        <input type="text" class="form-control " id="searchschedule" name="searchschedule" placeholder="Search">
                        <label class="form-control-label" for="search">Search Schedule</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tschedule">
                                    @foreach($schedule as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('visit/schedule/detail/'.$item->id_request)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $item->namerequest;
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
                                                            echo '<img src="'.url('/'.$item->thumbnail).'" alt="">';
                                                        }
                                                        ?>
                                                        <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                    </div>
                                                </div>
                                               <div class="col col-8 align-self-center ps-0">
                                                    <p class="text-color-theme mb-0">{{ $item->namevisreason }} : {{ $item->namerequest }} <sup style="color:red;">[{{ $item->id_request }}]</sup></p>
                                                    <p class="text-muted size-12"><strong>Requestor:</strong> {{ $item->namevisitee }} <br> <span class="badge bg-primary fw-light">Visitee Name</span> {{ $item->namevisitee }} <strong>Phone:</strong> {{ $item->visiteephonesvisit }} <strong>Address:</strong> {{ $item->visiteeaddressvisit }} <strong>Preferable Date:</strong> {{ $item->datepreferable }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                    <p class="size-12">
                                                    
                                                    @if($item->isactivated == 1) 
                                                    <span class="badge bg-success fw-light" title="Click to write report of visitation." style="font-size: 1em; color:white;">Scheduled</span> 
                                                    @else
                                                    <span class="badge bg-success fw-light"></span>
                                                    @endif
                                                    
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
                        <!--
                        <div class="col-auto bg-default"> 
                            <a onclick="document.getElementById('poolingTambah').style.display = 'block';" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            
                        </div>
                        -->
                    </div>
                    <div class="row card card-body" id="poolingTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data Pooling</h5>
                        <form class="was-validated needs-validation" method="POST" action="{{ route('pooling.store') }}">

                        @csrf

                        <div class="form-group form-floating mb-3 mt-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" required name="namepooling" id="namepooling" placeholder="Name request : ">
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
                        <!-- <div class="form-group form-floating is-valid @error('prefixrequest') is-invalid @enderror mb-3">
                            <select required name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                                <p id="isactivated1" class="text-danger" style="display: none;">Please fill in this field</p>
                            </select>
                            <label class="form-control-label" for="prefixrequest">Status </label>
                            @error('prefixrequest')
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
                        <input type="text" class="form-control " id="searchsummary" name="searchsummary" placeholder="Search">
                        <label class="form-control-label" for="search">Search Summary</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tsummary">
                                    @foreach($summary as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('visit/summary/detail/'.$item->id_request)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $item->namerequest;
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
                                                <div class="col col-8 align-self-center ps-0">
                                                    <p class="text-color-theme mb-0">{{ $item->namevisreason }} : {{ $item->namerequest }} <sup style="color:red;">[{{ $item->id_request }}]</sup></p>
                                                    <p class="text-muted size-12"><strong>Requestor:</strong> {{ $item->namevisitee }} <br> <strong> Visitee:</strong> {{ $item->namevisitee }} <strong>Phone:</strong> {{ $item->visiteephonesvisit }} <strong>Address:</strong> {{ $item->visiteeaddressvisit }} <strong>Preferable Date:</strong> {{ $item->datepreferable }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                    <p class="size-12">
                                                    
                                                    @if($item->isactivated == 1) 
                                                    <span class="badge bg-success fw-light" title="Click to finalize." style="font-size: 1em; color:white;">Reported</span> 
                                                    @else
                                                    <span class="badge bg-success fw-light"></span>
                                                    @endif
                                                    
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

                <div class="tab-pane fade" id="report" role="tabpanel" >
                    
                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>    
                    </div>
                    <div class="form-group form-floating mb-3 mt-3"  id="search">
                        <input type="text" class="form-control " id="searchfinal" name="searchfinal" placeholder="Search">
                        <label class="form-control-label" for="search">Search Final</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tfinal">
                                    @foreach($report as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('visit/finalreport/detail/'.$item->id_request)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $item->namerequest;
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
                                               <div class="col col-8 align-self-center ps-0">
                                                    <p class="text-color-theme mb-0">{{ $item->namevisreason }} : {{ $item->namerequest }} <sup style="color:red;">[{{ $item->id_request }}]</sup></p>
                                                    <p class="text-muted size-12"><strong>Requestor:</strong> {{ $item->namevisitee }} <br> <strong> Visitee:</strong> {{ $item->namevisitee }} <strong>Phone:</strong> {{ $item->visiteephonesvisit }} <strong>Address:</strong> {{ $item->visiteeaddressvisit }} <strong>Preferable Date:</strong> {{ $item->datepreferable }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                    <p class="size-12">
                                                    
                                                    
                                                    
                                                    @if($item->isactivated == 1) 
                                                    <span class="badge bg-success fw-light" title="This row has been completed." style="font-size: 1em; color:white;">Completed</span> 
                                                    @else
                                                    <span class="badge bg-success fw-light"></span>
                                                    @endif
                                                    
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

                <div class="tab-pane fade" id="cancel" role="tabpanel" >
                    
                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>    
                    </div>
                    <div class="form-group form-floating mb-3 mt-3"  id="search">
                        <input type="text" class="form-control " id="searchcancel" name="searchfinal" placeholder="Search">
                        <label class="form-control-label" for="search">Search Cancel</label>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tcancel">
                                    @foreach($cancel as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('visit/cancel/detail/'.$item->id_request)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $item->namerequest;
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
                                               <div class="col col-8 align-self-center ps-0">
                                                    <p class="text-color-theme mb-0">{{ $item->namevisreason }} : {{ $item->namerequest }} <sup style="color:red;">[{{ $item->id_request }}]</sup></p>
                                                    <p class="text-muted size-12"><strong>Requestor:</strong> {{ $item->namevisitee }} <br> <strong> Visitee:</strong> {{ $item->namevisitee }} <strong>Phone:</strong> {{ $item->visiteephonesvisit }} <strong>Address:</strong> {{ $item->visiteeaddressvisit }} <strong>Preferable Date:</strong> {{ $item->datepreferable }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                    <p class="size-12">
                                                    
                                                    
                                                    
                                                    @if($item->iscancelled == 1) 
                                                    <span class="badge bg-danger fw-light">Cancelled</span> 
                                                    @else
                                                    <span class="badge bg-success fw-light"></span>
                                                    @endif
                                                    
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

            $('#searchschedule').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("visit/schedule/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tschedule').html(data);
                    }
                });
            })
            $('#searchrequest').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("visit/request/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#trequest').html(data);
                    }
                });
            })
            $('#searchsummary').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("visit/summary/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tsummary').html(data);
                    }
                });
            })

            $('#searchfinal').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("visit/finalreport/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tfinal').html(data);
                    }
                });
            })

            $('#searchcancel').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("visit/cancel/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tcancel').html(data);
                    }
                });
            })

            function saverequest(){
                // console.log('ok')
                if($('#namerequest').val().length == 0) {
                    $("#namerequest1").css("display", "");
                } else if($('#noterequest').val().length == 0) {
                    $("#noterequest1").css("display", "");
                }else if($('#prefixrequest').val().length == 0) {
                    $("#prefixrequest1").css("display", "");
                }else{
                    $('.toast-save-request').toast('show');
                    $(".save").show();
                }
            }

            function savesector(){
                // console.log('ok')
                if($('#namesector').val().length == 0) {
                    $("#namesector1").css("display", "");
                } else if($('#notesector').val().length == 0) {
                    $("#notesector1").css("display", "");
                }else if($('#prefixsector').val().length == 0) {
                    $("#prefixsector1").css("display", "");
                }else{
                    $('.toast-save-sector').toast('show');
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
            //         url : '{{ url("sector/search") }}',
            //         data:{'search':'no'},
            //         success:function(data){
            //         $('#tsector').html(data);
            //     }
            // })
        </script>
        <script type="text/javascript">
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
        </script>

    @endsection