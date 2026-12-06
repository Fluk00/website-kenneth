@extends('layouts.app')

@section('head')
    <style>
        #map {
            width: 100%;
            height: 100%;
        }
 
        /* Optional: Makes the sample page fill the window. */
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
    </style>
@endsection

@section('content')
<main class="h-100">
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

    <div id="map"></div>
</main>
@endsection

@section('script')
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAZQQ-dV3AEVcchaVCGBJ1-osy2hta5NUU&callback=GMPStart" async defer></script>
    <script type="text/javascript">   
        
        let map;
        let infoWindow;
        let mapOptions;
        let bounds;
    
        //INI MASIH COBA-COBA BELUM DIPAKAI
        function initial() {
            // infoWindow ini digunakan untuk menampilkan pop-up diatas marker terkait lokasi markernya
            infoWindow = new google.maps.InfoWindow;
        
            //  Variabel berisi properti tipe peta yang bisa diubah-ubah
            mapOptions = {
                mapTypeId: google.maps.MapTypeId.ROADMAP
            } 
            
            // Deklarasi untuk melakukan load map Google Maps API
            map = new google.maps.Map(document.getElementById('map'), mapOptions);
            
            // Variabel untuk menyimpan batas kordinat
            bounds = new google.maps.LatLngBounds();

        }
            
        function GMPStart() {
            // infoWindow ini digunakan untuk menampilkan pop-up diatas marker terkait lokasi markernya
            infoWindow = new google.maps.InfoWindow;
        
            //  Variabel berisi properti tipe peta yang bisa diubah-ubah
            mapOptions = {
                mapTypeId: google.maps.MapTypeId.ROADMAP
            } 
            
            // Deklarasi untuk melakukan load map Google Maps API
            map = new google.maps.Map(document.getElementById('map'), mapOptions);    
            
            // Variabel untuk menyimpan batas kordinat
            bounds = new google.maps.LatLngBounds();
            
            // Pengambilan data dari database MySQL
            <?php                
                foreach ($users as $user) {
                    if (isset($user->latitude) && isset($user->longitude)) {
                        $nama = $user->namemember;
                        $lat = $user->latitude;
                        $long = $user->longitude;
                        echo "addMarker($lat, $long, '$nama');\n";
                    }
                }
            ?>
            // Proses membuat marker 
            var location;
            var marker;
            function addMarker(lat, lng, info){
                location = new google.maps.LatLng(lat, lng);
                bounds.extend(location);
                marker = new google.maps.Marker({
                    map: map,
                    position: location
                });       
                map.fitBounds(bounds);
                bindInfoWindow(marker, map, infoWindow, info);
            }
            // Proses ini dapat menampilkan informasi lokasi Kota/Kab ketika diklik dari masing-masing markernya
            function bindInfoWindow(marker, map, infoWindow, html){
                google.maps.event.addListener(marker, 'click', function() {
                infoWindow.setContent(html);
                infoWindow.open(map, marker);
            });
            }
        }
        
        GMPStart();
    </script>
@endsection