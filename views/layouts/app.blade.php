<!doctype html>

<html lang="en">



<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="">

    <meta name="author" content="">

    <meta name="generator" content="">

    <title>{{ config('app.title') }}</title>


    <!-- manifest meta -->

    <meta name="apple-mobile-web-app-capable" content="yes">

    <link rel="manifest" href="manifest.json" />



    <!-- Favicons -->

    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo_inch.png') }}" sizes="180x180">

    <link rel="icon" href="{{ asset('assets/img/logo_inch.png') }}" sizes="32x32" type="image/png">

    <link rel="icon" href="{{ asset('assets/img/logo_inch.png') }}" sizes="16x16" type="image/png">

    <!-- Datatable -->
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet">
    <!-- <link href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css" rel="stylesheet"> -->

    <!-- Google fonts-->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">



    <!-- bootstrap icons -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">


    <!-- date rage picker -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/daterangepicker/daterangepicker.css') }}">

    <!-- swiper carousel css -->

    <link rel="stylesheet" href="{{ asset('assets/vendor/swiperjs-6.6.2/swiper-bundle.min.css') }}">



    <!-- style css for this template -->

    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" id="style">

    <style>
        h5 {
            text-transform: capitalize !important;
        }
    </style>

    <script>
        // function validasiform(){
        //     // var form_valid = (document.getElementById('some_input').value == 'google');
        //     // if(!form_valid){
        //     //     alert('Given data is incorrect');
        //     //     return false;
        //     // }
        //     // return true;
        //     // toastr.error('The feed was removed.');
        //     $('.toast').toast('show');
        //     console.log("OK");
        //     // toastr.info('message <button type="button" class="btn clear btn-toastr" onclick="toastr.clear()">OK</button>' , 'Studio Message:');
        //     return false;
        // }
    </script>


    <script src="https://code.highcharts.com/highcharts.js"></script>
    <link rel="stylesheet" href="{{ url('assets/vendor/highchart/highcharts.js') }}">
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    @yield('head')

</head>



