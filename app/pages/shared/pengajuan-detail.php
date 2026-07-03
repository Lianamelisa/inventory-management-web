<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_login();
$GLOBALS['activeMenu'] = 'pengajuan';
$title = 'Detail Pengajuan';
$pageTitle = 'Detail Pengajuan';
$detail = get_pengajuan_detail((int) ($_GET['id'] ?? 0));

if (!$detail) {
    flash_set('error', 'Pengajuan tidak ditemukan.');
    redirect_page('dashboard.php');
}

$header = $detail['header'];

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main">
    <?php
    $backUrl = match ($user['level']) {
        'pegawai' => page_url('pegawai/pengajuan.php'),
        'bendahara' => page_url('bendahara/pengajuan.php'),
        'kepala_bagian' => page_url('kepala/pengajuan.php'),
        default => page_url('bendahara/pengajuan.php'),
    };
    ?>
    <div class="app-detail-actions print:hidden" style="margin-bottom:0.25rem">
        <a class="app-btn app-btn--secondary" href="<?= $backUrl ?>">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>
    </div>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow"><?= e($header['nomor_pengajuan']) ?></span>
                <h3 class="dash-panel__title"><?= e($header['judul']) ?></h3>
            </div>
            <span class="<?= status_badge_class($header['status']) ?>"><?= e(status_label($header['status'])) ?></span>
        </div>

        <div class="app-detail-meta">
            <div class="app-detail-meta__item">
                <span class="app-detail-meta__label">Pengaju</span>
                <span class="app-detail-meta__value"><?= e($header['nama_pengaju']) ?></span>
            </div>
            <div class="app-detail-meta__item">
                <span class="app-detail-meta__label">Tanggal</span>
                <span class="app-detail-meta__value"><?= e(format_indonesian_date($header['created_at'], true)) ?></span>
            </div>
            <div class="app-detail-meta__item app-detail-meta__item--wide">
                <span class="app-detail-meta__label">Alasan</span>
                <span class="app-detail-meta__value"><?= e($header['alasan']) ?></span>
            </div>
        </div>

        <div class="app-table-wrap" style="margin-top:1rem">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detail['details'] as $item): ?>
                        <tr>
                            <td class="font-semibold"><?= e($item['nama_barang']) ?></td>
                            <td><?= (int) $item['jumlah'] ?> <?= e($item['nama_satuan']) ?></td>
                            <td><?= e($item['keterangan'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow">Riwayat</span>
                <h3 class="dash-panel__title">Perubahan Status</h3>
            </div>
        </div>

        <div class="app-timeline">
            <?php foreach ($detail['history'] as $history): ?>
                <div class="app-timeline__item">
                    <div class="app-timeline__dot" data-status="<?= e($history['status_sesudah']) ?>"></div>
                    <div class="app-timeline__content">
                        <div class="app-timeline__title"><?= e(status_label($history['status_sesudah'])) ?></div>
                        <div class="app-timeline__meta"><?= e($history['nama_lengkap']) ?> · <?= e(format_indonesian_date($history['created_at'], true)) ?></div>
                        <?php if ($history['catatan']): ?>
                            <div class="app-timeline__note"><?= e($history['catatan']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($detail['surat']): ?>
        <section class="dash-panel">
            <div class="dash-panel__head">
                <div>
                    <span class="dash-panel__eyebrow">Dokumen</span>
                    <h3 class="dash-panel__title">Surat Pengadaan</h3>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap">
                <code class="app-code"><?= e($detail['surat']['nomor_surat']) ?></code>
                <a class="app-btn app-btn--primary" href="<?= page_url('shared/surat-detail.php?id=' . (int) $detail['surat']['id_surat']) ?>">
                    <i class="ti ti-file-text"></i> Lihat Surat
                </a>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
