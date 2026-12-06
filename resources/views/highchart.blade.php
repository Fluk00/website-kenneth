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
                    <h5>Dashboard</h5>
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
            <div id="grafik_batang" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
        </div>
        <!-- main page content ends -->
    </main>
    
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