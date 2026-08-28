<?php
// index.php?mknn=detail_hasil

if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?mknn=hasil");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$sql = mysqli_query($koneksi, "SELECT * FROM pasien WHERE id = '$id'");

if(mysqli_num_rows($sql) == 0) {
    echo '<div class="alert alert-danger">Data tidak ditemukan.</div>';
    exit();
}

$data = mysqli_fetch_assoc($sql);
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Detail Hasil Klasifikasi</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php?mknn=home">Home</a></li>
                        <li class="breadcrumb-item"><a href="index.php?mknn=hasil">Hasil Klasifikasi</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>  
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row"> 
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Detail Pasien: <?php echo htmlspecialchars($data['nama_pasien']); ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-primary text-white">
                                            <h6>Data Pasien</h6>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <td width="40%"><strong>Nama Pasien</strong></td>
                                                    <td><?php echo htmlspecialchars($data['nama_pasien']); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Jenis Kelamin</strong></td>
                                                    <td><?php echo $data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Umur</strong></td>
                                                    <td><?php echo $data['umur']; ?> tahun</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Tanggal Klasifikasi</strong></td>
                                                    <td><?php echo date('d/m/Y H:i', strtotime($data['created_at'])); ?>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div
                                            class="card-header <?php echo $data['prediksi_stroke'] == 'HEMORAGIK' ? 'bg-danger' : 'bg-warning'; ?> text-white">
                                            <h6>Hasil Klasifikasi</h6>
                                        </div>
                                        <div class="card-body text-center">
                                            <h3
                                                class="<?php echo $data['prediksi_stroke'] == 'HEMORAGIK' ? 'text-danger' : 'text-warning'; ?>">
                                                <strong><?php echo $data['prediksi_stroke']; ?></strong>
                                            </h3>
                                            <div class="mt-3">
                                                <h4 class="<?php 
                                                    if ($data['confidence'] >= 80) echo 'text-success';
                                                    elseif ($data['confidence'] >= 60) echo 'text-warning';
                                                    else echo 'text-danger';
                                                ?>">
                                                    <strong><?php echo $data['confidence']; ?>%</strong>
                                                </h4>
                                                <small>Tingkat Kepercayaan</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header bg-info text-white">
                                            <h6>Gejala dan Faktor Risiko</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <?php
                                                $gejala = [
                                                    'Hipertensi' => $data['hipertensi'],
                                                    'Riwayat Jantung' => $data['riwayat_jantung'],
                                                    'CT Scan Positif' => $data['ct_scan'],
                                                    'Bicara Pelo' => $data['bicara_pelo'],
                                                    'Penurunan Kesadaran' => $data['penurunan_kesadaran'],
                                                    'Kelemahan Anggota Gerak Kanan' => $data['kelemahan_anggota_gerak_kanan'],
                                                    'Kelemahan Anggota Gerak Kiri' => $data['kelemahan_anggota_gerak_kiri'],
                                                    'Status Merokok' => $data['status_merokok'],
                                                    'Sakit Kepala' => $data['sakit_kepala']
                                                ];
                                                
                                                foreach ($gejala as $nama => $nilai):
                                                ?>
                                                <div class="col-md-4 mb-2">
                                                    <div class="d-flex justify-content-between">
                                                        <span><?php echo $nama; ?></span>
                                                        <span
                                                            class="badge <?php echo $nilai ? 'badge-danger' : 'badge-success'; ?>">
                                                            <?php echo $nilai ? 'Ya' : 'Tidak'; ?>
                                                        </span>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12">
                                    <a href="index.php?mknn=hasil" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>