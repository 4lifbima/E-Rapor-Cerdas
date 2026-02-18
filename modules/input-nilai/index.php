<?php
/**
 * Input Nilai Module - E-Rapor Cerdas
 */

require_once '../../config.php';

$conn = getDbConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idSiswa = $_POST['id_siswa'] ?? 0;
    $ipa = $_POST['ipa'] ?? 0;
    $ips = $_POST['ips'] ?? 0;
    $bindo = $_POST['bahasa_indonesia'] ?? 0;
    $mtk = $_POST['matematika'] ?? 0;
    $bing = $_POST['bahasa_inggris'] ?? 0;
    
    // Validation
    if (empty($idSiswa)) {
        showToast('Pilih siswa terlebih dahulu', 'danger');
    } else {
        // Validate grades (0-100)
        $grades = [$ipa, $ips, $bindo, $mtk, $bing];
        $valid = true;
        
        foreach ($grades as $value) {
            if ($value < 0 || $value > 100) {
                $valid = false;
                break;
            }
        }
        
        if (!$valid) {
            showToast('Nilai harus antara 0-100', 'danger');
        } else {
            // Check if grade exists
            $stmt = $conn->prepare("SELECT id_nilai FROM nilai WHERE id_siswa = ?");
            $stmt->execute([$idSiswa]);
            
            if ($stmt->fetch()) {
                // Update
                $stmt = $conn->prepare("
                    UPDATE nilai SET 
                    ipa = ?, ips = ?, bahasa_indonesia = ?, matematika = ?, bahasa_inggris = ?
                    WHERE id_siswa = ?
                ");
                $stmt->execute([$ipa, $ips, $bindo, $mtk, $bing, $idSiswa]);
                showToast('Nilai berhasil diperbarui', 'success');
            } else {
                // Insert
                $stmt = $conn->prepare("
                    INSERT INTO nilai (id_siswa, ipa, ips, bahasa_indonesia, matematika, bahasa_inggris)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$idSiswa, $ipa, $ips, $bindo, $mtk, $bing]);
                showToast('Nilai berhasil disimpan', 'success');
            }
        }
    }
    
    redirect(BASE_URL . 'modules/input-nilai/index.php');
}

// Get filters
$idTahunFilter = $_GET['tahun'] ?? null;
$kelasFilter = $_GET['kelas'] ?? null;

// If no year specified, use active year
if (!$idTahunFilter) {
    $activeYear = getActiveTahunAjaran($conn);
    $idTahunFilter = $activeYear ? $activeYear['id_tahun'] : null;
}

