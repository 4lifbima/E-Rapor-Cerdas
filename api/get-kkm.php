<?php
/**
 * API: Get KKM by Year
 * E-Rapor Cerdas
 */

header('Content-Type: application/json');

require_once '../../config.php';

$conn = getDbConnection();

$idTahun = $_GET['id_tahun'] ?? 0;

if (!$idTahun) {
    echo json_encode(['success' => false, 'message' => 'ID tahun ajaran tidak valid']);
    exit;
}

$kkm = getKKM($conn, $idTahun);

if ($kkm) {
    echo json_encode([
        'success' => true,
        'kkm' => [
            'ipa' => $kkm['ipa'],
            'ips' => $kkm['ips'],
            'bahasa_indonesia' => $kkm['bahasa_indonesia'],
            'matematika' => $kkm['matematika'],
            'bahasa_inggris' => $kkm['bahasa_inggris']
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'kkm' => null
    ]);
}
