<?php
$activePage = 'simulasi';
$pageTitle = 'SmartBank AI - AO Simulation';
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
    .chat-bubble-ai { border-bottom-left-radius: 4px; }
    .chat-bubble-user { border-bottom-right-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgb(var(--border)); border-radius: 10px; }
    @keyframes subtle-glow { 0%,100% { box-shadow: 0 0 15px rgba(var(--tertiary), 0.08); } 50% { box-shadow: 0 0 25px rgba(var(--tertiary), 0.15); } }
    .ai-pulse { animation: subtle-glow 3s infinite ease-in-out; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fadeInUp 0.3s ease forwards; }
    @keyframes typingDot { 0%, 20% { opacity: 0; } 50% { opacity: 1; } 100% { opacity: 0; } }
    .typing-dot { animation: typingDot 1.4s infinite; font-size: 1.2em; line-height: 1; }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }
    .tab-btn { transition: all 0.2s ease; }
    .tab-btn.active { background: rgb(var(--tertiary)); color: rgb(var(--on-primary)); }
    .doc-status { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 999px; font-size: 9px; font-weight: 700; text-transform: uppercase; }
    .doc-status.valid { background: rgba(34,197,94,0.15); color: #22c55e; }
    .doc-status.warning { background: rgba(239,68,68,0.15); color: #ef4444; }
    .doc-status.na { background: rgba(148,163,184,0.15); color: #94a3b8; }
    .doc-item.done { opacity: 1; }
    .doc-item.done .doc-status { background: rgba(34,197,94,0.15); color: #22c55e; }
    .5c-slider { -webkit-appearance: none; width: 100%; height: 4px; border-radius: 2px; background: rgb(var(--border)); outline: none; }
    .5c-slider::-webkit-slider-thumb { -webkit-appearance: none; width: 16px; height: 16px; border-radius: 50%; background: rgb(var(--tertiary)); cursor: pointer; }
    .5c-slider::-moz-range-thumb { width: 16px; height: 16px; border-radius: 50%; background: rgb(var(--tertiary)); cursor: pointer; border: none; }
</style>
</head>
<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
    <!-- Main Content Area -->
    <main class="md:ml-[280px] pt-20 pb-24 md:pb-12 px-margin-mobile md:px-margin-desktop min-h-screen">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 max-w-container-max mx-auto">
            <!-- Left Panel: Chat Interface (7 Columns) -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <div class="glass-panel rounded-xl flex flex-col min-h-[400px] h-[calc(100vh-380px)] lg:h-[600px] shadow-lg relative overflow-hidden ai-pulse">
                    <!-- Customer Identity -->
                    <div class="p-4 border-b border-outline-variant flex items-center justify-between bg-surface-container-low/50">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <img id="customerAvatar" alt="Pemohon" class="w-12 h-12 rounded-full border-2 border-tertiary object-cover"
                                    src="https://ui-avatars.com/api/?name=Pemohon&background=0d5c46&color=8ed5b9&bold=true" />
                                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-surface"></div>
                            </div>
                            <div>
                                <h3 class="font-bold text-ivory-text leading-tight"><span id="customerName">Pemohon</span></h3>
                                <span class="text-xs text-on-surface-variant">Pemohon Pembiayaan · <span id="customerRole">Analisis 5C</span></span>
                            </div>
                        </div>
                        <div class="flex gap-2 items-center">
                            <span id="customerStatus" class="px-2 py-1 rounded bg-tertiary-container/20 text-tertiary text-[10px] font-bold uppercase tracking-wider">Status: Profesional</span>
                            <span id="customerTone" class="px-2 py-1 rounded bg-tertiary/20 text-tertiary text-[10px] font-bold uppercase tracking-wider">Tone: Formal</span>
                            <button id="btnAiConfig" class="p-1 rounded hover:bg-surface-variant text-on-surface-variant hover:text-tertiary transition-all" title="Konfigurasi AI">
                                <span class="material-symbols-outlined text-sm">tune</span>
                            </button>
                        </div>
                    </div>
                    <!-- Chat Container -->
                    <div class="flex-1 overflow-y-auto p-6 space-y-6 custom-scrollbar" id="chat-container"></div>
                    <!-- Chat Input -->
                    <div class="p-4 bg-surface-container border-t border-outline-variant">
                        <div class="flex gap-4 items-center">
                            <input id="chatInputField" class="flex-1 bg-surface-container-lowest border border-outline-variant rounded-full px-5 py-3 focus:ring-1 focus:ring-tertiary focus:border-tertiary outline-none text-sm" placeholder="Ketik pertanyaan untuk pemohon..." type="text" />
                            <button id="chatSendBtn" class="w-12 h-12 bg-tertiary text-on-primary rounded-full flex items-center justify-center shadow-lg hover:scale-105 active:scale-95 transition-transform">
                                <span class="material-symbols-outlined">send</span>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- AO Action Buttons -->
                <div class="grid grid-cols-5 gap-2">
                    <button id="btnSambut" class="flex flex-col items-center justify-center gap-1 p-3 glass-panel rounded-xl hover:bg-tertiary/10 border-b-4 border-tertiary transition-all group">
                        <span class="material-symbols-outlined text-tertiary group-hover:scale-110 transition-transform">waving_hand</span>
                        <span class="text-[10px] font-bold uppercase tracking-tight">Sambut</span>
                    </button>
                    <button id="btnVerifDokumen" class="flex flex-col items-center justify-center gap-1 p-3 glass-panel rounded-xl hover:bg-tertiary/10 border-b-4 border-tertiary transition-all group">
                        <span class="material-symbols-outlined text-tertiary group-hover:scale-110 transition-transform">description</span>
                        <span class="text-[10px] font-bold uppercase tracking-tight">Verif Dokumen</span>
                    </button>
                    <button id="btnAnalisis5C" class="flex flex-col items-center justify-center gap-1 p-3 glass-panel rounded-xl hover:bg-tertiary/10 border-b-4 border-tertiary transition-all group">
                        <span class="material-symbols-outlined text-tertiary group-hover:scale-110 transition-transform">analytics</span>
                        <span class="text-[10px] font-bold uppercase tracking-tight">Analisis 5C</span>
                    </button>
                    <button id="btnKeputusan" class="flex flex-col items-center justify-center gap-1 p-3 glass-panel rounded-xl hover:bg-tertiary/10 border-b-4 border-tertiary transition-all group">
                        <span class="material-symbols-outlined text-tertiary group-hover:scale-110 transition-transform">gavel</span>
                        <span class="text-[10px] font-bold uppercase tracking-tight">Keputusan</span>
                    </button>
                    <button id="btnAkhiri" class="flex flex-col items-center justify-center gap-1 p-3 glass-panel rounded-xl hover:bg-error/10 border-b-4 border-error transition-all group">
                        <span class="material-symbols-outlined text-error group-hover:scale-110 transition-transform">stop_circle</span>
                        <span class="text-[10px] font-bold uppercase tracking-tight">Akhiri</span>
                    </button>
                </div>
            </div>
            <!-- Right Panel: 5C Analysis & Document Verification -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <!-- AI Supervisor -->
                <div class="relative rounded-xl overflow-hidden bg-surface border border-tertiary/20 shadow-xl">
                    <div class="relative z-10 p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-lg bg-tertiary/20 flex items-center justify-center">
                                <span class="material-symbols-outlined text-tertiary" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-ivory-text text-lg">AI Supervisor</h4>
                                <span class="text-[10px] text-tertiary/60 font-bold uppercase tracking-widest">AO Compliance Engine</span>
                            </div>
                        </div>
                        <div class="bg-surface-container-low/60 backdrop-blur-md rounded-lg p-3 border-l-4 border-warning-amber mb-3">
                            <p class="text-sm text-ivory-text italic" id="supervisorFeedback">"Sambut pemohon dan lakukan wawancara awal untuk analisis Character."</p>
                        </div>
                        <!-- Progress -->
                        <div class="bg-surface-container-low/40 backdrop-blur-sm rounded-lg p-3">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[10px] text-tertiary font-bold uppercase tracking-wider">Progress Analisis</span>
                                <span class="text-[10px] text-tertiary/70 font-bold" id="aoProgress">0%</span>
                            </div>
                            <div class="w-full bg-surface-container-high rounded-full h-1.5 overflow-hidden">
                                <div class="h-full bg-tertiary rounded-full transition-all duration-500" id="aoProgressBar" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Tab Panel: Dokumen / 5C / Keputusan -->
                <div class="glass-panel rounded-xl flex-1 flex flex-col shadow-lg overflow-hidden">
                    <!-- Tabs -->
                    <div class="flex border-b border-outline-variant bg-surface-container-high/30">
                        <button id="tabDokumen" class="tab-btn flex-1 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant active bg-tertiary/10 text-tertiary" onclick="switchTab('dokumen')">
                            <span class="material-symbols-outlined text-sm align-text-bottom">description</span> Dokumen
                        </button>
                        <button id="tab5C" class="tab-btn flex-1 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant" onclick="switchTab('5c')">
                            <span class="material-symbols-outlined text-sm align-text-bottom">analytics</span> Analisis 5C
                        </button>
                        <button id="tabKeputusan" class="tab-btn flex-1 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant" onclick="switchTab('keputusan')">
                            <span class="material-symbols-outlined text-sm align-text-bottom">gavel</span> Keputusan
                        </button>
                    </div>
                    <!-- Tab Content -->
                    <div class="p-4 flex-1 overflow-y-auto custom-scrollbar">
                        <!-- DOKUMEN TAB -->
                        <div id="panelDokumen" class="tab-panel">
                            <div class="flex items-center justify-between mb-3">
                                <h5 class="font-bold text-xs text-ivory-text uppercase tracking-wider">Verifikasi Dokumen</h5>
                                <span class="text-[9px] text-on-surface-variant" id="dokCount">0/0 Terverifikasi</span>
                            </div>
                            <div class="space-y-1.5" id="dokumenList">
                                <!-- Filled dynamically from scenario data -->
                                <p class="text-sm text-on-surface-variant italic">Memuat data dokumen...</p>
                            </div>
                        </div>
                        <!-- 5C ANALYSIS TAB -->
                        <div id="panel5C" class="tab-panel hidden">
                            <div class="space-y-4">
                                <p class="text-[10px] text-on-surface-variant italic mb-2">Nilai setiap aspek dari 0-100 berdasarkan hasil wawancara dan data dokumen.</p>

                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs font-bold text-ivory-text">Character</span>
                                        <span class="text-[10px] text-tertiary font-bold" id="val-character">0</span>
                                    </div>
                                    <p class="text-[9px] text-on-surface-variant mb-1">Itikad baik, reputasi, BI Checking/SLIK</p>
                                    <input type="range" class="5c-slider" min="0" max="100" value="0" id="5c-character" oninput="update5C('character')" />
                                </div>

                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs font-bold text-ivory-text">Capacity</span>
                                        <span class="text-[10px] text-tertiary font-bold" id="val-capacity">0</span>
                                    </div>
                                    <p class="text-[9px] text-on-surface-variant mb-1">Kemampuan bayar, rasio DBR, slip gaji/laporan keuangan</p>
                                    <input type="range" class="5c-slider" min="0" max="100" value="0" id="5c-capacity" oninput="update5C('capacity')" />
                                </div>

                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs font-bold text-ivory-text">Capital</span>
                                        <span class="text-[10px] text-tertiary font-bold" id="val-capital">0</span>
                                    </div>
                                    <p class="text-[9px] text-on-surface-variant mb-1">Modal sendiri, kekayaan bersih, NPWP, aset</p>
                                    <input type="range" class="5c-slider" min="0" max="100" value="0" id="5c-capital" oninput="update5C('capital')" />
                                </div>

                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs font-bold text-ivory-text">Collateral</span>
                                        <span class="text-[10px] text-tertiary font-bold" id="val-collateral">0</span>
                                    </div>
                                    <p class="text-[9px] text-on-surface-variant mb-1">Agunan, sertifikat, BPKB, appraisal nilai</p>
                                    <input type="range" class="5c-slider" min="0" max="100" value="0" id="5c-collateral" oninput="update5C('collateral')" />
                                </div>

                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs font-bold text-ivory-text">Condition</span>
                                        <span class="text-[10px] text-tertiary font-bold" id="val-condition">0</span>
                                    </div>
                                    <p class="text-[9px] text-on-surface-variant mb-1">Kondisi ekonomi, prospek usaha, tren pasar</p>
                                    <input type="range" class="5c-slider" min="0" max="100" value="0" id="5c-condition" oninput="update5C('condition')" />
                                </div>

                                <div class="border-t border-outline-variant/30 pt-3 mt-3">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-xs font-bold text-ivory-text">Syariah Compliance</span>
                                        <span class="text-[10px] text-tertiary font-bold" id="val-syariah">0</span>
                                    </div>
                                    <p class="text-[9px] text-on-surface-variant mb-1">Kesesuaian usaha dengan prinsip syariah</p>
                                    <input type="range" class="5c-slider" min="0" max="100" value="0" id="5c-syariah" oninput="update5C('syariah')" />
                                </div>

                                <button onclick="simpanAnalisis5C()" class="w-full py-2.5 bg-tertiary text-on-primary rounded-lg text-xs font-bold uppercase hover:brightness-110 transition-all mt-2">
                                    <span class="material-symbols-outlined text-sm align-text-bottom">save</span> Simpan Analisis 5C
                                </button>
                            </div>
                        </div>
                        <!-- KEPUTUSAN TAB -->
                        <div id="panelKeputusan" class="tab-panel hidden">
                            <div class="text-center py-4">
                                <span class="material-symbols-outlined text-3xl text-tertiary mb-3" style="font-variation-settings:'FILL' 1;">gavel</span>
                                <h5 class="font-bold text-sm text-ivory-text mb-1">Rekomendasi Keputusan</h5>
                                <p class="text-[10px] text-on-surface-variant mb-5">Berdasarkan analisis 5C dan verifikasi dokumen, berikan keputusan akhir.</p>

                                <div class="space-y-3 mb-5">
                                    <button onclick="pilihKeputusan('layak')" id="kep-layak" class="w-full p-4 rounded-xl border border-outline-variant hover:border-primary hover:bg-primary/5 transition-all text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-primary" style="font-variation-settings:'FILL' 1;">check_circle</span>
                                            <div><div class="text-sm font-bold text-ivory-text">Layak</div><div class="text-[10px] text-on-surface-variant">Pembiayaan disetujui, semua aspek 5C terpenuhi</div></div>
                                        </div>
                                    </button>
                                    <button onclick="pilihKeputusan('layak_bersyarat')" id="kep-layak_bersyarat" class="w-full p-4 rounded-xl border border-outline-variant hover:border-warning-amber hover:bg-warning-amber/5 transition-all text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-warning-amber" style="font-variation-settings:'FILL' 1;">warning</span>
                                            <div><div class="text-sm font-bold text-ivory-text">Layak Bersyarat</div><div class="text-[10px] text-on-surface-variant">Disetujui dengan syarat (tambah agunan/DP/pendek tenor)</div></div>
                                        </div>
                                    </button>
                                    <button onclick="pilihKeputusan('tidak_layak')" id="kep-tidak_layak" class="w-full p-4 rounded-xl border border-outline-variant hover:border-error hover:bg-error/5 transition-all text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-error" style="font-variation-settings:'FILL' 1;">cancel</span>
                                            <div><div class="text-sm font-bold text-ivory-text">Tidak Layak</div><div class="text-[10px] text-on-surface-variant">Ditolak, karakter/kapasitas/agunan tidak memenuhi</div></div>
                                        </div>
                                    </button>
                                </div>

                                <div class="space-y-2">
                                    <label class="text-[10px] text-on-surface-variant font-bold uppercase block text-left">Alasan / Catatan</label>
                                    <textarea id="alasanKeputusan" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg p-3 text-sm outline-none focus:border-tertiary" rows="3" placeholder="Tuliskan alasan dan catatan keputusan..."></textarea>
                                </div>

                                <button onclick="simpanKeputusan()" class="w-full py-2.5 bg-tertiary text-on-primary rounded-lg text-sm font-bold uppercase hover:brightness-110 transition-all mt-4">
                                    <span class="material-symbols-outlined text-sm align-text-bottom">check</span> Simpan Keputusan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Decorative Elements -->
    <div class="fixed top-0 right-0 -z-10 w-1/2 h-1/2 opacity-15 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-tertiary via-transparent to-transparent blur-[120px]"></div>
    </div>
<?php include '../includes/mobile-nav.php'; ?>
    <script>
    // ─── STATE ───────────────────────────────────────────────────
    var chatContainer = document.getElementById('chat-container');
    var input = document.getElementById('chatInputField');
    var sendBtn = document.getElementById('chatSendBtn');
    var CHAT_HISTORY_KEY = 'lidm_chat_history';
    var chatHistory = [];
    var isLoading = false;
    var openingContextSent = false;
    var autoCompleteTriggered = false;

    var analisis5C = { character: 0, capacity: 0, capital: 0, collateral: 0, condition: 0, syariah: 0, keputusan: '' };
    var dokumenItems = [];
    var currentKeputusan = '';

    // ─── NASABAH ─────────────────────────────────────────────────
    function getScenarioData() {
        try { var raw = localStorage.getItem('lidm_current_scenario'); return raw ? JSON.parse(raw) : null; } catch(e) { return null; }
    }

    function buildAOSystemPrompt(scenarioData) {
        if (!scenarioData || !scenarioData.nasabah) {
            return 'IDENTITAS: Kamu pemohon pembiayaan di bank syariah. KEPRIBADIAN: Profesional. ATURAN: Kamu PEMOHON. Berikan data jika diminta AO. Jangan mengaku AI.';
        }
        var n = scenarioData.nasabah; var dd = n.data_diri || {};
        return [
            'IDENTITAS: Kamu adalah ' + n.name + ', ' + n.age + ' tahun, ' + (dd.pekerjaan || n.background || 'pemohon pembiayaan') + '.',
            'Kamu datang untuk ' + (n.purpose || 'mengajukan pembiayaan') + '.',
            'KEPRIBADIAN: ' + (n.personality || 'Profesional'),
            'GAYA BICARA: ' + (n.tone || 'Formal'),
            'DATA DIRI: Nama: ' + (dd.nama_lengkap || n.name) + ', NIK: ' + (dd.nik || '3273015208910002') + ', Tgl Lahir: ' + (dd.tanggal_lahir || '12/08/1991') + ', Alamat: ' + (dd.alamat || 'Jakarta'),
            'TUJUAN: ' + (n.purpose || 'Mengajukan pembiayaan'),
            '',
            'DOKUMEN: KTP valid, NPWP ' + ((n.dokumen && n.dokumen.npwp) || 'valid') + '.',
            '',
            'ATURAN ROLEPLAY: Kamu PEMOHON. Jawab pertanyaan AO dengan jujur. Berikan data hanya jika diminta. Maks 3 kalimat per pesan. Jangan pernah mengaku sebagai AI atau chatbot.'
        ].join('\n');
    }

    var currentNasabah = null;

    function applyNasabah(scenarioData) {
        if (!scenarioData || !scenarioData.nasabah) return;
        var n = scenarioData.nasabah;
        currentNasabah = {
            name: n.name || 'Pemohon',
            tone: n.tone || 'Formal',
            status: n.personality || 'Profesional',
            systemPrompt: buildAOSystemPrompt(scenarioData),
            opening: 'Assalamualaikum. Saya ' + n.name + '. ' + (n.purpose || 'Saya ingin mengajukan pembiayaan.') + ' Bagaimana prosedurnya?'
        };
        document.getElementById('customerName').textContent = currentNasabah.name;
        document.getElementById('customerRole').textContent = n.purpose || 'Pemohon Pembiayaan';
        document.getElementById('customerAvatar').src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(n.name) + '&background=0d5c46&color=8ed5b9&bold=true&size=128';
        document.getElementById('customerStatus').textContent = 'Status: ' + (n.personality || 'Profesional');
        document.getElementById('customerTone').textContent = 'Tone: ' + (n.tone || 'Formal');
    }

    // ─── DOKUMEN ─────────────────────────────────────────────────
    function loadDokumen(scenarioData) {
        var dokEl = document.getElementById('dokumenList');
        if (!dokEl) return;

        var dok = scenarioData && scenarioData.nasabah && scenarioData.nasabah.dokumen;
        if (!dok) {
            dokEl.innerHTML = '<p class="text-sm text-on-surface-variant italic">Tidak ada data dokumen untuk skenario ini.</p>';
            return;
        }

        var map = {
            ktp: 'KTP Elektronik', npwp: 'NPWP', slip_gaji: 'Slip Gaji',
            agunan: 'Dokumen Agunan', surat_usaha: 'Surat Keterangan Usaha',
            rekening_koran: 'Rekening Koran', slik_ojk: 'BI Checking / SLIK OJK',
            foto_usaha: 'Foto Usaha & Agunan'
        };

        // Restore state from localStorage
        var savedVerif = [];
        try { savedVerif = JSON.parse(localStorage.getItem('lidm_ao_dokumen_verif') || '[]'); } catch(e) {}

        dokumenItems = [];
        var keys = Object.keys(dok);
        var html = '';
        for (var i = 0; i < keys.length; i++) {
            var key = keys[i];
            var status = dok[key];
            var label = map[key] || key.replace(/_/g, ' ');

            // Check saved state
            var saved = savedVerif.find(function(s) { return s.key === key; });
            var checked = saved ? saved.checked : false;
            var isDone = checked;

            var statusClass = status === 'valid' || status === 'lengkap' || status === 'tersedia' || status === 'lancar' ? 'valid' :
                status === 'indikasi_palsu' || status === 'mencurigakan' || status === 'bermasalah' ? 'warning' : 'na';
            var statusLabel = status === 'valid' || status === 'lengkap' || status === 'tersedia' || status === 'lancar' ? 'Valid' :
                status === 'indikasi_palsu' || status === 'mencurigakan' ? '⚠ Indikasi Palsu' :
                status === 'bermasalah' ? '⚠ Bermasalah' : status === 'tidak_ada' || status === 'tidak_lengkap' ? '✗ Tidak Ada' : status || '-';
            var statusIcon = status === 'valid' || status === 'lengkap' || status === 'tersedia' || status === 'lancar' ? 'check_circle' :
                status === 'indikasi_palsu' || status === 'mencurigakan' || status === 'bermasalah' ? 'warning' : 'cancel';

            dokumenItems.push({ key: key, label: label, status: status, checked: checked });

            html += '<div class="doc-item flex items-center justify-between p-2.5 rounded-lg border border-outline-variant/30 ' + (isDone ? 'bg-primary/5' : 'bg-surface-container-low') + '" id="doc-' + key + '">' +
                '<div class="flex items-center gap-2 min-w-0">' +
                '<span class="material-symbols-outlined text-[16px] ' + (statusClass === 'valid' ? 'text-primary' : statusClass === 'warning' ? 'text-error' : 'text-on-surface-variant') + '">' + statusIcon + '</span>' +
                '<span class="text-xs text-ivory-text truncate">' + label + '</span>' +
                '<span class="doc-status ' + statusClass + '">' + statusLabel + '</span>' +
                '</div>' +
                '<button onclick="toggleDokumenAO(\'' + key + '\')" id="docbtn-' + key + '" class="px-2 py-1 rounded text-[9px] font-bold uppercase ' + (isDone ? 'bg-primary/10 text-primary border border-primary' : 'bg-surface-container-high text-on-surface-variant border border-outline-variant') + ' hover:bg-primary/10 hover:text-primary transition-all">' +
                (isDone ? 'Terverifikasi' : 'Verifikasi') + '</button></div>';
        }
        dokEl.innerHTML = html;
        updateDokumenCount();
    }

    window.toggleDokumenAO = function(key) {
        var item = null;
        for (var i = 0; i < dokumenItems.length; i++) {
            if (dokumenItems[i].key === key) { item = dokumenItems[i]; break; }
        }
        if (!item) return;
        item.checked = !item.checked;

        var btn = document.getElementById('docbtn-' + key);
        var row = document.getElementById('doc-' + key);
        if (item.checked) {
            btn.className = 'px-2 py-1 rounded text-[9px] font-bold uppercase bg-primary/10 text-primary border border-primary';
            btn.textContent = 'Terverifikasi';
            if (row) row.classList.add('done');
        } else {
            btn.className = 'px-2 py-1 rounded text-[9px] font-bold uppercase bg-surface-container-high text-on-surface-variant border border-outline-variant hover:bg-primary/10 hover:text-primary transition-all';
            btn.textContent = 'Verifikasi';
            if (row) row.classList.remove('done');
        }
        saveDokumenState();
        updateDokumenCount();
        updateAoProgress();
    };

    function saveDokumenState() {
        var state = [];
        for (var i = 0; i < dokumenItems.length; i++) {
            state.push({ key: dokumenItems[i].key, checked: dokumenItems[i].checked });
        }
        localStorage.setItem('lidm_ao_dokumen_verif', JSON.stringify(state));
    }

    function updateDokumenCount() {
        var total = dokumenItems.length;
        var done = 0;
        for (var i = 0; i < dokumenItems.length; i++) { if (dokumenItems[i].checked) done++; }
        document.getElementById('dokCount').textContent = done + '/' + total + ' Terverifikasi';
    }

    // ─── TAB ─────────────────────────────────────────────────────
    function switchTab(tab) {
        document.querySelectorAll('.tab-btn').forEach(function(b) { b.classList.remove('active', 'bg-tertiary/10', 'text-tertiary'); });
        document.querySelectorAll('.tab-panel').forEach(function(p) { p.classList.add('hidden'); });

        if (tab === 'dokumen') {
            document.getElementById('tabDokumen').classList.add('active', 'bg-tertiary/10', 'text-tertiary');
            document.getElementById('panelDokumen').classList.remove('hidden');
        } else if (tab === '5c') {
            document.getElementById('tab5C').classList.add('active', 'bg-tertiary/10', 'text-tertiary');
            document.getElementById('panel5C').classList.remove('hidden');
        } else if (tab === 'keputusan') {
            document.getElementById('tabKeputusan').classList.add('active', 'bg-tertiary/10', 'text-tertiary');
            document.getElementById('panelKeputusan').classList.remove('hidden');
        }
    }

    // ─── 5C ──────────────────────────────────────────────────────
    function update5C(field) {
        var val = parseInt(document.getElementById('5c-' + field).value) || 0;
        document.getElementById('val-' + field).textContent = val;
        analisis5C[field] = val;
        updateAoProgress();
    }

    function simpanAnalisis5C() {
        analisis5C.character = parseInt(document.getElementById('5c-character').value) || 0;
        analisis5C.capacity = parseInt(document.getElementById('5c-capacity').value) || 0;
        analisis5C.capital = parseInt(document.getElementById('5c-capital').value) || 0;
        analisis5C.collateral = parseInt(document.getElementById('5c-collateral').value) || 0;
        analisis5C.condition = parseInt(document.getElementById('5c-condition').value) || 0;
        analisis5C.syariah = parseInt(document.getElementById('5c-syariah').value) || 0;
        localStorage.setItem('lidm_ao_analisis_5c', JSON.stringify(analisis5C));
        ToggleEngine.toast('Analisis 5C tersimpan!', { type: 'success' });
        updateAoProgress();
    }

    // ─── KEPUTUSAN ───────────────────────────────────────────────
    function pilihKeputusan(kep) {
        currentKeputusan = kep;
        document.querySelectorAll('#panelKeputusan .rounded-xl').forEach(function(b) {
            b.classList.remove('ring-2', 'ring-tertiary', 'bg-tertiary/5');
        });
        var el = document.getElementById('kep-' + kep);
        if (el) el.classList.add('ring-2', 'ring-tertiary', 'bg-tertiary/5');
    }

    function simpanKeputusan() {
        if (!currentKeputusan) { ToggleEngine.toast('Pilih keputusan terlebih dahulu!', { type: 'error' }); return; }
        var alasan = document.getElementById('alasanKeputusan').value.trim();
        if (!alasan) { ToggleEngine.toast('Tuliskan alasan keputusan!', { type: 'error' }); return; }

        analisis5C.keputusan = currentKeputusan;
        analisis5C.alasan = alasan;
        localStorage.setItem('lidm_ao_analisis_5c', JSON.stringify(analisis5C));
        localStorage.setItem('lidm_ao_keputusan', JSON.stringify({ keputusan: currentKeputusan, alasan: alasan }));
        ToggleEngine.toast('Keputusan tersimpan: ' + currentKeputusan.replace(/_/g, ' '), { type: 'success' });
        updateAoProgress();
    }

    // ─── PROGRESS ────────────────────────────────────────────────
    function updateAoProgress() {
        var docDone = 0;
        for (var i = 0; i < dokumenItems.length; i++) { if (dokumenItems[i].checked) docDone++; }
        var docPct = dokumenItems.length > 0 ? (docDone / dokumenItems.length) * 20 : 0;

        var cVals = [analisis5C.character, analisis5C.capacity, analisis5C.capital, analisis5C.collateral, analisis5C.condition, analisis5C.syariah];
        var cAvg = 0;
        for (var ci = 0; ci < cVals.length; ci++) cAvg += cVals[ci];
        cAvg = cAvg / cVals.length;
        var cPct = cAvg > 0 ? 40 : 0;

        var kepPct = analisis5C.keputusan ? 40 : 0;
        var total = Math.round(docPct + cPct * 0.4 + kepPct * 0.4);
        total = Math.min(100, total);

        document.getElementById('aoProgress').textContent = total + '%';
        document.getElementById('aoProgressBar').style.width = total + '%';
        // Auto-complete when all 5C analyzed + syariah + keputusan made
        var all5cDone = analisis5C.character > 0 && analisis5C.capacity > 0 && analisis5C.capital > 0 && analisis5C.collateral > 0 && analisis5C.condition > 0;
        var syariahDone = analisis5C.syariah > 0;
        var keputusanDone = !!analisis5C.keputusan;
        if (all5cDone && syariahDone && keputusanDone && !autoCompleteTriggered) {
            autoCompleteSimulation();
        }
    }

    // ─── AI ──────────────────────────────────────────────────────
    var AI_CONFIG_KEY = 'lidm_ai_config';
    function getAiConfig() {
        var raw = localStorage.getItem(AI_CONFIG_KEY);
        if (raw) try { return JSON.parse(raw); } catch(e) {}
        return { endpoint: 'http://localhost:20128/v1', model: 'claude-Fabel-5', apiKey: '', maxTokens: 1000 };
    }
    function openAiConfig() {
        var cfg = getAiConfig();
        cfg.endpoint = prompt('Endpoint:', cfg.endpoint) || cfg.endpoint;
        cfg.model = prompt('Model:', cfg.model) || cfg.model;
        var displayKey = '';
        if (cfg.apiKey && cfg.apiKey.length > 4) {
            displayKey = '*'.repeat(cfg.apiKey.length - 4) + cfg.apiKey.slice(-4);
        } else if (cfg.apiKey) {
            displayKey = '*'.repeat(cfg.apiKey.length);
        }
        var k = prompt('API Key (mulai ketik untuk mengubah):\nKey saat ini: ' + (displayKey || '(kosong)'), '');
        if (k !== null && k.trim()) cfg.apiKey = k.trim();
        localStorage.setItem(AI_CONFIG_KEY, JSON.stringify(cfg));
        ToggleEngine.toast('Konfigurasi tersimpan', { type: 'success' });
    }

    function addMessage(text, isUser, skipSave) {
        var safeText = String(text).replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/\n/g,'<br>');
        var time = new Date().toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});
        var msg = document.createElement('div');
        msg.className = 'flex gap-4 ' + (isUser ? 'justify-end' : '') + ' animate-fade-in';
        msg.innerHTML = '<div class="flex gap-4 max-w-[85%] ' + (isUser ? 'flex-row-reverse text-right' : '') + '">' +
            '<div class="w-8 h-8 rounded-full ' + (isUser ? 'bg-tertiary' : 'bg-tertiary') + ' flex-shrink-0 flex items-center justify-center">' +
            '<span class="material-symbols-outlined text-on-primary text-sm">' + (isUser ? 'badge' : 'contract_edit') + '</span></div>' +
            '<div class="p-4 rounded-2xl ' + (isUser ? 'bg-tertiary-container/20' : 'bg-surface-container-high') + ' border border-outline-variant/30 shadow-sm">' +
            '<p class="text-sm leading-relaxed text-' + (isUser ? 'tertiary' : 'ivory-text') + '">' + safeText + '</p>' +
            '<span class="text-[10px] text-on-surface-variant mt-2 block">' + time + '</span></div></div>';
        chatContainer.appendChild(msg);
        chatContainer.scrollTop = chatContainer.scrollHeight;
        if (skipSave) return;
        var origin = isUser ? 'student' : 'ai';
        chatHistory.push({ id:'msg_'+Date.now(), from: origin, text: text, time: time });
        localStorage.setItem(CHAT_HISTORY_KEY, JSON.stringify(chatHistory));
    }

    function callAiApi(userText) {
        if (isLoading || !currentNasabah) return;
        var cfg = getAiConfig();
        isLoading = true;

        var messages = [{ role:'system', content: currentNasabah.systemPrompt }];
        var ctx = 'KONTEKS: Kamu di bank syariah. AO bernama ' + (localStorage.getItem('currentUser')||'AO') + ' mewawancaraimu. Jawab sebagai pemohon.';
        messages.push({ role:'user', content: ctx });
        messages.push({ role:'assistant', content: 'Baik, saya pemohon pembiayaan.' });

        if (!openingContextSent) {
            messages.push({ role:'user', content: currentNasabah.opening });
            messages.push({ role:'assistant', content: 'Baik, silakan.' });
            openingContextSent = true;
        }
        for (var j=0; j<chatHistory.length; j++) {
            var m = chatHistory[j];
            if (m.from === 'student') messages.push({ role:'user', content: m.text });
            else if (m.from === 'ai') messages.push({ role:'assistant', content: m.text });
        }
        messages.push({ role:'user', content: userText });

        var lid = 'load_'+Date.now();
        var lel = document.createElement('div'); lel.id=lid; lel.className='flex gap-4 animate-fade-in';
        lel.innerHTML = '<div class="flex gap-4 max-w-[85%]"><div class="w-8 h-8 rounded-full bg-tertiary flex-shrink-0 flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-sm">contract_edit</span></div><div class="p-4 rounded-2xl bg-surface-container-high border border-outline-variant/30 shadow-sm"><p class="text-sm text-on-surface-variant italic"><span class="typing-dot">.</span><span class="typing-dot">.</span><span class="typing-dot">.</span></p></div></div>';
        chatContainer.appendChild(lel); chatContainer.scrollTop = chatContainer.scrollHeight;

        var controller = new AbortController();
        var to = setTimeout(function(){ controller.abort(); }, 60000);

        fetch('api-proxy.php', {
            method:'POST', headers:{'Content-Type':'application/json'},
            body: JSON.stringify({ apiKey: cfg.apiKey, endpoint: cfg.endpoint, model: cfg.model, messages: messages, maxTokens: cfg.maxTokens||1000, temperature:0.7 }),
            signal: controller.signal
        })
        .then(function(r){ clearTimeout(to); return r.json(); })
        .then(function(d){
            document.getElementById(lid)?.remove(); isLoading = false;
            var reply = d.choices && d.choices[0] ? d.choices[0].message.content.trim() : 'Maaf, bisa diulang?';
            if (reply.length > 500) reply = reply.substring(0,500);
            addMessage(reply, false);
            updateSupervisorFeedback();
        })
        .catch(function(er){ clearTimeout(to); document.getElementById(lid)?.remove(); isLoading = false; addMessage('Maaf, koneksi terputus.', false); });
    }

    // ─── ACTIONS ─────────────────────────────────────────────────
    function handleSambut() {
        if(isLoading) return;
        var msgs = ["Assalamu'alaikum. Selamat datang. Saya Account Officer yang akan membantu proses pengajuan pembiayaan Bapak/Ibu. Silakan ceritakan kebutuhan Anda.", "Selamat siang. Silakan sampaikan keperluan pembiayaan Bapak/Ibu. Saya akan bantu analisis."];
        var msg = msgs[Math.floor(Math.random() * msgs.length)];
        addMessage(msg, true); input.value = '';
        setTimeout(function(){ callAiApi(msg); }, 400);
    }

    function handleVerifDokumen() {
        if(isLoading) return;
        var msg = 'Baik, saya akan periksa kelengkapan dokumen pembiayaan Bapak/Ibu. Silakan sampaikan dokumen apa saja yang sudah disiapkan.';
        addMessage(msg, true); input.value = '';
        switchTab('dokumen');
        setTimeout(function(){ callAiApi(msg); }, 400);
    }

    function handleAnalisis5C() {
        if(isLoading) return;
        var msg = 'Baik, sekarang saya akan melakukan analisis 5C untuk menilai kelayakan pembiayaan. Saya akan mulai dari aspek Character - bagaimana riwayat keuangan Bapak/Ibu?';
        addMessage(msg, true); input.value = '';
        switchTab('5c');
        setTimeout(function(){ callAiApi(msg); }, 400);
    }

    function handleKeputusan() {
        if(isLoading) return;
        var msg = 'Baik, berdasarkan analisis data dan dokumen, saya akan memberikan rekomendasi keputusan pembiayaan.';
        addMessage(msg, true); input.value = '';
        switchTab('keputusan');
        setTimeout(function(){ callAiApi(msg); }, 400);
    }

    // ─── SUPERVISOR ──────────────────────────────────────────────
    function updateSupervisorFeedback() {
        var chatText = '';
        for (var ci=0; ci<chatHistory.length; ci++) {
            if (chatHistory[ci].from === 'student') chatText += ' ' + chatHistory[ci].text;
        }
        chatText = chatText.toLowerCase();
        var fb = document.getElementById('supervisorFeedback'); if (!fb) return;

        var sudahSalam = /assalamu|salam|selamat/i.test(chatText);
        var sudahTanyaTujuan = /tujuan|butuh|keperluan|pembiayaan|mengajukan/i.test(chatText);
        var sudahTanyaUsaha = /usaha|bisnis|kerja|penghasilan|omzet/i.test(chatText);
        var sudah5C = /character|capacity|capital|collateral|condition|analisis 5c/i.test(chatText);

        var msg = '';
        if (!sudahSalam) msg = 'Sambut pemohon dengan salam Islami dan tanyakan tujuan pengajuan pembiayaan.';
        else if (!sudahTanyaTujuan) msg = 'Tanyakan tujuan pembiayaan dan kebutuhan dana pemohon.';
        else if (!sudahTanyaUsaha) msg = 'Gali informasi usaha/penghasilan pemohon untuk analisis Capacity.';
        else if (!sudah5C) msg = 'Buka tab Analisis 5C dan nilai setiap aspek berdasarkan hasil wawancara dan dokumen.';
        else if (dokumenItems.length > 0) {
            var done = 0; for (var di=0; di<dokumenItems.length; di++) { if(dokumenItems[di].checked) done++; }
            if (done < dokumenItems.length) msg = 'Verifikasi dokumen di tab Dokumen. Periksa status setiap dokumen.';
            else if (!analisis5C.keputusan) msg = 'Buka tab Keputusan dan berikan rekomendasi akhir (Layak/Layak Bersyarat/Tidak Layak).';
            else msg = 'Semua langkah selesai. Akhiri simulasi untuk melihat evaluasi.';
        } else {
            msg = 'Verifikasi dokumen dan lengkapi analisis 5C sebelum memberikan keputusan.';
        }
        fb.textContent = '“' + msg + '”';
    }

    function addInstructionBanner() {
        if (chatContainer.querySelector('.instruction-banner')) return;
        var i = document.createElement('div'); i.className = 'flex justify-center instruction-banner';
        i.innerHTML = '<div class="bg-tertiary/5 border border-tertiary/20 px-4 py-2 rounded-full flex items-center gap-2"><span class="material-symbols-outlined text-tertiary text-sm">info</span><span class="text-xs text-tertiary font-medium">Sambut pemohon dan lakukan wawancara untuk analisis kelayakan 5C.</span></div>';
        chatContainer.appendChild(i);
    }

    // ─── AUTO-COMPLETE ──────────────────────────────────────────
    function autoCompleteSimulation() {
        if (autoCompleteTriggered) return;
        autoCompleteTriggered = true;

        var scenarioData = getScenarioData();
        var title = (scenarioData && scenarioData.title) || (scenarioData && scenarioData.scenario && scenarioData.scenario.title) || '';
        var scenarioType = detectAOScenario(title);
        var closingMsg = getAOClosingMessage(scenarioType);
        addMessage(closingMsg, false);

        var selesaiBanner = document.createElement('div');
        selesaiBanner.className = 'flex justify-center animate-fade-in';
        selesaiBanner.innerHTML = '<div class="bg-tertiary/10 border border-tertiary/20 px-4 py-3 rounded-full flex items-center gap-2"><span class="material-symbols-outlined text-tertiary text-sm">check_circle</span><span class="text-xs text-tertiary font-medium">Analisis selesai! Pemohon mengakhiri percakapan.</span></div>';
        chatContainer.appendChild(selesaiBanner);
        chatContainer.scrollTop = chatContainer.scrollHeight;

        input.disabled = true;
        input.placeholder = 'Analisis selesai...';
        sendBtn.disabled = true;
        sendBtn.style.opacity = '0.5';
        sendBtn.style.cursor = 'not-allowed';
        document.querySelectorAll('#btnSambut, #btnVerifDokumen, #btnAnalisis5C, #btnKeputusan').forEach(function(btn) {
            btn.style.opacity = '0.4';
            btn.style.pointerEvents = 'none';
        });

        if (typeof ToggleEngine !== 'undefined' && ToggleEngine.toast) {
            ToggleEngine.toast('✅ Analisis selesai! AI pemohon mengakhiri percakapan.', { type: 'success', duration: 5000 });
        }
        setTimeout(function() { doAkhiri(); }, 2500);
    }

    function detectAOScenario(title) {
        if (!title) return 'umum';
        var t = title.toLowerCase();
        if (t.indexOf('fraud') >= 0 || t.indexOf('mencurigakan') >= 0 || t.indexOf('palsu') >= 0) return 'fraud';
        if (t.indexOf('investasi') >= 0 || t.indexOf('mesin') >= 0) return 'investasi';
        if (t.indexOf('umkm') >= 0 || t.indexOf('usaha') >= 0 || t.indexOf('modal') >= 0 || t.indexOf('mikro') >= 0 || t.indexOf('pertanian') >= 0 || t.indexOf('batik') >= 0 || t.indexOf('warung') >= 0) return 'umkm';
        return 'umum';
    }

    function getAOClosingMessage(type) {
        var msgs = {
            umkm: ['Terima kasih, Pak/Bu. Saya sudah jelaskan semua usaha saya. Mohon diproses pembiayaannya. Wassalamu\'alaikum.','Alhamdulillah, semoga diterima. Saya tunggu keputusannya. Terima kasih banyak.'],
            fraud: ['Baik, Pak/Bu. Saya sudah memberikan semua data yang diminta. Wassalamu\'alaikum.','Terima kasih atas waktunya. Saya tunggu hasil verifikasi lebih lanjut.'],
            investasi: ['Terima kasih, Pak/Bu. Rencana investasi sudah saya sampaikan. Mohon diproses. Wassalamu\'alaikum.','Alhamdulillah, semoga sesuai harapan. Terima kasih atas arahannya.']
        };
        var arr = msgs[type] || ['Terima kasih, Pak/Bu. Saya sudah memberikan semua data yang diperlukan. Wassalamu\'alaikum.'];
        return arr[Math.floor(Math.random() * arr.length)];
    }

    // ─── AKHIRI ──────────────────────────────────────────────────
    function handleAkhiri() {
        if (isLoading || autoCompleteTriggered) return;
        ToggleEngine.modal('confirmAkhiriOverlay', { force: true });
    }

    function doAkhiri() {
        if (localStorage.getItem('lidm_simulasi_ended') === 'true') return;
        localStorage.setItem('lidm_simulasi_ended', 'true');
        var startTime = localStorage.getItem('simulasi_start_time');
        var duration = startTime ? Math.floor((Date.now() - parseInt(startTime))/1000) : 0;

        var lel = document.createElement('div'); lel.className='flex justify-center animate-fade-in';
        lel.innerHTML = '<div class="bg-tertiary/10 border border-tertiary/20 px-6 py-3 rounded-full flex items-center gap-2"><span class="material-symbols-outlined text-tertiary animate-spin">sync</span><span class="text-xs text-tertiary font-medium">AI Supervisor mengevaluasi...</span></div>';
        chatContainer.appendChild(lel); chatContainer.scrollTop = chatContainer.scrollHeight;

        setTimeout(function() {
            lel.remove();
            if (window.LIDM) {
                var label = localStorage.getItem('lidm_scenario_context') || 'ao';
                var result = LIDM.evaluateRoleSimulasi('ao', label, chatHistory, duration);
                localStorage.setItem('lidm_last_chat_detail', JSON.stringify(chatHistory));

                var html = '<div class="flex justify-center animate-fade-in"><div class="bg-surface-container-high border border-tertiary/30 rounded-2xl p-6 max-w-md w-full shadow-lg">' +
                    '<div class="text-center mb-4"><span class="material-symbols-outlined text-4xl text-tertiary" style="font-variation-settings:\'FILL\' 1;">task_alt</span></div>' +
                    '<h3 class="text-lg font-bold text-ivory-text text-center mb-2">Simulasi AO Selesai!</h3>' +
                    '<div class="space-y-2 text-sm">' +
                    '<div class="flex justify-between"><span>Skor Akhir</span><span class="font-bold text-tertiary">' + result.skor + '/100</span></div>' +
                    '<div class="flex justify-between"><span>Analisis 5C</span><span class="font-bold text-tertiary">' + (result.komponen.analisis||0) + '/100</span></div>' +
                    '<div class="flex justify-between"><span>Kepatuhan Syariah</span><span class="font-bold text-tertiary">' + (result.komponen.kepatuhan||0) + '/100</span></div>' +
                    '<div class="flex justify-between"><span>Komunikasi</span><span class="font-bold text-tertiary">' + (result.komponen.komunikasi||0) + '/100</span></div>' +
                    '<div class="flex justify-between"><span>XP</span><span class="font-bold text-warning-amber">+' + result.xp + ' XP</span></div>' +
                    '</div>' +
                    '<div class="mt-4 flex gap-2">' +
                    '<button onclick="window.location.href=\'../Dashboard_Siswa/Dashboard_siswa.php\'" class="flex-1 py-2.5 bg-tertiary text-on-primary rounded-lg text-sm font-bold hover:brightness-110">Ke Dashboard</button>' +
                    '<button onclick="window.location.href=\'Pilih_Role.php\'" class="flex-1 py-2.5 bg-surface-container-high rounded-lg text-sm font-bold border border-outline-variant hover:bg-surface-variant">Coba Role Lain</button>' +
                    '</div></div></div>';
                chatContainer.innerHTML += html;
                chatContainer.scrollTop = chatContainer.scrollHeight;
                try { new BroadcastChannel('lidm_simulation').postMessage({ type:'simulation_complete', role:'ao', scenario: label, xp: result.xp, skor: result.skor }); } catch(e) {}
            }
        }, 1500);
    }

    // ─── INIT ───────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        var scenarioData = getScenarioData();
        var currentRole = localStorage.getItem('lidm_current_role');

        if (!currentRole || currentRole !== 'ao') {
            window.location.href = 'Pilih_Role.php'; return;
        }

        // Level check
        var level = parseInt(localStorage.getItem('lidm_level') || '1', 10);
        if (level < 3) {
            ToggleEngine.toast('Role AO memerlukan Level 3+. Selesaikan simulasi lain.', { type: 'warning', duration: 5000 });
            setTimeout(function() { window.location.href = 'Pilih_Role.php'; }, 2000);
            return;
        }

        if (scenarioData && scenarioData.nasabah) {
            applyNasabah(scenarioData);
            loadDokumen(scenarioData);
        } else {
            var fallback = (window.LIDM && LIDM.getFallbackScenario) ? LIDM.getFallbackScenario('ao') : null;
            if (fallback) { applyNasabah(fallback); loadDokumen(fallback); }
        }

        // Restore 5C from localStorage
        try {
            var saved5C = JSON.parse(localStorage.getItem('lidm_ao_analisis_5c') || '{}');
            if (saved5C.character !== undefined) {
                analisis5C = saved5C;
                ['character','capacity','capital','collateral','condition','syariah'].forEach(function(f) {
                    var el = document.getElementById('5c-'+f);
                    var valEl = document.getElementById('val-'+f);
                    if (el && saved5C[f] !== undefined) { el.value = saved5C[f]; if (valEl) valEl.textContent = saved5C[f]; }
                });
            }
        } catch(e) {}

        // Restore keputusan
        try {
            var savedKep = JSON.parse(localStorage.getItem('lidm_ao_keputusan') || '{}');
            if (savedKep.keputusan) {
                currentKeputusan = savedKep.keputusan;
                pilihKeputusan(savedKep.keputusan);
                document.getElementById('alasanKeputusan').value = savedKep.alasan || '';
            }
        } catch(e) {}

        var stored = localStorage.getItem(CHAT_HISTORY_KEY);
        if (stored) { try { chatHistory = JSON.parse(stored); } catch(e) {} }

        chatContainer.innerHTML = '';
        if (chatHistory.length > 0) {
            for (var hi=0; hi<chatHistory.length; hi++) {
                addMessage(chatHistory[hi].text, chatHistory[hi].from === 'student', true);
            }
        } else if (currentNasabah) {
            addMessage(currentNasabah.opening, false, false);
        }
        addInstructionBanner();
        updateSupervisorFeedback();
        updateAoProgress();

        document.getElementById('btnSambut').addEventListener('click', handleSambut);
        document.getElementById('btnVerifDokumen').addEventListener('click', handleVerifDokumen);
        document.getElementById('btnAnalisis5C').addEventListener('click', handleAnalisis5C);
        document.getElementById('btnKeputusan').addEventListener('click', handleKeputusan);
        document.getElementById('btnAkhiri').addEventListener('click', handleAkhiri);
        document.getElementById('btnAiConfig').addEventListener('click', openAiConfig);
        document.getElementById('confirmAkhiriYa').addEventListener('click', function() { ToggleEngine.modal('confirmAkhiriOverlay',{force:false}); doAkhiri(); });
        document.getElementById('confirmAkhiriBatal').addEventListener('click', function() { ToggleEngine.modal('confirmAkhiriOverlay',{force:false}); });

        var lastSendTime = 0;
        sendBtn.addEventListener('click', function() {
            if (isLoading) return;
            var now = Date.now();
            if (now - lastSendTime < 1000) {
                ToggleEngine.toast('Harap tunggu 1 detik sebelum mengirim pesan lagi.', { type: 'warning', duration: 2000 });
                return;
            }
            var text = input.value.trim();
            if (!text) return;
            addMessage(text, true); input.value = '';
            lastSendTime = now;
            sendBtn.disabled = true;
            setTimeout(function() { sendBtn.disabled = false; }, 1000);
            callAiApi(text);
        });
        input.addEventListener('keypress', function(e) { if (e.key === 'Enter') sendBtn.click(); });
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
    })();
    </script>
    <!-- Confirm End Modal -->
    <div id="confirmAkhiriOverlay" class="toggle-overlay fixed inset-0 z-[200] hidden bg-overlay/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="toggle-modal bg-surface rounded-2xl w-full max-w-sm p-6 md:p-8 shadow-modal border border-outline/30">
            <div class="text-center mb-6">
                <div class="w-14 h-14 rounded-full bg-error/10 flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-error text-3xl" style="font-variation-settings:'FILL' 1;">stop_circle</span>
                </div>
                <h3 class="font-headline-md text-headline-md font-bold text-ivory-text mb-2">Akhiri Simulasi AO?</h3>
                <p class="text-sm text-on-surface-variant">Analisis 5C dan keputusan akan dievaluasi oleh AI Supervisor.</p>
            </div>
            <div class="flex gap-3">
                <button id="confirmAkhiriBatal" class="flex-1 py-2.5 bg-surface-container-high text-on-surface rounded-lg text-sm font-bold border border-outline-variant hover:bg-surface-variant transition-all">Batal</button>
                <button id="confirmAkhiriYa" class="flex-1 py-2.5 bg-error text-white rounded-lg text-sm font-bold hover:brightness-110 transition-all">Ya, Akhiri</button>
            </div>
        </div>
    </div>
    <div id="langToggle" style="position:fixed;bottom:80px;right:16px;z-index:9999;display:flex;gap:4px;background:rgb(var(--surface));padding:4px;border-radius:8px;border:1px solid rgb(var(--border));box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <button onclick="if(window.appI18n){window.appI18n.setLanguage('id')}" id="langBtnId" style="padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:none;background:var(--primary,#047857);color:#fff;">ID</button>
        <button onclick="if(window.appI18n){window.appI18n.setLanguage('en')}" id="langBtnEn" style="padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:none;background:transparent;color:var(--text,#1a1a2e);">EN</button>
    </div>
    <script>(function(){var lang=localStorage.getItem('appLanguage')||'id';var bId=document.getElementById('langBtnId');var bEn=document.getElementById('langBtnEn');if(lang==='en'){bId.style.background='transparent';bId.style.color='var(--text,#1a1a2e)';bEn.style.background='var(--primary,#bb86fc)';bEn.style.color='#fff';}else{bEn.style.background='transparent';bEn.style.color='var(--text,#1a1a2e)';bId.style.background='var(--primary,#bb86fc)';bId.style.color='#fff';}})();</script>
<?php include '../includes/footer-common.php'; ?>
</body>
</html>
