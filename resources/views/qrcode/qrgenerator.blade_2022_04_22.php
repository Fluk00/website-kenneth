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
                    <h5>Qr Generatorx</h5>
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
                    @if(Session('error'))
                    <div class="alert alert-danger">
                        <div>{{Session::get('error')}}</div>
                    </div>
                    @endif
                    @if(Session('success'))
                    <div class="alert alert-success">
                        <div>{{Session::get('success')}}</div>
                    </div>
                    @endif
                    <div class="row">
                        <div class="col-auto">
                            <figure class="avatar avatar-60 rounded-10">
                                <img src="{{ asset('assets/img/user1.jpg') }}" alt="">
                            </figure>
                        </div>
                        <div class="col px-0 align-self-center">
                            <h3 class="mb-0 text-color-theme">QR Generator</h3>
                            <p class="text-muted ">New York City, US</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted ">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque sollicitudin dignissim
                        nisi, eget malesuada ligula ultricies sit amet. Suspendisse efficitur ex eu est placerat mattis.
                    </p>
                </div>
            </div>

            <form id="form-add" enctype="multipart/form-data" action="{{ url('/save-qr') }}" method="POST">
                @csrf
                <!-- profile information -->
                <div class="row mb-3">
                    <div class="col">
                        <h6>QR Code Information</h6>
                    </div>
                </div>
                <div class="row h-100 mb-4">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-floating mb-3">
                            <input class="form-control" type="date" id="tanggal" name="tanggal">
                            <label for="country">Tanggal</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-floating mb-3">
                            <select class="form-control" id="jam" name="jam">
                                <option selected>06</option>
                                <option>08</option>
                                <option>10</option>
                                <option>17</option>
                            </select>
                            <label for="country">Jam</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-floating mb-3">
                            <select class="form-control" id="sesi" name="sesi">
                                <option selected>Sesi 1</option>
                                <option>Sesi 2</option>
                                <option>Sesi 3</option>
                                <option>Sesi 4</option>
                            </select>
                            <label for="country">Sesi</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" placeholder="Keterangan" id="keterangan" name="keterangan">
                            <label for="keterangan">Keterangan</label>
                        </div>
                    </div>
                    
                </div>                      
                <!-- Email Notifications settings -->
                <div class="row mb-3">
                    <div class="col">
                        <h6>With Confirmation</h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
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
                                            <p class="text-muted small">Setelah scan, tampilkan konfirmasi sebelum kirim ke server.</p>
                                        </div>
                                    </div>
                                </li>                            
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="row h-100 ">
                    <div class="col-12 mb-4">
                        <a href="{{ url('/generate-pdf') }}" target="_blank" class="btn btn-default btn-lg w-100">Print PDF</a>
                    </div>
                </div>                
                <div class="row h-100 ">
                    <div class="col-12 mb-4">
                        <button type="submit" target="_blank" class="btn btn-default btn-lg w-100">Save</button>
                    </div>
                </div>
            </form>   

        </div>
        <!-- main page content ends -->

    </main>
    <!-- Page ends-->


    @endsection

    @section('script')
    <script>
        $(function() {
            notifikasi();
        });

        var notifikasi = (e) => {
            var alertNya = $('.alert');
                setTimeout(function() {
                    alertNya.slideUp('slow');
                }, 2000);
        }
    </script>

    @endsection