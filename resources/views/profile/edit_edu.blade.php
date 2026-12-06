@extends('layouts.app')



    @section('content')

<main class="h-100 has-header">



        <!-- Header -->

        <header class="header position-fixed">

            <div class="row">

                <div class="col-auto">

                    <button class="btn btn-light back-btn" >

                        <i class="bi bi-arrow-left"> </i>Cancel

                    </button>

                </div>

                <div class="col align-self-center text-center">

                    <h5>Education</h5>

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



                            <figure class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">

                                <img src="{{ $data->photomember }}">

                            </figure>



                        </div>

                        <div class="col px-0 align-self-center">


                            <h5>{{ $data->namemember }}</h5>
                            <p class="text-muted ">{{ $data->phone1 }} {{ $data->email }} </p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted ">

                        {{ 'tes' }}

                    </p>

                </div>

            </div>



            <!-- profile information -->

            <div class="row mb-3">

                <div class="col">

                    <h6>Education</h6>

                </div>

            </div>
            <form action="{{ route('profile.education.store') }}" method="post">
            @csrf
            <!-- <input type="hidden" name="id_member_education"> -->
            <div class="row h-100 mb-4">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="form-group form-floating  mb-3">
                        <select class="form-control" name="id_education" id="id_education">
                            @foreach($listedu as $l)
                            <option value="{{ $l->id_education }}" @if($data->nameeducation == $l->nameeducation) selected @endif>{{ $l->nameeducation }}</option>
                            @endforeach
                        </select>
                        <label for="names">Education Level</label>
                        <p class="text-danger" id="id_education1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" value="{{ $data->nameuniversity }}" name="nameuniversity" placeholder="Twitter" id="nameuniversity">
                        <label for="names">School Name</label>
                        <p class="text-danger" id="nameuniversity1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
               
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="form-group form-floating  mb-3">
                        <input type="number" class="form-control" value="{{ $data->yearfrom }}" name="yearfrom" placeholder="Instagram" id="yearfrom">
                        <label for="names">Yr. From</label>
                        <p class="text-danger" id="yearfrom1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="form-group form-floating  mb-3">
                        <input type="number" class="form-control" value="{{ $data->yearto }}" name="yearto" placeholder="Tik tok" id="yearto">
                        <label for="names">Yr. To</label>
                        <p class="text-danger" id="yearto1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" value="{{ $data->noteuniversity }}" name="noteuniversity" placeholder="Twitter" id="noteuniversity">
                        <label for="names">Note School</label>
                        <p class="text-danger" id="noteuniversity" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <input type="hidden" name="get_id" value="{{ Crypt::encrypt($get_id) }}">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card shadow-sm mb-4">
                        <ul class="list-group list-group-flush bg-none">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-auto pr-0">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" name="isoverseas" value="1" type="checkbox" id="settingscheck3" @if($data->isoverseas == '1') checked @endif>
                                            <label class="form-check-label" for="settingscheck3">
                                                <h6 class="mb-1">Is Overseas </h6>
                                            </label>
                                        </div>
                                    </div> 
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card shadow-sm mb-4">
                        <ul class="list-group list-group-flush bg-none">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-auto pr-0">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" name="iscurrentlyhere" value="1" type="checkbox" id="settingscheck3" @if($data->iscurrentlyhere == '1') checked @endif>
                                            <label class="form-check-label" for="settingscheck3">
                                                <h6 class="mb-1">Is Currently Here </h6>
                                            </label>
                                        </div>
                                    </div> 
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <input type="hidden" name="id_member_education" value="{{ $data->id_member_education }}">
                

            </div>

            <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">

                <div class="toast toast-save mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan"

                    data-bs-animation="true">

                    <div class="toast-header">

                        <img src="{{ asset('assets/img/logo_inch.png') }}"  width="20px" class="rounded me-2" alt="...">

                        <strong class="me-auto">PERHATIAN!</strong>

                        <!-- <small>now</small> -->

                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>

                    </div>

                    <div class="toast-body">

                        <div class="row">

                            <div class="col save">

                                Apakah Anda yakin ingin menyimpan ini?

                            </div>

                            <div class="col delete">

                                Apakah Anda yakin ingin menghapus ini?

                            </div>

                            <div class="col-auto align-self-center ps-0">

                                <button class="btn btn-sm btn-default btn-save" type="submit">Save</button>
                                <a href="{{ url('profile/education/delete/'.$data->id_member_education.'/'.Crypt::encrypt($get_id)) }}" class="btn btn-sm btn-default btn-delete" >Delete</a>

                            </div>

                        </div>

                    </div>

                </div>

                

            </div>
       
            <div class="main-container container">
                <div class="row h-100 ">

                    <div class="col-md-6 mb-1">
                        <!-- <button class="btn btn-lg btn-default shadow btn-block" type="submit">Save</button> -->
                        <button class="btn btn-lg btn-default w-100 shadow" type="button" onclick="return save()">Save</button>
                    </div>
                    <div class="col-md-6 mb-1">
                        <button class="btn btn-lg btn-danger w-100 shadow text-white" type="button" onclick="return hapus()">Delete</button>
                    </div>

                </div>
            </div>

            </form>





        </div>

        <!-- main page content ends -->



    </main>

    @endsection

    @section('script')
        <script>
            function save(){

                if($('#id_education').val() == 1) {
                    $("#id_education1").css("display", "");
                }else if($('#nameuniversity').val().length == 0) {
                    $("#nameuniversity1").css("display", "");
                } else if($('#yearfrom').val().length == 0) {
                    $("#yearfrom1").css("display", "");
                }else if($('#yearto').val().length == 0) {
                    $("#yearto1").css("display", "");
                }else{
                    $("#confirmpassword1").css("display", "none");
                    $('#confirmModal').modal('show');
                    $('.toast-save').toast('show');
                    $(".btn-save").show();
                    $(".save").show();
                    $(".btn-delete").hide();
                    $(".delete").hide();
                }
                // $('.toast-save').toast('show');
                // $(".btn-save").show();
                // $(".save").show();
                // $(".btn-delete").hide();
                // $(".delete").hide();
            }
            function hapus(){
                $('.toast-save').toast('show');
                $(".btn-save").hide();
                $(".save").hide();
                $(".btn-delete").show();
                $(".delete").show();
            }
        </script>

    @endsection


