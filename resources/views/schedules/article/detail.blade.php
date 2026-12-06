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

                    <h5>Article</h5>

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
                                    $teks = $article[0]->namearticle;
                                                            // code...
                                    if ($article[0]->thumbnail == "") {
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
                                        echo '<img src="'.url($article[0]->thumbnail).'" alt="">';
                                    }
                                ?>

                            </figure>

                        </div>

                        <div class="col px-0 align-self-center">

                            <h3 class="mb-0 text-color-theme">{{ $article[0]->namearticle }}</h3>

                            <p class="text-muted ">{{ $article[0]->description }}</p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <p class="text-muted ">

                        {{ $article[0]->description }}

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
                        <input readonly type="text" value="{{ $article[0]->namearticle }}" class="form-control" id="namearticle" name="namearticle">
                        <label for="names">Name Article</label>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-6">
                    <div class="form-group form-floating">
                        <input readonly type="text" value="{{ $article[0]->namefile }}" class="form-control" id="namefile" name="namefile">
                            <label for="fileupload">File</label>
                    </div>
                </div>
                <!-- <div class="col-12" id="card-preview">
                    <div class="card mb-4 overflow-hidden shadow-sm bg-primary text-white">
                        <div class="overlay"></div>
                        <div id="preview-image">
                            <div class="coverimg h-100 w-100 position-absolute opacity-100" style="background-image: url('{{ url($article[0]->namefile) }}')">
                                <img src="{{ url($article[0]->namefile) }}" alt="">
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
                        </div>
                    </div>
                </div> -->
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="form-group form-floating  mb-3">
                        <input readonly type="text" value="{{ $article[0]->description }}" class="form-control" placeholder="Thingking Out of the Box (Smart Thingking)" id="description" name="description">
                        <label for="names">Description</label>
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

                        <input type="text" class="form-control" readonly value="{{ $article[0]->createdby }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Created By</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $article[0]->createddate }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Created Date</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="@if($article[0]->isused == 1) Yes @else No @endif"  placeholder="Surname" id="surnames">

                        <label for="surnames">Is Used</label>

                    </div>

                </div>

                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $article[0]->updatedby }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Updated By</label>

                    </div>

                </div>
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="{{ $article[0]->updateddate }}"  placeholder="Surname" id="surnames">

                        <label for="surnames">Updated Date</label>

                    </div>

                </div>


                <div class="col-12 col-md-6 col-lg-4">

                    <div class="form-group form-floating  mb-3">

                        <input type="text" class="form-control" readonly value="@if($article[0]->isactivated == 1) Yes @else No @endif"  placeholder="Surname" id="surnames">

                        <label for="surnames">Is Activated</label>

                    </div>

                </div>

                

            </div>


            <div class="row h-100 ">

                <div class="col-6 mb-4">
                    <a  class="btn btn-lg btn-default w-100 mb-4 shadow" href="{{ url('article/edit/'.$article[0]->id_article) }}">Edit</a>

                </div>
                <div class="col-6 mb-4">
                    <button class="btn btn-lg btn-danger w-100 shadow text-white delete-data" id="article-{{ $article[0]->id_article }}" type="button">Delete</button>
                </div>

            </div>





        </div>

        <!-- main page content ends -->



    </main>

    @endsection