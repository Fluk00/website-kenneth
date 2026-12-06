@extends('layouts.app')



@section('content')

<main class="h-100 has-header">



    <!-- Header -->

    <header class="header position-fixed">

        <div class="row">

            <div class="col-auto">
                <a href="javascript:void(0)" target="_self" class="btn btn-light btn-44 menu-btn">
                    <i class="bi bi-list"></i>
                </a>
            </div>

            <div class="col align-self-center text-center">

                <h5>Member List</h5>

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



        <div class="row mb-3">

            <div class="col">

                <h6 class="title">Search Panel</small>

                </h6>

            </div>

            <div class="col-auto align-self-center">

                <a class="small" onclick="advanced();" id="advancedbutton"><span class="badge bg-primary fw-light">Change to Advanced Search</span></a>
                <a class="small" onclick="simple();" id="simplebutton" style="display: none;"><span class="badge bg-primary fw-light">Change to Simple Search</span></a>

            </div>

        </div>

        <!-- Search -->
        <div class="form-group form-floating mb-3">

            <input type="text" class="form-control " id="searchmember" placeholder="Search">

            <label class="form-control-label" for="search">Search Name/Address/Phone</label>

            <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('searchmember').value=''">

                <i class="bi bi-trash"></i>

            </button>

        </div>

        <!-- Search -->

        <!-- <div class="form-group form-floating mb-3">

            <input type="text" class="form-control " id="searchmember" placeholder="Search">

            <label class="form-control-label" for="search">Search Name/Address/Phone</label>

            <button type="button" class="text-color-theme tooltip-btn">

                <i class="bi bi-search"></i>

            </button>

        </div> -->



        <div style="display: none;" id="advancedmode">

            <div class="row h-100 mb-4">

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating mb-3">

                        <select class="form-control" id="id_membertype" required>
                            @foreach($membertype as $item)
                            <option value="{{ $item->id_membertype }}">{{ $item->namemembertype }}</option>
                            @endforeach
                        </select>
                        <label for="country">Member Type</label>
                        <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('id_membertype').value='-9'">
                            <i class="bi bi-trash"></i>
                        </button>

                    </div>


                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating mb-3">

                        <select class="form-control" id="id_gender" required>
                            @foreach($gender as $item)
                            <option value="{{ $item->id_gender }}">{{ $item->namegender }}</option>
                            @endforeach
                        </select>

                        <label for="country">Gender</label>
                        <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('id_gender').value='-9'">
                            <i class="bi bi-trash"></i>
                        </button>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating mb-3">

                        <select class="form-control" id="id_blood" required>
                            @foreach($blood as $item)
                            <option value="{{ $item->id_blood }}">{{ $item->nameblood }}</option>
                            @endforeach
                        </select>

                        <label for="country">Blood Type</label>
                        <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('id_blood').value='-9'">
                            <i class="bi bi-trash"></i>
                        </button>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating mb-3">

                        <select class="form-control" id="id_level" required>
                            @foreach($level as $item)
                            <option value="{{ $item->id_level }}">{{ $item->namelevel }}</option>
                            @endforeach
                        </select>

                        <label for="country">Age Group</label>
                        <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('id_level').value='-9'">
                            <i class="bi bi-trash"></i>
                        </button>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating mb-3">

                        <select class="form-control" id="id_occupation" required>
                            @foreach($occupation as $item)
                            <option value="{{ $item->id_occupation }}">{{ $item->nameoccupation }}</option>
                            @endforeach
                        </select>

                        <label for="country">Occupation</label>
                        <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('id_occupation').value='-9'">
                            <i class="bi bi-trash"></i>
                        </button>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating mb-3">

                        <select class="form-control" id="id_expertise" required>
                            @foreach($expertise as $item)
                            <option value="{{ $item->id_expertise }}">{{ $item->nameexpertise }}</option>
                            @endforeach
                        </select>

                        <label for="country">Expertise</label>
                        <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('id_expertise').value='-9'">
                            <i class="bi bi-trash"></i>
                        </button>

                    </div>

                </div>

            </div>
        </div>

        <!-- 
        <div style="display: none;" id="advancedmode">

            <div class="row h-100 mb-4">

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-floating mb-3">

                        <select class="form-control" id="id_membertype" required>
                            @foreach($membertype as $item)
                            <option value="{{ $item->id_membertype }}">{{ $item->namemembertype }}</option>
                            @endforeach
                        </select>

                        <label for="country">Member Type</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-floating mb-3">

                        <select class="form-control" id="id_gender" required>
                            @foreach($gender as $item)
                            <option value="{{ $item->id_gender }}">{{ $item->namegender }}</option>
                            @endforeach
                        </select>

                        <label for="country">Gender</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-floating mb-3">

                        <select class="form-control" id="id_blood" required>
                            @foreach($blood as $item)
                            <option value="{{ $item->id_blood }}">{{ $item->nameblood }}</option>
                            @endforeach
                        </select>

                        <label for="country">Blood Type</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-floating mb-3">

                        <select class="form-control" id="id_level" required>
                            @foreach($level as $item)
                            <option value="{{ $item->id_level }}">{{ $item->namelevel }}</option>
                            @endforeach
                        </select>

                        <label for="country">Age Group</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-floating mb-3">

                        <select class="form-control" id="id_occupation" required>
                            @foreach($occupation as $item)
                            <option value="{{ $item->id_occupation }}">{{ $item->nameoccupation }}</option>
                            @endforeach
                        </select>

                        <label for="country">Occupation</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-floating mb-3">

                        <select class="form-control" id="id_expertise" required>
                            @foreach($expertise as $item)
                            <option value="{{ $item->id_expertise }}">{{ $item->nameexpertise }}</option>
                            @endforeach
                        </select>

                        <label for="country">Expertise</label>

                    </div>

                </div>







            </div>
        </div>
 -->



        <div class="row h-100 ">

            <div class="col-12 mb-4">

                <a id="search" target="_self" class="btn btn-default btn-lg w-100">SEARCH</a>

            </div>

            <!--

            <div class="row mb-4 position-relative bg-dark text-white py-4">

                <div class="position-absolute start-0 top-0 coverimg h-100 w-100 opacity-5 z-index-0">

                    <img src="assets/img/banner.jpg" alt="">

                </div>

                <div class="col-12 col-md-6 col-lg-4 mx-auto align-self-center z-index-1 text-center">

                    <div class="avatar avatar-80 rounded-circle mx-auto theme-bg mb-3">

                        <i class="bi bi-person-circle size-32"></i>

                    </div>



                    <h4 class=" mb-2">Meet People, Meet the Team</h4>

                    <p class="text-center small">Find desired people profile here.</p>

                </div>

            </div>

			-->



            <!-- SWIPER -->

            <div class="row mb-3">

                <div class="col-12 px-0">

                    <!-- swiper users connections -->
                    <!--
                    <div class="swiper-container connectionwiper">

                        <div class="swiper-wrapper">

                            <div class="swiper-slide">

                                <a href="profile.html" class="card text-center">

                                    <div class="card-body">

                                        <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">

                                            <img src="assets/img/user4.jpg" alt="">

                                        </figure>

                                        <p class="text-color-theme size-12 small">Nicolas</p>

                                    </div>

                                </a>

                            </div>



                            <div class="swiper-slide">

                                <a href="profile.html" class="card text-center">

                                    <div class="card-body">

                                        <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">

                                            <img src="assets/img/user2.jpg" alt="">

                                        </figure>

                                        <p class="text-color-theme size-12 small">Shelvey</p>

                                    </div>

                                </a>

                            </div>



                            <div class="swiper-slide">

                                <a href="profile.html" class="card text-center">

                                    <div class="card-body">

                                        <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">

                                            <img src="assets/img/user3.jpg" alt="">

                                        </figure>

                                        <p class="text-color-theme size-12 small">Amenda</p>

                                    </div>

                                </a>

                            </div>



                            <div class="swiper-slide">

                                <a href="profile.html" class="card text-center">

                                    <div class="card-body">

                                        <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">

                                            <img src="assets/img/user1.jpg" alt="">

                                        </figure>

                                        <p class="text-color-theme size-12 small">RXL15</p>

                                    </div>

                                </a>

                            </div>

                            <div class="swiper-slide">

                                <a href="profile.html" class="card text-center">

                                    <div class="card-body">

                                        <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">

                                            <img src="assets/img/user4.jpg" alt="">

                                        </figure>

                                        <p class="text-color-theme size-12 small">Nicolas</p>

                                    </div>

                                </a>

                            </div>



                            <div class="swiper-slide">

                                <a href="profile.html" class="card text-center">

                                    <div class="card-body">

                                        <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">

                                            <img src="assets/img/user2.jpg" alt="">

                                        </figure>

                                        <p class="text-color-theme size-12 small">Shelvey</p>

                                    </div>

                                </a>

                            </div>



                            <div class="swiper-slide">

                                <a href="profile.html" class="card text-center">

                                    <div class="card-body">

                                        <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">

                                            <img src="assets/img/user3.jpg" alt="">

                                        </figure>

                                        <p class="text-color-theme size-12 small">Amenda</p>

                                    </div>

                                </a>

                            </div>



                            <div class="swiper-slide">

                                <a href="profile.html" class="card text-center">

                                    <div class="card-body">

                                        <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">

                                            <img src="assets/img/user1.jpg" alt="">

                                        </figure>

                                        <p class="text-color-theme size-12 small">RXL15</p>

                                    </div>

                                </a>

                            </div>

                        </div>

                    </div>
                    -->

                </div>

            </div>

            <!-- Executive Member -->
            <div class="row mb-3">
                <div class="col">
                    <h6 class="title" id="executive_label">Executive Team</small>
                    </h6>
                </div>
            </div>

            <div id="searchResult" style="display: none;" style="margin-top:-20px;">
                <h6 class="title"><span id="hasilnya">Search Result (0 row) </span></h6>
            </div>
        </div>

        <!-- SHOW EXECUTIVE MEMBER -->
        <div class="row" id="card-mode">

            @foreach($data as $item)
            <div class="col-6 col-sm-4 col-md-3">
                <div class="card mb-4 shadow-sm">
                    <div class="card-body text-center">


                        <div class="row align-items-center ">
                            <a href="{{ url('mymemberprofile/'. $item->id_member) }}">
                                <figure class="avatar avatar-80 mx-auto mb-3 rounded-circle">
                                    <img src="{{ $item->photomember }}" alt="">
                                </figure>
                            </a>
                        </div>

                        <p class="mb-1 text-color-theme text-center">{{ $item->name }}</p>

                        <p class="text-small text-muted small mb-3">{{ $item->address }}</p>
                        <a class="btn btn-default btn-sm w-100 shadow-sm" target="_blank" href="http://wa.me/+62{{ substr($item->ph1,1) }}">Send WA</a>
                    </div>
                </div>
                </a>
            </div>
            @endforeach
        </div>

        <!-- SHOW MEMBER -->
        <div class="row" id="member-search-mode" style="display: hidden;">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <ul class="list-group list-group-flush bg-none">
                        <div id="tmember">

                        </div>
                    </ul>
                </div>
            </div>
        </div>



        <!--
            <div class="row">

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">

                    <div class="card mb-4 shadow-sm">

                        <div class="card-body text-center">

                            <div class="row align-items-center ">

                                <a href="profile.html " class="col">

                                    <figure class="avatar avatar-100 mx-auto mb-3 rounded-circle">

                                        <img src="assets/img/user1.jpg" alt="">

                                    </figure>

                                </a>

                            </div>

                            <p class="card-title mb-1 text-color-theme text-center">John McMohan</p>

                            <p class="text-small text-muted small">Chief Designer</p>

                            <p class="mb-4">Lorem ipsum dolor sit amet, consec tetur adipisicing elit, sed eiusmod exercitation

                                ullamco.</p>



                            <div class="row">

                                <div class="col d-grid">

                                    <button class="btn btn-default shadow-sm">Email</button>

                                </div>

                                <div class="col d-grid">

                                    <a href="chat-message.html" class="btn btn-light shadow-sm">Send WA</a>

                                </div>

                            </div>

                        </div>

                        <div class="card-footer text-center">

                            <a href="" class="text-muted mx-2"><i class="bi bi-facebook"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-twitter"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-linkedin"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-envelope"></i></a>

                        </div>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">

                    <div class="card mb-4 shadow-sm">

                        <div class="card-body text-center">

                            <div class="row align-items-center ">

                                <a href="profile.html " class="col">

                                    <figure class="avatar avatar-100 mx-auto mb-3 rounded-circle">

                                        <img src="assets/img/user2.jpg" alt="">

                                    </figure>

                                </a>

                            </div>

                            <p class="card-title mb-1 text-color-theme text-center">Alizee D'Souza</p>

                            <p class="text-small text-muted small">Lead Designer</p>

                            <p class="mb-4">Lorem ipsum dolor sit amet, consec tetur adipisicing elit, sed eiusmod exercitation

                                ullamco.</p>



                            <div class="row">

                                <div class="col d-grid">

                                    <button class="btn btn-default shadow-sm">Email</button>

                                </div>

                                <div class="col d-grid">

                                    <a href="chat-message.html" class="btn btn-light shadow-sm">Send WA</a>

                                </div>

                            </div>

                        </div>

                        <div class="card-footer text-center">

                            <a href="" class="text-muted mx-2"><i class="bi bi-facebook"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-twitter"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-linkedin"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-envelope"></i></a>

                        </div>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">

                    <div class="card mb-4 shadow-sm">

                        <div class="card-body text-center">

                            <div class="row align-items-center ">

                                <a href="profile.html " class="col">

                                    <figure class="avatar avatar-100 mx-auto mb-3 rounded-circle">

                                        <img src="assets/img/user3.jpg" alt="">

                                    </figure>

                                </a>

                            </div>

                            <p class="card-title mb-1 text-color-theme text-center">Joy Arihant</p>

                            <p class="text-small text-muted small">UX Designer</p>

                            <p class="mb-4">Lorem ipsum dolor sit amet, consec tetur adipisicing elit, sed eiusmod exercitation

                                ullamco.</p>



                            <div class="row">

                                <div class="col d-grid">

                                    <button class="btn btn-default shadow-sm">Email</button>

                                </div>

                                <div class="col d-grid">

                                    <a href="chat-message.html" class="btn btn-light shadow-sm">Send WA</a>

                                </div>

                            </div>

                        </div>

                        <div class="card-footer text-center">

                            <a href="" class="text-muted mx-2"><i class="bi bi-facebook"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-twitter"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-linkedin"></i></a>

                            <a href="" class="text-muted mx-2"><i class="bi bi-envelope"></i></a>

                        </div>

                    </div>

                </div>

            </div>
            -->


    </div>

    <!-- main page content ends -->

