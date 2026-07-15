<?php
$activePage = 'riwayat';
$pageTitle = 'Manajemen Riwayat & Evaluasi';
$role = 'admin';
$showSearch = false;
$showAdminProfile = true;
$showHelp = false;
$i18n = false;
$helpMenu = true;
?>
<!DOCTYPE html>
<html lang="en">
<script>(function(){var t=localStorage.getItem('appTheme');document.documentElement.classList.toggle('dark',t!=='light')})()</script>
<head>
<?php include '../includes/config.php'; ?>
<style>
.sharia-glow-primary { box-shadow: 0 0 20px rgba(var(--primary), 0.08); }
.sharia-glow-secondary { box-shadow: 0 0 20px rgba(255, 183, 135, 0.08); }
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgb(var(--border)); border-radius: 10px; }
tr.selected { background: rgba(var(--primary), 0.08); }
</style>
</head>
<body class="bg-background text-on-background font-body-md overflow-x-hidden selection:bg-primary/30">
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
<main class="md:ml-[280px] pt-16 min-h-screen px-4 md:px-margin-desktop py-margin-desktop pb-20 md:pb-margin-desktop">
    <div class="flex justify-between items-end mb-margin-desktop">
        <div>
            <nav class="flex items-center gap-2 text-on-surface-variant text-xs mb-2">
                <span>Manajemen Riwayat</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-primary">Evaluasi &amp; Audit</span>
            </nav>
            <h2 class="font-headline-lg text-[28px] md:text-headline-lg">Manajemen Riwayat &amp; Evaluasi</h2>
            <p class="text-on-surface-variant max-w-2xl">Data riil dari hasil simulasi siswa. Kelola, filter, audit, dan override skor evaluasi.</p>
        </div>
        <div class="flex gap-2 md:gap-3">
            <button id="btnExportCsv" class="px-3 md:px-6 py-2.5 rounded-lg border border-outline-variant text-xs md:text-sm font-semibold hover:bg-surface-container-high transition-all flex items-center gap-1 md:gap-2">
                <span class="material-symbols-outlined text-sm md:text-base">file_download</span>
                <span class="hidden sm:inline">Ekspor CSV</span>
            </button>
            <button class="px-3 md:px-6 py-2.5 rounded-lg bg-primary text-on-primary text-xs md:text-sm font-bold hover:shadow-[0_0_15px_rgba(142,213,185,0.4)] transition-all flex items-center gap-1 md:gap-2" id="btn-add-tip">
                <span class="material-symbols-outlined text-sm md:text-base">add_circle</span>
                <span class="hidden sm:inline">Tambah Tips Baru</span>
            </button>
        </div>
    </div>
    <div class="grid grid-cols-12 gap-gutter">
        <!-- Left Sidebar: Tips Library -->
        <section class="col-span-12 lg:col-span-4 flex flex-col gap-gutter">
            <div class="glass-card rounded-xl p-unit-lg sharia-glow-primary flex flex-col h-full">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold flex items-center gap-2"><span class="material-symbols-outlined text-secondary">verified_user</span>Library Tips Global</h3>
                    <span class="bg-secondary/20 text-secondary px-2 py-0.5 rounded text-[10px] font-bold uppercase">Admin CRUD</span>
                </div>
                <div class="space-y-4 overflow-y-auto max-h-[400px] pr-2 custom-scrollbar" id="tipsListContainer">
                    <div class="text-sm text-on-surface-variant italic text-center py-4">Memuat tips...</div>
                </div>
                <button id="btnManageTips" class="mt-6 w-full py-2.5 rounded-lg border border-outline-variant text-xs font-bold hover:bg-surface-variant/30 transition-all uppercase tracking-widest text-on-surface-variant">Kelola Seluruh Library</button>
            </div>
            <div class="glass-card rounded-xl p-unit-lg flex flex-col gap-4 border-l-4 border-warning-amber">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold text-on-surface-variant uppercase tracking-tighter">Ringkasan Riwayat</p>
                    <div class="flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                        <span class="text-[10px] text-primary font-bold">LIVE</span>
                    </div>
                </div>
                <div id="riwayatSummary" class="space-y-2 text-sm text-on-surface-variant">
                    <div class="flex justify-between"><span>Total Simulasi</span><span class="font-bold text-primary" id="summaryTotal">0</span></div>
                    <div class="flex justify-between"><span>Skor Rata-rata</span><span class="font-bold text-secondary" id="summaryAvg">0%</span></div>
                    <div class="flex justify-between"><span>✅ Berhasil</span><span class="font-bold text-primary" id="summarySuccess">0</span></div>
                    <div class="flex justify-between"><span>⚠️ Perlu Perbaikan</span><span class="font-bold text-error" id="summaryFailed">0</span></div>
                    <div class="flex justify-between border-t border-outline-variant/30 pt-2 mt-2">
                        <span>CS / Teller / AO</span>
                        <span class="font-bold" id="summaryRoles">0 / 0 / 0</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- Main: Real Simulation Log -->
        <section class="col-span-12 lg:col-span-8">
            <div class="bg-charcoal-surface border border-outline-variant rounded-xl overflow-hidden shadow-2xl">
                <div class="p-unit-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-surface-container-low border-b border-outline-variant">
                    <h3 class="font-bold flex items-center gap-2 flex-shrink-0">
                        <span class="material-symbols-outlined text-primary">analytics</span>
                        Log Simulasi Siswa
                        <span class="text-[10px] font-normal text-on-surface-variant" id="logCount">(0)</span>
                    </h3>
                    <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                        <select id="filterRole" class="bg-surface-container-highest border border-outline-variant text-xs rounded-lg px-3 py-1.5 focus:ring-1 focus:ring-primary" onchange="loadRiwayat()">
                            <option value="">Role: Semua</option>
                            <option value="cs">CS</option>
                            <option value="teller">Teller</option>
                            <option value="ao">AO</option>
                        </select>
                        <select id="filterStatus" class="bg-surface-container-highest border border-outline-variant text-xs rounded-lg px-3 py-1.5 focus:ring-1 focus:ring-primary" onchange="loadRiwayat()">
                            <option value="">Status: Semua</option>
                            <option value="Berhasil">✅ Berhasil</option>
                            <option value="Perlu Perbaikan">⚠️ Perlu Perbaikan</option>
                        </select>
                        <input id="searchInput" type="text" placeholder="Cari skenario/feedback..." class="bg-surface-container-highest border border-outline-variant text-xs rounded-lg px-3 py-1.5 focus:ring-1 focus:ring-primary w-full md:w-48" oninput="loadRiwayat()" />
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low/50 text-on-surface-variant text-xs font-label-caps border-b border-outline-variant">
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">Role</th>
                                <th class="px-4 py-3">Skenario</th>
                                <th class="px-4 py-3">Skor</th>
                                <th class="px-4 py-3">XP</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3 text-right">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/30" id="riwayatTableBody">
                            <tr><td class="px-4 py-8 text-center text-on-surface-variant text-sm italic" colspan="8">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-3 flex justify-between items-center border-t border-outline-variant/30">
                    <span class="text-[11px] text-on-surface-variant" id="tableFooter">Menampilkan 0 entri</span>
                    <div class="flex gap-1">
                        <button id="prevPage" class="px-3 py-1 rounded text-xs bg-surface-container-high hover:bg-primary/20 hover:text-primary transition-all disabled:opacity-30" onclick="changePage(-1)" disabled>←</button>
                        <span class="px-3 py-1 text-xs text-on-surface-variant" id="pageInfo">1/1</span>
                        <button id="nextPage" class="px-3 py-1 rounded text-xs bg-surface-container-high hover:bg-primary/20 hover:text-primary transition-all disabled:opacity-30" onclick="changePage(1)" disabled>→</button>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Detail & Override Panel -->
    <section class="mt-margin-desktop grid grid-cols-12 gap-gutter closed" id="evaluation-panel" style="max-height:0;opacity:0;overflow:hidden">
        <div class="col-span-12">
            <div class="bg-charcoal-surface border-t-4 border-secondary rounded-xl p-unit-lg shadow-2xl relative">
                <button class="absolute top-4 right-4 text-on-surface-variant hover:text-error transition-colors" onclick="hideDetails()"><span class="material-symbols-outlined">close</span></button>
                <div class="flex flex-col xl:flex-row gap-margin-desktop">
                    <div class="w-full xl:w-1/3 bg-surface-container-high/50 rounded-xl p-unit-md border border-outline-variant backdrop-blur-sm">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-lg bg-sharia-green-deep flex items-center justify-center text-primary"><span class="material-symbols-outlined text-3xl">psychology</span></div>
                            <div>
                                <p class="text-xs text-on-surface-variant">AI Core Log Analysis</p>
                                <p class="font-bold text-ivory-text" id="detailTitle">Pilih entry untuk melihat detail</p>
                            </div>
                        </div>
                        <div class="space-y-3 text-sm" id="detailSummary">
                            <p class="text-on-surface-variant italic">Belum ada entry dipilih.</p>
                        </div>
                    </div>
                    <div class="flex-grow">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h4 class="text-xl font-bold">Evaluation Metric Management</h4>
                                <p class="text-sm text-on-surface-variant">Edit nilai akhir dan feedback yang akan tampil di Dashboard Siswa.</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <p class="text-[10px] text-on-surface-variant uppercase">AI Original Score</p>
                                    <p class="text-2xl font-black" id="detailOriginalScore">--</p>
                                </div>
                                <span class="material-symbols-outlined text-on-surface-variant">arrow_forward</span>
                                <div class="text-right">
                                    <p class="text-[10px] text-primary uppercase font-bold">Override Score</p>
                                    <input id="overrideScoreInput" class="w-16 bg-surface-container-highest border-primary/50 text-center text-xl font-black rounded-lg focus:ring-primary" type="number" min="0" max="100" placeholder="--" />
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-unit-md mb-6">
                            <div class="p-4 bg-surface-container rounded-xl">
                                <label class="block text-[10px] font-label-caps text-primary mb-2 uppercase">Komentar Evaluator (Public to Student)</label>
                                <textarea id="overrideComment" class="w-full bg-surface-container-low border-outline-variant rounded-lg p-3 text-sm h-32 placeholder:text-on-surface-variant" placeholder="Tulis feedback resmi untuk siswa..."></textarea>
                            </div>
                            <div class="p-4 bg-surface-container rounded-xl">
                                <label class="block text-[10px] font-label-caps text-on-surface-variant mb-2 uppercase">Catatan Audit Internal (Private)</label>
                                <textarea id="overrideNote" class="w-full bg-surface-container-low border-outline-variant rounded-lg p-3 text-sm h-32 placeholder:text-on-surface-variant" placeholder="Catatan teknis untuk admin lainnya..."></textarea>
                            </div>
                        </div>
                        <div class="flex gap-3 pt-4 border-t border-outline-variant">
                            <button id="btnSaveOverride" class="px-6 py-2 bg-primary text-on-primary rounded-lg font-bold text-sm flex items-center gap-2 hover:brightness-110 transition-all"><span class="material-symbols-outlined text-sm">save</span> Simpan Override</button>
                            <button id="btnClearOverride" class="px-6 py-2 border border-error/50 text-error rounded-lg font-bold text-sm flex items-center gap-2 hover:bg-error/10 transition-all"><span class="material-symbols-outlined text-sm">delete_forever</span> Hapus Override</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Tips Modal -->
