<?php

require_once __DIR__ . '/url.php';

function role_label(string $level): string
{
    $roles = app_config('roles');
    return $roles[$level] ?? ucwords(str_replace('_', ' ', $level));
}

function status_label(string $status): string
{
    $labels = [
        'diajukan' => 'Diajukan',
        'diteruskan' => 'Diteruskan',
        'revisi' => 'Revisi',
        'ditolak' => 'Ditolak',
        'disetujui' => 'Disetujui',
        'selesai' => 'Selesai',
        'kepala_bagian' => 'Kepala Bagian',
    ];

    return $labels[$status] ?? ucwords(str_replace('_', ' ', $status));
}

function status_badge_class(string $status): string
{
    $classes = [
        'diajukan' => 'ui-badge bg-blue-50 text-blue-700',
        'diteruskan' => 'ui-badge bg-indigo-50 text-indigo-700',
        'revisi' => 'ui-badge bg-amber-50 text-amber-700',
        'ditolak' => 'ui-badge bg-red-50 text-red-700',
        'disetujui' => 'ui-badge bg-emerald-50 text-emerald-700',
        'selesai' => 'ui-badge bg-slate-100 text-slate-700',
    ];

    return $classes[$status] ?? 'ui-badge bg-slate-100 text-slate-700';
}

function user_status_badge_class(string $status): string
{
    return $status === 'aktif'
        ? 'ui-badge bg-emerald-50 text-emerald-700'
        : 'ui-badge bg-slate-100 text-slate-700';
}

function stock_status_label(int $stok, int $minimum): string
{
    if ($stok <= 0) {
        return 'Habis';
    }

    if ($stok <= $minimum) {
        return 'Menipis';
    }

    return 'Aman';
}

function stock_badge_class(int $stok, int $minimum): string
{
    if ($stok <= 0) {
        return 'ui-badge bg-red-50 text-red-700';
    }

    if ($stok <= $minimum) {
        return 'ui-badge bg-amber-50 text-amber-700';
    }

    return 'ui-badge bg-emerald-50 text-emerald-700';
}

function current_page(): string
{
    return basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: 'dashboard.php');
}

function is_active_menu(string $key): string
{
    $active = $GLOBALS['activeMenu'] ?? 'dashboard';
    return $active === $key
        ? 'bg-blue-600 text-white'
        : 'text-slate-300 hover:bg-slate-800 hover:text-white';
}

function dashboard_stats(string $level, int $userId): array
{
    $pdo = db();

    if ($level === 'admin') {
        return [
            ['label' => 'Total Barang', 'value' => (string) $pdo->query('SELECT COUNT(*) FROM tb_barang')->fetchColumn(), 'icon' => 'ti-package'],
            ['label' => 'Stok Menipis', 'value' => (string) $pdo->query('SELECT COUNT(*) FROM tb_barang WHERE stok <= stok_minimum AND status = "aktif"')->fetchColumn(), 'icon' => 'ti-alert-triangle'],
            ['label' => 'User Aktif', 'value' => (string) $pdo->query('SELECT COUNT(*) FROM tb_user WHERE status = "aktif"')->fetchColumn(), 'icon' => 'ti-users'],
        ];
    }

    if ($level === 'pegawai') {
        $statement = $pdo->prepare('SELECT COUNT(*) FROM tb_pengajuan WHERE id_user = :id');
        $statement->execute(['id' => $userId]);
        return [
            ['label' => 'Pengajuan Saya', 'value' => (string) $statement->fetchColumn(), 'icon' => 'ti-file-plus'],
            ['label' => 'Barang Tersedia', 'value' => (string) $pdo->query('SELECT COUNT(*) FROM tb_barang WHERE status = "aktif"')->fetchColumn(), 'icon' => 'ti-package'],
            ['label' => 'Pengambilan Saya', 'value' => (string) count_user_stock_out($userId), 'icon' => 'ti-shopping-bag'],
        ];
    }

    if ($level === 'bendahara') {
        return [
            ['label' => 'Pengajuan Masuk', 'value' => (string) $pdo->query('SELECT COUNT(*) FROM tb_pengajuan WHERE status = "diajukan"')->fetchColumn(), 'icon' => 'ti-inbox'],
            ['label' => 'Sudah Diteruskan', 'value' => (string) $pdo->query('SELECT COUNT(*) FROM tb_pengajuan WHERE status = "diteruskan"')->fetchColumn(), 'icon' => 'ti-send'],
            ['label' => 'Surat Terbit', 'value' => (string) $pdo->query('SELECT COUNT(*) FROM tb_surat')->fetchColumn(), 'icon' => 'ti-mail'],
        ];
    }

    return [
        ['label' => 'Menunggu Keputusan', 'value' => (string) $pdo->query('SELECT COUNT(*) FROM tb_pengajuan WHERE status = "diteruskan"')->fetchColumn(), 'icon' => 'ti-file-check'],
        ['label' => 'Disetujui', 'value' => (string) $pdo->query('SELECT COUNT(*) FROM tb_pengajuan WHERE status = "disetujui"')->fetchColumn(), 'icon' => 'ti-circle-check'],
        ['label' => 'Ditolak', 'value' => (string) $pdo->query('SELECT COUNT(*) FROM tb_pengajuan WHERE status = "ditolak"')->fetchColumn(), 'icon' => 'ti-circle-x'],
    ];
}

