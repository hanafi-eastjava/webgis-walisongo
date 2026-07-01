<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.js') ?>></script>

<script async src="https://static.theasys.io/embed.js"></script>

<style>
    .custom-modal-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .custom-modal-overlay {
        position: absolute;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .custom-modal-box {
        position: relative;
        background: #ffffff;
        border-radius: 8px;
        padding: 24px;
        max-width: 750px;
        width: 90%;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        z-index: 10000;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .custom-modal-title {
        font-family: 'Arial', sans-serif;
        font-size: 1.6rem;
        font-weight: bold;
        color: #333333;
        margin-bottom: 15px;
    }

    .custom-modal-body {
        width: 100%;
        margin-bottom: 20px;
    }

    .custom-modal-body iframe {
        width: 100%;
        height: 350px; /* Ukuran default untuk tampilan Desktop / Laptop */
        border-radius: 4px;
    }

    .btn-tutup-modal {
        background-color: #200096;
        color: white;
        border: none;
        padding: 10px 35px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-tutup-modal:hover {
        background-color: #5a2dfd;
    }

    .leaflet-routing-container {
        display: none !important;
    }

    /* =======================================================
       KUSTOMISASI POPUP LEAFLET AGAR RESPONSIF
       ======================================================= */
    .info-popup-container {
        text-align: center;
        width: 260px; /* Lebar default untuk Desktop */
    }
    
    .info-popup-title {
        margin: 0 0 10px 0;
        font-family: Arial, sans-serif;
        color: #151c80;
        font-size: 15px;
        font-weight: bold;
    }
    
    .info-popup-img {
        width: 100%;
        height: 140px;
        object-fit: cover; /* Menjaga rasio foto agar tidak gepeng */
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        margin-bottom: 8px;
    }
    
    .info-popup-desc {
        margin: 0;
        font-size: 13px;
        color: #000000;
        line-height: 1.4;
    }

    /* Penyesuaian khusus untuk layar HP (Masukkan ke media query yang sudah ada) */
    @media (max-width: 768px) {
        .info-popup-container {
            width: 200px; /* Dipersempit agar muat di tengah layar tanpa nabrak tombol */
        }
        .info-popup-title {
            font-size: 13px;
            margin-bottom: 6px;
        }
        .info-popup-img {
            height: 90px; /* Gambar dipendekkan agar hemat ruang */
            margin-bottom: 6px;
        }
        .info-popup-desc {
            font-size: 11px;
            max-height: 75px; /* Membatasi ruang teks agar popup tidak terlalu tinggi */
            overflow-y: auto; /* Memunculkan scroll bar otomatis jika teks sangat panjang */
            padding-right: 4px;
        }
        
        /* Memperkecil margin bawaan (ruang putih) Leaflet Popup */
        .leaflet-popup-content {
            margin: 10px 12px;
        }

        /* 2. Menyesuaikan teks judul modal */
        .custom-modal-title {
            font-size: 1.25rem;
            margin-bottom: 10px;
        }

        .custom-modal-body {
            margin-bottom: 15px;
        }

        /* 3. MENGUBAH UKURAN IFRAME MENJADI PERSEGI PANJANG (LANDSCAPE) IDEAL DI HP */
        .custom-modal-body iframe {
            height: 210px;       /* Diturunkan dari 350px agar rasionya pas (seperti video/landscape) */
        }

        /* 4. Menyesuaikan ukuran tombol Tutup */
        .btn-tutup-modal {
            padding: 8px 30px;
            font-size: 14px;
        }

        /* 5. Optimasi tampilan Controller Napak Tilas di bagian bawah layar HP */
        #tourController {
            width: 85%;
            padding: 10px 15px;
            bottom: 20px;
            font-size: 12px;
            display: flex;
            justify-content: space-between;
            box-sizing: border-box;
        }
        
        #tourController span {
            margin-right: 5px;
            font-size: 13px;
        }

        #tourController button {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .leaflet-top.leaflet-right {
            max-width: 140px;
        }
    }
</style>

<div id="map" style="width: 100%; height: 100vh;"></div>

