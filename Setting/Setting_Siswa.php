<?php
$activePage = 'setelan';
$pageTitle = 'Setelan - SmartBank AI';
$role = 'siswa';
$showFab = false;
?>
<!DOCTYPE html>
<html lang="id">
<script>(function(){var t=localStorage.getItem('appTheme');document.documentElement.classList.toggle('dark',t!=='light')})()</script>
<head>
<?php include '../includes/config.php'; ?>
<style>
    .toggle-checkbox:checked+.toggle-label { background-color: rgb(var(--primary)); }
    .toggle-checkbox:checked+.toggle-label .toggle-dot { transform: translateX(100%); }
    .theme-light { background: rgba(var(--primary-container), 0.7); border-color: rgba(var(--primary), 0.2); }
    .theme-dark { background: rgba(var(--surface), 0.75); border-color: rgba(var(--border), 0.6); }
</style>
</head>
<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
    <!-- Main Content Area -->
    <main class="md:ml-[280px] pt-20 pb-24 md:pb-12 px-margin-mobile md:px-margin-desktop min-h-screen">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="font-headline-lg text-[32px] md:text-headline-lg text-ivory-text mb-2" data-i18n="setting.page_title_main">Setelan Sistem</h2>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl" data-i18n="setting.page_desc">Konfigurasikan lingkungan simulasi dan profil akademik Anda untuk pengalaman belajar perbankan syariah yang optimal.</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-10 gap-6 items-stretch">
            <!-- Left Column: Settings Categories -->
            <div class="lg:col-span-6 flex flex-col gap-6">
                <!-- Section: Profile Settings -->
                <section class="glass-card rounded-xl p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined text-primary">person_outline</span>
                        <h3 class="font-headline-md text-[20px] text-ivory-text" data-i18n="setting.profile.title">Profil Mahasiswa</h3>
                    </div>
                    <div class="flex flex-col md:flex-row gap-6 items-start">
                        <div class="relative group shrink-0">
                            <div class="w-24 h-24 rounded-2xl overflow-hidden border-2 border-primary/30 group-hover:border-primary transition-colors cursor-pointer" id="profilePhotoWrap">
                                <img id="settingProfileImg" alt="Student Profile Picture" class="w-full h-full object-cover"
                                    data-alt="Close up of a stylized 3D avatar for a student profile."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4E2h5dOkswgLeCQblmgqPzsMz2Jnb0Vv-UpCoOfhVIEnqzKXhxb2oOdjfHrEd8k-Wtk9HEi1rJ6Hou1r82chwfFlJazB1M3Q_aJ83-qTL-xyG35DJy6C0t7eYkinye8JERD9LDCDNwlSfXOiYsvYLO46AaSyNwqDDb-z0IwdqpoFaWgpzzfOGjcSl7hDJX-oipEgsGKRYVzZKRhIkBi5IKdwIkv2EQJyuE8MT7z0QEz3iaXRBwgvGHA" />
                            </div>
                            <button id="btnEditPhoto" class="absolute -bottom-2 -right-2 bg-primary text-on-primary w-8 h-8 rounded-full flex items-center justify-center shadow-lg hover:scale-105 transition-transform cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </button>
                            <input id="fileProfilePhoto" type="file" accept="image/*" class="hidden" />
                        </div>
                        <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-caps text-label-caps text-on-surface-variant" data-i18n="setting.profile.nama_label">Nama Lengkap</label>
                                <input id="studentNameInput" class="bg-surface-container border border-outline-variant rounded-lg px-4 py-3 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all" type="text" value="Siswa" />
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-caps text-label-caps text-on-surface-variant" data-i18n="setting.profile.institusi_label">Institusi</label>
                                <input class="bg-surface-container border border-outline-variant rounded-lg px-4 py-3 text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all" type="text" value="Universitas Ekonomi Syariah Mandiri" />
                            </div>
                            <div class="flex flex-col gap-1.5 md:col-span-2">
                                <label class="font-label-caps text-label-caps text-on-surface-variant" data-i18n="setting.profile.peran_label">Peran Default Simulasi</label>
                                <div class="relative">
                                    <select id="settingRoleSelect" class="w-full bg-surface-container border border-outline-variant rounded-lg px-4 py-3 text-on-surface appearance-none focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                                        <option>Customer Service Officer</option>
                                        <option selected="">Financial Sharia Analyst</option>
                                        <option>Credit Risk Manager</option>
                                        <option>Compliance Officer</option>
                                    </select>
                                    <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">expand_more</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Section: AI Supervisor Preferences -->
                <section class="glass-card rounded-xl p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="material-symbols-outlined text-primary">robot_2</span>
                        <h3 class="font-headline-md text-[20px] text-ivory-text" data-i18n="setting.ai_preferences.title">Preferensi AI Supervisor</h3>
                    </div>
                    <p class="font-body-md text-sm text-on-surface-variant mb-6" data-i18n="setting.ai_preferences.desc">Sesuaikan bagaimana asisten AI memberikan bimbingan selama simulasi berlangsung.</p>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-lg border border-outline-variant/20">
                            <div class="flex flex-col gap-1"><span class="font-body-md text-on-surface font-semibold" data-i18n="setting.ai_preferences.toggle1_title">Umpan Balik Real-time</span><span class="text-xs text-on-surface-variant" data-i18n="setting.ai_preferences.toggle1_desc">Menerima saran instan saat melakukan input transaksi.</span></div>
                            <div class="relative inline-block w-12 h-6 align-middle select-none transition duration-200 ease-in shrink-0">
                                <input checked="" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-outline-variant border-4 appearance-none cursor-pointer z-10" id="toggle1" name="toggle1" type="checkbox" onchange="settingToggle(this, 'pref_realtime_feedback')" />
                                <label class="toggle-label block overflow-hidden h-6 rounded-full bg-surface-variant cursor-pointer transition-colors duration-200" for="toggle1"><span class="toggle-dot block w-6 h-6 rounded-full bg-ivory-text shadow transform transition-transform duration-200"></span></label>
                            </div>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-lg border border-outline-variant/20">
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center gap-2"><span class="font-body-md text-on-surface font-semibold" data-i18n="setting.ai_preferences.toggle2_title">Peringatan Kepatuhan Syariah</span><span class="px-2 py-0.5 bg-primary/10 text-[10px] text-primary rounded-full uppercase font-bold tracking-wider" data-i18n="setting.ai_preferences.toggle2_badge">Penting</span></div>
                                <span class="text-xs text-on-surface-variant" data-i18n="setting.ai_preferences.toggle2_desc">Notifikasi otomatis jika ada potensi pelanggaran akad atau prinsip syariah.</span>
                            </div>
                            <div class="relative inline-block w-12 h-6 align-middle select-none transition duration-200 ease-in shrink-0">
                                <input checked="" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-outline-variant border-4 appearance-none cursor-pointer z-10" id="toggle2" name="toggle2" type="checkbox" onchange="settingToggle(this, 'pref_sharia_compliance')" />
                                <label class="toggle-label block overflow-hidden h-6 rounded-full bg-surface-variant cursor-pointer transition-colors duration-200" for="toggle2"><span class="toggle-dot block w-6 h-6 rounded-full bg-ivory-text shadow transform transition-transform duration-200"></span></label>
                            </div>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-lg border border-outline-variant/20">
                            <div class="flex flex-col gap-1"><span class="font-body-md text-on-surface font-semibold" data-i18n="setting.ai_preferences.toggle3_title">Mode Bimbingan Intensif</span><span class="text-xs text-on-surface-variant" data-i18n="setting.ai_preferences.toggle3_desc">Langkah-demi-langkah mendalam untuk skenario yang kompleks.</span></div>
                            <div class="relative inline-block w-12 h-6 align-middle select-none transition duration-200 ease-in shrink-0">
                                <input class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-outline-variant border-4 appearance-none cursor-pointer z-10" id="toggle3" name="toggle3" type="checkbox" onchange="settingToggle(this, 'pref_intensive_guidance')" />
                                <label class="toggle-label block overflow-hidden h-6 rounded-full bg-surface-variant cursor-pointer transition-colors duration-200" for="toggle3"><span class="toggle-dot block w-6 h-6 rounded-full bg-ivory-text shadow transform transition-transform duration-200"></span></label>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Section: Lab Configuration -->
                <section class="glass-card rounded-xl p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined text-primary">tune</span>
                        <h3 class="font-headline-md text-[20px] text-ivory-text" data-i18n="setting.lab_config.title">Konfigurasi Laboratorium</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-caps text-label-caps text-on-surface-variant" data-i18n="setting.lab_config.bahasa_label">Bahasa Sistem</label>
                            <div class="flex gap-2">
                                <button id="langIndonesia" class="flex-1 py-2.5 px-3 rounded-lg font-label-caps text-xs transition-colors" data-i18n="setting.lab_config.bahasa_id">BAHASA INDONESIA</button>
                                <button id="langEnglish" class="flex-1 py-2.5 px-3 rounded-lg font-label-caps text-xs transition-colors" data-i18n="setting.lab_config.bahasa_en">ENGLISH</button>
                            </div>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-caps text-label-caps text-on-surface-variant" data-i18n="setting.lab_config.kesulitan_label">Tingkat Kesulitan</label>
                            <div class="relative">
                                <select class="w-full bg-surface-container border border-outline-variant rounded-lg px-4 py-2.5 text-on-surface appearance-none focus:outline-none focus:border-primary">
                                    <option data-i18n="setting.lab_config.kesulitan_beginner">Beginner (Guided)</option>
                                    <option selected="" data-i18n="setting.lab_config.kesulitan_intermediate">Intermediate (Standard)</option>
                                    <option data-i18n="setting.lab_config.kesulitan_professional">Professional (Hardcore)</option>
                                </select>
                                <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">expand_more</span>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Section: Dashboard Content Editor -->
                <section class="glass-card rounded-xl p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined text-primary">dashboard_customize</span>
                        <h3 class="font-headline-md text-[20px] text-ivory-text">Kustomisasi Dashboard</h3>
                    </div>
                    <p class="text-sm text-on-surface-variant mb-4">Sesuaikan nilai kompetensi, feedback, dan konten dashboard lainnya.</p>
                    <div class="space-y-4">
                        <button id="btnEditRadar" class="w-full flex items-center justify-between p-4 bg-surface-container hover:bg-surface-variant transition-all rounded-lg group border border-outline-variant/10">
                            <div class="flex items-center gap-3"><span class="material-symbols-outlined text-primary">radar</span><span class="font-body-md text-on-surface">Edit Radar Kompetensi</span></div>
                            <span class="material-symbols-outlined text-on-surface-variant group-hover:translate-x-1 transition-transform">chevron_right</span>
                        </button>
                        <button id="btnEditFeedback" class="w-full flex items-center justify-between p-4 bg-surface-container hover:bg-surface-variant transition-all rounded-lg group border border-outline-variant/10">
                            <div class="flex items-center gap-3"><span class="material-symbols-outlined text-primary">rate_review</span><span class="font-body-md text-on-surface">Edit Umpan Balik AI</span></div>
                            <span class="material-symbols-outlined text-on-surface-variant group-hover:translate-x-1 transition-transform">chevron_right</span>
                        </button>
                    </div>
                </section>
                <!-- Section: Theme Customization -->
                <section class="glass-card rounded-xl p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined text-primary">palette</span>
                        <h3 class="font-headline-md text-[20px] text-ivory-text">Kustomisasi Tema Warna</h3>
                    </div>
                    <p class="text-sm text-on-surface-variant mb-4">Sesuaikan tampilan aplikasi dengan tema warna bank syariah.</p>
                    <div class="grid grid-cols-3 gap-3 mb-4" id="themePresetGrid">
                        <!-- Populated by JS -->
                    </div>
                    <button id="btnResetTheme" class="w-full py-2.5 bg-surface-container text-on-surface rounded-lg text-sm font-bold border border-outline-variant hover:bg-surface-variant transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm">restart_alt</span> Reset ke Tema Default
                    </button>
                </section>
            </div>
            <!-- Right Column: Theme, Security, Status & Help -->
            <div class="lg:col-span-4 flex flex-col gap-6">
                <!-- Theme Toggle Card -->
                <div id="themeToggleCard" class="glass-card rounded-xl p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-primary/10 transition-colors duration-300 shrink-0">
                                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">dark_mode</span>
                            </div>
                            <div class="min-w-0">
                                <p class="font-body-md font-semibold text-ivory-text" id="themeStatusText" data-i18n="setting.theme.dark_title">Tema Gelap (Aktif)</p>
                                <p class="text-xs text-on-surface-variant mt-0.5" id="themeDescriptionText" data-i18n="setting.theme.dark_desc">Mode malam dioptimalkan untuk fokus jangka panjang selama riset syariah.</p>
                            </div>
                        </div>
                        <button id="toggleLightMode" class="shrink-0 w-full md:w-auto px-4 py-2.5 rounded-lg text-xs font-label-caps font-bold transition-colors duration-200 bg-primary/20 text-primary hover:bg-primary/30">UBAH KE TERANG</button>
                    </div>
                </div>
                <!-- Section: Security -->
                <section class="glass-card rounded-xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-secondary-fixed-dim"></div>
                    <div class="flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined text-secondary">security</span>
                        <h3 class="font-headline-md text-[20px] text-ivory-text" data-i18n="setting.security.title">Keamanan</h3>
                    </div>
                    <div class="space-y-3">
                        <button id="changePasswordBtn" class="w-full flex items-center justify-between p-4 bg-surface-container hover:bg-surface-variant transition-all rounded-lg group border border-outline-variant/10">
                            <div class="flex items-center gap-3"><span class="material-symbols-outlined text-on-surface-variant">lock</span><span class="font-body-md text-on-surface" data-i18n="setting.security.password_btn">Ubah Kata Sandi</span></div>
                            <span class="material-symbols-outlined text-on-surface-variant group-hover:translate-x-1 transition-transform">chevron_right</span>
                        </button>
                        <button class="w-full flex items-center justify-between p-4 bg-surface-container hover:bg-surface-variant transition-all rounded-lg group border border-outline-variant/10">
                            <div class="flex items-center gap-3"><span class="material-symbols-outlined text-on-surface-variant">dialpad</span><span class="font-body-md text-on-surface" data-i18n="setting.security.pin_btn">PIN Simulasi Finansial</span></div>
                            <span class="material-symbols-outlined text-on-surface-variant group-hover:translate-x-1 transition-transform">chevron_right</span>
                        </button>
                        <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/10">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3"><span class="material-symbols-outlined text-on-surface-variant">verified_user</span><span class="font-body-md text-on-surface" data-i18n="setting.security.2fa">Otentikasi 2-Faktor</span></div>
                                <div class="relative inline-block w-12 h-6 align-middle select-none transition duration-200 ease-in shrink-0">
                                    <input type="checkbox" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-outline-variant border-4 appearance-none cursor-pointer z-10" id="tfaToggle" onchange="settingToggle(this, 'twoFactorAuth')" />
                                    <label class="toggle-label block overflow-hidden h-6 rounded-full bg-surface-variant cursor-pointer transition-colors duration-200" for="tfaToggle"><span class="toggle-dot block w-6 h-6 rounded-full bg-ivory-text shadow transform transition-transform duration-200"></span></label>
                                </div>
                            </div>
                            <p class="text-[11px] text-on-surface-variant" data-i18n="setting.security.2fa_desc">Dilindungi menggunakan aplikasi Google Authenticator atau Email.</p>
                        </div>
                    </div>
                </section>
                <!-- Status Card -->
                <section class="bg-gradient-to-br from-primary-container to-primary/30 rounded-xl p-6 text-on-primary">
                    <div class="flex items-center justify-between mb-5">
                        <h4 class="font-label-caps text-label-caps text-primary bg-white/20 inline-block px-3 py-1 rounded"><span data-i18n="setting.system_status.title">STATUS SISTEM</span></h4>
                        <span class="flex items-center gap-1.5 text-[11px] text-primary/80"><span class="w-1.5 h-1.5 bg-primary rounded-full animate-pulse"></span> Live</span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center text-sm border-b border-white/10 pb-2.5"><span class="text-primary/80" data-i18n="setting.system_status.lab_version">Versi Lab</span><span class="font-bold">v2.4.1-stable</span></div>
                        <div class="flex justify-between items-center text-sm border-b border-white/10 pb-2.5"><span class="text-primary/80" data-i18n="setting.system_status.ai_engine">Engine AI</span><span class="font-bold">Ifta-GPT 4.0</span></div>
                        <div class="flex justify-between items-center text-sm"><span class="text-primary/80" data-i18n="setting.system_status.server_status">Status Server</span><span class="flex items-center gap-1.5 font-bold"><span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span><span data-i18n="setting.system_status.optimal">Optimal</span></span></div>
                    </div>
                    <button class="w-full mt-5 py-2.5 bg-white text-primary font-bold rounded-lg hover:bg-white/90 transition-colors" data-i18n="setting.system_status.save_btn">Simpan Semua Perubahan</button>
                </section>
                <!-- Help Card -->
                <div class="glass-card rounded-xl p-6 flex flex-col items-center text-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-primary/10 flex items-center justify-center"><span class="material-symbols-outlined text-[32px] text-primary">contact_support</span></div>
                    <div><p class="font-body-md font-bold text-ivory-text mb-1" data-i18n="setting.help.title">Butuh Bantuan Teknis?</p><p class="text-xs text-on-surface-variant leading-relaxed" data-i18n="setting.help.desc">Hubungi tim administrator laboratorium melalui portal dukungan.</p></div>
                    <a class="w-full py-2.5 bg-primary/20 text-primary font-bold rounded-lg hover:bg-primary/30 transition-colors text-sm" href="Setting_Siswa.php" data-i18n="setting.help.btn">Kunjungi Pusat Bantuan</a>
                </div>
            </div>
        </div>
    </main>
