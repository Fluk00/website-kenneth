@extends('layouts.app')



@section('content')

<!-- Begin page -->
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


        <div class="row h-100 ">

            <div class="col-12 mb-4">

                <a id="search" target="_self" class="btn btn-default btn-lg w-100">SEARCH</a>

            </div>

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

        <!-- main page content -->
        <div class="main-container container">
            <!-- list data request money -->
            <!-- <div class="row mb-3">
                <div class="col">
                    <h6 class="title">Sampe ini mau dipakai, karena perlu yg ada button-icon di paling kanan</h6>
                </div>
                <div class="col-auto align-self-center">
                    <a href="transactions.html" class="small">New Request</a>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-auto">
                                    <div class="avatar avatar-44 shadow-sm rounded-10">
                                        <img src="assets/img/user3.jpg" alt="">
                                    </div>
                                </div>
                                <div class="col align-self-center ps-0">
                                    <p class="small mb-1"><a href="profile.html" class="fw-medium">Apakah ini bisa jadi Drop Down dan Search? Karena saya perlu icon di kanan sebegai tombol reset. Jadi kalau diklik maka Drop Down akan otomatis menjadi default ANY BLOOD TYPE </a> <span
                                            class="text-muted">request send</span></p>
                                    <p>150 <span class="text-muted">$</span> <small class="text-muted">1 min ago</small>
                                    </p>
                                </div>
                                <div class="col-auto">
                                    <button class="btn btn-44 btn-light text-danger shadow-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
        <!-- main page content ends -->
        <!-- Executive Member -->
        <div class="row" id="card-mode">
            <div class="row mb-3">
                <div class="col">
                    <h6 class="title">Executive Team</small>
                    </h6>
                </div>
            </div>
            <!-- SWIPER -->
            <div class="row mb-3">
                <div class="col-12 px-0">
                    <!-- swiper users connections -->
                    <div class="swiper-container connectionwiper">
                        <div class="swiper-wrapper">
                            @foreach($team as $item)
                            <div class="swiper-slide">
                                {{-- Jika Super Admin, tetap ke profile (Edit Mode) --}}
                                @if(auth()->user()->role === 'super_admin')
                                    <a href="{{ url('profile/'. $item->id_member) }}" class="card text-center">
                                {{-- Jika Regular Member, ubah ke mymemberprofile (Read-Only) --}}
                                @else
                                    <a href="{{ url('mymemberprofile/'. $item->id_member) }}" class="card text-center"> 
                                @endif
                                    <div class="card-body">
                                        <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">
                                            <img src="{{ $item->photomember }}" alt="pict">
                                        </figure>
                                        <p class="text-color-theme size-12 small">{{ substr($item->name,0,10) }}</p>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Executive Member -->
        <div id="searchResult" style="display:none;" style=" margin-top:-20px;">
            <h6 class="title"><span id="hasilnya">Search Result (0 row) </span></h6>
        </div>
        <div class="row mb-3">

            <div class="col">
                <a class="small mb-3" onclick="dataAbjad('A','B');"><span class="badge bg-primary fw-light">A-B</span></a>
                <a class="small mb-3" onclick="dataAbjad('C','D');"><span class="badge bg-primary fw-light">C-D</span></a>
                <a class="small mb-3" onclick="dataAbjad('E','F');"><span class="badge bg-primary fw-light">E-F</span></a>
                <a class="small mb-3" onclick="dataAbjad('G','H');"><span class="badge bg-primary fw-light">G-H</span></a>
                <a class="small mb-3" onclick="dataAbjad('I','J');"><span class="badge bg-primary fw-light">I-J</span></a>
                <a class="small mb-3" onclick="dataAbjad('K','L');"><span class="badge bg-primary fw-light">K-L</span></a>
                <a class="small mb-3" onclick="dataAbjad('M','N');"><span class="badge bg-primary fw-light">M-N</span></a>
                <a class="small mb-3" onclick="dataAbjad('O','P');"><span class="badge bg-primary fw-light">O-P</span></a>
                <a class="small mb-3" onclick="dataAbjad('Q','R');"><span class="badge bg-primary fw-light">Q-R</span></a>
                <a class="small mb-3" onclick="dataAbjad('S','T');"><span class="badge bg-primary fw-light">S-T</span></a>
                <a class="small mb-3" onclick="dataAbjad('U','V');"><span class="badge bg-primary fw-light">U-V</span></a>
                <a class="small mb-3" onclick="dataAbjad('W','X');"><span class="badge bg-primary fw-light">W-X</span></a>
                <a class="small mb-3" onclick="dataAbjad('Y','Z');"><span class="badge bg-primary fw-light">Y-Z</span></a>
            </div>

            <div class="col-md-3 d-flex align-items-center justify-content-end">
                <a class="small" onclick="document.getElementById('memberTambah').style.display = 'block'">
                    <span class="badge bg-primary fw-light">Add Member</span></a>
            </div>

            <div class="card card-body my-3 card-add" id="memberTambah" style="display: none;">
                <!-- ADD MEMBER -->
                <form method="post" method="POST" action="{{ url('member/add') }}">
                    @csrf
                    <div class="row">
                        <div class="col">
                            <div class="form-group form-floating  mb-3">
                                <input required type="text" class="form-control" name="numberregistermember" id="numberregistermember">
                                <label for="names">Reg Number</label>
                                <p class="text-danger mb-0" id="numberregistermember-empty" style="display: none;">
                                    Please fill in this field
                                </p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group form-floating  mb-3">
                                <input required type="text" class="form-control" name="namemember" id="namemember">
                                <label for="names">Member Name</label>
                                <p class="text-danger mb-0" id="namemember-empty" style="display: none;">
                                    Please fill in this field
                                </p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group form-floating  mb-3">
                                <input required type="text" class="form-control" name="phone1" id="phone1">
                                <label for="names">Mobile Phone</label>
                                <p class="text-danger mb-0" id="phone1-empty" style="display: none;">
                                    Please fill in this field
                                </p>
                                <p class="text-danger" id="phone1-invalid" style="display: none;">
                                    Please use 628xxxx format (ex: 628123456789 for 08123456789)
                                </p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group form-floating  mb-3">
                                <input required type="text" class="form-control" name="address" id="address">
                                <label for="names">Address</label>
                                <p class="text-danger mb-0" id="address-empty" style="display: none;">
                                    Please fill in this field
                                </p>
                            </div>
                        </div>
                        <div class="card-body col-12 col-md-12 col-lg-12">
                            <div class="row">
                                <div class="col d-grid">
                                    <button onclick="savemember()" class="btn btn-lg btn-default w-100 shadow" type="button">Save</button>
                                </div>
                                <div class="col d-grid">
                                    <a class="btn btn-danger btn-lg shadow-sm text-white" type="reset" onclick="document.getElementById('memberTambah').style.display='none'">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                        <div class="toast toast-save-member mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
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
        </div>

        <div class="row" id="member-search-mode" style="display: hidden;">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <ul class="list-group list-group-flush bg-none">
                        <div id="tmember">
                            @foreach($sel_ab as $item)
                            <li class="list-group-item">
                                <a style="color: #212529" href="{{ url('profile/'.$item->id_member) }}">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                <img src="{{ $item->photomember }}" alt="pict">
                                            </div>
                                        </div>
                                        <div class="col align-self-center ps-0">
                                            <p class="text-color-theme mb-0">{{ $item->namemember }}</p>
                                            <p class="text-muted size-12">{{ $item->address }}</p>
                                        </div>
                                        <div class="col-auto text-end">
                                            <p>
                                                <small class="text-muted size-12">Online <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span></small>
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            @endforeach
                        </div>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- main page content ends -->