<div id="panoramaModal" class="custom-modal-container" style="display: none;">
    <div class="custom-modal-overlay" onclick="closePanoramaModal()"></div>
    <div class="custom-modal-box">
        <div class="custom-modal-title">Sunan Kudus Virtual Panorama</div>
        <div class="custom-modal-body">
            <iframe id="panoramaIframe" src="https://www.theasys.io/viewer/gbJkl7QouijCARajbRdnp6eFWRXyTI" allowfullscreen="true" frameborder="0" scrolling="no" allow="vr;gyroscope;accelerometer" style="border:none;"></iframe>
        </div>
        <button class="btn-tutup-modal" onclick="closePanoramaModal()">Tutup</button>
    </div>
</div>

<div id="ceritaModal" class="custom-modal-container" style="display: none;">
    <div class="custom-modal-overlay" onclick="closeCeritaModal()"></div>
    <div class="custom-modal-box">
        <div class="custom-modal-title">Cerita Kilat Sunan Kudus</div>
        <div class="custom-modal-body">
            <iframe id="ceritaIframe" src="" allowfullscreen="true" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" style="border:none;"></iframe>
        </div>
        <button class="btn-tutup-modal" onclick="closeCeritaModal()">Tutup</button>
    </div>
</div>

<div id="tourController" style="display: none; position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); z-index: 10000; background: rgba(255, 255, 255, 0.95); padding: 12px 24px; border-radius: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); text-align: center; border: 2px solid #200096; align-items: center; justify-content: center;">
    <span style="font-weight: bold; margin-right: 15px; font-family: Arial, sans-serif; color: #333;">Struktur Napak Tilas</span>
    <button onclick="nextTourStep()" style="background-color: #200096; color: white; border: none; padding: 8px 16px; font-size: 14px; font-weight: bold; border-radius: 15px; cursor: pointer; margin-right: 8px; transition: 0.2s;">Lanjut</button>
    <button onclick="stopTour()" style="background-color: #dc2626; color: white; border: none; padding: 8px 16px; font-size: 14px; font-weight: bold; border-radius: 15px; cursor: pointer; transition: 0.2s;">Berhenti</button>
</div>

