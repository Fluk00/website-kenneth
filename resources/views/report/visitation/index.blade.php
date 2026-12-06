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
                                                <p class="text-muted size-12 mb-0">Bonus Points</p>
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
                                                <p class="text-muted size-12 mb-0">Cashback</p>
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
                                                <p class="text-muted size-12 mb-0">Gameplay</p>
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
                                                <p class="text-muted size-12 mb-0">Fuel</p>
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
                        
                        <div class="main-container container">
                            <div id="grafik"></div>
                        </div>
                        
                    </p>
                </div>
            </div>
            <!-- chart 1 -->
            
            <br>
            
             <!-- chart 2 -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <div class="row">
                        <div class="col-auto">
                            <figure class="avatar avatar-60 rounded-10">
                                <img src="assets/img/user1.jpg" alt="">
                            </figure>
                        </div>
                        <div class="col px-0 align-self-center">
                            <h3 class="mb-0 text-color-theme">Maxartkillersssssssssss</h3>
                            <p class="text-muted ">New York City, US</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted ">
                        
                        <div class="main-container container">
                            <div id="grafik_batang"></div>
                        </div>
                        
                    </p>
                </div>
            </div>
            <!-- chart 2 -->

        </div>
        <!-- main page content ends -->
          
       
    </main>
    
    <script type="text/javascript">
        Highcharts.chart('grafik', {
          chart: {
            type: 'column',
          },
          title: {
            text: 'Pie point CSS'
          },
          xAxis: {
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
          },
          series: [{
            type: 'pie',
            allowPointSelect: true,
            keys: ['name', 'y', 'selected', 'sliced'],
            data: [
              ['Apples', 29.9, false],
              ['Pears', 71.5, false],
              ['Oranges', 106.4, false],
              ['Plums', 129.2, false],
              ['Bananas', 144.0, false],
              ['Peaches', 176.0, false],
              ['Prunes', 135.6, true, true],
              ['Avocados', 148.5, false]
            ],
            showInLegend: true
          }]
        });
    </script>
    
    <script type="text/javascript">
        Highcharts.chart('grafik_batang', {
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
                <?php for ($i=2; $i <= $data[0]->col1 ; $i++) { 
                    $col = "col".$i;
                ?>
                    <?= $data[0]->$col ?>,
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
                 
                 if($item->col1 > 0){
                 }else{
            ?>
            {
                name: '<?= $item->col1 ?>',
                data: [
                    <?php 
                    for ($i=2; $i <= $data[0]->col1 ; $i++) { 
                        $col = "col".$i;
                    ?>
                        <?= $item->$col ?>,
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