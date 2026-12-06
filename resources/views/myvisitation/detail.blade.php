@extends('layouts.app')


    @section('head')
        <script src="https://maps.google.com/maps/api/js?key=AIzaSyAZQQ-dV3AEVcchaVCGBJ1-osy2hta5NUU&sensor=false" type="text/javascript"></script>
        <style type="text/css">    
        #map {
            margin: 10px;
            width: 100%;
            height: 300px;  
            padding: 10px;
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

                            <p class="text-muted ">LU : {{ $request[0]->updateddate }}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted ">

                        {{ $request[0]->namevisitee }}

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
                        <label for="names">Alasan (drop down)</label>
                        <p class="text-danger" id="id_visreason1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly name="namevisitee" value="{{ $request[0]->namevisprivacy }}" placeholder="Name" id="namevisitee">
                        <label for="names">Lingkup (drop down)</label>
                        <p class="text-danger" id="id_visprivacy1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly name="namevisitee" value="{{ $request[0]->namevispriority }}" placeholder="Name" id="namevisitee">
                        <label for="names">Urgency (drop down)</label>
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
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <select class="form-control" name="id_gender" id="id_gender" readonly>
                                @foreach($gender as $item)
                                <option value="{{ $item->id_gender }}" @if($item->id_gender == $request[0]->visiteegender) selected @endif>{{ $item->namegender }}</option>
                                @endforeach
                            </select>
                            <label for="names">Gender (drop down dari sp_mst_gender)</label>
                            <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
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
                        <div class="form-group form-floating">
                            <input type="text" class="form-control" value="{{ $request[0]->visiteeimage_1 }}" name="file" id="upload-image">
                            <label for="upload-image">Gambar</label>
                            <p class="text-danger" id="upload-image1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <img src="{{ $request[0]->visiteeimage_1 }}" style="height: 70px;" id="preview-image">
                            <!-- <label for="author">Munculkan fotonya di sini</label> -->
                            <p class="text-danger" id="author1" style="display: none;">Munculkan fotonya di sini</p>
                        </div>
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
                                            <h6 class="mb-1">50 minuts</h6>
                                            <p class="text-muted small">34 kilometers away</p>
                                        </div>
                                        <div class="col-auto align-self-center">
                                            <button class="btn btn-link p-0">
                                                <i class="bi bi-arrow-up-right-circle fs-2"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:10px;">
                                        <h6 class="mb-1">Google Location Address</h6>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="googeladdress" id="" readonly name="googeladdress" value="{{ $request[0]->visiteeaddresshome }}">
                                                <label for="keterangan">Google Address</label>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <input required readonly type="text" class="form-control" readonly name="latitude" value="{{ $request[0]->visiteelatitude }}" placeholder="Email" id="latitude">
                                                <label for="latitude">Google Latititude</label>
                                                <p class="text-danger" id="latitude1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <input required readonly type="text" class="form-control" readonly name="longitude" value="{{ $request[0]->visiteelongitude }}" placeholder="Email" id="longitude">
                                                <label for="longitude">Google Longitude</label>
                                                <p class="text-danger" id="longitude1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mb-1">Event Location Address</h6>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualaddress" readonly name="actualaddress" value="{{ $request[0]->visiteeaddressvisit }}">
                                                <label for="keterangan">Event Address</label>
                                                <p class="text-danger" id="actualaddress1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualzip" readonly name="actualzip">
                                                <label for="keterangan">Zip Code</label>
                                                <p class="text-danger" id="actualzip1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <select class="form-control" name="id_city" id="id_city" readonly>
                                                    @foreach($city as $item)
                                                    <option value="{{ $item->id_city }}" @if($item->id_city == $request[0]->id_city) selected @endif>{{ $item->namecity }}</option>
                                                    @endforeach
                                                </select>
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

                    <h6>Track Changes</h6>

                </div>

            </div>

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
            </div>

            <div id="follow" style="display:none;">
                <div class="row">
                    <div class="row mb-3">
        
                        <div class="col">
        
                            <h6>Follow Up (Diisi oleh Admin)</h6>
        
                        </div>
        
                    </div>
                    <div class="col-6 col-md-6 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="date" class="form-control" name="waktukunjungan" placeholder="Name" id="waktukunjungan">
                            <label for="names">Tanggal Visitasi Fix</label>
                            <p class="text-danger" id="waktukunjungan1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div> 

                    <div class="col-6 col-md-6 col-lg-6">
                            <div class="form-group form-floating  mb-3">
                                <input type="date" class="form-control" name="waktukunjungan" placeholder="Name" id="waktukunjungan">
                                <label for="names">Jam Visitasi Fix</label>
                                <p class="text-danger" id="waktukunjungan1" style="display: none;">Please fill in this field</p>
                            </div>
                    </div> 

                    <div class="col-6 col-md-6 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" placeholder="" id="actualzip" name="actualzip">
                            <label for="keterangan">Quota Pelawat</label>
                            <p class="text-danger" id="actualzip1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" readonly name="namevisitee" value="{{ $request[0]->namevisprivacy }}" placeholder="Name" id="namevisitee">
                            <label for="names">Lingkup (drop down)</label>
                            <p class="text-danger" id="id_visprivacy" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                </div>

                <div class="row h-100 ">

                    <div class="col-6 mb-3">
                        <button class="btn btn-lg btn-success w-100 shadow text-white " id="city-{{ $request[0]->id_city }}" type="button">Save Folow Up</button>
                    </div>

                    <div class="col-6 mb-3">
                        <button class="btn btn-lg btn-danger w-100 shadow text-white " id="city-{{ $request[0]->id_city }}" type="reset" onclick="document.getElementById('follow').style.display='none';document.getElementById('follow-button').style.display='block';">Cancel Follow Up</button>
                    </div>
                </div>
            </div>

            <div id="follow-button">
                <div class="row h-100">

                    <div class="col-6 mb-3">
                        <a  class="btn btn-lg btn-default w-100 mb-4 shadow" href="{{ url('city/edit/'.$request[0]->id_city) }}">Edit</a>

                    </div>
                    <!--
                    <div class="col-4 mb-3">
                        <button class="btn btn-lg btn-danger w-100 shadow text-white" id="city-{{ $request[0]->id_city }}" type="button">Delete</button>
                    </div>
                    -->
                    <div class="col-6 mb-3">
                        <button class="btn btn-lg btn-info w-100 shadow text-white" id="city-{{ $request[0]->id_city }}" onclick="document.getElementById('follow').style.display='block';document.getElementById('follow-button').style.display='none';" type="button">Make Report</button>
                    </div>

                </div>
            </div>

        </div>

        <!-- main page content ends -->



    </main>

    @endsection

    @section('script')
        <script type="text/javascript">
            
            //* Fungsi untuk mendapatkan nilai latitude longitude
            function updateMarkerPosition(latLng) {
                document.getElementById('latitude').value = [latLng.lat()]
                document.getElementById('longitude').value = [latLng.lng()]
            }
                
            var map = new google.maps.Map(document.getElementById('map'), {
            zoom: 12,
            center: new google.maps.LatLng(-7.781921,110.364678),
            mapTypeId: google.maps.MapTypeId.ROADMAP
            });
            //posisi awal marker   
            var latLng = new google.maps.LatLng(-7.781921,110.364678);
            
            /* buat marker yang bisa di drag lalu 
            panggil fungsi updateMarkerPosition(latLng)
            dan letakan posisi terakhir di id=latitude dan id=longitude
            */
            var marker = new google.maps.Marker({
                position : latLng,
                title : 'lokasi',
                map : map,
                draggable : true
            });
            
            updateMarkerPosition(latLng);
            google.maps.event.addListener(marker, 'drag', function() {
            // ketika marker di drag, otomatis nilai latitude dan longitude
            //menyesuaikan dengan posisi marker 
                updateMarkerPosition(marker.getPosition());
            });
        </script>
    @endsection