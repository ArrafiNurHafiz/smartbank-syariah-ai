(function () {
  "use strict";

  var STORAGE_KEY = "appLanguage";
  var DEFAULT_LANG = "id";

  var translations = {
    id: {
      /* ===================== LOGIN PAGE ===================== */
      "login.page_title": "Login | SmartBank AI Virtual Laboratory",
      "login.brand.title": "SmartBank AI",
      "login.brand.subtitle": "VIRTUAL LABORATORY",
      "login.hero.heading":
        'Membangun Masa Depan <span class="text-primary">Perbankan Syariah</span> dengan Kecerdasan Buatan.',
      "login.hero.desc":
        "Platform simulasi tingkat lanjut untuk mengasah kompetensi operasional dan kepatuhan Sharia dalam ekosistem perbankan digital modern.",
      "login.hero.trusted": "Terpercaya oleh 50+ Institusi Pendidikan",
      "login.footer.copyright": "\u00a9 2024 SmartBank AI",
      "login.footer.privacy": "Kebijakan Privasi",
      "login.footer.help": "Bantuan",
      "login.mobile.brand.title": "SmartBank AI",
      "login.mobile.brand.subtitle": "VIRTUAL LABORATORY",
      "login.welcome.title": "Selamat Datang",
      "login.welcome.desc": "Silakan masuk untuk melanjutkan simulasi anda.",
      "login.label.username": "Identitas Pengguna",
      "login.placeholder.username": "Username atau Email",
      "login.label.password": "Kata Sandi",
      "login.placeholder.password":
        "\u2022\u2022\u2022\u2022\u2022\u2022\u2022\u2022",
      "login.forgot_password": "Lupa Password?",
      "login.role_badge.student": "Terdeteksi: Akun Mahasiswa Reguler",
      "login.role_badge.admin":
        "Terdeteksi: Akun Administrator (gunakan halaman admin)",
      "login.remember_me": "Ingat saya di perangkat ini",
      "login.submit_btn": "Masuk ke Laboratorium",
      "login.submit_loading": "Memverifikasi...",
      "login.submit_granted": "Akses Diberikan",
      "login.register_link_prefix": "Belum memiliki akses?",
      "login.register_link": "Daftar Akun Baru",
      "login.register_modal.title": "Buat Akun Siswa",
      "login.register_modal.desc":
        "Isi username dan kata sandi. Setelah pendaftaran, Anda akan masuk otomatis.",
      "login.register_modal.username_label": "Username",
      "login.register_modal.username_placeholder": "email@domain atau nama",
      "login.register_modal.password_label": "Kata Sandi",
      "login.register_modal.password_placeholder": "Minimal 6 karakter",
      "login.register_modal.cancel": "Batal",
      "login.register_modal.submit": "Daftar Sekarang",
      "login.password_modal.title": "Ubah Kata Sandi",
      "login.password_modal.desc":
        "Masukkan username dan kata sandi baru Anda.",
      "login.password_modal.username_label": "Username",
      "login.password_modal.username_placeholder": "Username Anda",
      "login.password_modal.new_password_label": "Kata Sandi Baru",
      "login.password_modal.new_password_placeholder": "Minimal 6 karakter",
      "login.password_modal.cancel": "Batal",
      "login.password_modal.submit": "Ubah Sandi",
      "login.notify.user_not_found":
        "Pengguna tidak ditemukan. Coba daftar terlebih dahulu.",
      "login.notify.wrong_password": "Kata sandi salah.",
      "login.notify.admin_redirect":
        "Akun admin harus masuk melalui halaman admin.",
      "login.notify.register_success":
        "Pendaftaran berhasil. Masuk otomatis...",
      "login.notify.password_changed": "Kata sandi berhasil diubah!",

      /* ===================== DASHBOARD SISWA ===================== */
      "dashboard.page_title": "Dashboard Siswa - SmartBank AI",
      "dashboard.topbar.title": "SmartBank AI",
      "dashboard.topbar.subtitle": "Virtual Laboratory Environment",
      "dashboard.topbar.balance_label": "Balance: Rp 5.000.000",
      "dashboard.topbar.xp_label": "2,450 XP",
      "dashboard.tooltip.username_label": "Username",
      "dashboard.tooltip.role_label": "Akses",
      "dashboard.tooltip.status_label": "Status",
      "dashboard.tooltip.role_value": "Mahasiswa",
      "dashboard.tooltip.status_value": "Aktif",
      "dashboard.sidebar.brand": "SmartBank AI",
      "dashboard.sidebar.subtitle": "Virtual Laboratory",
      "dashboard.sidebar.dashboard": "Dashboard",
      "dashboard.sidebar.simulasi": "Simulasi",
      "dashboard.sidebar.kompetensi": "Kompetensi",
      "dashboard.sidebar.riwayat": "Riwayat",
      "dashboard.sidebar.setelan": "Setelan",
      "dashboard.sidebar.mulai_simulasi": "Mulai Simulasi",
      "dashboard.sidebar.bantuan": "Bantuan",
      "dashboard.sidebar.keluar": "Keluar",
      "dashboard.greeting": "Selamat Datang, {name}!",
      "dashboard.badge_stt": "STT: TERVERIFIKASI",
      "dashboard.profile.desc":
        "Siap untuk sesi laboratorium hari ini? Kamu sedang berada di jalur kompetensi <b>Analis Pembiayaan</b> dengan progres 78% menuju sertifikasi virtual.",
      "dashboard.profile.role_label": "Peran Saat Ini",
      "dashboard.profile.role_value": "Customer Service",
      "dashboard.profile.points_label": "Total Poin",
      "dashboard.ai_supervisor.title": "AI Supervisor",
      "dashboard.ai_supervisor.desc":
        "{name}, tinjauan terakhir menunjukkan kamu perlu memperdalam pemahaman pada akad <b>Mudharabah</b>. Nasabah UMKM sering menanyakan bagi hasil.",
      "dashboard.ai_supervisor.feedback_btn": "Lihat Feedback Detail",
      "dashboard.feedback_detail.title": "Detail Feedback Laboratorium",
      "dashboard.feedback_detail.desc":
        "Ringkasan rekomendasi dan langkah prioritas dari AI Supervisor.",
      "dashboard.feedback_detail.close": "Tutup",
      "dashboard.feedback_detail.observasi": "Observasi Utama",
      "dashboard.feedback_detail.observasi_text":
        "Kredibilitas pengajuan nasabah UMKM perlu dilengkapi data pemasukan dan proyeksi kas yang lebih detail.",
      "dashboard.feedback_detail.rekomendasi": "Rekomendasi",
      "dashboard.feedback_detail.rekomendasi_text":
        "Fokus pada akad Mudharabah dan pembagian hasil, lalu pastikan ada dokumen rencana usaha lengkap.",
      "dashboard.feedback_detail.catatan": "Catatan",
      "dashboard.feedback_detail.catatan_text":
        "Perkuat pertanyaan terkait rencana penggunaan modal dan jadwal pelaporan usaha secara berkala.",
      "dashboard.feedback_detail.target": "Target Selanjutnya",
      "dashboard.feedback_detail.target_text":
        "Berlatih simulasi Nasabah Haji atau KPR untuk meningkatkan pemahaman produk syariah lain.",
      "dashboard.feedback_detail.admin_update": "Update Admin",
      "dashboard.feedback_detail.sync_status": "Status Sinkronisasi",
      "dashboard.feedback_detail.bell_off": "Bell nonaktif",
      "dashboard.feedback_detail.bell_on": "Bell aktif",
      "dashboard.feedback_detail.no_updates":
        "Tidak ada update terbaru. Aktifkan lonceng untuk menerima informasi admin.",
      "dashboard.feedback_detail.no_updates_bell_off":
        "Lonceng dalam keadaan redup. Aktifkan untuk menerima update dari dashboard admin.",
      "dashboard.quick_actions.title": "Akses Cepat",
      "dashboard.scenario.umkm": "Nasabah UMKM",
      "dashboard.scenario.umkm_desc":
        "Analisis usaha dan pembukaan rekening UMKM.",
      "dashboard.scenario.haji": "Nasabah Haji",
      "dashboard.scenario.haji_desc": "Pendaftaran dan verifikasi dana Haji.",
      "dashboard.scenario.kpr": "Nasabah KPR",
      "dashboard.scenario.kpr_desc": "Simulasi pembiayaan KPR syariah.",
      "dashboard.scenario.fraud": "Deteksi Fraud",
      "dashboard.scenario.fraud_desc": "Pantau anomali dan risiko transaksi.",
      "dashboard.radar.title": "Radar Kompetensi",
      "dashboard.radar.desc": "Analisis penguasaan akad syariah",
      "dashboard.radar.tag_teori": "Teori",
      "dashboard.radar.tag_praktik": "Praktik",
      "dashboard.radar.skor_global": "SKOR GLOBAL",
      "dashboard.radar.akad_murabahah": "Akad Murabahah",
      "dashboard.radar.akad_mudharabah": "Akad Mudharabah",
      "dashboard.radar.akad_musyarakah": "Akad Musyarakah",
      "dashboard.radar.kepatuhan": "Kepatuhan Syariah",
      "dashboard.scenarios.title": "Skenario Lab Tersedia",
      "dashboard.scenarios.view_all": "Lihat Semua",
      "dashboard.scenario_card.umkm_title": "Nasabah UMKM",
      "dashboard.scenario_card.umkm_desc":
        "Pak Budi ingin mencari modal usaha untuk bengkel barunya melalui Akad Mudharabah.",
      "dashboard.scenario_card.umkm_xp": "+150 XP",
      "dashboard.scenario_card.umkm_btn": "MULAI",
      "dashboard.scenario_card.haji_title": "Nasabah Haji",
      "dashboard.scenario_card.haji_desc":
        "Ibu Siti ingin membuka tabungan haji dengan setoran awal Rp 25.000.000.",
      "dashboard.scenario_card.haji_xp": "+250 XP",
      "dashboard.scenario_card.haji_btn": "MULAI",
      "dashboard.scenario_card.kpr_title": "Nasabah KPR Syariah",
      "dashboard.scenario_card.kpr_desc":
        "Simulasi pengajuan pembiayaan rumah tanpa riba menggunakan Akad Murabahah.",
      "dashboard.scenario_card.kpr_xp": "+300 XP",
      "dashboard.scenario_card.kpr_btn": "MULAI",
      "dashboard.scenario_card.fraud_title": "Deteksi Fraud Gaji",
      "dashboard.scenario_card.fraud_desc":
        "Hati-hati! Calon nasabah memberikan slip gaji yang mencurigakan. Analisis data sekarang.",
      "dashboard.scenario_card.fraud_xp": "+500 XP",
      "dashboard.scenario_card.fraud_btn": "ANALISIS",
      "dashboard.scenario_card.badge_beginner": "Beginner",
      "dashboard.scenario_card.badge_intermediate": "Intermediate",
      "dashboard.scenario_card.badge_advanced": "Advanced",
      "dashboard.bottomnav.home": "Utama",
      "dashboard.bottomnav.simulasi": "Simulasi",
      "dashboard.bottomnav.level": "Level",
      "dashboard.bottomnav.profil": "Profil",
      "dashboard.bell_label_on": "Bell aktif",
      "dashboard.bell_label_off": "Bell nonaktif",

      /* ===================== SIMULASI SISWA ===================== */
      "simulasi.page_title": "SmartBank AI - Virtual Lab Simulation",
      "simulasi.sidebar.brand": "SmartBank AI",
      "simulasi.sidebar.subtitle": "Virtual Laboratory",
      "simulasi.sidebar.dashboard": "Dashboard",
      "simulasi.sidebar.simulasi": "Simulasi",
      "simulasi.sidebar.kompetensi": "Kompetensi",
      "simulasi.sidebar.riwayat": "Riwayat",
      "simulasi.sidebar.setelan": "Setelan",
      "simulasi.sidebar.mulai": "Mulai Simulasi",
      "simulasi.sidebar.bantuan": "Bantuan",
      "simulasi.sidebar.keluar": "Keluar",
      "simulasi.topbar.scenario_label": "Scenario Active",
      "simulasi.topbar.scenario_value": "Pembukaan Rekening Tabungan",
      "simulasi.topbar.xp": "2,450 XP",
      "simulasi.topbar.balance": "Balance: Rp 5.000.000",
      "simulasi.chat.nama_nasabah": "Ibu Aminah",
      "simulasi.chat.role_nasabah": "Nasabah (Calon Pembuka Rekening)",
      "simulasi.chat.status_sabar": "Status: Sabar",
      "simulasi.chat.tone_formal": "Tone: Formal",
      "simulasi.chat.ai_message":
        "Assalamu'alaikum, selamat siang. Saya Aminah. Saya berencana ingin memindahkan tabungan saya ke bank syariah agar lebih tenang. Bisakah Anda jelaskan apa saja pilihan produk tabungan di sini yang bebas riba?",
      "simulasi.chat.instruction":
        "Sambut nasabah dengan salam dan tawarkan bantuan profesional.",
      "simulasi.chat.placeholder": "Ketik jawaban Anda di sini...",
      "simulasi.actions.sambut": "Sambut Nasabah",
      "simulasi.actions.verifikasi": "Verifikasi Dokumen",
      "simulasi.actions.pilih_akad": "Pilih Akad",
      "simulasi.supervisor.title": "AI Supervisor",
      "simulasi.supervisor.subtitle": "Compliance Engine Active",
      "simulasi.supervisor.feedback":
        "\"Jangan lupa untuk menjelaskan perbedaan antara akad <strong>Wadiah</strong> dan <strong>Mudharabah</strong>. Ibu Aminah menyebutkan ingin 'ketenangan', tekankan pada aspek transparansi dan bagi hasil.\"",
      "simulasi.supervisor.kepatuhan": "Kepatuhan: 100%",
      "simulasi.supervisor.etika": "Etika Komunikasi: 95%",
      "simulasi.data_input.title": "Data Input Nasabah",
      "simulasi.data_input.nama_label": "NAMA LENGKAP (SESUAI KTP)",
      "simulasi.data_input.nama_placeholder": "Masukkan nama nasabah",
      "simulasi.data_input.nik_label": "NIK",
      "simulasi.data_input.nik_placeholder": "16 digit",
      "simulasi.data_input.tgl_label": "TGL LAHIR",
      "simulasi.data_input.dokumen_label": "DOKUMEN PENDUKUNG",
      "simulasi.data_input.dokumen_ktp": "Foto KTP",
      "simulasi.data_input.dokumen_npwp": "Foto NPWP",
      "simulasi.data_input.produk_label": "PRODUK YANG DITAWARKAN",
      "simulasi.data_input.produk_wadiah": "Tabungan Wadiah",
      "simulasi.data_input.produk_wadiah_desc":
        "Titipan murni, tanpa bagi hasil (bonus sukarela).",
      "simulasi.data_input.produk_mudharabah": "Tabungan Mudharabah",
      "simulasi.data_input.produk_mudharabah_desc":
        "Investasi bagi hasil sesuai porsi yang disepakati.",
      "simulasi.data_input.simpan": "Simpan Data",
      "simulasi.bottomnav.home": "Home",
      "simulasi.bottomnav.simulasi": "Simulasi",
      "simulasi.bottomnav.rank": "Rank",
      "simulasi.bottomnav.history": "History",
      "simulasi.bottomnav.settings": "Settings",
      "simulasi.ai_response.waalaikum":
        "Waalaikumsalam. Ada yang bisa saya bantu?",
      "simulasi.ai_response.out_of_context":
        "Pertanyaan anda diluar konteks. Saya tidak bisa menjawab",

      /* ===================== PUSAT KOMPETENSI SISWA ===================== */
      "kompetensi.page_title": "Pusat Kompetensi | SmartBank AI",
      "kompetensi.sidebar.brand": "SmartBank AI",
      "kompetensi.sidebar.subtitle": "Virtual Laboratory",
      "kompetensi.sidebar.dashboard": "Dashboard",
      "kompetensi.sidebar.simulasi": "Simulasi",
      "kompetensi.sidebar.kompetensi": "Kompetensi",
      "kompetensi.sidebar.riwayat": "Riwayat",
      "kompetensi.sidebar.setelan": "Setelan",
      "kompetensi.sidebar.mulai": "Mulai Simulasi",
      "kompetensi.sidebar.profile_name": "Ahmad Farhan",
      "kompetensi.sidebar.profile_role": "PRO ANALYST",
      "kompetensi.topbar.title": "Pusat Kompetensi",
      "kompetensi.topbar.title_mobile": "Kompetensi",
      "kompetensi.topbar.xp": "2,450 XP",
      "kompetensi.hero.profil_label": "PROFIL KEMAMPUAN",
      "kompetensi.hero.title": "Analisis Holistik",
      "kompetensi.hero.compliance_index": "COMPLIANCE INDEX",
      "kompetensi.hero.skill_syariah": "Kepatuhan Syariah",
      "kompetensi.hero.skill_syariah_desc":
        "Kemampuan mengidentifikasi akad & larangan riba.",
      "kompetensi.hero.skill_komunikasi": "Komunikasi",
      "kompetensi.hero.skill_komunikasi_desc":
        "Efektivitas dalam melayani nasabah virtual.",
      "kompetensi.hero.skill_telitian": "Ketelitian",
      "kompetensi.hero.skill_telitian_desc":
        "Akurasi data input dan deteksi fraud.",
      "kompetensi.badge.sertifikasi_title": "Sertifikasi Akad Murabahah",
      "kompetensi.badge.sertifikasi_desc":
        "Lulus simulasi pembiayaan motor & rumah dengan skor 95%.",
      "kompetensi.badge.sertifikasi_btn": "Lihat Sertifikat",
      "kompetensi.badge.fraud_title": "Fraud Detective I",
      "kompetensi.badge.fraud_desc":
        "Mendeteksi 5 kasus identitas palsu berturut-turut.",
      "kompetensi.badge.badge_ahli": "Badge Ahli",
      "kompetensi.skill_tree.title": "Pohon Kompetensi Syariah",
      "kompetensi.skill_tree.desc":
        "Visualisasi penguasaan konsep perbankan syariah Anda.",
      "kompetensi.skill_tree.filter_all": "Filter: Semua",
      "kompetensi.skill_tree.level_intermediate": "Level: Intermediate",
      "kompetensi.skill_card.murabahah": "Murabahah",
      "kompetensi.skill_card.murabahah_desc":
        "Jual beli barang dengan penegasan harga perolehan dan keuntungan.",
      "kompetensi.skill_card.musyarakah": "Musyarakah",
      "kompetensi.skill_card.musyarakah_desc":
        "Kerja sama antara dua pihak atau lebih untuk suatu usaha tertentu.",
      "kompetensi.skill_card.mudharabah": "Mudharabah",
      "kompetensi.skill_card.mudharabah_desc":
        "Kerja sama usaha antara pemilik dana dan pengelola dengan bagi hasil.",
      "kompetensi.skill_card.wadiah": "Wadiah",
      "kompetensi.skill_card.wadiah_desc":
        "Titipan murni dari satu pihak ke pihak lain yang harus dijaga.",
      "kompetensi.skill_card.ijarah": "Ijarah",
      "kompetensi.skill_card.ijarah_desc":
        "Akad sewa menyewa atas manfaat suatu barang atau jasa.",
      "kompetensi.skill_card.aml": "AML & Compliance",
      "kompetensi.skill_card.aml_desc":
        "Identifikasi transaksi mencurigakan dan pencucian uang.",
      "kompetensi.skill_card.auditor": "Auditor Syariah",
      "kompetensi.skill_card.auditor_desc":
        "Pengawasan kepatuhan operasional terhadap prinsip syariah.",
      "kompetensi.skill_card.analyst": "Financing Analyst",
      "kompetensi.skill_card.analyst_desc":
        "Analisis kelayakan pembiayaan bagi UMKM dan perorangan.",
      "kompetensi.skill_card.status_mastered": "MASTERED",
      "kompetensi.skill_card.status_advanced": "ADVANCED",
      "kompetensi.skill_card.status_locked": "LOCKED (LV.2)",
      "kompetensi.skill_card.status_learning": "LEARNING",
      "kompetensi.learning_path.title": "Target Berikutnya: Mudharabah Expert",
      "kompetensi.learning_path.desc":
        "Selesaikan 3 skenario pembiayaan modal usaha UMKM untuk membuka sertifikasi level menengah.",
      "kompetensi.learning_path.item1": "Teori Bagi Hasil",
      "kompetensi.learning_path.item1_status": "LULUS",
      "kompetensi.learning_path.item2":
        "Simulasi Modal Usaha (AI Nasabah UMKM)",
      "kompetensi.learning_path.item2_status": "2/3 Selesai",
      "kompetensi.learning_path.materi_selesai": "Materi Selesai",
      "kompetensi.learning_path.btn": "Lanjutkan Belajar",
      "kompetensi.bottomnav.home": "Home",
      "kompetensi.bottomnav.simulasi": "Simulasi",
      "kompetensi.bottomnav.skill": "Skill",
      "kompetensi.bottomnav.riwayat": "Riwayat",
      "kompetensi.bottomnav.setelan": "Setelan",
      "kompetensi.ai_feedback.title": "AI SUPERVISOR",
      "kompetensi.ai_feedback.text":
        '"Performa kepatuhan Syariah Anda meningkat 12% minggu ini. Fokuslah pada akad <span class="text-secondary font-bold">Mudharabah</span> untuk mencapai level Analyst."',

      /* ===================== RIWAYAT SISWA ===================== */
      "riwayat.page_title": "Riwayat Simulasi | SmartBank AI",
      "riwayat.sidebar.brand": "SmartBank AI",
      "riwayat.sidebar.subtitle": "Virtual Laboratory",
      "riwayat.sidebar.dashboard": "Dashboard",
      "riwayat.sidebar.simulasi": "Simulasi",
      "riwayat.sidebar.kompetensi": "Kompetensi",
      "riwayat.sidebar.riwayat": "Riwayat",
      "riwayat.sidebar.setelan": "Setelan",
      "riwayat.sidebar.bantuan": "Bantuan",
      "riwayat.sidebar.keluar": "Keluar",
      "riwayat.topbar.title": "SmartBank AI",
      "riwayat.topbar.search_placeholder": "Cari simulasi...",
      "riwayat.topbar.xp": "2,450 XP",
      "riwayat.topbar.level": "Level 12 \u2022 Pro Auditor",
      "riwayat.page_title_main": "Riwayat Simulasi",
      "riwayat.page_desc":
        "Tinjau performa simulasi Anda, analisis umpan balik AI Supervisor, dan tingkatkan kepatuhan syariah dalam operasional bank virtual.",
      "riwayat.filter_btn": "Filter",
      "riwayat.unduh_btn": "Unduh Laporan",
      "riwayat.stat.skor_label": "SKOR RATA-RATA",
      "riwayat.stat.peringatan_label": "PERINGATAN SYARIAH",
      "riwayat.stat.fraud_label": "FRAUD TERDETEKSI",
      "riwayat.log.title": "Log Aktivitas Terbaru",
      "riwayat.log.legend_berhasil": "Berhasil",
      "riwayat.log.legend_peringatan": "Peringatan",
      "riwayat.log.legend_fraud": "Fraud",
      "riwayat.log.item1_title": "Analisis Pembiayaan UMKM",
      "riwayat.log.item1_status": "Fraud Terdeteksi",
      "riwayat.log.item1_desc":
        "Siswa gagal mengidentifikasi ketidakkonsistenan data pada slip gaji nasabah yang ternyata fiktif.",
      "riwayat.log.item1_error1":
        "Dokumen Slip Gaji tidak memiliki QR Code valid.",
      "riwayat.log.item1_error2":
        "Omzet fiktif terdeteksi pada rekening koran (Gharar).",
      "riwayat.log.item1_saran":
        "Selalu lakukan verifikasi silang (cross-check) antara rekening koran 3 bulan terakhir dengan surat keterangan penghasilan.",
      "riwayat.log.item2_title": "Setoran Tunai Nasabah",
      "riwayat.log.item2_status": "Berhasil",
      "riwayat.log.item2_desc":
        "Prosedur teller dilakukan dengan sempurna. Transparansi nominal sangat jelas.",
      "riwayat.log.item2_success1": "Validasi uang tunai sesuai nominal.",
      "riwayat.log.item2_success2":
        "Konfirmasi kepemilikan rekening dilakukan.",
      "riwayat.log.item3_title": "Akad Murabahah Kendaraan",
      "riwayat.log.item3_status": "Peringatan Syariah",
      "riwayat.log.item3_desc":
        "Terdeteksi penggunaan terminologi 'Bunga' yang tidak diperbolehkan dalam akad Murabahah.",
      "riwayat.log.item3_warning1":
        "Penyebutan margin sebagai bunga tetap (Riba).",
      "riwayat.log.item3_success1":
        "Struktur angsuran sudah sesuai perhitungan.",
      "riwayat.log.item3_saran":
        "Gunakan istilah 'Margin Keuntungan' atau 'Bagi Hasil'. Hindari penggunaan istilah bank konvensional yang merujuk pada Riba.",
      "riwayat.log.item4_title": "Buka Tabungan Haji (Wadiah)",
      "riwayat.log.item4_status": "Berhasil",
      "riwayat.log.item4_desc":
        "Pembukaan rekening sesuai SOP. Penjelasan mengenai akad Wadiah sangat transparan dan mudah dipahami nasabah.",
      "riwayat.log.item4_kepatuhan_label": "Syariah",
      "riwayat.log.item4_sop_label": "SOP",
      "riwayat.log.item4_kecepatan_label": "Kecepatan",
      "riwayat.log.item_nominal_label": "Nominal Pengajuan",
      "riwayat.log.item_setoran_label": "Setoran Masuk",
      "riwayat.log.item_nilai_akad_label": "Nilai Akad",
      "riwayat.log.item_produk_label": "Produk Haji",
      "riwayat.log.supervisor_report": "Laporan AI Supervisor Syariah",
      "riwayat.log.saran_perbaikan": "Saran Perbaikan",
      "riwayat.log.skor_kompetensi": "Skor Kompetensi",
      "riwayat.log.kepatuhan_syariah": "Kepatuhan Syariah",
      "riwayat.log.muat_lebih": "Muat Lebih Banyak Riwayat",
      "riwayat.tips.title": "Tips Kepatuhan Syariah",
      "riwayat.tips.desc":
        "Ingatlah bahwa dalam akad Murabahah, bank harus benar-benar memiliki barang sebelum dijual kepada nasabah. Ketidaktelitian pada poin ini sering memicu peringatan syariah.",
      "riwayat.tips.btn": "Buka Modul Akad Murabahah",
      "riwayat.evaluasi.title": "Evaluasi Keseluruhan",
      "riwayat.evaluasi.desc":
        "Analisis AI terhadap perkembangan kompetensi perbankan syariah Anda bulan ini.",
      "riwayat.evaluasi.komunikasi": "Komunikasi Nasabah",
      "riwayat.evaluasi.fraud": "Analisis Risiko Fraud",
      "riwayat.evaluasi.btn": "Lihat Rapor Detail",
      "riwayat.bottomnav.dash": "Dash",
      "riwayat.bottomnav.simulasi": "Simulasi",
      "riwayat.bottomnav.skill": "Skill",
      "riwayat.bottomnav.riwayat": "Riwayat",
      "riwayat.bottomnav.setelan": "Setelan",

      /* ===================== SETTING SISWA ===================== */
      "setting.page_title": "Setelan - SmartBank AI",
      "setting.sidebar.brand": "SmartBank AI",
      "setting.sidebar.subtitle": "Virtual Laboratory",
      "setting.sidebar.dashboard": "Dashboard",
      "setting.sidebar.simulasi": "Simulasi",
      "setting.sidebar.kompetensi": "Kompetensi",
      "setting.sidebar.riwayat": "Riwayat",
      "setting.sidebar.setelan": "Setelan",
      "setting.sidebar.bantuan": "Bantuan",
      "setting.sidebar.keluar": "Keluar",
      "setting.topbar.title": "Setelan Pengguna",
      "setting.topbar.xp": "2,450 XP",
      "setting.topbar.balance": "Rp 5.000.000",
      "setting.page_title_main": "Setelan Sistem",
      "setting.page_desc":
        "Konfigurasikan lingkungan simulasi dan profil akademik Anda untuk pengalaman belajar perbankan syariah yang optimal.",
      "setting.profile.title": "Profil Mahasiswa",
      "setting.profile.nama_label": "Nama Lengkap",
      "setting.profile.institusi_label": "Institusi",
      "setting.profile.institusi_value": "Universitas Ekonomi Syariah Mandiri",
      "setting.profile.peran_label": "Peran Default Simulasi",
      "setting.profile.peran_cso": "Customer Service Officer",
      "setting.profile.peran_analyst": "Financial Sharia Analyst",
      "setting.profile.peran_risk": "Credit Risk Manager",
      "setting.profile.peran_compliance": "Compliance Officer",
      "setting.ai_preferences.title": "Preferensi AI Supervisor",
      "setting.ai_preferences.desc":
        "Sesuaikan bagaimana asisten AI memberikan bimbingan selama simulasi berlangsung.",
      "setting.ai_preferences.toggle1_title": "Umpan Balik Real-time",
      "setting.ai_preferences.toggle1_desc":
        "Menerima saran instan saat melakukan input transaksi.",
      "setting.ai_preferences.toggle2_title": "Peringatan Kepatuhan Syariah",
      "setting.ai_preferences.toggle2_desc":
        "Notifikasi otomatis jika ada potensi pelanggaran akad atau prinsip syariah.",
      "setting.ai_preferences.toggle2_badge": "Penting",
      "setting.ai_preferences.toggle3_title": "Mode Bimbingan Intensif",
      "setting.ai_preferences.toggle3_desc":
        "Langkah-demi-langkah mendalam untuk skenario yang kompleks.",
      "setting.lab_config.title": "Konfigurasi Laboratorium",
      "setting.lab_config.bahasa_label": "Bahasa Sistem",
      "setting.lab_config.bahasa_id": "BAHASA INDONESIA",
      "setting.lab_config.bahasa_en": "ENGLISH",
      "setting.lab_config.kesulitan_label": "Tingkat Kesulitan",
      "setting.lab_config.kesulitan_beginner": "Beginner (Guided)",
      "setting.lab_config.kesulitan_intermediate": "Intermediate (Standard)",
      "setting.lab_config.kesulitan_professional": "Professional (Hardcore)",
      "setting.theme.dark_title": "Tema Gelap (Aktif)",
      "setting.theme.dark_desc":
        "Mode malam dioptimalkan untuk fokus jangka panjang selama riset syariah.",
      "setting.theme.light_title": "Tema Terang (Aktif)",
      "setting.theme.light_desc":
        "Mode terang untuk sesi laboratorium siang hari.",
      "setting.theme.btn_dark": "UBAH KE GELAP",
      "setting.theme.btn_light": "UBAH KE TERANG",
      "setting.security.title": "Keamanan",
      "setting.security.password_btn": "Ubah Kata Sandi",
      "setting.security.pin_btn": "PIN Simulasi Finansial",
      "setting.security.2fa": "Otentikasi 2-Faktor",
      "setting.security.2fa_desc":
        "Dilindungi menggunakan aplikasi Google Authenticator atau Email.",
      "setting.system_status.title": "STATUS SISTEM",
      "setting.system_status.lab_version": "Versi Lab",
      "setting.system_status.ai_engine": "Engine AI",
      "setting.system_status.server_status": "Status Server",
      "setting.system_status.optimal": "Optimal",
      "setting.system_status.save_btn": "Simpan Semua Perubahan",
      "setting.help.title": "Butuh Bantuan Teknis?",
      "setting.help.desc":
        "Hubungi tim administrator laboratorium melalui portal dukungan.",
      "setting.help.btn": "Kunjungi Pusat Bantuan",
      "setting.bottomnav.home": "Home",
      "setting.bottomnav.lab": "Lab",
      "setting.bottomnav.setelan": "Setelan",
      "setting.bottomnav.profil": "Profil",
    },

    en: {
      /* ===================== LOGIN PAGE ===================== */
      "login.page_title": "Login | SmartBank AI Virtual Laboratory",
      "login.brand.title": "SmartBank AI",
      "login.brand.subtitle": "VIRTUAL LABORATORY",
      "login.hero.heading":
        'Building the Future of <span class="text-primary">Sharia Banking</span> with Artificial Intelligence.',
      "login.hero.desc":
        "Advanced simulation platform to sharpen operational competence and Sharia compliance in the modern digital banking ecosystem.",
      "login.hero.trusted": "Trusted by 50+ Educational Institutions",
      "login.footer.copyright": "\u00a9 2024 SmartBank AI",
      "login.footer.privacy": "Privacy Policy",
      "login.footer.help": "Help",
      "login.mobile.brand.title": "SmartBank AI",
      "login.mobile.brand.subtitle": "VIRTUAL LABORATORY",
      "login.welcome.title": "Welcome Back",
      "login.welcome.desc": "Please sign in to continue your simulation.",
      "login.label.username": "Username",
      "login.placeholder.username": "Username or Email",
      "login.label.password": "Password",
      "login.placeholder.password":
        "\u2022\u2022\u2022\u2022\u2022\u2022\u2022\u2022",
      "login.forgot_password": "Forgot Password?",
      "login.role_badge.student": "Detected: Regular Student Account",
      "login.role_badge.admin":
        "Detected: Administrator Account (use admin page)",
      "login.remember_me": "Remember me on this device",
      "login.submit_btn": "Enter Laboratory",
      "login.submit_loading": "Verifying...",
      "login.submit_granted": "Access Granted",
      "login.register_link_prefix": "Don't have access yet?",
      "login.register_link": "Register New Account",
      "login.register_modal.title": "Create Student Account",
      "login.register_modal.desc":
        "Fill in username and password. After registration, you will be logged in automatically.",
      "login.register_modal.username_label": "Username",
      "login.register_modal.username_placeholder": "email@domain or name",
      "login.register_modal.password_label": "Password",
      "login.register_modal.password_placeholder": "Minimum 6 characters",
      "login.register_modal.cancel": "Cancel",
      "login.register_modal.submit": "Register Now",
      "login.password_modal.title": "Change Password",
      "login.password_modal.desc": "Enter your username and new password.",
      "login.password_modal.username_label": "Username",
      "login.password_modal.username_placeholder": "Your Username",
      "login.password_modal.new_password_label": "New Password",
      "login.password_modal.new_password_placeholder": "Minimum 6 characters",
      "login.password_modal.cancel": "Cancel",
      "login.password_modal.submit": "Change Password",
      "login.notify.user_not_found": "User not found. Please register first.",
      "login.notify.wrong_password": "Wrong password.",
      "login.notify.admin_redirect":
        "Admin accounts must log in through the admin page.",
      "login.notify.register_success":
        "Registration successful. Logging in automatically...",
      "login.notify.password_changed": "Password changed successfully!",

      /* ===================== DASHBOARD SISWA ===================== */
      "dashboard.page_title": "Student Dashboard - SmartBank AI",
      "dashboard.topbar.title": "SmartBank AI",
      "dashboard.topbar.subtitle": "Virtual Laboratory Environment",
      "dashboard.topbar.balance_label": "Balance: Rp 5,000,000",
      "dashboard.topbar.xp_label": "2,450 XP",
      "dashboard.tooltip.username_label": "Username",
      "dashboard.tooltip.role_label": "Access",
      "dashboard.tooltip.status_label": "Status",
      "dashboard.tooltip.role_value": "Student",
      "dashboard.tooltip.status_value": "Active",
      "dashboard.sidebar.brand": "SmartBank AI",
      "dashboard.sidebar.subtitle": "Virtual Laboratory",
      "dashboard.sidebar.dashboard": "Dashboard",
      "dashboard.sidebar.simulasi": "Simulation",
      "dashboard.sidebar.kompetensi": "Competency",
      "dashboard.sidebar.riwayat": "History",
      "dashboard.sidebar.setelan": "Settings",
      "dashboard.sidebar.mulai_simulasi": "Start Simulation",
      "dashboard.sidebar.bantuan": "Help",
      "dashboard.sidebar.keluar": "Logout",
      "dashboard.greeting": "Welcome, {name}!",
      "dashboard.badge_stt": "STT: VERIFIED",
      "dashboard.profile.desc":
        "Ready for today's lab session? You are on the <b>Financing Analyst</b> competency track with 78% progress toward virtual certification.",
      "dashboard.profile.role_label": "Current Role",
      "dashboard.profile.role_value": "Customer Service",
      "dashboard.profile.points_label": "Total Points",
      "dashboard.ai_supervisor.title": "AI Supervisor",
      "dashboard.ai_supervisor.desc":
        "{name}, your last review shows you need to deepen your understanding of <b>Mudharabah</b> contract. UMKM customers often ask about profit sharing.",
      "dashboard.ai_supervisor.feedback_btn": "View Feedback Details",
      "dashboard.feedback_detail.title": "Lab Feedback Details",
      "dashboard.feedback_detail.desc":
        "Summary of recommendations and priority actions from AI Supervisor.",
      "dashboard.feedback_detail.close": "Close",
      "dashboard.feedback_detail.observasi": "Main Observation",
      "dashboard.feedback_detail.observasi_text":
        "The credibility of UMKM customer applications needs to be supplemented with more detailed income data and cash flow projections.",
      "dashboard.feedback_detail.rekomendasi": "Recommendation",
      "dashboard.feedback_detail.rekomendasi_text":
        "Focus on Mudharabah contract and profit sharing, then ensure a complete business plan document is available.",
      "dashboard.feedback_detail.catatan": "Notes",
      "dashboard.feedback_detail.catatan_text":
        "Strengthen questions regarding capital utilization plans and periodic business reporting schedules.",
      "dashboard.feedback_detail.target": "Next Target",
      "dashboard.feedback_detail.target_text":
        "Practice Hajj or KPR customer simulations to improve understanding of other Islamic products.",
      "dashboard.feedback_detail.admin_update": "Admin Update",
      "dashboard.feedback_detail.sync_status": "Sync Status",
      "dashboard.feedback_detail.bell_off": "Bell inactive",
      "dashboard.feedback_detail.bell_on": "Bell active",
      "dashboard.feedback_detail.no_updates":
        "No latest updates. Activate the bell to receive admin information.",
      "dashboard.feedback_detail.no_updates_bell_off":
        "The bell is dimmed. Activate it to receive updates from the admin dashboard.",
      "dashboard.quick_actions.title": "Quick Access",
      "dashboard.scenario.umkm": "UMKM Customer",
      "dashboard.scenario.umkm_desc":
        "Business analysis and UMKM account opening.",
      "dashboard.scenario.haji": "Hajj Customer",
      "dashboard.scenario.haji_desc":
        "Hajj fund registration and verification.",
      "dashboard.scenario.kpr": "KPR Customer",
      "dashboard.scenario.kpr_desc": "Sharia mortgage simulation.",
      "dashboard.scenario.fraud": "Fraud Detection",
      "dashboard.scenario.fraud_desc":
        "Monitor anomalies and transaction risks.",
      "dashboard.radar.title": "Competency Radar",
      "dashboard.radar.desc": "Sharia contract mastery analysis",
      "dashboard.radar.tag_teori": "Theory",
      "dashboard.radar.tag_praktik": "Practice",
      "dashboard.radar.skor_global": "GLOBAL SCORE",
      "dashboard.radar.akad_murabahah": "Murabahah Contract",
      "dashboard.radar.akad_mudharabah": "Mudharabah Contract",
      "dashboard.radar.akad_musyarakah": "Musyarakah Contract",
      "dashboard.radar.kepatuhan": "Sharia Compliance",
      "dashboard.scenarios.title": "Available Lab Scenarios",
      "dashboard.scenarios.view_all": "View All",
      "dashboard.scenario_card.umkm_title": "UMKM Customer",
      "dashboard.scenario_card.umkm_desc":
        "Mr. Budi wants to find business capital for his new workshop through a Mudharabah contract.",
      "dashboard.scenario_card.umkm_xp": "+150 XP",
      "dashboard.scenario_card.umkm_btn": "START",
      "dashboard.scenario_card.haji_title": "Hajj Customer",
      "dashboard.scenario_card.haji_desc":
        "Mrs. Siti wants to open a Hajj savings account with an initial deposit of Rp 25,000,000.",
      "dashboard.scenario_card.haji_xp": "+250 XP",
      "dashboard.scenario_card.haji_btn": "START",
      "dashboard.scenario_card.kpr_title": "Sharia KPR Customer",
      "dashboard.scenario_card.kpr_desc":
        "Simulation of riba-free home financing using Murabahah contract.",
      "dashboard.scenario_card.kpr_xp": "+300 XP",
      "dashboard.scenario_card.kpr_btn": "START",
      "dashboard.scenario_card.fraud_title": "Salary Fraud Detection",
      "dashboard.scenario_card.fraud_desc":
        "Be careful! Prospective customer provides suspicious salary slip. Analyze data now.",
      "dashboard.scenario_card.fraud_xp": "+500 XP",
      "dashboard.scenario_card.fraud_btn": "ANALYZE",
      "dashboard.scenario_card.badge_beginner": "Beginner",
      "dashboard.scenario_card.badge_intermediate": "Intermediate",
      "dashboard.scenario_card.badge_advanced": "Advanced",
      "dashboard.bottomnav.home": "Home",
      "dashboard.bottomnav.simulasi": "Simulation",
      "dashboard.bottomnav.level": "Level",
      "dashboard.bottomnav.profil": "Profile",
      "dashboard.bell_label_on": "Bell active",
      "dashboard.bell_label_off": "Bell inactive",

      /* ===================== SIMULASI SISWA ===================== */
      "simulasi.page_title": "SmartBank AI - Virtual Lab Simulation",
      "simulasi.sidebar.brand": "SmartBank AI",
      "simulasi.sidebar.subtitle": "Virtual Laboratory",
      "simulasi.sidebar.dashboard": "Dashboard",
      "simulasi.sidebar.simulasi": "Simulation",
      "simulasi.sidebar.kompetensi": "Competency",
      "simulasi.sidebar.riwayat": "History",
      "simulasi.sidebar.setelan": "Settings",
      "simulasi.sidebar.mulai": "Start Simulation",
      "simulasi.sidebar.bantuan": "Help",
      "simulasi.sidebar.keluar": "Logout",
      "simulasi.topbar.scenario_label": "Scenario Active",
      "simulasi.topbar.scenario_value": "Savings Account Opening",
      "simulasi.topbar.xp": "2,450 XP",
      "simulasi.topbar.balance": "Balance: Rp 5,000,000",
      "simulasi.chat.nama_nasabah": "Mrs. Aminah",
      "simulasi.chat.role_nasabah": "Customer (Prospective Account Opener)",
      "simulasi.chat.status_sabar": "Status: Patient",
      "simulasi.chat.tone_formal": "Tone: Formal",
      "simulasi.chat.ai_message":
        "Assalamu'alaikum, good afternoon. I am Aminah. I plan to transfer my savings to an Islamic bank for peace of mind. Can you explain what riba-free savings product options are available here?",
      "simulasi.chat.instruction":
        "Greet the customer with a salutation and offer professional assistance.",
      "simulasi.chat.placeholder": "Type your answer here...",
      "simulasi.actions.sambut": "Greet Customer",
      "simulasi.actions.verifikasi": "Verify Documents",
      "simulasi.actions.pilih_akad": "Choose Contract",
      "simulasi.supervisor.title": "AI Supervisor",
      "simulasi.supervisor.subtitle": "Compliance Engine Active",
      "simulasi.supervisor.feedback":
        "\"Don't forget to explain the difference between <strong>Wadiah</strong> and <strong>Mudharabah</strong> contracts. Mrs. Aminah mentioned she wants 'peace of mind', emphasize transparency and profit sharing aspects.\"",
      "simulasi.supervisor.kepatuhan": "Compliance: 100%",
      "simulasi.supervisor.etika": "Communication Ethics: 95%",
      "simulasi.data_input.title": "Customer Data Input",
      "simulasi.data_input.nama_label": "FULL NAME (AS PER ID CARD)",
      "simulasi.data_input.nama_placeholder": "Enter customer name",
      "simulasi.data_input.nik_label": "NIK",
      "simulasi.data_input.nik_placeholder": "16 digits",
      "simulasi.data_input.tgl_label": "DATE OF BIRTH",
      "simulasi.data_input.dokumen_label": "SUPPORTING DOCUMENTS",
      "simulasi.data_input.dokumen_ktp": "ID Card Photo",
      "simulasi.data_input.dokumen_npwp": "NPWP Photo",
      "simulasi.data_input.produk_label": "PRODUCTS OFFERED",
      "simulasi.data_input.produk_wadiah": "Wadiah Savings",
      "simulasi.data_input.produk_wadiah_desc":
        "Pure custody, no profit sharing (voluntary bonus).",
      "simulasi.data_input.produk_mudharabah": "Mudharabah Savings",
      "simulasi.data_input.produk_mudharabah_desc":
        "Profit-sharing investment according to agreed portion.",
      "simulasi.data_input.simpan": "Save Data",
      "simulasi.bottomnav.home": "Home",
      "simulasi.bottomnav.simulasi": "Simulation",
      "simulasi.bottomnav.rank": "Rank",
      "simulasi.bottomnav.history": "History",
      "simulasi.bottomnav.settings": "Settings",
      "simulasi.ai_response.waalaikum": "Waalaikumsalam. How can I help you?",
      "simulasi.ai_response.out_of_context":
        "Your question is out of context. I cannot answer.",

      /* ===================== PUSAT KOMPETENSI SISWA ===================== */
      "kompetensi.page_title": "Competency Center | SmartBank AI",
      "kompetensi.sidebar.brand": "SmartBank AI",
      "kompetensi.sidebar.subtitle": "Virtual Laboratory",
      "kompetensi.sidebar.dashboard": "Dashboard",
      "kompetensi.sidebar.simulasi": "Simulation",
      "kompetensi.sidebar.kompetensi": "Competency",
      "kompetensi.sidebar.riwayat": "History",
      "kompetensi.sidebar.setelan": "Settings",
      "kompetensi.sidebar.mulai": "Start Simulation",
      "kompetensi.sidebar.profile_name": "Ahmad Farhan",
      "kompetensi.sidebar.profile_role": "PRO ANALYST",
      "kompetensi.topbar.title": "Competency Center",
      "kompetensi.topbar.title_mobile": "Competency",
      "kompetensi.topbar.xp": "2,450 XP",
      "kompetensi.hero.profil_label": "ABILITY PROFILE",
      "kompetensi.hero.title": "Holistic Analysis",
      "kompetensi.hero.compliance_index": "COMPLIANCE INDEX",
      "kompetensi.hero.skill_syariah": "Sharia Compliance",
      "kompetensi.hero.skill_syariah_desc":
        "Ability to identify contracts & riba prohibitions.",
      "kompetensi.hero.skill_komunikasi": "Communication",
      "kompetensi.hero.skill_komunikasi_desc":
        "Effectiveness in serving virtual customers.",
      "kompetensi.hero.skill_telitian": "Accuracy",
      "kompetensi.hero.skill_telitian_desc":
        "Data input accuracy and fraud detection.",
      "kompetensi.badge.sertifikasi_title": "Murabahah Contract Certification",
      "kompetensi.badge.sertifikasi_desc":
        "Passed motorcycle & house financing simulation with 95% score.",
      "kompetensi.badge.sertifikasi_btn": "View Certificate",
      "kompetensi.badge.fraud_title": "Fraud Detective I",
      "kompetensi.badge.fraud_desc":
        "Detected 5 consecutive fake identity cases.",
      "kompetensi.badge.badge_ahli": "Expert Badge",
      "kompetensi.skill_tree.title": "Sharia Competency Tree",
      "kompetensi.skill_tree.desc":
        "Visualization of your Sharia banking concept mastery.",
      "kompetensi.skill_tree.filter_all": "Filter: All",
      "kompetensi.skill_tree.level_intermediate": "Level: Intermediate",
      "kompetensi.skill_card.murabahah": "Murabahah",
      "kompetensi.skill_card.murabahah_desc":
        "Sale of goods with a disclosed cost and profit margin.",
      "kompetensi.skill_card.musyarakah": "Musyarakah",
      "kompetensi.skill_card.musyarakah_desc":
        "Partnership between two or more parties for a specific business.",
      "kompetensi.skill_card.mudharabah": "Mudharabah",
      "kompetensi.skill_card.mudharabah_desc":
        "Business partnership between capital owner and manager with profit sharing.",
      "kompetensi.skill_card.wadiah": "Wadiah",
      "kompetensi.skill_card.wadiah_desc":
        "Pure deposit from one party to another that must be safeguarded.",
      "kompetensi.skill_card.ijarah": "Ijarah",
      "kompetensi.skill_card.ijarah_desc":
        "Lease agreement for the benefit of a good or service.",
      "kompetensi.skill_card.aml": "AML & Compliance",
      "kompetensi.skill_card.aml_desc":
        "Identification of suspicious transactions and money laundering.",
      "kompetensi.skill_card.auditor": "Sharia Auditor",
      "kompetensi.skill_card.auditor_desc":
        "Supervision of operational compliance with Sharia principles.",
      "kompetensi.skill_card.analyst": "Financing Analyst",
      "kompetensi.skill_card.analyst_desc":
        "Feasibility analysis of financing for SMEs and individuals.",
      "kompetensi.skill_card.status_mastered": "MASTERED",
      "kompetensi.skill_card.status_advanced": "ADVANCED",
      "kompetensi.skill_card.status_locked": "LOCKED (LV.2)",
      "kompetensi.skill_card.status_learning": "LEARNING",
      "kompetensi.learning_path.title": "Next Target: Mudharabah Expert",
      "kompetensi.learning_path.desc":
        "Complete 3 SME business capital financing scenarios to unlock intermediate level certification.",
      "kompetensi.learning_path.item1": "Profit Sharing Theory",
      "kompetensi.learning_path.item1_status": "PASSED",
      "kompetensi.learning_path.item2":
        "Business Capital Simulation (AI UMKM Customer)",
      "kompetensi.learning_path.item2_status": "2/3 Completed",
      "kompetensi.learning_path.materi_selesai": "Materials Completed",
      "kompetensi.learning_path.btn": "Continue Learning",
      "kompetensi.bottomnav.home": "Home",
      "kompetensi.bottomnav.simulasi": "Simulation",
      "kompetensi.bottomnav.skill": "Skill",
      "kompetensi.bottomnav.riwayat": "History",
      "kompetensi.bottomnav.setelan": "Settings",
      "kompetensi.ai_feedback.title": "AI SUPERVISOR",
      "kompetensi.ai_feedback.text":
        '"Your Sharia compliance performance increased 12% this week. Focus on <span class="text-secondary font-bold">Mudharabah</span> contract to reach Analyst level."',

      /* ===================== RIWAYAT SISWA ===================== */
      "riwayat.page_title": "Simulation History | SmartBank AI",
      "riwayat.sidebar.brand": "SmartBank AI",
      "riwayat.sidebar.subtitle": "Virtual Laboratory",
      "riwayat.sidebar.dashboard": "Dashboard",
      "riwayat.sidebar.simulasi": "Simulation",
      "riwayat.sidebar.kompetensi": "Competency",
      "riwayat.sidebar.riwayat": "History",
      "riwayat.sidebar.setelan": "Settings",
      "riwayat.sidebar.bantuan": "Help",
      "riwayat.sidebar.keluar": "Logout",
      "riwayat.topbar.title": "SmartBank AI",
      "riwayat.topbar.search_placeholder": "Search simulation...",
      "riwayat.topbar.xp": "2,450 XP",
      "riwayat.topbar.level": "Level 12 \u2022 Pro Auditor",
      "riwayat.page_title_main": "Simulation History",
      "riwayat.page_desc":
        "Review your simulation performance, analyze AI Supervisor feedback, and improve Sharia compliance in virtual banking operations.",
      "riwayat.filter_btn": "Filter",
      "riwayat.unduh_btn": "Download Report",
      "riwayat.stat.skor_label": "AVERAGE SCORE",
      "riwayat.stat.peringatan_label": "SHARIA WARNINGS",
      "riwayat.stat.fraud_label": "FRAUD DETECTED",
      "riwayat.log.title": "Recent Activity Log",
      "riwayat.log.legend_berhasil": "Success",
      "riwayat.log.legend_peringatan": "Warning",
      "riwayat.log.legend_fraud": "Fraud",
      "riwayat.log.item1_title": "UMKM Financing Analysis",
      "riwayat.log.item1_status": "Fraud Detected",
      "riwayat.log.item1_desc":
        "Student failed to identify data inconsistencies in the customer's salary slip which turned out to be fictitious.",
      "riwayat.log.item1_error1": "Salary slip document has no valid QR Code.",
      "riwayat.log.item1_error2":
        "Fictitious turnover detected in bank statement (Gharar).",
      "riwayat.log.item1_saran":
        "Always perform cross-verification between the last 3 months bank statements and income certificate.",
      "riwayat.log.item2_title": "Customer Cash Deposit",
      "riwayat.log.item2_status": "Success",
      "riwayat.log.item2_desc":
        "Teller procedure performed perfectly. Nominal transparency was very clear.",
      "riwayat.log.item2_success1": "Cash validation matches the amount.",
      "riwayat.log.item2_success2": "Account ownership confirmation performed.",
      "riwayat.log.item3_title": "Vehicle Murabahah Contract",
      "riwayat.log.item3_status": "Sharia Warning",
      "riwayat.log.item3_desc":
        "Detected use of term 'Interest' which is not permitted in Murabahah contract.",
      "riwayat.log.item3_warning1":
        "Mentioning margin as fixed interest (Riba).",
      "riwayat.log.item3_success1":
        "Installment structure is already according to calculation.",
      "riwayat.log.item3_saran":
        "Use the term 'Profit Margin' or 'Profit Sharing'. Avoid using conventional bank terminology that refers to Riba.",
      "riwayat.log.item4_title": "Open Hajj Savings (Wadiah)",
      "riwayat.log.item4_status": "Success",
      "riwayat.log.item4_desc":
        "Account opening follows SOP. Explanation of the Wadiah contract was very transparent and easy for the customer to understand.",
      "riwayat.log.item4_kepatuhan_label": "Sharia",
      "riwayat.log.item4_sop_label": "SOP",
      "riwayat.log.item4_kecepatan_label": "Speed",
      "riwayat.log.item_nominal_label": "Submission Amount",
      "riwayat.log.item_setoran_label": "Deposit In",
      "riwayat.log.item_nilai_akad_label": "Contract Value",
      "riwayat.log.item_produk_label": "Hajj Product",
      "riwayat.log.supervisor_report": "AI Supervisor Sharia Report",
      "riwayat.log.saran_perbaikan": "Improvement Suggestions",
      "riwayat.log.skor_kompetensi": "Competency Score",
      "riwayat.log.kepatuhan_syariah": "Sharia Compliance",
      "riwayat.log.muat_lebih": "Load More History",
      "riwayat.tips.title": "Sharia Compliance Tips",
      "riwayat.tips.desc":
        "Remember that in a Murabahah contract, the bank must actually own the goods before selling them to the customer. Inaccuracy on this point often triggers Sharia warnings.",
      "riwayat.tips.btn": "Open Murabahah Contract Module",
      "riwayat.evaluasi.title": "Overall Evaluation",
      "riwayat.evaluasi.desc":
        "AI analysis of your Sharia banking competency development this month.",
      "riwayat.evaluasi.komunikasi": "Customer Communication",
      "riwayat.evaluasi.fraud": "Fraud Risk Analysis",
      "riwayat.evaluasi.btn": "View Detailed Report",
      "riwayat.bottomnav.dash": "Dash",
      "riwayat.bottomnav.simulasi": "Simulation",
      "riwayat.bottomnav.skill": "Skill",
      "riwayat.bottomnav.riwayat": "History",
      "riwayat.bottomnav.setelan": "Settings",

      /* ===================== SETTING SISWA ===================== */
      "setting.page_title": "Settings - SmartBank AI",
      "setting.sidebar.brand": "SmartBank AI",
      "setting.sidebar.subtitle": "Virtual Laboratory",
      "setting.sidebar.dashboard": "Dashboard",
      "setting.sidebar.simulasi": "Simulation",
      "setting.sidebar.kompetensi": "Competency",
      "setting.sidebar.riwayat": "History",
      "setting.sidebar.setelan": "Settings",
      "setting.sidebar.bantuan": "Help",
      "setting.sidebar.keluar": "Logout",
      "setting.topbar.title": "User Settings",
      "setting.topbar.xp": "2,450 XP",
      "setting.topbar.balance": "Rp 5,000,000",
      "setting.page_title_main": "System Settings",
      "setting.page_desc":
        "Configure the simulation environment and your academic profile for an optimal Sharia banking learning experience.",
      "setting.profile.title": "Student Profile",
      "setting.profile.nama_label": "Full Name",
      "setting.profile.institusi_label": "Institution",
      "setting.profile.institusi_value": "Mandiri Sharia Economics University",
      "setting.profile.peran_label": "Default Simulation Role",
      "setting.profile.peran_cso": "Customer Service Officer",
      "setting.profile.peran_analyst": "Financial Sharia Analyst",
      "setting.profile.peran_risk": "Credit Risk Manager",
      "setting.profile.peran_compliance": "Compliance Officer",
      "setting.ai_preferences.title": "AI Supervisor Preferences",
      "setting.ai_preferences.desc":
        "Customize how the AI assistant provides guidance during simulations.",
      "setting.ai_preferences.toggle1_title": "Real-time Feedback",
      "setting.ai_preferences.toggle1_desc":
        "Receive instant suggestions when performing transaction input.",
      "setting.ai_preferences.toggle2_title": "Sharia Compliance Alerts",
      "setting.ai_preferences.toggle2_desc":
        "Automatic notifications if there are potential violations of contract or Sharia principles.",
      "setting.ai_preferences.toggle2_badge": "Important",
      "setting.ai_preferences.toggle3_title": "Intensive Guidance Mode",
      "setting.ai_preferences.toggle3_desc":
        "In-depth step-by-step guidance for complex scenarios.",
      "setting.lab_config.title": "Lab Configuration",
      "setting.lab_config.bahasa_label": "System Language",
      "setting.lab_config.bahasa_id": "BAHASA INDONESIA",
      "setting.lab_config.bahasa_en": "ENGLISH",
      "setting.lab_config.kesulitan_label": "Difficulty Level",
      "setting.lab_config.kesulitan_beginner": "Beginner (Guided)",
      "setting.lab_config.kesulitan_intermediate": "Intermediate (Standard)",
      "setting.lab_config.kesulitan_professional": "Professional (Hardcore)",
      "setting.theme.dark_title": "Dark Theme (Active)",
      "setting.theme.dark_desc":
        "Night mode optimized for long-term focus during Sharia research.",
      "setting.theme.light_title": "Light Theme (Active)",
      "setting.theme.light_desc": "Light mode for daytime lab sessions.",
      "setting.theme.btn_dark": "SWITCH TO DARK",
      "setting.theme.btn_light": "SWITCH TO LIGHT",
      "setting.security.title": "Security",
      "setting.security.password_btn": "Change Password",
      "setting.security.pin_btn": "Financial Simulation PIN",
      "setting.security.2fa": "2-Factor Authentication",
      "setting.security.2fa_desc":
        "Protected using Google Authenticator app or Email.",
      "setting.system_status.title": "SYSTEM STATUS",
      "setting.system_status.lab_version": "Lab Version",
      "setting.system_status.ai_engine": "AI Engine",
      "setting.system_status.server_status": "Server Status",
      "setting.system_status.optimal": "Optimal",
      "setting.system_status.save_btn": "Save All Changes",
      "setting.help.title": "Need Technical Help?",
      "setting.help.desc":
        "Contact the laboratory administrator team through the support portal.",
      "setting.help.btn": "Visit Help Center",
      "setting.bottomnav.home": "Home",
      "setting.bottomnav.lab": "Lab",
      "setting.bottomnav.setelan": "Settings",
      "setting.bottomnav.profil": "Profile",
    },
  };

  function getCurrentLang() {
    return localStorage.getItem(STORAGE_KEY) || DEFAULT_LANG;
  }

  function t(key, fallback) {
    var lang = getCurrentLang();
    var dict = translations[lang] || translations[DEFAULT_LANG];
    return dict && dict.hasOwnProperty(key) ? dict[key] : fallback;
  }

  function applyTranslation(root) {
    root = root || document;
    var elements = root.querySelectorAll("[data-i18n]");
    var lang = getCurrentLang();
    var dict = translations[lang] || translations[DEFAULT_LANG];

    elements.forEach(function (el) {
      var key = el.getAttribute("data-i18n");
      if (!key) return;
      var attr = el.getAttribute("data-i18n-attr");
      if (!dict || !dict.hasOwnProperty(key)) return;
      var translated = dict[key];

      if (attr === "placeholder") {
        el.setAttribute("placeholder", translated);
      } else if (attr === "title") {
        el.setAttribute("title", translated);
      } else if (attr === "value") {
        el.value = translated;
      } else if (attr === "html") {
        el.innerHTML = translated;
      } else {
        el.innerHTML = translated;
      }
    });

    var titleEl = root.querySelector("title");
    if (titleEl) {
      var titleKey = "page_title";
      if (titleEl.getAttribute("data-i18n")) {
        titleKey = titleEl.getAttribute("data-i18n");
      }
      if (dict && dict.hasOwnProperty(titleKey)) {
        document.title = dict[titleKey];
      }
    }
  }

  function formatString(str, params) {
    if (!params) return str;
    for (var key in params) {
      if (params.hasOwnProperty(key)) {
        str = str.replace(new RegExp("\\{" + key + "\\}", "g"), params[key]);
      }
    }
    return str;
  }

  function setLanguage(lang) {
    localStorage.setItem(STORAGE_KEY, lang);
    if (document.documentElement) {
      document.documentElement.lang = lang;
    }
    applyTranslation();
    window.dispatchEvent(
      new CustomEvent("languagechange", { detail: { language: lang } }),
    );
  }

  function getCurrentTheme() {
    return localStorage.getItem("appTheme") || "dark";
  }

  function applyTheme() {
    var theme = getCurrentTheme();
    var html = document.documentElement;
    if (!html) return;
    if (theme === "light") {
      html.classList.remove("dark");
    } else {
      html.classList.add("dark");
    }
  }

  function setTheme(theme) {
    localStorage.setItem("appTheme", theme);
    applyTheme();
    window.dispatchEvent(
      new CustomEvent("themechange", { detail: { theme: theme } }),
    );
  }

  function init() {
    var lang = getCurrentLang();
    if (document.documentElement) {
      document.documentElement.lang = lang;
    }
    applyTheme();
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", function () {
        applyTranslation();
      });
    } else {
      applyTranslation();
    }
  }

  window.appI18n = {
    t: t,
    applyTranslation: applyTranslation,
    setLanguage: setLanguage,
    init: init,
    getCurrentLang: getCurrentLang,
    getCurrentTheme: getCurrentTheme,
    applyTheme: applyTheme,
    setTheme: setTheme,
    formatString: formatString,
    translations: translations,
  };

  init();
})();
