<?php
/**
 * Pengaturan KKM Module - E-Rapor Cerdas
 */

require_once '../../config.php';

$conn = getDbConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idTahun = $_POST['id_tahun'] ?? 0;
    $ipa = $_POST['ipa'] ?? 70;
    $ips = $_POST['ips'] ?? 70;
    $bindo = $_POST['bahasa_indonesia'] ?? 70;
    $mtk = $_POST['matematika'] ?? 70;
    $bing = $_POST['bahasa_inggris'] ?? 70;
    
    // Validation
    if (empty($idTahun)) {
        showToast('Pilih tahun ajaran terlebih dahulu', 'danger');
    } else {
        // Validate KKM values (0-100)
        $kkmValues = [$ipa, $ips, $bindo, $mtk, $bing];
        $valid = true;
        
        foreach ($kkmValues as $value) {
            if ($value < 0 || $value > 100) {
                $valid = false;
                break;
            }
        }
        
        if (!$valid) {
            showToast('Nilai KKM harus antara 0-100', 'danger');
        } else {
            // Check if KKM exists for this year
            $stmt = $conn->prepare("SELECT id_kkm FROM kkm WHERE id_tahun = ?");
            $stmt->execute([$idTahun]);
            
            if ($stmt->fetch()) {
                // Update
                $stmt = $conn->prepare("
                    UPDATE kkm SET 
                    ipa = ?, ips = ?, bahasa_indonesia = ?, matematika = ?, bahasa_inggris = ?
                    WHERE id_tahun = ?
                ");
                $stmt->execute([$ipa, $ips, $bindo, $mtk, $bing, $idTahun]);
                showToast('KKM berhasil diperbarui', 'success');
            } else {
                // Insert
                $stmt = $conn->prepare("
                    INSERT INTO kkm (id_tahun, ipa, ips, bahasa_indonesia, matematika, bahasa_inggris)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$idTahun, $ipa, $ips, $bindo, $mtk, $bing]);
                showToast('KKM berhasil disimpan', 'success');
            }
        }
    }
    
    redirect(BASE_URL . 'modules/pengaturan-kkm/index.php');
}

// Get all tahun ajaran
$tahunAjaranList = getAllTahunAjaran($conn);

// Get selected tahun
$selectedTahun = $_GET['tahun'] ?? null;

if (!$selectedTahun) {
    $activeYear = getActiveTahunAjaran($conn);
    $selectedTahun = $activeYear ? $activeYear['id_tahun'] : null;
}

// Get KKM data
$kkmData = null;
if ($selectedTahun) {
    $kkmData = getKKM($conn, $selectedTahun);
}

$pageTitle = 'Pengaturan KKM';
$pageSubtitle = 'Atur Kriteria Ketuntasan Minimal per mata pelajaran';

include '../../includes/header.php';
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pengaturan KKM</h5>
            </div>
            <div class="card-body">
                <!-- Tahun Ajaran Selector -->
                <form method="GET" class="mb-4">
                    <div class="row align-items-end">
                        <div class="col-md-8">
                            <label class="form-label">Pilih Tahun Ajaran</label>
                            <select name="tahun" class="form-select" onchange="this.form.submit()">
                                <option value="">-- Pilih Tahun Ajaran --</option>
                                <?php foreach ($tahunAjaranList as $tahun): ?>
                                <option value="<?= $tahun['id_tahun'] ?>" <?= $selectedTahun == $tahun['id_tahun'] ? 'selected' : '' ?>>
                                    <?= sanitize($tahun['nama_tahun']) ?> <?= $tahun['status'] === 'Aktif' ? '(Aktif)' : '' ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <?php if ($selectedTahun): ?>
                            <span class="text-success">
                                <i class="bi bi-check-circle"></i> Siap diatur
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
                
                <?php if ($selectedTahun && $kkmData): ?>
                <!-- KKM Form -->
                <form method="POST">
                    <input type="hidden" name="id_tahun" value="<?= $selectedTahun ?>">
                    
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 40%;">Mata Pelajaran</th>
                                    <th>Nilai KKM</th>
                                    <th style="width: 30%;">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-flask text-primary me-2"></i>
                                            <strong>IPA</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" name="ipa" class="form-control kkm-input" value="<?= $kkmData['ipa'] ?>" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <small class="text-muted">Nilai minimal: 0 - 100</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-globe text-success me-2"></i>
                                            <strong>IPS</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" name="ips" class="form-control kkm-input" value="<?= $kkmData['ips'] ?>" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <small class="text-muted">Nilai minimal: 0 - 100</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-book text-warning me-2"></i>
                                            <strong>Bahasa Indonesia</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" name="bahasa_indonesia" class="form-control kkm-input" value="<?= $kkmData['bahasa_indonesia'] ?>" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <small class="text-muted">Nilai minimal: 0 - 100</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-calculator text-danger me-2"></i>
                                            <strong>Matematika</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" name="matematika" class="form-control kkm-input" value="<?= $kkmData['matematika'] ?>" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <small class="text-muted">Nilai minimal: 0 - 100</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-chat-left-text text-info me-2"></i>
                                            <strong>Bahasa Inggris</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" name="bahasa_inggris" class="form-control kkm-input" value="<?= $kkmData['bahasa_inggris'] ?>" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <small class="text-muted">Nilai minimal: 0 - 100</small>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Simpan Pengaturan KKM
                                        </button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </form>
                
                <div class="alert alert-info mt-3 mb-0">
                    <i class="bi bi-info-circle"></i>
                    <strong>Info:</strong> KKM ini akan digunakan sebagai acuan untuk menentukan status ketuntasan siswa pada tahun ajaran <?php
                        $tahunNama = '';
                        if ($selectedTahun && !empty($tahunAjaranList)) {
                            $idx = array_search($selectedTahun, array_column($tahunAjaranList, 'id_tahun'));
                            if ($idx !== false && isset($tahunAjaranList[$idx]['nama_tahun'])) {
                                $tahunNama = $tahunAjaranList[$idx]['nama_tahun'];
                            }
                        }
                        echo sanitize($tahunNama);
                    ?>.
                </div>
                
                <?php elseif ($selectedTahun && !$kkmData): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-gear"></i>
                    </div>
                    <h5 class="empty-state-title">KKM Belum Diatur</h5>
                    <p class="empty-state-text">Silakan isi nilai KKM untuk setiap mata pelajaran di atas</p>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                    <h5 class="empty-state-title">Pilih Tahun Ajaran</h5>
                    <p class="empty-state-text">Pilih tahun ajaran terlebih dahulu untuk mengatur KKM</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Info Card -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Panduan KKM</h5>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li class="mb-2">KKM (Kriteria Ketuntasan Minimal) adalah nilai batas minimal yang harus dicapai siswa untuk dianggap tuntas pada mata pelajaran tertentu.</li>
                    <li class="mb-2">Nilai KKM berkisar antara 0 sampai 100.</li>
                    <li class="mb-2">Siswa dengan nilai di bawah KKM akan ditandai dengan warna <span class="text-danger">merah</span>.</li>
                    <li class="mb-2">Siswa dengan nilai sama dengan atau di atas KKM akan ditandai dengan warna <span class="text-success">hijau</span>.</li>
                    <li>KKM dapat berbeda untuk setiap tahun ajaran sesuai kebijakan sekolah.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
