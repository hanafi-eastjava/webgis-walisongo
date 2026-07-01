<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>WebGIS Wali 9 | <?= $judul ?></title>

    <!-- Ikon Tab Browser -->
    <link rel="icon" href="<?= base_url('fotos/logo-icon.png') ?>" type="image/x-icon">

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="<?= base_url('template-web') ?>/js/scripts.js"></script>

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <link href="<?= base_url('template-web') ?>/css/styles.css" rel="stylesheet" />

    <!-- Data Tabel -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="<?= base_url('template-web') ?>/js/datatables-simple-demo.js"></script>
</head>

<body>
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark fixed">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="<?= base_url('Admin/Dashboard') ?>">Admin WebGIS Wali-9</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>

        <!-- Navbar-->
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <hr>
                        <a class="nav-link <?= $menu == 'dashboard' ? 'active' : '' ?>" href="<?= base_url('Admin/Dashboard') ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-table-columns"></i></div>
                            Pemetaan Lokasi
                        </a>

                        <div class="sb-sidenav-menu-heading">Data Lokasi</div>
                        <!-- <a class="nav-link <?= $menu == 'datalokasitilas' ? 'active' : '' ?>" href="<?= base_url('Admin/DataLokasi') ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-map-location-dot"></i></i></div>
                            Data Lokasi Tilas
                        </a> -->
                        <a class="nav-link <?= $menu == 'datalokasilain' ? 'active' : '' ?>" href="<?= base_url('Admin/DataLokasi/dataLokasilain') ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-map-location-dot"></i></i></div>
                            Data Lokasi
                        </a>


                        <div class="sb-sidenav-menu-heading">Input Data</div>
                        <!--  <a class="nav-link <?= $menu == 'input' ? 'active' : '' ?>" href="<?= base_url('Admin/InputData') ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-file-import"></i></div>
                            Input Data Tilas
                        </a> -->

                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                            Input Data Lokasi
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="<?= base_url('Admin/InputDatalain') ?>">Sunan Gresik</a>
                                <a class="nav-link" href="<?= base_url('Admin/InputDatalain/inputSunanampel') ?>">Sunan Ampel</a>
                                <a class="nav-link" href="<?= base_url('Admin/InputDatalain/inputSunanbonang') ?>">Sunan Bonang</a>
                                <a class="nav-link" href="<?= base_url('Admin/InputDatalain/inputSunangiri') ?>">Sunan Giri</a>
                                <a class="nav-link" href="<?= base_url('Admin/InputDatalain/inputSunandrajat') ?>">Sunan Drajat</a>
                                <a class="nav-link" href="<?= base_url('Admin/InputDatalain/inputSunankalijaga') ?>">Sunan Kalijaga</a>
                                <a class="nav-link" href="<?= base_url('Admin/InputDatalain/inputSunankudus') ?>">Sunan Kudus</a>
                                <a class="nav-link" href="<?= base_url('Admin/InputDatalain/inputSunanmuria') ?>">Sunan Muria</a>
                                <a class="nav-link" href="<?= base_url('Admin/InputDatalain/inputSunangunungjati') ?>">Sunan Gunung Jati</a>
                            </nav>
                        </div>

                        <hr>
                        <a class="nav-link" href="<?= base_url('Auth/logout') ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-right-from-bracket"></i></div>
                            Log Out
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Sistem Informasi Geografis Napak Tilas Walisongo &copy; 2026</div>
                    <img src="<?= base_url('fotos/footer.png') ?>" height="25">
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h3 class="mt-4"><?= $judul ?></h3>
                    <hr>
                </div>
                <!-- konten start -->
                <?php
                if ($page) {
                    echo view($page);
                } ?>

                <!-- konten end -->
            </main>
            <!-- <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Your Website 2023</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer> -->
        </div>
    </div>

</body>

</html>