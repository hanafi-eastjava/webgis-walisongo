<!-- Library Kompas -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.js') ?>></script>

<!-- Library Geocoder -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<!-- Legenda CSS -->
<style>
    /* CSS untuk Legend */
    .legend {
        padding: 10px;
        background: white;
        border-radius: 5px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        line-height: 1.5;
    }

    .legend h4 {
        margin: 0 0 10px 0;
        font-size: 14px;
        font-weight: bold;
        color: #333;
    }

    .legend-section {
        margin-bottom: 12px;
    }

    .legend-section-title {
        font-size: 12px;
        font-weight: bold;
        color: #555;
        margin-bottom: 6px;
        text-transform: capitalize;
        border-bottom: 1px solid #ddd;
        padding-bottom: 4px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        margin-bottom: 6px;
        font-size: 12px;
        color: #333;
    }

    .legend-color {
        width: 20px;
        height: 15px;
        margin-right: 8px;
        border: 1px solid #999;
        border-radius: 2px;
    }

    .legend-icon {
        width: 24px;
        height: 35px;
        margin-right: 8px;
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;
    }

    .legend-text {
        flex: 1;
        word-wrap: break-word;
    }

    /* CSS untuk Legend Toggle/Collapsed */
    .legend-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        padding: 5px 0;
        user-select: none;
    }

    .legend-header h4 {
        margin: 0;
        flex: 1;
    }

    .legend-toggle-btn {
        font-size: 18px;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease;
    }

    .legend-toggle-btn.collapsed {
        transform: rotate(-90deg);
    }

    .legend-content {
        max-height: 400px;
        overflow-y: auto;
        transition: max-height 0.3s ease, opacity 0.3s ease;
        opacity: 1;
    }

    .legend-content.collapsed {
        max-height: 0;
        overflow: hidden;
        opacity: 0;
    }
</style>

<div id="map" style="width: 100%; height: 100vh;"></div>

