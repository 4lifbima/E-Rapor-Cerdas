<?php
/**
 * Sidebar Navigation Template
 * E-Rapor Cerdas
 */

$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// Define menu items
$menuItems = [
    [
        'title' => 'Dashboard',
        'icon' => 'bi-speedometer2',
        'url' => 'index.php',
        'page' => 'index'
    ],
    [
        'title' => 'Master Data',
        'icon' => 'bi-database',
        'submenu' => [
            ['title' => 'Tahun Ajaran', 'url' => 'modules/tahun-ajaran/index.php', 'page' => 'tahun-ajaran'],
            ['title' => 'Data Siswa', 'url' => 'modules/data-siswa/index.php', 'page' => 'data-siswa']
        ]
    ],
    [
        'title' => 'Manajemen Nilai',
        'icon' => 'bi-journal-text',
        'submenu' => [
            ['title' => 'Input Nilai', 'url' => 'modules/input-nilai/index.php', 'page' => 'input-nilai'],
            ['title' => 'Daftar Nilai', 'url' => 'modules/daftar-nilai/index.php', 'page' => 'daftar-nilai']
        ]
    ],
    [
        'title' => 'Pengaturan',
        'icon' => 'bi-gear',
        'url' => 'modules/pengaturan-kkm/index.php',
        'page' => 'pengaturan-kkm'
    ],
    [
        'title' => 'Kartu Siswa',
        'icon' => 'bi-person-badge',
        'url' => 'modules/kartu-siswa/index.php',
        'page' => 'kartu-siswa'
    ]
];

/**
 * Check if menu item is active
 */
function isMenuActive($page, $currentPage) {
    return $page === $currentPage ? 'active' : '';
}

/**
 * Check if submenu has active item
 */
function hasActiveSubmenu($submenu, $currentPage) {
    foreach ($submenu as $item) {
        if ($item['page'] === $currentPage) {
            return true;
        }
    }
    return false;
}
?>

<aside class="sidebar">
    <div class="sidebar-header">
        <a href="<?= BASE_URL ?>" class="logo">
            <i class="bi bi-mortarboard-fill"></i>
            <span>E-Rapor Cerdas</span>
        </a>
    </div>
    
    <nav class="sidebar-nav">
        <ul class="nav-menu">
            <?php foreach ($menuItems as $menu): ?>
                <?php if (isset($menu['submenu'])): ?>
                    <?php $hasActive = hasActiveSubmenu($menu['submenu'], $currentPage); ?>
                    <li class="nav-item has-submenu <?= $hasActive ? 'active' : '' ?>">
                        <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#submenu-<?= str_replace(' ', '-', strtolower($menu['title'])) ?>">
                            <i class="bi <?= $menu['icon'] ?>"></i>
                            <span><?= $menu['title'] ?></span>
                            <i class="bi bi-chevron-down ms-auto submenu-toggle"></i>
                        </a>
                        <div class="collapse <?= $hasActive ? 'show' : '' ?>" id="submenu-<?= str_replace(' ', '-', strtolower($menu['title'])) ?>">
                            <ul class="submenu">
                                <?php foreach ($menu['submenu'] as $subitem): ?>
                                <li>
                                    <a href="<?= BASE_URL . $subitem['url'] ?>" class="<?= isMenuActive($subitem['page'], $currentPage) ?>">
                                        <?= $subitem['title'] ?>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a href="<?= BASE_URL . $menu['url'] ?>" class="nav-link <?= isMenuActive($menu['page'], $currentPage) ?>">
                            <i class="bi <?= $menu['icon'] ?>"></i>
                            <span><?= $menu['title'] ?></span>
                        </a>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <div class="school-info">
            <p class="mb-1"><i class="bi bi-building"></i> Sekolah</p>
            <p class="mb-0 text-muted">Tahun Ajaran Aktive</p>
            <?php
            require_once __DIR__ . '/functions.php';
            $conn = getDbConnection();
            $activeYear = getActiveTahunAjaran($conn);
            ?>
            <p class="mb-0 fw-semibold"><?= $activeYear ? sanitize($activeYear['nama_tahun']) : '-' ?></p>
        </div>
    </div>
</aside>
