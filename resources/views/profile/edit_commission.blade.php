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

                    <h5>Commission</h5>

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

            </div>

            <!-- profile information -->

            <div class="row mb-3">

                <div class="col">

                    <h5>Commission</h5>

                </div>

            </div>

            <form action="{{ url('profile/commission') }}" method="post">

            @csrf

            <div class="row h-100 mb-4">

                <div class="alert alert-danger alert-block" style="display: none;"> 
                    <strong id="showError"></strong>
                </div>

                <input type="hidden" name="id_member_commission" value="{{ $data->id_member_commission }}">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <select class="form-control" name="id_commission" id="id_commission">
                            @foreach($commission as $item)
                            <option value="{{ $item->id_commission }}" @if($data->id_commission == $item->id_commission) selected @endif>{{ $item->namecommission }}</option>
                            @endforeach
                        </select>
                        <label for="names">Commission Name</label>
                        <p class="text-danger" id="id_commission1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-8">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" name="notemembercommission" value="{{ $data->notemembercommission }}" placeholder="Twitter" id="notemembercommission">
                        <label for="notemembercommission">Remark</label>
                        <p class="text-danger" id="notemembercommission1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" name="yearfrom" value="{{ $data->yearfrom }}" placeholder="Instagram" id="yearfrom">
                        <label for="yearfrom">From Date</label>
                        <p class="text-danger" id="yearfrom1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" name="yearto" value="{{ $data->yearto }}" placeholder="Tik tok" id="yearto">
                        <label for="yearto">To Date</label>
                        <p class="text-danger" id="yearto1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                 <div class="col-12 col-md-6 col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <ul class="list-group list-group-flush bg-none">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-auto pr-0">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" name="iscurrentlyhere" value="1" type="checkbox" id="iscurrentlyhere" @if($data->iscurrentlyhere  == '1') checked @endif>
                                            <label class="form-check-label" for="iscurrentlyhere">
                                                <h6 class="mb-1">Is Currently Here </h6>
                                            </label>
                                        </div>
                                    </div> 
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <input type="hidden" name="get_id" value="{{ Crypt::encrypt($get_id) }}">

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
                                <a href="{{ url('profile/commission/delete/'.$data->id_member_commission.'/'.Crypt::encrypt($get_id)) }}" class="btn btn-sm btn-default btn-delete" >Delete</a>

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
                var gagal = 0;
                // for (var i = 1; i < 10; i++) {
                //     if ($('.validasi'+i)) {
                //         if($('.validasi'+i).val().length == 0){
                //             gagal +=1;
                //         }
                //     }
                // }

                if($('#id_commission').val() == 1) {
                    $("#id_commission1").css("display", "");
                }else if($('#notemembercommission').val().length == 0) {
                    $("#notemembercommission1").css("display", "");
                } else if($('#yearfrom').val().length == 0) {
                    $("#yearfrom1").css("display", "");
                } else if($('#yearto').val().length == 0) {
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





