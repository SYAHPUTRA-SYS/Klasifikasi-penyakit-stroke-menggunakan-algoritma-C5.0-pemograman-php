<?php

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo '<div class="alert alert-danger">ID tidak valid.</div>';
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$sql = mysqli_query($koneksi, "SELECT * FROM training_data WHERE id = '$id'");

if (mysqli_num_rows($sql) == 0) {
    echo '<div class="alert alert-danger">Data tidak ditemukan.</div>';
    exit();
}

$data = mysqli_fetch_assoc($sql);


function formatStatus($value) {
    if (in_array(strtolower($value), ['ya', 'yes', '1', 'true', 't', 'y', 'positif'])) {
        return '<span class="badge badge-danger">Ya</span>';
    } elseif (in_array(strtolower($value), ['tidak', 'no', '0', 'false', 'f', 'n', 'negatif'])) {
        return '<span class="badge badge-success">Tidak</span>';
    } else {
        return '<span class="badge badge-secondary">' . htmlspecialchars($value) . '</span>';
    }
}


function formatCTScan($value) {
    $colors = [
        'normal' => 'success',
        'perdarahan' => 'danger',
        'infark' => 'warning',
        'tidak dilakukan' => 'secondary'
    ];
    
    $value = strtolower($value);
    $color = isset($colors[$value]) ? $colors[$value] : 'secondary';
    
    return '<span class="badge badge-' . $color . '">' . ucwords($value) . '</span>';
}


function formatJenisStroke($value) {
    $colors = [
        'hemoragik' => 'danger',
        'iskemik' => 'warning',
        'tidak stroke' => 'success'
    ];
    
    $value = strtolower($value);
    $color = isset($colors[$value]) ? $colors[$value] : 'primary';
    
    return '<span class="badge badge-' . $color . '">' . ucwords($value) . '</span>';
}


