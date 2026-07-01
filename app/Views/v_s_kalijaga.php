<!-- Library Kompas -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.js') ?>></script>

<!-- Library Minimap -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/minimap-zone.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/minimap-zone.js') ?>></script>

<!-- Leaflet Core CSS dan JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Library Kompas -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.js') ?>></script>

<!-- Library Minimap -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/minimap-zone.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/minimap-zone.js') ?>></script>

<!-- Library Measure -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/measure.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/measure.js') ?>></script>

<style>
    html,
    body {
        margin: 0;
        padding: 0;
        height: 100%;
        width: 100%;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .container-wrapper {
        display: flex;
        height: 100vh;
        width: 100%;
    }

    .sidebar {
        /* Ubah width menjadi flex-basis atau tetap gunakan persentase, 
           tapi pastikan dia tidak menyusut (flex-shrink: 0) */
        width: 350px;
        /* Atau tetap 25% */
        flex-shrink: 0;
        height: 100vh;
        background-color: #f8f9fa;
        border-right: 2px solid #dee2e6;
        overflow-y: auto;
        padding: 20px;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        position: relative;
        z-index: 10;
    }

    #map {
        /* Ganti width: 75% menjadi flex: 1 */
        flex: 1;
        height: 100vh;
        position: relative;
        z-index: 1;
        background-color: #e5e3df;
    }

    .sidebar-header {
        font-size: 18px;
        font-weight: bold;
        color: #00060c;
        margin-bottom: 20px;
        border-bottom: 3px solid #050f99;
        padding-bottom: 10px;
    }

    .zone-group {
        margin-bottom: 25px;
    }

    .zone-title {
        font-size: 16px;
        font-weight: 600;
        padding: 10px 12px;
        border-radius: 3px;
        color: white;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .zone-50m .zone-title {
        background-color: #f7923f;
    }

    .zone-100m .zone-title {
        background-color: #fcad04;
    }

    .zone-150m .zone-title {
        background-color: #ffe600;
        color: #333;
    }

    .marker-count {
        background-color: rgba(255, 255, 255, 0.3);
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: bold;
    }

    .marker-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .marker-item {
        background-color: white;
        border-left: 4px solid #050f99;
        padding: 12px;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .marker-item:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        transform: translateX(5px);
        background-color: #e8f4f8;
    }

    .marker-item.active {
        background-color: #d4edfa;
        border-left-color: #0da100;
        border-left-width: 5px;
    }

    .marker-name {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 5px;
        font-size: 14px;
    }

    .marker-address {
        font-size: 12px;
        color: #7f8c8d;
        margin-bottom: 4px;
        line-height: 1.4;
    }

    .marker-zone {
        font-size: 11px;
        color: #95a5a6;
        font-style: italic;
    }

    .zone-empty {
        color: #95a5a6;
        font-size: 14px;
        padding: 12px;
        text-align: center;
        font-style: italic;
        background-color: white;
        border-radius: 4px;
    }

    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    /* ===================================================
       PERBAIKAN RESPONSIVITAS MOBILE & OPTIMASI POPUP
       =================================================== */
    @media screen and (max-width: 768px) {
        .container-wrapper {
            flex-direction: column-reverse;
        }

        .sidebar {
            width: 100%;
            height: 40vh;
            border-right: none;
            border-top: 3px solid #050f99;
            box-shadow: 0 -4px 6px rgba(0, 0, 0, 0.1);
            padding: 15px;
        }

        #map {
            width: 100%;
            height: 60vh;
            flex: none;
        }

        /* --- 1. OPTIMASI POPUP AGAR TIDAK TERTUTUP --- */
        .leaflet-popup-content {
            margin: 12px !important;
            max-height: 35vh;
            /* Membatasi tinggi popup agar tidak melebihi peta */
            overflow-y: auto;
            /* Mengaktifkan scroll di dalam popup jika konten panjang */
        }

        .leaflet-popup-content img {
            height: 100px !important;
            /* Memperkecil gambar di popup pada mobile */
            object-fit: cover;
        }

        /* --- 2. MEMBUAT LEGENDA MENJADI COLLAPSIBLE --- */
        .custom-legend {
            width: 36px !important;
            height: 36px !important;
            overflow: hidden;
            padding: 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease-in-out;
            cursor: pointer;
            border: 2px solid rgba(0, 0, 0, 0.2) !important;
            background-color: white !important;
            margin-top: 10px !important;
            /* Memberi jarak agar tidak menutupi layer control */
        }

        .custom-legend::before {
            content: "🗺️";
            font-size: 16px;
        }

        .custom-legend:hover,
        .custom-legend:active,
        .custom-legend:focus-within {
            width: 170px !important;
            height: auto !important;
            padding: 10px !important;
            display: block;
        }

        .custom-legend:hover::before,
        .custom-legend:active::before,
        .custom-legend:focus-within::before {
            display: none;
        }

        .custom-legend div,
        .custom-legend label {
            display: none;
        }

        .custom-legend:hover div,
        .custom-legend:hover label,
        .custom-legend:active div,
        .custom-legend:active label,
        .custom-legend:focus-within div,
        .custom-legend:focus-within label {
            display: flex;
            font-size: 11px !important;
            line-height: 1.8 !important;
        }

        .custom-legend:hover div,
        .custom-legend:active div,
        .custom-legend:focus-within div {
            display: block;
            font-size: 12px !important;
        }
    }
