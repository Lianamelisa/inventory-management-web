<?php

require_once __DIR__ . '/../../config/database.php';

function create_barang_masuk(int $idBarang, int $idUser, int $jumlah, string $tanggal, ?int $idPengajuan, string $sumber, string $keterangan): void
{
    if ($jumlah <= 0) {
        throw new RuntimeException('Jumlah barang masuk harus lebih dari 0.');
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        $statement = $pdo->prepare('
            INSERT INTO tb_barang_masuk (id_barang, id_user, id_pengajuan, jumlah, tanggal_masuk, sumber, keterangan)
            VALUES (:id_barang, :id_user, :id_pengajuan, :jumlah, :tanggal_masuk, :sumber, :keterangan)
        ');
        $statement->execute([
            'id_barang' => $idBarang,
            'id_user' => $idUser,
            'id_pengajuan' => $idPengajuan ?: null,
            'jumlah' => $jumlah,
            'tanggal_masuk' => $tanggal,
            'sumber' => $sumber ?: null,
            'keterangan' => $keterangan ?: null,
        ]);

        $pdo->prepare('UPDATE tb_barang SET stok = stok + :jumlah WHERE id_barang = :id_barang')->execute([
            'jumlah' => $jumlah,
            'id_barang' => $idBarang,
        ]);

        if ($idPengajuan) {
            $pdo->prepare('UPDATE tb_pengajuan SET status = "selesai" WHERE id_pengajuan = :id AND status = "disetujui"')->execute(['id' => $idPengajuan]);
        }

        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

function create_barang_keluar(int $idBarang, int $idUser, int $jumlah, string $tanggal, string $keperluan): void
{
    if ($jumlah <= 0) {
        throw new RuntimeException('Jumlah barang keluar harus lebih dari 0.');
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        $statement = $pdo->prepare('SELECT stok FROM tb_barang WHERE id_barang = :id FOR UPDATE');
        $statement->execute(['id' => $idBarang]);
        $row = $statement->fetch();

        if (!$row) {
            throw new RuntimeException('Barang tidak ditemukan.');
        }

        if ((int) $row['stok'] < $jumlah) {
            throw new RuntimeException('Stok barang tidak mencukupi.');
        }

        $pdo->prepare('
            INSERT INTO tb_barang_keluar (id_barang, id_user, jumlah, tanggal_keluar, keperluan)
            VALUES (:id_barang, :id_user, :jumlah, :tanggal_keluar, :keperluan)
        ')->execute([
            'id_barang' => $idBarang,
            'id_user' => $idUser,
            'jumlah' => $jumlah,
            'tanggal_keluar' => $tanggal,
            'keperluan' => $keperluan,
        ]);

        $pdo->prepare('UPDATE tb_barang SET stok = stok - :jumlah WHERE id_barang = :id_barang')->execute([
            'jumlah' => $jumlah,
            'id_barang' => $idBarang,
        ]);

        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

function fetch_barang_masuk(?int $idUser = null): array
{
    $params = [];
    $where = '';

    if ($idUser) {
        $where = 'WHERE bm.id_user = :id_user';
        $params['id_user'] = $idUser;
    }

    $statement = db()->prepare("
        SELECT bm.*, b.kode_barang, b.nama_barang, s.nama_satuan, u.nama_lengkap
        FROM tb_barang_masuk bm
        JOIN tb_barang b ON b.id_barang = bm.id_barang
        JOIN tb_satuan s ON s.id_satuan = b.id_satuan
        JOIN tb_user u ON u.id_user = bm.id_user
        {$where}
        ORDER BY bm.tanggal_masuk DESC, bm.id_barang_masuk DESC
    ");
    $statement->execute($params);
    return $statement->fetchAll();
}

function fetch_barang_keluar(?int $idUser = null): array
{
    $params = [];
    $where = '';

    if ($idUser) {
        $where = 'WHERE bk.id_user = :id_user';
        $params['id_user'] = $idUser;
    }

    $statement = db()->prepare("
        SELECT bk.*, b.kode_barang, b.nama_barang, s.nama_satuan, u.nama_lengkap
        FROM tb_barang_keluar bk
        JOIN tb_barang b ON b.id_barang = bk.id_barang
        JOIN tb_satuan s ON s.id_satuan = b.id_satuan
        JOIN tb_user u ON u.id_user = bk.id_user
        {$where}
        ORDER BY bk.tanggal_keluar DESC, bk.id_barang_keluar DESC
    ");
    $statement->execute($params);
    return $statement->fetchAll();
}
