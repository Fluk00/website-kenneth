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
    <link rel="stylesheet" href="{{ url('assets/vendor/swiperjs-6.6.2/swiper-bundle.min.css') }}">

    <!-- style css for this template -->
    <link href="{{ url('assets/css/style.css') }}" rel="stylesheet" id="style">

    <!-- File CSS untuk flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- File JavaScript untuk flatpickr -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body class="body-scroll" data-page="blogs">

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
                    <h5 id="devotionalTitleguest">{{ $devotional[0]->namedevotional }}</h5>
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
            <!-- Blogs news pages -->
            <div class="row mb-3">
                <div class="col">
                    <h5 class="mb-1" id="mainTitle">Today</h5>
                    <p class="text-muted small" id="mainDate">{{ $devotional[0]->datedisplay }}</p>
                </div>
                <div class="col-auto align-self-center">
                    <input type="date" required class="form-control" value="<?php echo date('Y-m-d'); ?>"
                        id="datedisplayguest" name="datedisplay">
                </div>
            </div>

            <!-- Nifty and Infy -->
            <div class="row bg-theme-light mb-4">
                <div class="col py-3">
                    <div class="row no-gutters">
                        <div class="col">
                            <p class="mb-0">
                                <span class="text-uppercase">Readers</span> <i class="text-success bi bi-arrow-up"></i>
                                <br>
                                <small><span class="text-success">(+0.84)</span> <span id="topreadguest"
                                        class="text-muted">{{ $devotional[0]->ctrread }}</span></small>
                            </p>
                        </div>
                        <div class="col-auto ps-0 align-self-center">
                            <div class="sparklinechart"></div>
                        </div>
                    </div>
                </div>
                <div class="col py-3">
                    <div class="row no-gutters">
                        <div class="col">
                            <p class="mb-0">
                                <span class="text-uppercase">Shares</span> <i class="text-danger bi-arrow-down"></i>
                                <br>
                                <small><span class="text-danger">(-0.84)</span> <span id="topshareguest"
                                        class="text-muted">{{ $devotional[0]->ctrshare }}</span></small>
                            </p>
                        </div>
                        <div class="col-auto ps-0 align-self-center">
                            <div class="sparklinechart2"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- categories -->
            <div class="row mb-2">
                <div class="col-12 px-0">
                    <div class="swiper-container tagsswiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <button id="datedisplaytodayguest" class="tag active"
                                    onclick="datedisplaytodayguest()">Today</button>
                            </div>
                            <div class="swiper-slide">
                                <button id="topreadingguest" class="tag" onclick="topreadingguest()">Top
                                    Reading</button>
                            </div>
                            <div class="swiper-slide">
                                <button id="topsharingguest" class="tag" onclick="topsharingguest()">Top
                                    Sharing</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- categories -->
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card mb-4 overflow-hidden shadow-sm bg-primary text-white">
                        <div class="overlay"></div>
                        <!--
                        <div class="coverimg h-100 w-100 position-absolute opacity-5">
                        -->
                        <div class="coverimg h-100 w-100 position-absolute opacity-100">
                            <img src="{{ $devotional[0]->picturelink }}" alt="">
                        </div>
                        <div class="card-body">
                            <div class="row mb-5">
                                <div class="col align-self-center">
                                    <span class="tag">TODAY'S DEVOTIONAL</span>
                                </div>
                                <div class="col-auto">
                                    <button id="whatsappShareBtn"
                                        class="btn btn-danger text-white btn-44 rounded-circle shadow-sm"
                                        onclick="shareToWhatsApp()" target="_blank">
                                        <i class="bi bi-share"></i>
                                    </button>
                                    <!-- <button id="bookmarkBtn" class="btn btn-success text-white btn-44 rounded-circle shadow-sm" onclick="bookmark()">
                                        <i class=" bi bi-bookmark" type="button"></i>
                                    </button> -->
                                </div>
                            </div>
                            <!-- {{-- <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10">
                                <div class="toast toast-submit mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="bookmark" data-bs-animation="true">
                                    <div class="toast-header">
                                        <img src="{{ asset('assets/img/logo_inch.png') }}" width="20px" class="rounded me-2" alt="...">
                                        <strong class="me-auto">PERHATIAN!</strong>
                                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>

                                    <div class="toast-body">
                                        <div class="row">
                                            <div class="col save" style="color: black;">
                                            Berhasil disimpan!
                                        </div>
                                        <div class="col-auto align-self-center ps-0">
                                            <button class="btn btn-sm btn-default btn-submit" type="submit">Oke</button>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>     --}} -->

                            <br>


                            <a href="" class="h4 text-center d-block text-white mb-2">&nbsp;</a>
                            <p class="text-muted text-center">&nbsp;</p>
                            <p class="text-muted text-center">&nbsp;</p>
                            <!--
                            <div class="small">
                                <figure class="avatar avatar-20 rounded mx-1">
                                    <img src="{{ url('assets/img/ivansiregar.jpg') }}" alt="">
                                </figure>
                                Ivan Siregar
                            </div>
                            -->
                        </div>
                    </div>
                </div>

                <!--
                <div class="col-12 col-md-6">
                    <div class="card mb-4 overflow-hidden shadow-sm bg-primary text-white">
                        <div class="overlay"></div>
                        <div class="coverimg h-100 w-100 position-absolute opacity-5">
                            <img src="{{ url('assets/img/news3.jpg') }}" alt="">
                        </div>
                        <div class="card-body">
                            <div class="row mb-5">
                                <div class="col align-self-center">
                                    <span class="tag">Trending</span>
                                </div>
                                <div class="col-auto">
                                    <button class="btn btn-danger text-white btn-44 rounded-circle shadow-sm">
                                        <i class="bi bi-share"></i>
                                    </button>
                                    <button class="btn btn-success text-white btn-44 rounded-circle shadow-sm">
                                        <i class="bi bi-bookmark"></i>
                                    </button>
                                </div>
                            </div>
                            <br>
                            <a href="blog-details.html" class="h4 text-normal d-block text-white mb-2">Best Discovery
                                ever in UX</a>
                            <p class="text-muted">Lorem ipsum dolor sit amet, consect etur adipiscing elit. Sndisse
                                conv allis.</p>
                            <div class="small">
                                <figure class="avatar avatar-20 rounded mx-1">
                                    <img src="{{ url('assets/img/user3.jpg') }}" alt="">
                                </figure>
                                Jason Mandla
                            </div>
                        </div>
                    </div>
                </div>
                -->
            </div>

            <!-- Blogs/News Content  -->
            <div class="row">
                <div class="col-12 col-md-10 col-lg-8 mx-auto">
                    <h3 id="blogTitleguest" class="mb-2 text-center">{{ $devotional[0]->namedevotional }}</h3>
                    <p class="text-normal text-center text-primary size-20"><span id="blogContentVerseguest">{{
                            $devotional[0]->versecontent }}</span>
                        <br> &mdash;<span id="blogVerseguest">{{ $devotional[0]->verse }}</span>
                    </p>
                    <p class="text-normal text-aligned size-20">{{ $devotional[0]->description }}</p>


                    <div class="small"> <span id="infoauthorguest">
                            Author: {{ $devotional[0]->author }} </span>
                        <figure class="avatar avatar-20 rounded mx-1">
                            <img src="{{ $devotional[0]->authorpicture }}" alt="">
                        </figure>

                    </div>

                    <br>

                    <!--
                    <figure class="overflow-hidden rounded-15 text-center">
                        <img src="{{ url('assets/img/banner.jpg') }}" alt="" class="mw-100 mx-auto">
                    </figure>
                    -->

                    <!--
                    <h5 class="mb-3 text-center">Reflect & Pray</h5>
                    <p class="text-normal text-center">What current philosophies or movements can you think of that leave no room for God?
                    What reminds you of your Creator, and how does that prompt you to praise Him?</p>
                    <p class="text-italic text-center">Heavenly Father, I acknowledge Your love for me with feelings of amazement, awe, and humility.
                    Who am I? Thank You for loving me!</p>
                    -->

                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="mb-3 text-center">Refleksi & Motivasi</h5>
                                    <p class="mb-0 text-normal size-18 text-center text-italic"><span
                                            id="blogRefleksiguest">
                                            {{ $devotional[0]->descriptionend }}</p> </span>
                                    <br>
                                    <p class="text-normal text-center text-success size-20">{{ $devotional[0]->pray }}
                                    </p>
                                    <p class="text-muted size-12">&nbsp;</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br><br>
                    <!--
                    <div class="row">
                        <div class="col-6">
                            <figure class="overflow-hidden rounded-15 text-center">
                                <img src="{{ url('assets/img/news6.png') }}" alt="" class="w-100 mx-auto">
                            </figure>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <figure class="overflow-hidden rounded-15 text-center">
                                        <img src="{{ url('assets/img/news4.jpg') }}" alt="" class="w-100 mx-auto">
                                    </figure>
                                </div>
                                <div class="col-12">
                                    <figure class="overflow-hidden rounded-15 text-center">
                                        <img src="{{ url('assets/img/news3.jpg') }}" alt="" class="w-100 mx-auto">
                                    </figure>
                                </div>
                            </div>
                        </div>
                    </div>
                    -->


                    <!--
                    <h3 class="mb-2">Do share</h3>
                    <h5 class="mb-3">Help us to get more</h5>
                    <p class="text-muted">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                        Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown
                        printer took a galley of type and scrambled it to make a type specimen book.</p>
                    -->
                    <!--
                    <div class="card mb-4 overflow-hidden shadow-sm bg-normal text-white">
                        <div class="overlay"></div>
                        <div class="coverimg h-100 w-100 position-absolute opacity-5">
                            <img src="{{ url('assets/img/news3.jpg') }}" alt="">
                        </div>
                        <div class="card-body">
                            <br><br><br>
                            <a href="blog-details.html" class="h5 text-normal d-block text-white mb-2">Best Discovery ever in UX</a>
                            <p class="text-muted"></p>
                            <div class="small d-flex">
                                <figure class="avatar avatar-36 rounded">
                                    <img src="{{ url('assets/img/user2.jpg') }}" alt="">
                                </figure>
                                <p class="mx-2">Alessia Monks<br><span class="text-muted">Author</span></p>
                            </div>
                        </div>
                    </div>

                    -->

                    <!--
                    <div class="row">
                        <div class="col-6">
                            <div class="card mb-4 overflow-hidden shadow-sm bg-primary text-white">
                                <div class="overlay"></div>
                                <div class="coverimg h-100 w-100 position-absolute opacity-5">
                                    <img src="{{ url('assets/img/news4.jpg') }}" alt="">
                                </div>
                                <div class="card-body">
                                    <br><br><br>
                                    <a href="blog-details.html" class="h6 text-normal d-block text-white mb-2">Best Discovery ever in UX</a>
                                    <p class="text-muted">Upcoming</p>
                                    <div class="small d-flex">
                                        <figure class="avatar avatar-20 rounded">
                                            <img src="{{ url('assets/img/user2.jpg') }}" alt="">
                                        </figure>
                                        <p class="ms-2">Alessia Monks 1</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card mb-4 overflow-hidden shadow-sm bg-primary text-white">
                                <div class="overlay"></div>
                                <div class="coverimg h-100 w-100 position-absolute opacity-5">
                                    <img src="{{ url('assets/img/news5.jpg') }}" alt="">
                                </div>
                                <div class="card-body">
                                    <br><br><br>
                                    <p class="text-muted"></p>
                                    <div class="small d-flex">
                                        <figure class="avatar avatar-20 rounded">
                                            <img src="{{ url('assets/img/user2.jpg') }}" alt="">
                                        </figure>
                                        <p class="ms-2">Alessia Monks 2</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    -->

                </div>
            </div>



            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <h5 class="mb-3">Read more inspirational stories</h5>
                    <div class="row">
                        <div class="col-5">
                            <figure class="rounded-15 position-relative h-190 overflow-hidden shadow-sm">
                                <div class="coverimg h-100 w-100 position-absolute start-0 top-0">
                                    <img src="{{ url('assets/img/news5.jpg') }}" alt="">
                                </div>
                            </figure>
                        </div>
                        <div class="col align-self-center">
                            <a href="blog-details.html" class="h5 d-block text-normal mb-2">Maxartkiller has awesome
                                templae
                                to start</a>
                            <p class="small text-muted">Lorem ipsum dolor sit amet, consect etur adipiscing elit.
                                Sndisse conv allis.</p>
                            <a href="blog-details.html" class="text-normal small">Read More <i
                                    class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="row">
                        <div class="col-5">
                            <figure class="rounded-15 position-relative h-190 overflow-hidden shadow-sm">
                                <div class="coverimg h-100 w-100 position-absolute start-0 top-0">
                                    <img src="{{ url('assets/img/news1.jpg') }}" alt="">
                                </div>
                            </figure>
                        </div>
                        <div class="col align-self-center">
                            <a href="blog-details.html" class="h5 d-block text-normal mb-2">For the people by people
                                Best
                                Mobile template is here</a>
                            <p class="small text-muted">Lorem ipsum dolor sit amet, consect etur adipiscing elit.
                                Sndisse conv allis.</p>
                            <a href="blog-details.html" class="text-normal small">Read More <i
                                    class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="row">
                        <div class="col-5">
                            <figure class="rounded-15 position-relative h-190 overflow-hidden shadow-sm">
                                <div class="coverimg h-100 w-100 position-absolute start-0 top-0">
                                    <img src="{{ url('assets/img/news3.jpg') }}" alt="">
                                </div>
                            </figure>
                        </div>
                        <div class="col align-self-center">
                            <a href="blog-details.html" class="h5 d-block text-normal mb-2">Maxartkiller has awesome
                                templae
                                to start</a>
                            <p class="small text-muted">Lorem ipsum dolor sit amet, consect etur adipiscing elit.
                                Sndisse conv allis.</p>
                            <a href="blog-details.html" class="text-normal small">Read More <i
                                    class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="row">
                        <div class="col-5">
                            <figure class="rounded-15 position-relative h-190 overflow-hidden shadow-sm">
                                <div class="coverimg h-100 w-100 position-absolute start-0 top-0">
                                    <img src="{{ url('assets/img/news4.jpg') }}" alt="">
                                </div>
                            </figure>
                        </div>
                        <div class="col align-self-center">
                            <a href="blog-details.html" class="h5 d-block text-normal mb-2">For the people by people
                                Best
                                Mobile template is here</a>
                            <p class="small text-muted">Lorem ipsum dolor sit amet, consect etur adipiscing elit.
                                Sndisse conv allis.</p>
                            <a href="blog-details.html" class="text-normal small">Read More <i
                                    class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- main page content ends -->

        <!-- SHOW MEMBER -->
        <div class="row" id="member-search-mode" style="margin-top:15px; display: ;">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <ul class="list-group list-group-flush bg-none">
                        <div id="tmember">
                            {{-- xxx --}}
                        </div>
                    </ul>
                </div>
            </div>
        </div>

    </main>
    <!-- Page ends-->


    <!-- Required jquery and libraries -->
    <script src="{{ url('assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ url('assets/js/popper.min.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js') }}"></script>

    <!-- cookie js -->
    <script src="{{ url('assets/js/jquery.cookie.js') }}"></script>

    <!-- Customized jquery file  -->
    <script src="{{ url('assets/js/main.js') }}"></script>
    <script src="{{ url('assets/js/color-scheme.js') }}"></script>

    <!-- Sparklines js  -->
    <script src="{{ url('assets/vendor/sparklines/jquery.sparkline.min.js') }}"></script>

    <!-- swiper js script -->
    <script src="{{ url('assets/vendor/swiperjs-6.6.2/swiper-bundle.min.js') }}"></script>

    <!-- page level custom script -->
    <script src="{{ url('assets/js/app.js') }}"></script>

