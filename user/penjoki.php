<?php
/**
 * User - Katalog Penjoki
 * Lihat daftar penjoki dengan filter dan search
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';

requireUser();

$pageTitle = 'Cari Penjoki';

// Filter & Search
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'rating'; // rating, harga_asc, harga_desc

$whereClause = "status_aktif = 1";
$params = [];

if (!empty($search)) {
    $whereClause .= " AND (nama LIKE ? OR spesialisasi_game LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Sorting
$orderBy = "rating_avg DESC";
switch ($sort) {
    case 'harga_asc':
        $orderBy = "harga_per_jam ASC";
        break;
    case 'harga_desc':
        $orderBy = "harga_per_jam DESC";
        break;
    case 'rating':
    default:
        $orderBy = "rating_avg DESC";
        break;
}

$penjokiList = fetchAll("
    SELECT * FROM penjoki 
    WHERE $whereClause 
    ORDER BY $orderBy
", $params);

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/sistem-joki/user/index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Cari Penjoki</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <h1 class="h3 mb-4 text-gray-800">
            <i class="fas fa-search"></i> Cari Penjoki
        </h1>
        
        <!-- Search & Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row align-items-end">
                    <div class="col-md-6">
                        <label>Cari Penjoki atau Game</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama penjoki atau spesialisasi game..." 
                               value="<?= clean($search) ?>">
                    </div>
                    <div class="col-md-4">
                        <label>Urutkan</label>
                        <select name="sort" class="form-control">
                            <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>
                                Rating Tertinggi
                            </option>
                            <option value="harga_asc" <?= $sort === 'harga_asc' ? 'selected' : '' ?>>
                                Harga Terendah
                            </option>
                            <option value="harga_desc" <?= $sort === 'harga_desc' ? 'selected' : '' ?>>
                                Harga Tertinggi
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Penjoki Grid -->
        <?php if (empty($penjokiList)): ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-user-slash fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada penjoki ditemukan</h5>
                    <p class="text-muted">Coba kata kunci lain atau reset pencarian</p>
                    <a href="/user/penjoki.php" class="btn btn-primary">Reset Pencarian</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($penjokiList as $pj): ?>
                    <div class="col-md-4 col-lg-3 mb-4">
                        <div class="card h-100 shadow-sm hover-card">
                            <!-- Foto Penjoki -->
                            <div class="text-center pt-4">
                                <?php if (!empty($pj['foto'])): ?>
                                    <img 
                                        src="/sistem-joki/uploads/foto_penjoki/<?= htmlspecialchars($pj['foto']) ?>"
                                        alt="Foto Penjoki"
                                        class="rounded-circle"
                                        style="
                                            width: 100px;
                                            height: 100px;
                                            object-fit: cover;
                                            border: 4px solid #fff;
                                            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                                        "
                                    >
                                <?php else: ?>
                                    <div 
                                        class="rounded-circle bg-secondary text-white mx-auto"
                                        style="
                                            width: 100px;
                                            height: 100px;
                                            line-height: 100px;
                                            font-size: 2rem;
                                            border: 4px solid #fff;
                                            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                                        "
                                    >
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-body text-center">
                                <h5 class="card-title mb-2"><?= clean($pj['nama']) ?></h5>
                                
                                <!-- Rating -->
                                <div class="mb-2">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= floor($pj['rating_avg'])): ?>
                                            <i class="fas fa-star text-warning"></i>
                                        <?php elseif ($i - 0.5 <= $pj['rating_avg']): ?>
                                            <i class="fas fa-star-half-alt text-warning"></i>
                                        <?php else: ?>
                                            <i class="far fa-star text-warning"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    <span class="ml-1"><?= number_format($pj['rating_avg'], 1) ?></span>
                                </div>
                                
                                <!-- Spesialisasi -->
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-gamepad"></i> 
                                    <?= clean($pj['spesialisasi_game']) ?>
                                </p>
                                
                                <!-- Social Media -->
                                <?php if ($pj['sosmed']): ?>
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-at"></i> <?= clean($pj['sosmed']) ?>
                                    </p>
                                <?php endif; ?>
                                
                                <!-- Harga -->
                                <h5 class="text-primary mb-3">
                                    <?= formatRupiah($pj['harga_per_jam']) ?><small>/jam</small>
                                </h5>
                                
                                <!-- Deskripsi singkat -->
                                <?php if ($pj['deskripsi']): ?>
                                    <p class="small text-muted mb-3">
                                        <?= substr(clean($pj['deskripsi']), 0, 80) ?>...
                                    </p>
                                <?php endif; ?>
                                
                                <!-- Actions -->
                                <div class="btn-group btn-group-sm btn-block">
                                    <!-- <button class="btn btn-outline-info" 
                                            onclick="viewDetail(<?= htmlspecialchars(json_encode($pj)) ?>)">
                                        <i class="fas fa-info-circle"></i> Detail
                                    </button> -->
                                    <a href="/sistem-joki/user/pesan.php?penjoki_id=<?= $pj['id'] ?>" 
                                       class="btn btn-primary">
                                        <i class="fas fa-shopping-cart"></i> Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Detail Penjoki -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Detail Penjoki</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="modalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <a href="#" id="btnPesan" class="btn btn-primary">
                    <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
}
</style>

<script>
function viewDetail(data) {
    const stars = generateStars(data.rating_avg);
    const html = `
        <div class="row">
            <div class="col-md-4 text-center">
                ${data.foto ? 
                    `<img src="/uploads/foto_penjoki/${data.foto}" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">` : 
                    `<div class="bg-secondary text-white rounded-circle mx-auto mb-3" style="width: 150px; height: 150px; line-height: 150px; font-size: 4rem;">
                        <i class="fas fa-user"></i>
                    </div>`
                }
                <h4>${data.nama}</h4>
                <div class="mb-2">${stars} ${data.rating_avg.toFixed(1)}</div>
                ${data.sosmed ? `<p class="text-muted"><i class="fas fa-at"></i> ${data.sosmed}</p>` : ''}
            </div>
            <div class="col-md-8">
                <table class="table table-borderless">
                    <tr>
                        <td width="150"><strong>Spesialisasi:</strong></td>
                        <td>${data.spesialisasi_game}</td>
                    </tr>
                    <tr>
                        <td><strong>Harga:</strong></td>
                        <td><h5 class="text-primary mb-0">${formatRupiah(data.harga_per_jam)}/jam</h5></td>
                    </tr>
                    <tr>
                        <td><strong>Rating:</strong></td>
                        <td>${stars} ${data.rating_avg.toFixed(2)}/5.00</td>
                    </tr>
                    <tr>
                        <td><strong>Deskripsi:</strong></td>
                        <td>${data.deskripsi || '-'}</td>
                    </tr>
                </table>
            </div>
        </div>
    `;
    
    document.getElementById('modalTitle').textContent = 'Detail - ' + data.nama;
    document.getElementById('modalBody').innerHTML = html;
    document.getElementById('btnPesan').href = '/sistem-joki/user/pesan.php?penjoki_id=' + data.id;
    $('#modalDetail').modal('show');
}

function generateStars(rating) {
    let stars = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= Math.floor(rating)) {
            stars += '<i class="fas fa-star text-warning"></i> ';
        } else if (i - 0.5 <= rating) {
            stars += '<i class="fas fa-star-half-alt text-warning"></i> ';
        } else {
            stars += '<i class="far fa-star text-warning"></i> ';
        }
    }
    return stars;
}

function formatRupiah(angka) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
}
</script>

<?php include __DIR__ . '/../views/default/footer.php'; ?>