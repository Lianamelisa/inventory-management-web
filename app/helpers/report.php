<?php

require_once __DIR__ . '/../../config/database.php';

function report_default_start(): string
{
    return date('Y-m-01');
}

function report_default_end(): string
{
    return date('Y-m-d');
}

function report_date_range(): array
{
    $start = trim((string) ($_GET['start'] ?? report_default_start()));
    $end = trim((string) ($_GET['end'] ?? report_default_end()));

    if ($start === '') {
        $start = report_default_start();
    }

    if ($end === '') {
        $end = report_default_end();
    }

    if ($start > $end) {
        throw new RuntimeException('Tanggal awal tidak boleh lebih besar dari tanggal akhir.');
    }

    return [$start, $end];
}

function report_stok(): array
{
    return db()->query('
        SELECT b.kode_barang, b.nama_barang, k.nama_kategori, s.nama_satuan, b.stok, b.stok_minimum, b.status
        FROM tb_barang b
        JOIN tb_kategori k ON k.id_kategori = b.id_kategori
        JOIN tb_satuan s ON s.id_satuan = b.id_satuan
        ORDER BY b.nama_barang ASC
    ')->fetchAll();
}

function report_barang_masuk(string $start, string $end): array
{
    $statement = db()->prepare('
        SELECT bm.tanggal_masuk, b.kode_barang, b.nama_barang, s.nama_satuan, bm.jumlah, bm.sumber, bm.keterangan, u.nama_lengkap
        FROM tb_barang_masuk bm
        JOIN tb_barang b ON b.id_barang = bm.id_barang
        JOIN tb_satuan s ON s.id_satuan = b.id_satuan
        JOIN tb_user u ON u.id_user = bm.id_user
        WHERE bm.tanggal_masuk BETWEEN :start AND :end
        ORDER BY bm.tanggal_masuk ASC, bm.id_barang_masuk ASC
    ');
    $statement->execute(['start' => $start, 'end' => $end]);
    return $statement->fetchAll();
}

function report_barang_keluar(string $start, string $end): array
{
    $statement = db()->prepare('
        SELECT bk.tanggal_keluar, b.kode_barang, b.nama_barang, s.nama_satuan, bk.jumlah, bk.keperluan, u.nama_lengkap
        FROM tb_barang_keluar bk
        JOIN tb_barang b ON b.id_barang = bk.id_barang
        JOIN tb_satuan s ON s.id_satuan = b.id_satuan
        JOIN tb_user u ON u.id_user = bk.id_user
        WHERE bk.tanggal_keluar BETWEEN :start AND :end
        ORDER BY bk.tanggal_keluar ASC, bk.id_barang_keluar ASC
    ');
    $statement->execute(['start' => $start, 'end' => $end]);
    return $statement->fetchAll();
}

function report_pengajuan(string $start, string $end, string $status = ''): array
{
    $params = [
        'start' => $start . ' 00:00:00',
        'end' => $end . ' 23:59:59',
    ];

    $where = 'WHERE p.created_at BETWEEN :start AND :end';

    if ($status !== '') {
        $where .= ' AND p.status = :status';
        $params['status'] = $status;
    }

    $statement = db()->prepare("
        SELECT p.nomor_pengajuan, p.judul, p.status, p.created_at, p.tanggal_keputusan, u.nama_lengkap AS nama_pengaju
        FROM tb_pengajuan p
        JOIN tb_user u ON u.id_user = p.id_user
        {$where}
        ORDER BY p.created_at ASC, p.id_pengajuan ASC
    ");
    $statement->execute($params);
    return $statement->fetchAll();
}

function sum_report_jumlah(array $rows): int
{
    $total = 0;

    foreach ($rows as $row) {
        $total += (int) ($row['jumlah'] ?? 0);
    }

    return $total;
}
