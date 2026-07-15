<?php
$activePage = 'simulasi';
$pageTitle = 'SmartBank AI - Pilih Role Simulasi';
$role = 'siswa';
$showFab = false;
?>
<!DOCTYPE html>
<html lang="id">
<script>(function(){var t=localStorage.getItem('appTheme');document.documentElement.classList.toggle('dark',t!=='light')})()</script>
<head>
<?php include '../includes/config.php'; ?>
<style>
.glass-panel { background: rgba(var(--surface), 0.85); backdrop-filter: blur(12px); border: 1px solid rgba(var(--primary-container), 0.15); }
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgb(var(--border)); border-radius: 10px; }
@keyframes subtle-glow { 0%,100% { box-shadow: 0 0 15px rgba(var(--primary), 0.08); } 50% { box-shadow: 0 0 25px rgba(var(--primary), 0.15); } }
.role-card { animation: subtle-glow 3s infinite ease-in-out; }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.animate-fade-in { animation: fadeInUp 0.4s ease forwards; }
.role-card:hover .role-icon-wrap { transform: scale(1.1); }
.role-icon-wrap { transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
</style>
</head>
<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
    <!-- Main Content Area -->
    <main class="md:ml-[280px] pt-20 pb-24 md:pb-12 px-margin-mobile md:px-margin-desktop min-h-screen">
        <!-- Page Header -->
        <div class="max-w-container-max mx-auto mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="font-headline-lg text-[28px] md:text-headline-lg text-ivory-text">Pilih Role Simulasi</h1>
                    <p class="text-on-surface-variant mt-1">Pilih peran frontliner bank syariah yang ingin kamu latih.</p>
                </div>
                <div class="flex items-center gap-2 text-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-sm">info</span>
                    <span>Pilih atau buat skenario setelah memilih role</span>
                </div>
            </div>
        </div>

        <!-- Role Selection Grid -->
        <div class="max-w-container-max mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- CS Card -->
                <div class="role-card animate-fade-in rounded-2xl border border-primary/20 bg-surface overflow-hidden group hover:border-primary transition-all flex flex-col cursor-pointer" style="animation-delay: 0.1s" onclick="pilihRole('cs')">
                    <div class="p-8 flex flex-col items-center text-center">
                        <div class="role-icon-wrap w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center mb-5 group-hover:bg-primary/20 transition-colors">
                            <span class="material-symbols-outlined text-4xl text-primary" style="font-variation-settings:'FILL' 1;">support_agent</span>
                        </div>
                        <h2 class="font-headline-md text-headline-md font-bold text-ivory-text mb-2">Customer Service</h2>
                        <p class="text-sm text-on-surface-variant mb-6">Layanan nasabah, verifikasi data, dan pemilihan produk/akad syariah.</p>
                        <div class="flex flex-wrap gap-2 justify-center mb-4">
                            <span class="px-3 py-1 bg-primary/10 text-primary text-[10px] rounded-full font-bold">Komunikasi</span>
                            <span class="px-3 py-1 bg-primary/10 text-primary text-[10px] rounded-full font-bold">Verifikasi</span>
                            <span class="px-3 py-1 bg-primary/10 text-primary text-[10px] rounded-full font-bold">Akad</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs text-on-surface-variant mb-6">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-tertiary">stars</span> 150-500 XP</span>
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-warning-amber">signal_cellular_alt</span> Beginner - Advanced</span>
                        </div>
                        <button class="w-full py-3 bg-primary text-on-primary rounded-xl font-bold text-sm hover:brightness-110 transition-all shadow-lg shadow-primary/10">
                            <span class="flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-sm">play_arrow</span>
                                Mulai Simulasi CS
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Teller Card -->
                <div class="role-card animate-fade-in rounded-2xl border border-secondary/20 bg-surface overflow-hidden group hover:border-secondary transition-all flex flex-col cursor-pointer" style="animation-delay: 0.2s" onclick="pilihRole('teller')">
                    <div class="p-8 flex flex-col items-center text-center">
                        <div class="role-icon-wrap w-20 h-20 rounded-2xl bg-secondary/10 flex items-center justify-center mb-5 group-hover:bg-secondary/20 transition-colors">
                            <span class="material-symbols-outlined text-4xl text-secondary" style="font-variation-settings:'FILL' 1;">payments</span>
                        </div>
                        <h2 class="font-headline-md text-headline-md font-bold text-ivory-text mb-2">Teller</h2>
                        <p class="text-sm text-on-surface-variant mb-6">Transaksi tunai & non-tunai, validasi akad, dan balancing kasir.</p>
                        <div class="flex flex-wrap gap-2 justify-center mb-4">
                            <span class="px-3 py-1 bg-secondary/10 text-secondary text-[10px] rounded-full font-bold">Ketelitian</span>
                            <span class="px-3 py-1 bg-secondary/10 text-secondary text-[10px] rounded-full font-bold">Kecepatan</span>
                            <span class="px-3 py-1 bg-secondary/10 text-secondary text-[10px] rounded-full font-bold">Validasi</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs text-on-surface-variant mb-6">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-tertiary">stars</span> 100-200 XP</span>
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-warning-amber">signal_cellular_alt</span> Beginner - Advanced</span>
                        </div>
                        <button class="w-full py-3 bg-secondary text-on-primary rounded-xl font-bold text-sm hover:brightness-110 transition-all shadow-lg shadow-secondary/10">
                            <span class="flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-sm">play_arrow</span>
                                Mulai Simulasi Teller
                            </span>
                        </button>
                    </div>
                </div>

                <!-- AO Card -->
                <div class="role-card animate-fade-in rounded-2xl border border-tertiary/20 bg-surface overflow-hidden group hover:border-tertiary transition-all flex flex-col cursor-pointer" style="animation-delay: 0.3s" onclick="pilihRole('ao')">
                    <div class="p-8 flex flex-col items-center text-center">
                        <div class="role-icon-wrap w-20 h-20 rounded-2xl bg-tertiary/10 flex items-center justify-center mb-5 group-hover:bg-tertiary/20 transition-colors">
                            <span class="material-symbols-outlined text-4xl text-tertiary" style="font-variation-settings:'FILL' 1;">contract_edit</span>
                        </div>
                        <h2 class="font-headline-md text-headline-md font-bold text-ivory-text mb-2">Account Officer</h2>
                        <p class="text-sm text-on-surface-variant mb-6">Analisis kelayakan pembiayaan 5C, verifikasi dokumen, dan deteksi fraud.</p>
                        <div class="flex flex-wrap gap-2 justify-center mb-4">
                            <span class="px-3 py-1 bg-tertiary/10 text-tertiary text-[10px] rounded-full font-bold">Analisis 5C</span>
                            <span class="px-3 py-1 bg-tertiary/10 text-tertiary text-[10px] rounded-full font-bold">Verifikasi</span>
                            <span class="px-3 py-1 bg-tertiary/10 text-tertiary text-[10px] rounded-full font-bold">Fraud</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs text-on-surface-variant mb-6">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-tertiary">stars</span> 300-500 XP</span>
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-warning-amber">signal_cellular_alt</span> Intermediate - Advanced</span>
                        </div>
                        <button class="w-full py-3 bg-tertiary text-on-primary rounded-xl font-bold text-sm hover:brightness-110 transition-all shadow-lg shadow-tertiary/10">
                            <span class="flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-sm">play_arrow</span>
                                Mulai Simulasi AO
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Info Section -->
            <div class="mt-8 glass-panel rounded-xl p-6 border border-outline-variant/30">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-primary">auto_awesome</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-ivory-text mb-1">Tentang Simulasi Multi-Role</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Setelah memilih role, kamu bisa memilih skenario yang tersedia atau meminta AI membuat skenario khusus.
                            Setiap role memiliki sistem evaluasi berbeda sesuai kompetensi intinya. Pilih role yang ingin kamu latih,
                            lalu sesuaikan skenario dengan kebutuhan belajarmu.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scenario Selection Modal -->
        <div id="scenarioModal" class="fixed inset-0 z-[200] hidden bg-overlay/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface rounded-2xl w-full max-w-lg max-h-[90vh] shadow-modal border border-outline/30 flex flex-col overflow-hidden animate-fade-in">
                <!-- Modal Header -->
                <div class="p-6 border-b border-outline-variant flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3">
                        <div id="scenarioModalIcon" class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">support_agent</span>
                        </div>
                        <div>
                            <h3 class="font-headline-md text-headline-md font-bold text-ivory-text" id="scenarioModalTitle">Pilih Skenario</h3>
                            <p class="text-xs text-on-surface-variant" id="scenarioModalRole">Customer Service</p>
                        </div>
                    </div>
                    <button onclick="closeScenarioModal()" class="w-8 h-8 rounded-full hover:bg-surface-variant flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-on-surface-variant">close</span>
                    </button>
                </div>
                <!-- Modal Tabs -->
                <div class="flex border-b border-outline-variant shrink-0">
                    <button id="tabPreset" class="flex-1 py-3 text-center text-sm font-bold border-b-2 border-primary text-primary transition-colors" onclick="switchScenarioTab('preset')">
                        <span class="material-symbols-outlined text-sm align-middle">list_alt</span> Pilih Skenario
                    </button>
                    <button id="tabAi" class="flex-1 py-3 text-center text-sm font-bold text-on-surface-variant border-b-2 border-transparent hover:text-ivory-text transition-colors" onclick="switchScenarioTab('ai')">
                        <span class="material-symbols-outlined text-sm align-middle">auto_awesome</span> Buat dengan AI
                    </button>
                </div>
                <!-- Tab Content: Preset Scenarios -->
                <div id="presetPanel" class="flex-1 overflow-y-auto p-4 space-y-3 custom-scrollbar">
                    <p class="text-xs text-on-surface-variant px-1">Pilih skenario yang tersedia untuk role ini:</p>
                    <div id="scenarioList" class="space-y-2">
                        <!-- Dynamically populated -->
                    </div>
                </div>
                <!-- Tab Content: AI Generate -->
                <div id="aiPanel" class="hidden flex-1 overflow-y-auto p-4 space-y-4 custom-scrollbar">
                    <div class="bg-primary/5 border border-primary/10 rounded-xl p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="material-symbols-outlined text-primary text-sm">info</span>
                            <span class="text-sm font-bold text-ivory-text">Generate Skenario dengan AI</span>
                        </div>
                        <p class="text-xs text-on-surface-variant">AI akan membuat skenario unik berdasarkan role yang dipilih. Menggunakan konfigurasi API Key yang sudah disimpan.</p>
                    </div>
                    <div id="aiKeyStatus" class="flex items-center gap-2 p-3 rounded-lg bg-surface-container-high">
                        <span class="material-symbols-outlined text-sm text-on-surface-variant">key</span>
                        <span class="text-xs text-on-surface-variant">Cek konfigurasi API Key di menu pengaturan jika perlu.</span>
                    </div>
                    <button id="btnGenerateAi" onclick="generateWithAI()" class="w-full py-4 bg-primary text-on-primary rounded-xl font-bold text-sm hover:brightness-110 transition-all flex items-center justify-center gap-2 shadow-lg shadow-primary/10">
                        <span class="material-symbols-outlined text-lg">auto_awesome</span> Generate Skenario dengan AI
                    </button>
                </div>
                <!-- Modal Footer -->
                <div class="p-4 border-t border-outline-variant flex justify-between items-center shrink-0">
                    <span class="text-xs text-on-surface-variant" id="scenarioCount">0 skenario tersedia</span>
                    <button onclick="closeScenarioModal()" class="px-4 py-2 bg-surface-container-high text-on-surface rounded-lg text-sm font-bold border border-outline-variant hover:bg-surface-variant transition-all">Batal</button>
                </div>
            </div>
        </div>

        <!-- Loading Modal -->
        <div id="loadingModal" class="fixed inset-0 z-[200] hidden bg-overlay/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface rounded-2xl w-full max-w-sm p-8 shadow-modal border border-outline/30 text-center">
                <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-5">
                    <span class="material-symbols-outlined text-primary animate-spin text-3xl">sync</span>
                </div>
                <h3 class="font-headline-md text-headline-md font-bold text-ivory-text mb-2" id="loadingTitle">AI Sedang Menyiapkan Skenario...</h3>
                <p class="text-sm text-on-surface-variant mb-2" id="loadingDesc">AI sedang men-generate skenario acak untuk role <span id="loadingRoleName" class="font-bold text-primary">Customer Service</span>.</p>
                <div class="w-full bg-surface-container-high rounded-full h-1.5 mt-4 overflow-hidden">
                    <div class="h-full bg-primary rounded-full" id="loadingBar" style="width: 0%; transition: width 0.5s ease;"></div>
                </div>
                <p class="text-xs text-on-surface-variant mt-3">Skenario akan berbeda setiap kali kamu memilih role.</p>
            </div>
        </div>
    </main>

    <!-- Decorative Gradient Mesh -->
    <div class="fixed top-0 right-0 -z-10 w-1/2 h-1/2 opacity-20 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-primary via-transparent to-transparent blur-[120px]"></div>
    </div>
    <div class="fixed bottom-0 left-0 -z-10 w-1/2 h-1/2 opacity-10 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-tr from-secondary via-transparent to-transparent blur-[120px]"></div>
    </div>
<?php include '../includes/mobile-nav.php'; ?>
    <script>
    // ── ROLE MAPPING ─────────────────────────────────────────────
    var ROLE_INFO = {
        cs: { name: 'Customer Service', icon: 'support_agent', file: 'Simulasi_CS.php', color: 'primary' },
        teller: { name: 'Teller', icon: 'payments', file: 'Simulasi_Teller.php', color: 'secondary' },
        ao: { name: 'Account Officer', icon: 'contract_edit', file: 'Simulasi_AO.php', color: 'tertiary' },
    };

    // ── SIMULATED LOADING PROGRESS ───────────────────────────────
    function simulateLoading(roleKey, callback) {
        var role = ROLE_INFO[roleKey];
        document.getElementById('loadingRoleName').textContent = role.name;
        document.getElementById('loadingModal').classList.remove('hidden');
        document.getElementById('loadingModal').style.display = 'flex';

        var bar = document.getElementById('loadingBar');
        var progress = 0;
        var interval = setInterval(function() {
            progress += Math.random() * 15 + 5;
            if (progress > 100) progress = 100;
            bar.style.width = progress + '%';
            if (progress >= 100) {
                clearInterval(interval);
                setTimeout(callback, 300);
            }
        }, 300);
    }

    // ── GENERATE SCENARIO ────────────────────────────────────────
    function generateScenario(roleKey) {
        // Check for preferred scenario from URL (?scenario=umkm/haji/kpr/fraud)
        var preferredScenario = localStorage.getItem('lidm_preferred_scenario') || '';

        // Attempt to call AI API via proxy for scenario generation
        var cfg = getAiConfig();
        var prompt = (window.LIDM && LIDM.generateScenarioPrompt) ? LIDM.generateScenarioPrompt(roleKey) : '';

        // We'll attempt AI generation but fallback to local templates
        return new Promise(function(resolve) {
            // Filter fallback by preferred scenario if set
            var getFilteredFallback = function() {
                if (!window.LIDM) return null;
                var scenarios = LIDM.SCENARIO_TEMPLATES[roleKey];
                if (!scenarios || !scenarios.length) return null;
                // Try to match by preferred scenario keyword in title/description
                if (preferredScenario) {
                    var keyword = preferredScenario.toLowerCase();
                    var matches = scenarios.filter(function(s) {
                        var title = (s.title || s.nasabah?.purpose || '').toLowerCase();
                        var desc = (s.description || '').toLowerCase();
                        return title.indexOf(keyword) >= 0 || desc.indexOf(keyword) >= 0 ||
                               s.id.indexOf(keyword) >= 0;
                    });
                    if (matches.length > 0) {
                        return matches[Math.floor(Math.random() * matches.length)];
                    }
                }
                // Fallback to completely random
                return scenarios[Math.floor(Math.random() * scenarios.length)];
            };

            if (!cfg.apiKey || cfg.apiKey.length < 10) {
                // No API key — use local fallback
                var scenario = getFilteredFallback();
                if (scenario) return resolve(scenario);
            }

            // Try calling AI API for scenario generation
            var messages = [
                { role: 'user', content: prompt }
            ];

            fetch('api-proxy.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    apiKey: cfg.apiKey,
                    endpoint: cfg.endpoint || 'http://localhost:20128/v1',
                    model: cfg.model || 'claude-Fabel-5',
                    messages: messages,
                    maxTokens: 2000,
                    temperature: 0.9
                })
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                var content = '';
                if (data.choices && data.choices.length > 0) {
                    content = data.choices[0].message.content.trim();
                }
                // Try to parse JSON from response
                if (content) {
                    // Strip markdown code blocks if present
                    content = content.replace(/```json\s*/g, '').replace(/```\s*/g, '').trim();
                    try {
                        var parsed = JSON.parse(content);
                        return resolve(parsed);
                    } catch(e) {
                        console.warn('[PilihRole] AI response not valid JSON, using fallback');
                    }
                }
                // Fallback — gunakan filtered fallback
                var scenario = getFilteredFallback();
                resolve(scenario);
            })
            .catch(function() {
                // Fallback on error — gunakan filtered fallback
                var scenario = getFilteredFallback();
                resolve(scenario);
            });
        });
    }

    // ── AI CONFIG (same as in Simulasi_Siswa.php) ────────────────
    var AI_CONFIG_KEY = 'lidm_ai_config';
    function getAiConfig() {
        var raw = localStorage.getItem(AI_CONFIG_KEY);
        if (raw) try { return JSON.parse(raw); } catch(e) {}
        return { endpoint: 'http://localhost:20128/v1', model: 'claude-Fabel-5', apiKey: '', maxTokens: 1000 };
    }

    // ── PICK ROLE ────────────────────────────────────────────────
    function pilihRole(roleKey) {
        var role = ROLE_INFO[roleKey];
        if (!role) return;

        // Save role immediately & show scenario modal
        localStorage.setItem('lidm_current_role', roleKey);
        showScenarioModal(roleKey);
    }

    // ── SCENARIO MODAL ────────────────────────────────────────────
    var _selectedRoleKey = '';

    function showScenarioModal(roleKey) {
        _selectedRoleKey = roleKey;
        var role = ROLE_INFO[roleKey];
        if (!role) return;

        // Set header
        document.getElementById('scenarioModalTitle').textContent = 'Pilih Skenario ' + role.name;
        document.getElementById('scenarioModalRole').textContent = role.name;
        var iconEl = document.getElementById('scenarioModalIcon').querySelector('.material-symbols-outlined');
        if (iconEl) iconEl.textContent = role.icon;
        document.getElementById('scenarioModalIcon').className = 'w-10 h-10 rounded-xl flex items-center justify-center';
        document.getElementById('scenarioModalIcon').classList.add('bg-' + role.color + '/10');
        if (iconEl) iconEl.className = 'material-symbols-outlined text-' + role.color;

        // Populate scenarios
        populateScenarios(roleKey);

        // Reset to preset tab
        switchScenarioTab('preset');

        // Show modal
        document.getElementById('scenarioModal').classList.remove('hidden');
        document.getElementById('scenarioModal').style.display = 'flex';
    }

    function closeScenarioModal() {
        document.getElementById('scenarioModal').classList.add('hidden');
        document.getElementById('scenarioModal').style.display = 'none';
    }

    function switchScenarioTab(tab) {
        var presetPanel = document.getElementById('presetPanel');
        var aiPanel = document.getElementById('aiPanel');
        var tabPreset = document.getElementById('tabPreset');
        var tabAi = document.getElementById('tabAi');

        if (tab === 'preset') {
            presetPanel.classList.remove('hidden');
            aiPanel.classList.add('hidden');
            tabPreset.className = 'flex-1 py-3 text-center text-sm font-bold border-b-2 border-primary text-primary transition-colors';
            tabAi.className = 'flex-1 py-3 text-center text-sm font-bold text-on-surface-variant border-b-2 border-transparent hover:text-ivory-text transition-colors';
        } else {
            presetPanel.classList.add('hidden');
            aiPanel.classList.remove('hidden');
            tabPreset.className = 'flex-1 py-3 text-center text-sm font-bold text-on-surface-variant border-b-2 border-transparent hover:text-ivory-text transition-colors';
            tabAi.className = 'flex-1 py-3 text-center text-sm font-bold border-b-2 border-primary text-primary transition-colors';
        }
    }

    function populateScenarios(roleKey) {
        var list = document.getElementById('scenarioList');
        var countEl = document.getElementById('scenarioCount');
        var templates = [];

        if (window.LIDM && LIDM.SCENARIO_TEMPLATES && LIDM.SCENARIO_TEMPLATES[roleKey]) {
            templates = LIDM.SCENARIO_TEMPLATES[roleKey];
        }

        if (!templates.length) {
            list.innerHTML = '<div class="text-center py-8 text-on-surface-variant"><span class="material-symbols-outlined text-3xl mb-2">inventory_2</span><p class="text-sm">Tidak ada skenario tersedia untuk role ini.</p></div>';
            countEl.textContent = '0 skenario tersedia';
            return;
        }

        countEl.textContent = templates.length + ' skenario tersedia';
        var html = '';

        templates.forEach(function(s, idx) {
            var levelColor = 'bg-primary/20 text-primary';
            var levelLabel = s.level || 'Beginner';
            if ((levelLabel).toLowerCase() === 'advanced') levelColor = 'bg-error/20 text-error';
            else if ((levelLabel).toLowerCase() === 'intermediate') levelColor = 'bg-secondary/20 text-secondary';

            var iconMap = { cs: 'support_agent', teller: 'payments', ao: 'contract_edit' };
            var roleIcon = iconMap[roleKey] || 'assignment';

            html += '<div onclick="selectScenario(' + idx + ')" class="flex items-start gap-4 p-4 rounded-xl bg-surface-container-high border border-outline-variant hover:border-primary hover:bg-primary/5 transition-all cursor-pointer group">'
                + '<div class="w-10 h-10 rounded-xl bg-' + (roleKey === 'cs' ? 'primary' : roleKey === 'teller' ? 'secondary' : 'tertiary') + '/10 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">'
                + '<span class="material-symbols-outlined text-' + (roleKey === 'cs' ? 'primary' : roleKey === 'teller' ? 'secondary' : 'tertiary') + '">' + roleIcon + '</span></div>'
                + '<div class="flex-1 min-w-0">'
                + '<div class="flex items-center gap-2 mb-1">'
                + '<h4 class="font-bold text-ivory-text text-sm truncate">' + s.title + '</h4>'
                + '<span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider ' + levelColor + '">' + levelLabel + '</span>'
                + '</div>'
                + '<p class="text-xs text-on-surface-variant line-clamp-2 mb-2">' + s.description + '</p>'
                + '<div class="flex items-center gap-3 text-[10px] text-on-surface-variant">'
                + '<span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs text-tertiary">stars</span> +' + (s.estimated_xp || 150) + ' XP</span>'
                + '<span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs text-primary">psychology</span> ' + s.focus_area + '</span>'
                + '</div>'
                + '</div>'
                + '<div class="flex items-center">'
                + '<span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary group-hover:translate-x-1 transition-all">chevron_right</span>'
                + '</div>'
                + '</div>';
        });

        list.innerHTML = html;
    }

    function selectScenario(scenarioIdx) {
        var roleKey = _selectedRoleKey;
        var templates = window.LIDM && LIDM.SCENARIO_TEMPLATES ? LIDM.SCENARIO_TEMPLATES[roleKey] : [];
        if (!templates[scenarioIdx]) return;

        closeScenarioModal();
        proceedWithScenario(roleKey, templates[scenarioIdx]);
    }

    function generateWithAI() {
        var roleKey = _selectedRoleKey;
        var role = ROLE_INFO[roleKey];
        if (!role) return;

        // Gunakan konfigurasi AI yang sudah tersimpan
        // (user tidak perlu memasukkan API key lagi)

        closeScenarioModal();
        simulateLoading(roleKey, function() {
            generateScenario(roleKey).then(function(scenarioData) {
                proceedWithScenarioData(roleKey, scenarioData);
            });
        });
    }

    function proceedWithScenario(roleKey, scenarioData) {
        simulateLoading(roleKey, function() {
            proceedWithScenarioData(roleKey, scenarioData);
        });
    }

    function proceedWithScenarioData(roleKey, scenarioData) {
        var role = ROLE_INFO[roleKey];
        if (!role) return;

        // Save role & scenario to localStorage
        localStorage.setItem('lidm_current_role', roleKey);
        localStorage.setItem('lidm_current_scenario', JSON.stringify(scenarioData || {}));

        // Save scenario context label
        if (scenarioData && scenarioData.title) {
            localStorage.setItem('lidm_scenario_context', scenarioData.title.toLowerCase().replace(/\s+/g, '_').substring(0, 20));
        } else if (scenarioData && scenarioData.scenario && scenarioData.scenario.title) {
            localStorage.setItem('lidm_scenario_context', scenarioData.scenario.title.toLowerCase().replace(/\s+/g, '_').substring(0, 20));
        } else {
            localStorage.setItem('lidm_scenario_context', roleKey + '_simulasi');
        }

        // Clear previous chat history for this new session
        localStorage.removeItem('lidm_chat_history');
        localStorage.removeItem('lidm_cs_verif_progress');
        localStorage.removeItem('lidm_teller_validasi');
        localStorage.removeItem('lidm_ao_analisis_5c');
        localStorage.removeItem('lidm_ao_dokumen_verif');
        localStorage.removeItem('lidm_ao_keputusan');
        localStorage.removeItem('simulasiDataNasabah');
        localStorage.setItem('simulasi_start_time', String(Date.now()));

        // Redirect to role-specific simulation
        window.location.href = role.file;
    }

    // ── READ URL PARAMETERS ─────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        // Read ?scenario= from URL (set by dashboard cards)
        var urlParams = new URLSearchParams(window.location.search);
        var scenarioParam = urlParams.get('scenario');
        if (scenarioParam) {
            localStorage.setItem('lidm_scenario_context', scenarioParam);
            localStorage.setItem('lidm_preferred_scenario', scenarioParam);
        }

        // Role cards can also be triggered by Enter key
        document.querySelectorAll('.role-card').forEach(function(card) {
            card.setAttribute('tabindex', '0');
            card.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') card.click();
            });
        });
    });
    </script>
    <script>
    (function () {
        const appRoutes = { login: '../Login/login.php' };
        function redirectToLogin() { window.location.href = appRoutes.login; }
        function isLoggedIn() { return localStorage.getItem('isLoggedIn') === 'true'; }
        function currentRole() { return localStorage.getItem('userRole') || null; }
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
        document.addEventListener('DOMContentLoaded', function () { applyRouteGuards(); setupLogoutButton(); });
        window.addEventListener('storage', function(e) {
            if (e.key === 'appTheme' && window.appI18n) window.appI18n.applyTheme();
            else if (e.key === 'appLanguage' && window.appI18n) window.appI18n.applyTranslation();
        });
    })();
    </script>
    <div id="langToggle" style="position:fixed;bottom:80px;right:16px;z-index:9999;display:flex;gap:4px;background:rgb(var(--surface));padding:4px;border-radius:8px;border:1px solid rgb(var(--border));box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <button onclick="if(window.appI18n){window.appI18n.setLanguage('id')}" id="langBtnId" style="padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:none;background:var(--primary,#047857);color:#fff;">ID</button>
        <button onclick="if(window.appI18n){window.appI18n.setLanguage('en')}" id="langBtnEn" style="padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:none;background:transparent;color:var(--text,#1a1a2e);">EN</button>
    </div>
    <script>(function(){var lang=localStorage.getItem('appLanguage')||'id';var bId=document.getElementById('langBtnId');var bEn=document.getElementById('langBtnEn');if(lang==='en'){bId.style.background='transparent';bId.style.color='var(--text,#1a1a2e)';bEn.style.background='var(--primary,#bb86fc)';bEn.style.color='#fff';}else{bEn.style.background='transparent';bEn.style.color='var(--text,#1a1a2e)';bId.style.background='var(--primary,#bb86fc)';bId.style.color='#fff';}})();</script>
<?php include '../includes/footer-common.php'; ?>
</body>
</html>
