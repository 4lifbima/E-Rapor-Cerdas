<?php
/**
 * API: Get Student Grades
 * E-Rapor Cerdas
 */

header('Content-Type: application/json');

require_once '../../config.php';

$conn = getDbConnection();

$idSiswa = $_GET['id_siswa'] ?? 0;

if (!$idSiswa) {
    echo json_encode(['success' => false, 'message' => 'ID siswa tidak valid']);
    exit;
}

$nilai = getNilaiBySiswaId($conn, $idSiswa);

if ($nilai) {
    echo json_encode([
        'success' => true,
        'nilai' => [
            'ipa' => $nilai['ipa'],
            'ips' => $nilai['ips'],
            'bahasa_indonesia' => $nilai['bahasa_indonesia'],
            'matematika' => $nilai['matematika'],
            'bahasa_inggris' => $nilai['bahasa_inggris']
        ]
    ]);
} else {
    echo json_encode([
        'success' => true,
        'nilai' => null
    ]);
}