</main>
<!-- Page ends-->

@endsection

@section('script')
<script type="text/javascript">
    var advancedstatus = 0;

    $('#search').on('click', function() {
        // console.log('ok')
        $value = $('#searchmember').val();
        document.getElementById('card-mode').style.display = 'none';
        document.getElementById('member-search-mode').style.display = 'block';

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
                    document.getElementById('searchResult').style.display = "";
                    document.getElementById('searchResult').style = "margin-top:-15px";
                    var jlh = 0;
                    if (document.getElementById('hasilsearch') !== null) {
                        jlh = parseInt(document.getElementById('hasilsearch').innerHTML);

                    }
                    document.getElementById('hasilnya').innerHTML = "Search Result (0 row)";

                    if (jlh == 1) {
                        document.getElementById('hasilnya').innerHTML = "Search Result (1 row)";
                    } else if (jlh > 1) {
                        document.getElementById('hasilnya').innerHTML = "Search Result (" + jlh + "  rows)";
                    }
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

                    document.getElementById('searchResult').style.display = "";
                    document.getElementById('searchResult').style = "margin-top:-15px";
                    var jlh = 0;
                    if (document.getElementById('hasilsearch') !== null) {
                        jlh = parseInt(document.getElementById('hasilsearch').innerHTML);

                    }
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

    function advanced() {
        document.getElementById('advancedmode').style.display = 'block'
        document.getElementById('advancedbutton').style.display = 'none'
        document.getElementById('simplebutton').style.display = 'block'
        advancedstatus = 1;
    }

    function validateMobile(number) {
        const cleanedNumber = number.replace(/\D/g, '');
        const pattern = /^62\d{9,12}$/;
        return pattern.test(cleanedNumber)
    }

    function simple() {
        document.getElementById('advancedmode').style.display = 'none'
        document.getElementById('advancedbutton').style.display = 'block'
        document.getElementById('simplebutton').style.display = 'none'
        advancedstatus = 0;
    }

    function savemember() {
        let isInvalid = false;

        if (!$('#numberregistermember').val()) {
            $("#numberregistermember-empty").css("display", "");
            isInvalid = true;
        } else {
            $('#numberregistermember-empty').css('display', 'none');
        }

        if (!$('#namemember').val()) {
            $("#namemember-empty").css("display", "");
            isInvalid = true;
        } else {
            $('#namemember-empty').css('display', 'none');
        }

        const phone = $('#phone1').val();
        if (!phone) {
            $("#phone1-empty").css("display", "");
            isInvalid = true;
        } else {
            $('#phone1-empty').css('display', 'none');
            if (!validateMobile(phone)) {
                $('#phone1-invalid').css('display', '');
                isInvalid = true;
            } else {
                $('#phone1-invalid').css('display', 'none');
            }
        }
        if (!$('#address').val()) {
            $("#address-empty").css("display", "");
            isInvalid = true;
        } else {
            $('#address-empty').css('display', 'none');
        }

        if (!isInvalid) {
            $('.toast-save-member').toast('show');
            $(".save").show();
        }
    }
</script>

</script>
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'csrftoken': '{{ csrf_token() }}'
        }
    });
</script>

@endsection