<div class="fixed inset-0 bg-overlay/80 z-[100] hidden toggle-overlay flex items-center justify-center p-margin-mobile" id="tip-modal">
    <div class="glass-card toggle-modal w-full max-w-md rounded-2xl p-margin-desktop border border-primary/20 shadow-[0_0_50px_rgba(142,213,185,0.1)]">
        <h3 class="text-xl font-bold mb-1" id="tipModalTitle">Tambah Tips Baru</h3>
        <p class="text-sm text-on-surface-variant mb-6">Update library global yang dapat diakses seluruh siswa selama simulasi.</p>
        <div class="space-y-4">
            <div><label class="block text-[10px] font-label-caps mb-1.5 uppercase tracking-wider text-on-surface-variant">Judul Prinsip / Akad</label><input id="tipTitleInput" class="w-full bg-surface-container-high border-outline-variant rounded-lg p-3 text-sm focus:ring-primary focus:border-primary" placeholder="e.g., Larangan Riba Fadl" type="text" /></div>
            <div><label class="block text-[10px] font-label-caps mb-1.5 uppercase tracking-wider text-on-surface-variant">Kategori Modul</label><select id="tipCategorySelect" class="w-full bg-surface-container-high border-outline-variant rounded-lg p-3 text-sm focus:ring-primary"><option>Umum (General)</option><option>Financing (Pembiayaan)</option><option>Funding (Penghimpunan)</option><option>Operations (Operasional)</option></select></div>
            <div><label class="block text-[10px] font-label-caps mb-1.5 uppercase tracking-wider text-on-surface-variant">Konten Edukasi</label><textarea id="tipContentInput" class="w-full bg-surface-container-high border-outline-variant rounded-lg p-3 text-sm h-32 focus:ring-primary" placeholder="Deskripsikan panduan kepatuhan syariah dengan jelas..."></textarea></div>
        </div>
        <div class="mt-8 flex gap-3">
            <button class="flex-1 py-3 border border-outline-variant rounded-lg font-bold text-sm hover:bg-surface-container-high transition-colors" onclick="closeTipModal()">Batal</button>
            <button id="btnSaveTip" class="flex-1 py-3 bg-primary text-on-primary rounded-lg font-bold text-sm shadow-lg shadow-primary/20 hover:shadow-primary/40 transition-all" onclick="saveTip()">Simpan Perubahan</button>
        </div>
    </div>