</style>

<div class="container-wrapper">
    <div class="sidebar">
        <div class="sidebar-header">Sebaran Lokasi Dalam Zona Radius</div>

        <!-- Zona 50m -->
        <div class="zone-group zone-50m">
            <div class="zone-title">
                <span>Zona 50 meter</span>
                <span class="marker-count" id="count-50m">0</span>
            </div>
            <div class="marker-list" id="list-50m"></div>
        </div>

        <!-- Zona 100m -->
        <div class="zone-group zone-100m">
            <div class="zone-title">
                <span>Zona 100 meter</span>
                <span class="marker-count" id="count-100m">0</span>
            </div>
            <div class="marker-list" id="list-100m"></div>
        </div>

        <!-- Zona 150m -->
        <div class="zone-group zone-150m">
            <div class="zone-title">
                <span>Zona 150 meter</span>
                <span class="marker-count" id="count-150m">0</span>
            </div>
            <div class="marker-list" id="list-150m"></div>
        </div>
    </div>

    <div id="map"></div>
</div>

<script>
    // Tunggu sampai Leaflet library dimuat
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM Content Loaded');
        console.log('Leaflet available:', typeof L !== 'undefined');

        // Titik pusat Sunan Kalijaga
        const centerLat = -6.896475772235975;
        const centerLng = 110.64773947284301;

        // Fungsi untuk menghitung jarak antara dua koordinat (Haversine Formula)
        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371000; // Radius bumi dalam meter
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return Math.round(R * c);
        }

        // Fungsi untuk menentukan zona radius
        function getZone(distance) {
            if (distance <= 50) return '50m';
            if (distance <= 100) return '100m';
            if (distance <= 150) return '150m';
            return null;
        }

        /* layer peta */
        var Esri_WorldImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');
        var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png');
        var National_Geomap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}');

        /*  fungsi memanggil peta */
        const map = L.map('map', {
            center: [centerLat, centerLng],
            zoom: 15,
            /* Ubah dari 18 ke 15 sementara waktu */
            layers: [Esri_WorldImagery]
        });

        console.log('Map initialized:', map);

        /*  fungsi memanggil basemaps */
        const baseLayers = {
            'Esri World Imagery': Esri_WorldImagery,
            'Open Street Map': osm
        };

        /* Fungsi memanggil skala peta */
        L.control.scale({
            maxWidth: 200,
            position: 'bottomleft'
        }).addTo(map);

        /* fungsi memanggil alat ukur - hanya jika library tersedia */
        if (typeof L.Control.PolylineMeasure !== 'undefined') {
            L.control.polylineMeasure().addTo(map);
        }

        /* Mendefinisikan masing-masing buffer ke dalam variabel */
        const buffer150m = L.circle([centerLat, centerLng], {
            radius: 150,
            color: '#ffe600',
            fillColor: '#ffe600',
            fillOpacity: 0.3,
        }).addTo(map);

        const buffer100m = L.circle([centerLat, centerLng], {
            radius: 100,
            color: '#fcad04',
            fillColor: '#fcad04',
            fillOpacity: 0.3,
        }).addTo(map);

        const buffer50m = L.circle([centerLat, centerLng], {
            radius: 50,
            color: '#f7923f',
            fillColor: '#f7923f',
            fillOpacity: 0.3,
        }).addTo(map);

        /* Layer Control Bawaan (Hanya untuk Basemap agar rapi) */
        const layerControl = L.control.layers(baseLayers, null, {
            collapse: true,
            position: 'topright'
        }).addTo(map);

        /* fungsi memanggil mini map - hanya jika library tersedia */
        if (typeof L.Control.MiniMap !== 'undefined') {
            var miniMap = new L.Control.MiniMap(National_Geomap).addTo(map);
        }

        /* ===== MEMBUAT KOTAK LEGENDA CUSTOM DENGAN CHECKBOX ===== */
        const LegendCheckboxControl = L.Control.extend({
            options: {
                position: 'topright' // Posisi legenda: kanan bawah
            },
            onAdd: function(map) {
                // Membuat container untuk kotak legenda
                const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control custom-legend');

                // Styling kotak legenda
                container.style.backgroundColor = 'white';
                container.style.padding = '12px';
                container.style.borderRadius = '8px';
                container.style.boxShadow = '0 2px 5px rgba(0,0,0,0.2)';
                container.style.lineHeight = '2';
                container.style.fontSize = '14px';
                container.style.color = '#333';

                // Mencegah peta terklik/bergeser saat kita mengklik checkbox di dalam legenda
                L.DomEvent.disableClickPropagation(container);

                // Isi HTML Legenda (Warna kotak + Checkbox)
                container.innerHTML = `
                    <div style="font-weight: bold; margin-bottom: 8px; text-align: center; border-bottom: 2px solid #050f99; padding-bottom: 5px;">
                        Legenda Buffer
                    </div>
                    
                    <label style="display: flex; align-items: center; cursor: pointer; margin-bottom: 5px;">
                        <input type="checkbox" id="toggle-50m" checked style="margin-right: 10px; cursor: pointer; width: 15px; height: 15px;">
                        <span style="display: inline-block; width: 18px; height: 18px; background-color: #f77f1c; border: 2px solid #f77f1c; opacity: 0.5; margin-right: 10px; border-radius: 50px;"></span>
                        Zona 50 Meter
                    </label>
                    
                    <label style="display: flex; align-items: center; cursor: pointer; margin-bottom: 5px;">
                        <input type="checkbox" id="toggle-100m" checked style="margin-right: 10px; cursor: pointer; width: 15px; height: 15px;">
                        <span style="display: inline-block; width: 18px; height: 18px; background-color: #fcad04; border: 2px solid #fcad04; opacity: 0.5; margin-right: 10px; border-radius: 50px;"></span>
                        Zona 100 Meter
                    </label>
                    
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" id="toggle-150m" checked style="margin-right: 10px; cursor: pointer; width: 15px; height: 15px;">
                        <span style="display: inline-block; width: 18px; height: 18px; background-color: #ffe600; border: 2px solid #ffe600; opacity: 0.5; margin-right: 10px; border-radius: 50px;"></span>
                        Zona 150 Meter
                    </label>
                `;

                return container;
            }
        });

        // Menambahkan kotak legenda ke atas peta
        map.addControl(new LegendCheckboxControl());

        /* ===== FUNGSI UNTUK MENGHILANGKAN/MEMUNCULKAN BUFFER SAAT DICENTANG ===== */
        document.getElementById('toggle-50m').addEventListener('change', function() {
            if (this.checked) {
                map.addLayer(buffer50m);
            } else {
                map.removeLayer(buffer50m);
            }
        });

        document.getElementById('toggle-100m').addEventListener('change', function() {
            if (this.checked) {
                map.addLayer(buffer100m);
            } else {
                map.removeLayer(buffer100m);
            }
        });

        document.getElementById('toggle-150m').addEventListener('change', function() {
            if (this.checked) {
                map.addLayer(buffer150m);
            } else {
                map.removeLayer(buffer150m);
            }
        });

        const sunanKalijaga1 = L.icon({
            iconUrl: '<?= base_url('marker/sunan_kalijaga.png') ?>',
            iconSize: [25, 35], // ukuran ikon marker
            shadowSize: [50, 64], // bayangan ikon marker
            iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
            popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
        });

        $.getJSON("<?= base_url('lokasisunan/s-kalijaga.geojson') ?>", function(data) {
            L.geoJson(data, {
                    pointToLayer: function(feature, latlng) {
                        return L.marker(latlng, {
                            icon: sunanKalijaga1
                        })
                    }
                })
                .bindPopup("<div style='text-align: center;'>" +
                    "<h6 style='margin-bottom: 8px;'><b>Makam Sunan Kalijaga</b></h6>" +
                    "<img src='<?= base_url('dbmakam/tombs-kalijaga.jpg') ?>' style='width: 100%; border-radius: 8px; object-fit: cover; margin-bottom: 8px;'>" +
                    "</div>" +
                    "<p style='margin: 0 0 4px 0;'><b>Alamat:</b></p>" +
                    "<p style='margin: 0 0 12px 0;'>Jl. Raden Sahid, Kadilangu, Kec. Demak, Kabupaten Demak, Jawa Tengah 59517, Indonesia</p>" +
                    "<div style='text-align: center;'><a href='<?= base_url('Home/ruteSunankalijaga') ?>' style='text-decoration: none; font-weight: bold;'>Lihat Napak Tilas</a></div>", {
                        minWidth: 200,
                        maxWidth: 200
                    })
                .addTo(map);
        });

        /* Tambahkan Compass - hanya jika library tersedia */
        if (typeof L.Control.Compass !== 'undefined') {
            map.addControl(new L.Control.Compass({
                position: 'topleft',
                autoActive: true,
                showDigit: true
            }));
        }

        /* ===== CUSTOM CONTROL UNTUK NAVIGASI KE TAMPILAN RUTE ===== */
        const RouteNavigationControl = L.Control.extend({
            options: {
                position: 'topleft'
            },
            onAdd: function(map) {
                const container = L.DomUtil.create('div', 'route-navigation-control');
                container.style.cssText = `
                    background-color: white;
                    border: 2px solid #ccc;
                    border-radius: 4px;
                    padding: 8px;
                    cursor: pointer;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    margin-top: 15px;
                    width: 38px;
                    height: 37px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 20px;
                    transition: all 0.3s ease;
                `;

                const svgNS = "http://www.w3.org/2000/svg";
                const svg = document.createElementNS(svgNS, "svg");
                svg.setAttributeNS(null, "viewBox", "0 0 50 50");
                svg.setAttributeNS(null, "width", "28");
                svg.setAttributeNS(null, "height", "28");

                const line1 = document.createElementNS(svgNS, "line");
                line1.setAttributeNS(null, "x1", "25");
                line1.setAttributeNS(null, "y1", "5");
                line1.setAttributeNS(null, "x2", "25");
                line1.setAttributeNS(null, "y2", "20");
                line1.setAttributeNS(null, "stroke", "#FF0000");
                line1.setAttributeNS(null, "stroke-width", "3");
                line1.setAttributeNS(null, "stroke-linecap", "round");

                const line2 = document.createElementNS(svgNS, "line");
                line2.setAttributeNS(null, "x1", "25");
                line2.setAttributeNS(null, "y1", "20");
                line2.setAttributeNS(null, "x2", "38");
                line2.setAttributeNS(null, "y2", "35");
                line2.setAttributeNS(null, "stroke", "#FF0000");
                line2.setAttributeNS(null, "stroke-width", "3");
                line2.setAttributeNS(null, "stroke-linecap", "round");

                const line3 = document.createElementNS(svgNS, "line");
                line3.setAttributeNS(null, "x1", "25");
                line3.setAttributeNS(null, "y1", "20");
                line3.setAttributeNS(null, "x2", "12");
                line3.setAttributeNS(null, "y2", "35");
                line3.setAttributeNS(null, "stroke", "#FF0000");
                line3.setAttributeNS(null, "stroke-width", "3");
                line3.setAttributeNS(null, "stroke-linecap", "round");

                const circle = document.createElementNS(svgNS, "circle");
                circle.setAttributeNS(null, "cx", "25");
                circle.setAttributeNS(null, "cy", "20");
                circle.setAttributeNS(null, "r", "4");
                circle.setAttributeNS(null, "fill", "#FF0000");

                svg.appendChild(line1);
                svg.appendChild(line2);
                svg.appendChild(line3);
                svg.appendChild(circle);
                container.appendChild(svg);
                container.title = 'Napak Tilas';

                container.onmouseover = function() {
                    this.style.backgroundColor = '#200096';
                    this.style.boxShadow = '0 2px 8px rgba(3, 0, 0, 0.4)';
                };
                container.onmouseout = function() {
                    this.style.backgroundColor = 'white';
                    this.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';
                };

                L.DomEvent.on(container, 'click', function(e) {
                    L.DomEvent.stopPropagation(e);
                    window.location.href = '<?= base_url('Home/ruteSunankalijaga') ?>';
                });

                return container;
            }
        });

        map.addControl(new RouteNavigationControl());

        // Objek untuk menyimpan marker dan informasi zona
        const markerData = {
            '50m': [],
            '100m': [],
            '150m': [],
            allMarkers: []
        };

        /* Pemetaan Lokasi */
        const lokasi = L.icon({
            iconUrl: '<?= base_url('marker/petilasan.png') ?>',
            iconSize: [25, 25],
            shadowSize: [50, 64],
            iconAnchor: [11, 20],
            popupAnchor: [-1, -20]
        });

        <?php foreach ($lokasi as $key => $value) { ?>
            const distance<?= $key ?> = calculateDistance(centerLat, centerLng, <?= $value['latitude'] ?>, <?= $value['longitude'] ?>);
            const zone<?= $key ?> = getZone(distance<?= $key ?>);

            const marker<?= $key ?> = L.marker([<?= $value['latitude'] ?>, <?= $value['longitude'] ?>], {
                    icon: lokasi,
                    title: '<?= addslashes($value['nama_lokasi']) ?>'
                })
                .bindPopup("<div style='text-align: center;'><img src='<?= base_url('db-fotolokasi/' . $value['foto_lokasi']) ?>' style='width: 100%; border-radius: 8px; object-fit: cover;'></div><br><h6><b><?= $value['nama_lokasi'] ?></b></h6>Alamat:<br><?= $value['alamat_lokasi'] ?><br><p>Zona Radius: <?= $value['zona_radius'] ?>eter</p><p>Wilayah Lokasi: <?= $value['wilayah_lokasi'] ?></p>", {
                    minWidth: 200,
                    maxWidth: 200
                })
                .addTo(map);

            const markerInfo<?= $key ?> = {
                id: <?= $key ?>,
                nama: '<?= addslashes($value['nama_lokasi']) ?>',
                alamat: '<?= addslashes($value['alamat_lokasi']) ?>',
                zona: '<?= $value['zona_radius'] ?>',
                wilayah: '<?= addslashes($value['wilayah_lokasi']) ?>',
                foto: '<?= base_url('db-fotolokasi/' . $value['foto_lokasi']) ?>',
                distance: distance<?= $key ?>,
                marker: marker<?= $key ?>
            };

            markerData.allMarkers.push(markerInfo<?= $key ?>);

            if (zone<?= $key ?>) {
                markerData[zone<?= $key ?>].push(markerInfo<?= $key ?>);
            }

            marker<?= $key ?>.on('click', function() {
                document.querySelectorAll('.marker-item').forEach(el => el.classList.remove('active'));
                const itemEl = document.getElementById('marker-item-<?= $key ?>');
                if (itemEl) itemEl.classList.add('active');
                marker<?= $key ?>.openPopup();
            });
        <?php } ?>

        // Fungsi untuk populate sidebar
        function populateSidebar() {
            const zones = ['50m', '100m', '150m'];

            setTimeout(function() {
                map.invalidateSize();
            }, 500);

            zones.forEach(zone => {
                const countElement = document.getElementById(`count-${zone}`);
                const listElement = document.getElementById(`list-${zone}`);
                const markers = markerData[zone];

                if (countElement) countElement.textContent = markers.length;

                if (markers.length === 0) {
                    listElement.innerHTML = '<div class="zone-empty">Tidak ada marker</div>';
                } else {
                    listElement.innerHTML = markers.map(marker => `
                        <div class="marker-item" id="marker-item-${marker.id}">
                            <div class="marker-name">${marker.nama}</div>
                            <div class="marker-address">${marker.alamat}</div>
                            <div class="marker-zone">Jarak: ${marker.distance}m | ${marker.wilayah}</div>
                        </div>
                    `).join('');

                    markers.forEach(marker => {
                        const itemEl = document.getElementById(`marker-item-${marker.id}`);
                        if (itemEl) {
                            itemEl.addEventListener('click', function() {
                                document.querySelectorAll('.marker-item').forEach(el => el.classList.remove('active'));
                                this.classList.add('active');
                                marker.marker.openPopup();
                                map.setView(marker.marker.getLatLng(), 18);
                            });
                        }
                    });
                }
            });
        }

        populateSidebar();
    });
</script>