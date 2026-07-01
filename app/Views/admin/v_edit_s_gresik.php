<!-- Library Kompas -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.js') ?>></script>

<!-- CSS Legenda Zona Radius -->
<style>
    .legend-radius {
        padding: 12px;
        background: white;
        border-radius: 5px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        font-family: Arial, sans-serif;
    }

    .legend-radius-title {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 8px;
        color: #333;
        border-bottom: 2px solid #ddd;
        padding-bottom: 5px;
    }

    .legend-radius-item {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        font-size: 12px;
        color: #555;
    }

    .legend-radius-color {
        width: 20px;
        height: 20px;
        margin-right: 8px;
        border-radius: 50%;
        border: 2px solid #999;
    }

    .legend-radius-text {
        flex: 1;
    }
</style>

<div class="row">
    <div class="col-sm-8">
        <div id="map" style="width: 100%; height: 100vh;"></div>
    </div>
    <div class="col-sm-4">
        <div class="row">
            <?php
            if (session()->getFlashdata('pesan')) {
                echo '<div class="alert alert-success" role="alert">';
                echo session()->getFlashdata('pesan');
                echo '</div>';
            }
            ?>

            <?php $errors = validation_errors() ?>

            <?php 
                // Mapping untuk method update berdasarkan wilayah
                $methodMapping = [
                    'gresik' => 'updateLokasi',
                    'ampel' => 'updateLokasiampel',
                    'bonang' => 'updateLokasibonang',
                    'giri' => 'updateLokasigiri',
                    'drajat' => 'updateLokasiDrajat',
                    'kalijaga' => 'updateLokasikalijaga',
                    'kudus' => 'updateLokasikudus',
                    'muria' => 'updateLokasimuria',
                    'gunungjati' => 'updateLokasigunungjati',
                ];
                $updateMethod = $methodMapping[$wilayahSlug] ?? 'updateLokasi';
            ?>

            <?php echo form_open_multipart('Admin/InputDatalain/' . $updateMethod . '/' . $lokasi['id_lokasi']) ?>

            <div class="form-group">
                <label>Nama Lokasi</label>
                <input class="form-control" name="nama_lokasi" value="<?= $lokasi['nama_lokasi'] ?>">
                <p class="text-danger"><?= isset($errors['nama_lokasi']) == isset($errors['nama_lokasi']) ? validation_show_error('nama_lokasi') : '' ?></p>
            </div>

            <div class="form-group">
                <label>Alamat Lokasi</label>
                <input class="form-control" name="alamat_lokasi" value="<?= $lokasi['alamat_lokasi'] ?>">
                <p class="text-danger"><?= isset($errors['alamat_lokasi']) == isset($errors['alamat_lokasi']) ? validation_show_error('alamat_lokasi') : '' ?></p>
            </div>

            <div class="form-group">
                <label>Latitude</label>
                <input class="form-control" name="latitude" id="Latitude" value="<?= $lokasi['latitude'] ?>">
                <p class="text-danger"><?= isset($errors['latitude']) == isset($errors['latitude']) ? validation_show_error('latitude') : '' ?></p>
            </div>

            <div class="form-group">
                <label>Longitude</label>
                <input class="form-control" name="longitude" id="Longitude" value="<?= $lokasi['longitude'] ?>">
                <p class="text-danger"><?= isset($errors['longitude']) == isset($errors['longitude']) ? validation_show_error('longitude') : '' ?></p>
            </div>

            <div class="form-group">
                <label>Zona Radius</label>
                <input class="form-control" name="zona_radius" value="<?= $lokasi['zona_radius'] ?>">
                <p class="text-danger"><?= isset($errors['zona_radius']) == isset($errors['zona_radius']) ? validation_show_error('zona_radius') : '' ?></p>
            </div>

            <div class="form-group">
                <label>Foto Lokasi</label>
                <input type="file" class="form-control" name="foto_lokasi" accept="image/*">
                <p class="text-danger"><?= isset($errors['foto_lokasi']) == isset($errors['foto_lokasi']) ? validation_show_error('foto_lokasi') : '' ?></p>
                <img src="<?= base_url('db-fotolokasi/' . $lokasi['foto_lokasi']) ?>" width="200px">
            </div>

            <div class="form-group">
                <label>Wilayah Lokasi</label>
                <input class="form-control" name="wilayah_lokasi" value="<?= $lokasi['wilayah_lokasi'] ?>" readonly>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('Admin/DataLokasi/dataLokasilain') ?>" class="btn btn-secondary">Kembali</a>
            </div>

            <?php echo form_close() ?>

        </div>
    </div>
</div>


