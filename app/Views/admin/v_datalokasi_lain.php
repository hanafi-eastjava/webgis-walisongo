<div class="row">
    <div class="col-12">

        <?php
        if (session()->getFlashdata('pesan')) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
            echo session()->getFlashdata('pesan');
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
        }
        ?>

        <div class="table-responsive">
            <table class="table table-bordered text-nowrap align-middle" id="datatablesSimple">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Lokasi</th>
                        <th>Alamat Lokasi</th>
                        <th>Koordinat</th>
                        <th>Zona Radius</th>
                        <th>Foto Lokasi</th>
                        <th>Wilayah Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($lokasi as $key => $value) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $value['nama_lokasi'] ?></td>
                            <td><?= $value['alamat_lokasi'] ?></td>
                            <td><?= $value['latitude'] ?>, <?= $value['longitude'] ?></td>
                            <td><?= $value['zona_radius'] ?> m</td>
                            <td>
                                <img src="<?= base_url('db-fotolokasi/' . $value['foto_lokasi']) ?>" width="80px" class="rounded">
                            </td>
                            <td><?= $value['wilayah_lokasi'] ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="<?= base_url('Admin/InputDatalain/editLokasi/' . $value['id_lokasi']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="<?= base_url('Admin/InputDatalain/deleteLokasi/' . $value['id_lokasi']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Data Lokasi akan dihapus permanen')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
    </div>
</div>