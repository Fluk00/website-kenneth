@extends('layouts.app')
@section('content')

    

    <main class="h-100 has-header">
        
        <!-- Header -->
        <header class="header position-fixed">
            <div class="row">
                <div class="col-auto">
                    <button class="btn btn-light btn-44 back-btn" onclick="window.location.replace('pages.html');">
        				<i class="bi bi-arrow-left"></i>
        			</button>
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


             <!-- summary blocks -->
            <div class="row">
                <div class="col-12 px-0">
                    <div class="swiper-container summayswiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="card shadow-sm mb-2">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div
                                                    class="avatar avatar-40 bg-warning text-white shadow-sm rounded-10">
                                                    <i class="bi bi-star"></i>
                                                </div>
                                            </div>
                                            <div class="col px-0">
                                                <p class="text-muted size-12 mb-0">By Gender</p>
                                                <p>48546 pts</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card shadow-sm mb-2">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div
                                                    class="avatar avatar-40 bg-success text-white shadow-sm rounded-10">
                                                    <i class="bi bi-cash-stack"></i>
                                                </div>
                                            </div>
                                            <div class="col px-0">
                                                <p class="text-muted size-12 mb-0">By Age</p>
                                                <p>15 USD</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card shadow-sm mb-2">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div
                                                    class="avatar avatar-40 bg-primary text-white shadow-sm rounded-10">
                                                    <i class="bi bi-controller"></i>
                                                </div>
                                            </div>
                                            <div class="col px-0">
                                                <p class="text-muted size-12 mb-0">By Worker</p>
                                                <p>105 coins</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card shadow-sm mb-2">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto">
                                                <div class="avatar avatar-40 bg-info text-white shadow-sm rounded-10">
                                                    <i class="bi bi-droplet"></i>
                                                </div>
                                            </div>
                                            <div class="col px-0">
                                                <p class="text-muted size-12 mb-0">By Minis</p>
                                                <p>3 ltr</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        
        
        
            <!-- chart 1 -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <div class="row">
                       <div class="col-auto">
                            <div
                                class="avatar avatar-40 bg-warning text-white shadow-sm rounded-10">
                                <i class="bi bi-star"></i>
                            </div>
                        </div>
                        <div class="col px-0 align-self-center">
                            <h3 class="mb-0 text-color-theme">Member By Gender</h3>
                            <p class="text-muted ">@if($data_by_gender[4]->l1 == "SUBTITLE1") {{ $data_by_gender[4]->v1 }} @endif</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted ">
                        
                        <div class="main-container container">
                            <div id="chart_by_gender"></div>
                        </div>
                        
                    </p>
                </div>
            </div>
            <!-- chart 1 -->
            
            <br>
            
            <!-- chart x -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <div class="row">
                        <div class="col-auto">
                            <figure class="avatar avatar-60 rounded-10">
                                <img src="assets/img/user1.jpg" alt="">
                            </figure>
                        </div>
                        <div class="col px-0 align-self-center">
                            <h3 class="mb-0 text-color-theme">Ini Pakai SP</h3>
                            <p class="text-muted ">New York City, US</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted ">
                        
                        <div class="main-container container">
                            <div id="chart_visitation"></div>
                        </div>
                        
                    </p>
                </div>
            </div>
            <!-- chart x -->

        </div>
        <!-- main page content ends -->
          
       
    </main>
    
    <script type="text/javascript">
       Highcharts.chart('chart_by_gender', {
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie'
            },
            title: {
                text: 'ANGGOTA PRIA VS WANITA',
                align: 'center'
            },
            subtitle: {
                text: '@if($data_by_gender[5]->l1 == "SUBTITLE2") {{ $data_by_gender[5]->v1 }} @endif',
                align: 'center'
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            accessibility: {
                point: {
                    valueSuffix: '%'
                }
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: <br>{point.percentage:.1f} %'
                    }
                }
            },
            series: [{
             name: 'Jumlah',
             colorByPoint: true,
             data: [
                @foreach($data_by_gender as $item)
                @if($item->n1 == 'inside')
                {
                    name: '{{ $item->l1 }}',
                    y: parseFloat('{{ $item->v1 }}'),
                    sliced: true,
                    selected: true
                }, 
                @endif
                @endforeach
                // {
                //     name: 'Pria',
                //     y: 25.77
                // },  {
                //     name: 'Undefined',
                //     y: 4.86
                // },

            ]
            
            }]
        });
    </script>
    
    <script type="text/javascript">
        Highcharts.chart('chart_visitation', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Grafik Mahasiswa Aktif'
            },
            subtitle: {
                text: '3 Tahun Terakhir'
            },
            xAxis: {
                categories: [
                <?php for ($i=2; $i <= $data[0]->v1 ; $i++) { 
                    $v = "v".$i;
                ?>
                    <?= $data[0]->$v ?>,
                <?php } ?>
                    
                ],
                crosshair: true
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Jumlah'
                }
            },
            tooltip: {
                headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                    '<td style="padding:0"><b>{point.y} Mhs Aktif</b></td></tr>',
                footerFormat: '</table>',
                shared: true,
                useHTML: true
            },
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0
                }
            },
            series: [
            <?php 
                foreach ($data as $item) {
                 
                 if($item->v1 > 0)
                 {
                    //SKIP BARIS 1 DARI DATASET
                 }
                 else
                 {
                    //PROSES MULAI BARIS 2 DARI DATASET
            ?>
            {
                name: '<?= $item->v1 ?>',
                data: [
                    <?php 
                    for ($i=2; $i <= $data[0]->v1 ; $i++) { 
                        $v = "v".$i;
                    ?>
                        <?= $item->$v ?>,
                    <?php 
                    } 
                    ?>
                ]
            },
            <?php }} ?>
            // {
            //     name: 'Fakultas Ilmu Komputer',
            //     data: [515,540,610]
            // }, {
            //     name: 'Fakultas Ekonomi',
            //     data: [530,567,613]
            // }, {
            //     name: 'Fakultas Kesehatan',
            //     data: [340,360,395]
            // }, {
            //     name: 'Fakultas Pertanian',
            //     data: [200,230,180]
            // },  {
            //     name: 'Fakultas KIP',
            //     data: [370,420,450]
            // }
            ]
        });
    </script>
@endsection