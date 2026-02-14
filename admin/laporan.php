<?php
/**
 * Admin - Laporan & Statistik
 * Export pendapatan & statistik game favorit
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';

requireAdmin();

$pageTitle = 'Laporan & Statistik';

// Get bulan & tahun filter
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// Statistik Pendapatan Bulan Ini
$pendapatanBulan = fetchOne("
    SELECT 
        COUNT(*) as total_pesanan,
        COALESCE(SUM(nominal), 0) as total_pendapatan,
        COALESCE(AVG(nominal), 0) as rata_nominal
    FROM pemesanan 
    WHERE status_pembayaran = 'DEAL' 
    AND MONTH(created_at) = ? 
    AND YEAR(created_at) = ?
", [$bulan, $tahun]);

// Statistik Game Favorit (untuk chart)
$gameFavorit = fetchAll("
    SELECT 
        game,
        COUNT(*) as jumlah_pesanan,
        SUM(nominal) as total_nilai
    FROM pemesanan 
    WHERE MONTH(created_at) = ? 
    AND YEAR(created_at) = ?
    GROUP BY game 
    ORDER BY jumlah_pesanan DESC 
    LIMIT 10
", [$bulan, $tahun]);

// Detail Pendapatan per Hari
$pendapatanHarian = fetchAll("
    SELECT 
        DATE(created_at) as tanggal,
        COUNT(*) as jumlah_pesanan,
        SUM(nominal) as total
    FROM pemesanan 
    WHERE status_pembayaran = 'DEAL'
    AND MONTH(created_at) = ? 
    AND YEAR(created_at) = ?
    GROUP BY DATE(created_at)
    ORDER BY tanggal ASC
", [$bulan, $tahun]);

// Top Penjoki Bulan Ini
$topPenjoki = fetchAll("
    SELECT 
        pj.nama,
        pj.foto,
        COUNT(p.id) as jumlah_pesanan,
        SUM(p.nominal) as total_pendapatan,
        AVG(p.rating) as avg_rating
    FROM pemesanan p
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE MONTH(p.created_at) = ? 
    AND YEAR(p.created_at) = ?
    GROUP BY p.penjoki_id
    ORDER BY jumlah_pesanan DESC
    LIMIT 5
", [$bulan, $tahun]);

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Laporan & Statistik</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chart-line"></i> Laporan & Statistik
            </h1>
        </div>
        
        <!-- Filter Bulan & Tahun -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="form-inline">
                    <label class="mr-2">Filter Periode:</label>
                    <select name="bulan" class="form-control mr-2">
                        <?php
                        $bulanNama = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        for ($m = 1; $m <= 12; $m++):
                        ?>
                            <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT) ?>" 
                                    <?= $bulan == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' ?>>
                                <?= $bulanNama[$m] ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                    
                    <select name="tahun" class="form-control mr-2">
                        <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                            <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                    
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-filter"></i> Tampilkan
                    </button>
                    
                    <a href="/sistem-joki/admin/export-excel.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>" 
                       class="btn btn-success mr-2" target="_blank">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>
                </form>
            </div>
        </div>
        
        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stat-card info">
                    <div class="card-body">
                        <h6 class="text-muted">Total Pesanan</h6>
                        <h3 class="mb-0"><?= $pendapatanBulan['total_pesanan'] ?></h3>
                        <small class="text-muted">Bulan ini</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card success">
                    <div class="card-body">
                        <h6 class="text-muted">Total Pendapatan</h6>
                        <h3 class="mb-0"><?= formatRupiah($pendapatanBulan['total_pendapatan']) ?></h3>
                        <small class="text-muted">Bulan ini</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card warning">
                    <div class="card-body">
                        <h6 class="text-muted">Rata-rata Nominal</h6>
                        <h3 class="mb-0"><?= formatRupiah($pendapatanBulan['rata_nominal']) ?></h3>
                        <small class="text-muted">Per pesanan</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Chart Game Favorit -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-gamepad"></i> Statistik Game Favorit - 
                    <?= $bulanNama[(int)$bulan] ?> <?= $tahun ?>
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($gameFavorit)): ?>
                    <p class="text-center text-muted py-4">Belum ada data untuk periode ini</p>
                <?php else: ?>
                    <canvas id="gameChart" height="80"></canvas>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="row">
            <!-- Top Penjoki -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-trophy"></i> Top Penjoki Bulan Ini</h6>
                    </div>
                    <div class="card-body">
                        <?php if (empty($topPenjoki)): ?>
                            <p class="text-center text-muted">Belum ada data</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Penjoki</th>
                                            <th>Pesanan</th>
                                            <th>Pendapatan</th>
                                            <th>Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($topPenjoki as $idx => $tp): ?>
                                            <tr>
                                                <td>
                                                    <span class="badge badge-primary mr-2">#<?= $idx + 1 ?></span>
                                                    <?= clean($tp['nama']) ?>
                                                </td>
                                                <td><?= $tp['jumlah_pesanan'] ?></td>
                                                <td><?= formatRupiah($tp['total_pendapatan']) ?></td>
                                                <td>
                                                    <i class="fas fa-star text-warning"></i>
                                                    <?= number_format($tp['avg_rating'] ?? 0, 1) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Pendapatan Harian -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-calendar"></i> Pendapatan Harian</h6>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <?php if (empty($pendapatanHarian)): ?>
                            <p class="text-center text-muted">Belum ada data</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Pesanan</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pendapatanHarian as $ph): ?>
                                            <tr>
                                                <td><?= date('d M Y', strtotime($ph['tanggal'])) ?></td>
                                                <td><?= $ph['jumlah_pesanan'] ?></td>
                                                <td><strong><?= formatRupiah($ph['total']) ?></strong></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
<?php if (!empty($gameFavorit)): ?>
// Data untuk chart
const gameLabels = <?= json_encode(array_column($gameFavorit, 'game')) ?>;
const gameData = <?= json_encode(array_column($gameFavorit, 'jumlah_pesanan')) ?>;
const gameValues = <?= json_encode(array_column($gameFavorit, 'total_nilai')) ?>;

// Generate random colors
const colors = [
    'rgba(255, 99, 132, 0.7)',
    'rgba(54, 162, 235, 0.7)',
    'rgba(255, 206, 86, 0.7)',
    'rgba(75, 192, 192, 0.7)',
    'rgba(153, 102, 255, 0.7)',
    'rgba(255, 159, 64, 0.7)',
    'rgba(199, 199, 199, 0.7)',
    'rgba(83, 102, 255, 0.7)',
    'rgba(255, 99, 71, 0.7)',
    'rgba(144, 238, 144, 0.7)'
];

// Create chart
const ctx = document.getElementById('gameChart').getContext('2d');
const gameChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: gameLabels,
        datasets: [{
            label: 'Jumlah Pesanan',
            data: gameData,
            backgroundColor: colors,
            borderColor: colors.map(c => c.replace('0.7', '1')),
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    afterLabel: function(context) {
                        const index = context.dataIndex;
                        const value = gameValues[index];
                        return 'Total Nilai: Rp ' + new Intl.NumberFormat('id-ID').format(value);
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
<?php endif; ?>
</script>

<?php include __DIR__ . '/../views/default/footer.php'; ?>