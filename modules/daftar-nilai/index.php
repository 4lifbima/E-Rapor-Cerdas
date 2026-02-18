<?php
/**
 * Daftar Nilai Module - E-Rapor Cerdas
 */

require_once '../../config.php';

$conn = getDbConnection();

// Get filters
$idTahunFilter = $_GET['tahun'] ?? null;
$kelasFilter = $_GET['kelas'] ?? '';
$searchFilter = $_GET['search'] ?? '';
$sortByIncomplete = $_GET['sort_incomplete'] ?? 0;

// If no year specified, use active year
if (!$idTahunFilter) {
    $activeYear = getActiveTahunAjaran($conn);
    $idTahunFilter = $activeYear ? $activeYear['id_tahun'] : null;
}

// Get KKM for the selected year
$kkm = $idTahunFilter ? getKKM($conn, $idTahunFilter) : null;

// Build query
$whereClause = "WHERE 1=1";
$params = [];

if ($idTahunFilter) {
    $whereClause .= " AND s.id_tahun = ?";
    $params[] = $idTahunFilter;
}

if ($kelasFilter) {
    $whereClause .= " AND s.kelas = ?";
    $params[] = $kelasFilter;
}

if ($searchFilter) {
    $whereClause .= " AND (s.nis LIKE ? OR s.nama LIKE ?)";
    $params[] = "%$searchFilter%";
    $params[] = "%$searchFilter%";
}

