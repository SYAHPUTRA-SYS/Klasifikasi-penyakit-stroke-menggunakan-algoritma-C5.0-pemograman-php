<?php
// Di file halaman klasifikasi Anda

$prediction_result = null;
$patient_data = null;
$mass_classification_result = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Include file klasifikasi
    include 'mknn.php';
    
    // Deteksi jenis form yang disubmit
    if (isset($_POST['klasifikasi'])) {
        // Form klasifikasi tunggal
        // Ambil data dari form
        $patient_data = [
            'nama_pasien' => $_POST['nama_pasien'],
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'umur' => $_POST['umur'], 
            'hipertensi' => $_POST['hipertensi'],
            'riwayat_jantung' => $_POST['riwayat_jantung'],
            'ct_scan' => $_POST['ct_scan'],
            'bicara_pelo' => $_POST['bicara_pelo'],
            'penurunan_kesadaran' => $_POST['penurunan_kesadaran'],
            'kelemahan_anggota_gerak_kanan' => $_POST['kelemahan_anggota_gerak_kanan'],
            'kelemahan_anggota_gerak_kiri' => $_POST['kelemahan_anggota_gerak_kiri'],
            'status_merokok' => $_POST['status_merokok'],
            'sakit_kepala' => $_POST['sakit_kepala']
        ];
        
        // Lakukan klasifikasi
        $prediction_result = prosesKlasifikasi($patient_data, $koneksi);
        
        // Simpan hasil ke database
        $simpan = simpanHasilKlasifikasi($patient_data, $prediction_result, $koneksi);
        
        if (!$simpan) {
            echo "<div class='alert alert-warning'>Data berhasil diklasifikasi tetapi gagal disimpan ke database: " . mysqli_error($koneksi) . "</div>";
        }
    } elseif (isset($_POST['klasifikasi_massal'])) {
        // Form klasifikasi massal
        $limit = $_POST['jumlah_data'] ?? 100;
        
        // Proses klasifikasi massal
        $mass_classification_result = prosesKlasifikasiMassal($koneksi, $limit);
        
        if ($mass_classification_result['success'] && isset($_POST['simpan_hasil'])) {
            // Simpan hasil ke database
            $simpanHasil = simpanHasilKlasifikasiMassal($koneksi, $mass_classification_result);
            
            if ($simpanHasil['success']) {
                echo "<div class='alert alert-success'>Berhasil menyimpan " . $simpanHasil['total_saved'] . " data ke database.</div>";
            } else {
                echo "<div class='alert alert-warning'>Gagal menyimpan beberapa data ke database.</div>";
            }
        }
    }
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Klasifikasi Stroke</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php?mknn=home">Home</a></li>
                        <li class="breadcrumb-item active">Klasifikasi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Tab Navigasi -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header p-0">
                            <ul class="nav nav-tabs" id="klasifikasiTabs">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#single" data-toggle="tab">
                                        <i class="fas fa-user-md"></i> Klasifikasi Stroke
                                    </a>
                                </li>
                                 <?php if ($_SESSION['role'] === 'admin'): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="#batch" data-toggle="tab">
                                        <i class="fas fa-users"></i> Klasifikasi Data Testing
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <!-- Tab Klasifikasi Tunggal -->
                                <div class="tab-pane fade show active" id="single">                                   
                                    <form action="" method="POST">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="nama_pasien">Nama Pasien</label>
                                                        <input type="text" name="nama_pasien" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="jenis_kelamin">Jenis Kelamin</label>
                                                        <select name="jenis_kelamin" class="form-control" required>
                                                            <option value="">--Pilih--</option>
                                                            <option value="L">Laki-laki</option>
                                                            <option value="P">Perempuan</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="umur">Umur</label>
                                                        <input type="number" name="umur" class="form-control" min="1" max="120"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="hipertensi">Hipertensi</label>
                                                        <select name="hipertensi" class="form-control" required>
                                                            <option value="">--Pilih--</option>
                                                            <option value="1">Ya</option>
                                                            <option value="0">Tidak</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="riwayat_jantung">Riwayat Jantung</label>
                                                        <select name="riwayat_jantung" class="form-control" required>
                                                            <option value="">--Pilih--</option>
                                                            <option value="1">Ya</option>
                                                            <option value="0">Tidak</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="ct_scan">CT Scan</label>
                                                        <select name="ct_scan" class="form-control" required>
                                                            <option value="">--Pilih--</option>
                                                            <option value="1">Positif</option>
                                                            <option value="0">Negatif</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="bicara_pelo">Bicara Pelo</label>
                                                        <select name="bicara_pelo" class="form-control" required>
                                                            <option value="">--Pilih--</option>
                                                            <option value="1">Ya</option>
                                                            <option value="0">Tidak</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="penurunan_kesadaran">Penurunan Kesadaran</label>
                                                        <select name="penurunan_kesadaran" class="form-control" required>
                                                            <option value="">--Pilih--</option>
                                                            <option value="1">Ya</option>
                                                            <option value="0">Tidak</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="kelemahan_anggota_gerak_kanan">Kelemahan Gerak Kanan</label>
                                                        <select name="kelemahan_anggota_gerak_kanan" class="form-control"
                                                            required>
                                                            <option value="">--Pilih--</option>
                                                            <option value="1">Ya</option>
                                                            <option value="0">Tidak</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="kelemahan_anggota_gerak_kiri">Kelemahan Gerak Kiri</label>
                                                        <select name="kelemahan_anggota_gerak_kiri" class="form-control"
                                                            required>
                                                            <option value="">--Pilih--</option>
                                                            <option value="1">Ya</option>
                                                            <option value="0">Tidak</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="status_merokok">Status Merokok</label>
                                                        <select name="status_merokok" class="form-control" required>
                                                            <option value="">--Pilih--</option>
                                                            <option value="1">Ya</option>
                                                            <option value="0">Tidak</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <div class="form-group">
                                                        <label for="sakit_kepala">Sakit Kepala</label>
                                                        <select name="sakit_kepala" class="form-control" required>
                                                            <option value="">--Pilih--</option>
                                                            <option value="1">Ya</option>
                                                            <option value="0">Tidak</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <button type="submit" name="klasifikasi" class="btn btn-primary btn-lg">
                                                    <i class="fas fa-stethoscope"></i> Klasifikasi Stroke
                                                </button>
                                                <button type="reset" class="btn btn-secondary btn-lg">
                                                    <i class="fas fa-redo"></i> Reset Form
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                
                                <!-- Tab Klasifikasi Massal -->
                                <div class="tab-pane fade" id="batch">
                                    <h5 class="card-title">Klasifikasi Massal Data Testing</h5>
                                    <p class="text-muted">Proses klasifikasi untuk semua data uji yang ada dalam database.</p>
                                    
                                    <form action="" method="POST">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="jumlah_data">Jumlah Data yang Diproses</label>
                                                    <select name="jumlah_data" class="form-control" required>
                                                        <option value="10">10 Data</option>
                                                        <option value="50" selected>50 Data</option>
                                                        <option value="100">100 Data</option>
                                                        <option value="200">200 Data</option>
                                                        <option value="500">500 Data</option>
                                                        <option value="0">Semua Data</option>
                                                    </select>
                                                    <small class="form-text text-muted">Pilih jumlah data uji yang akan diproses</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="simpan_hasil">Simpan Hasil ke Database</label>
                                                    <div class="form-check">
                                                        <input type="checkbox" name="simpan_hasil" class="form-check-input" id="simpanHasil" checked>
                                                        <label class="form-check-label" for="simpanHasil">Ya, simpan hasil ke tabel pasien</label>
                                                    </div>
                                                    <small class="form-text text-muted">Hasil akan disimpan dengan source "data_uji"</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <button type="submit" name="klasifikasi_massal" class="btn btn-success btn-lg">
                                                    <i class="fas fa-bolt"></i> Proses Klasifikasi Massal
                                                </button>
                                                <a href="index.php?mknn=uji" class="btn btn-info btn-lg">
                                                    <i class="fas fa-database"></i> Lihat Data Uji
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                    
                                    <?php if ($mass_classification_result): ?>
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <div class="card">
                                                <div class="card-header bg-success text-white">
                                                    <h5 class="card-title mb-0">
                                                        <i class="fas fa-chart-bar"></i> Hasil Klasifikasi Massal
                                                    </h5>
                                                </div>
                                                <div class="card-body">
                                                    <?php if ($mass_classification_result['success']): ?>
                                                        <div class="alert alert-success">
                                                            <h5><i class="fas fa-check-circle"></i> Proses Selesai!</h5>
                                                            <p class="mb-0">Berhasil memproses <?php echo $mass_classification_result['statistics']['total_processed']; ?> data uji.</p>
                                                        </div>
                                                        
                                                        <!-- Statistik -->
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="info-box bg-danger">
                                                                    <span class="info-box-icon"><i class="fas fa-heartbeat"></i></span>
                                                                    <div class="info-box-content">
                                                                        <span class="info-box-text">HEMORAGIK</span>
                                                                        <span class="info-box-number"><?php echo $mass_classification_result['statistics']['hemoragik_count']; ?></span>
                                                                        <div class="progress">
                                                                            <div class="progress-bar" style="width: <?php echo $mass_classification_result['statistics']['percentage_hemoragik']; ?>%"></div>
                                                                        </div>
                                                                        <span class="progress-description">
                                                                            <?php echo $mass_classification_result['statistics']['percentage_hemoragik']; ?>%
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="info-box bg-warning">
                                                                    <span class="info-box-icon"><i class="fas fa-brain"></i></span>
                                                                    <div class="info-box-content">
                                                                        <span class="info-box-text">ISKEMIK</span>
                                                                        <span class="info-box-number"><?php echo $mass_classification_result['statistics']['iskemik_count']; ?></span>
                                                                        <div class="progress">
                                                                            <div class="progress-bar" style="width: <?php echo $mass_classification_result['statistics']['percentage_iskemik']; ?>%"></div>
                                                                        </div>
                                                                        <span class="progress-description">
                                                                            <?php echo $mass_classification_result['statistics']['percentage_iskemik']; ?>%
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="info-box bg-info">
                                                                    <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
                                                                    <div class="info-box-content">
                                                                        <span class="info-box-text">Confidence Rata-rata</span>
                                                                        <span class="info-box-number"><?php echo $mass_classification_result['statistics']['average_confidence']; ?>%</span>
                                                                        <div class="progress">
                                                                            <div class="progress-bar" style="width: <?php echo $mass_classification_result['statistics']['average_confidence']; ?>%"></div>
                                                                        </div>
                                                                        <span class="progress-description">
                                                                            Tingkat kepercayaan rata-rata
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Detail Hasil (Opsional, bisa ditampilkan dalam tabel) -->
                                                        <div class="row mt-4">
                                                            <div class="col-md-12">
                                                                <div class="card">
                                                                    <div class="card-header">
                                                                        <h6 class="card-title">Rincian Hasil (10 Data Pertama)</h6>
                                                                    </div>
                                                                    <div class="card-body">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-bordered table-striped">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>#</th>
                                                                                        <th>Nama Pasien</th>
                                                                                        <th>Umur</th>
                                                                                        <th>Prediksi</th>
                                                                                        <th>Confidence</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <?php 
                                                                                    $counter = 0;
                                                                                    foreach ($mass_classification_result['results'] as $result):
                                                                                        if ($counter >= 10) break;
                                                                                        $counter++;
                                                                                    ?>
                                                                                    <tr>
                                                                                        <td><?php echo $counter; ?></td>
                                                                                        <td><?php echo htmlspecialchars($result['patient_data']['nama_pasien'] ?? 'Data Uji'); ?></td>
                                                                                        <td><?php echo $result['patient_data']['umur']; ?></td>
                                                                                        <td>
                                                                                            <span class="badge <?php echo $result['prediction_result']['prediction'] == 'HEMORAGIK' ? 'bg-danger' : 'bg-warning'; ?>">
                                                                                                <?php echo $result['prediction_result']['prediction']; ?>
                                                                                            </span>
                                                                                        </td>
                                                                                        <td><?php echo $result['prediction_result']['confidence']; ?>%</td>
                                                                                    </tr>
                                                                                    <?php endforeach; ?>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                        <?php if (count($mass_classification_result['results']) > 20): ?>
                                                                        <p class="text-muted mt-2">
                                                                            Menampilkan 10 dari <?php echo count($mass_classification_result['results']); ?> hasil. 
                                                                            <a href="index.php?mknn=hasil" class="btn btn-sm btn-primary">Lihat Semua Hasil</a>
                                                                        </p>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Tombol Aksi -->
                                                        <div class="row mt-3">
                                                            <div class="col-md-12 text-center">
                                                                <a href="index.php?mknn=hasil&source=data_uji" class="btn btn-primary">
                                                                    <i class="fas fa-diagnoses"></i> Lihat Hasil Lengkap
                                                                </a>
                                                                <button type="button" class="btn btn-success" onclick="downloadResults()">
                                                                    <i class="fas fa-download"></i> Download Hasil (CSV)
                                                                </button>
                                                                <a href="index.php?mknn=klasifikasi" class="btn btn-secondary">
                                                                    <i class="fas fa-redo"></i> Proses Lagi
                                                                </a>
                                                            </div>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="alert alert-danger">
                                                            <h5><i class="fas fa-exclamation-circle"></i> Gagal!</h5>
                                                            <p class="mb-0"><?php echo $mass_classification_result['message']; ?></p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hasil Klasifikasi Tunggal -->
            <?php if ($prediction_result): ?>
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Hasil Klasifikasi Tunggal</h5>
                            <div class="card-tools">
                                <a href="index.php?mknn=hasil" class="btn btn-primary"><i
                                        class="nav-icon fas fa-diagnoses"></i> Lihat Semua Hasil</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div
                                class="alert <?php echo $prediction_result['prediction'] == 'HEMORAGIK' ? 'alert-danger' : 'alert-warning'; ?>">
                                <h4>
                                    <i class="fas fa-diagnoses"></i>
                                    Hasil Prediksi: <strong><?php echo $prediction_result['prediction']; ?></strong>
                                </h4>
                                <p class="mb-0">Tingkat Kepercayaan:
                                    <strong><?php echo $prediction_result['confidence']; ?>%</strong></p>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6>Detail Pasien</h6>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <td><strong>Nama</strong></td>
                                                    <td><?php echo htmlspecialchars($patient_data['nama_pasien']); ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Jenis Kelamin</strong></td>
                                                    <td><?php echo $patient_data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Umur</strong></td>
                                                    <td><?php echo $patient_data['umur']; ?> tahun</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6>Detail Perhitungan</h6>
                                        </div>
                                        <div class="card-body">
                                            <p><strong>Metode:</strong> Modified K-NN
                                                (K=<?php echo $prediction_result['total_neighbors']; ?>)</p>
                                            <p><strong>Voting Hasil:</strong></p>
                                            <ul>
                                                <li>Stroke Hemoragik:
                                                    <?php echo round($prediction_result['hemoragik_votes'], 4); ?></li>
                                                <li>Stroke Iskemik:
                                                    <?php echo round($prediction_result['iskemik_votes'], 4); ?></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<!-- JavaScript untuk Download CSV -->
<script>
function downloadResults() {
    // Kirim permintaan AJAX untuk membuat file CSV
    var jumlahData = <?php echo $mass_classification_result ? $mass_classification_result['statistics']['total_processed'] : 0; ?>;
    
    if (jumlahData > 0) {
        window.location.href = 'download_results.php?type=batch&limit=' + jumlahData;
    } else {
        alert('Tidak ada data hasil yang tersedia untuk didownload.');
    }
}

// Aktifkan tab yang sesuai berdasarkan hasil POST
$(document).ready(function() {
    <?php if (isset($_POST['klasifikasi_massal'])): ?>
        $('#klasifikasiTabs a[href="#batch"]').tab('show');
    <?php endif; ?>
});
</script>