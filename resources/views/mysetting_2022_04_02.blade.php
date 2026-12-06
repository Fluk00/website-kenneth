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
                    <h5>Settings</h5>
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

            <!-- user information -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <div class="row">
                        <div class="col-auto">
                            <figure class="avatar avatar-60 rounded-10">
                                <img src="assets/img/user1.jpg" alt="">
                            </figure>
                        </div>
                        <div class="col px-0 align-self-center">
                            <h3 class="mb-0 text-color-theme">Maxartkiller</h3>
                            <p class="text-muted ">New York City, US</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted ">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque sollicitudin dignissim
                        nisi, eget malesuada ligula ultricies sit amet. Suspendisse efficitur ex eu est placerat mattis.
                    </p>
                </div>
            </div>

            <!-- profile information -->
            <div class="row mb-3">
                <div class="col">
                    <h6>Basic Information</h6>
                </div>
            </div>
            <div class="row h-100 mb-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-floating mb-3">
                        <select class="form-control" id="country">
                            <option selected>United States (+1)</option>
                            <option>United Kingdoms (+44)</option>
                        </select>
                        <label for="country">Contry</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" value="Maxartkiller" placeholder="Name" id="names">
                        <label for="names">Name</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" value="Doe" placeholder="Surname" id="surnames">
                        <label for="surnames">Surname</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating mb-3">
                        <input type="text" class="form-control" value="info@maxartkiller.com"
                            placeholder="Email or Phone" id="emailphone">
                        <label for="emailphone">Email or Phone</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating">
                        <input type="file" class="form-control" id="fileupload">
                        <label for="fileupload">Uplaod File</label>
                    </div>
                </div>
            </div>
          

            <!-- Email Notifications settings -->
            <div class="row mb-3">
                <div class="col">
                    <h6>Notification Receive</h6>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm mb-4">
                        <ul class="list-group list-group-flush bg-none">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-auto pr-0 align-self-center text-end">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="darkmodeswitch">
                                            <label class="form-check-label" for="settingscheck1"></label>
                                        </div>
                                    </div>
                                    <div class="col ps-0">
                                        <h6 class="mb-1">Activate Dark Mode</h6>
                                        <p class="text-muted small">Default will be in dark mode as for night vision</p>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-auto pr-0 align-self-center text-end">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="settingscheck3">
                                            <label class="form-check-label" for="settingscheck3"></label>
                                        </div>
                                    </div>
                                    <div class="col ps-0">
                                        <h6 class="mb-1">Profile Avaialability</h6>
                                        <p class="text-muted small">Everyone can see my full profile in search. Allthough full profile, it shows only name, phone, address and map, email, gender, blood type. Other confidential data will not be shown.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-auto pr-0 align-self-center text-end">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="settingscheck2" checked>
                                            <label class="form-check-label" for="settingscheck2"></label>
                                        </div>
                                    </div>
                                    <div class="col ps-0">
                                        <h6 class="mb-1">Devotional Notification</h6>
                                        <p class="text-muted small">Receive devotinal notification to my email.</p>
                                    </div>
                                </div>
                            </li>
                            
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-auto pr-0 align-self-center text-end">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="settingscheck4">
                                            <label class="form-check-label" for="settingscheck4"></label>
                                        </div>
                                    </div>
                                    <div class="col ps-0">
                                        <h6 class="mb-1">Usher Enabled</h6>
                                        <p class="text-muted small">Activate my features as usher.</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row h-100 ">
                <div class="col-12 mb-4">
                    <a href="settings.html" target="_self" class="btn btn-default btn-lg w-100">Update</a>
                </div>
            </div>


        </div>
        <!-- main page content ends -->

    </main>
    <!-- Page ends-->

@endsection