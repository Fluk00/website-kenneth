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
                            <p class="text-muted ">{Nama Anggota}</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted" id="catatan-auto">
                        {Catatan Permintaan Kunjungan}.
                    </p>
                </div>
            </div>

            
            <form action="{{ url('visit/request/store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row h-100 mb-4">
                
                    <!-- profile information -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6>Visitation Data</h6>
                        </div>
                    </div>
                                
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" name="namevisitee" placeholder="Name" id="namevisitee">
                            <label for="names">Judul Kunjungan</label>
                            <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <select class="form-control" name="id_visreason" id="id_visreason">
                                @foreach($visreason as $item)
                                <option value="{{ $item->id_visreason }}">{{ $item->namevisreason }}</option>
                                @endforeach
                            </select>
                            <label for="names">Alasan (drop down)</label>
                            <p class="text-danger" id="id_visreason1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <select class="form-control" name="id_visprivacy" id="id_visprivacy">
                                @foreach($visprivacy as $item)
                                <option value="{{ $item->id_visprivacy }}">{{ $item->namevisprivacy }}</option>
                                @endforeach
                            </select>
                            <label for="names">Lingkup (drop down)</label>
                            <p class="text-danger" id="id_visprivacy1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                     <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <select class="form-control" name="id_vispriority" id="id_vispriority">
                                @foreach($vispriority as $item)
                                <option value="{{ $item->id_vispriority }}">{{ $item->namevispriority }}</option>
                                @endforeach
                            </select>
                            <label for="names">Urgency (drop down)</label>
                            <p class="text-danger" id="id_vispriority1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    
                    <div class="col-6 col-md-6 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="date" class="form-control" name="waktukunjungan" placeholder="Name" id="waktukunjungan">
                            <label for="names">Permintaan Visitasi Pada Tanggal</label>
                            <p class="text-danger" id="waktukunjungan1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div> 
                    
                    <!-- profile information -->
                    <div class="row mb-3">
                        <div class="col">
                            <h6>Visitee Data</h6>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" name="namevisitee" placeholder="Name" id="namevisitee">
                            <label for="names">Name Anggota Yang Dikunjungi</label>
                            <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                        <select class="form-control" name="id_gender" id="id_gender">
                                @foreach($gender as $item)
                                <option value="{{ $item->id_gender }}">{{ $item->namegender }}</option>
                                @endforeach
                            </select>
                            <label for="names">Jenis Kelamin (drop down dari sp_mst_gender)</label>
                            <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" name="namevisitee" placeholder="Name" id="namevisitee">
                            <label for="names">Usia</label>
                            <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-6">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" name="namevisitee" placeholder="Name" id="namevisitee">
                            <label for="names">Nomor Telepon</label>
                            <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    
                    <div class="col-6 col-md-6 col-lg-6">
                        <div class="form-group form-floating">
                            <input type="file" class="form-control" name="file" id="upload-image">
                            <label for="upload-image">Upload File</label>
                            <p class="text-danger" id="upload-image1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-2">
                        <div class="form-group form-floating  mb-3">
                            <img src="" style="height: 70px;" id="preview-image">
                            <!-- <label for="author">Munculkan fotonya di sini</label> -->
                            <p class="text-danger" id="author1" style="display: none;">Munculkan fotonya di sini</p>
                        </div>
                    </div>
                     <div class="col-12 col-md-12 col-lg-12">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" name="catatan" placeholder="Tuliskan" value="Tuliskan secara singkat kondisi anggota yang akan dikunjungi, juga hal lain yang memberi penjelasan mengenai permintaan kunjungan." id="catatan">
                            <label for="names">Catatan Permintaan Kunjungan</label>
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
                                                    <input type="text" class="form-control" placeholder="googeladdress" id="" name="googeladdress">
                                                    <label for="keterangan">Google Address</label>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-4">
                                                <div class="form-group form-floating  mb-3">
                                                    <input required readonly type="text" class="form-control" name="latitude" placeholder="Email" id="latitude">
                                                    <label for="latitude">Google Latititude</label>
                                                    <p class="text-danger" id="latitude1" style="display: none;">Please fill in this field</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-4">
                                                <div class="form-group form-floating  mb-3">
                                                    <input required readonly type="text" class="form-control" name="longitude" placeholder="Email" id="longitude">
                                                    <label for="longitude">Google Longitude</label>
                                                    <p class="text-danger" id="longitude1" style="display: none;">Please fill in this field</p>
                                                </div>
                                            </div>
                                            
                                            <h6 class="mb-1">Visit Location Address</h6>
                                            <div class="col-12 col-md-6 col-lg-4">
                                                <div class="form-group form-floating  mb-3">
                                                    <input type="text" class="form-control" placeholder="" id="actualaddress" name="actualaddress">
                                                    <label for="keterangan">Visit Address</label>
                                                    <p class="text-danger" id="actualaddress1" style="display: none;">Please fill in this field</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-4">
                                                <div class="form-group form-floating  mb-3">
                                                    <input type="text" class="form-control" placeholder="" id="actualzip" name="actualzip">
                                                    <label for="keterangan">Zip Code</label>
                                                    <p class="text-danger" id="actualzip1" style="display: none;">Please fill in this field</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-4">
                                                <div class="form-group form-floating  mb-3">
                                                    <select class="form-control" name="id_city" id="id_city">
                                                        @foreach($city as $item)
                                                        <option value="{{ $item->id_city }}">{{ $item->namecity }}</option>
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
                                                    <input type="text" class="form-control" placeholder="" id="actualremarktoreachlocation" name="actualremarktoreachlocation">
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
                
                <div class="row h-100 ">
                    <div class="col-md-6 mb-1">
                        <button class="btn btn-lg btn-default w-100 shadow" type="button" onclick="return save()">Save</button>
                    </div>
                    <div class="col-md-6 mb-1">
                        <button class="btn btn-lg btn-danger w-100 shadow text-white" type="reset">Batal</button>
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

        </div>
        <!-- main page content ends -->

    </main>
    <!-- Page ends-->
    <!-- Page ends-->
@endsection

    @section('script')
        <script>
            function save(){

                if($('#namevisitee').val() == 0) {
                    $("#namevisitee1").css("display", "");
                }else if($('#id_visreason').val().length == 0) {
                    $("#id_visreason1").css("display", "");
                }else if($('#id_visprivacy').val().length == 0) {
                    $("#id_visprivacy1").css("display", "");
                } else if($('#waktukunjungan').val().length == 0) {
                    $("#waktukunjungan1").css("display", "");
                }else if($('#upload-image').val().length == 0) {
                    $("#upload-image1").css("display", "");
                }else if($('#latitude').val().length == 0) {
                    $("#latitude1").css("display", "");
                } else if($('#longitude').val().length == 0) {
                    $("#longitude1").css("display", "");
                }else if($('#actualaddress').val().length == 0) {
                    $("#actualaddress1").css("display", "");
                }else if($('#actualzip').val().length == 0) {
                    $("#actualzip1").css("display", "");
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
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
            $("#upload-image").change(function(){
                readURLImage(this);
                // $('#card-preview').show();
            });
        </script>

        <script type="text/javascript">
            $("#namevisitee").keyup(function(){
                $('#namevisitee-auto').html(this.value);
            })

            $("#catatan").keyup(function(){
                $('#catatan-auto').html(this.value);
            })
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