<script>
    /* layer peta */

    var Esri_WorldImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');
    var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png');


    /*  fungsi memanggil peta */
    const map = L.map('map', {
        center: [<?= $lokasi['latitude'] ?>, <?= $lokasi['longitude'] ?>],
        zoom: 20,
        layers: [Esri_WorldImagery]
    });

    /*  fungsi memanggil basemaps */
    const baseLayers = {
        'Satellite': Esri_WorldImagery,
        'OpenStreetMap': osm
    };

    /*  fungsi memanggil layer */
    const layerControl = L.control.layers(baseLayers, null, {
        collapse: false
    }).addTo(map);

    const sunanGresik1 = L.icon({
        iconUrl: '<?= base_url('marker/sunan_gresik.png') ?>',
        iconSize: [25, 35], // ukuran ikon marker
        shadowSize: [50, 64], // bayangan ikon marker
        iconAnchor: [12.5, 35], // titik ikon yang akan sesuai dengan lokasi penanda
        popupAnchor: [-3, -35] // titik dari mana jendela pop-up harus terbuka relatif terhadap ikonAnchor
    });

    L.circle([-7.160047282540473, 112.65642395348412], {
        radius: 150,
        color: '#ffe600',
        fillColor: '#ffe600',
        fillOpacity: 0.3,
    }).addTo(map);
    L.circle([-7.160047282540473, 112.65642395348412], {
        radius: 100,
        color: '#fcad04',
        fillColor: '#fcad04',
        fillOpacity: 0.3,
    }).addTo(map);
    L.circle([-7.160047282540473, 112.65642395348412], {
        radius: 50,
        color: '#f7923f',
        fillColor: '#f7923f',
        fillOpacity: 0.3,
    }).addTo(map);

    //getcoordinat
    var latInput = document.querySelector("[name=latitude]");
    var lngInput = document.querySelector("[name=longitude]");
    var curLocation = [<?= $lokasi['latitude'] ?>, <?= $lokasi['longitude'] ?>];
    map.attributionControl.setPrefix(false);


    //radius
    var circle = L.circle([-7.160047282540473, 112.65642395348412], {
        radius: 150,
        color: '#ffe600',
    }).addTo(map);

    var marker = L.marker([<?= $lokasi['latitude'] ?>, <?= $lokasi['longitude'] ?>], {
        draggable: true,
    });
    //mengambil koordinat saat marker dipindah/digeser
    marker.on('dragend', function(event) {
        var latlng = event.target.getLatLng();
        var distance = latlng.distanceTo(circle.getLatLng());

        if (distance <= circle.getRadius()) {
            //jika koordinat dalam radius
            document.getElementById('Latitude').value = latlng.lat;
            document.getElementById('Longitude').value = latlng.lng;
        } else {
            //jika koordinat diluar radius
            alert('Maaf koordinat yang ditentukan berada diluar zona radius');
            event.target.setLatLng(circle.getLatLng());
            document.getElementById('Latitude').value = '';
            document.getElementById('Longitude').value = '';
        }
    });


    //mengambil koordinat saat map diklik
    map.on('click', function(event) {
        var latlng = event.latlng;
        var distance = latlng.distanceTo(circle.getLatLng());

        if (distance <= circle.getRadius()) {

            if (!marker) {
                marker = L.marker(event.latlng).addTo(map);
            } else {
                marker.setLatLng(event.latlng);
            }
            document.getElementById('Latitude').value = latlng.lat;
            document.getElementById('Longitude').value = latlng.lng;
        } else {
            alert('Maaf koordinat yang diklik berada diluar jangkauan');
            event.target.setLatLng(circle.getLatLng());
            document.getElementById('Latitude').value = '';
            document.getElementById('Longitude').value = '';
        }

        latInput.value = lat;
        lngInput.value = lng;
    });

    map.addLayer(marker);

    $.getJSON("<?= base_url('lokasisunan/s-gresik.geojson') ?>", function(data) {
        L.geoJson(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {
                        icon: sunanGresik1
                    })
                }
            })
            .bindPopup("<h5><b>Makam Sunan Gresik</b></h5><h6><i>Maulana Malik Ibrahim</i></h6>" +
                "<img src='<?= base_url('dbmakam/tombs-gresik.jpg') ?>' width='200px'>")
                /* "<p>Jl. Malik Ibrahim No.52-62<br> Gapuro Sukolilo<br>Bedilan, Kec. Gresik<br>Kabupaten Gresik<br>Jawa Timur 61119</p><p>Indonesia</p>") */
            .addTo(map);
    });

    /* fungsi memanggil kompas */
    map.addControl(new L.Control.Compass({
        position: 'topleft',
        autoActive: true,
        showDigit: true
    }));

    /* fungsi memanggil legenda zona radius */
    const legendRadius = L.control({
        position: 'bottomright'
    });

    legendRadius.onAdd = function(map) {
        const div = L.DomUtil.create('div', 'legend-radius');

        const title = L.DomUtil.create('div', 'legend-radius-title', div);
        title.textContent = 'Zona Radius';

        const radiusData = [{
                radius: '150m',
                color: '#ffe600'
            },
            {
                radius: '100m',
                color: '#fcad04'
            },
            {
                radius: '50m',
                color: '#f7923f'
            }
        ];

        radiusData.forEach(function(item) {
            const itemDiv = L.DomUtil.create('div', 'legend-radius-item', div);

            const colorBox = L.DomUtil.create('div', 'legend-radius-color', itemDiv);
            colorBox.style.backgroundColor = item.color;

            const textLabel = L.DomUtil.create('div', 'legend-radius-text', itemDiv);
            textLabel.textContent = item.radius;
        });

        return div;
    };
    legendRadius.addTo(map);
</script>