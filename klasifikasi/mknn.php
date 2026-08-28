<?php

class ModifiedKNN {
    private $k;
    private $trainingData;
    
    public function __construct($k = 5) {
        $this->k = $k;
    }
    
    // Pemanggilan data training
    public function loadTrainingData($koneksi) {
        $sql = "SELECT umur, hipertensi, riwayat_jantung, ct_scan, bicara_pelo, 
                       penurunan_kesadaran, kelemahan_anggota_gerak_kanan, 
                       kelemahan_anggota_gerak_kiri, status_merokok, sakit_kepala, 
                       jenis_stroke 
                FROM training_data";
        $result = mysqli_query($koneksi, $sql);
        
        $this->trainingData = [];
        while ($row = mysqli_fetch_assoc($result)) {
            // Convert jenis_stroke to binary (0 untuk ISKEMIK, 1 untuk HEMORAGIK)
            $row['stroke_binary'] = $row['jenis_stroke'] == 'HEMORAGIK' ? 1 : 0;
            $this->trainingData[] = $row;
        }
    }
    // End Pemanggilan
    
    // Normalisasi data menggunakan Min-Max Scaling
    private function normalizeData($data) {
        // Cari min dan max untuk setiap fitur dari data training
        $minMax = $this->getMinMaxValues();
        
        $normalized = [];
        foreach ($data as $key => $value) {
            if ($key === 'jenis_stroke' || $key === 'stroke_binary') continue;
            
            if (isset($minMax[$key])) {
                $min = $minMax[$key]['min'];
                $max = $minMax[$key]['max'];
                
                if ($max != $min) {
                    $normalized[$key] = ($value - $min) / ($max - $min);
                } else {
                    $normalized[$key] = 0;
                }
            }
        }
        return $normalized;
    }
    
    private function getMinMaxValues() {
        $minMax = [];
        $features = ['umur', 'hipertensi', 'riwayat_jantung', 'ct_scan', 'bicara_pelo', 
                    'penurunan_kesadaran', 'kelemahan_anggota_gerak_kanan', 
                    'kelemahan_anggota_gerak_kiri', 'status_merokok', 'sakit_kepala'];
        
        foreach ($features as $feature) {
            $values = array_column($this->trainingData, $feature);
            $minMax[$feature] = [
                'min' => min($values),
                'max' => max($values)
            ];
        }
        
        return $minMax;
    }
    // End
    
    // Euclidean distance 
    private function calculateDistance($point1, $point2) {
        $distance = 0;
        foreach ($point1 as $feature => $value) {
            if ($feature === 'jenis_stroke' || $feature === 'stroke_binary') continue;
            
            if (isset($point2[$feature])) {
                $diff = $value - $point2[$feature]; 
                $distance += pow($diff, 2);
            }
        }
        
        return sqrt($distance);
    }

    
    public function predict($newPatient, $koneksi) {
        $this->loadTrainingData($koneksi);
        
        // Normalisasi data pasien baru
        $normalizedPatient = $this->normalizeData($newPatient);
        
        $distances = [];
        
        // Hitung jarak ke semua data training
        foreach ($this->trainingData as $index => $trainingPoint) {
            // Normalisasi data training
            $normalizedTraining = $this->normalizeData($trainingPoint);
            
            $distance = $this->calculateDistance($normalizedPatient, $normalizedTraining);
            $distances[] = [
                'index' => $index,
                'distance' => $distance,
                'stroke_type' => $trainingPoint['jenis_stroke'],
                'stroke_binary' => $trainingPoint['stroke_binary']
            ];
        }
        
        // Urutkan berdasarkan jarak terdekat
        usort($distances, function($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });
        
        // Ambil k tetangga terdekat
        $neighbors = array_slice($distances, 0, $this->k);
        
        // Hitung voting dengan pembobotan berdasarkan jarak
        $hemoragik_votes = 0;
        $iskemik_votes = 0;
        
        foreach ($neighbors as $neighbor) {
            $weight = 1 / ($neighbor['distance'] + 0.5); 
            
            if ($neighbor['stroke_binary'] == 1) { 
                $hemoragik_votes += $weight;
            } else { 
                $iskemik_votes += $weight;
            }
        }
        
        // Return hasil prediksi dan confidence score akurasi prediksi
        $prediction = $hemoragik_votes > $iskemik_votes ? 'HEMORAGIK' : 'ISKEMIK';
        $total_votes = $hemoragik_votes + $iskemik_votes;
        $confidence = $prediction == 'HEMORAGIK' ? 
            ($hemoragik_votes / $total_votes) * 100 : 
            ($iskemik_votes / $total_votes) * 100;
        
        return [
            'prediction' => $prediction,
            'confidence' => round($confidence, 2),
            'neighbors' => $neighbors,
            'hemoragik_votes' => $hemoragik_votes,
            'iskemik_votes' => $iskemik_votes,
            'total_neighbors' => $this->k
        ];
    }
    
