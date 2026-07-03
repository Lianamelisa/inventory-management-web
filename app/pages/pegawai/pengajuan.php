<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_level(['pegawai']);
$GLOBALS['activeMenu'] = 'pengajuan';
$title = 'Pengajuan';
$pageTitle = 'Pengajuan';
$flash = flash_get();
$rows = fetch_pengajuan($user);
$barang = fetch_barang('aktif');
$units = fetch_units();

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main" x-data="{ modal:false, revisi:null }">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow">Aktivitas</span>
                <h3 class="dash-panel__title">Pengajuan Saya</h3>
            </div>
            <button class="app-btn app-btn--primary" @click="modal=true">
                <i class="ti ti-plus"></i> Buat Pengajuan
            </button>
        </div>

        <div class="app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="5" class="text-center" style="padding:2rem;color:oklch(0.45 0.018 255)">Belum ada pengajuan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><code class="app-code"><?= e($row['nomor_pengajuan']) ?></code></td>
                            <td class="font-semibold"><?= e($row['judul']) ?></td>
                            <td><span class="<?= status_badge_class($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                            <td><?= e(format_indonesian_date($row['created_at'], false)) ?></td>
                            <td>
                                <div class="app-actions">
                                    <a class="app-btn app-btn--ghost" href="<?= page_url('shared/pengajuan-detail.php?id=' . (int) $row['id_pengajuan']) ?>">Detail</a>
                                    <?php if ($row['status'] === 'revisi'): ?>
                                        <button type="button" class="app-btn app-btn--primary" @click="revisi=<?= (int) $row['id_pengajuan'] ?>">Kirim Ulang</button>
                                    <?php endif; ?>
                                    <?php if (in_array($row['status'], ['diajukan', 'revisi'], true)): ?>
                                        <form method="post" action="<?= base_url('actions/pengajuan/delete.php') ?>" class="js-delete-form" data-confirm-title="Batalkan pengajuan?" data-confirm-text="Pengajuan akan dihapus permanen.">
                                            <input type="hidden" name="id_pengajuan" value="<?= (int) $row['id_pengajuan'] ?>">
                                            <button class="app-btn app-btn--danger-ghost">Batalkan</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div x-show="modal" x-cloak class="app-overlay">
        <form method="post" action="<?= base_url('actions/pengajuan/create.php') ?>" class="app-modal app-modal--wide" @click.outside="modal=false">
            <div class="app-modal__head">
                <h3 class="app-modal__title">Buat Pengajuan</h3>
                <button type="button" class="app-modal__close" @click="modal=false"><i class="ti ti-x"></i></button>
            </div>
            <div class="app-modal__body">
                <label class="app-field">
                    <span class="app-field__label">Judul Pengajuan</span>
                    <input class="app-field__input" name="judul" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Alasan</span>
                    <textarea class="app-field__input" name="alasan" rows="2" required></textarea>
                </label>

                <div style="border:1px solid oklch(0.92 0.010 255);padding:0.875rem;margin-top:0.25rem">
                    <div style="font-size:0.6875rem;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:oklch(0.55 0.018 255);margin-bottom:0.75rem">Item Barang</div>
                    <div class="app-modal__body--grid" style="padding:0">
                        <label class="app-field app-field--span">
                            <span class="app-field__label">Barang Terdaftar</span>
                            <select class="app-field__input js-select" name="items[0][id_barang]">
                                <option value="">Barang baru / tidak ada di master</option>
                                <?php foreach ($barang as $item): ?>
                                    <option value="<?= (int) $item['id_barang'] ?>"><?= e($item['kode_barang'] . ' - ' . $item['nama_barang']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="app-field">
                            <span class="app-field__label">Nama Barang Baru</span>
                            <input class="app-field__input" name="items[0][nama_barang]" placeholder="Isi jika barang baru">
                        </label>
                        <label class="app-field">
                            <span class="app-field__label">Satuan</span>
                            <select class="app-field__input" name="items[0][id_satuan]">
                                <option value="">Pilih</option>
                                <?php foreach ($units as $unit): ?>
                                    <option value="<?= (int) $unit['id_satuan'] ?>"><?= e($unit['nama_satuan']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="app-field">
                            <span class="app-field__label">Jumlah</span>
                            <input class="app-field__input" type="number" min="1" name="items[0][jumlah]" required>
                        </label>
                        <label class="app-field app-field--span">
                            <span class="app-field__label">Keterangan Item</span>
                            <input class="app-field__input" name="items[0][keterangan]">
                        </label>
                    </div>
                </div>
            </div>
            <div class="app-modal__foot">
                <button type="button" class="app-btn app-btn--secondary" @click="modal=false">Batal</button>
                <button class="app-btn app-btn--primary" type="submit">Ajukan</button>
            </div>
        </form>
    </div>

    <?php foreach ($rows as $row): ?>
        <?php if ($row['status'] === 'revisi'):
            $revisiDetail = get_pengajuan_detail((int) $row['id_pengajuan']);
            $firstItem = $revisiDetail['details'][0] ?? [];
        ?>
            <div x-show="revisi===<?= (int) $row['id_pengajuan'] ?>" x-cloak class="app-overlay">
                <form method="post" action="<?= base_url('actions/pengajuan/create.php') ?>" class="app-modal app-modal--wide" @click.outside="revisi=null">
                    <div class="app-modal__head">
                        <h3 class="app-modal__title">Revisi Pengajuan</h3>
                        <button type="button" class="app-modal__close" @click="revisi=null"><i class="ti ti-x"></i></button>
                    </div>
                    <div class="app-modal__body">
                        <input type="hidden" name="id_pengajuan" value="<?= (int) $row['id_pengajuan'] ?>">
                        <label class="app-field">
                            <span class="app-field__label">Judul Pengajuan</span>
                            <input class="app-field__input" name="judul" value="<?= e($row['judul']) ?>" required>
                        </label>
                        <label class="app-field">
                            <span class="app-field__label">Alasan</span>
                            <textarea class="app-field__input" name="alasan" rows="2" required><?= e($revisiDetail['header']['alasan'] ?? '') ?></textarea>
                        </label>

                        <div style="border:1px solid oklch(0.92 0.010 255);padding:0.875rem;margin-top:0.25rem">
                            <div style="font-size:0.6875rem;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:oklch(0.55 0.018 255);margin-bottom:0.75rem">Item Barang</div>
                            <div class="app-modal__body--grid" style="padding:0">
                                <label class="app-field app-field--span">
                                    <span class="app-field__label">Barang Terdaftar</span>
                                    <select class="app-field__input js-select" name="items[0][id_barang]">
                                        <option value="">Barang baru / tidak ada di master</option>
                                        <?php foreach ($barang as $item): ?>
                                            <option value="<?= (int) $item['id_barang'] ?>" <?= ((int) ($firstItem['id_barang'] ?? 0) === (int) $item['id_barang']) ? 'selected' : '' ?>><?= e($item['kode_barang'] . ' - ' . $item['nama_barang']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <label class="app-field">
                                    <span class="app-field__label">Nama Barang Baru</span>
                                    <input class="app-field__input" name="items[0][nama_barang]" value="<?= empty($firstItem['id_barang']) ? e($firstItem['nama_barang'] ?? '') : '' ?>" placeholder="Isi jika barang baru">
                                </label>
                                <label class="app-field">
                                    <span class="app-field__label">Satuan</span>
                                    <select class="app-field__input" name="items[0][id_satuan]">
                                        <option value="">Pilih</option>
                                        <?php foreach ($units as $unit): ?>
                                            <option value="<?= (int) $unit['id_satuan'] ?>" <?= ((int) ($firstItem['id_satuan'] ?? 0) === (int) $unit['id_satuan']) ? 'selected' : '' ?>><?= e($unit['nama_satuan']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <label class="app-field">
                                    <span class="app-field__label">Jumlah</span>
                                    <input class="app-field__input" type="number" min="1" name="items[0][jumlah]" value="<?= (int) ($firstItem['jumlah'] ?? 1) ?>" required>
                                </label>
                                <label class="app-field app-field--span">
                                    <span class="app-field__label">Keterangan Item</span>
                                    <input class="app-field__input" name="items[0][keterangan]" value="<?= e($firstItem['keterangan'] ?? '') ?>">
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="app-modal__foot">
                        <button type="button" class="app-btn app-btn--secondary" @click="revisi=null">Batal</button>
                        <button class="app-btn app-btn--primary" type="submit">Kirim Ulang</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
