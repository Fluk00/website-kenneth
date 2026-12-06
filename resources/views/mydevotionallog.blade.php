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
                    <button id="backBtn" class="btn btn-light btn-44 back-btn"
                        onclick="window.location.replace('profile.html');">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                </div>
                {{-- <div class="col align-self-center text-center">
                    <h5 id="devotional_Id">{{ $devotional[0]->id_devotional }}</h5>
                </div> --}}
                <div class="col align-self-center text-center">
                    <h5 id="devotionalTitle">{{ $devotional[0]->namedevotional }}</h5>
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
            <input type="hidden" id="activeDevotionalId" value="{{ $devotional[0]->id_devotional ?? '' }}">
            <input type="hidden" id="todayBaselineDate" value="{{ $devotional[0]->datedisplay ?? date('Y-m-d') }}">

            <div class="row mb-3">
                <div class="col">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-1" id="mainTitle">Today</h5>
                        <button type="button" id="btnTodayDevotional"
                            class="btn btn-outline-dark btn-sm ms-2 py-0 px-2 rounded-pill fw-bold"
                            style="display: none; font-size: 11px;">TODAY'S DEVOTIONAL</button>
                    </div>
                    <p class="text-muted small" id="mainDate">{{ $devotional[0]->datedisplay ?? date('Y-m-d') }}</p>
                </div>
                <div class="col-auto align-self-center">
                    <input type="date" required class="form-control"
                        value="{{ $devotional[0]->datedisplay ?? date('Y-m-d') }}" id="datedisplay" name="datedisplay">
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
                                <small><span class="text-success">(+0.84)</span> <span id="topread"
                                        class="text-muted">{{ $devotional[0] -> ctrread }}</span></small>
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
                                <small><span class="text-danger">(-0.84)</span> <span id="topshare"
                                        class="text-muted">{{ $devotional[0]-> ctrshare }}</span></small>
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
                                <button id="topreading" class="tag active" onclick="topreading()">Top Reading</button>
                            </div>
                            <div class="swiper-slide">
                                <button id="topsharing" class="tag" onclick="topsharing()">Top Sharing</button>
                            </div>
                            <div class="swiper-slide">
                                <button id="mybookmarks" class="tag" onclick="openMyBookmarksModal()">My
                                    Bookmarks</button>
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
                        <div class="coverimg h-100 w-100 position-absolute opacity-100">
                            <img id="devotionalBanner"
                                src="{{ $devotional[0]->picturelink ?? asset('assets/img/banner.jpg') }}" alt="">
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
                                    <button id="bookmark"
                                        class="btn btn-success text-white btn-44 rounded-circle shadow-sm {{ (!empty($devotional[0]->isbookmarked) && $devotional[0]->isbookmarked == 1) ? 'btn-bookmarked' : '' }}"
                                        onclick="bookmark()">
                                        <i class="bi {{ (!empty($devotional[0]->isbookmarked) && $devotional[0]->isbookmarked == 1) ? 'bi-bookmark-fill' : 'bi-bookmark' }}"
                                            type="button" id="bookmarkIcon"></i>
                                    </button>
                                </div>
                            </div>
                            {{-- <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10">
                                <div class="toast toast-submit mb-3 fade hide" role="alert" aria-live="assertive"
                                    aria-atomic="true" id="bookmark" data-bs-animation="true">
                                    <div class="toast-header">
                                        <img src="{{ asset('assets/img/logo_inch.png') }}" width="20px"
                                            class="rounded me-2" alt="...">
                                        <strong class="me-auto">PERHATIAN!</strong>
                                        <button type="button" class="btn-close" data-bs-dismiss="toast"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="toast-body">
                                        <div class="row">
                                            <div class="col save" style="color: black;">
                                                Berhasil disimpan!
                                            </div>
                                            <div class="col-auto align-self-center ps-0">
                                                <button class="btn btn-sm btn-default btn-submit" type="button"
                                                    onclick="closeToast()">Oke</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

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
                    <h3 id="blogTitle" class="mb-2 text-center">{{ $devotional[0]->namedevotional }}</h3>
                    <p class="text-normal text-center text-primary size-20"><span id="blogContentVerse">{{
                            $devotional[0]->versecontent }}</span>
                        <br> &mdash;<span id="blogVerse">{{ $devotional[0]->verse }}</span>
                    </p>
                    <p id="blogDescription" class="text-normal text-aligned size-20">{{ $devotional[0]->description }}
                    </p>


                    <div class="small"> <span id="infoauthor">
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
                                    <p class="mb-0 text-normal size-18 text-center text-italic"><span id="blogRefleksi">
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
            <!-- Modal My Bookmarks -->
            <div class="modal fade" id="myBookmarksModal" tabindex="-1" aria-labelledby="myBookmarksModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header border-bottom">
                            <h6 class="modal-title text-color-theme fw-bold" id="myBookmarksModalLabel">
                                <i class="bi bi-bookmark-star me-2 text-warning"></i> My Bookmarks
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                            <div id="bookmarksLoading" class="text-center py-4">
                                <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                                <span class="ms-2 small text-muted">Loading bookmarks...</span>
                            </div>
                            <div id="bookmarksEmpty" class="text-center py-4 text-muted small" style="display: none;">
                                Belum ada renungan yang di-bookmark.
                            </div>
                            <div class="list-group list-group-flush" id="bookmarksList">
                                <!-- List diisi via AJAX -->
                            </div>
                        </div>
                        <div class="modal-footer py-2 border-top">
                            <button type="button" class="btn btn-sm btn-secondary"
                                data-bs-dismiss="modal">Tutup</button>
                        </div>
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
        'http://integrated.church/develop/v5/integrated/mydevotional';
        var textToShare = 'Selamat datang di Integrated Church! Silakan kunjungi devotional kami: ' + shareURL;

        // Membuka aplikasi WhatsApp dengan tautan yang telah diformat
        window.location.href = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(textToShare);
    }

    // Mendengarkan tombol saat diklik dan menjalankan fungsi berbagi
    document.getElementById('whatsappShareBtn').addEventListener('click', shareLinkViaWhatsApp);
</script>

<script type="text/javascript">
    // Helper function to update all Devotional UI elements cleanly
    function updateDevotionalUI(data) {
        if (!data) return;

        if (data.id_devotional) {
            $('#activeDevotionalId').val(data.id_devotional);
        }
        if (data.namedevotional) {
            $('#devotionalTitle').text(data.namedevotional);
            $('#blogTitle').text(data.namedevotional);
        }
        if (data.picturelink) {
            $('#devotionalBanner').attr('src', data.picturelink);
        }
        if (data.versecontent) {
            $('#blogContentVerse').text(data.versecontent);
        }
        if (data.verse) {
            $('#blogVerse').text(data.verse);
        }
        if (data.description) {
            $('#blogDescription').text(data.description);
        }
        if (data.author) {
            $('#infoauthor').text('Author: ' + data.author);
        }
        if (data.authorpicture) {
            $('.avatar img').attr('src', data.authorpicture);
        }
        if (data.descriptionend1 && document.getElementById('blogRefleksi')) {
            $('#blogRefleksi').text(data.descriptionend1);
        }
        if (data.ctrread !== undefined && data.ctrread !== null) {
            $('#topread').text(data.ctrread);
        }
        if (data.ctrshare !== undefined && data.ctrshare !== null) {
            $('#topshare').text(data.ctrshare);
        }

        // Bookmark button icon state
        if (data.isbookmarked == 1 || data.isbookmarked === true) {
            $('#bookmark').addClass('btn-bookmarked');
            $('#bookmarkIcon').removeClass('bi-bookmark').addClass('bi-bookmark-fill');
        } else {
            $('#bookmark').removeClass('btn-bookmarked');
            $('#bookmarkIcon').removeClass('bi-bookmark-fill').addClass('bi-bookmark');
        }
    }

    // Helper function to calculate relative days and update date labels
    function updateDateLabels(selectedDateStr) {
        var baseDateStr = $('#todayBaselineDate').val();
        if (!selectedDateStr) selectedDateStr = baseDateStr;

        if (selectedDateStr === baseDateStr) {
            $('#mainTitle').text('Today');
            $('#mainDate').text(selectedDateStr);
            $('#btnTodayDevotional').hide();
        } else {
            var dBase = new Date(baseDateStr + 'T00:00:00');
            var dSelected = new Date(selectedDateStr + 'T00:00:00');
            var diffTime = dBase.getTime() - dSelected.getTime();
            var diffDays = Math.round(diffTime / (1000 * 60 * 60 * 24));

            if (diffDays > 0) {
                $('#mainTitle').text(diffDays === 1 ? '1 day ago' : diffDays + ' days ago');
            } else if (diffDays < 0) {
                var absDays = Math.abs(diffDays);
                $('#mainTitle').text(absDays === 1 ? 'In 1 day' : 'In ' + absDays + ' days');
            } else {
                $('#mainTitle').text('Today');
            }
            $('#mainDate').text(selectedDateStr);
            $('#btnTodayDevotional').show();
        }
    }

    // 1. DATEPICKER CHANGE EVENT
    $(document).ready(function() {
        // Initialize date labels based on baseline date on page load
        updateDateLabels($('#datedisplay').val());

        $('#datedisplay').on('change', function() {
            var selectedDate = $(this).val();
            if (!selectedDate) return;

            $.ajax({
                type: 'get',
                url: '{{ url("mydevotional/datedisplay") }}',
                data: {
                    'search': selectedDate
                },
                dataType: 'json',
                success: function(response) {
                    if (response) {
                        updateDevotionalUI(response);
                    }
                    updateDateLabels(selectedDate);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        });

        // 2. TODAY'S DEVOTIONAL BUTTON CLICK
        $('#btnTodayDevotional').on('click', function() {
            var baseDate = $('#todayBaselineDate').val();

            $.ajax({
                type: 'get',
                url: '{{ url("mydevotional/datedisplaytoday") }}',
                dataType: 'json',
                success: function(response) {
                    if (response) {
                        updateDevotionalUI(response);
                    }
                    $('#datedisplay').val(baseDate);
                    updateDateLabels(baseDate);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        });
    });

    // 3. TOP READING BUTTON
    function topreading() {
        $('#topreading').addClass('active');
        $('#topsharing').removeClass('active');
        $('#mybookmarks').removeClass('active');

        $.ajax({
            type: 'get',
            url: '{{ url("mydevotional/topreading") }}',
            dataType: 'json',
            success: function(response) {
                if (response) {
                    updateDevotionalUI(response);
                    if (response.datedisplay) {
                        $('#datedisplay').val(response.datedisplay);
                        updateDateLabels(response.datedisplay);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    // 4. TOP SHARING BUTTON
    function topsharing() {
        $('#topreading').removeClass('active');
        $('#topsharing').addClass('active');
        $('#mybookmarks').removeClass('active');

        $.ajax({
            type: 'get',
            url: '{{ url("mydevotional/topsharing") }}',
            dataType: 'json',
            success: function(response) {
                if (response) {
                    updateDevotionalUI(response);
                    if (response.datedisplay) {
                        $('#datedisplay').val(response.datedisplay);
                        updateDateLabels(response.datedisplay);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    // 5. MY BOOKMARKS MODAL & SELECTION
    function openMyBookmarksModal() {
        $('#topreading').removeClass('active');
        $('#topsharing').removeClass('active');
        $('#mybookmarks').addClass('active');

        var modalEl = document.getElementById('myBookmarksModal');
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();

        $('#bookmarksLoading').show();
        $('#bookmarksEmpty').hide();
        $('#bookmarksList').empty();

        $.ajax({
            type: 'get',
            url: '{{ url("mydevotional/mybookmarks") }}',
            dataType: 'json',
            success: function(bookmarks) {
                $('#bookmarksLoading').hide();
                if (Array.isArray(bookmarks) && bookmarks.length > 0) {
                    bookmarks.forEach(function(item) {
                        var id = item.id_devotional || item.id || '';
                        var title = item.namedevotional || item.title || 'Untitled Devotional';
                        var date = item.datedisplay || '';
                        var verse = item.verse || '';

                        var itemHtml = '<a href="javascript:void(0)" class="list-group-item list-group-item-action py-3 px-3 border-bottom bookmark-item" data-id="' + id + '">' +
                            '<div class="d-flex w-100 justify-content-between align-items-center">' +
                                '<h6 class="mb-1 fw-bold text-color-theme">' + title + '</h6>' +
                                '<small class="text-muted">' + date + '</small>' +
                            '</div>' +
                            (verse ? '<p class="mb-0 small text-primary">' + verse + '</p>' : '') +
                        '</a>';
                        $('#bookmarksList').append(itemHtml);
                    });
                } else {
                    $('#bookmarksEmpty').show();
                }
            },
            error: function(xhr, status, error) {
                $('#bookmarksLoading').hide();
                $('#bookmarksEmpty').text('Gagal memuat daftar bookmark.').show();
                console.error(error);
            }
        });
    }

    // Click handler for bookmark item in modal
    $(document).on('click', '.bookmark-item', function() {
        var id = $(this).data('id');
        var modalEl = document.getElementById('myBookmarksModal');
        var modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) {
            modal.hide();
        }

        $.ajax({
            type: 'get',
            url: '{{ url("mydevotional/mybookmarkclick") }}',
            data: { 'id': id },
            dataType: 'json',
            success: function(response) {
                if (response) {
                    updateDevotionalUI(response);
                    if (response.datedisplay) {
                        $('#datedisplay').val(response.datedisplay);
                        updateDateLabels(response.datedisplay);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    });

    // 6. BANNER BOOKMARK ACTION BUTTON
    function bookmark() {
        var id = $('#activeDevotionalId').val();
        if (!id) return;

        var isBookmarked = $('#bookmark').hasClass('btn-bookmarked');
        if (isBookmarked) {
            $('#bookmark').removeClass('btn-bookmarked');
            $('#bookmarkIcon').removeClass('bi-bookmark-fill').addClass('bi-bookmark');
        } else {
            $('#bookmark').addClass('btn-bookmarked');
            $('#bookmarkIcon').removeClass('bi-bookmark').addClass('bi-bookmark-fill');
        }

        $.ajax({
            type: 'get',
            url: '{{ url("mydevotional/bookmark") }}',
            data: {
                'id': id,
                'search': id
            },
            dataType: 'json',
            success: function(response) {
                $('.toast-submit').toast('show');
                $('.toast-alert').toast('show');
                $('.toast-body').toast('show');
                $(".btn-submit").show();
                $(".submit").show();
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }
</script>

</html>