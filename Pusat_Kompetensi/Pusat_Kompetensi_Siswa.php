<?php
$activePage = 'kompetensi';
$pageTitle = 'Pusat Kompetensi | SmartBank AI';
$role = 'siswa';
$showFab = false;
?>
<!DOCTYPE html>
<html lang="id">
<script>(function(){var t=localStorage.getItem('appTheme');document.documentElement.classList.toggle('dark',t!=='light')})()</script>
<head>
<?php include '../includes/config.php'; ?>
<style>
    .skill-node-active { box-shadow: 0 0 15px rgba(var(--primary), 0.25); }
    .progress-ring { transition: stroke-dashoffset 0.35s; transform: rotate(-90deg); transform-origin: 50% 50%; }
    .cert-border { background: linear-gradient(135deg, rgb(var(--primary)), rgb(var(--secondary)), rgb(var(--primary))); padding: 3px; border-radius: 16px; }
    .cert-inner { background: rgb(var(--surface)); border-radius: 13px; position: relative; overflow: hidden; }
    .cert-inner::before { content: ''; position: absolute; inset: 0; background: repeating-conic-gradient(from 0deg, rgba(var(--primary),0.03) 0deg 90deg, transparent 90deg 180deg) 0 0 / 40px 40px; pointer-events: none; }
    .cert-corner { position: absolute; width: 60px; height: 60px; border-color: rgba(var(--primary), 0.25); }
    .cert-corner-tl { top: 12px; left: 12px; border-top: 2px solid; border-left: 2px solid; border-radius: 4px 0 0 0; }
    .cert-corner-tr { top: 12px; right: 12px; border-top: 2px solid; border-right: 2px solid; border-radius: 0 4px 0 0; }
    .cert-corner-bl { bottom: 12px; left: 12px; border-bottom: 2px solid; border-left: 2px solid; border-radius: 0 0 0 4px; }
    .cert-corner-br { bottom: 12px; right: 12px; border-bottom: 2px solid; border-right: 2px solid; border-radius: 0 0 4px 0; }
    .cert-stamp { width: 90px; height: 90px; border-radius: 50%; border: 3px solid rgba(var(--secondary), 0.5); display: flex; align-items: center; justify-content: center; font-size: 9px; font-weight: 700; color: rgb(var(--secondary)); text-align: center; line-height: 1.2; transform: rotate(-15deg); position: relative; }
    .cert-stamp::after { content: ''; position: absolute; inset: -6px; border-radius: 50%; border: 1.5px dashed rgba(230,193,131,0.3); }
    .cert-glow { box-shadow: 0 0 40px rgba(142,213,185,0.1), 0 0 80px rgba(142,213,185,0.05); }
    .cert-divider { height: 1px; background: linear-gradient(to right, transparent, rgba(142,213,185,0.3), rgba(230,193,131,0.3), transparent); }
    @keyframes certFadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    .cert-animate { animation: certFadeIn 0.4s ease forwards; }