    // FUNGSI BARU: Klasifikasi Massal untuk Data Uji
    public function batchPredict($testData, $koneksi) {
        $this->loadTrainingData($koneksi);
        $results = [];
        
        foreach ($testData as $index => $patientData) {
            // Format data pasien untuk prediksi
            $patient_features = [
                'umur' => intval($patientData['umur']),
                'hipertensi' => intval($patientData['hipertensi']),
                'riwayat_jantung' => intval($patientData['riwayat_jantung']),
                'ct_scan' => intval($patientData['ct_scan']),
                'bicara_pelo' => intval($patientData['bicara_pelo']),
                'penurunan_kesadaran' => intval($patientData['penurunan_kesadaran']),
                'kelemahan_anggota_gerak_kanan' => intval($patientData['kelemahan_anggota_gerak_kanan']),
                'kelemahan_anggota_gerak_kiri' => intval($patientData['kelemahan_anggota_gerak_kiri']),
                'status_merokok' => intval($patientData['status_merokok']),
                'sakit_kepala' => intval($patientData['sakit_kepala'])
            ];
            
            // Lakukan prediksi untuk setiap pasien
            $predictionResult = $this->predict($patient_features, $koneksi);
            
            // Tambahkan informasi pasien ke hasil
            $results[] = [
                'patient_data' => $patientData,
                'prediction_result' => $predictionResult,
                'success' => true
            ];
        }
        
        return $results;
    }
}

// Fungsi untuk memproses klasifikasi
function prosesKlasifikasi($data, $koneksi) {
    $mknn = new ModifiedKNN(5); 
    
    $patient_features = [
        'umur' => intval($data['umur']),
        'hipertensi' => intval($data['hipertensi']),
        'riwayat_jantung' => intval($data['riwayat_jantung']),
        'ct_scan' => intval($data['ct_scan']),
        'bicara_pelo' => intval($data['bicara_pelo']),
        'penurunan_kesadaran' => intval($data['penurunan_kesadaran']),
        'kelemahan_anggota_gerak_kanan' => intval($data['kelemahan_anggota_gerak_kanan']),
        'kelemahan_anggota_gerak_kiri' => intval($data['kelemahan_anggota_gerak_kiri']),
        'status_merokok' => intval($data['status_merokok']),
        'sakit_kepala' => intval($data['sakit_kepala'])
    ];
    
    return $mknn->predict($patient_features, $koneksi);
}

