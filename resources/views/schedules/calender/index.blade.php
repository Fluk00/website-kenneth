@extends('layouts.app')

@section('head')
<!-- link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"
            integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous"> -->
<!-- fullcalendar css  -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.8.0/main.css' rel='stylesheet' />
@endsection


@section('content')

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
                @include('layouts.logo')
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
        <!-- wallet balance -->
        <!-- offers banner -->

        <div class="row mb-4">
            <div class="col-12 card shadow-sm">
                <div id="calendar"></div>
            </div>
        </div>
        <!-- <div class="col align-self-center text-center">
            <h5>Event List</h5>
        </div> -->
        <!-- tabs structure -->
        <ul class="nav nav-pills nav-justified tabs mb-3" id="assetstabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#cards" type="button" role="tab" aria-controls="cards" aria-selected="true" onclick="document.getElementById('statistic_events').style.display = 'flex';document.getElementById('statistic_sector').style.display = 'none';document.getElementById('statistic_pooling').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">EVENT REGULAR</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#news" type="button" role="tab" aria-controls="eventnonreg" aria-selected="false" onclick="document.getElementById('statistic_events').style.display = 'none';document.getElementById('statistic_sector').style.display = 'flex';document.getElementById('statistic_pooling').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">EVENT NON REGULAR</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#news" type="button" role="tab" aria-controls="news" aria-selected="false" onclick="document.getElementById('statistic_events').style.display = 'none';document.getElementById('statistic_sector').style.display = 'flex';document.getElementById('statistic_pooling').style.display = 'none';document.getElementById('statistic_compass').style.display = 'none';">NEWS</button>
            </li>
        </ul>
        <div class="tab-content" id="assetstabsContent">
            <div class="tab-pane fade show active" id="cards" role="tabpanel">
                <div class="row mb-4">
                    <div class="col-12 px-0">
                        <div class="card shadow-sm mb-4">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tevents">
                                    @foreach($events as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('events/detail/'.$item->id_qrcode)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php
                                                        $thumbnail = "";
                                                        $teks = $item->eventnonregularname;
                                                        // code...
                                                        if ($item->thumbnail == "") {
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
                                                            echo '<img src="' . url($item->thumbnail) . '" alt="">';
                                                        }
                                                        ?>
                                                        <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                    </div>
                                                </div>
                                                <div class="col align-self-center ps-0">
                                                    <p class="text-color-theme mb-0">{{ $item->eventnonregularname }}</p>
                                                    <p class="text-muted size-12">{{ $item->keterangan }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="mb-0 size-12">{{ $item->tanggal }}</p>
                                                    <p class="size-12">
                                                        {{ ' Used ' }}
                                                        @if($item->isused == 1)
                                                        <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                        @else
                                                        <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                        @endif
                                                        {{ ' Active ' }}
                                                        @if($item->isactivated == 1)
                                                        <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                        @else
                                                        <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    @endforeach
                                </div>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="news" role="tabpanel">
                <div class="row mb-4">
                    <div class="col-12 px-0">
                        <div class="card shadow-sm mb-4">
                            <ul class="list-group list-group-flush bg-none">
                                <div id="tnews">
                                    @foreach($news as $item)
                                    <li class="list-group-item">
                                        <a href="{{ url('schedule/news/detail/'.$item->id_news)}}">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="avatar avatar-50 shadow rounded-10 text-white" style="background-color: #E73712;">
                                                        <?php
                                                        $thumbnail = "";
                                                        $teks = $item->title;
                                                        if ($item->thumbnail == "") {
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
                                                            echo '<img src="' . url($item->thumbnail) . '" alt="">';
                                                        }
                                                        ?>
                                                        <!-- <img src="assets/img/company4.jpg" alt=""> -->
                                                    </div>
                                                </div>
                                                <div class="col align-self-center ps-0">
                                                    <p class="text-color-theme mb-0">{{ $item->title }}</p>
                                                    <p class="text-muted size-12">{{ $item->content1 }}</p>
                                                </div>
                                                <div class="col align-self-top text-end">
                                                    <p class="mb-0 size-12">{{ $item->createddate }}</p>
                                                    <p class="size-12">
                                                        {{ ' Used ' }}
                                                        @if($item->isused == 1)
                                                        <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                        @else
                                                        <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                        @endif
                                                        {{ ' Active ' }}
                                                        @if($item->isactivated == 1)
                                                        <span class="avatar avatar-6 rounded-circle bg-success d-inline-block"></span>
                                                        @else
                                                        <span class="avatar avatar-6 rounded-circle bg-danger d-inline-block"></span>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    @endforeach
                                </div>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- main page content ends -->
</main>


<!-- Modal -->
<div class="modal modal-xl fade" id="ModalEdit" tabindex="-1" aria-labelledby="ModalEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ModalEditLabel">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- <div class="row mb-3" id="pagecommission" style="display:none;">
                    <div class="col">
                        <h6>Agenda Information</h6>
                    </div>
                    <div class="col-auto bg-default">
                        
                    <a onclick="document.getElementById('commissionTambah').style.display = 'block'" class="small"><span class="badge bg-primary fw-light">Add New</span></a>
                   
                        <a href="#" class="small">Add New</a>
                    </div>
                </div> -->
                <div class="row h-100 mb-4">
                    <div class="">
                        <div class="col-12">
                            <div class="card shadow-sm mb-4">

                                <div class="card-body">

                                    <div class="row">

                                        <div class="col-12 col-md-12 col-lg-12">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Event Name</h6>
                                                <p class="text-muted small" id="eventnonregularname">Name event</p>
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-6 col-lg-6">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Speaker</h6>
                                                <p class="text-muted small" id="speaker">Pembicara</p>
                                            </div>
                                        </div>


                                        <div class="col-6 col-md-6 col-lg-6">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Schedule</h6>
                                                <p class="text-muted small" id="schedule">Jadwal</p>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-12 col-lg-12">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Event Location</h6>
                                                <p class="text-muted small" id="actualaddress">Cantumkan keterangannya di sini</p>
                                                <p class="text-muted small" id="actualremarktoreachlocation" style="font-style:italic;">Cantumkan keterangannya di sini</p>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-12 col-lg-12">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Keterangan</h6>
                                                <p class="text-muted small" id="keterangan">Jadwal</p>
                                            </div>
                                        </div>

                                        <!--
                                    <div class="col-12 col-md-12 col-lg-12">
                                        <div class="form-group form-floating  mb-3">
                                            <h6 class="mb-1">Properties</h6>
                                            <span class="text-muted small" id="keterangan">Assign PIC: No</span><br>
                                            <span class="text-muted small" id="keterangan">Display at Landing Page: Yes</span><br>
                                            <span class="text-muted small" id="keterangan">QR Code Avialable: Yes</span>
                                            <span class="text-muted small" id="keterangan">Seat Reservation: Yes</span>
                                        </div>
                                    </div>
                                    -->

                                        <div class="col-6 col-md-6 col-lg-6">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Properties</h6>
                                                <p class="text-muted small" id="speaker">Assign PIC<br>Display at Landing Page<br>QR Code Avialable<br>Seat Reservation</p>
                                            </div>
                                        </div>


                                        <div class="col-6 col-md-6 col-lg-6">
                                            <div class="form-group form-floating  mb-3">
                                                <h6 class="mb-1">Status</h6>
                                                <p class="text-muted small" id="schedule">No<br>Yes<br>Yes<br>Yes</p>
                                            </div>
                                        </div>




                                    </div>



                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            </div>

            <div class="modal-footer" style="display:none;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection


@section('script')
<script type="text/javascript">
    // $( document ).ready(function() {
    // function statistik_all(data){
    //     console.log(data)
    //     $.ajax({
    //         type : 'get',
    //         url : '{{ url("filter_statistik") }}',
    //         data:{'filter':$value},
    //         success:function(tampil){
    //         var table = "#t".data;
    //         $(table).html(tampil);
    //     }
    // }
    // })

    $(document).on('click', '.statistik_all', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[0])
        var tfilter = filter[0];
        $.ajax({
            type: 'get',
            url: '{{ url("filter_statistik") }}',
            data: {
                'filter': tfilter,
                'data': 'all'
            },
            success: function(tampil) {

                var table = "#t" + tfilter;
                console.log(table);
                $(table).html(tampil);
            }
        })
        // $('#confirmModal').modal('show');
    });

    $(document).on('click', '.statistik_active', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[0])
        var tfilter = filter[0];
        $.ajax({
            type: 'get',
            url: '{{ url("filter_statistik") }}',
            data: {
                'filter': tfilter,
                'data': 'active'
            },
            success: function(tampil) {

                var table = "#t" + tfilter;
                console.log(table);
                $(table).html(tampil);
            }
        })
        // $('#confirmModal').modal('show');
    });

    $(document).on('click', '.statistik_inactived', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[0])
        var tfilter = filter[0];
        $.ajax({
            type: 'get',
            url: '{{ url("filter_statistik") }}',
            data: {
                'filter': tfilter,
                'data': 'inactived'
            },
            success: function(tampil) {

                var table = "#t" + tfilter;
                console.log(table);
                $(table).html(tampil);
            }
        })
        // $('#confirmModal').modal('show');
    });

    $(document).on('click', '.statistik_used', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[0])
        var tfilter = filter[0];
        $.ajax({
            type: 'get',
            url: '{{ url("filter_statistik") }}',
            data: {
                'filter': tfilter,
                'data': 'used'
            },
            success: function(tampil) {

                var table = "#t" + tfilter;
                console.log(table);
                $(table).html(tampil);
            }
        })
        // $('#confirmModal').modal('show');
    });

    $(document).on('click', '.statistik_unused', function() {
        let filter = $(this).attr('id');
        filter = filter.split("-");
        // console.log(filter[0])
        var tfilter = filter[0];
        $.ajax({
            type: 'get',
            url: '{{ url("filter_statistik") }}',
            data: {
                'filter': tfilter,
                'data': 'unused'
            },
            success: function(tampil) {

                var table = "#t" + tfilter;
                console.log(table);
                $(table).html(tampil);
            }
        })
        // $('#confirmModal').modal('show');
    });

    $('#searchSector').on('keyup', function() {
        // console.log('ok')
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("sector/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#tsector').html(data);
            }
        });
    })
    $('#searchdevotional').on('keyup', function() {
        // console.log('ok')
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("devotional/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#tdevotional').html(data);
            }
        });
    })
    $('#searchpooling').on('keyup', function() {
        // console.log('ok')
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("pooling/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#tpooling').html(data);
            }
        });
    })

    $('#searchcompass').on('keyup', function() {
        // console.log('ok')
        $value = $(this).val();
        $.ajax({
            type: 'get',
            url: '{{ url("compass/search") }}',
            data: {
                'search': $value
            },
            success: function(data) {
                $('#twind').html(data);
            }
        });
    })

    function savedevotional() {
        // console.log('ok')
        if ($('#namedevotional').val().length == 0) {
            $("#namedevotional1").css("display", "");
        } else if ($('#notedevotional').val().length == 0) {
            $("#notedevotional1").css("display", "");
        } else if ($('#prefixdevotional').val().length == 0) {
            $("#prefixdevotional1").css("display", "");
        } else {
            $('.toast-save-devotional').toast('show');
            $(".save").show();
        }
    }

    function savesector() {
        // console.log('ok')
        if ($('#namesector').val().length == 0) {
            $("#namesector1").css("display", "");
        } else if ($('#notesector').val().length == 0) {
            $("#notesector1").css("display", "");
        } else if ($('#prefixsector').val().length == 0) {
            $("#prefixsector1").css("display", "");
        } else {
            $('.toast-save-sector').toast('show');
            $(".save").show();
        }
    }

    function savepooling() {
        // console.log('ok')
        if ($('#namepooling').val().length == 0) {
            $("#namepooling1").css("display", "");
        } else if ($('#notepooling').val().length == 0) {
            $("#notepooling1").css("display", "");
        } else if ($('#prefixpooling').val().length == 0) {
            $("#prefixpooling1").css("display", "");
        } else {
            $('.toast-save-pooling').toast('show');
            $(".save").show();
        }
    }


    // $( document ).ready(function() {
    //     console.log('ok')
    //     $.ajax({
    //         type : 'get',
    //         url : '{{ url("sector/search") }}',
    //         data:{'search':'no'},
    //         success:function(data){
    //         $('#tsector').html(data);
    //     }
    // })
