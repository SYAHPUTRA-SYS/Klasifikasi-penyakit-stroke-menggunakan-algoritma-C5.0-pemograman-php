<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard Admin</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Welcome Admin Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Selamat Datang - <?= $_SESSION['nama'] ?></h3>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <i class="fas fa-user-md fa-3x text-primary mb-3"></i>
                                <h4>Dashboard Klasifikasi Penyakit Stroke</h4>
                                <p class="text-muted">Sistem pemantauan dan prediksi risiko stroke berdasarkan data
                                    pasien</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info boxes -->
            <div class="row">
                <div class="col-12 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-info elevation-1"><i
                                class="nav-icon fa-solid fa-database"></i></span>
                        <div class="info-box-content">
                            <?php
                                $sampel = mysqli_query($koneksi, "SELECT * FROM training_data");
                                $training     = mysqli_num_rows ($sampel);
                                ?>
                            <span class="info-box-text">Data
                                Training</span>
                            <span class="info-box-number">
                                <?= $training ?>
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <!-- /.col -->
                <!-- /.col -->
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-danger elevation-1"><i
                                class="nav-icon fas fa-chart-bar"></i></span>
                        <div class="info-box-content">
                            <?php
                                $data_uji = mysqli_query($koneksi, "SELECT * FROM data_uji");
                                $uji     = mysqli_num_rows ($data_uji);
                            ?>
                            <span class="info-box-text">Data Testing</span>
                            <span class="info-box-number"><?= $uji ?></span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <!-- /.col -->
                <div class="clearfix hidden-md-up"></div>

                <div class="col-12 col-sm-4 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-success elevation-1"><i
                                class="nav-icon fas fa-diagnoses"></i></span>
                        <div class="info-box-content">
                            <?php
                                $sampel = mysqli_query($koneksi, "SELECT * FROM pasien");
                                $hasil     = mysqli_num_rows ($sampel);
                                ?>
                            <span class="info-box-text">Data Hasil Klasifikasi</span>
                            <span class="info-box-number"><?= $hasil ?></span>

                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <!-- /.col -->
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users-cog"></i></span>
                        <div class="info-box-content">
                            <?php
                                $setting = mysqli_query($koneksi, "SELECT * FROM users");
                                $set     = mysqli_num_rows ($setting);
                            ?>
                            <span class="info-box-text">User Management</span>
                            <span class="info-box-number"><?= $set ?></span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
            <!-- Pengertian Stroke Section -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Pengertian Penyakit Stroke</h3>
                        </div>
                        <div class="card-body">
                            <div class="callout callout-info">
                                <h5>Apa itu Stroke?</h5>
                                <p>
                                    Stroke adalah kondisi medis serius yang terjadi ketika pasokan darah ke bagian otak
                                    terganggu atau berkurang,
                                    menyebabkan jaringan otak kekurangan oksigen dan nutrisi. Tanpa pasokan darah yang
                                    cukup,
                                    sel-sel otak mulai mati dalam hitungan menit.
                                </p>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="card card-outline card-primary">
                                        <div class="card-header">
                                            <h3 class="card-title">Jenis-jenis Stroke</h3>
                                        </div>
                                        <div class="card-body">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item">
                                                    <strong>Stroke Iskemik</strong> - Penyumbatan pembuluh darah (80-85%
                                                    kasus)
                                                </li>
                                                <li class="list-group-item">
                                                    <strong>Stroke Hemoragik</strong> - Pendarahan di otak (15-20%
                                                    kasus)
                                                </li>
                                                <li class="list-group-item">
                                                    <strong>TIA (Transient Ischemic Attack)</strong> - Stroke ringan
                                                    sementara
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card card-outline card-danger">
                                        <div class="card-header">
                                            <h3 class="card-title">Gejala Utama (FAST)</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-6 text-center mb-3">
                                                    <div class="bg-light p-3 rounded">
                                                        <i class="fas fa-smile fa-2x text-warning"></i>
                                                        <p class="mt-2 mb-0"><strong>F</strong>ace (Wajah)</p>
                                                        <small>Wajah turun sebelah</small>
                                                    </div>
                                                </div>
                                                <div class="col-6 text-center mb-3">
                                                    <div class="bg-light p-3 rounded">
                                                        <i class="fas fa-hand-paper fa-2x text-warning"></i>
                                                        <p class="mt-2 mb-0"><strong>A</strong>rms (Lengan)</p>
                                                        <small>Kelemahan lengan</small>
                                                    </div>
                                                </div>
                                                <div class="col-6 text-center">
                                                    <div class="bg-light p-3 rounded">
                                                        <i class="fas fa-comment-alt fa-2x text-warning"></i>
                                                        <p class="mt-2 mb-0"><strong>S</strong>peech (Bicara)</p>
                                                        <small>Bicara tidak jelas</small>
                                                    </div>
                                                </div>
                                                <div class="col-6 text-center">
                                                    <div class="bg-light p-3 rounded">
                                                        <i class="fas fa-clock fa-2x text-warning"></i>
                                                        <p class="mt-2 mb-0"><strong>T</strong>ime (Waktu)</p>
                                                        <small>Segera ke RS</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Faktor Risiko -->
                            <div class="mt-4">
                                <h5>Faktor Risiko Stroke</h5>
                                <div class="row">
                                    <div class="col-md-3 col-sm-6">
                                        <div class="small-box bg-light p-3 text-center mb-3">
                                            <div class="inner">
                                                <i class="fas fa-heartbeat text-danger fa-2x"></i>
                                                <p class="mt-2 mb-0">Hipertensi</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="small-box bg-light p-3 text-center mb-3">
                                            <div class="inner">
                                                <i class="fas fa-syringe text-danger fa-2x"></i>
                                                <p class="mt-2 mb-0">Diabetes</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="small-box bg-light p-3 text-center mb-3">
                                            <div class="inner">
                                                <i class="fas fa-smoking text-danger fa-2x"></i>
                                                <p class="mt-2 mb-0">Merokok</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="small-box bg-light p-3 text-center mb-3">
                                            <div class="inner">
                                                <i class="fas fa-weight text-danger fa-2x"></i>
                                                <p class="mt-2 mb-0">Obesitas</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Aksi Cepat</h3>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3 col-sm-6">
                                    <a href="index.php?mknn=data" class="btn btn-app bg-info">
                                        <i class="fas fa-user-plus fa-2x"></i>
                                        Tambah Data Training
                                    </a>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <a href="index.php?mknn=uji" class="btn btn-app bg-success">
                                        <i class="fas fa-user-plus fa-2x"></i>
                                        Tambah Data Testing
                                    </a>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <a href="index.php?mknn=klasifikasi" class="btn btn-app bg-danger">
                                        <i class="fas fa-brain fa-2x"></i>
                                        Prediksi Stroke
                                    </a>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <a href="index.php?mknn=hasil" class="btn btn-app bg-warning">
                                        <i class="fas fa-chart-bar fa-2x"></i>
                                        Lihat Laporan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->