// FUNGSI BARU: Klasifikasi Massal dari Database
function prosesKlasifikasiMassal($koneksi, $limit = 100) {
    $mknn = new ModifiedKNN(5);
    
    // Ambil data uji dari database
    $sql = "SELECT * FROM data_uji LIMIT " . intval($limit);
    $result = mysqli_query($koneksi, $sql);
    
    $testData = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $testData[] = $row;
    }
    
    // Jika tidak ada data uji, return array kosong
    if (empty($testData)) {
        return [
            'success' => false,
            'message' => 'Tidak ada data uji yang ditemukan',
            'results' => [],
            'total_processed' => 0
        ];
    }
    
    // Lakukan prediksi massal
    $batchResults = $mknn->batchPredict($testData, $koneksi);
    
    // Hitung statistik
    $totalData = count($batchResults);
    $hemoragikCount = 0;
    $iskemikCount = 0;
    $totalConfidence = 0;
    
    foreach ($batchResults as $result) {
        if ($result['prediction_result']['prediction'] == 'HEMORAGIK') {
            $hemoragikCount++;
        } else {
            $iskemikCount++;
        }
        $totalConfidence += $result['prediction_result']['confidence'];
    }
    
    $averageConfidence = $totalConfidence / $totalData;
    
    return [
        'success' => true,
        'message' => 'Klasifikasi massal selesai',
        'results' => $batchResults,
        'statistics' => [
            'total_processed' => $totalData,
            'hemoragik_count' => $hemoragikCount,
            'iskemik_count' => $iskemikCount,
            'average_confidence' => round($averageConfidence, 2),
            'percentage_hemoragik' => round(($hemoragikCount / $totalData) * 100, 2),
            'percentage_iskemik' => round(($iskemikCount / $totalData) * 100, 2)
        ]
    ];
}

// FUNGSI BARU: Simpan Hasil Klasifikasi Massal ke Database
function simpanHasilKlasifikasiMassal($koneksi, $hasilKlasifikasi) {
    if (!$hasilKlasifikasi['success']) {
        return false;
    }
    
    $successCount = 0;
    $errorCount = 0;
    $errors = [];
    
    foreach ($hasilKlasifikasi['results'] as $result) {
        $patientData = $result['patient_data'];
        $predictionResult = $result['prediction_result'];
        
        // Cek apakah kolom 'source' ada di tabel pasien
        $checkColumn = mysqli_query($koneksi, "SHOW COLUMNS FROM pasien LIKE 'source'");
        $hasSourceColumn = (mysqli_num_rows($checkColumn) > 0);
        
        if ($hasSourceColumn) {
            // Jika ada kolom source, gunakan query dengan source
            $sql = "INSERT INTO pasien (
                nama_pasien, jenis_kelamin, umur, hipertensi, riwayat_jantung, 
                ct_scan, bicara_pelo, penurunan_kesadaran, kelemahan_anggota_gerak_kanan, 
                kelemahan_anggota_gerak_kiri, status_merokok, sakit_kepala, 
                prediksi_stroke, confidence, created_at, source
            ) VALUES (
                '" . mysqli_real_escape_string($koneksi, $patientData['nama_pasien'] ?? 'Data Uji') . "', 
                '" . mysqli_real_escape_string($koneksi, $patientData['jenis_kelamin'] ?? 'Tidak Diketahui') . "', 
                '" . intval($patientData['umur']) . "', 
                '" . intval($patientData['hipertensi']) . "', 
                '" . intval($patientData['riwayat_jantung']) . "', 
                '" . intval($patientData['ct_scan']) . "', 
                '" . intval($patientData['bicara_pelo']) . "', 
                '" . intval($patientData['penurunan_kesadaran']) . "', 
                '" . intval($patientData['kelemahan_anggota_gerak_kanan']) . "', 
                '" . intval($patientData['kelemahan_anggota_gerak_kiri']) . "', 
                '" . intval($patientData['status_merokok']) . "', 
                '" . intval($patientData['sakit_kepala']) . "', 
                '" . mysqli_real_escape_string($koneksi, $predictionResult['prediction']) . "', 
                '" . $predictionResult['confidence'] . "', 
                NOW(),
                'data_uji'
            )";
        } else {
            // Jika tidak ada kolom source, gunakan query tanpa source
            $sql = "INSERT INTO pasien (
                nama_pasien, jenis_kelamin, umur, hipertensi, riwayat_jantung, 
                ct_scan, bicara_pelo, penurunan_kesadaran, kelemahan_anggota_gerak_kanan, 
                kelemahan_anggota_gerak_kiri, status_merokok, sakit_kepala, 
                prediksi_stroke, confidence, created_at
            ) VALUES (
                '" . mysqli_real_escape_string($koneksi, $patientData['nama_pasien'] ?? 'Data Uji') . "', 
                '" . mysqli_real_escape_string($koneksi, $patientData['jenis_kelamin'] ?? 'Tidak Diketahui') . "', 
                '" . intval($patientData['umur']) . "', 
                '" . intval($patientData['hipertensi']) . "', 
                '" . intval($patientData['riwayat_jantung']) . "', 
                '" . intval($patientData['ct_scan']) . "', 
                '" . intval($patientData['bicara_pelo']) . "', 
                '" . intval($patientData['penurunan_kesadaran']) . "', 
                '" . intval($patientData['kelemahan_anggota_gerak_kanan']) . "', 
                '" . intval($patientData['kelemahan_anggota_gerak_kiri']) . "', 
                '" . intval($patientData['status_merokok']) . "', 
                '" . intval($patientData['sakit_kepala']) . "', 
                '" . mysqli_real_escape_string($koneksi, $predictionResult['prediction']) . "', 
                '" . $predictionResult['confidence'] . "', 
                NOW()
            )";
        }
        
        if (mysqli_query($koneksi, $sql)) {
            $successCount++;
        } else {
            $errorCount++;
            $errors[] = mysqli_error($koneksi);
        }
    }
    
    // Cek apakah tabel batch_klasifikasi_stats ada
    $checkTable = mysqli_query($koneksi, "SHOW TABLES LIKE 'batch_klasifikasi_stats'");
    if (mysqli_num_rows($checkTable) > 0) {
        // Simpan statistik batch ke tabel tersendiri
        $statisticsSql = "INSERT INTO batch_klasifikasi_stats (
            total_data, hemoragik_count, iskemik_count, 
            average_confidence, success_count, error_count, 
            processed_at
        ) VALUES (
            '" . $hasilKlasifikasi['statistics']['total_processed'] . "',
            '" . $hasilKlasifikasi['statistics']['hemoragik_count'] . "',
            '" . $hasilKlasifikasi['statistics']['iskemik_count'] . "',
            '" . $hasilKlasifikasi['statistics']['average_confidence'] . "',
            '" . $successCount . "',
            '" . $errorCount . "',
            NOW()
        )";
        
        mysqli_query($koneksi, $statisticsSql);
    }
    
    return [
        'success' => true,
        'total_saved' => $successCount,
        'total_errors' => $errorCount,
        'errors' => $errors
    ];
}

