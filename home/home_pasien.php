  <style>
        .stroke-card {
            border-left: 4px solid #dc3545;
            transition: transform 0.3s;
        }
        .stroke-card:hover {
            transform: translateY(-5px);
        }
        .risk-high {
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            color: white;
        }
        .risk-medium {
            background: linear-gradient(45deg, #ffd93d, #ffeaa7);
            color: #333;
        }
        .risk-low {
            background: linear-gradient(45deg, #6bcf7f, #a8e6cf);
            color: white;
        }
        .info-box-icon {
            border-radius: 10px;
        }
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        .progress-bar {
            border-radius: 20px;
        }
        .fact-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin: 10px 0;
            border-left: 4px solid #007bff;
        }
        .symptoms-list li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .symptoms-list li:last-child {
            border-bottom: none;
        }
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        .risk-factor-card {
            transition: all 0.3s;
            cursor: pointer;
        }
        .risk-factor-card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
  
  <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Dashboard Klasifikasi Penyakit Stroke</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item active">Dashboard Stroke</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->
       <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Header Dashboard -->
                <div class="dashboard-header">
                    <div class="row">
                        <div class="col-md-8">
                            <h3><i class="fas fa-brain mr-2"></i>Sistem Pemantauan dan Prediksi Risiko Stroke</h3>
                            <p class="mb-0">Dashboard ini menyediakan alat untuk memantau, menganalisis, dan memprediksi risiko penyakit stroke berdasarkan data pasien secara real-time.</p>
                        </div>                                               
                    </div>
                </div>               

                <!-- Pengertian Stroke Section -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>Pengertian Penyakit Stroke</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h4>Apa itu Stroke?</h4>
                                        <p class="text-justify">
                                            <strong>Stroke</strong> adalah kondisi medis serius yang terjadi ketika pasokan darah ke bagian otak tiba-tiba terganggu atau berkurang. Tanpa pasokan darah yang cukup, sel-sel otak mulai mati dalam hitungan menit. Stroke merupakan keadaan darurat medis yang membutuhkan penanganan segera.
                                        </p>
                                        
                                        <h5>Jenis-jenis Stroke:</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="fact-box bg-success">
                                                    <h6><i class="fas fa-tint text-danger"></i> Stroke Iskemik</h6>
                                                    <p class="mb-0">Terjadi ketika pembuluh darah yang menyuplai darah ke otak tersumbat (80-85% kasus)</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="fact-box bg-warning">
                                                    <h6><i class="fas fa-burst text-warning"></i> Stroke Hemoragik</h6>
                                                    <p class="mb-0">Terjadi ketika pembuluh darah di otak pecah dan menyebabkan pendarahan (15-20% kasus)</p>
                                                </div>
                                            </div>                                           
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <h5>Gejala Utama Stroke (FAST):</h5>
                                        <ul class="symptoms-list">
                                            <li><strong>F</strong>ace (Wajah) - Wajah turun sebelah</li>
                                            <li><strong>A</strong>rms (Lengan) - Kelemahan lengan sebelah</li>
                                            <li><strong>S</strong>peech (Bicara) - Bicara pelo atau tidak jelas</li>
                                            <li><strong>T</strong>ime (Waktu) - Segera ke rumah sakit</li>
                                        </ul>                                                                               
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <h4><i class="fas fa-brain mr-2"></i>Periksa Risiko Stroke Sekarang</h4>
                                <p class="mb-4">Gunakan alat prediksi kami untuk menilai risiko stroke secara instan</p>
                                <a href="index.php?mknn=klasifikasi" class="btn btn-danger btn-lg mr-3">
                                    <i class="fas fa-stethoscope mr-2"></i>Prediksi Risiko Stroke
                                </a>
                                <a href="index.php?mknn=hasil" class="btn btn-primary btn-lg mr-3">
                                    <i class="nav-icon fas fa-diagnoses"></i> Hasil Prediksi Pasien
                                </a>                                
                            </div>
                        </div>
                    </div>
                </div>

            </div><!--/. container-fluid -->
        </section>
        <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->