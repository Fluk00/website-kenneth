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

                <h5>Video</h5>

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

    <!-- top video -->
    <div class="main-container container pt-0">

        <div class="container chat-list">
            <div class="row no-margin center-chat">
                <div class="col-12">
                    <div class="chat-block">
                        <div class="row">
                            <div class="col">
                                <div class="mw-100 position-relative mb-2 figure">
                                    <!-- <div class="position-absolute start-50 top-50 translate-middle z-index-1">
                                        <button class="avatar avatar-36 rounded-circle p-0 btn btn-danger text-white shadow-sm m-2 mx-0 videoplaybtn">
                                            <i class="bi bi-play"></i>
                                        </button>
                                    </div> -->
                                    <iframe width="1600" height="500" src="https://www.youtube.com/embed/uCMcIvbW9e0" allowfullscreen></iframe>
                                </div>
                                Hows are you? FiMobile we were waited since long to be here.
                            </div>

                        </div>
                    </div>
                    <div class="col-12">
                        <p class="text-muted small time"><i class="bi bi-check-all text-primary"></i> 8:00 pm</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- top video -->
    <br>
    <!-- main page content -->
    <div class="main-container container">

        <!-- service provider -->
        <div class="row mb-3">
            <div class="col">
                <h6 class="title">Some Videos of Webinar</h6>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12 px-0">
                <!-- swiper users connections -->
                <div class="swiper-container connectionwiper">
                    <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <a href="https://www.youtube.com/watch?v=etEM9ejbbms" class="card text-center" target="_blank">
                            <div class="card-body">
                                <div class="avatar avatar-50 shadow-sm mb-2 rounded-10 theme-bg text-white">
                                    <img src="https://i.ytimg.com/vi/etEM9ejbbms/default.jpg" alt="Video YouTube" />
                                </div>
                                <p class="text-color-theme size-12 small">Membership 1</p>
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="https://www.youtube.com/watch?v=1Fj01wo1Qak" class="card text-center" target="_blank">
                            <div class="card-body">
                                <div class="avatar avatar-50 shadow-sm mb-2 rounded-10 theme-bg text-white">
                                    <img src="https://i.ytimg.com/vi/1Fj01wo1Qak/default.jpg" alt="Video Youtube"/>
                                </div>
                                <p class="text-color-theme size-12 small">Membership 2</p>
                            </div>
                        </a>
                    </div>
                        <div class="swiper-slide">
                            <a href="https://www.youtube.com/watch?v=uCMcIvbW9e0" class="card text-center" target="_blank">
                                <div class="card-body">
                                    <div class="avatar avatar-50 shadow-sm mb-2 rounded-10 theme-bg text-white">
                                        <img src="https://i.ytimg.com/vi/uCMcIvbW9e0/default.jpg" alt="Video Youtube"/>
                                    </div>
                                    <p class="text-color-theme size-12 small">E-budget 1</p>
                                </div>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="https://www.youtube.com/watch?v=5Goy9muhZzY" class="card text-center" target="_blank">
                                <div class="card-body">
                                    <div class="avatar avatar-50 shadow-sm mb-2 rounded-10 theme-bg text-white">
                                        <img src="https://i.ytimg.com/vi/5Goy9muhZzY/default.jpg" alt="Video Youtube"/>
                                    </div>
                                    <p class="text-color-theme size-12 small">&nbsp;&nbsp;&nbsp;E-budget 2&nbsp;&nbsp;&nbsp;</p>
                                </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="https://www.youtube.com/watch?v=pycCE75DADM" class="card text-center" target="_blank">
                                <div class="card-body">
                                    <div class="avatar avatar-50 shadow-sm mb-2 rounded-10 theme-bg text-white">
                                        <img src="https://i.ytimg.com/vi/pycCE75DADM/default.jpg" alt="Video Youtube"/>
                                    </div>
                                    <p class="text-color-theme size-12 small">&nbsp;&nbsp;&nbsp;E-budget 3&nbsp;&nbsp;&nbsp;</p>
                                </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="https://www.youtube.com/shorts/jHhcWRE3Ywo" class="card text-center" target="_blank">
                                <div class="card-body">
                                    <div class="avatar avatar-50 shadow-sm mb-2 rounded-10 theme-bg text-white">
                                        <img src="https://i.ytimg.com/vi/jHhcWRE3Ywo/default.jpg" alt="Video Youtube"/>
                                    </div>
                                    <p class="text-color-theme size-12 small">&nbsp;&nbsp;&nbsp;Self Service&nbsp;&nbsp;&nbsp;</p>
                                </div>
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="https://www.youtube.com/watch?v=sOTnyUY1h8c" class="card text-center" target="_blank">
                                <div class="card-body">
                                    <div class="avatar avatar-50 shadow-sm mb-2 rounded-10 theme-bg text-white">
                                        <img src="https://i.ytimg.com/vi/sOTnyUY1h8c/default.jpg" alt="Video Youtube"/>
                                    </div>
                                    <p class="text-color-theme size-12 small">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;TAP & GO&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                </div>
                            </a>
                        </div>
                    <!--    <div class="swiper-slide">
                            <a href="https://www.youtube.com/watch?v=sOTnyUY1h8c" class="card text-center" target="_blank">
                                <div class="card-body">
                                    <div class="avatar avatar-50 shadow-sm mb-2 rounded-10 theme-bg text-white">
                                        <img src="https://i.ytimg.com/vi/sOTnyUY1h8c/default.jpg" alt="Video Youtube"/>
                                    </div>
                                    <p class="text-color-theme size-12 small">Creditcard</p>
                                </div>
                            </a>
                        </div> -->

                   <!--     <div class="swiper-slide">
                            <a href="https://www.youtube.com/watch?v=sOTnyUY1h8c" class="card text-center" target="_blank">
                                <div class="card-body">
                                    <div class="avatar avatar-50 shadow-sm mb-2 rounded-10 theme-bg text-white">
                                        <img src="https://i.ytimg.com/vi/sOTnyUY1h8c/default.jpg" alt="Video Youtube"/>
                                    </div>
                                    <p class="text-color-theme size-12 small">DTH</p>
                                </div>
                            </a>
                        </div> -->
                     <!--  <div class="swiper-slide">
                            <a href="https://www.youtube.com/watch?v=sOTnyUY1h8c" class="card text-center" target="_blank">
                                <div class="card-body">
                                    <div class="avatar avatar-50 shadow-sm mb-2 rounded-10 theme-bg text-white">
                                        <img src="https://i.ytimg.com/vi/sOTnyUY1h8c/default.jpg" alt="Video Youtube"/>
                                    </div>
                                    <p class="text-color-theme size-12 small">TV</p>
                                </div>
                            </a>
                        </div> -->

                    </div>
                </div>
            </div>
        </div>

        <!-- service provider -->
        <div class="row mb-3">
            <div class="col">
                <h6 class="title">Make Appoinment</h6>
            </div>
            <div class="col-auto">
                <a href="" class="small">Add Service</a>
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-12 col-md-6 col-lg-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-auto">
                                <div class="avatar avatar-44 shadow-sm rounded-10 bg-danger text-white">
                                    <i class="bi bi-phone vm"></i>
                                </div>
                            </div>
                            <div class="col align-self-center ps-0">
                                <p class="mb-0 size-12"><span class="text-color-theme fw-medium">xxxxx88154</span>
                                    <span class="text-muted ">Recharge Expiring</span>
                                </p>
                                <p>50 $ <small class="size-12 text-muted">3 Days remaining</small></p>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-default btn-44 shadow-sm" onclick="window.location.replace('sendmoney3.html');">
                                    <i class="bi bi-arrow-up-right-circle"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-auto">
                                <div class="avatar avatar-44 shadow-sm rounded-10 bg-info text-white">
                                    <i class="bi bi-moisture vm"></i>
                                </div>
                            </div>
                            <div class="col align-self-center ps-0">
                                <p class="mb-0 size-12"><span class="text-color-theme fw-medium">Water Bill</span>
                                    <span class="text-muted ">Upcoming payment</span>
                                </p>
                                <p>NA <small class="size-12 text-muted">13 Days remaining</small></p>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-default btn-44 shadow-sm" onclick="window.location.replace('sendmoney3.html');">
                                    <i class="bi bi-arrow-up-right-circle"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-auto">
                                <div class="avatar avatar-44 shadow-sm rounded-10 bg-warning text-white">
                                    <i class="bi bi-lightning-charge vm"></i>
                                </div>
                            </div>
                            <div class="col align-self-center ps-0">
                                <p class="mb-0 size-12"><span class="text-color-theme fw-medium">Electricity
                                        Bill</span> <span class="text-muted ">Pending payment</span></p>
                                <p>550 $ <small class="size-12 text-muted">3 Days Overdue</small></p>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-default btn-44 shadow-sm" onclick="window.location.replace('sendmoney3.html');">
                                    <i class="bi bi-arrow-up-right-circle"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-auto">
                                <div class="avatar avatar-44 shadow-sm rounded-10 theme-bg text-white">
                                    <i class="bi bi-house vm"></i>
                                </div>
                            </div>
                            <div class="col align-self-center ps-0">
                                <p class="mb-0 size-12"><span class="text-color-theme fw-medium">Home Loan
                                        EMI</span> <span class="text-muted ">Auto</span></p>
                                <p>3510$ <small class="size-12 text-muted">20days remaining</small></p>
                            </div>
                            <div class="col-auto ps-0">
                                <button class="btn btn-default btn-44 shadow-sm" disabled>
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Direct bill -->
        <div class="row mb-3">
            <div class="col">
                <h6 class="title">Direct Bills</h6>
            </div>
        </div>
        <div class="row mb-1 justify-content-center">
            <div class="col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-auto">
                                <div class="avatar avatar-44 shadow-sm rounded-10">
                                    <img src="assets/img/user4.jpg" alt="">
                                </div>
                            </div>
                            <div class="col align-self-center ps-0">
                                <p class="mb-0 text-color-theme">To: Maxartkiller.com</p>
                                <p class="text-muted small">Invoice ID: IDE0515416385</p>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-default btn-44 shadow-sm" onclick="window.location.replace('sendmoney3.html');">
                                    <i class="bi bi-arrow-up-right-circle"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-auto">
                                        <div class="avatar avatar-60 shadow-sm rounded-10 bg-danger text-white">
                                            <img src="assets/img/company3.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col align-self-center ps-0">

                                        <p class="mb-1 text-color-theme">Walmart
                                            <span class="tag bg-warning text-white border-warning py-1 px-2 float-end mt-1">Incomplete</span>
                                        </p>

                                        <div class="row">
                                            <div class="col">118.00</div>
                                            <div class="col-auto align-self-center text-end">
                                                <span class="text-muted size-12 ">Date: 18/07/2021</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Saving targets -->
        <div class="row mb-3">
            <div class="col">
                <h6 class="title">Saving Targets</h6>
            </div>
            <div class="col-auto">

            </div>
        </div>
        <div class="row mb-4">
            <div class="col-12 col-md-6">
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
                            <div class="col align-self-center ps-0">
                                <p class="small mb-1 text-muted">USA Trip</p>
                                <p>60<span class="small">%</span></p>
                            </div>
                            <div class="col-auto align-self-center text-end ps-0">
                                <p class="small mb-1 text-muted">Auto Saving</p>
                                <p>130.00<span class="size-12 text-muted">/month</span></p>
                            </div>
                            <div class="col-auto align-self-center ps-0">
                                <button class="btn btn-default btn-44 shadow-sm" disabled="">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6">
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
                            <div class="col align-self-center ps-0">
                                <p class="small mb-1 text-muted">Car loan</p>
                                <p>85<span class="small">%</span></p>
                            </div>
                            <div class="col-auto align-self-center text-end ps-0">
                                <p class="small mb-1 text-muted">Auto Saving</p>
                                <p>145.00<span class="size-12 text-muted">/month</span></p>
                            </div>
                            <div class="col-auto align-self-center ps-0">
                                <button class="btn btn-default btn-44 shadow-sm" disabled="">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
    <!-- main page content ends -->

    <!-- main page content ends -->

</main>

@endsection