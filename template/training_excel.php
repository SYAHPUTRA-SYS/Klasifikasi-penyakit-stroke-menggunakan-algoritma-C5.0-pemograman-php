<?php
// download_template.php
$autoloadPath1 = __DIR__ . '../../vendor/autoload.php';
$autoloadPath2 = __DIR__ . '../../vendor/autoload.php';

if (file_exists($autoloadPath1)) {
    require_once $autoloadPath1; 
} elseif (file_exists($autoloadPath2)) {
    require_once $autoloadPath2;
} else {
    // Jika tidak ditemukan, berikan pesan error
    header('Content-Type: text/html');
    echo "<h3>Error: PHPSpreadsheet tidak ditemukan</h3>";
    echo "<p>Pastikan Anda sudah menjalankan: <code>composer require phpoffice/phpspreadsheet</code></p>";
    exit;
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul - sesuaikan dengan kolom M (13 kolom)
$sheet->setCellValue('A1', 'TEMPLATE IMPORT DATA TRAINING STROKE');
$sheet->mergeCells('A1:M1');
$sheet->getStyle('A1')->getFont()->setSize(16)->setBold(true)->setColor(new Color(Color::COLOR_WHITE));
$sheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF007BFF');
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
$sheet->getRowDimension(1)->setRowHeight(30);

// Petunjuk
$sheet->setCellValue('A3', 'PETUNJUK PENGISIAN:');
$sheet->getStyle('A3')->getFont()->setBold(true)->setSize(12);
$sheet->setCellValue('A4', '1. Isi data mulai dari baris 8 (baris 7 adalah header)');
$sheet->setCellValue('A5', '2. Kolom dengan tanda * wajib diisi');
$sheet->setCellValue('A6', '3. Untuk kolom boolean (Ya/Tidak) bisa menggunakan: Ya, Tidak, 1, 0, Positif, Negatif');

// Informasi format data
$sheet->setCellValue('E3', 'FORMAT DATA:');
$sheet->getStyle('E3')->getFont()->setBold(true)->setSize(12);
$sheet->setCellValue('E4', '- Jenis Kelamin: L/P atau Laki/Perempuan');
$sheet->setCellValue('E5', '- Umur: Angka (0-120 tahun)');
$sheet->setCellValue('E6', '- CT Scan: Positif/Negatif atau 1/0');
$sheet->setCellValue('E7', '- Jenis Stroke: HEMORAGIK atau ISKEMIK');

// Header tabel - 13 kolom sesuai dengan import script
$headers = [
    'A' => 'Nama Pasien*',
    'B' => 'Jenis Kelamin*',
    'C' => 'Umur* (tahun)',
    'D' => 'Hipertensi*',
    'E' => 'Riwayat Jantung*',
    'F' => 'CT Scan*',
    'G' => 'Bicara Pelo*',
    'H' => 'Penurunan Kesadaran*',
    'I' => 'Kelemahan Gerak Kanan*',
    'J' => 'Kelemahan Gerak Kiri*',
    'K' => 'Status Merokok*',
    'L' => 'Sakit Kepala*',
    'M' => 'Jenis Stroke*'
];

// Tulis header di baris 7
$row = 7;
foreach ($headers as $col => $header) {
    $cell = $col . $row;
    $sheet->setCellValue($cell, $header);
    
    // Style header
    $sheet->getStyle($cell)->getFont()->setBold(true);
    $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle($cell)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE9ECEF');
    
    if (strpos($header, '*') !== false) {
        $sheet->getStyle($cell)->getFont()->getColor()->setARGB('FFDC3545');
    }
    
    // Set width
    $sheet->getColumnDimension($col)->setWidth(18);
}

// Contoh data training stroke sesuai dengan struktur tabel
$examples = [
    ['ANWAR ANAS', 'L', 26, 'Tidak', 'Tidak', 'Positif', 'Tidak', 'Tidak', 'Tidak', 'Ya', 'Tidak', 'Ya', 'ISKEMIK'],
    ['MUNANDAR', 'L', 35, 'Ya', 'Ya', 'Negatif', 'Tidak', 'Ya', 'Tidak', 'Tidak', 'Ya', 'Tidak', 'HEMORAGIK'],
    ['AMRI', 'L', 36, 'Tidak', 'Tidak', 'Negatif', 'Tidak', 'Tidak', 'Tidak', 'Ya', 'Ya', 'Tidak', 'ISKEMIK'],
    ['T MUSDIKAR AKBAR', 'L', 37, 'Ya', 'Tidak', 'Negatif', 'Tidak', 'Tidak', 'Ya', 'Tidak', 'Tidak', 'Tidak', 'ISKEMIK'],
    ['SYARKAWI', 'L', 37, 'Ya', 'Tidak', 'Negatif', 'Tidak', 'Tidak', 'Tidak', 'Tidak', 'Ya', 'Tidak', 'ISKEMIK'],
    ['DEDY BANGUN', 'L', 40, 'Tidak', 'Ya', 'Negatif', 'Tidak', 'Tidak', 'Tidak', 'Ya', 'Tidak', 'Tidak', 'ISKEMIK']
];

// Tulis contoh data mulai baris 8
$row = 8;
foreach ($examples as $data) {
    $sheet->setCellValue('A' . $row, $data[0]);   // Nama Pasien
    $sheet->setCellValue('B' . $row, $data[1]);   // Jenis Kelamin
    $sheet->setCellValue('C' . $row, $data[2]);   // Umur
    $sheet->setCellValue('D' . $row, $data[3]);   // Hipertensi
    $sheet->setCellValue('E' . $row, $data[4]);   // Riwayat Jantung
    $sheet->setCellValue('F' . $row, $data[5]);   // CT Scan
    $sheet->setCellValue('G' . $row, $data[6]);   // Bicara Pelo
    $sheet->setCellValue('H' . $row, $data[7]);   // Penurunan Kesadaran
    $sheet->setCellValue('I' . $row, $data[8]);   // Kelemahan Gerak Kanan
    $sheet->setCellValue('J' . $row, $data[9]);   // Kelemahan Gerak Kiri
    $sheet->setCellValue('K' . $row, $data[10]);  // Status Merokok
    $sheet->setCellValue('L' . $row, $data[11]);  // Sakit Kepala
    $sheet->setCellValue('M' . $row, $data[12]);  // Jenis Stroke
    $row++;
}

// Format angka untuk umur
$lastRow = $row - 1;
$sheet->getStyle('C8:C' . $lastRow)->getNumberFormat()->setFormatCode('0');

// Set width khusus untuk kolom nama
$sheet->getColumnDimension('A')->setWidth(25);
$sheet->getColumnDimension('M')->setAutoSize(true);

// Set border untuk data
$dataRange = 'A7:M' . $lastRow;
$styleArray = [
    'borders' => [
        'outline' => [
            'borderStyle' => Border::BORDER_MEDIUM,
            'color' => ['argb' => 'FF007BFF'],
        ],
        'inside' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => 'FFDEE2E6'],
        ],
    ],
];
$sheet->getStyle($dataRange)->applyFromArray($styleArray);