<script>
    var Carto_DB = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png');
    var Esri_WorldImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');
    var OpenStreetMap = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png');

    const map = L.map('map', {
        center: [-6.8041913910259275, 110.83283748997007],
        maxZoom: 17,
        layers: [Carto_DB]
    });

    // === VARIABEL GLOBAL UNTUK FITUR NAPAK TILAS ===
    let palembangLayer = null;
    let routeMarkers = [];
    let currentTourStep = -1;
    let isTourActive = false;

    /* Fungsi memanggil skala peta */
    L.control.scale({
        maxWidth: 200,
        position: 'bottomleft'
    }).addTo(map);

    const baseLayers = {
        'CartoDB': Carto_DB,
        'Esri World Imagery': Esri_WorldImagery,
        'Open Street Map': OpenStreetMap
    };

    // Control layer untuk Basemap (Posisi default kanan atas / topright)
    const layerControl = L.control.layers(baseLayers, null, {
        collapse: false
    }).addTo(map);

    // ===== KUSTOM KONTROL BARU: TOMBOL "KILAT NAPAK TILAS" (VIRTUAL PANORAMA) =====
    const PanoramaControl = L.Control.extend({
        options: {
            position: 'topright' // Menempatkannya di sisi kanan atas peta
        },
        onAdd: function(map) {
            const container = L.DomUtil.create('div', 'panorama-control');
            container.style.cssText = `
                background-color: white;
                border: 2px solid #ccc;
                border-radius: 4px;
                padding: 6px;
                cursor: pointer;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.36);
                margin-top: 10px;
                width: 48px;
                height: 45px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s ease;
            `;

            // Teks petunjuk saat kursor diarahkan (Hover text)
            container.title = 'Kilat Napak Tilas';

            // Elemen Ikon SVG berbentuk susunan batu bata (Brick Grid)
            container.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="#e2e8f0" stroke="#475569" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="3" width="9" height="5" rx="0.5" />
                    <rect x="13" y="3" width="9" height="5" rx="0.5" />
                    <rect x="2" y="10" width="4" height="5" rx="0.5" />
                    <rect x="8" y="10" width="8" height="5" rx="0.5" />
                    <rect x="18" y="10" width="4" height="5" rx="0.5" />
                    <rect x="2" y="17" width="9" height="5" rx="0.5" />
                    <rect x="13" y="17" width="9" height="5" rx="0.5" />
                </svg>
            `;

            // Efek perubahan warna latar belakang saat di-hover kursor
            container.onmouseover = function() {
                this.style.backgroundColor = '#200096';
                this.style.borderColor = '#fafafa';
            };
            container.onmouseout = function() {
                this.style.backgroundColor = 'white';
                this.style.borderColor = '#ccc';
            };

            // Aksi klik langsung memicu fungsi pembukaan jendela panorama tanpa checkbox
            L.DomEvent.on(container, 'click', function(e) {
                L.DomEvent.stopPropagation(e);
                openPanoramaModal();
            });

            return container;
        }
    });

    // Ditambahkan setelah layerControl basemap agar otomatis tersusun tepat di bawahnya
    map.addControl(new PanoramaControl());

    // ===== KUSTOM KONTROL BARU: TOMBOL "CERITA KILAT" (YOUTUBE) =====
    const CeritaControl = L.Control.extend({
        options: {
            position: 'topright' // Karena ditaruh setelah PanoramaControl, otomatis akan tersusun di bawahnya
        },
        onAdd: function(map) {
            const container = L.DomUtil.create('div', 'cerita-control');
            container.style.cssText = `
                background-color: white;
                border: 2px solid #ccc;
                border-radius: 4px;
                padding: 6px;
                cursor: pointer;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.36);
                margin-top: 10px;
                width: 48px;
                height: 45px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s ease;
            `;

            container.title = 'Cerita Kilat';

            // Elemen Ikon SVG berbentuk Jam/Waktu sesuai permintaan
            container.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#475569" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            `;

            container.onmouseover = function() {
                this.style.backgroundColor = '#200096';
                this.style.borderColor = '#fafafa';
                // Opsional: mengubah warna ikon jam menjadi putih saat di hover
                this.querySelector('svg').style.stroke = '#ffffff';
            };
            container.onmouseout = function() {
                this.style.backgroundColor = 'white';
                this.style.borderColor = '#ccc';
                // Mengembalikan warna ikon
                this.querySelector('svg').style.stroke = '#475569';
            };

            L.DomEvent.on(container, 'click', function(e) {
                L.DomEvent.stopPropagation(e);
                openCeritaModal();
            });

            return container;
        }
    });

    // Menambahkan tombol ke dalam peta (berada tepat di bawah Kilat Napak Tilas)
    map.addControl(new CeritaControl());

    // Fungsi utilitas membuka modal pop-up dan me-load ulang iframe
    function openPanoramaModal() {
        const iframe = document.getElementById('panoramaIframe');
        // Jika iframe kosong, isi kembali dengan link theasys
        if (!iframe.src || iframe.src === window.location.href) {
            iframe.src = "https://www.theasys.io/viewer/gbJkl7QouijCARajbRdnp6eFWRXyTI";
        }
        document.getElementById('panoramaModal').style.display = 'flex';
    }

    // Fungsi utilitas menutup modal pop-up dan menghentikan proses panorama
    function closePanoramaModal() {
        document.getElementById('panoramaModal').style.display = 'none';
        // Hapus source agar proses 360 berhenti dan tidak memakan RAM/Audio di belakang layar
        document.getElementById('panoramaIframe').src = "";
    }

    // Fungsi utilitas membuka modal Cerita Kilat (YouTube)
    function openCeritaModal() {
        const iframe = document.getElementById('ceritaIframe');
        // Jika iframe kosong, isi dengan link YouTube
        // PASTIKAN ANDA MENGGANTI LINK DI BAWAH INI DENGAN LINK EMBED YOUTUBE YANG BENAR
        if (!iframe.src || iframe.src === window.location.href) {
            iframe.src = "https://www.youtube.com/embed/ss0JgDSlVRU?si=6yIH7gSpE-zq7TPp"; 
        }
        document.getElementById('ceritaModal').style.display = 'flex';
    }

    // Fungsi utilitas menutup modal dan menghentikan video
    function closeCeritaModal() {
        document.getElementById('ceritaModal').style.display = 'none';
        // Hapus source agar video berhenti dan tidak bersuara di belakang layar
        document.getElementById('ceritaIframe').src = ""; 
    }
    // ==============================================================================

    $.getJSON("<?= base_url('Provinsi/desanganguk.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#cc6600',
                        fillColor: '#cc6600',
                        fillOpacity: 1,
                    }
                }
            })
            .bindPopup("Desa Nganguk (Kudus)")
            .addTo(map);
    });

    $.getJSON("<?= base_url('Provinsi/demak.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#fffb00',
                        fillColor: '#fffb00',
                        fillOpacity: 1,
                    }
                }
            })
            .bindPopup("Demak (Jawa Tengah)")
            .addTo(map);
    });

    /*
        $.getJSON("<?= base_url('Provinsi/ampel.geojson') ?>", function(data) {
            palembangLayer = L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#249b00',
                        fillColor: '#249b00',
                        fillOpacity: 1,
                    }
                }
            });
            palembangLayer.bindPopup("Ampel Denta")
            .addTo(map);
        }); */

    // 1. MENYIAPKAN DATASET LOKASI (NAMA, KOORDINAT, FOTO, DESKRIPSI) UNTUK SETIAP TITIK RUTE
    const dataLokasi = [{
            nama: "Desa Nganguk (Kudus)",
            lat: -6.806015762536981,
            lng: 110.85171954719185,
            foto: "<?= base_url('dbmakam/desakudus.jpeg') ?>",
            deskripsi: "Sebelum berdakwah secara mandiri, Raden Ja'far Shadiq belajar kepada Kyai Telingsing di Desa Tajug (Desa Nganguk saat ini). Di tempat ini ia mendalami ajaran Islam, seni ukir, dan keterampilan pertukangan, yang kemudian menjadi dasar akulturasi budaya Tionghoa, Jawa, dan Islam dalam dakwahnya."
        },
        {
            nama: "Masjid Tiban Nganguk (Kudus)",
            lat: -6.8083297228006225,
            lng: 110.84696639514095,
            foto: "<?= base_url('dbmakam/masjidtiban.jpg') ?>",
            deskripsi: "Untuk menghormati gurunya, Kyai Telingsing, Raden Ja'far Shadiq mendirikan Masjid Tiban Nganguk Wali. Masjid ini lahir dari kisah pertemuan spiritual antara murid dan guru yang saling menunggu (nganguk), serta menjadi simbol akulturasi budaya Tionghoa, Jawa, dan Islam."
        },
        {
            nama: "Masjid Agung Demak",
            lat: -6.89477174806836,
            lng: 110.63766903874881,
            foto: "<?= base_url('dbmakam/masjiddemak.jpg') ?>",
            deskripsi: "Di pusat pemerintahan Demak, Ja'far Shadiq mengabdi secara total sebagai Imam Besar kelima Masjid Agung Demak menggantikan ayahnya, Sunan Ngudung (Usman Haji), yang gugur dalam pertempuran."
        },
        {
            nama: "Demak (Jawa Tengah)",
            lat: -6.892620448350223,
            lng: 110.63789174155998,
            foto: "<?= base_url('dbmakam/demak.jpg') ?>",
            deskripsi: "Di Demak, ia tidak hanya memegang otoritas keagamaan sebagai qadli (hakim agung kesultanan) yang merumuskan undang-undang hukum Angger-Angger Surya Ngalam, tetapi juga dipercaya sebagai Senapati (Panglima Perang) Demak yang memimpin ekspedisi militer menundukkan sisa-sisa pertahanan Majapahit di pedalaman Daha Kediri."
        },
        {
            nama: "Masjid Al-Aqsha & Menara Kudus",
            lat: -6.804175878388436,
            lng: 110.83285458987457,
            foto: "<?= base_url('dbmakam/masjidmenarakudus.jpg') ?>",
            deskripsi: "Setelah kembali ke Desa Tajug, Raden Ja'far Shadiq mendirikan Masjid Al-Aqsha pada tahun 1549 M dan mengubah nama wilayah tersebut menjadi Kudus. Kompleks masjid ini, termasuk Menara Kudus, menjadi pusat dakwah yang mencerminkan akulturasi budaya Islam, Hindu, dan Buddha serta pendekatan toleran dalam penyebaran Islam."
        },
        {
            nama: "Makam Sunan Kudus",
            lat: -6.803938581870735,
            lng: 110.83221961958468,
            foto: "<?= base_url('dbmakam/tombs-kudus.png') ?>",
            deskripsi: "Pada tahun 1550 M, Sunan Kudus telah mencapai usia senja setelah menghabiskan puluhan tahun mengabdi sebagai ulama, dewan Wali Songo, pendidik, dan panglima perang Kesultanan Demak."
        }
    ];

    // 2. MENGUBAH DATASET MENJADI FORMAT WAYPOINT LEAFLET
    const titikRute = dataLokasi.map(lokasi => L.latLng(lokasi.lat, lokasi.lng));

    // 3. MENAMPILKAN RUTE & MEMBUAT CUSTOM MARKER BERISI POPUP FOTO
    L.Routing.control({
        waypoints: titikRute,
        routeWhileDragging: false,
        addWaypoints: false, 
        show: false, // Memastikan panel instruksi teks tidak muncul
        
        createMarker: function(i, waypoint, n) {
            const info = dataLokasi[i];

            // Struktur HTML kini memanggil class CSS yang sudah kita atur di atas
            const isiPopup = `
                <div class="info-popup-container">
                    <h4 class="info-popup-title">${info.nama}</h4>
                    <img src="${info.foto}" alt="${info.nama}" class="info-popup-img">
                    <div class="info-popup-desc">${info.deskripsi}</div>
                </div>
            `;

            const marker = L.marker(waypoint.latLng);
            
            // PERBAIKAN PADDING: Mencegah kamera menempatkan popup di balik tombol UI
            marker.bindPopup(isiPopup, {
                autoPanPaddingTopLeft: [50, 50],     // Jarak aman dari atas & tombol layer kiri
                autoPanPaddingBottomRight: [50, 100] // Jarak aman 100px dari bawah agar tidak tertutup controller Tour
            });
            
            routeMarkers[i] = marker;
            return marker;
        }
    }).addTo(map);

    /* fungsi memanggil kompas */
    map.addControl(new L.Control.Compass({
        position: 'topleft',
        autoActive: true,
        showDigit: true
    }));

    /* ===== CUSTOM CONTROL UNTUK NAVIGASI KE TAMPILAN LOKASI ===== */
    const NavigationControl = L.Control.extend({
        options: {
            position: 'topleft'
        },
        onAdd: function(map) {
            const container = L.DomUtil.create('div', 'navigation-control');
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

            const circle1 = document.createElementNS(svgNS, "circle");
            circle1.setAttributeNS(null, "cx", "25");
            circle1.setAttributeNS(null, "cy", "25");
            circle1.setAttributeNS(null, "r", "30");
            circle1.setAttributeNS(null, "fill", "#ffe600");
            circle1.setAttributeNS(null, "opacity", "0.7");

            const circle2 = document.createElementNS(svgNS, "circle");
            circle2.setAttributeNS(null, "cx", "25");
            circle2.setAttributeNS(null, "cy", "25");
            circle2.setAttributeNS(null, "r", "20");
            circle2.setAttributeNS(null, "fill", "#fcad04");
            circle2.setAttributeNS(null, "opacity", "0.8");

            const circle3 = document.createElementNS(svgNS, "circle");
            circle3.setAttributeNS(null, "cx", "25");
            circle3.setAttributeNS(null, "cy", "25");
            circle3.setAttributeNS(null, "r", "10");
            circle3.setAttributeNS(null, "fill", "#f7923f");
            circle3.setAttributeNS(null, "opacity", "0.9");

            svg.appendChild(circle1);
            svg.appendChild(circle2);
            svg.appendChild(circle3);
            container.appendChild(svg);
            container.title = 'Area Lokasi';

            container.onmouseover = function() {
                this.style.backgroundColor = '#200096';
                this.style.boxShadow = '0 2px 8px rgba(222, 222, 241)';
            };
            container.onmouseout = function() {
                this.style.backgroundColor = 'white';
                this.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';
            };

            L.DomEvent.on(container, 'click', function(e) {
                L.DomEvent.stopPropagation(e);
                window.location.href = '<?= base_url('Home/sunanKudus') ?>';
            });

            return container;
        }
    });

    map.addControl(new NavigationControl());
    /* ===== AKHIR CUSTOM CONTROL NAVIGASI ===== */

    /* ========================================================
       FITUR STRUKTUR NAPAK TILAS (SEQUENTIAL TOUR)
       ======================================================== */

    // Fungsi memulai tur
    function startTour() {
        isTourActive = true;
        currentTourStep = -1;
        document.getElementById('tourController').style.display = 'flex';
        nextTourStep(); // Panggil langkah pertama
    }

    // Fungsi menghentikan tur
    function stopTour() {
        isTourActive = false;
        currentTourStep = -1;
        document.getElementById('tourController').style.display = 'none';
        map.closePopup();
    }

    // Fungsi maju ke lokasi selanjutnya
    function nextTourStep() {
        if (!isTourActive) return;

        currentTourStep++;
        map.closePopup(); // Tutup popup sebelumnya

        // Urutan 0: GeoJSON Palembang
        if (currentTourStep === 0) {
            if (palembangLayer) {
                // Animasi terbang menyesuaikan batas wilayah GeoJSON
                map.flyToBounds(palembangLayer.getBounds(), {
                    padding: [50, 50],
                    duration: 2
                });
                // Tunggu 2 detik sampai animasi selesai, baru buka popup
                setTimeout(() => {
                    if (isTourActive) palembangLayer.getLayers()[0].openPopup();
                }, 2100);
            }
        }
        // Urutan 1-5: Marker Pelabuhan sampai Makam Sunan Kudus
        else if (currentTourStep >= 1 && currentTourStep <= 6) {
            let markerIndex = currentTourStep - 1; // Index array dimulai dari 0
            if (routeMarkers[markerIndex]) {
                // Animasi terbang mendekati koordinat marker
                map.flyTo(routeMarkers[markerIndex].getLatLng(), 16, {
                    duration: 2
                });
                setTimeout(() => {
                    if (isTourActive) routeMarkers[markerIndex].openPopup();
                }, 2100);
            }
        }
        // Jika sudah melewati urutan ke-6
        else {
            alert("Perjalanan Napak Tilas telah selesai!");
            stopTour();
        }
    }

    // Event Listener: Tombol 'Enter' di Keyboard
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Enter' && isTourActive) {
            event.preventDefault(); // Mencegah scroll halaman saat enter ditekan
            nextTourStep();
        }
    });

    /* KUSTOM KONTROL BARU: STRUKTUR NAPAK TILAS */
    const TourSequenceControl = L.Control.extend({
        options: {
            position: 'topleft' // Disusun di bawah kontrol yang sudah ada
        },
        onAdd: function(map) {
            const container = L.DomUtil.create('div', 'tour-sequence-control');
            container.style.cssText = `
                background-color: white;
                border: 2px solid #ccc;
                border-radius: 4px;
                padding: 6px;
                cursor: pointer;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                margin-top: 10px;
                width: 38px;
                height: 37px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s ease;
            `;

            container.title = 'Struktur Napak Tilas';

            // Ikon SVG melambangkan Rute Perjalanan / Alur
            container.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 18l6-6-6-6"/>
                    <circle cx="5" cy="12" r="2" fill="#2563eb"/>
                    <circle cx="19" cy="12" r="2" fill="#2563eb"/>
                </svg>
            `;

            container.onmouseover = function() {
                this.style.backgroundColor = '#200096';
                this.style.borderColor = '#222, 222, 241';
            };
            container.onmouseout = function() {
                this.style.backgroundColor = 'white';
                this.style.borderColor = '#ccc';
            };

            // Aksi klik memulai Tur
            L.DomEvent.on(container, 'click', function(e) {
                L.DomEvent.stopPropagation(e);
                startTour();
            });

            return container;
        }
    });

    map.addControl(new TourSequenceControl());
</script>