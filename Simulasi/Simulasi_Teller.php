<?php
$activePage = 'simulasi';
$pageTitle = 'SmartBank AI - Teller Simulation';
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
    @keyframes subtle-glow { 0%,100% { box-shadow: 0 0 15px rgba(var(--secondary), 0.08); } 50% { box-shadow: 0 0 25px rgba(var(--secondary), 0.15); } }
    .ai-pulse { animation: subtle-glow 3s infinite ease-in-out; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fadeInUp 0.3s ease forwards; }
    @keyframes typingDot { 0%, 20% { opacity: 0; } 50% { opacity: 1; } 100% { opacity: 0; } }
    .typing-dot { animation: typingDot 1.4s infinite; font-size: 1.2em; line-height: 1; }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }
    .tab-btn { transition: all 0.2s ease; }
    .tab-btn.active { background: rgb(var(--secondary)); color: rgb(var(--on-primary)); }
    .valid-icon.valid { color: #22c55e; }
    .valid-icon.invalid { color: #ef4444; }
    .valid-icon.pending { color: rgb(var(--text-secondary)); }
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
                                <img id="customerAvatar" alt="Nasabah" class="w-12 h-12 rounded-full border-2 border-secondary object-cover"
                                    src="https://ui-avatars.com/api/?name=Nasabah&background=0d5c46&color=8ed5b9&bold=true" />
                                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-surface"></div>
                            </div>
                            <div>
                                <h3 class="font-bold text-ivory-text leading-tight"><span id="customerName">Nasabah</span></h3>
                                <span class="text-xs text-on-surface-variant">Teller · <span id="customerRole">Transaksi</span></span>
                            </div>
                        </div>
                        <div class="flex gap-2 items-center">
                            <span id="customerStatus" class="px-2 py-1 rounded bg-secondary-container/20 text-secondary text-[10px] font-bold uppercase tracking-wider">Status: Sabar</span>
                            <span id="customerTone" class="px-2 py-1 rounded bg-secondary/20 text-secondary text-[10px] font-bold uppercase tracking-wider">Tone: Formal</span>
                            <button id="btnAiConfig" class="p-1 rounded hover:bg-surface-variant text-on-surface-variant hover:text-secondary transition-all" title="Konfigurasi AI">
                                <span class="material-symbols-outlined text-sm">tune</span>
                            </button>
                        </div>
                    </div>
                    <!-- Chat Container -->
                    <div class="flex-1 overflow-y-auto p-6 space-y-6 custom-scrollbar" id="chat-container"></div>
                    <!-- Chat Input -->
                    <div class="p-4 bg-surface-container border-t border-outline-variant">
                        <div class="flex gap-4 items-center">
                            <input id="chatInputField" class="flex-1 bg-surface-container-lowest border border-outline-variant rounded-full px-5 py-3 focus:ring-1 focus:ring-secondary focus:border-secondary outline-none text-sm" placeholder="Ketik jawaban Anda di sini..." type="text" />
                            <button id="chatSendBtn" class="w-12 h-12 bg-secondary text-on-primary rounded-full flex items-center justify-center shadow-lg hover:scale-105 active:scale-95 transition-transform">
                                <span class="material-symbols-outlined">send</span>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Teller Action Buttons -->
                <div class="grid grid-cols-5 gap-2">
                    <button id="btnSambut" class="flex flex-col items-center justify-center gap-1 p-3 glass-panel rounded-xl hover:bg-secondary/10 border-b-4 border-secondary transition-all group">
                        <span class="material-symbols-outlined text-secondary group-hover:scale-110 transition-transform">waving_hand</span>
                        <span class="text-[10px] font-bold uppercase tracking-tight">Sambut</span>
                    </button>
                    <button id="btnProsesTransaksi" class="flex flex-col items-center justify-center gap-1 p-3 glass-panel rounded-xl hover:bg-secondary/10 border-b-4 border-secondary transition-all group">
                        <span class="material-symbols-outlined text-secondary group-hover:scale-110 transition-transform">point_of_sale</span>
                        <span class="text-[10px] font-bold uppercase tracking-tight">Proses Transaksi</span>
                    </button>
                    <button id="btnValidasiAkad" class="flex flex-col items-center justify-center gap-1 p-3 glass-panel rounded-xl hover:bg-secondary/10 border-b-4 border-secondary transition-all group">
                        <span class="material-symbols-outlined text-secondary group-hover:scale-110 transition-transform">gavel</span>
                        <span class="text-[10px] font-bold uppercase tracking-tight">Validasi Akad</span>
                    </button>
                    <button id="btnSelesaikan" class="flex flex-col items-center justify-center gap-1 p-3 glass-panel rounded-xl hover:bg-secondary/10 border-b-4 border-secondary transition-all group">
                        <span class="material-symbols-outlined text-secondary group-hover:scale-110 transition-transform">print</span>
                        <span class="text-[10px] font-bold uppercase tracking-tight">Cetak & Selesai</span>
                    </button>
                    <button id="btnAkhiri" class="flex flex-col items-center justify-center gap-1 p-3 glass-panel rounded-xl hover:bg-error/10 border-b-4 border-error transition-all group">
                        <span class="material-symbols-outlined text-error group-hover:scale-110 transition-transform">stop_circle</span>
                        <span class="text-[10px] font-bold uppercase tracking-tight">Akhiri</span>
                    </button>
                </div>
            </div>
            <!-- Right Panel: Transaction & Validation -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <!-- AI Supervisor -->
                <div class="relative rounded-xl overflow-hidden bg-surface border border-secondary/20 shadow-xl">
                    <div class="relative z-10 p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-lg bg-secondary/20 flex items-center justify-center">
                                <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-ivory-text text-lg">AI Supervisor</h4>
                                <span class="text-[10px] text-secondary/60 font-bold uppercase tracking-widest">Teller Compliance Engine</span>
                            </div>
                        </div>
                        <div class="bg-surface-container-low/60 backdrop-blur-md rounded-lg p-3 border-l-4 border-warning-amber mb-3">
                            <p class="text-sm text-ivory-text italic" id="supervisorFeedback">"Sambut nasabah dengan salam dan tanyakan transaksi yang akan dilakukan."</p>
                        </div>
                        <!-- Validation Progress -->
                        <div class="bg-surface-container-low/40 backdrop-blur-sm rounded-lg p-3">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[10px] text-secondary font-bold uppercase tracking-wider">Validasi Transaksi</span>
                                <span class="text-[10px] text-secondary/70 font-bold" id="validProgress">0/5</span>
                            </div>
                            <div class="space-y-1 text-[11px]">
                                <div class="flex items-center gap-2" id="v-identitas">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant valid-icon pending">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">Identitas Nasabah</span>
                                </div>
                                <div class="flex items-center gap-2" id="v-jenis">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant valid-icon pending">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">Jenis Transaksi</span>
                                </div>
                                <div class="flex items-center gap-2" id="v-nominal">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant valid-icon pending">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">Nominal Transaksi</span>
                                </div>
                                <div class="flex items-center gap-2" id="v-akad">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant valid-icon pending">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">Validasi Akad</span>
                                </div>
                                <div class="flex items-center gap-2" id="v-bukti">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant valid-icon pending">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">Bukti Transaksi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Transaction Form Panel -->
                <div class="glass-panel rounded-xl flex-1 flex flex-col shadow-lg overflow-hidden">
                    <div class="p-4 border-b border-outline-variant bg-surface-container-high/30">
                        <h4 class="font-bold text-ivory-text flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">point_of_sale</span> Form Transaksi
                            <span class="text-[9px] bg-secondary/10 text-secondary px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">Input Data</span>
                        </h4>
                    </div>
                    <div class="p-5 space-y-4 flex-1 overflow-y-auto custom-scrollbar">
                        <!-- Jenis Transaksi -->
                        <div>
                            <label class="font-label-caps text-label-caps text-on-surface-variant block mb-2">JENIS TRANSAKSI</label>
                            <div class="grid grid-cols-2 gap-2">
                                <button id="tx-setor" class="tx-type-btn px-3 py-2.5 rounded-lg border border-outline-variant text-xs font-bold text-on-surface-variant hover:border-secondary hover:text-secondary transition-all" onclick="pilihJenisTransaksi('setor')">
                                    <span class="material-symbols-outlined text-sm align-text-bottom">deposit</span> Setor Tunai
                                </button>
                                <button id="tx-tarik" class="tx-type-btn px-3 py-2.5 rounded-lg border border-outline-variant text-xs font-bold text-on-surface-variant hover:border-secondary hover:text-secondary transition-all" onclick="pilihJenisTransaksi('tarik')">
                                    <span class="material-symbols-outlined text-sm align-text-bottom">withdraw</span> Tarik Tunai
                                </button>
                                <button id="tx-transfer" class="tx-type-btn px-3 py-2.5 rounded-lg border border-outline-variant text-xs font-bold text-on-surface-variant hover:border-secondary hover:text-secondary transition-all" onclick="pilihJenisTransaksi('transfer')">
                                    <span class="material-symbols-outlined text-sm align-text-bottom">swap_horiz</span> Transfer
                                </button>
                                <button id="tx-tagihan" class="tx-type-btn px-3 py-2.5 rounded-lg border border-outline-variant text-xs font-bold text-on-surface-variant hover:border-secondary hover:text-secondary transition-all" onclick="pilihJenisTransaksi('tagihan')">
                                    <span class="material-symbols-outlined text-sm align-text-bottom">receipt_long</span> Bayar Tagihan
                                </button>
                            </div>
                        </div>
                        <!-- Nominal -->
                        <div>
                            <label class="font-label-caps text-label-caps text-on-surface-variant flex items-center gap-1 mb-2">NOMINAL TRANSAKSI
                                <span id="v-nominal-badge" class="ml-auto text-[9px] text-on-surface-variant">Belum diisi</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm font-bold">Rp</span>
                                <input id="inputNominal" type="number" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg pl-10 pr-4 py-3 text-sm focus:border-secondary outline-none" placeholder="0" oninput="updateValidasiProgress()" />
                            </div>
                        </div>
                        <!-- Rekening Tujuan (for transfers) -->
                        <div id="rekTujuanGroup" class="hidden">
                            <label class="font-label-caps text-label-caps text-on-surface-variant mb-2">REKENING / ID TUJUAN</label>
                            <input id="inputRekTujuan" type="text" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg p-3 text-sm focus:border-secondary outline-none" placeholder="Nomor rekening / ID pelanggan" oninput="updateValidasiProgress()" />
                        </div>
                        <!-- Akad Selection -->
                        <div>
                            <label class="font-label-caps text-label-caps text-on-surface-variant block mb-2">AKAD / JENIS TRANSAKSI</label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 p-2.5 rounded-lg border border-outline-variant hover:border-secondary cursor-pointer transition-colors bg-surface-container-low" onclick="pilihAkad('wadiah')">
                                    <input id="akadWadiah" type="radio" name="akad" class="text-secondary focus:ring-0" />
                                    <div><div class="text-xs font-bold text-ivory-text">Wadiah (Titipan)</div><div class="text-[10px] text-on-surface-variant">Untuk setoran & penarikan reguler</div></div>
                                </label>
                                <label class="flex items-center gap-3 p-2.5 rounded-lg border border-outline-variant hover:border-secondary cursor-pointer transition-colors bg-surface-container-low" onclick="pilihAkad('mudharabah')">
                                    <input id="akadMudharabah" type="radio" name="akad" class="text-secondary focus:ring-0" />
                                    <div><div class="text-xs font-bold text-ivory-text">Mudharabah (Bagi Hasil)</div><div class="text-[10px] text-on-surface-variant">Untuk setoran investasi & deposito</div></div>
                                </label>
                                <label class="flex items-center gap-3 p-2.5 rounded-lg border border-outline-variant hover:border-secondary cursor-pointer transition-colors bg-surface-container-low" onclick="pilihAkad('qardh')">
                                    <input id="akadQardh" type="radio" name="akad" class="text-secondary focus:ring-0" />
                                    <div><div class="text-xs font-bold text-ivory-text">Qardh (Pinjaman)</div><div class="text-[10px] text-on-surface-variant">Untuk penarikan talangan / pinjaman</div></div>
                                </label>
                            </div>
                        </div>
                        <!-- Action -->
                        <div class="flex gap-2 pt-2">
                            <button id="btnSimpanTransaksi" onclick="simpanTransaksi()" class="flex-1 py-2.5 bg-secondary text-on-primary rounded-lg text-xs font-bold uppercase hover:brightness-110 transition-all">
                                <span class="material-symbols-outlined text-sm align-text-bottom">save</span> Simpan Validasi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Decorative Elements -->
    <div class="fixed top-0 right-0 -z-10 w-1/2 h-1/2 opacity-15 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-secondary via-transparent to-transparent blur-[120px]"></div>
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

    var transaksiState = {
        jenis: '',
        nominal: 0,
        rekTujuan: '',
        akad: ''
    };

    var validasiState = {
        identitas: false,
        jenis: false,
        nominal: false,
        akad: false,
        bukti: false
    };

    // ─── NASABAH ─────────────────────────────────────────────────
    function getScenarioData() {
        try {
            var raw = localStorage.getItem('lidm_current_scenario');
            return raw ? JSON.parse(raw) : null;
        } catch(e) { return null; }
    }

    function buildTellerSystemPrompt(scenarioData) {
        if (!scenarioData || !scenarioData.nasabah) {
            return 'IDENTITAS: Kamu adalah nasabah yang datang ke teller bank syariah untuk melakukan transaksi. KEPRIBADIAN: Sabar. GAYA BICARA: Formal. ATURAN: Kamu NASABAH, berikan data jika diminta.';
        }
        var n = scenarioData.nasabah;
        var dd = n.data_diri || {};
        return [
            'IDENTITAS: Kamu adalah ' + n.name + ', ' + n.age + ' tahun. Kamu datang ke teller bank syariah untuk ' + (n.purpose || 'transaksi') + '.',
            'KEPRIBADIAN: ' + (n.personality || 'Sabar'),
            'GAYA BICARA: ' + (n.tone || 'Formal'),
            'TUJUAN: ' + (n.purpose || 'Melakukan transaksi teller'),
            'DATA DIRI: Nama: ' + (dd.nama_lengkap || n.name) + ', NIK: ' + (dd.nik || '3273015208910002') + ', Alamat: ' + (dd.alamat || 'Jakarta'),
            '',
            'ATURAN ROLEPLAY: Kamu NASABAH yang datang ke teller. Berikan data jika diminta teller. Jangan beri semua data sekaligus. Jangan pernah mengaku sebagai AI. Jawab maksimal 3 kalimat.'
        ].join('\n');
    }

    var currentNasabah = null;

    function applyNasabah(scenarioData) {
        if (!scenarioData || !scenarioData.nasabah) return;
        var n = scenarioData.nasabah;
        currentNasabah = {
            name: n.name || 'Nasabah',
            tone: n.tone || 'Formal',
            status: n.personality || 'Sabar',
            systemPrompt: buildTellerSystemPrompt(scenarioData),
            opening: 'Assalamualaikum. Saya ' + n.name + '. ' + (n.purpose || 'Saya ingin melakukan transaksi.') + ' Bisa dibantu?'
        };
        document.getElementById('customerName').textContent = currentNasabah.name;
        document.getElementById('customerRole').textContent = n.purpose || 'Transaksi';
        document.getElementById('customerAvatar').src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(n.name) + '&background=0d5c46&color=8ed5b9&bold=true&size=128';
        document.getElementById('customerStatus').textContent = 'Status: ' + (n.personality || 'Sabar');
        document.getElementById('customerTone').textContent = 'Tone: ' + (n.tone || 'Formal');
    }

    // ─── AI CONFIG ───────────────────────────────────────────────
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

    // ─── MESSAGES ────────────────────────────────────────────────
    function addMessage(text, isUser, skipSave) {
        var safeText = String(text).replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/\n/g,'<br>');
        var time = new Date().toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});
        var msg = document.createElement('div');
        msg.className = 'flex gap-4 ' + (isUser ? 'justify-end' : '') + ' animate-fade-in';
        msg.innerHTML = '<div class="flex gap-4 max-w-[85%] ' + (isUser ? 'flex-row-reverse text-right' : '') + '">' +
            '<div class="w-8 h-8 rounded-full ' + (isUser ? 'bg-secondary' : 'bg-secondary') + ' flex-shrink-0 flex items-center justify-center">' +
            '<span class="material-symbols-outlined text-on-primary text-sm">' + (isUser ? 'person' : 'payments') + '</span></div>' +
            '<div class="p-4 rounded-2xl ' + (isUser ? 'bg-secondary-container/20 chat-bubble-user text-secondary' : 'bg-surface-container-high chat-bubble-ai text-ivory-text') + ' border border-outline-variant/30 shadow-sm">' +
            '<p class="text-sm leading-relaxed">' + safeText + '</p>' +
            '<span class="text-[10px] text-on-surface-variant mt-2 block">' + time + '</span></div></div>';
        chatContainer.appendChild(msg);
        chatContainer.scrollTop = chatContainer.scrollHeight;
        if (skipSave) return;
        var origin = isUser ? 'student' : 'ai';
        chatHistory.push({ id: 'msg_'+Date.now(), from: origin, text: text, time: time });
        localStorage.setItem(CHAT_HISTORY_KEY, JSON.stringify(chatHistory));
    }

    // ─── AI API CALL ─────────────────────────────────────────────
    function callAiApi(userText) {
        if (isLoading || !currentNasabah) return;
        var cfg = getAiConfig();
        isLoading = true;

        var messages = [{ role: 'system', content: currentNasabah.systemPrompt }];
        var contextMsg = 'KONTEKS: Kamu di teller bank syariah. CS bernama ' + (localStorage.getItem('currentUser')||'Teller') + ' sedang membantumu. Jawab sebagai nasabah.';
        messages.push({ role: 'user', content: contextMsg });
        messages.push({ role: 'assistant', content: 'Baik, saya nasabah yang datang ke teller.' });

        if (!openingContextSent && currentNasabah) {
            messages.push({ role: 'user', content: currentNasabah.opening });
            messages.push({ role: 'assistant', content: 'Baik, saya akan membantu.' });
            openingContextSent = true;
        }
        for (var j = 0; j < chatHistory.length; j++) {
            var m = chatHistory[j];
            if (m.from === 'student') messages.push({ role: 'user', content: m.text });
            else if (m.from === 'ai') messages.push({ role: 'assistant', content: m.text });
        }
        messages.push({ role: 'user', content: userText });

        var loadId = 'load_' + Date.now();
        var loadEl = document.createElement('div');
        loadEl.id = loadId; loadEl.className = 'flex gap-4 animate-fade-in';
        loadEl.innerHTML = '<div class="flex gap-4 max-w-[85%]"><div class="w-8 h-8 rounded-full bg-secondary flex-shrink-0 flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-sm">payments</span></div><div class="p-4 rounded-2xl bg-surface-container-high border border-outline-variant/30 shadow-sm"><p class="text-sm text-on-surface-variant italic"><span class="typing-dot">.</span><span class="typing-dot">.</span><span class="typing-dot">.</span></p></div></div>';
        chatContainer.appendChild(loadEl);
        chatContainer.scrollTop = chatContainer.scrollHeight;

        var controller = new AbortController();
        var timeout = setTimeout(function() { controller.abort(); }, 60000);

        fetch('api-proxy.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                apiKey: cfg.apiKey, endpoint: cfg.endpoint, model: cfg.model,
                messages: messages, maxTokens: cfg.maxTokens || 1000, temperature: 0.7
            }),
            signal: controller.signal
        })
        .then(function(r) { clearTimeout(timeout); return r.json(); })
        .then(function(d) {
            document.getElementById(loadId)?.remove(); isLoading = false;
            var reply = d.choices && d.choices[0] ? d.choices[0].message.content.trim() : 'Maaf, bisa diulang?';
            if (reply.length > 500) reply = reply.substring(0, 500);
            addMessage(reply, false);
            updateSupervisorFeedback();
        })
        .catch(function(e) {
            clearTimeout(timeout); document.getElementById(loadId)?.remove(); isLoading = false;
            addMessage('Maaf, koneksi terputus.', false);
        });
    }

    // ─── ACTIONS ─────────────────────────────────────────────────
    function handleSambut() {
        if (isLoading) return;
        var msg = "Assalamu'alaikum. Selamat datang di SmartBank Syariah. Ada yang bisa saya bantu untuk transaksi hari ini?";
        addMessage(msg, true); input.value = '';
        setTimeout(function() { callAiApi(msg); }, 400);
    }

    function handleProsesTransaksi() {
        if (isLoading) return;
        var msg = 'Baik, silakan sampaikan transaksi apa yang ingin Ibu/Bapak lakukan hari ini. Apakah setor tunai, tarik tunai, transfer, atau bayar tagihan?';
        addMessage(msg, true); input.value = '';
        setTimeout(function() { callAiApi(msg); }, 400);
    }

    function handleValidasiAkad() {
        if (isLoading) return;
        var msg = 'Baik, sebelum kami proses, saya jelaskan akad yang digunakan untuk transaksi ini sesuai prinsip syariah.';
        addMessage(msg, true); input.value = '';
        setTimeout(function() { callAiApi(msg); }, 400);
    }

    function handleSelesaikan() {
        if (isLoading) return;
        var msg = 'Baik, transaksi akan segera diproses. Berikut bukti transaksi yang sudah saya siapkan.';
        addMessage(msg, true); input.value = '';
        validasiState.bukti = true;
        updateValidasiProgress();
        setTimeout(function() { callAiApi(msg); }, 400);
    }

    // ─── TRANSACTION FORM ────────────────────────────────────────
    function pilihJenisTransaksi(jenis) {
        transaksiState.jenis = jenis;
        validasiState.jenis = true;
        document.querySelectorAll('.tx-type-btn').forEach(function(b) {
            b.classList.remove('bg-secondary/20', 'text-secondary', 'border-secondary');
        });
        document.getElementById('tx-' + jenis).classList.add('bg-secondary/20', 'text-secondary', 'border-secondary');
        updateValidasiProgress();

        var label = { setor: 'Setor Tunai', tarik: 'Tarik Tunai', transfer: 'Transfer', tagihan: 'Bayar Tagihan' };
        document.getElementById('rekTujuanGroup').classList.toggle('hidden', jenis !== 'transfer' && jenis !== 'tagihan');
        ToggleEngine.toast('Transaksi: ' + (label[jenis] || jenis), { type: 'info' });
    }

    function pilihAkad(akad) {
        transaksiState.akad = akad;
        validasiState.akad = true;
        updateValidasiProgress();
    }

    function simpanTransaksi() {
        var nominal = parseInt(document.getElementById('inputNominal').value) || 0;
        var rekTujuan = document.getElementById('inputRekTujuan').value.trim();
        if (nominal <= 0) { ToggleEngine.toast('Masukkan nominal transaksi!', { type: 'error' }); return; }
        if (!transaksiState.jenis) { ToggleEngine.toast('Pilih jenis transaksi!', { type: 'error' }); return; }
        if (!transaksiState.akad) { ToggleEngine.toast('Pilih akad transaksi!', { type: 'error' }); return; }

        transaksiState.nominal = nominal;
        transaksiState.rekTujuan = rekTujuan;
        validasiState.nominal = true;
        validasiState.identitas = true;

        var data = { jenis: transaksiState.jenis, nominal: nominal, akad: transaksiState.akad, rekTujuan: rekTujuan };
        localStorage.setItem('lidm_teller_validasi', JSON.stringify(data));

        updateValidasiProgress();
        ToggleEngine.toast('Data transaksi tersimpan dan tervalidasi!', { type: 'success' });
    }

    // ─── VALIDATION PROGRESS ────────────────────────────────────
    function setValidItem(key, checked) {
        var el = document.getElementById('v-' + key);
        if (!el) return;
        var icon = el.querySelector('.material-symbols-outlined');
        if (checked) {
            if (icon) { icon.textContent = 'check_circle'; icon.className = 'material-symbols-outlined text-[14px] valid-icon valid'; }
            el.style.opacity = '1';
        } else {
            if (icon) { icon.textContent = 'radio_button_unchecked'; icon.className = 'material-symbols-outlined text-[14px] valid-icon pending'; }
            el.style.opacity = '0.5';
        }
    }

    function updateValidasiProgress() {
        validasiState.nominal = parseInt(document.getElementById('inputNominal').value) > 0;
        var items = ['identitas', 'jenis', 'nominal', 'akad', 'bukti'];
        var total = 0;
        for (var i = 0; i < items.length; i++) {
            if (validasiState[items[i]]) total++;
            setValidItem(items[i], validasiState[items[i]]);
        }
        var progEl = document.getElementById('validProgress');
        if (progEl) {
            progEl.textContent = total + '/5';
            progEl.style.color = total === 5 ? '#22c55e' : total >= 3 ? '#f59e0b' : '';
        }

        // Auto-complete when all 5 items verified
        if (total === 5 && !autoCompleteTriggered) {
            autoCompleteSimulation();
        }
    }

    // ─── SUPERVISOR ──────────────────────────────────────────────
    function updateSupervisorFeedback() {
        var chatText = '';
        for (var ci = 0; ci < chatHistory.length; ci++) {
            if (chatHistory[ci].from === 'student') chatText += ' ' + chatHistory[ci].text;
        }
        chatText = chatText.toLowerCase();
        var fb = document.getElementById('supervisorFeedback');
        if (!fb) return;

        var sudahSalam = /assalamu|salam|selamat/i.test(chatText);
        var sudahTanyaTrans = /transaksi|setor|tarik|transfer|tagihan|butuh|bantu/i.test(chatText);
        var sudahNominal = /nominal|jumlah|berapa|rp/i.test(chatText);

        var msg = '';
        if (!sudahSalam) msg = 'Sambut nasabah dengan salam Islami dan tanyakan transaksi yang akan dilakukan.';
        else if (!sudahTanyaTrans) msg = 'Tanyakan jenis transaksi yang ingin dilakukan nasabah (setor/tarik/transfer/tagihan).';
        else if (!sudahNominal) msg = 'Tanyakan nominal transaksi dan pastikan dicatat di form transaksi.';
        else if (!validasiState.akad) msg = 'Pilih akad yang sesuai dengan jenis transaksi di form transaksi.';
        else if (!validasiState.bukti) msg = 'Proses transaksi, cetak bukti, dan serahkan ke nasabah.';
        else msg = 'Semua langkah selesai. Akhiri simulasi untuk melihat evaluasi.';

        fb.textContent = '“' + msg + '”';
    }

    // ─── AUTO-COMPLETE ──────────────────────────────────────────
    function autoCompleteSimulation() {
        if (autoCompleteTriggered) return;
        autoCompleteTriggered = true;

        var scenarioData = getScenarioData();
        var title = (scenarioData && scenarioData.title) || (scenarioData && scenarioData.scenario && scenarioData.scenario.title) || '';
        var scenarioType = detectTellerScenario(title);
        var closingMsg = getTellerClosingMessage(scenarioType);
        addMessage(closingMsg, false);

        var selesaiBanner = document.createElement('div');
        selesaiBanner.className = 'flex justify-center animate-fade-in';
        selesaiBanner.innerHTML = '<div class="bg-secondary/10 border border-secondary/20 px-4 py-3 rounded-full flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check_circle</span><span class="text-xs text-secondary font-medium">Transaksi selesai! Nasabah telah mengakhiri percakapan.</span></div>';
        chatContainer.appendChild(selesaiBanner);
        chatContainer.scrollTop = chatContainer.scrollHeight;

        input.disabled = true;
        input.placeholder = 'Transaksi selesai...';
        sendBtn.disabled = true;
        sendBtn.style.opacity = '0.5';
        sendBtn.style.cursor = 'not-allowed';
        document.querySelectorAll('#btnSambut, #btnProsesTransaksi, #btnValidasiAkad, #btnSelesaikan').forEach(function(btn) {
            btn.style.opacity = '0.4';
            btn.style.pointerEvents = 'none';
        });

        if (typeof ToggleEngine !== 'undefined' && ToggleEngine.toast) {
            ToggleEngine.toast('✅ Transaksi selesai! AI nasabah mengakhiri percakapan.', { type: 'success', duration: 5000 });
        }
        setTimeout(function() { doAkhiri(); }, 2500);
    }

    function detectTellerScenario(title) {
        if (!title) return 'umum';
        var t = title.toLowerCase();
        if (t.indexOf('setor') >= 0 || t.indexOf('setoran') >= 0) return 'setor';
        if (t.indexOf('tarik') >= 0 || t.indexOf('penarikan') >= 0) return 'tarik';
        if (t.indexOf('transfer') >= 0) return 'transfer';
        if (t.indexOf('tagihan') >= 0 || t.indexOf('bayar') >= 0 || t.indexOf('pdam') >= 0 || t.indexOf('listrik') >= 0) return 'tagihan';
        if (t.indexOf('cek') >= 0 || t.indexOf('cair') >= 0 || t.indexOf('pencairan') >= 0) return 'cek';
        return 'umum';
    }

    function getTellerClosingMessage(type) {
        var msgs = {
            setor: ['Alhamdulillah, terima kasih, Pak/Bu. Setorannya sudah saya terima dan sesuai. Mohon cetak bukti setornya. Wassalamu\'alaikum.','Terima kasih, sudah diproses dengan baik. Tolong cetak bukti setornya. Syukron.'],
            tarik: ['Terima kasih, Pak/Bu. Uangnya sudah saya terima. Mohon cetak bukti penarikannya. Wassalamu\'alaikum.','Baik, terima kasih. Semua sesuai. Cetak bukti tariknya ya.'],
            transfer: ['Terima kasih, Pak/Bu. Transfernya sudah berhasil. Mohon cetak bukti transfernya. Wassalamu\'alaikum.','Alhamdulillah, terkirim. Tolong cetak bukti transfernya. Syukron.'],
            tagihan: ['Terima kasih, Pak/Bu. Tagihannya sudah dibayar. Mohon cetak bukti pembayarannya. Wassalamu\'alaikum.','Alhamdulillah, lunas. Tolong cetak bukti pembayarannya. Terima kasih.'],
            cek: ['Terima kasih, Pak/Bu. Ceknya sudah dicairkan. Mohon cetak bukti pencairannya. Wassalamu\'alaikum.','Baik, terima kasih. Uangnya sudah sesuai. Cetak bukti pencairannya ya.']
        };
        var arr = msgs[type] || ['Terima kasih, Pak/Bu. Transaksi selesai. Mohon cetak buktinya. Wassalamu\'alaikum.'];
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
        var duration = startTime ? Math.floor((Date.now() - parseInt(startTime)) / 1000) : 0;

        var loadEl = document.createElement('div'); loadEl.className = 'flex justify-center animate-fade-in';
        loadEl.innerHTML = '<div class="bg-secondary/10 border border-secondary/20 px-6 py-3 rounded-full flex items-center gap-2"><span class="material-symbols-outlined text-secondary animate-spin">sync</span><span class="text-xs text-secondary font-medium">AI Supervisor mengevaluasi...</span></div>';
        chatContainer.appendChild(loadEl); chatContainer.scrollTop = chatContainer.scrollHeight;

        setTimeout(function() {
            loadEl.remove();
            if (window.LIDM) {
                var label = localStorage.getItem('lidm_scenario_context') || 'teller';
                var result = LIDM.evaluateRoleSimulasi('teller', label, chatHistory, duration);
                localStorage.setItem('lidm_last_chat_detail', JSON.stringify(chatHistory));

                var html = '<div class="flex justify-center animate-fade-in"><div class="bg-surface-container-high border border-secondary/30 rounded-2xl p-6 max-w-md w-full shadow-lg">' +
                    '<div class="text-center mb-4"><span class="material-symbols-outlined text-4xl text-secondary" style="font-variation-settings:\'FILL\' 1;">task_alt</span></div>' +
                    '<h3 class="text-lg font-bold text-ivory-text text-center mb-2">Simulasi Teller Selesai!</h3>' +
                    '<div class="space-y-2 text-sm">' +
                    '<div class="flex justify-between"><span>Skor Akhir</span><span class="font-bold text-secondary">' + result.skor + '/100</span></div>' +
                    '<div class="flex justify-between"><span>Ketelitian</span><span class="font-bold text-secondary">' + (result.komponen.ketelitian||0) + '/100</span></div>' +
                    '<div class="flex justify-between"><span>Kecepatan</span><span class="font-bold text-secondary">' + (result.komponen.kecepatan||0) + '/100</span></div>' +
                    '<div class="flex justify-between"><span>Kepatuhan</span><span class="font-bold text-secondary">' + (result.komponen.kepatuhan||0) + '/100</span></div>' +
                    '<div class="flex justify-between"><span>XP</span><span class="font-bold text-warning-amber">+' + result.xp + ' XP</span></div>' +
                    '</div>' +
                    '<div class="mt-4 flex gap-2">' +
                    '<button onclick="window.location.href=\'../Dashboard_Siswa/Dashboard_siswa.php\'" class="flex-1 py-2.5 bg-secondary text-on-primary rounded-lg text-sm font-bold hover:brightness-110">Ke Dashboard</button>' +
                    '<button onclick="window.location.href=\'Pilih_Role.php\'" class="flex-1 py-2.5 bg-surface-container-high rounded-lg text-sm font-bold border border-outline-variant hover:bg-surface-variant">Coba Role Lain</button>' +
                    '</div></div></div>';
                chatContainer.innerHTML += html;
                chatContainer.scrollTop = chatContainer.scrollHeight;

                try { new BroadcastChannel('lidm_simulation').postMessage({ type:'simulation_complete', role:'teller', scenario: label, xp: result.xp, skor: result.skor }); } catch(e) {}
            }
        }, 1500);
    }

    function addInstructionBanner() {
        if (chatContainer.querySelector('.instruction-banner')) return;
        var i = document.createElement('div'); i.className = 'flex justify-center instruction-banner';
        i.innerHTML = '<div class="bg-secondary/5 border border-secondary/20 px-4 py-2 rounded-full flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">info</span><span class="text-xs text-secondary font-medium">Sambut nasabah dengan salam dan tanyakan transaksi yang akan dilakukan.</span></div>';
        chatContainer.appendChild(i);
    }

    // ─── INIT ───────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        var scenarioData = getScenarioData();
        var currentRole = localStorage.getItem('lidm_current_role');

        if (!currentRole || currentRole !== 'teller') {
            window.location.href = 'Pilih_Role.php'; return;
        }

        if (scenarioData && scenarioData.nasabah) {
            applyNasabah(scenarioData);
        } else {
            var fallback = (window.LIDM && LIDM.getFallbackScenario) ? LIDM.getFallbackScenario('teller') : null;
            if (fallback) applyNasabah(fallback);
        }

        var stored = localStorage.getItem(CHAT_HISTORY_KEY);
        if (stored) { try { chatHistory = JSON.parse(stored); } catch(e) {} }

        chatContainer.innerHTML = '';
        if (chatHistory.length > 0) {
            for (var hi = 0; hi < chatHistory.length; hi++) {
                addMessage(chatHistory[hi].text, chatHistory[hi].from === 'student', true);
            }
        } else if (currentNasabah) {
            addMessage(currentNasabah.opening, false, false);
        }
        addInstructionBanner();
        updateSupervisorFeedback();
        updateValidasiProgress();

        // Event listeners
        document.getElementById('btnSambut').addEventListener('click', handleSambut);
        document.getElementById('btnProsesTransaksi').addEventListener('click', handleProsesTransaksi);
        document.getElementById('btnValidasiAkad').addEventListener('click', handleValidasiAkad);
        document.getElementById('btnSelesaikan').addEventListener('click', handleSelesaikan);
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
            addMessage(text, true);
            input.value = '';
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
                <h3 class="font-headline-md text-headline-md font-bold text-ivory-text mb-2">Akhiri Simulasi Teller?</h3>
                <p class="text-sm text-on-surface-variant">Simulasi akan diakhiri dan hasil transaksi akan dievaluasi.</p>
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