</div>
<?php include '../includes/mobile-nav.php'; ?>
<script>
// ─── STATE ───────────────────────────────────────────────────────
var allRiwayat = [], filteredRiwayat = [];
var currentPage = 1, pageSize = 10;
var selectedEntryId = null;
var editingTipId = null;

// ─── DATA LOADERS ───────────────────────────────────────────────
function loadRiwayat() {
    try { allRiwayat = JSON.parse(localStorage.getItem('lidm_simulasi_riwayat') || '[]'); } catch(e) { allRiwayat = []; }
    var roleFilter = document.getElementById('filterRole').value;
    var statusFilter = document.getElementById('filterStatus').value;
    var searchQuery = document.getElementById('searchInput').value.toLowerCase().trim();

    filteredRiwayat = allRiwayat.filter(function(e) {
        if (roleFilter && e.role !== roleFilter) return false;
        if (statusFilter && e.status !== statusFilter) return false;
        if (searchQuery) {
            var scenario = (e.scenario || '').toLowerCase();
            var feedback = (e.feedback || '').toLowerCase();
            var role = e.role || '';
            if (scenario.indexOf(searchQuery) === -1 && feedback.indexOf(searchQuery) === -1 && role.indexOf(searchQuery) === -1) return false;
        }
        return true;
    });

    document.getElementById('logCount').textContent = '(' + filteredRiwayat.length + '/' + allRiwayat.length + ')';
    currentPage = 1;
    renderTable();
    renderSummary();
}

