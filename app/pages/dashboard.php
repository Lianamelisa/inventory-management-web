<?php

require_once __DIR__ . '/../bootstrap.php';

$user = require_login();
$GLOBALS['activeMenu'] = 'dashboard';
$title = 'Dashboard';
$pageTitle = 'Dashboard';
$flash = flash_get();

$nowYear = (int) date('Y');
$nowMonth = (int) date('n');
$endYear = max(2000, min(2100, (int) ($_GET['tahun'] ?? $nowYear)));
$endMonth = max(1, min(12, (int) ($_GET['bulan'] ?? $nowMonth)));

$months = dashboard_period_months($endYear, $endMonth, 6);

if ($user['level'] === 'admin') {
    $stats = dashboard_admin_stats_by_period($months);
    $movement = dashboard_movement_chart($months);
    $distribution = dashboard_pengajuan_distribution($months);
} elseif ($user['level'] === 'pegawai') {
    $stats = dashboard_pegawai_stats_by_period($months, (int) $user['id_user']);
    $movement = [];
    $distribution = dashboard_pegawai_pengajuan_distribution($months, (int) $user['id_user']);
    $pengambilanChart = dashboard_pegawai_pengambilan_chart($months, (int) $user['id_user']);
} elseif ($user['level'] === 'bendahara') {
    $stats = dashboard_bendahara_stats_by_period($months);
    $movement = dashboard_movement_chart($months);
    $distribution = dashboard_pengajuan_distribution($months);
} else {
    $stats = dashboard_kepala_stats_by_period($months);
    $movement = [];
    $distribution = dashboard_pengajuan_distribution($months);
    $kepalaChart = dashboard_kepala_pengajuan_chart($months);
}

