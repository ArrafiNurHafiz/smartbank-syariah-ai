<?php
$activePage = 'simulasi';
$pageTitle = 'SmartBank AI - CS Simulation';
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
    @keyframes subtle-glow { 0%,100% { box-shadow: 0 0 15px rgba(var(--primary), 0.08); } 50% { box-shadow: 0 0 25px rgba(var(--primary), 0.15); } }
    .ai-pulse { animation: subtle-glow 3s infinite ease-in-out; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fadeInUp 0.3s ease forwards; }
    @keyframes typingDot { 0%, 20% { opacity: 0; } 50% { opacity: 1; } 100% { opacity: 0; } }
    .typing-dot { animation: typingDot 1.4s infinite; font-size: 1.2em; line-height: 1; }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }
</style>
</head>
<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
    <!-- Main Content Area -->
    <main class="md:ml-[280px] pt-20 pb-24 md:pb-12 px-margin-mobile md:px-margin-desktop min-h-screen">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 max-w-container-max mx-auto">
            <!-- Left Panel: Simulation Interface (7 Columns) -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <!-- Main AI Chat Area -->
                <div class="glass-panel rounded-xl flex flex-col min-h-[400px] h-[calc(100vh-380px)] lg:h-[600px] shadow-lg relative overflow-hidden ai-pulse">
                    <!-- Virtual Customer Identity -->
                    <div class="p-4 border-b border-outline-variant flex items-center justify-between bg-surface-container-low/50">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <img id="customerAvatar" alt="AI Nasabah" class="w-12 h-12 rounded-full border-2 border-primary object-cover"
                                    src="https://ui-avatars.com/api/?name=Nasabah&background=0d5c46&color=8ed5b9&bold=true" />
                                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-surface"></div>
                            </div>
                            <div>
                                <h3 class="font-bold text-ivory-text leading-tight"><span id="customerName">Nasabah</span></h3>
                                <span class="text-xs text-on-surface-variant"><span id="customerRole">Nasabah</span></span>
                            </div>
                        </div>
                        <div class="flex gap-2 items-center">
                            <span id="customerStatus" class="px-2 py-1 rounded bg-secondary-container/20 text-secondary text-[10px] font-bold uppercase tracking-wider">Status: Sabar</span>
                            <span id="customerTone" class="px-2 py-1 rounded bg-primary-container/20 text-primary text-[10px] font-bold uppercase tracking-wider">Tone: Formal</span>
                            <div class="w-px h-6 bg-outline-variant mx-1"></div>
                            <span class="flex items-center gap-1 px-2 py-1 rounded bg-warning-amber/10 text-warning-amber text-[9px] font-bold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-warning-amber animate-pulse"></span> AI Live
                            </span>
                            <button id="btnClearChat" class="p-1 rounded hover:bg-surface-variant text-on-surface-variant hover:text-error transition-all" title="Hapus History Percakapan">
                                <span class="material-symbols-outlined text-sm">delete_sweep</span>
                            </button>
                            <button id="btnAiConfig" class="p-1 rounded hover:bg-surface-variant text-on-surface-variant hover:text-primary transition-all" title="Konfigurasi AI">
                                <span class="material-symbols-outlined text-sm">tune</span>
                            </button>
                        </div>
                    </div>
                    <!-- Chat Container -->
                    <div class="flex-1 overflow-y-auto p-6 space-y-6 custom-scrollbar" id="chat-container"></div>
                    <!-- Chat Interaction -->
                    <div class="p-4 bg-surface-container border-t border-outline-variant">
                        <div class="flex gap-4 items-center">
                            <input id="chatInputField" class="flex-1 bg-surface-container-lowest border border-outline-variant rounded-full px-5 py-3 focus:ring-1 focus:ring-primary focus:border-primary outline-none text-sm" placeholder="Ketik jawaban Anda di sini..." type="text" />
                            <button id="chatSendBtn" class="w-12 h-12 bg-primary text-on-primary rounded-full flex items-center justify-center shadow-lg hover:scale-105 active:scale-95 transition-transform">
                                <span class="material-symbols-outlined">send</span>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- CS Action Buttons -->
                <div class="grid grid-cols-4 gap-4">
                    <button id="btnSambut" class="flex flex-col items-center justify-center gap-2 p-4 glass-panel rounded-xl hover:bg-primary/10 border-b-4 border-primary transition-all group">
                        <span class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform">waving_hand</span>
                        <span class="text-xs font-bold uppercase tracking-tight">Sambut Nasabah</span>
                    </button>
                    <button id="btnVerifikasi" class="flex flex-col items-center justify-center gap-2 p-4 glass-panel rounded-xl hover:bg-secondary/10 border-b-4 border-secondary transition-all group">
                        <span class="material-symbols-outlined text-secondary group-hover:scale-110 transition-transform">verified_user</span>
                        <span class="text-xs font-bold uppercase tracking-tight">Verifikasi Dokumen</span>
                    </button>
                    <button id="btnPilihAkad" class="flex flex-col items-center justify-center gap-2 p-4 glass-panel rounded-xl hover:bg-tertiary/10 border-b-4 border-tertiary transition-all group">
                        <span class="material-symbols-outlined text-tertiary group-hover:scale-110 transition-transform">gavel</span>
                        <span class="text-xs font-bold uppercase tracking-tight">Pilih Akad</span>
                    </button>
                    <button id="btnAkhiri" class="flex flex-col items-center justify-center gap-2 p-4 glass-panel rounded-xl hover:bg-error/10 border-b-4 border-error transition-all group">
                        <span class="material-symbols-outlined text-error group-hover:scale-110 transition-transform">stop_circle</span>
                        <span class="text-xs font-bold uppercase tracking-tight">Akhiri Simulasi</span>
                    </button>
                </div>
            </div>
            <!-- Right Panel: Tools & Feedback (5 Columns) -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <!-- AI Supervisor Feedback + Verification Checklist -->
                <div class="relative rounded-xl overflow-hidden bg-sharia-green-deep border border-primary/20 shadow-xl">
                    <div class="relative z-10 p-5 flex flex-col h-full">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-lg bg-primary/20 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary text-lg">AI Supervisor</h4>
                                <span class="text-[10px] text-primary/60 font-bold uppercase tracking-widest">Compliance Engine Active</span>
                            </div>
                        </div>
                        <div class="bg-surface/60 backdrop-blur-md rounded-lg p-3 border-l-4 border-warning-amber mb-3">
                            <p class="text-sm text-ivory-text italic" id="supervisorFeedback">"Sambut nasabah dengan salam Islami dan tanyakan kebutuhannya."</p>
                        </div>
                        <!-- Verification Checklist -->
                        <div class="bg-surface/40 backdrop-blur-sm rounded-lg p-3">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[10px] text-primary font-bold uppercase tracking-wider">Verifikasi Progress</span>
                                <span class="text-[10px] text-primary/70 font-bold" id="verifProgress">0/6</span>
                            </div>
                            <div class="space-y-1 text-[11px]">
                                <div class="flex items-center gap-2" id="v-nama">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">Nama Lengkap</span>
                                </div>
                                <div class="flex items-center gap-2" id="v-nik">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">NIK</span>
                                </div>
                                <div class="flex items-center gap-2" id="v-tgl">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">Tanggal Lahir</span>
                                </div>
                                <div class="flex items-center gap-2" id="v-ktp">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">Foto KTP</span>
                                </div>
                                <div class="flex items-center gap-2" id="v-npwp">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">Foto NPWP</span>
                                </div>
                                <div class="flex items-center gap-2" id="v-produk">
                                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant">radio_button_unchecked</span>
                                    <span class="text-on-surface-variant">Produk Dipilih</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Data Input Panel -->
                <div class="glass-panel rounded-xl flex-1 flex flex-col shadow-lg overflow-hidden">
                    <div class="p-4 border-b border-outline-variant bg-surface-container-high/30">
                        <h4 class="font-bold text-ivory-text flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">edit_note</span> Data Input Nasabah
                            <span class="text-[9px] bg-primary/10 text-primary px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">Catat Hasil Wawancara</span>
                        </h4>
                    </div>
                    <div class="p-5 space-y-5 flex-1 overflow-y-auto custom-scrollbar">
                        <!-- Step 1: Identitas Diri -->
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-primary/20 text-primary text-[11px] font-bold">1</span>
                                <span class="font-bold text-xs text-ivory-text uppercase tracking-wider">Identitas Diri</span>
                                <span class="text-[9px] text-on-surface-variant italic">Isi berdasarkan jawaban nasabah</span>
                            </div>
                            <div class="space-y-3">
                                <div class="space-y-1">
                                    <label class="font-label-caps text-label-caps text-on-surface-variant flex items-center gap-1">NAMA LENGKAP (SESUAI KTP)
                                        <span id="v-nama-badge" class="ml-auto text-[9px] text-on-surface-variant">Belum diisi</span>
                                    </label>
                                    <div class="flex gap-2">
                                        <input id="inputNama" class="flex-1 bg-surface-container-lowest border border-outline-variant rounded-lg p-3 text-sm focus:border-primary outline-none" placeholder="Tanyakan nama ke nasabah..." type="text" />
                                        <button id="btnCariNama" class="px-2 text-[10px] text-primary font-bold uppercase hover:bg-primary/10 rounded-lg transition-colors" onclick="cariDataChat('nama')">Cari</button>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="space-y-1">
                                        <label class="font-label-caps text-label-caps text-on-surface-variant flex items-center gap-1">NIK
                                            <span id="v-nik-badge" class="ml-auto text-[9px] text-on-surface-variant">16 digit</span>
                                        </label>
                                        <input id="inputNik" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg p-3 text-sm outline-none" placeholder="Tanyakan NIK ke nasabah..." type="text" maxlength="16" />
                                    </div>
                                    <div class="space-y-1">
                                        <label class="font-label-caps text-label-caps text-on-surface-variant flex items-center gap-1">TGL LAHIR
                                            <span id="v-tgl-badge" class="ml-auto text-[9px] text-on-surface-variant">dd/mm/yyyy</span>
                                        </label>
                                        <input id="inputTglLahir" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg p-3 text-sm outline-none" type="date" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Divider -->
                        <div class="border-t border-outline-variant/30"></div>
                        <!-- Step 2: Dokumen -->
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-secondary/20 text-secondary text-[11px] font-bold">2</span>
                                <span class="font-bold text-xs text-ivory-text uppercase tracking-wider">Dokumen Pendukung</span>
                                <span class="text-[9px] text-on-surface-variant italic">Upload setelah nasabah menyerahkan</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <div id="ktpUpload" class="group cursor-pointer aspect-[4/3] rounded-lg border-2 border-dashed border-outline-variant flex flex-col items-center justify-center gap-1 bg-surface-container-low hover:border-primary transition-colors overflow-hidden relative">
                                        <span id="ktpIcon" class="material-symbols-outlined text-outline group-hover:text-primary transition-colors text-lg">add_photo_alternate</span>
                                        <span id="ktpLabel" class="text-[8px] text-on-surface-variant font-bold uppercase">Foto KTP</span>
                                        <img id="ktpPreview" class="absolute inset-0 w-full h-full object-cover hidden" />
                                    </div>
                                    <button id="btnVerifKtp" onclick="toggleDokumen('ktp')" class="mt-2 w-full text-[10px] py-1.5 rounded font-bold uppercase tracking-wider transition-all border border-dashed border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary">
                                        <span class="material-symbols-outlined text-[12px] align-text-bottom">check</span> Verifikasi
                                    </button>
                                </div>
                                <div>
                                    <div id="npwpUpload" class="group cursor-pointer aspect-[4/3] rounded-lg border-2 border-dashed border-outline-variant flex flex-col items-center justify-center gap-1 bg-surface-container-low hover:border-primary transition-colors overflow-hidden relative">
                                        <span id="npwpIcon" class="material-symbols-outlined text-outline group-hover:text-primary transition-colors text-lg">add_photo_alternate</span>
                                        <span id="npwpLabel" class="text-[8px] text-on-surface-variant font-bold uppercase">Foto NPWP</span>
                                        <img id="npwpPreview" class="absolute inset-0 w-full h-full object-cover hidden" />
                                    </div>
                                    <button id="btnVerifNpwp" onclick="toggleDokumen('npwp')" class="mt-2 w-full text-[10px] py-1.5 rounded font-bold uppercase tracking-wider transition-all border border-dashed border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary">
                                        <span class="material-symbols-outlined text-[12px] align-text-bottom">check</span> Verifikasi
                                    </button>
                                </div>
                            </div>
                            <input id="fileKtp" type="file" accept="image/*" class="hidden" />
                            <input id="fileNpwp" type="file" accept="image/*" class="hidden" />
                        </div>
                        <!-- Divider -->
                        <div class="border-t border-outline-variant/30"></div>
                        <!-- Step 3: Produk -->
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-tertiary/20 text-tertiary text-[11px] font-bold">3</span>
                                <span class="font-bold text-xs text-ivory-text uppercase tracking-wider">Produk yang Ditawarkan</span>
                                <span class="text-[9px] text-on-surface-variant italic">Pilih sesuai kebutuhan nasabah</span>
                            </div>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 p-3 rounded-lg border border-outline-variant hover:border-primary cursor-pointer transition-colors bg-surface-container-low" onclick="updateVerifProgress()">
                                    <input id="produkWadiah" class="text-primary focus:ring-0" name="product" type="radio" value="Tabungan Wadiah" />
                                    <div class="flex-1"><div class="text-xs font-bold text-ivory-text uppercase">Tabungan Wadiah</div><div class="text-[10px] text-on-surface-variant">Titipan murni, tanpa bagi hasil (bonus sukarela).</div></div>
                                </label>
                                <label class="flex items-center gap-3 p-3 rounded-lg border border-outline-variant hover:border-primary cursor-pointer transition-colors bg-surface-container-low" onclick="updateVerifProgress()">
                                    <input id="produkMudharabah" class="text-primary focus:ring-0" name="product" type="radio" value="Tabungan Mudharabah" />
                                    <div class="flex-1"><div class="text-xs font-bold text-ivory-text uppercase">Tabungan Mudharabah</div><div class="text-[10px] text-on-surface-variant">Investasi bagi hasil sesuai porsi yang disepakati.</div></div>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 bg-surface-container border-t border-outline-variant flex justify-end gap-2">
                        <button id="btnCetak" onclick="cetakData()" class="px-6 py-2 bg-secondary text-on-primary rounded-full text-xs font-bold uppercase hover:brightness-110 transition-colors hidden flex items-center gap-2"><span class="material-symbols-outlined text-sm">print</span> Cetak Rekening</button>
                        <button id="btnSimpan" onclick="simpanData()" class="px-6 py-2 bg-primary text-on-primary rounded-full text-xs font-bold uppercase hover:brightness-110 transition-all">Simpan Data</button>
                    </div>
                </div>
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
    // ─── DOM REFS ────────────────────────────────────────────────
    var chatContainer = document.getElementById('chat-container');
    var input = document.getElementById('chatInputField');
    var sendBtn = document.getElementById('chatSendBtn');
    var CHAT_HISTORY_KEY = 'lidm_chat_history';
    var studentChannel = new BroadcastChannel('simulasi_chat');
    var chatHistory = [];
    var isLoading = false;
    var openingContextSent = false;
    var autoCompleteTriggered = false;

    // ─── DYNAMIC NASABAH from localStorage (AI-generated) ───────
    var currentNasabah = null;

    function getScenarioData() {
        try {
            var raw = localStorage.getItem('lidm_current_scenario');
            return raw ? JSON.parse(raw) : null;
        } catch(e) { return null; }
    }

    function buildSystemPrompt(scenarioData) {
        if (!scenarioData || !scenarioData.nasabah) {
            return getDefaultSystemPrompt();
        }
        var n = scenarioData.nasabah;
        var data_diri = n.data_diri || {};
        var lines = [
            'IDENTITAS: Kamu adalah ' + n.name + ', ' + n.age + ' tahun, ' + (data_diri.pekerjaan || n.background || 'nasabah bank') + '.',
            'Kamu datang ke bank untuk ' + (n.purpose || 'konsultasi produk bank syariah') + '.',
            '',
            'KEPRIBADIAN: ' + (n.personality || 'Sabar'),
            'GAYA BICARA: ' + (n.tone || 'Formal'),
            '',
            'DATA DIRI:',
            '- Nama: ' + (data_diri.nama_lengkap || n.name),
            '- NIK: ' + (data_diri.nik || '3273015208910002'),
            '- Tanggal Lahir: ' + (data_diri.tanggal_lahir || '12/08/1991'),
            '- Alamat: ' + (data_diri.alamat || 'Jl. Haji Nawi Raya No. 17, Jakarta Selatan'),
            '- Pekerjaan: ' + (data_diri.pekerjaan || n.background || 'Nasabah'),
            '',
            'ATURAN ROLEPLAY:',
            '- Kamu adalah NASABAH, bukan CS. Jangan pernah menjelaskan produk atau memberi saran ke CS.',
            '- JANGAN PERNAH mengaku sebagai AI, chatbot, atau asisten virtual.',
            '- Jika CS bertanya data diri, berikan data sesuai DATA DIRI di atas. HANYA berikan data yang diminta, satu per satu.',
            '- Jawab dengan maksimal 3 kalimat per pesan, seperti chatting WA.',
            '- Jangan bertanya "ada yang bisa saya bantu?" — itu kalimat CS, bukan nasabah.',
            '- Gunakan bahasa ' + (n.tone === 'Santai' ? 'Indonesia sehari-hari yang santai' : 'Indonesia formal dan sopan') + '.',
            '- Respons harus relevan dengan pesan CS sebelumnya.',
            '- Ingat data yang sudah diberikan. Jangan beri data yang berbeda jika diminta lagi.'
        ];
        return lines.join('\n');
    }

    function getDefaultSystemPrompt() {
        return [
            'IDENTITAS: Kamu adalah nasabah bank syariah yang datang untuk konsultasi produk perbankan.',
            'KEPRIBADIAN: Sabar dan ramah.',
            'GAYA BICARA: Formal.',
            '',
            'ATURAN ROLEPLAY: Kamu adalah NASABAH. Jangan pernah menjelaskan produk. Berikan data diri hanya jika diminta CS. Maksimal 3 kalimat per pesan.'
        ].join('\n');
    }

    function applyScenarioToUI(scenarioData) {
        if (!scenarioData || !scenarioData.nasabah) return;
        var n = scenarioData.nasabah;
        currentNasabah = {
            name: n.name || 'Nasabah',
            roles: [n.background || 'Nasabah', n.purpose || 'Nasabah'],
            tone: n.tone || 'Formal',
            status: n.personality || 'Sabar',
            scenario: 'all',
            systemPrompt: buildSystemPrompt(scenarioData),
            opening: 'Assalamualaikum. Selamat ' + (new Date().getHours() < 12 ? 'pagi' : new Date().getHours() < 15 ? 'siang' : 'sore') + '. Saya ' + n.name + '. ' + (n.purpose || 'Saya ingin konsultasi produk bank syariah.') + ' Bisa dibantu?'
        };
        document.getElementById('customerName').textContent = currentNasabah.name;
        document.getElementById('customerRole').textContent = n.purpose || 'Nasabah';
        document.getElementById('customerAvatar').src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(n.name) + '&background=0d5c46&color=8ed5b9&bold=true&size=128';
        document.getElementById('customerStatus').textContent = 'Status: ' + (n.personality || 'Sabar');
        document.getElementById('customerTone').textContent = 'Tone: ' + (n.tone || 'Formal');
    }

    // ─── MESSAGE FUNCTIONS ───────────────────────────────────────
    function addMessage(text, isUser, skipSave, isOpening) {
        var safeText = String(text).replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/\n/g, '<br>');
        const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        var msg = document.createElement('div');
        msg.className = 'flex gap-4 ' + (isUser ? 'justify-end' : '') + ' animate-fade-in';
        msg.innerHTML = '<div class="flex gap-4 max-w-[85%] ' + (isUser ? 'flex-row-reverse text-right' : '') + '">' +
            '<div class="w-8 h-8 rounded-full ' + (isUser ? 'bg-secondary' : 'bg-primary') + ' flex-shrink-0 flex items-center justify-center">' +
            '<span class="material-symbols-outlined text-on-primary text-sm">' + (isUser ? 'person' : 'support_agent') + '</span></div>' +
            '<div class="p-4 rounded-2xl ' + (isUser ? 'bg-secondary-container/20 chat-bubble-user text-secondary' : 'bg-surface-container-high chat-bubble-ai text-ivory-text') + ' border border-outline-variant/30 shadow-sm">' +
            '<p class="text-sm leading-relaxed">' + safeText + '</p>' +
            '<span class="text-[10px] text-on-surface-variant mt-2 block">' + time + '</span></div></div>';
        chatContainer.appendChild(msg);
        chatContainer.scrollTop = chatContainer.scrollHeight;
        if (skipSave) return;
        var origin = isUser ? 'student' : 'ai';
        chatHistory.push({ id: 'msg_' + Date.now() + '_' + Math.random().toString(36).slice(2,6), from: origin, text: text, time: time, isOpening: !!isOpening });
        localStorage.setItem(CHAT_HISTORY_KEY, JSON.stringify(chatHistory));
        if (isUser) studentChannel.postMessage({ type: 'message', from: 'student', text: text, time: time });
    }

    // ─── API AI ──────────────────────────────────────────────────
    var AI_CONFIG_KEY = 'lidm_ai_config';
    function getAiConfig() {
        var raw = localStorage.getItem(AI_CONFIG_KEY);
        if (raw) try { return JSON.parse(raw); } catch(e) {}
        return { endpoint: 'http://localhost:20128/v1', model: 'claude-Fabel-5', apiKey: '', maxTokens: 1000 };
    }
    function saveAiConfig(cfg) { localStorage.setItem(AI_CONFIG_KEY, JSON.stringify(cfg)); }
    function openAiConfig() {
        var cfg = getAiConfig();
        var endpoint = prompt('Endpoint API:', cfg.endpoint) || cfg.endpoint;
        var model = prompt('Nama model:', cfg.model) || cfg.model;
        // Mask API key — only show last 4 chars
        var displayKey = '';
        if (cfg.apiKey && cfg.apiKey.length > 4) {
            displayKey = '*'.repeat(cfg.apiKey.length - 4) + cfg.apiKey.slice(-4);
        } else if (cfg.apiKey) {
            displayKey = '*'.repeat(cfg.apiKey.length);
        }
        var keyInput = prompt('API Key (mulai ketik untuk mengubah):\nKey saat ini: ' + (displayKey || '(kosong)'), '');
        if (keyInput === null) return;
        if (keyInput.trim()) cfg.apiKey = keyInput.trim();
        cfg.endpoint = endpoint;
        cfg.model = model;
        saveAiConfig(cfg);
        ToggleEngine.toast('Konfigurasi AI tersimpan!', { type: 'success' });
    }

    function callAiApi(userText) {
        if (isLoading) return;
        var cfg = getAiConfig();
        isLoading = true;
        console.log('[Chat-CS] Sending message to AI API via proxy...');

        var studentName = 'CS';
        try {
            var profile = JSON.parse(localStorage.getItem('studentProfile') || '{}');
            if (profile.name) studentName = profile.name;
        } catch(e) {}

        var messages = [
            { role: 'system', content: currentNasabah ? currentNasabah.systemPrompt : getDefaultSystemPrompt() }
        ];

        // Always reinforce context
        var scenarioData = getScenarioData();
        var contextMsg = 'KONTEKS PERCAKAPAN:\n'
            + '- Lokasi: Bank Syariah SmartBank\n'
            + '- Kamu sedang bicara dengan ' + studentName + ', seorang Customer Service bank.\n'
            + '- Tujuan kamu datang: ' + (scenarioData && scenarioData.scenario ? scenarioData.scenario.title : 'konsultasi') + '.\n'
            + '- Jawablah sebagai nasabah yang sedang bertanya/meminta bantuan, BUKAN sebagai petugas bank.\n'
            + '- Jangan pernah bertanya "ada yang bisa saya bantu" — itu pertanyaan CS, bukan nasabah.\n'
            + '- Jangan pernah memberikan penjelasan dari sisi bank — kamu bukan pegawai bank.';
        messages.push({ role: 'user', content: contextMsg });
        messages.push({ role: 'assistant', content: 'Baik, saya paham konteksnya. Saya akan berperan sebagai nasabah yang datang ke bank.' });

        // Opening context — sent once per session
        if (!openingContextSent && currentNasabah) {
            messages.push({ role: 'user', content: currentNasabah.opening });
            messages.push({ role: 'assistant', content: 'Baik, silakan. Saya nasabah yang ingin bertanya.' });
            openingContextSent = true;
        }

        // Chat history
        for (var j = 0; j < chatHistory.length; j++) {
            var m = chatHistory[j];
            if (m.isOpening) continue;
            if (m.from === 'student') messages.push({ role: 'user', content: m.text });
            else if (m.from === 'ai') messages.push({ role: 'assistant', content: m.text });
        }

        messages.push({ role: 'user', content: userText });

        // Loading indicator
        var loadingId = 'loading_' + Date.now();
        var loadingEl = document.createElement('div');
        loadingEl.id = loadingId;
        loadingEl.className = 'flex gap-4 animate-fade-in';
        loadingEl.innerHTML = '<div class="flex gap-4 max-w-[85%]"><div class="w-8 h-8 rounded-full bg-primary flex-shrink-0 flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-sm">support_agent</span></div><div class="p-4 rounded-2xl bg-surface-container-high chat-bubble-ai border border-outline-variant/30 shadow-sm"><p class="text-sm leading-relaxed text-on-surface-variant italic"><span class="typing-dot">.</span><span class="typing-dot">.</span><span class="typing-dot">.</span></p></div></div>';
        chatContainer.appendChild(loadingEl);
        chatContainer.scrollTop = chatContainer.scrollHeight;

        var controller = new AbortController();
        var timeoutId = setTimeout(function() { controller.abort(); }, 60000);

        fetch('api-proxy.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                apiKey: cfg.apiKey,
                endpoint: cfg.endpoint || 'https://api.deepseek.com',
                model: cfg.model || 'deepseek-chat',
                messages: messages,
                maxTokens: cfg.maxTokens || 1000,
                temperature: 0.7
            }),
            signal: controller.signal
        })
        .then(function(res) {
            clearTimeout(timeoutId);
            if (!res.ok) {
                return res.json().then(function(errData) {
                    var errMsg = (errData.error && errData.error.message) ? errData.error.message : (errData.error || JSON.stringify(errData));
                    throw new Error('HTTP ' + res.status + ': ' + errMsg);
                }).catch(function() { throw new Error('HTTP ' + res.status); });
            }
            return res.json();
        })
        .then(function(data) {
            document.getElementById(loadingId)?.remove();
            isLoading = false;
            var reply = '';
            if (data.choices && data.choices.length > 0) {
                reply = data.choices[0].message.content.trim();
            } else if (data.error) {
                reply = 'Maaf, saya sedang mengalami gangguan. Bisa diulang lagi?';
            } else {
                reply = 'Maaf, saya kurang paham. Bisa dijelaskan dengan cara lain?';
            }
            if (reply.length > 500) reply = reply.substring(0, 500);
            addMessage(reply, false);
            updateSupervisorFeedback();
        })
        .catch(function(err) {
            clearTimeout(timeoutId);
            document.getElementById(loadingId)?.remove();
            isLoading = false;
            var errMsg = err.message || String(err);
            if (err.name === 'AbortError') {
                addMessage('Maaf, koneksi ke server AI terlalu lama. Silakan coba lagi.', false);
            } else if (errMsg.indexOf('401') >= 0 || errMsg.indexOf('403') >= 0) {
                addMessage('API Key tidak valid. Klik tombol setelan untuk memperbarui API Key.', false);
            } else if (errMsg.indexOf('429') >= 0) {
                addMessage('Terlalu banyak permintaan. Silakan tunggu beberapa saat.', false);
            } else {
                addMessage('Maaf, koneksi terputus. Coba kirim ulang pesan Anda.', false);
            }
        });
    }

    // ─── ACTION HANDLERS ────────────────────────────────────────
    function handleSambut() {
        if (isLoading) return;
        var greetings = ["Assalamu'alaikum, selamat datang di SmartBank Syariah. Ada yang bisa saya bantu?", "Selamat siang, ada yang bisa saya bantu hari ini?", "Halo, selamat datang. Silakan ceritakan kebutuhan Ibu/Bapak."];
        var msg = greetings[Math.floor(Math.random() * greetings.length)];
        addMessage(msg, true);
        input.value = '';
        setTimeout(function() { callAiApi(msg); }, 400);
    }

    function handleVerifikasi() {
        if (isLoading) return;
        var text = 'Baik, saya siap membantu verifikasi. Silakan sampaikan dokumen apa saja yang sudah Ibu/Bapak siapkan.';
        addMessage(text, true);
        input.value = '';
        setTimeout(function() { callAiApi(text); }, 400);
    }

    function handlePilihAkad() {
        if (isLoading) return;
        var name = currentNasabah ? currentNasabah.name : 'Ibu/Bapak';
        var msg = 'Baik, ' + name + '. Sebelum saya jelaskan lebih lanjut, apakah ada produk atau akad tertentu yang ingin Ibu/Bapak ketahui?';
        addMessage(msg, true);
        setTimeout(function() { callAiApi(msg); }, 400);
    }

    function clearChat() {
        if (chatHistory.length === 0) return;
        if (!confirm('Hapus seluruh history percakapan?')) return;
        chatHistory = [];
        localStorage.removeItem(CHAT_HISTORY_KEY);
        localStorage.removeItem('lidm_simulasi_ended');
        chatContainer.innerHTML = '';
        openingContextSent = false;
        autoCompleteTriggered = false;
        // Re-enable input in case it was disabled by auto-complete
        input.disabled = false;
        input.placeholder = 'Ketik jawaban Anda di sini...';
        sendBtn.disabled = false;
        sendBtn.style.opacity = '1';
        sendBtn.style.cursor = 'pointer';
        document.querySelectorAll('#btnSambut, #btnVerifikasi, #btnPilihAkad').forEach(function(btn) {
            btn.style.opacity = '1';
            btn.style.pointerEvents = 'auto';
        });
        if (currentNasabah) addMessage(currentNasabah.opening, false, false, true);
        addInstructionBanner();
        studentChannel.postMessage({ type: 'clear' });
    }

    function addInstructionBanner() {
        if (chatContainer.querySelector('.instruction-banner')) return;
        var instr = document.createElement('div');
        instr.className = 'flex justify-center instruction-banner';
        instr.innerHTML = '<div class="bg-primary/5 border border-primary/20 px-4 py-2 rounded-full flex items-center gap-2"><span class="material-symbols-outlined text-primary text-sm">info</span><span class="text-xs text-primary font-medium">Sambut nasabah dengan salam dan tawarkan bantuan profesional.</span></div>';
        chatContainer.appendChild(instr);
    }

    // ─── AUTO-COMPLETE SIMULATION ──────────────────────────────
    function autoCompleteSimulation() {
        if (autoCompleteTriggered) return;
        autoCompleteTriggered = true;

        // 1. Simpan data nasabah
        var nama = document.getElementById('inputNama').value.trim();
        var nik = document.getElementById('inputNik').value.trim();
        var tgl = document.getElementById('inputTglLahir').value;
        var produk = '';
        var produkRadios = document.getElementsByName('product');
        for (var i = 0; i < produkRadios.length; i++) { if (produkRadios[i].checked) { produk = produkRadios[i].value; break; } }

        if (nama && nik && tgl && produk) {
            var data = {
                id: 'sim_' + Date.now() + '_' + Math.random().toString(36).slice(2,6),
                nama: nama, nik: nik, tglLahir: tgl, produk: produk,
                tersimpan: new Date().toISOString(),
                fotoKtp: localStorage.getItem('fotoKtp') || '',
                fotoNpwp: localStorage.getItem('fotoNpwp') || '',
                verifikasi: verifState,
                chatCount: chatHistory.length,
                scenario: localStorage.getItem('lidm_scenario_context') || 'cs'
            };
            localStorage.setItem('simulasiDataNasabah', JSON.stringify(data));
        }

        // 2. Deteksi skenario dari title
        var scenarioData = getScenarioData();
        var title = (scenarioData && scenarioData.title) || (scenarioData && scenarioData.scenario && scenarioData.scenario.title) || '';
        var scenarioType = detectCSScenario(title);

        // 3. Kirim pesan otomatis dari AI nasabah
        var closingMsg = getCSClosingMessage(scenarioType);
        addMessage(closingMsg, false);

        // 4. Banner + tombol action sesuai skenario
        var actionLabel = getCSActionLabel(scenarioType);
        var actionIcon = getCSActionIcon(scenarioType);
        var selesaiBanner = document.createElement('div');
        selesaiBanner.className = 'flex justify-center animate-fade-in';
        selesaiBanner.innerHTML = '<div class="bg-primary/10 border border-primary/20 px-4 py-3 rounded-full flex items-center gap-2"><span class="material-symbols-outlined text-primary text-sm">check_circle</span><span class="text-xs text-primary font-medium">Semua selesai! ' + actionLabel + '</span></div>';
        chatContainer.appendChild(selesaiBanner);
        chatContainer.scrollTop = chatContainer.scrollHeight;

        var btnCetak = document.getElementById('btnCetak');
        btnCetak.classList.remove('hidden');
        btnCetak.innerHTML = '<span class="material-symbols-outlined text-sm">' + actionIcon + '</span> ' + actionLabel;

        // 5. Nonaktifkan input chat
        input.disabled = true;
        input.placeholder = 'Percakapan telah selesai...';
        sendBtn.disabled = true;
        sendBtn.style.opacity = '0.5';
        sendBtn.style.cursor = 'not-allowed';
        document.querySelectorAll('#btnSambut, #btnVerifikasi, #btnPilihAkad').forEach(function(btn) {
            btn.style.opacity = '0.4';
            btn.style.pointerEvents = 'none';
        });

        if (typeof ToggleEngine !== 'undefined' && ToggleEngine.toast) {
            ToggleEngine.toast('✅ Semua data terverifikasi! AI nasabah mengakhiri percakapan.', { type: 'success', duration: 5000 });
        }

        setTimeout(function() { doAkhiriSimulasi(); }, 2500);
    }

    function detectCSScenario(title) {
        if (!title) return 'umum';
        var t = title.toLowerCase();
        if (t.indexOf('haji') >= 0) return 'haji';
        if (t.indexOf('kpr') >= 0 || t.indexOf('rumah') >= 0) return 'kpr';
        if (t.indexOf('umkm') >= 0 || t.indexOf('usaha') >= 0 || t.indexOf('modal') >= 0) return 'umkm';
        if (t.indexOf('fraud') >= 0 || t.indexOf('mencurigakan') >= 0) return 'fraud';
        return 'tabungan';
    }

    function getCSActionLabel(type) {
        var m = { tabungan:'Cetak Buku Rekening', haji:'Cetak Bukti Pendaftaran Haji', kpr:'Cetak Simulasi KPR', umkm:'Cetak Form Pembiayaan', fraud:'Cetak Laporan Fraud', umum:'Cetak Bukti Layanan' };
        return m[type] || 'Cetak Bukti Layanan';
    }

    function getCSActionIcon(type) {
        var m = { tabungan:'account_balance_book', haji:'mosque', kpr:'real_estate_agent', umkm:'storefront', fraud:'report', umum:'print' };
        return m[type] || 'print';
    }

    function getCSClosingMessage(type) {
        var msgs = {
            tabungan: [
                'Alhamdulillah, terima kasih banyak, Pak/Bu. Semua sudah jelas dan data saya sudah lengkap. Mohon dicetakkan buku rekeningnya. Wassalamu\'alaikum warahmatullahi wabarakatuh.',
                'Terima kasih atas penjelasan dan bantuannya, Pak/Bu. Saya setuju dengan produk yang disarankan. Silakan diproses bukunya. Syukron, wassalamu\'alaikum.',
                'Baik, Pak/Bu, saya percaya dengan bank ini. Semua persyaratan sudah saya penuhi. Mohon bantuannya cetak buku rekeningnya. Terima kasih banyak.'
            ],
            haji: [
                'Terima kasih banyak, Pak/Bu. Saya sangat terbantu dengan penjelasan tabungan haji ini. Mohon dicetakkan bukti pendaftarannya. Wassalamu\'alaikum.',
                'Alhamdulillah, akhirnya saya paham. Tolong cetak bukti pendaftaran hajinya ya, Pak/Bu. Syukron.',
                'Baik, semua data sudah saya berikan. Mohon diproses pendaftaran hajinya dan cetak buktinya. Terima kasih.'
            ],
            kpr: [
                'Terima kasih informasinya, Pak/Bu. Saya jadi lebih paham tentang KPR syariah. Mohon dicetakkan simulasi anggarannya ya.',
                'Alhamdulillah, jelas sekali penjelasannya. Tolong cetak perhitungan KPR-nya. Terima kasih banyak.',
                'Baik, terima kasih. Saya sudah sampaikan semua data. Cetakkan simulasi KPR-nya ya.'
            ],
            umkm: [
                'Terima kasih, Pak/Bu. Saya jadi tahu skema pembiayaan UMKM yang sesuai. Mohon dicetakkan formulir pengajuannya.',
                'Alhamdulillah, terbantu sekali. Saya setuju dengan skema yang disarankan. Tolong cetak dokumennya.',
                'Baik, data usaha saya sudah lengkap. Mohon dicetakkan form pembiayaannya. Terima kasih banyak.'
            ],
            fraud: [
                'Terima kasih, Pak/Bu, sudah sigap menangani laporan saya. Mohon dicetakkan laporan transaksi mencurigakannya.',
                'Alhamdulillah, saya jadi tenang. Tolong cetak bukti laporan dan blokirnya, Pak/Bu. Terima kasih.',
                'Baik, semua sudah saya jelaskan. Mohon dicetakkan laporan resminya sebagai bukti. Terima kasih atas bantuannya.'
            ]
        };
        var arr = msgs[type] || msgs.tabungan;
        return arr[Math.floor(Math.random() * arr.length)];
    }

    // ─── AKHIRI SIMULASI & EVALUASI ────────────────────────────
    function handleAkhiriSimulasi() {
        if (isLoading || autoCompleteTriggered) return;
        ToggleEngine.modal('confirmAkhiriOverlay', { force: true });
    }

    function doAkhiriSimulasi() {
        if (autoCompleteTriggered) autoCompleteTriggered = true; // guard sudah di set
        var simulasiEnded = localStorage.getItem('lidm_simulasi_ended');
        if (simulasiEnded === 'true') return; // prevent double evaluation
        localStorage.setItem('lidm_simulasi_ended', 'true');

        var startTime = localStorage.getItem('simulasi_start_time');
        var duration = startTime ? Math.floor((Date.now() - parseInt(startTime)) / 1000) : 0;

        var loadingEl = document.createElement('div');
        loadingEl.className = 'flex justify-center animate-fade-in';
        loadingEl.innerHTML = '<div class="bg-primary/10 border border-primary/20 px-6 py-3 rounded-full flex items-center gap-2"><span class="material-symbols-outlined text-primary animate-spin">sync</span><span class="text-xs text-primary font-medium">AI Supervisor sedang mengevaluasi...</span></div>';
        chatContainer.appendChild(loadingEl);
        chatContainer.scrollTop = chatContainer.scrollHeight;

        setTimeout(function() {
            loadingEl.remove();
            if (window.LIDM) {
                var chatText = '';
                for (var vi = 0; vi < chatHistory.length; vi++) {
                    if (chatHistory[vi].from === 'student') chatText += ' ' + chatHistory[vi].text.toLowerCase();
                }
                var verifScore = 0;
                var tanyaNama = /nama (anda|ibu|bapak|nasabah)|siapa nama/i.test(chatText);
                var tanyaNik = /\bnik\b|16 digit|nomor (induk|ktp)/i.test(chatText);
                var tanyaKtp = /ktp|foto ktp|kartu (tanda|identitas)/i.test(chatText);
                var tanyaProduk = /produk|tabungan|wadiah|mudharabah|pembiayaan|kpr|haji/i.test(chatText);
                var verifCount = [tanyaNama, tanyaNik, tanyaKtp, tanyaProduk].filter(Boolean).length;
                verifScore = Math.round((verifCount / 4) * 100);

                var scenarioLabel = localStorage.getItem('lidm_scenario_context') || 'cs_simulasi';
                var result = LIDM.evaluateRoleSimulasi('cs', scenarioLabel, chatHistory, duration, { verifScore: verifScore });

                localStorage.setItem('lidm_last_chat_detail', JSON.stringify(chatHistory));

                var resultEl = document.createElement('div');
                resultEl.className = 'flex justify-center animate-fade-in';
                resultEl.innerHTML = '<div class="bg-surface-container-high border border-primary/30 rounded-2xl p-6 max-w-md w-full shadow-lg">' +
                    '<div class="text-center mb-4"><span class="material-symbols-outlined text-4xl text-primary" style="font-variation-settings:\'FILL\' 1;">task_alt</span></div>' +
                    '<h3 class="text-lg font-bold text-ivory-text text-center mb-2">Simulasi CS Selesai!</h3>' +
                    '<div class="space-y-2 text-sm">' +
                    '<div class="flex justify-between"><span class="text-on-surface-variant">Skor Akhir</span><span class="font-bold text-primary">' + result.skor + '/100</span></div>' +
                    '<div class="flex justify-between"><span class="text-on-surface-variant">Kepatuhan Syariah</span><span class="font-bold text-secondary">' + (result.komponen.kepatuhan || 0) + '/100</span></div>' +
                    '<div class="flex justify-between"><span class="text-on-surface-variant">Komunikasi</span><span class="font-bold text-tertiary">' + (result.komponen.komunikasi || 0) + '/100</span></div>' +
                    '<div class="flex justify-between"><span class="text-on-surface-variant">XP Diperoleh</span><span class="font-bold text-warning-amber">+' + result.xp + ' XP</span></div>' +
                    '<div class="flex justify-between"><span class="text-on-surface-variant">Level</span><span class="font-bold text-primary">Level ' + result.level + '</span></div>' +
                    '</div>' +
                    '<div class="mt-4 flex gap-2">' +
                    '<button onclick="window.location.href=\'../Dashboard_Siswa/Dashboard_siswa.php\'" class="flex-1 py-2.5 bg-primary text-on-primary rounded-lg text-sm font-bold hover:brightness-110 transition-all">Ke Dashboard</button>' +
                    '<button onclick="window.location.href=\'Pilih_Role.php\'" class="flex-1 py-2.5 bg-surface-container-high text-on-surface rounded-lg text-sm font-bold border border-outline-variant hover:bg-surface-variant transition-all">Coba Role Lain</button>' +
                    '</div></div>';
                chatContainer.appendChild(resultEl);
                chatContainer.scrollTop = chatContainer.scrollHeight;

                try {
                    var simChan = new BroadcastChannel('lidm_simulation');
                    simChan.postMessage({ type: 'simulation_complete', role: 'cs', scenario: scenarioLabel, xp: result.xp, skor: result.skor });
                } catch(e) {}
            }
        }, 1500);
    }

    // ─── VERIFICATION PROGRESS ──────────────────────────────────
    var verifState = { nama: false, nik: false, tgl: false, ktp: false, npwp: false, produk: false };
    var chatState = { nama: false, nik: false, tgl: false, ktp: false, npwp: false, produk: false };

    function setCheckItem(key, checked) {
        var el = document.getElementById('v-' + key);
        if (!el) return;
        var icon = el.querySelector('.material-symbols-outlined');
        if (checked) {
            if (icon) { icon.textContent = 'check_circle'; icon.className = 'material-symbols-outlined text-[14px] text-primary'; }
            el.style.opacity = '1';
        } else {
            if (icon) { icon.textContent = 'radio_button_unchecked'; icon.className = 'material-symbols-outlined text-[14px] text-on-surface-variant'; }
            el.style.opacity = '0.5';
        }
    }

    function updateVerifProgress() {
        verifState.nama = document.getElementById('inputNama').value.trim().length > 0;
        verifState.nik = document.getElementById('inputNik').value.trim().length === 16;
        verifState.tgl = document.getElementById('inputTglLahir').value.length > 0;
        verifState.ktp = !!localStorage.getItem('fotoKtp');
        verifState.npwp = !!localStorage.getItem('fotoNpwp');
        var produkRadios = document.getElementsByName('product');
        verifState.produk = false;
        for (var pi = 0; pi < produkRadios.length; pi++) { if (produkRadios[pi].checked) { verifState.produk = true; break; } }

        var items = ['nama', 'nik', 'tgl', 'ktp', 'npwp', 'produk'];
        var total = 0;
        for (var vi = 0; vi < items.length; vi++) {
            var key = items[vi];
            var isComplete = verifState[key] || chatState[key];
            if (isComplete) total++;
            setCheckItem(key, isComplete);
        }
        var progEl = document.getElementById('verifProgress');
        if (progEl) {
            progEl.textContent = total + '/6';
            progEl.style.color = total === 6 ? '#22c55e' : total >= 3 ? '#f59e0b' : '';
        }

        // Auto-complete when all 6 items verified — AI nasabah otomatis akhiri percakapan
        if (total === 6 && !autoCompleteTriggered) {
            autoCompleteSimulation();
        }
    }

    function updateSupervisorFeedback() {
        var chatText = '';
        for (var ci = 0; ci < chatHistory.length; ci++) {
            if (chatHistory[ci].from === 'student') chatText += ' ' + chatHistory[ci].text;
        }
        chatText = chatText.toLowerCase();

        var feedbackEl = document.getElementById('supervisorFeedback');
        if (!feedbackEl) return;

        var sudahSalam = /assalamu|salam|selamat (pagi|siang|sore)/i.test(chatText);
        var sudahNama = /nama (anda|ibu|bapak|kamu|saudara|nasabah)|siapa (nama|anda)|nama\s*(lengkap)?\s*(anda|ibu|bapak)/i.test(chatText);
        var sudahNik = /\bnik\b|nomor (induk|ktp|identitas)|16 digit/i.test(chatText);
        var sudahTgl = /tanggal (lahir|lahir anda|lahir ibu|lahir bapak)|tgl\s*(lahir)?|lahir/i.test(chatText);
        var sudahKtp = /ktp|e-ktp|kartu (tanda|identitas)|foto ktp/i.test(chatText);
        var sudahNpwp = /npwp|nomor (wajib|pajak)|foto npwp/i.test(chatText);
        var sudahProduk = /produk|tabungan|wadiah|mudharabah|pembiayaan|kpr|haji|akad/i.test(chatText);
        var sudahKebutuhan = /butuh|perlu|membutuhkan|tujuan|keperluan|kebutuhan|ingin/i.test(chatText);

        var msg = '';
        if (!sudahSalam) msg = 'Sambut nasabah dengan salam Islami (Assalamualaikum) dan tanyakan kebutuhannya.';
        else if (!sudahKebutuhan) msg = 'Tanyakan kebutuhan utama nasabah: apa tujuan mereka datang ke bank hari ini?';
        else if (!sudahNama) msg = 'Verifikasi identitas: tanyakan nama lengkap nasabah sesuai KTP. Catat jawabannya di panel Data Input.';
        else if (!sudahNik) msg = 'Lanjutkan verifikasi: tanyakan NIK nasabah (16 digit) dan catat di panel Data Input.';
        else if (!sudahTgl) msg = 'Tanyakan tanggal lahir nasabah untuk melengkapi data identitas.';
        else if (!sudahKtp) msg = 'Minta foto KTP nasabah untuk kelengkapan dokumen administrasi.';
        else if (!sudahNpwp) msg = 'Tanyakan apakah nasabah memiliki NPWP dan minta fotonya jika ada.';
        else if (!sudahProduk) msg = 'Sekarang jelaskan produk yang sesuai dan tanyakan minat nasabah.';
        else msg = 'Semua data terverifikasi. Nasabah akan mengakhiri percakapan. Siapkan Cetak Rekening.';

        // Hitung progress percentage
        var doneItems = 0;
        if (sudahSalam) doneItems++;
        if (sudahKebutuhan) doneItems++;
        if (sudahNama) doneItems++;
        if (sudahNik) doneItems++;
        if (sudahTgl) doneItems++;
        if (sudahKtp) doneItems++;
        if (sudahNpwp) doneItems++;
        if (sudahProduk) doneItems++;
        var pct = Math.round((doneItems / 8) * 100);

        var timeInfo = '';
        if (chatHistory.length > 0) {
            var firstMsg = chatHistory[0];
            var elapsed = Math.floor((Date.now() - new Date(firstMsg.time).getTime()) / 60000);
            if (elapsed > 0) timeInfo = ' (' + elapsed + ' menit)';
        }

        var scoreHint = '';
        if (pct >= 100) scoreHint = ' Nasabah otomatis mengakhiri percakapan. Skor potensial: 85-100.';
        else if (pct >= 75) scoreHint = ' Skor potensial: 70-85.';
        else if (pct >= 50) scoreHint = ' Skor potensial: 50-70.';
        else if (pct >= 25) scoreHint = ' Skor potensial: 30-50.';

        feedbackEl.innerHTML = '“' + msg + '”<br><span class="text-[10px] text-primary/60">Progres ' + pct + '%' + timeInfo + scoreHint + '</span>';

        chatState.nama = chatState.nama || sudahNama;
        chatState.nik = chatState.nik || sudahNik;
        chatState.tgl = chatState.tgl || sudahTgl;
        chatState.ktp = chatState.ktp || sudahKtp;
        chatState.npwp = chatState.npwp || sudahNpwp;
        chatState.produk = chatState.produk || sudahProduk;
        updateVerifProgress();
    }

    // ─── DOKUMEN ─────────────────────────────────────────────────
    var DOKUMEN_KEY = 'lidm_dokumen_verif';
    function getDokumenState() {
        try { return JSON.parse(localStorage.getItem(DOKUMEN_KEY)) || { ktp: false, npwp: false }; }
        catch(e) { return { ktp: false, npwp: false }; }
    }
    function saveDokumenState(state) { localStorage.setItem(DOKUMEN_KEY, JSON.stringify(state)); }

    window.toggleDokumen = function(jenis) {
        var state = getDokumenState();
        state[jenis] = !state[jenis];
        saveDokumenState(state);
        var btn = document.getElementById('btnVerif' + jenis.charAt(0).toUpperCase() + jenis.slice(1));
        if (state[jenis]) {
            btn.className = 'mt-1 w-full text-[9px] py-1 rounded font-bold uppercase tracking-wider transition-all border border-solid border-primary bg-primary/10 text-primary';
            btn.innerHTML = '<span class="material-symbols-outlined text-[12px] align-text-bottom">check_circle</span> Terverifikasi';
            chatState[jenis] = true;
        } else {
            btn.className = 'mt-1 w-full text-[9px] py-1 rounded font-bold uppercase tracking-wider transition-all border border-dashed border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary';
            btn.innerHTML = '<span class="material-symbols-outlined text-[12px] align-text-bottom">check</span> Verifikasi';
            chatState[jenis] = false;
        }
        updateVerifProgress();
        ToggleEngine.toast(state[jenis] ? 'Dokumen ' + jenis.toUpperCase() + ' terverifikasi' : 'Verifikasi ' + jenis.toUpperCase() + ' dibatalkan', { type: state[jenis] ? 'success' : 'warning' });
    };

    // ─── DATA OPERATIONS ────────────────────────────────────────
    function readFileAsBase64(file, cb) { var reader = new FileReader(); reader.onload = function(e) { cb(e.target.result); }; reader.readAsDataURL(file); }
    function handleUpload(inputId, previewId, iconId, labelId, storageKey) {
        var input = document.getElementById(inputId);
        var preview = document.getElementById(previewId);
        var icon = document.getElementById(iconId);
        var label = document.getElementById(labelId);
        input.click();
        input.onchange = function() {
            if (!input.files || !input.files[0]) return;
            var file = input.files[0];
            // Validate file size (max 5MB)
            var MAX_SIZE = 5 * 1024 * 1024;
            if (file.size > MAX_SIZE) {
                ToggleEngine.toast('Ukuran file maksimal 5MB. Pilih file yang lebih kecil.', { type: 'error', duration: 4000 });
                input.value = '';
                return;
            }
            // Validate file type
            var allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'application/pdf'];
            if (allowed.indexOf(file.type) === -1) {
                ToggleEngine.toast('Tipe file harus gambar (JPG/PNG/WebP/GIF) atau PDF.', { type: 'error', duration: 4000 });
                input.value = '';
                return;
            }
            readFileAsBase64(file, function(base64) {
                // Compress if too large (base64 > 3MB)
                if (base64.length > 3 * 1024 * 1024 && file.type !== 'application/pdf') {
                    var img = new Image();
                    img.onload = function() {
                        var canvas = document.createElement('canvas');
                        var MAX_W = 1200, MAX_H = 1200;
                        var w = img.width, h = img.height;
                        if (w > MAX_W || h > MAX_H) {
                            var ratio = Math.min(MAX_W / w, MAX_H / h);
                            w = Math.round(w * ratio); h = Math.round(h * ratio);
                        }
                        canvas.width = w; canvas.height = h;
                        var ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, w, h);
                        var compressed = canvas.toDataURL('image/jpeg', 0.8);
                        preview.src = compressed; preview.classList.remove('hidden'); icon.classList.add('hidden'); label.textContent = file.name + ' (compressed)';
                        localStorage.setItem(storageKey, compressed);
                    };
                    img.src = base64;
                } else {
                    preview.src = base64; preview.classList.remove('hidden'); icon.classList.add('hidden'); label.textContent = file.name;
                    localStorage.setItem(storageKey, base64);
                }
            });
        };
    }

    window.cariDataChat = function(field) {
        var chatText = '';
        for (var ci = 0; ci < chatHistory.length; ci++) {
            if (chatHistory[ci].from === 'ai') chatText += '\n' + chatHistory[ci].text;
        }
        if (field === 'nama') {
            var match = chatText.match(/nama\s+(saya|aku)\s+(\w+(?:\s+\w+)?)/i);
            if (!match) match = chatText.match(/(?:nama|panggil)\s*(?:saya)?\s+(\w+(?:\s+\w+){1,3})/i);
            if (match && match[2] && match[2].length > 3) {
                document.getElementById('inputNama').value = match[2].trim();
                updateVerifProgress();
                ToggleEngine.toast('Nama ditemukan dari percakapan: ' + match[2].trim(), { type: 'success' });
            } else {
                ToggleEngine.toast('Tidak menemukan nama dalam percakapan. Tanyakan langsung ke nasabah.', { type: 'warning' });
            }
        }
    };

    window.simpanData = function() {
        var nama = document.getElementById('inputNama').value.trim();
        var nik = document.getElementById('inputNik').value.trim();
        var tgl = document.getElementById('inputTglLahir').value;
        var produk = '';
        var produkRadios = document.getElementsByName('product');
        for (var i = 0; i < produkRadios.length; i++) { if (produkRadios[i].checked) { produk = produkRadios[i].value; break; } }
        if (!nama) { ToggleEngine.toast('Nama nasabah belum diisi.', { type: 'error' }); return; }
        if (!nik || nik.length < 16) { ToggleEngine.toast('NIK harus 16 digit.', { type: 'error' }); return; }
        if (!tgl) { ToggleEngine.toast('Tanggal lahir harus diisi.', { type: 'error' }); return; }
        if (!produk) { ToggleEngine.toast('Pilih produk yang sesuai.', { type: 'warning' }); return; }

        var data = {
            id: 'sim_' + Date.now() + '_' + Math.random().toString(36).slice(2,6),
            nama: nama, nik: nik, tglLahir: tgl, produk: produk,
            tersimpan: new Date().toISOString(),
            fotoKtp: localStorage.getItem('fotoKtp') || '',
            fotoNpwp: localStorage.getItem('fotoNpwp') || '',
            verifikasi: verifState,
            chatCount: chatHistory.length,
            scenario: localStorage.getItem('lidm_scenario_context') || 'cs'
        };
        localStorage.setItem('simulasiDataNasabah', JSON.stringify(data));
        document.getElementById('btnCetak').classList.remove('hidden');
        updateVerifProgress();
        ToggleEngine.toast('Data nasabah berhasil disimpan!', { type: 'success' });
    };

    window.cetakData = function() {
        var raw = localStorage.getItem('simulasiDataNasabah');
        if (!raw) { ToggleEngine.toast('Belum ada data untuk dicetak.', { type: 'warning' }); return; }
        var data; try { data = JSON.parse(raw); } catch(e) { ToggleEngine.toast('Data rusak.', { type: 'error' }); return; }
        var now = new Date();
        var dateStr = now.toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' });
        var timeStr = now.toLocaleTimeString('id-ID', { hour:'2-digit', minute:'2-digit' });
        var scenarioData = getScenarioData();
        var title = (scenarioData && scenarioData.title) || (scenarioData && scenarioData.scenario && scenarioData.scenario.title) || '';
        var scenarioType = detectCSScenario(title);

        var nasabahName = data.nama || '-';
        var nasabahNik = data.nik || '-';
        var nasabahTgl = data.tglLahir || '-';
        var nasabahProduk = data.produk || '-';
        var nasabahAlamat = (scenarioData && scenarioData.nasabah && scenarioData.nasabah.data_diri) ? scenarioData.nasabah.data_diri.alamat : '-';
        var nasabahPekerjaan = (scenarioData && scenarioData.nasabah && scenarioData.nasabah.data_diri) ? scenarioData.nasabah.data_diri.pekerjaan : '-';

        var doc = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' + getCSDocTitle(scenarioType) + ' - SmartBank AI</title>';
        doc += '<style>';
        doc += '*{margin:0;padding:0;box-sizing:border-box}';
        doc += 'body{font-family:"Segoe UI","Helvetica Neue",Arial,sans-serif;background:#f0f4f8;color:#1a1a2e;padding:30px;display:flex;justify-content:center}';
        doc += '.print-wrapper{max-width:720px;width:100%;background:#fff;border-radius:16px;box-shadow:0 4px 24px rgba(0,0,0,0.08);overflow:hidden}';
        doc += '.header{background:linear-gradient(135deg,#0d5c46,#0a8c5e);color:#fff;padding:32px 40px;text-align:center}';
        doc += '.header h1{font-size:22px;font-weight:800;letter-spacing:1px;margin-bottom:4px}';
        doc += '.header p{font-size:13px;opacity:0.85;margin-top:4px}';
        doc += '.header .badge{display:inline-block;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);border-radius:999px;padding:4px 14px;font-size:11px;font-weight:700;margin-top:8px}';
        doc += '.body{padding:36px 40px}';
        doc += '.section{margin-bottom:28px}';
        doc += '.section-title{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#0d5c46;margin-bottom:12px;padding-bottom:6px;border-bottom:2px solid #e2e8f0}';
        doc += '.row{display:flex;padding:8px 0;border-bottom:1px solid #f1f5f9}';
        doc += '.row:last-child{border-bottom:none}';
        doc += '.label{width:140px;font-size:13px;color:#64748b;font-weight:500}';
        doc += '.value{flex:1;font-size:13px;color:#1a1a2e;font-weight:600}';
        doc += '.stamp{text-align:center;margin-top:36px;padding-top:24px;border-top:2px dashed #e2e8f0}';
        doc += '.stamp p{font-size:12px;color:#94a3b8;margin-top:4px}';
        doc += '.footer{background:#f8fafc;padding:20px 40px;text-align:center;font-size:11px;color:#94a3b8;border-top:1px solid #e2e8f0}';
        doc += '@media print{body{background:#fff;padding:0}.header{background:linear-gradient(135deg,#0d5c46,#0a8c5e)!important;color:#fff!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}.print-wrapper{box-shadow:none;border-radius:0}}';
        doc += '</style></head><body>';
        doc += '<div class="print-wrapper">';
        doc += '<div class="header"><h1>🏦 SmartBank Syariah</h1><p>' + getCSDocSubtitle(scenarioType) + '</p><div class="badge">' + getCSRefNumber(scenarioType) + '</div></div>';
        doc += '<div class="body">';
        doc += '<div class="section"><div class="section-title">Identitas Nasabah</div>';
        doc += '<div class="row"><span class="label">Nama Lengkap</span><span class="value">' + nasabahName + '</span></div>';
        doc += '<div class="row"><span class="label">NIK</span><span class="value">' + nasabahNik + '</span></div>';
        doc += '<div class="row"><span class="label">Tanggal Lahir</span><span class="value">' + nasabahTgl + '</span></div>';
        doc += '<div class="row"><span class="label">Alamat</span><span class="value">' + nasabahAlamat + '</span></div>';
        doc += '<div class="row"><span class="label">Pekerjaan</span><span class="value">' + nasabahPekerjaan + '</span></div>';
        doc += '</div>';
        doc += '<div class="section"><div class="section-title">Detail Layanan</div>';
        doc += '<div class="row"><span class="label">Produk/Layanan</span><span class="value">' + nasabahProduk + '</span></div>';
        doc += '<div class="row"><span class="label">Tanggal</span><span class="value">' + dateStr + '</span></div>';
        doc += '<div class="row"><span class="label">Waktu</span><span class="value">' + timeStr + '</span></div>';
        doc += '<div class="row"><span class="label">Status</span><span class="value" style="color:#22c55e">✓ Selesai</span></div>';
        doc += '</div>';
        doc += '<div class="stamp"><div>✅</div><p>Dokumen ini adalah bukti simulasi ' + scenarioType + '<br>SmartBank Syariah — Laboratorium Perbankan Digital</p></div>';
        doc += '</div>';
        doc += '<div class="footer">SmartBank AI &mdash; Simulasi Customer Service &mdash; ' + dateStr + '</div>';
        doc += '</div></body></html>';
        var win = window.open('', '_blank');
        win.document.write(doc);
        win.document.close();
        ToggleEngine.toast('Cetak berhasil!', { type: 'success' });
    };

    function getCSDocTitle(s) { var m={tabungan:'Bukti Pembukaan Rekening',haji:'Bukti Pendaftaran Haji',kpr:'Simulasi KPR Syariah',umkm:'Form Pembiayaan UMKM',fraud:'Laporan Fraud'};return m[s]||'Bukti Layanan'; }
    function getCSDocSubtitle(s) { var m={tabungan:'Bukti Pembukaan Rekening Tabungan',haji:'Bukti Pendaftaran Tabungan Haji',kpr:'Simulasi Angsuran KPR Syariah',umkm:'Formulir Pengajuan Pembiayaan UMKM',fraud:'Laporan Transaksi Mencurigakan'};return m[s]||'Bukti Layanan Nasabah'; }
    function getCSRefNumber(s) {
        var d=new Date();var p={tabungan:'No. Rek: 8001',haji:'No. Porsi: HJ',kpr:'No. Simulasi: KPR',umkm:'No. Pengajuan: UMKM',fraud:'No. Laporan: FRD'};return (p[s]||'No. Ref: TRX')+'-'+String(d.getFullYear()).slice(-2)+'-'+String(Math.floor(100000+Math.random()*900000));
    }

    // ─── INIT ───────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        // Load scenario data
        var scenarioData = getScenarioData();
        var currentRole = localStorage.getItem('lidm_current_role');

        // Redirect if no role or wrong role
        if (!currentRole || currentRole !== 'cs') {
            window.location.href = 'Pilih_Role.php';
            return;
        }

        // Apply dynamic nasabah
        if (scenarioData && scenarioData.nasabah) {
            applyScenarioToUI(scenarioData);
        } else {
            // Emergency fallback — should not happen since Pilih_Role generates it
            var fallback = (window.LIDM && LIDM.getFallbackScenario) ? LIDM.getFallbackScenario('cs') : null;
            if (fallback) applyScenarioToUI(fallback);
        }

        // Restore chat history
        var stored = localStorage.getItem(CHAT_HISTORY_KEY);
        if (stored) {
            try { chatHistory = JSON.parse(stored); } catch(e) { chatHistory = []; }
        }

        chatContainer.innerHTML = '';

        if (chatHistory.length > 0) {
            var hasOpeningInHistory = false;
            for (var h = 0; h < chatHistory.length; h++) {
                if (chatHistory[h].isOpening) { hasOpeningInHistory = true; break; }
            }
            if (hasOpeningInHistory) openingContextSent = true;

            for (var hi = 0; hi < chatHistory.length; hi++) {
                var m = chatHistory[hi];
                if (m.isOpening) continue;
                addMessage(m.text, m.from === 'student', true);
            }
        } else {
            // Fresh session — show opening
            if (currentNasabah) {
                addMessage(currentNasabah.opening, false, false, true);
            }
        }

        addInstructionBanner();

        try { updateSupervisorFeedback(); } catch(e) {}
        try { updateVerifProgress(); } catch(e) {}

        // Restore dokumen state
        try {
            var dokState = getDokumenState();
            ['ktp', 'npwp'].forEach(function(jenis) {
                if (dokState[jenis]) {
                    var btn = document.getElementById('btnVerif' + jenis.charAt(0).toUpperCase() + jenis.slice(1));
                    if (btn) {
                        btn.className = 'mt-1 w-full text-[9px] py-1 rounded font-bold uppercase tracking-wider transition-all border border-solid border-primary bg-primary/10 text-primary';
                        btn.innerHTML = '<span class="material-symbols-outlined text-[12px] align-text-bottom">check_circle</span> Terverifikasi';
                        chatState[jenis] = true;
                    }
                }
            });
            updateVerifProgress();
        } catch(e) {}

        // Event listeners
        try {
            document.getElementById('inputNama').addEventListener('input', updateVerifProgress);
            document.getElementById('inputNik').addEventListener('input', updateVerifProgress);
            document.getElementById('inputTglLahir').addEventListener('change', updateVerifProgress);
        } catch(e) {}

        try {
            document.getElementById('btnClearChat').addEventListener('click', clearChat);
            document.getElementById('btnSambut').addEventListener('click', handleSambut);
            document.getElementById('btnVerifikasi').addEventListener('click', handleVerifikasi);
            document.getElementById('btnPilihAkad').addEventListener('click', handlePilihAkad);
            document.getElementById('btnAiConfig').addEventListener('click', openAiConfig);
            document.getElementById('btnAkhiri')?.addEventListener('click', handleAkhiriSimulasi);
            document.getElementById('confirmAkhiriYa')?.addEventListener('click', function() {
                ToggleEngine.modal('confirmAkhiriOverlay', { force: false });
                doAkhiriSimulasi();
            });
            document.getElementById('confirmAkhiriBatal')?.addEventListener('click', function() {
                ToggleEngine.modal('confirmAkhiriOverlay', { force: false });
            });
        } catch(e) {}

        // Send
        try {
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
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') sendBtn.click();
            });
        } catch(e) {}

        // Upload handlers
        document.getElementById('ktpUpload').addEventListener('click', function(e) { e.preventDefault(); handleUpload('fileKtp', 'ktpPreview', 'ktpIcon', 'ktpLabel', 'fotoKtp'); });
        document.getElementById('npwpUpload').addEventListener('click', function(e) { e.preventDefault(); handleUpload('fileNpwp', 'npwpPreview', 'npwpIcon', 'npwpLabel', 'fotoNpwp'); });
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
    <!-- Confirm End Simulation Modal -->
    <div id="confirmAkhiriOverlay" class="toggle-overlay fixed inset-0 z-[200] hidden bg-overlay/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="toggle-modal bg-surface rounded-2xl w-full max-w-sm p-6 md:p-8 shadow-modal border border-outline/30">
            <div class="text-center mb-6">
                <div class="w-14 h-14 rounded-full bg-error/10 flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-error text-3xl" style="font-variation-settings:'FILL' 1;">stop_circle</span>
                </div>
                <h3 class="font-headline-md text-headline-md font-bold text-ivory-text mb-2">Akhiri Simulasi CS?</h3>
                <p class="text-sm text-on-surface-variant">Simulasi akan diakhiri dan AI Supervisor akan mengevaluasi hasil.</p>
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