<script>
    /* layer peta */
    var OpenStreetMap = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png');
    var OpenTopoMap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png');
    var Esri_World_Imagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');

    /*  fungsi memanggil peta */
    const map = L.map('map', {
        center: [-7.261859472986883, 110.75249988826471],
        zoom: 8,
        layers: [OpenStreetMap]
    });

    /*  fungsi memanggil basemaps */
    const baseLayers = {
        'Open Street Map': OpenStreetMap,
        'Open Topo Map': OpenTopoMap,
        'Esri World Imagery': Esri_World_Imagery
    };

    /*  fungsi memanggil layer */
    const layerControl = L.control.layers(baseLayers, null, {
        collapsed: false
    }).addTo(map);

    /* data geojson polygon provinsi */
    $.getJSON("<?= base_url('Provinsi/JawaBarat.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#1704c2',
                        /* fillColor: '#1704c2', */
                        fillOpacity: 0.1,
                    }
                }
            })
            .bindPopup("<b>Provinsi Jawa Barat</b><br>" + "Indonesia")
            .addTo(map);
    });

    $.getJSON("<?= base_url('Provinsi/JawaTengah.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#ffe600',
                        /* fillColor: '#ffee00b9', */
                        fillOpacity: 0.1,
                    }
                }
            })
            .bindPopup("<b>Provinsi Jawa Tengah</b><br>" + "Indonesia")
            .addTo(map);
    });

    $.getJSON("<?= base_url('Provinsi/JawaTimur.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#00ff6ab9',
                        /* fillColor: '#00ff6ab9', */
                        fillOpacity: 0.1,
                    }
                }
            })
            .bindPopup("<b>Provinsi Jawa Timur</b><br>" + "Indonesia")
            .addTo(map);
    });

    /* data geojson polygon kabupaten */
    $.getJSON("<?= base_url('Kabupaten/Cirebon.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {

                        fillColor: '#04c2c2',
                        fillOpacity: 1,
                    }
                }
            })
            .bindPopup("<b>Kabupaten Cirebon</b><br>" + "Jawa Barat")
            .addTo(map);
    });

    $.getJSON("<?= base_url('Kabupaten/Demak.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#04c23d',
                        fillColor: '#04c23d',
                        fillOpacity: 1,
                    }
                }
            })
            .bindPopup("<b>Kabupaten Demak</b><br>" + "Jawa Tengah")
            .addTo(map);
    });

    $.getJSON("<?= base_url('Kabupaten/Gresik.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#645a00',
                        fillColor: '#645a00',
                        fillOpacity: 1,
                    }
                }
            })
            .bindPopup("<b>Kabupaten Gresik</b><br>" + "Jawa Timur")
            .addTo(map);
    });

    $.getJSON("<?= base_url('Kabupaten/Kudus.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#000264',
                        fillColor: '#000264',
                        fillOpacity: 1,
                    }
                }
            })
            .bindPopup("<b>Kabupaten Kudus</b><br>" + "Jawa Tengah")
            .addTo(map);
    });

    $.getJSON("<?= base_url('Kabupaten/Lamongan.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#640053',
                        fillColor: '#640053',
                        fillOpacity: 1,
                    }
                }
            })
            .bindPopup("<b>Kabupaten Lamongan</b><br>" + "Jawa Timur")
            .addTo(map);
    });

    $.getJSON("<?= base_url('Kabupaten/Surabaya.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#640000',
                        fillColor: '#640000',
                        fillOpacity: 1,
                    }
                }
            })
            .bindPopup("<b>Kabupaten Surabaya</b><br>" + "Jawa Timur")
            .addTo(map);
    });

    $.getJSON("<?= base_url('Kabupaten/Tuban.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#99cf67',
                        fillColor: '#99cf67',
                        fillOpacity: 1,
                    }
                }
            })
            .bindPopup("<b>Kabupaten Tuban</b><br>" + "Jawa Timur")
            .addTo(map);
    });

    /* marker kustomisasi */
    const sunanGresik1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_gresik.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('lokasisunan/s-gresik.geojson') ?>", function(data) {
        L.geoJson(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanGresik1
                    })
                }
            })
            .bindPopup("<div style='text-align: center;'>" +
                "<h4 style='margin-bottom: 2px;'><b>Sunan Gresik</b></h4>" +
                "<h6 style='margin-top: 0; margin-bottom: 8px;'><i>Maulana Malik Ibrahim</i></h6>" +
                "<img src='<?= base_url('foto-sunan/sunanGresik.png') ?>' style='width: 100%; border-radius: 8px; object-fit: cover; margin-bottom: 8px;'>" +
                "</div>" +
                "<div style='text-align: center;'><a href='<?= base_url('Home/sunanGresik') ?>' style='text-decoration: none; font-weight: bold;'>Lihat Area Lokasi</a></div>", {
                    minWidth: 200,
                    maxWidth: 200
                })
            .addTo(map);
    });

    const sunanAmpel1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_ampel.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('lokasisunan/s-ampel.geojson') ?>", function(data) {
        L.geoJson(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanAmpel1
                    })
                }
            })
            .bindPopup("<div style='text-align: center;'>" +
                "<h4 style='margin-bottom: 2px;'><b>Sunan Ampel</b></h4>" +
                "<h6 style='margin-top: 0; margin-bottom: 8px;'><i>Raden Rahmat</i></h6>" +
                "<img src='<?= base_url('foto-sunan/sunanAmpel.png') ?>' style='width: 100%; border-radius: 8px; object-fit: cover; margin-bottom: 8px;'>" +
                "</div>" +
                "<div style='text-align: center;'><a href='<?= base_url('Home/sunanAmpel') ?>' style='text-decoration: none; font-weight: bold;'>Lihat Area Lokasi</a></div>", {
                    minWidth: 200,
                    maxWidth: 200
                })
            .addTo(map);
    });

    const sunanBonang1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_bonang.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('lokasisunan/s-bonang.geojson') ?>", function(data) {
        L.geoJson(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanBonang1
                    })
                }
            })
            .bindPopup("<div style='text-align: center;'>" +
                "<h4 style='margin-bottom: 2px;'><b>Sunan Bonang</b></h4>" +
                "<h6 style='margin-top: 0; margin-bottom: 8px;'><i>Raden Maulana Makdum Ibrahim</i></h6>" +
                "<img src='<?= base_url('foto-sunan/sunanBonang.png') ?>' style='width: 100%; border-radius: 8px; object-fit: cover; margin-bottom: 8px;'>" +
                "</div>" +
                "<div style='text-align: center;'><a href='<?= base_url('Home/sunanBonang') ?>' style='text-decoration: none; font-weight: bold;'>Lihat Area Lokasi</a></div>", {
                    minWidth: 200,
                    maxWidth: 200
                })
            .addTo(map);
    });

    const sunanGiri1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_giri.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('lokasisunan/s-giri.geojson') ?>", function(data) {
        L.geoJson(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanGiri1
                    })
                }
            })
            .bindPopup("<div style='text-align: center;'>" +
                "<h4 style='margin-bottom: 2px;'><b>Sunan Giri</b></h4>" +
                "<h6 style='margin-top: 0; margin-bottom: 8px;'><i>Muhammad Ainul Yakin</i></h6>" +
                "<img src='<?= base_url('foto-sunan/sunanGiri.png') ?>' style='width: 100%; border-radius: 8px; object-fit: cover; margin-bottom: 8px;'>" +
                "</div>" +
                "<div style='text-align: center;'><a href='<?= base_url('Home/sunanGiri') ?>' style='text-decoration: none; font-weight: bold;'>Lihat Area Lokasi</a></div>", {
                    minWidth: 200,
                    maxWidth: 200
                })
            .addTo(map);
    });

    const sunanDrajat1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_drajat.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('lokasisunan/s-drajat.geojson') ?>", function(data) {
        L.geoJson(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanDrajat1
                    })
                }
            })
            .bindPopup("<div style='text-align: center;'>" +
                "<h4 style='margin-bottom: 2px;'><b>Sunan Drajat</b></h4>" +
                "<h6 style='margin-top: 0; margin-bottom: 8px;'><i>Raden Qasim</i></h6>" +
                "<img src='<?= base_url('foto-sunan/sunanDrajat.png') ?>' style='width: 100%; border-radius: 8px; object-fit: cover; margin-bottom: 8px;'>" +
                "</div>" +
                "<div style='text-align: center;'><a href='<?= base_url('Home/sunanDrajat') ?>' style='text-decoration: none; font-weight: bold;'>Lihat Area Lokasi</a></div>", {
                    minWidth: 200,
                    maxWidth: 200
                })
            .addTo(map);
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
                "<h4 style='margin-bottom: 2px;'><b>Sunan Kalijaga</b></h4>" +
                "<h6 style='margin-top: 0; margin-bottom: 8px;'><i>Raden Said</i></h6>" +
                "<img src='<?= base_url('foto-sunan/sunanKalijaga.png') ?>' style='width: 100%; border-radius: 8px; object-fit: cover; margin-bottom: 8px;'>" +
                "</div>" +
                "<div style='text-align: center;'><a href='<?= base_url('Home/sunanKalijaga') ?>' style='text-decoration: none; font-weight: bold;'>Lihat Area Lokasi</a></div>", {
                    minWidth: 200,
                    maxWidth: 200
                })
            .addTo(map);
    });

    const sunanKudus1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_kudus.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('lokasisunan/s-kudus.geojson') ?>", function(data) {
        L.geoJson(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanKudus1
                    })
                }
            })
            .bindPopup("<div style='text-align: center;'>" +
                "<h4 style='margin-bottom: 2px;'><b>Sunan Kudus</b></h4>" +
                "<h6 style='margin-top: 0; margin-bottom: 8px;'><i>Ja'far Shadiq</i></h6>" +
                "<img src='<?= base_url('foto-sunan/sunanKudus.png') ?>' style='width: 100%; border-radius: 8px; object-fit: cover; margin-bottom: 8px;'>" +
                "</div>" +
                "<div style='text-align: center;'><a href='<?= base_url('Home/sunanKudus') ?>' style='text-decoration: none; font-weight: bold;'>Lihat Area Lokasi</a></div>", {
                    minWidth: 200,
                    maxWidth: 200
                })
            .addTo(map);
    });

    const sunanMuria1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_muria.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('lokasisunan/s-muria.geojson') ?>", function(data) {
        L.geoJson(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanMuria1
                    })
                }
            })
            .bindPopup("<div style='text-align: center;'>" +
                "<h4 style='margin-bottom: 2px;'><b>Sunan Muria</b></h4>" +
                "<h6 style='margin-top: 0; margin-bottom: 8px;'><i>Raden Umar Said</i></h6>" +
                "<img src='<?= base_url('foto-sunan/sunanMuria.png') ?>' style='width: 100%; border-radius: 8px; object-fit: cover; margin-bottom: 8px;'>" +
                "</div>" +
                "<div style='text-align: center;'><a href='<?= base_url('Home/sunanMuria') ?>' style='text-decoration: none; font-weight: bold;'>Lihat Area Lokasi</a></div>", {
                    minWidth: 200,
                    maxWidth: 200
                })
            .addTo(map);
    });

    const sunanGunungjati1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_gunugjati.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('lokasisunan/s-gunungjati.geojson') ?>", function(data) {
        L.geoJson(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanGunungjati1
                    })
                }
            })
            .bindPopup("<div style='text-align: center;'>" +
                "<h4 style='margin-bottom: 2px;'><b>Sunan Gunung Jati</b></h4>" +
                "<h6 style='margin-top: 0; margin-bottom: 8px;'><i>Syarif Hidayatullah</i></h6>" +
                "<img src='<?= base_url('foto-sunan/sunanGunungjati.png') ?>' style='width: 100%; border-radius: 8px; object-fit: cover; margin-bottom: 8px;'>" +
                "</div>" +
                "<div style='text-align: center;'><a href='<?= base_url('Home/sunanGunungjati') ?>' style='text-decoration: none; font-weight: bold;'>Lihat Area Lokasi</a></div>", {
                    minWidth: 200,
                    maxWidth: 200
                })
            .addTo(map);
    });

    /* ===== Legenda Peta ===== */
    const legend = L.control({
        position: 'bottomright'
    });

    legend.onAdd = function(map) {
        const div = L.DomUtil.create('div', 'legend');
        div.id = 'legend-container';

        div.innerHTML = `
            <div class="legend-header">
                <h4>Legenda</h4>
                <span class="legend-toggle-btn">▼</span>
            </div>
            
            <div class="legend-content collapsed">
                <!-- Bagian Provinsi -->
            <div class="legend-section">
                <div class="legend-section-title">Batas Wilayah Provinsi</div>
                
                <div class="legend-item">
                    <div class="legend-color" style="border: 2px solid #1704c2;"></div>
                    <span class="legend-text">Jawa Barat</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-color" style="border: 2px solid #ffe600;"></div>
                    <span class="legend-text">Jawa Tengah</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-color" style="border: 2px solid #00ff6ab9;"></div>
                    <span class="legend-text">Jawa Timur</span>
                </div>
            </div>

                <!-- Bagian Kabupaten -->
            <div class="legend-section">
                <div class="legend-section-title">Batas Wilayah Kabupaten</div>
                
                <div class="legend-item">
                    <div class="legend-color" style="background-color: #04c2c2; border: none;"></div>
                    <span class="legend-text">Cirebon</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-color" style="background-color: #04c23d; border: none;"></div>
                    <span class="legend-text">Demak</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-color" style="background-color: #645a00; border: none;"></div>
                    <span class="legend-text">Gresik</span>
                </div>

                <div class="legend-item">
                    <div class="legend-color" style="background-color: #000264; border: none;"></div>
                    <span class="legend-text">Kudus</span>
                </div>

                <div class="legend-item">
                    <div class="legend-color" style="background-color: #640053; border: none;"></div>
                    <span class="legend-text">Lamongan</span>
                </div>

                <div class="legend-item">
                    <div class="legend-color" style="background-color: #640000; border: none;"></div>
                    <span class="legend-text">Surabaya</span>
                </div>

                <div class="legend-item">
                    <div class="legend-color" style="background-color: #99cf67; border: none;"></div>
                    <span class="legend-text">Tuban</span>
                </div>
            </div>

            <!-- Bagian Markers -->
            <div class="legend-section">
                <div class="legend-section-title">Lokasi Walisongo</div>
                
                <div class="legend-item">
                    <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_gresik.png') ?>');"></div>
                    <span class="legend-text">Sunan Gresik</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_ampel.png') ?>');"></div>
                    <span class="legend-text">Sunan Ampel</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_bonang.png') ?>');"></div>
                    <span class="legend-text">Sunan Bonang</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_giri.png') ?>');"></div>
                    <span class="legend-text">Sunan Giri</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_drajat.png') ?>');"></div>
                    <span class="legend-text">Sunan Drajat</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_kalijaga.png') ?>');"></div>
                    <span class="legend-text">Sunan Kalijaga</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_kudus.png') ?>');"></div>
                    <span class="legend-text">Sunan Kudus</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_muria.png') ?>');"></div>
                    <span class="legend-text">Sunan Muria</span>
                </div>
                
                <div class="legend-item">
                    <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_gunugjati.png') ?>');"></div>
                    <span class="legend-text">Sunan Gunung Jati</span>
                </div>
            </div>
            
            <!-- Bagian Markers -->
            <div class="legend-section">
                <div class="legend-section-title">Titik Area Lokasi</div>

                <div class="legend-item">
                    <div class="legend-icon" style="background-image: url('<?= base_url('marker/petilasan.png') ?>');"></div>
                    <span class="legend-text">Lokasi Dalam Zona</span>
                </div>

            </div>
            </div>
        `;

        // Tambahan: Fungsi toggle untuk legenda
        L.DomEvent.on(div.querySelector('.legend-header'), 'click', function() {
            const content = div.querySelector('.legend-content');
            const toggleBtn = div.querySelector('.legend-toggle-btn');

            content.classList.toggle('collapsed');
            toggleBtn.classList.toggle('collapsed');
        });

        // Mencegah klik dan sentuhan (swipe) tembus ke peta
        L.DomEvent.disableClickPropagation(div);
        // Mencegah guliran mouse (scroll) tembus ke peta
        L.DomEvent.disableScrollPropagation(div);

        return div;
    };
    legend.addTo(map);

    /* fungsi memanggil search/geocoding */
    L.Control.geocoder({
        position: 'topleft',
        defaultMarkGeocode: true,
        geocoder: L.Control.Geocoder.nominatim()
    }).addTo(map);

    /* fungsi memanggil kompas */
    map.addControl(new L.Control.Compass({
        position: 'topleft',
        autoActive: true,
        showDigit: true
    }));

    /* Pemetaan Lokasi */
    /* const petilasan = L.icon({
        iconUrl: '<?= base_url('marker/tilas.png') ?>',
        iconSize: [30, 50], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [15.5, 50], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-15.5, -50] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    }); */

    const lokasi = L.icon({
        iconUrl: '<?= base_url('marker/petilasan.png') ?>',
        iconSize: [30, 30], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [15.5, 50], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-15.5, -50] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });

    /* <?php foreach ($tilas as $key => $value) { ?>
        L.marker([<?= $value['latitude'] ?>, <?= $value['longitude'] ?>], {
                icon: petilasan
            })
            .bindPopup("<image src='<?= base_url('db-foto/' . $value['foto_tilas']) ?>' width='150px'><br><b><?= $value['nama_tilas'] ?></b><br><?= $value['alamat_tilas'] ?><br><p>Zona Radius: <?= $value['zona_radius'] ?> m</p>")
            .addTo(map);
    <?php } ?> */

    <?php foreach ($lokasi as $key => $value) { ?>
        L.marker([<?= $value['latitude'] ?>, <?= $value['longitude'] ?>], {
                icon: lokasi
            })
            .bindPopup("<div style='text-align: center;'><img src='<?= base_url('db-fotolokasi/' . $value['foto_lokasi']) ?>' style='width: 100%; border-radius: 8px; object-fit: cover;'></div><br><h6><b><?= $value['nama_lokasi'] ?></b></h6>Alamat:<br><?= $value['alamat_lokasi'] ?><br><p>Zona Radius: <?= $value['zona_radius'] ?>eter</p><p>Wilayah Lokasi: <?= $value['wilayah_lokasi'] ?></p>", {
                minWidth: 200,
                maxWidth: 200
            })
            .addTo(map);
    <?php } ?>
</script>