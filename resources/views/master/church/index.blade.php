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

                                    <h1>Institution & Verses</h1>

                                    <p class="size-12 text-muted">
                                        Use Institution to register all Institution that will be listed and attached to original Institution for all member. Institution also will be useful to identify which Institution your visitor/guest comes from. While Verse is need to register Bible's verse that will be sent randomly to members at their birthday. 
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
                        onclick="document.getElementById('statistic_church').style.display = 'flex';
                        document.getElementById('statistic_verse').style.display = 'none';">
                        <span class="d-inline d-sm-none"><i class="bi bi-bank"></i></span>
                        <span class="d-none d-sm-inline d-md-none">Institute</span>
                        <span class="d-none d-md-inline">Institution</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#verse" type="button" 
                        role="tab" aria-controls="church" aria-selected="false"  
                        onclick="document.getElementById('statistic_church').style.display = 'none';
                        document.getElementById('statistic_verse').style.display = 'flex';">
                        <span class="d-inline d-sm-none"><i class="bi bi-bookmark-fill"></i></span>
                        <span class="d-none d-sm-inline d-md-none">Vrse</span>
                        <span class="d-none d-md-inline">Verse</span>
                    </button>
                </li>
            </ul>

            <div class="swiper-container ">
                <div class="summayswiper">
                <!-- STATISTIC church  -->
                    <div class="swiper-wrapper" id="statistic_church">
                        <div class="swiper-slide">
                            <a class="statistik_all" id="church-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_church[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_active" id="church-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_church[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_inactived" id="church-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_church[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_used" id="church-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_church[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_unused" id="church-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_church[0]->Unused }}</h6>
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
                <!-- STATISTIC church -->
                    <div class="swiper-wrapper" id="statistic_verse" style="display: none;">
                        <div class="swiper-slide">
                            <a class="statistik_all" id="verse-1">
                            <div class="card shadow-sm mb-4 alert-primary">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-primary text-white rounded-circle">
                                                <i class="bi bi-archive"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_verse[0]->All }}</h6>
                                            <p class="text-muted small">All</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_active" id="verse-1">
                            <div class="card shadow-sm mb-4 alert-success">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-success text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_verse[0]->Active }}</h6>
                                            <p class="text-muted small">Active</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_inactived" id="verse-1">
                            <div class="card shadow-sm mb-4 alert-warning">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-warning text-white rounded-circle">
                                                <i class="bi bi-card-checklist"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_verse[0]->Inactive }}</h6>
                                            <p class="text-muted small">Inactive</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_used" id="verse-1">
                            <div class="card shadow-sm mb-4 alert-info">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-secondary text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_verse[0]->Used }}</h6>
                                            <p class="text-muted small">Used</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="statistik_unused" id="verse-1">
                            <div class="card shadow-sm mb-4 alert-danger">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-40 bg-danger text-white rounded-circle">
                                                <i class="bi bi-bar-chart"></i>
                                            </div>
                                        </div>
                                        <div class="col px-0">
                                            <h6 class="mb-0">{{ $statistic_verse[0]->Unused }}</h6>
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
                            <a onclick="document.getElementById('cardTambah').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div>
                    </div>
                    <div class="row card card-body" id="cardTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data Church</h5>
                        <form class="was-validated needs-validation" method="POST" action="{{ route('church.store') }}">

                        @csrf

                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <select class="form-control" required required name="id_city">
                                @foreach($city as $item)
                                    <option value="{{ $item->id_city }}">{{ $item->namecity}}</option>
                                @endforeach
                            </select>
                            <label class="form-control-label" for="namecity">City </label>
                            <p id="namecity1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('namecity')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>


                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" required name="namechurch" id="namechurch" placeholder="Name church : ">
                            <label class="form-control-label" for="namechurch">Name church </label>
                            <p id="namechurch1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('namechurch')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('notechurch') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required required name="address"  id="address" placeholder="address">
                            <label class="form-control-label" for="address">Address church </label>
                            <p id="address1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('address')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('ph1') is-invalid @enderror mb-3">
                            <input type="number" class="form-control " required required name="ph1" id="ph1" placeholder="ph1">
                            <label class="form-control-label" for="ph1">Phone 1 </label>
                            <p id="ph11" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('ph1')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('ph2') is-invalid @enderror mb-3">
                            <input type="number" class="form-control " required required name="ph2"  id="ph2" placeholder="ph2">
                            <label class="form-control-label" for="ph2">Phone 2 </label>
                            <p id="ph21" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('ph2')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('email') is-invalid @enderror mb-3">
                            <input type="email" class="form-control " required required name="email"  id="email" placeholder="email">
                            <label class="form-control-label" for="email">Email </label>
                            <p id="email1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('email')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('website') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required required name="website"  id="website" placeholder="website">
                            <label class="form-control-label" for="website">Website </label>
                            <p id="website1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('website')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('contacthp') is-invalid @enderror mb-3">
                            <input type="number" class="form-control " required required name="contacthp"  id="contacthp" placeholder="contacthp">
                            <label class="form-control-label" for="contacthp">Contact Hp </label>
                            <p id="contacthp1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('contacthp')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('contactname') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required required name="contactname"  id="contactname" placeholder="contactname">
                            <label class="form-control-label" for="contactname">Contact Name </label>
                            <p id="contactname1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('contactname')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('pastorname') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required required name="pastorname"  id="pastorname" placeholder="pastorname">
                            <label class="form-control-label" for="pastorname">Pastor Name </label>
                            <p id="pastorname1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('pastorname')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('pastorhp') is-invalid @enderror mb-3">
                            <input type="number" class="form-control " required required name="pastorhp"  id="pastorhp" placeholder="pastorhp">
                            <label class="form-control-label" for="pastorhp">Pastor Hp </label>
                            <p id="pastorhp1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('pastorhp')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('lat') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required required name="lat"  id="lat" placeholder="lat">
                            <label class="form-control-label" for="lat">Lattitude </label>
                            <p id="lat1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('lat')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('long') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required required name="long"  id="long" placeholder="long">
                            <label class="form-control-label" for="long">Logtitude </label>
                            <p id="long1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('long')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('image') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required required name="image"  id="image" placeholder="image">
                            <label class="form-control-label" for="image">Image </label>
                            <p id="image1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('image')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('notechurch') is-invalid @enderror mb-3">
                            <textarea required name="notechurch" class="form-control" id="notechurch"></textarea>
                            <label class="form-control-label" for="notechurch">Note Church </label>
                            <p id="notechurch1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('notechurch')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <button type="button" onclick="savechurch()" class="btn btn-lg btn-default  w-100 mb-2 shadow">Save</button>
                            </div>
                            <div class="col-6">
                                <button type="reset" class="btn btn-lg btn-danger w-100  shadow text-white" onclick="document.getElementById('cardTambah').style.display = 'none'">Cancel</button>
                            </div>
                        </div>

                        <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                            <div class="toast toast-save-church mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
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
                        <input type="text" class="form-control " id="searchchurch" placeholder="Search">
                        <label class="form-control-label" for="search">Search church</label>
                        <p id="search1" class="text-danger" style="display: none;">Please fill in this field</p>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tchurch">
                                @foreach($church as $item)
                                <li class="list-group-item">
                                    <a href="{{ url('church/detail/'.$item->id_church)}}">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                    <?php 
                                                        $thumbnail = "";
                                                        $teks = $item->namechurch;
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
                                                <p class="text-color-theme mb-0">{{ $item->namechurch }}</p>
                                                <p class="text-muted size-12">{{ $item->notechurch }}</p>
                                            </div>
                                            <div class="col align-self-top text-end">
                                                <p class="size-12 mb-0">{{ $item->createddate }}</p>
                                                <p class="size-12">
                                                    {{ 'Used' }}
                                                    @if($item->isused == 1)  
                                                    <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>  
                                                    @else
                                                    <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                    @endif
                                                    {{ 'Active' }}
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

                <div class="tab-pane fade" id="verse" role="tabpanel">
                    

                    <!-- Transactions -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6 class="title">Transactions</h6>
                        </div>                        
                        <div class="col-auto bg-default"> 
                            
                            <a onclick="document.getElementById('verseTambah').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                            <!-- <a href="#" class="small">Add New</a> -->
                        </div>
                    </div>
                    <div class="row card card-body" id="verseTambah" style="display: none;">
                        <h5 class="title mb-3">Tambah Data verse</h5>
                        <form class="was-validated needs-validation" method="POST" action="{{ route('verse.store') }}">

                        @csrf

                        <div class="form-group form-floating mb-3 is-valid @error('password') is-invalid @enderror">
                            <input type="text" class="form-control" required name="verse" id="verse" placeholder="Name verse : ">
                            <label class="form-control-label" for="verse">Verse Name </label>
                            <p id="verse1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('versename')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"
                                    data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div>
                        <div class="form-group form-floating is-valid @error('versecontent') is-invalid @enderror mb-3">
                            <input type="text" class="form-control " required name="versecontent" id="versecontent" placeholder="versecontent">
                            <label class="form-control-label" for="versecontent">Verse Content </label>
                            @error('versecontent')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                            <p id="versecontent1" class="text-danger" style="display: none;">Please fill in this field</p>
                        </div>

                        <!-- <div class="form-group form-floating is-valid @error('prefixverse') is-invalid @enderror mb-3">
                            <select required name="isactivated" class="form-control" required>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <label class="form-control-label" for="prefixverse">Status </label>
                            <p id="prefixverse1" class="text-danger" style="display: none;">Please fill in this field</p>
                            @error('prefixverse')
                                <button type="button" class="text-danger tooltip-btn" data-bs-toggle="tooltip"data-bs-placement="left" title="{{ $message }}" id="passworderror">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            @enderror
                        </div> -->

                        <div class="row">
                            <div class="col-6">
                                <button type="button" onclick="saveverse()"  class="btn btn-lg btn-default  w-100 mb-2 shadow">Save</button>
                            </div>
                            <div class="col-6">
                                <button type="reset" class="btn btn-lg btn-danger w-100  shadow text-white" onclick="document.getElementById('verseTambah').style.display = 'none'">Cancel</button>
                            </div>
                        </div>

                        <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                            <div class="toast toast-save-verse mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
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
                        <input type="text" class="form-control " id="searchverse" required name="searchverse" placeholder="Search">
                        <label class="form-control-label" for="search">Search verse</label>
                        <p id="search1" class="text-danger" style="display: none;">Please fill in this field</p>
                        <button type="button" class="text-color-theme tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 px-0">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tverse">
                                    @foreach($verse as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('verse/detail/'.$item->id_verse)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php 
                                                            $thumbnail = "";
                                                            $teks = $item->verse;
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
                                                    <p class="text-color-theme mb-0">{{ $item->verse }}</p>
                                                    <p class="text-muted size-12">{{ $item->versecontent }}</p> 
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
            $('#searchverse').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("verse/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tverse').html(data);
                    }
                });
            })
            $('#searchchurch').on('keyup',function(){
                // console.log('ok')
                $value=$(this).val();
                    $.ajax({
                        type : 'get',
                        url : '{{ url("church/search") }}',
                        data:{'search':$value},
                        success:function(data){
                        $('#tchurch').html(data);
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
                        $('#tcompass').html(data);
                    }
                });
            })

            function savechurch(){
                // console.log('ok')
                if($('#namechurch').val().length == 0) {
                    $("#namechurch1").css("display", "");
                } else if($('#address').val().length == 0) {
                    $("#address1").css("display", "");
                } else if($('#ph1').val().length == 0) {
                    $("#ph11").css("display", "");
                } else if($('#ph2').val().length == 0) {
                    $("#ph21").css("display", "");
                } else if($('#email').val().length == 0) {
                    $("#email1").css("display", "");
                } else if($('#website').val().length == 0) {
                    $("#website1").css("display", "");
                } else if($('#contacthp').val().length == 0) {
                    $("#contacthp1").css("display", "");
                }else if($('#contactname').val().length == 0) {
                    $("#contactname1").css("display", "");
                }else if($('#pastorname').val().length == 0) {
                    $("#pastorname1").css("display", "");
                }else if($('#pastorhp').val().length == 0) {
                    $("#pastorhp1").css("display", "");
                }else if($('#lat').val().length == 0) {
                    $("#lat1").css("display", "");
                }else if($('#long').val().length == 0) {
                    $("#long1").css("display", "");
                }else if($('#image').val().length == 0) {
                    $("#image1").css("display", "");
                }else if($('#notechurch').val().length == 0) {
                    $("#notechurch1").css("display", "");
                }else{
                    $('.toast-save-church').toast('show');
                    $(".save").show();
                }
            }

            function saveverse(){
                // console.log($('#versecontent1').val().length)
                if($('#verse').val().length == 0) {
                    $("#verse1").css("display", "");
                }

                if($('#versecontent').val().length == 0) {
                    $("#versecontent1").css("display", "");
                }else{
                    // console.log('ok')
                    $('.toast-save-verse').toast('show');
                    $(".save").show();
                }
            }

            // $( document ).ready(function() {
            //     console.log('ok')
            //     $.ajax({
            //         type : 'get',
            //         url : '{{ url("church/search") }}',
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