// Get all grades with student info
$stmt = $conn->prepare("
    SELECT 
        s.nis,
        s.nama,
        s.kelas,
        t.nama_tahun,
        n.ipa,
        n.ips,
        n.bahasa_indonesia,
        n.matematika,
        n.bahasa_inggris,
        n.rata_rata,
        n.predikat,
        s.id_siswa
    FROM siswa s
    JOIN tahun_ajaran t ON s.id_tahun = t.id_tahun
    LEFT JOIN nilai n ON s.id_siswa = n.id_siswa
    $whereClause
    ORDER BY 
        CASE WHEN ? = 1 AND n.rata_rata < 71 THEN 0 ELSE 1 END,
        n.rata_rata ASC,
        s.nama ASC
");
$stmt->execute(array_merge($params, [$sortByIncomplete]));
$nilaiList = $stmt->fetchAll();

// Get tahun ajaran and kelas list
$tahunAjaranList = getAllTahunAjaran($conn);
$kelasList = $idTahunFilter ? getKelasFromData($conn, $idTahunFilter) : [];

$pageTitle = 'Daftar Nilai Siswa';
$pageSubtitle = 'Lihat dan kelola semua nilai siswa';

include '../../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Daftar Nilai</h5>
        <div class="d-flex gap-2">
            <a href="?tahun=<?= $idTahunFilter ?>&kelas=<?= $kelasFilter ?>&search=<?= urlencode($searchFilter) ?>&sort_incomplete=<?= $sortByIncomplete ? 0 : 1 ?>" 
               class="btn btn-sm btn-<?= $sortByIncomplete ? 'primary' : 'outline-primary' ?>">
                <i class="bi bi-sort-<?= $sortByIncomplete ? 'down' : 'up' ?>-alt"></i>
                <?= $sortByIncomplete ? 'Urutan Normal' : 'Belum Tuntas Dulu' ?>
            </a>
            <a href="<?= BASE_URL ?>modules/input-nilai/index.php?tahun=<?= $idTahunFilter ?>&kelas=<?= $kelasFilter ?>" 
               class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> Input Nilai
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" class="filter-bar mb-4">
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label">Tahun Ajaran</label>
                    <select name="tahun" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Tahun</option>
                        <?php foreach ($tahunAjaranList as $tahun): ?>
                        <option value="<?= $tahun['id_tahun'] ?>" <?= $idTahunFilter == $tahun['id_tahun'] ? 'selected' : '' ?>>
                            <?= sanitize($tahun['nama_tahun']) ?> <?= $tahun['status'] === 'Aktif' ? '(Aktif)' : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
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
                <div class="col-md-5">
                    <label class="form-label">Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari NIS atau Nama..." value="<?= sanitize($searchFilter) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </div>
        </form>
        
        <?php if ($idTahunFilter && $kkm): ?>
        <!-- KKM Info -->
        <div class="alert alert-info mb-3">
            <div class="row">
                <div class="col-md-12">
                    <strong>KKM Tahun Ajaran Ini:</strong>
                    IPA: <?= $kkm['ipa'] ?> | 
                    IPS: <?= $kkm['ips'] ?> | 
                    B. Indo: <?= $kkm['bahasa_indonesia'] ?> | 
                    MTK: <?= $kkm['matematika'] ?> | 
                    B. Ing: <?= $kkm['bahasa_inggris'] ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>IPA</th>
                        <th>IPS</th>
                        <th>B. Indo</th>
                        <th>MTK</th>
                        <th>B. Ing</th>
                        <th>Rata-rata</th>
                        <th>Predikat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($nilaiList as $row): 
                        // Determine color for each subject
                        $ipaClass = $kkm && $row['ipa'] !== null && $row['ipa'] < $kkm['ipa'] ? 'grade-belum-tuntas' : 'grade-tuntas';
                        $ipsClass = $kkm && $row['ips'] !== null && $row['ips'] < $kkm['ips'] ? 'grade-belum-tuntas' : 'grade-tuntas';
                        $bindoClass = $kkm && $row['bahasa_indonesia'] !== null && $row['bahasa_indonesia'] < $kkm['bahasa_indonesia'] ? 'grade-belum-tuntas' : 'grade-tuntas';
                        $mtkClass = $kkm && $row['matematika'] !== null && $row['matematika'] < $kkm['matematika'] ? 'grade-belum-tuntas' : 'grade-tuntas';
                        $bingClass = $kkm && $row['bahasa_inggris'] !== null && $row['bahasa_inggris'] < $kkm['bahasa_inggris'] ? 'grade-belum-tuntas' : 'grade-tuntas';
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><code><?= sanitize($row['nis']) ?></code></td>
                        <td><strong><?= sanitize($row['nama']) ?></strong></td>
                        <td><span class="badge badge-primary"><?= sanitize($row['kelas']) ?></span></td>
                        <td class="<?= $ipaClass ?>"><?= $row['ipa'] !== null ? $row['ipa'] : '-' ?></td>
                        <td class="<?= $ipsClass ?>"><?= $row['ips'] !== null ? $row['ips'] : '-' ?></td>
                        <td class="<?= $bindoClass ?>"><?= $row['bahasa_indonesia'] !== null ? $row['bahasa_indonesia'] : '-' ?></td>
                        <td class="<?= $mtkClass ?>"><?= $row['matematika'] !== null ? $row['matematika'] : '-' ?></td>
                        <td class="<?= $bingClass ?>"><?= $row['bahasa_inggris'] !== null ? $row['bahasa_inggris'] : '-' ?></td>
                        <td>
                            <?php if ($row['rata_rata']): ?>
                            <strong><?= number_format($row['rata_rata'], 2) ?></strong>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['predikat']): ?>
                            <span class="badge predikat-<?= strtolower($row['predikat']) ?>">
                                <?= $row['predikat'] ?>
                            </span>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['id_siswa']): ?>
                            <a href="<?= BASE_URL ?>modules/input-nilai/index.php?siswa=<?= $row['id_siswa'] ?>&tahun=<?= $idTahunFilter ?>&kelas=<?= $kelasFilter ?>" 
                               class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php else: ?>
                            <a href="<?= BASE_URL ?>modules/input-nilai/index.php?tahun=<?= $idTahunFilter ?>&kelas=<?= $kelasFilter ?>" 
                               class="btn btn-sm btn-success" title="Input">
                                <i class="bi bi-plus-lg"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($nilaiList)): ?>
                    <tr>
                        <td colspan="12" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="bi bi-journal-x"></i>
                                </div>
                                <h5 class="empty-state-title">Belum Ada Data Nilai</h5>
                                <p class="empty-state-text">
                                    <?php if (!$idTahunFilter): ?>
                                    Pilih tahun ajaran untuk menampilkan data
                                    <?php else: ?>
                                    Belum ada nilai yang diinput untuk filter ini
                                    <?php endif; ?>
                                </p>
                                <?php if ($idTahunFilter): ?>
                                <a href="<?= BASE_URL ?>modules/input-nilai/index.php?tahun=<?= $idTahunFilter ?>" class="btn btn-primary mt-2">
                                    <i class="bi bi-plus-lg"></i> Input Nilai Sekarang
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (count($nilaiList) > 0): ?>
        <div class="text-muted text-center mt-3">
            <small>Menampilkan <?= count($nilaiList) ?> siswa</small>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
