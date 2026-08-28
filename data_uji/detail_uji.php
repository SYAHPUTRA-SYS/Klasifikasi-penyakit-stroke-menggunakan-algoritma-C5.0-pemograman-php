<?php

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?mknn=uji");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$sql = mysqli_query($koneksi, "SELECT * FROM data_uji WHERE id = '$id'");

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
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-user-injured mr-2"></i>Detail Data Testing
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php?mknn=home">
                                <i class="fas fa-home"></i> Home</a>
                        </li>
                        <li class="breadcrumb-item"><a href="index.php?mknn=uji">Data Testing</a></li>
                        <li class="breadcrumb-item active">Detail Pasien</li>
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
                                                <tr>
                                                    <td><strong>Kelemahan Gerak kanan</strong></td>
                                                    <td><?= formatStatus($data['kelemahan_anggota_gerak_kanan']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Kelemahan Gerak Kiri</strong></td>
                                                    <td><?= formatStatus($data['kelemahan_anggota_gerak_kiri']) ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <a href="index.php?mknn=uji" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Data Testing
                            </a>
                            <a href="index.php?mknn=edit_uji&id=<?= $id ?>" class="btn btn-primary">
                                <i class="fas fa-edit mr-2"></i>Edit Data Testing
                            </a>
                            <a href="index.php?mknn=klasifikasi" class="btn btn-success">
                                <i class="fas fa-brain mr-2"></i>Prediksi Stroke
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>