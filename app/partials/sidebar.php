<?php
$sidebarMenus = [
    'admin' => [
        ['section' => 'Ringkasan'],
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'ti-layout-dashboard', 'url' => page_url('dashboard.php')],
        ['section' => 'Master Data'],
        ['key' => 'user', 'label' => 'Pengguna', 'icon' => 'ti-users', 'url' => page_url('admin/user.php')],
        ['key' => 'barang', 'label' => 'Barang', 'icon' => 'ti-package', 'url' => page_url('admin/barang.php')],
        ['key' => 'kategori', 'label' => 'Kategori', 'icon' => 'ti-category', 'url' => page_url('admin/kategori.php')],
        ['section' => 'Transaksi'],
        ['key' => 'barang_masuk', 'label' => 'Barang Masuk', 'icon' => 'ti-arrow-down-to-arc', 'url' => page_url('admin/barang-masuk.php')],
        ['key' => 'barang_keluar', 'label' => 'Barang Keluar', 'icon' => 'ti-arrow-up-from-arc', 'url' => page_url('admin/barang-keluar.php')],
        ['key' => 'pengajuan', 'label' => 'Pengajuan', 'icon' => 'ti-file-text', 'url' => page_url('bendahara/pengajuan.php')],
        ['key' => 'surat', 'label' => 'Surat Pengadaan', 'icon' => 'ti-mail', 'url' => page_url('shared/surat-pengadaan.php')],
        ['section' => 'Arsip'],
        ['key' => 'laporan', 'label' => 'Laporan', 'icon' => 'ti-chart-bar', 'url' => page_url('shared/laporan/index.php')],
    ],
    'pegawai' => [
        ['section' => 'Ringkasan'],
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'ti-layout-dashboard', 'url' => page_url('dashboard.php')],
        ['section' => 'Aktivitas'],
        ['key' => 'barang', 'label' => 'Barang', 'icon' => 'ti-package', 'url' => page_url('pegawai/barang.php')],
        ['key' => 'pengambilan', 'label' => 'Pengambilan', 'icon' => 'ti-shopping-bag', 'url' => page_url('pegawai/pengambilan.php')],
        ['key' => 'pengajuan', 'label' => 'Pengajuan', 'icon' => 'ti-file-plus', 'url' => page_url('pegawai/pengajuan.php')],
    ],
    'bendahara' => [
        ['section' => 'Ringkasan'],
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'ti-layout-dashboard', 'url' => page_url('dashboard.php')],
        ['section' => 'Pemeriksaan'],
        ['key' => 'pengajuan', 'label' => 'Pengajuan', 'icon' => 'ti-file-check', 'url' => page_url('bendahara/pengajuan.php')],
        ['key' => 'surat', 'label' => 'Surat Pengadaan', 'icon' => 'ti-mail', 'url' => page_url('shared/surat-pengadaan.php')],
        ['section' => 'Arsip'],
        ['key' => 'laporan', 'label' => 'Laporan', 'icon' => 'ti-chart-bar', 'url' => page_url('shared/laporan/index.php')],
    ],
    'kepala_bagian' => [
        ['section' => 'Ringkasan'],
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'ti-layout-dashboard', 'url' => page_url('dashboard.php')],
        ['section' => 'Keputusan'],
        ['key' => 'pengajuan', 'label' => 'Pengajuan', 'icon' => 'ti-file-check', 'url' => page_url('kepala/pengajuan.php')],
        ['key' => 'surat', 'label' => 'Surat Pengadaan', 'icon' => 'ti-mail', 'url' => page_url('shared/surat-pengadaan.php')],
        ['section' => 'Arsip'],
        ['key' => 'laporan', 'label' => 'Laporan', 'icon' => 'ti-chart-bar', 'url' => page_url('shared/laporan/index.php')],
    ],
];

$menus = $sidebarMenus[$user['level']] ?? [];
$activeKey = $GLOBALS['activeMenu'] ?? 'dashboard';

function nav_link_class(string $itemKey, string $activeKey): string
{
    return $itemKey === $activeKey ? 'app-nav__item app-nav__item--active' : 'app-nav__item';
}
?>
<aside class="app-sidebar">
    <a href="<?= page_url('dashboard.php') ?>" class="app-sidebar__brand">
        <img src="<?= base_url('assets/img/logo.png') ?>" alt="" class="app-sidebar__logo">
        <span class="app-sidebar__brand-text">
            <span class="app-sidebar__brand-eyebrow">Pemerintah Kabupaten</span>
            <span class="app-sidebar__brand-name">Ogan Ilir</span>
        </span>
    </a>

    <nav class="app-nav">
        <?php foreach ($menus as $menu): ?>
            <?php if (isset($menu['section'])): ?>
                <div class="app-nav__section"><?= e($menu['section']) ?></div>
            <?php else: ?>
                <a href="<?= e($menu['url']) ?>" class="<?= nav_link_class($menu['key'], $activeKey) ?>">
                    <i class="ti <?= e($menu['icon']) ?>"></i>
                    <span><?= e($menu['label']) ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>

    <div class="app-sidebar__foot">
        <a href="<?= page_url('profil.php') ?>" class="app-sidebar__user">
            <?php if (!empty($user['foto'])): ?>
                <img src="<?= base_url('uploads/foto/' . $user['foto']) ?>" alt="" class="app-sidebar__avatar-img">
            <?php else: ?>
                <span class="app-sidebar__avatar"><?= e(strtoupper(substr($user['nama_lengkap'], 0, 1))) ?></span>
            <?php endif; ?>
            <span class="app-sidebar__user-text">
                <span class="app-sidebar__user-name"><?= e($user['nama_lengkap']) ?></span>
                <span class="app-sidebar__user-role"><?= e(role_label($user['level'])) ?></span>
            </span>
        </a>
        <a href="<?= page_url('logout.php') ?>" class="app-sidebar__logout" aria-label="Keluar">
            <i class="ti ti-logout"></i>
        </a>
    </div>
</aside>

<header class="app-mobile-bar lg:hidden" x-data="{ open: false }">
    <div class="app-mobile-bar__top">
        <a href="<?= page_url('dashboard.php') ?>" class="app-mobile-bar__brand">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="" class="app-mobile-bar__logo">
            <div class="leading-tight">
                <div class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[oklch(0.45_0.018_255)]">Pemkab</div>
                <div class="text-base font-bold text-[oklch(0.18_0.012_255)]">Ogan Ilir</div>
            </div>
        </a>
        <button type="button" class="app-mobile-bar__toggle" @click="open = !open" :aria-expanded="open" aria-label="Buka menu">
            <i class="ti" :class="open ? 'ti-x' : 'ti-menu-2'"></i>
        </button>
    </div>

    <nav x-show="open" x-cloak x-transition.opacity class="app-mobile-bar__nav">
        <?php foreach ($menus as $menu): ?>
            <?php if (isset($menu['section'])): ?>
                <div class="app-nav__section"><?= e($menu['section']) ?></div>
            <?php else: ?>
                <a href="<?= e($menu['url']) ?>" class="<?= nav_link_class($menu['key'], $activeKey) ?>">
                    <i class="ti <?= e($menu['icon']) ?>"></i>
                    <span><?= e($menu['label']) ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
        <a href="<?= page_url('profil.php') ?>" class="app-nav__item">
            <i class="ti ti-user"></i><span>Profil</span>
        </a>
        <a href="<?= page_url('logout.php') ?>" class="app-nav__item app-nav__item--danger">
            <i class="ti ti-logout"></i><span>Keluar</span>
        </a>
    </nav>
</header>
