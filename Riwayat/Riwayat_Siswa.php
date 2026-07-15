<?php
$activePage = 'riwayat';
$pageTitle = 'Riwayat Simulasi | SmartBank AI';
$role = 'siswa';
$showFab = false;
?>
<!DOCTYPE html>
<html lang="id">
<script>(function(){var t=localStorage.getItem('appTheme');document.documentElement.classList.toggle('dark',t!=='light')})()</script>
<head>
<?php include '../includes/config.php'; ?>
<style>
    .glass-panel { background: rgba(var(--surface), 0.75); backdrop-filter: blur(12px); border: 1px solid rgba(var(--border), 0.08); }
    #raporContent::-webkit-scrollbar { width:4px; }
    #raporContent::-webkit-scrollbar-track { background:transparent; }
    #raporContent::-webkit-scrollbar-thumb { background:rgb(var(--border)); border-radius:10px; }
    .rapor-month-card { transition:all 0.2s ease; }
    .rapor-month-card:hover { transform:translateY(-2px); }
</style>
</head>
<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
    <!-- Main Content Canvas -->
    <main class="md:ml-[280px] pt-20 pb-24 md:pb-12 px-margin-mobile md:px-margin-desktop min-h-screen">
        <!-- Header Section -->
        <div class="max-w-6xl mx-auto mb-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h2 class="font-headline-lg text-[28px] md:text-headline-lg text-ivory-text" data-i18n="riwayat.page_title_main">Riwayat Simulasi</h2>
                    <p class="text-on-surface-variant mt-2 max-w-2xl" data-i18n="riwayat.page_desc" data-i18n-attr="html">
                        Tinjau performa simulasi Anda, analisis umpan balik AI Supervisor, dan tingkatkan kepatuhan syariah dalam operasional bank virtual.
                    </p>
                </div>
                <div class="flex gap-2">
                    <button class="bg-surface-container-high hover:bg-surface-variant text-on-surface px-4 py-2.5 rounded-lg flex items-center gap-2 transition-all">
                        <span class="material-symbols-outlined text-sm">filter_list</span>
                        <span data-i18n="riwayat.filter_btn">Filter</span>
                    </button>
                    <button onclick="window.downloadLaporan()" class="bg-primary text-on-primary px-4 py-2.5 rounded-lg flex items-center gap-2 font-semibold shadow-lg shadow-primary/10 active:scale-95 transition-all">
                        <span class="material-symbols-outlined text-sm">download</span>
                        <span data-i18n="riwayat.unduh_btn">Unduh Laporan</span>
                    </button>
                </div>
            </div>
        </div>
        <!-- Dashboard Stats Row -->
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-surface-container border border-outline-variant p-5 rounded-xl relative overflow-hidden group">
                <div class="flex justify-between items-start mb-4">
                    <span class="p-2 bg-primary/10 text-primary rounded-lg"><span class="material-symbols-outlined">check_circle</span></span>
                    <span class="text-data-mono font-data-mono text-primary">+12%</span>
                </div>
                <p class="text-on-surface-variant text-sm font-label-caps tracking-wider" data-i18n="riwayat.stat.skor_label">SKOR RATA-RATA</p>
                <h3 class="text-3xl font-bold text-ivory-text mt-1">94.8</h3>
                <div class="absolute bottom-0 left-0 w-full h-1 bg-primary transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></div>
            </div>
            <div class="bg-surface-container border border-outline-variant p-5 rounded-xl relative overflow-hidden group">
                <div class="flex justify-between items-start mb-4">
                    <span class="p-2 bg-secondary/10 text-secondary rounded-lg"><span class="material-symbols-outlined">warning</span></span>
                    <span class="text-data-mono font-data-mono text-secondary">-2</span>
                </div>
                <p class="text-on-surface-variant text-sm font-label-caps tracking-wider" data-i18n="riwayat.stat.peringatan_label">PERINGATAN SYARIAH</p>
                <h3 class="text-3xl font-bold text-ivory-text mt-1">03</h3>
                <div class="absolute bottom-0 left-0 w-full h-1 bg-secondary transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></div>
            </div>
            <div class="bg-surface-container border border-outline-variant p-5 rounded-xl relative overflow-hidden group">
                <div class="flex justify-between items-start mb-4">
                    <span class="p-2 bg-tertiary/10 text-tertiary rounded-lg"><span class="material-symbols-outlined">shield</span></span>
                    <span class="text-data-mono font-data-mono text-tertiary">Locked</span>
                </div>
                <p class="text-on-surface-variant text-sm font-label-caps tracking-wider" data-i18n="riwayat.stat.fraud_label">FRAUD TERDETEKSI</p>
                <h3 class="text-3xl font-bold text-ivory-text mt-1">12</h3>
                <div class="absolute bottom-0 left-0 w-full h-1 bg-tertiary transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></div>
            </div>
        </div>
        <!-- History Content -->
        <div class="max-w-6xl mx-auto flex flex-col gap-6">
            <!-- List View -->
            <div class="bg-charcoal-surface border border-outline-variant rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low flex justify-between items-center">
                    <h3 class="font-headline-md text-sm font-bold uppercase tracking-widest text-on-surface-variant" data-i18n="riwayat.log.title">Log Aktivitas Terbaru</h3>
                    <div class="flex items-center gap-4 text-xs">
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-primary"></span> <span data-i18n="riwayat.log.legend_berhasil">Berhasil</span></span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-warning-amber"></span> <span data-i18n="riwayat.log.legend_peringatan">Peringatan</span></span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-error"></span> <span data-i18n="riwayat.log.legend_fraud">Fraud</span></span>
                    </div>
                </div>
                <div class="divide-y divide-outline-variant/30" id="riwayatLogContainer">
                    <!-- Riwayat akan di-render oleh JS -->
                <div class="p-4 bg-surface-container-lowest text-center">
                    <button class="text-primary text-sm font-semibold hover:underline flex items-center gap-2 mx-auto" data-i18n="riwayat.log.muat_lebih">
                        Muat Lebih Banyak Riwayat <span class="material-symbols-outlined text-sm">expand_more</span>
                    </button>
                </div>
            </div>
            <!-- Knowledge Base CTA / Supervisor Tips -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gradient-to-br from-sharia-green-deep to-surface-container p-6 rounded-2xl border border-primary/20 relative overflow-hidden group">
                    <div class="relative z-10">
                        <span class="material-symbols-outlined text-primary mb-4 block">lightbulb</span>
                        <h4 class="text-xl font-bold text-ivory-text mb-2" data-i18n="riwayat.tips.title">Tips Kepatuhan Syariah</h4>
                        <p class="text-sm text-on-surface-variant leading-relaxed mb-4" data-i18n="riwayat.tips.desc" data-i18n-attr="html">Ingatlah bahwa dalam akad Murabahah, bank harus benar-benar memiliki barang sebelum dijual kepada nasabah.</p>
                        <a class="text-primary text-sm font-bold flex items-center gap-1 group-hover:gap-2 transition-all" href="../Setting/Setting_Siswa.php" data-i18n="riwayat.tips.btn">Buka Modul Akad Murabahah <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                    </div>
                    <div class="absolute -right-8 -bottom-8 opacity-10 group-hover:scale-110 transition-transform duration-700"><span class="material-symbols-outlined text-[180px]">auto_stories</span></div>
                </div>
                <div class="bg-surface-container border border-outline-variant p-6 rounded-2xl flex flex-col justify-between">
                    <div>
                        <h4 class="text-xl font-bold text-ivory-text mb-2" data-i18n="riwayat.evaluasi.title">Evaluasi Keseluruhan</h4>
                        <p class="text-sm text-on-surface-variant mb-6" data-i18n="riwayat.evaluasi.desc" data-i18n-attr="html">Analisis AI terhadap perkembangan kompetensi perbankan syariah Anda bulan ini.</p>
                        <div class="space-y-4">
                            <div><div class="flex justify-between text-xs mb-1 uppercase tracking-wider text-on-surface-variant"><span data-i18n="riwayat.evaluasi.komunikasi">Komunikasi Nasabah</span><span>85%</span></div><div class="w-full bg-outline-variant/30 h-1.5 rounded-full overflow-hidden"><div class="bg-primary h-full rounded-full" style="width: 85%"></div></div></div>
                            <div><div class="flex justify-between text-xs mb-1 uppercase tracking-wider text-on-surface-variant"><span data-i18n="riwayat.evaluasi.fraud">Analisis Risiko Fraud</span><span>62%</span></div><div class="w-full bg-outline-variant/30 h-1.5 rounded-full overflow-hidden"><div class="bg-secondary h-full rounded-full" style="width: 62%"></div></div></div>
                        </div>
                    </div>
                    <button onclick="window.openRapor()" class="mt-8 w-full bg-surface-container-highest hover:bg-surface-variant py-3 rounded-lg text-sm font-bold transition-colors" data-i18n="riwayat.evaluasi.btn">Lihat Rapor Detail</button>
                </div>
            </div>
        </div>
    </main>
