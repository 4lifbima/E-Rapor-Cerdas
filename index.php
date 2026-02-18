<?php
/**
 * Dashboard - E-Rapor Cerdas
 */

require_once 'config.php';

$conn = getDbConnection();

// Get filters
$idTahunFilter = $_GET['tahun'] ?? null;
$kelasFilter = $_GET['kelas'] ?? null;

// If no year specified, use active year
if (!$idTahunFilter) {
    $activeYear = getActiveTahunAjaran($conn);
    $idTahunFilter = $activeYear ? $activeYear['id_tahun'] : null;
}

// Get statistics
$stats = [
    'total_siswa' => 0,
    'rata_rata' => 0,
    'tuntas' => 0,
    'belum_tuntas' => 0
];

$subjectAverages = [0, 0, 0, 0, 0]; // IPA, IPS, B.Indo, MTK, B.Ing
$predikatDistribution = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0];

if ($idTahunFilter) {
    // Build query based on filters
    $whereClause = "WHERE s.id_tahun = ?";
    $params = [$idTahunFilter];
    
    if ($kelasFilter) {
        $whereClause .= " AND s.kelas = ?";
        $params[] = $kelasFilter;
    }
    
    // Get student count
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM siswa s $whereClause");
    $stmt->execute($params);
    $stats['total_siswa'] = $stmt->fetch()['total'];
    
    // Get average and tuntas/belum tuntas
    $stmt = $conn->prepare("
        SELECT 
            AVG(n.rata_rata) as rata_rata,
            SUM(CASE WHEN n.rata_rata >= 71 THEN 1 ELSE 0 END) as tuntas,
            SUM(CASE WHEN n.rata_rata < 71 THEN 1 ELSE 0 END) as belum_tuntas
        FROM nilai n
        JOIN siswa s ON n.id_siswa = s.id_siswa
        $whereClause
    ");
    $stmt->execute($params);
    $result = $stmt->fetch();
    
    $stats['rata_rata'] = $result['rata_rata'] ?? 0;
    $stats['tuntas'] = $result['tuntas'] ?? 0;
    $stats['belum_tuntas'] = $result['belum_tuntas'] ?? 0;
    
    // Get subject averages
    $stmt = $conn->prepare("
        SELECT 
            AVG(n.ipa) as ipa,
            AVG(n.ips) as ips,
            AVG(n.bahasa_indonesia) as bindo,
            AVG(n.matematika) as mtk,
            AVG(n.bahasa_inggris) as bing
        FROM nilai n
        JOIN siswa s ON n.id_siswa = s.id_siswa
        $whereClause
    ");
    $stmt->execute($params);
    $result = $stmt->fetch();
    
    $subjectAverages = [
        round($result['ipa'] ?? 0, 2),
        round($result['ips'] ?? 0, 2),
        round($result['bindo'] ?? 0, 2),
        round($result['mtk'] ?? 0, 2),
        round($result['bing'] ?? 0, 2)
    ];
    
    // Get predikat distribution
    $stmt = $conn->prepare("
        SELECT 
            SUM(CASE WHEN n.predikat = 'A' THEN 1 ELSE 0 END) as a,
            SUM(CASE WHEN n.predikat = 'B' THEN 1 ELSE 0 END) as b,
            SUM(CASE WHEN n.predikat = 'C' THEN 1 ELSE 0 END) as c,
            SUM(CASE WHEN n.predikat = 'D' THEN 1 ELSE 0 END) as d
        FROM nilai n
        JOIN siswa s ON n.id_siswa = s.id_siswa
        $whereClause
    ");
    $stmt->execute($params);
    $result = $stmt->fetch();
    
    $predikatDistribution = [
        $result['a'] ?? 0,
        $result['b'] ?? 0,
        $result['c'] ?? 0,
        $result['d'] ?? 0
    ];
}

// Get class list for filter
$kelasList = getKelasFromData($conn, $idTahunFilter);

// Get tahun ajaran list
$tahunAjaranList = getAllTahunAjaran($conn);

$pageTitle = 'Dashboard';
$pageSubtitle = 'Ringkasan statistik dan analisis data nilai siswa';

include 'includes/header.php';
?>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-value"><?= number_format($stats['rata_rata'], 1) ?></div>
                    <div class="stat-card-label">Rata-rata Nilai</div>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="stat-card success">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-value"><?= $stats['tuntas'] ?></div>
                    <div class="stat-card-label">Siswa Tuntas</div>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="stat-card danger">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-value"><?= $stats['belum_tuntas'] ?></div>
                    <div class="stat-card-label">Belum Tuntas</div>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-value"><?= $stats['total_siswa'] ?></div>
                    <div class="stat-card-label">Total Siswa</div>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="filter-bar">
    <form method="GET" action="" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tahun Ajaran</label>
            <select name="tahun" class="form-select" onchange="this.form.submit()">
                <option value="">Pilih Tahun Ajaran</option>
                <?php foreach ($tahunAjaranList as $tahun): ?>
                <option value="<?= $tahun['id_tahun'] ?>" <?= $idTahunFilter == $tahun['id_tahun'] ? 'selected' : '' ?>>
                    <?= sanitize($tahun['nama_tahun']) ?> <?= $tahun['status'] === 'Aktif' ? '(Aktif)' : '' ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Kelas</label>
            <select name="kelas" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                <?php foreach ($kelasList as $kelas): ?>
                <option value="<?= sanitize($kelas) ?>" <?= $kelasFilter === $kelas ? 'selected' : '' ?>>
                    <?= sanitize($kelas) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
</div>

<!-- Charts -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Rata-rata Nilai per Mata Pelajaran</h5>
            </div>
            <div class="card-body">
                <?php if ($idTahunFilter && $stats['total_siswa'] > 0): ?>
                <canvas id="subjectBarChart" data-chart-labels='["IPA", "IPS", "B. Indo", "Matematika", "B. Inggris"]' data-chart-data='<?= json_encode($subjectAverages) ?>' height="100"></canvas>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-bar-chart"></i>
                    </div>
                    <p class="empty-state-text">Pilih tahun ajaran untuk melihat grafik</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Distribusi Predikat</h5>
            </div>
            <div class="card-body">
                <?php if ($idTahunFilter && $stats['total_siswa'] > 0): ?>
                <canvas id="predikatPieChart" data-chart-data='<?= json_encode($predikatDistribution) ?>' height="200"></canvas>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-pie-chart"></i>
                    </div>
                    <p class="empty-state-text">Pilih tahun ajaran untuk melihat grafik</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Info -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi Ketuntasan</h5>
            </div>
            <div class="card-body">
                <?php
                $kkm = $idTahunFilter ? getKKM($conn, $idTahunFilter) : null;
                ?>
                <?php if ($kkm): ?>
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-semibold mb-3">KKM Tahun Ajaran Ini:</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><strong>IPA:</strong> <?= $kkm['ipa'] ?></li>
                            <li class="mb-2"><strong>IPS:</strong> <?= $kkm['ips'] ?></li>
                            <li class="mb-2"><strong>Bahasa Indonesia:</strong> <?= $kkm['bahasa_indonesia'] ?></li>
                            <li class="mb-2"><strong>Matematika:</strong> <?= $kkm['matematika'] ?></li>
                            <li class="mb-2"><strong>Bahasa Inggris:</strong> <?= $kkm['bahasa_inggris'] ?></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-semibold mb-3">Persentase Ketuntasan:</h6>
                        <?php 
                        $percentage = $stats['total_siswa'] > 0 ? ($stats['tuntas'] / $stats['total_siswa']) * 100 : 0;
                        ?>
                        <div class="progress mb-3" style="height: 25px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?= $percentage ?>%">
                                <?= number_format($percentage, 1) ?>%
                            </div>
                            <div class="progress-bar bg-danger" role="progressbar" style="width: <?= 100 - $percentage ?>%">
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            <span class="badge badge-tuntas">Tuntas: <?= $stats['tuntas'] ?> siswa</span>
                            <span class="badge badge-belum-tuntas ms-2">Belum Tuntas: <?= $stats['belum_tuntas'] ?> siswa</span>
                        </p>
                    </div>
                </div>
                <?php else: ?>
                <p class="text-muted">Belum ada pengaturan KKM untuk tahun ajaran ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
