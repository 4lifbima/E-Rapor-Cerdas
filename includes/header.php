<?php
/**
 * Header Template
 * E-Rapor Cerdas
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include functions
require_once __DIR__ . '/functions.php';

// Get current page for active menu highlighting
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>E-Rapor Cerdas</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>
        
        <!-- Page Content -->
        <div class="page-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-12">
                            <div class="header-title">
                                <h1 class="mb-0"><?= isset($pageTitle) ? $pageTitle : 'Dashboard' ?></h1>
                                <?php if (isset($pageSubtitle)): ?>
                                <p class="mb-0 text-muted"><?= $pageSubtitle ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Main Content -->
            <main class="main-content">
                <div class="container-fluid">
                    <!-- Toast Notification -->
                    <?php
                    $toast = getToast();
                    if ($toast):
                    ?>
                    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
                        <div class="toast align-items-center text-white bg-<?= $toast['type'] ?> border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="d-flex">
                                <div class="toast-body">
                                    <i class="bi bi-<?= $toast['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                                    <?= $toast['message'] ?>
                                </div>
                                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Page Content Here -->
