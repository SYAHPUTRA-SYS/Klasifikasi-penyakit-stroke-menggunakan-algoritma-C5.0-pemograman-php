<?php

date_default_timezone_set('Asia/Jakarta');
// index.php
require_once "koneksi.php";
require_once "session_helper.php";

// Cek login
requireLogin();

// Sanitasi parameter GET
$mknn = isset($_GET['mknn']) ? strtolower(trim($_GET['mknn'])) : 'home';

// Jika user bukan admin, redirect halaman tertentu
if (!isAdmin() && in_array($mknn, ['user', 'data'])) {
    $mknn = 'home';
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman - <?= ucfirst($_GET['mknn']); ?></title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/plugins/sweetalert2/sweetalert2.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Theme style -->
    <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
    <link rel="shortcut icon" href="icon.jpg" type="image/x-icon">
</head>

<body class="hold-transition dark-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <!-- <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__wobble" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
        </div> -->

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-dark">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Navbar Search -->
                <li class="nav-item">
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
                        <i class="fas fa-th-large"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="#" class="brand-link">
                <i class="fas fa-heartbeat fa-lg brand-image img-circle elevation-3"></i>
                <span class="brand-text font-weight-light">Klasifikasi Stroke</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="assets/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a href="#" class="d-block"><?= $_SESSION["nama"] ?></a>
                    </div>
                </div>
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a href="index.php?mknn=home"
                                class="nav-link <?= (isset($_GET['mknn']) && $_GET['mknn'] == 'home') ? 'active' : "" ?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    Dashboard
                                </p>
                            </a>
                        </li>
                        <?php endif ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a href="index.php?mknn=data"
                                class="nav-link <?= (isset($_GET['mknn']) && $_GET['mknn'] == 'data') ? 'active' : "" ?>">
                                <i class="nav-icon fa-solid fa-database"></i>
                                <p>
                                    Data Training
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="index.php?mknn=uji"
                                class="nav-link <?= (isset($_GET['mknn']) && $_GET['mknn'] == 'uji') ? 'active' : "" ?>">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <p>
                                    Data Testing
                                </p>
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if ($_SESSION['role'] == 'user') : ?>
                        <li class="nav-item">
                            <a href="index.php?mknn=home_pasien"
                                class="nav-link <?= (isset($_GET['mknn']) && $_GET['mknn'] == 'home_pasien') ? 'active' : "" ?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    Dashboard
                                </p>
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a href="index.php?mknn=klasifikasi"
                                class="nav-link <?= (isset($_GET['mknn']) && $_GET['mknn'] == 'klasifikasi') ? 'active' : "" ?>">
                                <i class="nav-icon fas fa-stethoscope"></i>
                                <p>
                                    Klasifikasi MKNN
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="index.php?mknn=hasil"
                                class="nav-link <?= (isset($_GET['mknn']) && $_GET['mknn'] == 'hasil') ? 'active' : "" ?>">
                                <i class="nav-icon fas fa-diagnoses"></i>
                                <p>
                                    Hasil Klasifikasi
                                </p>
                            </a>
                        </li>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a href="index.php?mknn=setting"
                                class="nav-link <?= (isset($_GET['mknn']) && $_GET['mknn'] == 'setting') ? 'active' : "" ?>">
                                <i class="nav-icon fa-solid fa-user-gear"></i>
                                <p>
                                    Settings
                                </p>
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a href="logout.php" class="nav-link">
                                <i class="nav-icon fa-solid fa-right-from-bracket"></i>
                                <p>
                                    Logout
                                </p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>
        <?php
        if (isset($_GET['mknn'])) {
          switch ($_GET['mknn']) {
            case 'home':
              include "home/home.php";
              break;

            case 'home_pasien':
              include "home/home_pasien.php";
              break;  

            // Halaman Form Data Training 
            case 'data':
              include "data_training/data.php";
              break; 
             
            case 'tambah':
              include "data_training/tambah_data.php";
              break; 
              
            case 'edit':
              include "data_training/edit_data.php";
              break;  
              
            case 'hapus':
              include "data_training/hapus_data.php";
              break; 
            
            case 'detail':
              include "data_training/detail_data.php";
              break;            
            //End Data Training 

            // Halaman Form Data Uji
            case "uji";
                include "data_uji/uji.php";
                break;

            case "tambah_uji";
                include "data_uji/tambah_uji.php";
                break;

            case "edit_uji";
                include "data_uji/edit_uji.php";
                break; 
                
            case "detail_uji";
                include "data_uji/detail_uji.php";
                break;  
            
            case "hapus_uji";
                include "data_uji/hapus_uji.php";
                break;     
            // Form Data Testing

            case 'klasifikasi':
                include "klasifikasi/klasifikasi.php";
                break;
                
            case 'mknn':
                include "klasifikasi/mknn.php";
                break;
            
            case 'hasil':
                include "klasifikasi/hasil.php";
                break;

            case 'detail_hasil':
                include "klasifikasi/detail_hasil.php";
                break;  

            case 'hapus_hasil':
                include "klasifikasi/hapus_hasil.php";
                break; 
                
            // Users 
            case 'setting':
                include "users/setting.php";
                break; 
                
            case 'hapus_user':
                include "users/hapus_user.php";
                break;  
            
            default:
              echo "Halaman Tidak Ditemukan";
              break;
          }
        }
        
        ?>


        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->

        <!-- Main Footer -->
        <footer class="main-footer text-center">
            <strong> &copy; <?= date('Y') ?></strong>
            Klasifikasi Penyakit Stroke Menggunakan Metode MKNN
            <div class="float-right d-none d-sm-inline-block">

            </div>
        </footer>
    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.js"></script>

    <!-- PAGE PLUGINS -->
    <!-- jQuery Mapael -->
    <script src="plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
    <script src="plugins/raphael/raphael.min.js"></script>
    <script src="plugins/jquery-mapael/jquery.mapael.min.js"></script>
    <script src="plugins/jquery-mapael/maps/usa_states.min.js"></script>
    <!-- ChartJS -->
    <script src="plugins/chart.js/Chart.min.js"></script>

    <!-- AdminLTE for demo purposes -->
    <script src="dist/js/demo.js"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="dist/js/pages/dashboard2.js"></script>
    <!-- DataTables  & Plugins -->
    <script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <script src="assets/plugins/sweetalert2/sweetalert2.all.min.js"></script>
    <script>
    $(function() {
        $("#example1").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,

        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
        });
    });
    </script>
    <script>
    $(document).on('click',
        '#hapus-data',
        function(e) {
            e.preventDefault();
            var link = $(this).attr('href');

            Swal.fire({
                title: "Apakah Anda Yakin?",
                text: "Data Akan Dihapus!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Hapus!"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = link;
                }
            });
        })
    </script>
    <script>
    $(document).on('click',
        '#hapus-uji',
        function(e) {
            e.preventDefault();
            var link = $(this).attr('href');

            Swal.fire({
                title: "Apakah Anda Yakin?",
                text: "Data Akan Dihapus!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Hapus!"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = link;
                }
            });
        })
    </script>
    <script>
    $(document).on('click',
        '#hapus-hasil',
        function(e) {
            e.preventDefault();
            var link = $(this).attr('href');

            Swal.fire({
                title: "Apakah Anda Yakin?",
                text: "Data Akan Dihapus!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Hapus!"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = link;
                }
            });
        })
    </script>
</body>

</html>