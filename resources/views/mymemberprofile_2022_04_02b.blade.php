@extends('layouts.app')

@section('head')
    <script>
        // $(document).ready(function(){
        // function simpan(){
        //         // Create toast instance
        //         // confirm('Yakin');
        //         // return false;
        //         // // $(document).ready(function(){
        //             $(".toast-save-data").toast();
        //         //     $("#simpanData").on("click", function(){
        //         //         return true;
        //         //     });
        //         // });
        //     // return false;
        // }
        // });

        function saveeducation(){
            // console.log('ok')
            if($('#nameuniversity').val().length == 0) {
                $("#nameuniversity1").css("display", "");
            } else if($('#yearfrom').val().length == 0) {
                $("#yearfrom1").css("display", "");
            }else if($('#yearto').val().length == 0) {
                $("#yearto1").css("display", "");
            }else{
                $('.toast-save-education').toast('show');
                $(".save").show();
            }
        }

        function saveoccupation(){
            console.log($('#yearfromoccup').val().length)
            if($('#namecompany').val().length == 0) {
                $("#namecompany1").css("display", "");
            } else if($('#yearfromoccup').val().length == 0) { 
                $("#yearfromoccup1").css("display", "");
            }else if($('#yeartooccup').val().length == 0) {
                $("#yeartooccup1").css("display", "");
            }else if($('#noteoccupation').val().length == 0) {
                $("#noteoccupation1").css("display", "");
            }else{
                $('.toast-save-occupation').toast('show');
                $(".save").show();
            }
        }

        function saveministry(){
            // console.log('ok')
            if($('#notememberministry').val().length == 0) {
                $("#notememberministry1").css("display", "");
            } else if($('#dateinministry').val().length == 0) {
                $("#dateinministry1").css("display", "");
            }else if($('#dateoutministry').val().length == 0) {
                $("#dateoutministry1").css("display", "");
            }else{
                $('.toast-save-ministry').toast('show');
                $(".save").show();
            }
        }

        function savecommission(){
            // console.log('ok')
            if($('#notemembercommission').val().length == 0) {
                $("#notemembercommission1").css("display", "");
            } else if($('#yearfromcommission').val().length == 0) {
                $("#yearfromcommission1").css("display", "");
            } else if($('#yeartocommission').val().length == 0) {
                $("#yeartocommission1").css("display", "");
            }else{
                $('.toast-save-commission').toast('show');
                $(".save").show();
            }
        }

        function saveexpertise(){
            // console.log('ok')
            if($('#noteexpertise').val().length == 0) {
                $("#noteexpertise1").css("display", "");
            } else{
                $('.toast-save-expertise').toast('show');
                $(".save").show();
            }
        }


    </script>

@endsection

@section('content')