// Fungsi untuk menyimpan hasil klasifikasi ke tabel pasien
function simpanHasilKlasifikasi($patient_data, $prediction_result, $koneksi) {
    $sql = "INSERT INTO pasien (
        nama_pasien, jenis_kelamin, umur, hipertensi, riwayat_jantung, 
        ct_scan, bicara_pelo, penurunan_kesadaran, kelemahan_anggota_gerak_kanan, 
        kelemahan_anggota_gerak_kiri, status_merokok, sakit_kepala, 
        prediksi_stroke, confidence, created_at
    ) VALUES (
        '" . mysqli_real_escape_string($koneksi, $patient_data['nama_pasien']) . "', 
        '" . mysqli_real_escape_string($koneksi, $patient_data['jenis_kelamin']) . "', 
        '" . intval($patient_data['umur']) . "', 
        '" . intval($patient_data['hipertensi']) . "', 
        '" . intval($patient_data['riwayat_jantung']) . "', 
        '" . intval($patient_data['ct_scan']) . "', 
        '" . intval($patient_data['bicara_pelo']) . "', 
        '" . intval($patient_data['penurunan_kesadaran']) . "', 
        '" . intval($patient_data['kelemahan_anggota_gerak_kanan']) . "', 
        '" . intval($patient_data['kelemahan_anggota_gerak_kiri']) . "', 
        '" . intval($patient_data['status_merokok']) . "', 
        '" . intval($patient_data['sakit_kepala']) . "', 
        '" . mysqli_real_escape_string($koneksi, $prediction_result['prediction']) . "', 
        '" . $prediction_result['confidence'] . "', 
        NOW()
    )";
    
    return mysqli_query($koneksi, $sql);
}

?>