function count_user_stock_out(int $userId): int
{
    $statement = db()->prepare('SELECT COUNT(*) FROM tb_barang_keluar WHERE id_user = :id');
    $statement->execute(['id' => $userId]);
    return (int) $statement->fetchColumn();
}

function dashboard_low_stock(int $limit = 6): array
{
    $statement = db()->prepare('
        SELECT b.kode_barang, b.nama_barang, b.stok, b.stok_minimum, s.nama_satuan
        FROM tb_barang b
        JOIN tb_satuan s ON s.id_satuan = b.id_satuan
        WHERE b.status = "aktif" AND b.stok <= b.stok_minimum
        ORDER BY (b.stok / GREATEST(b.stok_minimum, 1)) ASC, b.nama_barang ASC
        LIMIT :limit
    ');
    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll();
}

function dashboard_recent_pengajuan(int $limit = 5): array
{
    $statement = db()->prepare('
        SELECT p.id_pengajuan, p.nomor_pengajuan, p.judul, p.status, p.created_at, u.nama_lengkap AS nama_pengaju
        FROM tb_pengajuan p
        JOIN tb_user u ON u.id_user = p.id_user
        ORDER BY p.created_at DESC, p.id_pengajuan DESC
        LIMIT :limit
    ');
    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll();
}

function indonesian_month_short(int $month): string
{
    $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return $months[$month] ?? '';
}

function indonesian_month_full(int $month): string
{
    $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $months[$month] ?? '';
}

function dashboard_period_months(int $endYear, int $endMonth, int $count = 6): array
{
    $months = [];
    for ($i = $count - 1; $i >= 0; $i--) {
        $time = mktime(0, 0, 0, $endMonth - $i, 1, $endYear);
        $y = (int) date('Y', $time);
        $m = (int) date('n', $time);
        $months[] = [
            'year' => $y,
            'month' => $m,
            'label' => indonesian_month_short($m),
            'label_full' => indonesian_month_full($m) . ' ' . $y,
        ];
    }
    return $months;
}

function dashboard_movement_chart(array $months): array
{
    $pdo = db();
    $result = [];

    foreach ($months as $m) {
        $start = sprintf('%04d-%02d-01', $m['year'], $m['month']);
        $end = date('Y-m-t', strtotime($start));

        $masukStmt = $pdo->prepare('SELECT COALESCE(SUM(jumlah), 0) FROM tb_barang_masuk WHERE tanggal_masuk BETWEEN :s AND :e');
        $masukStmt->execute(['s' => $start, 'e' => $end]);
        $masuk = (int) $masukStmt->fetchColumn();

        $keluarStmt = $pdo->prepare('SELECT COALESCE(SUM(jumlah), 0) FROM tb_barang_keluar WHERE tanggal_keluar BETWEEN :s AND :e');
        $keluarStmt->execute(['s' => $start, 'e' => $end]);
        $keluar = (int) $keluarStmt->fetchColumn();

        $result[] = [
            'label' => $m['label'],
            'label_full' => $m['label_full'],
            'masuk' => $masuk,
            'keluar' => $keluar,
        ];
    }

    return $result;
}

function dashboard_pengajuan_distribution(array $months): array
{
    if (empty($months)) {
        return [];
    }

    $first = $months[0];
    $last = end($months);
    $start = sprintf('%04d-%02d-01 00:00:00', $first['year'], $first['month']);
    $end = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $last['year'], $last['month']))) . ' 23:59:59';

    $statement = db()->prepare('
        SELECT status, COUNT(*) AS jumlah
        FROM tb_pengajuan
        WHERE created_at BETWEEN :s AND :e
        GROUP BY status
    ');
    $statement->execute(['s' => $start, 'e' => $end]);
    $rows = $statement->fetchAll();

    $statusMeta = [
        'diajukan'   => ['label' => 'Diajukan',   'color' => 'oklch(0.55 0.16 240)'],
        'diteruskan' => ['label' => 'Diteruskan', 'color' => 'oklch(0.50 0.16 280)'],
        'revisi'     => ['label' => 'Revisi',     'color' => 'oklch(0.65 0.16 75)'],
        'ditolak'    => ['label' => 'Ditolak',    'color' => 'oklch(0.55 0.18 25)'],
        'disetujui'  => ['label' => 'Disetujui',  'color' => 'oklch(0.62 0.16 145)'],
        'selesai'    => ['label' => 'Selesai',    'color' => 'oklch(0.45 0.018 255)'],
    ];

    $total = array_sum(array_column($rows, 'jumlah'));

    if ($total === 0) {
        return [];
    }

    $result = [];
    foreach ($rows as $row) {
        $meta = $statusMeta[$row['status']] ?? ['label' => ucfirst((string) $row['status']), 'color' => 'oklch(0.55 0.018 255)'];
        $count = (int) $row['jumlah'];
        $result[] = [
            'status' => $row['status'],
            'label' => $meta['label'],
            'color' => $meta['color'],
            'count' => $count,
            'percentage' => round(($count / $total) * 100, 1),
        ];
    }

    usort($result, static fn ($a, $b) => $b['count'] <=> $a['count']);
    return $result;
}

