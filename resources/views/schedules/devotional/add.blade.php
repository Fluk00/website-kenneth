@extends('layouts.app')

@section('content')
<!-- Begin page -->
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
                        <h3 class="mb-0 text-color-theme" id="namedevotional-auto">Devotional Title</h3>
                        <p class="text-muted" id="tanggal-auto">Date Display</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted" id="versecontent-auto">
                    Sub Title
                </p>
            </div>
        </div>

        <!-- profile information -->
        <div class="row mb-3">
            <div class="col">
                <h6>Devotional Data</h6>
            </div>
        </div>
        <form method="post" action="{{ url('devotional/store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row h-100 mb-4">
                <div class="col-6 col-md-6 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="date" required class="form-control" value="<?php echo date("Y-m-d"); ?>" id="datedisplay" name="datedisplay">
                        <label for="names">Tanggal</label>
                        <p class="text-danger" id="datedisplay-empty" style="display: none;">
                            Please fill in this field
                        </p>
                    </div>
                </div>

                <div class="col-6 col-md-6 col-lg-4">
                    <div class="form-group form-floating">
                        <input type="text" class="form-control" id="picturelink" name="picturelink">
                        <label for="fileupload">
                            Picture Link (1<sup>st</sup> priority)
                        </label>
                        <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('picturelink').value=''">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <p class="text-danger" id="picturelink-empty" style="display: none;">
                        Please fill in this field
                    </p>
                    
                    {{-- <button onclick="tampilkanGambar()" class="btn btn-primary btn-sm">Show Picture</button> --}}
                    <button class="btn btn-lg btn-default w-100 shadow mt-2" onclick="tampilkanGambar()">Show Picture</button>
                    <div id="gambarContainer"></div>
                </div>

                <div class="col-6 col-md-6 col-lg-4">
                    <div class="form-group form-floating">
                        <input type="file" class="form-control" name="picturelinkupload" id="fupload">
                        <label for="fupload">Or Upload File (2<sup>nd</sup> priority)</label>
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

                <div class="col-12 col-md-12 col-lg-12 mt-3">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" required class="form-control" placeholder="Thingking Out of the Box (Smart Thingking)" id="namedevotional" name="namedevotional">
                        <label for="names">Title</label>
                        <p class="text-danger" id="namedevotional-empty" style="display: none;">
                            Please fill in this field
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-12 col-lg-12">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" required class="form-control" placeholder="Now go, I will help you and speak." id="versecontent" name="versecontent">
                        <label for="names">Sub Title</label>
                        <p class="text-danger" id="versecontent-empty" style="display: none;">
                            Please fill in this field
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-12 col-lg-12">
                    <div class="form-group form-floating  mb-3">
                        <input type="textarea" required class="form-control" placeholder="In a small Italian town, hundreds of years ago, a small business owner owed a large sum of money to a loan-shark" id="description" name="description">
                        <label for="description">Content</label>
                        <p class="text-danger" id="description-empty" style="display: none;">
                            Please fill in this field
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-4">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" required class="form-control" placeholder="Jhonny Depp" id="author" name="author">
                        <p class="text-danger" id="author-empty" style="display: none;">
                            Please fill in this field
                        </p>
                        <label for="author">Author Name</label>
                    </div>
                </div>

                <div class="col-6 col-md-6 col-lg-4">
                    <div class="form-group form-floating">
                        <input type="text" class="form-control" id="authorlink" name="authorlink">
                        <label for="fileupload">Author Picture Link (1<sup>st</sup> priority)</label>
                        <p class="text-danger" id="authorlink-empty" style="display: none;">
                            Please fill in this field
                        </p>
                        <button type="button" class="text-danger tooltip-btn" onclick="document.getElementById('authorlink').value=''">
                            <i class="bi bi-trash"></i>
                        </button>
                        <div id="gambarContainer"></div>
                    </div>
                    <button class="btn btn-lg btn-default w-100 mt-2 shadow" onclick="tampilkanGambar()">Show Picture</button>
                </div>

                <div class="col-6 col-md-6 col-lg-4">
                    <div class="form-group form-floating">
                        <input type="file" class="form-control" name="authorlinkupload" id="upload-author">
                        <label for="fileupload">Or Upload File (2<sup>nd</sup> priority)</label>
                        <!-- <p class="text-danger" id="picturelink1" style="display: none;">Please fill in this field</p> -->
                    </div>
                </div>

                <div class="col-12 col-md-12 col-lg-2">
                    <div class="form-group form-floating  mb-3">
                        <img src="" style="height: 70px;" id="preview-author">
                        <!-- <label for="author">Munculkan fotonya di sini</label> -->
                        <p class="text-danger" id="author1" style="display: none;">Munculkan fotonya di sini</p>
                    </div>
                </div>

                <div class="col-12 col-md-12 col-lg-12 mt-3">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" required class="form-control" placeholder="Oh, how clumsy of me. Never mind, if you look into the bag for the one that is left, you will be able to tell which pebble I picked" id="descriptionend1" name="descriptionend1">
                        <label for="descriptionend1">Reflection</label>
                        <p class="text-danger" id="descriptionend1-empty" style="display: none;">
                            Please fill in this field
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" required class="form-control" placeholder="It’s always possible to overcome a tough situation throughout of the box thinking, and not give in to the only options you think you have to pick from" id="descriptionend2" name="descriptionend2">
                        <label for="descriptionend2">Motivation</label>
                        <p class="text-danger" id="descriptionend2-empty" style="display: none;">
                            Please fill in this field
                        </p>
                    </div>
                </div>

            </div>


            <div class="row h-100 ">
                <div class="col-md-6 mb-1">
                    <button class="btn btn-lg btn-default w-100 shadow" type="button" onclick="return save()">Save</button>
                </div>
                <div class="col-md-6 mb-1">
                    <button class="btn btn-lg btn-danger w-100 shadow text-white" type="reset">Batal</button>
                </div>
            </div>

            <div class="position-fixed bottom-0 start-50 translate-middle-x  z-index-10" id="konfirmasi">
                <div class="toast toast-save mb-3 fade hide" role="alert" aria-live="assertive" aria-atomic="true" id="toastSimpan" data-bs-animation="true">
                    <div class="toast-header">
                        <img src="{{ asset('assets/img/logo_inch.png') }}" width="20px" class="rounded me-2" alt="...">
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
                            </div>
                        </div>
                    </div>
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

        if (! $('#descriptionend1').val()) {
            $('#descriptionend1-empty').css('display', '');
            isInvalid = true;
        } else {
            $('#descriptionend1-empty').css('display', 'none');
        }

        if (! $('#descriptionend2').val()) {
            $('#descriptionend2-empty').css('display', '');
            isInvalid = true;
        } else {
            $('#descriptionend2-empty').css('display', 'none');
        }

        if (!isInvalid) {
            $('.toast-save').toast('show');
            $(".btn-save").show();
            $(".save").show();
            $(".btn-delete").hide();
            $(".delete").hide();
        }
    }
