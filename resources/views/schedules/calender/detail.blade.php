@extends('layouts.app')



    @section('content')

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

                    <h5>event</h5>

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

                            <figure class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                <?php 
                                    $thumbnail = "";
                                    $teks = 'saya';
                                                            // code...
                                    if ('saya' == "") {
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
                                        echo '<img src="'.url('saya').'" alt="">';
                                    }
                                ?>

                            </figure>

                        </div>

                        <div class="col px-0 align-self-center">

                            <h3 class="mb-0 text-color-theme">{{ 'saya' }}</h3>

                            <p class="text-muted ">{{ 'saya' }}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted ">

                        {{ 'saya' }}

                    </p>

                </div>

            </div>



            <!-- profile information -->

            

            <div class="row h-100 mb-4">
                
                
                <!-- EXPERTISE -->
        
                <div class="row mb-3" id="pagecommission">
                    <div class="col">
                        <h6>Agenda Information</h6>
                    </div>
                    <div class="col-auto bg-default"> 
                        <!--
                        <a onclick="document.getElementById('commissionTambah').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                        -->
                        <!-- <a href="#" class="small">Add New</a> -->
                    </div>
                </div>
                
                <div class="row h-100 mb-4">
                    
                    <div class="">
                        <div class="col-12">
                            <div class="card shadow-sm mb-4">
                             
                                <div class="card-body">
                                    
                                    <div class="row">
                                        
                                        <div class="col-3 col-md-3 col-lg-3">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Event Type</h6>
                                                <p class="text-muted small">Cantumkan namanya di sini</p>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="col-3 col-md-3 col-lg-3">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Event Name</h6>
                                                <p class="text-muted small">Cantumkan keterangannya di sini</p>
                                            </div>
                                        </div>
                                        
                                        <div class="col-3 col-md-3 col-lg-3">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Keynote Speaker</h6>
                                                <p class="text-muted small">Cantumkan namanya di sini</p>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="col-3 col-md-3 col-lg-3">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Notes</h6>
                                                <p class="text-muted small">Cantumkan keterangannya di sini</p>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    
                                    
                                    <div class="row">
                                        
                                        <div class="col-3 col-md-3 col-lg-3">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Expertise Name</h6>
                                                <p class="text-muted small">Cantumkan namanya di sini</p>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="col-3 col-md-3 col-lg-3">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Remark</h6>
                                                <p class="text-muted small">Cantumkan keterangannya di sini</p>
                                            </div>
                                        </div>
                                        
                                        <div class="col-3 col-md-3 col-lg-3">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Expertise Name</h6>
                                                <p class="text-muted small">Cantumkan namanya di sini</p>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="col-3 col-md-3 col-lg-3">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Remark</h6>
                                                <p class="text-muted small">Cantumkan keterangannya di sini</p>
                                            </div>
                                        </div>
                                        
                                         <div class="col-3 col-md-3 col-lg-3">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Schedule</h6>
                                                <p class="text-muted small">Cantumkan Tanggal dan Jam</p>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="col-3 col-md-3 col-lg-3">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Remark</h6>
                                                <p class="text-muted small">Cantumkan keterangannya di sini</p>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    
                                </div>
                        
                            </div>
                            
                        </div>
                        
                    </div>
                    
                </div>
                
                
                
            </div>


            


            <div class="row h-100 ">

                <div class="col-12 mb-12">
                    <a  class="btn btn-lg btn-default w-100 mb-4 shadow" href="{{ url('event/edit/'.'saya') }}">Close</a>

                </div>

            </div>





        </div>

        <!-- main page content ends -->



    </main>

    @endsection