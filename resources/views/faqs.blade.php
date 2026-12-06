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
                    <h5>FAQ</h5>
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

            <!-- Search -->
            <div class="row mb-4 py-4 position-relative bg-dark text-white">
                <div class="position-absolute start-0 top-0 coverimg h-100 w-100 opacity-5">
                    <img src="assets/img/banner.jpg" alt="">
                </div>
                <div class="col-11 col-md-6 col-lg-4 mx-auto align-self-center">
                    <h2 class="text-center mb-2">Frequently Asked Questions</h2>
                    <p class="text-center mb-4">Search your query or go trough your desired choice category
                        and questions.</p>
                    <div class="form-group search-header">
                        <input class="form-control border-0" placeholder="Search">
                        <button type="button" class="btn btn-link tooltip-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- FAQs -->
            <div class="row mb-4">
                <div class="col-12 col-md-8 col-lg-6 mx-auto">
                    <div class="accordion accordion-flush rounded-15 shadow-sm card overflow-hidden"
                        id="accordionFlushExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingApakahAman">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseApakahAman" aria-expanded="true"
                                    aria-controls="flush-collapseApakahAman">
                                    Apakah data saya tersimpan dengan aman dan terjamin kerahasiannya?
                                </button>
                            </h2>
                            <div id="flush-collapseApakahAman" class="accordion-collapse collapse show"
                                aria-labelledby="flush-headingApakahAman" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body text-muted">
                                    Seluruh data yang tersimpan pada server inChurch terlindungi dengan aman. Layanan menggunakan
                                    protokol https yang dijamin keamanannya, dan aplikasi menggunakan pembangkit password acak. 
                                    Apabila Anda merasa ada kebocaran pada data Anda, maka segera menghubungi kami di layanan cc@integrated.church
                                    agar kami bisa melakukan tindakan segera.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseOne" aria-expanded="false"
                                    aria-controls="flush-collapseOne">
                                    Siapa saja yang bisa menampilkan data member?
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body text-muted">FiMobile provides wide rang of different
                                    componentsor
                                    module based UI interface which are syc or consistance with the whole template.
                                    Thats the man reason MoobileUx is flexible to create pages and development. </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseTwo" aria-expanded="false"
                                    aria-controls="flush-collapseTwo">
                                    Bagaimana cara menggunakan QR Code Scanner?
                                </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body text-muted">
                                    QR Code Scanner hanya bisa melakukan scan terhadap QR Code yang dicetak menggunakan aplikasi inChurch, 
                                    artinya tidak bisa digunakan untuk scan QR Code yang bukan product inChurch. Untuk menggunakannya, 
                                    Anda harus lebih dahulu login dan membuka menu QR Scanner yang ada apa footer. Arahkan kamera belakang gadget Anda
                                    ke QR Code dan atur jarak yang sesuai. Untuk setiap hasil scan yang berhasil akan memunculkan pesan yang berisikan informasi
                                    acara/kegiatan yang Anda scan.  
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseThree" aria-expanded="false"
                                    aria-controls="flush-collapseThree">
                                    Bagaimana cara memperbaharui data pribadi?
                                </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body text-muted">
                                    Pada left menu atau pada home, Anda bisa melakukan klik pada nama Anda, maka Anda akan dialihkan ke halaman Profile.
                                    Lakukan perubahan data diri sesuai kebutuhan.  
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
@endsection