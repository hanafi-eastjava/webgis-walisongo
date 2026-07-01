<!-- Library Kompas -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.js') ?>></script>

<!-- Library Minimap -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/minimap.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/minimap.js') ?>></script>

<!-- Library Geocoder -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<link rel="stylesheet" href="<?= base_url('css/info-modal.css') ?>" />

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

    .legend-color-radius {
        width: 15px;
        height: 15px;
        margin-right: 8px;
        border: 1px solid #999;
        border-radius: 100px;
    }

    .legend-icon {
        width: 24px;
        height: 35px;
        margin-right: 8px;
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;
    }

    .legend-checkbox {
        margin-right: 8px;
        cursor: pointer;
        width: 16px;
        height: 16px;
        accent-color: #0227ca;
    }

    .legend-item-wrapper {
        display: flex;
        align-items: center;
        gap: 5px;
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
        color: #0227ca;
    }

    .legend-toggle-btn.collapsed {
        transform: rotate(-90deg);
    }

    .legend-content {
        max-height: 270px;
        overflow-y: auto;
        transition: max-height 0.3s ease, opacity 0.3s ease;
        opacity: 1;
    }

    .legend-content.collapsed {
        max-height: 0;
        overflow: hidden;
        opacity: 0;
    }

    /* Posisi legend di kiri dan vertikal tengah */
    /*   .leaflet-left .legend {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        max-width: 300px;
        z-index: 1000;
    } */

    /* CSS untuk Sidebar Panel */
    .sidebar-panel {
        position: fixed;
        right: -400px;
        top: 150px;
        width: 300px;
        height: calc(100vh - 160px);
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
        background: linear-gradient(135deg, #0227ca 0%, #1e04b3 100%);
        color: white;
        position: sticky;
        top: 0;
    }

    .sidebar-panel-header h3 {
        margin: 0 0 5px 0;
        font-size: 22px;
    }

    .sidebar-panel-header h6 {
        margin: 0;
        font-size: 14px;
        opacity: 0.9;
        font-style: italic;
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

    .sidebar-panel-header-subtitle-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    .sidebar-panel-marker-icon {
        width: 24px;
        height: 35px;
        object-fit: contain;
        flex-shrink: 0;
    }

    .sidebar-panel-info {
        line-height: 1.8;
    }

    .sidebar-panel-info p {
        margin: 10px 0;
        font-size: 14px;
        color: #333;
        text-align: justify;
    }

    .sidebar-panel-link {
        display: inline-block;
        margin-top: 10px;
        padding: 5px 10px;
        background: linear-gradient(135deg, #0227ca 0%, #1e04b3 100%);
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: none;
        transition: opacity 0.3s ease;
    }

    .sidebar-panel-link:hover {
        opacity: 0.9;
        color: white;
    }
</style>

<div id="map" style="width: 100%; height: 100vh;"></div>

<!-- Sidebar Panel untuk Informasi Detail Sunan -->
<div class="sidebar-panel" id="sidebarPanel">
    <div class="sidebar-panel-header">
        <button class="sidebar-panel-close" onclick="closeSidebar()">×</button>
        <h3 id="panelTitle">Sunan</h3>
        <div class="sidebar-panel-header-subtitle-wrapper">
            <h6 id="panelSubtitle" style="margin: 0;">Nama Sunan</h6>
            <img id="panelMarkerIcon" class="sidebar-panel-marker-icon" src="" alt="Marker Icon">
        </div>
    </div>
    <div class="sidebar-panel-content">
        <img id="panelImage" class="sidebar-panel-image" src="" alt="Foto Sunan">
        <div class="sidebar-panel-info">
            <p id="panelAddress"></p>
            <a id="panelLink" class="sidebar-panel-link" target="_blank" href="#">Lihat Analisa Peta</a>
        </div>
    </div>
</div>

<div id="infoModal" class="info-modal-overlay">
    <div class="info-modal-content">
        <div class="info-modal-header">
            <h2>Informasi</h2>
        </div>
        <div class="info-modal-body">
            <img src="<?= base_url('fotos/logo-icon.png') ?>" alt="Logo WebGIS" class="info-modal-logo">

            <p>Peta yang ditampilkan didalam sistem ini merupakan visualisasi spasial pemetaan tilas Walisongo. Data historis dan batasan wilayah berdasarkan referensi dari beberapa kutipan (Buku, Artikel Penelitian dan Situs Informasi lainnya), dikumpulkan dan diolah menggunakan metodologi pemetaan terkini.</p>

            <div class="info-modal-checkbox">
                <input type="checkbox" id="understandCheckbox">
                <label for="understandCheckbox">Saya mengerti</label>
            </div>
        </div>
        <div class="info-modal-footer">
            <button id="closeModalBtn" class="btn-tutup" disabled>Tutup</button>
        </div>
    </div>
</div>

<script>
    /* Object untuk menyimpan semua layers */
    var allLayers = {
        provinces: {},
        districts: {},
        sunans: {},
        radiusZones: {}
    };

    /* layer peta */
    var Esri_WorldImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');

    var Carto_DB = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png');

    var OpenStreetMap = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png');

    var Google_Hybrid = L.tileLayer('http://mt0.google.com/vt/lyrs=y&hl=en&x={x}&y={y}&z={z}&s=Ga');

    var National_Geomap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}');

    /*  fungsi memanggil peta */
    const map = L.map('map', {
        center: [-7.261859472986883, 110.75249988826471],
        zoom: 8,
        layers: [Google_Hybrid]
    });

    /* Fungsi memanggil skala peta */
    L.control.scale({
        maxWidth: 200,
        position: 'topright'
    }).addTo(map);

    /* Membuat custom pane untuk provinsi (z-index paling rendah) */
    map.createPane('provincePane');
    map.getPane('provincePane').style.zIndex = 200;

    /* Membuat custom pane untuk kabupaten (z-index lebih tinggi) */
    map.createPane('districtPane');
    map.getPane('districtPane').style.zIndex = 200;

    /* Membuat custom pane untuk circle marker (z-index lebih tinggi) */
    map.createPane('circlePane');
    map.getPane('circlePane').style.zIndex = 400;

    /* Membuat custom pane untuk marker sunan (z-index paling atas) */
    /* map.createPane('markerPane');
    map.getPane('markerPane').style.zIndex = 700; */

    var isMobile = window.innerWidth <= 768;

    var miniMap = new L.Control.MiniMap(National_Geomap, {
        toggleDisplay: true, // Wajib diaktifkan agar tombol minimize/maximize muncul
        minimized: isMobile // otomatis mengecil (minimize) jika dibuka di mobile
    }).addTo(map);

    /*  fungsi memanggil basemaps */
    const baseLayers = {
        'Google Hybrid': Google_Hybrid,
        'Esri World Imagery': Esri_WorldImagery,
        'CartoDB': Carto_DB,
        'Open Street Map': OpenStreetMap
    };

    /*  fungsi memanggil layer */
    const layerControl = L.control.layers(baseLayers, null, {
        collapse: false
    }).addTo(map);

    var InfoControl = L.Control.extend({
        options: {
            position: 'topright' // Agar otomatis berada di bawah basemap control
        },

        onAdd: function(map) {
            // Buat container dengan class bawaan leaflet agar styling menyatu
            var container = L.DomUtil.create('div', 'leaflet-bar leaflet-control');

            // Buat elemen anchor/tombol
            var button = L.DomUtil.create('a', 'leaflet-control-info', container);
            button.innerHTML = 'i';
            button.href = '#';
            button.title = 'Informasi Kebijakan & Sistem';

            // Cegah peta ikut tergeser atau ter-klik saat tombol 'i' ditekan
            L.DomEvent.disableClickPropagation(button);

            // Event ketika tombol 'i' diklik
            L.DomEvent.on(button, 'click', function(e) {
                e.preventDefault();
                // Tampilkan modal
                document.getElementById('infoModal').classList.add('active');
            });

            return container;
        }
    });

    // Masukkan tombol ke dalam peta
    map.addControl(new InfoControl());

    // Chechbox Modal Informasi
    const understandCheckbox = document.getElementById('understandCheckbox');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const infoModal = document.getElementById('infoModal');

    // Aktifkan tombol tutup hanya jika checkbox dicentang
    understandCheckbox.addEventListener('change', function() {
        closeModalBtn.disabled = !this.checked;
    });

    // Tutup modal ketika tombol diklik, lalu hilangkan centang untuk sesi berikutnya
    closeModalBtn.addEventListener('click', function() {
        infoModal.classList.remove('active');
        understandCheckbox.checked = false; // Reset checkbox
        closeModalBtn.disabled = true; // Reset tombol tutup
    });

    /* Fungsi untuk menampilkan sidebar dengan informasi sunan */
    function showSidebar(title, subtitle, imageSrc, address, detailLink, markerImageUrl) {
        document.getElementById('panelTitle').textContent = title;
        document.getElementById('panelSubtitle').textContent = subtitle;
        document.getElementById('panelImage').src = imageSrc;
        document.getElementById('panelAddress').innerHTML = address;
        document.getElementById('panelLink').href = detailLink;
        document.getElementById('panelMarkerIcon').src = markerImageUrl ? markerImageUrl : '';
        document.getElementById('sidebarPanel').classList.add('active');
    }

    /* Fungsi untuk menutup sidebar */
    function closeSidebar() {
        document.getElementById('sidebarPanel').classList.remove('active');
    }

    /* data geojson polygon provinsi start */
    $.getJSON("<?= base_url('Provinsi/JawaBarat.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                pane: 'provincePane',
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
        allLayers.provinces['jawa-barat'] = layer;
    });

    $.getJSON("<?= base_url('Provinsi/JawaTengah.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                pane: 'provincePane',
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
        allLayers.provinces['jawa-tengah'] = layer;
    });

    $.getJSON("<?= base_url('Provinsi/JawaTimur.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                pane: 'provincePane',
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
        allLayers.provinces['jawa-timur'] = layer;
    });
    /* data geojson polygon provinsi end */

    /* ===== Fungsi untuk menambahkan hover effect pada polygon kabupaten ===== */
    function addDistrictHoverEffect(layer, districtName) {
        layer.eachLayer(function(featureLayer) {
            featureLayer.on('mouseover', function(e) {
                // Highlight effect saat hover
                featureLayer.setStyle({
                    fillOpacity: 0.7,
                    weight: 3,
                    dashArray: ''
                });
                featureLayer.bringToFront();

                // Tampilkan tooltip
                featureLayer.bindTooltip(districtName, {
                    permanent: false,
                    direction: 'top',
                    className: 'district-tooltip'
                }).openTooltip();
            });

            featureLayer.on('mouseout', function(e) {
                // Reset style ke normal
                layer.resetStyle(featureLayer);

                // Tutup tooltip
                featureLayer.closeTooltip();
            });
        });
    }

    /* ===== Tambahkan CSS untuk tooltip kabupaten ===== */
    const tooltipStyle = document.createElement('style');
    tooltipStyle.innerHTML = `
        .district-tooltip {
            background-color: rgba(0, 0, 0, 0.85);
            color: white;
            border-radius: 4px;
            padding: 5px 10px;
            font-size: 10px;
            font-weight: bold;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }
        .district-tooltip::before {
            border-top-color: rgba(0, 0, 0, 0.85);
        }
    `;
    document.head.appendChild(tooltipStyle);

    /* data geojson polygon kabupaten start */
    $.getJSON("<?= base_url('Kabupaten/Cirebon.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
            pane: 'districtPane',
            style: function(feature) {
                return {
                    fillColor: '#04c2c2',
                    fillOpacity: 1,
                }
            }
        }).addTo(map);
        addDistrictHoverEffect(layer, 'Kabupaten Cirebon');
        allLayers.districts['cirebon'] = layer;
    });

    $.getJSON("<?= base_url('Kabupaten/Demak.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
            pane: 'districtPane',
            style: function(feature) {
                return {
                    color: '#04c23d',
                    fillColor: '#04c23d',
                    fillOpacity: 1,
                }
            }
        }).addTo(map);
        addDistrictHoverEffect(layer, 'Kabupaten Demak');
        allLayers.districts['demak'] = layer;
    });

    $.getJSON("<?= base_url('Kabupaten/Gresik.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
            pane: 'districtPane',
            style: function(feature) {
                return {
                    color: '#645a00',
                    fillColor: '#645a00',
                    fillOpacity: 1,
                }
            }
        }).addTo(map);
        addDistrictHoverEffect(layer, 'Kabupaten Gresik');
        allLayers.districts['gresik'] = layer;
    });

    $.getJSON("<?= base_url('Kabupaten/Kudus.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
            pane: 'districtPane',
            style: function(feature) {
                return {
                    color: '#000264',
                    fillColor: '#000264',
                    fillOpacity: 1,
                }
            }
        }).addTo(map);
        addDistrictHoverEffect(layer, 'Kabupaten Kudus');
        allLayers.districts['kudus'] = layer;
    });

    $.getJSON("<?= base_url('Kabupaten/Lamongan.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
            pane: 'districtPane',
            style: function(feature) {
                return {
                    color: '#640053',
                    fillColor: '#640053',
                    fillOpacity: 1,
                }
            }
        }).addTo(map);
        addDistrictHoverEffect(layer, 'Kabupaten Lamongan');
        allLayers.districts['lamongan'] = layer;
    });

    $.getJSON("<?= base_url('Kabupaten/Tuban.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
            pane: 'districtPane',
            style: function(feature) {
                return {
                    color: '#99cf67',
                    fillColor: '#99cf67',
                    fillOpacity: 1,
                }
            }
        }).addTo(map);
        addDistrictHoverEffect(layer, 'Kabupaten Tuban');
        allLayers.districts['tuban'] = layer;
    });

    $.getJSON("<?= base_url('Kabupaten/Surabaya.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
            pane: 'districtPane',
            style: function(feature) {
                return {
                    color: '#640000',
                    fillColor: '#640000',
                    fillOpacity: 1,
                }
            }
        }).addTo(map);
        addDistrictHoverEffect(layer, 'Kota Surabaya');
        allLayers.districts['surabaya'] = layer;
    });
    /* data geojson polygon kabupaten end */

    /* MARKER KUSTOMISASI */

    /* sunan gresik start */
    var gresikCircle1 = L.circle([-7.160006715586041, 112.65648983854445], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var gresikCircle2 = L.circle([-7.160006715586041, 112.65648983854445], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var gresikCircle3 = L.circle([-7.160006715586041, 112.65648983854445], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    allLayers.radiusZones['gresik'] = [gresikCircle1, gresikCircle2, gresikCircle3];

    const sunanGresik1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_gresik.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunangresik.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                /* pane: 'markerPane', */
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanGresik1
                    })
                },
                onEachFeature: function(feature, layer) {
                    layer.on('click', function() {
                        showSidebar(
                            'Sunan Gresik',
                            'Maulana Malik Ibrahim',
                            '<?= base_url('foto-sunan/sunanGresik.png') ?>',
                            '<b>Kilat Sejarah</b><br>Syaikh tertua Walisongo yang berasal dari Kashan, Persia. Pendekatan dakwahnya berfokus pada asimilasi humanis lewat perdagangan, pertanian (irigasi modern), dan pengobatan herbal gratis. Beliau merangkul kasta-kasta rendah Hindu dengan kesetaraan sosial (egalitarianisme). Batu nisannya bergaya tulisan kaligrafi kufi timbul yang diimpor dari Gujarat/Persia.',
                            '<?= base_url('Home/ruteSunangresik') ?>',
                            '<?= base_url('marker/sunan_gresik.png') ?>'
                        );
                    });
                }
            })
            .addTo(map);
        allLayers.sunans['gresik'] = layer;
    });
    /* sunan gresik end */

    /* sunan ampel start */
    var ampelCircle1 = L.circle([-7.230362871523353, 112.74290814865138], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var ampelCircle2 = L.circle([-7.230362871523353, 112.74290814865138], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var ampelCircle3 = L.circle([-7.230362871523353, 112.74290814865138], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    allLayers.radiusZones['ampel'] = [ampelCircle1, ampelCircle2, ampelCircle3];

    const sunanAmpel1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_ampel.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunanampel.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                /* pane: 'markerPane', */
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanAmpel1
                    })
                },
                onEachFeature: function(feature, layer) {
                    layer.on('click', function() {
                        showSidebar(
                            'Sunan Ampel',
                            'Raden Rahmat',
                            '<?= base_url('foto-sunan/sunanAmpel.png') ?>',
                            '<b>Kilat Sejarah</b><br>Putra dari Syaikh Ibrahim Asmarakandi dan Dewi Candrawulan (kakak permaisuri Majapahit Darawati asal Champa). Ia adalah konseptor, pendiri, dan sesepuh dewan Walisongo. Sunan Ampel merumuskan filsafat moral legendaris pembentuk karakter masyarakat: Moh Limo (moh main, moh ngombe, moh maling, moh madat, moh madon). Ia menginisiasi berdirinya Kesultanan Demak dan melantik Raden Patah sebagai Sultan pertamanya.',
                            '<?= base_url('Home/ruteSunanampel') ?>',
                            '<?= base_url('marker/sunan_ampel.png') ?>'
                        );
                    });
                }
            })
            .addTo(map);
        allLayers.sunans['ampel'] = layer;
    });
    /* sunan ampel end */

    /* sunan bonang start */
    var bonangCircle1 = L.circle([-6.894738319852633, 112.06332725888412], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var bonangCircle2 = L.circle([-6.894738319852633, 112.06332725888412], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var bonangCircle3 = L.circle([-6.894738319852633, 112.06332725888412], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    allLayers.radiusZones['bonang'] = [bonangCircle1, bonangCircle2, bonangCircle3];

    const sunanBonang1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_bonang.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunanbonang.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                /* pane: 'markerPane', */
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanBonang1
                    })
                },
                onEachFeature: function(feature, layer) {
                    layer.on('click', function() {
                        showSidebar(
                            'Sunan Bonang',
                            'Raden Maulana Makdum Ibrahim',
                            '<?= base_url('foto-sunan/sunanBonang.png') ?>',
                            '<b>Kilat Sejarah</b><br>Putra Sunan Ampel dan Nyai Ageng Manila (putri Bupati Tuban). Bonang adalah ahli ushuluddin, fikih, sastra, dan musik. Ia memodifikasi gamelan Hindu dengan menambahkan instrumen "bonang" yang menghasilkan bunyi ketukan bergaung zikir. Ia adalah penggubah lagu religi legendaris Tamba Ati (Tombo Ati) dan naskah sufistik monumental Suluk Wujil yang mengulas hakikat ketuhanan.',
                            '<?= base_url('Home/ruteSunanbonang') ?>',
                            '<?= base_url('marker/sunan_bonang.png') ?>'
                        );
                    });
                }
            })
            .addTo(map);
        allLayers.sunans['bonang'] = layer;
    });
    /* sunan bonang end */

    /* sunan giri start */
    var giriCircle1 = L.circle([-7.168902408025077, 112.63101888752784], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var giriCircle2 = L.circle([-7.168902408025077, 112.63101888752784], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var giriCircle3 = L.circle([-7.168902408025077, 112.63101888752784], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    allLayers.radiusZones['giri'] = [giriCircle1, giriCircle2, giriCircle3];

    const sunanGiri1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_giri.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunangiri.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                /* pane: 'markerPane', */
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanGiri1
                    })
                },
                onEachFeature: function(feature, layer) {
                    layer.on('click', function() {
                        showSidebar(
                            'Sunan Giri',
                            'Muhammad Ainul Yakin',
                            '<?= base_url('foto-sunan/sunanGiri.png') ?>',
                            '<b>Kilat Sejarah</b><br>Putra dari Maulana Ishaq dan Dewi Sekardadu (putri Prabu Menak Sembuyu, Blambangan). Bergelar Prabu Satmata (salah satu nama Dewa Syiwa) dan Pandhito Ratu (pemegang otoritas spiritual dan politik). Kerajaannya di Giri Kedaton diakui sebagai pusat fatwa dan legitimasi politik raja-raja Islam di Jawa (Demak, Pajang, Mataram). Beliau menciptakan permainan anak-anak bernilai filosofis seperti Cublak-cublak Suweng, Jelungan, dan Jamuran.',
                            '<?= base_url('Home/ruteSunangiri') ?>',
                            '<?= base_url('marker/sunan_giri.png') ?>'
                        );
                    });
                }
            })
            .addTo(map);
        allLayers.sunans['giri'] = layer;
    });
    /* sunan giri end */

    /* sunan drajat start */
    var drajatCircle1 = L.circle([-6.884395969647292, 112.38924068473803], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var drajatCircle2 = L.circle([-6.884395969647292, 112.38924068473803], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var drajatCircle3 = L.circle([-6.884395969647292, 112.38924068473803], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    allLayers.radiusZones['drajat'] = [drajatCircle1, drajatCircle2, drajatCircle3];

    const sunanDrajat1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_drajat.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunandrajat.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                /* pane: 'markerPane', */
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanDrajat1
                    })
                },
                onEachFeature: function(feature, layer) {
                    layer.on('click', function() {
                        showSidebar(
                            'Sunan Drajat',
                            'Raden Qasim',
                            '<?= base_url('foto-sunan/sunanDrajat.png') ?>',
                            '<b>Kilat Sejarah</b><br>Putra bungsu Sunan Ampel dan adik Sunan Bonang. Pendekatan dakwahnya sangat bertumpu pada filantropi, jaminan sosial, dan pengentasan kemiskinan sebelum mengenalkan akidah Islam. Ia merumuskan ajaran sosial luhur Pepali Pitu (Tujuh Dasar Ajaran), salah satunya yang paling abadi: "Menehono teken marang wong kang wuto, menehono mangan marang wong kang luwe, menehono busono marang wong kang mudo, menehono ngiyup marang wong kang kaudanan." Ia juga pencipta tembang macapat Pangkur.',
                            '<?= base_url('Home/ruteSunandrajat') ?>',
                            '<?= base_url('marker/sunan_drajat.png') ?>'
                        );
                    });
                }
            })
            .addTo(map);
        allLayers.sunans['drajat'] = layer;
    });
    /* sunan drajat end */

    /* sunan kalijaga start */
    var kalijagaCircle1 = L.circle([-6.896458386427157, 110.64774350827363], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var kalijagaCircle2 = L.circle([-6.896458386427157, 110.64774350827363], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var kalijagaCircle3 = L.circle([-6.896458386427157, 110.64774350827363], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    allLayers.radiusZones['kalijaga'] = [kalijagaCircle1, kalijagaCircle2, kalijagaCircle3];

    const sunanKalijaga1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_kalijaga.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunankalijaga.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                /* pane: 'markerPane', */
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanKalijaga1
                    })
                },
                onEachFeature: function(feature, layer) {
                    layer.on('click', function() {
                        showSidebar(
                            'Sunan Kalijaga',
                            'Raden Mas Syahid',
                            '<?= base_url('foto-sunan/sunanKalijaga.png') ?>',
                            '<b>Kilat Sejarah</b><br>Merupakan putra Tumenggung Wilatikta (Bupati Tuban). Ia adalah maestro asimilasi budaya Jawa-Islam. Memodifikasi pertunjukan wayang purwa dari bentuk mirip manusia menjadi pipih/dekoratif, menciptakan karakter punakawan (Semar, Gareng, Petruk, Bagong), dan menyisipkan ajaran tauhid lewat lakon Dewa Ruci serta jimat Kalimosodo (Kalimat Syahadat). Ia juga menggubah lagu Lir-Ilir dan Kidung Rumeksa ing Wengi.',
                            '<?= base_url('Home/ruteSunankalijaga') ?>',
                            '<?= base_url('marker/sunan_kalijaga.png') ?>'
                        );
                    });
                }
            })
            .addTo(map);
        allLayers.sunans['kalijaga'] = layer;
    });
    /* sunan kalijaga end */

    /* sunan kudus start */
    var kudusCircle1 = L.circle([-6.804206661067091, 110.83288330845177], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var kudusCircle2 = L.circle([-6.804206661067091, 110.83288330845177], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var kudusCircle3 = L.circle([-6.804206661067091, 110.83288330845177], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    allLayers.radiusZones['kudus'] = [kudusCircle1, kudusCircle2, kudusCircle3];

    const sunanKudus1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_kudus.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunankudusbaru.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                /* pane: 'markerPane', */
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanKudus1
                    })
                },
                onEachFeature: function(feature, layer) {
                    layer.on('click', function() {
                        showSidebar(
                            'Sunan Kudus',
                            'Ja\'far Shadiq',
                            '<?= base_url('foto-sunan/sunanKudus.png') ?>',
                            '<b>Kilat Sejarah</b><br>Putra dari Sunan Ngudung (Usman Haji). Sunan Kudus sangat toleran terhadap sensitivitas umat Hindu-Buddha. Ia melarang penyembelihan sapi di wilayah Kudus pada Idul Adha (diganti kerbau) sebagai bentuk penghormatan bagi umat Hindu. Ia juga mendesain tempat wudhu berpancuran delapan dengan arca kepala Kebo Gumarang di atasnya untuk menghormati ajaran Buddha (Asta Sanghika Marga / Jalan Berlipat Delapan).',
                            '<?= base_url('Home/ruteSunankudus') ?>',
                            '<?= base_url('marker/sunan_kudus.png') ?>'
                        );
                    });
                }
            })
            .addTo(map);
        allLayers.sunans['kudus'] = layer;
    });
    /* sunan kudus end */

    /* sunan muria start */
    var muriaCircle1 = L.circle([-6.666241898374171, 110.89890291799763], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var muriaCircle2 = L.circle([-6.666241898374171, 110.89890291799763], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var muriaCircle3 = L.circle([-6.666241898374171, 110.89890291799763], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    allLayers.radiusZones['muria'] = [muriaCircle1, muriaCircle2, muriaCircle3];

    const sunanMuria1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_muria.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunanmuria.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                /* pane: 'markerPane', */
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanMuria1
                    })
                },
                onEachFeature: function(feature, layer) {
                    layer.on('click', function() {
                        showSidebar(
                            'Sunan Muria',
                            'Raden Umar Said',
                            '<?= base_url('foto-sunan/sunanMuria.png') ?>',
                            '<b>Kilat Sejarah</b><br>Merupakan putra dari Sunan Kalijaga dan Dewi Sarah. Metode dakwahnya berfokus pada rakyat jelata, petani, nelayan, dan pedagang kecil (tapa ngeli - menghanyutkan diri ke masyarakat bawah). Ia mendidik masyarakat cara bercocok tanam dan melaut. Sunan Muria melestarikan dawah budaya sang ayah dengan piawai mendalang serta menggubah tembang cilik (Sekar Alit) berjenis Sinom dan Kinanthi.',
                            '<?= base_url('Home/ruteSunanmuria') ?>',
                            '<?= base_url('marker/sunan_muria.png') ?>'
                        );
                    });
                }
            })
            .addTo(map);
        allLayers.sunans['muria'] = layer;
    });
    /* sunan muria end */

    /* sunan gunungjati start */
    var gunungjatiCircle1 = L.circle([-6.671219813367643, 108.54003773675315], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var gunungjatiCircle2 = L.circle([-6.671219813367643, 108.54003773675315], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);
    var gunungjatiCircle3 = L.circle([-6.671219813367643, 108.54003773675315], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
        pane: 'circlePane'
    }).addTo(map);

    allLayers.radiusZones['gunungjati'] = [gunungjatiCircle1, gunungjatiCircle2, gunungjatiCircle3];

    const sunanGunungjati1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_gunugjati.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });
    $.getJSON("<?= base_url('Tilas/sunangunungjati.geojson') ?>", function(data) {
        var layer = L.geoJson(data, {
                /* pane: 'markerPane', */
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanGunungjati1
                    })
                },
                onEachFeature: function(feature, layer) {
                    layer.on('click', function() {
                        showSidebar(
                            'Sunan Gunung Jati',
                            'Syarif Hidayatullah',
                            '<?= base_url('foto-sunan/sunanGunungjati.png') ?>',
                            '<b>Kilat Sejarah</b><br>Syarif Hidayatullah merupakan putra dari Sultan Syarif Abdullah (Mesir) dan Nyai Rara Santang (putri Prabu Siliwangi dari Pajajaran). Ia mengintegrasikan dawah kultural dengan kekuasaan politik resmi, mendirikan Kesultanan Cirebon dan Banten. Ia dikenal menggalang kekuatan dengan tokoh-tokoh kedigdayaan lokal (seperti Ki Dipati Keling dan Nyimas Gandasari) serta merangkul komunitas Tionghoa melalui pernikahannya dengan Putri Ong Tien (piring keramik dinasti Ming dipasang pada dinding makamnya).',
                            '<?= base_url('Home/ruteSunangunungjati') ?>',
                            '<?= base_url('marker/sunan_gunugjati.png') ?>'
                        );
                    });
                }
            })
            .addTo(map);
        allLayers.sunans['gunungjati'] = layer;
    });
    /* sunan gunungjati end */


    /* ===== Legenda Peta ===== */
    const legend = L.control({
        position: 'bottomleft'
    });

    legend.onAdd = function(map) {
        const div = L.DomUtil.create('div', 'legend');
        div.id = 'legend-container';

        // Tentukan class CSS awal berdasarkan ukuran layar (mobile/desktop)
        const contentClass = isMobile ? 'legend-content collapsed' : 'legend-content';
        const btnClass = isMobile ? 'legend-toggle-btn collapsed' : 'legend-toggle-btn';

        div.innerHTML = `
            <div class="legend-header">
                <h4>Legenda</h4>
                <span class="${btnClass}">▼</span>
            </div>
            
            <div class="${contentClass}">
                <!-- Bagian Provinsi -->
            <div class="legend-section">
                <div class="legend-section-title">Batas Wilayah Provinsi</div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="jawa-barat" data-layer-group="provinces" checked>
                        <div class="legend-color" style="border: 2px solid #1704c2;"></div>
                        <span class="legend-text">Jawa Barat</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="jawa-tengah" data-layer-group="provinces" checked>
                        <div class="legend-color" style="border: 2px solid #ffe600;"></div>
                        <span class="legend-text">Jawa Tengah</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="jawa-timur" data-layer-group="provinces" checked>
                        <div class="legend-color" style="border: 2px solid #00ff6ab9;"></div>
                        <span class="legend-text">Jawa Timur</span>
                    </div>
                </div>
            </div>

                <!-- Bagian Kabupaten -->
            <div class="legend-section">
                <div class="legend-section-title">Batas Wilayah Kabupaten</div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="cirebon" data-layer-group="districts" checked>
                        <div class="legend-color" style="background-color: #04c2c2; border: none;"></div>
                        <span class="legend-text">Cirebon</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="demak" data-layer-group="districts" checked>
                        <div class="legend-color" style="background-color: #04c23d; border: none;"></div>
                        <span class="legend-text">Demak</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="gresik" data-layer-group="districts" checked>
                        <div class="legend-color" style="background-color: #645a00; border: none;"></div>
                        <span class="legend-text">Gresik</span>
                    </div>
                </div>

                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="kudus" data-layer-group="districts" checked>
                        <div class="legend-color" style="background-color: #000264; border: none;"></div>
                        <span class="legend-text">Kudus</span>
                    </div>
                </div>

                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="lamongan" data-layer-group="districts" checked>
                        <div class="legend-color" style="background-color: #640053; border: none;"></div>
                        <span class="legend-text">Lamongan</span>
                    </div>
                </div>

                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="surabaya" data-layer-group="districts" checked>
                        <div class="legend-color" style="background-color: #640000; border: none;"></div>
                        <span class="legend-text">Surabaya</span>
                    </div>
                </div>

                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="tuban" data-layer-group="districts" checked>
                        <div class="legend-color" style="background-color: #99cf67; border: none;"></div>
                        <span class="legend-text">Tuban</span>
                    </div>
                </div>
            </div>

            <!-- Bagian Markers -->
            <div class="legend-section">
                <div class="legend-section-title">Lokasi Walisongo</div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="gresik" data-layer-group="sunans" checked>
                        <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_gresik.png') ?>'); margin-right: 0;"></div>
                        <span class="legend-text">Sunan Gresik</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="ampel" data-layer-group="sunans" checked>
                        <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_ampel.png') ?>'); margin-right: 0;"></div>
                        <span class="legend-text">Sunan Ampel</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="bonang" data-layer-group="sunans" checked>
                        <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_bonang.png') ?>'); margin-right: 0;"></div>
                        <span class="legend-text">Sunan Bonang</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="giri" data-layer-group="sunans" checked>
                        <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_giri.png') ?>'); margin-right: 0;"></div>
                        <span class="legend-text">Sunan Giri</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="drajat" data-layer-group="sunans" checked>
                        <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_drajat.png') ?>'); margin-right: 0;"></div>
                        <span class="legend-text">Sunan Drajat</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="kalijaga" data-layer-group="sunans" checked>
                        <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_kalijaga.png') ?>'); margin-right: 0;"></div>
                        <span class="legend-text">Sunan Kalijaga</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="kudus" data-layer-group="sunans" checked>
                        <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_kudus.png') ?>'); margin-right: 0;"></div>
                        <span class="legend-text">Sunan Kudus</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="muria" data-layer-group="sunans" checked>
                        <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_muria.png') ?>'); margin-right: 0;"></div>
                        <span class="legend-text">Sunan Muria</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="gunungjati" data-layer-group="sunans" checked>
                        <div class="legend-icon" style="background-image: url('<?= base_url('marker/sunan_gunugjati.png') ?>'); margin-right: 0;"></div>
                        <span class="legend-text">Sunan Gunung Jati</span>
                    </div>
                </div>

                <!-- legenda untuk titik lokasi (legenda_titik_lokasi.txt) -->

                <!-- Bagian Zona Radius -->
            <div class="legend-section">
                <div class="legend-section-title">Zona Radius</div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="radius-50" data-layer-group="radiusZones" checked>
                        <div class="legend-color-radius" style="border: 3px solid #e96b05;"></div>
                        <span class="legend-text">50 meter</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="radius-100" data-layer-group="radiusZones" checked>
                        <div class="legend-color-radius" style="border: 3px solid #fcad04;"></div>
                        <span class="legend-text">100 meter</span>
                    </div>
                </div>
                
                <div class="legend-item">
                    <div class="legend-item-wrapper">
                        <input type="checkbox" class="legend-checkbox" data-layer="radius-150" data-layer-group="radiusZones" checked>
                        <div class="legend-color-radius" style="border: 3px solid #ffe600;"></div>
                        <span class="legend-text">150 meter</span>
                    </div>
                </div>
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

    /* Fungsi untuk toggle visibility layer berdasarkan checkbox */
    function toggleLayerVisibility(layerGroup, layerId, isChecked) {
        if (layerGroup === 'provinces' || layerGroup === 'districts') {
            const layer = allLayers[layerGroup][layerId];
            if (layer) {
                if (isChecked) {
                    map.addLayer(layer);
                } else {
                    map.removeLayer(layer);
                }
            }
        } else if (layerGroup === 'sunans') {
            const layer = allLayers.sunans[layerId];
            if (layer) {
                if (isChecked) {
                    map.addLayer(layer);
                } else {
                    map.removeLayer(layer);
                }
            }
        } else if (layerGroup === 'radiusZones') {
            const radiusIndex = parseInt(layerId.split('-')[1]) / 50 - 1;
            for (let key in allLayers.radiusZones) {
                const circleArray = allLayers.radiusZones[key];
                if (circleArray && circleArray[radiusIndex]) {
                    const circle = circleArray[radiusIndex];
                    if (isChecked) {
                        map.addLayer(circle);
                    } else {
                        map.removeLayer(circle);
                    }
                }
            }
        }
    }

    /* Event listener untuk checkbox di legend */
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('legend-checkbox')) {
            const layerId = e.target.getAttribute('data-layer');
            const layerGroup = e.target.getAttribute('data-layer-group');
            const isChecked = e.target.checked;

            toggleLayerVisibility(layerGroup, layerId, isChecked);
        }
    });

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
</script>