// Alternating row color untuk data
for ($i = 8; $i <= $lastRow; $i++) {
    if ($i % 2 == 0) {
        $sheet->getStyle('A' . $i . ':M' . $i)
              ->getFill()
              ->setFillType(Fill::FILL_SOLID)
              ->getStartColor()
              ->setARGB('FFF8F9FA');
    }
}

// Style untuk data contoh (non-editable)
$sheet->getStyle('A8:M' . $lastRow)->getFont()->setColor(new Color(Color::COLOR_DARKGREEN));

// Data validation untuk kolom Jenis Kelamin (kolom B)
$genderCol = 'B';
for ($r = 8; $r <= $lastRow; $r++) {
    $cell = $genderCol . $r;
    $validation = $sheet->getDataValidation($cell);
    $validation->setType(DataValidation::TYPE_LIST);
    $validation->setErrorStyle(DataValidation::STYLE_STOP);
    $validation->setAllowBlank(false);
    $validation->setShowInputMessage(true);
    $validation->setShowErrorMessage(true);
    $validation->setShowDropDown(true);
    $validation->setErrorTitle('Input error');
    $validation->setError('Value is not in list.');
    $validation->setPromptTitle('Pilih Jenis Kelamin');
    $validation->setPrompt('Pilih L untuk Laki-laki atau P untuk Perempuan.');
    $validation->setFormula1('"L,P"');
}

// Data validation untuk kolom Jenis Stroke (kolom M)
$strokeCol = 'M';
for ($r = 8; $r <= $lastRow; $r++) {
    $cell = $strokeCol . $r;
    $validation = $sheet->getDataValidation($cell);
    $validation->setType(DataValidation::TYPE_LIST);
    $validation->setErrorStyle(DataValidation::STYLE_STOP);
    $validation->setAllowBlank(false);
    $validation->setShowInputMessage(true);
    $validation->setShowErrorMessage(true);
    $validation->setShowDropDown(true);
    $validation->setErrorTitle('Input error');
    $validation->setError('Value is not in list.');
    $validation->setPromptTitle('Pilih Jenis Stroke');
    $validation->setPrompt('Pilih HEMORAGIK atau ISKEMIK.');
    $validation->setFormula1('"HEMORAGIK,ISKEMIK"');
}

// Data validation untuk kolom boolean (Hipertensi - Sakit Kepala)
$booleanCols = ['D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L'];
$booleanValues = '"Ya,Tidak,1,0,Positif,Negatif"';

foreach ($booleanCols as $col) {
    for ($r = 8; $r <= $lastRow; $r++) {
        $cell = $col . $r;
        $validation = $sheet->getDataValidation($cell);
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Value is not in list.');
        $validation->setPromptTitle('Pilih nilai');
        $validation->setPrompt('Pilih: Ya, Tidak, 1, 0, Positif, atau Negatif');
        $validation->setFormula1($booleanValues);
    }
}

// Footer informasi
$footerRow = $lastRow + 2;
$sheet->setCellValue('A' . $footerRow, 'CATATAN:');
$sheet->getStyle('A' . $footerRow)->getFont()->setBold(true);
$sheet->setCellValue('A' . ($footerRow + 1), '1. Data contoh bisa dihapus/diubah sesuai kebutuhan');
$sheet->setCellValue('A' . ($footerRow + 2), '2. Untuk mengisi banyak data, copy format baris 8 ke bawah');
$sheet->setCellValue('A' . ($footerRow + 3), '3. Simpan file dengan format .xlsx sebelum diupload');

// Auto filter untuk header
$sheet->setAutoFilter('A7:M7');

// Download file
$filename = 'template_data_training_stroke_' . date('Y-m-d') . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');
header('Pragma: public');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>