</script>
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'csrftoken': '{{ csrf_token() }}'
        }
    });
</script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.8.0/main.js'></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            // editable: true,
            // eventLimit: true, // allow "more" link when too many events
            // selectable: true,
            // selectHelper: true,
            initialView: 'dayGridMonth',
            eventRender: function(event, element) {
                element.bind('click', function() {
                    // $('#ModalEdit #id').val(event.id);
                    // $('#ModalEdit #title').val(event.title);
                    // $('#ModalEdit #color').val(event.color);
                    // $('#ModalEdit').modal('show');
                    console.log('ok')
                });
            },
            eventClick: function(info) {
                // alert('Event: ' + info.event.name);
                // alert('Coordinates: ' + info.jsEvent.pageX + ',' + info.jsEvent.pageY);
                // alert('View: ' + info.view.type);
                $.ajax({
                    url: "{{ url('calender/detail') }}" + '/' + info.event.id,
                    type: "GET",
                    dataType: "JSON",
                    success: function(data) {
                        // $('[name="id_eventnonregulartype"]').val(data.id_eventnonregulartype);
                        // $('[id="eventnonregularname"]').val(data.eventnonregularname);ModalEditLabel
                        document.getElementById('eventnonregularname').innerHTML = data[0].eventnonregularname;

                        document.getElementById('actualaddress').innerHTML = data[0].actualaddress;
                        document.getElementById('actualremarktoreachlocation').innerHTML = data[0].actualremarktoreachlocation;

                        document.getElementById('speaker').innerHTML = data[0].speaker;
                        document.getElementById('schedule').innerHTML = data[0].tanggal + ' ' + data[0].jam;

                        document.getElementById('keterangan').innerHTML = data[0].keterangan;

                        document.getElementById('ModalEditLabel').innerHTML = data[0].eventnonregularname;
                        $('#ModalEdit').modal('show');
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert('Error get data from ajax');
                    }
                });
                // // change the border color just for fun
                // info.el.style.borderColor = 'red';
            },
            events: [
                <?php foreach ($events as $event) :
                    // $start = explode(" ", $event['start']);
                    // $end = explode(" ", $event['end']);
                    // if($start[1] == '00:00:00'){
                    //     $start = $start[0];
                    // }else{
                    //     $start = $event['start'];
                    // }
                    // if($end[1] == '00:00:00'){
                    //     $end = $end[0];
                    // }else{
                    //     $end = $event['end'];
                    // }
                ?> {
                        id: '<?php echo $event->id_qrcode; ?>',
                        title: '<?php echo $event->eventnonregularname; ?>',
                        start: '<?php echo $event->tanggal; ?>',
                        end: '<?php echo $event->dateto; ?>',
                        color: '#40E0D0',
                    },
                <?php endforeach; ?>

            ],
            selectOverlap: function(event) {
                return event.rendering === 'background';
            }
        });

        calendar.render();
    });
</script>

@endsection