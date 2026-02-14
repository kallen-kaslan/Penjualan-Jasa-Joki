<?php
/**
 * Admin - Export Excel
 * Export laporan pendapatan ke format Excel (CSV)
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
        p.detail_tugas,
        p.nominal,
        p.status_pembayaran,
        p.status_pengerjaan,
        p.rating,
        p.review
    FROM pemesanan p
    JOIN users u ON p.user_id = u.id
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE MONTH(p.created_at) = ? 
    AND YEAR(p.created_at) = ?
    ORDER BY p.created_at DESC
", [$bulan, $tahun]);

// Set headers untuk download
$filename = "Laporan_Pendapatan_{$bulanNama[(int)$bulan]}_{$tahun}.csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Output stream
$output = fopen('php://output', 'w');

// UTF-8 BOM (agar Excel bisa baca UTF-8 dengan benar)
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Header CSV
fputcsv($output, [
    'ID Pesanan',
    'Tanggal',
    'User',
    'Penjoki',
    'Game',
    'Detail Tugas',
    'Nominal',
    'Status Pembayaran',
    'Status Pengerjaan',
    'Rating',
    'Review'
]);

// Calculate total
$totalPendapatan = 0;

// Data rows
foreach ($data as $row) {
    fputcsv($output, [
        $row['id'],
        date('d/m/Y H:i', strtotime($row['created_at'])),
        $row['username'],
        $row['penjoki_nama'],
        $row['game'],
        $row['detail_tugas'],
        $row['nominal'],
        $row['status_pembayaran'],
        $row['status_pengerjaan'],
        $row['rating'] ?? '-',
        $row['review'] ?? '-'
    ]);
    
    if ($row['status_pembayaran'] === 'DEAL') {
        $totalPendapatan += $row['nominal'];
    }
}

// Summary row
fputcsv($output, []);
fputcsv($output, ['RINGKASAN']);
fputcsv($output, ['Total Pesanan', count($data)]);
fputcsv($output, ['Total Pendapatan', $totalPendapatan]);
fputcsv($output, ['Periode', $bulanNama[(int)$bulan] . ' ' . $tahun]);
fputcsv($output, ['Dicetak', date('d/m/Y H:i:s')]);

fclose($output);
exit;
?>