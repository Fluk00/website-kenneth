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

                    <h5>church</h5>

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
                                    $teks = $church[0]->namechurch;
                                    if ($church[0]->thumbnail == "") {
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
                                        echo '<img src="'.url($church[0]->thumbnail).'" alt="">';
                                    }
                                ?>

                            </figure>

                        </div>

                        <div class="col px-0 align-self-center">

                            <h3 class="mb-0 text-color-theme">{{ $church[0]->namechurch }}</h3>

                            <p class="text-muted ">LU : {{ $church[0]->updateddate }}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted ">

                        {{ $church[0]->notechurch }}

                    </p>

                </div>

            </div>



            <!-- profile information -->

            <div class="row mb-3">

                <div class="col">

                    <h6>Basic Information</h6>

                </div>

            </div>
            <form method="POST" action="{{ url('church/update')}}">
                @csrf

            <div class="row h-100 mb-4">

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-floating mb-3">

                        <select class="form-control" required name="id_city">
                            @foreach($city as $item)

                            <option value="{{ $item->id_city }}" <?php if($item->id_city == $church[0]->id_city){ echo "selected"; } ?>>{{ $item->namecity}}</option>

                            @endforeach

                        </select>

                        <label for="country">church</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-floating mb-3">

                        <input type="text" class="form-control" value="{{ $church[0]->namechurch }}" required name="namechurch"  placeholder="Surname" id="surnames">

                        <label for="country">Church Name</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <textarea required name="address" class="form-control">{{$church[0]->address}}</textarea>

                        <!-- <input type="text" class="form-control" value="{{ $church[0]->notechurch }}" required name="notechurch" placeholder="Name" id="names"> -->

                        <label for="names">Address Church</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="number" class="form-control" value="{{ $church[0]->phone1 }}" required name="phone1"  placeholder="Surname" id="surnames">

                        <label for="surnames">Phone 1</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="number" class="form-control" value="{{ $church[0]->phone2 }}" required name="phone2"  placeholder="Surname" id="surnames">

                        <label for="surnames">Phone 2</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $church[0]->email }}" required name="email"  placeholder="Surname" id="surnames">

                        <label for="surnames">Email</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $church[0]->website }}" required name="website"  placeholder="Surname" id="surnames">

                        <label for="surnames">Website</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $church[0]->contactpersonhp }}" required name="contactpersonhp"  placeholder="Surname" id="surnames">

                        <label for="surnames">Contact HP</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $church[0]->contactpersonname }}" required name="contactpersonname"  placeholder="Surname" id="surnames">

                        <label for="surnames">Contact Name</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $church[0]->pastorname }}" required name="pastorname"  placeholder="Surname" id="surnames">

                        <label for="surnames">Pastor Name</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $church[0]->pastorhp }}" required name="pastorhp"  placeholder="Surname" id="surnames">

                        <label for="surnames">Pastor Name</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $church[0]->latitude }}" required name="latitude"  placeholder="Surname" id="surnames">

                        <label for="surnames">Latitude</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $church[0]->longitude }}" required name="longitude"  placeholder="Surname" id="surnames">

                        <label for="surnames">Logtitude</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" value="{{ $church[0]->image }}" required name="image"  placeholder="Surname" id="surnames">

                        <label for="surnames">Image</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <textarea class="form-control h-auto" placeholder="Note church" id="confirmpassword" required name="notechurch">{{$church[0]->notechurch}}</textarea>
                        <label for="confirmpassword">Note church</label>

                    </div>

                </div>

            </div>
            <input type="hidden" required name="id" value="{{ $church[0]->id_church }}">


            <!-- add edit address form -->

            <div class="row mb-3">

                <div class="col">

                    <h6>Track Changes</h6>

                </div>

            </div>

            <div class="row">

                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" readonly class="form-control" value="{{ $church[0]->createdby }}" required name="createdby"  placeholder="Surname" id="surnames">

                        <label for="surnames">Created By</label>

                    </div>

                </div>

                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" readonly class="form-control" value="{{ $church[0]->createddate }}" required name="createddate"  placeholder="Surname" id="surnames">

                        <label for="surnames">Created Date</label>

                    </div>

                </div>

                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" readonly class="form-control" value="{{ $church[0]->isused }}" required name="isused"  placeholder="Surname" id="surnames">

                        <label for="surnames">Is Used</label>

                    </div>

                </div>

                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" readonly class="form-control" value="{{ $church[0]->updatedby }}" required name="updatedby"  placeholder="Surname" id="surnames">

                        <label for="surnames">Updated By</label>

                    </div>

                </div>
                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" readonly class="form-control" value="{{ $church[0]->updateddate }}" required name="updateddate"  placeholder="Surname" id="surnames">

                        <label for="surnames">Updated Date</label>

                    </div>

                </div>


                <div class="col-12 col-md-4 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <!-- <input type="text" readonly class="form-control" value="{{ $church[0]->isactivated }}" required name="isactivated"  placeholder="Surname" id="surnames"> -->
                        <!-- <p for="surnames">Is Activated</p> -->
                        <div class="card shadow-sm mb-4">
                            <ul class="list-group list-group-flush bg-none">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-auto pr-0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" id="isactivated" name="isactivated" onclick="cek()" type="checkbox" id="settingscheck2" @if($church[0]->isactivated == '1') checked @endif>
                                                <label class="form-check-label" for="settingscheck2">
                                                    <h6 class="mb-1">Is Activated </h6>
                                                </label>
                                            </div>
                                        </div> 
                                        <!-- <div class="col ps-0">
                                            <h6 class="mb-1">Is Activated </h6>
                                            <p class="text-muted small"><br> </p>
                                        </div> -->
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <!-- <p><input class="radio-control" type="radio" @if($church[0]->isactivated == 'Yes') checked @endif required name="isactivated" value="Yes"> &nbsp;Yes</p>
                        <p><input class="radio-control" type="radio" @if($church[0]->isactivated == 'No') checked @endif required name="isactivated" value="No"> &nbsp;No</p> -->
                        <!-- <input type="radio" class="btn-check mb-2" required name="color-scheme" id="btn-color-blue" data-title="">
                        <label class="btn bg-blue shadow-sm avatar avatar-44 p-0 mb-3 me-2 text-white" for="btn-color-blue">Yes</label>

                        <input type="radio" class="btn-check mb-2" required name="color-scheme" id="btn-color-indigo" data-title="theme-indigo">
                        <label class="btn bg-indigo shadow-sm avatar avatar-44 p-0 mb-3 me-2 text-white" for="btn-color-indigo">No</label> -->
                        <!-- <select class="form-control" required name="isactivated"> 
                            <option value="Yes" @if($church[0]->isactivated == 'Yes') seleccted @endif>Yes</option>
                            <option value="No" @if($church[0]->isactivated == 'No') seleccted @endif>No</option>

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
                                <a href="{{ url('church/delete/'.$church[0]->id_church) }}" class="btn btn-sm btn-default btn-delete" >Delete</a>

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