$availableYears = [];
for ($y = $nowYear; $y >= $nowYear - 4; $y--) {
    $availableYears[] = $y;
}
$indonesianMonths = array_map(fn ($i) => indonesian_month_full($i), range(1, 12));

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <section class="dash-bar"
        x-data='{
            open: null,
            bulan: <?= $endMonth ?>,
            tahun: <?= $endYear ?>,
            months: <?= json_encode($indonesianMonths, JSON_UNESCAPED_UNICODE) ?>,
            years: <?= json_encode($availableYears) ?>,
            apply() { window.location.href = "?bulan=" + this.bulan + "&tahun=" + this.tahun; }
        }'
        @click.outside="open = null"
        @keydown.escape="open = null">

        <div class="dash-bar__left">
            <span class="dash-bar__greet"><?= e(greeting_for_hour()) ?>,</span>
            <h2 class="dash-bar__name"><?= e($user['nama_lengkap']) ?></h2>
        </div>

        <div class="dash-bar__filters">
            <span class="dash-bar__filters-label">Periode</span>

            <div class="dash-pop">
                <button type="button" class="dash-pop__trigger" @click="open = open === 'm' ? null : 'm'">
                    <span x-text="months[bulan - 1]"></span>
                    <i class="ti ti-chevron-down dash-pop__chev" :class="open === 'm' ? 'is-up' : ''"></i>
                </button>
                <div class="dash-pop__menu dash-pop__menu--m" x-show="open === 'm'" x-cloak x-transition.opacity.duration.120ms>
                    <template x-for="(name, idx) in months" :key="idx">
                        <button type="button" class="dash-pop__opt" :class="bulan === idx + 1 ? 'is-active' : ''"
                            @click="bulan = idx + 1; open = null; apply()">
                            <span x-text="name"></span>
                            <i class="ti ti-check dash-pop__check" x-show="bulan === idx + 1"></i>
                        </button>
                    </template>
                </div>
            </div>

            <div class="dash-pop">
                <button type="button" class="dash-pop__trigger" @click="open = open === 'y' ? null : 'y'">
                    <span x-text="tahun"></span>
                    <i class="ti ti-chevron-down dash-pop__chev" :class="open === 'y' ? 'is-up' : ''"></i>
                </button>
                <div class="dash-pop__menu" x-show="open === 'y'" x-cloak x-transition.opacity.duration.120ms>
                    <template x-for="y in years" :key="y">
                        <button type="button" class="dash-pop__opt" :class="tahun === y ? 'is-active' : ''"
                            @click="tahun = y; open = null; apply()">
                            <span x-text="y"></span>
                            <i class="ti ti-check dash-pop__check" x-show="tahun === y"></i>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <section class="dash-stats">
        <?php foreach ($stats as $i => $stat): ?>
            <article class="dash-stat">
                <div class="dash-stat__head">
                    <span class="dash-stat__index"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <i class="ti <?= e($stat['icon']) ?> dash-stat__icon"></i>
                </div>
                <div class="dash-stat__value"><?= e($stat['value']) ?></div>
                <div class="dash-stat__label"><?= e($stat['label']) ?></div>
            </article>
        <?php endforeach; ?>
    </section>

    <?php if ($user['level'] === 'admin'):
        $maxValue = 0;
        foreach ($movement as $m) {
            $maxValue = max($maxValue, (int) $m['masuk'], (int) $m['keluar']);
        }
        $maxValue = max($maxValue, 1);

        $totalMasuk = array_sum(array_column($movement, 'masuk'));
        $totalKeluar = array_sum(array_column($movement, 'keluar'));
        $totalPengajuan = array_sum(array_column($distribution, 'count'));
    ?>
        <section class="dash-row">
            <div class="dash-panel dash-panel--bars">
                <div class="dash-panel__head">
                    <div>
                        <span class="dash-panel__eyebrow">Pergerakan Stok</span>
                        <h3 class="dash-panel__title">Masuk &amp; Keluar</h3>
                    </div>
                    <div class="dash-chart-summary">
                        <span class="dash-chart-summary__item">
                            <span class="dash-chart-summary__dot is-in" aria-hidden="true"></span>
                            <span class="dash-chart-summary__label">Masuk</span>
                            <span class="dash-chart-summary__value"><?= number_format($totalMasuk, 0, ',', '.') ?></span>
                        </span>
                        <span class="dash-chart-summary__item">
                            <span class="dash-chart-summary__dot is-out" aria-hidden="true"></span>
                            <span class="dash-chart-summary__label">Keluar</span>
                            <span class="dash-chart-summary__value"><?= number_format($totalKeluar, 0, ',', '.') ?></span>
                        </span>
                    </div>
                </div>

                <?php if ($maxValue > 1): ?>
                    <div class="dash-bars" role="img" aria-label="Bar chart pergerakan stok 6 bulan">
                        <?php foreach ($movement as $row):
                            $masukH = (int) round(($row['masuk'] / $maxValue) * 100);
                            $keluarH = (int) round(($row['keluar'] / $maxValue) * 100);
                        ?>
                            <div class="dash-bars__col" title="<?= e($row['label_full']) ?>: masuk <?= (int) $row['masuk'] ?>, keluar <?= (int) $row['keluar'] ?>">
                                <div class="dash-bars__stack">
                                    <div class="dash-bars__bar dash-bars__bar--in" style="height: <?= max($row['masuk'] > 0 ? 4 : 0, $masukH) ?>%">
                                        <?php if ($row['masuk'] > 0): ?><span class="dash-bars__value"><?= (int) $row['masuk'] ?></span><?php endif; ?>
                                    </div>
                                    <div class="dash-bars__bar dash-bars__bar--out" style="height: <?= max($row['keluar'] > 0 ? 4 : 0, $keluarH) ?>%">
                                        <?php if ($row['keluar'] > 0): ?><span class="dash-bars__value"><?= (int) $row['keluar'] ?></span><?php endif; ?>
                                    </div>
                                </div>
                                <div class="dash-bars__label"><?= e($row['label']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="dash-empty">
                        <i class="ti ti-chart-bar dash-empty__icon"></i>
                        <p>Belum ada pergerakan stok.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="dash-panel dash-panel--donut">
                <div class="dash-panel__head">
                    <div>
                        <span class="dash-panel__eyebrow">Distribusi</span>
                        <h3 class="dash-panel__title">Status Pengajuan</h3>
                    </div>
                </div>

                <?php if ($totalPengajuan > 0): ?>
                    <div class="dash-donut-row">
                        <?php
                        $cx = 90; $cy = 90; $r = 70; $stroke = 22;
                        $circ = 2 * M_PI * $r;
                        $offset = 0;
                        ?>
                        <svg class="dash-donut" viewBox="0 0 180 180" role="img" aria-label="Donut status pengajuan">
                            <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none" stroke="oklch(0.94 0.008 255)" stroke-width="<?= $stroke ?>"></circle>
                            <?php foreach ($distribution as $slice):
                                $len = ($slice['count'] / $totalPengajuan) * $circ;
                                $dash = $len . ' ' . ($circ - $len);
                            ?>
                                <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none"
                                    stroke="<?= e($slice['color']) ?>" stroke-width="<?= $stroke ?>"
                                    stroke-dasharray="<?= e($dash) ?>" stroke-dashoffset="<?= -$offset ?>"
                                    transform="rotate(-90 <?= $cx ?> <?= $cy ?>)" stroke-linecap="butt">
                                    <title><?= e($slice['label']) ?>: <?= $slice['count'] ?> (<?= $slice['percentage'] ?>%)</title>
                                </circle>
                            <?php $offset += $len; endforeach; ?>
                            <text x="<?= $cx ?>" y="<?= $cy - 3 ?>" text-anchor="middle" class="dash-donut__total"><?= $totalPengajuan ?></text>
                            <text x="<?= $cx ?>" y="<?= $cy + 16 ?>" text-anchor="middle" class="dash-donut__caption">pengajuan</text>
                        </svg>

                        <ul class="dash-legend">
                            <?php foreach ($distribution as $slice): ?>
                                <li class="dash-legend__row">
                                    <span class="dash-legend__dot" style="background: <?= e($slice['color']) ?>"></span>
                                    <span class="dash-legend__label"><?= e($slice['label']) ?></span>
                                    <span class="dash-legend__value"><?= $slice['count'] ?></span>
                                    <span class="dash-legend__pct"><?= $slice['percentage'] ?>%</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="dash-empty">
                        <i class="ti ti-chart-pie dash-empty__icon"></i>
                        <p>Belum ada pengajuan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($user['level'] === 'pegawai'):
        $pengambilanMax = max(1, max(array_column($pengambilanChart ?? [], 'jumlah') ?: [0]));
        $totalPengambilan = array_sum(array_column($pengambilanChart ?? [], 'jumlah'));
        $totalPengajuanKar = array_sum(array_column($distribution, 'count'));
    ?>
        <section class="dash-row">
            <div class="dash-panel dash-panel--bars">
                <div class="dash-panel__head">
                    <div>
                        <span class="dash-panel__eyebrow">Pengambilan Saya</span>
                        <h3 class="dash-panel__title">6 Bulan Terakhir</h3>
                    </div>
                    <span class="app-meta">Total <?= number_format($totalPengambilan, 0, ',', '.') ?> item</span>
                </div>

                <?php if ($pengambilanMax > 1): ?>
                    <div class="dash-bars" role="img" aria-label="Bar chart pengambilan 6 bulan">
                        <?php foreach ($pengambilanChart as $row):
                            $h = (int) round(($row['jumlah'] / $pengambilanMax) * 100);
                        ?>
                            <div class="dash-bars__col" title="<?= e($row['label_full']) ?>: <?= (int) $row['jumlah'] ?> item">
                                <div class="dash-bars__stack">
                                    <div class="dash-bars__bar dash-bars__bar--in" style="height: <?= max($row['jumlah'] > 0 ? 4 : 0, $h) ?>%">
                                        <?php if ($row['jumlah'] > 0): ?><span class="dash-bars__value"><?= (int) $row['jumlah'] ?></span><?php endif; ?>
                                    </div>
                                </div>
                                <div class="dash-bars__label"><?= e($row['label']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="dash-empty">
                        <i class="ti ti-chart-bar dash-empty__icon"></i>
                        <p>Belum ada pengambilan.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="dash-panel dash-panel--donut">
                <div class="dash-panel__head">
                    <div>
                        <span class="dash-panel__eyebrow">Distribusi</span>
                        <h3 class="dash-panel__title">Status Pengajuan</h3>
                    </div>
                </div>

                <?php if ($totalPengajuanKar > 0): ?>
                    <div class="dash-donut-row">
                        <?php
                        $cx = 90; $cy = 90; $r = 70; $stroke = 22;
                        $circ = 2 * M_PI * $r;
                        $offset = 0;
                        ?>
                        <svg class="dash-donut" viewBox="0 0 180 180" role="img" aria-label="Donut status pengajuan">
                            <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none" stroke="oklch(0.94 0.008 255)" stroke-width="<?= $stroke ?>"></circle>
                            <?php foreach ($distribution as $slice):
                                $len = ($slice['count'] / $totalPengajuanKar) * $circ;
                                $dash = $len . ' ' . ($circ - $len);
                            ?>
                                <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none"
                                    stroke="<?= e($slice['color']) ?>" stroke-width="<?= $stroke ?>"
                                    stroke-dasharray="<?= e($dash) ?>" stroke-dashoffset="<?= -$offset ?>"
                                    transform="rotate(-90 <?= $cx ?> <?= $cy ?>)" stroke-linecap="butt">
                                    <title><?= e($slice['label']) ?>: <?= $slice['count'] ?> (<?= $slice['percentage'] ?>%)</title>
                                </circle>
                            <?php $offset += $len; endforeach; ?>
                            <text x="<?= $cx ?>" y="<?= $cy - 3 ?>" text-anchor="middle" class="dash-donut__total"><?= $totalPengajuanKar ?></text>
                            <text x="<?= $cx ?>" y="<?= $cy + 16 ?>" text-anchor="middle" class="dash-donut__caption">pengajuan</text>
                        </svg>

                        <ul class="dash-legend">
                            <?php foreach ($distribution as $slice): ?>
                                <li class="dash-legend__row">
                                    <span class="dash-legend__dot" style="background: <?= e($slice['color']) ?>"></span>
                                    <span class="dash-legend__label"><?= e($slice['label']) ?></span>
                                    <span class="dash-legend__value"><?= $slice['count'] ?></span>
                                    <span class="dash-legend__pct"><?= $slice['percentage'] ?>%</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="dash-empty">
                        <i class="ti ti-chart-pie dash-empty__icon"></i>
                        <p>Belum ada pengajuan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($user['level'] === 'bendahara'):
        $maxValue = 0;
        foreach ($movement as $m) {
            $maxValue = max($maxValue, (int) $m['masuk'], (int) $m['keluar']);
        }
        $maxValue = max($maxValue, 1);
        $totalMasukB = array_sum(array_column($movement, 'masuk'));
        $totalKeluarB = array_sum(array_column($movement, 'keluar'));
        $totalPengajuanB = array_sum(array_column($distribution, 'count'));
    ?>
        <section class="dash-row">
            <div class="dash-panel dash-panel--bars">
                <div class="dash-panel__head">
                    <div>
                        <span class="dash-panel__eyebrow">Pergerakan Stok</span>
                        <h3 class="dash-panel__title">Masuk &amp; Keluar</h3>
                    </div>
                    <div class="dash-chart-summary">
                        <span class="dash-chart-summary__item">
                            <span class="dash-chart-summary__dot is-in" aria-hidden="true"></span>
                            <span class="dash-chart-summary__label">Masuk</span>
                            <span class="dash-chart-summary__value"><?= number_format($totalMasukB, 0, ',', '.') ?></span>
                        </span>
                        <span class="dash-chart-summary__item">
                            <span class="dash-chart-summary__dot is-out" aria-hidden="true"></span>
                            <span class="dash-chart-summary__label">Keluar</span>
                            <span class="dash-chart-summary__value"><?= number_format($totalKeluarB, 0, ',', '.') ?></span>
                        </span>
                    </div>
                </div>

                <?php if ($maxValue > 1): ?>
                    <div class="dash-bars" role="img" aria-label="Bar chart pergerakan stok 6 bulan">
                        <?php foreach ($movement as $row):
                            $masukH = (int) round(($row['masuk'] / $maxValue) * 100);
                            $keluarH = (int) round(($row['keluar'] / $maxValue) * 100);
                        ?>
                            <div class="dash-bars__col" title="<?= e($row['label_full']) ?>: masuk <?= (int) $row['masuk'] ?>, keluar <?= (int) $row['keluar'] ?>">
                                <div class="dash-bars__stack">
                                    <div class="dash-bars__bar dash-bars__bar--in" style="height: <?= max($row['masuk'] > 0 ? 4 : 0, $masukH) ?>%">
                                        <?php if ($row['masuk'] > 0): ?><span class="dash-bars__value"><?= (int) $row['masuk'] ?></span><?php endif; ?>
                                    </div>
                                    <div class="dash-bars__bar dash-bars__bar--out" style="height: <?= max($row['keluar'] > 0 ? 4 : 0, $keluarH) ?>%">
                                        <?php if ($row['keluar'] > 0): ?><span class="dash-bars__value"><?= (int) $row['keluar'] ?></span><?php endif; ?>
                                    </div>
                                </div>
                                <div class="dash-bars__label"><?= e($row['label']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="dash-empty">
                        <i class="ti ti-chart-bar dash-empty__icon"></i>
                        <p>Belum ada pergerakan stok.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="dash-panel dash-panel--donut">
                <div class="dash-panel__head">
                    <div>
                        <span class="dash-panel__eyebrow">Distribusi</span>
                        <h3 class="dash-panel__title">Status Pengajuan</h3>
                    </div>
                </div>

                <?php if ($totalPengajuanB > 0): ?>
                    <div class="dash-donut-row">
                        <?php
                        $cx = 90; $cy = 90; $r = 70; $stroke = 22;
                        $circ = 2 * M_PI * $r;
                        $offset = 0;
                        ?>
                        <svg class="dash-donut" viewBox="0 0 180 180" role="img" aria-label="Donut status pengajuan">
                            <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none" stroke="oklch(0.94 0.008 255)" stroke-width="<?= $stroke ?>"></circle>
                            <?php foreach ($distribution as $slice):
                                $len = ($slice['count'] / $totalPengajuanB) * $circ;
                                $dash = $len . ' ' . ($circ - $len);
                            ?>
                                <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none"
                                    stroke="<?= e($slice['color']) ?>" stroke-width="<?= $stroke ?>"
                                    stroke-dasharray="<?= e($dash) ?>" stroke-dashoffset="<?= -$offset ?>"
                                    transform="rotate(-90 <?= $cx ?> <?= $cy ?>)" stroke-linecap="butt">
                                    <title><?= e($slice['label']) ?>: <?= $slice['count'] ?> (<?= $slice['percentage'] ?>%)</title>
                                </circle>
                            <?php $offset += $len; endforeach; ?>
                            <text x="<?= $cx ?>" y="<?= $cy - 3 ?>" text-anchor="middle" class="dash-donut__total"><?= $totalPengajuanB ?></text>
                            <text x="<?= $cx ?>" y="<?= $cy + 16 ?>" text-anchor="middle" class="dash-donut__caption">pengajuan</text>
                        </svg>

                        <ul class="dash-legend">
                            <?php foreach ($distribution as $slice): ?>
                                <li class="dash-legend__row">
                                    <span class="dash-legend__dot" style="background: <?= e($slice['color']) ?>"></span>
                                    <span class="dash-legend__label"><?= e($slice['label']) ?></span>
                                    <span class="dash-legend__value"><?= $slice['count'] ?></span>
                                    <span class="dash-legend__pct"><?= $slice['percentage'] ?>%</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="dash-empty">
                        <i class="ti ti-chart-pie dash-empty__icon"></i>
                        <p>Belum ada pengajuan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($user['level'] === 'kepala_bagian'):
        $totalPengajuanK = array_sum(array_column($distribution, 'count'));
        $kepalaMax = max(1, max(array_column($kepalaChart ?? [], 'jumlah') ?: [0]));
        $kepalaTotalChart = array_sum(array_column($kepalaChart ?? [], 'jumlah'));
    ?>
        <section class="dash-row">
            <div class="dash-panel dash-panel--bars">
                <div class="dash-panel__head">
                    <div>
                        <span class="dash-panel__eyebrow">Pengajuan Masuk</span>
                        <h3 class="dash-panel__title">6 Bulan Terakhir</h3>
                    </div>
                    <span class="app-meta">Total <?= number_format($kepalaTotalChart, 0, ',', '.') ?> pengajuan</span>
                </div>

                <?php if ($kepalaMax > 1): ?>
                    <div class="dash-bars" role="img" aria-label="Bar chart pengajuan 6 bulan">
                        <?php foreach ($kepalaChart as $row):
                            $h = (int) round(($row['jumlah'] / $kepalaMax) * 100);
                        ?>
                            <div class="dash-bars__col" title="<?= e($row['label_full']) ?>: <?= (int) $row['jumlah'] ?> pengajuan">
                                <div class="dash-bars__stack">
                                    <div class="dash-bars__bar dash-bars__bar--in" style="height: <?= max($row['jumlah'] > 0 ? 4 : 0, $h) ?>%">
                                        <?php if ($row['jumlah'] > 0): ?><span class="dash-bars__value"><?= (int) $row['jumlah'] ?></span><?php endif; ?>
                                    </div>
                                </div>
                                <div class="dash-bars__label"><?= e($row['label']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="dash-empty">
                        <i class="ti ti-chart-bar dash-empty__icon"></i>
                        <p>Belum ada pengajuan.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="dash-panel dash-panel--donut">
                <div class="dash-panel__head">
                    <div>
                        <span class="dash-panel__eyebrow">Distribusi</span>
                        <h3 class="dash-panel__title">Status Pengajuan</h3>
                    </div>
                </div>

                <?php if ($totalPengajuanK > 0): ?>
                    <div class="dash-donut-row">
                        <?php
                        $cx = 90; $cy = 90; $r = 70; $stroke = 22;
                        $circ = 2 * M_PI * $r;
                        $offset = 0;
                        ?>
                        <svg class="dash-donut" viewBox="0 0 180 180" role="img" aria-label="Donut status pengajuan">
                            <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none" stroke="oklch(0.94 0.008 255)" stroke-width="<?= $stroke ?>"></circle>
                            <?php foreach ($distribution as $slice):
                                $len = ($slice['count'] / $totalPengajuanK) * $circ;
                                $dash = $len . ' ' . ($circ - $len);
                            ?>
                                <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>" fill="none"
                                    stroke="<?= e($slice['color']) ?>" stroke-width="<?= $stroke ?>"
                                    stroke-dasharray="<?= e($dash) ?>" stroke-dashoffset="<?= -$offset ?>"
                                    transform="rotate(-90 <?= $cx ?> <?= $cy ?>)" stroke-linecap="butt">
                                    <title><?= e($slice['label']) ?>: <?= $slice['count'] ?> (<?= $slice['percentage'] ?>%)</title>
                                </circle>
                            <?php $offset += $len; endforeach; ?>
                            <text x="<?= $cx ?>" y="<?= $cy - 3 ?>" text-anchor="middle" class="dash-donut__total"><?= $totalPengajuanK ?></text>
                            <text x="<?= $cx ?>" y="<?= $cy + 16 ?>" text-anchor="middle" class="dash-donut__caption">pengajuan</text>
                        </svg>

                        <ul class="dash-legend">
                            <?php foreach ($distribution as $slice): ?>
                                <li class="dash-legend__row">
                                    <span class="dash-legend__dot" style="background: <?= e($slice['color']) ?>"></span>
                                    <span class="dash-legend__label"><?= e($slice['label']) ?></span>
                                    <span class="dash-legend__value"><?= $slice['count'] ?></span>
                                    <span class="dash-legend__pct"><?= $slice['percentage'] ?>%</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="dash-empty">
                        <i class="ti ti-chart-pie dash-empty__icon"></i>
                        <p>Belum ada pengajuan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
