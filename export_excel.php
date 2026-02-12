<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Cek akses
checkRole(['admin', 'manajer']);

$dari_tanggal = isset($_GET['dari']) ? $_GET['dari'] : date('Y-m-01');
$sampai_tanggal = isset($_GET['sampai']) ? $_GET['sampai'] : date('Y-m-d');

// Nama file download
$filename = "Laporan_Penjualan_" . date('dmY', strtotime($dari_tanggal)) . "-" . date('dmY', strtotime($sampai_tanggal)) . ".xls";

// Header HTTP untuk Download Excel
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Query Data
// Menggunakan '??' di PHP nanti untuk menangani kolom yang mungkin hilang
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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000000; padding: 8px; vertical-align: middle; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .header-title { font-size: 16px; font-weight: bold; text-align: center; border: none; }
    </style>
</head>
<body>

<table>
    <thead>
        <tr>
            <th colspan="12" style="border:none; font-size: 18px; padding: 15px;">LAPORAN PENJUALAN POS KASIR</th>
        </tr>
        <tr>
            <th colspan="12" style="border:none; font-size: 12px; font-weight: normal; padding-bottom: 20px;">
                Periode: <?= date('d F Y', strtotime($dari_tanggal)) ?> s/d <?= date('d F Y', strtotime($sampai_tanggal)) ?>
            </th>
        </tr>
        
        <tr style="background-color: #d9edf7;">
            <th>No</th>
            <th>No Transaksi</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Kasir</th>
            <th>Jml Item</th>
            <th>Subtotal</th>
            <th>Diskon</th>
            <th>Pajak</th>
            <th>Grand Total</th>
            <th>Bayar</th>
            <th>Kembalian</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        $total_omzet = 0;
        
        if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()): 
                // Gunakan operator '?? 0' untuk mencegah error Warning jika kolom tidak ada
                $subtotal = $row['subtotal'] ?? 0;
                $diskon = $row['diskon'] ?? 0;
                $pajak = $row['pajak'] ?? 0;
                $total = $row['total'] ?? 0;
                $bayar = $row['bayar'] ?? 0;
                $kembalian = $row['kembalian'] ?? 0;
                
                $total_omzet += $total;
        ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td class="text-left" style="mso-number-format:'\@';"><?= $row['no_transaksi'] ?></td> 
            <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
            <td class="text-center"><?= date('H:i', strtotime($row['tanggal'])) ?></td>
            <td class="text-left"><?= htmlspecialchars($row['nama_lengkap'] ?? '-') ?></td>
            <td class="text-center"><?= $row['jumlah_item'] ?></td>
            
            <td class="text-right"><?= number_format($subtotal, 0, ',', '.') ?></td>
            <td class="text-right"><?= number_format($diskon, 0, ',', '.') ?></td>
            <td class="text-right"><?= number_format($pajak, 0, ',', '.') ?></td>
            <td class="text-right" style="font-weight:bold; background-color: #f9f9f9;"><?= number_format($total, 0, ',', '.') ?></td>
            <td class="text-right"><?= number_format($bayar, 0, ',', '.') ?></td>
            <td class="text-right"><?= number_format($kembalian, 0, ',', '.') ?></td>
        </tr>
        <?php 
            endwhile; 
        else:
        ?>
        <tr>
            <td colspan="12" class="text-center" style="padding: 20px;">Belum ada data transaksi pada periode ini.</td>
        </tr>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr style="background-color: #ffffcc;">
            <td colspan="9" class="text-right" style="font-weight:bold; font-size: 14px;">TOTAL OMZET PERIODE INI</td>
            <td class="text-right" style="font-weight:bold; font-size: 14px; border: 2px solid #000;">
                Rp <?= number_format($total_omzet, 0, ',', '.') ?>
            </td>
            <td colspan="2" style="background-color: #f2f2f2;"></td>
        </tr>
    </tfoot>
</table>

</body>
</html>