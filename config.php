<?php
/**
 * E-Rapor Cerdas - Main Configuration
 */

// Define base URL - always points to project root regardless of subdirectory
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$docRoot = realpath($_SERVER['DOCUMENT_ROOT']);
$projectRoot = realpath(__DIR__);
$basePath = str_replace('\\', '/', substr($projectRoot, strlen($docRoot)));

define('BASE_URL', $protocol . '://' . $host . $basePath . '/');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database and functions
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
