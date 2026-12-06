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

                    <h5>Region</h5>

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
                                <?php 
                                    $thumbnail = "";
                                    $teks = $region[0]->nameregion;
                                    if ($region[0]->thumbnail == "") {
                                        // code...
                                        $teks = explode(",", $teks);

                                        foreach($teks as $t){
                                            $kata = substr($t,0,1);
                                            $thumbnail .= $kata." ";
                                        }
                                        if (isset($teks[0])) {
                                            echo substr($teks[0],0,1);
                                        }
                                        if (isset($teks[1])) {
                                            echo substr($teks[1],0,1);
                                        }
                                     
                                    }else{
                                        echo '<img src="'.url($region[0]->thumbnail).'" alt="">';
                                    }
                                ?>

                            </figure>

                        </div>

                        <div class="col px-0 align-self-center">

                            <h3 class="mb-0 text-color-theme">{{ $region[0]->nameregion }}</h3>

                            <p class="text-muted ">LU : {{ $region[0]->updateddate }}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted ">

                        {{ $region[0]->noteregion }}

                    </p>

                </div>

            </div>



            <!-- profile information -->

            <div class="row mb-3">

                <div class="col">

                    <h6>Basic Information</h6>

                </div>

            </div>
            <form method="POST" action="{{ url('region/update')}}">
                @csrf

            <div class="row h-100 mb-4">

                <!-- <div class="col-12 col-md-6 col-lg-6">

                    <div class="form-floating mb-3">

                        <select class="form-control" required name="id_region">
                            @foreach($selregion as $r)

                            <option value="{{ $r->id_region }}" <?php if($r->nameregion == $region[0]->nameregion){ echo "selected"; } ?>>{{ $r->nameregion}}</option>

                            @endforeach

                        </select>

                        <label for="country">Region</label>

                    </div>

                </div> -->

                <div class="col-12 col-md-6 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" required name="nameregion" value="{{ $region[0]->nameregion }}" placeholder="Name Region" id="names">

                        <label for="names">Name Region</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <!-- <input type="text" class="form-control" required name="noteregion" value="{{ $region[0]->noteregion }}" placeholder="Note region" id="names"> -->
                        <textarea class="form-control h-auto" placeholder="Note Region" id="confirmpassword" required name="noteregion">{{$region[0]->noteregion}}</textarea>
                        <label for="confirmpassword">Note Region</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-6">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" required name="prefixregion" value="{{ $region[0]->prefixregion }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Prefix region</label>

                    </div>

                </div>

                <!-- <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating mb-3">

                        <input type="text" class="form-control" value="info@maxartkiller.com"

                            placeholder="Email or Phone" id="emailphone">

                        <label for="emailphone">Email or Phone</label>

                    </div>

                </div>

                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating">

                        <input type="file" class="form-control" id="fileupload">

                        <label for="fileupload">Uplaod File</label>

                    </div>

                </div> -->

            </div>
            <input type="hidden" required name="id" value="{{ $region[0]->id_region }}">


            <!-- add edit address form -->

            <div class="row mb-3">

                <div class="col">

                    <h6>Track Changesx</h6>

                </div>

            </div>

            <div class="row">

                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $region[0]->createdby }}" readonly  placeholder="Surname" id="surnames">

                        <label for="surnames">Created By</label>

                    </div>

                </div>

                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $region[0]->createddate }}" readonly  placeholder="Surname" id="surnames">

                        <label for="surnames">Created Date</label>

                    </div>

                </div>

                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $region[0]->isused }}" readonly  placeholder="Surname" id="surnames">

                        <label for="surnames">Is Used</label>

                    </div>

                </div>

                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $region[0]->updatedby }}" readonly  placeholder="Surname" id="surnames">

                        <label for="surnames">Updated By</label>

                    </div>

                </div>
                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $region[0]->updateddate }}" readonly  placeholder="Surname" id="surnames">

                        <label for="surnames">Updated Date</label>

                    </div>

                </div>


                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <!-- <input type="text" class="form-control" value="{{ $region[0]->isactivated }}" readonly  placeholder="Surname" id="surnames"> -->
                        <!-- <p for="surnames">Is Activated</p> -->
                        <div class="card shadow-sm mb-4">
                            <ul class="list-group list-group-flush bg-none">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-auto pr-0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" id="isactivated" name="isactivated" onclick="cek()" type="checkbox" id="settingscheck2" @if($region[0]->isactivated == '1') checked @endif>
                                                <label class="form-check-label" for="settingscheck2">
                                                    <h6 class="mb-1">Is Activated </h6>
                                                </label>
                                            </div>
                                        </div> 
                                         <script>
                                            // function cek(){
                                            //     if (document.getElementById("isactivated").checked) {
                                            //         document.getElementById("aktif").style.display = 'block';
                                            //         document.getElementById("non").style.display = 'none';
                                            //     } else{
                                            //         document.getElementById("non").style.display = 'block';
                                            //         document.getElementById("aktif").style.display = 'none';
                                            //     }
                                            // }
                                        </script>
                                        <!-- <div class="col ps-0">
                                            <h6 class="mb-1">Is Activated </h6>
                                            <p class="text-muted small"><br> </p>
                                        </div> -->
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <!-- <p><input class="radio-control" type="radio" @if($region[0]->isactivated == 'Yes') checked @endif required name="isactivated" value="Yes"> &nbsp;Yes</p>
                        <p><input class="radio-control" type="radio" @if($region[0]->isactivated == 'No') checked @endif required name="isactivated" value="No"> &nbsp;No</p> -->
                        <!-- <input type="radio" class="btn-check mb-2" required name="color-scheme" id="btn-color-blue" data-title="">
                        <label class="btn bg-blue shadow-sm avatar avatar-44 p-0 mb-3 me-2 text-white" for="btn-color-blue">Yes</label>

                        <input type="radio" class="btn-check mb-2" required name="color-scheme" id="btn-color-indigo" data-title="theme-indigo">
                        <label class="btn bg-indigo shadow-sm avatar avatar-44 p-0 mb-3 me-2 text-white" for="btn-color-indigo">No</label> -->
                        <!-- <select class="form-control" required name="isactivated"> 
                            <option value="Yes" @if($region[0]->isactivated == 'Yes') seleccted @endif>Yes</option>
                            <option value="No" @if($region[0]->isactivated == 'No') seleccted @endif>No</option>

                        </select> -->

                        

                    </div>

                </div>

                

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
                                <a href="{{ url('region/delete/'.$region[0]->id_region) }}" class="btn btn-sm btn-default btn-delete" >Delete</a>

                            </div>

                        </div>

                    </div>

                </div>

                

            </div>


            <div class="row h-100 ">

                <div class="col-md-6 mb-1">
                    <!-- <button class="btn btn-lg btn-default shadow btn-block" type="submit">Save</button> -->
                    <button class="btn btn-lg btn-default w-100 shadow" type="button" onclick="return save()">Save</button>
                </div>
                <div class="col-md-6 mb-1">
                    <button class="btn btn-lg btn-danger w-100 shadow text-white" type="button" onclick="return hapus()">Delete</button>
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
                $('.toast-save').toast('show');
                $(".btn-save").show();
                $(".save").show();
                $(".btn-delete").hide();
                $(".delete").hide();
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


