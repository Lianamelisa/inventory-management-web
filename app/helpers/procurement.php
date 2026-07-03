<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/master.php';

function procurement_statuses(): array
{
    return ['diajukan', 'diteruskan', 'revisi', 'ditolak', 'disetujui', 'selesai'];
}

function next_pengajuan_number(): string
{
    $prefix = 'PGJ-' . date('Ymd') . '-';
    $statement = db()->prepare('SELECT COUNT(*) FROM tb_pengajuan WHERE nomor_pengajuan LIKE :prefix');
    $statement->execute(['prefix' => $prefix . '%']);
    return $prefix . str_pad((string) ((int) $statement->fetchColumn() + 1), 3, '0', STR_PAD_LEFT);
}

function roman_month(int $month): string
{
    $months = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    return $months[$month] ?? 'I';
}

function next_surat_number(): string
{
    $year = date('Y');
    $statement = db()->prepare('SELECT COUNT(*) FROM tb_surat WHERE YEAR(tanggal_surat) = :year');
    $statement->execute(['year' => $year]);
    $number = str_pad((string) ((int) $statement->fetchColumn() + 1), 3, '0', STR_PAD_LEFT);
    return $number . '/SPB-BU/' . roman_month((int) date('n')) . '/' . $year;
}

function create_pengajuan(int $idUser, string $judul, string $alasan, array $items): int
{
    if ($judul === '' || $alasan === '') {
        throw new RuntimeException('Judul dan alasan pengajuan wajib diisi.');
    }

    $items = array_values(array_filter($items, static fn ($item) => (int) ($item['jumlah'] ?? 0) > 0));

    if ($items === []) {
        throw new RuntimeException('Minimal satu barang harus diajukan.');
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        $nomor = next_pengajuan_number();
        $pdo->prepare('
            INSERT INTO tb_pengajuan (nomor_pengajuan, id_user, judul, alasan, status)
            VALUES (:nomor, :id_user, :judul, :alasan, "diajukan")
        ')->execute([
            'nomor' => $nomor,
            'id_user' => $idUser,
            'judul' => $judul,
            'alasan' => $alasan,
        ]);

        $idPengajuan = (int) $pdo->lastInsertId();

        insert_pengajuan_items($pdo, $idPengajuan, $items);

        add_status_history($idPengajuan, null, 'diajukan', $idUser, 'Pengajuan dibuat.');
        $pdo->commit();
        return $idPengajuan;
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

function insert_pengajuan_items(PDO $pdo, int $idPengajuan, array $items): void
{
    foreach ($items as $item) {
        $idBarang = (int) ($item['id_barang'] ?? 0);
        $barang = $idBarang > 0 ? find_barang($idBarang) : null;
        $idSatuan = (int) ($item['id_satuan'] ?? 0);
        $namaSatuan = trim((string) ($item['nama_satuan'] ?? ''));

        if ($barang) {
            $idSatuan = (int) $barang['id_satuan'];
            $namaSatuan = $barang['nama_satuan'];
        } elseif ($idSatuan > 0) {
            $statement = $pdo->prepare('SELECT nama_satuan FROM tb_satuan WHERE id_satuan = :id');
            $statement->execute(['id' => $idSatuan]);
            $namaSatuan = (string) $statement->fetchColumn();
        }

        $namaBarang = $barang ? $barang['nama_barang'] : trim((string) ($item['nama_barang'] ?? ''));

        if ($namaBarang === '' || $namaSatuan === '') {
            throw new RuntimeException('Nama barang dan satuan pengajuan wajib diisi.');
        }

        $pdo->prepare('
            INSERT INTO tb_pengajuan_detail (id_pengajuan, id_barang, nama_barang, id_satuan, nama_satuan, jumlah, keterangan)
            VALUES (:id_pengajuan, :id_barang, :nama_barang, :id_satuan, :nama_satuan, :jumlah, :keterangan)
        ')->execute([
            'id_pengajuan' => $idPengajuan,
            'id_barang' => $barang ? $idBarang : null,
            'nama_barang' => $namaBarang,
            'id_satuan' => $idSatuan ?: null,
            'nama_satuan' => $namaSatuan,
            'jumlah' => (int) $item['jumlah'],
            'keterangan' => trim((string) ($item['keterangan'] ?? '')) ?: null,
        ]);
    }
}

