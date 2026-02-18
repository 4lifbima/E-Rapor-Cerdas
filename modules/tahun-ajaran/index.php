<?php
/**
 * Tahun Ajaran Module - E-Rapor Cerdas
 */

require_once '../../config.php';

$conn = getDbConnection();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $namaTahun = sanitize($_POST['nama_tahun'] ?? '');
        
        if (empty($namaTahun)) {
            showToast('Nama tahun ajaran wajib diisi', 'danger');
        } else {
            if ($action === 'add') {
                // Check for duplicate
                $stmt = $conn->prepare("SELECT id_tahun FROM tahun_ajaran WHERE nama_tahun = ?");
                $stmt->execute([$namaTahun]);
                
                if ($stmt->fetch()) {
                    showToast('Tahun ajaran sudah ada', 'danger');
                } else {
                    $stmt = $conn->prepare("INSERT INTO tahun_ajaran (nama_tahun, status) VALUES (?, 'Tidak Aktif')");
                    $stmt->execute([$namaTahun]);
                    showToast('Tahun ajaran berhasil ditambahkan', 'success');
                }
            } else {
                $idTahun = $_POST['id_tahun'] ?? 0;
                
                // Check for duplicate (excluding current)
                $stmt = $conn->prepare("SELECT id_tahun FROM tahun_ajaran WHERE nama_tahun = ? AND id_tahun != ?");
                $stmt->execute([$namaTahun, $idTahun]);
                
                if ($stmt->fetch()) {
                    showToast('Tahun ajaran sudah ada', 'danger');
                } else {
                    $stmt = $conn->prepare("UPDATE tahun_ajaran SET nama_tahun = ? WHERE id_tahun = ?");
                    $stmt->execute([$namaTahun, $idTahun]);
                    showToast('Tahun ajaran berhasil diperbarui', 'success');
                }
            }
        }
    } elseif ($action === 'set_active') {
        $idTahun = $_POST['id_tahun'] ?? 0;
        
        // Set all to inactive first
        $conn->query("UPDATE tahun_ajaran SET status = 'Tidak Aktif'");
        
        // Set selected to active
        $stmt = $conn->prepare("UPDATE tahun_ajaran SET status = 'Aktif' WHERE id_tahun = ?");
        $stmt->execute([$idTahun]);
        
        showToast('Tahun ajaran aktif berhasil diubah', 'success');
    } elseif ($action === 'delete') {
        $idTahun = $_POST['id_tahun'] ?? 0;
        
        // Check if has students
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM siswa WHERE id_tahun = ?");
        $stmt->execute([$idTahun]);
        $result = $stmt->fetch();
        
        if ($result['total'] > 0) {
            showToast('Tidak dapat menghapus tahun ajaran yang masih memiliki data siswa', 'danger');
        } else {
            $stmt = $conn->prepare("DELETE FROM tahun_ajaran WHERE id_tahun = ?");
            $stmt->execute([$idTahun]);
            showToast('Tahun ajaran berhasil dihapus', 'success');
        }
    }
    
    redirect(BASE_URL . 'modules/tahun-ajaran/index.php');
}

// Get all tahun ajaran
$tahunAjaranList = getAllTahunAjaran($conn);

$pageTitle = 'Tahun Ajaran';
$pageSubtitle = 'Kelola data tahun ajaran';

include '../../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Daftar Tahun Ajaran</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-lg"></i> Tambah Data
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tahun Ajaran</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($tahunAjaranList as $tahun): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= sanitize($tahun['nama_tahun']) ?></td>
                        <td>
                            <?php if ($tahun['status'] === 'Aktif'): ?>
                                <span class="badge badge-success">
                                    <i class="bi bi-check-circle"></i> Aktif
                                </span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Tidak Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($tahun['created_at'])) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <?php if ($tahun['status'] !== 'Aktif'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="set_active">
                                    <input type="hidden" name="id_tahun" value="<?= $tahun['id_tahun'] ?>">
                                    <button type="submit" class="btn btn-success" title="Set Aktif">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                                
                                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $tahun['id_tahun'] ?>" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                
                                <form method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_tahun" value="<?= $tahun['id_tahun'] ?>">
                                    <button type="submit" class="btn btn-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?= $tahun['id_tahun'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="id_tahun" value="<?= $tahun['id_tahun'] ?>">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Tahun Ajaran</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Tahun Ajaran</label>
                                            <input type="text" name="nama_tahun" class="form-control" value="<?= sanitize($tahun['nama_tahun']) ?>" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if (empty($tahunAjaranList)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="bi bi-calendar-x"></i>
                                </div>
                                <h5 class="empty-state-title">Belum Ada Data</h5>
                                <p class="empty-state-text">Klik tombol "Tambah Data" untuk menambahkan tahun ajaran baru</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tahun Ajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Tahun Ajaran</label>
                        <input type="text" name="nama_tahun" class="form-control" placeholder="Contoh: 2024/2025 Ganjil" required>
                        <small class="text-muted">Format: YYYY/YYYY Semester</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
