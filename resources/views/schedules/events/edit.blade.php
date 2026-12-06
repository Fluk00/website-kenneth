@extends('layouts.app')



@section('content')

<main class="h-100 has-header">



    <!-- Header -->

    <header class="header position-fixed">

        <div class="row">

            <div class="col-auto">

                <button class="btn btn-light back-btn">

                    <i class="bi bi-arrow-left"> </i>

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

                <div class="row">

                    <div class="col-auto">

                        <figure class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                            <?php
                            $thumbnail = "";
                            $teks = $eventregular[0]->eventregularname;
                            // code...
                            if ($eventregular[0]->thumbnail == "") {
                                // code...
                                $teks = explode(",", $teks);

                                foreach ($teks as $t) {
                                    $kata = substr($t, 0, 1);
                                    $thumbnail .= $kata . " ";
                                }
                                if (isset($teks[0])) {
                                    echo substr($teks[0], 0, 1);
                                }
                                if (isset($teks[1])) {
                                    echo substr($teks[1], 0, 1);
                                }
                            } else {
                                echo '<img src="' . url($eventregular[0]->thumbnail) . '" alt="">';
                            }
                            ?>

                        </figure>

                    </div>

                    <div class="col px-0 align-self-center">

                        <h3 class="mb-0 text-color-theme" id="eventname-auto">{{ $eventregular[0]->eventregularname }}</h3>

                        <p class="text-muted" id="tanggal-auto">Tanggal : {{ $eventregular[0]->tanggal }}</p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <p class="text-muted " id="catatan-auto">

                    {{$eventregular[0]->keterangan}}

                </p>

            </div>

        </div>



        <!-- profile information -->

        <div class="row mb-3">

            <div class="col">

                <h6>Event Information</h6>

            </div>

        </div>
        <form action="{{ url('events/update')}}" method="post">

            @csrf

            <input type="hidden" value=" {{ $eventregular[0]->id_qrcode }}" name="id_qrcode">
            <div class="row h-100 mb-4">

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">
                        <select name="nameeventregular" class="form-control">
                            @foreach($data as $item)
                            <option value="{{$item->id_eventregular}}" @if($item->id_eventregular == $eventregular[0]->id_eventregulartype) selected @endif>
                                {{$item->nameeventregular}}
                            </option>
                            @endforeach
                        </select>
                        <label for="keterangan">Event Type</label>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input class="form-control" value="{{ $eventregular[0]->eventregularname }}" placeholder="eventname" id="eventname" name="eventregularname">

                        <label for="keterangan">Event Name</label>

                        <p class="text-danger" id="event_name_empty" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input type="text" class="form-control" placeholder="speaker" value="{{ $eventregular[0]->speaker }}" id="speaker" name="speaker">

                        <label for="keterangan">Keynote Speaker </label>

                        <p class="text-danger" id="speaker1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" placeholder="Keterangan" value="{{ $eventregular[0]->keterangan }}" id="catatan" name="keterangan">

                        <label for="keterangan">Notes</label>

                        <p class="text-danger" id="catatan1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>



                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input class="form-control" type="date" id="tanggal" value="{{ $eventregular[0]->tanggal }}" name="tanggal">

                        <label for="country">Date From</label>

                        <p class="text-danger" id="tanggal1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>
                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input type="time" class="form-control" placeholder="" id="timefrom" value="{{ $eventregular[0]->jam }}" required name="timefrom">

                        <label for="country">Hour From</label>

                        <p class="text-danger" id="timefrom1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>
                <!-- <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input type="number" class="form-control" placeholder="" id="jam" value="{{ $eventregular[0]->jam }}" name="timefrom">

                        <label for="country">Hour From</label>

                        <p class="text-danger" id="jam1" style="display: none;">Please fill in this field</p>

                    </div>




                </div> -->

                <!--

                    <div class="col-12 col-md-6 col-lg-3">

                        <div class="form-floating mb-3">

                            <select class="form-control" id="jam"  name="jam">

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

                        <input class="form-control" type="date" id="dateto" value="{{ $eventregular[0]->dateto }}" name="dateto">

                        <label for="country">Date To </label>

                        <p class="text-danger" id="dateto1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input type="time" class="form-control" value="{{ $eventregular[0]->hourto }}" placeholder="" id="hourto" name="timeto">

                        <label for="country">Hour To </label>

                        <p class="text-danger" id="hourto1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">

                        <input type="text" class="form-control" placeholder="" value="{{ $eventregular[0]->insideoroutside }}" id="insideoroutside" name="insideoroutside">

                        <label for="keterangan">Inside / Outside </label>

                        <p class="text-danger" id="insideoroutside1" style="display: none;">Please fill in this field</p>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-3">

                    <div class="form-floating mb-3">
                        <select name="namelocationroom" class="form-control">
                            @foreach($locationroom as $item)
                            <option value="{{$item->id_locationroom}}">
                                {{$item->namelocationroom}}
                            </option>
                            @endforeach
                        </select>
                        <label for="keterangan">Location Building</label>
                    </div>
                    <p class="text-danger" id="locationbuilding1" style="display: none;">Please fill in this field</p>


                </div>





                <div class="row">

                    <div class="col-12">

                        <div class="card shadow-sm mb-4">





                            <!--

                        <figure class="w-100">

                            <img src="../assets/img/map%402x.png" class="mw-100" alt="">

                        </figure>

                        -->

                            <div class="col-12 col-md-12  mb-12">

                                <div class="card shadow-sm">

                                    <div class="card-body">

                                        <div id="map"></div>

                                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d53231.962811927515!2d-117.15726395005734!3d33.5014375970648!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80db6252f51abe23%3A0x68bc0e88a03806a8!2sTemecula%2C%20CA%2C%20USA!5e0!3m2!1sen!2sin!4v1623665123540!5m2!1sen!2sin" class="h-190 w-100 rounded mb-3" allowfullscreen="" loading="lazy"></iframe>

                                        <div class="row" style="margin-top:10px;">



                                            <h6 class="mb-1">Google Location Address</h6>

                                            <div class="col-12 col-md-6 col-lg-4">

                                                <div class="form-group form-floating  mb-3">

                                                    <input type="text" class="form-control" placeholder="" id="" name="">

                                                    <label for="keterangan">Google Address</label>

                                                </div>

                                            </div>

                                            <div class="col-12 col-md-6 col-lg-4">

                                                <div class="form-group form-floating  mb-3">

                                                    <input type="text" class="form-control" placeholder="" id="" name="">

                                                    <label for="keterangan">Latitute</label>

                                                </div>

                                            </div>

                                            <div class="col-10 col-md-4 col-lg-3">

                                                <div class="form-group form-floating  mb-3">

                                                    <input type="text" class="form-control" placeholder="" id="" name="">

                                                    <label for="keterangan">Longitude</label>

                                                </div>

                                            </div>

                                            <div class="col-2 col-md-2 col-lg-1">

                                                <div class="col-auto align-self-center">

                                                    <a target="_blank" href="https://maps.google.com/?q=-6.9340079,107.7281035" class="btn btn-link p-0">

                                                        <i class="bi bi-arrow-up-right-circle fs-2"></i>

                                                    </a>

                                                </div>

                                            </div>



                                            <h6 class="mb-1">Event Location Address</h6>

                                            <div class="col-12 col-md-6 col-lg-4">

                                                <div class="form-group form-floating  mb-3">

                                                    <input type="text" class="form-control" value="{{ $eventregular[0]->actualaddress }}" placeholder="" id="actualaddress" name="actualaddress">

                                                    <label for="keterangan">Event Address</label>

                                                </div>

                                            </div>

                                            <div class="col-12 col-md-6 col-lg-4">

                                                <div class="form-group form-floating  mb-3">

                                                    <input type="text" class="form-control" placeholder="" value="{{ $eventregular[0]->actualzip }}" id="actualzip" name="actualzip">

                                                    <label for="keterangan">Zip Code</label>

                                                </div>

                                            </div>

                                            <div class="col-12 col-md-6 col-lg-3">

                                                <div class="form-floating mb-3">
                                                    <select name="namecity" class="form-control">
                                                        @foreach($city as $item)
                                                        <option value="{{$item->id_city}}">
                                                            {{$item->namecity}}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <label for="keterangan">City</label>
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

                                                    <input type="text" class="form-control" placeholder="" value="{{ $eventregular[0]->actualremarktoreachlocation }}" id="actualremarktoreachlocation" name="actualremarktoreachlocation">

                                                    <label for="keterangan">Remark to Reach Location</label>

                                                </div>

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

                                            <input class="form-check-input" type="checkbox" id="settingscheck1" name="konfirmasi">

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

                                            <input class="form-check-input" type="checkbox" id="settingscheck1" name="konfirmasi" checked>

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

                        <label for="keterangan">Confirmation to submit when scanning. </label>

                    </div>

                </div>

            </div>



            <!-- Email Notifications settings -->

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
                            <div class="col delete">
                                Apakah Anda yakin ingin menghapus ini?
                            </div>
                            <div class="col-auto align-self-center ps-0">

                                <button class="btn btn-sm btn-default btn-save" type="submit">Save</button>
                                @foreach($eventregular as $item)
                                <a href="{{ url('events/delete/' . $item->id_qrcode) }}" class="btn btn-sm btn-default btn-delete">Delete</a>
                                @endforeach

                            </div>

                        </div>

                    </div>

                </div>

            </div>
            <div class="main-container container">
                <div class="row h-100 ">
                    <div class="col-md-6 mb-1">
                        <!-- <button class="btn btn-lg btn-default shadow btn-block" type="submit">Save</button> -->
                        <button class="btn btn-lg btn-default w-100 shadow" type="button" onclick="return save()">Save</button>
                    </div>
                    <div class="col-md-6 mb-1">
                        <button class="btn btn-lg btn-danger w-100 shadow text-white" type="button" onclick="return hapus()">Delete</button>
                    </div>
                </div>
            </div>
        </form>
        <!-- add edit address form -->
        <!-- 
        <div class="row mb-3">

            <div class="col">

                <h6>Track Changes</h6>

            </div>

        </div>

        <div class="row">

            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly placeholder="Surname" id="surnames">

                    <label for="surnames">Created By</label>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly placeholder="Surname" id="surnames">

                    <label for="surnames">Created Date</label>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly value="@if($eventregular[0]->isused == 1) Yes @else No @endif" placeholder="Surname" id="surnames">

                    <label for="surnames">Is Used</label>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly placeholder="Surname" id="surnames">

                    <label for="surnames">Updated By</label>

                </div>

            </div>
            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly placeholder="Surname" id="surnames">

                    <label for="surnames">Updated Date</label>

                </div>

            </div>


            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly value="@if($eventregular[0]->isactivated == 1) Yes @else No @endif" placeholder="Surname" id="surnames">

                    <label for="surnames">Is Activated</label>

                </div>

            </div>



        </div> -->

        <!-- 
        <div class="row h-100 ">

            <div class="col-6 mb-4">
                <a class="btn btn-lg btn-default w-100 mb-4 shadow" href="{{ url('events/edit/'.$item->id_qrcode)}}">Edit</a>
            </div>
            <div class="col-6 mb-4">
                <button class="btn btn-lg btn-danger w-100 shadow text-white delete-data" id="" type="button">Delete</button>
            </div>

        </div> -->





    </div>

    <!-- main page content ends -->
</main>
@endsection

@section('script')

<script>
    function save() {
        let isInvalid = false;

        if (!$('#eventname').val()) {
            $("#event_name_empty").css("display", "");
            isInvalid = true;
        } else {
            $("#event_name_empty").css("display", "none");
        }
        if (!isInvalid) {
            $('.toast-save').toast('show');
            $(".btn-save").show();
            $(".save").show();
            $(".btn-delete").hide();
            $(".delete").hide();

        }

    }

    function hapus() {
        $('.toast-save').toast('show');
        $(".btn-save").hide();
        $(".save").hide();
        $(".btn-delete").show();
        $(".delete").show();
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
    $("#tanggal").keydown(function() {
        if (this.value == "") {
            $('#tanggal-auto').html('{ Tanggal }');
        } else {
            $('#tanggal-auto').html(this.value);
        }
    })
    $("#catatan").keyup(function() {
        if (this.value == "") {
            $('#catatan-auto').html('{ Catatan }');
        } else {
            $('#catatan-auto').html(this.value);
        }
    })
</script>

@endsection