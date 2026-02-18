<?php
/**
 * API: Save Teacher Notes
 * E-Rapor Cerdas
 */

header('Content-Type: application/json');

require_once '../../config.php';

$conn = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$idSiswa = $_POST['id_siswa'] ?? 0;
$isiCatatan = $_POST['isi_catatan'] ?? '';

if (!$idSiswa) {
    echo json_encode(['success' => false, 'message' => 'ID siswa tidak valid']);
    exit;
}

try {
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
    
    echo json_encode(['success' => true, 'message' => 'Catatan berhasil disimpan']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}
