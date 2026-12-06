@extends('layouts.app')

    @section('content')
    <!-- Begin page -->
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
                    <h5>Visitation Request</h5>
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
                                <img src="assets/img/user1.jpg" alt="">
                            </figure>
                        </div>
                        <div class="col px-0 align-self-center">
                            <h3 class="mb-0 text-color-theme">Maxartkiller</h3>
                            <p class="text-muted ">New York City, US</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted ">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque sollicitudin dignissim
                        nisi, eget malesuada ligula ultricies sit amet. Suspendisse efficitur ex eu est placerat mattis.
                    </p>
                </div>
            </div>

            <!-- profile information -->
            <div class="row mb-3">
                <div class="col">
                    <h6>Visitation Data</h6>
                </div>
            </div>
            <div class="row h-100 mb-4">
            
                              
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" value="Kunjungan Sakit" placeholder="Name" id="names">
                        <label for="names">Title</label>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" value="Sakit" placeholder="Name" id="names">
                        <label for="names">Alasan (drop down)</label>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" value="Private" placeholder="Name" id="names">
                        <label for="names">Lingkup (drop down)</label>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-6">
                    <div class="form-group form-floating  mb-3">
                        <input type="text" class="form-control" value="Pakai Date Picker" placeholder="Name" id="names">
                        <label for="names">Permintaan Kunjungan Pada Tanggal</label>
                    </div>
                </div> 
                <div class="col-6 col-md-6 col-lg-6">
                    <div class="form-group form-floating">
                        <input type="file" class="form-control" id="fileupload">
                        <label for="fileupload">Upload File</label>
                    </div>
                </div>
                
               
                
            </div>

<div class="row">
                <div class="col-12">
                    <div class="card shadow-sm mb-4">
                 
                    
                        <!--
                        <figure class="w-100">
                            <img src="../assets/img/map%402x.png" class="mw-100" alt="">
                        </figure>
                        -->
                        <div class="col-12 col-md-12  mb-12">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <div id="map"></div>
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d53231.962811927515!2d-117.15726395005734!3d33.5014375970648!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80db6252f51abe23%3A0x68bc0e88a03806a8!2sTemecula%2C%20CA%2C%20USA!5e0!3m2!1sen!2sin!4v1623665123540!5m2!1sen!2sin"
                                class="h-190 w-100 rounded mb-3" allowfullscreen="" loading="lazy"></iframe>
                                     <div class="row" style="margin-top:10px;">
                                         
                                        <h6 class="mb-1">Google Location Address</h6>
                                        <div class="col-12 col-md-6 col-lg-4">
                                             <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="" name="">
                                                <label for="keterangan">Google Address</label>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                             <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="" name="">
                                                <label for="keterangan">Latitute</label>
                                            </div>
                                        </div>
                                        <div class="col-10 col-md-4 col-lg-3">
                                             <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="" name="">
                                                <label for="keterangan">Longitude</label>
                                            </div>
                                        </div>
                                        <div class="col-2 col-md-2 col-lg-1">
                                            <div class="col-auto align-self-center">
                                                <a target="_blank" href="https://maps.google.com/?q=-6.9340079,107.7281035" class="btn btn-link p-0">
                                                    <i class="bi bi-arrow-up-right-circle fs-2"></i>
                                                </a>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mb-1">Event Location Address</h6>
                                        <div class="col-12 col-md-6 col-lg-4">
                                             <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualaddress" name="actualaddress">
                                                <label for="keterangan">Event Address</label>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                             <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualzip" name="actualzip">
                                                <label for="keterangan">Zip Code</label>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                             <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualcity" name="actualcity">
                                                <label for="keterangan">City</label>
                                            </div>
                                        </div>
                                        <!--
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">City / Province / Country</h6>
                                                <p class="text-muted small">Hard Code namecityaddress / Hard Code nameprovinceaddress / Hard Code nameprovinceaddress</p>
                                            </div>
                                        </div>
                                        -->
                                        <div class="col-12 col-md-12 col-lg-12">
                                             <div class="form-group form-floating  mb-3">
                                                <input type="text" class="form-control" placeholder="" id="actualremarktoreachlocation" name="actualremarktoreachlocation">
                                                <label for="keterangan">Remark to Reach Location</label>
                                            </div>
                                        </div>
                                       
                                        
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row h-100 ">
                <div class="col-6 mb-4">
                    <a href="settings.html" target="_self" class="btn btn-default btn-lg w-100">SAVE</a>
                </div>
                <div class="col-6 mb-4">
                    <a href="settings.html" target="_self" class="btn btn-default btn-lg w-100">CANCEL</a>
                </div>
            </div>


        </div>
        <!-- main page content ends -->

    </main>
    <!-- Page ends-->
    <!-- Page ends-->
@endsection

    @section('script')
        <script>
            function save(){

                if($('#datedisplay').val() == 1) {
                    $("#datedisplay1").css("display", "");
                }else if($('#picturelink').val().length == 0) {
                    $("#picturelink1").css("display", "");
                }else if($('#namedevotional').val().length == 0) {
                    $("#namedevotional1").css("display", "");
                } else if($('#versecontent').val().length == 0) {
                    $("#versecontent1").css("display", "");
                }else if($('#description').val().length == 0) {
                    $("#description1").css("display", "");
                }else if($('#author').val().length == 0) {
                    $("#author1").css("display", "");
                } else if($('#descriptionend1').val().length == 0) {
                    $("#descriptionend11").css("display", "");
                }else if($('#descriptionend2').val().length == 0) {
                    $("#descriptionend21").css("display", "");
                }else{
                    $('.toast-save').toast('show');
                    $(".btn-save").show();
                    $(".save").show();
                    $(".btn-delete").hide();
                    $(".delete").hide();
                }
                
            }
        </script>

        <script type="text/javascript">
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
