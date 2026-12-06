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

                <h5>Guest List</h5>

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
            <input type="text" class="form-control " id="searchguest" placeholder="Search">
            <label class="form-control-label" for="search">Search Name/Address/Phone</label>
            <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('searchguest').value=''">
                <i class="bi bi-trash"></i>
            </button>

        </div>


        <div style="display: none;" id="advancedmode">

            <div class="row h-100 mb-4">

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating mb-3">

                        <select class="form-control" id="id_membertype" required>
                            @foreach ($membertype as $item)
                            <option value="{{ $item->id_membertype }}">{{ $item->namemembertype }}</option>
                            @endforeach
                        </select>
                        <label for="country">guest Type</label>
                        <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('id_membertype').value='-9'">
                            <i class="bi bi-trash"></i>
                        </button>

                    </div>


                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating mb-3">

                        <select class="form-control" id="id_gender" required>
                            @foreach ($gender as $item)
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
                            @foreach ($blood as $item)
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
                            @foreach ($level as $item)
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
                            @foreach ($occupation as $item)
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
                            @foreach ($expertise as $item)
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
        <!-- Executive guest -->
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
                        @foreach ($team as $item)
                        <div class="swiper-slide">
                            <a href="{{ url('profile/' . $item->id_member) }}" class="card text-center">
                                <div class="card-body">
                                    <figure class="avatar avatar-50 shadow-sm mb-1 rounded-10">
                                        <img src="{{ $item->photomember }}" alt="">
                                    </figure>
                                    <p class="text-color-theme size-12 small">{{ substr($item->name, 0, 10) }}</p>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Executive guest -->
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
                <a class="small" onclick="document.getElementById('guestTambah').style.display = 'block'">
                    <span class="badge bg-primary fw-light">Add Guest</span>
                </a>
            </div>

            <div class="card card-body my-3 card-add" id="guestTambah" style="display: none;">
                <!-- ADD GUEST -->
                <form method="POST" action="{{ url('guest/add') }}">
                    @csrf
                    <div class="row">
                        <div class="col">
                            <div class="form-group form-floating  mb-3">
                                <select class="form-control" name="id_organization" id="id_organization" required>
                                    <option value="1">
                                        UNDEFINED
                                    </option>

                                    @foreach ($organizations as $org)
                                    <option value={{ $org->id_church }}>
                                        {{ $org->namechurch }}
                                    </option>
                                    @endforeach
                                </select>
                                <label for="id_organization">Organization</label>
                                <p class="text-danger mb-0" id="id_organization-empty" style="display: none;">
                                    Please fill in this field
                                </p>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group form-floating  mb-3">
                                <input required type="text" class="form-control" name="guestname" placeholder="Twitter" id="guestname" />
                                <label for="names">Guest Name</label>
                                <p class="text-danger mb-0" id="guestname-empty" style="display: none;">
                                    Please fill in this field
                                </p>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group form-floating  mb-3">
                                <input required type="text" class="form-control" name="mobile" placeholder="Twitter" id="mobile" />
                                <label for="mobile">Mobile Phone</label>
                                <p class="text-danger mb-0" id="mobile-empty" style="display: none;">
                                    Please fill in this field
                                </p>
                                <p class="text-danger" id="mobile-invalid" style="display: none;">
                                    Please use 628xxxx format (ex: 628123456789 for 08123456789)
                                </p>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group form-floating  mb-3">
                                <input required type="text" class="form-control" name="address" placeholder="Twitter" id="address" />
                                <label for="address">Address</label>
                                <p class="text-danger mb-0" id="address-empty" style="display: none;">
                                    Please fill in this field
                                </p>
                            </div>
                        </div>

                        <div class="">
                            <div class="col-12 col-md-6 col-lg-12">
                                <div class="form-group form-floating mb-3">
                                    <input required type="text" class="form-control" name="remark" placeholder="Twitter" id="remark" />
                                    <label for="names">Remark</label>
                                    <p class="text-danger mb-0" id="remark-empty" style="display: none;">
                                        Please fill in this field
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card-body col-12 col-md-12 col-lg-12">
                            <div class="row">
                                <div class="col d-grid">
                                    <button onclick="saveguest()" class="btn btn-lg btn-default w-100 shadow" type="button">Save</button>
                                </div>
                                <div class="col d-grid">
                                    <a class="btn btn-danger btn-lg shadow-sm text-white" type="reset" onclick="document.getElementById('guestTambah').style.display='none'">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                        <div class="toast toast-save-guest mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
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
            </div>
        </div>
        <div class="row" id="guest-search-mode" style="display: hidden;">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <ul class="list-group list-group-flush bg-none">
                        <div id="tguest">
                            @foreach ($sel_ab as $item)
                            <li class="list-group-item">
                                <a style="color: #212529" href="{{ url('profile-guest/' . $item->id_guest) }}">
                                    <div class="row">
                                        <div class="col-auto">
                                            <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                <img src="{{ $item->photoguest }}" alt="">
                                            </div>
                                        </div>
                                        <div class="col align-self-center ps-0">
                                            <p class="text-color-theme mb-0">{{ $item->nameguest }}</p>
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
        $value = $('#searchguest').val();
        // document.getElementById('card-mode').style.display = 'none'; 
        document.getElementById('guest-search-mode').style.display = 'block';
        if (advancedstatus == 1) {
            $id_membertype = $('#id_membertype').val();
            $id_gender = $('#id_gender').val();
            $id_blood = $('#id_blood').val();
            $id_level = $('#id_level').val();
            $id_occupation = $('#id_occupation').val();
            $id_expertise = $('#id_expertise').val();

            $.ajax({
                type: 'get',
                url: '{{ url('
                guest / search ') }}',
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
                    $('#tguest').html(data);
                }
            });
        } else {
            $.ajax({
                type: 'get',
                url: '{{ url('
                guest / search ') }}',
                data: {
                    'search': $value
                },
                success: function(data) {
                    $('#tguest').html(data);
                }
            });

        }
    })

    function dataAbjad($abjad1, $abjad2) {
        $.ajax({
            type: 'get',
            url: '{{ url('
            guest / searchabjad ') }}',
            data: {
                'abjad1': $abjad1,
                'abjad2': $abjad2,
            },
            success: function(data) {
                $('#tguest').html(data);
            }
        });
    }

    function advanced() {
        document.getElementById('advancedmode').style.display = 'block'
        document.getElementById('advancedbutton').style.display = 'none'
        document.getElementById('simplebutton').style.display = 'block'
        advancedstatus = 1;
    }

    function simple() {
        document.getElementById('advancedmode').style.display = 'none'
        document.getElementById('advancedbutton').style.display = 'block'
        document.getElementById('simplebutton').style.display = 'none'
        advancedstatus = 0;
    }

    function validateMobile(number) {
        const cleanedNumber = number.replace(/\D/g, '');
        const pattern = /^62\d{9,11}$/;
        return pattern.test(cleanedNumber)
    }

    function saveguest() {
        let isInvalid = false;

        if ($('#id_organization').val() === '1') {
            $('#id_organization-empty').css('display', '');
            isInvalid = true;
        } else {
            $('#id_organization-empty').css('display', 'none');
        }

        if (!$('#guestname').val()) {
            $('#guestname-empty').css('display', '');
            isInvalid = true;
        } else {
            $('#guestname-empty').css('display', 'none');
        }

        const mobile = $('#mobile').val();
        if (!mobile) {
            $('#mobile-empty').css('display', '');
            isInvalid = true;
        } else {
            $('#mobile-empty').css('display', 'none');
            if (!validateMobile(mobile)) {
                $('#mobile-invalid').css('display', '');
                isInvalid = true;
            } else {
                $('#mobile-invalid').css('display', 'none');
            }
        }

        if (!$('#address').val()) {
            $('#address-empty').css('display', '');
            isInvalid = true;
        } else {
            $('#address-empty').css('display', 'none');
        }

        if (!$('#remark').val()) {
            $('#remark-empty').css('display', '');
            isInvalid = true;
        } else {
            $('#remark-empty').css('display', 'none');
        }

        if (!isInvalid) {
            $('.toast-save-guest').toast('show');
            $(".save").show();
        }
    }
</script>
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'csrftoken': '{{ csrf_token() }}'
        }
    });
</script>
@endsection