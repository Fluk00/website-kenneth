@extends('layouts.app')



@section('content')

<main class="h-100 has-header">



    <!-- Header -->

    <header class="header position-fixed">

        <div class="row">

            <div class="col-auto">

                <button class="btn btn-light back-btn">

                    <i class="bi bi-arrow-left"> </i>

                </button>

            </div>

            <div class="col align-self-center text-center">

                <h5>Event Management</h5>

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
                            $teks = $news[0]->title;
                            // code...
                            if ($news[0]->thumbnail == "") {
                                // code...
                                $teks = explode(",", $teks);

                                foreach ($teks as $t) {
                                    $kata = substr($t, 0, 1);
                                    $thumbnail .= $kata . " ";
                                }
                                if (isset($teks[0])) {
                                    echo substr($teks[0], 0, 1);
                                }
                                if (isset($teks[1])) {
                                    echo substr($teks[1], 0, 1);
                                }
                            } else {
                                echo '<img src="' . url($news[0]->thumbnail) . '" alt="">';
                            }
                            ?>

                        </figure>

                    </div>

                    <div class="col px-0 align-self-center">

                        <h3 class="mb-0 text-color-theme">{{ $news[0]->title }}</h3>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <p class="text-muted ">



                </p>

            </div>

        </div>



        <!-- profile information -->

        <div class="row mb-3">

            <div class="col">

                <h6>Event Information</h6>

            </div>

        </div>

        <div class="row h-100 mb-4">

            <div class="col-12 col-md-6 col-lg-6">

                <div class="form-floating mb-3">

                    <input type="text" class="form-control" value="{{ $news[0]->title }}" placeholder="" id="title" required name="title">

                    <label for="country">Title</label>

                    <p class="text-danger" id="title1" style="display: none;">Please fill in this field</p>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-6">

                <div class="form-floating mb-3">

                    <input type="text" class="form-control" value="{{ $news[0]->content1 }}" placeholder="" id="content" required name="content">

                    <label for="country">Content</label>

                    <p class="text-danger" id="title1" style="display: none;">Please fill in this field</p>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-6">

                <div class="form-floating mb-3">

                    <input type="text" class="form-control" value="{{ $news[0]->content2 }}" placeholder="" id="content" required name="content">

                    <label for="country">Content</label>

                    <p class="text-danger" id="title1" style="display: none;">Please fill in this field</p>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-6">

                <img src="{{ $news[0]->linktarget.$news[0]->photonews }}" style="width: 200px;">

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

                        <div class="col-auto align-self-center ps-0">

                            <button class="btn btn-sm btn-default btn-save" type="submit">Save</button>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- add edit address form -->

        <div class="row mb-3">

            <div class="col">

                <h6>Track Changes</h6>

            </div>

        </div>

        <div class="row">

            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly placeholder="Surname" id="surnames">

                    <label for="surnames">Created By</label>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly placeholder="Surname" id="surnames">

                    <label for="surnames">Created Date</label>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly value="@if($news[0]->isused == 1) Yes @else No @endif" placeholder="Surname" id="surnames">

                    <label for="surnames">Is Used</label>

                </div>

            </div>

            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly placeholder="Surname" id="surnames">

                    <label for="surnames">Updated By</label>

                </div>

            </div>
            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly placeholder="Surname" id="surnames">

                    <label for="surnames">Updated Date</label>

                </div>

            </div>


            <div class="col-12 col-md-6 col-lg-4">

                <div class="form-group form-floating  mb-3">

                    <input type="text" class="form-control" readonly value="@if($news[0]->isactivated == 1) Yes @else No @endif" placeholder="Surname" id="surnames">

                    <label for="surnames">Is Activated</label>

                </div>

            </div>



        </div>


        <div class="row h-100 ">

            <div class="col-6 mb-4">
                <a class="btn btn-lg btn-default w-100 mb-4 shadow" href="{{ url('news/edit/'.$news[0]->id_news) }}">Edit</a>

            </div>
            <div class="col-6 mb-4">
                <button class="btn btn-lg btn-danger w-100 shadow text-white delete-data" id="news-{{ $news[0]->id_news }}" type="button">Delete</button>
            </div>

        </div>





    </div>

    <!-- main page content ends -->



</main>

@endsection