</style>
</head>
<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
    <!-- Main Canvas -->
    <main class="md:ml-[280px] pt-20 pb-24 md:pb-12 px-margin-mobile md:px-margin-desktop min-h-screen">
        <div class="pt-0 px-0 md:px-0 max-w-7xl mx-auto">
            <!-- Hero Stats Bento -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-12">
                <div class="lg:col-span-8 glass-card rounded-2xl p-6 md:p-8 relative overflow-hidden group">
                    <div id="heroStatsContent" class="relative z-10"></div>
                </div>
                <div id="certBadgeContainer" class="lg:col-span-4 flex flex-col gap-6"></div>
            </section>
            <!-- Skill Tree / Grid Section -->
            <section class="mb-12">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="font-headline-md text-headline-md text-ivory-text" data-i18n="kompetensi.skill_tree.title">Pohon Kompetensi Syariah</h3>
                        <p class="text-on-surface-variant text-sm" data-i18n="kompetensi.skill_tree.desc">Visualisasi penguasaan konsep perbankan syariah Anda.</p>
                    </div>
                    <div class="hidden sm:flex gap-2">
                        <button class="bg-surface-container-high px-4 py-2 rounded-lg text-xs font-bold border border-outline-variant" data-i18n="kompetensi.skill_tree.filter_all">Filter: Semua</button>
                        <button class="bg-primary/10 text-primary px-4 py-2 rounded-lg text-xs font-bold border border-primary/30" data-i18n="kompetensi.skill_tree.level_intermediate">Level: Intermediate</button>
                    </div>
                </div>
                <div id="skillTreeContent" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
            </section>
            <!-- Learning Path Detail Section -->
            <section class="mb-12">
                <div class="glass-card rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-center gap-6 md:gap-10 border border-primary/20">
                    <div class="w-full md:w-1/3 text-center">
                            <div class="relative inline-block">
                                <div class="w-36 h-36 md:w-48 md:h-48 rounded-full border-8 border-primary/20 flex items-center justify-center">
                                    <div class="text-center">
                                        <span class="text-3xl md:text-5xl font-bold text-primary" id="materiSelesai">0</span>
                                        <p class="text-xs text-on-surface-variant font-label-caps" data-i18n="kompetensi.learning_path.materi_selesai">Materi Selesai</p>
                                    </div>
                                </div>
                                <div class="absolute -top-2 -right-2 bg-secondary text-on-secondary px-3 py-1 rounded-full text-xs font-bold shadow-lg" id="levelBadge">LEVEL 1</div>
                            </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-headline-md text-headline-md text-ivory-text mb-2" id="learningPathTitle">Target Berikutnya: Mulai Skenario Pertama</h3>
                        <p class="text-on-surface-variant mb-6" id="learningPathDesc">Selesaikan simulasi dan quiz untuk membuka level dan skill baru.</p>
                        <div class="space-y-4" id="learningPathItems">
                            <!-- Diisi oleh JS dari data nyata -->
                            <div class="flex items-center gap-4 opacity-60">
                                <div class="w-10 h-10 rounded bg-surface-container-high flex items-center justify-center text-on-surface-variant">
                                    <span class="material-symbols-outlined">hourglass_empty</span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between mb-1">
                                        <span class="text-sm font-bold text-on-surface-variant">Selesaikan simulasi pertama Anda</span>
                                        <span class="text-xs text-on-surface-variant font-bold">0/1</span>
                                    </div>
                                    <div class="h-1 bg-surface-container-highest rounded-full overflow-hidden"><div class="w-0 h-full bg-primary" style="width:0%"></div></div>
                                </div>
                            </div>
                        </div>
                        <button class="mt-8 bg-primary text-on-primary px-8 py-3 rounded-lg font-bold flex items-center gap-2 transition-transform hover:scale-105 active:scale-95" data-i18n="kompetensi.learning_path.btn" data-i18n-attr="html">
                            Lanjutkan Belajar <span class="material-symbols-outlined" data-icon="arrow_forward">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </section>
            <!-- Level Progression Widget -->
            <section class="mb-12">
                <div class="glass-card rounded-2xl p-6 md:p-8 border border-primary/10">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">stadia_controller</span>
                        </div>
                        <div>
                            <h3 class="font-headline-md text-[20px] text-ivory-text">Level Progresi Kompetensi</h3>
                            <p class="text-xs text-on-surface-variant mt-0.5">5 Level pembelajaran syariah bertahap</p>
                        </div>
                    </div>
                    <div id="levelGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4"></div>
                    <div class="mt-6 flex justify-center hidden" id="continueBtnWrapper">
                        <button id="continueBtn" onclick="window.openLevelModal(5)" class="bg-primary text-on-primary px-8 py-3 rounded-lg font-bold flex items-center gap-2 transition-transform hover:scale-105 active:scale-95 text-sm">
                            Lanjutkan Belajar <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </section>
        </div>
    </main>
    <!-- AI Supervisor Feedback (Floating Element) -->
    <div class="toggle-panel fixed bottom-24 right-6 md:bottom-8 md:right-8 z-50 max-w-xs" id="ai-feedback">
        <div class="glass-card p-6 rounded-2xl shadow-2xl border border-primary/40 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary to-secondary"></div>
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-sharia-green-deep flex items-center justify-center shrink-0 border border-primary/50">
                    <span class="material-symbols-outlined text-primary text-xl" data-icon="robot_2">robot_2</span>
                </div>
                <div>
                    <p class="text-[10px] font-label-caps text-primary tracking-widest mb-1" data-i18n="kompetensi.ai_feedback.title">AI SUPERVISOR</p>
                    <p class="text-sm text-ivory-text leading-relaxed" id="supervisorKompetensi">
                        "Belum ada data simulasi. Mulai simulasi untuk melihat perkembangan kompetensi Anda."
                    </p>
                </div>
            </div>
            <button class="absolute top-2 right-2 text-on-surface-variant hover:text-white" onclick="ToggleEngine.panel('ai-feedback', { force: false })">
                <span class="material-symbols-outlined text-sm" data-icon="close">close</span>
            </button>
        </div>
    </div>
