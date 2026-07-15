<?php
$role = $role ?? 'siswa';
$active = $activePage ?? 'dashboard';
$pageTitle = $pageTitle ?? '';
$showSearch = $showSearch ?? false;
$backButton = $backButton ?? false;
$backUrl = $backUrl ?? '#';
?>

<header class="fixed top-0 right-0 w-full md:w-[calc(100%-280px)] h-16 z-40 bg-surface/70 backdrop-blur-md flex items-center justify-between px-gutter border-b border-outline/30 shadow-sm">
    <div class="flex items-center gap-4">
        <span class="md:hidden material-symbols-outlined text-primary cursor-pointer" onclick="ToggleEngine.sidebar('<?= $role === 'admin' ? 'adminSidebar' : 'mainSidebar' ?>', '<?= $role === 'admin' ? 'mobileOverlay' : 'studentOverlay' ?>')">menu</span>
<?php if ($backButton): ?>
        <a href="<?= $backUrl ?>" class="flex items-center gap-2 text-primary hover:underline">
            <span class="material-symbols-outlined">arrow_back</span>
            <span class="font-label-caps">Kembali ke Dashboard</span>
        </a>
<?php elseif ($role === 'admin'): ?>
        <button class="md:hidden material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors" onclick="ToggleEngine.sidebar('adminSidebar', 'mobileOverlay')">menu</button>
        <h2 class="font-headline-md text-headline-md font-bold text-on-surface hidden sm:block"><?= htmlspecialchars($pageTitle) ?></h2>
        <?php if ($showSearch): ?>
        <div class="relative hidden md:block w-48 lg:w-72 xl:w-96">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
            <input class="w-full bg-surface-container-high border-none rounded-full py-2 pl-10 pr-4 text-sm focus:ring-1 focus:ring-primary placeholder-on-surface-variant/50" placeholder="Search components, students..." type="text" />
        </div>
        <?php endif; ?>
<?php else: ?>
        <div class="hidden md:flex flex-col">
            <span class="font-headline-md text-headline-md font-bold text-primary leading-none" data-i18n="<?= $active ?>.topbar.title"><?= htmlspecialchars($pageTitle ?: 'SmartBank AI') ?></span>
            <span class="font-label-caps text-[10px] text-on-surface-variant tracking-widest uppercase" data-i18n="<?= $active ?>.topbar.subtitle">Virtual Laboratory Environment</span>
        </div>
        <h2 class="font-headline-md text-[18px] font-bold text-primary md:hidden">SmartBank AI</h2>
<?php endif; ?>
    </div>

    <div class="flex items-center gap-4">
<?php if ($role === 'admin'): ?>
        <div class="flex items-center gap-unit-lg">
            <div class="flex items-center gap-unit-md px-4 py-1.5 rounded-full bg-surface-container-high border border-outline-variant cursor-pointer hover:bg-surface-variant transition-all" onclick="window.openHelp()">
                <span class="material-symbols-outlined text-secondary text-sm">help_outline</span>
                <span class="font-label-caps text-label-caps text-on-surface">Bantuan</span>
            </div>
            <button class="relative text-on-surface-variant hover:text-primary transition-all">
                <span class="material-symbols-outlined">notifications</span>
                <span class="absolute top-0 right-0 w-2 h-2 bg-secondary rounded-full border-2 border-surface-container"></span>
            </button>
        </div>