<?php include '../includes/mobile-nav.php'; ?>
    <script>
        window._riwayatShowAll = false;

        function toggleDetails(id) {
            var all = document.querySelectorAll('[id^="report-"]');
            all.forEach(function(el) {
                if (el.id !== id && el.classList.contains('open')) {
                    ToggleEngine.panel(el, { force: false, duration: 200 });
                }
            });
            ToggleEngine.toggle(id);
        }

        function renderRiwayat() {
            var container = document.getElementById('riwayatLogContainer');
            if (!container) return;
            var data = window.LIDM ? LIDM.getRiwayat() : [];
            var stats = {
                skor: parseInt(localStorage.getItem(LIDM ? LIDM.KEYS.SKOR : 'lidm_skor_rata') || '0'),
                peringatan: parseInt(localStorage.getItem(LIDM ? LIDM.KEYS.PERINGATAN : 'lidm_peringatan_syariah') || '0'),
                fraud: parseInt(localStorage.getItem(LIDM ? LIDM.KEYS.FRAUD_TOTAL : 'lidm_fraud_terdeteksi') || '0')
            };

            // Update stat cards
            document.querySelectorAll('[data-i18n="riwayat.stat.skor_label"]').forEach(function(el) {
                var parent = el.closest('.bg-surface-container');
                if (parent) {
                    var val = parent.querySelector('h3');
                    if (val) val.textContent = stats.skor || '—';
                    var trend = parent.querySelector('.text-data-mono');
                    if (trend) trend.textContent = stats.skor >= 70 ? '+Baik' : 'Perlu↑';
                }
            });

            if (data.length === 0) {
                container.innerHTML = '<div class="p-10 text-center text-on-surface-variant"><span class="material-symbols-outlined text-4xl block mb-2">history</span><p>Belum ada riwayat simulasi. Mulai simulasi dari dashboard!</p></div>';
                return;
            }

            var showAll = window._riwayatShowAll || false;
            var limit = showAll ? data.length : Math.min(data.length, 10);
            var html = '';
            for (var i = 0; i < limit; i++) {
                var r = data[i];
                var date = new Date(r.tanggal);
                var dateStr = date.toLocaleDateString('id-ID', { day:'numeric', month:'short', hour:'2-digit', minute:'2-digit' });
                var isBerhasil = r.skor >= 70;
                var iconBg = isBerhasil ? 'bg-primary/10 text-primary' : 'bg-warning-amber/10 text-warning-amber';
                var iconName = isBerhasil ? 'check_circle' : 'warning';
                var statusClass = isBerhasil ? 'bg-primary-container/20 text-primary border-primary/30' : 'bg-warning-amber/10 text-warning-amber border-warning-amber/30';
                var statusText = isBerhasil ? 'Berhasil' : 'Perlu Perbaikan';
                var borderColor = isBerhasil ? 'border-primary' : 'border-warning-amber';
                var reportId = 'report-' + r.id;

                html += '<div class="p-6 hover:bg-surface-variant/20 transition-all cursor-pointer group" onclick="toggleDetails(\'' + reportId + '\')">' +
                    '<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">' +
                    '<div class="flex items-start gap-4">' +
                    '<div class="w-12 h-12 rounded-xl ' + iconBg + ' flex items-center justify-center"><span class="material-symbols-outlined">' + iconName + '</span></div>' +
                    '<div>' +
                    '<h4 class="text-lg font-semibold text-ivory-text group-hover:text-primary transition-colors">Simulasi ' + (r.scenario || 'Umum').toUpperCase() + '</h4>' +
                    '<div class="flex items-center gap-3 mt-1 text-sm text-on-surface-variant">' +
                    '<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">calendar_today</span> ' + dateStr + '</span>' +
                    '<span class="h-1 w-1 bg-outline rounded-full"></span>' +
                    '<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">timer</span> ' + Math.floor((r.durasi||0)/60) + ' menit</span>' +
                    '</div></div></div>' +
                    '<div class="flex items-center gap-6">' +
                    '<div class="text-right hidden sm:block"><div class="text-ivory-text font-data-mono font-bold">' + (r.xp||0) + ' XP</div><div class="text-[10px] text-on-surface-variant uppercase">Level ' + (r.level||1) + '</div></div>' +
                    '<span class="px-3 py-1 rounded-full text-xs font-bold ' + statusClass + ' uppercase tracking-wide">' + statusText + '</span>' +
                    '<span class="material-symbols-outlined text-on-surface-variant group-hover:translate-x-1 transition-transform">chevron_right</span>' +
                    '</div></div>' +
                    '<div class="mt-6 bg-surface-container-highest/30 rounded-xl p-5 border-l-4 ' + borderColor + '" id="' + reportId + '" style="max-height:0;opacity:0;overflow:hidden">' +
                    '<div class="flex items-center gap-2 text-primary mb-3"><span class="material-symbols-outlined text-sm">verified_user</span><span class="font-bold text-xs uppercase tracking-widest">Laporan AI Supervisor Syariah</span></div>' +
                    '<div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">' +
                    '<div class="space-y-3">' +
                    '<p class="text-on-surface-variant italic">"' + (r.feedback || 'Simulasi selesai.') + '"</p>' +
                    '<ul class="space-y-2">' +
                    '<li class="flex items-start gap-2"><span class="material-symbols-outlined text-primary text-sm">check_circle</span>Skor: ' + r.skor + '/100</li>' +
                    '<li class="flex items-start gap-2"><span class="material-symbols-outlined text-secondary text-sm">check_circle</span>Kepatuhan: ' + (r.kepatuhan||0) + '/100</li>' +
                    '<li class="flex items-start gap-2"><span class="material-symbols-outlined text-tertiary text-sm">check_circle</span>Pesan: ' + (r.chatCount||0) + ' percakapan</li>' +
                    '</ul></div>' +
                    '<div class="bg-surface/40 p-4 rounded-lg border border-outline-variant/30"><span class="text-[10px] text-on-surface-variant font-bold uppercase">Rincian</span>' +
                    '<div class="mt-2 space-y-2 text-sm"><div class="flex justify-between"><span class="text-on-surface-variant">Skor</span><span class="font-bold text-primary">' + r.skor + '/100</span></div>' +
                    '<div class="flex justify-between"><span class="text-on-surface-variant">XP</span><span class="font-bold text-warning-amber">+' + r.xp + '</span></div>' +
                    '<div class="flex justify-between"><span class="text-on-surface-variant">Level</span><span class="font-bold">' + (r.level||1) + '</span></div></div></div></div></div></div>';
            }
            if (!showAll && data.length > 10) {
                html += '<div class="p-4 bg-surface-container-lowest text-center"><button onclick="window._riwayatShowAll=true;renderRiwayat()" class="text-primary text-sm font-semibold hover:underline flex items-center gap-2 mx-auto" data-i18n="riwayat.log.muat_lebih">Muat Lebih Banyak Riwayat <span class="material-symbols-outlined text-sm">expand_more</span></button></div>';
            }
            container.innerHTML = html;
        }

        document.addEventListener('DOMContentLoaded', renderRiwayat);
        window.addEventListener('storage', function(e) {
            if (e.key === (window.LIDM ? LIDM.KEYS.RIWAYAT : 'lidm_simulasi_riwayat')) renderRiwayat();
        });
    </script>
    <script>
    (function () {
        const appRoutes = { login: '../Login/login.php', student: { dashboard: '../Dashboard_Siswa/Dashboard_siswa.php', simulasi: '../Simulasi/Pilih_Role.php', kompetensi: '../Pusat_Kompetensi/Pusat_Kompetensi_Siswa.php', riwayat: 'Riwayat_Siswa.php', setting: '../Setting/Setting_Siswa.php' } };
        function isLoggedIn() { return localStorage.getItem('isLoggedIn') === 'true'; }
        function currentRole() { return localStorage.getItem('userRole') || null; }
        function redirectToLogin() { window.location.href = appRoutes.login; }
        function applyRouteGuards() { if (!isLoggedIn() || currentRole() !== 'student') redirectToLogin(); }
        function setupLogoutButton() {
            const logoutLink = document.getElementById('logoutLink');
            if (!logoutLink) return;
            logoutLink.addEventListener('click', function (event) { event.preventDefault(); localStorage.setItem('isLoggedIn', 'false'); localStorage.removeItem('userRole'); redirectToLogin(); });
        }
        document.addEventListener('DOMContentLoaded', function () { applyRouteGuards(); setupLogoutButton(); var savedPhoto = localStorage.getItem('profilePhoto'); if (savedPhoto) { var avatar = document.getElementById('riwayatAvatar'); if (avatar) avatar.src = savedPhoto; } });
        window.addEventListener('storage', (e) => {
            if (e.key === 'appTheme' && window.appI18n) window.appI18n.applyTheme();
            else if (e.key === 'appLanguage' && window.appI18n) window.appI18n.applyTranslation();
            else if (e.key === 'profilePhoto') { var avatar = document.getElementById('riwayatAvatar'); if (avatar) avatar.src = e.newValue || avatar.src; }
        });
    })();
    </script>
    <!-- Rapor Modal -->
    <div id="raporOverlay" class="fixed inset-0 z-[100] hidden toggle-overlay bg-overlay/60 backdrop-blur-sm">
        <div class="min-h-full flex items-center justify-center p-3 md:p-6 toggle-modal">
            <div class="glass-panel rounded-2xl w-full max-w-4xl max-h-[92vh] overflow-y-auto" id="raporContent" style="scrollbar-width:thin;"></div>
        </div>
    </div>
    <div id="langToggle" style="position:fixed;bottom:72px;right:16px;z-index:9999;display:flex;gap:4px;background:rgb(var(--surface));padding:4px;border-radius:8px;border:1px solid rgb(var(--border));box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <button onclick="if(window.appI18n){window.appI18n.setLanguage('id')}" id="langBtnId" style="padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:none;background:var(--primary,#047857);color:#fff;">ID</button>
        <button onclick="if(window.appI18n){window.appI18n.setLanguage('en')}" id="langBtnEn" style="padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:none;background:transparent;color:var(--text,#1a1a2e);">EN</button>
    </div>
    <script>(function(){var lang=localStorage.getItem('appLanguage')||'id';var bId=document.getElementById('langBtnId');var bEn=document.getElementById('langBtnEn');if(lang==='en'){bId.style.background='transparent';bId.style.color='var(--text,#1a1a2e)';bEn.style.background='var(--primary,#bb86fc)';bEn.style.color='#fff';}else{bEn.style.background='transparent';bEn.style.color='var(--text,#1a1a2e)';bId.style.background='var(--primary,#bb86fc)';bId.style.color='#fff';}})();</script>
    <script>
    (function(){
        var bulanIndo = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        var aiInsights = [
            'Kemampuan akad meningkat signifikan. Fokus pada penguasaan akad Musyarakah dan Wadiah.',
            'Mulai menunjukkan pemahaman yang baik tentang kepatuhan syariah. Perkuat analisis risiko fraud.',
            'Kompetensi semakin merata di seluruh akad. Kepatuhan syariah terus terjaga dengan baik.',
            'Perlu penguatan pada akad Mudharabah dan pemahaman nisbah bagi hasil.',
            'Progres stabil. Disarankan memperbanyak simulasi akad Murabahah untuk meningkatkan ketelitian.',
            'Penguasaan konsep Wadiah sangat baik. Terus tingkatkan kecepatan respons dalam simulasi.',
            'Skor kepatuhan syariah naik 12% dari bulan lalu. Pertahankan konsistensi ini.',
            'Identifikasi gharar dan fraud semakin tajam. Tantangan selanjutnya adalah akad Musyarakah kompleks.',
            'Kinerja cukup baik namun masih terdapat kesalahan teknis pada pencatatan akad.'
        ];

        function initEvaluationHistory() {
            var raw = localStorage.getItem('evaluationHistory');
            if (raw) { try { return JSON.parse(raw); } catch(e) {} }
            var now = new Date(); var data = [];
            for (var m = 2; m >= 0; m--) {
                var d = new Date(now.getFullYear(), now.getMonth() - m, 1);
                var base = 60 + Math.floor(Math.random() * 25);
                var l1 = Math.min(100, base + Math.floor(Math.random() * 20));
                var l2 = Math.min(100, Math.max(40, base - 5 + Math.floor(Math.random() * 20)));
                var l3 = Math.min(100, Math.max(30, base - 10 + Math.floor(Math.random() * 20)));
                var l4 = Math.min(100, Math.max(20, base - 20 + Math.floor(Math.random() * 25)));
                var overall = Math.round((l1 + l2 + l3 + l4) / 4);
                data.push({ month: d.getMonth(), year: d.getFullYear(), levels: { '1': l1, '2': l2, '3': l3, '4': l4, '5': 0 }, overall: overall, aiIndex: Math.floor(Math.random() * aiInsights.length) });
            }
            localStorage.setItem('evaluationHistory', JSON.stringify(data));
            return data;
        }

        function syncWithCurrentScores(history) {
            var raw = localStorage.getItem('unlockedScores');
            if (!raw) return history;
            var current; try { current = JSON.parse(raw); } catch(e) { return history; }
            if (history.length === 0) return history;
            var latest = history[history.length - 1]; var changed = false;
            for (var k in current) { if (current[k] && (!latest.levels[k] || current[k] > latest.levels[k])) { latest.levels[k] = current[k]; changed = true; } }
            var vals = []; for (var k2 in latest.levels) { if (latest.levels[k2] > 0) vals.push(latest.levels[k2]); }
            if (vals.length > 0) { var sum = 0; for (var i = 0; i < vals.length; i++) sum += vals[i]; var newOverall = Math.round(sum / vals.length); if (newOverall !== latest.overall) { latest.overall = newOverall; changed = true; } }
            var now = new Date(); var last = history[history.length - 1];
            if (last.month !== now.getMonth() || last.year !== now.getFullYear()) {
                var newEntry = { month: now.getMonth(), year: now.getFullYear(), levels: JSON.parse(JSON.stringify(last.levels)), overall: last.overall, aiIndex: Math.floor(Math.random() * aiInsights.length) };
                history.push(newEntry); changed = true;
            }
            if (changed) localStorage.setItem('evaluationHistory', JSON.stringify(history));
            return history;
        }

        function renderRapor(history) {
            var levels = []; if (history.length > 0) levels = history[history.length - 1].levels;
            var latest = history[history.length - 1] || null; var overall = latest ? latest.overall : 0;
            var trend = 0; if (history.length >= 2) trend = overall - history[history.length - 2].overall;
            var completed = 0; for (var k in levels) { if (levels[k] >= 70) completed++; }
            var totalLevels = Object.keys(levels).length;
            var html = '';
            html += '<div class="sticky top-0 z-10 bg-charcoal-surface/90 backdrop-blur-md border-b border-outline-variant/30 rounded-t-2xl p-5 md:p-6 flex items-center justify-between">';
            html += '<div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center"><span class="material-symbols-outlined text-primary">assignment</span></div><div><h2 class="font-headline-md text-[20px] text-ivory-text font-bold">Rapor Kompetensi</h2><p class="text-xs text-on-surface-variant mt-0.5">Perbankan Syariah &mdash; Evaluasi Keseluruhan</p></div></div>';
            html += '<button onclick="window.closeRapor()" class="w-8 h-8 rounded-lg bg-surface-container-hover flex items-center justify-center text-on-surface-variant hover:text-ivory-text transition-colors"><span class="material-symbols-outlined text-[20px]">close</span></button></div>';
            html += '<div class="p-5 md:p-6 space-y-6">';
            html += '<div class="bg-gradient-to-br from-sharia-green-deep/60 to-surface-container-low rounded-xl p-5 md:p-6 border border-primary/10">';
            html += '<div class="flex flex-col md:flex-row md:items-center gap-6"><div class="flex-shrink-0 w-24 h-24 rounded-full border-4 border-primary/30 flex items-center justify-center bg-surface-container-low"><span class="text-3xl font-bold text-primary">' + overall + '</span></div>';
            html += '<div class="flex-1"><div class="flex items-center gap-3 mb-2"><span class="text-lg font-bold text-ivory-text">Skor Kompetensi Keseluruhan</span>';
            if (trend > 0) html += '<span class="text-xs bg-primary/20 text-primary px-2 py-0.5 rounded-full flex items-center gap-1">&uarr; +' + trend + '</span>';
            else if (trend < 0) html += '<span class="text-xs bg-error/20 text-error px-2 py-0.5 rounded-full flex items-center gap-1">&darr; ' + trend + '</span>';
            html += '</div><div class="flex flex-wrap gap-4 text-sm"><div><span class="text-on-surface-variant">Level Terselesaikan: </span><span class="text-ivory-text font-bold">' + completed + '/' + totalLevels + '</span></div><div><span class="text-on-surface-variant">Total Evaluasi: </span><span class="text-ivory-text font-bold">' + history.length + ' bulan</span></div></div>';
            html += '<div class="mt-3 w-full bg-outline-variant/30 h-2 rounded-full overflow-hidden"><div class="h-full rounded-full bg-primary" style="width:' + overall + '%"></div></div></div></div></div>';
            html += '<div><h3 class="font-bold text-ivory-text mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-primary">timeline</span> Analisis Perkembangan Bulanan</h3><div class="space-y-4">';
            for (var i = 0; i < history.length; i++) {
                var h = history[i]; var monthName = bulanIndo[h.month]; var isLatest = (i === history.length - 1);
                var scoreColor = h.overall >= 80 ? 'text-primary' : (h.overall >= 60 ? 'text-warning-amber' : 'text-error');
                html += '<div class="rapor-month-card bg-surface-container-low rounded-xl p-4 md:p-5 border border-outline-variant/10 ' + (isLatest ? 'ring-1 ring-primary/30' : '') + '">';
                html += '<div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-3"><div class="flex items-center gap-3"><div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-[18px] text-primary">calendar_month</span></div><div><span class="text-sm font-bold text-ivory-text">' + monthName + ' ' + h.year + '</span>'; if (isLatest) html += '<span class="ml-2 text-[10px] bg-primary/20 text-primary px-1.5 py-0.5 rounded-full font-bold">Terbaru</span>'; html += '</div></div><span class="text-xl font-bold ' + scoreColor + '">' + h.overall + '<span class="text-xs text-on-surface-variant font-normal">/100</span></span></div>';
                html += '<div class="grid grid-cols-2 md:grid-cols-5 gap-2 mb-3">';
                var levelNames = { '1':'Mudharabah','2':'Murabahah','3':'Musyarakah','4':'Wadiah','5':'Kepatuhan Syariah' };
                for (var lid = 1; lid <= 5; lid++) { var ls = h.levels[lid] || 0; var lColor = ls >= 70 ? 'text-primary' : (ls >= 40 ? 'text-warning-amber' : 'text-on-surface-variant'); html += '<div class="bg-surface-container/60 rounded-lg p-2 text-center"><div class="text-[10px] text-on-surface-variant">' + levelNames[lid] + '</div><div class="text-sm font-bold ' + lColor + '">' + (ls > 0 ? ls : '-') + '</div></div>'; }
                html += '</div>';
                var insight = aiInsights[h.aiIndex] || aiInsights[0];
                html += '<div class="bg-surface/40 rounded-lg p-3 border-l-2 border-primary"><div class="flex items-center gap-1.5 mb-1"><span class="material-symbols-outlined text-[14px] text-primary">auto_awesome</span><span class="text-[10px] text-primary font-bold uppercase tracking-wider">Analisis AI</span></div><p class="text-xs text-on-surface-variant leading-relaxed">"' + insight + '"</p></div></div>';
            }
            html += '</div></div>';
            html += '<div class="bg-surface-container-low rounded-xl p-4 md:p-5 border border-outline-variant/10"><h3 class="font-bold text-ivory-text mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-secondary">donut_small</span> Rincian Kompetensi per Akad</h3>';
            var curLevels = latest ? latest.levels : {}; var levelNames2 = { '1':'Akad Mudharabah','2':'Akad Murabahah','3':'Akad Musyarakah','4':'Akad Wadiah','5':'Kepatuhan Syariah' };
            var levelIcons = { '1':'handshake','2':'shopping_cart','3':'groups','4':'savings','5':'verified' }; var levelColors = { '1':'primary','2':'secondary','3':'tertiary','4':'warning-amber','5':'primary' };
            for (var lid2 = 1; lid2 <= 5; lid2++) { var sc = curLevels[lid2] || 0; var col = levelColors[lid2]; var ic = levelIcons[lid2]; var pct = Math.min(100, sc); var badge = sc >= 70 ? 'LULUS' : (sc > 0 ? 'Dalam Proses' : 'Belum'); var badgeColor = sc >= 70 ? 'bg-' + col + '/20 text-' + col : 'bg-on-surface-variant/10 text-on-surface-variant'; html += '<div class="flex items-center gap-3 py-3 border-b border-outline-variant/10 last:border-0"><div class="w-9 h-9 rounded-lg bg-' + col + '/10 flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-[18px] text-' + col + '">' + ic + '</span></div><div class="flex-1 min-w-0"><div class="flex items-center justify-between mb-1"><span class="text-sm text-ivory-text font-medium truncate">' + levelNames2[lid2] + '</span><span class="text-xs font-bold text-' + col + '">' + (sc > 0 ? sc : '-') + '</span></div><div class="w-full bg-outline-variant/30 h-1.5 rounded-full overflow-hidden"><div class="h-full rounded-full bg-' + col + '" style="width:' + pct + '%"></div></div></div><span class="text-[10px] font-bold px-2 py-0.5 rounded-full flex-shrink-0 ' + badgeColor + '">' + badge + '</span></div>'; }
            html += '</div>';
            var latestInsight = latest ? aiInsights[latest.aiIndex] : aiInsights[0];
            html += '<div class="bg-gradient-to-br from-primary/5 to-surface-container-low rounded-xl p-4 md:p-5 border border-primary/10"><h3 class="font-bold text-ivory-text mb-2 flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-primary">tips_and_updates</span> Rekomendasi AI</h3><p class="text-sm text-on-surface-variant leading-relaxed">"' + latestInsight + '"</p><div class="mt-3 flex items-center gap-2 text-[11px] text-on-surface-variant"><span class="material-symbols-outlined text-[14px]">schedule</span> Terakhir diperbarui: ' + (latest ? bulanIndo[latest.month] + ' ' + latest.year : '-') + '</div></div>';
            html += '</div>';
            document.getElementById('raporContent').innerHTML = html;
        }

        window.openRapor = function() { var history = initEvaluationHistory(); history = syncWithCurrentScores(history); renderRapor(history); ToggleEngine.modal('raporOverlay', { force: true }); };
        window.closeRapor = function() { ToggleEngine.modal('raporOverlay', { force: false }); };

        window.downloadLaporan = function() {
            var history = initEvaluationHistory(); history = syncWithCurrentScores(history); var latest = history[history.length - 1] || null; var allMonths = bulanIndo;
            var levelsCompleted = 0; var totalLevels = 5; if (latest) { for (var k in latest.levels) { if (latest.levels[k] >= 70) levelsCompleted++; } }
            var overall = latest ? latest.overall : 0; var trend = 0; if (history.length >= 2) trend = overall - history[history.length - 2].overall;
            var levelNames = { '1':'Akad Mudharabah','2':'Akad Murabahah','3':'Akad Musyarakah','4':'Akad Wadiah','5':'Kepatuhan Syariah' };
            var now = new Date(); var dateStr = now.getDate() + ' ' + allMonths[now.getMonth()] + ' ' + now.getFullYear();
            var doc = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Laporan Kompetensi - SmartBank AI</title>';
            doc += '<style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:"Segoe UI",Arial,sans-serif;background:#f5f5f0;color:#1a1a1a;padding:40px;max-width:900px;margin:auto}.header{text-align:center;margin-bottom:32px;padding-bottom:24px;border-bottom:3px solid #226a53}.header h1{font-size:24px;color:#226a53;margin-bottom:4px}.header p{color:#666;font-size:13px}.overview{background:#fff;border-radius:12px;padding:24px;margin-bottom:24px;box-shadow:0 2px 8px rgba(0,0,0,0.06);display:flex;align-items:center;gap:24px}.overview .circle{width:80px;height:80px;border-radius:50%;border:4px solid #226a53;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;color:#226a53;flex-shrink:0}.overview .info h2{font-size:18px;margin-bottom:4px}.overview .info .meta{color:#666;font-size:13px}.overview .info .trend{font-size:12px;color:#226a53;margin-top:4px}table{width:100%;border-collapse:collapse;margin-bottom:24px}th,td{padding:10px 14px;text-align:left;font-size:13px;border-bottom:1px solid #e0e0d8}th{background:#f0f0eb;color:#333;font-weight:600;font-size:11px;text-transform:uppercase;letter-spacing:0.05em}tr:hover{background:#fafaf5}.badge{display:inline-block;padding:2px 10px;border-radius:10px;font-size:11px;font-weight:600}.badge-green{background:#dff0e8;color:#226a53}.badge-amber{background:#fff3d6;color:#b8860b}.badge-gray{background:#e8e8e4;color:#888}.bar{height:8px;background:#e0e0d8;border-radius:4px;overflow:hidden;margin-top:4px}.bar-fill{height:100%;border-radius:4px}.section-title{font-size:16px;color:#226a53;margin-bottom:12px;margin-top:24px;padding-bottom:8px;border-bottom:2px solid #e0e0d8}.ai-box{background:#f7faf8;border-left:4px solid #226a53;padding:14px 18px;border-radius:8px;margin-bottom:16px;font-size:13px;color:#444}.ai-box .label{font-size:10px;text-transform:uppercase;letter-spacing:0.08em;color:#226a53;font-weight:600;margin-bottom:4px}.breakdown-item{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid #ecece5}.breakdown-item:last-child{border:0}.breakdown-item .name{flex:1;font-size:13px}.breakdown-item .score{font-size:14px;font-weight:600;width:40px;text-align:right}.breakdown-item .bar-wrap{flex:2}.footer{text-align:center;margin-top:32px;padding-top:16px;border-top:1px solid #e0e0d8;font-size:11px;color:#999}@media print{body{padding:20px}.overview{break-inside:avoid}}</style></head><body>';
            doc += '<div class="header"><h1>Laporan Kompetensi Perbankan Syariah</h1><p>SmartBank AI &mdash; Virtual Laboratory</p><p style="margin-top:4px;font-size:12px;color:#999">Diterbitkan: ' + dateStr + '</p></div>';
            doc += '<div class="overview"><div class="circle">' + overall + '</div><div class="info"><h2>Skor Kompetensi Keseluruhan</h2><div class="meta">Level Terselesaikan: ' + levelsCompleted + '/' + totalLevels + ' &bull; Total Periode: ' + history.length + ' bulan</div>';
            if (trend > 0) doc += '<div class="trend">&#9650; Naik ' + trend + ' poin dari bulan sebelumnya</div>'; else if (trend < 0) doc += '<div class="trend" style="color:#c0392b">&#9660; Turun ' + Math.abs(trend) + ' poin dari bulan sebelumnya</div>'; else doc += '<div class="trend">Stabil dari bulan sebelumnya</div>';
            doc += '</div></div><h3 class="section-title">Riwayat Evaluasi Bulanan</h3><table><thead><tr><th>Periode</th><th>Mudharabah</th><th>Murabahah</th><th>Musyarakah</th><th>Wadiah</th><th>Kepatuhan</th><th>Rata-rata</th></tr></thead><tbody>';
            for (var i = 0; i < history.length; i++) { var h = history[i]; doc += '<tr><td><strong>' + allMonths[h.month] + ' ' + h.year + '</strong></td>'; for (var lid = 1; lid <= 5; lid++) { var s = h.levels[lid] || 0; doc += '<td>' + (s > 0 ? s : '-') + '</td>'; } doc += '<td><strong>' + h.overall + '</strong></td></tr>'; }
            doc += '</tbody></table><h3 class="section-title">Analisis AI per Bulan</h3>';
            for (var i2 = 0; i2 < history.length; i2++) { var h2 = history[i2]; doc += '<div class="ai-box"><div class="label">' + allMonths[h2.month] + ' ' + h2.year + '</div><p>"' + aiInsights[h2.aiIndex] + '"</p></div>'; }
            doc += '<h3 class="section-title">Rincian Kompetensi per Akad</h3>'; var curLevels = latest ? latest.levels : {};
            for (var lid2 = 1; lid2 <= 5; lid2++) { var sc = curLevels[lid2] || 0; var pct = Math.min(100, sc); var color = sc >= 70 ? '#226a53' : (sc >= 40 ? '#b8860b' : '#999'); var badge = sc >= 70 ? '<span class="badge badge-green">LULUS</span>' : (sc > 0 ? '<span class="badge badge-amber">Dalam Proses</span>' : '<span class="badge badge-gray">Belum</span>'); doc += '<div class="breakdown-item"><div class="name">' + levelNames[lid2] + '</div><div class="bar-wrap"><div class="bar"><div class="bar-fill" style="width:' + pct + '%;background:' + color + '"></div></div></div><div class="score" style="color:' + color + '">' + (sc > 0 ? sc : '-') + '</div><div>' + badge + '</div></div>'; }
            if (latest) { var rec = aiInsights[latest.aiIndex] || aiInsights[0]; doc += '<h3 class="section-title">Rekomendasi AI</h3><div class="ai-box"><p>"' + rec + '"</p></div>'; }
            doc += '<div class="footer">Laporan ini digenerate otomatis oleh SmartBank AI &mdash; Data diperbarui setiap bulan</div></body></html>';
            var blob = new Blob([doc], { type: 'text/html' }); var url = URL.createObjectURL(blob); var a = document.createElement('a'); a.href = url; a.download = 'Laporan_Kompetensi_' + now.getFullYear() + '_' + (now.getMonth()+1) + '.html'; document.body.appendChild(a); a.click(); document.body.removeChild(a); URL.revokeObjectURL(url);
        };

        document.addEventListener('DOMContentLoaded', function() { var history = initEvaluationHistory(); syncWithCurrentScores(history); });
    })();
    </script>
<?php include '../includes/footer-common.php'; ?>