</main>

@endsection


@section('script')
<script type="text/javascript">
    var advancedstatus = 0;

    $('#search').on('click', function() {
        // console.log('ok')
        $value = $('#searchmember').val();
        // document.getElementById('card-mode').style.display = 'none'; 
        document.getElementById('member-search-mode').style.display = 'block';
        if (advancedstatus == 1) {
            $id_membertype = $('#id_membertype').val();
            $id_gender = $('#id_gender').val();
            $id_blood = $('#id_blood').val();
            $id_level = $('#id_level').val();
            $id_occupation = $('#id_occupation').val();
            $id_expertise = $('#id_expertise').val();

            $.ajax({
                type: 'get',
                url: '{{ url("member/search") }}',
                data: {
                    'search': $value,
                    'id_membertype': $id_membertype,
                    'id_gender': $id_gender,
                    'id_blood': $id_blood,
                    'id_level': $id_level,
                    'id_occupation': $id_occupation,
                    'id_expertise': $id_expertise,
                },
                success: function(data) {
                    $('#tmember').html(data);
                }
            });
        } else {
            $.ajax({
                type: 'get',
                url: '{{ url("member/search") }}',
                data: {
                    'search': $value
                },
                success: function(data) {
                    $('#tmember').html(data);
                }
            });

        }
    })

    function dataAbjad($abjad1, $abjad2) {
        $.ajax({
            type: 'get',
            url: '{{ url("member/searchabjad") }}',
            data: {
                'abjad1': $abjad1,
                'abjad2': $abjad2,
            },
            success: function(data) {
                $('#tmember').html(data);
            }
        });
    }


    <
    script type = "text/javascript" >
        var advancedstatus = 0;

    $('#search').on('click', function() {
        // console.log('ok')
        $value = $('#searchmember').val();
        document.getElementById('card-mode').style.display = 'none';
        document.getElementById('member-search-mode').style.display = 'block';
        //  document.getElementById('searchResult').style.display = 'block'; //
        //document.getElementById('executive_label').innerHTML = "Search Result";
        // document.getElementById('totalrow').innerHTML = "123";



        function hitungRow() {
            var input1 = parseFloat(document.getElementById('input1').value);
            var input2 = parseFloat(document.getElementById('input2').value);

            if (isNaN(input1) || isNaN(input2)) {
                alert('Masukkan angka pada kedua input.');
            } else {
                var hasil = input1 + input2;
                document.getElementById('hasil').textContent = hasil;
            }
        }


        // Menyembunyikan elemen "Executive Team"

        $('#executive-team').hide();

        if (advancedstatus == 1) {
            var $id_membertype = $('#id_membertype').val();
            var $id_gender = $('#id_gender').val();
            var $id_blood = $('#id_blood').val();
            var $id_level = $('#id_level').val();
            var $id_occupation = $('#id_occupation').val();
            var $id_expertise = $('#id_expertise').val();

            $.ajax({
                type: 'get',
                url: '{{ url("mymember/search") }}',
                data: {
                    'search': $value,
                    'id_membertype': $id_membertype,
                    'id_gender': $id_gender,
                    'id_blood': $id_blood,
                    'id_level': $id_level,
                    'id_occupation': $id_occupation,
                    'id_expertise': $id_expertise,
                },
                success: function(data) {
                    console.log("ok");
                    $('#tmember').html(data);
                    alert('SINI');
                }
            });
        } else {
            $.ajax({
                type: 'get',
                url: '{{ url("mymember/search") }}',
                data: {
                    'search': $value
                },
                success: function(data) {
                    $('#tmember').html(data);
                    //alert ('SITU 1');

                    document.getElementById('executive_label').style.display = "none";

                    document.getElementById('searchResult').style.display = "";
                    document.getElementById('searchResult').style = "margin-top:-15px";
                    //alert (parseInt(document.getElementById('hasilsearch').innerHTML));

                    var jlh = 0;
                    if (document.getElementById('hasilsearch') !== null) {
                        jlh = parseInt(document.getElementById('hasilsearch').innerHTML);
                    }

                    //alert ('SITU 2');
                    //alert (jlh);

                    document.getElementById('hasilnya').innerHTML = "Search Result (0 row)";

                    if (jlh == 1) {
                        document.getElementById('hasilnya').innerHTML = "Search Result (1 row)";
                    } else if (jlh > 1) {
                        document.getElementById('hasilnya').innerHTML = "Search Result (" + jlh + "  rows)";
                    }
                }
            });

        }
    })

    function advanced() {
        document.getElementById('advancedmode').style.display = 'block';
        document.getElementById('advancedbutton').style.display = 'none';
        document.getElementById('simplebutton').style.display = 'block';
        advancedstatus = 1;
    }

    function simple() {
        document.getElementById('advancedmode').style.display = 'none';
        document.getElementById('advancedbutton').style.display = 'block';
        document.getElementById('simplebutton').style.display = 'none';
        advancedstatus = 0;

    } <
    /> <
    script type = "text/javascript" >
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }); <
    />

    @endsection