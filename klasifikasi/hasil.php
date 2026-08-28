<?php

// Query untuk mengambil data hasil klasifikasi
$sql = "SELECT * FROM pasien ORDER BY created_at DESC";
$result = mysqli_query($koneksi, $sql);

// Hitung statistik
$stats_sql = "SELECT 
    COUNT(*) as total,
    SUM(prediksi_stroke = 'HEMORAGIK') as total_hemoragik,
    SUM(prediksi_stroke = 'ISKEMIK') as total_iskemik,
    AVG(confidence) as rata_confidence,
    MAX(confidence) as max_confidence,
    MIN(confidence) as min_confidence
    FROM pasien";
$stats_result = mysqli_query($koneksi, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Hasil Klasifikasi Stroke</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php?mknn=home">Home</a></li>
                        <li class="breadcrumb-item active">Hasil Klasifikasi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Statistik -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Statistik Klasifikasi</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box bg-info">
                                        <span class="info-box-icon"><i class="fas fa-users"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total Pasien</span>
                                            <span class="info-box-number"><?php echo $stats['total']; ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box bg-danger">
                                        <span class="info-box-icon"><i class="fas fa-heartbeat"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Stroke Hemoragik</span>
                                            <span
                                                class="info-box-number"><?php echo $stats['total_hemoragik']; ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box bg-warning">
                                        <span class="info-box-icon"><i class="fas fa-brain"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Stroke Iskemik</span>
                                            <span class="info-box-number"><?php echo $stats['total_iskemik']; ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box bg-success">
                                        <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Rata-rata Confidence</span>
                                            <span
                                                class="info-box-number"><?php echo round($stats['rata_confidence'], 2); ?>%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Hasil Klasifikasi -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Data Hasil Klasifikasi</h5>
                            <div class="card-tools">
                                <a href="index.php?mknn=klasifikasi" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Klasifikasi Baru
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (mysqli_num_rows($result) > 0): ?>
                            <div class="table-responsive">
                                <table id="example1" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Pasien</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Umur</th>
                                            <th>Hipertensi</th>
                                            <th>Riwayat Jantung</th>
                                            <th>CT Scan</th>
                                            <th>Bicara Pelo</th>
                                            <th>Penurunan Kesadaran</th>
                                            <th>Kelemahan Kanan</th>
                                            <th>Kelemahan Kiri</th>
                                            <th>Status Merokok</th>
                                            <th>Sakit Kepala</th>
                                            <th>Hasil Prediksi</th>
                                            <th>Confidence</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $no = 1;
                                        while ($row = mysqli_fetch_assoc($result)): 
                                        ?>
                                        <tr class="<?php echo $row['prediksi_stroke'] == 'HEMORAGIK'  ?>">
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_pasien']); ?></td>
                                            <td><?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                                            </td>
                                            <td><?php echo $row['umur']; ?> tahun</td>
                                            <td class="text-center">
                                                <?php if($row['hipertensi']): ?>
                                                <span class="badge badge-danger">Ya</span>
                                                <?php else: ?>
                                                <span class="badge badge-success">Tidak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($row['riwayat_jantung']): ?>
                                                <span class="badge badge-danger">Ya</span>
                                                <?php else: ?>
                                                <span class="badge badge-success">Tidak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($row['ct_scan']): ?>
                                                <span class="badge badge-danger">Positif</span>
                                                <?php else: ?>
                                                <span class="badge badge-success">Negatif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($row['bicara_pelo']): ?>
                                                <span class="badge badge-danger">Ya</span>
                                                <?php else: ?>
                                                <span class="badge badge-success">Tidak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($row['penurunan_kesadaran']): ?>
                                                <span class="badge badge-danger">Ya</span>
                                                <?php else: ?>
                                                <span class="badge badge-success">Tidak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($row['kelemahan_anggota_gerak_kanan']): ?>
                                                <span class="badge badge-danger">Ya</span>
                                                <?php else: ?>
                                                <span class="badge badge-success">Tidak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($row['kelemahan_anggota_gerak_kiri']): ?>
                                                <span class="badge badge-danger">Ya</span>
                                                <?php else: ?>
                                                <span class="badge badge-success">Tidak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($row['status_merokok']): ?>
                                                <span class="badge badge-danger">Ya</span>
                                                <?php else: ?>
                                                <span class="badge badge-success">Tidak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($row['sakit_kepala']): ?>
                                                <span class="badge badge-danger">Ya</span>
                                                <?php else: ?>
                                                <span class="badge badge-success">Tidak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($row['prediksi_stroke'] == 'HEMORAGIK'): ?>
                                                <span class="badge badge-danger">HEMORAGIK</span>
                                                <?php else: ?>
                                                <span class="badge badge-warning">ISKEMIK</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge 
                                                    <?php 
                                                    if ($row['confidence'] >= 80) echo 'badge-success';
                                                    elseif ($row['confidence'] >= 60) echo 'badge-warning';
                                                    else echo 'badge-danger';
                                                    ?>
                                                ">
                                                    <?php echo $row['confidence']; ?>%
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                                            <td class="text-center">
                                                <a href="index.php?mknn=detail_hasil&id=<?php echo $row['id']; ?>"
                                                    class="btn btn-info btn-sm" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="index.php?mknn=hapus_hasil&id=<?php echo $row['id']; ?>"
                                                    id="hapus-hasil" class="btn btn-danger btn-sm" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <div class="alert alert-info text-center">
                                <h5><i class="fas fa-info-circle"></i> Belum Ada Data Hasil Klasifikasi</h5>
                                <p>Silakan lakukan klasifikasi terlebih dahulu</p>
                                <a href="index.php?mknn=klasifikasi" class="btn btn-primary">Klasifikasi Sekarang</a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>