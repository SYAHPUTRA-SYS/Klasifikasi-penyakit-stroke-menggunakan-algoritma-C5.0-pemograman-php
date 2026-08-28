<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2"> 
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data Training</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php?mknn=home">Home</a></li>
                        <li class="breadcrumb-item"><a href="index.php?mknn=data">Data Training</a></li>
                        <li class="breadcrumb-item active">Edit Data</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title">Form Edit Data Training</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            // Validasi ID
                            if(!isset($_GET['id']) || empty($_GET['id'])) {
                                echo '<div class="alert alert-danger">ID tidak valid.</div>';
                                exit;
                            }
                            
                            $id = mysqli_real_escape_string($koneksi, $_GET['id']);
                            
                            $sql = mysqli_query($koneksi, "SELECT * FROM training_data WHERE id = '$id'");
                            
                            // Cek apakah data ditemukan
                            if(mysqli_num_rows($sql) == 0) {
                                echo '<div class="alert alert-danger">Data tidak ditemukan.</div>';
                                exit;
                            }                
                            
                            $edit = mysqli_fetch_assoc($sql);
                            ?>

                            <?php
                            if (isset($_POST['update'])) {
                                $id                             = mysqli_real_escape_string($koneksi, $_POST["id"] ?? '');
                                $nama_pasien                    = mysqli_real_escape_string($koneksi, $_POST["nama_pasien"] ?? '');
                                $jenis_kelamin                  = mysqli_real_escape_string($koneksi, $_POST["jenis_kelamin"] ?? '');
                                $umur                           = intval($_POST["umur"] ?? 0);
                                $hipertensi                     = intval($_POST["hipertensi"] ?? 0);
                                $riwayat_jantung                = intval($_POST['riwayat_jantung'] ?? 0);
                                $ct_scan                        = intval($_POST["ct_scan"] ?? 0);
                                $bicara_pelo                    = intval($_POST["bicara_pelo"] ?? 0);
                                $penurunan_kesadaran            = intval($_POST["penurunan_kesadaran"] ?? 0);
                                $kelemahan_anggota_gerak_kanan  = intval($_POST["kelemahan_anggota_gerak_kanan"] ?? 0);
                                $kelemahan_anggota_gerak_kiri   = intval($_POST["kelemahan_anggota_gerak_kiri"] ?? 0);
                                $status_merokok                 = intval($_POST["status_merokok"] ?? 0);
                                $sakit_kepala                   = intval($_POST["sakit_kepala"] ?? 0);
                                $jenis_stroke                   = mysqli_real_escape_string($koneksi, $_POST["jenis_stroke"] ?? '');

                                // Validasi data
                                if(empty($nama_pasien) || empty($jenis_kelamin) || empty($jenis_stroke)) {
                                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <strong><i class="fas fa-exclamation-circle"></i> Gagal!</strong> Semua field harus diisi.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>';
                                } else {
                                    $update = mysqli_query($koneksi, "UPDATE training_data SET
                                        nama_pasien                       = '$nama_pasien',
                                        jenis_kelamin                     = '$jenis_kelamin',
                                        umur                              = '$umur',
                                        hipertensi                        = '$hipertensi',
                                        riwayat_jantung                   = '$riwayat_jantung',
                                        ct_scan                           = '$ct_scan',
                                        bicara_pelo                       = '$bicara_pelo',
                                        penurunan_kesadaran               = '$penurunan_kesadaran',
                                        kelemahan_anggota_gerak_kanan     = '$kelemahan_anggota_gerak_kanan',
                                        kelemahan_anggota_gerak_kiri      = '$kelemahan_anggota_gerak_kiri',
                                        status_merokok                    = '$status_merokok',
                                        sakit_kepala                      = '$sakit_kepala',
                                        jenis_stroke                      = '$jenis_stroke'
                                        WHERE id                          = '$id'");       
                                    
                                    if ($update) {
                                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                <strong><i class="fas fa-check-circle"></i> Berhasil!</strong> Data Training berhasil diperbarui.
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>';
                                        
                                        // Refresh data setelah update
                                        $sql = mysqli_query($koneksi, "SELECT * FROM training_data WHERE id = '$id'");
                                        $edit = mysqli_fetch_assoc($sql);
                                    } else {
                                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                <strong><i class="fas fa-exclamation-circle"></i> Gagal!</strong> Data Training gagal diperbarui. Error: ' . mysqli_error($koneksi) . '
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>';
                                    }
                                }
                            }
                            ?>
                            <form action="" method="POST">
                                <input type="hidden" name="id"
                                    value="<?php echo htmlspecialchars($edit['id'] ?? ''); ?>">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="nama_pasien">Nama</label>
                                                <input type="text" name="nama_pasien" id="nama_pasien"
                                                    class="form-control" placeholder="Masukan Nama" autocomplete="off"
                                                    required
                                                    value="<?php echo htmlspecialchars($edit['nama_pasien'] ?? ''); ?>">
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control"
                                                    required>
                                                    <option value="">--Pilih Jenis Kelamin--</option>
                                                    <option value="L"
                                                        <?php echo ($edit['jenis_kelamin'] ?? '') == 'L' ? 'selected' : ''; ?>>
                                                        Laki-laki</option>
                                                    <option value="P"
                                                        <?php echo ($edit['jenis_kelamin'] ?? '') == 'P' ? 'selected' : ''; ?>>
                                                        Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="umur">Umur</label>
                                                <input type="number" name="umur" id="umur" class="form-control"
                                                    placeholder="Masukan Umur" autocomplete="off" required min="1"
                                                    max="120"
                                                    value="<?php echo htmlspecialchars($edit['umur'] ?? ''); ?>">
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="hipertensi">Hipertensi</label>
                                                <select name="hipertensi" id="hipertensi" class="form-control" required>
                                                    <option value="">--Pilih Status Hipertensi--</option>
                                                    <option value="1"
                                                        <?php echo ($edit['hipertensi'] ?? '') == '1' ? 'selected' : ''; ?>>
                                                        Ya</option>
                                                    <option value="0"
                                                        <?php echo ($edit['hipertensi'] ?? '') == '0' ? 'selected' : ''; ?>>
                                                        Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="riwayat_jantung">Riwayat Jantung</label>
                                                <select name="riwayat_jantung" id="riwayat_jantung" class="form-control"
                                                    required>
                                                    <option value="">--Pilih Riwayat Jantung--</option>
                                                    <option value="1"
                                                        <?php echo ($edit['riwayat_jantung'] ?? '') == '1' ? 'selected' : ''; ?>>
                                                        Ya</option>
                                                    <option value="0"
                                                        <?php echo ($edit['riwayat_jantung'] ?? '') == '0' ? 'selected' : ''; ?>>
                                                        Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="ct_scan">CT Scan</label>
                                                <select name="ct_scan" id="ct_scan" class="form-control" required>
                                                    <option value="">--Pilih Hasil CT Scan--</option>
                                                    <option value="1"
                                                        <?php echo ($edit['ct_scan'] ?? '') == '1' ? 'selected' : ''; ?>>
                                                        Positif</option>
                                                    <option value="0"
                                                        <?php echo ($edit['ct_scan'] ?? '') == '0' ? 'selected' : ''; ?>>
                                                        Negatif</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="bicara_pelo">Bicara Pelo</label>
                                                <select name="bicara_pelo" id="bicara_pelo" class="form-control"
                                                    required>
                                                    <option value="">--Pilih Status Bicara Pelo--</option>
                                                    <option value="1"
                                                        <?php echo ($edit['bicara_pelo'] ?? '') == '1' ? 'selected' : ''; ?>>
                                                        Ya</option>
                                                    <option value="0"
                                                        <?php echo ($edit['bicara_pelo'] ?? '') == '0' ? 'selected' : ''; ?>>
                                                        Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="penurunan_kesadaran">Penurunan Kesadaran</label>
                                                <select name="penurunan_kesadaran" id="penurunan_kesadaran"
                                                    class="form-control" required>
                                                    <option value="">--Pilih Status Penurunan Kesadaran--</option>
                                                    <option value="1"
                                                        <?php echo ($edit['penurunan_kesadaran'] ?? '') == '1' ? 'selected' : ''; ?>>
                                                        Ya</option>
                                                    <option value="0"
                                                        <?php echo ($edit['penurunan_kesadaran'] ?? '') == '0' ? 'selected' : ''; ?>>
                                                        Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="kelemahan_anggota_gerak_kanan">Kelemahan Anggota Gerak
                                                    Kanan</label>
                                                <select name="kelemahan_anggota_gerak_kanan"
                                                    id="kelemahan_anggota_gerak_kanan" class="form-control" required>
                                                    <option value="">--Pilih Status Kelemahan--</option>
                                                    <option value="1"
                                                        <?php echo ($edit['kelemahan_anggota_gerak_kanan'] ?? '') == '1' ? 'selected' : ''; ?>>
                                                        Ya</option>
                                                    <option value="0"
                                                        <?php echo ($edit['kelemahan_anggota_gerak_kanan'] ?? '') == '0' ? 'selected' : ''; ?>>
                                                        Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="kelemahan_anggota_gerak_kiri">Kelemahan Anggota Gerak
                                                    Kiri</label>
                                                <select name="kelemahan_anggota_gerak_kiri"
                                                    id="kelemahan_anggota_gerak_kiri" class="form-control" required>
                                                    <option value="">--Pilih Status Kelemahan--</option>
                                                    <option value="1"
                                                        <?php echo ($edit['kelemahan_anggota_gerak_kiri'] ?? '') == '1' ? 'selected' : ''; ?>>
                                                        Ya</option>
                                                    <option value="0"
                                                        <?php echo ($edit['kelemahan_anggota_gerak_kiri'] ?? '') == '0' ? 'selected' : ''; ?>>
                                                        Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="status_merokok">Status Merokok</label>
                                                <select name="status_merokok" id="status_merokok" class="form-control"
                                                    required>
                                                    <option value="">--Pilih Status Merokok--</option>
                                                    <option value="1"
                                                        <?php echo ($edit['status_merokok'] ?? '') == '1' ? 'selected' : ''; ?>>
                                                        Ya</option>
                                                    <option value="0"
                                                        <?php echo ($edit['status_merokok'] ?? '') == '0' ? 'selected' : ''; ?>>
                                                        Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="sakit_kepala">Sakit Kepala</label>
                                                <select name="sakit_kepala" id="sakit_kepala" class="form-control"
                                                    required>
                                                    <option value="">--Pilih Status Sakit Kepala--</option>
                                                    <option value="1"
                                                        <?php echo ($edit['sakit_kepala'] ?? '') == '1' ? 'selected' : ''; ?>>
                                                        Ya</option>
                                                    <option value="0"
                                                        <?php echo ($edit['sakit_kepala'] ?? '') == '0' ? 'selected' : ''; ?>>
                                                        Tidak</option>
                                                </select>
                                            </div>
                                        </div> 
                                        <div class="mb-2">
                                            <div class="form-group">
                                                <label for="jenis_stroke">Jenis Stroke</label>
                                                <select name="jenis_stroke" id="jenis_stroke" class="form-control"
                                                    required>
                                                    <option value="">--Pilih Jenis Stroke--</option>
                                                    <option value="ISKEMIK"
                                                        <?php echo ($edit['jenis_stroke'] ?? '') == 'ISKEMIK' ? 'selected' : ''; ?>>
                                                        ISKEMIK</option>
                                                    <option value="HEMORAGIK"
                                                        <?php echo ($edit['jenis_stroke'] ?? '') == 'HEMORAGIK' ? 'selected' : ''; ?>>
                                                        HEMORAGIK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <button type="submit" name="update" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Update Data
                                        </button>
                                        <a href="index.php?mknn=data" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Batal
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>