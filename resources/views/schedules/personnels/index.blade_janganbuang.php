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

                    <h5>Personnel Scheduling</h5>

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

                            <h3 class="mb-0 text-color-theme" id="namevisitee-auto">{Nama Event}</h3>

                            <p class="text-muted " id="namaanggota-auto">{Tanggal}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted" id="catatan-auto">

                        {Catatan Event}.

                    </p>

                </div>

            </div>



            

            <form action="{{ url('visit/request/store') }}" method="post" enctype="multipart/form-data">

                @csrf

                <div class="row h-100 mb-4">

                

                    <!-- profile information -->

                    <div class="row mb-3">

                        <div class="col">

                            <h6>Data Event</h6>

                        </div>

                    </div>

                                
                    <!--
                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <input type="text" class="form-control" name="namevisitee" placeholder="Name" id="namevisitee">

                            <label for="names">Judul Kunjungan</label>

                            <p class="text-danger" id="namevisitee1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>
                    -->

                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_visreason" id="id_visreason">

                                @foreach($visreason as $item)

                                <option value="{{ $item->id_qrcode}}">{{ $item->eventnonregularname }}</option>

                                @endforeach

                            </select>

                            <label for="names">Name Event (drop down)</label>

                            <p class="text-danger" id="id_visreason1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                    

                    

                    <div class="col-6 col-md-6 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <input type="date" class="form-control" name="waktukunjungan" placeholder="Name" id="waktukunjungan">

                            <label for="names">Permintaan Visitasi Pada Tanggal</label>

                            <p class="text-danger" id="waktukunjungan1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div> 
                    
                    <div class="col-12 col-md-12 col-lg-12">

                        <div class="form-group form-floating  mb-3">

                            <!-- <input type="text" class="form-control" name="catatan" placeholder="Tuliskan secara singkat kondisi anggota yang akan dikunjungi, juga hal lain yang memberi penjelasan mengenai permintaan kunjungan." id="catatan"> -->
                            <textarea name="catatan" id="catatan" cols="10" rows="5" class="form-control"></textarea>

                            <label for="names">Catatan Kepada Petugas</label>

                            <p class="text-danger" id="catatan1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                    

                    <!-- profile information -->

                    <div class="row mb-3">

                        <div class="col">

                            <h6>Personnel Yang Bertugas</h6>

                        </div>

                    </div>


                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_member" id="id_member">

                                @foreach($visprivacy as $item)

                                <option value="{{ $item->id_member }}">{{ $item->namemember }}</option>

                                @endforeach

                            </select>

                            <label for="names">Petugas 1</label>

                            <p class="text-danger" id="id_member1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                     <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_role" id="id_role">

                                @foreach($vispriority as $item)

                                <option value="{{ $item->id_role }}">{{ $item->namerole }}</option>

                                @endforeach

                            </select>

                            <label for="names">Role</label>

                            <p class="text-danger" id="id_role1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>
                    
                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_member" id="id_member">

                                @foreach($visprivacy as $item)

                                <option value="{{ $item->id_member }}">{{ $item->namemember }}</option>

                                @endforeach

                            </select>

                            <label for="names">Petugas 2</label>

                            <p class="text-danger" id="id_member1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                     <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_role" id="id_role">

                                @foreach($vispriority as $item)

                                <option value="{{ $item->id_role }}">{{ $item->namerole }}</option>

                                @endforeach

                            </select>

                            <label for="names">Role</label>

                            <p class="text-danger" id="id_role1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>
                    
                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_member" id="id_member">

                                @foreach($visprivacy as $item)

                                <option value="{{ $item->id_member }}">{{ $item->namemember }}</option>

                                @endforeach

                            </select>

                            <label for="names">Petugas 3</label>

                            <p class="text-danger" id="id_member1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                     <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_role" id="id_role">

                                @foreach($vispriority as $item)

                                <option value="{{ $item->id_role }}">{{ $item->namerole }}</option>

                                @endforeach

                            </select>

                            <label for="names">Role</label>

                            <p class="text-danger" id="id_role1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>
                    
                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_member" id="id_member">

                                @foreach($visprivacy as $item)

                                <option value="{{ $item->id_member }}">{{ $item->namemember }}</option>

                                @endforeach

                            </select>

                            <label for="names">Petugas 4</label>

                            <p class="text-danger" id="id_member1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                     <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_role" id="id_role">

                                @foreach($vispriority as $item)

                                <option value="{{ $item->id_role }}">{{ $item->namerole }}</option>

                                @endforeach

                            </select>

                            <label for="names">Role</label>

                            <p class="text-danger" id="id_role1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>
                    
                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_member" id="id_member">

                                @foreach($visprivacy as $item)

                                <option value="{{ $item->id_member }}">{{ $item->namemember }}</option>

                                @endforeach

                            </select>

                            <label for="names">Petugas 5</label>

                            <p class="text-danger" id="id_member1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                     <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <select class="form-control" name="id_role" id="id_role">

                                @foreach($vispriority as $item)

                                <option value="{{ $item->id_role }}">{{ $item->namerole }}</option>

                                @endforeach

                            </select>

                            <label for="names">Role</label>

                            <p class="text-danger" id="id_role1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>
                    
                    

                    

                    <!--
                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <input type="text" class="form-control" name="usia" placeholder="Name" id="usia">

                            <label for="names">Usia</label>

                            <p class="text-danger" id="usia1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                    <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <input type="text" class="form-control" name="telp" placeholder="Name" id="telp">

                            <label for="names">Nomor Telepon</label>

                            <p class="text-danger" id="telp1" style="display: none;">Please fill in this field</p>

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

                            

                            <p class="text-danger" id="author1" style="display: none;">Munculkan fotonya di sini</p>

                        </div>

                    </div>

                    -->
                    
                    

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
            </form>



        </div>

        <!-- main page content ends -->



    </main>

    <!-- Page ends-->

    <!-- Page ends-->

@endsection



    @section('script')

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
                    latitude    = posisi.coords.latitude;
                    longitude   = posisi.coords.longitude;
                    console.log(latitude);
                    
                }

            function save(){



                if($('#namevisitee').val() == 0) {
                    $("#namevisitee1").css("display", "");
                }else if($('#id_visreason').val().length == 0) {

                    $("#id_visreason1").css("display", "");

                }else if($('#id_member').val().length == 0) {

                    $("#id_member1").css("display", "");

                } else if($('#id_role').val().length == 0) {

                    $("#id_role1").css("display", "");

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

                }else if($('#upload-image').val().length == 0) {

                    $("#upload-image1").css("display", "");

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
        </script>

    @endsection