<?php include '../includes/mobile-nav.php'; ?>
<!-- PIN Simulasi Modal -->
<div id="pinModal" class="toggle-overlay fixed inset-0 z-[200] hidden bg-overlay/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="toggle-modal bg-surface rounded-2xl w-full max-w-sm p-6 md:p-8 shadow-modal border border-outline/30">
        <div class="text-center mb-6">
            <div class="w-14 h-14 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-primary text-3xl">dialpad</span>
            </div>
            <h3 class="font-headline-md text-headline-md font-bold text-ivory-text mb-2" id="pinModalTitle">Atur PIN Finansial</h3>
            <p class="text-sm text-on-surface-variant" id="pinModalDesc">PIN digunakan untuk verifikasi transaksi simulasi bernilai tinggi.</p>
        </div>
        <div class="space-y-4">
            <div>
                <label class="font-label-caps text-label-caps text-on-surface-variant block mb-1">Masukkan PIN 6 Digit</label>
                <input id="pinInput" type="password" maxlength="6" inputmode="numeric" pattern="[0-9]*"
                    class="w-full bg-surface-container border border-outline-variant rounded-lg px-4 py-3 text-on-surface text-center text-2xl tracking-[0.3em] focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" placeholder="••••••" />
            </div>
            <div id="pinConfirmGroup" class="hidden">
                <label class="font-label-caps text-label-caps text-on-surface-variant block mb-1">Konfirmasi PIN</label>
                <input id="pinConfirmInput" type="password" maxlength="6" inputmode="numeric" pattern="[0-9]*"
                    class="w-full bg-surface-container border border-outline-variant rounded-lg px-4 py-3 text-on-surface text-center text-2xl tracking-[0.3em] focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" placeholder="••••••" />
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button id="pinCancel" class="flex-1 py-2.5 bg-surface-container-high text-on-surface rounded-lg text-sm font-bold border border-outline-variant hover:bg-surface-variant transition-all">Batal</button>
            <button id="pinSave" class="flex-1 py-2.5 bg-primary text-on-primary rounded-lg text-sm font-bold hover:brightness-110 transition-all">Simpan</button>
        </div>
    </div>
