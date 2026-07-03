<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_level(['pegawai']);
$GLOBALS['activeMenu'] = 'barang';
$title = 'Barang';
$pageTitle = 'Barang';
$flash = flash_get();
$rows = fetch_barang('aktif');

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow">Inventaris</span>
                <h3 class="dash-panel__title">Stok Barang</h3>
            </div>
        </div>

        <div class="app-table-wrap" data-table-search data-per-page="15">
            <div class="app-search">
                <input type="text" class="app-search__input" data-search-input placeholder="Cari barang...">
            </div>
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="4" class="text-center" style="padding:2rem;color:oklch(0.45 0.018 255)">Belum ada data barang.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><code class="app-code"><?= e($row['kode_barang']) ?></code></td>
                            <td>
                                <div class="font-semibold"><?= e($row['nama_barang']) ?></div>
                                <div class="app-meta"><?= e($row['nama_satuan']) ?></div>
                            </td>
                            <td><?= e($row['nama_kategori']) ?></td>
                            <td>
                                <span class="<?= stock_badge_class((int) $row['stok'], (int) $row['stok_minimum']) ?>">
                                    <?= (int) $row['stok'] ?> <?= e($row['nama_satuan']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
