<?php
/**
 * Admin - Export PDF
 * Export laporan pendapatan ke format PDF (HTML to PDF)
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';

requireAdmin();

// Get parameters
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

$bulanNama = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

// Get data pendapatan
$data = fetchAll("
    SELECT
        p.id,
        p.created_at,
        u.username,
        pj.nama as penjoki_nama,
        p.game,
        p.nominal,
        p.status_pembayaran,
        p.status_pengerjaan
    FROM pemesanan p
    JOIN users u ON p.user_id = u.id
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE MONTH(p.created_at) = ? 
    AND YEAR(p.created_at) = ?
    ORDER BY p.created_at DESC
", [$bulan, $tahun]);

// Calculate statistics
$totalPesanan = count($data);
$totalPendapatan = 0;
$pesananDeal = 0;

foreach ($data as $row) {
    if ($row['status_pembayaran'] === 'DEAL') {
        $totalPendapatan += $row['nominal'];
        $pesananDeal++;
    }
}

// Get game statistics
$gameStats = fetchAll("
    SELECT 
        game,
        COUNT(*) as jumlah
    FROM pemesanan 
    WHERE MONTH(created_at) = ? 
    AND YEAR(created_at) = ?
    GROUP BY game 
    ORDER BY jumlah DESC 
    LIMIT 5
", [$bulan, $tahun]);

// PDF Content (HTML)
ob_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendapatan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
        }
        
        .info-box {
            background: #f5f5f5;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #4a6bff;
        }
        
        .info-box table {
            width: 100%;
        }
        
        .info-box td {
            padding: 5px 10px;
        }
        
        .info-box td:first-child {
            font-weight: bold;
            width: 150px;
        }
        
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table.data th {
            background: #4a6bff;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        
        table.data td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        
        table.data tr:hover {
            background: #f9f9f9;
        }
        
        .summary {
            background: #e8f4f8;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
        }
        
        .summary h3 {
            margin-top: 0;
            color: #333;
        }
        
        .stat-item {
            display: inline-block;
            width: 30%;
            margin: 10px 1%;
            padding: 15px;
            background: white;
            border-left: 4px solid #28a745;
            text-align: center;
        }
        
        .stat-label {
            color: #666;
            font-size: 11px;
            margin-bottom: 5px;
        }
        
        .stat-value {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .badge-success { background: #28a745; color: white; }
        .badge-warning { background: #ffc107; color: #333; }
        .badge-danger { background: #dc3545; color: white; }
        .badge-info { background: #17a2b8; color: white; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>SISTEM PENJOKI</h1>
        <p>Laporan Pendapatan Bulanan</p>
        <p><strong><?= $bulanNama[(int)$bulan] ?> <?= $tahun ?></strong></p>
    </div>
    
    <!-- Info Box -->
    <div class="info-box">
        <table>
            <tr>
                <td>Periode</td>
                <td>: <?= $bulanNama[(int)$bulan] ?> <?= $tahun ?></td>
            </tr>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: <?= date('d/m/Y H:i:s') ?></td>
            </tr>
            <tr>
                <td>Dicetak Oleh</td>
                <td>: Admin - <?= $_SESSION['username'] ?></td>
            </tr>
        </table>
    </div>
    
    <!-- Summary Statistics -->
    <div class="summary">
        <h3>Ringkasan Periode</h3>
        <div class="stat-item">
            <div class="stat-label">Total Pesanan</div>
            <div class="stat-value"><?= $totalPesanan ?></div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Pesanan Lunas</div>
            <div class="stat-value"><?= $pesananDeal ?></div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Total Pendapatan</div>
            <div class="stat-value"><?= formatRupiah($totalPendapatan) ?></div>
        </div>
    </div>
    
    <!-- Game Favorit -->
    <?php if (!empty($gameStats)): ?>
    <h3 style="margin-top: 30px;">Top 5 Game Favorit</h3>
    <table class="data">
        <thead>
            <tr>
                <th width="50">Rank</th>
                <th>Game</th>
                <th width="100">Jumlah Pesanan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($gameStats as $idx => $gs): ?>
            <tr>
                <td><?= $idx + 1 ?></td>
                <td><?= htmlspecialchars($gs['game']) ?></td>
                <td><?= $gs['jumlah'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    
    <!-- Data Transaksi -->
    <h3>Detail Transaksi</h3>
    <table class="data">
        <thead>
            <tr>
                <th width="50">ID</th>
                <th width="100">Tanggal</th>
                <th>User</th>
                <th>Penjoki</th>
                <th>Game</th>
                <th width="100">Nominal</th>
                <th width="80">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data)): ?>
            <tr>
                <td colspan="7" style="text-align: center; color: #999;">
                    Tidak ada data untuk periode ini
                </td>
            </tr>
            <?php else: ?>
                <?php foreach ($data as $row): ?>
                <tr>
                    <td>#<?= $row['id'] ?></td>
                    <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['penjoki_nama']) ?></td>
                    <td><?= htmlspecialchars($row['game']) ?></td>
                    <td><?= formatRupiah($row['nominal']) ?></td>
                    <td>
                        <?php
                        $badgeClass = $row['status_pembayaran'] === 'DEAL' ? 'badge-success' : 'badge-warning';
                        ?>
                        <span class="badge <?= $badgeClass ?>">
                            <?= $row['status_pembayaran'] ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini digenerate otomatis oleh Sistem Penjoki</p>
        <p>&copy; <?= date('Y') ?> Sistem Penjoki. All rights reserved.</p>
    </div>
</body>
</html>
<?php
$html = ob_get_clean();

// Output as PDF (using browser print to PDF or save as HTML)
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4'
]);

$mpdf->WriteHTML($html);
$mpdf->Output(
    'Laporan_' . $bulanNama[(int)$bulan] . '_' . $tahun . '.pdf',
    'I' // I = inline, D = download
);
exit;

// For simple solution, we output as HTML that can be printed to PDF
// For production, use library like TCPDF or mPDF
echo $html;

// Alternative: Save as HTML for print
/*
header('Content-Type: text/html; charset=utf-8');
echo $html;
*/
?>