function dashboard_pegawai_pengambilan_chart(array $months, int $userId): array
{
    $pdo = db();
    $result = [];

    foreach ($months as $m) {
        $start = sprintf('%04d-%02d-01', $m['year'], $m['month']);
        $end = date('Y-m-t', strtotime($start));

        $stmt = $pdo->prepare('SELECT COALESCE(SUM(jumlah), 0) FROM tb_barang_keluar WHERE id_user = :uid AND tanggal_keluar BETWEEN :s AND :e');
        $stmt->execute(['uid' => $userId, 's' => $start, 'e' => $end]);
        $total = (int) $stmt->fetchColumn();

        $result[] = [
            'label' => $m['label'],
            'label_full' => $m['label_full'],
            'jumlah' => $total,
        ];
    }

    return $result;
}

function dashboard_pegawai_pengajuan_distribution(array $months, int $userId): array
{
    if (empty($months)) {
        return [];
    }

    $first = $months[0];
    $last = end($months);
    $start = sprintf('%04d-%02d-01 00:00:00', $first['year'], $first['month']);
    $end = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $last['year'], $last['month']))) . ' 23:59:59';

    $statement = db()->prepare('
        SELECT status, COUNT(*) AS jumlah
        FROM tb_pengajuan
        WHERE id_user = :uid AND created_at BETWEEN :s AND :e
        GROUP BY status
    ');
    $statement->execute(['uid' => $userId, 's' => $start, 'e' => $end]);
    $rows = $statement->fetchAll();

    $statusMeta = [
        'diajukan'   => ['label' => 'Diajukan',   'color' => 'oklch(0.55 0.16 240)'],
        'diteruskan' => ['label' => 'Diteruskan', 'color' => 'oklch(0.50 0.16 280)'],
        'revisi'     => ['label' => 'Revisi',     'color' => 'oklch(0.65 0.16 75)'],
        'ditolak'    => ['label' => 'Ditolak',    'color' => 'oklch(0.55 0.18 25)'],
        'disetujui'  => ['label' => 'Disetujui',  'color' => 'oklch(0.62 0.16 145)'],
        'selesai'    => ['label' => 'Selesai',    'color' => 'oklch(0.45 0.018 255)'],
    ];

    $total = array_sum(array_column($rows, 'jumlah'));
    if ($total === 0) {
        return [];
    }

    $result = [];
    foreach ($rows as $row) {
        $meta = $statusMeta[$row['status']] ?? ['label' => ucfirst((string) $row['status']), 'color' => 'oklch(0.55 0.018 255)'];
        $count = (int) $row['jumlah'];
        $result[] = [
            'status' => $row['status'],
            'label' => $meta['label'],
            'color' => $meta['color'],
            'count' => $count,
            'percentage' => round(($count / $total) * 100, 1),
        ];
    }

    usort($result, static fn ($a, $b) => $b['count'] <=> $a['count']);
    return $result;
}

