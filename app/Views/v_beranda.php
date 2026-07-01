<!-- Library Kompas -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.js') ?>></script>

<!-- Library Geocoder -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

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

    /* CSS untuk Sidebar Panel */
   /*  .sidebar-panel {
        position: fixed;
        right: -400px;
        top: 80px;
        width: 400px;
        height: calc(100vh - 100px);
        background: white;
        box-shadow: -2px 0 10px rgba(0, 0, 0, 0.2);
        overflow-y: auto;
        transition: right 0.3s ease;
        z-index: 1000;
        border-radius: 8px 0 0 8px;
    }

    .sidebar-panel.active {
        right: 0;
    }

    .sidebar-panel-header {
        padding: 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        position: sticky;
        top: 0;
        border-radius: 8px 0 0 0;
    }

    .sidebar-panel-header h3 {
        margin: 0 0 5px 0;
        font-size: 22px;
    }

    .sidebar-panel-header h6 {
        margin: 0;
        font-size: 14px;
        opacity: 0.9;
    }

    .sidebar-panel-close {
        position: absolute;
        right: 20px;
        top: 20px;
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sidebar-panel-close:hover {
        opacity: 0.8;
    }

    .sidebar-panel-content {
        padding: 20px;
    }

    .sidebar-panel-image {
        width: 100%;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .sidebar-panel-info {
        line-height: 1.8;
    }

    .sidebar-panel-info p {
        margin: 10px 0;
        font-size: 14px;
        color: #333;
    }

    .sidebar-panel-link {
        display: inline-block;
        margin-top: 15px;
        padding: 10px 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        transition: opacity 0.3s ease;
    }

    .sidebar-panel-link:hover {
        opacity: 0.9;
        color: white;
    } */
</style>

<div id="map" style="width: 100%; height: 100vh;"></div>

