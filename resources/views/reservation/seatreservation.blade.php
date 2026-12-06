@extends('layouts.app')

@section('head')
<link rel="stylesheet" href="{{ asset('assets/css/style-seat.css') }}" />
@endsection

@section('content')

<!-- Begin page -->
<main class="h-100">

    <!-- Header -->
    <header class="header position-fixed">
        <div class="row">
            <div class="col-auto">
                <button class="btn btn-light btn-44 back-btn" onclick="window.location.replace('profile.html');">
                    <i class="bi bi-arrow-left"></i>
                </button>
            </div>
            <div class="col align-self-center text-center">
                <h5>Settings</h5>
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
                        <h3 class="mb-0 text-color-theme">Rapat Umum Pemegang Saham</h3>
                        <p class="text-muted ">20 April 2022, 16:00</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted ">
                    Kapasitas tersedia 10/50
                </p>
            </div>
        </div>

        <!-- profile information -->
        <div class="row mb-3">
            <div class="col">
                <h6>Layout Seats</h6>
            </div>
        </div>
        <div class="row h-100 mb-4">
            <div class="col-12 col-md-12 col-lg-12">
                <div class="form-floating mb-3">
                    <select class="form-control" id="tanggal">
                        <option selected>1 Feb 2022</option>
                        <option>2 Feb 2022</option>
                        <option>3 Feb 2022</option>
                        <option>4 Feb 2022</option>
                        <option>5 Feb 2022</option>
                        <option>6 Feb 2022</option>
                        <option>7 Feb 2022</option>
                    </select>
                    <label for="country">Tanggal</label>
                </div>
            </div>
            <div class="col-12 col-md-12 col-lg-12">
                <div class="form-group form-floating  mb-3">
                    <input type="text" class="form-control" placeholder="Keterangan" id="keterangan">
                    <label for="keterangan">Keterangan</label>
                </div>
            </div>

        </div>

        <div class="row h-100 mb-4">
            <div class="card card-body bg-dark">
                <div class="movie-container">
                    <label>Pick a movie:</label>
                    <select id="movie">
                        <option value="10">Avengers: Endgame ($10)</option>
                        <option value="12">Joker ($12)</option>
                        <option value="8">Toy Story 4 ($8)</option>
                        <option value="9">The Lion King ($9)</option>
                    </select>
                </div>

                <ul class="showcase">
                    <li>
                        <div class="seat"></div>
                        <small>N/A</small>
                    </li>
                    <li>
                        <div class="seat selected"></div>
                        <small>Selected</small>
                    </li>
                    <li>
                        <div class="seat occupied"></div>
                        <small>Occupied</small>
                    </li>
                </ul>

                <div class="container">
                    <div class="screen"></div>

                    <div class="row">
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                    </div>
                    <div class="row">
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                    </div>
                    <div class="row">
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                    </div>
                    <div class="row">
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                    </div>
                    <div class="row">
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                    </div>
                    <div class="row">
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                        <div class="seat"></div>
                    </div>
                </div>

                <p class="text">
                    You have selected <span id="count">0</span> seats for a price of $<span id="total">0</span>
                </p>
                <p class="text">
                    <button id="simpan">Simpan</button>
                </p>
            </div>
        </div>

        <!-- Email Notifications settings -->
        <div class="row mb-3">
            <div class="col">
                <h6>With Confirmation</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <ul class="list-group list-group-flush bg-none">
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-auto pr-0 align-self-center text-end">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="settingscheck1" checked>
                                        <label class="form-check-label" for="settingscheck1"></label>
                                    </div>
                                </div>
                                <div class="col ps-0">
                                    <h6 class="mb-1">Confirmation</h6>
                                    <p class="text-muted small">Setelah scan, tampilkan konfirmasi sebelum kirim ke
                                        server.</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row h-100 ">
            <div class="col-12 mb-4">
                <a href="printtopdf.html" target="_self" class="btn btn-default btn-lg w-100">RESERVE</a>
            </div>
        </div>




    </div>
    <!-- main page content ends -->

</main>
<!-- Page ends-->
@endsection

@section('script')
<!-- <script src = "https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script> -->
<script>
    const container     = document.querySelector('.container');
        const seats         = document.querySelectorAll('.row .seat:not(.occupied)');
        const count         = document.getElementById('count');
        const total         = document.getElementById('total');
        const movieSelect   = document.getElementById('movie');

        const simpanSelect  = document.getElementById('simpan');

        populateUI();

        let ticketPrice = +movieSelect.value;

        // Save selected movie index and price
        function setMovieData(movieIndex, moviePrice) {
            localStorage.setItem('selectedMovieIndex', movieIndex);
            localStorage.setItem('selectedMoviePrice', moviePrice);
        }

        // Update total and count
        function updateSelectedCount() {
            const selectedSeats = document.querySelectorAll('.row .seat.selected');

            const seatsIndex = [...selectedSeats].map(seat => [...seats].indexOf(seat));

            // localStorage.setItem('selectedSeats', JSON.stringify(seatsIndex));
            seatFix = JSON.stringify(seatsIndex);

            $.ajax({
              type:'POST',
              url:"{{ url('save-seat') }}",
              data:{
                      seat: seatFix,
                      _token: "{{ csrf_token() }}"
                    },
              success:function(data){
                 if (data.success == 1) {
                    alert(data.message);
                 } else {
                  alert("Gagal Menyimpan Seat Reservation !!");
                 }
              }
            });

            const selectedSeatsCount = selectedSeats.length;

            count.innerText = selectedSeatsCount;
            total.innerText = selectedSeatsCount * ticketPrice;

            setMovieData(movieSelect.selectedIndex, movieSelect.value);
        }

        // Get data from localstorage and populate UI
        function populateUI() {
            // localStorage.getItem('selectedSeats') harus berupa json
            id_member = 124;
            id_event  = 2;

            $.ajax({
              type:'POST',
              url:"{{ url('get-seat') }}",
              data:{
                      idmember: id_member,
                      idevent: id_event,
                      _token: "{{ csrf_token() }}"
                    },
              success:function(data){
                const selectedSeats = JSON.parse(data.seat);

                if (selectedSeats !== null && selectedSeats.length > 0) {
                    seats.forEach((seat, index) => {
                        if (selectedSeats.indexOf(index) > -1) {
                            seat.classList.add('occupied');
                        }
                    });
                }
              }
            });

            const selectedMovieIndex = localStorage.getItem('selectedMovieIndex');

            if (selectedMovieIndex !== null) {
                movieSelect.selectedIndex = selectedMovieIndex;
            }
        }

        // Movie select event
        movieSelect.addEventListener('change', e => {
            ticketPrice = +e.target.value;
            setMovieData(e.target.selectedIndex, e.target.value);
            updateSelectedCount();
        });

        // Seat select event
        container.addEventListener('click', e => {
            if ( e.target.classList.contains('seat') && !e.target.classList.contains('occupied') ) {
                e.target.classList.toggle('selected');
            }
        });

        simpanSelect.addEventListener('click', e => {
          updateSelectedCount();
        });

        // initial count and total set
        // updateSelectedCount();
</script>
@endsection
