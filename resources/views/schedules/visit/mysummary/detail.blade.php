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

                    <h5>Region</h5>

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
                                    $teks = $region[0]->nameregion;
                                                            // code...
                                    if ($region[0]->thumbnail == "") {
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
                                        echo '<img src="'.url($region[0]->thumbnail).'" alt="">';
                                    }
                                ?>

                            </figure>

                        </div>

                        <div class="col px-0 align-self-center">

                            <h3 class="mb-0 text-color-theme">{{ $region[0]->nameregion }}</h3>

                            <p class="text-muted ">LU : {{ $region[0]->updateddate }}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted ">

                        {{ $region[0]->noteregion }}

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

                        <select class="form-control" id="country" readonly>

                            <option selected>{{ $region[0]->nameregion }}</option>

                        </select>

                        <label for="country">Region</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <textregion class="form-control" readonly>{{$region[0]->noteregion}}</textregion>

                        <!-- <input type="text" class="form-control" readonly value="{{ $region[0]->noteregion }}" placeholder="Name" id="names"> -->

                        <label for="names">Note region</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $region[0]->prefixregion }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Prefix region</label>

                    </div>

                </div>

                <!-- <div class="col-12 col-md-6 col-lg-4">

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

                </div> -->

            </div>



            <!-- add edit address form -->

            <div class="row mb-3">

                <div class="col">

                    <h6>Track Changes</h6>

                </div>

            </div>

            <div class="row">

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $region[0]->createdby }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Created By</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $region[0]->createddate }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Created Date</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="@if($region[0]->isused == 1) Yes @else No @endif"  placeholder="Surname" id="surnames">

                        <label for="surnames">Is Used</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $region[0]->updatedby }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Updated By</label>

                    </div>

                </div>
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $region[0]->updateddate }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Updated Date</label>

                    </div>

                </div>


                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="@if($region[0]->isactivated == 1) Yes @else No @endif"  placeholder="Surname" id="surnames">

                        <label for="surnames">Is Activated</label>

                    </div>

                </div>

                

            </div>


            <div class="row h-100 ">

                <div class="col-6 mb-4">
                    <a  class="btn btn-lg btn-default w-100 mb-4 shadow" href="{{ url('region/edit/'.$region[0]->id_region) }}">Edit</a>

                </div>
                <div class="col-6 mb-4">
                    <button class="btn btn-lg btn-danger w-100 shadow text-white delete-data" id="region-{{ $region[0]->id_region }}" type="button">Delete</button>
                </div>

            </div>





        </div>

        <!-- main page content ends -->



    </main>

    @endsection