<?php
// export_pdf.php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Panggil library FPDF yang baru didownload
require_once 'includes/fpdf/fpdf.php';

// Cek akses
checkRole(['admin', 'manajer']);

// Ambil parameter tanggal
$dari_tanggal = isset($_GET['dari']) ? $_GET['dari'] : date('Y-m-01');
$sampai_tanggal = isset($_GET['sampai']) ? $_GET['sampai'] : date('Y-m-d');

// Query Data (Sama persis dengan laporan.php)
$query = "
    SELECT t.*, u.nama_lengkap, COUNT(td.id) as jumlah_item
    FROM transaksi t 
    LEFT JOIN users u ON t.user_id = u.id
    LEFT JOIN transaksi_detail td ON t.id = td.transaksi_id
    WHERE DATE(t.tanggal) BETWEEN '$dari_tanggal' AND '$sampai_tanggal'
    GROUP BY t.id
    ORDER BY t.tanggal DESC
";
$result = $conn->query($query);

// --- MULAI MEMBUAT PDF ---
// 'L' = Landscape (Memanjang), 'mm' = Milimeter, 'A4' = Ukuran Kertas
$pdf = new FPDF('L','mm','A4');
$pdf->AddPage();

// HEADER HALAMAN
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'LAPORAN PENJUALAN POS KASIR',0,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,5,'Periode: '.date('d-m-Y', strtotime($dari_tanggal)).' s/d '.date('d-m-Y', strtotime($sampai_tanggal)),0,1,'C');
$pdf->Ln(10); // Spasi ke bawah

// HEADER TABEL
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(200,220,255); // Warna latar biru muda

// Definisi lebar kolom (Total kira-kira 275mm untuk A4 Landscape)
$w = [10, 50, 25, 15, 35, 15, 30, 30, 30, 30]; 
// Urutan: No, No Trx, Tgl, Jam, Kasir, Item, Total, Bayar, Kembali

$header = ['No', 'No Transaksi', 'Tanggal', 'Jam', 'Kasir', 'Item', 'Total', 'Bayar', 'Kembali'];

// Cetak Header Tabel
foreach($header as $key => $val){
    $pdf->Cell($w[$key], 10, $val, 1, 0, 'C', true);
}
$pdf->Ln(); // Pindah baris

// ISI DATA
$pdf->SetFont('Arial','',9);
$no = 1;
$total_omzet = 0;

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()){
        $total_omzet += $row['total'];
        
        // Pastikan kolom numerik rata kanan (R), teks rata kiri (L) atau tengah (C)
        $pdf->Cell($w[0], 8, $no++, 1, 0, 'C');
        $pdf->Cell($w[1], 8, $row['no_transaksi'], 1, 0, 'L');
        $pdf->Cell($w[2], 8, date('d/m/Y', strtotime($row['tanggal'])), 1, 0, 'C');
        $pdf->Cell($w[3], 8, date('H:i', strtotime($row['tanggal'])), 1, 0, 'C');
        $pdf->Cell($w[4], 8, substr($row['nama_lengkap'] ?? '-', 0, 18), 1, 0, 'L'); // Potong nama jika kepanjangan
        $pdf->Cell($w[5], 8, $row['jumlah_item'], 1, 0, 'C');
        
        // Format Rupiah
        $pdf->Cell($w[6], 8, number_format($row['total'],0,',','.'), 1, 0, 'R');
        $pdf->Cell($w[7], 8, number_format($row['bayar'] ?? 0,0,',','.'), 1, 0, 'R');
        $pdf->Cell($w[8], 8, number_format($row['kembalian'] ?? 0,0,',','.'), 1, 0, 'R');
        
        $pdf->Ln();
    }
} else {
    $pdf->Cell(array_sum($w), 10, 'Tidak ada data transaksi', 1, 1, 'C');
}

// FOOTER TOTAL
$pdf->SetFont('Arial','B',10);
$pdf->Cell(array_sum(array_slice($w, 0, 6)), 10, 'TOTAL OMZET', 1, 0, 'R');
$pdf->Cell($w[6], 10, 'Rp '.number_format($total_omzet,0,',','.'), 1, 0, 'R');
// Sisa kotak kosong untuk kerapian
$pdf->Cell($w[7]+$w[8], 10, '', 1, 1, 'C');

// Output file PDF
$filename = "Laporan_".date('Ymd', strtotime($dari_tanggal)).".pdf";
$pdf->Output('D', $filename); // 'D' artinya Download
?>