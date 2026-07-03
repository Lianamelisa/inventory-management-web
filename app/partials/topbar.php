<header class="app-topbar">
    <div class="app-topbar__inner">
        <div class="app-topbar__title">
            <span class="app-topbar__crumb"><?= e(role_label($user['level'])) ?></span>
            <h1 class="app-topbar__page"><?= e($pageTitle ?? 'Dashboard') ?></h1>
        </div>
        <div class="app-topbar__meta">
            <i class="ti ti-calendar-event app-topbar__meta-icon"></i>
            <span><?= e(format_indonesian_date()) ?></span>
        </div>
    </div>
</header>