</script>

<script type="text/javascript">
    $("#namedevotional").keyup(function() {
        $('#namedevotional-auto').html(this.value);
    })
    $("#versecontent").keyup(function() {
        $('#versecontent-auto').html(this.value);
    })
    $("#datedisplay").change(function() {
        $('#tanggal-auto').html(this.value);
    })

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-image').html('<div class="coverimg h-100 w-100 position-absolute opacity-100" style="background-image: url("' + e.target.result + '");"><img src="' + e.target.result + '" alt=""></div>');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#fupload").change(function() {
        readURL(this);
        $('#card-preview').show();
    });

    function readURLAuthor(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-author').attr('src', e.target.result);
                $('#author-auto').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#upload-author").change(function() {
        readURLAuthor(this);
        // $('#card-preview').show();
    });
</script>

<script>
    function tampilkanGambar() {
        var url = document.getElementById("picturelink").value;

        // Membuat elemen gambar
        var img = document.createElement("img");
        img.src = url;
        img.alt = "Gambar";

        // Menghapus gambar sebelumnya (jika ada)
        var previousImage = document.getElementById("gambarPriority");
        if (previousImage) {
            previousImage.remove();
        }

        // Menambahkan gambar ke dalam div dengan id "gambarContainer"
        var container = document.getElementById("gambarContainer");
        container.appendChild(img);
        img.id = "gambarPriority";
    }
</script>

<script>
    function tampilkanGambar1() {
        var url = document.getElementById("authorlink").value;

        // Membuat elemen gambar
        var img = document.createElement("img");
        img.src = url;
        img.alt = "Gambar";

        // Menghapus gambar sebelumnya (jika ada)
        var previousImage = document.getElementById("gambarAuthor");
        if (previousImage) {
            previousImage.remove();
        }

        // Menambahkan gambar ke dalam div dengan id "gambarContainer"
        var container = document.getElementById("gambarContainer");
        container.appendChild(img);
        img.id = "gambarAuthor";
    }
</script>
@endsection