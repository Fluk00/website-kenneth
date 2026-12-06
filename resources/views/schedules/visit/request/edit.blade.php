@extends('layouts.app')


    @section('head')

        <link rel="stylesheet" href="https://coderszine.com/demo/crop-image-and-upload-using-jquery-and-php/croppie/croppie.css">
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

                            <h3 class="mb-0 text-color-theme" id="namevisitee-auto">{{ $request[0]->namerequest }}</h3>

                            <p class="text-muted " id="nameanggota-auto">MEMBER: {{ $request[0]->namevisitee }}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted " id="catatan-auto">

                        {{ $request[0]->visiteeaddressvisit }}

                    </p>

                </div>

            </div>



            <!-- profile information -->
            
        <form action="{{ url('visit/request/update') }}" method="post" enctype="multipart/form-data" id="confirm_form">

            @csrf
            <input type="hidden" name="id_request" value="{{ $request[0]->id_request }}">
            <div class="row h-100 mb-4">   
            
                <div class="row mb-3">
                    <div class="col">
                        <h6>Visitation Data</h6>
                    </div>
                </div>
                
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" name="namevisitee" value="{{ $request[0]->namerequest }}" placeholder="Name" id="namevisitee">
                        <label for="names">Title</label>
                        <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                    <select class="form-control" name="id_visreason" id="id_visreason">

                        @foreach($visreason as $item)

                        <option value="{{ $item->id_visreason }}" @if($request[0]->id_visreason==$item->id_visreason) selected @endif>{{ $item->namevisreason }}</option>

                        @endforeach

                    </select>
                        <label for="names">Alasan</label>
                        <p class="text-danger" id="id_visreason1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <select class="form-control" name="id_visprivacy" id="id_visprivacy">

                            @foreach($visprivacy as $item)

                            <option value="{{ $item->id_visprivacy }}" @if($request[0]->id_visprivacy==$item->id_visprivacy) selected @endif>{{ $item->namevisprivacy }}</option>

                            @endforeach

                        </select>
                        <label for="names">Lingkup</label>
                        <p class="text-danger" id="id_visprivacy1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <select class="form-control" name="id_vispriority" id="id_vispriority">

                            @foreach($vispriority as $item)

                            <option value="{{ $item->id_vispriority }}" @if($request[0]->id_vispriority==$item->id_vispriority) selected @endif>{{ $item->namevispriority }}</option>

                            @endforeach

                        </select>
                        <label for="names">Urgency</label>
                        <p class="text-danger" id="id_vispriority1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="date" class="form-control" name="waktukunjungan" value="{{ $request[0]->datepreferable }}" placeholder="Name" id="waktukunjungan">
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
                            <input type="text" class="form-control" name="nameanggota" value="{{ $request[0]->namevisitee }}" placeholder="Name" id="nameanggota">
                            <label for="names">Name Anggota Yang Dikunjungi</label>
                            <p class="text-danger" id="nameanggota1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <!--
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <select class="form-control" name="id_gender" id="id_gender">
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
                            <select class="form-control"   name="id_gender" id="id_gender">

                                @foreach($gender as $item)

                                <option value="{{ $item->id_gender }}" @if($request[0]->namegender==$item->namegender) selected @endif>{{ $item->namegender }}</option>

                                @endforeach

                            </select>
                            <label for="names">Gender</label>
                            <p class="text-danger" id="id_gender1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" name="usia" placeholder="Name" id="usia"  value="{{ $request[0]->visiteeage }}">
                            <label for="names">Age</label>
                            <p class="text-danger" id="usia1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" name="telp" placeholder="Name" id="telp"  value="{{ $request[0]->visiteephonesvisit }}">
                            <label for="names">Phone Number</label>
                            <p class="text-danger" id="visiteephonehone1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating mb-3">
                            <input type="file" class="form-control" name="file" id="upload-image">
                            <label for="upload-image">Gambar</label>
                            <p class="text-danger" id="upload-image1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <input type="hidden" name="picture" id="picture" value="">
                    <input type="hidden" name="picture_lama" id="picture_lama" value="{{ $request[0]->visiteeimage }}">
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <a onclick="$('#modal_preview').modal('show')">
                            <img src="{{ url($request[0]->visiteeimage) }}" style="height: 70px;"  id="preview-image">
                            </a>
                            <!-- <label for="author">Munculkan fotonya di sini</label> 
                            <p class="text-danger" id="author1" style="display: none;">Munculkan fotonya di sini</p> -->
                        </div>
                    </div>

                    <div class="col-12 col-md-12 col-lg-12">
                    <!-- banner -->
                        <div class="row mb-3">
                            <div class="col-12 text-center">
                                <img src="{{ url($request[0]->visiteeimage) }}" alt="">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 text-center mb-3">
                                <!-- <button class="btn btn-default btn-lg mb-3 px-4 shadow-sm" data-bs-target="#cammodal"
                                    data-bs-toggle="modal">
                                    <i class="bi bi-camera mx-2"></i> Enable Camera
                                </button>   -->
                                <div class="row mt-4 text-center">
                                    <div class="col-md-12 text-center">
                                        <div id="image-cropper"></div>
                                    </div>
                                    <div class="col-md-12 text-center">
                                        <button class="btn btn-success cropped_image mt-4" type="button">Crop Image</button>
                                    </div>          
                                    <div class="col-md-12 crop_preview mt-4">
                                    </div>
                                </div>
                            </div>
                        </div>           
                    </div>

                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="form-group form-floating  mb-3">
                            <textarea id="catatan" name="catatan" cols="4" rows="4" class="form-control">{{ $request[0]->noterequest }}</textarea>
                            <label for="names">Catatan Terkait Permohonan Visitasi</label>
                            <p class="text-danger" id="catatan1" style="display: none;">Please fill in this field</p>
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
                                            <p class="text-muted small" id="latlong">(Lat) {{ $request[0]->visiteelatitude }}<br>(Long) {{ $request[0]->visiteelongitude }}</p>
                                        </div>
                                        <div class="col-auto align-self-center" >
                                            <a class="btn btn-link p-0" href="https://maps.google.com/?q={{ $request[0]->visiteelatitude }},{{ $request[0]->visiteelongitude }}">
                                                <i class="bi bi-arrow-up-right-circle fs-2"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- <input required readonly type="hidden" class="form-control" name="latitude" value="{{ $request[0]->visiteelatitude }}" placeholder="Email" id="latitude">
                                    <input required readonly type="hidden" class="form-control" name="longitude" value="{{ $request[0]->visiteelongitude }}" placeholder="Email" id="longitude"> -->
                                    <div class="row" style="margin-top:10px;">
                                        
                                        <div class="col-12 col-md-6 col-lg-4" style="display:none;">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="googeladdress" id="" name="googeladdress" value="{{ $request[0]->visiteeaddresshome }}">
                                                <label for="keterangan">Google Address</label>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4" style="display:none;">
                                            <div class="form-group form-floating  mb-3">
                                                <input required type="text" class="form-control" name="latitude" value="{{ $request[0]->visiteelatitude }}" placeholder="Email" id="latitude">
                                                <label for="latitude">Google Latititude</label>
                                                <p class="text-danger" id="latitude1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4" style="display:none;">
                                            <div class="form-group form-floating  mb-3">
                                                <input required type="text" class="form-control" name="longitude" value="{{ $request[0]->visiteelongitude }}" placeholder="Email" id="longitude">
                                                <label for="longitude">Google Longitude</label>
                                                <p class="text-danger" id="longitude1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mb-1">Visitation Address</h6>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualaddress" name="actualaddress" value="{{ $request[0]->visiteeaddressvisit }}">
                                                <label for="keterangan">Event Address</label>
                                                <p class="text-danger" id="actualaddress1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualzip" name="actualzip" value="{{ $request[0]->visiteezipcode }}">
                                                <label for="keterangan">Zip Code</label>
                                                <p class="text-danger" id="actualzip1" style="display: none;">Please fill in this field</p>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <select class="form-control" name="id_city" id="id_city">

                                                    @foreach($city as $item)

                                                    <option value="{{ $item->id_city }}"  @if($request[0]->id_city==$item->id_city) selected @endif>{{ $item->namecity }}</option>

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
                                                <input type="text" class="form-control" placeholder="" id="actualremarktoreachlocation" name="actualremarktoreachlocation" value="{{ $request[0]->visiteeaddressvisitremarktoreachlocation }}">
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

                        <input type="text" class="form-control" value="{{ $request[0]->createdby }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Created By</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $request[0]->createddate }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Created Date</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="@if($request[0]->isused == 1) Yes @else No @endif"  placeholder="Surname" id="surnames">

                        <label for="surnames">Is Used</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $request[0]->updatedby }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Updated By</label>

                    </div>

                </div>
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $request[0]->updateddate }}"  placeholder="Surname" id="surnames">
                        <label for="surnames">Updated Date</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <ul class="list-group list-group-flush bg-none">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-auto pr-0">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" id="isactivated"  value="1" name="isactivated" onclick="cek()" type="checkbox" id="settingscheck2" @if($request[0]->isactivated == '1') checked @endif>
                                            <label class="form-check-label" for="settingscheck2">
                                                <h6 class="mb-1">Is Activated </h6>
                                            </label>
                                        </div>
                                    </div> 
                                    <!-- <div class="col ps-0">
                                        <h6 class="mb-1">Is Activated </h6>
                                        <p class="text-muted small"><br> </p>
                                    </div> -->
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row h-100 ">

                <div class="col-md-6 mb-1">

                    <button class="btn btn-lg btn-default w-100 shadow" type="button" onclick="return save()">Save</button>

                </div>

                <div class="col-md-6 mb-1">

                    <button class="btn btn-lg btn-danger w-100 shadow text-white back-btn" type="reset">Batal</button>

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

            <div class="modal fade" id="modal_preview" role="dialog">

                <div class="modal-dialog" role="document">

                    <div class="modal-content">

                        <div class="modal-header">

                            <h4 class="modal-title">Preview Gambar</h4>

                        </div>

                        <div class="modal-body">

                            <div class="row mb-4">
                                <div class="col-12">
                                    <img src="{{ url($request[0]->visiteeimage) }}" id="preview-image-modal" style="width: 100%;">                          
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6" id="button-modal"></div>
                                <div class="col-md-6">
                                    <button type="button" class="text-white btn btn-danger w-100 shadow btn-lg" onclick="$('#modal_preview').modal('hide')">Tutup</button>
                                </div>
                                
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </form>
        </div>


        <!-- main page content ends -->



    </main>

    @endsection

    @section('script')
        <script src="https://coderszine.com/demo/crop-image-and-upload-using-jquery-and-php/croppie/croppie.js"></script>
        <script type="text/javascript">

            var latitude = "{{ $request[0]->visiteelatitude }}";
            var longitude = "{{ $request[0]->visiteelongitude }}";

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

                if($('#namevisitee').val() == 0) {
                    $("#namevisitee1").css("display", "");
                }else if($('#id_visreason').val().length == 0) {

                    $("#id_visreason1").css("display", "");

                }else if($('#id_visprivacy').val().length == 0) {

                    $("#id_visprivacy1").css("display", "");

                } else if($('#id_vispriority').val().length == 0) {

                    $("#id_vispriority1").css("display", "");

                }else if($('#waktukunjungan').val().length == 0) {

                    $("#waktukunjungan1").css("display", "");

                }else if($('#nameanggota').val().length == 0) {

                    $("#nameanggota1").css("display", "");

                } else if($('#id_gender').val() == 1) {

                    $("#id_gender1").css("display", "");

                }else if($('#usia').val().length == 0) {

                    $("#usia1").css("display", "");

                }else if($('#telp').val().length == 0) {

                    $("#telp1").css("display", "");

                }else if($('#catatan').val().length == 0) {

                    $("#catatan1").css("display", "");

                } else if($('#actualaddress').val().length == 0) {

                $("#actualaddress1").css("display", "");

                }else if($('#actualzip').val().length == 0) {

                $("#actualzip1").css("display", "");

                }else if($('#id_city').val().length == 0) {

                $("#id_city1").css("display", "");

                } else if($('#actualremarktoreachlocation').val().length == 0) {

                    $("#actualremarktoreachlocation1").css("display", "");

                }else{

                    $('.toast-save').toast('show');

                    $(".btn-save").show();

                    $(".save").show();

                    $(".btn-delete").hide();

                    $(".delete").hide();

                }
            }
        </script>

        <script type="text/javascript">

            function readURLImage(input){

                if(input.files && input.files[0]){

                    var reader = new FileReader();

                    reader.onload = function(e){

                        $('#preview-image').attr('src', e.target.result);
                        $('#preview-image-modal').attr('src', e.target.result);
                        document.getElementById('picture').value= e.target.result;
                    }

                    reader.readAsDataURL(input.files[0]);

                }

            }

            $image_crop = $('#image-cropper').croppie({
                enableExif: true,
                viewport: {     //Size image yang akan dicrop
                    width: 250,
                    height: 250,
                    type: 'square'
                },
                boundary: {     //Size layar utk crop
                    width: 300,
                    height: 300
                }
            });

            $("#upload-image").change(function(){

                readURLImage(this);

                var reader = new FileReader();
                reader.onload = function (e) {
                    $image_crop.croppie('bind', {
                        url: e.target.result
                    }).then(function(){
                        console.log('jQuery bind complete');
                    });         
                }
                reader.readAsDataURL(this.files[0]);

                // $('#card-preview').show();

            });

            $('.cropped_image').on('click', function (ev) {
                $image_crop.croppie('result', {
                    type: 'canvas',
                    size: 'viewport'
                }).then(function (response) {
                    // alert(response)
                    $(".btn-save").prop("disabled", false)
                    html = '<img id="croppedimg" src="' + response + '" />';
                    document.getElementById('picture').value= response;
                    console.log(response);
                    $(".crop_preview").html(html);
                });
            });

        </script>

        <script type="text/javascript">
            $("#namevisitee").keyup(function(){
                if(this.value == ""){
                    $('#namevisitee-auto').html("{Judul Kunjungan}");
                }else{
                    $('#namevisitee-auto').html(this.value);
                }
            })
            $("#namaanggota").keyup(function(){
                if(this.value == ""){
                    $('#namaanggota-auto').html('{Nama Anggota}');
                }else{
                    $('#namaanggota-auto').html(this.value);
                }
            })
            $("#catatan").keyup(function(){
                if(this.value == ""){
                    $('#catatan-auto').html('{Catatan Permintaan Kunjungan}');
                }else{
                    $('#catatan-auto').html(this.value);
                }
            })

            //* Fungsi untuk mendapatkan nilai latitude longitude
            function updateMarkerPosition(latLng) {
                document.getElementById('latitude').value = [latLng.lat()]
                document.getElementById('longitude').value = [latLng.lng()]
                document.getElementById('latlong').innerHTML = "(Lat) "+[latLng.lat()]+" (Long) "+[latLng.lng()]+" ";
            }
            var map = new google.maps.Map(document.getElementById('map'), {
            zoom: 12,
            center: new google.maps.LatLng(latitude,longitude),
            mapTypeId: google.maps.MapTypeId.ROADMAP
            });

            //posisi awal marker   

            var latLng = new google.maps.LatLng(latitude,longitude);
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

            document.getElementById("confirm_form").addEventListener("submit", function() {
                window.onbeforeunload = null;
            });

            function onLeave() {
            return "Are you sure you wish to leave without performing the action?";
            }
            window.onbeforeunload = onLeave;
        </script>
    @endsection