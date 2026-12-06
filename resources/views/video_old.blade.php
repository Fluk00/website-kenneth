@extends('layouts.app')

    @section('content')

    <!-- Begin page -->

    <main class="h-100 has-header">



        <!-- Header -->

        <header class="header position-fixed">

            <div class="row">

                <div class="col-auto">

                    <button class="btn btn-light btn-44 back-btn" onclick="window.location.replace('profile.html');">

                        <i class="bi bi-arrow-left"></i>

                    </button>

                </div>

                <div class="col align-self-center text-center">

                    <h5>Users List</h5>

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



			<div class="row mb-3">

                <div class="col">

                    <h6 class="title">Transactions<br><small class="fw-normal text-muted">Today, 24 Aug 2021</small>

                    </h6>

                </div>

                <div class="col-auto align-self-center">

                    <a href="transactions.html" class="small">Change to Advanced Search</a>

                </div>

            </div>

			

            <!-- Search -->

            <div class="form-group form-floating mb-3">

                <input type="text" class="form-control " id="search" placeholder="Search">

                <label class="form-control-label" for="search">Search Member (Name/Address/Phone)</label>

                <button type="button" class="text-color-theme tooltip-btn">

                    <i class="bi bi-search"></i>

                </button>

            </div>

			

           

            

            <div class="row mb-4 position-relative bg-dark text-white py-4">

                <div class="card position-absolute start-0 top-0 coverimg h-100 w-100 opacity-5 z-index-0">

                    <img src="assets/img/banner.jpg" alt="">

                </div>

                <div class="col-12 col-md-6 col-lg-4 mx-auto align-self-center z-index-1 text-center">

                    <div class="avatar avatar-80 rounded-circle mx-auto theme-bg mb-3">

                        <i class="bi bi-person-circle size-32"></i>

                    </div>



                    <h4 class=" mb-2">Meet People, Meet the Team</h4>

                    <p class="text-center small">Find desired people profile here.</p>

                </div>

            </div>

			



            <div class="col-12 col-md-12">

                <div class="card mb-4 overflow-hidden shadow-sm bg-primary text-white">

                    <div class="overlay"></div>

                    <!--

                    <div class="coverimg h-100 w-100 position-absolute opacity-5">

                    -->

                    <div class="coverimg h-100 w-100 position-absolute opacity-100">

                        <img src="assets/img/banner.jpg" alt="">

                    </div>

                    <div class="col-12 col-md-6 col-lg-4 mx-auto align-self-center z-index-1 text-center">

                        <div class="avatar avatar-80 rounded-circle mx-auto theme-bg mb-3">

                            <i class="bi bi-person-circle size-32"></i>

                        </div>

    

                        <h4 class=" mb-2">Meet People, Meet the Team</h4>

                        <p class="text-center small">Find desired people profile here.</p>

                    </div>

                    <!--

                    <div class="card-body">

                        <div class="row mb-5">

                            <div class="col align-self-center">

                                <span class="tag">TODAY'S DEVOTIONAL</span>

                            </div>

                            <div class="col-auto">

                                <button class="btn btn-danger text-white btn-44 rounded-circle shadow-sm">

                                    <i class="bi bi-share"></i>

                                </button>

                                <button class="btn btn-success text-white btn-44 rounded-circle shadow-sm">

                                    <i class="bi bi-bookmark"></i>

                                </button>

                            </div>

                        </div>

                        <br>

                        

                        

                        <a href="" class="h4 text-center d-block text-white mb-2">&nbsp;</a>

                        <p class="text-muted text-center">&nbsp;</p>

                        <p class="text-muted text-center">&nbsp;</p>

                        

                        <div class="small">

                            <figure class="avatar avatar-20 rounded mx-1">

                                <img src="{{ url('assets/img/ivansiregar.jpg') }}" alt="">

                            </figure>

                            Ivan Siregar

                        </div>

                        

                    </div>

                    -->

                </div>

            </div>

			

          



            <!-- User list items  -->



            <div class="row">

                <div class="col-6 col-sm-4 col-md-3">

                    <div class="card mb-4 shadow-sm">

                        <div class="card-body text-center">

                            <div class="row align-items-center ">

                                <a href="profile.html " class="col">

                                    <figure class="avatar avatar-80 mx-auto mb-3 rounded-circle">

                                        <img src="assets/img/user1.jpg" alt="">

                                    </figure>

                                </a>

                            </div>

                            <p class="mb-1 text-color-theme text-center">John McMohan</p>

                            <p class="text-small text-muted small">Chief Designer</p>

                        </div>

                    </div>

                </div>

                <div class="col-6 col-sm-4 col-md-3">

                    <div class="card mb-4 shadow-sm">

                        <div class="card-body text-center">

                            <div class="row align-items-center ">

                                <a href="profile.html " class="col">

                                    <figure class="avatar avatar-80 mx-auto mb-3 rounded-circle">

                                        <img src="assets/img/user2.jpg" alt="">

                                    </figure>

                                </a>

                            </div>

                            <p class="mb-1 text-color-theme text-center">Alizee D'Souza</p>

                            <p class="text-small text-muted small">Lead Designer</p>

                        </div>

                    </div>

                </div>

                <div class="col-6 col-sm-4 col-md-3">

                    <div class="card mb-4 shadow-sm">

                        <div class="card-body text-center">

                            <div class="row align-items-center ">

                                <a href="profile.html " class="col">

                                    <figure class="avatar avatar-80 mx-auto mb-3 rounded-circle">

                                        <img src="assets/img/user3.jpg" alt="">

                                    </figure>

                                </a>

                            </div>

                            <p class="mb-1 text-color-theme text-center">Joy Arihant</p>

                            <p class="text-small text-muted small mb-3">UX Designer</p>

                            <button class="btn btn-default btn-sm w-100 shadow-sm">Email</button>

                        </div>

                    </div>

                </div>

                <div class="col-6 col-sm-4 col-md-3">

                    <div class="card mb-4 shadow-sm">

                        <div class="card-body text-center">

                            <div class="row align-items-center ">

                                <a href="profile.html " class="col">

                                    <figure class="avatar avatar-80 mx-auto mb-3 rounded-circle">

                                        <img src="assets/img/user1.jpg" alt="">

                                    </figure>

                                </a>

                            </div>

                            <p class="mb-1 text-color-theme text-center">Joy Arihant</p>

                            <p class="text-small text-muted small mb-3">UX Designer</p>

                            <button class="btn btn-light shadow-sm w-100 shadow-sm">Send WA</button>

                        </div>

                    </div>

                </div>

            </div>

            <div class="row">

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">

                    <div class="card mb-4 shadow-sm">

                        <div class="card-body text-center">

                            <div class="row align-items-center ">

                                <a href="profile.html " class="col">

                                    <figure class="avatar avatar-100 mx-auto mb-3 rounded-circle">

                                        <img src="assets/img/user1.jpg" alt="">

                                    </figure>

                                </a>

                            </div>

                            <p class="card-title mb-1 text-color-theme text-center">John McMohan</p>

                            <p class="text-small text-muted small">Chief Designer</p>

                            <p class="mb-4">Lorem ipsum dolor sit amet, consec tetur adipisicing elit, sed eiusmod exercitation

                                ullamco.</p>



                            <div class="row">

                                <div class="col d-grid">

                                    <button class="btn btn-default shadow-sm">Email</button>

                                </div>

                                <div class="col d-grid">

                                    <a href="chat-message.html" class="btn btn-light shadow-sm">Send WA</a>

                                </div>

                            </div>

                        </div>

                        <div class="card-footer text-center">

                            <a href="" class="text-muted mx-2"><i class="bi bi-facebook"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-twitter"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-linkedin"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-envelope"></i></a>

                        </div>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">

                    <div class="card mb-4 shadow-sm">

                        <div class="card-body text-center">

                            <div class="row align-items-center ">

                                <a href="profile.html " class="col">

                                    <figure class="avatar avatar-100 mx-auto mb-3 rounded-circle">

                                        <img src="assets/img/user2.jpg" alt="">

                                    </figure>

                                </a>

                            </div>

                            <p class="card-title mb-1 text-color-theme text-center">Alizee D'Souza</p>

                            <p class="text-small text-muted small">Lead Designer</p>

                            <p class="mb-4">Lorem ipsum dolor sit amet, consec tetur adipisicing elit, sed eiusmod exercitation

                                ullamco.</p>



                            <div class="row">

                                <div class="col d-grid">

                                    <button class="btn btn-default shadow-sm">Email</button>

                                </div>

                                <div class="col d-grid">

                                    <a href="chat-message.html" class="btn btn-light shadow-sm">Send WA</a>

                                </div>

                            </div>

                        </div>

                        <div class="card-footer text-center">

                            <a href="" class="text-muted mx-2"><i class="bi bi-facebook"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-twitter"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-linkedin"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-envelope"></i></a>

                        </div>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">

                    <div class="card mb-4 shadow-sm">

                        <div class="card-body text-center">

                            <div class="row align-items-center ">

                                <a href="profile.html " class="col">

                                    <figure class="avatar avatar-100 mx-auto mb-3 rounded-circle">

                                        <img src="assets/img/user3.jpg" alt="">

                                    </figure>

                                </a>

                            </div>

                            <p class="card-title mb-1 text-color-theme text-center">Joy Arihant</p>

                            <p class="text-small text-muted small">UX Designer</p>

                            <p class="mb-4">Lorem ipsum dolor sit amet, consec tetur adipisicing elit, sed eiusmod exercitation

                                ullamco.</p>



                            <div class="row">

                                <div class="col d-grid">

                                    <button class="btn btn-default shadow-sm">Email</button>

                                </div>

                                <div class="col d-grid">

                                    <a href="chat-message.html" class="btn btn-light shadow-sm">Send WA</a>

                                </div>

                            </div>

                        </div>

                        <div class="card-footer text-center">

                            <a href="" class="text-muted mx-2"><i class="bi bi-facebook"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-twitter"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-linkedin"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-envelope"></i></a>

                        </div>

                    </div>

                </div>

            </div>



        </div>

        <!-- main page content ends -->

    </main>

    @endsection
