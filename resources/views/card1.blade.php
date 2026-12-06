<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title>inChurch - Smart Solution for Church</title>

    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="manifest.json" />

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="assets/img/logo_inch.png" sizes="180x180">
    <link rel="icon" href="assets/img/logo_inch.png" sizes="32x32" type="image/png">
    <link rel="icon" href="assets/img/logo_inch.png" sizes="16x16" type="image/png">

    <style>
        /* * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        }  */

        .bg-card {
            font-family: 'Times New Roman', Times, serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100%;
            background: linear-gradient(#03a9f4, #03a9f4 45%, #fff 45%, #fff 100%);
        }

        .pembatas {
            position: relative;
            width: 300px;
            height: 500px;
        }

        .card {
            padding: 2px;
            position: relative;
            width: 300px;
            height: 500px;
            background: #fff;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-top: 1px solid rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(15px);
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
        }

        .img-bx {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 80%;
            border-radius: 10px;
            overflow: hidden;
            transform: translateY(30px) scale(0.5);
            transform-origin: top;
        }

        .img-bx img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            /* height: 100%; */
            object-fit: cover;
        }

        .content {
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-end;
            padding-bottom: 30px;
        }

        .content .detail {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
        }

        .content .detail h2 {
            color: #444;
            font-size: 1.6em;
            font-weight: bolder;
        }

        .content .detail h2 span {
            font-size: 0.7em;
            color: #03a9f4;
            font-weight: bold;
        }

        .sci {
            position: relative;
            display: flex;
            margin-top: 5px;
        }

        .sci li {
            list-style: none;
            margin: 4px;
        }

        .sci li a {
            width: 45px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: transparent;
            font-size: 1.5em;
            color: #444;
            text-decoration: none;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.23);
            transition: 0.5s;
        }

        .sci li a:hover {
            background: #03a9f4;
            color: #fff;
        }

        .kotak {
            /* position: fixed; */
            width: 50%;
            height: 50%;
        }

        th,
        td {
            border-style: dotted;
        }
    </style>

</head>

<body class="body-scroll d-flex flex-column h-100" data-page="landing" style="min-height:100vh;">
    <div class="card">
        <div class="img-bx">
            <img src="{{ './public/img/profile/'. Auth::guard('admin')->user()->photomember }}" alt="img" />
            <div class="content">
                <div class="detail">
                    <ul class="sci">
                        <li>
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                        </li>
                        <li>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </li>
                        <li>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </li>
                        <li>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <table width="100%">
            <tr>
                <th>
                    <div class="pembatas">
                    </div>
                </th>
                <th class="bg-card">
                    <div class="card">
                        <div class="img-bx">
                            <img src="{{ './public/img/profile/'. Auth::guard('admin')->user()->photomember }}"
                                alt="img" />
                        </div>
                        <div class="content">
                            <div class="detail">

                                <h2>
                                    {{ Auth::guard('admin')->user()->namemember }}<br />
                                    <span>Senior Designer</span><br>
                                    integrated.church
                                </h2>
                                <ul class="sci">
                                    <li>
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </li>
                                </ul>
                                <em style="font-size: 11px;font-weight:100;">
                                    2023-03-01 09:30  18:00
                                    (Asia/Jakarta) <br>
                                     Pullman Bandung Grand Central Jl. Diponegoro No.27, Citarum, Kec. Bandung Wetan,
                                    Kota Bandung, Jawa Barat 40115 Bandung Indonesia</em>
                            </div>
                        </div>
                    </div>
                </th>
            </tr>
            <tr>
                <th>
                    <div class="pembatas">
                    </div>
                </th>
                <th>
                    <div class="pembatas">
                    </div>
                </th>
            </tr>
        </table>

        <script>
            window.print();
        </script>

</body>

</html>
<script>
    window.print();
</script>

</html>
