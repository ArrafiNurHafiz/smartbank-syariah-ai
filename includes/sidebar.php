<?php
$role = $role ?? 'siswa';
$active = $activePage ?? 'dashboard';
$subPageMode = $subPageMode ?? false;
$subPageTitle = $subPageTitle ?? '';
$subPageIcon = $subPageIcon ?? '';
$navItems = [];

if ($subPageMode) {
    $navItems = [
        ['id' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'href' => 'Dashboard_siswa.php', 'i18n' => ''],
        ['id' => 'umkm', 'label' => 'Nasabah UMKM', 'icon' => 'inventory_2', 'href' => 'Nasabah_UMKM.php', 'i18n' => ''],
        ['id' => 'haji', 'label' => 'Nasabah Haji', 'icon' => 'flight_takeoff', 'href' => 'Nasabah_Haji.php', 'i18n' => ''],
        ['id' => 'kpr', 'label' => 'Nasabah KPR', 'icon' => 'home_work', 'href' => 'Nasabah_KPR.php', 'i18n' => ''],
        ['id' => 'fraud', 'label' => 'Deteksi Fraud', 'icon' => 'security', 'href' => 'Deteksi_Fraud.php', 'i18n' => ''],
    ];
} elseif ($role === 'admin') {
    $navItems = [
        ['id' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'href' => '../Dashboard_Siswa/Dashboard_admin.php', 'i18n' => ''],
        ['id' => 'simulasi', 'label' => 'Simulasi', 'icon' => 'psychology', 'href' => '../Simulasi/Simulasi_Admin.php', 'i18n' => ''],
        ['id' => 'kompetensi', 'label' => 'Kompetensi', 'icon' => 'military_tech', 'href' => '../Pusat_Kompetensi/Pusat_Kompetensi_Admin.php', 'i18n' => ''],
        ['id' => 'riwayat', 'label' => 'Riwayat', 'icon' => 'history', 'href' => '../Riwayat/Riwayat_Admin.php', 'i18n' => ''],
        ['id' => 'setelan', 'label' => 'Setelan', 'icon' => 'settings', 'href' => '../Setting/Setting_Admin.php', 'i18n' => ''],
    ];
} else {
    $navItems = [
        ['id' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'href' => '../Dashboard_Siswa/Dashboard_siswa.php', 'i18n' => 'dashboard.sidebar.dashboard'],
        ['id' => 'simulasi', 'label' => 'Simulasi', 'icon' => 'psychology', 'href' => '../Simulasi/Pilih_Role.php', 'i18n' => 'dashboard.sidebar.simulasi'],
        ['id' => 'kompetensi', 'label' => 'Kompetensi', 'icon' => 'military_tech', 'href' => '../Pusat_Kompetensi/Pusat_Kompetensi_Siswa.php', 'i18n' => 'dashboard.sidebar.kompetensi'],
        ['id' => 'riwayat', 'label' => 'Riwayat', 'icon' => 'history', 'href' => '../Riwayat/Riwayat_Siswa.php', 'i18n' => 'dashboard.sidebar.riwayat'],
        ['id' => 'setelan', 'label' => 'Setelan', 'icon' => 'settings', 'href' => '../Setting/Setting_Siswa.php', 'i18n' => 'dashboard.sidebar.setelan'],
    ];
}

function isActiveClass($itemId, $activeId) {
    return $itemId === $activeId ? 'active' : '';
}
function isActiveFill($itemId, $activeId) {
    return $itemId === $activeId ? "style=\"font-variation-settings: 'FILL' 1;\"" : '';
}
?>

<aside id="<?= $role === 'admin' ? 'adminSidebar' : 'mainSidebar' ?>" class="hidden md:flex flex-col w-[280px] h-screen fixed left-0 top-0 bg-surface border-r border-outline z-50 toggle-slide md:!transform-none md:!opacity-100" style="box-shadow: 0 0 0 1px rgba(0,0,0,0.02);">
    <div class="p-8">
<?php if ($subPageMode): ?>
        <h2 class="font-headline-md text-headline-md font-bold text-primary tracking-tight">SmartBank AI</h2>
        <p class="text-on-surface-variant text-sm mt-1">Menu <?= htmlspecialchars($subPageTitle) ?></p>
<?php elseif ($role === 'admin'): ?>
        <h2 class="font-headline-md text-headline-md text-primary font-bold tracking-tight">Sharia Bank Lab</h2>
        <p class="text-on-surface-variant text-sm mt-1">MANAGEMENT PORTAL</p>