function dashboard_pegawai_stats_by_period(array $months, int $userId): array
{
    $pdo = db();

    if (empty($months)) {
        return dashboard_stats('pegawai', $userId);
    }

    $first = $months[0];
    $last = end($months);
    $start = sprintf('%04d-%02d-01', $first['year'], $first['month']);
    $end = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $last['year'], $last['month'])));

    $pengajuanStmt = $pdo->prepare('SELECT COUNT(*) FROM tb_pengajuan WHERE id_user = :uid AND created_at BETWEEN :s AND :e');
    $pengajuanStmt->execute(['uid' => $userId, 's' => $start . ' 00:00:00', 'e' => $end . ' 23:59:59']);
    $totalPengajuan = (int) $pengajuanStmt->fetchColumn();

    $keluarStmt = $pdo->prepare('SELECT COALESCE(SUM(jumlah), 0) FROM tb_barang_keluar WHERE id_user = :uid AND tanggal_keluar BETWEEN :s AND :e');
    $keluarStmt->execute(['uid' => $userId, 's' => $start, 'e' => $end]);
    $totalKeluar = (int) $keluarStmt->fetchColumn();

    $barangTersedia = (int) $pdo->query('SELECT COUNT(*) FROM tb_barang WHERE status = "aktif"')->fetchColumn();

    return [
        ['label' => 'Pengajuan',     'value' => number_format($totalPengajuan, 0, ',', '.'), 'icon' => 'ti-file-plus'],
        ['label' => 'Pengambilan',   'value' => number_format($totalKeluar, 0, ',', '.'),    'icon' => 'ti-shopping-bag'],
        ['label' => 'Barang Tersedia','value' => number_format($barangTersedia, 0, ',', '.'), 'icon' => 'ti-package'],
    ];
}

function dashboard_bendahara_stats_by_period(array $months): array
{
    $pdo = db();

    if (empty($months)) {
        return dashboard_stats('bendahara', 0);
    }

    $first = $months[0];
    $last = end($months);
    $start = sprintf('%04d-%02d-01', $first['year'], $first['month']);
    $end = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $last['year'], $last['month'])));

    $masukStmt = $pdo->prepare('SELECT COUNT(*) FROM tb_pengajuan WHERE status = "diajukan" AND created_at BETWEEN :s AND :e');
    $masukStmt->execute(['s' => $start . ' 00:00:00', 'e' => $end . ' 23:59:59']);
    $pengajuanMasuk = (int) $masukStmt->fetchColumn();

    $diteruskanStmt = $pdo->prepare('SELECT COUNT(*) FROM tb_pengajuan WHERE status = "diteruskan" AND created_at BETWEEN :s AND :e');
    $diteruskanStmt->execute(['s' => $start . ' 00:00:00', 'e' => $end . ' 23:59:59']);
    $diteruskan = (int) $diteruskanStmt->fetchColumn();

    $suratStmt = $pdo->prepare('SELECT COUNT(*) FROM tb_surat WHERE tanggal_surat BETWEEN :s AND :e');
    $suratStmt->execute(['s' => $start, 'e' => $end]);
    $surat = (int) $suratStmt->fetchColumn();

    return [
        ['label' => 'Pengajuan Masuk',  'value' => number_format($pengajuanMasuk, 0, ',', '.'), 'icon' => 'ti-inbox'],
        ['label' => 'Diteruskan',       'value' => number_format($diteruskan, 0, ',', '.'),     'icon' => 'ti-send'],
        ['label' => 'Surat Terbit',     'value' => number_format($surat, 0, ',', '.'),          'icon' => 'ti-mail'],
    ];
}

function dashboard_kepala_stats_by_period(array $months): array
{
    $pdo = db();

    if (empty($months)) {
        return dashboard_stats('kepala_bagian', 0);
    }

    $first = $months[0];
    $last = end($months);
    $start = sprintf('%04d-%02d-01 00:00:00', $first['year'], $first['month']);
    $end = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $last['year'], $last['month']))) . ' 23:59:59';

    $menungguStmt = $pdo->prepare('SELECT COUNT(*) FROM tb_pengajuan WHERE status = "diteruskan" AND created_at BETWEEN :s AND :e');
    $menungguStmt->execute(['s' => $start, 'e' => $end]);
    $menunggu = (int) $menungguStmt->fetchColumn();

    $disetujuiStmt = $pdo->prepare('SELECT COUNT(*) FROM tb_pengajuan WHERE status = "disetujui" AND created_at BETWEEN :s AND :e');
    $disetujuiStmt->execute(['s' => $start, 'e' => $end]);
    $disetujui = (int) $disetujuiStmt->fetchColumn();

    $ditolakStmt = $pdo->prepare('SELECT COUNT(*) FROM tb_pengajuan WHERE status = "ditolak" AND created_at BETWEEN :s AND :e');
    $ditolakStmt->execute(['s' => $start, 'e' => $end]);
    $ditolak = (int) $ditolakStmt->fetchColumn();

    return [
        ['label' => 'Menunggu Keputusan', 'value' => number_format($menunggu, 0, ',', '.'),  'icon' => 'ti-file-check'],
        ['label' => 'Disetujui',          'value' => number_format($disetujui, 0, ',', '.'), 'icon' => 'ti-circle-check'],
        ['label' => 'Ditolak',            'value' => number_format($ditolak, 0, ',', '.'),   'icon' => 'ti-circle-x'],
    ];
}

