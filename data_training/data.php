<?php

if (!function_exists('convertToBoolean')) {
    function convertToBoolean($value) {
        if (is_numeric($value)) {
            return intval($value) > 0 ? 1 : 0;
        }
        
        $value_lower = strtolower(trim($value));
        $true_values = ['ya', 'yes', 'true', '1', 'positif', 'ada', 'menderita', '+'];
        $false_values = ['tidak', 'no', 'false', '0', 'negatif', 'tidak ada', '-'];
        
        if (in_array($value_lower, $true_values)) {
            return 1;
        } elseif (in_array($value_lower, $false_values)) {
            return 0;
        }
        
        // Default ke 0 jika tidak jelas
        return 0;
    }
}

if (isset($_POST['import'])) {
    // Enable error reporting untuk debugging
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    try {
        // Load PHPSpreadsheet
        require_once __DIR__ . '/../vendor/autoload.php';
        
        $skipFirstRow = isset($_POST['skipFirstRow']) ? true : false;
        
        if (isset($_FILES['file_excel']) && $_FILES['file_excel']['error'] == 0) {
            $allowed_ext = ['xls', 'xlsx', 'csv'];
            $file_name = $_FILES['file_excel']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $file_size = $_FILES['file_excel']['size'];
            $file_tmp = $_FILES['file_excel']['tmp_name'];
            
            // Validasi ekstensi file
            if (!in_array($file_ext, $allowed_ext)) {
                throw new Exception("Format file tidak didukung. Gunakan .xls, .xlsx, atau .csv");
            }
            
            // Validasi ukuran file (max 5MB)
            if ($file_size > 5242880) {
                throw new Exception("Ukuran file maksimal 5MB");
            }
            
            // Load file Excel
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_tmp);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
            
            $success_count = 0;
            $error_count = 0;
            $error_messages = [];
            $start_row = $skipFirstRow ? 1 : 0;
            
            // Start database transaction
            mysqli_begin_transaction($koneksi);
            
            for ($i = $start_row; $i < count($rows); $i++) {
                $row = $rows[$i];
                $row_number = $i + 1;
                
                // Skip empty rows
                $row_has_data = false;
                foreach ($row as $cell) {
                    if ($cell !== null && trim($cell) !== '') {
                        $row_has_data = true;
                        break;
                    }
                }
                
                if (!$row_has_data) {
                    continue;
                }                
                
                $nama_pasien = isset($row[0]) ? trim($row[0]) : '';
                $jenis_kelamin = isset($row[1]) ? trim($row[1]) : '';
                $umur = isset($row[2]) ? trim($row[2]) : '';
                $hipertensi = isset($row[3]) ? trim($row[3]) : '';
                $riwayat_jantung = isset($row[4]) ? trim($row[4]) : '';
                $ct_scan = isset($row[5]) ? trim($row[5]) : '';
                $bicara_pelo = isset($row[6]) ? trim($row[6]) : '';
                $penurunan_kesadaran = isset($row[7]) ? trim($row[7]) : '';
                $kelemahan_anggota_gerak_kanan = isset($row[8]) ? trim($row[8]) : '';
                $kelemahan_anggota_gerak_kiri = isset($row[9]) ? trim($row[9]) : '';
                $status_merokok = isset($row[10]) ? trim($row[10]) : '';
                $sakit_kepala = isset($row[11]) ? trim($row[11]) : '';
                $jenis_stroke = isset($row[12]) ? trim($row[12]) : '';
                
                // Validasi data wajib
                if (empty($nama_pasien) || empty($umur) || empty($jenis_stroke)) {
                    $error_messages[] = "Baris $row_number: Nama Pasien, Umur dan Jenis Stroke harus diisi";
                    $error_count++;
                    continue;
                }
                
                // Validasi dan konversi nilai numerik untuk umur
                $umur_int = intval($umur);
                if ($umur_int < 0 || $umur_int > 120) {
                    $error_messages[] = "Baris $row_number: Umur harus antara 0-120";
                    $error_count++;
                    continue;
                }
                
                // Konversi dan validasi jenis kelamin
                $jenis_kelamin_fixed = 'L'; // default
                $jk_lower = strtolower($jenis_kelamin);
                if (in_array($jk_lower, ['l', 'laki', 'laki-laki', 'pria', 'male'])) {
                    $jenis_kelamin_fixed = 'L';
                } elseif (in_array($jk_lower, ['p', 'perempuan', 'wanita', 'female'])) {
                    $jenis_kelamin_fixed = 'P';
                } else {
                    // Jika tidak dikenali, set default ke L
                    $jenis_kelamin_fixed = 'L';
                }
                
                // Konversi nilai boolean (Ya/Tidak) ke integer (1/0)
                $hipertensi_int = convertToBoolean($hipertensi);
                $riwayat_jantung_int = convertToBoolean($riwayat_jantung);
                $ct_scan_int = convertToBoolean($ct_scan);
                $bicara_pelo_int = convertToBoolean($bicara_pelo);
                $penurunan_kesadaran_int = convertToBoolean($penurunan_kesadaran);
                $kelemahan_anggota_gerak_kanan_int = convertToBoolean($kelemahan_anggota_gerak_kanan);
                $kelemahan_anggota_gerak_kiri_int = convertToBoolean($kelemahan_anggota_gerak_kiri);
                $status_merokok_int = convertToBoolean($status_merokok);
                $sakit_kepala_int = convertToBoolean($sakit_kepala);
                
                // Validasi jenis stroke
                $jenis_stroke_upper = strtoupper($jenis_stroke);
                if (!in_array($jenis_stroke_upper, ['HEMORAGIK', 'ISKEMIK'])) {
                    $error_messages[] = "Baris $row_number: Jenis Stroke harus 'HEMORAGIK' atau 'ISKEMIK'";
                    $error_count++;
                    continue;
                }
                
                // Escape SQL untuk string
                $nama_pasien_sql = mysqli_real_escape_string($koneksi, $nama_pasien);
                $jenis_kelamin_sql = mysqli_real_escape_string($koneksi, $jenis_kelamin_fixed);
                $jenis_stroke_sql = mysqli_real_escape_string($koneksi, $jenis_stroke_upper);
                
                // Insert ke database dengan struktur lengkap
                $query = "INSERT INTO training_data (
                    nama_pasien, jenis_kelamin, umur, hipertensi, riwayat_jantung, 
                    ct_scan, bicara_pelo, penurunan_kesadaran, 
                    kelemahan_anggota_gerak_kanan, kelemahan_anggota_gerak_kiri, 
                    status_merokok, sakit_kepala, jenis_stroke
                ) VALUES (
                    '$nama_pasien_sql', 
                    '$jenis_kelamin_sql', 
                    '$umur_int', 
                    '$hipertensi_int', 
                    '$riwayat_jantung_int', 
                    '$ct_scan_int', 
                    '$bicara_pelo_int',
                    '$penurunan_kesadaran_int',
                    '$kelemahan_anggota_gerak_kanan_int',
                    '$kelemahan_anggota_gerak_kiri_int',
                    '$status_merokok_int',
                    '$sakit_kepala_int',
                    '$jenis_stroke_sql'
                )";
                
                if (mysqli_query($koneksi, $query)) {
                    $success_count++;
                } else {
                    $error_count++;
                    $error_messages[] = "Baris $row_number: Database error - " . mysqli_error($koneksi);
                }
            }
            
            // Commit transaction
            mysqli_commit($koneksi);
            
            // Tampilkan hasil
            $icon = 'success';
            $title = 'Import Berhasil';
            
            if ($success_count == 0) {
                $icon = 'error';
                $title = 'Import Gagal';
            } elseif ($error_count > 0) {
                $icon = 'warning';
                $title = 'Import dengan Beberapa Error';
            }
            
            $html_message = "<div style='text-align: left;'>";
            $html_message .= "<h5>Hasil Import Data Training</h5>";
            $html_message .= "<p><span style='color: green; font-weight: bold;'>✅ Berhasil diimport:</span> $success_count data</p>";
            $html_message .= "<p><span style='color: red; font-weight: bold;'>❌ Gagal diimport:</span> $error_count data</p>";
            
            if (!empty($error_messages)) {
                $html_message .= "<hr><h6>Detail Error:</h6>";
                $html_message .= "<div style='max-height: 200px; overflow-y: auto; padding: 10px; background: #f8f9fa; border-radius: 5px;'>";
                foreach ($error_messages as $error) {
                    $html_message .= "<p style='margin: 5px 0; color: #dc3545; font-size: 12px;'>• $error</p>";
                }
                $html_message .= "</div>";
            }
            
            $html_message .= "</div>";
            
            echo "
            <script src='//cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: '$icon',
                    title: '$title',
                    html: `$html_message`,
                    confirmButtonText: 'OK',
                    width: '650px',
                    customClass: {
                        popup: 'import-result-popup'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = 'index.php?mknn=data';
                    }
                });
            </script>
            ";
            
        } else {
            $error_msg = 'Tidak ada file yang diupload';
            if (isset($_FILES['file_excel'])) {
                switch ($_FILES['file_excel']['error']) {
                    case 1: $error_msg = 'File terlalu besar (php.ini)'; break;
                    case 2: $error_msg = 'File terlalu besar (form)'; break;
                    case 3: $error_msg = 'File hanya terupload sebagian'; break;
                    case 4: $error_msg = 'Tidak ada file yang dipilih'; break;
                    case 6: $error_msg = 'Folder temporary tidak ditemukan'; break;
                    case 7: $error_msg = 'Gagal menulis file ke disk'; break;
                    case 8: $error_msg = 'Ekstensi file dihentikan'; break;
                }
            }
            
            throw new Exception("Gagal upload file: $error_msg");
        }
        
    } catch (Exception $e) {
        // Rollback jika ada transaction
        if (isset($koneksi) && mysqli_ping($koneksi)) {
            mysqli_rollback($koneksi);
        }
        
        echo "
        <script src='//cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Import Gagal',
                html: `<div style='text-align: left;'>
                    <p><strong>Terjadi kesalahan:</strong></p>
                    <pre style='background: #f8f9fa; padding: 10px; border-radius: 5px; color: #dc3545;'>" . addslashes($e->getMessage()) . "</pre>
                    <p>Pastikan file Excel tidak rusak dan formatnya benar.</p>
                    </div>`,
                confirmButtonText: 'OK',
                width: '700px'
            });
        </script>
        ";
    }
}
?>
<!-- end query -->

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Training</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php?mknn=home">Home</a></li>
                        <li class="breadcrumb-item active">Pasiens</li>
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
                            <h5 class="card-title">Tabel Data Training</h5>
                            <div class="card-tools">
                                <a href="index.php?mknn=tambah" class="btn btn-primary"><i class="fa-solid fa-plus"></i>
                                    Tambah Data Training</a>

                                <!-- Button Import Excel -->
                                <button type="button" class="btn btn-success" data-toggle="modal"
                                    data-target="#modalImport">
                                    <i class="fa-solid fa-file-excel"></i> Import dari Excel
                                </button>
                            </div>

                            <!-- Modal Import Excel-->
                            <div class="modal fade" id="modalImport" tabindex="-1" aria-labelledby="modalImportLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success">
                                            <h5 class="modal-title" id="modalImportLabel"><strong>Import Data dari
                                                    Excel</strong></h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="" method="POST" enctype="multipart/form-data"
                                                id="formImportExcel">
                                                <div class="form-group">
                                                    <label for="file_excel">Pilih File Excel</label>
                                                    <div class="custom-file">
                                                        <input type="file" name="file_excel" id="file_excel"
                                                            class="custom-file-input" accept=".xlsx, .xls, .csv"
                                                            required>
                                                        <label class="custom-file-label" for="file_excel">Pilih
                                                            file...</label>
                                                    </div>
                                                    <small class="form-text text-muted">
                                                        Format yang didukung: .xlsx, .xls, .csv
                                                    </small>
                                                </div>

                                                <div class="form-group">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            id="skipFirstRow" name="skipFirstRow" checked>
                                                        <label class="custom-control-label" for="skipFirstRow">Lewati
                                                            baris pertama (header)</label>
                                                    </div>
                                                </div>

                                                <div class="text-center">
                                                    <a href="template/training_excel.php"
                                                        class="btn btn-outline-success btn-sm" target="_blank">
                                                        <i class="fas fa-download"></i> Download Template Excel
                                                    </a>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">
                                                <i class="fas fa-times"></i> Batal
                                            </button>
                                            <button type="submit" name="import" form="formImportExcel"
                                                class="btn btn-success">
                                                <i class="fas fa-upload"></i> Import Data
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Modal Import Excel -->
                        </div>
                        <div class="card-body">
                            <!-- query untuk menampilkan data tabel -->
                            <?php
                            
                                $pasien = query("SELECT * FROM training_data")                                
                                
                              ?>

                            <?php
                                // Tampilkan notifikasi
                                if(isset($_GET['status']) && isset($_GET['message'])) {
                                    $status = $_GET['status'];
                                    $message = $_GET['message'];
                                    
                                    if($status == 'success') {
                                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                <strong><i class="fas fa-check-circle"></i> Berhasil!</strong> ' . htmlspecialchars($message) . '
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>';
                                    } elseif($status == 'error') {
                                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                <strong><i class="fas fa-exclamation-circle"></i> Gagal!</strong> ' . htmlspecialchars($message) . '
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>';
                                    }
                                }
                                ?>

                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Umur</th>
                                        <th>Hipertensi</th>
                                        <th>Riwayat Jantung</th>
                                        <th>CT Scan</th>
                                        <th>Jenis Stroke</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach ($pasien as $data) : ?>
                                    <tr>
                                        <td><?= $i; ?></td>
                                        <td><?= $data["nama_pasien"] ?></td>
                                        <td><?= $data["jenis_kelamin"] ?></td>
                                        <td><?= $data["umur"] ?></td>
                                        <td><?= $data["hipertensi"] ?></td>
                                        <td><?= $data["riwayat_jantung"] ?></td>
                                        <td><?= $data["ct_scan"] ?></td>
                                        <td><?= $data["jenis_stroke"] ?></td>
                                        <td class="d-flex justify-content-start">
                                            <a href="index.php?mknn=edit&id=<?= $data['id'] ?>"
                                                class="btn btn-info mr-1" title="Edit"><i
                                                    class="fa-solid fa-pen-to-square"></i></a>
                                            <a href="index.php?mknn=detail&id=<?= $data['id'] ?>"
                                                class="btn btn-success mr-1" title="Detail"><i
                                                    class="fa-solid fa-circle-info"></i></a>
                                            <a href="index.php?mknn=hapus&id=<?= $data['id'] ?>" class="btn btn-danger"
                                                title="Hapus" id="hapus-data"><i class="fa-solid fa-xmark"></i></a>
                                        </td>
                                    </tr>
                                    <?php $i++; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>