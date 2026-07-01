<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>WebGIS Wali 9 | Log In</title>
    <link rel="icon" href="<?= base_url('fotos/logo-icon.png') ?>" type="image/x-icon">
    <link href="<?= base_url('template-web') ?>/css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <!-- Menggunakan col-10 di mobile agar card lebih ramping (tidak melebar memenuhi layar) -->
                        <div class="col-10 col-sm-8 col-md-6 col-lg-5">
                            <!-- Margin atas dikurangi (mt-4) agar card tidak terlalu terdorong ke bawah di HP -->
                            <div class="card shadow-lg border-0 rounded-4 mt-4 mt-sm-5">

                                <!-- Padding header dikurangi agar lebih ringkas -->
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <!-- Ukuran teks diperkecil sedikit di mobile (fs-4) -->
                                    <h4 class="text-center font-weight-light my-2 fs-4 fs-sm-3">Log In</h4>
                                </div>

                                <!-- Padding card-body dipangkas menjadi p-3 di mobile agar isi lebih padat -->
                                <div class="card-body p-3 p-sm-4">
                                    <?php if (session()->getFlashdata('pesan')) : ?>
                                        <div class="alert alert-danger py-2 px-3 small" role="alert">
                                            <?= session()->getFlashdata('pesan') ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php $validation = \Config\Services::validation(); ?>
                                    <?php if ($validation->getErrors()) : ?>
                                        <div class="alert alert-danger py-2 px-3 small" role="alert">
                                            <?= $validation->listErrors() ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php echo form_open('Auth/loginAdmin') ?>
                                    <!-- Jarak antar input dipersempit di mobile (mb-2) -->
                                    <div class="form-floating mb-2 mb-sm-3">
                                        <input name="username" value="<?= old('username') ?>" class="form-control form-control-sm" placeholder="name@example.com" />
                                        <label>Nama Pengguna</label>
                                    </div>
                                    <div class="form-floating mb-2 mb-sm-3">
                                        <input name="password" class="form-control form-control-sm" type="password" placeholder="Password" />
                                        <label>Kata Sandi</label>
                                    </div>
                                    <div class="form-check mb-3 small">
                                        <input class="form-check-input" id="inputRememberPassword" type="checkbox" value="" />
                                        <label class="form-check-label" for="inputRememberPassword">Ingat Kata Sandi</label>
                                    </div>

                                    <!-- Tombol dibuat vertikal di mobile, tapi dengan padding tombol lebih tipis (py-2) -->
                                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-between mt-3 mb-0">
                                        <button class="btn btn-primary py-2 px-sm-4" type="submit">Log In</button>
                                        <a class="btn btn-success py-2 px-sm-4" href="<?= base_url() ?>">WebGIS</a>
                                    </div>
                                    <?php echo form_close() ?>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <div id="layoutAuthentication_footer">
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between small text-center text-sm-start gap-3">
                        <div class="text-muted">Sistem Informasi Geografis Napak Tilas Walisongo &copy; 2026</div>
                        <div class="d-flex align-items-center justify-content-center">
                            <img src="<?= base_url('fotos/footer.png') ?>" height="30">
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="<?= base_url('template-web') ?>/js/scripts.js"></script>
</body>

</html>