function dashboard_kepala_pengajuan_chart(array $months): array
{
    $pdo = db();
    $result = [];

    foreach ($months as $m) {
        $start = sprintf('%04d-%02d-01 00:00:00', $m['year'], $m['month']);
        $end = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $m['year'], $m['month']))) . ' 23:59:59';

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM tb_pengajuan WHERE status IN ("diteruskan","disetujui","ditolak","revisi","selesai") AND created_at BETWEEN :s AND :e');
        $stmt->execute(['s' => $start, 'e' => $end]);
        $total = (int) $stmt->fetchColumn();

        $result[] = [
            'label' => $m['label'],
            'label_full' => $m['label_full'],
            'jumlah' => $total,
        ];
    }

    return $result;
}

function dashboard_admin_stats_by_period(array $months): array
{
    $pdo = db();

    if (empty($months)) {
        return dashboard_stats('admin', 0);
    }

    $first = $months[0];
    $last = end($months);
    $start = sprintf('%04d-%02d-01', $first['year'], $first['month']);
    $end = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $last['year'], $last['month'])));

    $masukStmt = $pdo->prepare('SELECT COALESCE(SUM(jumlah), 0) FROM tb_barang_masuk WHERE tanggal_masuk BETWEEN :s AND :e');
    $masukStmt->execute(['s' => $start, 'e' => $end]);
    $totalMasuk = (int) $masukStmt->fetchColumn();

    $keluarStmt = $pdo->prepare('SELECT COALESCE(SUM(jumlah), 0) FROM tb_barang_keluar WHERE tanggal_keluar BETWEEN :s AND :e');
    $keluarStmt->execute(['s' => $start, 'e' => $end]);
    $totalKeluar = (int) $keluarStmt->fetchColumn();

    $pengajuanStmt = $pdo->prepare('SELECT COUNT(*) FROM tb_pengajuan WHERE created_at BETWEEN :s AND :e');
    $pengajuanStmt->execute(['s' => $start . ' 00:00:00', 'e' => $end . ' 23:59:59']);
    $totalPengajuan = (int) $pengajuanStmt->fetchColumn();

    $lowStock = (int) $pdo->query('SELECT COUNT(*) FROM tb_barang WHERE stok <= stok_minimum AND status = "aktif"')->fetchColumn();

    return [
        ['label' => 'Barang Masuk',  'value' => number_format($totalMasuk, 0, ',', '.'),    'icon' => 'ti-arrow-down-to-arc'],
        ['label' => 'Barang Keluar', 'value' => number_format($totalKeluar, 0, ',', '.'),   'icon' => 'ti-arrow-up-from-arc'],
        ['label' => 'Pengajuan',     'value' => number_format($totalPengajuan, 0, ',', '.'),'icon' => 'ti-file-text'],
        ['label' => 'Stok Menipis',  'value' => number_format($lowStock, 0, ',', '.'),      'icon' => 'ti-alert-triangle'],
    ];
}

function format_indonesian_date(?string $datetime = null, bool $withDay = true): string
{
    $timestamp = $datetime ? strtotime($datetime) : time();

    $days = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
    ];

    $months = [
        'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
        'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
        'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
        'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember',
    ];

    $datePart = (int) date('j', $timestamp) . ' ' . $months[date('F', $timestamp)] . ' ' . date('Y', $timestamp);

    return $withDay ? ($days[date('l', $timestamp)] . ', ' . $datePart) : $datePart;
}

function greeting_for_hour(): string
{
    $hour = (int) date('G');

    if ($hour < 11) {
        return 'Selamat pagi';
    }

    if ($hour < 15) {
        return 'Selamat siang';
    }

    if ($hour < 18) {
        return 'Selamat sore';
    }

    return 'Selamat malam';
}