<?php else: ?>
        <div class="hidden lg:flex items-center gap-3 bg-surface-container rounded-full px-4 py-1.5 border border-outline-variant/50">
            <span class="material-symbols-outlined text-tertiary text-sm">flag</span>
            <span class="font-label-caps text-label-caps text-tertiary" id="topbarSimCount">0 Simulasi</span>
        </div>
        <div class="flex items-center gap-2 bg-primary/10 text-primary px-3 py-1 rounded-full border border-primary/20">
            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
            <span class="font-label-caps text-label-caps" id="topbarXp">0 XP</span>
        </div>
        <div class="flex items-center gap-3">
            <button id="dashboardBellButton" class="relative inline-flex items-center justify-center p-2 rounded-full border border-outline text-on-surface-variant transition-all duration-200 hover:text-primary hover:border-primary" type="button" aria-expanded="false" aria-label="Toggle notifikasi">
                <span class="material-symbols-outlined">notifications</span>
                <span id="bellBadge" class="absolute -top-1 -right-1 hidden h-2.5 w-2.5 rounded-full bg-secondary shadow-lg shadow-secondary/30 transition-all duration-200"></span>
            </button>
            <div class="relative">
                <div role="button" tabindex="0" aria-expanded="false" data-toggle="dropdown" aria-controls="profileDropdown" class="h-8 w-8 rounded-full overflow-hidden border border-outline cursor-pointer">
                    <img id="headerAvatar" alt="Avatar" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDA-5TWWmXeGAVMqZrpKpF_XVjfswKLBB0mPESOtYrhe6q8ztfrPSUivmC8TudHeK41KVcCG5bqqBHNOJFdaNuDso5tTpfeYAwnqfzyr_t2LUonAiqyzzZ75MUmykLhOLHgUDH7Q_ha95v2sp2e5nI2O82_rbIXqJ4vz4V-n-QgggFGev7tOVlHu4MUrAUTEctt2-GCsY8JxZvIb42adldJRenlkku3oyFP3IVR_tWhVgRDHMgFIE49Sg" />
                </div>
                <div id="profileDropdown" class="toggle-dropdown absolute right-0 top-full mt-3 w-64 rounded-3xl border border-outline/30 bg-surface/95 p-4 shadow-xl backdrop-blur-xl">
                    <div class="flex flex-col gap-3">
                        <div class="bg-surface-container-high px-3 py-3 rounded-2xl border border-outline-variant/40">
                            <p class="text-[10px] uppercase text-on-surface-variant mb-1" data-i18n="<?= $active ?>.tooltip.username_label">Username</p>
                            <p class="font-semibold text-ivory-text" id="tooltipUsername">Siswa</p>
                        </div>
                        <div class="bg-surface-container-high px-3 py-3 rounded-2xl border border-outline-variant/40">
                            <p class="text-[10px] uppercase text-on-surface-variant mb-1" data-i18n="<?= $active ?>.tooltip.role_label">Akses</p>
                            <p class="font-semibold text-ivory-text" id="tooltipRole">Mahasiswa</p>
                        </div>
                        <div class="bg-surface-container-high px-3 py-3 rounded-2xl border border-outline-variant/40">
                            <p class="text-[10px] uppercase text-on-surface-variant mb-1" data-i18n="<?= $active ?>.tooltip.status_label">Status</p>
                            <p class="font-semibold text-ivory-text" id="tooltipStatus">Aktif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php endif; ?>
    </div>
</header>
<script>
// ── Header sync on every page ─────────────────────────────
(function() {
    // XP
    var xpEl = document.getElementById('topbarXp');
    if (xpEl) {
        var xp = parseInt(localStorage.getItem('lidm_xp') || '0', 10);
        var lvl = parseInt(localStorage.getItem('lidm_level') || '1', 10);
        xpEl.textContent = xp.toLocaleString() + ' XP';
        // Add level badge if > 1
        if (lvl > 1) xpEl.textContent += '  \u2022 Lv.' + lvl;
    }
    // Simulation count
    var simEl = document.getElementById('topbarSimCount');
    if (simEl) {
        try {
            var riwayat = JSON.parse(localStorage.getItem('lidm_simulasi_riwayat') || '[]');
            simEl.textContent = riwayat.length + ' Simulasi';
        } catch(e) {}
    }
    // Avatar
    var avatarEl = document.getElementById('headerAvatar');
    if (avatarEl) {
        var savedPhoto = localStorage.getItem('profilePhoto');
        if (savedPhoto) avatarEl.src = savedPhoto;
    }
    // Bell badge — show count of unread admin updates
    var bellBadge = document.getElementById('bellBadge');
    if (bellBadge) {
        try {
            var updates = JSON.parse(localStorage.getItem('adminDashboardUpdates') || '[]');
            if (updates.length > 0) {
                bellBadge.classList.remove('hidden');
                bellBadge.textContent = updates.length > 9 ? '9+' : updates.length;
                bellBadge.style.width = '';
                bellBadge.style.height = '';
                if (updates.length > 1) {
                    bellBadge.style.fontSize = '9px';
                    bellBadge.style.width = '16px';
                    bellBadge.style.height = '16px';
                    bellBadge.style.display = 'flex';
                    bellBadge.style.alignItems = 'center';
                    bellBadge.style.justifyContent = 'center';
                    bellBadge.style.color = '#fff';
                }
            }
        } catch(e) {}
    }
    // Tooltip username
    var tooltipEl = document.getElementById('tooltipUsername');
    if (tooltipEl) {
        var currentUser = localStorage.getItem('currentUser') || 'Siswa';
        tooltipEl.textContent = currentUser.trim() || 'Siswa';
    }
    var tooltipRole = document.getElementById('tooltipRole');
    if (tooltipRole) {
        var role = localStorage.getItem('userRole') || 'student';
        tooltipRole.textContent = role === 'admin' ? 'Administrator' : 'Mahasiswa';
    }
})();
</script>