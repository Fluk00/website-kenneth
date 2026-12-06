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

    <!-- Begin page -->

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

                    <h5>Visitation Request</h5>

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

                            <h3 class="mb-0 text-color-theme" id="namevisitee-auto">{Judul Kunjungan}</h3>

                            <p class="text-muted " id="namaanggota-auto">{Nama Anggota}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted" id="catatan-auto">

                        {Catatan Permintaan Kunjungan}.

                    </p>

                </div>

            </div>



            

            <form action="{{ url('visit/request/store') }}" method="post" enctype="multipart/form-data" id="confirm_form">

                @csrf

                <div class="row h-100 mb-4">

                

                    <!-- profile information -->

                    <div class="row mb-3">

                        <div class="col">

                            <h6>Data Kunjungan</h6>

                        </div>

                    </div>

                                

                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <input type="text" class="form-control" name="namevisitee" placeholder="Name" id="namevisitee">

                            <label for="names">Judul Kunjungan</label>

                            <p class="text-danger" id="namevisitee-empty" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_visreason" id="id_visreason">

                                @foreach($visreason as $item)

                                <option value="{{ $item->id_visreason }}">{{ $item->namevisreason }}</option>

                                @endforeach

                            </select>

                            <label for="names">Alasan</label>

                            <p class="text-danger" id="id_visreason-empty" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_visprivacy" id="id_visprivacy">

                                @foreach($visprivacy as $item)

                                <option value="{{ $item->id_visprivacy }}">{{ $item->namevisprivacy }}</option>

                                @endforeach

                            </select>

                            <label for="names">Lingkup</label>

                            <p class="text-danger" id="id_visprivacy-empty" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                     <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_vispriority" id="id_vispriority">

                                @foreach($vispriority as $item)

                                <option value="{{ $item->id_vispriority }}">{{ $item->namevispriority }}</option>

                                @endforeach

                            </select>

                            <label for="names">Prioritas</label>

                            <p class="text-danger" id="id_vispriority-empty" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                    

                    <div class="col-6 col-md-6 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <input type="date" class="form-control" name="waktukunjungan" placeholder="Name" id="waktukunjungan">

                            <label for="names">Permintaan Visitasi Pada Tanggal</label>

                            <p class="text-danger" id="waktukunjungan-empty" style="display: none;">
                                Please fill in this field
                            </p>

                            <p class="text-danger" id="waktukunjungan-notgreater" style="display: none;">
                                Date cannot be before today
                            </p>

                        </div>

                    </div> 

                    

                    <!-- profile information -->

                    <div class="row mb-3">

                        <div class="col">

                            <h6>Data Anggota Yang Dikunjungi</h6>

                        </div>

                    </div>

                    

                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <input type="text" class="form-control" name="nameanggota" placeholder="Name" id="nameanggota">

                            <label for="names">Name Anggota Yang Dikunjungi</label>

                            <p class="text-danger" id="nameanggota-empty" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                        <select class="form-control" name="id_gender" id="id_gender">

                                @foreach($gender as $item)

                                <option value="{{ $item->id_gender }}">{{ $item->namegender }}</option>

                                @endforeach

                            </select>

                            <label for="names">Jenis Kelamin</label>

                            <p class="text-danger" id="id_gender-empty" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <input type="number" class="form-control" name="usia" placeholder="Name" id="usia">

                            <label for="names">Usia</label>

                            <p class="text-danger" id="usia-empty" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <input type="number" class="form-control" name="telp" placeholder="Name" id="telp">

                            <label for="names">Nomor Telepon</label>

                            <p class="text-danger" id="telp-empty" style="display: none;">
                                Please fill in this field
                            </p>

                            <p class="text-danger" id="telp-invalid" style="display: none;">
                                Please use 628xxxx format (ex: 628123456789)
                            </p>

                        </div>

                    </div>

                    

                    <div class="col-6 col-md-6 col-lg-6">

                        <div class="form-group form-floating mb-3">

                            <input type="file" class="form-control" name="file" id="upload-image">

                            <label for="upload-image">Upload File</label>

                            <p class="text-danger" id="upload-image--empty" style="display: none;">
                                Please upload an image
                            </p>

                        </div>

                    </div>


                    <input type="hidden" name="picture" id="picture" value="">
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <a onclick="$('#modal_preview').modal('show')">
                            <img src="" style="height: 70px;"  id="preview-image">
                            </a>
                            <!-- <label for="author">Munculkan fotonya di sini</label> -->
                            <p class="text-danger" id="author1" style="display: none;">Munculkan fotonya di sini</p>
                        </div>
                    </div>

                    <div class="col-12 col-md-12 col-lg-12">
                    <!-- banner -->
                        <div class="row mb-3">
                            <div class="col-12 text-center">
                                <img src="" alt="">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 text-center mb-3">
                                <!-- <button class="btn btn-default btn-lg mb-3 px-4 shadow-sm" data-bs-target="#cammodal"
                                    data-bs-toggle="modal">
                                    <i class="bi bi-camera mx-2"></i> Enable Camera
                                </button> -->   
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

                            <!-- <input type="text" class="form-control" name="catatan" placeholder="Tuliskan secara singkat kondisi anggota yang akan dikunjungi, juga hal lain yang memberi penjelasan mengenai permintaan kunjungan." id="catatan"> -->
                            <textarea name="catatan" id="catatan" cols="10" rows="5" class="form-control"></textarea>

                            <label for="names">Catatan Permintaan Kunjungan</label>

                            <p class="text-danger" id="catatan-empty" style="display: none;">Please fill in this field</p>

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

                                                <h6 class="mb-1">Kordinat GPS</h6>

                                                <p class="text-muted small" id="latlong">(Lat) , (Long)</p>
                                            </div>

                                            <div class="col-auto align-self-center">

                                                <button class="btn btn-link p-0">

                                                    <i class="bi bi-arrow-up-right-circle fs-2"></i>

                                                </button>

                                            </div>

                                        </div>

                                        <div class="row" style="margin-top:10px;">

                                            <input required readonly type="hidden" class="form-control" name="latitude" placeholder="Email" id="latitude">
                                            <input required readonly type="hidden" class="form-control" name="longitude" placeholder="Email" id="longitude">

                                            <h6 class="mb-1">Alamat & Lokasi Kunjungan</h6>

                                            <div class="col-12 col-md-6 col-lg-4">

                                                <div class="form-group form-floating  mb-3">

                                                    <input type="text" class="form-control" name="actualaddress" placeholder="Alamat Kunjungan" id="actualaddress" >

                                                    <label for="keterangan">Alamat Kunjungan</label>

                                                    <p class="text-danger" id="actualaddress-empty" style="display: none;">Please fill in this field</p>

                                                </div>

                                            </div>
                                            
                                            

                                            <div class="col-12 col-md-6 col-lg-4">

                                                <div class="form-group form-floating  mb-3">

                                                    <input type="number" class="form-control" onKeyPress="if(this.value.length==5) return false;" placeholder="Kode Pos" id="actualzip" name="actualzip">

                                                    <label for="keterangan">Kode Pos</label>

                                                    <p class="text-danger" id="actualzip-empty" style="display: none;">Please fill in this field</p>

                                                </div>

                                            </div>

                                            <div class="col-12 col-md-6 col-lg-4">

                                                <div class="form-group form-floating  mb-3">

                                                    <select class="form-control" name="id_city" id="id_city">

                                                        @foreach($city as $item)

                                                        <option value="{{ $item->id_city }}">{{ $item->namecity }}</option>

                                                        @endforeach

                                                    </select>

                                                    <label for="keterangan">Kota</label>

                                                    <p class="text-danger" id="id_city-empty" style="display: none;">Please fill in this field</p>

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
                                                    <!-- <input type="text" class="form-control" placeholder="" id="actualremarktoreachlocation" name="actualremarktoreachlocation"> -->
                                                    <textarea name="actualremarktoreachlocation" placeholder="Panduan Untuk Mencapai Alamat Tujuan" id="actualremarktoreachlocation" cols="10" rows="5" class="form-control"></textarea>
                                                    <label for="actualremarktoreachlocation">Panduan Untuk Mencapai Alamat Tujuan</label>
                                                    <p class="text-danger" id="actualremarktoreachlocation-empty" style="display: none;">Please fill in this field</p>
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

                            <!--
                            <div class="modal-header">

                                <h4 class="modal-title">Preview Gambar</h4>

                            </div>
                            -->

                            <div class="modal-body">

                                <div class="row mb-4">
                                    <div class="col-12">
                                        <img src="" id="preview-image-modal" style="width: 100%;">                          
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

    <!-- Page ends-->

    <!-- Page ends-->