<!-- Begin page -->
<main class="h-100">

    <!-- Header -->
    <header class="header position-fixed">
        <div class="row">
            <div class="col-auto">
                <a href="javascript:void(0)" target="_self" class="btn btn-light btn-44 menu-btn">
                    <i class="bi bi-list"></i>
                </a>
            </div>
            <div class="col align-self-center text-center">
                <div class="logo-small">
                    <img src="assets/img/logo_inch.png" alt="">
                        <h5 style="font-family: 'Roboto';font-weight: normal;"><b>in</b>Charge</h5>
                </div>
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
    <div class="main-container container pt-0">
        <!-- user information -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="row">
                    <div class="col-auto">
                        <figure class="avatar avatar-60 rounded-10">
                            <img src="{{ $profile[0]->photomember }}" alt="">
                        </figure>
                    </div>
                    <div class="col align-self-center">
                        <h3 class="col px-0 align-self-center text-color-theme">{{ $profile[0]->namemember }}</h3>
                        <p class="text-muted ">{{ $profile[0]->phone1 }} {{ $profile[0]->email }}</p>
                    </div>
                </div>
            </div>
            <div class="card-body" id="pageself">
                <p class="text-muted mb-3">
                   {{ $profile[0]->selfdescription }}
                </p>
                <div class="row">
                    <div class="col d-grid">
                        <a href="{{ url('amember/self_desc') }}" class="btn btn-default btn-lg shadow-sm">SEND WA</a>
                    </div>
                    
                    <div class="col d-grid">
                        <a href="chat.html" class="btn btn-light btn-lg shadow-sm">EMAIL</a>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- followers and connections -->
        <!-- 
        <div class="row mb-4 text-center py-4 bg-theme-light">
            <div class="col">
                <h6 class="mb-0">+254</h6>
                <p class="text-muted small">Followers</p>
            </div>
            <div class="col">
                <h6 class="mb-0">+124</h6>
                <p class="text-muted small">Connections</p>
            </div>
            <div class="col">
                <h6 class="mb-0">+1456</h6>
                <p class="text-muted small">Friends</p>
            </div>
        </div>
        -->

        <!-- summary -->
        <!--
        <div class="row mb-3">
            <div class="col-6 col-md-4">
                <div class="card shadow-sm mb-2">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-auto px-0">
                                <div class="avatar avatar-40 bg-warning text-white shadow-sm rounded-10-end">
                                    <i class="bi bi-star"></i>
                                </div>
                            </div>
                            <div class="col">
                                <p class="text-muted size-12 mb-0">Attending Events</p>
                                <p>48546 pts</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card shadow-sm mb-2">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-auto px-0">
                                <div class="avatar avatar-40 bg-success text-white shadow-sm rounded-10-end">
                                    <i class="bi bi-cash-stack"></i>
                                </div>
                            </div>
                            <div class="col">
                                <p class="text-muted size-12 mb-0">Cashback</p>
                                <p>15 USD</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        -->

        <!-- Membership  -->
        <div class="row mb-3" id="pagemember">
            <div class="col">
                <h6>Membership Info</h6>
            </div>
        </div>
    
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                 
                    <div class="card-body">
                        <!--
                        <figure class="w-100">
                            <img src="assets/img/map%402x.png" class="mw-100" alt="">
                        </figure>
                        <div class="row">
                            <div class="col">
                                <h6 class="mb-1">50 minuts</h6>
                                <p class="text-muted small">34 kilometers away</p>
                            </div>
                            <div class="col-auto align-self-center">
                                <button class="btn btn-link p-0">
                                    <i class="bi bi-arrow-up-right-circle fs-2"></i>
                                </button>
                            </div>
                        </div>
                        -->
                        
                        <div class="row" style="display:none;">
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group form-floating  mb-3">
                                    <input readonly type="email" class="form-control" name="email" value="{{ $profile[0]->addressgoogle }}" placeholder="Email" id="names">
                                    <label for="names">Google Address</label>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group form-floating  mb-3">
                                    <input readonly type="email" class="form-control" name="email" value="{{ $profile[0]->latitude }}" placeholder="Email" id="names">
                                    <label for="names">Google Latititude</label>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group form-floating  mb-3">
                                    <input readonly type="email" class="form-control" name="email" value="{{ $profile[0]->longitude }}" placeholder="Email" id="names">
                                    <label for="names">Google Longitude</label>
                                </div>
                            </div>
                            
                        </div>
                        
                        
                        
                        <div class="row">
                            
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group form-floating  mb-3">
                                    <h6 class="mb-1">Full Name / Nick / Gender</h6>
                                    <p class="text-muted small">{{ $profile[0]->namemember }} / {{ $profile[0]->nickname }} / {{ $profile[0]->namegender }}</p>
                                </div>
                            </div>
                            
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group form-floating  mb-3">
                                    <h6 class="mb-1">Type / Nr. Memberhip / Nr. Reg</h6>
                                    <p class="text-muted small">{{ $profile[0]->typemember }} / {{ $profile[0]->numbermember }} / {{ $profile[0]->numberregistermember }}</p>
                                </div>
                            </div>
                            
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group form-floating  mb-3">
                                    <h6 class="mb-1">Blood Type / Agree as Blood Donor</h6>
                                    <p class="text-muted small">{{ $profile[0]->nameblood }} / {{ ($profile[0]->isallowasblooddonor) ? 'YES' : 'No' }}</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group form-floating  mb-3">
                                    <h6 class="mb-1">Phone1 enabled WA</h6>
                                    <p class="text-muted small">{{ $profile[0]->phone1 }}</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group form-floating  mb-3">
                                    <h6 class="mb-1">Email</h6>
                                    <p class="text-muted small">{{ $profile[0]->email }}</p>
                                </div>
                            </div>
                            
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group form-floating  mb-3">
                                    <h6 class="mb-1">Home Address / ZIP Code</h6>
                                    <p class="text-muted small">{{ $profile[0]->address }} / Kode Pos: {{ $profile[0]->zipcode }}</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group form-floating  mb-3">
                                    <h6 class="mb-1">City / Province / Country</h6>
                                    <p class="text-muted small">{{ $profile[0]->namecityaddress }} / {{ $profile[0]->nameprovinceaddress }} / {{ $profile[0]->nameprovinceaddress }}</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group form-floating  mb-3">
                                    <h6 class="mb-1">Remark to Reach Location</h6>
                                    <p class="text-muted small">{{ $profile[0]->addressremark }}"</p>
                                </div>
                            </div>
                            
                        </div>
                        
                        <hr>
                        
                        <h6 class="mb-1">Expertise</h6>
                        
                        <div class="row h-100 mb-4">
                            @foreach($expertise as $item)
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group form-floating  mb-3">
                                    <input readonly type="text" class="form-control" value="{{ $item->nameexpertise }} / {{ $item->noteexpertise }}" name="facebook" placeholder="Facebook" id="names">
                                    <label for="names">Expertise Name / Remarks</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                    </div>
                   
                    
                   

                   
            
                </div>
                
                
            </div>
        </div>
        
        
        
        <!-- Commission  -->
             <div class="row mb-3" id="pagecommission">
            <div class="col">
                <h6>Commission</h6>
            </div>
            <div class="col-auto bg-default"> 
                <!--
                <a onclick="document.getElementById('commissionTambah').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                -->
                <!-- <a href="#" class="small">Add New</a> -->
            </div>
        </div>
        <div class="card card-body mb-3 card-add" id="commissionTambah" style="display: none;">
            <form method="post" action="{{ url('amember/commission/add') }}">
                @csrf
            <div class="row h-100 mb-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <select class="form-control" name="id_commission" required>
                            @foreach($listcommission as $item)
                            <option value="{{ $item->id_commission }}">{{ $item->namecommission }}</option>
                            @endforeach
                        </select>
                        <label for="names">Commission Name</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-8">
                    <div class="form-group form-floating  mb-3">
                        <input required type="text" class="form-control" name="notemembercommission" placeholder="Twitter" id="notemembercommission">
                        <label for="names">Remark</label>
                        <p class="text-danger" id="notemembercommission1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input required type="text" class="form-control" name="yearfrom" placeholder="Instagram" id="yearfromcommission">
                        <label for="names">From Date</label>
                        <p class="text-danger" id="yearfromcommission1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input required type="text" class="form-control" name="yearto" placeholder="Tik tok" id="yeartocommission">
                        <label for="names">To Date</label>
                        <p class="text-danger" id="yeartocommission1" style="display: none;">Please fill in this field</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <ul class="list-group list-group-flush bg-none">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-auto pr-0">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" name="iscurrentlyhere" value="1" type="checkbox" id="isactivated" >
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
             
                <div class="card-body col-12 col-md-12 col-lg-12">
                    <div class="row">
                        <div class="col d-grid">
                            <button onclick="savecommission()" class="btn btn-lg btn-default w-100 shadow" type="button">Save</button>
                        </div>
                        <div class="col d-grid">
                            <a class="btn btn-danger btn-lg shadow-sm text-white" type="reset" onclick="document.getElementById('commissionTambah').style.display = 'none'">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">

                <div class="toast toast-save-commission mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan"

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

                            <div class="col-auto align-self-center ps-0">

                                <button class="btn btn-sm btn-default btn-save" type="submit">Save</button>

                            </div>

                        </div>

                    </div>

                </div>

                

            </div>
            </form>
        </div>
        @foreach($commission as $item)

        
        <div class="row h-100 mb-4">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                    <input readonly type="text" class="form-control" name="" value="{{ $item->namecommission }}" placeholder="Facebook" id="names">
                    <label for="names">Commission Name</label>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                    <input readonly type="text" class="form-control" name="" value="{{ $item->yearfrom }}" placeholder="Instagram" id="names">
                    <label for="names">Year From</label>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                    <input readonly type="text" class="form-control" name="" value="{{ $item->yearto }}" placeholder="Tik tok" id="names">
                    <label for="names">Year To</label>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-8">
                <div class="form-group form-floating  mb-3">
                    <input readonly type="text" class="form-control" name="" value="{{ $item->notemembercommission }}" placeholder="Twitter" id="names">
                    <label for="names">Remark</label>
                </div>
            </div>
             <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                    <input readonly type="text" class="form-control" name="" value="{{ ($item->iscurrentlyhere) ? 'YES' : 'No' }}" placeholder="Tik tok" id="names">
                    <label for="names">Is Currently Here</label>
                </div>
            </div>
         

        </div>
        @endforeach
        
         <!-- Ministry  -->
        <div class="row mb-3" id="pageministry">
            <div class="col">
                <h6>Ministry</h6>
            </div>
            <div class="col-auto bg-default"> 
                <!--
                <a onclick="document.getElementById('ministryTambah').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                -->
                <!-- <a href="#" class="small">Add New</a> -->
            </div>
        </div>

        <div class="card card-body mb-3 card-add" id="ministryTambah" style="display: none;">
            <form method="post" action="{{ url('amember/ministry/add') }}">
                @csrf
                <div class="row h-100 mb-4">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group form-floating  mb-3">
                            <select class="form-control" name="id_ministry" required>
                                @foreach($listministry as $item)
                                <option value="{{ $item->id_ministry }}">{{ $item->nameministry }}</option>
                                @endforeach
                            </select>
                            <label for="names">Ministry Name</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-8">
                        <div class="form-group form-floating  mb-3">
                            <input required type="text" class="form-control" name="notememberministry" placeholder="Twitter" id="notememberministry">
                            <label for="names">Remark</label>
                            <p class="text-danger" id="notememberministry1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group form-floating  mb-3">
                            <input required type="text" class="form-control" name="datein" placeholder="Instagram" id="dateinministry">
                            <label for="names">From Date</label>
                            <p class="text-danger" id="dateinministry1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group form-floating  mb-3">
                            <input required type="text" class="form-control" name="dateout" placeholder="Tik tok" id="dateoutministry">
                            <label for="names">To Date</label>
                            <p class="text-danger" id="dateoutministry1" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-sm mb-4">
                            <ul class="list-group list-group-flush bg-none">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-auto pr-0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" name="iscurrentlyhere" value="1" type="checkbox" id="iscurrentlyhere" >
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
                 
                    <div class="card-body col-12 col-md-12 col-lg-12">
                        <div class="row">
                            <div class="col d-grid">
                                <button onclick="saveministry()" class="btn btn-lg btn-default w-100 shadow" type="button">Save</button>
                            </div>
                            <div class="col d-grid">
                                <a class="btn btn-danger btn-lg shadow-sm text-white" type="reset" onclick="document.getElementById('ministryTambah').style.display = 'none'">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">

                    <div class="toast toast-save-ministry mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan"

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

                                <div class="col-auto align-self-center ps-0">

                                    <button class="btn btn-sm btn-default btn-save" type="submit">Save</button>

                                </div>

                            </div>

                        </div>

                    </div>

                    

                </div>
            </form>
        </div>
        
        @foreach($ministry as $item)
        <div class="row h-100 mb-4">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                    <input readonly type="text" class="form-control" name="facebook"  value="{{ $item->nameministry }}" placeholder="Facebook" id="names">
                    <label for="names">Ministry Name</label>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                    <input readonly type="text" class="form-control" name="instagram"  value="{{ $item->datein }}" placeholder="Instagram" id="names">
                    <label for="names">Year From</label>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                    <input readonly type="text" class="form-control" name="tiktok"  value="{{ $item->dateout }}" placeholder="Tik tok" id="names">
                    <label for="names">Year To</label>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-8">
                <div class="form-group form-floating  mb-3">
                    <input readonly type="text" class="form-control" name="twitter"  value="{{ $item->notememberministry }}" placeholder="Twitter" id="names">
                    <label for="names">Remark</label>
                </div>
            </div>
            
             <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                    <input readonly type="text" class="form-control" name="tiktok"  value="{{ ($item->iscurrentlyhere) ? 'YES' : 'No' }}" placeholder="Tik tok" id="names">
                    <label for="names">Is Currently Here</label>
                </div>
            </div>
         
            
        </div>
        @endforeach

        
        
        
        
        
        

        <div class="card card-body mb-3 card-add" id="expertiseTambah" style="display: none;">
            <form method="post" action="{{ url('amember/expertise/add') }}">
                @csrf
                <div class="row h-100 mb-4">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group form-floating  mb-3">
                            <select class="form-control" name="id_expertise" required>
                                @foreach($listexpertise as $item)
                                <option value="{{ $item->id_expertise }}">{{ $item->nameexpertise }}</option>
                                @endforeach
                            </select>
                            <label for="names">Expertise Name</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-8">
                        <div class="form-group form-floating  mb-3">
                            <input required type="text" class="form-control" name="noteexpertise" placeholder="Twitter" id="noteexpertise">
                            <label for="names">Remark</label>
                        </div>
                        <p class="text-danger" id="noteexpertise1" style="display: none;">Please fill in this field</p>
                    </div>
                    
                    <div class="card-body col-12 col-md-12 col-lg-12">
                        <div class="row">
                            <div class="col d-grid">
                                <button onclick="saveexpertise()" class="btn btn-lg btn-default w-100 shadow" type="button">Save</button>
                            </div>
                            <div class="col d-grid">
                                <a class="btn btn-danger btn-lg shadow-sm text-white" type="reset" onclick="document.getElementById('expertiseTambah').style.display = 'none'">Cancel</a>
                            </div>
                        </div>
                    </div>
                
                </div>

                <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">

                    <div class="toast toast-save-expertise mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan"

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

                                <div class="col-auto align-self-center ps-0">

                                    <button class="btn btn-sm btn-default btn-save" type="submit">Save</button>

                                </div>

                            </div>

                        </div>

                    </div>

                    

                </div>


            </form>
        </div>
        
        
        
        
            
   
        <!-- Setting -->
        
        <div class="row h-100 mb-4">                        
            
            <div class="card-body col-12 col-md-12 col-lg-12">
            	<div class="row">
            		<div class="col d-grid">
            			<a href="{{ url('amember/setting') }}" class="btn btn-default btn-lg shadow-sm">CLOSE</a>
            		</div>
            	</div>
            </div>


        </div>


        
    </div>
    <!-- main page content ends -->

</main>
<!-- Page ends-->

@endsection