</body>

<script>
    // Fungsi untuk berbagi tautan melalui WhatsApp
    function shareLinkViaWhatsApp() {
        var shareURL =
        'http://integrated.church/develop/v5/integrated/guestdevotional';
        var textToShare = 'Selamat datang di Integrated Church! Silakan kunjungi devotional kami: ' + shareURL;

        // Membuka aplikasi WhatsApp dengan tautan yang telah diformat
        window.location.href = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(textToShare);
    }

    // Mendengarkan tombol saat diklik dan menjalankan fungsi berbagi
    document.getElementById('whatsappShareBtn').addEventListener('click', shareLinkViaWhatsApp);
</script>

{{-- <script>
    // Fungsi untuk menandai konten sebagai bookmark
    function bookmark() {

        $('.toast-submit').toast('show');
        $('.toast-alert').toast('show');
        $('.toast-body').toast('show');
        $(".btn-submit").show();
        $(".submit").show();

    }

    // Fungsi untuk menyembunyikan pop-up saat tombol "Oke" diklik
    function hideToast() {
        var toast = document.getElementById('bookmark');
        var bsToast = new bootstrap.Toast(toast);
        bsToast.hide();
    }

    // Menambahkan peristiwa klik ke tombol "Oke"
    var okeButton = document.querySelector('.btn-submit');
    okeButton.addEventListener('click', hideToast);
</script> --}}