function update_pengajuan_revision(int $idPengajuan, int $idUser, string $judul, string $alasan, array $items): void
{
    if ($judul === '' || $alasan === '') {
        throw new RuntimeException('Judul dan alasan pengajuan wajib diisi.');
    }

    $items = array_values(array_filter($items, static fn ($item) => (int) ($item['jumlah'] ?? 0) > 0));

    if ($items === []) {
        throw new RuntimeException('Minimal satu barang harus diajukan.');
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        $statement = $pdo->prepare('SELECT * FROM tb_pengajuan WHERE id_pengajuan = :id AND id_user = :id_user FOR UPDATE');
        $statement->execute(['id' => $idPengajuan, 'id_user' => $idUser]);
        $pengajuan = $statement->fetch();

        if (!$pengajuan) {
            throw new RuntimeException('Pengajuan tidak ditemukan.');
        }

        if ($pengajuan['status'] !== 'revisi') {
            throw new RuntimeException('Pengajuan hanya dapat direvisi saat status Revisi.');
        }

        $pdo->prepare('UPDATE tb_pengajuan SET judul = :judul, alasan = :alasan WHERE id_pengajuan = :id')->execute([
            'judul' => $judul,
            'alasan' => $alasan,
            'id' => $idPengajuan,
        ]);
        $pdo->prepare('DELETE FROM tb_pengajuan_detail WHERE id_pengajuan = :id')->execute(['id' => $idPengajuan]);
        insert_pengajuan_items($pdo, $idPengajuan, $items);

        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

function resend_revised_pengajuan(int $idPengajuan, int $idUser, string $judul, string $alasan, array $items): void
{
    $pdo = db();

    try {
        update_pengajuan_revision($idPengajuan, $idUser, $judul, $alasan, $items);
        $statement = $pdo->prepare('SELECT status FROM tb_pengajuan WHERE id_pengajuan = :id AND id_user = :id_user FOR UPDATE');
        $statement->execute(['id' => $idPengajuan, 'id_user' => $idUser]);
        $status = (string) $statement->fetchColumn();

        if ($status !== 'revisi') {
            throw new RuntimeException('Pengajuan hanya dapat dikirim ulang saat status Revisi.');
        }

        $pdo->prepare('UPDATE tb_pengajuan SET status = "diajukan" WHERE id_pengajuan = :id')->execute(['id' => $idPengajuan]);
        add_status_history($idPengajuan, 'revisi', 'diajukan', $idUser, 'Pengajuan dikirim ulang setelah revisi.');
    } catch (Throwable $exception) {
        throw $exception;
    }
}

function add_status_history(int $idPengajuan, ?string $before, string $after, int $idUser, string $catatan = ''): void
{
    $statement = db()->prepare('
        INSERT INTO tb_riwayat_status (id_pengajuan, status_sebelum, status_sesudah, id_user, catatan)
        VALUES (:id_pengajuan, :status_sebelum, :status_sesudah, :id_user, :catatan)
    ');
    $statement->execute([
        'id_pengajuan' => $idPengajuan,
        'status_sebelum' => $before,
        'status_sesudah' => $after,
        'id_user' => $idUser,
        'catatan' => $catatan ?: null,
    ]);
}

function fetch_pengajuan(array $user): array
{
    $params = [];
    $where = '';

    if ($user['level'] === 'pegawai') {
        $where = 'WHERE p.id_user = :id_user';
        $params['id_user'] = $user['id_user'];
    } elseif ($user['level'] === 'bendahara') {
        $where = 'WHERE p.status IN ("diajukan", "diteruskan", "revisi", "disetujui", "ditolak", "selesai")';
    } elseif ($user['level'] === 'kepala_bagian') {
        $where = 'WHERE p.status IN ("diteruskan", "revisi", "disetujui", "ditolak", "selesai")';
    }

    $statement = db()->prepare("
        SELECT p.*, u.nama_lengkap AS nama_pengaju
        FROM tb_pengajuan p
        JOIN tb_user u ON u.id_user = p.id_user
        {$where}
        ORDER BY p.created_at DESC, p.id_pengajuan DESC
    ");
    $statement->execute($params);
    return $statement->fetchAll();
}

function get_pengajuan_detail(int $id): ?array
{
    $statement = db()->prepare('
        SELECT p.*, u.nama_lengkap AS nama_pengaju
        FROM tb_pengajuan p
        JOIN tb_user u ON u.id_user = p.id_user
        WHERE p.id_pengajuan = :id
    ');
    $statement->execute(['id' => $id]);
    $header = $statement->fetch();

    if (!$header) {
        return null;
    }

    $details = db()->prepare('SELECT * FROM tb_pengajuan_detail WHERE id_pengajuan = :id ORDER BY id_detail');
    $details->execute(['id' => $id]);

    $history = db()->prepare('
        SELECT r.*, u.nama_lengkap
        FROM tb_riwayat_status r
        JOIN tb_user u ON u.id_user = r.id_user
        WHERE r.id_pengajuan = :id
        ORDER BY r.created_at ASC, r.id_riwayat ASC
    ');
    $history->execute(['id' => $id]);

    $surat = db()->prepare('SELECT * FROM tb_surat WHERE id_pengajuan = :id LIMIT 1');
    $surat->execute(['id' => $id]);

    return [
        'header' => $header,
        'details' => $details->fetchAll(),
        'history' => $history->fetchAll(),
        'surat' => $surat->fetch() ?: null,
    ];
}

function update_pengajuan_status(int $idPengajuan, string $newStatus, int $idUser, string $catatan = ''): void
{
    if (!in_array($newStatus, procurement_statuses(), true)) {
        throw new RuntimeException('Status pengajuan tidak valid.');
    }

    if (in_array($newStatus, ['revisi', 'ditolak'], true) && trim($catatan) === '') {
        throw new RuntimeException($newStatus === 'revisi' ? 'Catatan revisi wajib diisi.' : 'Alasan penolakan wajib diisi.');
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        $statement = $pdo->prepare('SELECT * FROM tb_pengajuan WHERE id_pengajuan = :id FOR UPDATE');
        $statement->execute(['id' => $idPengajuan]);
        $pengajuan = $statement->fetch();

        if (!$pengajuan) {
            throw new RuntimeException('Pengajuan tidak ditemukan.');
        }

        $oldStatus = $pengajuan['status'];

        if (in_array($newStatus, ['diteruskan', 'revisi'], true)) {
            $sql = 'UPDATE tb_pengajuan SET status = :status, catatan_bendahara = :catatan, id_bendahara = :id_user, tanggal_diperiksa = NOW() WHERE id_pengajuan = :id';
        } elseif (in_array($newStatus, ['disetujui', 'ditolak'], true)) {
            $sql = 'UPDATE tb_pengajuan SET status = :status, catatan_keputusan = :catatan, id_kepala_bagian = :id_user, tanggal_keputusan = NOW() WHERE id_pengajuan = :id';
        } else {
            $sql = 'UPDATE tb_pengajuan SET status = :status WHERE id_pengajuan = :id';
        }

        $params = ['status' => $newStatus, 'id' => $idPengajuan];
        if (str_contains($sql, ':catatan')) {
            $params['catatan'] = $catatan ?: null;
            $params['id_user'] = $idUser;
        }

        $pdo->prepare($sql)->execute($params);
        add_status_history($idPengajuan, $oldStatus, $newStatus, $idUser, $catatan);

        if ($newStatus === 'disetujui') {
            create_surat_for_pengajuan($idPengajuan, $idUser);
        }

        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

function create_surat_for_pengajuan(int $idPengajuan, int $idPembuat): void
{
    $existing = db()->prepare('SELECT id_surat FROM tb_surat WHERE id_pengajuan = :id');
    $existing->execute(['id' => $idPengajuan]);

    if ($existing->fetch()) {
        return;
    }

    $detail = get_pengajuan_detail($idPengajuan);

    if (!$detail) {
        throw new RuntimeException('Pengajuan tidak ditemukan untuk pembuatan surat.');
    }

    $snapshot = json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    $statement = db()->prepare('
        INSERT INTO tb_surat (id_pengajuan, nomor_surat, tanggal_surat, perihal, data_surat, id_pembuat)
        VALUES (:id_pengajuan, :nomor_surat, CURDATE(), :perihal, :data_surat, :id_pembuat)
    ');
    $statement->execute([
        'id_pengajuan' => $idPengajuan,
        'nomor_surat' => next_surat_number(),
        'perihal' => '',
        'data_surat' => $snapshot,
        'id_pembuat' => $idPembuat,
    ]);
}

function fetch_surat(): array
{
    return db()->query('
        SELECT s.*, p.nomor_pengajuan, p.judul, u.nama_lengkap AS nama_pengaju
        FROM tb_surat s
        JOIN tb_pengajuan p ON p.id_pengajuan = s.id_pengajuan
        JOIN tb_user u ON u.id_user = p.id_user
        ORDER BY s.tanggal_surat DESC, s.id_surat DESC
    ')->fetchAll();
}

function get_surat(int $id): ?array
{
    $statement = db()->prepare('
        SELECT s.*, p.nomor_pengajuan, p.judul, p.alasan, p.catatan_keputusan, u.nama_lengkap AS nama_pengaju
        FROM tb_surat s
        JOIN tb_pengajuan p ON p.id_pengajuan = s.id_pengajuan
        JOIN tb_user u ON u.id_user = p.id_user
        WHERE s.id_surat = :id
    ');
    $statement->execute(['id' => $id]);
    $surat = $statement->fetch();
    return $surat ?: null;
}

function archive_surat(int $idSurat, int $idUser): void
{
    $statement = db()->prepare('UPDATE tb_surat SET status_arsip = "diarsipkan", id_pengarsip = :id_user, tanggal_arsip = NOW() WHERE id_surat = :id_surat');
    $statement->execute(['id_user' => $idUser, 'id_surat' => $idSurat]);
}

function archive_surat_with_perihal(int $idSurat, int $idUser, string $perihal): void
{
    $perihal = trim($perihal);

    if ($perihal === '') {
        throw new RuntimeException('Perihal surat wajib diisi sebelum arsip.');
    }

    $statement = db()->prepare('
        UPDATE tb_surat
        SET perihal = :perihal, status_arsip = "diarsipkan", id_pengarsip = :id_user, tanggal_arsip = NOW()
        WHERE id_surat = :id_surat
    ');
    $statement->execute([
        'perihal' => $perihal,
        'id_user' => $idUser,
        'id_surat' => $idSurat,
    ]);
}

function delete_pengajuan_if_allowed(int $idPengajuan, int $idUser): void
{
    $statement = db()->prepare('DELETE FROM tb_pengajuan WHERE id_pengajuan = :id AND id_user = :id_user AND status IN ("diajukan", "revisi")');
    $statement->execute(['id' => $idPengajuan, 'id_user' => $idUser]);
}
