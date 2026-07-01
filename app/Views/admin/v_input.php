<!-- Library Kompas -->
<link rel="stylesheet" href=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.css') ?> />
<script src=<?= base_url('template-web/js/leaflet-compass-master/src/leaflet-compass.js') ?>></script>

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

            <?php echo form_open_multipart('Admin/InputData/insertTilas') ?>

            <div class="form-group">
                <label>Nama Tilas</label>
                <input class="form-control" name="nama_tilas">
            </div>
            <p class="text-danger"><?= isset($errors['nama_tilas']) == isset($errors['nama_tilas']) ? validation_show_error('nama_tilas') : '' ?></p>

            <div class="form-group">
                <label>Foto Tilas</label>
                <input type="file" class="form-control" name="foto_tilas" accept="image/*">
            </div>
            <p class="text-danger"><?= isset($errors['foto_tilas']) == isset($errors['foto_tilas']) ? validation_show_error('foto_tilas') : '' ?></p>

            <div class="form-group">
                <label>Alamat Tilas</label>
                <input class="form-control" name="alamat_tilas">
            </div>
            <p class="text-danger"><?= isset($errors['alamat_tilas']) == isset($errors['alamat_tilas']) ? validation_show_error('alamat_tilas') : '' ?></p>

            <div class="form-group">
                <label>Latitude</label>
                <input class="form-control" name="latitude" id="Latitude">
            </div>
            <p class="text-danger"><?= isset($errors['latitude']) == isset($errors['latitude']) ? validation_show_error('latitude') : '' ?></p>

            <div class="form-group">
                <label>Longitude</label>
                <input class="form-control" name="longitude" id="Longitude">
            </div>
            <p class="text-danger"><?= isset($errors['longitude']) == isset($errors['longitude']) ? validation_show_error('longitude') : '' ?></p>

            <div class="form-group">
                <label>Zona Radius</label>
                <input class="form-control" name="zona_radius">
            </div>
            <p class="text-danger"><?= isset($errors['zona_radius']) == isset($errors['zona_radius']) ? validation_show_error('zona_radius') : '' ?></p>

            <br>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="reset" class="btn btn-secondary">Reset</button>

            <?php echo form_close() ?>

        </div>
    </div>
</div>


<script>
    var OpenStreetMap = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png');
    var Esri_WorldImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');
    var OpenTopoMap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png');

    const map = L.map('map', {
        center: [-7.261859472986883, 110.75249988826471],
        zoom: 7,
        layers: [OpenStreetMap]
    });

    /* fungsi memanggil kompas */
    map.addControl(new L.Control.Compass({
        position: 'topleft',
        autoActive: true,
        showDigit: true
    }));

    const baseLayers = {
        'Open Street Map': OpenStreetMap,
        'Esri World Imagery': Esri_WorldImagery,
        'Open Topo Map': OpenTopoMap
    };

    const layerControl = L.control.layers(baseLayers, null, {
        collapsed: true
    }).addTo(map);

    /* data geojson polygon provinsi */
    $.getJSON("<?= base_url('Provinsi/JawaBarat.geojson') ?>", function(data) {
        L.geoJson(data, {
                style: function(feature) {
                    return {
                        color: '#1704c2',
                        /* fillColor: '#1704c2', */
                        fillOpacity: 0.3,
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
                        fillOpacity: 0.3,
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
                        fillOpacity: 0.3,
                    }
                }
            })
            .bindPopup("<b>Provinsi Jawa Timur</b><br>" + "Indonesia")
            .addTo(map);
    });

    //getcoordinat
    var latInput = document.querySelector("[name=latitude]");
    var lngInput = document.querySelector("[name=longitude]");
    var posisi = document.querySelector("[name=posisi]");
    var curLocation = [-7.261859472986883, 110.75249988826471];
    map.attributionControl.setPrefix(false);

    var marker = new L.marker(curLocation, {
        draggable: true,
    });

    //mengambil koordinat saat marker dipindah/digeser
    marker.on('dragend', function(e) {
        var position = marker.getLatLng();
        marker.setLatLng(position, {
            curLocation,
        }).bindPopup(position).update();
        $("#Latitude").val(position.lat);
        $("#Longitude").val(position.lng);
    })

    //mengambil koordinat saat map diklik
    map.on('click', function(e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;
        if (!marker) {
            marker = L.marker(e.latlng).addTo(map);
        } else {
            marker.setLatLng(e.latlng);
        }
        latInput.value = lat;
        lngInput.value = lng;
        posisi.value = lat + ' , ' + lng;
    });

    map.addLayer(marker);
</script>