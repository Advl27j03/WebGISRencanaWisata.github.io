
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="WebGIS Sistem Informasi Kriminalitas">
    <meta name="author" content="WebGIS Team">

    <title><?= $title ?? 'WebGIS Rencana Wisata' ?></title>

    <!-- Custom fonts for this template-->
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    
    <!-- Leaflet CSS for Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom CSS -->
    <style>
        .sidebar-brand-icon i {
            font-size: 2rem;
        }
        .map-container {
            height: 500px;
            width: 100%;
        }
        .stat-card {
            border-left: 4px solid #4e73df;
        }
        .chart-container {
            position: relative;
            height: 400px;
        }
    </style>
</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url() ?>">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Webgis <sup>Rencana Wisata</sup></div>
            </a>
            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?= (current_url() == base_url()) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url() ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Halaman Utama</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                ISI KONTEN
            </div>

            <!-- Nav Item - Statistik Kriminalitas -->
            <!--
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseStatistik"
                    aria-expanded="true" aria-controls="collapseStatistik">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Lingkup Pekerjaan</span>
                </a>
                <div id="collapseStatistik" class="collapse" aria-labelledby="headingStatistik"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">CUSTOM COMPONENTS:</h6>
                        <a class="collapse-item" href="<?= base_url('statistik') ?>">Pengolahan Data</a>
                        <a class="collapse-item" href="<?= base_url('statistik/chart') ?>">Hasil Pekerjaan</a>
                    </div>
                </div>
            </li>
            -->

            <!-- Nav Item - Peta Sebaran Pohon -->
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('peta') ?>">
                    <i class="fas fa-fw fa-map"></i>
                    <span>Peta Sebaran Pohon</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                ADDONS
            </div>

            <!-- Nav Item - Help -->
            <li class="nav-item">
                <a class="nav-link" href="#" data-toggle="modal" data-target="#helpModal">
                    <i class="fas fa-fw fa-question-circle"></i>
                    <span>Help</span>
                </a>
            </li>

            <!-- Nav Item - About -->
            <li class="nav-item">
                <a class="nav-link" href="#" data-toggle="modal" data-target="#aboutModal">
                    <i class="fas fa-fw fa-info-circle"></i>
                    <span>About</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                   

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $page_title ?? 'Page' ?></h1>
                    </div>

                    <!-- Content Row -->
                    <?= $this->renderSection('content') ?>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; 2026 Webgis Rencana Wisata Bumi Ariloka</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Help Modal -->
    <div class="modal fade" id="helpModal" tabindex="-1" role="dialog" aria-labelledby="helpModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="helpModalLabel">Bantuan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Solusi Error:</p>
                    Jika terjadi error pada saat beralih dari menu page satu kedalam menu page 
                    lainnya mohon untuk refresh halaman
                    
                </div>
            </div>
        </div>
    </div>

   <!-- About Modal -->
<div class="modal fade" id="aboutModal" tabindex="-1" role="dialog" aria-labelledby="aboutModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="aboutModalLabel">About</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <div class="modal-body">
            <p style="text-align:center;">
            Tentang Penulis dan Pengembangan WebGIS<br><strong></strong>
            </p>

            <div style="text-align:center; margin-bottom:15px;">
           <img src="<?= base_url('assets/img/IA.jpeg') ?>" 
            alt="Foto Pengembang Sistem" 
            class="img-fluid rounded-square"
            style="width:150px; height:150px; object-fit:contain; border:3px solid #dddddd00;">
             <p><strong>Lembaga Afiliasi Ikatan Alumnni SPIG</strong></p>
        </div>

        <ul> 
            <p><strong>Pengembang Sistem:</strong> Ikatan Alumni SPIG, Universitas Pendidikan Indonesia.</p>
            <p><strong>Email:<strong> adindadwiyulianto@upi.edu </p>
            </div>
        </div>
    </div>
</div>


    <!-- Bootstrap core JavaScript-->
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= base_url('assets/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= base_url('assets/js/sb-admin-2.min.js') ?>"></script>

    <!-- Leaflet JS for Maps -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Page level custom scripts -->
    <?= $this->renderSection('scripts') ?>

</body>
</html>