<?php else: ?>
        <div class="flex flex-col items-center text-center mb-4">
            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-primary to-sharia-green-deep flex items-center justify-center mb-4 shadow-lg shadow-primary/10">
                <span class="material-symbols-outlined text-4xl text-on-primary">account_balance</span>
            </div>
            <h2 class="font-headline-md text-headline-md font-bold text-primary tracking-tight" data-i18n="<?= $active ?>.sidebar.brand">SmartBank AI</h2>
            <p class="text-on-surface-variant text-sm mt-1" data-i18n="<?= $active ?>.sidebar.subtitle">Virtual Laboratory</p>
        </div>
<?php endif; ?>
    </div>

    <nav class="flex-1 px-4 space-y-1">
<?php foreach ($navItems as $item):
    $isActive = $item['id'] === $active;
    $activeClass = isActiveClass($item['id'], $active);
    $fillAttr = isActiveFill($item['id'], $active);
    $i18nAttr = $item['i18n'] ? " data-i18n=\"{$item['i18n']}\"" : '';
?>
        <a class="sidebar-link <?= $activeClass ?>" href="<?= $item['href'] ?>">
            <span class="material-symbols-outlined" <?= $fillAttr ?>><?= $item['icon'] ?></span>
            <span class="font-body-md"<?= $i18nAttr ?>><?= $item['label'] ?></span>
        </a>
<?php endforeach; ?>
    </nav>

<?php if ($subPageMode): ?>
    <!-- no CTA, no help/logout for sub-pages -->
<?php elseif ($role === 'admin'): ?>
    <div class="mt-auto pt-unit-lg border-t border-outline-variant/30 px-unit-lg pb-unit-lg space-y-unit-md">
<?php if (isset($showHelp) && $showHelp): ?>
        <a class="flex items-center gap-unit-md px-unit-lg py-unit-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/50 transition-colors duration-200 cursor-pointer" onclick="window.openAdminHelp()">
            <span class="material-symbols-outlined">help</span>
            <span class="font-body-md text-body-md">Bantuan</span>
        </a>
<?php endif; ?>
<?php if (isset($showAdminProfile) && $showAdminProfile): ?>
        <div class="flex items-center gap-unit-md">
            <div class="w-10 h-10 rounded-full bg-surface-container-highest overflow-hidden">
                <img class="w-full h-full object-cover" alt="Admin" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC151_hTwwCnUk3BNZs0Bc_M8LPKReW4I0DNV9xmmvxwku5aGKdvwd2wJWbM5mYvGsd6rcjK1szlgt3XjaBmyCVN3_WJJzHiJISIi7Jr1uVh52xlI3rUDvOQzmUWrM8o1fbFpeNcQ2qAZyDMyqTnItt-xlIb4p-Mngry4ruKN_r9zPqT6kBSe3NQn0o135BHHKG1Ak6yB0pteOP6JikanmfY-OSXJlG94yqfX1nM6PBN-rChTlHTNZXtHhx64Q__XKbhlJi3Y96kj9UG" />
            </div>
            <div>
                <p class="font-label-caps text-label-caps text-on-surface">Zaid Ahmed</p>
                <p class="text-[10px] text-on-surface-variant">Lead Registrar</p>
            </div>
        </div>
<?php endif; ?>
    </div>
<?php else: ?>
    <div class="p-5 border-t border-outline mt-auto">
        <button onclick="window.location.href='../Simulasi/Pilih_Role.php'" class="w-full bg-primary text-on-primary py-3 rounded-xl font-bold hover:brightness-110 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer shadow-sm">
            <span class="material-symbols-outlined text-[20px]">play_arrow</span>
            <span data-i18n="<?= $active ?>.sidebar.mulai">Mulai Simulasi</span>
        </button>
        <div class="mt-4 space-y-1">
            <a class="flex items-center gap-4 text-on-surface-variant hover:text-ivory-text px-2 py-2 text-sm transition-colors cursor-pointer" onclick="window.openHelp()">
                <span class="material-symbols-outlined text-sm">help</span>
                <span data-i18n="<?= $active ?>.sidebar.bantuan">Bantuan</span>
            </a>
        </div>
    </div>
<?php endif; ?>
</aside>
<div id="<?= $role === 'admin' ? 'mobileOverlay' : 'studentOverlay' ?>" class="fixed inset-0 bg-overlay/60 z-40 hidden md:hidden toggle-overlay"></div>