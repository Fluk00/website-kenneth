@extends('layouts.app')

@section('head')
<!-- Menggunakan Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

<!-- Menggunakan Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
@endsection

    @section('content')

    <main class="h-100 has-header">



        <!-- Header -->

        <header class="header position-fixed">

            <div class="row">

                <div class="col-auto">

                    <button class="btn btn-light btn-44 back-btn" onclick="window.location.replace('pages.html');">

                        <i class="bi bi-arrow-left"></i>

                    </button>

                </div>

                <div class="col align-self-center text-center">

                    <h5>Contact us</h5>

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



            <!-- Contact us form -->

            <div class="row mb-4">

                <div class="col-12 col-md-6 col-lg-4 mx-auto">

                    <h3 class="mb-2 text-center text-color-theme">Now, you may manage Institution easily!</h3>

                    <p class="text-muted mb-4 text-center">Get in touch with us, We give you exact and right

                        information to you!</p>



                    <div class="form-floating mb-3">

                        <select class="form-control" id="country">

							<option selected>Indonesia (+62)</option>

                            <option selected>United States (+1)</option>

                            <option>United Kingdoms (+44)</option>

                        </select>

                        <label for="country">Contry</label>

                    </div>

                    <div class="form-group form-floating mb-3">

                        <input type="text" class="form-control" value="myself@gmail.com" placeholder="Email or Phone"

                            id="emailphone">

                        <label for="emailphone">Email or Phone</label>

                    </div>

                    <div class="form-floating  mb-3">

                        <textarea class="form-control h-auto" placeholder="Your Query" id="confirmpassword">I need help about...</textarea>

                        <label for="confirmpassword">Your Query</label>

                    </div>

                    <a href="#" target="_self" class="btn btn-default btn-lg w-100">Submit</a>

                </div>

            </div>



            <!-- Contact us blocks -->

            <div class="row justify-content-center">

                <div class="col-6 col-md-4">

                    <div class="card shadow-sm mb-4">

                        <div class="card-body text-center">

                            <i class="avatar avatar-60 bi bi-question-circle fs-4 bg-theme-light text-color-theme rounded-circle mb-4"></i>

                            <h6 class="mb-2">Sales</h6>

                            <p class="text-muted small">We'l like to hear from you, how we can help & work.</p>

                            <button class="btn btn-sm btn-default"><i class="bi bi-envelope mx-1"></i> Mail us</button>

                        </div>

                    </div>

                </div>

                <div class="col-6 col-md-4">

                    <div class="card shadow-sm mb-4">

                        <div class="card-body text-center">

                            <i class="avatar avatar-60 bi bi-newspaper fs-4 bg-theme-light text-color-theme rounded-circle mb-4"></i>

                            <h6 class="mb-2">News & Events</h6>

                            <p class="text-muted small">We'l like to hear from you, how we can help & work.</p>

                            <button class="btn btn-sm btn-default"><i class="bi bi-envelope mx-1"></i> Mail us</button>

                        </div>

                    </div>

                </div>

                <div class="col-12 col-md-4 mb-4">

                    <h6 class="mb-2">Customer Care</h6>

                    <p class="text-muted">If you require further information about inCharge or would like to get help

                        from us please drop an email at <span class="text-primary">cc@integrated.church</span>.</p>

                    <hr>

                    <h6 class="mb-2">Help Desk</h6>

                    <p class="text-muted">As Subscriber that facing difficulties using application, would like to get help,

                        please drop your issue at <span class="text-primary">https://www.helpdesk.integrated.church</span>.</p>

                </div>

            </div>



            <!-- Address -->

            <div class="row mb-3">

                <div class="col">

                    <h6 class="my-1">Our Location: </h6>

                </div>

                <div class="col-auto px-0">



                </div>

            </div>



            <div class="row justify-content-center">

                <div class="col-12 col-md-6  mb-4">

                    <div class="card shadow-sm">

                        <div class="card-body">

                        <!-- Tampilan untuk peta Leaflet -->
                        <div id="leaflet-map" class="h-190 w-100 rounded mb-3"></div>

                            <h5 class="text-color-theme mb-2">Integrated Charge.</h5>

                            <p class="text-muted">Cibiru Asri<br>Bandung - West Java,<br>Indonesia (ID)</p>

                        </div>

                    </div>

                </div>

                <div class="col-12 col-md-6 mb-4">

                    <div class="card shadow-sm">

                        <div class="card-body">

                            <h5 class="text-color-theme mb-2">Ivan Siregar (Contact and Subscribe)</h5>

                            <p class="text-muted">Email: ivan.siregar@gmail.com

							<br>WA: 081809456734,

							<br>Discord: ivan.siregar#7132</p>

                        </div>

                    </div>

                </div>

            </div>



        </div>

        <!-- main page content ends -->



    </main>

@endsection

@section('script')
<script>
    // Inisialisasi peta Leaflet dengan menggunakan ID wadah "leaflet-map"
    var map = L.map('leaflet-map').setView([-6.919664, 107.770504], 13); // Ganti koordinat dan level zoom sesuai keinginan

    // Tambahkan layer peta dari Leaflet OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    // Tambahkan marker untuk lokasi yang diinginkan
    var marker = L.marker([-6.919664, 107.770504]).addTo(map); // Ganti koordinat marker sesuai dengan lokasi yang diinginkan

    // Tambahkan popup untuk marker
    marker.bindPopup("<b>Lokasi Terkini</b><br>Integrated Charge.").openPopup(); // Ganti isi popup sesuai keinginan
</script>
@endsection