<?php include '../includes/mobile-nav.php'; ?>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                ToggleEngine.panel('ai-feedback', { force: true });
            }, 2000);
        });
    </script>
    <script>
    (function () {
        const appRoutes = {
            login: '../Login/login.php',
            student: {
                dashboard: '../Dashboard_Siswa/Dashboard_siswa.php',
                simulasi: '../Simulasi/Pilih_Role.php',
                kompetensi: 'Pusat_Kompetensi_Siswa.php',
                riwayat: '../Riwayat/Riwayat_Siswa.php',
                setting: '../Setting/Setting_Siswa.php'
            }
        };

        function isLoggedIn() { return localStorage.getItem('isLoggedIn') === 'true'; }
        function currentRole() { return localStorage.getItem('userRole') || null; }
        function redirectToLogin() { window.location.href = appRoutes.login; }
        function applyRouteGuards() { if (!isLoggedIn() || currentRole() !== 'student') redirectToLogin(); }
        function setupLogoutButton() {
            const logoutLink = document.getElementById('logoutLink');
            if (!logoutLink) return;
            logoutLink.addEventListener('click', function (event) {
                event.preventDefault();
                localStorage.setItem('isLoggedIn', 'false');
                localStorage.removeItem('userRole');
                redirectToLogin();
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            applyRouteGuards();
            setupLogoutButton();
            var userName = localStorage.getItem('currentUser');
            var nameEl = document.getElementById('sidebarProfileName');
            if (userName && nameEl) nameEl.textContent = userName;
            var savedPhoto = localStorage.getItem('profilePhoto');
            if (savedPhoto) {
                var img = document.getElementById('kompetensiProfileImg');
                if (img) img.src = savedPhoto;
            }
        });
    })();

    window.addEventListener('storage', (e) => {
        if (e.key === 'appTheme' && window.appI18n) window.appI18n.applyTheme();
        else if (e.key === 'appLanguage' && window.appI18n) window.appI18n.applyTranslation();
    });
    </script>
    <script>
    (function() {
        var SKILL_KEY = 'lidm_skill_tree';
        var HERO_KEY = 'lidm_hero_stats';

        // Data berasal dari LIDM data layer — semua default = 0
        var DEFAULT_SKILLS = window.LIDM ? window.LIDM.DEFAULT_SKILLS : [
            { id:'skill_1', title:'Murabahah', description:'Transaksi jual beli dengan margin keuntungan yang disepakati.', icon:'handshake', color:'primary', status:'Belum', filledDots:0, locked:false },
            { id:'skill_2', title:'Musyarakah', description:'Kerja sama antara bank dan nasabah dengan modal bersama.', icon:'groups', color:'primary', status:'Belum', filledDots:0, locked:false },
            { id:'skill_3', title:'Mudharabah', description:'Kerja sama usaha antara pemilik dana dan pengelola dana.', icon:'trending_up', color:'secondary', status:'Belum', filledDots:0, locked:false },
            { id:'skill_4', title:'Wadiah', description:'Akad penitipan barang atau dana yang harus dijaga dan dikembalikan.', icon:'account_balance_wallet', color:'primary', status:'Belum', filledDots:0, locked:false },
            { id:'skill_5', title:'Ijarah', description:'Akad pemindahan hak guna atas barang atau jasa.', icon:'contract', color:'secondary', status:'Belum', filledDots:0, locked:false },
            { id:'skill_6', title:'AML & Compliance', description:'Pencegahan pencucian uang dan kepatuhan regulasi.', icon:'gavel', color:'warning-amber', status:'Belum', filledDots:0, locked:false },
            { id:'skill_7', title:'Auditor Syariah', description:'Pemeriksaan kepatuhan syariah dalam operasional perbankan.', icon:'fact_check', color:'primary', status:'Belum', filledDots:0, locked:false },
            { id:'skill_8', title:'Financing Analyst', description:'Analisis kelayakan pembiayaan dan risiko kredit.', icon:'query_stats', color:'secondary', status:'Belum', filledDots:0, locked:false }
        ];

        var DEFAULT_HERO = { complianceIndex: 0, skills: [
            { name:'Kepatuhan Syariah', score:0, color:'primary', description:'Kemampuan mengidentifikasi akad & larangan riba.' },
            { name:'Komunikasi', score:0, color:'secondary', description:'Efektivitas dalam melayani nasabah virtual.' },
            { name:'Ketelitian', score:0, color:'tertiary', description:'Akurasi data input dan deteksi fraud.' }
        ] };

        function loadData(key, fallback) {
            var stored = localStorage.getItem(key);
            if (stored) { try { return JSON.parse(stored); } catch(e) { return JSON.parse(JSON.stringify(fallback)); } }
            return JSON.parse(JSON.stringify(fallback));
        }

        function renderHeroStats() {
            var el = document.getElementById('heroStatsContent');
            if (!el) return;
            var data = loadData(HERO_KEY, DEFAULT_HERO);
            var ci = data.complianceIndex || 0;
            var skills = data.skills || [];
            var html = '<div class="flex justify-between items-start mb-8">' +
                '<div><p class="font-label-caps text-label-caps text-primary mb-1">PROFIL KEMAMPUAN</p><h3 class="font-headline-md text-headline-md text-ivory-text">Analisis Holistik</h3></div>' +
                '<div class="text-right"><span class="text-4xl font-bold text-primary">' + ci + '<span class="text-lg text-on-surface-variant">/100</span></span><p class="text-[10px] text-on-surface-variant font-label-caps mt-1">COMPLIANCE INDEX</p></div>' +
                '</div><div class="grid grid-cols-1 md:grid-cols-3 gap-8">';
            for (var i = 0; i < skills.length; i++) {
                var s = skills[i];
                var circumference = 282.7;
                var offset = circumference - (s.score / 100) * circumference;
                html += '<div class="flex flex-col items-center text-center">' +
                    '<div class="relative w-24 h-24 mb-4"><svg class="w-full h-full" viewbox="0 0 100 100">' +
                    '<circle cx="50" cy="50" fill="none" r="45" stroke="rgba(var(--border),0.15)" stroke-width="8"></circle>' +
                    '<circle class="text-' + s.color + ' progress-ring" cx="50" cy="50" fill="none" r="45" stroke="currentColor" stroke-dasharray="' + circumference + '" stroke-dashoffset="' + offset + '" stroke-width="8"></circle></svg>' +
                    '<div class="absolute inset-0 flex items-center justify-center font-bold text-lg">' + s.score + '%</div></div>' +
                    '<h4 class="font-bold text-ivory-text mb-1">' + s.name + '</h4>' +
                    '<p class="text-xs text-on-surface-variant px-4">' + s.description + '</p></div>';
            }
            html += '</div>';
            el.innerHTML = html;
        }

        function renderSkillTree() {
            var el = document.getElementById('skillTreeContent');
            if (!el) return;
            var all = loadData(SKILL_KEY, DEFAULT_SKILLS);
            var colorMap = { primary:'primary', secondary:'secondary', tertiary:'tertiary', 'warning-amber':'warning-amber' };
            var html = '';
            for (var i = 0; i < all.length; i++) {
                var sk = all[i];
                var c = colorMap[sk.color] || 'primary';
                var dotHtml = '';
                for (var d = 0; d < 4; d++) { dotHtml += '<span class="w-2 h-2 rounded-full ' + (d < sk.filledDots ? 'bg-' + c : 'bg-on-surface-variant/30') + '"></span>'; }
                var opacity = sk.locked ? 'opacity-60' : '';
                var borderClass = sk.locked ? 'border-on-surface-variant/20' : 'border-' + c;
                var statusBadge = sk.locked ? '<span class="material-symbols-outlined text-sm" data-icon="lock">lock</span>' : '<span class="font-label-caps text-[10px] text-' + c + ' bg-' + c + '/10 px-2 py-0.5 rounded">' + (sk.status || '').toUpperCase() + '</span>';
                var bgClass = sk.locked ? '' : 'border-b-2 ' + borderClass;
                var iconBg = sk.locked ? 'bg-surface-container-high text-on-surface-variant' : 'bg-' + c + '/10 text-' + c;
                html += '<div class="glass-card rounded-2xl p-6 ' + bgClass + ' skill-node-active transition-all hover:scale-[1.02] ' + opacity + '">' +
                    '<div class="w-12 h-12 rounded-xl ' + iconBg + ' flex items-center justify-center mb-4">' +
                    '<span class="material-symbols-outlined" data-icon="' + sk.icon + '">' + sk.icon + '</span></div>' +
                    '<h4 class="font-bold text-ivory-text text-lg">' + sk.title + '</h4>' +
                    '<p class="text-xs text-on-surface-variant mt-1 mb-4">' + sk.description + '</p>' +
                    '<div class="flex items-center justify-between"><div class="flex gap-1">' + dotHtml + '</div>' + statusBadge + '</div></div>';
            }
            el.innerHTML = html;
        }

        function updateSupervisorFromRiwayat() {
            var riwayat = window.LIDM ? window.LIDM.getRiwayat() : [];
            var el = document.getElementById('supervisorKompetensi');
            if (!el) return;
            if (riwayat.length === 0) {
                el.innerHTML = '"Belum ada data simulasi. Mulai simulasi untuk melihat perkembangan kompetensi Anda."';
                return;
            }
            var latest = riwayat[0];
            var msg = '';
            if (latest.komunikasi && latest.komunikasi < 50) msg = 'Tingkatkan komunikasi dengan salam Islami dan bahasa yang sopan.';
            else if (latest.kepatuhan && latest.kepatuhan < 50) msg = 'Perhatikan SOP verifikasi identitas dan kepatuhan syariah.';
            else if (latest.ketelitian && latest.ketelitian < 50) msg = 'Pastikan data nasabah dicatat dengan benar dan produk sesuai.';
            else if (latest.skor && latest.skor >= 80) msg = 'Performa sangat baik! Pertahankan dan tingkatkan ke level berikutnya.';
            else if (latest.feedback) msg = latest.feedback;
            else msg = 'Terus berlatih! Setiap simulasi meningkatkan kompetensi Anda.';
            el.innerHTML = '"' + msg + '"';
        }

        function updateLearningPath() {
            var riwayat = window.LIDM ? window.LIDM.getRiwayat() : [];
            var skor = window.LIDM ? window.LIDM.get(window.LIDM.KEYS.SKOR, 0) : 0;
            var level = window.LIDM ? window.LIDM.getLevel() : 1;
            var xp = window.LIDM ? window.LIDM.getXP() : 0;

            // Hitung jumlah quiz selesai (skor >= 70)
            var quizCount = 0;
            for (var qi = 1; qi <= 5; qi++) {
                if (unlockedScores[qi] && unlockedScores[qi] >= 70) quizCount++;
            }

            var materiSelesai = document.getElementById('materiSelesai');
            var levelBadge = document.getElementById('levelBadge');
            var titleEl = document.getElementById('learningPathTitle');
            var descEl = document.getElementById('learningPathDesc');
            var itemsEl = document.getElementById('learningPathItems');

            if (materiSelesai) materiSelesai.textContent = quizCount;
            if (levelBadge) levelBadge.textContent = 'LEVEL ' + level;

            // Target berikutnya berdasarkan progress
            var nextTarget = 'Mulai simulasi pertama Anda';
            var nextDesc = 'Selesaikan simulasi dan quiz untuk membuka level dan skill baru.';
            if (quizCount === 0) {
                nextTarget = 'Selesaikan skenario simulasi pertama';
                nextDesc = 'Buka halaman Simulasi dan pilih salah satu skenario.';
            } else if (quizCount < 3) {
                nextTarget = 'Selesaikan quiz level untuk naik level';
                nextDesc = 'Kumpulkan skor minimal 70 di setiap level quiz.';
            } else if (quizCount < 5) {
                nextTarget = 'Capai Level 5: Kepatuhan Syariah';
                nextDesc = 'Selesaikan Level 4 dengan skor minimal 80 untuk membuka Level 5.';
            } else {
                nextTarget = 'Semua level selesai! Coba skenario baru.';
                nextDesc = 'Anda telah menyelesaikan semua level. Tingkatkan skor untuk meraih sertifikat.';
            }
            if (titleEl) titleEl.textContent = 'Target Berikutnya: ' + nextTarget;
            if (descEl) descEl.textContent = nextDesc;

            // Learning path items
            var pathHtml = '';
            var items = [
                { label: 'Simulasi Selesai', done: riwayat.length, total: Math.max(riwayat.length, 1), color: 'primary' },
                { label: 'Quiz Level Lulus', done: quizCount, total: 5, color: 'secondary' },
                { label: 'Total XP', done: Math.min(xp, 2000), total: 2000, color: 'tertiary' },
            ];
            for (var pi = 0; pi < items.length; pi++) {
                var it = items[pi];
                var pct = it.total > 0 ? Math.min(100, Math.round((it.done / it.total) * 100)) : 0;
                var statusIcon = pct >= 100 ? 'check_circle' : (pct > 0 ? 'pending' : 'hourglass_empty');
                var statusColor = pct >= 100 ? it.color : 'text-on-surface-variant';
                var iconBg = pct >= 100 ? 'bg-' + it.color + '/20 text-' + it.color : 'bg-surface-container-high text-on-surface-variant';
                pathHtml += '<div class="flex items-center gap-4">' +
                    '<div class="w-10 h-10 rounded ' + iconBg + ' flex items-center justify-center">' +
                    '<span class="material-symbols-outlined">' + statusIcon + '</span></div>' +
                    '<div class="flex-1"><div class="flex justify-between mb-1">' +
                    '<span class="text-sm font-bold text-ivory-text">' + it.label + '</span>' +
                    '<span class="text-xs font-bold text-' + (pct >= 100 ? it.color : 'on-surface-variant') + '">' + it.done + '/' + it.total + '</span></div>' +
                    '<div class="h-1 bg-surface-container-highest rounded-full overflow-hidden"><div class="h-full rounded-full bg-' + it.color + '" style="width:' + pct + '%"></div></div></div></div>';
            }
            if (itemsEl) itemsEl.innerHTML = pathHtml;
        }

        document.addEventListener('DOMContentLoaded', function() { renderHeroStats(); renderSkillTree(); updateSupervisorFromRiwayat(); updateLearningPath(); });
        window.addEventListener('storage', function(e) { if (e.key === HERO_KEY) renderHeroStats(); if (e.key === SKILL_KEY) renderSkillTree(); });
    })();
    </script>
    <!-- Certificate Modal -->
    <div id="certModalOverlay" class="toggle-overlay fixed inset-0 z-[110] hidden items-center justify-center p-4 bg-overlay/60 backdrop-blur-sm">
        <div id="certModalContent" class="toggle-modal cert-animate w-full max-w-[560px]"></div>
    </div>
    <script>
    (function() {
        var CERTS_KEY = 'lidm_certificates';
        var container = document.getElementById('certBadgeContainer');
        var overlay = document.getElementById('certModalOverlay');
        var content = document.getElementById('certModalContent');

        var DEFAULT_CERTS = []; // Kosong — sertifikat hanya muncul jika earned

        function loadCerts() {
            var stored = localStorage.getItem(CERTS_KEY);
            if (stored) { try { return JSON.parse(stored); } catch (e) { return JSON.parse(JSON.stringify(DEFAULT_CERTS)); } }
            return JSON.parse(JSON.stringify(DEFAULT_CERTS));
        }

        function renderCertBadges() {
            if (!container) return;
            var all = loadCerts();
            var visible = all.filter(function(c) { return c.visible; });
            if (visible.length === 0) { container.innerHTML = '<div class="glass-card rounded-2xl p-6 text-center"><p class="text-xs text-on-surface-variant">Belum ada sertifikat tersedia.</p></div>'; return; }
            var colorMap = { primary: { border: 'border-primary', text: 'text-primary', bg: 'bg-primary/20' }, secondary: { border: 'border-secondary', text: 'text-secondary', bg: 'bg-secondary/20' }, tertiary: { border: 'border-tertiary', text: 'text-tertiary', bg: 'bg-tertiary/20' } };
            container.innerHTML = visible.map(function(c) {
                var cl = colorMap[c.color] || colorMap.primary;
                return '<div class="glass-card rounded-2xl p-6 flex-1 border-l-4 ' + cl.border + '">' +
                    '<div class="flex items-center justify-between mb-4">' +
                    '<span class="material-symbols-outlined text-3xl ' + cl.text + '" style="font-variation-settings: \'FILL\' 1;">' + c.icon + '</span>' +
                    '<span class="' + cl.bg + ' ' + cl.text + ' text-[10px] px-2 py-0.5 rounded font-bold uppercase">' + c.status + '</span></div>' +
                    '<h4 class="font-bold text-ivory-text">' + c.title + '</h4>' +
                    '<p class="text-xs text-on-surface-variant mt-1">' + c.description + '</p>' +
                    '<button onclick="window.viewCert(\'' + c.id + '\')" class="mt-4 ' + cl.text + ' text-xs font-bold flex items-center gap-1 hover:underline">Lihat Sertifikat <span class="material-symbols-outlined text-sm">open_in_new</span></button></div>';
            }).join('');
        }

        window.viewCert = function(id) {
            var all = loadCerts();
            var c = all.find(function(x) { return x.id === id; });
            if (!c) return;
            var studentName = 'Mahasiswa';
            try { var students = JSON.parse(localStorage.getItem('lidm_students')); if (students && students[0] && students[0].nama) studentName = students[0].nama; } catch (e) {}
            var date = new Date().toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
            var certNum = 'CERT-' + c.id.replace('cert_', '') + '-' + date.replace(/ /g, '').replace(/\//g, '');
            var cl = c.color === 'secondary' ? 'rgba(255,183,135,0.5), rgba(142,213,185,0.3)' : 'rgba(142,213,185,0.5), rgba(230,193,131,0.3)';
            content.innerHTML = '<div class="cert-border" style="background:linear-gradient(135deg, ' + cl + ');">' +
                '<div class="cert-inner p-8 md:p-10 text-center cert-glow">' +
                '<div class="cert-corner cert-corner-tl"></div><div class="cert-corner cert-corner-tr"></div>' +
                '<div class="cert-corner cert-corner-bl"></div><div class="cert-corner cert-corner-br"></div>' +
                '<div class="mb-4"><span class="material-symbols-outlined text-5xl" style="color:' + (c.color === 'secondary' ? 'rgb(var(--secondary))' : 'rgb(var(--primary))') + ';font-variation-settings:\'FILL\' 1;">' + c.icon + '</span></div>' +
                '<h2 class="text-2xl font-bold text-ivory-text mb-1">SERTIFIKAT</h2><div class="cert-divider my-4"></div>' +
                '<p class="text-sm text-on-surface-variant mb-2">Diberikan kepada</p>' +
                '<p class="text-xl font-bold text-ivory-text mb-1">' + studentName + '</p><div class="cert-divider my-4"></div>' +
                '<p class="text-sm text-on-surface-variant mb-1">Telah menyelesaikan</p>' +
                '<p class="text-lg font-bold" style="color:' + (c.color === 'secondary' ? 'rgb(var(--secondary))' : 'rgb(var(--primary))') + ';">' + c.title + '</p>' +
                '<p class="text-xs text-on-surface-variant mt-2">Level: ' + c.level + ' &middot; Skor: ' + c.score + '%</p><div class="cert-divider my-4"></div>' +
                '<div class="flex justify-between items-center text-[10px] text-on-surface-variant"><span>Tanggal: ' + date + '</span><span>No: ' + certNum + '</span></div>' +
                '<div class="mt-6 flex justify-center"><div class="cert-stamp">VERIFIED</div></div></div></div>' +
                '<button onclick="window.closeCertView()" class="mt-4 w-full py-2 bg-primary/10 text-primary text-xs font-bold rounded-lg hover:bg-primary/20 transition-all border border-primary/30">Tutup</button>';
            ToggleEngine.modal('certModalOverlay', { force: true });
        };

        window.closeCertView = function() { ToggleEngine.modal('certModalOverlay', { force: false }); };

        document.addEventListener('DOMContentLoaded', function() {
            renderCertBadges();
        });
    })();
    </script>
    <!-- Level Modal -->
    <div id="levelModalOverlay" class="toggle-overlay fixed inset-0 z-[100] hidden bg-overlay/60 backdrop-blur-sm">
        <div class="min-h-full flex items-center justify-center p-4" data-modal-content>
            <div class="glass-card rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 md:p-8" id="levelModalContent"></div>
        </div>
    </div>
    <div id="langToggle" style="position:fixed;bottom:72px;right:16px;z-index:9999;display:flex;gap:4px;background:rgb(var(--surface));padding:4px;border-radius:8px;border:1px solid rgb(var(--border));box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <button onclick="if(window.appI18n){window.appI18n.setLanguage('id')}" id="langBtnId" style="padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:none;background:var(--primary,#047857);color:#fff;">ID</button>
        <button onclick="if(window.appI18n){window.appI18n.setLanguage('en')}" id="langBtnEn" style="padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:none;background:transparent;color:var(--text,#1a1a2e);">EN</button>
    </div>
    <script>(function(){var lang=localStorage.getItem('appLanguage')||'id';var bId=document.getElementById('langBtnId');var bEn=document.getElementById('langBtnEn');if(lang==='en'){bId.style.background='transparent';bId.style.color='var(--text,#1a1a2e)';bEn.style.background='var(--primary,#bb86fc)';bEn.style.color='#fff';}else{bEn.style.background='transparent';bEn.style.color='var(--text,#1a1a2e)';bId.style.background='var(--primary,#bb86fc)';bId.style.color='#fff';}})();</script>
    <script>
    (function(){
        var DEFAULT_LEVELS = [
            { id:1, title:'Akad Mudharabah', desc:'Bagi hasil & usaha bersama', color:'primary', score:0, status:'terkunci', progress:0 },
            { id:2, title:'Akad Murabahah', desc:'Jual beli & margin', color:'secondary', score:0, status:'terkunci', progress:0 },
            { id:3, title:'Akad Musyarakah', desc:'Kerja sama modal', color:'tertiary', score:0, status:'terkunci', progress:0 },
            { id:4, title:'Akad Wadiah', desc:'Titipan & penitipan dana', color:'warning-amber', score:0, status:'terkunci', progress:0 },
            { id:5, title:'Kepatuhan Syariah', desc:'Regulasi & audit syariah', color:'', status:'terkunci', progress:0 }
        ];

        function loadLevelData() {
            var stored = localStorage.getItem('lidm_level_data');
            if (stored) { try { return JSON.parse(stored); } catch(e) { return JSON.parse(JSON.stringify(DEFAULT_LEVELS)); } }
            return JSON.parse(JSON.stringify(DEFAULT_LEVELS));
        }
        var levelData = loadLevelData();

        var levelContent = {
            1: {
                pembahasan: '<p class="mb-4"><strong>Akad Mudharabah</strong> adalah akad kerja sama usaha antara pemilik dana (shahibul mal) dan pengelola dana (mudharib). Keuntungan dibagi sesuai nisbah yang disepakati, sedangkan kerugian ditanggung pemilik dana jika bukan akibat kelalaian mudharib.</p><p class="mb-4">Dalam perbankan syariah, Mudharabah diterapkan pada produk tabungan dan investasi. Bank bertindak sebagai mudharib yang mengelola dana nasabah (shahibul mal) untuk kegiatan usaha yang halal dan produktif.</p><p class="mb-4">Rukun Mudharabah: 1) Pemilik dana, 2) Pengelola dana, 3) Modal, 4) Usaha, 5) Nisbah bagi hasil, 6) Sighat (ijab kabul).</p>',
                soal: [
                    { q:'Dalam akad Mudharabah, jika terjadi kerugian usaha dan bukan karena kelalaian mudharib, maka kerugian ditanggung oleh...', o:['Pemilik dana','Pengelola dana','Keduanya','Pihak ketiga'], a:0 },
                    { q:'Nisbah dalam Mudharabah berarti...', o:['Jumlah modal','Porsi bagi hasil','Jangka waktu','Nama akad'], a:1 },
                    { q:'Mudharib dalam akad Mudharabah adalah pihak yang...', o:['Menyediakan modal','Mengelola usaha','Menjadi penjamin','Mengawasi transaksi'], a:1 }
                ]
            },
            2: {
                pembahasan: '<p class="mb-4"><strong>Akad Murabahah</strong> adalah akad jual beli barang dengan harga perolehan ditambah margin keuntungan yang disepakati.</p>',
                soal: [
                    { q:'Ciri khas akad Murabahah adalah penjual harus...', o:['Merahasiakan harga pokok','Mengungkapkan harga perolehan','Menentukan harga sepihak','Memberi diskon besar'], a:1 },
                    { q:'Murabahah termasuk jenis akad...', o:['Titipan','Kerja sama','Jual beli','Sewa'], a:2 },
                    { q:'Dalam KPR Syariah, bank membeli rumah kemudian menjual ke nasabah dengan harga...', o:['Harga pasar','Harga pokok + margin','Harga lelang','Harga negotiable'], a:1 }
                ]
            },
            3: {
                pembahasan: '<p class="mb-4"><strong>Akad Musyarakah</strong> adalah akad kerja sama antara dua pihak atau lebih untuk suatu usaha tertentu, di mana masing-masing pihak memberikan kontribusi modal.</p>',
                soal: [
                    { q:'Dalam Musyarakah, pembagian kerugian dilakukan sesuai...', o:['Kesepakatan bersama','Porsi modal masing-masing','Proporsi keuntungan','Keputusan manager'], a:1 },
                    { q:'Perbedaan utama Mudharabah dan Musyarakah adalah...', o:['Jumlah modal','Pengelolaan usaha (1 pihak vs bersama)','Jangka waktu','Nisbah bagi hasil'], a:1 },
                    { q:'Syirkah al-inan adalah musyarakah di mana...', o:['Modal dan bagi hasil sama','Proporsi modal bisa berbeda','Tanpa modal','Hanya satu pihak aktif'], a:1 }
                ]
            },
            4: {
                pembahasan: '<p class="mb-4"><strong>Akad Wadiah</strong> adalah akad penitipan barang atau dana dari satu pihak kepada pihak lain untuk dijaga dan dikembalikan kapan saja.</p>',
                soal: [
                    { q:'Wadiah yad ad-dhamanah berarti bank...', o:['Tidak boleh menggunakan dana','Boleh menggunakan dana dan bertanggung jawab','Hanya menjaga dana','Menginvestasikan dana tanpa izin'], a:1 },
                    { q:'Bonus dari bank kepada nasabah Wadiah bersifat...', o:['Wajib','Sukarela','Bunga','Denda'], a:1 },
                    { q:'Tabungan syariah umumnya menggunakan akad...', o:['Murabahah','Musyarakah','Wadiah','Ijarah'], a:2 }
                ]
            },
            5: {
                pembahasan: '<p class="mb-4"><strong>Kepatuhan Syariah (Sharia Compliance)</strong> adalah kepatuhan bank syariah terhadap prinsip-prinsip Islam dalam seluruh operasionalnya.</p>',
                soal: [
                    { q:'DPS singkatan dari...', o:['Dana Pembiayaan Syariah','Dewan Pengawas Syariah','Dividen Produk Syariah','Daftar Produk Syariah'], a:1 },
                    { q:'Berikut yang termasuk pelanggaran syariah adalah...', o:['Bagi hasil sesuai nisbah','Menyebut margin sebagai bunga','Transparansi harga','Akad tertulis'], a:1 },
                    { q:'OJK mengatur kepatuhan syariah melalui...', o:['Fatwa MUI','POJK tentang Bank Syariah','Standar AAOIFI','Semua benar'], a:3 }
                ]
            }
        };

        var unlockedScores = window.LIDM ? window.LIDM.get( window.LIDM.KEYS.SCORES, window.LIDM.DEFAULT_SCORES) : JSON.parse(localStorage.getItem('unlockedScores') || '{}');
        function saveScores() { localStorage.setItem('unlockedScores', JSON.stringify(unlockedScores)); }

        function renderLevels() {
            var grid = document.getElementById('levelGrid');
            var html = '';
            for (var i = 0; i < levelData.length; i++) {
                var lv = levelData[i];
                var data = unlockedScores[lv.id];
                var isUnlocked = (lv.id <= 4) || (lv.id === 5 && (unlockedScores['4'] || 0) >= 80);
                var hasScore = data && data > 0;
                var showScore = (lv.id === 5 && isUnlocked) ? (unlockedScores['5'] || 0) : (data || 0);
                var statusText = '', statusIcon = '', borderColor = '', bgGrad = '', opacity = '', textColor = 'text-ivory-text';
                var labelColor = 'text-on-surface-variant', badgeBg = 'bg-surface-container/50', levelColor = 'text-on-surface-variant';

                if (lv.id === 5 && !isUnlocked) {
                    statusText = 'Terkunci'; statusIcon = 'lock'; opacity = 'opacity-60'; borderColor = 'border-outline-variant/30'; textColor = 'text-on-surface-variant'; labelColor = 'text-on-surface-variant'; lv.color = 'outline-variant';
                } else if (hasScore && data >= 70) {
                    statusText = 'LULUS'; statusIcon = 'check_circle'; borderColor = 'border-' + (lv.color || 'primary') + '/20 hover:border-' + (lv.color || 'primary') + '/50';
                    bgGrad = 'bg-gradient-to-b from-' + (lv.color || 'primary') + '/10 to-surface-container-low'; levelColor = 'text-' + (lv.color || 'primary'); labelColor = 'text-' + (lv.color || 'primary'); badgeBg = 'bg-' + (lv.color || 'primary') + '/15';
                } else if (hasScore && data < 70) {
                    statusText = 'In Progress'; statusIcon = 'pending'; borderColor = 'border-' + (lv.color || 'warning-amber') + '/20 hover:border-' + (lv.color || 'warning-amber') + '/50';
                    bgGrad = 'bg-gradient-to-b from-' + (lv.color || 'warning-amber') + '/10 to-surface-container-low'; levelColor = 'text-' + (lv.color || 'warning-amber'); labelColor = 'text-' + (lv.color || 'warning-amber'); badgeBg = 'bg-' + (lv.color || 'warning-amber') + '/15';
                } else {
                    statusText = 'Terkunci'; statusIcon = 'lock'; opacity = 'opacity-60'; borderColor = 'border-outline-variant/30'; textColor = 'text-on-surface-variant'; lv.color = 'outline-variant';
                }
                var barPct = showScore; if (barPct > 100) barPct = 100;
                if (lv.id === 5 && (!isUnlocked || !data)) barPct = 0;
                html += '<div onclick="window.openLevelModal(' + lv.id + ')" class="relative ' + bgGrad + ' rounded-xl p-5 ' + borderColor + ' group hover:scale-[1.03] transition-all cursor-pointer ' + opacity + '">';
                html += '<div class="relative z-10"><div class="flex items-center justify-between mb-3">';
                html += '<span class="text-[10px] font-bold ' + labelColor + ' ' + badgeBg + ' px-2 py-0.5 rounded-full">LEVEL ' + lv.id + '</span>';
                html += '<span class="material-symbols-outlined text-[18px] ' + levelColor + '">' + statusIcon + '</span></div>';
                html += '<p class="text-sm font-bold ' + textColor + ' mb-1">' + lv.title + '</p>';
                html += '<p class="text-[10px] text-on-surface-variant mb-3">' + lv.desc + '</p>';
                html += '<div class="h-1.5 bg-surface-container-highest rounded-full overflow-hidden mb-2"><div class="w-full h-full rounded-full bg-' + (lv.color || 'outline-variant') + '" style="width:' + barPct + '%"></div></div>';
                html += '<div class="flex justify-between items-center">';
                if (lv.id === 5 && !isUnlocked) html += '<span class="text-[11px] text-on-surface-variant">Syarat: L4 &ge; 80</span>';
                else if (lv.id === 5 && !data) html += '<span class="text-[11px] text-on-surface-variant">&mdash;</span>';
                else html += '<span class="text-[11px] font-bold ' + levelColor + '">Skor: ' + showScore + '</span>';
                html += '<span class="text-[10px] text-on-surface-variant">/100</span></div></div></div>';
            }
            grid.innerHTML = html;
            var btnWrap = document.getElementById('continueBtnWrapper');
            if (unlockedScores['4'] && unlockedScores['4'] >= 80 && !unlockedScores['5']) btnWrap.classList.remove('hidden');
            else btnWrap.classList.add('hidden');
        }

        window.openLevelModal = function(levelId) {
            var lv = null;
            for (var i = 0; i < levelData.length; i++) { if (levelData[i].id === levelId) { lv = levelData[i]; break; } }
            if (!lv) return;
            if (lv.id === 5) { var l4 = unlockedScores['4'] || 0; if (l4 < 80) { alert('Level 5 belum dapat diakses.\nSyarat: Skor Level 4 minimal 80.\nSkor Level 4 Anda saat ini: ' + l4); return; } }
            var content = levelContent[levelId];
            if (!content) return;
            var accentColor = lv.color || 'primary';
            var html = '<div class="flex items-center justify-between mb-6">';
            html += '<div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-' + accentColor + '/10 flex items-center justify-center"><span class="material-symbols-outlined text-' + accentColor + '">menu_book</span></div><div><h3 class="font-headline-md text-[20px] text-ivory-text">Level ' + lv.id + ': ' + lv.title + '</h3><p class="text-xs text-on-surface-variant mt-0.5">' + lv.desc + '</p></div></div>';
            html += '<button onclick="window.closeLevelModal()" class="w-8 h-8 rounded-lg bg-surface-container-hover flex items-center justify-center text-on-surface-variant hover:text-ivory-text transition-colors"><span class="material-symbols-outlined text-[20px]">close</span></button></div>';
            html += '<div class="mb-8 p-5 bg-surface-container-low rounded-xl border border-outline-variant/10"><h4 class="font-bold text-ivory-text mb-3 flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-' + accentColor + '">article</span> Pembahasan</h4><div class="text-sm text-on-surface-variant leading-relaxed">' + content.pembahasan + '</div></div>';
            html += '<div id="soalContainer"><h4 class="font-bold text-ivory-text mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-' + accentColor + '">quiz</span> Pertanyaan</h4>';
            for (var s = 0; s < content.soal.length; s++) {
                var soal = content.soal[s];
                html += '<div class="mb-5 p-4 bg-surface-container-low rounded-lg border border-outline-variant/10"><p class="text-sm text-ivory-text font-semibold mb-3">' + (s+1) + '. ' + soal.q + '</p><div class="space-y-2">';
                for (var o = 0; o < soal.o.length; o++) {
                    html += '<label class="flex items-center gap-3 p-2.5 rounded-lg bg-surface-container border border-outline-variant/10 cursor-pointer hover:border-' + accentColor + '/30 transition-colors">';
                    html += '<input type="radio" name="soal_' + levelId + '_' + s + '" value="' + o + '" class="w-4 h-4 accent-' + accentColor + '">';
                    html += '<span class="text-sm text-on-surface-variant">' + soal.o[o] + '</span></label>';
                }
                html += '</div></div>';
            }
            html += '</div>';
            html += '<button onclick="window.submitLevel(' + levelId + ')" class="w-full mt-4 py-3 bg-' + accentColor + ' text-on-primary font-bold rounded-lg hover:brightness-110 transition-all flex items-center justify-center gap-2">Submit Jawaban <span class="material-symbols-outlined text-[18px]">check_circle</span></button>';
            html += '<p id="resultMsg" class="text-center mt-3 text-sm hidden"></p>';
            document.getElementById('levelModalContent').innerHTML = html;
            ToggleEngine.modal('levelModalOverlay', { force: true });
        };

        window.closeLevelModal = function() { ToggleEngine.modal('levelModalOverlay', { force: false }); };

        window.submitLevel = function(levelId) {
            var content = levelContent[levelId];
            if (!content) return;
            var correct = 0; var total = content.soal.length;
            for (var s = 0; s < total; s++) { var selected = document.querySelector('input[name="soal_' + levelId + '_' + s + '"]:checked'); if (selected && parseInt(selected.value) === content.soal[s].a) correct++; }
            var score = Math.round((correct / total) * 100);
            unlockedScores[levelId] = Math.max(unlockedScores[levelId] || 0, score);
            // Simpan ke LIDM data layer (sinkron dengan Dashboard & Riwayat)
            if (window.LIDM) { window.LIDM.saveQuizScore(levelId, score); }
            saveScores(); renderLevels();
            var msg = document.getElementById('resultMsg'); msg.classList.remove('hidden');
            var accent = levelData[levelId-1] ? (levelData[levelId-1].color || 'primary') : 'primary';
            msg.innerHTML = score >= 70 ? '<span class="text-primary font-bold">LULUS! Skor: ' + score + '/100</span>' : '<span class="text-warning-amber font-bold">Skor: ' + score + '/100. Minimal 70 untuk lulus.</span>';
            if (levelId === 4 && score >= 80) document.getElementById('continueBtnWrapper').classList.remove('hidden');
            setTimeout(function() { window.closeLevelModal(); renderLevels(); }, 2000);
        };

        window.addEventListener('storage', function(e) { if (e.key === 'lidm_level_data') { levelData = loadLevelData(); renderLevels(); } });
        document.addEventListener('DOMContentLoaded', renderLevels);
    })();
    </script>
<?php include '../includes/footer-common.php'; ?>
