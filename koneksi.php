<?php
$koneksi = mysqli_connect("localhost", "root", "", "stroke_mknn");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Validasi Query
function query($query) { 
    global $koneksi;

    $result = mysqli_query($koneksi, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;

}
return $rows;
}

function tambah($data){
    global $koneksi;
    
    // Ambil data dengan penanganan undefined keys dan konversi tipe data
    $nama_pasien                    = htmlspecialchars($data["nama_pasien"] ?? '');
    $jenis_kelamin                  = htmlspecialchars($data["jenis_kelamin"] ?? '');
    $umur                           = htmlspecialchars($data["umur"] ?? '');
    $hipertensi                     = htmlspecialchars($data["hipertensi"] ?? '');
    $riwayat_jantung                = htmlspecialchars($data['riwayat_jantung'] ?? '');
    $ct_scan                        = htmlspecialchars($data["ct_scan"] ?? '');
    $bicara_pelo                    = htmlspecialchars($data["bicara_pelo"] ?? '');
    $penurunan_kesadaran            = htmlspecialchars($data["penurunan_kesadaran"] ?? '');
    
    // Khusus untuk kelemahan_anggota_gerak, konversi ke integer
    $kelemahan_anggota_gerak_kanan  = isset($data["kelemahan_anggota_gerak_kanan"]) 
        ? (int)$data["kelemahan_anggota_gerak_kanan"] 
        : 0;
    
    $kelemahan_anggota_gerak_kiri   = isset($data['kelemahan_anggota_gerak_kiri']) 
        ? (int)$data['kelemahan_anggota_gerak_kiri'] 
        : 0;
    
    $status_merokok                 = htmlspecialchars($data["status_merokok"] ?? '');
    $sakit_kepala                   = htmlspecialchars($data["sakit_kepala"] ?? '');
    $jenis_stroke                   = htmlspecialchars($data["jenis_stroke"] ?? '');

    $query ="INSERT INTO training_data 
        (nama_pasien, jenis_kelamin, umur, hipertensi, riwayat_jantung,
        ct_scan, bicara_pelo, penurunan_kesadaran, kelemahan_anggota_gerak_kanan, 
        kelemahan_anggota_gerak_kiri, status_merokok, sakit_kepala, jenis_stroke) 
        VALUES 
        ('$nama_pasien', '$jenis_kelamin', '$umur', '$hipertensi',
        '$riwayat_jantung', '$ct_scan', '$bicara_pelo', '$penurunan_kesadaran', 
        $kelemahan_anggota_gerak_kanan, $kelemahan_anggota_gerak_kiri, 
        '$status_merokok', '$sakit_kepala', '$jenis_stroke')";

    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}

function uji($data){
    global $koneksi;
    
    // Ambil data dengan penanganan undefined keys dan konversi tipe data
    $nama_pasien                    = htmlspecialchars($data["nama_pasien"] ?? '');
    $jenis_kelamin                  = htmlspecialchars($data["jenis_kelamin"] ?? '');
    $umur                           = htmlspecialchars($data["umur"] ?? '');
    $hipertensi                     = htmlspecialchars($data["hipertensi"] ?? '');
    $riwayat_jantung                = htmlspecialchars($data['riwayat_jantung'] ?? '');
    $ct_scan                        = htmlspecialchars($data["ct_scan"] ?? '');
    $bicara_pelo                    = htmlspecialchars($data["bicara_pelo"] ?? '');
    $penurunan_kesadaran            = htmlspecialchars($data["penurunan_kesadaran"] ?? '');
    
    // Khusus untuk kelemahan_anggota_gerak, konversi ke integer
    $kelemahan_anggota_gerak_kanan  = isset($data["kelemahan_anggota_gerak_kanan"]) 
        ? (int)$data["kelemahan_anggota_gerak_kanan"] 
        : 0;
    
    $kelemahan_anggota_gerak_kiri   = isset($data['kelemahan_anggota_gerak_kiri']) 
        ? (int)$data['kelemahan_anggota_gerak_kiri'] 
        : 0;
    
    $status_merokok                 = htmlspecialchars($data["status_merokok"] ?? '');
    $sakit_kepala                   = htmlspecialchars($data["sakit_kepala"] ?? '');
    

    $query1 ="INSERT INTO data_uji 
        (nama_pasien, jenis_kelamin, umur, hipertensi, riwayat_jantung,
        ct_scan, bicara_pelo, penurunan_kesadaran, kelemahan_anggota_gerak_kanan, 
        kelemahan_anggota_gerak_kiri, status_merokok, sakit_kepala) 
        VALUES 
        ('$nama_pasien', '$jenis_kelamin', '$umur', '$hipertensi',
        '$riwayat_jantung', '$ct_scan', '$bicara_pelo', '$penurunan_kesadaran', 
        $kelemahan_anggota_gerak_kanan, $kelemahan_anggota_gerak_kiri, 
        '$status_merokok', '$sakit_kepala')";

    mysqli_query($koneksi, $query1);
    return mysqli_affected_rows($koneksi);
}
?>