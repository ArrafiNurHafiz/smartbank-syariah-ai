<?php
$activePage = 'setelan';
$pageTitle = 'Manajemen Setelan Sistem';
$role = 'admin';
$showSearch = false;
$showAdminProfile = false;
$showHelp = true;
$i18n = false;
$helpMenu = true;
?>
<!DOCTYPE html>
<html lang="en">
<script>(function(){var t=localStorage.getItem('appTheme');document.documentElement.classList.toggle('dark',t!=='light')})()</script>
<head>
<?php include '../includes/config.php'; ?>
<style>
.glass-panel { background: rgba(34, 34, 34, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(142, 213, 185, 0.1); }
.active-tab-glow { box-shadow: 0 0 15px rgba(142, 213, 185, 0.15); }
.sharia-slider { -webkit-appearance: none; appearance: none; width: 100%; height: 6px; background: #353534; outline: none; border-radius: 3px; }
.sharia-slider::-webkit-slider-thumb { -webkit-appearance: none; appearance: none; width: 18px; height: 18px; background: rgb(var(--primary)); cursor: pointer; border-radius: 50%; box-shadow: 0 0 10px rgba(var(--primary), 0.5); }
.toggle-tab.tab-enter { animation: tabIn 0.2s ease both; }
@keyframes tabIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
.toggle-overlay { opacity: 0; transition: opacity 0.15s ease; }
.toggle-overlay.modals-open { opacity: 1; }
.toggle-modal { transform: scale(0.95); opacity: 0; transition: transform 0.15s ease, opacity 0.15s ease; }
.toggle-overlay.modals-open .toggle-modal { transform: scale(1); opacity: 1; }
</style>
</head>
<body class="bg-background text-on-background font-body-md overflow-x-hidden">
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
<main class="md:ml-[280px] pt-16 min-h-screen bg-background px-4 md:px-margin-desktop py-margin-desktop pb-20 md:pb-margin-desktop">
    <div class="grid grid-cols-12 gap-gutter max-w-container-max mx-auto">
        <section class="col-span-12 lg:col-span-8 flex flex-col gap-6">
            <div id="tabContainer" class="flex gap-2 border-b border-outline-variant pb-2" data-tab-container>
                <button class="tab-btn-admin active px-4 py-2 text-sm font-bold rounded-t-lg bg-primary/10 text-primary border-b-2 border-primary" data-tab="students">Data Siswa</button>
                <button class="tab-btn-admin px-4 py-2 text-sm font-bold rounded-t-lg text-on-surface-variant hover:text-on-surface" data-tab="preferences">Preferensi AI</button>
                <button class="tab-btn-admin px-4 py-2 text-sm font-bold rounded-t-lg text-on-surface-variant hover:text-on-surface" data-tab="labconfig">Konfigurasi Lab</button>
            </div>
            <div class="tab-content-admin toggle-tab" data-tab="students">
                <div class="glass-panel p-unit-lg rounded-xl">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h2 class="font-headline-md text-headline-md text-primary mb-1">Data Profil Siswa</h2>
                            <p class="text-on-surface-variant font-body-md">Kelola data profil siswa (nama, institusi, peran simulasi).</p>
                        </div>
                        <button onclick="window._adminAddStudent()" class="bg-primary-container/20 text-primary border border-primary/30 px-4 py-2 rounded-lg font-label-caps flex items-center gap-2 hover:bg-primary-container/30 transition-all">
                            <span class="material-symbols-outlined text-sm">add</span>Tambah Siswa
                        </button>
                    </div>
                    <div id="studentList" class="space-y-3"></div>
                </div>
            </div>
            <div class="tab-content-admin toggle-tab hidden" data-tab="preferences">
                <div class="glass-panel p-unit-lg rounded-xl">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h2 class="font-headline-md text-headline-md text-primary mb-1">Preferensi AI Supervisor</h2>
                            <p class="text-on-surface-variant font-body-md">Atur default toggle preferensi AI untuk siswa.</p>
                        </div>
                    </div>
                    <div id="aiPrefList" class="space-y-4"></div>
                    <button onclick="window._adminSaveAIPrefs()" class="mt-6 w-full py-2.5 bg-primary text-on-primary font-bold rounded-lg hover:brightness-110 active:scale-95 transition-all">Simpan Preferensi AI</button>
                </div>
            </div>
            <div class="tab-content-admin toggle-tab hidden" data-tab="labconfig">
                <div class="glass-panel p-unit-lg rounded-xl">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h2 class="font-headline-md text-headline-md text-primary mb-1">Konfigurasi Laboratorium</h2>
                            <p class="text-on-surface-variant font-body-md">Atur bahasa dan tingkat kesulitan default.</p>
                        </div>
                    </div>
                    <div id="labConfigList" class="space-y-4"></div>
                    <button onclick="window._adminSaveLabConfig()" class="mt-6 w-full py-2.5 bg-primary text-on-primary font-bold rounded-lg hover:brightness-110 active:scale-95 transition-all">Simpan Konfigurasi</button>
                </div>
            </div>
        </section>
        <section class="col-span-12 lg:col-span-4 flex flex-col gap-6">
            <div class="bg-surface-container-high rounded-xl p-6 border border-outline-variant">
                <h3 class="font-label-caps text-label-caps text-on-surface-variant mb-4">Status Data Siswa</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-xs"><span class="text-on-surface-variant">Total Siswa</span><span id="statTotalSiswa" class="text-primary font-bold">0</span></div>
                    <div class="flex justify-between text-xs"><span class="text-on-surface-variant">Toggle AI Aktif</span><span id="statToggleAktif" class="text-secondary font-bold">0</span></div>
                    <div class="flex justify-between text-xs"><span class="text-on-surface-variant">Bahasa Default</span><span id="statBahasa" class="text-on-surface">Indonesia</span></div>
                    <div class="flex justify-between text-xs"><span class="text-on-surface-variant">Kesulitan</span><span id="statKesulitan" class="text-on-surface">Intermediate</span></div>
                </div>
            </div>
            <div class="glass-panel rounded-xl p-unit-lg border-l-4 border-l-warning-amber">
                <h3 class="font-headline-md text-headline-md text-ivory-text !text-[18px] mb-2 flex items-center gap-2"><span class="material-symbols-outlined text-warning-amber">warning</span>Tindakan</h3>
                <p class="text-xs text-on-surface-variant mb-4">Tindakan sistem global untuk data pengaturan.</p>
                <div class="space-y-3">
                    <button onclick="window._adminResetDefaults()" class="w-full py-2 bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:text-on-surface rounded font-label-caps text-[11px] transition-all">RESET KE DEFAULT</button>
                </div>
            </div>
        </section>
    </div>
</main>
<div id="studentModalOverlay" class="toggle-overlay fixed inset-0 z-[100] hidden bg-overlay/60 backdrop-blur-sm">
    <div class="min-h-full flex items-center justify-center p-4">
        <div class="toggle-modal glass-panel rounded-2xl w-full max-w-md p-6 md:p-8">
            <div class="flex justify-between items-center mb-6">
                <h3 id="studentModalTitle" class="font-headline-md text-headline-md text-ivory-text">Tambah Siswa</h3>
                <button onclick="window._adminCloseStudentModal()" class="w-8 h-8 rounded-lg bg-surface-container-hover flex items-center justify-center text-on-surface-variant hover:text-ivory-text transition-colors"><span class="material-symbols-outlined text-[20px]">close</span></button>
            </div>
            <div class="space-y-4">
                <div><label class="text-xs font-bold text-on-surface-variant mb-1 block">Nama Lengkap</label><input id="sName" class="w-full bg-surface-container-high border border-outline-variant rounded-lg px-4 py-2.5 text-sm text-ivory-text focus:ring-1 focus:ring-primary" placeholder="Nama siswa" /></div>
                <div><label class="text-xs font-bold text-on-surface-variant mb-1 block">Institusi</label><input id="sInstitution" class="w-full bg-surface-container-high border border-outline-variant rounded-lg px-4 py-2.5 text-sm text-ivory-text focus:ring-1 focus:ring-primary" placeholder="Universitas" /></div>
                <div><label class="text-xs font-bold text-on-surface-variant mb-1 block">Peran Simulasi</label><select id="sRole" class="w-full bg-surface-container-high border border-outline-variant rounded-lg px-4 py-2.5 text-sm text-ivory-text focus:ring-1 focus:ring-primary"><option>Customer Service Officer</option><option>Financial Sharia Analyst</option><option>Credit Risk Manager</option><option>Compliance Officer</option></select></div>
                <input id="sEditId" type="hidden" />
                <button id="sSaveBtn" onclick="window._adminSaveStudent()" class="w-full py-2.5 bg-primary text-on-primary font-bold rounded-lg hover:brightness-110 active:scale-95 transition-all">Simpan</button>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/mobile-nav.php'; ?>
<script>
// Glass-panel hover effects (keep, non-toggle)
document.querySelectorAll('.glass-panel').forEach(panel => {
    panel.addEventListener('mouseenter', () => { panel.style.boxShadow = '0 8px 30px rgba(0,0,0,0.5), 0 0 10px rgba(142,213,185,0.05)'; });
    panel.addEventListener('mouseleave', () => { panel.style.boxShadow = 'none'; });
});
</script>
<script>
(function() {
    var PHOTO_KEY = 'adminProfilePhoto';
    function applyAdminPhoto(src) { var img = document.getElementById('adminProfileImg'); if (img) img.src = src; }
    var savedPhoto = localStorage.getItem(PHOTO_KEY);
    if (savedPhoto) applyAdminPhoto(savedPhoto);
    function handlePhotoUpload() {
        var input = document.getElementById('fileAdminProfilePhoto');
        input.click();
        input.onchange = function() {
            if (!input.files || !input.files[0]) return;
            var reader = new FileReader();
            reader.onload = function(e) { var base64 = e.target.result; localStorage.setItem(PHOTO_KEY, base64); applyAdminPhoto(base64); };
            reader.readAsDataURL(input.files[0]);
        };
    }
    var wrap = document.getElementById('adminPhotoWrap');
    if (wrap) wrap.addEventListener('click', handlePhotoUpload);
    var adminName = localStorage.getItem('currentUser');
    var nameEl = document.getElementById('adminNameHeader');
    if (adminName && nameEl) nameEl.textContent = adminName;
    window.addEventListener('storage', function(e) {
        if (e.key === PHOTO_KEY) { if (e.newValue) applyAdminPhoto(e.newValue); }
        if (e.key === 'currentUser') { var el = document.getElementById('adminNameHeader'); if (el && e.newValue) el.textContent = e.newValue; }
    });
})();
(function() {
    var STUDENTS_KEY = 'lidm_students';
    var AI_PREFS_KEY = 'lidm_ai_prefs';
    var LAB_CONFIG_KEY = 'lidm_lab_config';
    var DEFAULT_STUDENTS = [
        { id:'s1', nama:'Ahmad Farhan', institusi:'Universitas Ekonomi Syariah Mandiri', role:'Financial Sharia Analyst' },
        { id:'s2', nama:'Siti Nurhaliza', institusi:'Universitas Islam Negeri', role:'Customer Service Officer' }
    ];
    var DEFAULT_AI_PREFS = [
        { id:'ai1', label:'Umpan Balik Real-time', desc:'Menerima saran instan saat melakukan input transaksi.', key:'toggle1', enabled:true },
        { id:'ai2', label:'Peringatan Kepatuhan Syariah', desc:'Notifikasi otomatis jika ada potensi pelanggaran akad.', key:'toggle2', enabled:true },
        { id:'ai3', label:'Mode Bimbingan Intensif', desc:'Langkah-demi-langkah mendalam untuk skenario kompleks.', key:'toggle3', enabled:false }
    ];
    var DEFAULT_LAB_CONFIG = { language: 'id', difficulty: 'intermediate' };
    function loadData(key, fallback) { var stored = localStorage.getItem(key); if (stored) { try { return JSON.parse(stored); } catch(e) {} } return JSON.parse(JSON.stringify(fallback)); }
    function saveData(key, data) { localStorage.setItem(key, JSON.stringify(data)); }
    document.querySelectorAll('.tab-btn-admin').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var tabName = this.getAttribute('data-tab');
            ToggleEngine.tab('tabContainer', tabName, {
                onSwitch: function(tab) {
                    if (tab === 'students') window.renderStudents();
                    if (tab === 'preferences') window.renderAIPrefs();
                    if (tab === 'labconfig') window.renderLabConfig();
                }
            });
        });
    });
    function getStudents() { return loadData(STUDENTS_KEY, DEFAULT_STUDENTS); }
    function saveStudents(arr) { saveData(STUDENTS_KEY, arr); updateStats(); }
    window.renderStudents = function() {
        var list = document.getElementById('studentList');
        var data = getStudents();
        var riwayat = [];
        try { riwayat = JSON.parse(localStorage.getItem('lidm_simulasi_riwayat') || '[]'); } catch(e) {}
        if (data.length === 0) { list.innerHTML = '<div class="text-center py-8 text-on-surface-variant text-sm">Belum ada data siswa.</div>'; return; }
        var html = '';
        for (var i = 0; i < data.length; i++) {
            var s = data[i];
            var initial = s.nama ? s.nama.charAt(0).toUpperCase() : '?';

            // Count simulations and find last score matching this student by name
            var simCount = 0;
            var lastSkor = '-';
            var lastEntry = null;
            for (var j = 0; j < riwayat.length; j++) {
                var r = riwayat[j];
                // Match by name pattern in scenario or detail
                var rName = '';
                if (r.detail && r.detail.role) rName = r.detail.role;
                else if (r.role) rName = r.role;
                if (s.nama && rName && rName.toLowerCase().indexOf(s.nama.toLowerCase().substring(0,3)) >= 0) {
                    simCount++;
                    if (!lastEntry || (r.tanggal && r.tanggal > lastEntry.tanggal)) lastEntry = r;
                }
            }
            // Fallback: just count all entries if no name match (simulation-level stats)
            if (simCount === 0) {
                simCount = riwayat.length; // total global count as fallback
                if (riwayat.length > 0) lastEntry = riwayat[0];
            }
            if (lastEntry) lastSkor = lastEntry.skor !== undefined ? lastEntry.skor + '/100' : '-';
            var skorColor = lastEntry && lastEntry.skor >= 70 ? 'text-primary' : lastEntry && lastEntry.skor >= 50 ? 'text-warning-amber' : lastEntry ? 'text-error' : 'text-on-surface-variant';

            html += '<div class="flex items-center justify-between p-4 rounded-lg bg-surface-container-high border border-outline-variant">';
            html += '<div class="flex items-center gap-4"><div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center font-bold text-primary text-sm">' + initial + '</div>';
            html += '<div><p class="font-bold text-ivory-text text-sm">' + (s.nama || '-') + '</p><p class="text-[11px] text-on-surface-variant">' + (s.institusi || '-') + ' &middot; ' + (s.role || '-') + '</p></div></div>';
            html += '<div class="flex items-center gap-4 md:gap-6">';
            html += '<div class="text-right"><p class="text-xs text-on-surface-variant">Simulasi</p><p class="font-bold text-sm text-ivory-text">' + simCount + '</p></div>';
            html += '<div class="text-right"><p class="text-xs text-on-surface-variant">Skor</p><p class="font-bold text-sm ' + skorColor + '">' + lastSkor + '</p></div>';
            html += '<div class="flex gap-2"><button onclick="window._adminEditStudent(\'' + s.id + '\')" class="p-2 rounded-lg bg-surface-variant/50 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-sm">edit</span></button><button onclick="window._adminDeleteStudent(\'' + s.id + '\')" class="p-2 rounded-lg bg-surface-variant/50 text-on-surface-variant hover:text-error transition-colors"><span class="material-symbols-outlined text-sm">delete</span></button></div></div></div>';
        }
        list.innerHTML = html;
    };
    window._adminAddStudent = function() {
        document.getElementById('studentModalTitle').textContent = 'Tambah Siswa';
        document.getElementById('sName').value = '';
        document.getElementById('sInstitution').value = '';
        document.getElementById('sRole').value = 'Financial Sharia Analyst';
        document.getElementById('sEditId').value = '';
        ToggleEngine.modal('studentModalOverlay', { force: true });
    };
    window._adminEditStudent = function(id) {
        var data = getStudents();
        var s = null;
        for (var i = 0; i < data.length; i++) { if (data[i].id === id) { s = data[i]; break; } }
        if (!s) return;
        document.getElementById('studentModalTitle').textContent = 'Edit Siswa';
        document.getElementById('sName').value = s.nama || '';
        document.getElementById('sInstitution').value = s.institusi || '';
        document.getElementById('sRole').value = s.role || 'Financial Sharia Analyst';
        document.getElementById('sEditId').value = id;
        ToggleEngine.modal('studentModalOverlay', { force: true });
    };
    window._adminDeleteStudent = function(id) { if (!confirm('Hapus data siswa ini?')) return; var data = getStudents(); for (var i = 0; i < data.length; i++) { if (data[i].id === id) { data.splice(i, 1); break; } } saveStudents(data); renderStudents(); };
    window._adminSaveStudent = function() {
        var name = document.getElementById('sName').value.trim();
        var inst = document.getElementById('sInstitution').value.trim();
        var role = document.getElementById('sRole').value;
        var editId = document.getElementById('sEditId').value;
        if (!name) { alert('Nama siswa wajib diisi.'); return; }
        var data = getStudents();
        if (editId) { for (var i = 0; i < data.length; i++) { if (data[i].id === editId) { data[i].nama = name; data[i].institusi = inst; data[i].role = role; break; } } }
        else { data.push({ id: 's' + Date.now(), nama: name, institusi: inst, role: role }); }
        saveStudents(data);
        window._adminCloseStudentModal();
        renderStudents();
    };
    window._adminCloseStudentModal = function() { ToggleEngine.modal('studentModalOverlay', { force: false }); };
    // Backdrop click handled by ToggleEngine.modal
    function getAIPrefs() { return loadData(AI_PREFS_KEY, DEFAULT_AI_PREFS); }
    function saveAIPrefs(arr) { saveData(AI_PREFS_KEY, arr); updateStats(); }
    window.renderAIPrefs = function() {
        var list = document.getElementById('aiPrefList');
        var data = getAIPrefs();
        var html = '';
        for (var i = 0; i < data.length; i++) {
            var p = data[i];
            html += '<div class="p-4 rounded-lg bg-surface-container-high border border-outline-variant">';
            html += '<div class="flex items-center justify-between"><div><p class="font-bold text-ivory-text text-sm">' + p.label + '</p><p class="text-[11px] text-on-surface-variant mt-1">' + p.desc + '</p></div>';
            html += '<label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" data-pref-id="' + p.id + '" ' + (p.enabled ? 'checked' : '') + ' onchange="window._adminTogglePref(\'' + p.id + '\')"><div class="w-11 h-6 bg-surface-variant rounded-full peer peer-checked:bg-primary after:content-[\'\'] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></label>';
            html += '</div></div>';
        }
        list.innerHTML = html;
    };
    window._adminTogglePref = function(id) { var data = getAIPrefs(); for (var i = 0; i < data.length; i++) { if (data[i].id === id) { data[i].enabled = !data[i].enabled; break; } } saveAIPrefs(data); };
    window._adminSaveAIPrefs = function() { var data = getAIPrefs(); for (var i = 0; i < data.length; i++) { var cb = document.querySelector('input[data-pref-id="' + data[i].id + '"]'); if (cb) data[i].enabled = cb.checked; } saveAIPrefs(data); alert('Preferensi AI berhasil disimpan.'); };
    function getLabConfig() { return loadData(LAB_CONFIG_KEY, DEFAULT_LAB_CONFIG); }
    function saveLabConfig(cfg) { saveData(LAB_CONFIG_KEY, cfg); updateStats(); }
    window.renderLabConfig = function() {
        var list = document.getElementById('labConfigList');
        var cfg = getLabConfig();
        var html = '<div class="p-4 rounded-lg bg-surface-container-high border border-outline-variant"><label class="text-xs font-bold text-on-surface-variant mb-2 block">Bahasa Default</label><select id="cfgLanguage" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-4 py-2.5 text-sm text-ivory-text focus:ring-1 focus:ring-primary"><option value="id"' + (cfg.language === 'id' ? ' selected' : '') + '>Bahasa Indonesia</option><option value="en"' + (cfg.language === 'en' ? ' selected' : '') + '>English</option></select></div>'
            + '<div class="p-4 rounded-lg bg-surface-container-high border border-outline-variant"><label class="text-xs font-bold text-on-surface-variant mb-2 block">Tingkat Kesulitan Default</label><select id="cfgDifficulty" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-4 py-2.5 text-sm text-ivory-text focus:ring-1 focus:ring-primary"><option value="beginner"' + (cfg.difficulty === 'beginner' ? ' selected' : '') + '>Beginner (Guided)</option><option value="intermediate"' + (cfg.difficulty === 'intermediate' ? ' selected' : '') + '>Intermediate (Standard)</option><option value="professional"' + (cfg.difficulty === 'professional' ? ' selected' : '') + '>Professional (Hardcore)</option></select></div>';
        list.innerHTML = html;
    };
    window._adminSaveLabConfig = function() { var lang = document.getElementById('cfgLanguage').value; var diff = document.getElementById('cfgDifficulty').value; saveLabConfig({ language: lang, difficulty: diff }); alert('Konfigurasi laboratorium berhasil disimpan.'); };
    window._adminResetDefaults = function() { if (!confirm('Reset semua data pengaturan ke default?')) return; localStorage.removeItem(STUDENTS_KEY); localStorage.removeItem(AI_PREFS_KEY); localStorage.removeItem(LAB_CONFIG_KEY); renderStudents(); renderAIPrefs(); renderLabConfig(); updateStats(); alert('Data telah direset ke default.'); };
    function updateStats() {
        var students = getStudents();
        var prefs = getAIPrefs();
        var cfg = getLabConfig();
        var sEl = document.getElementById('statTotalSiswa');
        var tEl = document.getElementById('statToggleAktif');
        var bEl = document.getElementById('statBahasa');
        var dEl = document.getElementById('statKesulitan');
        if (sEl) sEl.textContent = students.length;
        var aktif = 0;
        for (var i = 0; i < prefs.length; i++) { if (prefs[i].enabled) aktif++; }
        if (tEl) tEl.textContent = aktif + '/' + prefs.length;
        if (bEl) bEl.textContent = cfg.language === 'id' ? 'Indonesia' : 'English';
        if (dEl) dEl.textContent = cfg.difficulty.charAt(0).toUpperCase() + cfg.difficulty.slice(1);
    }
    document.addEventListener('DOMContentLoaded', function() { renderStudents(); renderAIPrefs(); renderLabConfig(); updateStats(); });
    window.addEventListener('storage', function(e) {
        if (e.key === STUDENTS_KEY || e.key === AI_PREFS_KEY || e.key === LAB_CONFIG_KEY) {
            var active = document.querySelector('.tab-content-admin:not(.hidden)');
            if (active) { var tab = active.getAttribute('data-tab'); if (tab === 'students') renderStudents(); if (tab === 'preferences') renderAIPrefs(); if (tab === 'labconfig') renderLabConfig(); }
            updateStats();
        }
    });
})();
</script>
<script>
function toggleAdminSidebar() {
    ToggleEngine.sidebar('adminSidebar', 'mobileOverlay');
}
document.addEventListener('DOMContentLoaded', function () {
    if (window.innerWidth < 768) {
        var s = document.getElementById('adminSidebar');
        var o = document.getElementById('mobileOverlay');
        if (s) s.classList.remove('open');
        if (o) o.classList.add('hidden');
    }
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

<script src="../assets/js/help-admin.js"></script>
<?php include '../includes/footer-common.php'; ?>
