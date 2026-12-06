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

                    <h5>Devotional</h5>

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
                                <img src="{{ Auth::guard('admin')->user()->photomember }}" id="author-auto" alt="">
                            </figure>
                        </div>
                        <div class="col px-0 align-self-center">
                            <h3 class="mb-0 text-color-theme" id="namedevotional-auto">{{ $devotional[0]->namedevotional }}</h3>
                            <p class="text-muted" id="tanggal-auto">{{ $devotional[0]->datedisplay }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted" id="versecontent-auto">
                        {{ $devotional[0]->versecontent }}
                    </p>
                </div>
            </div>



            <!-- profile information -->

            <div class="row mb-3">

                <div class="col">

                    <h6>Basic Information</h6>

                </div>

            </div>
            <form method="POST" action="{{ url('devotional/update')}}" enctype="multipart/form-data">
                @csrf

            <div class="row h-100 mb-4">
                    <div class="col-6 col-md-6 col-lg-4">
                        <div class="form-group form-floating  mb-3">
                            <input type="date" class="form-control" value="{{ $devotional[0]->datedisplay }}" id="datedisplay" name="datedisplay">
                            <label for="names">Tanggal</label>
                            <p class="text-danger" id="datedisplay-empty" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6 col-lg-4">
                        <div class="form-group form-floating">
                            <input type="text" class="form-control" value="{{ $devotional[0]->picturelink }}" id="picturelink" name="picturelink">
                            <label for="fileupload">Picture Link</label>
                            <p class="text-danger" id="picturelink-empty" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6 col-lg-4">
                        <div class="form-group form-floating">
                            <input type="file" class="form-control" name="picturelinkupload" id="fupload">
                            <label for="fupload">Or Upload File</label>
                        </div>
                    </div>
                    
                    <div class="col-12" id="card-preview" style="display:none;">
                        <div class="card mb-4 overflow-hidden shadow-sm bg-primary text-white">
                            <div class="overlay"></div>
                            <!--
                            <div class="coverimg h-100 w-100 position-absolute opacity-5">
                            -->
                            <div id="preview-image"></div>
                            <div class="card-body">
                                <div class="row mb-5">
                                    <div class="col align-self-center">
                                        <span class="tag">PREVIEW IMAGE</span>
                                    </div>
                                </div>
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

                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" value="{{ $devotional[0]->namedevotional }}" placeholder="Thingking Out of the Box (Smart Thingking)" id="namedevotional" name="namedevotional">
                            <label for="names">Title</label>
                            <p class="text-danger" id="namedevotional-empty" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>

                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" value="{{ $devotional[0]->versecontent }}" placeholder="Now go, I will help you and speak." id="versecontent" name="versecontent">
                            <label for="names">Sub Title</label>
                            <p class="text-danger" id="versecontent-empty" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>

                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="form-group form-floating  mb-3">
                            <input type="textarea" class="form-control" value="{{ $devotional[0]->description }}" placeholder="In a small Italian town, hundreds of years ago, a small business owner owed a large sum of money to a loan-shark" id="description" name="description">
                            <label for="description">Content</label>
                            <p class="text-danger" id="description-empty" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>

                    <div class="col-12 col-md-12 col-lg-3">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" value="{{ $devotional[0]->author }}" placeholder="Jhonny Depp" id="author" name="author">
                            <label for="author">Author </label>
                            <p class="text-danger" id="author-empty" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>

                     <div class="col-12 col-md-12 col-lg-3">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" placeholder="Jhonny Depp" id="authorlink" name="authorlink">
                            <label for="author">Author Picture Link</label>
                            <p class="text-danger" id="authorlink-empty" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="form-group form-floating">
                            <input type="file" class="form-control" name="authorlinkupload" id="upload-author">
                            <label for="fileupload">Or Upload File</label>
                        </div>
                    </div>

                    <div class="col-12 col-md-12 col-lg-3">
                        <div class="form-group form-floating  mb-3">
                            <img src="https://integrated.church/develop/v2/integrated/assets/img/member/user5.jpg" style="height: 70px;" id="preview-author">
                        </div>
                    </div>

                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" value="{{ $devotional[0]->descriptionend1 }}" placeholder="Oh, how clumsy of me. Never mind, if you look into the bag for the one that is left, you will be able to tell which pebble I picked" id="descriptionend1" name="descriptionend1">
                            <label for="descriptionend1">Reflection</label>
                            <p class="text-danger" id="descriptionend1-empty" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>

                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="form-group form-floating  mb-3">
                            <input type="text" class="form-control" value="{{ $devotional[0]->descriptionend2 }}" placeholder="It’s always possible to overcome a tough situation throughout of the box thinking, and not give in to the only options you think you have to pick from" id="descriptionend2" name="descriptionend2">
                            <label for="descriptionend2">Motivation</label>
                            <p class="text-danger" id="descriptionend2-empty" style="display: none;">Please fill in this field</p>
                        </div>
                    </div>
                    
                </div>

            <input type="hidden" required name="id_devotional" value="{{ $devotional[0]->id_devotional }}">
            <!-- add edit address form -->
            <div class="row mb-3">
                <div class="col">
                    <h6>Track Changes</h6>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly value="{{ $devotional[0]->createdby }}"  placeholder="Surname" id="surnames">
                        <label for="surnames">Created By</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly value="{{ $devotional[0]->createddate }}"  placeholder="Surname" id="surnames">
                        <label for="surnames">Created Date</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly value="@if($devotional[0]->isused == 1) Yes @else No @endif"  placeholder="Surname" id="surnames">
                        <label for="surnames">Is Used</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly value="{{ $devotional[0]->updatedby }}"  placeholder="Surname" id="surnames">
                        <label for="surnames">Updated By</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" readonly value="{{ $devotional[0]->updateddate }}"  placeholder="Surname" id="surnames">
                        <label for="surnames">Updated Date</label>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <ul class="list-group list-group-flush bg-none">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-auto pr-0">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" id="isactivated"  value="1" name="isactivated" onclick="cek()" type="checkbox" id="settingscheck2" @if($devotional[0]->isactivated == '1') checked @endif>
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

            <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                <div class="toast toast-save mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
                    <div class="toast-header">
                        <img src="{{ asset('assets/img/logo_inch.png') }}" width="20px"  class="rounded me-2" alt="...">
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
                                <a href="{{ url('devotional/delete/'.$devotional[0]->id_devotional) }}" class="btn btn-sm btn-default btn-delete" >Delete</a>
                            </div>
                        </div>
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
            function save() {
                let isInvalid = false;

                if (! $('#datedisplay').val()) {
                    $('#datedisplay-empty').css('display', '');
                    isInvalid = true;
                } else {
                    $('#datedisplay-empty').css('display', 'none');
                }

                if (! $('#picturelink').val()) {
                    $('#picturelink-empty').css('display', '');
                    isInvalid = true;
                } else {
                    $('#picturelink-empty').css('display', 'none');
                }

                if (! $('#namedevotional').val()) {
                    $('#namedevotional-empty').css('display', '');
                    isInvalid = true;
                } else {
                    $('#namedevotional-empty').css('display', 'none');
                }

                if (! $('#versecontent').val()) {
                    $('#versecontent-empty').css('display', '');
                    isInvalid = true;
                } else {
                    $('#versecontent-empty').css('display', 'none');
                }

                if (! $('#description').val()) {
                    $('#description-empty').css('display', '');
                    isInvalid = true;
                } else {
                    $('#description-empty').css('display', 'none');
                }

                if (! $('#author').val()) {
                    $('#author-empty').css('display', '');
                    isInvalid = true;
                } else {
                    $('#author-empty').css('display', 'none');
                }

                if (! $('#authorlink').val()) {
                    $('#authorlink-empty').css('display', '');
                    isInvalid = true;
                } else {
                    $('#authorlink-empty').css('display', 'none');
                }

                if (!isInvalid) {
                    $('.toast-save').toast('show');
                    $(".btn-save").show();
                    $(".save").show();
                    $(".btn-delete").hide();
                    $(".delete").hide();
                }
            }

            function hapus() {
                $('.toast-save').toast('show');
                $(".btn-save").hide();
                $(".save").hide();
                $(".btn-delete").show();
                $(".delete").show();
            }
        </script>

        <script type="text/javascript">
            $("#namedevotional").keyup(function(){
                $('#namedevotional-auto').html(this.value);
            })
            $("#versecontent").keyup(function(){
                $('#versecontent-auto').html(this.value);
            })
            $("#datedisplay").change(function(){
                $('#tanggal-auto').html(this.value);
            })
            function readURL(input){
                if(input.files && input.files[0]){
                    var reader = new FileReader();
                    reader.onload = function(e){
                        $('#preview-image').html('<div class="coverimg h-100 w-100 position-absolute opacity-100" style="background-image: url("'+e.target.result+'");"><img src="'+e.target.result+'" alt=""></div>');
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
            $("#fupload").change(function(){
                readURL(this);
                $('#card-preview').show();
            });

            function readURLAuthor(input){
                if(input.files && input.files[0]){
                    var reader = new FileReader();
                    reader.onload = function(e){
                        $('#preview-author').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
            $("#upload-author").change(function(){
                readURLAuthor(this);
                // $('#card-preview').show();
            });
        </script>

    @endsection