{{-- <script type="text/javascript">
    $(document).ready(function() {
            $('#bookmark').on('click', function() {
                var selectedDate = $('#bookmark').val();
                var bookmark = document.getElementById("bookmark");
                var bookmarkIcon = document.getElementById("bookmarkIcon");

                if (bookmark.classList.contains("btn-bookmarked")) {
                    bookmark.classList.remove("btn-bookmarked");
                    bookmarkIcon.classList.replace("bi-bookmark-fill", "bi-bookmark");
                } else {
                    bookmark.classList.add("btn-bookmarked");
                    bookmarkIcon.classList.replace("bi-bookmark", "bi-bookmark-fill");
                }

                $('.toast-submit').toast('show');
                $('.toast-alert').toast('show');
                $('.toast-body').toast('show');
                $(".btn-submit").show();
                $(".submit").show();
                //console.log('selectedDate:', selectedDate);
                //alert (document.getElementById('datedisplay').value);
                $.ajax({
                    type: 'get',
                    url: '{{ url("guestdevotional/bookmark") }}',
                    data: {
                        //'search' : '2023-06-15'
                        'search' : document.getElementById('bookmark').value
                    },
                    success: function(response)
                    {
                        console.log('baris 577');

                        //$("#tmember").html(response);

                    },
                    error: function(xhr, status, error) {
                        // Mengatasi kesalahan jika terjadi masalah dalam permintaan Ajax
                        console.error(error);
                    }
                });
            });
        });
</script> --}}

