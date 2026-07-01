<div class="row">
    <div class="col-12">

        <?php
        if (session()->getFlashdata('pesan')) {
            echo '<div class="alert alert-success" role="alert">';
            echo session()->getFlashdata('pesan');
            echo '</div>';
        }
        ?>

        <table class="table table-bordered" id="datatablesSimple">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Tilas</th>
                    <th>Gambar</th>
                    <th>Alamat Tilas</th>
                    <th>Koordinat</th>
                    <th>Zona Radius</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($tilas as $key => $value) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $value['nama_tilas'] ?></td>
                        <td><img src="<?= base_url('db-foto/' . $value['foto_tilas']) ?>" width="100px"></td>
                        <td><?= $value['alamat_tilas'] ?></td>
                        <td><?= $value['latitude'] ?>, <?= $value['longitude'] ?></td>
                        <td><?= $value['zona_radius'] ?></td>
                        <td>
                            <a href="<?= base_url('Admin/InputData/editTilas/' . $value['id_tilas']) ?>" class="btn btn-warning">Edit</a>
                            <a href="<?= base_url('Admin/InputData/deleteTilas/' . $value['id_tilas']) ?>" class="btn btn-danger" onclick="return confirm('Data akan dihapus permanen')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>