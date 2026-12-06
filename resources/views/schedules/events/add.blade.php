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

<main class="h-100 has-header">



    <!-- Header -->

    <header class="header position-fixed">

        <div class="row">

            <div class="col-auto">

                <button class="btn btn-light back-btn">

                    <i class="bi bi-arrow-left"> </i>Cancel

                </button>

            </div>

            <div class="col align-self-center text-center">

                <h5>Event Management</h5>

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

                @if(Session('error'))

                <div class="alert alert-danger">

                    <div>{{Session::get('error')}}</div>

                </div>

                @endif

                @if(Session('success'))

                <div class="alert alert-success">

                    <div>{{Session::get('success')}}</div>

                </div>

                @endif

                <div class="row">

                    <div class="col-auto">

                        <figure class="avatar avatar-60 rounded-10">

                            <img src="{{ asset('assets/img/user1.jpg') }}" alt="">

                        </figure>

                    </div>

                    <div class="col px-0 align-self-center">

                        <h3 class="mb-0 text-color-theme" id="eventname-auto">{ Event Name }</h3>

                        <p class="text-muted" id="datefrom-auto">{ Date From }</p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <p class="text-muted " id="catatan-auto">

                    { catatan }

                </p>

            </div>

        </div>



        <form id="form-add" enctype="multipart/form-data" action="{{ route('eventregular.store') }}" method="POST">

            @csrf

            <!-- profile information -->

            <div class="row mb-3">

                <div class="col">

                    <h6>Event Information</h6>

                </div>

            </div>

            <div class="row h-100 mb-4">

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <select class="form-control" name="id_eventregular_mst" id="id_eventregular">

                            @foreach($eventregular as $item)

                            <option value="{{ $item->id_eventregular}}">{{ $item->nameeventregular }}</option>

                            @endforeach

                        </select>

                        <label for="keterangan">Event Type</label>

                        <p class="text-danger" id="id_eventregular1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input type="text" class="form-control" placeholder="Name Event" id="eventname" required name="nameeventregular">

                        <label for="keterangan">Event Name</label>

                        <p class="text-danger mb-0" id="event_name_empty" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input type="text" class="form-control" placeholder="speaker" id="speaker" required name="speaker">

                        <label for="keterangan">Keynote Speaker</label>

                        <p class="text-danger" id="speaker1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" placeholder="Keterangan" id="catatan" required name="description">

                        <label for="keterangan">Notes</label>

                        <p class="text-danger" id="catatan1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>



                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input class="form-control" type="date" id="datefrom" required name="datefrom">

                        <label for="country">Date From</label>

                        <p class="text-danger" id="datefrom1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input type="time" class="form-control" placeholder="" id="timefrom" required name="timefrom">

                        <label for="country">Hour From</label>

                        <p class="text-danger" id="timefrom1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <!--

                    <div class="col-12 col-md-6 col-lg-3">

                        <div class="form-floating mb-3">

                            <select class="form-control" id="jam" required name="jam">

                                <option selected>06</option>

                                <option>08</option>

                                <option>10</option>

                                <option>17</option>

                            </select>

                            <label for="country">Hour From (wajib isi)</label>

                            <p class="text-danger" id="select1" style="display: none;">Please fill in this field</p>

                        </div>

                    </div>

                    -->

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input class="form-control" type="date" id="dateto" required name="dateto">

                        <label for="country">Date To</label>

                        <p class="text-danger" id="dateto1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input type="time" class="form-control" placeholder="" id="hourto" required name="timeto">

                        <label for="country">Hour To</label>

                        <p class="text-danger" id="hourto1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input type="text" class="form-control" placeholder="" id="insideoroutside" required name="insideoroutside">

                        <label for="keterangan">Inside or Outside</label>

                        <p class="text-danger" id="insideoroutside1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <select class="form-control" name="id_locationroom" id="id_locationroom">

                            @foreach($locationroom as $item)

                            <option value="{{ $item->id_locationroom }}">{{ $item->namelocationroom }}</option>

                            @endforeach

                        </select>

                        <label for="keterangan">Location Building</label>

                        <p class="text-danger" id="id_locationroom1" style="display: none;">Please fill in this field</p>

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

                                                <p class="text-muted small" id="latlong">(Lat) , (Long)</p>
                                            </div>

                                            <div class="col-auto align-self-center">

                                                <button class="btn btn-link p-0">

                                                    <i class="bi bi-arrow-up-right-circle fs-2"></i>

                                                </button>

                                            </div>

                                        </div>

                                        <div class="row" style="margin-top:10px;">

                                            <input required readonly type="hidden" class="form-control" name="outsidelatitude" placeholder="Email" id="latitude">
                                            <input required readonly type="hidden" class="form-control" name="outsidelongitude" placeholder="Email" id="longitude">

                                            <h6 class="mb-1">Visit Location Address</h6>

                                            <div class="col-12 col-md-6 col-lg-4">

                                                <div class="form-group form-floating  mb-3">

                                                    <input type="text" class="form-control" placeholder="" id="outsideaddress" name="outsideaddress">

                                                    <label for="keterangan">Visit Address</label>

                                                    <p class="text-danger" id="outsideaddress1" style="display: none;">Please fill in this field</p>

                                                </div>

                                            </div>

                                            <div class="col-12 col-md-6 col-lg-4">

                                                <div class="form-group form-floating  mb-3">

                                                    <input type="text" class="form-control" placeholder="" id="outsidezip" name="outsidezip">

                                                    <label for="keterangan">Zip Code</label>

                                                    <p class="text-danger" id="outsidezip1" style="display: none;">Please fill in this field</p>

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
                                                    <!-- <input type="text" class="form-control" placeholder="" id="actualremarktoreachlocation" name="actualremarktoreachlocation"> -->
                                                    <textarea name="actualremarktoreachlocation" value="" id="actualremarktoreachlocation" cols="10" rows="5" class="form-control"></textarea>
                                                    <label for="actualremarktoreachlocation">Remark to Reach Location</label>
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

                <!-- Relation to Other Menu -->

                <div class="row mb-3">

                    <div class="col">

                        <h6>Relation to Other Menu</h6>

                    </div>

                </div>

                <div class="row">

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="card shadow-sm mb-4">

                            <ul class="list-group list-group-flush bg-none">

                                <li class="list-group-item">

                                    <div class="row">

                                        <div class="col-auto pr-0 align-self-center text-end">

                                            <div class="form-check form-switch">

                                                <input class="form-check-input" type="checkbox" id="settingscheck1" name="assign">

                                                <label class="form-check-label" for="settingscheck1"></label>

                                            </div>

                                        </div>

                                        <div class="col ps-0">

                                            <h6 class="mb-1">Assign PIC</h6>

                                            <p class="text-muted small">Available at menu Personnels to sign PIC - Roles</p>

                                        </div>

                                    </div>

                                </li>

                            </ul>

                        </div>

                    </div>

                    <!--
                <div class="col-12 col-md-8 col-lg-8">

                     <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="Keluarga besar organisasi akan melakukan kunjungan ke Kedubes Swedia dalam rangka menjajaki kerjasama dalam bidang kebudayaan. Mohon masing-masing Kadiv mempersiapkan timnya." 

                        placeholder="Keterangan" id="landingpagetext" name="landingpagetext">

                        <label for="keterangan">Confirmation to submit when scanning. </label>

                    </div>

                </div>
                -->

                </div>

                <!-- Info displayed at Landing Page -->

                <div class="row mb-3">

                    <div class="col">

                        <h6>Info at Landing Page</h6>

                    </div>

                </div>

                <div class="row">

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="card shadow-sm mb-4">

                            <ul class="list-group list-group-flush bg-none">

                                <li class="list-group-item">

                                    <div class="row">

                                        <div class="col-auto pr-0 align-self-center text-end">

                                            <div class="form-check form-switch">

                                                <input class="form-check-input" type="checkbox" id="settingscheck1" name="displayed" checked>

                                                <label class="form-check-label" for="settingscheck1"></label>

                                            </div>

                                        </div>

                                        <div class="col ps-0">

                                            <h6 class="mb-1">Displayed</h6>

                                            <p class="text-muted small">Displayed at Landing Page.</p>

                                        </div>

                                    </div>

                                </li>

                            </ul>

                        </div>

                    </div>

                    <div class="col-12 col-md-8 col-lg-8">

                        <div class="form-group form-floating  mb-3">

                            <input type="text" class="form-control" value="Keluarga besar organisasi akan melakukan kunjungan ke Kedubes Swedia dalam rangka menjajaki kerjasama dalam bidang kebudayaan. Mohon masing-masing Kadiv mempersiapkan timnya." placeholder="Keterangan" id="landingpagetext" name="landingpagetext">

                            <label for="keterangan">Text displayed at Landing Page</label>

                        </div>

                    </div>

                </div>



                <!-- QR Code Configuration -->

                <div class="row mb-3">

                    <div class="col">

                        <h6>QR Code Configuration</h6>

                    </div>

                </div>

                <div class="row">

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="card shadow-sm mb-4">

                            <ul class="list-group list-group-flush bg-none">

                                <li class="list-group-item">

                                    <div class="row">

                                        <div class="col-auto pr-0 align-self-center text-end">

                                            <div class="form-check form-switch">

                                                <input class="form-check-input" type="checkbox" id="settingscheck1" name="konfirmasi" checked>

                                                <label class="form-check-label" for="settingscheck1"></label>

                                            </div>

                                        </div>

                                        <div class="col ps-0">

                                            <h6 class="mb-1">Confirmation</h6>

                                            <p class="text-muted small">Tampilkan konfirmasi saat scan.</p>

                                        </div>

                                    </div>

                                </li>

                            </ul>

                        </div>

                    </div>

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="form-floating mb-3">

                            <select class="form-control" id="validscanfrom" name="validscanfrom">

                                <option selected>0 hr befor event</option>

                                <option>1 hr befor event</option>

                                <option>2 hr befor event</option>

                                <option>3 hr befor event</option>

                                <option>4 hr befor event</option>

                                <option>5 hr befor event</option>

                                <option>6 hr befor event</option>

                            </select>

                            <label for="country">Scan Valid From (wajib isi)</label>

                        </div>

                    </div>

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="form-floating mb-3">

                            <select class="form-control" id="validscanto" name="validscanto">

                                <option selected>0 hr after event</option>

                                <option>1 hr after event</option>

                                <option>2 hr after event</option>

                                <option>3 hr after event</option>

                                <option>4 hr after event</option>

                                <option>5 hr after event</option>

                                <option>6 hr after event</option>

                            </select>

                            <label for="country">Scan Valid Until (wajib isi)</label>

                        </div>

                    </div>
                </div>

                <div class="row h-100 ">

                    <div class="col-12 mb-4">

                        <a href="{{ url('/generate-pdf') }}" target="_blank" class="btn btn-default btn-lg w-100">Print PDF</a>

                    </div>

                </div>

                <div class="row h-100 ">

                    <div class="col-12 mb-4">

                        <button onclick="save()" class="btn btn-lg btn-default w-100 shadow" type="button">Save</button>

                        <!-- <button type="submit" target="_blank" class="btn btn-default btn-lg w-100">Save</button> -->

                    </div>

                </div>


            </div>

            <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">

                <div class="toast toast-save mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">

                    <div class="toast-header">

                        <img src="{{ asset('assets/img/logo_inch.png') }}" width="20px" class="rounded me-2" alt="...">

                        <strong class="me-auto">PERHATIAN!</strong>

                        <!-- <small>now</small> -->

                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>

                    </div>

                    <div class="toast-body">

                        <div class="row">

                            <div class="col save">

                                Apakah Anda yakin ingin menyimpan ini?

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