<!-- DEVOTIONAL > PILIH TANGGAL  -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#datedisplayguest').on('change', function() {
            var selectedDate = $('#datedisplayguest').val();
            //console.log('selectedDate:', selectedDate);
            //alert (document.getElementById('datedisplay').value);
            $.ajax({
                type: 'get',
                url: '{{ url("guestdevotional/datedisplayguest") }}',
                data: {
                    //'search' : '2023-06-15'
                    'search' : document.getElementById('datedisplayguest').value
                },
                success: function(response)
                {
                    console.log('baris 961');

                    $("#tmember").html(response);
                    //alert('Anda memilih tanggal: ' + selectedDate);
                    // document.getElementById('devotionalTitle').innerHTML = "Search Result (1 row)";
                    //console.log('baris 967');

                    // document.getElementById('devotional_Id').innerHTML = (document.getElementById('temp_id_devotional').innerHTML);
                    document.getElementById('devotionalTitle').innerHTML = (document.getElementById('temp_namedevotional').innerHTML);
                    document.getElementById('blogTitle').innerHTML = (document.getElementById('temp_namedevotional').innerHTML);
                    document.getElementById('blogDescription').innerHTML = (document.getElementById('temp_description').innerHTML);
                    document.getElementById('blogContentVerse').innerHTML = (document.getElementById('temp_versecontent').innerHTML);
                    document.getElementById('infoauthor').innerHTML = (document.getElementById('temp_author').innerHTML);
                    document.getElementById('blogRefleksi').innerHTML = (document.getElementById('temp_descriptionend1').innerHTML);
                    document.getElementById('blogVerse').innerHTML = (document.getElementById('temp_verse').innerHTML);
                    document.getElementById('topread').innerHTML = (document.getElementById('temp_ctrread').innerHTML);
                    document.getElementById('topshare').innerHTML = (document.getElementById('temp_ctrshare').innerHTML);
                },
                error: function(xhr, status, error) {
                    // Mengatasi kesalahan jika terjadi masalah dalam permintaan Ajax
                    console.error(error);
                }
            });
        });
    });