</div>
<!-- 2FA Setup Modal -->
<div id="tfaModal" class="toggle-overlay fixed inset-0 z-[200] hidden bg-overlay/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="toggle-modal bg-surface rounded-2xl w-full max-w-sm p-6 md:p-8 shadow-modal border border-outline/30">
        <div class="text-center mb-6">
            <div class="w-14 h-14 rounded-full bg-secondary/10 flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-secondary text-3xl">verified_user</span>
            </div>
            <h3 class="font-headline-md text-headline-md font-bold text-ivory-text mb-2">Otentikasi 2-Faktor</h3>
            <p class="text-sm text-on-surface-variant">Verifikasi keamanan dengan kode OTP yang dikirim ke email.</p>
        </div>
        <div class="space-y-4">
            <div class="p-4 bg-surface-container-high rounded-lg">
                <p class="text-xs text-on-surface-variant mb-2">Email terdaftar:</p>
                <p class="font-semibold text-ivory-text" id="tfaEmail">user@example.com</p>
            </div>
            <div id="tfaOtpGroup" class="hidden">
                <label class="font-label-caps text-label-caps text-on-surface-variant block mb-1">Kode OTP</label>
                <input id="tfaOtpInput" type="text" maxlength="6" inputmode="numeric"
                    class="w-full bg-surface-container border border-outline-variant rounded-lg px-4 py-3 text-on-surface text-center text-2xl tracking-[0.3em] focus:outline-none focus:border-primary" placeholder="000000" />
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button id="tfaCancel" class="flex-1 py-2.5 bg-surface-container-high text-on-surface rounded-lg text-sm font-bold border border-outline-variant hover:bg-surface-variant transition-all">Tutup</button>
            <button id="tfaSetup" class="flex-1 py-2.5 bg-secondary text-on-primary rounded-lg text-sm font-bold hover:brightness-110 transition-all">Kirim OTP</button>
        </div>
    </div>
