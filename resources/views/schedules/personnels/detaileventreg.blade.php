@extends('layouts.app')

    @section('content')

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

                    <h5>Personnel Event Regular</h5>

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

                    <div class="row">

                        <div class="col-auto">

                            <figure class="avatar avatar-60 rounded-10">

                                <img src="assets/img/user1.jpg" alt="">

                            </figure>

                        </div>

                        <div class="col px-0 align-self-center">

                            <h3 class="mb-0 text-color-theme" id="nameevent-auto">{{ $events[0]->eventregularname ?? 'No event regular name provided' }}</h3>

                            <p class="text-muted " id="tanggal-auto">{{ $events[0]->tanggal ?? 'No date provided' }}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted" id="catatan-auto">

                        {{ $events[0]->keterangan ?? 'No annotation provided' }}

                    </p>

                </div>

            </div>



            <!-- profile information -->

            

            <div class="row h-100 mb-4">
                
                
                <!-- Profile Information -->
        
                <div class="row mb-3">

                    <div class="col">

                        <h6>Data Event</h6>

                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6">

                        <div class="form-group form-floating  mb-3">

                            <input readonly class="form-control" placeholder="" id="" value="{{ $events[0]->eventregularname ?? 'No event regular name provided' }}" name="nameeventregular">

                            <label for="keterangan">Nama Event</label>

                        </div>

                </div>

                <div class="col-6 col-md-6 col-lg-6">

                    <div class="form-group form-floating  mb-3">
                        
                        <input readonly type="date" class="form-control" name="waktukunjungan" placeholder="" value="{{ $events[0]->tanggal ?? 'No date provided' }}" id="" onchange="tanggal_kunjungan(this);">

                        <label for="names">Tanggal Event</label>

                    </div>

                </div>
                
                <div class="col-12 col-md-12 col-lg-12">

                        <div class="form-group form-floating  mb-3">

                            <!-- <input type="text" class="form-control" name="catatan" placeholder="Tuliskan secara singkat kondisi anggota yang akan dikunjungi, juga hal lain yang memberi penjelasan mengenai permintaan kunjungan." id="catatan"> -->
                            <textarea readonly name="catatan" id="" value="" cols="10" rows="5" class="form-control">{{ $events[0]->keterangan ?? 'No annotation provided' }}</textarea>

                            <label for="names">Catatan Kepada Petugas</label>

                        </div>

                </div>

                <!-- profile information -->

                <div class="row mb-3">

                    <div class="col">

                        <h6>Personnel Yang Bertugas</h6>

                    </div>

                </div>


                <div class="col-12 col-md-12 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input readonly class="form-control" name="id_role" id="id_role1" value="{{ $events[0]->namerole ?? 'No name role provided' }}">

                        <label for="names">Role</label>

                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input readonly class="form-control" name="id_member" id="id_member1" value="{{ $events[0]->namemember ?? 'No member name provided' }}">

                        <label for="names">Petugas 1</label>

                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input readonly class="form-control" name="id_role" id="id_role2" value="{{ $events[1]->namerole ?? '' }}">

                        <label for="names">Role</label>

                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input readonly class="form-control" name="id_member" id="id_member2" value="{{ $events[1]->namemember ?? '' }}">

                        <label for="names">Petugas 2</label>

                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input readonly class="form-control" name="id_role" id="id_role3" value="{{ $events[2]->namerole ?? '' }}">

                        <label for="names">Role</label>

                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input readonly class="form-control" name="id_member" id="id_member3" value="{{ $events[2]->namemember ?? '' }}">

                        <label for="names">Petugas 3</label>

                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input readonly class="form-control" name="id_role" id="id_role4" value="{{ $events[3]->namerole ?? '' }}">

                        <label for="names">Role</label>

                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input readonly class="form-control" name="id_member" id="id_member4" value="{{ $events[3]->namemember ?? '' }}">

                        <label for="names">Petugas 4</label>

                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input readonly class="form-control" name="id_role" id="id_role5" value="{{ $events[4]->namerole ?? '' }}">

                        <label for="names">Role</label>

                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input readonly class="form-control" name="id_member" id="id_member5" value="{{ $events[4]->namemember ?? '' }}">

                        <label for="names">Petugas 5</label>

                    </div>

                </div>
                
            
            </div>


            


            <div class="row h-100 ">

                <div class="col-6 mb-4">
                    <a class="btn btn-lg btn-default w-100 mb-4 shadow" href="{{ url('schedule/personnels/eventreg/edit/' . ($events[0]->id_qrcode ?? '')) }}">Edit</a>
                </div>
                <div class="col-6 mb-4">
                    <!-- <a href="{{ url('/generate-pdf') }}" target="_blank" disabled class="btn btn-default btn-lg w-100">Print PDF</a> -->
                    <a href="#" target="" class="btn btn-lg btn-danger w-100 shadow text-white delete-data">Delete</a>
                </div>

            </div>





        </div>

        <!-- main page content ends -->



    </main>

    @endsection