</script>

<!-- DEVOTIONAL > BUTTON TODAY  -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#datedisplaytodayguest').on('click', function() {
            var selectedDate = $('#datedisplaytodayguest').val();
            //console.log('selectedDate:', selectedDate);
            //alert (document.getElementById('datedisplay').value);
            $.ajax({
                type: 'get',
                url: '{{ url("guestdevotional/datedisplaytodayguest") }}',
                data: {
                    //'search' : '2023-06-15'
                    'search' : document.getElementById('datedisplaytodayguest').value
                },
                success: function(response)
                {
                    console.log('baris 961');

                    $("#tmember").html(response);
                    // alert('Anda memilih tanggal: ' + selectedDate);
                    // document.getElementById('devotionalTitle').innerHTML = "Search Result (1 row)";
                    //console.log('baris 967');

                    document.getElementById("datedisplaytodayguest").classList.add("active");
                    document.getElementById("topreadingguest").classList.remove("active");
                    document.getElementById("topsharingguest").classList.remove("active");
                    // document.getElementById('devotional_Id').innerHTML = (document.getElementById('temp_id_devotional').innerHTML);
                    document.getElementById('devotionalTitle').innerHTML = (document.getElementById('temp_namedevotional').innerHTML);
                    document.getElementById('blogTitle').innerHTML = (document.getElementById('temp_namedevotional').innerHTML);
                    document.getElementById('blogDescription').innerHTML = (document.getElementById('temp_description').innerHTML);
                    document.getElementById('blogContentVerse').innerHTML = (document.getElementById('temp_versecontent').innerHTML);
                    document.getElementById('infoauthor').innerHTML = (document.getElementById('temp_author').innerHTML);
                    document.getElementById('blogRefleksi').innerHTML = (document.getElementById('temp_descriptionend1').innerHTML);
                    document.getElementById('blogVerse').innerHTML = (document.getElementById('temp_verse').innerHTML);
                    document.getElementById('topread').innerHTML = (document.getElementById('temp_ctrread').innerHTML);
                    document.getElementById('topshare').innerHTML = (document.getElementById('temp_ctrshare').innerHTML);
                },
                error: function(xhr, status, error) {
                    // Mengatasi kesalahan jika terjadi masalah dalam permintaan Ajax
                    console.error(error);
                }
            });
        });
    });
