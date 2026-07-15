<?php
$role = $role ?? 'siswa';
$active = $activePage ?? 'dashboard';
$showFab = $showFab ?? false;

$items = [];
if ($role === 'admin') {
    $items = [
        ['id' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'href' => '../Dashboard_Siswa/Dashboard_admin.php'],
        ['id' => 'simulasi', 'label' => 'Simulasi', 'icon' => 'psychology', 'href' => '../Simulasi/Simulasi_Admin.php'],
        ['id' => 'kompetensi', 'label' => 'Kompetensi', 'icon' => 'military_tech', 'href' => '../Pusat_Kompetensi/Pusat_Kompetensi_Admin.php'],
        ['id' => 'riwayat', 'label' => 'Riwayat', 'icon' => 'history', 'href' => '../Riwayat/Riwayat_Admin.php'],
        ['id' => 'setelan', 'label' => 'Setelan', 'icon' => 'settings', 'href' => '../Setting/Setting_Admin.php'],
    ];
} else {
    $items = [
        ['id' => 'dashboard', 'label' => 'Home', 'icon' => 'home', 'href' => '../Dashboard_Siswa/Dashboard_siswa.php', 'i18n' => 'bottomnav.home'],
        ['id' => 'simulasi', 'label' => 'Simulasi', 'icon' => 'psychology', 'href' => '../Simulasi/Pilih_Role.php', 'i18n' => 'bottomnav.simulasi'],
        ['id' => 'kompetensi', 'label' => 'Skill', 'icon' => 'military_tech', 'href' => '../Pusat_Kompetensi/Pusat_Kompetensi_Siswa.php', 'i18n' => 'bottomnav.skill'],
        ['id' => 'riwayat', 'label' => 'Riwayat', 'icon' => 'history', 'href' => '../Riwayat/Riwayat_Siswa.php', 'i18n' => 'bottomnav.riwayat'],
        ['id' => 'setelan', 'label' => 'Setelan', 'icon' => 'settings', 'href' => '../Setting/Setting_Siswa.php', 'i18n' => 'bottomnav.setelan'],
    ];
}

function activeClass($id, $active) {
    return $id === $active ? 'text-primary' : 'text-on-surface-variant';
}
?>

<nav class="md:hidden fixed bottom-0 left-0 w-full bg-surface border-t border-outline flex justify-around items-center h-16 px-2 z-50">
<?php foreach ($items as $i => $item):
    $isActive = $item['id'] === $active;
    $fill = $isActive ? "style=\"font-variation-settings: 'FILL' 1;\"" : '';
    $i18nAttr = isset($item['i18n']) ? " data-i18n=\"{$active}.{$item['i18n']}\"" : '';
    $aClass = $isActive ? 'text-primary' : 'text-on-surface-variant';
?>
    <a href="<?= $item['href'] ?>" class="flex flex-col items-center gap-0.5 <?= $aClass ?> transition-colors">
        <span class="material-symbols-outlined text-sm" <?= $fill ?>><?= $item['icon'] ?></span>
        <span class="text-[10px] font-label-caps"<?= $i18nAttr ?>><?= $item['label'] ?></span>
    </a>
<?php endforeach; ?>
<?php if ($showFab): ?>
    <a href="../Simulasi/Pilih_Role.php" class="absolute -top-5 left-1/2 -translate-x-1/2 w-12 h-12 bg-primary text-on-primary rounded-full flex items-center justify-center shadow-lg shadow-primary/30">
        <span class="material-symbols-outlined">play_arrow</span>
    </a>
<?php endif; ?>
</nav>