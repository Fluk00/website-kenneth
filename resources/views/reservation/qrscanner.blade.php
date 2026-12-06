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

    <!-- Google fonts-->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- bootstrap icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

    <!-- swiper carousel css -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/swiperjs-6.6.2/swiper-bundle.min.css') }}">

    <!-- style css for this template -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" id="style">
</head>

<body class="body-scroll">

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
    <div class="sidebar-wrap  sidebar-pushcontent">
        <!-- Add overlay or fullmenu instead overlay -->
        <div class="closemenu text-muted">Close Menu</div>
        <div class="sidebar dark-bg">
            <!-- user information -->


            <!-- user emnu navigation -->
            <div class="row">
                <div class="col-12">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="qrgenerator.html">
                                <div class="avatar avatar-40 rounded icon"><i class="bi bi-house-door"></i></div>
                                <div class="col">QR Generator</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Sidebar main menu ends -->

    <!-- Begin page -->
    <main class="h-100">

        <!-- Header -->
        <header class="header position-fixed">
            <div class="row">
                <div class="col-auto">
                    <a href="javascript:void(0)" target="_self" class="btn btn-light btn-44 menu-btn">
                        <i class="bi bi-list"></i>
                    </a>
                </div>
                <div class="col align-self-center text-center">
                    @include('layouts.logo')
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
            <!-- banner -->
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <img src="{{ asset('assets/img/infographic-scan.png') }}" alt="">
                </div>
            </div>

            <div class="row">
                <div id="reader"></div>
                <div class="col-12 text-center mb-4">
                    <h1 class="mb-3 text-color-theme">Scan QR & Pay</h1>
                    <p class="text-muted mb-3">Its instant and easy. There are 1500k sellers accept payment via
                        New Project. To Scan Allow access
                        to camera.</p>
                    <button class="btn btn-default btn-lg mb-3 px-4 shadow-sm" data-bs-target="#cammodal"
                        data-bs-toggle="modal">
                        <i class="bi bi-camera mx-2"></i> Enable Camera
                    </button>
                    <p class="text-muted">Now you can also make payments for 100 other standard payment services.</p>
                </div>
            </div>

            <!-- offers banner -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card bg-success text-center">
                        <div class="card-body">
                            <div class="row">
                                <div class="col align-self-center">
                                    <h1>12% OFF</h1>
                                    <p class="size-12 text-muted">
                                        On every bill pay, launch offer get 5% Extra
                                    </p>
                                    <div class="tag border-dashed border-opac">
                                        BILLPAY12OFF
                                    </div>
                                </div>
                                <div class="col-6 align-self-center ps-0">
                                    <img src="{{ asset('assets/img/offergraphics-green.png') }}" alt="" class="mw-100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
        <!-- main page content ends -->


    </main>
    <!-- Page ends-->



    <!-- Camera Modal -->
    <div class="modal fade" id="cammodal" tabindex="-1" aria-labelledby="cammodalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xsm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="cammodalLabel">Give Permission</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('assets/img/infographic-camera.png') }}" alt="" class="mb-4">
                    <h3 class="text-color-theme mb-2">Camera Access</h3>
                    <p class="text-muted">To scan QR code we need to access camera please allow app to access camera.
                    </p>
                </div>
                <button type="button" class="btn btn-lg btn-primary rounded-15" data-bs-dismiss="modal"
                    id="allow-qr">Allow</button>
            </div>
        </div>
    </div>
    <!-- Camera Modal ends-->

    <!-- Confirm Modal -->
    <div class="modal fade" id="confqrmodal" tabindex="-1" aria-labelledby="confqrmodalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xsm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="confqrmodalLabel">Konfirmasi Scan QR</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('assets/img/infographic-camera.png') }}" alt="" class="mb-4">
                    <h3 class="text-color-theme mb-2">QR Scan Confirm</h3>
                    <p class="text-muted" id="text-qrscan"></p>
                </div>
                <button type="button" class="btn btn-lg btn-primary rounded-15" id="acc-scanqr">Yes</button>
            </div>
        </div>
    </div>
    <!-- Confirm Modal ends-->

    <!-- Required jquery and libraries -->
    <script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js') }}"></script>

    <!-- cookie js -->
    <script src="{{ asset('assets/js/jquery.cookie.js') }}"></script>

    <!-- Customized jquery file  -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/color-scheme.js') }}"></script>

    <!-- PWA app service registration and works -->
    <script src="{{ asset('assets/js/pwa-services.js') }}"></script>

    <!-- Chart js script -->
    <script src="{{ asset('assets/vendor/chart-js-3.3.1/chart.min.js') }}"></script>

    <!-- Progress circle js script -->
    <script src="{{ asset('assets/vendor/progressbar-js/progressbar.min.js') }}"></script>

    <!-- swiper js script -->
    <script src="{{ asset('assets/vendor/swiperjs-6.6.2/swiper-bundle.min.js') }}"></script>

    <!-- page level custom script -->
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/html5-qrcode.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $("#allow-qr").click(function(){

                const html5QrCode = new Html5Qrcode("reader");
                const qrCodeSuccessCallback = (decodedText, decodedResult) => {
                    /* handle success */
                    idqr = decodedText.split('#')[0]
                    tgl  = decodedText.split('#')[1]
                    jam  = decodedText.split('#')[2]
                    sesi = decodedText.split('#')[3]
                    ket  = decodedText.split('#')[4]
                    onqr = decodedText.split('#')[5]

                    if(onqr == "1"){
                        $('#text-qrscan').html(tgl+', '+jam+', '+sesi+'. Apakah Anda yakin mengirim data ke server? [Yes/No]')
                        $('#confqrmodal').modal('show');
                        $("#acc-scanqr").click(function(){
                            $.ajax({
                                type: 'POST',
                                url: "{{ url('/scan-qr') }}",
                                data: {
                                        _token: "{{ csrf_token() }}",
                                        id_qr : idqr
                                      },
                                dataType: 'json',
                                success: function(res) {
                                    if(res.status) {
                                        // alert("Berhasil Menyimpan Scanning QR")
                                        alert(res.message)
                                    }else {
                                        // alert("Gagal Menyimpan Scanning QR, Silahkan Coba Lagi")
                                        alert(res.message)
                                    }
                                    location.reload()
                                }
                            })
                        })
                    }else {
                        $.ajax({
                            type: 'POST',
                            url: "{{ url('/scan-qr') }}",
                            data: {
                                    _token: "{{ csrf_token() }}",
                                    id_qr : idqr
                                    },
                            dataType: 'json',
                            success: function(res) {
                                if(res.status) {
                                    // alert("Berhasil Menyimpan Scanning QR")
                                    alert(res.message)
                                }else {
                                    // alert("Gagal Menyimpan Scanning QR, Silahkan Coba Lagi")
                                    alert(res.message)
                                }
                                location.reload()
                            }
                        })
                    }

                    html5QrCode.stop().then((ignore) => {
                        // QR Code scanning is stopped.
                    }).catch((err) => {
                        // Stop failed, handle it.
                        alert("gagal menutup scanner")
                    })
                }

                const config = { fps: 10, qrbox: { width: 250, height: 250 } }
                // If you want to prefer back camera
                html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback)
                    .catch((err) => {
                        alert("Device Tidak Sesuai")
                    })

            })
        })
    </script>

</body>

</html>
