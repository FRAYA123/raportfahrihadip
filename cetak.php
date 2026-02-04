<?php
require('fpdf.php');
include 'koneksi_fahri.php'; 

// Inisialisasi FPDF
$pdf = new FPDF('P','mm','A4');
$pdf->SetAutoPageBreak(true, 10);

// 1. Ambil Data Semua Siswa
$query_siswa = mysqli_query($conn, "SELECT * FROM siswa_fahri");

while($siswa = mysqli_fetch_array($query_siswa)){
    $pdf->AddPage();
    $nis_siswa = $siswa['nis'];

    // --- HEADER RAPORT ---
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 7, 'LAPORAN HASIL BELAJAR (RAPORT)', 0, 1, 'C');
    $pdf->Ln(10);

    // --- IDENTITAS SISWA ---
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(30, 6, 'Nama Siswa', 0, 0); $pdf->Cell(5, 6, ':', 0, 0); $pdf->Cell(70, 6, $siswa['nama_siswa'], 0, 0);
    $pdf->Cell(30, 6, 'Kelas', 0, 0);      $pdf->Cell(5, 6, ':', 0, 0); $pdf->Cell(30, 6, $siswa['kelas'], 0, 1);
    
    $pdf->Cell(30, 6, 'NIS', 0, 0);         $pdf->Cell(5, 6, ':', 0, 0); $pdf->Cell(70, 6, $siswa['nis'], 0, 0);
    $pdf->Cell(30, 6, 'Tahun Ajaran', 0, 0);$pdf->Cell(5, 6, ':', 0, 0); $pdf->Cell(30, 6, '2025/2026', 0, 1);
    $pdf->Ln(7);

    // --- HEADER TABEL NILAI (Kolom disesuaikan) ---
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(15, 10, 'No', 1, 0, 'C', true);
    $pdf->Cell(95, 10, 'Mata Pelajaran', 1, 0, 'C', true);
    $pdf->Cell(30, 10, 'Nilai', 1, 0, 'C', true); 
    $pdf->Cell(50, 10, 'Keterangan', 1, 1, 'C', true);

    // --- DATA NILAI ---
    $pdf->SetFont('Arial', '', 10);
    $no = 1;
    $sql_nilai = "SELECT * FROM nilai_fahri 
                  INNER JOIN mapel_fahri ON nilai_fahri.id_mapel = mapel_fahri.id_mapel 
                  WHERE nilai_fahri.nis = '$nis_siswa'";
    
    $query_nilai = mysqli_query($conn, $sql_nilai);
    
    while($nilai = mysqli_fetch_array($query_nilai)){
        $pdf->Cell(15, 8, $no++, 1, 0, 'C');
        $pdf->Cell(95, 8, $nilai['nama_mapel'], 1, 0);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(30, 8, $nilai['nilai_akhir'], 1, 0, 'C'); // Nilai Akhir
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(50, 8, $nilai['deskripsi'], 1, 1);
    }

    // --- TANDA TANGAN ---
    $pdf->Ln(20);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(130);
    $pdf->Cell(60, 6, 'Cimahi, ' . date('d M Y'), 0, 1, 'C');
    $pdf->Ln(20);
    $pdf->Cell(130);
    $pdf->SetFont('Arial', 'BU', 11);
    $pdf->Cell(60, 6, 'Fahri Hadi Pratama, S.Pd', 0, 1, 'C');
}

$pdf->Output('I', 'Raport_Siswa_Fahri.pdf');
?>