function renderSummary() {
    var total = allRiwayat.length;
    var avg = 0, success = 0, failed = 0;
    var cs = 0, teller = 0, ao = 0;
    for (var i = 0; i < allRiwayat.length; i++) {
        var e = allRiwayat[i];
        avg += e.skor || 0;
        if (e.status === 'Berhasil') success++;
        else failed++;
        if (e.role === 'cs') cs++;
        else if (e.role === 'teller') teller++;
        else if (e.role === 'ao') ao++;
    }
    if (total > 0) avg = Math.round(avg / total);
    document.getElementById('summaryTotal').textContent = total;
    document.getElementById('summaryAvg').textContent = avg + '%';
    document.getElementById('summarySuccess').textContent = success;
    document.getElementById('summaryFailed').textContent = failed;
    document.getElementById('summaryRoles').textContent = cs + ' / ' + teller + ' / ' + ao;
}

function renderTable() {
    var tbody = document.getElementById('riwayatTableBody');
    var start = (currentPage - 1) * pageSize;
    var end = Math.min(start + pageSize, filteredRiwayat.length);
    var page = filteredRiwayat.slice(start, end);

    if (filteredRiwayat.length === 0) {
        tbody.innerHTML = '<tr><td class="px-4 py-8 text-center text-on-surface-variant text-sm italic" colspan="8">' +
            (allRiwayat.length === 0 ? 'Belum ada data simulasi. Arahkan siswa untuk memulai simulasi.' : 'Tidak ada hasil yang cocok dengan filter.') +
            '</td></tr>';
        document.getElementById('prevPage').disabled = true;
        document.getElementById('nextPage').disabled = true;
        document.getElementById('pageInfo').textContent = '0/0';
        document.getElementById('tableFooter').textContent = 'Menampilkan 0 entri';
        return;
    }

    var html = '';
    for (var i = 0; i < page.length; i++) {
        var e = page[i];
        var roleIcon = e.role === 'cs' ? 'support_agent' : e.role === 'teller' ? 'payments' : 'contract_edit';
        var roleLabel = e.role === 'cs' ? 'CS' : e.role === 'teller' ? 'Teller' : 'AO';
        var statusIcon = e.status === 'Berhasil' ? 'check_circle' : 'warning';
        var statusColor = e.status === 'Berhasil' ? 'text-primary' : 'text-warning-amber';
        var skorColor = (e.skor || 0) >= 70 ? 'text-primary' : (e.skor || 0) >= 50 ? 'text-warning-amber' : 'text-error';
        var date = e.tanggal ? new Date(e.tanggal).toLocaleDateString('id-ID', { day:'2-digit', month:'short', hour:'2-digit', minute:'2-digit' }) : '-';
        var isSelected = e.id === selectedEntryId;

        html += '<tr class="hover:bg-surface-variant/20 transition-colors cursor-pointer ' + (isSelected ? 'selected' : '') + '" onclick="openDetail(\'' + e.id + '\')">';
        html += '<td class="px-4 py-3 text-xs text-on-surface-variant">' + (start + i + 1) + '</td>';
        html += '<td class="px-4 py-3"><div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-sm text-on-surface-variant">' + roleIcon + '</span><span class="text-xs font-medium">' + roleLabel + '</span></div></td>';
        html += '<td class="px-4 py-3 text-sm truncate max-w-[200px]">' + (e.scenario || '-') + '</td>';
        html += '<td class="px-4 py-3"><span class="text-sm font-bold ' + skorColor + '">' + (e.skor || 0) + '/100</span></td>';
        html += '<td class="px-4 py-3 text-xs text-on-surface-variant">+' + (e.xp || e.xp_gained || 0) + '</td>';
        html += '<td class="px-4 py-3"><span class="' + statusColor + ' flex items-center gap-1 text-xs"><span class="material-symbols-outlined text-sm">' + statusIcon + '</span>' + e.status + '</span></td>';
        html += '<td class="px-4 py-3 text-xs text-on-surface-variant">' + date + '</td>';
        html += '<td class="px-4 py-3 text-right"><button class="px-2 py-1 rounded text-xs bg-surface-container-high hover:bg-primary/20 hover:text-primary transition-all font-bold" onclick="event.stopPropagation(); openDetail(\'' + e.id + '\')">Detail</button></td>';
        html += '</tr>';
    }
    tbody.innerHTML = html;

    var totalPages = Math.ceil(filteredRiwayat.length / pageSize) || 1;
    document.getElementById('prevPage').disabled = currentPage <= 1;
    document.getElementById('nextPage').disabled = currentPage >= totalPages;
    document.getElementById('pageInfo').textContent = currentPage + '/' + totalPages;
    document.getElementById('tableFooter').textContent = 'Menampilkan ' + start + '-' + end + ' dari ' + filteredRiwayat.length + ' entri';
}

