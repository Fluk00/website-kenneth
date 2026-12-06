<!doctype html>

<html lang="en">



<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="">

    <meta name="author" content="">

    <meta name="generator" content="">

    <title>{{ config('app.title') }}</title>


    <!-- manifest meta -->

    <meta name="apple-mobile-web-app-capable" content="yes">

    <link rel="manifest" href="manifest.json" />



    <!-- Favicons -->

    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo_inch.png') }}" sizes="180x180">

    <link rel="icon" href="{{ asset('assets/img/logo_inch.png') }}" sizes="32x32" type="image/png">

    <link rel="icon" href="{{ asset('assets/img/logo_inch.png') }}" sizes="16x16" type="image/png">

    <!-- Datatable -->
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet">
    <!-- <link href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css" rel="stylesheet"> -->

    <!-- Google fonts-->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">



    <!-- bootstrap icons -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">


    <!-- date rage picker -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/daterangepicker/daterangepicker.css') }}">

    <!-- swiper carousel css -->

    <link rel="stylesheet" href="{{ asset('assets/vendor/swiperjs-6.6.2/swiper-bundle.min.css') }}">



    <!-- style css for this template -->

    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" id="style">



    <script src="https://code.highcharts.com/highcharts.js"></script>
    <link rel="stylesheet" href="{{ url('assets/vendor/highchart/highcharts.js') }}">
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    @yield('head')

</head>



<body class="body-scroll" data-page="index">

    @yield('card.content')

</body>

<script>
    window.print();
</script>

</html>