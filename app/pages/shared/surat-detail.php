<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_login();

// Pegawai hanya boleh lihat surat dari pengajuan miliknya sendiri
if ($user['level'] === 'pegawai') {
    $GLOBALS['activeMenu'] = 'pengajuan';
} else {
    $GLOBALS['activeMenu'] = 'surat';
}

$title = 'Detail Surat';
$pageTitle = 'Detail Surat';
$surat = get_surat((int) ($_GET['id'] ?? 0));

if (!$surat) {
    flash_set('error', 'Surat tidak ditemukan.');
    redirect_page('shared/surat-pengadaan.php');
}

// Validasi: pegawai hanya boleh lihat surat dari pengajuan miliknya
if ($user['level'] === 'pegawai') {
    $checkOwner = db()->prepare('SELECT id_user FROM tb_pengajuan WHERE id_pengajuan = :id LIMIT 1');
    $checkOwner->execute(['id' => (int) $surat['id_pengajuan']]);
    $owner = $checkOwner->fetchColumn();
    if ((int) $owner !== (int) $user['id_user']) {
        flash_set('error', 'Anda tidak memiliki akses ke surat ini.');
        redirect_page('dashboard.php');
    }
}

$snapshot = json_decode($surat['data_surat'], true) ?: [];
$items = $snapshot['details'] ?? [];

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main">
    <div class="app-detail-actions print:hidden">
        <?php
        $backUrl = match ($user['level']) {
            'pegawai' => page_url('pegawai/pengajuan.php'),
            default => page_url('shared/surat-pengadaan.php'),
        };
        ?>
        <a class="app-btn app-btn--secondary" href="<?= $backUrl ?>">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>
        <button class="app-btn app-btn--primary" onclick="window.print()">
            <i class="ti ti-printer"></i> Cetak
        </button>
    </div>

    <section class="print-report dash-panel" style="padding:2rem">
        <div style="text-align:center;padding-bottom:1rem;border-bottom:2px solid oklch(0.18 0.012 255)">
            <h2 style="font-size:1.0625rem;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;color:oklch(0.18 0.012 255)">
                Bagian Umum Sekretariat Daerah Ogan Ilir
            </h2>
            <p style="font-size:0.8125rem;color:oklch(0.45 0.018 255);margin-top:0.25rem">Surat Pengadaan Barang Operasional</p>
        </div>

        <div class="app-detail-meta" style="margin-top:1.25rem">
            <div class="app-detail-meta__item">
                <span class="app-detail-meta__label">Nomor</span>
                <span class="app-detail-meta__value"><?= e($surat['nomor_surat']) ?></span>
            </div>
            <div class="app-detail-meta__item">
                <span class="app-detail-meta__label">Tanggal</span>
                <span class="app-detail-meta__value"><?= e(format_indonesian_date($surat['tanggal_surat'], true)) ?></span>
            </div>
            <div class="app-detail-meta__item">
                <span class="app-detail-meta__label">Perihal</span>
                <span class="app-detail-meta__value"><?= e($surat['perihal'] ?: 'Belum diisi') ?></span>
            </div>
        </div>

        <p style="margin-top:1.25rem;font-size:0.8125rem;line-height:1.7;color:oklch(0.25 0.012 255)">
            Berdasarkan pengajuan <strong><?= e($surat['nomor_pengajuan']) ?></strong> dari <strong><?= e($surat['nama_pengaju']) ?></strong>, berikut daftar barang operasional yang disetujui untuk pengadaan.
        </p>

        <div class="app-table-wrap" style="margin-top:1rem">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td class="font-semibold"><?= e($item['nama_barang']) ?></td>
                            <td><?= (int) $item['jumlah'] ?> <?= e($item['nama_satuan']) ?></td>
                            <td><?= e($item['keterangan'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top:3rem;display:flex;justify-content:flex-end;text-align:center;font-size:0.8125rem">
            <div>
                <div style="color:oklch(0.45 0.018 255)">Kepala Bagian</div>
                <div style="margin-top:4rem;font-weight:700;color:oklch(0.18 0.012 255)">Kepala Bagian Demo</div>
            </div>
        </div>
    </section>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
