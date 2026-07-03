<?php

require_once __DIR__ . '/../../config/database.php';

function fetch_all_users(): array
{
    return db()->query('SELECT id_user, nama_lengkap, username, level, status, created_at FROM tb_user ORDER BY id_user DESC')->fetchAll();
}

function fetch_users_by_level(string $level): array
{
    $statement = db()->prepare('SELECT id_user, nama_lengkap, username FROM tb_user WHERE level = :level AND status = "aktif" ORDER BY nama_lengkap');
    $statement->execute(['level' => $level]);
    return $statement->fetchAll();
}

function save_user(array $data): void
{
    $id = (int) ($data['id_user'] ?? 0);
    $payload = [
        'nama_lengkap' => trim((string) $data['nama_lengkap']),
        'username' => trim((string) $data['username']),
        'level' => (string) $data['level'],
        'status' => (string) ($data['status'] ?? 'aktif'),
    ];

    if ($id > 0) {
        $payload['id_user'] = $id;
        db()->prepare('
            UPDATE tb_user
            SET nama_lengkap = :nama_lengkap, username = :username, level = :level, status = :status
            WHERE id_user = :id_user
        ')->execute($payload);
        return;
    }

    $payload['password'] = password_hash((string) ($data['password'] ?? 'password'), PASSWORD_DEFAULT);
    db()->prepare('
        INSERT INTO tb_user (nama_lengkap, username, password, level, status)
        VALUES (:nama_lengkap, :username, :password, :level, :status)
    ')->execute($payload);
}

function reset_user_password(int $id, string $password = 'password'): void
{
    $statement = db()->prepare('UPDATE tb_user SET password = :password WHERE id_user = :id');
    $statement->execute([
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'id' => $id,
    ]);
}

function set_user_status(int $id, string $status): void
{
    $statement = db()->prepare('UPDATE tb_user SET status = :status WHERE id_user = :id');
    $statement->execute(['status' => $status, 'id' => $id]);
}

function fetch_categories(): array
{
    return db()->query('SELECT * FROM tb_kategori ORDER BY nama_kategori')->fetchAll();
}

function fetch_units(): array
{
    return db()->query('SELECT * FROM tb_satuan ORDER BY nama_satuan')->fetchAll();
}

function ensure_unit_by_name(string $nama, string $keterangan = ''): int
{
    $nama = trim($nama);
    if ($nama === '') {
        throw new RuntimeException('Nama satuan tidak boleh kosong.');
    }

    $statement = db()->prepare('SELECT id_satuan FROM tb_satuan WHERE LOWER(nama_satuan) = LOWER(:nama) LIMIT 1');
    $statement->execute(['nama' => $nama]);
    $existing = $statement->fetchColumn();
    if ($existing) {
        return (int) $existing;
    }

    db()->prepare('INSERT INTO tb_satuan (nama_satuan, keterangan) VALUES (:nama, :keterangan)')->execute([
        'nama' => $nama,
        'keterangan' => $keterangan !== '' ? $keterangan : null,
    ]);
    return (int) db()->lastInsertId();
}

function save_category(array $data): void
{
    $id = (int) ($data['id_kategori'] ?? 0);
    $payload = [
        'nama_kategori' => trim((string) $data['nama_kategori']),
        'keterangan' => trim((string) ($data['keterangan'] ?? '')) ?: null,
    ];

    if ($id > 0) {
        $payload['id_kategori'] = $id;
        db()->prepare('UPDATE tb_kategori SET nama_kategori = :nama_kategori, keterangan = :keterangan WHERE id_kategori = :id_kategori')->execute($payload);
        return;
    }

    db()->prepare('INSERT INTO tb_kategori (nama_kategori, keterangan) VALUES (:nama_kategori, :keterangan)')->execute($payload);
}

function delete_category(int $id): void
{
    $statement = db()->prepare('DELETE FROM tb_kategori WHERE id_kategori = :id');
    $statement->execute(['id' => $id]);
}

function save_unit(array $data): void
{
    $id = (int) ($data['id_satuan'] ?? 0);
    $payload = [
        'nama_satuan' => trim((string) $data['nama_satuan']),
        'keterangan' => trim((string) ($data['keterangan'] ?? '')) ?: null,
    ];

    if ($id > 0) {
        $payload['id_satuan'] = $id;
        db()->prepare('UPDATE tb_satuan SET nama_satuan = :nama_satuan, keterangan = :keterangan WHERE id_satuan = :id_satuan')->execute($payload);
        return;
    }

    db()->prepare('INSERT INTO tb_satuan (nama_satuan, keterangan) VALUES (:nama_satuan, :keterangan)')->execute($payload);
}

function delete_unit(int $id): void
{
    $statement = db()->prepare('DELETE FROM tb_satuan WHERE id_satuan = :id');
    $statement->execute(['id' => $id]);
}

function fetch_barang(string $status = ''): array
{
    $where = $status !== '' ? 'WHERE b.status = :status' : '';
    $statement = db()->prepare("
        SELECT b.*, k.nama_kategori, s.nama_satuan
        FROM tb_barang b
        JOIN tb_kategori k ON k.id_kategori = b.id_kategori
        JOIN tb_satuan s ON s.id_satuan = b.id_satuan
        {$where}
        ORDER BY b.nama_barang
    ");
    $statement->execute($status !== '' ? ['status' => $status] : []);
    return $statement->fetchAll();
}

function find_barang(int $id): ?array
{
    $statement = db()->prepare('
        SELECT b.*, k.nama_kategori, s.nama_satuan
        FROM tb_barang b
        JOIN tb_kategori k ON k.id_kategori = b.id_kategori
        JOIN tb_satuan s ON s.id_satuan = b.id_satuan
        WHERE b.id_barang = :id
    ');
    $statement->execute(['id' => $id]);
    $row = $statement->fetch();
    return $row ?: null;
}

function save_barang(array $data): void
{
    $id = (int) ($data['id_barang'] ?? 0);

    // Handle satuan: jika id_satuan = 'new', buat dari nama_satuan_baru
    $idSatuan = $data['id_satuan'] ?? '';
    if ($idSatuan === 'new' || $idSatuan === '') {
        $namaBaru = trim((string) ($data['nama_satuan_baru'] ?? ''));
        if ($namaBaru === '') {
            throw new RuntimeException('Nama satuan baru wajib diisi.');
        }
        $idSatuan = ensure_unit_by_name($namaBaru);
    } else {
        $idSatuan = (int) $idSatuan;
    }

    $payload = [
        'kode_barang' => trim((string) $data['kode_barang']),
        'nama_barang' => trim((string) $data['nama_barang']),
        'id_kategori' => (int) $data['id_kategori'],
        'id_satuan' => $idSatuan,
        'stok' => max(0, (int) ($data['stok'] ?? 0)),
        'stok_minimum' => max(0, (int) ($data['stok_minimum'] ?? 0)),
        'keterangan' => trim((string) ($data['keterangan'] ?? '')) ?: null,
        'status' => (string) ($data['status'] ?? 'aktif'),
    ];

    if ($id > 0) {
        $payload['id_barang'] = $id;
        db()->prepare('
            UPDATE tb_barang
            SET kode_barang = :kode_barang, nama_barang = :nama_barang, id_kategori = :id_kategori,
                id_satuan = :id_satuan, stok = :stok, stok_minimum = :stok_minimum,
                keterangan = :keterangan, status = :status
            WHERE id_barang = :id_barang
        ')->execute($payload);
        return;
    }

    db()->prepare('
        INSERT INTO tb_barang (kode_barang, nama_barang, id_kategori, id_satuan, stok, stok_minimum, keterangan, status)
        VALUES (:kode_barang, :nama_barang, :id_kategori, :id_satuan, :stok, :stok_minimum, :keterangan, :status)
    ')->execute($payload);
}

function set_barang_status(int $id, string $status): void
{
    $statement = db()->prepare('UPDATE tb_barang SET status = :status WHERE id_barang = :id');
    $statement->execute(['status' => $status, 'id' => $id]);
}
