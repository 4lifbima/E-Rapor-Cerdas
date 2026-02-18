<?php
/**
 * Data Siswa Module - E-Rapor Cerdas
 */

require_once '../../config.php';

$conn = getDbConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = sanitize($_POST['nis'] ?? '');
    $nama = sanitize($_POST['nama'] ?? '');
    $kelas = sanitize($_POST['kelas'] ?? '');
    $jenisKelamin = $_POST['jenis_kelamin'] ?? '';
    $idTahun = $_POST['id_tahun'] ?? 0;
    
    // Validation
    $errors = [];
    
    if (empty($nis)) {
        $errors[] = 'NIS wajib diisi';
    }
    
    if (empty($nama)) {
        $errors[] = 'Nama lengkap wajib diisi';
    }
    
    if (empty($kelas)) {
        $errors[] = 'Kelas wajib dipilih';
    }
    
    if (empty($jenisKelamin)) {
        $errors[] = 'Jenis kelamin wajib dipilih';
    }
    
    if (empty($idTahun)) {
        $errors[] = 'Tahun ajaran wajib dipilih';
    }
    
    // Check duplicate NIS + tahun
    if (!empty($nis) && !empty($idTahun)) {
        $stmt = $conn->prepare("SELECT id_siswa FROM siswa WHERE nis = ? AND id_tahun = ?");
        $stmt->execute([$nis, $idTahun]);
        
        if ($stmt->fetch()) {
            $errors[] = 'NIS sudah terdaftar untuk tahun ajaran ini';
        }
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO siswa (nis, nama, kelas, jenis_kelamin, id_tahun) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nis, $nama, $kelas, $jenisKelamin, $idTahun]);
        
        showToast('Data siswa berhasil disimpan', 'success');
        redirect(BASE_URL . 'modules/data-siswa/index.php');
    } else {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
    }
}

// Get data for filters
$tahunAjaranList = getAllTahunAjaran($conn);
$activeYear = getActiveTahunAjaran($conn);
$defaultTahun = $activeYear ? $activeYear['id_tahun'] : null;

// Get filters
$filterTahun = $_GET['tahun'] ?? $defaultTahun;
$filterKelas = $_GET['kelas'] ?? '';
$filterSearch = $_GET['search'] ?? '';

// Build query
$whereClause = "WHERE 1=1";
$params = [];

if ($filterTahun) {
    $whereClause .= " AND s.id_tahun = ?";
    $params[] = $filterTahun;
}

if ($filterKelas) {
    $whereClause .= " AND s.kelas = ?";
    $params[] = $filterKelas;
}

if ($filterSearch) {
    $whereClause .= " AND (s.nis LIKE ? OR s.nama LIKE ?)";
    $params[] = "%$filterSearch%";
    $params[] = "%$filterSearch%";
}

// Get students
$stmt = $conn->prepare("
    SELECT s.*, t.nama_tahun, t.status as tahun_status
    FROM siswa s
    JOIN tahun_ajaran t ON s.id_tahun = t.id_tahun
    $whereClause
    ORDER BY s.kelas, s.nama
");
$stmt->execute($params);
$siswaList = $stmt->fetchAll();

// Get unique classes for filter
$kelasList = getKelasFromData($conn, $filterTahun);

// Class options (SMP)
$kelasOptions = getKelasListSMP();

$pageTitle = 'Data Siswa';
$pageSubtitle = 'Kelola data siswa per tahun ajaran';

include '../../includes/header.php';
?>

<?php
// Show form errors if any
if (isset($_SESSION['form_errors'])):
    $errors = $_SESSION['form_errors'];
    unset($_SESSION['form_errors']);
?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
        <li><?= $error ?></li>
        <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row">
    <!-- Form Input -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Tambah Siswa Baru</h5>
            </div>
            <div class="card-body">
                <form method="POST" data-validate>
                    <div class="mb-3">
                        <label class="form-label">NIS <span class="text-danger">*</span></label>
                        <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS" value="<?= $_SESSION['form_data']['nis'] ?? '' ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" value="<?= $_SESSION['form_data']['nama'] ?? '' ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kelas <span class="text-danger">*</span></label>
                        <select name="kelas" class="form-select" required>
                            <option value="">Pilih Kelas</option>
                            <?php foreach ($kelasOptions as $kelas): ?>
                            <option value="<?= $kelas ?>" <?= ($_SESSION['form_data']['kelas'] ?? '') === $kelas ? 'selected' : '' ?>>
                                <?= $kelas ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <div class="mt-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="lk" value="Laki-laki" <?= ($_SESSION['form_data']['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'checked' : '' ?> required>
                                <label class="form-check-label" for="lk">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="pr" value="Perempuan" <?= ($_SESSION['form_data']['jenis_kelamin'] ?? '') === 'Perempuan' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="pr">Perempuan</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                        <select name="id_tahun" class="form-select" required>
                            <option value="">Pilih Tahun Ajaran</option>
                            <?php foreach ($tahunAjaranList as $tahun): ?>
                            <option value="<?= $tahun['id_tahun'] ?>" 
                                <?= ($_SESSION['form_data']['id_tahun'] ?? $defaultTahun) == $tahun['id_tahun'] ? 'selected' : '' ?>>
                                <?= sanitize($tahun['nama_tahun']) ?> <?= $tahun['status'] === 'Aktif' ? '(Aktif)' : '' ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Data
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Data List -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Siswa</h5>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <form method="GET" class="filter-bar mb-3">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <select name="tahun" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Tahun</option>
                                <?php foreach ($tahunAjaranList as $tahun): ?>
                                <option value="<?= $tahun['id_tahun'] ?>" <?= $filterTahun == $tahun['id_tahun'] ? 'selected' : '' ?>>
                                    <?= sanitize($tahun['nama_tahun']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="kelas" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Kelas</option>
                                <?php foreach ($kelasList as $kelas): ?>
                                <option value="<?= sanitize($kelas) ?>" <?= $filterKelas === $kelas ? 'selected' : '' ?>>
                                    <?= sanitize($kelas) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Cari NIS atau Nama..." value="<?= sanitize($filterSearch) ?>">
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
                
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>L/P</th>
                                <th>Tahun Ajaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            foreach ($siswaList as $siswa): 
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><code><?= sanitize($siswa['nis']) ?></code></td>
                                <td><strong><?= sanitize($siswa['nama']) ?></strong></td>
                                <td><span class="badge badge-primary"><?= sanitize($siswa['kelas']) ?></span></td>
                                <td><?= $siswa['jenis_kelamin'] === 'Laki-laki' ? 'L' : 'P' ?></td>
                                <td>
                                    <?= sanitize($siswa['nama_tahun']) ?>
                                    <?php if ($siswa['tahun_status'] === 'Aktif'): ?>
                                    <span class="badge badge-success ms-1">Aktif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($siswaList)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="bi bi-people"></i>
                                        </div>
                                        <h5 class="empty-state-title">Belum Ada Data Siswa</h5>
                                        <p class="empty-state-text">Tambahkan siswa baru menggunakan form di samping</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if (count($siswaList) > 0): ?>
                <div class="text-muted text-center mt-3">
                    <small>Menampilkan <?= count($siswaList) ?> dari total data</small>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php 
// Clear form data from session
unset($_SESSION['form_data']);
include '../../includes/footer.php'; 
?>
