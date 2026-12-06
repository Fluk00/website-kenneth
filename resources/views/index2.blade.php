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
                	<a href="{{ url('/index')}}">

                    <div class="logo-small">

                        <img src="{{ asset('assets/img/logo_inch.png') }}" alt="">

                        <h5 style="font-family: 'Roboto';font-weight: normal;"><b>in</b>Church</h5>

                    </div>
                    </a>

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

            <!-- welcome user -->

            <div class="row mb-4">

                <div class="col-auto">

                    <div class="avatar avatar-50 shadow rounded-10">

                        <img src="{{ Auth::guard('admin')->user()->photomember }}" alt="">

                    </div>

                </div>

                <div class="col align-self-center ps-0">

                    <h4 class="text-color-theme"><span class="fw-normal">Hi</span>, {{ Auth::guard('admin')->user()->namemember }}</h4>
                    
                    <p class="text-muted">Good Morning</p>

                </div>

            </div>



            <!-- money request received -->

            <div class="row mb-4 hideonprogress">

                <div class="col-12">

                    <div class="card">

                        <div class="card-body">

                            <div class="row">

                                <div class="col-auto">

                                    <div class="avatar avatar-44 shadow-sm rounded-10">

                                        <img src="{{ asset('assets/img/user3.jpg') }}" alt="">

                                    </div>

                                </div>

                                <div class="col align-self-center ps-0">

                                    <p class="small mb-1"><a href="profile.html" class="fw-medium">Shelvey</a> <span

                                            class="text-muted">requested money</span></p>

                                    <p>150 <span class="text-muted">$</span> <small class="text-muted">1 min ago</small>

                                    </p>

                                </div>

                                <div class="col-auto">

                                    <button class="btn btn-44 btn-default shadow-sm">

                                        <i class="bi bi-arrow-up-right-circle"></i>

                                    </button>

                                </div>

                            </div>

                        </div>

                        <div class="row mx-0">

                            <div class="col-12">

                                <div class="progress bg-none h-2 hideonprogressbar" data-target="hideonprogress">

                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="25"

                                        aria-valuemin="0" aria-valuemax="100"></div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            <!-- swiper credit cards -->

            <div class="row mb-3">

                <div class="col-12 px-0">

                    <div class="swiper-container cardswiper">

                        <div class="swiper-wrapper">
                            @foreach($slide as $s)

                            <div class="swiper-slide">

                                <div class="card @if($s->p7 == 1) @elseif($s->p7 == 2) dark-bg @else theme-radial-gradient border-0 @endif">

                                    <div class="card-body">

                                        <div class="row mb-3">

                                            <div class="col-auto align-self-center">

                                                <img src="{{ asset('assets/img/masterocard.png') }}" alt="">{{ $s->p6 }}

                                            </div>

                                            <div class="col align-self-center text-end">

                                                <p class="small">

                                                    <span class="text-uppercase size-10">{{ $s->p4 }}</span><br>

                                                    <span class="text-muted">{{ $s->p5 }}</span>

                                                </p>

                                            </div>

                                        </div>

                                        <div class="row">

                                            <div class="col-12">

                                                <h4 class="fw-normal mb-2">

                                                    {{ $s->p1 }}

                                                </h4>

                                                <p class="mb-0 text-muted size-12">{{ $s->p2 }}</p>

                                                <p class="text-muted size-12">{{ $s->p3 }}</p>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            @endforeach

                        </div>

                    </div>

                </div>

            </div>



            <!-- connection -->

            <div class="row mb-3">

                <div class="col">

                    <h6 class="title">Anniversary </h6>

                </div>

                <div class="col-auto">

                    <a href="userlist.html" class="small">View all</a>

                </div>

            </div>

            <div class="row mb-3">

                <div class="col-12 px-0">

                    <!-- swiper users connections -->

                    <div class="swiper-container connectionwiper">

                        <div class="swiper-wrapper">
                            @foreach($aniv as $a)

                            <div class="swiper-slide">

                                <a href="profile.html" class="card text-center">

                                    <div class="card-body">

                                        <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">

                                            <!-- <img src="{{ asset('assets/img/user4.jpg') }}" alt=""> -->
                                            <img src="{{ $a->image }}" alt="">

                                        </figure>

                                        <p class="text-color-theme size-12 small">{{ substr($a->namemember,0, 10) }} <br>{{ $a->birthdate }}</p>
                                        <!-- <p class="text-color-theme size-12 small">{{ $a->birthdate }}</p> -->

                                    </div>

                                </a>

                            </div>

                            @endforeach

                        </div>

                    </div>

                </div>

            </div>



            <!-- offers banner -->

            <div class="row mb-4">

                <div class="col-12">

                    <div class="card theme-bg text-center">

                        <div class="card-body">

                            <div class="row">

                                <div class="col align-self-center">

                                    <h1>15% OFF</h1>

                                    <p class="size-12 text-muted">

                                        On every bill pay, launch offer get 5% Extra

                                    </p>

                                    <div class="tag border-dashed border-opac">

                                        BILLPAY15OFF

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



            <!-- Dark mode switch -->

            <div class="row mb-4">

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

            </div>



            <!-- Saving targets -->

            <div class="row mb-3">

                <div class="col">

                    <h6 class="title">My Offerings</h6>

                </div>

                <div class="col-auto">



                </div>

            </div>

            <div class="row mb-4">

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="card mb-3">

                        <div class="card-body">

                            <div class="row">

                                <div class="col-auto">

                                    <div class="circle-small">

                                        <div id="circleprogressone"></div>

                                        <div class="avatar avatar-30 alert-primary text-primary rounded-circle">

                                            <i class="bi bi-globe"></i>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-auto align-self-center ps-0">

                                    <p class="small mb-1 text-muted">{{ $offering[0]->p1 }}</p>

                                    <p>{{ $offering[0]->p2 }}</p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="card mb-3">

                        <div class="card-body">

                            <div class="row">

                                <div class="col-auto">

                                    <div class="circle-small">

                                        <div id="circleprogresstwo"></div>

                                        <div class="avatar avatar-30 alert-success text-success rounded-circle">

                                            <i class="bi bi-cash-stack"></i>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-auto align-self-center ps-0">

                                    <p class="small mb-1 text-muted">{{ $offering[1]->p1 }}</p>

                                    <p>{{ $offering[1]->p2 }}</p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-12 col-md-4 col-lg-6">

                    <div class="card">

                        <div class="card-body">

                            <div class="row">

                                <div class="col-auto">

                                    <div class="avatar avatar-40 alert-danger text-danger rounded-circle">

                                        <i class="bi bi-house"></i>

                                    </div>

                                </div>

                                <div class="col align-self-center ps-0">

                                    <div class="row mb-2">

                                        <div class="col">

                                            <p class="small mb-1 text-muted">{{ $offering[2]->p1 }}</p>

                                    		<p>{{ $offering[2]->p2 }} %</p>

                                        </div>

                                        <div class="col-auto text-end">

                                            <p class="small text-muted mb-0">{{ $offering[2]->p3 }}</p>

                                            <p class="small">{{ $offering[2]->p4 }}</p>

                                        </div>

                                    </div>

                                    <?php 
                                    	$ofer = $offering[2]->p2; 

                                    ?>

                                    <div class="progress alert-danger h-4">

                                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $ofer.'%'  }}" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            <!-- Transactions -->

            <div class="row mb-3">

                <div class="col">

                    <h6 class="title">Upcoming Events<br><small class="fw-normal text-muted">Today, 24 Aug 2021</small>

                    </h6>

                </div>

                <div class="col-auto align-self-center">

                    <a href="transactions.html" class="small">View all</a>

                </div>

            </div>

            <div class="row mb-4">

                <div class="col-12 px-0">

                    <ul class="list-group list-group-flush bg-none">
                    	@foreach($events as $e)

                        <li class="list-group-item">

                            <div class="row">

                                <div class="col-auto">

                                    <div class="avatar avatar-50 shadow rounded-10 ">

                                        <img src="{{ asset('assets/img/company4.jpg') }}" alt="">

                                    </div>

                                </div>

                                <div class="col align-self-center ps-0">

                                    <p class="text-color-theme mb-0">{{ $e->p1 }}</p>                                   

                                    <p class="text-muted size-12">{{ $e->p2 }}</p>

                                </div>                                

                                <div class="col align-self-center text-end">

                                    <p class="mb-0">{{ $e->p3 }}</p>                                   

                                    <p class="text-muted size-12">{{ $e->p4 }}</p>

                                </div>

                            </div>

                        </li>
                        @endforeach

                        

                    </ul>

                </div>

            </div>



            <!-- Blogs -->

            <div class="row mb-3">

                <div class="col">

                    <h6 class="title">News and Articles</h6>

                </div>

                <div class="col-auto align-self-center">

                    <a href="blog.html" class="small">Read more</a>

                </div>

            </div>

            <div class="row">
                @foreach($news as $n)

                <div class="col-12 col-md-6 col-lg-4">

                    <a href="{{ url('/news/detail/'.$n->id_news) }}" class="card mb-3">

                        <div class="card-body">

                            <div class="row">

                                <div class="col-auto">

                                    <div class="avatar avatar-60 shadow-sm rounded-10 coverimg">

                                        <img src="{{ $n->photonews }}" alt="">

                                    </div>

                                </div>

                                <div class="col align-self-center ps-0">

                                    <p class="text-color-theme mb-1">{{ $n->title }}</p>                                   

                                    <p class="text-muted size-12">{{ $n->content }}</p>

                                </div>

                            </div>

                        </div>

                    </a>

                </div>

                @endforeach


            </div>



        </div>

    </main>

    @endsection