@endsection



@section('script')

<script>
    $(function() {

        notifikasi();

    });



    var notifikasi = (e) => {

        var alertNya = $('.alert');

        setTimeout(function() {

            alertNya.slideUp('slow');

        }, 2000);

    }



    // VALIDATION

    function save() {

        // console.log('ok')

        // if ($('#id_eventregular').val().length == 0) {

        //     $("#id_eventregular").css("display", "");
        //     isInvalid = true;

        // } 
        if ($('#eventname').val().length == 0) {
            $("#event_name_empty").css("display", "");
        } else {
            $('#event_name_empty').css('display', 'none');
        }

        if ($('#speaker').val().length == 0) {
            $("#speaker1").css("display", "");
        } else {
            $('#speaker1').css('display', 'none');
        }

        if ($('#catatan').val().length == 0) {

            $("#catatan1").css("display", "");

        } else {
            $('#catatan1').css('display', 'none');
        }
        if ($('#datefrom').val().length == 0) {

            $("#datefrom1").css("display", "");

        } else {
            $('#datefrom1').css('display', 'none');
        }
        if ($('#timefrom').val().length == 0) {

            $("#timefrom1").css("display", "");
        } else {
            $('#timefrom1').css('display', 'none');
        }
        if ($('#dateto').val().length == 0) {

            $("#dateto1").css("display", "");
        } else {
            $('#dateto1').css('display', 'none');
        }
        if ($('#hourto').val().length == 0) {
            $("#hourto1").css("display", "");
        } else {
            $('#hourto1').css('display', 'none');
        }
        if ($('#insideoroutside').val().length == 0) {

            $("#insideoroutside1").css("display", "");

        } else {
            $('#insideoroutside1').css('display', 'none');
        }
        if ($('#id_locationroom').val().length == 0) {

            $("#id_locationroom1").css("display", "");

        } else {
            $('#id_locationroom1').css('display', 'none');
        }
        if ($('#outsideaddress').val().length == 0) {

            $("#outsideaddress1").css("display", "");

        } else {
            $('#outsideaddress1').css('display', 'none');
        }
        if ($('#outsidezip').val().length == 0) {

            $("#outsidezip1").css("display", "");

        } else {
            $('#outsidezip1').css('display', 'none');
        }
        if ($('#id_city').val().length == 0) {

            $("#id_city1").css("display", "");

        }
        if ($('#actualremarktoreachlocation').val().length == 0) {

            $("#actualremarktoreachlocation1").css("display", "none");

        } else if ($('#id_locationroom').val().length == 0) {

            $("#id_locationroom1").css("display", "");

        } else {

            $('.toast-save').toast('show');

            $(".save").show();

        }

    }