function changePage(dir) {
    var totalPages = Math.ceil(filteredRiwayat.length / pageSize) || 1;
    var newPage = currentPage + dir;
    if (newPage < 1 || newPage > totalPages) return;
    currentPage = newPage;
    renderTable();
}

// ─── DETAIL PANEL ───────────────────────────────────────────────
function openDetail(entryId) {
    selectedEntryId = entryId;
    var entry = null;
    for (var i = 0; i < allRiwayat.length; i++) {
        if (allRiwayat[i].id === entryId) { entry = allRiwayat[i]; break; }
    }
    if (!entry) return;

    var panel = document.getElementById('evaluation-panel');
    ToggleEngine.panel(panel, { force: true, duration: 400 });

    // Load overrides
    var overrides = getOverrides();
    var ov = overrides[entryId] || {};

    // Summary
    var roleLabel = entry.role === 'cs' ? 'CS' : entry.role === 'teller' ? 'Teller' : 'AO';
    var skorColor = (entry.skor || 0) >= 70 ? 'text-primary' : (entry.skor || 0) >= 50 ? 'text-warning-amber' : 'text-error';
    var av = entry.komponen || {};

    document.getElementById('detailTitle').innerHTML = roleLabel + ' — ' + (entry.scenario || '-') + ' <span class="text-xs text-on-surface-variant font-normal">' + (entry.tanggal ? new Date(entry.tanggal).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit' }) : '') + '</span>';
    document.getElementById('detailSummary').innerHTML =
        '<div class="flex justify-between"><span class="text-on-surface-variant">Skor Akhir</span><span class="font-bold ' + skorColor + '">' + (entry.skor || 0) + '/100</span></div>' +
        '<div class="flex justify-between"><span class="text-on-surface-variant">Kepatuhan</span><span class="font-bold">' + (av.kepatuhan || entry.kepatuhan || 0) + '/100</span></div>' +
        '<div class="flex justify-between"><span class="text-on-surface-variant">Komunikasi</span><span class="font-bold">' + (av.komunikasi || entry.komunikasi || 0) + '/100</span></div>' +
        '<div class="flex justify-between"><span class="text-on-surface-variant">Ketelitian</span><span class="font-bold">' + (av.ketelitian || entry.ketelitian || 0) + '/100</span></div>' +
        '<div class="flex justify-between border-t border-outline-variant/30 pt-2"><span class="text-on-surface-variant">XP Diperoleh</span><span class="font-bold text-warning-amber">+' + (entry.xp || entry.xp_gained || 0) + '</span></div>' +
        '<div class="flex justify-between"><span class="text-on-surface-variant">Status</span><span class="font-bold">' + (entry.status || '-') + '</span></div>' +
        (entry.feedback ? '<div class="border-t border-outline-variant/30 pt-2 mt-2"><span class="text-on-surface-variant text-xs">Feedback AI:</span><p class="text-sm italic mt-1">"' + entry.feedback + '"</p></div>' : '');

    // Override section
    document.getElementById('detailOriginalScore').textContent = (entry.skor || 0) + '%';
    document.getElementById('detailOriginalScore').className = 'text-2xl font-black ' + skorColor;
    document.getElementById('overrideScoreInput').value = ov.override_skor !== undefined ? ov.override_skor : '';
    document.getElementById('overrideComment').value = ov.komentar || '';
    document.getElementById('overrideNote').value = ov.catatan || '';

    // Store current entry for save
    document.getElementById('btnSaveOverride').setAttribute('data-entry-id', entryId);
    document.getElementById('btnClearOverride').setAttribute('data-entry-id', entryId);

    setTimeout(function() { panel.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 100);
}

// ─── OVERRIDE SYSTEM ────────────────────────────────────────────
var OVERRIDES_KEY = 'lidm_admin_overrides';

function getOverrides() {
    try { return JSON.parse(localStorage.getItem(OVERRIDES_KEY) || '{}'); } catch(e) { return {}; }
}

function saveOverrides(overrides) {
    localStorage.setItem(OVERRIDES_KEY, JSON.stringify(overrides));
}

document.getElementById('btnSaveOverride').addEventListener('click', function() {
    var entryId = this.getAttribute('data-entry-id');
    if (!entryId) { ToggleEngine.toast('Pilih entry terlebih dahulu.', { type: 'error' }); return; }
    var overrides = getOverrides();
    var skor = parseInt(document.getElementById('overrideScoreInput').value);
    if (isNaN(skor) || skor < 0 || skor > 100) { ToggleEngine.toast('Override skor harus antara 0-100.', { type: 'error' }); return; }

    overrides[entryId] = {
        override_skor: skor,
        komentar: document.getElementById('overrideComment').value.trim(),
        catatan: document.getElementById('overrideNote').value.trim(),
        overridden_at: new Date().toISOString()
    };
    saveOverrides(overrides);
    ToggleEngine.toast('Override skor tersimpan!', { type: 'success' });
    renderTable();
});

document.getElementById('btnClearOverride').addEventListener('click', function() {
    var entryId = this.getAttribute('data-entry-id');
    if (!entryId) return;
    if (!confirm('Hapus override untuk entry ini?')) return;
    var overrides = getOverrides();
    delete overrides[entryId];
    saveOverrides(overrides);
    document.getElementById('overrideScoreInput').value = '';
    document.getElementById('overrideComment').value = '';
    document.getElementById('overrideNote').value = '';
    ToggleEngine.toast('Override dihapus.', { type: 'info' });
    renderTable();
});

// ─── TIPS LIBRARY CRUD ──────────────────────────────────────────
var TIPS_KEY = 'lidm_tips_library';

function getTips() {
    try { return JSON.parse(localStorage.getItem(TIPS_KEY) || '[]'); } catch(e) { return []; }
}
function saveTips(tips) {
    localStorage.setItem(TIPS_KEY, JSON.stringify(tips));
}

function loadTips() {
    var tips = getTips();
    var container = document.getElementById('tipsListContainer');
    if (tips.length === 0) {
        container.innerHTML = '<div class="text-sm text-on-surface-variant italic text-center py-4">Belum ada tips. Klik "Tambah Tips Baru" untuk membuat.</div>';
        document.querySelector('#btnManageTips').textContent = 'Kelola Seluruh Library (0)';
        return;
    }
    var html = '';
    for (var i = 0; i < tips.length; i++) {
        var t = tips[i];
        var borderColor = i % 2 === 0 ? 'border-primary' : 'border-secondary';
        var labelColor = i % 2 === 0 ? 'text-primary' : 'text-secondary';
        html += '<div class="p-4 bg-surface-container-highest/40 border-l-2 ' + borderColor + ' rounded-r-lg group relative">' +
            '<div class="flex justify-between items-start mb-1">' +
            '<p class="text-sm font-bold ' + labelColor + '">' + t.title + '</p>' +
            '<div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">' +
            '<button class="p-1 hover:text-primary transition-colors" onclick="editTip(\'' + t.id + '\')"><span class="material-symbols-outlined text-sm">edit</span></button>' +
            '<button class="p-1 hover:text-error transition-colors" onclick="deleteTip(\'' + t.id + '\')"><span class="material-symbols-outlined text-sm">delete</span></button>' +
            '</div></div>' +
            '<p class="text-xs text-on-surface-variant italic leading-relaxed">"' + t.content + '"</p>' +
            '<div class="mt-2 flex items-center gap-2">' +
            '<span class="text-[9px] font-bold text-on-tertiary-container bg-tertiary-container/30 px-1.5 rounded">MODUL: ' + (t.category || 'UMUM').toUpperCase() + '</span>' +
            '<span class="text-[9px] text-on-surface-variant">' + (t.updated_at ? 'Update: ' + new Date(t.updated_at).toLocaleDateString('id-ID', { day:'short', month:'short', year:'numeric' }) : '') + '</span>' +
            '</div></div>';
    }
    container.innerHTML = html;
    document.querySelector('#btnManageTips').textContent = 'Kelola Seluruh Library (' + tips.length + ')';
}

window.deleteTip = function(id) {
    var tips = getTips();
    var tip = null;
    for (var i = 0; i < tips.length; i++) { if (tips[i].id === id) { tip = tips[i]; break; } }
    if (!tip || !confirm('Hapus tip "' + tip.title + '"?')) return;
    tips = tips.filter(function(t) { return t.id !== id; });
    saveTips(tips);
    loadTips();
    ToggleEngine.toast('Tips dihapus.', { type: 'info' });
};

window.editTip = function(id) {
    var tips = getTips();
    var tip = null;
    for (var i = 0; i < tips.length; i++) { if (tips[i].id === id) { tip = tips[i]; break; } }
    if (!tip) return;
    editingTipId = id;
    document.getElementById('tipModalTitle').textContent = 'Edit Tips';
    document.getElementById('tipTitleInput').value = tip.title;
    document.getElementById('tipCategorySelect').value = tip.category || 'Umum (General)';
    document.getElementById('tipContentInput').value = tip.content;
    ToggleEngine.modal('tip-modal', { force: true });
};

window.saveTip = function() {
    var title = document.getElementById('tipTitleInput').value.trim();
    var category = document.getElementById('tipCategorySelect').value;
    var content = document.getElementById('tipContentInput').value.trim();
    if (!title || !content) { ToggleEngine.toast('Judul dan konten harus diisi.', { type: 'error' }); return; }
    var tips = getTips();
    if (editingTipId) {
        for (var i = 0; i < tips.length; i++) {
            if (tips[i].id === editingTipId) {
                tips[i].title = title;
                tips[i].category = category;
                tips[i].content = content;
                tips[i].updated_at = new Date().toISOString();
                break;
            }
        }
    } else {
        tips.push({ id: 'tip_' + Date.now(), title: title, category: category, content: content, updated_at: new Date().toISOString() });
    }
    saveTips(tips);
    loadTips();
    ToggleEngine.toast('Tips disimpan!', { type: 'success' });
    closeTipModal();
};

function closeTipModal() {
    editingTipId = null;
    document.getElementById('tipTitleInput').value = '';
    document.getElementById('tipCategorySelect').value = 'Umum (General)';
    document.getElementById('tipContentInput').value = '';
    document.getElementById('tipModalTitle').textContent = 'Tambah Tips Baru';
    ToggleEngine.modal('tip-modal', { force: false });
}

// ─── EXPORT CSV ──────────────────────────────────────────────────
document.getElementById('btnExportCsv').addEventListener('click', function() {
    if (allRiwayat.length === 0) { ToggleEngine.toast('Tidak ada data untuk diekspor.', { type: 'warning' }); return; }
    var csv = 'No,Role,Scenario,Skor,XP,Status,Tanggal,Feedback\n';
    for (var i = 0; i < allRiwayat.length; i++) {
        var e = allRiwayat[i];
        csv += (i+1) + ',' +
            (e.role || '') + ',' +
            '"' + (e.scenario || '').replace(/"/g, '""') + '",' +
            (e.skor || 0) + ',' +
            (e.xp || e.xp_gained || 0) + ',' +
            (e.status || '') + ',' +
            (e.tanggal || '') + ',' +
            '"' + (e.feedback || '').replace(/"/g, '""') + '"\n';
    }
    var blob = new Blob([csv], { type: 'text/csv' });
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = 'riwayat_simulasi_' + new Date().toISOString().slice(0,10) + '.csv';
    a.click();
    URL.revokeObjectURL(url);
    ToggleEngine.toast('CSV berhasil diexport!', { type: 'success' });
});

// ─── EVENT BINDINGS ─────────────────────────────────────────────
function hideDetails() { ToggleEngine.panel('evaluation-panel', { force: false, duration: 300 }); }

document.getElementById('btn-add-tip').addEventListener('click', function() {
    editingTipId = null;
    document.getElementById('tipModalTitle').textContent = 'Tambah Tips Baru';
    document.getElementById('tipTitleInput').value = '';
    document.getElementById('tipCategorySelect').value = 'Umum (General)';
    document.getElementById('tipContentInput').value = '';
    ToggleEngine.modal('tip-modal', { force: true });
});
function closeModal() { closeTipModal(); }

document.getElementById('btnManageTips').addEventListener('click', function() {
    document.getElementById('btn-add-tip').click();
});

// ─── TOGGLE SIDEBAR ─────────────────────────────────────────────
function toggleAdminSidebar() { ToggleEngine.sidebar('adminSidebar', 'mobileOverlay'); }
document.addEventListener('DOMContentLoaded', function () {
    if (window.innerWidth < 768) {
        var s = document.getElementById('adminSidebar');
        var o = document.getElementById('mobileOverlay');
        if (s) s.classList.remove('open');
        if (o) o.classList.add('hidden');
    }
    loadRiwayat();
    loadTips();
});
window.addEventListener('resize', function () {
    if (window.innerWidth < 768) {
        var s = document.getElementById('adminSidebar');
        var o = document.getElementById('mobileOverlay');
        if (s) s.classList.remove('open');
        if (o) o.classList.add('hidden');
    }
});
</script>

<?php include '../includes/footer-common.php'; ?>
</body>
</html>