// Get students based on filter
$siswaList = [];
if ($idTahunFilter && $kelasFilter) {
    $stmt = $conn->prepare("
        SELECT s.*, t.nama_tahun
        FROM siswa s
        JOIN tahun_ajaran t ON s.id_tahun = t.id_tahun
        WHERE s.id_tahun = ? AND s.kelas = ?
        ORDER BY s.nama
    ");
    $stmt->execute([$idTahunFilter, $kelasFilter]);
    $siswaList = $stmt->fetchAll();
}

// Get existing grade for selected student
$selectedSiswaId = $_GET['siswa'] ?? null;
$existingNilai = null;
$selectedSiswa = null;

if ($selectedSiswaId) {
    $selectedSiswa = getSiswaById($conn, $selectedSiswaId);
    $existingNilai = getNilaiBySiswaId($conn, $selectedSiswaId);
}

// Get tahun ajaran and kelas list
$tahunAjaranList = getAllTahunAjaran($conn);
$kelasList = $idTahunFilter ? getKelasFromData($conn, $idTahunFilter) : [];

$pageTitle = 'Input Nilai Siswa';
$pageSubtitle = 'Masukkan nilai untuk 5 mata pelajaran';

include '../../includes/header.php';
?>

<div class="row">
    <!-- Student Selection -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pilih Siswa</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="mb-3">
                    <div class="mb-2">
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
                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas" class="form-select" onchange="this.form.submit()" <?= !$idTahunFilter ? 'disabled' : '' ?>>
                            <option value="">Pilih Kelas</option>
                            <?php foreach ($kelasList as $kelas): ?>
                            <option value="<?= sanitize($kelas) ?>" <?= $kelasFilter === $kelas ? 'selected' : '' ?>>
                                <?= sanitize($kelas) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
                
                <?php if ($siswaList): ?>
                <div class="student-list">
                    <label class="form-label">Daftar Siswa</label>
                    <div class="list-group">
                        <?php foreach ($siswaList as $siswa): ?>
                        <a href="?tahun=<?= $idTahunFilter ?>&kelas=<?= $kelasFilter ?>&siswa=<?= $siswa['id_siswa'] ?>" 
                           class="list-group-item list-group-item-action student-card <?= $selectedSiswaId == $siswa['id_siswa'] ? 'selected' : '' ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="student-card-name"><?= sanitize($siswa['nama']) ?></div>
                                    <div class="student-card-class"><?= sanitize($siswa['kelas']) ?> - <?= sanitize($siswa['nis']) ?></div>
                                </div>
                                <i class="bi bi-chevron-right"></i>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php elseif ($idTahunFilter && $kelasFilter): ?>
                <div class="empty-state py-4">
                    <div class="empty-state-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <p class="empty-state-text mb-0">Tidak ada siswa di kelas ini</p>
                </div>
                <?php else: ?>
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-exclamation-triangle"></i>
                    Pilih tahun ajaran dan kelas untuk menampilkan daftar siswa
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Grade Input Form -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Form Input Nilai</h5>
            </div>
            <div class="card-body">
                <?php if ($selectedSiswa): ?>
                <!-- Student Info -->
                <div class="alert alert-info mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="report-card-photo me-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0"><?= sanitize($selectedSiswa['nama']) ?></h6>
                                    <p class="mb-0 text-muted">
                                        <small>NIS: <?= sanitize($selectedSiswa['nis']) ?></small> | 
                                        <small>Kelas: <?= sanitize($selectedSiswa['kelas']) ?></small>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <?php if ($existingNilai): ?>
                            <span class="badge badge-success">
                                <i class="bi bi-check-circle"></i> Sudah ada nilai
                            </span>
                            <?php else: ?>
                            <span class="badge badge-warning">
                                <i class="bi bi-plus-circle"></i> Belum ada nilai
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Grade Form -->
                <form method="POST">
                    <input type="hidden" name="id_siswa" value="<?= $selectedSiswa['id_siswa'] ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-flask text-primary"></i> IPA
                                </label>
                                <input type="number" name="ipa" id="ipa" class="form-control grade-input" 
                                       value="<?= $existingNilai ? $existingNilai['ipa'] : '' ?>" 
                                       min="0" max="100" placeholder="0-100">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-globe text-success"></i> IPS
                                </label>
                                <input type="number" name="ips" id="ips" class="form-control grade-input" 
                                       value="<?= $existingNilai ? $existingNilai['ips'] : '' ?>" 
                                       min="0" max="100" placeholder="0-100">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-book text-warning"></i> Bahasa Indonesia
                                </label>
                                <input type="number" name="bahasa_indonesia" id="bahasa_indonesia" class="form-control grade-input" 
                                       value="<?= $existingNilai ? $existingNilai['bahasa_indonesia'] : '' ?>" 
                                       min="0" max="100" placeholder="0-100">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-calculator text-danger"></i> Matematika
                                </label>
                                <input type="number" name="matematika" id="matematika" class="form-control grade-input" 
                                       value="<?= $existingNilai ? $existingNilai['matematika'] : '' ?>" 
                                       min="0" max="100" placeholder="0-100">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-chat-left-text text-info"></i> Bahasa Inggris
                        </label>
                        <input type="number" name="bahasa_inggris" id="bahasa_inggris" class="form-control grade-input" 
                               value="<?= $existingNilai ? $existingNilai['bahasa_inggris'] : '' ?>" 
                               min="0" max="100" placeholder="0-100">
                    </div>
                    
                    <!-- Auto-calculated Fields -->
                    <div class="card bg-light mt-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <small class="text-muted d-block">Rata-rata</small>
                                            <strong id="rata-rata-display" class="fs-4">
                                                <?= $existingNilai ? number_format($existingNilai['rata_rata'], 2) : '0.00' ?>
                                            </strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <div class="d-flex align-items-center justify-content-end">
                                        <div>
                                            <small class="text-muted d-block">Predikat</small>
                                            <span id="predikat-display" class="badge predikat-<?= $existingNilai ? strtolower($existingNilai['predikat']) : 'd' ?>">
                                                <?= $existingNilai ? $existingNilai['predikat'] : 'D' ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg" id="saveBtn">
                            <i class="bi bi-save"></i> <?= $existingNilai ? 'Perbarui Nilai' : 'Simpan Nilai' ?>
                        </button>
                    </div>
                </form>
                
                <?php else: ?>
                <div class="empty-state py-5">
                    <div class="empty-state-icon">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <h5 class="empty-state-title">Pilih Siswa</h5>
                    <p class="empty-state-text">Pilih siswa dari daftar di sebelah kiri untuk input nilai</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