</script>

<!-- DEVOTIONAL > BUTTON TOP READING  -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#topreadingguest').on('click', function() {
            var selectedDate = $('#topreadingguest').val();
            //console.log('selectedDate:', selectedDate);
            //alert (document.getElementById('datedisplay').value);
            $.ajax({
                type: 'get',
                url: '{{ url("guestdevotional/topreadingguest") }}',
                data: {
                    //'search' : '2023-06-15'
                    'search' : document.getElementById('topreadingguest').value
                },
                success: function(response)
                {
                    console.log('baris 961');

                    $("#tmember").html(response);
                    // alert('Anda telah mengklik elemen Top Reading!');
                    // document.getElementById('devotionalTitle').innerHTML = "Search Result (1 row)";
                    // console.log('baris 967');

                    document.getElementById("datedisplaytodayguest").classList.remove("active");
                    document.getElementById("topreadingguest").classList.add("active");
                    document.getElementById("topsharingguest").classList.remove("active");
                    // document.getElementById('devotional_Id').innerHTML = (document.getElementById('temp_id_devotional').innerHTML);
                    document.getElementById('devotionalTitle').innerHTML = (document.getElementById('temp_namedevotional').innerHTML);
                    document.getElementById('blogTitle').innerHTML = (document.getElementById('temp_namedevotional').innerHTML);
                    document.getElementById('blogDescription').innerHTML = (document.getElementById('temp_description').innerHTML);
                    document.getElementById('blogContentVerse').innerHTML = (document.getElementById('temp_versecontent').innerHTML);
                    document.getElementById('infoauthor').innerHTML = (document.getElementById('temp_author').innerHTML);
                    document.getElementById('blogRefleksi').innerHTML = (document.getElementById('temp_descriptionend1').innerHTML);
                    document.getElementById('blogVerse').innerHTML = (document.getElementById('temp_verse').innerHTML);
                    document.getElementById('topread').innerHTML = (document.getElementById('temp_ctrread').innerHTML);
                    document.getElementById('topshare').innerHTML = (document.getElementById('temp_ctrshare').innerHTML);
                },
                error: function(xhr, status, error) {
                    // Mengatasi kesalahan jika terjadi masalah dalam permintaan Ajax
                    console.error(error);
                }
            });
        });
    });
</script>