</script>

<script type="text/javascript">
    $("#eventname").keyup(function() {
        if (this.value == "") {
            $('#eventname-auto').html("{ Event Name }");
        } else {
            $('#eventname-auto').html(this.value);
        }
    })
    $("#datefrom").keyup(function() {
        if (this.value == "") {
            $('#datefrom-auto').html('{ Date From }');
        } else {
            $('#datefrom-auto').html(this.value);
        }
    })
    $("#catatan").keyup(function() {
        if (this.value == "") {
            $('#catatan-auto').html('{ Catatan }');
        } else {
            $('#catatan-auto').html(this.value);
        }
    })



    var latitude = "-7.781921";
    var longitude = "110.364678";
    //* Fungsi untuk mendapatkan nilai latitude longitude
    function updateMarkerPosition(latLng) {
        document.getElementById('latitude').value = [latLng.lat()]
        document.getElementById('longitude').value = [latLng.lng()]
        document.getElementById('latlong').innerHTML = "(Lat) " + [latLng.lat()] + " (Long) " + [latLng.lng()] + " ";
    }
    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 12,
        center: new google.maps.LatLng(latitude, longitude),
        mapTypeId: google.maps.MapTypeId.ROADMAP
    });

    //posisi awal marker   

    var latLng = new google.maps.LatLng(latitude, longitude);
    /* buat marker yang bisa di drag lalu 
    panggil fungsi updateMarkerPosition(latLng)
    dan letakan posisi terakhir di id=latitude dan id=longitude
    */
    var marker = new google.maps.Marker({
        position: latLng,
        title: 'lokasi',
        map: map,
        draggable: true
    });

    updateMarkerPosition(latLng);
    google.maps.event.addListener(marker, 'drag', function() {
        // ketika marker di drag, otomatis nilai latitude dan longitude
        //menyesuaikan dengan posisi marker 
        updateMarkerPosition(marker.getPosition());
    });
</script>



@endsection