<body class="body-scroll" data-page="index">



    <!-- loader section -->

    <div class="container-fluid loader-wrap">

        <div class="row h-100">

            <div class="col-10 col-md-6 col-lg-5 col-xl-3 mx-auto text-center align-self-center">

                <div class="loader-cube-wrap loader-cube-animate mx-auto">

                    <img src="{{ asset('assets/img/logo_inch.png') }}" alt="Logo">

                </div>

                <p class="mt-4">{{ config('app.loading') }}<br><strong>Please wait...</strong></p>

            </div>

        </div>

    </div>

    <!-- loader section ends -->



    <!-- Sidebar main menu -->

    @include('layouts.sidebar')

    <!-- Sidebar main menu ends -->



    <!-- Begin page -->
    @yield('content')



    <!-- Page ends-->



    <!-- Footer -->

    @if(!request()->is('mysetting'))

    <footer class="footer">

        <div class="container">

            <ul class="nav nav-pills nav-justified">

                <li class="nav-item">

                    <a class="nav-link active" href="{{ url('/index')}}">

                        <span>

                            <i class="nav-icon bi bi-house"></i>

                            <span class="nav-text">Home</span>

                        </span>

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="{{ url('mydevotional')}}">
                        <span>
                            <i class="nav-icon bi bi-laptop"></i>
                            <span class="nav-text">Devotional</span>
                        </span>

                    </a>

                </li>

                <li class="nav-item centerbutton">

                    <div class="nav-link">

                        <span class="theme-radial-gradient">

                            <i class="close bi bi-x"></i>

                            <img src="{{ asset('assets/img/centerbutton.svg') }}" class="nav-icon" alt="" />

                        </span>

                        <div class="nav-menu-popover justify-content-between">


                            <button type="button" class="btn btn-lg btn-icon-text"
                                onclick="window.location.replace('myqrscan')">
                                <i style=""><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                        fill="currentColor" class="bi bi-qr-code-scan" viewBox="0 0 16 16">
                                        <path
                                            d="M0 .5A.5.5 0 0 1 .5 0h3a.5.5 0 0 1 0 1H1v2.5a.5.5 0 0 1-1 0v-3Zm12 0a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0V1h-2.5a.5.5 0 0 1-.5-.5ZM.5 12a.5.5 0 0 1 .5.5V15h2.5a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .5-.5Zm15 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1 0-1H15v-2.5a.5.5 0 0 1 .5-.5ZM4 4h1v1H4V4Z" />
                                        <path d="M7 2H2v5h5V2ZM3 3h3v3H3V3Zm2 8H4v1h1v-1Z" />
                                        <path d="M7 9H2v5h5V9Zm-4 1h3v3H3v-3Zm8-6h1v1h-1V4Z" />
                                        <path
                                            d="M9 2h5v5H9V2Zm1 1v3h3V3h-3ZM8 8v2h1v1H8v1h2v-2h1v2h1v-1h2v-1h-3V8H8Zm2 2H9V9h1v1Zm4 2h-1v1h-2v1h3v-2Zm-4 2v-1H8v1h2Z" />
                                        <path d="M12 9h2V8h-2v1Z" />
                                    </svg></i><span>Scan QR</span>
                            </button>

                            <button type="button" class="btn btn-lg btn-icon-text"
                                onclick="window.location.replace('seatreservation');">
                                <i class="bi bi-arrow-up-left-circle size-32"></i><span>Reservation</span>
                            </button>

                            <button type="button" class="btn btn-lg btn-icon-text"
                                onclick="window.location.replace('pay.html');">
                                <i class="bi bi-bluetooth size-32">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
                                        class="bi bi-bluetooth" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd"
                                            d="m8.543 3.948 1.316 1.316L8.543 6.58V3.948Zm0 8.104 1.316-1.316L8.543 9.42v2.632Zm-1.41-4.043L4.275 5.133l.827-.827L7.377 6.58V1.128l4.137 4.136L8.787 8.01l2.745 2.745-4.136 4.137V9.42l-2.294 2.274-.827-.827L7.133 8.01ZM7.903 16c3.498 0 5.904-1.655 5.904-8.01 0-6.335-2.406-7.99-5.903-7.99C4.407 0 2 1.655 2 8.01 2 14.344 4.407 16 7.904 16Z" />
                                    </svg>
                                </i><span>iBeacon</span>
                            </button>

                            <button type="button" class="btn btn-lg btn-icon-text"
                                onclick="window.location.replace('bills.html');">
                                <i class="bi bi-person-heart size-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
                                        class="bi bi-person-check-fill" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd"
                                            d="M15.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L12.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z" />
                                        <path
                                            d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                                    </svg>
                                </i><span>Usher</span>
                            </button>




                        </div>

                    </div>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="{{ url('mymember')}}">

                        <span>

                            <i class="nav-icon bi bi-gift"></i>

                            <span class="nav-text">Member</span>

                        </span>

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="{{ url('myhelp')}}">

                        <span>

                            <i class="nav-icon bi bi-wallet2"></i>

                            <span class="nav-text">Help</span>

                        </span>

                    </a>

                </li>

            </ul>

        </div>

    </footer>

    @endif

    <!-- Footer ends-->

    <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
        <div class="toast toast-delete-detail mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true"
            id="toastSimpan" data-bs-animation="true">
            <div class="toast-header">
                <img src="{{ asset('assets/img/logo_inch.png') }}" width="20px" class="rounded me-2" alt="...">
                <strong class="me-auto">PERHATIAN!</strong>
                <!-- <small>now</small> -->
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <div class="row">
                    <div class="col delete">
                        Apakah Anda yakin ingin menghapus ini?
                    </div>
                    <div class="col-auto align-self-center ps-0">
                        <div id="tombol"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
        <div class="toast toast-alert mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true"
            id="toastSimpan" data-bs-animation="true">
            <div class="toast-header">
                <img src="{{ asset('assets/img/logo_inch.png') }}" width="20px" class="rounded me-2" alt="...">
                <strong class="me-auto">PERHATIAN!</strong>
                <!-- <small>now</small> -->
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <div class="row">
                    <div class="col" id="pesan"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Required jquery and libraries -->
    <script src="{{ url('assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ url('assets/js/popper.min.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js') }}"></script>

    <!-- cookie js -->
    <script src="{{ url('assets/js/jquery.cookie.js') }}"></script>

    <!-- Customized jquery file  -->
    <script src="{{ url('assets/js/main.js') }}"></script>
    <script src="{{ url('assets/js/color-scheme.js') }}"></script>

    <!-- PWA app service registration and works -->
    <script src="{{ url('assets/js/pwa-services.js') }}"></script>

    <!-- Chart js script -->
    <script src="{{ url('assets/vendor/chart-js-3.3.1/chart.min.js') }}"></script>

    <!-- Progress circle js script -->
    <script src="{{ url('assets/vendor/progressbar-js/progressbar.min.js') }}"></script>

    <!-- daterangepicker -->
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="{{ url('assets/vendor/daterangepicker/daterangepicker.js') }}"></script>
    <!-- swiper js script -->
    <script src="{{ url('assets/vendor/swiperjs-6.6.2/swiper-bundle.min.js') }}"></script>

    <!-- page level custom script -->
    <script src="{{ url('assets/js/app.js') }}"></script>


    <!-- Required jquery and libraries -->

    <!-- Datatables -->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script> -->



    <script>
        $(document).on('click', '.statistik_all', function() {
            let filter = $(this).attr('id');
            filter = filter.split("-");
            // console.log(filter[0])
            var tfilter = filter[0];
            $.ajax({
                type: 'get',
                url: '{{ url("filter_statistik") }}',
                data: {
                    'filter': tfilter,
                    'data': 'all'
                },
                success: function(tampil) {

                    var table = "#t" + tfilter;
                    console.log(table);
                    $(table).html(tampil);
                }
            })
            // $('#confirmModal').modal('show');
        });

        $(document).on('click', '.statistik_active', function() {
            let filter = $(this).attr('id');
            filter = filter.split("-");
            // console.log(filter[0])
            var tfilter = filter[0];
            $.ajax({
                type: 'get',
                url: '{{ url("filter_statistik") }}',
                data: {
                    'filter': tfilter,
                    'data': 'active'
                },
                success: function(tampil) {

                    var table = "#t" + tfilter;
                    console.log(table);
                    $(table).html(tampil);
                }
            })
            // $('#confirmModal').modal('show');
        });

        $(document).on('click', '.statistik_inactived', function() {
            let filter = $(this).attr('id');
            filter = filter.split("-");
            // console.log(filter[0])
            var tfilter = filter[0];
            $.ajax({
                type: 'get',
                url: '{{ url("filter_statistik") }}',
                data: {
                    'filter': tfilter,
                    'data': 'inactived'
                },
                success: function(tampil) {

                    var table = "#t" + tfilter;
                    console.log(table);
                    $(table).html(tampil);
                }
            })
            // $('#confirmModal').modal('show');
        });

        $(document).on('click', '.statistik_used', function() {
            let filter = $(this).attr('id');
            filter = filter.split("-");
            // console.log(filter[0])
            var tfilter = filter[0];
            $.ajax({
                type: 'get',
                url: '{{ url("filter_statistik") }}',
                data: {
                    'filter': tfilter,
                    'data': 'used'
                },
                success: function(tampil) {

                    var table = "#t" + tfilter;
                    console.log(table);
                    $(table).html(tampil);
                }
            })
            // $('#confirmModal').modal('show');
        });

        $(document).on('click', '.statistik_unused', function() {
            let filter = $(this).attr('id');
            filter = filter.split("-");
            // console.log(filter[0])
            var tfilter = filter[0];
            $.ajax({
                type: 'get',
                url: '{{ url("filter_statistik") }}',
                data: {
                    'filter': tfilter,
                    'data': 'unused'
                },
                success: function(tampil) {

                    var table = "#t" + tfilter;
                    console.log(table);
                    $(table).html(tampil);
                }
            })
            // $('#confirmModal').modal('show');
        });

        // function validasiform() {
        //     if (nama != "" && email!="" && alamat !="") {
        //         return true;
        //     }else{
        //         alert('Anda harus mengisi data dengan lengkap !');
        //     }
        // }



        // $( "form" ).submit(function( event ) {
        //     $('.validasi-toast').toast('show');
        //     return false;
        // }

        $(document).on('submit', '.needs-validation', function() {
            console.log('ok');
            // var gagal = 0;
            // for (var i = 1; i < 10; i++) {
            //     if ($('.validasi'+i)) {
            //         if($('.validasi'+i).val().length == 0){
            //             gagal +=1;
            //         }
            //     }
            // }
            // if (gagal > 0) {
            //     $('.validasi-toast').toast('show');
            // }else{
            //     $('.validasi-toast').toast('show');

            // }
            // $('#confirmModal').modal('show');
        });

        $(document).on('click', '.delete-data', function() {
            let filter = $(this).attr('id');
            filter = filter.split("-");
            // console.log(filter[0])
            var tfilter = filter[0];
            var url = '{{ url("/") }}/' + filter[0] + '/delete/' + filter[1];
            // console.log(table);
            // var url = '{{ url("'+filter[0]+'/delete/") }}'+filter[1];
            $('.toast-delete-detail').toast('show');
            // $(".btn-delete").show();
            $("#tombol").html('<a href="' + url + '" class="btn btn-sm btn-default btn-delete" >Delete</a>');
            // $('#confirmModal').modal('show');
        });
    </script>

    @if (Session::has('success'))
    <script>
        $('.toast-alert').toast('show');
        $("#pesan").html({
            !!Session::get('success') !!
        });
    </script>
    @endif

    @if (\Session::has('error'))
    <script>
        $('.toast-alert').toast('show');
        $("#pesan").html({
            !!Session::get('error') !!
        });
    </script>
    @endif



    @yield('script')
</body>



</html>
