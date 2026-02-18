<?php
/**
 * Helper Functions
 * E-Rapor Cerdas
 */

/**
 * Get predikat based on average score
 */
function getPredikat($average) {
    if ($average >= 86) return 'A';
    if ($average >= 71) return 'B';
    if ($average >= 56) return 'C';
    return 'D';
}

/**
 * Get predikat description
 */
function getPredikatDescription($predikat) {
    $descriptions = [
        'A' => 'Sangat Baik',
        'B' => 'Baik',
        'C' => 'Cukup',
        'D' => 'Kurang'
    ];
    return $descriptions[$predikat] ?? '';
}

/**
 * Calculate average from 5 subjects
 */
function calculateAverage($ipa, $ips, $bindo, $mtk, $bing) {
    return ($ipa + $ips + $bindo + $mtk + $bing) / 5;
}

/**
 * Check if student passed based on KKM
 */
function isTuntas($nilai, $kkm) {
    return $nilai >= $kkm;
}

/**
 * Get active academic year
 */
function getActiveTahunAjaran($conn) {
    $stmt = $conn->query("SELECT * FROM tahun_ajaran WHERE status = 'Aktif' LIMIT 1");
    return $stmt->fetch();
}

/**
 * Get all academic years
 */
function getAllTahunAjaran($conn, $orderBy = 'created_at DESC') {
    $stmt = $conn->query("SELECT * FROM tahun_ajaran ORDER BY $orderBy");
    return $stmt->fetchAll();
}

/**
 * Get KKM for specific year
 */
function getKKM($conn, $idTahun) {
    $stmt = $conn->prepare("SELECT * FROM kkm WHERE id_tahun = ?");
    $stmt->execute([$idTahun]);
    $result = $stmt->fetch();
    
    // If no KKM exists, create default
    if (!$result) {
        $defaultKKM = 70;
        $stmt = $conn->prepare("INSERT INTO kkm (id_tahun, ipa, ips, bahasa_indonesia, matematika, bahasa_inggris) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$idTahun, $defaultKKM, $defaultKKM, $defaultKKM, $defaultKKM, $defaultKKM]);
        return getKKM($conn, $idTahun);
    }
    
    return $result;
}

/**
 * Get class list for SD (Elementary)
 */
function getKelasListSD() {
    $kelas = [];
    for ($i = 1; $i <= 6; $i++) {
        $kelas[] = $i . 'A';
        $kelas[] = $i . 'B';
    }
    return $kelas;
}

/**
 * Get class list for SMP (Middle School)
 */
function getKelasListSMP() {
    $kelas = [];
    for ($i = 7; $i <= 9; $i++) {
        $kelas[] = $i . 'A';
        $kelas[] = $i . 'B';
        $kelas[] = $i . 'C';
    }
    return $kelas;
}

/**
 * Get all unique classes from students data
 */
function getKelasFromData($conn, $idTahun = null) {
    if ($idTahun) {
        $stmt = $conn->prepare("SELECT DISTINCT kelas FROM siswa WHERE id_tahun = ? ORDER BY kelas");
        $stmt->execute([$idTahun]);
    } else {
        $stmt = $conn->query("SELECT DISTINCT kelas FROM siswa ORDER BY kelas");
    }
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Get student by ID
 */
function getSiswaById($conn, $idSiswa) {
    $stmt = $conn->prepare("SELECT s.*, t.nama_tahun, t.status as tahun_status 
                            FROM siswa s 
                            JOIN tahun_ajaran t ON s.id_tahun = t.id_tahun 
                            WHERE s.id_siswa = ?");
    $stmt->execute([$idSiswa]);
    return $stmt->fetch();
}

/**
 * Get student grades
 */
function getNilaiBySiswaId($conn, $idSiswa) {
    $stmt = $conn->prepare("SELECT * FROM nilai WHERE id_siswa = ?");
    $stmt->execute([$idSiswa]);
    return $stmt->fetch();
}

/**
 * Get teacher note for student
 */
function getCatatanBySiswaId($conn, $idSiswa) {
    $stmt = $conn->prepare("SELECT * FROM catatan_siswa WHERE id_siswa = ?");
    $stmt->execute([$idSiswa]);
    return $stmt->fetch();
}

/**
 * Format number for display
 */
function formatNumber($number, $decimals = 0) {
    return number_format($number, $decimals, ',', '.');
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Show toast notification
 */
function showToast($message, $type = 'success') {
    $_SESSION['toast'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Get and clear toast from session
 */
function getToast() {
    if (isset($_SESSION['toast'])) {
        $toast = $_SESSION['toast'];
        unset($_SESSION['toast']);
        return $toast;
    }
    return null;
}

/**
 * Sanitize input
 */
function sanitize($data) {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
