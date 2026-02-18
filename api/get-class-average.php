<?php
/**
 * API: Get Class Average
 * E-Rapor Cerdas
 */

header('Content-Type: application/json');

require_once '../../config.php';

$conn = getDbConnection();

$kelas = $_GET['kelas'] ?? '';
$idTahun = $_GET['id_tahun'] ?? 0;

if (!$kelas || !$idTahun) {
    echo json_encode(['success' => false, 'message' => 'Parameter tidak lengkap']);
    exit;
}

$stmt = $conn->prepare("
    SELECT AVG(ipa) as ipa, AVG(ips) as ips, AVG(bahasa_indonesia) as bindo, 
           AVG(matematika) as mtk, AVG(bahasa_inggris) as bing
    FROM nilai n
    JOIN siswa s ON n.id_siswa = s.id_siswa
    WHERE s.kelas = ? AND s.id_tahun = ?
");
$stmt->execute([$kelas, $idTahun]);
$result = $stmt->fetch();

if ($result) {
    echo json_encode([
        'success' => true,
        'averages' => [
            'ipa' => round($result['ipa'], 2),
            'ips' => round($result['ips'], 2),
            'bahasa_indonesia' => round($result['bindo'], 2),
            'matematika' => round($result['mtk'], 2),
            'bahasa_inggris' => round($result['bing'], 2)
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'averages' => null
    ]);
}
