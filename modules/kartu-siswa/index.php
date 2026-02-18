<?php
/**
 * Kartu Siswa Module - E-Rapor Cerdas
 */

require_once '../../config.php';

$conn = getDbConnection();

// Handle save catatan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_catatan') {
    $idSiswa = $_POST['id_siswa'] ?? 0;
    $isiCatatan = sanitize($_POST['isi_catatan'] ?? '');
    
    if ($idSiswa) {
        // Check if catatan exists
        $stmt = $conn->prepare("SELECT id_catatan FROM catatan_siswa WHERE id_siswa = ?");
        $stmt->execute([$idSiswa]);
        
        if ($stmt->fetch()) {
            // Update
            $stmt = $conn->prepare("UPDATE catatan_siswa SET isi_catatan = ? WHERE id_siswa = ?");
            $stmt->execute([$isiCatatan, $idSiswa]);
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO catatan_siswa (id_siswa, isi_catatan) VALUES (?, ?)");
            $stmt->execute([$idSiswa, $isiCatatan]);
        }
        
        showToast('Catatan berhasil disimpan', 'success');
        redirect(BASE_URL . 'modules/kartu-siswa/index.php?siswa=' . $idSiswa);
    }
}

// Get all students for dropdown
$tahunAjaranList = getAllTahunAjaran($conn);
$activeYear = getActiveTahunAjaran($conn);
$defaultTahun = $activeYear ? $activeYear['id_tahun'] : null;

// Get selected student
$selectedSiswaId = $_GET['siswa'] ?? null;
$selectedSiswa = null;
$nilaiSiswa = null;
$catatanSiswa = null;
$kkm = null;
$classAverages = null;