<script>
    /* layer peta */
    var OpenTopoMap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png');

    var Esri_WorldImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');

    var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png');

    var osmHOT = L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png');


    /*  fungsi memanggil peta */
    const map = L.map('map', {
        center: [-7.261375803317802, 110.98589978778973],
        zoom: 8,
        layers: [Esri_WorldImagery]
    });

    /* Membuat custom pane untuk circle marker (z-index lebih tinggi) */
    map.createPane('circlePane');
    map.getPane('circlePane').style.zIndex = 600;

    /* Membuat custom pane untuk marker sunan (z-index paling atas) */
    map.createPane('markerPane');
    map.getPane('markerPane').style.zIndex = 700;

    /*  fungsi memanggil basemaps */
    const baseLayers = {
        'Satellite': Esri_WorldImagery,
        'OpenStreetMapHOT': osmHOT,
        'OpenStreetMap': osm,
        'OpenTopoMap': OpenTopoMap
    };

    /*  fungsi memanggil layer */
    const layerControl = L.control.layers(baseLayers, null, {
        collapse: false
    }).addTo(map);


    /* data geojson polygon provinsi start */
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
    /* data geojson polygon provinsi end */

    /* data geojson polygon kabupaten start */
    $.getJSON("<?= base_url('Kabupaten/Cirebon.geojson') ?>", function(data) {
        L.geoJson(data, {
            style: function(feature) {
                return {

                    fillColor: '#04c2c2',
                    fillOpacity: 1,
                }
            }
        }).addTo(map);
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
        }).addTo(map);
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
        }).addTo(map);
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
        }).addTo(map);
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
        }).addTo(map);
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
        }).addTo(map);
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
        }).addTo(map);
    });
    /* data geojson polygon kabupaten end */


    /* MARKER KUSTOMISASI */

    /* sunan gresik start */
    L.circle([-7.160006715586041, 112.65648983854445], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-7.160006715586041, 112.65648983854445], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-7.160006715586041, 112.65648983854445], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    const sunanGresik1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_gresik.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunangresik.geojson') ?>", function(data) {
        L.geoJson(data, {
                pane: 'markerPane',
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanGresik1
                    })
                }
            })
            .bindPopup("<h4>Sunan Gresik</h4><h6>Maulana Malik Ibrahim</h6>" +
                "<img src='<?= base_url('foto-sunan/sunanGresik.png') ?>' width='150px'>" +
                "<p>Jl. Malik Ibrahim No.52-62<br> Gapuro Sukolilo<br>Bedilan, Kec. Gresik<br>Kabupaten Gresik<br>Jawa Timur 61119</p><p>Indonesia</p>" +
                "<a href='<?= base_url('Home/sunanGresik') ?>'><i>Lihat Analisa Peta<i/></a>")
            .addTo(map);
    });
    /* sunan gresik end */

    /* sunan ampel start */
    L.circle([-7.230362871523353, 112.74290814865138], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-7.230362871523353, 112.74290814865138], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-7.230362871523353, 112.74290814865138], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    const sunanAmpel1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_ampel.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunanampel.geojson') ?>", function(data) {
        L.geoJson(data, {
                pane: 'markerPane',
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanAmpel1
                    })
                }
            })
            .bindPopup("<h4>Sunan Ampel</h4><h6>Raden Rahmat</h6>" +
                "<img src='<?= base_url('foto-sunan/sunanAmpel.png') ?>' width='150px'>" +
                "<p>Jl. Ampel Blumbang No.2 A<br>Ampel<br>Kec.Semampir<br>Kota Surabaya<br>Jawa Timur 60151</p><p>Indonesia</p>" +
                "<a href='<?= base_url('Home/sunanAmpel') ?>'><i>Lihat Analisa Peta<i/></a>")
            .addTo(map);
    });
    /* sunan ampel end */

    /* sunan bonang start */
    L.circle([-6.894738319852633, 112.06332725888412], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.894738319852633, 112.06332725888412], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.894738319852633, 112.06332725888412], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    const sunanBonang1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_bonang.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunanbonang.geojson') ?>", function(data) {
        L.geoJson(data, {
                pane: 'markerPane',
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanBonang1
                    })
                }
            })
            .bindPopup("<h4>Sunan Bonang</h4><h6>Raden Maulana Makdum Ibrahim</h6>" +
                "<img src='<?= base_url('foto-sunan/sunanBonang.png') ?>' width='150px'>" +
                "<p>Gg. IV, Kutorejo, Kec. Tuban<br>Kabupaten Tuban, Jawa Timur 62311</p><p>Indonesia</p>" +
                "<a href='<?= base_url('Home/sunanBonang') ?>'><i>Lihat Analisa Peta<i/></a>")
            .addTo(map);
    });
    /* sunan bonang end */

    /* sunan giri start */
    L.circle([-7.168902408025077, 112.63101888752784], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-7.168902408025077, 112.63101888752784], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-7.168902408025077, 112.63101888752784], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    const sunanGiri1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_giri.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunangiri.geojson') ?>", function(data) {
        L.geoJson(data, {
                pane: 'markerPane',
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanGiri1
                    })
                }
            })
            .bindPopup("<h4>Sunan Giri</h4><h6>Muhammad Ainul Yakin</h6>" +
                "<img src='<?= base_url('foto-sunan/sunanGiri.png') ?>' width='150px'>" +
                "<p>Jl. Sunan Giri, Pedukuhan<br>Kebomas, Kec. Kebomas<br>Kabupaten Gresik, Jawa Timur<br>61124</p><p>Indonesia</p>" +
                "<a href='<?= base_url('Home/sunanGiri') ?>'><i>Lihat Analisa Peta<i/></a>")
            .addTo(map);
    });
    /* sunan giri end */

    /* sunan drajat start */
    L.circle([-6.884395969647292, 112.38924068473803], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.884395969647292, 112.38924068473803], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.884395969647292, 112.38924068473803], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    const sunanDrajat1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_drajat.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunandrajat.geojson') ?>", function(data) {
        L.geoJson(data, {
                pane: 'markerPane',
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanDrajat1
                    })
                }
            })
            .bindPopup("<h4>Sunan Drajat</h4><h6>Raden Qasim</h6>" +
                "<img src='<?= base_url('foto-sunan/sunanDrajat.png') ?>' width='150px'>" +
                "<p>Drajat, Kec. Paciran<br>Kabupaten Lamongan</p><p>Jawa Timur 62264</p><p>Indonesia</p>" +
                "<a href='<?= base_url('Home/sunanDrajat') ?>'><i>Lihat Analisa Peta<i/></a>")
            .addTo(map);
    });
    /* sunan drajat end */

    /* sunan kalijaga start */
    L.circle([-6.896458386427157, 110.64774350827363], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.896458386427157, 110.64774350827363], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.896458386427157, 110.64774350827363], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    const sunanKalijaga1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_kalijaga.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunankalijaga.geojson') ?>", function(data) {
        L.geoJson(data, {
                pane: 'markerPane',
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanKalijaga1
                    })
                }
            })
            .bindPopup("<h4>Sunan Kalijaga</h4><h6>Raden Said</h6>" +
                "<img src='<?= base_url('foto-sunan/sunanKalijaga.png') ?>' width='150px'>" +
                "<p>Jl. Raden Sahid<br>Kadilangu, Kec. Demak<br>Kabupaten Demak<br>Jawa Tengah 59517</p><p>Indonesia</p>" +
                "<a href='<?= base_url('Home/sunanKalijaga') ?>'><i>Lihat Analisa Peta<i/></a>")
            .addTo(map);
    });
    /* sunan kalijaga end */

    /* sunan kudus start */
    L.circle([-6.804206661067091, 110.83288330845177], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.804206661067091, 110.83288330845177], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.804206661067091, 110.83288330845177], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    const sunanKudus1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_kudus.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunankudusbaru.geojson') ?>", function(data) {
        L.geoJson(data, {
                pane: 'markerPane',
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanKudus1
                    })
                }
            })
            .bindPopup("<h4>Sunan Kudus</h4><h6>Ja'far Shadiq</h6>" +
                "<img src='<?= base_url('foto-sunan/sunanKudus.png') ?>' width='150px'>" +
                "<p>Jl. Menara, Pejaten<br>Langgardalem, Kec. Kota Kudus<br> Kabupaten Kudus<br>Jawa Tengah 59315</p><p>Indonesia</p>" +
                "<a href='<?= base_url('Home/sunanKudus') ?>'><i>Lihat Analisa Peta<i/></a>")
            .addTo(map);
    });
    /* sunan kudus end */

    /* sunan muria start */
    L.circle([-6.666241898374171, 110.89890291799763], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.666241898374171, 110.89890291799763], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.666241898374171, 110.89890291799763], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    const sunanMuria1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_muria.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunanmuria.geojson') ?>", function(data) {
        L.geoJson(data, {
                pane: 'markerPane',
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanMuria1
                    })
                }
            })
            .bindPopup("<h4>Sunan Muria</h4><h6>Raden Umar Said</h6>" +
                "<img src='<?= base_url('foto-sunan/sunanMuria.png') ?>' width='150px'>" +
                "<p>Jl. Terminal Wisata<br>Colo, Kec. Dawe<br>Kabupaten Kudus<br>Jawa Tengah 59353</p><p>Indonesia</p>" +
                "<a href='<?= base_url('Home/sunanMuria') ?>'><i>Lihat Analisa Peta<i/></a>")
            .addTo(map);
    });
    /* sunan muria end */

    /* sunan gunungjati start */
    L.circle([-6.671219813367643, 108.54003773675315], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.671219813367643, 108.54003773675315], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    L.circle([-6.671219813367643, 108.54003773675315], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    const sunanGunungjati1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_gunugjati.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunangunungjati.geojson') ?>", function(data) {
        L.geoJson(data, {
                pane: 'markerPane',
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanGunungjati1
                    })
                }
            })
            .bindPopup("<h4>Sunan Gunung Jati</h4><h6>Syarif Hidayatullah</h6>" +
                "<img src='<?= base_url('foto-sunan/sunanGunungjati.png') ?>' width='150px'>" +
                "<p>Jl. Sunan Gn. Jati Astana<br>Kec. Gunungjati, Kabupaten Cirebon<br>Jawa Barat 45151</p><p>Indonesia</p>" +
                "<a href='<?= base_url('Home/sunanGunungjati') ?>'><i>Lihat Analisa Peta<i/></a>")
            .addTo(map);
    });
    /* sunan gunungjati end */


    /* ===== Legenda Peta ===== */
    const legend = L.control({
        position: 'bottomleft'
    });

    legend.onAdd = function(map) {
        const div = L.DomUtil.create('div', 'legend');
        div.id = 'legend-container';

        div.innerHTML = `
            <div class="legend-header">
                <h4>Legenda</h4>
                <span class="legend-toggle-btn">▼</span>
            </div>
            
            <div class="legend-content expanded">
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
            </div>
        `;

        // Tambahan: Fungsi toggle untuk legenda
        L.DomEvent.on(div.querySelector('.legend-header'), 'click', function() {
            const content = div.querySelector('.legend-content');
            const toggleBtn = div.querySelector('.legend-toggle-btn');

            content.classList.toggle('collapsed');
            toggleBtn.classList.toggle('collapsed');
        });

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
    const petilasan = L.icon({
        iconUrl: '<?= base_url('marker/tilas.png') ?>',
        iconSize: [30, 50], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [15.5, 50], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-15.5, -50] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });

    const lokasi = L.icon({
        iconUrl: '<?= base_url('marker/petilasan.png') ?>',
        iconSize: [20, 20], // ukuran ikon marker
        iconAnchor: [15.5, 50], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-15.5, -50] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });

    <?php foreach ($tilas as $key => $value) { ?>
        L.marker([<?= $value['latitude'] ?>, <?= $value['longitude'] ?>], {
                icon: petilasan
            })
            .bindPopup("<image src='<?= base_url('db-foto/' . $value['foto_tilas']) ?>' width='150px'><br><b><?= $value['nama_tilas'] ?></b><br><?= $value['alamat_tilas'] ?><br><p>Zona Radius: <?= $value['zona_radius'] ?> m</p>")
            .addTo(map);
    <?php } ?>

    <?php foreach ($lokasi as $key => $value) { ?>
        L.marker([<?= $value['latitude'] ?>, <?= $value['longitude'] ?>], {
                icon: lokasi
            })
            .bindPopup("<image src='<?= base_url('db-fotolokasi/' . $value['foto_lokasi']) ?>' width='150px'><br><b><?= $value['nama_lokasi'] ?></b><br><?= $value['alamat_lokasi'] ?><br><p>Zona Radius: <?= $value['zona_radius'] ?> m</p><br><p>Wilayah Lokasi: <?= $value['wilayah_lokasi'] ?></p></p>")
            .addTo(map);
    <?php } ?>
</script>