?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-database mr-2"></i>Detail Data Training
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php?mknn=home">
                                <i class="fas fa-home"></i> Home</a>
                        </li>
                        <li class="breadcrumb-item"><a href="index.php?mknn=data">Data Training</a></li>
                        <li class="breadcrumb-item active">Detail Data</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <!-- Card Pasien -->
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-id-card mr-2"></i>
                                Informasi Pasien
                            </h3>
                            <div class="card-tools">                               
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="info-box bg-light">
                                        <span class="info-box-icon bg-primary">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Nama Pasien</span>
                                            <span
                                                class="info-box-number"><?= htmlspecialchars($data['nama_pasien']) ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="info-box bg-light">
                                        <span class="info-box-icon bg-info">
                                            <?= $data['jenis_kelamin'] == 'L' ? '<i class="fas fa-male"></i>' : '<i class="fas fa-female"></i>' ?>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Jenis Kelamin</span>
                                            <span class="info-box-number">
                                                <?= $data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="info-box bg-light">
                                        <span class="info-box-icon bg-warning">
                                            <i class="fas fa-birthday-cake"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Umur</span>
                                            <span class="info-box-number"><?= $data['umur'] ?> tahun</span>
                                            <?php if ($data['umur'] >= 60): ?>
                                            <div class="progress">
                                                <div class="progress-bar bg-danger" style="width: 100%"></div>
                                            </div>
                                            <span class="progress-description">Termasuk kelompok risiko tinggi</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Diagnosa Stroke -->
                    <div class="card card-danger card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-diagnoses mr-2"></i>
                                Diagnosa Stroke
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div
                                        class="callout callout-<?= strtolower($data['jenis_stroke']) == 'tidak stroke' ? 'success' : 'danger' ?>">
                                        <h5>
                                            <i class="fas fa-stethoscope mr-2"></i>
                                            Hasil Diagnosa
                                        </h5>
                                        <div class="text-center py-3">
                                            <?= formatJenisStroke($data['jenis_stroke']) ?>
                                            <h3 class="mt-2"><?= ucwords($data['jenis_stroke']) ?></h3>
                                            <p class="mb-0">
                                                <?php 
                                                switch(strtolower($data['jenis_stroke'])) {
                                                    case 'hemoragik':
                                                        echo 'Stroke dengan perdarahan di otak';
                                                        break;
                                                    case 'iskemik':
                                                        echo 'Stroke akibat penyumbatan pembuluh darah';
                                                        break;
                                                    case 'tia':
                                                        echo 'Transient Ischemic Attack (Stroke Ringan)';
                                                        break;
                                                    default:
                                                        echo 'Tidak terdiagnosa stroke';
                                                }
                                                ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Data Medis -->
                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-stethoscope mr-2"></i>
                                Data Medis
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th colspan="2" class="text-center">Gejala Klinis</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td width="60%"><strong>Hipertensi</strong></td>
                                                    <td><?= formatStatus($data['hipertensi']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Riwayat Penyakit Jantung</strong></td>
                                                    <td><?= formatStatus($data['riwayat_jantung']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Status Merokok</strong></td>
                                                    <td><?= formatStatus($data['status_merokok']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Sakit Kepala</strong></td>
                                                    <td><?= formatStatus($data['sakit_kepala']) ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th colspan="2" class="text-center">Hasil Pemeriksaan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td width="60%"><strong>CT Scan</strong></td>
                                                    <td><?= formatCTScan($data['ct_scan']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Penurunan Kesadaran</strong></td>
                                                    <td><?= formatStatus($data['penurunan_kesadaran']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Bicara Pelo</strong></td>
                                                    <td><?= formatStatus($data['bicara_pelo']) ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Neurologis -->
                    <div class="card card-warning card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-brain mr-2"></i>
                                Pemeriksaan Neurologis
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0 text-center">
                                                <i class="fas fa-hand-point-right mr-2"></i>
                                                Anggota Gerak Kanan
                                            </h5>
                                        </div>
                                        <div class="card-body text-center">
                                            <?php if (formatStatus($data['kelemahan_anggota_gerak_kanan']) == '<span class="badge badge-danger">Ya</span>'): ?>
                                            <div class="alert alert-danger">
                                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                                                <h5>Kelemahan Terdeteksi</h5>
                                                <p class="mb-0">Pasien mengalami kelemahan pada sisi kanan</p>
                                            </div>
                                            <?php else: ?>
                                            <div class="alert alert-success">
                                                <i class="fas fa-check-circle fa-2x"></i>
                                                <h5>Normal</h5>
                                                <p class="mb-0">Tidak ada kelemahan pada sisi kanan</p>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0 text-center">
                                                <i class="fas fa-hand-point-left mr-2"></i>
                                                Anggota Gerak Kiri
                                            </h5>
                                        </div>
                                        <div class="card-body text-center">
                                            <?php if (formatStatus($data['kelemahan_anggota_gerak_kiri']) == '<span class="badge badge-danger">Ya</span>'): ?>
                                            <div class="alert alert-danger">
                                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                                                <h5>Kelemahan Terdeteksi</h5>
                                                <p class="mb-0">Pasien mengalami kelemahan pada sisi kiri</p>
                                            </div>
                                            <?php else: ?>
                                            <div class="alert alert-success">
                                                <i class="fas fa-check-circle fa-2x"></i>
                                                <h5>Normal</h5>
                                                <p class="mb-0">Tidak ada kelemahan pada sisi kiri</p>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Analisis Data Training -->
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="callout callout-info">
                                        <h5><i class="fas fa-clipboard-check mr-2"></i>Analisis Data Training</h5>
                                        <p>
                                            <strong>Data ini digunakan untuk:</strong>
                                        </p>
                                        <ul>
                                            <li>Melatih model machine learning untuk klasifikasi stroke</li>
                                            <li>Sebagai referensi diagnosa untuk kasus serupa</li>
                                            <li>Validasi akurasi prediksi model</li>
                                            <li>Analisis pola faktor risiko stroke</li>
                                        </ul>
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Data training berkontribusi pada akurasi sistem prediksi stroke
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="card">
                        <div class="card-footer text-center">
                            <a href="index.php?mknn=data" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Data Training
                            </a>
                            <a href="index.php?mknn=edit&id=<?= $id ?>" class="btn btn-primary">
                                <i class="fas fa-edit mr-2"></i>Edit Data Training
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Analisis Training Data -->
<div class="modal fade" id="trainingModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-chart-line mr-2"></i>Analisis Data Training
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5>Pengaruh Data pada Model Klasifikasi</h5>
                <div class="progress mb-2">
                    <div class="progress-bar bg-success" style="width: 85%">85%</div>
                </div>
                <p>Data ini berkontribusi pada akurasi model klasifikasi stroke.</p>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Karakteristik Data</h6>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success mr-2"></i> Data valid dan lengkap</li>
                                    <li><i class="fas fa-check text-success mr-2"></i> Diagnosa telah dikonfirmasi</li>
                                    <li><i class="fas fa-check text-success mr-2"></i> Dapat digunakan untuk training
                                    </li>
                                    <li><i class="fas fa-check text-success mr-2"></i> Memiliki label yang jelas</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Kualitas Data</h6>
                            </div>
                            <div class="card-body">
                                <div class="text-center">
                                    <div class="display-4 text-success">A</div>
                                    <p class="mb-0">Kualitas data sangat baik untuk training model</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>