if ($selectedSiswaId) {
    $selectedSiswa = getSiswaById($conn, $selectedSiswaId);
    
    if ($selectedSiswa) {
        $nilaiSiswa = getNilaiBySiswaId($conn, $selectedSiswaId);
        $catatanSiswa = getCatatanBySiswaId($conn, $selectedSiswaId);
        $kkm = getKKM($conn, $selectedSiswa['id_tahun']);
        
        // Get class averages for comparison
        $stmt = $conn->prepare("
            SELECT AVG(ipa) as ipa, AVG(ips) as ips, AVG(bahasa_indonesia) as bindo, 
                   AVG(matematika) as mtk, AVG(bahasa_inggris) as bing
            FROM nilai n
            JOIN siswa s ON n.id_siswa = s.id_siswa
            WHERE s.kelas = ? AND s.id_tahun = ?
        ");
        $stmt->execute([$selectedSiswa['kelas'], $selectedSiswa['id_tahun']]);
        $classAverages = $stmt->fetch();
    }
}

// Get students for dropdown (filtered by year)
$filterTahun = $_GET['tahun'] ?? $defaultTahun;
$studentsForDropdown = [];

if ($filterTahun) {
    $stmt = $conn->prepare("
        SELECT id_siswa, nis, nama, kelas 
        FROM siswa 
        WHERE id_tahun = ? 
        ORDER BY kelas, nama
    ");
    $stmt->execute([$filterTahun]);
    $studentsForDropdown = $stmt->fetchAll();
}

$pageTitle = 'Kartu Siswa';
$pageSubtitle = 'Lihat kartu rapor dan catatan siswa';

include '../../includes/header.php';
?>

<div class="row">
    <!-- Student Selector -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pilih Siswa</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="mb-3">
                    <div class="mb-3">
                        <label class="form-label">Tahun Ajaran</label>
                        <select name="tahun" class="form-select" onchange="this.form.submit()">
                            <option value="">Pilih Tahun Ajaran</option>
                            <?php foreach ($tahunAjaranList as $tahun): ?>
                            <option value="<?= $tahun['id_tahun'] ?>" <?= $filterTahun == $tahun['id_tahun'] ? 'selected' : '' ?>>
                                <?= sanitize($tahun['nama_tahun']) ?> <?= $tahun['status'] === 'Aktif' ? '(Aktif)' : '' ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cari Siswa</label>
                        <input type="text" class="form-control" id="searchStudent" placeholder="Ketik nama atau NIS...">
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Daftar Siswa</label>
                        <select class="form-select" id="studentDropdown" onchange="window.location.href='?siswa='+this.value+'&tahun=<?= $filterTahun ?>'">
                            <option value="">-- Pilih Siswa --</option>
                            <?php foreach ($studentsForDropdown as $siswa): ?>
                            <option value="<?= $siswa['id_siswa'] ?>" <?= $selectedSiswaId == $siswa['id_siswa'] ? 'selected' : '' ?>>
                                <?= sanitize($siswa['kelas']) ?> - <?= sanitize($siswa['nama']) ?> (<?= sanitize($siswa['nis']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
                
                <?php if (empty($studentsForDropdown) && $filterTahun): ?>
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-exclamation-triangle"></i>
                    Belum ada siswa untuk tahun ajaran ini
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Report Card -->
    <div class="col-lg-8">
        <?php if ($selectedSiswa): ?>
        <div class="report-card">
            <!-- Header -->
            <div class="report-card-header">
                <div class="report-card-photo">
                    <i class="bi bi-person"></i>
                </div>
                <div class="report-card-info">
                    <h3><?= sanitize($selectedSiswa['nama']) ?></h3>
                    <p class="mb-1"><i class="bi bi-upc"></i> NIS: <?= sanitize($selectedSiswa['nis']) ?></p>
                    <p class="mb-1"><i class="bi bi-people"></i> Kelas: <?= sanitize($selectedSiswa['kelas']) ?></p>
                    <p class="mb-0"><i class="bi bi-calendar"></i> <?= sanitize($selectedSiswa['nama_tahun']) ?></p>
                </div>
            </div>
            
            <!-- Body -->
            <div class="report-card-body">
                <!-- Grades Table -->
                <h6 class="fw-semibold mb-3">Nilai Akademik</h6>
                
                <?php if ($nilaiSiswa): ?>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Mata Pelajaran</th>
                                <th class="text-center">Nilai</th>
                                <th class="text-center">KKM</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="bi bi-flask text-primary me-2"></i>IPA</td>
                                <td class="text-center <?= $nilaiSiswa['ipa'] < $kkm['ipa'] ? 'grade-belum-tuntas' : 'grade-tuntas' ?>">
                                    <strong><?= $nilaiSiswa['ipa'] ?></strong>
                                </td>
                                <td class="text-center"><?= $kkm['ipa'] ?></td>
                                <td class="text-center">
                                    <?php if ($nilaiSiswa['ipa'] >= $kkm['ipa']): ?>
                                    <span class="badge badge-tuntas"><i class="bi bi-check-circle"></i> Tuntas</span>
                                    <?php else: ?>
                                    <span class="badge badge-belum-tuntas"><i class="bi bi-x-circle"></i> Belum Tuntas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><i class="bi bi-globe text-success me-2"></i>IPS</td>
                                <td class="text-center <?= $nilaiSiswa['ips'] < $kkm['ips'] ? 'grade-belum-tuntas' : 'grade-tuntas' ?>">
                                    <strong><?= $nilaiSiswa['ips'] ?></strong>
                                </td>
                                <td class="text-center"><?= $kkm['ips'] ?></td>
                                <td class="text-center">
                                    <?php if ($nilaiSiswa['ips'] >= $kkm['ips']): ?>
                                    <span class="badge badge-tuntas"><i class="bi bi-check-circle"></i> Tuntas</span>
                                    <?php else: ?>
                                    <span class="badge badge-belum-tuntas"><i class="bi bi-x-circle"></i> Belum Tuntas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><i class="bi bi-book text-warning me-2"></i>Bahasa Indonesia</td>
                                <td class="text-center <?= $nilaiSiswa['bahasa_indonesia'] < $kkm['bahasa_indonesia'] ? 'grade-belum-tuntas' : 'grade-tuntas' ?>">
                                    <strong><?= $nilaiSiswa['bahasa_indonesia'] ?></strong>
                                </td>
                                <td class="text-center"><?= $kkm['bahasa_indonesia'] ?></td>
                                <td class="text-center">
                                    <?php if ($nilaiSiswa['bahasa_indonesia'] >= $kkm['bahasa_indonesia']): ?>
                                    <span class="badge badge-tuntas"><i class="bi bi-check-circle"></i> Tuntas</span>
                                    <?php else: ?>
                                    <span class="badge badge-belum-tuntas"><i class="bi bi-x-circle"></i> Belum Tuntas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><i class="bi bi-calculator text-danger me-2"></i>Matematika</td>
                                <td class="text-center <?= $nilaiSiswa['matematika'] < $kkm['matematika'] ? 'grade-belum-tuntas' : 'grade-tuntas' ?>">
                                    <strong><?= $nilaiSiswa['matematika'] ?></strong>
                                </td>
                                <td class="text-center"><?= $kkm['matematika'] ?></td>
                                <td class="text-center">
                                    <?php if ($nilaiSiswa['matematika'] >= $kkm['matematika']): ?>
                                    <span class="badge badge-tuntas"><i class="bi bi-check-circle"></i> Tuntas</span>
                                    <?php else: ?>
                                    <span class="badge badge-belum-tuntas"><i class="bi bi-x-circle"></i> Belum Tuntas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><i class="bi bi-chat-left-text text-info me-2"></i>Bahasa Inggris</td>
                                <td class="text-center <?= $nilaiSiswa['bahasa_inggris'] < $kkm['bahasa_inggris'] ? 'grade-belum-tuntas' : 'grade-tuntas' ?>">
                                    <strong><?= $nilaiSiswa['bahasa_inggris'] ?></strong>
                                </td>
                                <td class="text-center"><?= $kkm['bahasa_inggris'] ?></td>
                                <td class="text-center">
                                    <?php if ($nilaiSiswa['bahasa_inggris'] >= $kkm['bahasa_inggris']): ?>
                                    <span class="badge badge-tuntas"><i class="bi bi-check-circle"></i> Tuntas</span>
                                    <?php else: ?>
                                    <span class="badge badge-belum-tuntas"><i class="bi bi-x-circle"></i> Belum Tuntas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th>Rata-rata</th>
                                <th class="text-center" colspan="3">
                                    <strong class="fs-5"><?= number_format($nilaiSiswa['rata_rata'], 2) ?></strong>
                                    <span class="badge predikat-<?= strtolower($nilaiSiswa['predikat']) ?> ms-2">
                                        Predikat: <?= $nilaiSiswa['predikat'] ?>
                                    </span>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Mini Chart -->
                <?php if ($classAverages): ?>
                <div class="card bg-light mb-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Perbandingan dengan Rata-rata Kelas</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="studentComparisonChart" 
                                data-student-data='[<?= $nilaiSiswa['ipa'] ?>, <?= $nilaiSiswa['ips'] ?>, <?= $nilaiSiswa['bahasa_indonesia'] ?>, <?= $nilaiSiswa['matematika'] ?>, <?= $nilaiSiswa['bahasa_inggris'] ?>]'
                                data-class-data='[<?= $classAverages['ipa'] ?? 0 ?>, <?= $classAverages['ips'] ?? 0 ?>, <?= $classAverages['bindo'] ?? 0 ?>, <?= $classAverages['mtk'] ?? 0 ?>, <?= $classAverages['bing'] ?? 0 ?>]'
                                height="100"></canvas>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php else: ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    Belum ada nilai untuk siswa ini. Silakan input nilai terlebih dahulu.
                </div>
                <a href="<?= BASE_URL ?>modules/input-nilai/index.php?siswa=<?= $selectedSiswa['id_siswa'] ?>" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Input Nilai
                </a>
                <?php endif; ?>
                
                <!-- Teacher Notes -->
                <h6 class="fw-semibold mt-4 mb-3">Catatan Guru</h6>
                <form method="POST">
                    <input type="hidden" name="action" value="save_catatan">
                    <input type="hidden" name="id_siswa" value="<?= $selectedSiswa['id_siswa'] ?>">
                    <div class="mb-3">
                        <textarea name="isi_catatan" id="catatanTextarea" class="form-control" rows="4" placeholder="Tulis catatan untuk siswa ini, misalnya: Tingkatkan lagi hafalan perkaliannya..."><?= $catatanSiswa ? sanitize($catatanSiswa['isi_catatan']) : '' ?></textarea>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" id="saveNotesBtn" class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan Catatan
                        </button>
                        <span id="notesStatus" class="text-muted"></span>
                    </div>
                </form>
            </div>
        </div>
        
        <?php else: ?>
        <div class="card">
            <div class="card-body">
                <div class="empty-state py-5">
                    <div class="empty-state-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h5 class="empty-state-title">Pilih Siswa</h5>
                    <p class="empty-state-text">Pilih siswa dari daftar di sebelah kiri untuk melihat kartu rapor</p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Student search filter
document.getElementById('searchStudent')?.addEventListener('input', function() {
    const search = this.value.toLowerCase();
    const dropdown = document.getElementById('studentDropdown');
    const options = dropdown.getElementsByTagName('option');
    
    for (let i = 0; i < options.length; i++) {
        const text = options[i].text.toLowerCase();
        options[i].style.display = text.includes(search) ? '' : 'none';
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
