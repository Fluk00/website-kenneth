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

                            <figure class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                <?php 
                                    $thumbnail = "";
                                    $teks = $devotional[0]->namedevotional;
                                                            // code...
                                    if ($devotional[0]->authorpicture == "") {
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
                                        echo '<img src="'.url($devotional[0]->authorpicture).'" alt="">';
                                    }
                                ?>

                            </figure>

                        </div>

                        <div class="col px-0 align-self-center">

                            <h3 class="mb-0 text-color-theme">{{ $devotional[0]->namedevotional }}</h3>

                            <p class="text-muted ">{{ $devotional[0]->datedisplay }}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted ">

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

            <div class="row h-100 mb-4">
                
                <div class="col-6 col-md-6 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input readonly type="date" value="{{ $devotional[0]->datedisplay }}" class="form-control" id="tanggal" name="tanggal">
                        <label for="names">Tanggal</label>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-6">
                    <div class="form-group form-floating">
                        <input readonly type="text" value="{{ $devotional[0]->picturelink }}" class="form-control" id="picturelink" name="picturelink">
                            <label for="fileupload">Picture Link</label>
                    </div>
                </div>
                <div class="col-12" id="card-preview">
                    <div class="card mb-4 overflow-hidden shadow-sm bg-primary text-white">
                        <div class="overlay"></div>
                        <!--
                        <div class="coverimg h-100 w-100 position-absolute opacity-5">
                        -->
                        <div id="preview-image">
                            <div class="coverimg h-100 w-100 position-absolute opacity-100" style="background-image: url('{{ url($devotional[0]->picturelink) }}')">
                                <img src="{{ url($devotional[0]->picturelink) }}" alt="">
                            </div>
                        </div>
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
                        <input readonly type="text" value="{{ $devotional[0]->namedevotional }}" class="form-control" placeholder="Thingking Out of the Box (Smart Thingking)" id="title" name="title">
                        <label for="names">Title</label>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="form-group form-floating  mb-3">
                        <input readonly type="text" class="form-control" value="{{ $devotional[0]->versecontent }}" placeholder="Now go, I will help you and speak." id="sub_title" name="sub_title">
                        <label for="names">Sub Title</label>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="form-group form-floating  mb-3">
                        <input readonly type="textarea" class="form-control" value="{{ $devotional[0]->description }}" placeholder="In a small Italian town, hundreds of years ago, a small business owner owed a large sum of money to a loan-shark" id="content" name="content">
                        <label for="content">Content</label>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="form-group form-floating  mb-3">
                        <input readonly type="text" class="form-control" value="{{ $devotional[0]->author }}" placeholder="Jhonny Depp" id="author" name="author">
                        <label for="author">Author</label>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="form-group form-floating  mb-3">
                        <input readonly type="text" class="form-control" value="{{ $devotional[0]->descriptionend1 }}" placeholder="Oh, how clumsy of me. Never mind, if you look into the bag for the one that is left, you will be able to tell which pebble I picked" id="reflection" name="reflection">
                        <label for="reflection">Reflection</label>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="form-group form-floating  mb-3">
                        <input readonly type="text" class="form-control" value="{{ $devotional[0]->descriptionend2 }}" placeholder="It’s always possible to overcome a tough situation throughout of the box thinking, and not give in to the only options you think you have to pick from" id="motivation" name="motivation">
                        <label for="motivation">Motivation</label>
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

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="@if($devotional[0]->isactivated == 1) Yes @else No @endif"  placeholder="Surname" id="surnames">

                        <label for="surnames">Is Activated</label>

                    </div>

                </div>

                

            </div>


            <div class="row h-100 ">

                <div class="col-6 mb-4">
                    <a  class="btn btn-lg btn-default w-100 mb-4 shadow" href="{{ url('devotional/edit/'.$devotional[0]->id_devotional) }}">Edit</a>

                </div>
                <div class="col-6 mb-4">
                    <button class="btn btn-lg btn-danger w-100 shadow text-white delete-data" id="devotional-{{ $devotional[0]->id_devotional }}" type="button">Delete</button>
                </div>

            </div>





        </div>

        <!-- main page content ends -->



    </main>

    @endsection