@endsection



    @section('script')
        <script src="https://coderszine.com/demo/crop-image-and-upload-using-jquery-and-php/croppie/croppie.js"></script>
        <script>

            var latitude = "-7.781921";
            var longitude = "110.364678";
            // -7.781921,110.364678
            $(document).ready(function() {
                    navigator.geolocation.getCurrentPosition(function (position) {
                        tampilLokasi(position);
                    }, function (e) {
                        alert('Geolocation Tidak Mendukung Pada Browser Anda');
                    }, {
                        enableHighAccuracy: true
                    });
                });
                function tampilLokasi(posisi) {
                    latitude 	= posisi.coords.latitude;
                    longitude 	= posisi.coords.longitude;
                    console.log(latitude);
                    
                }
            
            function validateMobile(number) {
                const cleanedNumber = number.replace(/\D/g, '');
                const pattern = /^62\d{9,11}$/;
                return pattern.test(cleanedNumber)
            }

            function save() {
                let isInvalid = false;

                if (! $('#namevisitee').val()) {
                    $("#namevisitee-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#namevisitee-empty").css("display", "none");
                } 
                
                if ($('#id_visreason').val() == 1) {
                    $("#id_visreason-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#id_visreason-empty").css("display", "none");
                }
                
                if ($('#id_visprivacy').val() == 1) {
                    $("#id_visprivacy-empty").css("display", "");
                    isInvalid = true;

                } else {
                    $("#id_visprivacy-empty").css("display", "none");
                } 
                
                if ($('#id_vispriority').val() == 1) {
                    $("#id_vispriority-empty").css("display", "");
                    isInvalid = true;

                } else {
                    $("#id_vispriority-empty").css("display", "none");
                } 
                
                const visitdate = $('#waktukunjungan').val();
                if (!visitdate) {
                    $("#waktukunjungan-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#waktukunjungan-empty").css("display", "none");
                    const today = new Date().toISOString().substr(0, 10);
                    if (today > visitdate) {
                        $("#waktukunjungan-notgreater").css("display", "");
                        isInvalid = true;
                    } else {
                        $("#waktukunjungan-notgreater").css("display", "none");
                    }
                }
                
                if (! $('#nameanggota').val()) {
                    $("#nameanggota-empty").css("display", "");
                    isInvalid = true;

                } else {
                    $("#nameanggota-empty").css("display", "none");
                } 

                if ($('#id_gender').val() == 1) {
                    $("#id_gender-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#id_gender-empty").css("display", "none");
                }
                
                if (! $('#usia').val()) {
                    $("#usia-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#usia-empty").css("display", "none");
                }
                
                const telp = $('#telp').val();
                if (!telp) {
                    $("#telp-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#telp-empty").css("display", "none");
                    if (!validateMobile(telp)) {
                        $("#telp-invalid").css("display", "");
                        isInvalid = true;
                    } else {
                        $("#telp-invalid").css("display", "none");
                    }
                } 
                
                if (! $('#upload-image').val()) {
                    $("#upload-image--empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#upload-image--empty").css("display", "none");
                }
                
                if (! $('#catatan').val()) {
                    $("#catatan-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#catatan-empty").css("display", "none");
                } 
                
                if (! $('#actualaddress').val()) {
                    $("#actualaddress-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#actualaddress-empty").css("display", "none");
                } 
                
                if (! $('#actualzip').val()) {
                    $("#actualzip-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#actualzip-empty").css("display", "none");
                } 
                
                if (! $('#id_city').val()) {
                    $("#id_city-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#id_city-empty").css("display", "none");
                } 


                if (! $('#actualremarktoreachlocation').val()) {
                    $("#actualremarktoreachlocation-empty").css("display", "");
                    isInvalid = true;
                } else {
                    $("#actualremarktoreachlocation-empty").css("display", "none");
                }

                if (!isInvalid) {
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
                        document.getElementById('picture').value= e.target.result

                    }

                    reader.readAsDataURL(input.files[0]);

                }

            }

            $("#upload-image").change(function(){

                readURLImage(this);

                // $('#card-preview').show();

            });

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
                if ($('#upload-image').val()) {
                    $image_crop.croppie('result', {
                        type: 'canvas',
                    size: 'viewport'
                    }).then(function (response) {
                        $(".btn-save").prop("disabled", false)
                        html = '<img id="croppedimg" src="' + response + '" />';
                        document.getElementById('picture').value= response;
                        console.log(response);
                        $(".crop_preview").html(html);
                    });
                }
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
            $("#nameanggota").keyup(function(){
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