</div>
    <script>
        function settingToggle(el, key) {
            var isOn = el.checked;
            localStorage.setItem(key, isOn ? 'true' : 'false');
            document.dispatchEvent(new CustomEvent('settingChanged', { detail: { key: key, value: isOn } }));
        }

        document.addEventListener('DOMContentLoaded', () => {
            const studentNameInput = document.getElementById('studentNameInput');
            const currentUser = localStorage.getItem('currentUser') || 'Siswa';
            if (studentNameInput) studentNameInput.value = currentUser;

            // Load studentProfile into form fields
            function loadStudentProfile() {
                try {
                    var raw = localStorage.getItem('studentProfile');
                    if (raw) {
                        var p = JSON.parse(raw);
                        if (studentNameInput && p.name) studentNameInput.value = p.name;
                        var roleSelect = document.querySelector('select option[selected]');
                        if (p.role && roleSelect) {
                            var opts = document.querySelectorAll('#settingRoleSelect option');
                            for (var i = 0; i < opts.length; i++) {
                                if (opts[i].textContent === p.role) opts[i].selected = true;
                            }
                        }
                    }
                } catch(e) {}
            }

            // Save studentProfile on name change
            function saveStudentProfile() {
                var name = studentNameInput ? studentNameInput.value.trim() : currentUser;
                var roleSelect = document.querySelector('[data-i18n="setting.profile.peran_label"]')?.closest('.flex')?.querySelector('select');
                if (!roleSelect) roleSelect = document.querySelector('select option[value="Financial Sharia Analyst"]')?.parentElement;
                var role = roleSelect ? roleSelect.options[roleSelect.selectedIndex].text : 'Financial Sharia Analyst';

                // Read existing profile or defaults, BUT use LIDM for XP/Level
                var existing = {};
                try { existing = JSON.parse(localStorage.getItem('studentProfile') || '{}'); } catch(e) {}

                // Always get real XP/Level from LIDM data layer
                var realXP = '0';
                var realLevel = 1;
                if (window.LIDM) {
                    realXP = String(LIDM.getXP());
                    realLevel = LIDM.getLevel();
                } else {
                    realXP = existing.points || '0';
                    realLevel = existing.level || 1;
                }

                var profile = {
                    name: name,
                    role: existing.role || role,
                    level: realLevel,
                    points: realXP,
                    institution: existing.institution || 'Universitas Ekonomi Syariah Mandiri'
                };

                // Update currentUser in localStorage
                localStorage.setItem('currentUser', name);
                localStorage.setItem('studentProfile', JSON.stringify(profile));
            }

            // Auto-save when name changes
            if (studentNameInput) {
                studentNameInput.addEventListener('input', saveStudentProfile);
            }

            // Save role selection when changed
            document.querySelectorAll('select').forEach(function(sel) {
                sel.addEventListener('change', saveStudentProfile);
            });

            // Also save when "Simpan Semua Perubahan" is clicked
            var saveBtn = document.querySelector('[data-i18n="setting.system_status.save_btn"]');
            if (saveBtn) {
                saveBtn.addEventListener('click', function() {
                    saveStudentProfile();
                    // Show toast feedback
                    var btn = this;
                    var orig = btn.textContent;
                    btn.textContent = 'Tersimpan!';
                    btn.style.background = 'rgba(52,211,153,0.2)';
                    setTimeout(function() { btn.textContent = orig; btn.style.background = ''; }, 2000);
                });
            }

            // ── Edit Radar & Feedback buttons ──
            var editRadarBtn = document.getElementById('btnEditRadar');
            var editFeedbackBtn = document.getElementById('btnEditFeedback');

            if (editRadarBtn) {
                editRadarBtn.addEventListener('click', function() {
                    var radar = window.LIDM ? LIDM.get(LIDM.KEYS.RADAR) : null;
                    if (!radar) { alert('Belum ada data radar. Lakukan simulasi terlebih dahulu.'); return; }
                    var m = prompt('Akad Murabahah (0-100):', radar.murabahah || 0);
                    if (m === null) return;
                    var mu = prompt('Akad Mudharabah (0-100):', radar.mudharabah || 0);
                    if (mu === null) return;
                    var ms = prompt('Akad Musyarakah (0-100):', radar.musyarakah || 0);
                    if (ms === null) return;
                    var k = prompt('Kepatuhan Syariah (0-100):', radar.kepatuhan || 0);
                    if (k === null) return;
                    radar.murabahah = Math.min(100, Math.max(0, parseInt(m, 10) || 0));
                    radar.mudharabah = Math.min(100, Math.max(0, parseInt(mu, 10) || 0));
                    radar.musyarakah = Math.min(100, Math.max(0, parseInt(ms, 10) || 0));
                    radar.kepatuhan = Math.min(100, Math.max(0, parseInt(k, 10) || 0));
                    radar.global = Math.round((radar.murabahah + radar.mudharabah + radar.musyarakah + radar.kepatuhan) / 4);
                    if (window.LIDM) LIDM.set(LIDM.KEYS.RADAR, radar);
                    alert('Radar kompetensi diperbarui!');
                });
            }

            if (editFeedbackBtn) {
                editFeedbackBtn.addEventListener('click', function() {
                    var fb = { observasi: '', rekomendasi: '', catatan: '', target: '' };
                    try { var raw = localStorage.getItem('studentFeedback'); if (raw) fb = JSON.parse(raw); } catch(e) {}
                    var o = prompt('Observasi Utama:', fb.observasi || '');
                    if (o === null) return;
                    var r = prompt('Rekomendasi:', fb.rekomendasi || '');
                    if (r === null) return;
                    var c = prompt('Catatan:', fb.catatan || '');
                    if (c === null) return;
                    var t = prompt('Target Selanjutnya:', fb.target || '');
                    if (t === null) return;
                    fb.observasi = o; fb.rekomendasi = r; fb.catatan = c; fb.target = t;
                    localStorage.setItem('studentFeedback', JSON.stringify(fb));
                    alert('Umpan balik AI diperbarui!');
                });
            }

            // ── PIN Finansial ──
            var pinBtns = document.querySelectorAll('[data-i18n="setting.security.pin_btn"]');
            pinBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var savedPin = localStorage.getItem('simulasiPin');
                    if (savedPin) {
                        document.getElementById('pinModalTitle').textContent = 'Ubah PIN Finansial';
                        document.getElementById('pinModalDesc').textContent = 'Masukkan PIN baru untuk mengganti yang lama.';
                    } else {
                        document.getElementById('pinModalTitle').textContent = 'Atur PIN Finansial';
                        document.getElementById('pinModalDesc').textContent = 'PIN digunakan untuk verifikasi transaksi simulasi bernilai tinggi.';
                    }
                    document.getElementById('pinConfirmGroup').classList.remove('hidden');
                    document.getElementById('pinInput').value = '';
                    document.getElementById('pinConfirmInput').value = '';
                    if (window.ToggleEngine) window.ToggleEngine.modal('pinModal', { force: true });
                    else document.getElementById('pinModal').classList.remove('hidden');
                });
            });

            document.getElementById('pinCancel').addEventListener('click', function() {
                window.ToggleEngine.modal('pinModal', { force: false });
            });
            document.getElementById('pinSave').addEventListener('click', function() {
                var pin = document.getElementById('pinInput').value.trim();
                var confirm = document.getElementById('pinConfirmInput').value.trim();
                if (pin.length !== 6 || !/^\d{6}$/.test(pin)) {
                    alert('PIN harus 6 digit angka.');
                    return;
                }
                if (pin !== confirm) {
                    alert('PIN dan konfirmasi tidak cocok.');
                    return;
                }
                localStorage.setItem('simulasiPin', pin);
                window.ToggleEngine.modal('pinModal', { force: false });
                ToggleEngine.toast('PIN Finansial berhasil disimpan!', { type: 'success' });
            });

            // ── 2FA Toggle ──
            var tfaToggle = document.getElementById('tfaToggle');
            if (tfaToggle) {
                tfaToggle.addEventListener('change', function() {
                    if (this.checked) {
                        window.ToggleEngine.modal('tfaModal', { force: true });
                        // Set email
                        var email = localStorage.getItem('currentUser') || 'user';
                        document.getElementById('tfaEmail').textContent = email + '@example.com';
                    } else {
                        localStorage.setItem('twoFactorAuth', 'false');
                    }
                });
            }

            document.getElementById('tfaCancel').addEventListener('click', function() {
                window.ToggleEngine.modal('tfaModal', { force: false });
                tfaToggle.checked = false;
            });
            document.getElementById('tfaSetup').addEventListener('click', function() {
                var otpGroup = document.getElementById('tfaOtpGroup');
                if (otpGroup.classList.contains('hidden')) {
                    // Generate & "send" OTP (simulated)
                    var otp = Math.floor(100000 + Math.random() * 900000);
                    localStorage.setItem('tfa_otp', String(otp));
                    otpGroup.classList.remove('hidden');
                    this.textContent = 'Verifikasi OTP';
                    ToggleEngine.toast('Kode OTP: ' + otp + ' (simulasi)', { type: 'info', duration: 6000 });
                } else {
                    var inputOtp = document.getElementById('tfaOtpInput').value.trim();
                    var savedOtp = localStorage.getItem('tfa_otp');
                    if (inputOtp === savedOtp) {
                        localStorage.setItem('twoFactorAuth', 'true');
                        ToggleEngine.toast('2FA berhasil diaktifkan!', { type: 'success' });
                        window.ToggleEngine.modal('tfaModal', { force: false });
                        document.getElementById('tfaOtpGroup').classList.add('hidden');
                        document.getElementById('tfaSetup').textContent = 'Kirim OTP';
                        document.getElementById('tfaOtpInput').value = '';
                    } else {
                        ToggleEngine.toast('Kode OTP salah. Coba lagi.', { type: 'error' });
                    }
                }
            });

            const langIndonesia = document.getElementById('langIndonesia');
            const langEnglish = document.getElementById('langEnglish');

            function applyLanguageButtons() {
                const lang = localStorage.getItem('appLanguage') || 'id';
                if (lang === 'en') { langIndonesia.className = 'flex-1 py-2 px-3 rounded-lg font-label-caps text-xs bg-surface-container border border-outline-variant text-on-surface-variant'; langEnglish.className = 'flex-1 py-2 px-3 rounded-lg font-label-caps text-xs bg-primary/20 text-primary border border-primary/50'; }
                else { langIndonesia.className = 'flex-1 py-2 px-3 rounded-lg font-label-caps text-xs bg-primary/20 text-primary border border-primary/50'; langEnglish.className = 'flex-1 py-2 px-3 rounded-lg font-label-caps text-xs bg-surface-container border border-outline-variant text-on-surface-variant'; }
            }

            langIndonesia.addEventListener('click', () => { if (window.appI18n) window.appI18n.setLanguage('id'); else localStorage.setItem('appLanguage', 'id'); applyLanguageButtons(); });
            langEnglish.addEventListener('click', () => { if (window.appI18n) window.appI18n.setLanguage('en'); else localStorage.setItem('appLanguage', 'en'); applyLanguageButtons(); });

            const toggleLightMode = document.getElementById('toggleLightMode');
            const themeToggleCard = document.getElementById('themeToggleCard');
            const themeStatusText = document.getElementById('themeStatusText');
            const themeDescriptionText = document.getElementById('themeDescriptionText');
            const themeIcon = themeToggleCard ? themeToggleCard.querySelector('.material-symbols-outlined') : null;

            function applyThemeUI() {
                const savedTheme = localStorage.getItem('appTheme') || 'dark';
                if (savedTheme === 'light') {
                    toggleLightMode.textContent = 'UBAH KE GELAP'; themeStatusText.textContent = 'Tema Terang (Aktif)'; themeDescriptionText.textContent = 'Mode terang untuk sesi laboratorium siang hari.';
                    themeToggleCard.classList.add('theme-light'); themeToggleCard.classList.remove('theme-dark'); themeIcon.textContent = 'light_mode';
                } else {
                    toggleLightMode.textContent = 'UBAH KE TERANG'; themeStatusText.textContent = 'Tema Gelap (Aktif)'; themeDescriptionText.textContent = 'Mode malam dioptimalkan untuk fokus jangka panjang selama riset syariah.';
                    themeToggleCard.classList.add('theme-dark'); themeToggleCard.classList.remove('theme-light'); themeIcon.textContent = 'dark_mode';
                }
                if (typeof window.appI18n !== 'undefined') window.appI18n.applyTheme();
                else if (savedTheme === 'light') document.documentElement.classList.remove('dark');
                else document.documentElement.classList.add('dark');
            }

            toggleLightMode.addEventListener('click', () => {
                const current = localStorage.getItem('appTheme') || 'dark';
                const next = current === 'dark' ? 'light' : 'dark';
                if (typeof window.appI18n !== 'undefined') window.appI18n.setTheme(next);
                else localStorage.setItem('appTheme', next);
                applyThemeUI();
            });

            const changePasswordBtn = document.getElementById('changePasswordBtn');
            changePasswordBtn.addEventListener('click', () => { localStorage.setItem('redirectToPasswordChange', 'true'); window.location.href = '../Login/login.php'; });

            // ── THEME CUSTOMIZATION ──
            (function() {
                var grid = document.getElementById('themePresetGrid');
                var resetBtn = document.getElementById('btnResetTheme');
                var engine = window.ThemeEngine;
                if (!grid || !engine) return;

                var presets = engine.PRESETS;
                var saved = engine.getSavedColors();
                var currentPresetId = (saved && saved.preset) ? saved.preset : 'bsi';

                // Render preset cards
                var html = '';
                var keys = Object.keys(presets);
                keys.forEach(function(id) {
                    var p = presets[id];
                    var isActive = (id === currentPresetId);
                    var c = p.light.primary || '#008958';
                    var border = isActive ? 'border-2 border-primary ring-2 ring-primary/30' : 'border border-outline-variant hover:border-primary';
                    html += '<div onclick="ThemeEngine.applyPreset(\'' + id + '\');location.reload()" class="flex flex-col items-center gap-2 p-3 rounded-xl cursor-pointer transition-all bg-surface-container-high ' + border + '">'
                        + '<div class="w-8 h-8 rounded-full" style="background:' + c + '"></div>'
                        + '<span class="text-[10px] text-center font-bold text-on-surface leading-tight">' + p.name + '</span>'
                        + '</div>';
                });
                grid.innerHTML = html;

                if (resetBtn) {
                    resetBtn.addEventListener('click', function() {
                        if (!confirm('Reset ke tema default SmartBank?')) return;
                        engine.resetTheme();
                        location.reload();
                    });
                }
            })();

            function applyProfilePhoto(src) {
                var imgs = document.querySelectorAll('#settingProfileImg, #settingAvatarSmall');
                for (var i = 0; i < imgs.length; i++) { if (imgs[i]) imgs[i].src = src; }
            }

            var savedPhoto = localStorage.getItem('profilePhoto');
            if (savedPhoto) applyProfilePhoto(savedPhoto);

            function handlePhotoUpload() {
                var input = document.getElementById('fileProfilePhoto');
                input.click();
                input.onchange = function() {
                    if (!input.files || !input.files[0]) return;
                    var reader = new FileReader();
                    reader.onload = function(e) { var base64 = e.target.result; localStorage.setItem('profilePhoto', base64); applyProfilePhoto(base64); };
                    reader.readAsDataURL(input.files[0]);
                };
            }

            document.getElementById('btnEditPhoto').addEventListener('click', handlePhotoUpload);
            document.getElementById('profilePhotoWrap').addEventListener('click', handlePhotoUpload);

            applyLanguageButtons();
            applyThemeUI();

            // Restore toggle states from localStorage on load
            (function() {
                var map = [
                    { id: 'toggle1', key: 'pref_realtime_feedback' },
                    { id: 'toggle2', key: 'pref_sharia_compliance' },
                    { id: 'toggle3', key: 'pref_intensive_guidance' },
                    { id: 'tfaToggle', key: 'twoFactorAuth' }
                ];
                for (var i = 0; i < map.length; i++) {
                    var el = document.getElementById(map[i].id);
                    if (!el) continue;
                    var saved = localStorage.getItem(map[i].key);
                    if (saved !== null) el.checked = saved === 'true';
                }
            })();

            // Dashboard custom editors
            document.getElementById('btnEditRadar')?.addEventListener('click', function() {
                var current = {};
                try { current = JSON.parse(localStorage.getItem('studentRadar') || '{}'); } catch(e) {}
                var murabahah = prompt('Akad Murabahah (%)', current.murabahah || '92');
                if (murabahah === null) return;
                var mudharabah = prompt('Akad Mudharabah (%)', current.mudharabah || '65');
                if (mudharabah === null) return;
                var musyarakah = prompt('Akad Musyarakah (%)', current.musyarakah || '78');
                if (musyarakah === null) return;
                var kepatuhan = prompt('Kepatuhan Syariah (%)', current.kepatuhan || '85');
                if (kepatuhan === null) return;
                var global = prompt('Skor Global (%)', current.global || '88');
                if (global === null) return;
                var radar = {
                    murabahah: parseInt(murabahah) || 0,
                    mudharabah: parseInt(mudharabah) || 0,
                    musyarakah: parseInt(musyarakah) || 0,
                    kepatuhan: parseInt(kepatuhan) || 0,
                    global: parseInt(global) || 0
                };
                localStorage.setItem('studentRadar', JSON.stringify(radar));
                alert('Radar Kompetensi tersimpan! Buka dashboard untuk melihat perubahan.');
            });

            document.getElementById('btnEditFeedback')?.addEventListener('click', function() {
                var current = {};
                try { current = JSON.parse(localStorage.getItem('studentFeedback') || '{}'); } catch(e) {}
                var observasi = prompt('Observasi Utama:', current.observasi || '');
                if (observasi === null) return;
                var rekomendasi = prompt('Rekomendasi:', current.rekomendasi || '');
                if (rekomendasi === null) return;
                var catatan = prompt('Catatan:', current.catatan || '');
                if (catatan === null) return;
                var target = prompt('Target Selanjutnya:', current.target || '');
                if (target === null) return;
                var fb = { observasi: observasi, rekomendasi: rekomendasi, catatan: catatan, target: target };
                localStorage.setItem('studentFeedback', JSON.stringify(fb));
                alert('Umpan balik tersimpan! Buka dashboard untuk melihat perubahan.');
            });
        });
    </script>
    <script>
    (function () {
        const appRoutes = { login: '../Login/login.php', student: { dashboard: '../Dashboard_Siswa/Dashboard_siswa.php', simulasi: '../Simulasi/Pilih_Role.php', kompetensi: '../Pusat_Kompetensi/Pusat_Kompetensi_Siswa.php', riwayat: '../Riwayat/Riwayat_Siswa.php', setting: 'Setting_Siswa.php' } };
        function isLoggedIn() { return localStorage.getItem('isLoggedIn') === 'true'; }
        function currentRole() { return localStorage.getItem('userRole') || null; }
        function redirectToLogin() { window.location.href = appRoutes.login; }
        function applyRouteGuards() { if (!isLoggedIn() || currentRole() !== 'student') redirectToLogin(); }
        function setupLogoutButton() {
            const logoutLink = document.getElementById('logoutLink');
            if (!logoutLink) return;
            logoutLink.addEventListener('click', function (event) { event.preventDefault(); localStorage.setItem('isLoggedIn', 'false'); localStorage.removeItem('userRole'); redirectToLogin(); });
        }
        document.addEventListener('DOMContentLoaded', function () { applyRouteGuards(); setupLogoutButton(); });
        window.addEventListener('storage', (e) => {
            if (e.key === 'appTheme') { /* theme UI handled in the other script */ }
            else if (e.key === 'appLanguage' && window.appI18n) window.appI18n.applyTranslation();
        });
    })();
    </script>
<?php include '../includes/footer-common.php'; ?>
