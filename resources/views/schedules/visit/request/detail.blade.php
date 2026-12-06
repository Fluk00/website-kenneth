@extends('layouts.app')


    @section('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A==" crossorigin="" />
        <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js" integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA==" crossorigin=""></script>
        <style>
            #map {
                width: 100%;
                height:200px;
            }
        </style>

    @endsection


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

                    <h5>Request</h5>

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
                                    $teks = $request[0]->namerequest;
                                                            // code...
                                    if ($request[0]->visiteeimage_1 == "") {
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
                                        echo '<img src="'.url($request[0]->visiteeimage_1).'" alt="">';
                                    }
                                ?>

                            </figure>

                        </div>

                        <div class="col px-0 align-self-center">

                            <h3 class="mb-0 text-color-theme">{{ $request[0]->namerequest }}</h3>

                            <p class="text-muted "><span class="badge bg-primary fw-light">Visitee Info</span> &nbsp;<i class="bi bi-person" style="padding-right: 3px;padding-left: 2px;background-color: deepskyblue;border-radius: 100%;"></i> {{ $request[0]->namevisitee }} &nbsp;  <a href="https://wa.me/+62{{ substr($request[0]->visiteephonesvisit,1) }}" style="color: black !important;"><i class="bi bi-whatsapp icon-large icon-success" style="padding-right: 4px;padding-left: 4px;padding-bottom: 1px;background-color: lightgreen;border-radius: 100%;"></i> Mobile: {{ $request[0]->visiteephonesvisit }}</a></p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted ">

                        {{ $request[0]->visiteeaddressvisit }}

                    </p>

                </div>

            </div>



            <!-- profile information -->
            
            
            <div class="row h-100 mb-4">   
            
                <div class="row mb-3">
                    <div class="col">
                        <h6>Visitation Data</h6>
                    </div>
                </div>
                
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly name="namevisitee" value="{{ $request[0]->namerequest }}" placeholder="Name" id="namevisitee">
                        <label for="names">Title</label>
                        <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly name="namevisitee" value="{{ $request[0]->namevisreason }}" placeholder="Name" id="namevisitee">
                        <label for="names">Alasan</label>
                        <p class="text-danger" id="id_visreason1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly name="namevisitee" value="{{ $request[0]->namevisprivacy }}" placeholder="Name" id="namevisitee">
                        <label for="names">Lingkup</label>
                        <p class="text-danger" id="id_visprivacy1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly name="namevisitee" value="{{ $request[0]->namevispriority }}" placeholder="Name" id="namevisitee">
                        <label for="names">Urgency</label>
                        <p class="text-danger" id="id_vispriority1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="date" class="form-control" readonly name="waktukunjungan" value="{{ $request[0]->datepreferable }}" placeholder="Name" id="waktukunjungan">
                        <label for="names">Permintaan Kunjungan Pada Tanggal</label>
                        <p class="text-danger" id="waktukunjungan1" style="display: none;">Please fill in this field</p>
                    </div>
                </div> 
                
                
                <div class="row mb-3">
                    <div class="col">
                        <h6>Visitee Data</h6>
                    </div>
                </div>
            
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" readonly name="namevisitee" value="{{ $request[0]->namerequest }}" placeholder="Name" id="namevisitee">
                            <label for="names">Title</label>
                            <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <!--
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <select class="form-control" name="id_gender" id="id_gender" readonly>
                                @foreach($gender as $item)
                                <option value="{{ $item->id_gender }}" @if($item->id_gender == $request[0]->visiteegender) selected @endif>{{ $item->namegender }}</option>
                                @endforeach
                            </select>
                            <label for="names">Gender</label>
                            <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    -->
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" readonly name="visiteephonehone" placeholder="Name" id="visiteephonehone"  value="{{ $request[0]->namegender }}">
                            <label for="names">Gender</label>
                            <p class="text-danger" id="visiteephonehone1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" readonly name="visiteeage" placeholder="Name" id="visiteeage"  value="{{ $request[0]->visiteeage }}">
                            <label for="names">Age</label>
                            <p class="text-danger" id="visiteeage1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" readonly name="visiteephonehone" placeholder="Name" id="visiteephonehone"  value="{{ $request[0]->visiteephonesvisit }}">
                            <label for="names">Phone Number</label>
                            <p class="text-danger" id="visiteephonehone1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    
                    
                    
                    <div class="col-6 col-md-6 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" value="{{ $request[0]->visiteeimage }}" name="file" id="upload-image" readonly>
                            <label for="upload-image">Gambar</label>
                            <p class="text-danger" id="upload-image1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    
                    <div class="col-6 col-md-6 col-lg-6">
                        <a onclick="$('#modal_personnel').modal('show')">
                        <div class="form-group form-floating  mb-3">
                            <img src="{{ url($request[0]->visiteeimage) }}" style="height: 70px;">
                            <!-- <label for="author">Munculkan fotonya di sini</label> -->
                            <p class="text-danger" id="author1" style="display: none;">Munculkan fotonya di sini</p>
                        </div>
                        </a>
                    </div>
                    
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="form-group form-floating  mb-3">
                            <textarea id="" cols="4" rows="4" readonly class="form-control">{{ $request[0]->noterequest }}</textarea>
                            <label for="names">Catatan Terkait Permohonan Visitasi</label>
                            <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    
            </div>

           
            
            
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm mb-4">
                        <div class="col-12 col-md-12  mb-12">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <div id="map"></div>
                                    <div class="row">
                                        <div class="col">
                                            <h6 class="mb-1">Google Map</h6>
                                            <p class="text-muted small">(Lat) {{ $request[0]->visiteelatitude }}<br>(Long) {{ $request[0]->visiteelongitude }}</p>
                                        </div>
                                        <div class="col-auto align-self-center" >
                                            <a class="btn btn-link p-0" href="https://maps.google.com/?q={{ $request[0]->visiteelatitude }},{{ $request[0]->visiteelongitude }}">
                                                <i class="bi bi-arrow-up-right-circle fs-2"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:10px;">
                                        
                                        <div class="col-12 col-md-6 col-lg-4" style="display:none;">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="googeladdress" id="" readonly name="googeladdress" value="{{ $request[0]->visiteeaddresshome }}">
                                                <label for="keterangan">Google Address</label>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4" style="display:none;">
                                            <div class="form-group form-floating  mb-3">
                                                <input required readonly type="text" class="form-control" readonly name="latitude" value="{{ $request[0]->visiteelatitude }}" placeholder="Email" id="latitude">
                                                <label for="latitude">Google Latititude</label>
                                                <p class="text-danger" id="latitude1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4" style="display:none;">
                                            <div class="form-group form-floating  mb-3">
                                                <input required readonly type="text" class="form-control" readonly name="longitude" value="{{ $request[0]->visiteelongitude }}" placeholder="Email" id="longitude">
                                                <label for="longitude">Google Longitude</label>
                                                <p class="text-danger" id="longitude1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mb-1">Visitation Address</h6>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualaddress" readonly name="actualaddress" value="{{ $request[0]->visiteeaddressvisit }}">
                                                <label for="keterangan">Event Address</label>
                                                <p class="text-danger" id="actualaddress1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualzip" readonly name="actualzip" value="{{ $request[0]->visiteezipcode }}">
                                                <label for="keterangan">Zip Code</label>
                                                <p class="text-danger" id="actualzip1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualzip" readonly name="actualzip" value="{{ $request[0]->namecity }}">
                                                <label for="keterangan">City</label>
                                                <p class="text-danger" id="id_city1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        <!--
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">City / Province / Country</h6>
                                                <p class="text-muted small">Hard Code namecityaddress / Hard Code nameprovinceaddress / Hard Code nameprovinceaddress</p>
                                            </div>
                                        </div>
                                        --> 
                                        <div class="col-12 col-md-12 col-lg-12">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualremarktoreachlocation" readonly name="actualremarktoreachlocation" value="{{ $request[0]->visiteeaddressvisitremarktoreachlocation }}">
                                                <label for="keterangan">Remark to Reach Location</label>
                                                <p class="text-danger" id="actualremarktoreachlocation1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- add edit address form -->

            <div class="row mb-3">

                <div class="col">

                    <h6>Requestor</h6>

                </div>

            </div>
            
            
            
            
            
            
            
             <div class="row h-100 mb-4">
            
                <div class="">
                    <div class="col-12">
                        <div class="card shadow-sm mb-4">
                         
                            <div class="card-body">

                                <div class="row">

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $request[0]->requestorname }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Request By</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $request[0]->requestorphone }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Phene / WA</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <a href="https://wa.me/+62{{ substr($request[0]->visiteephonesvisit,1) }}"><img src="{{ url('assets/img/wa.png') }}" width="50" height="50"></a>
                        <!-- <img src="https://icons.iconarchive.com/icons/igh0zt/ios7-style-metro-ui/256/MetroUI-Other-Phone-icon.png" width="50" height="50"> -->
                        
                    </div>

                </div>

                
            </div>
            
                            </div>
                    
                        </div>
                    </div>
                </div>
                
            </div>
            
            
            <!-- add edit address form -->

            <div class="row mb-3">

                <div class="col">

                    <h6>Track Changes</h6>

                </div>

            </div>
            
            
            
            
            
            
            
             <div class="row h-100 mb-4">
            
                <div class="">
                    <div class="col-12">
                        <div class="card shadow-sm mb-4">
                         
                            <div class="card-body">

                                <div class="row">

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $request[0]->createdby }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Created By</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $request[0]->createddate }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Created Date</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="@if($request[0]->isused == 1) Yes @else No @endif"  placeholder="Surname" id="surnames">

                        <label for="surnames">Is Used</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $request[0]->updatedby }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Updated By</label>

                    </div>

                </div>
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $request[0]->updateddate }}"  placeholder="Surname" id="surnames">
                        <label for="surnames">Updated Date</label>
                    </div>
                </div>
                
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly value="@if($request[0]->isactivated == 1) Yes @else No @endif"  placeholder="Surname" id="surnames">
                        <label for="surnames">Is Activated</label>
                    </div>
                </div>
                
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly value="{{ $request[0]->updateddate }}" placeholder="" id="">
                        <label for="surnames">First Opened</label>
                    </div>
                </div>
                
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly value="{{ $request[0]->updateddate }}" placeholder="" id="">
                        <label for="surnames">Last Opened</label>
                    </div>
                </div>
            </div>
            
                            </div>
                    
                        </div>
                    </div>
                </div>
                
            </div>

            <div id="follow"  style="display:none;">
                <hr>
                <?php
                    $tanggal_sekarang = date('Ymd');
                    // dump(strtotime($request[0]->datepreferable),strtotime($tanggal_sekarang));
                ?>
                @if(strtotime($request[0]->datepreferable) >= strtotime($tanggal_sekarang))
                <form action="{{ url('visit/request/followup') }}" method="post"  style="background-color: deepskyblue;padding: 5px;border-radius: 10px;">
                    @csrf
                    <div class="row">
                        <div class="row mb-3">
            
                            <div class="col">
            
                                <h6>Set Schedule (Diisi oleh Admin)</h6>
            
                            </div>
            
                        </div>
                        
                        <div class="col-12 col-md-6 col-lg-6">
                            <div class="form-group form-floating  mb-3">
                                <div class="card shadow-sm mb-4">
                                    <ul class="list-group list-group-flush bg-none">
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-auto pr-0">
                                                    <div class="form-check form-checkbox">
                                                        <input class="form-check-input" id="iscanceled" name="iscanceled" onchange="checkbox_check()" type="checkbox" @if($request[0]->iscancelled == 1) checked @endif id="settingscheck2">
                                                        <label class="form-check-label" for="settingscheck2">
                                                            <h6 class="mb-1">Cancel This Request</h6>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-6 col-lg-6" id="canceled" @if($request[0]->iscancelled != 1)  style="display:none" @endif>
                            <div class="form-group form-floating  mb-3">
                                <input type="text" class="form-control" name="noterejection" placeholder="Name" id="noterejection" value="{{ $request[0]->noterejection }}" >
                                <label for="names">Cancelation Reason</label>
                                <p class="text-danger" id="noterejection1" style="display: none;">Please fill in this field</p>
                            </div>
                        </div>                        
                        
                        <div class="col-12 col-md-6 col-lg-6" @if($request[0]->iscancelled == 1)  style="display:none" @endif id="canceled1">
                            <div class="form-group form-floating  mb-3">
                                <input type="date" class="form-control"  value="{{ $request[0]->visiteescheduledate }}" name="visiteescheduledate" placeholder="Name" id="visiteescheduledate">
                                <label for="names">Tanggal Visitasi Fix</label>
                                <p class="text-danger" id="visiteescheduledate1" style="display: none;">Please fill in this field</p>
                            </div>
                        </div> 

                        <div class="col-12 col-md-6 col-lg-6" @if($request[0]->iscancelled == 1)  style="display:none" @endif id="canceled2">
                            <div class="form-group form-floating  mb-3">
                                <input type="time" class="form-control" name="visiteescheduletime" placeholder="Name" value="{{ $request[0]->visiteescheduletime }}" id="visiteescheduletime">
                                <label for="names">Jam Visitasi Fix</label>
                                <p class="text-danger" id="visiteescheduletime1" style="display: none;">Please fill in this field</p>
                            </div>
                        </div> 

                        
                        <input type="hidden" name="id_request" value="{{ $request[0]->id_request }}">

                        <div class="col-12 col-md-3 col-lg-3" @if($request[0]->iscancelled == 1)  style="display:none" @endif id="canceled4">
                            <div class="form-group form-floating  mb-3">
                                <select class="form-control" name="id_visprivacy" id="id_visprivacy">
                                    @foreach($visprivacy as $item)
                                    <option value="{{ $item->id_visprivacy }}">{{ $item->namevisprivacy }}</option>
                                    @endforeach
                                </select>
                                <label for="names">Lingkup Fix</label>
                                <p class="text-danger" id="id_visprivacy" style="display: none;">Please fill in this field</p>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-3 col-lg-3" @if($request[0]->iscancelled == 1)  style="display:none" @endif id="canceled3">
                            <div class="form-group form-floating  mb-3">
                                <input type="text" class="form-control" value="{{ $request[0]->visiteequotalimit }}" placeholder="" id="visiteequotalimit" name="visiteequotalimit">
                                <label for="keterangan">Quota Pelawat Fix</label>
                                <p class="text-danger" id="visiteequotalimit1" style="display: none;">Please fill in this field</p>
                            </div>
                        </div>
                        
                    </div>
                    <br>
                    <div class="row h-100 ">

                        <div class="col-6 mb-3">
                            <button class="btn btn-lg btn-secondary w-100 shadow text-white " onclick="return save()" id="city-{{ $request[0]->id_city }}" type="button">SAVE</button>
                        </div>

                        <div class="col-6 mb-3">
                            <button class="btn btn-lg btn-danger w-100 shadow text-white " id="city-{{ $request[0]->id_city }}" type="reset" onclick="document.getElementById('follow').style.display='none';document.getElementById('follow-button').style.display='block';">CANCEL</button>
                        </div>
                    </div>
                    <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                        <div class="toast toast-save mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
                            <div class="toast-header">
                                <img src="{{ asset('assets/img/logo_inch.png') }}" width="20px"  class="rounded me-2" alt="...">
                                <strong class="me-auto">PERHATIAN!</strong>
                                <!-- <small>now</small> -->
                                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                            <div class="toast-body">
                                <div class="row">
                                    <div class="col save">
                                        Apakah Anda yakin ingin menyimpan ini?
                                    </div>
                                    <div class="col delete">
                                        Apakah Anda yakin ingin menghapus ini?
                                    </div>
                                    <div class="col-auto align-self-center ps-0">
                                        <button class="btn btn-sm btn-default btn-save" type="submit">Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                @else
                    <div class="row">
                        <div class="row mb-3">
                            <div class="p-3 col-12">
                                <h6>Mohon maaf anda sudah tidak memiliki akses</h6>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div id="follow-button">
                <div class="row h-100">

                    <div class="col-6 mb-3">
                        <a  class="btn btn-lg btn-default w-100 mb-4 shadow" href="{{ url('visit/request/edit/'.$request[0]->id_request) }}">Edit</a>

                    </div>
                    <!--
                    <div class="col-4 mb-3">
                        <button class="btn btn-lg btn-danger w-100 shadow text-white" id="city-{{ $request[0]->id_city }}" type="button">Delete</button>
                    </div>
                    -->
                    <div class="col-6 mb-3">
                        <button class="btn btn-lg btn-info w-100 shadow text-white" id="city-{{ $request[0]->id_city }}" onclick="document.getElementById('follow').style.display='block';document.getElementById('follow-button').style.display='none';" type="button">FOLLOW UP</button>
                    </div>

                </div>
            </div>

            <div class="modal fade" id="modal_personnel" role="dialog">

                <div class="modal-dialog" role="document">

                    <div class="modal-content">

                        <!--
                        <div class="modal-header">

                            <h4 class="modal-title">Preview Gambar</h4>

                        </div>
                        -->

                        <div class="modal-body">

                            <div class="row mb-4">
                                <a href="{{ url('visit/request/myprofile/change_picture/'.$id) }}">
                                <div class="col-12">
                                    <img src="{{ url($request[0]->visiteeimage) }}" style="width: 100%;">                          
                                </div>
                                </a>
                            </div>

                            <div class="row">
                                <div class="col-md-6" id="button-modal"></div>
                                <div class="col-md-12">
                                    <button type="button" class="text-white btn btn-danger w-100 shadow btn-lg" onclick="$('#modal_personnel').modal('hide')">Tutup</button>
                                </div>
                                
                            </div>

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

            function checkbox_check()
            {
                if (document.getElementById('iscanceled').checked) 
                {
                    document.getElementById('canceled').style.display = 'block'
                    document.getElementById('canceled1').style.display = 'none'
                    document.getElementById('canceled2').style.display = 'none'
                    document.getElementById('canceled3').style.display = 'none'
                    document.getElementById('canceled4').style.display = 'none'
                } else {
                    document.getElementById('canceled').style.display = 'none'
                    document.getElementById('canceled1').style.display = 'block'
                    document.getElementById('canceled2').style.display = 'block'
                    document.getElementById('canceled3').style.display = 'block'
                    document.getElementById('canceled4').style.display = 'block'
                }
            }
            
            function save(){

                if (document.getElementById('iscanceled').checked) 
                {
                    if($('#noterejection').val().length == 0) {
                        $("#noterejection1").css("display", "");
                    }else{
                        $('.toast-save').toast('show');
                        $(".btn-save").show();
                        $(".save").show();
                        $(".btn-delete").hide();
                        $(".delete").hide();
                    }
                }else{
                    if($('#visiteescheduledate').val().length == 0) {
                        $("#visiteescheduledate1").css("display", "");
                    }else if($('#visiteescheduletime').val().length == 0) {
                        $("#visiteescheduletime1").css("display", "");
                    } else if($('#visiteequotalimit').val().length == 0) {
                        $("#visiteequotalimit1").css("display", "");
                    }else if($('#id_visprivacy').val().length == 0) {
                        $("#id_visprivacy1").css("display", "");
                    }else{
                        $('.toast-save').toast('show');
                        $(".btn-save").show();
                        $(".save").show();
                        $(".btn-delete").hide();
                        $(".delete").hide();
                    }
                }
                
            }
        </script>

        <script>
            var map = L.map('map').setView([{{$request[0]->visiteelatitude}},{{$request[0]->visiteelongitude}}], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            L.marker([{{ $request[0]->visiteelatitude}},{{$request[0]->visiteelongitude}}]).addTo(map)
                .bindPopup('{{$request[0]->visiteeaddressvisit}}')
                .openPopup();
        </script>
    @endsection