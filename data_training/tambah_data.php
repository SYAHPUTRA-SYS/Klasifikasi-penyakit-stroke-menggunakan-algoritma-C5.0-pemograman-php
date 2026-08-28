 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
     <!-- Content Header (Page header) -->
     <div class="content-header">
         <div class="container-fluid">
             <div class="row mb-2">
                 <div class="col-sm-6">
                     <h1 class="m-0">Tambah Data Training</h1>
                 </div><!-- /.col -->
                 <div class="col-sm-6">
                     <ol class="breadcrumb float-sm-right">
                         <li class="breadcrumb-item"><a href="index.php?mknn=home">Home</a></li>
                         <li class="breadcrumb-item active">Data Training</li>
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
                         <div class="card-header bg-primary text-white">
                             <h5 class="card-title">Form Tambah Data Training</h5>
                         </div>
                         <div class="card-body">
                             <?php
                            if(isset($_POST["tambah"])){
                                if (tambah($_POST) > 0) {
                                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <strong><i class="fas fa-check-circle"></i> Berhasil!</strong> Data Training berhasil ditambahkan.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>';
                                } else {
                                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <strong><i class="fas fa-exclamation-circle"></i> Gagal!</strong> Data Training gagal ditambahkan.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>';
                                }
                            }
                            ?>
                             <form action="" method="POST">
                                 <div class="row">
                                     <div class="col-md-6">
                                         <div class="mb-2">
                                             <div class="form-group">
                                                 <label for="nama_pasien">Nama</label>
                                                 <input type="text" name="nama_pasien" id="nama_pasien"
                                                     class="form-control" placeholder="Masukan Nama" autocomplete="off"
                                                     required>
                                             </div>
                                         </div>
                                         <div class="mb-2">
                                             <div class="form-group">
                                                 <label for="jenis_kelamin">Jenis Kelamin</label>
                                                 <select name="jenis_kelamin" id="jenis_kelamin" class="form-control"
                                                     required>
                                                     <option value="">--Pilih Jenis Kelamin--</option>
                                                     <option value="L">L</option>
                                                     <option value="P">P</option>
                                                 </select>
                                             </div>
                                         </div>
                                         <div class="mb-2">
                                             <div class="form-group">
                                                 <label for="umur">Umur</label>
                                                 <input type="number" name="umur" id="umur" class="form-control"
                                                     placeholder="Masukan Umur" autocomplete="off" required min="1"
                                                     max="120">
                                             </div>
                                         </div>
                                         <div class="mb-2">
                                             <div class="form-group">
                                                 <label for="hipertensi">Hipertensi</label>
                                                 <select name="hipertensi" id="hipertensi" class="form-control"
                                                     required>
                                                     <option value="">--Pilih Status Hipertensi--</option>
                                                     <option value="1">Ya</option>
                                                     <option value="0">Tidak</option>
                                                 </select>
                                             </div>
                                         </div>
                                         <div class="mb-2">
                                             <div class="form-group">
                                                 <label for="riwayat_jantung">Riwayat Jantung</label>
                                                 <select name="riwayat_jantung" id="riwayat_jantung"
                                                     class="form-control" required>
                                                     <option value="">--Pilih Riwayat Jantung--</option>
                                                     <option value="1">Ya</option>
                                                     <option value="0">Tidak</option>
                                                 </select>
                                             </div>
                                         </div>
                                         <div class="mb-2">
                                             <div class="form-group">
                                                 <label for="ct_scan">CT Scan</label>
                                                 <select name="ct_scan" id="ct_scan" class="form-control" required>
                                                     <option value="">--Pilih Hasil CT Scan--</option>
                                                     <option value="1">Positif</option>
                                                     <option value="0">Negatif</option>
                                                 </select>
                                             </div>
                                         </div>
                                         <div class="mb-2">
                                             <div class="form-group">
                                                 <label for="bicara_pelo">Bicara Pelo</label>
                                                 <select name="bicara_pelo" id="bicara_pelo" class="form-control"
                                                     required>
                                                     <option value="">--Pilih Status Bicara Pelo--</option>
                                                     <option value="1">Ya</option>
                                                     <option value="0">Tidak</option>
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
                                                     <option value="1">Ya</option>
                                                     <option value="0">Tidak</option>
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
                                                     <option value="1">Ya</option>
                                                     <option value="0">Tidak</option>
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
                                                     <option value="1">Ya</option>
                                                     <option value="0">Tidak</option>
                                                 </select>
                                             </div>
                                         </div>
                                         <div class="mb-2">
                                             <div class="form-group">
                                                 <label for="status_merokok">Status Merokok</label>
                                                 <select name="status_merokok" id="status_merokok" class="form-control"
                                                     required>
                                                     <option value="">--Pilih Status Merokok--</option>
                                                     <option value="1">Ya</option>
                                                     <option value="0">Tidak</option>
                                                 </select>
                                             </div>
                                         </div>
                                         <div class="mb-2">
                                             <div class="form-group">
                                                 <label for="sakit_kepala">Sakit Kepala</label>
                                                 <select name="sakit_kepala" id="sakit_kepala" class="form-control"
                                                     required>
                                                     <option value="">--Pilih Status Sakit Kepala--</option>
                                                     <option value="1">Ya</option>
                                                     <option value="0">Tidak</option>
                                                 </select>
                                             </div>
                                         </div>
                                         <div class="mb-2">
                                             <div class="form-group">
                                                 <label for="jenis_stroke">Jenis Stroke</label>
                                                 <select name="jenis_stroke" id="jenis_stroke" class="form-control"
                                                     required>
                                                     <option value="">--Pilih Jenis Stroke--</option>
                                                     <option value="ISKEMIK">ISKEMIK</option>
                                                     <option value="HEMORAGIK">HEMORAGIK</option>
                                                 </select>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="row">
                                     <div class="col-12">
                                         <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                                         <a href="index.php?mknn=data" class="btn btn-secondary">Batal</a>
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