<!-- DEVOTIONAL > BUTTON TOP SHARING  -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#topsharingguest').on('click', function() {
            var selectedDate = $('#topsharingguest').val();
            //console.log('selectedDate:', selectedDate);
            //alert (document.getElementById('datedisplay').value);
            $.ajax({
                type: 'get',
                url: '{{ url("guestdevotional/topsharingguest") }}',
                data: {
                    //'search' : '2023-06-15'
                    'search' : document.getElementById('topsharingguest').value
                },
                success: function(response)
                {
                    console.log('baris 961');

                    $("#tmember").html(response);
                    // alert('Anda telah mengklik elemen Top Sharing!');
                    // document.getElementById('devotionalTitle').innerHTML = "Search Result (1 row)";
                    // console.log('baris 967');

                    document.getElementById("datedisplaytodayguest").classList.remove("active");
                    document.getElementById("topreadingguest").classList.remove("active");
                    document.getElementById("topsharingguest").classList.add("active");
                    // document.getElementById('devotional_Id').innerHTML = (document.getElementById('temp_id_devotional').innerHTML);
                    document.getElementById('devotionalTitle').innerHTML = (document.getElementById('temp_namedevotional').innerHTML);
                    document.getElementById('blogTitle').innerHTML = (document.getElementById('temp_namedevotional').innerHTML);
                    document.getElementById('blogDescription').innerHTML = (document.getElementById('temp_description').innerHTML);
                    document.getElementById('blogContentVerse').innerHTML = (document.getElementById('temp_versecontent').innerHTML);
                    document.getElementById('infoauthor').innerHTML = (document.getElementById('temp_author').innerHTML);
                    document.getElementById('blogRefleksi').innerHTML = (document.getElementById('temp_descriptionend1').innerHTML);
                    document.getElementById('blogVerse').innerHTML = (document.getElementById('temp_verse').innerHTML);
                    document.getElementById('topread').innerHTML = (document.getElementById('temp_ctrread').innerHTML);
                    document.getElementById('topshare').innerHTML = (document.getElementById('temp_ctrshare').innerHTML);
                },
                error: function(xhr, status, error) {
                    // Mengatasi kesalahan jika terjadi masalah dalam permintaan Ajax
                    console.error(error);
                }
            });
        });
    });
</script>

{{--
<!-- DEVOTIONAL > BOOKMARK  -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#bookmark').on('click', function() {
            var selectedDate = $('#bookmark').val();
            //console.log('selectedDate:', selectedDate);
            //alert (document.getElementById('devotional_Id').innerHTML);
            $.ajax({
                type: 'get',
                url: '{{ url("guestdevotional/bookmark") }}',
                data: {
                    //'search' : '15'
                    'search' : document.getElementById('devotional_Id').innerHTML
                },
                success: function(response)
                {
                    console.log('baris 961');

                    //$("#tmember").html(response);
                    // alert('Anda telah mengklik elemen Top Sharing!');
                    // document.getElementById('devotionalTitle').innerHTML = "Search Result (1 row)";
                    // console.log('baris 967');

                    // document.getElementById('devotionalTitle').innerHTML = (document.getElementById('temp_namedevotional').innerHTML);
                    // document.getElementById('blogTitle').innerHTML = (document.getElementById('temp_namedevotional').innerHTML);
                    // // document.getElementById('blogVerse').innerHTML = (document.getElementById('temp_datedisplay').innerHTML);
                    // document.getElementById('blogVerse').innerHTML = (document.getElementById('temp_verse').innerHTML);
                    // document.getElementById('blogContent').innerHTML = (document.getElementById('temp_versecontent').innerHTML);
                    // document.getElementById('refleksi').innerHTML = (document.getElementById('temp_versecontent').innerHTML);
                    // document.getElementById('motivasi').innerHTML = (document.getElementById('temp_description').innerHTML);
                    // document.getElementById('read').innerHTML = (document.getElementById('temp_ctrread').innerHTML);
                    // document.getElementById('share').innerHTML = (document.getElementById('temp_ctrshare').innerHTML);
                    // document.getElementById('blogContent').innerHTML = (document.getElementById('temp_descriptionend1').innerHTML);
                    // document.getElementById('blogContent').innerHTML = (document.getElementById('temp_descriptionend2').innerHTML);

                },
                error: function(xhr, status, error) {
                    // Mengatasi kesalahan jika terjadi masalah dalam permintaan Ajax
                    console.error(error);
                }
            });
        });
    });
</script> --}}

<script>
    const currentDate = new Date();
    const year = currentDate.getFullYear();
    const month = String(currentDate.getMonth() + 1).padStart(2, '0');
    const day = String(currentDate.getDate()).padStart(2, '0');

    const formattedDate = `${year}-${month}-${day}`;

    document.getElementById("mainDate").textContent = formattedDate;
</script>

</html>
