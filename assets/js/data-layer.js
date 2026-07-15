// LIDM Shared Data Layer — menghubungkan Simulasi, Kompetensi, Riwayat, Dashboard
(function () {
  var DL = (window.LIDM = window.LIDM || {});

  // ── CONSTANTS ────────────────────────────────────────────
  var KEYS = {
    PROFILE: "studentProfile",
    RADAR: "studentRadar",
    FEEDBACK: "studentFeedback",
    SKILL_TREE: "lidm_skill_tree",
    HERO: "lidm_hero_stats",
    CERTS: "lidm_certificates",
    LEVELS: "lidm_level_data",
    SCORES: "unlockedScores",
    HISTORY: "lidm_chat_history",
    RIWAYAT: "lidm_simulasi_riwayat",
    XP: "lidm_xp",
    LEVEL: "lidm_level",
    SKOR: "lidm_skor_rata",
    PERINGATAN: "lidm_peringatan_syariah",
    FRAUD_TOTAL: "lidm_fraud_terdeteksi",
    SIMULASI_COUNT: "lidm_simulasi_count",
    CURRENT_SCENARIO: "lidm_scenario_context",
    // ── MULTI-ROLE KEYS ────────────────────────────────────
    CURRENT_ROLE: "lidm_current_role",
    CURRENT_SCENARIO_DATA: "lidm_current_scenario",
    CS_VERIF_PROGRESS: "lidm_cs_verif_progress",
    TELLER_VALIDASI: "lidm_teller_validasi",
    AO_ANALISIS_5C: "lidm_ao_analisis_5c",
    AO_DOKUMEN_VERIF: "lidm_ao_dokumen_verif",
    AO_KEPUTUSAN: "lidm_ao_keputusan",
  };

  // ── DEFAULTS ────────────────────────────────────────────
  var DEFAULT_PROFILE = {
    name: "Siswa",
    role: "Customer Service",
    level: 1,
    points: "0",
    institution: "Universitas Ekonomi Syariah Mandiri",
  };

  var DEFAULT_RADAR = {
    murabahah: 0,
    mudharabah: 0,
    musyarakah: 0,
    kepatuhan: 0,
    global: 0,
  };

  var DEFAULT_SKILLS = [
    {
      id: "skill_1",
      title: "Murabahah",
      description:
        "Transaksi jual beli dengan margin keuntungan yang disepakati.",
      icon: "handshake",
      color: "primary",
      status: "Belum",
      filledDots: 0,
      locked: false,
    },
    {
      id: "skill_2",
      title: "Musyarakah",
      description: "Kerja sama antara bank dan nasabah dengan modal bersama.",
      icon: "groups",
      color: "primary",
      status: "Belum",
      filledDots: 0,
      locked: false,
    },
    {
      id: "skill_3",
      title: "Mudharabah",
      description: "Kerja sama usaha antara pemilik dana dan pengelola dana.",
      icon: "trending_up",
      color: "secondary",
      status: "Belum",
      filledDots: 0,
      locked: false,
    },
    {
      id: "skill_4",
      title: "Wadiah",
      description:
        "Akad penitipan barang atau dana yang harus dijaga dan dikembalikan.",
      icon: "account_balance_wallet",
      color: "primary",
      status: "Belum",
      filledDots: 0,
      locked: false,
    },
    {
      id: "skill_5",
      title: "Ijarah",
      description: "Akad pemindahan hak guna atas barang atau jasa.",
      icon: "contract",
      color: "secondary",
      status: "Belum",
      filledDots: 0,
      locked: false,
    },
    {
      id: "skill_6",
      title: "AML & Compliance",
      description: "Pencegahan pencucian uang dan kepatuhan regulasi.",
      icon: "gavel",
      color: "warning-amber",
      status: "Belum",
      filledDots: 0,
      locked: false,
    },
    {
      id: "skill_7",
      title: "Auditor Syariah",
      description: "Pemeriksaan kepatuhan syariah dalam operasional perbankan.",
      icon: "fact_check",
      color: "primary",
      status: "Belum",
      filledDots: 0,
      locked: false,
    },
    {
      id: "skill_8",
      title: "Financing Analyst",
      description: "Analisis kelayakan pembiayaan dan risiko kredit.",
      icon: "query_stats",
      color: "secondary",
      status: "Belum",
      filledDots: 0,
      locked: false,
    },
  ];

  var DEFAULT_HERO = {
    complianceIndex: 0,
    skills: [
      {
        name: "Kepatuhan Syariah",
        score: 0,
        color: "primary",
        description: "Kemampuan mengidentifikasi akad & larangan riba.",
      },
      {
        name: "Komunikasi",
        score: 0,
        color: "secondary",
        description: "Efektivitas dalam melayani nasabah virtual.",
      },
      {
        name: "Ketelitian",
        score: 0,
        color: "tertiary",
        description: "Akurasi data input dan deteksi fraud.",
      },
    ],
  };

  var DEFAULT_SCORES = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };

  // ── STORAGE HELPERS ──────────────────────────────────────
  function get(key, fallback) {
    try {
      var raw = localStorage.getItem(key);
      if (raw) return JSON.parse(raw);
    } catch (e) {}
    return fallback ? JSON.parse(JSON.stringify(fallback)) : null;
  }

  function set(key, data) {
    localStorage.setItem(key, JSON.stringify(data));
  }

  // ── XP & LEVEL ──────────────────────────────────────────
  function addXP(amount) {
    var total = parseInt(localStorage.getItem(KEYS.XP) || "0", 10);
    total += amount;
    var level = Math.floor(total / 500) + 1;
    localStorage.setItem(KEYS.XP, String(total));
    localStorage.setItem(KEYS.LEVEL, String(level));
    syncStudentProfile(total, level);
    return { xp: total, level: level };
  }

  // ── SYNC studentProfile with LIDM data layer ──────────────
  // Ensures studentProfile.points always matches lidm_xp
  function syncStudentProfile(xp, level) {
    try {
      var sp = JSON.parse(localStorage.getItem("studentProfile") || "{}");
      sp.points = String(xp !== undefined ? xp : getXP());
      sp.level = level !== undefined ? level : getLevel();
      localStorage.setItem("studentProfile", JSON.stringify(sp));
    } catch (e) {}
  }

  function getXP() {
    return parseInt(localStorage.getItem(KEYS.XP) || "0", 10);
  }
  function getLevel() {
    return parseInt(localStorage.getItem(KEYS.LEVEL) || "1", 10);
  }

  // ── SKILL TREE ──────────────────────────────────────────
  function addSkillXP(skillId, amount) {
    var skills = get(KEYS.SKILL_TREE, DEFAULT_SKILLS);
    var found = false;
    for (var i = 0; i < skills.length; i++) {
      if (skills[i].id === skillId) {
        skills[i].filledDots = Math.min(
          4,
          (skills[i].filledDots || 0) + amount,
        );
        if (skills[i].filledDots >= 3) skills[i].status = "Mahir";
        else if (skills[i].filledDots >= 1) skills[i].status = "Berjalan";
        found = true;
        break;
      }
    }
    if (!found) return;
    set(KEYS.SKILL_TREE, skills);
    // Update hero stats compliance index
    updateComplianceIndex();
  }

  function getSkillAccumulated() {
    var skills = get(KEYS.SKILL_TREE, DEFAULT_SKILLS);
    var total = 0;
    for (var i = 0; i < skills.length; i++) total += skills[i].filledDots || 0;
    return total;
  }

  function updateComplianceIndex() {
    var hero = get(KEYS.HERO, DEFAULT_HERO);
    var skills = get(KEYS.SKILL_TREE, DEFAULT_SKILLS);
    var totalDots = 0;
    for (var i = 0; i < skills.length; i++)
      totalDots += skills[i].filledDots || 0;
    var maxDots = skills.length * 4;
    hero.complianceIndex = Math.round((totalDots / maxDots) * 100);
    // Update sub-skills
    var scores = get(KEYS.SCORES, DEFAULT_SCORES);
    if (hero.skills && hero.skills.length >= 3) {
      hero.skills[0].score = scores["1"] || 0; // Kepatuhan
      hero.skills[1].score = scores["2"] || 0; // Komunikasi
      hero.skills[2].score = scores["3"] || 0; // Ketelitian
    }
    set(KEYS.HERO, hero);
    return hero;
  }

  // ── SCORES (LEVEL QUIZ) ────────────────────────────────
  function saveQuizScore(levelId, score) {
    var scores = get(KEYS.SCORES, DEFAULT_SCORES);
    scores[String(levelId)] = Math.max(scores[String(levelId)] || 0, score);
    set(KEYS.SCORES, scores);
    updateComplianceIndex();
  }

  function getQuizScores() {
    return get(KEYS.SCORES, DEFAULT_SCORES);
  }

  // ── RADAR ───────────────────────────────────────────────
  function updateRadarFromScores() {
    var scores = get(KEYS.SCORES, DEFAULT_SCORES);
    var radar = get(KEYS.RADAR, DEFAULT_RADAR);
    radar.murabahah = scores["2"] || 0; // Murabahah = level 2
    radar.mudharabah = scores["1"] || 0; // Mudharabah = level 1
    radar.musyarakah = scores["3"] || 0; // Musyarakah = level 3
    radar.kepatuhan = scores["4"] || 0; // Wadiah = level 4
    var vals = [
      radar.murabahah,
      radar.mudharabah,
      radar.musyarakah,
      radar.kepatuhan,
    ];
    var sum = 0,
      count = 0;
    for (var i = 0; i < vals.length; i++) {
      if (vals[i]) {
        sum += vals[i];
        count++;
      }
    }
    radar.global = count ? Math.round(sum / count) : 0;
    set(KEYS.RADAR, radar);
    return radar;
  }

  // ── RADAR POLYGON (for dynamic SVG) ──────────────────────
  // Returns SVG path "d" attribute for a radar chart polygon
  // values: array of 4 numbers (0-100), cx/cy: center, radius: max radius
  function generateRadarPolygonPoints(values, cx, cy, radius) {
    cx = cx || 100;
    cy = cy || 100;
    radius = radius || 80;
    values = values || [0, 0, 0, 0];
    var points = [];
    var axes = values.length;
    for (var i = 0; i < axes; i++) {
      var val = Math.min(100, Math.max(0, values[i] || 0)) / 100;
      var angle = (((i * 360) / axes - 90) * Math.PI) / 180;
      var r = radius * val;
      var x = cx + r * Math.cos(angle);
      var y = cy + r * Math.sin(angle);
      points.push(x.toFixed(1) + " " + y.toFixed(1));
    }
    return "M" + points.join(" L") + " Z";
  }

  // ── RIWAYAT (simulasi log) ─────────────────────────────
  function addRiwayat(entry) {
    var riwayat = get(KEYS.RIWAYAT, []);
    entry.id =
      "riw_" + Date.now() + "_" + Math.random().toString(36).slice(2, 6);
    entry.tanggal = entry.tanggal || new Date().toISOString();
    riwayat.unshift(entry);
    set(KEYS.RIWAYAT, riwayat);
    // Update stats
    var count =
      parseInt(localStorage.getItem(KEYS.SIMULASI_COUNT) || "0", 10) + 1;
    localStorage.setItem(KEYS.SIMULASI_COUNT, String(count));
    // Update skor rata-rata
    var totalSkor = 0;
    for (var i = 0; i < riwayat.length; i++) totalSkor += riwayat[i].skor || 0;
    var avg = riwayat.length ? Math.round(totalSkor / riwayat.length) : 0;
    localStorage.setItem(KEYS.SKOR, String(avg));
    return entry;
  }

  function getRiwayat() {
    return get(KEYS.RIWAYAT, []);
  }

  // ── EVALUASI SIMULASI ───────────────────────────────────
  // Semua skor dihitung dari analisis chat dan aktivitas nyata siswa.
  // TIDAK ADA Math.random() — setiap angka bersumber dari data.
  function evaluateSimulasi(scenario, chatMessages, duration) {
    var msgCount = chatMessages ? chatMessages.length : 0;
    var chatText = "";
    for (var ci = 0; ci < (chatMessages || []).length; ci++) {
      if (chatMessages[ci].from === "student")
        chatText += " " + (chatMessages[ci].text || "");
    }
    chatText = chatText.toLowerCase();

    // ── KOMUNIKASI (30%) ─────────────────────────────────
    // Dinilai dari: salam, empati, bahasa, penutupan
    var nilaiKomunikasi = 0;
    var adaSalam = /assalamu|salam|selamat (pagi|siang|sore)/i.test(chatText);
    var adaEmpati =
      /maaf|mohon|tolong|terima kasih|baik|paham|mengerti|saya bantu|silakan/i.test(
        chatText,
      );
    var adaPenutupan =
      /terima kasih|semoga|silahkan|lanjutkan|siap|baik|nanti saya/i.test(
        chatText,
      );
    var kataSopan = /ibu|bapak|pak|bu|mas|mbak|saudara|anda/i.test(chatText);

    if (adaSalam) nilaiKomunikasi += 25;
    if (adaEmpati) nilaiKomunikasi += 25;
    if (kataSopan) nilaiKomunikasi += 25;
    if (adaPenutupan) nilaiKomunikasi += 15;
    // Bonus untuk percakapan yang cukup panjang (>3 pesan CS)
    if (msgCount >= 6) nilaiKomunikasi += 10;
    var komunikasi = Math.min(100, nilaiKomunikasi || 20);
    // Minimal 20 jika ada chat, 0 jika tidak ada

    // ── KEPATUHAN (40%) ──────────────────────────────────
    // Dinilai dari: verifikasi identitas, KYC, SOP, produk syariah
    var nilaiKepatuhan = 0;
    var adaVerifNama = /nama (anda|ibu|bapak|nasabah|kamu)|siapa nama/i.test(
      chatText,
    );
    var adaVerifNik = /\bnik\b|16 digit|nomor (induk|ktp|identitas)/i.test(
      chatText,
    );
    var adaVerifTgl = /tanggal lahir|tgl lahir/i.test(chatText);
    var adaDokumen = /ktp|foto ktp|dokumen|identitas|npwp/i.test(chatText);
    var adaProdukSyariah =
      /wadiah|mudharabah|murabahah|musyarakah|ijarah|akad/i.test(chatText);
    var adaAkad = /akad|bagi hasil|titipan|jual beli|sewa/i.test(chatText);
    var adaSalamIslami = /assalamu|bismillah|alhamdulillah/i.test(chatText);

    if (adaVerifNama) nilaiKepatuhan += 15;
    if (adaVerifNik) nilaiKepatuhan += 15;
    if (adaVerifTgl) nilaiKepatuhan += 10;
    if (adaDokumen) nilaiKepatuhan += 15;
    if (adaProdukSyariah) nilaiKepatuhan += 15;
    if (adaAkad) nilaiKepatuhan += 15;
    if (adaSalamIslami) nilaiKepatuhan += 10;
    // Bonus untuk fraud scenario — deteksi dini
    if (
      scenario === "fraud" &&
      /lapor|blokir|beku|transaksi mencurigakan/i.test(chatText)
    )
      nilaiKepatuhan += 15;
    var kepatuhan = Math.min(100, nilaiKepatuhan || 20);

    // ── KETELITIAN (30%) ─────────────────────────────────
    // Dinilai dari: data nasabah, dokumen, produk, akad
    var nilaiTeliti = 0;
    // Cek apakah data sudah diisi di form
    try {
      var dataNasabah = JSON.parse(
        localStorage.getItem("simulasiDataNasabah") || "{}",
      );
      if (dataNasabah.nama) nilaiTeliti += 15;
      if (dataNasabah.nik && dataNasabah.nik.length >= 16) nilaiTeliti += 15;
      if (dataNasabah.tglLahir) nilaiTeliti += 10;
      if (dataNasabah.fotoKtp) nilaiTeliti += 10;
      if (dataNasabah.fotoNpwp) nilaiTeliti += 10;
      if (dataNasabah.produk) nilaiTeliti += 15;
    } catch (e) {}
    // Cek apakah produk dipilih (radio button)
    var produkTerpilih = /produk (ter)?simpan/;
    // Bonus untuk kecocokan produk dengan skenario
    if (scenario === "umkm" && /pembiayaan|modal|usaha/i.test(chatText))
      nilaiTeliti += 10;
    if (scenario === "haji" && /haji|umrah/i.test(chatText)) nilaiTeliti += 10;
    if (scenario === "kpr" && /kpr|rumah|properti/i.test(chatText))
      nilaiTeliti += 10;
    var ketelitian = Math.min(100, nilaiTeliti || 20);

    // ── FRAUD SCORE (khusus fraud scenario) ──────────────
    var fraudScore = 0;
    if (scenario === "fraud") {
      if (/lapor|transaksi mencurigakan|blokir/i.test(chatText))
        fraudScore += 30;
      if (/nomor rekening|data (diri|nasabah)/i.test(chatText))
        fraudScore += 25;
      if (/blokir|bekukan|stop|hentikan/i.test(chatText)) fraudScore += 25;
      if (/laporan (polisi|resmi)|tindak lanjut/i.test(chatText))
        fraudScore += 20;
      fraudScore = Math.min(100, fraudScore || 20);
    }

    // ── SKOR AKHIR (bobot: Komunikasi 30% + Kepatuhan 40% + Ketelitian 30%)
    var skor = Math.round(
      komunikasi * 0.3 + kepatuhan * 0.4 + ketelitian * 0.3,
    );
    skor = Math.min(100, Math.max(10, skor));

    // ── XP ────────────────────────────────────────────────
    var xpGained = 30 + Math.floor(skor / 5) * 8;
    var xpResult = addXP(xpGained);

    // Sync studentProfile done inside addXP() — no need to duplicate

    // ── UPDATE SCORES ─────────────────────────────────────
    var scores = get(KEYS.SCORES, DEFAULT_SCORES);
    scores["1"] = Math.max(scores["1"] || 0, kepatuhan);
    scores["2"] = Math.max(scores["2"] || 0, komunikasi);
    scores["3"] = Math.max(scores["3"] || 0, ketelitian);
    scores["4"] = Math.max(scores["4"] || 0, skor);
    if (scenario === "fraud")
      scores["5"] = Math.max(scores["5"] || 0, fraudScore);
    set(KEYS.SCORES, scores);

    updateRadarFromScores();

    // ── UPDATE SKILL TREE ─────────────────────────────────
    // Hubungkan scenario dengan skill yang relevan
    var skillMap = {
      umkm: "skill_1",
      haji: "skill_4",
      kpr: "skill_2",
      fraud: "skill_6",
    };
    var targetSkill = skillMap[scenario] || "skill_3";
    // Beri XP skill berdasarkan skor
    var skillPoints = skor >= 80 ? 2 : skor >= 50 ? 1 : 0;
    if (skillPoints > 0) addSkillXP(targetSkill, skillPoints);

    // Tambah XP ke skill terkait komunikasi/kepatuhan juga
    // score['1'] = kepatuhan → skill_6 (AML & Compliance)
    // score['2'] = komunikasi → skill_7 (Auditor Syariah)
    if (kepatuhan >= 60) addSkillXP("skill_6", 1);
    if (komunikasi >= 60) addSkillXP("skill_7", 1);
    if (ketelitian >= 60) addSkillXP("skill_8", 1);

    updateComplianceIndex();

    // ── FEEDBACK ──────────────────────────────────────────
    var feedbackParts = [];
    if (komunikasi < 50)
      feedbackParts.push(
        "Tingkatkan komunikasi: gunakan salam Islami, bahasa sopan, dan empati.",
      );
    if (kepatuhan < 50)
      feedbackParts.push(
        "Perhatikan SOP: verifikasi identitas nasabah (nama, NIK, dokumen) dan jelaskan akad syariah.",
      );
    if (ketelitian < 50)
      feedbackParts.push(
        "Tingkatkan ketelitian: catat data nasabah dengan benar dan pilih produk yang sesuai.",
      );
    if (skor >= 80)
      feedbackParts.push("Prosedur dilakukan dengan sangat baik!");
    else if (skor >= 60)
      feedbackParts.push(
        "Prosedur cukup baik, beberapa aspek bisa ditingkatkan.",
      );
    var feedback =
      feedbackParts.length > 0
        ? feedbackParts.join(" ")
        : "Prosedur dilakukan dengan baik.";

    // ── RIWAYAT ───────────────────────────────────────────
    addRiwayat({
      scenario: scenario,
      skor: skor,
      kepatuhan: kepatuhan,
      komunikasi: komunikasi,
      ketelitian: ketelitian,
      fraudScore: fraudScore,
      xp: xpGained,
      level: xpResult.level,
      durasi: duration || 0,
      chatCount: msgCount,
      status: skor >= 70 ? "Berhasil" : "Perlu Perbaikan",
      feedback: feedback,
      detail: {
        adaSalam: !!adaSalam,
        verifNama: !!adaVerifNama,
        verifNik: !!adaVerifNik,
        verifTgl: !!adaVerifTgl,
        dokumen: !!adaDokumen,
        produk: !!adaProdukSyariah,
      },
    });

    return {
      skor: skor,
      kepatuhan: kepatuhan,
      komunikasi: komunikasi,
      ketelitian: ketelitian,
      xp: xpGained,
      level: xpResult.level,
      totalXp: xpResult.xp,
      feedback: feedback,
      detail: {
        adaSalam: !!adaSalam,
        verifNama: !!adaVerifNama,
        verifNik: !!adaVerifNik,
        verifTgl: !!adaVerifTgl,
        dokumen: !!adaDokumen,
        produk: !!adaProdukSyariah,
      },
    };
  }

  // ── SCENARIO MAPPING ───────────────────────────────────
  function getScenarioSkill(scenarioId) {
    var map = {
      umkm: "skill_1",
      haji: "skill_4",
      kpr: "skill_2",
      fraud: "skill_6",
    };
    return map[scenarioId] || "skill_3";
  }

  // ── ROLE-BASED EVALUATION ──────────────────────────────
  function evaluateRoleSimulasi(
    role,
    scenarioLabel,
    chatMessages,
    duration,
    extraData,
  ) {
    extraData = extraData || {};
    var msgCount = chatMessages ? chatMessages.length : 0;
    var chatText = "";
    for (var ci = 0; ci < (chatMessages || []).length; ci++) {
      if (chatMessages[ci].from === "student")
        chatText += " " + (chatMessages[ci].text || "");
    }
    chatText = chatText.toLowerCase();

    // ── BASE: Komunikasi & Kepatuhan (shared across roles) ─
    var nilaiKomunikasi = 0;
    var adaSalam = /assalamu|salam|selamat (pagi|siang|sore)/i.test(chatText);
    var adaEmpati =
      /maaf|mohon|tolong|terima kasih|baik|paham|mengerti|saya bantu|silakan/i.test(
        chatText,
      );
    var kataSopan = /ibu|bapak|pak|bu|mas|mbak|saudara|anda/i.test(chatText);
    var adaPenutupan =
      /terima kasih|semoga|silahkan|lanjutkan|siap|baik|nanti saya/i.test(
        chatText,
      );
    if (adaSalam) nilaiKomunikasi += 25;
    if (adaEmpati) nilaiKomunikasi += 25;
    if (kataSopan) nilaiKomunikasi += 25;
    if (adaPenutupan) nilaiKomunikasi += 15;
    if (msgCount >= 6) nilaiKomunikasi += 10;
    var komunikasi = Math.min(100, nilaiKomunikasi || 20);

    var nilaiKepatuhan = 0;
    var adaVerifNama = /nama (anda|ibu|bapak|nasabah|kamu)|siapa nama/i.test(
      chatText,
    );
    var adaVerifNik = /\bnik\b|16 digit|nomor (induk|ktp|identitas)/i.test(
      chatText,
    );
    var adaVerifTgl = /tanggal lahir|tgl lahir/i.test(chatText);
    var adaDokumen = /ktp|foto ktp|dokumen|identitas|npwp/i.test(chatText);
    var adaProdukSyariah =
      /wadiah|mudharabah|murabahah|musyarakah|ijarah|akad/i.test(chatText);
    var adaAkad = /akad|bagi hasil|titipan|jual beli|sewa/i.test(chatText);
    var adaSalamIslami = /assalamu|bismillah|alhamdulillah/i.test(chatText);
    if (adaVerifNama) nilaiKepatuhan += 15;
    if (adaVerifNik) nilaiKepatuhan += 15;
    if (adaVerifTgl) nilaiKepatuhan += 10;
    if (adaDokumen) nilaiKepatuhan += 15;
    if (adaProdukSyariah) nilaiKepatuhan += 15;
    if (adaAkad) nilaiKepatuhan += 15;
    if (adaSalamIslami) nilaiKepatuhan += 10;
    var kepatuhan = Math.min(100, nilaiKepatuhan || 20);

    // ── ROLE-SPECIFIC SCORING ──
    var skor = 0,
      xpGained = 0,
      title = scenarioLabel || "Simulasi";
    var komponen = {};

    if (role === "cs") {
      // CS: Komunikasi 30%, Kepatuhan Syariah 40%, Ketelitian 30%
      var nilaiTeliti = 0;
      try {
        var dataNasabah = JSON.parse(
          localStorage.getItem("simulasiDataNasabah") || "{}",
        );
        if (dataNasabah.nama) nilaiTeliti += 15;
        if (dataNasabah.nik && dataNasabah.nik.length >= 16) nilaiTeliti += 15;
        if (dataNasabah.tglLahir) nilaiTeliti += 10;
        if (dataNasabah.fotoKtp) nilaiTeliti += 10;
        if (dataNasabah.fotoNpwp) nilaiTeliti += 10;
        if (dataNasabah.produk) nilaiTeliti += 15;
      } catch (e) {}
      if (scenarioLabel === "umkm" && /pembiayaan|modal|usaha/i.test(chatText))
        nilaiTeliti += 10;
      if (scenarioLabel === "haji" && /haji|umrah/i.test(chatText))
        nilaiTeliti += 10;
      if (scenarioLabel === "kpr" && /kpr|rumah|properti/i.test(chatText))
        nilaiTeliti += 10;
      var ketelitian = Math.min(100, nilaiTeliti || 20);
      skor = Math.round(komunikasi * 0.3 + kepatuhan * 0.4 + ketelitian * 0.3);
      skor = Math.min(100, Math.max(10, skor));
      komponen = {
        komunikasi: komunikasi,
        kepatuhan: kepatuhan,
        ketelitian: ketelitian,
      };
      title = "CS - " + (scenarioLabel || "Layanan Nasabah");
    } else if (role === "teller") {
      // Teller: Ketelitian Transaksi 40%, Kecepatan Proses 30%, Kepatuhan Syariah 30%
      var nilaiKetelitianTeller = 0;
      // Check transaction data from localStorage
      try {
        var validasi = JSON.parse(
          localStorage.getItem(KEYS.TELLER_VALIDASI) || "{}",
        );
        if (validasi.nominal) nilaiKetelitianTeller += 20;
        if (validasi.jenisTransaksi) nilaiKetelitianTeller += 20;
        if (validasi.akad) nilaiKetelitianTeller += 20;
        if (validasi.identitas) nilaiKetelitianTeller += 20;
        if (validasi.bukti) nilaiKetelitianTeller += 20;
      } catch (e) {}
      var ketelitianTeller = Math.min(100, nilaiKetelitianTeller || 20);
      // Kecepatan: based on message count efficiency
      var kecepatan =
        msgCount <= 8 ? 90 : msgCount <= 12 ? 75 : msgCount <= 16 ? 60 : 40;
      skor = Math.round(
        ketelitianTeller * 0.4 + kecepatan * 0.3 + kepatuhan * 0.3,
      );
      skor = Math.min(100, Math.max(10, skor));
      komponen = {
        ketelitian: ketelitianTeller,
        kecepatan: kecepatan,
        kepatuhan: kepatuhan,
      };
      title = "Teller - " + (scenarioLabel || "Transaksi");
    } else if (role === "ao") {
      // AO: Analisis 40%, Kepatuhan Syariah 30%, Komunikasi 30%
      var nilaiAnalisis = 0;
      try {
        var analisis5c = JSON.parse(
          localStorage.getItem(KEYS.AO_ANALISIS_5C) || "{}",
        );
        if (analisis5c.character) nilaiAnalisis += 15;
        if (analisis5c.capacity) nilaiAnalisis += 15;
        if (analisis5c.capital) nilaiAnalisis += 15;
        if (analisis5c.collateral) nilaiAnalisis += 15;
        if (analisis5c.condition) nilaiAnalisis += 15;
        if (analisis5c.syariah) nilaiAnalisis += 15;
        if (analisis5c.keputusan) nilaiAnalisis += 10;
      } catch (e) {}
      // Check document verification progress
      try {
        var dokVerif = JSON.parse(
          localStorage.getItem(KEYS.AO_DOKUMEN_VERIF) || "[]",
        );
        var verifiedCount = 0;
        for (var di = 0; di < dokVerif.length; di++) {
          if (dokVerif[di].checked) verifiedCount++;
        }
        if (dokVerif.length > 0) {
          nilaiAnalisis += Math.round((verifiedCount / dokVerif.length) * 10);
        }
      } catch (e) {}
      var analisis = Math.min(100, nilaiAnalisis || 20);
      skor = Math.round(analisis * 0.4 + kepatuhan * 0.3 + komunikasi * 0.3);
      skor = Math.min(100, Math.max(10, skor));
      komponen = {
        analisis: analisis,
        kepatuhan: kepatuhan,
        komunikasi: komunikasi,
      };
      title = "AO - " + (scenarioLabel || "Analisis Pembiayaan");
    } else {
      // Fallback to existing evaluation
      var legacy = evaluateSimulasi(scenarioLabel, chatMessages, duration);
      return legacy;
    }

    // ── XP ──
    xpGained = 30 + Math.floor(skor / 5) * 8;
    var xpResult = addXP(xpGained);

    // Sync done inside addXP() — no need to duplicate

    // ── UPDATE SCORES ──
    var scores = get(KEYS.SCORES, DEFAULT_SCORES);
    scores["1"] = Math.max(scores["1"] || 0, komponen.kepatuhan || kepatuhan);
    scores["2"] = Math.max(scores["2"] || 0, komponen.komunikasi || komunikasi);
    scores["3"] = Math.max(
      scores["3"] || 0,
      komponen.ketelitian || komponen.ketelitian || 0,
    );
    scores["4"] = Math.max(scores["4"] || 0, skor);
    set(KEYS.SCORES, scores);
    updateRadarFromScores();

    // ── SKILL TREE ──
    var skillPoints = skor >= 80 ? 2 : skor >= 50 ? 1 : 0;
    if (skillPoints > 0) addSkillXP("skill_3", skillPoints);
    if (kepatuhan >= 60) addSkillXP("skill_6", 1);
    if (komunikasi >= 60) addSkillXP("skill_7", 1);
    updateComplianceIndex();

    // ── FEEDBACK ──
    var feedbackParts = [];
    if (role === "teller" && komponen.ketelitian < 50)
      feedbackParts.push(
        "Tingkatkan ketelitian transaksi: pastikan nominal, akad, dan identitas terverifikasi.",
      );
    if (role === "ao" && komponen.analisis < 50)
      feedbackParts.push(
        "Perdalam analisis 5C: pastikan Character, Capacity, Capital, Collateral, Condition dinilai.",
      );
    if (komponen.kepatuhan < 50)
      feedbackParts.push(
        "Perhatikan SOP kepatuhan syariah: verifikasi identitas dan gunakan istilah syariah.",
      );
    if (komponen.komunikasi < 50)
      feedbackParts.push(
        "Tingkatkan komunikasi: gunakan salam Islami, bahasa sopan, dan empati.",
      );
    if (skor >= 80)
      feedbackParts.push("Prosedur dilakukan dengan sangat baik!");
    else if (skor >= 60)
      feedbackParts.push(
        "Prosedur cukup baik, beberapa aspek bisa ditingkatkan.",
      );
    var feedback =
      feedbackParts.length > 0
        ? feedbackParts.join(" ")
        : "Prosedur dilakukan dengan baik.";

    // ── RIWAYAT ──
    addRiwayat({
      role: role,
      scenario: scenarioLabel || title,
      skor: skor,
      kepatuhan: komponen.kepatuhan,
      komunikasi: komponen.komunikasi,
      xp: xpGained,
      level: xpResult.level,
      durasi: duration || 0,
      chatCount: msgCount,
      status: skor >= 70 ? "Berhasil" : "Perlu Perbaikan",
      feedback: feedback,
      detail: {
        role: role,
        adaSalam: !!adaSalam,
        verifNama: !!adaVerifNama,
        verifNik: !!adaVerifNik,
      },
      komponen: komponen,
    });

    return {
      role: role,
      skor: skor,
      kepatuhan: komponen.kepatuhan,
      komunikasi: komponen.komunikasi,
      komponen: komponen,
      xp: xpGained,
      level: xpResult.level,
      totalXp: xpResult.xp,
      feedback: feedback,
      title: title,
    };
  }

  // ── SCENARIO GENERATOR (client-side mock) ──
  // Returns structured scenario data for a given role.
  // In production, this would call the AI API; here we provide
  // rich fallback scenarios when the API is unavailable.
  var SCENARIO_TEMPLATES = {
    cs: [
      {
        id: "cs_tabungan",
        title: "Pembukaan Rekening Tabungan",
        description:
          "Nasabah ingin membuka rekening tabungan syariah dan membutuhkan penjelasan produk.",
        level: "Beginner",
        estimated_xp: 150,
        focus_area: "Produk & Akad Dasar",
        nasabah: {
          name: "Ibu Aminah",
          age: 35,
          background:
            "Ibu rumah tangga yang ingin pindah dari bank konvensional ke bank syariah.",
          personality: "Sabar",
          tone: "Formal",
          purpose: "Membuka rekening tabungan syariah",
          data_diri: {
            nama_lengkap: "Siti Rahmawati",
            nik: "3273015208910002",
            tanggal_lahir: "12/08/1991",
            alamat: "Jl. Haji Nawi Raya No. 17, Jakarta Selatan",
            pekerjaan: "Ibu Rumah Tangga",
          },
        },
        task_list: [
          "Sambut nasabah",
          "Tanyakan kebutuhan",
          "Verifikasi data diri",
          "Jelaskan produk tabungan (Wadiah/Mudharabah)",
          "Pilih akad sesuai kebutuhan nasabah",
          "Selesaikan pendaftaran",
        ],
        evaluation_criteria: {
          must_ask: [
            "nama_lengkap",
            "nik",
            "tanggal_lahir",
            "pekerjaan",
            "setoran_awal",
          ],
          must_verify: ["ktp", "npwp", "tanda_tangan"],
        },
      },
      {
        id: "cs_haji",
        description:
          "Nasabah ingin mendaftar tabungan haji syariah untuk keberangkatan 3-5 tahun lagi.",
        level: "Intermediate",
        estimated_xp: 250,
        focus_area: "Produk Haji & Wakalah",
        nasabah: {
          name: "Bu Sari",
          age: 45,
          background:
            "Guru SD PNS yang teliti, ingin mendaftar tabungan haji dengan detail.",
          personality: "Teliti",
          tone: "Formal",
          purpose: "Mendaftar tabungan haji syariah",
          data_diri: {
            nama_lengkap: "Sari Nurhayati",
            nik: "3273084512790001",
            tanggal_lahir: "05/12/1979",
            alamat: "Perumahan Dosen Griya Asri Blok A7, Bandung",
            pekerjaan: "Guru SD",
          },
        },
        task_list: [
          "Sambut nasabah",
          "Tanyakan kebutuhan haji",
          "Verifikasi data diri",
          "Jelaskan tabungan haji & setoran",
          "Pilih akad Wakalah",
          "Selesaikan",
        ],
        evaluation_criteria: {
          must_ask: [
            "nama_lengkap",
            "nik",
            "pekerjaan",
            "setoran_bulanan",
            "nomor_porsi_haji",
          ],
          must_verify: ["ktp", "npwp", "akte_nikah"],
        },
      },
      {
        id: "cs_kpr",
        title: "Konsultasi KPR Syariah",
        description:
          "Pasangan muda ingin informasi KPR syariah untuk pembelian rumah pertama.",
        level: "Intermediate",
        estimated_xp: 300,
        focus_area: "Pembiayaan KPR & Murabahah",
        nasabah: {
          name: "Mas Dimas",
          age: 30,
          background:
            "Karyawan swasta yang baru menikah, mencari rumah pertama.",
          personality: "Antusias",
          tone: "Santai",
          purpose: "Konsultasi KPR syariah",
          data_diri: {
            nama_lengkap: "Dimas Ardiansyah Putra",
            nik: "3173011008950003",
            tanggal_lahir: "10/08/1995",
            alamat: "Apartemen Taman Rasuna, Tower B, Jakarta Selatan",
            pekerjaan: "Karyawan Swasta",
          },
        },
        task_list: [
          "Sambut nasabah",
          "Tanyakan kebutuhan rumah",
          "Jelaskan skema KPR syariah",
          "Akad Murabahah",
          "Syarat & dokumen",
          "Simulasi angsuran",
        ],
        evaluation_criteria: {
          must_ask: [
            "nama_lengkap",
            "nik",
            "penghasilan_bulanan",
            "harga_rumah",
            "dp",
          ],
          must_verify: ["ktp", "slip_gaji", "npwp", "rekening_koran"],
        },
      },
      {
        id: "cs_umkm",
        title: "Pembiayaan UMKM",
        description:
          "Pengusaha bengkel las ingin mengajukan pembiayaan modal kerja syariah.",
        level: "Intermediate",
        estimated_xp: 200,
        focus_area: "Pembiayaan UMKM & Mudharabah",
        nasabah: {
          name: "Pak Rudi",
          age: 42,
          background: "Pengusaha bengkel las yang ingin mengembangkan usaha.",
          personality: "Sabar",
          tone: "Santai",
          purpose: "Mengajukan pembiayaan modal kerja",
          data_diri: {
            nama_lengkap: "Rudi Hartono",
            nik: "3302151404820005",
            tanggal_lahir: "14/04/1982",
            alamat: "Dukuh Krajan RT03/05, Boyolali",
            pekerjaan: "Wiraswasta",
          },
        },
        task_list: [
          "Sambut nasabah",
          "Tanyakan kebutuhan usaha",
          "Diskusi skema pembiayaan",
          "Jelaskan akad Mudharabah",
          "Catat data usaha",
        ],
        evaluation_criteria: {
          must_ask: [
            "nama_lengkap",
            "nik",
            "jenis_usaha",
            "omzet_bulanan",
            "tujuan_pembiayaan",
          ],
          must_verify: ["ktp", "surat_usaha", "npwp"],
        },
      },
      {
        id: "cs_fraud",
        title: "Laporan Transaksi Mencurigakan",
        description:
          "Nasabah panik melaporkan transaksi mencurigakan di rekeningnya.",
        level: "Advanced",
        estimated_xp: 500,
        focus_area: "Penanganan Fraud & Keamanan",
        nasabah: {
          name: "Pak Hendra",
          age: 50,
          background:
            "Karyawan swasta yang menemukan transaksi tidak dikenal di rekeningnya.",
          personality: "Panik",
          tone: "Cemas",
          purpose: "Melaporkan transaksi mencurigakan",
          data_diri: {
            nama_lengkap: "Hendra Wijaya",
            nik: "3173011007740004",
            tanggal_lahir: "10/07/1974",
            alamat: "Jl. Bendungan Hilir Raya No. 45, Jakarta Pusat",
            pekerjaan: "Karyawan Swasta",
          },
        },
        task_list: [
          "Sambut & tenangkan nasabah",
          "Dengarkan kronologi",
          "Verifikasi identitas",
          "Catat detail transaksi",
          "Tindak lanjut & blokir",
          "Beri saran keamanan",
        ],
        evaluation_criteria: {
          must_ask: [
            "nama_lengkap",
            "nik",
            "nomor_rekening",
            "nominal_kerugian",
            "kronologi",
          ],
          must_verify: ["ktp", "buku_tabungan", "laporan_transaksi"],
        },
      },
    ],
    teller: [
      {
        id: "teller_setor",
        title: "Setoran Tunai",
        description:
          "Nasabah melakukan setoran tunai dalam jumlah besar ke rekening tabungan.",
        level: "Beginner",
        estimated_xp: 100,
        focus_area: "Setoran Tunai & Validasi",
        nasabah: {
          name: "Pak Ahmad",
          age: 40,
          background: "Pengusaha kecil yang rutin menyetor uang hasil usaha.",
          personality: "Sabar",
          tone: "Formal",
          purpose: "Setor tunai Rp 15.000.000",
          data_diri: {
            nama_lengkap: "Ahmad Fauzi",
            nik: "3173024006850001",
            tanggal_lahir: "25/06/1985",
            alamat: "Jl. Merpati No. 10, Jakarta Pusat",
            pekerjaan: "Wiraswasta",
          },
        },
        task_list: [
          "Sambut nasabah",
          "Terima slip setoran & uang",
          "Hitung & validasi uang",
          "Proses setoran",
          "Validasi akad Wadiah",
          "Cetak bukti transaksi",
        ],
        evaluation_criteria: {
          must_ask: ["nominal_setoran", "nomor_rekening", "sumber_dana"],
          must_verify: ["identitas", "uang_tunai", "slip_setoran"],
        },
      },
      {
        id: "teller_tarik",
        title: "Penarikan Tunai",
        description:
          "Nasabah melakukan penarikan tunai dalam jumlah besar dari rekening tabungan.",
        level: "Beginner",
        estimated_xp: 100,
        focus_area: "Penarikan & Verifikasi Warkat",
        nasabah: {
          name: "Ibu Dewi",
          age: 35,
          background: "Guru yang ingin menarik uang untuk biaya sekolah anak.",
          personality: "Teliti",
          tone: "Formal",
          purpose: "Tarik tunai Rp 5.000.000",
          data_diri: {
            nama_lengkap: "Dewi Sartika",
            nik: "3273015507900003",
            tanggal_lahir: "15/07/1990",
            alamat: "Jl. Pendidikan No. 22, Bandung",
            pekerjaan: "Guru",
          },
        },
        task_list: [
          "Sambut nasabah",
          "Terima buku tabungan & KTP",
          "Verifikasi identitas & tanda tangan",
          "Cek saldo",
          "Proses penarikan",
          "Validasi akad Wadiah",
          "Serahkan uang & bukti",
        ],
        evaluation_criteria: {
          must_ask: ["nominal_penarikan", "nomor_rekening", "tujuan_penarikan"],
          must_verify: ["ktp", "tanda_tangan", "buku_tabungan"],
        },
      },
      {
        id: "teller_transfer",
        title: "Transfer Antar Bank",
        description:
          "Nasabah ingin mentransfer dana ke rekening bank lain melalui teller.",
        level: "Intermediate",
        estimated_xp: 150,
        focus_area: "Transfer & Validasi Data",
        nasabah: {
          name: "Mas Budi",
          age: 28,
          background:
            "Karyawan swasta yang ingin transfer ke rekening orang tua.",
          personality: "Sabar",
          tone: "Santai",
          purpose: "Transfer Rp 2.500.000 ke bank lain",
          data_diri: {
            nama_lengkap: "Budi Santoso",
            nik: "3173011507970004",
            tanggal_lahir: "15/07/1997",
            alamat: "Jl. Kemang Raya No. 5, Jakarta Selatan",
            pekerjaan: "Karyawan Swasta",
          },
        },
        task_list: [
          "Sambut nasabah",
          "Terima instruksi transfer",
          "Verifikasi identitas",
          "Input data transfer",
          "Validasi nama tujuan",
          "Informasikan biaya (free transfer)",
          "Proses & cetak bukti",
        ],
        evaluation_criteria: {
          must_ask: [
            "nominal",
            "rekening_tujuan",
            "bank_tujuan",
            "nama_pemilik",
          ],
          must_verify: ["identitas", "buku_tabungan", "data_transfer"],
        },
      },
      {
        id: "teller_tagihan",
        title: "Pembayaran Tagihan",
        description:
          "Nasabah membayar tagihan listrik dan PDAM melalui teller.",
        level: "Intermediate",
        estimated_xp: 150,
        focus_area: "Pembayaran & Validasi Tagihan",
        nasabah: {
          name: "Bu Rina",
          age: 38,
          background: "Ibu rumah tangga yang rutin membayar tagihan di bank.",
          personality: "Sabar",
          tone: "Formal",
          purpose: "Bayar tagihan listrik & PDAM",
          data_diri: {
            nama_lengkap: "Rina Marlina",
            nik: "3173026508870002",
            tanggal_lahir: "25/08/1987",
            alamat: "Perumahan Griya Asri Blok B5, Tangerang",
            pekerjaan: "Ibu Rumah Tangga",
          },
        },
        task_list: [
          "Sambut nasabah",
          "Terima lembar tagihan",
          "Verifikasi ID pelanggan",
          "Cek nominal di sistem",
          "Proses pembayaran",
          "Cetak bukti lunas",
        ],
        evaluation_criteria: {
          must_ask: [
            "id_pelanggan",
            "nominal_tagihan",
            "jenis_tagihan",
            "bulan_tagihan",
          ],
          must_verify: ["tagihan"],
        },
      },
      {
        id: "teller_cek",
        title: "Pencairan Cek",
        description: "Nasabah mencairkan cek perusahaan senilai puluhan juta.",
        level: "Advanced",
        estimated_xp: 200,
        focus_area: "Pencairan Cek & Validasi",
        nasabah: {
          name: "Pak Gunawan",
          age: 52,
          background: "Manajer keuangan yang mencairkan cek perusahaan.",
          personality: "Teliti",
          tone: "Formal",
          purpose: "Cairkan cek Rp 25.000.000",
          data_diri: {
            nama_lengkap: "Gunawan Prasetyo",
            nik: "3173011507730006",
            tanggal_lahir: "15/07/1973",
            alamat: "Jl. Kuningan Raya No. 88, Jakarta Selatan",
            pekerjaan: "Manajer Keuangan",
          },
        },
        task_list: [
          "Sambut nasabah",
          "Terima cek & KTP",
          "Periksa keabsahan cek",
          "Verifikasi tanda tangan specimen",
          "Cek saldo",
          "Proses pencairan",
          "Serahkan dana & bukti",
        ],
        evaluation_criteria: {
          must_ask: ["nominal", "nomor_cek", "nama_penerbit", "tanggal_cek"],
          must_verify: [
            "ktp",
            "tanda_tangan_specimen",
            "cek_fisik",
            "buku_tabungan",
          ],
        },
      },
    ],
    ao: [
      {
        id: "ao_umkm",
        title: "Analisis Pembiayaan UMKM",
        description:
          "Pengusaha makanan mengajukan pembiayaan modal kerja untuk perluasan usaha.",
        level: "Intermediate",
        estimated_xp: 300,
        focus_area: "Analisis 5C Pembiayaan UMKM",
        nasabah: {
          name: "Pak Bambang",
          age: 45,
          background:
            "Pengusaha catering yang ingin memperluas usaha dengan membuka cabang baru.",
          personality: "Profesional",
          tone: "Formal",
          purpose: "Mengajukan pembiayaan modal kerja Rp 200.000.000",
          data_diri: {
            nama_lengkap: "Bambang Suprapto",
            nik: "3276011205800003",
            tanggal_lahir: "12/05/1980",
            alamat: "Jl. Raya Bogor KM. 28, Depok",
            pekerjaan: "Pengusaha Catering",
          },
          dokumen: {
            ktp: "valid",
            npwp: "valid",
            slip_gaji: "-",
            agunan: "sertifikat_tanah_shm",
            surat_usaha: "lengkap",
            rekening_koran: "valid",
            slik_ojk: "lancar",
            foto_usaha: "tersedia",
          },
        },
        task_list: [
          "Sambut pemohon",
          "Verifikasi dokumen",
          "Analisis Character",
          "Analisis Capacity",
          "Analisis Capital",
          "Analisis Collateral",
          "Analisis Condition",
          "Syariah Compliance",
          "Beri keputusan",
        ],
        evaluation_criteria: {
          must_ask: [
            "tujuan_pembiayaan",
            "omzet_bulanan",
            "laba_bulanan",
            "jaminan",
            "tenor",
          ],
        },
      },
      {
        id: "ao_fraud",
        title: "Deteksi Fraud Pembiayaan",
        description:
          "Pemohon pembiayaan mencurigakan dengan dokumen yang tidak konsisten.",
        level: "Advanced",
        estimated_xp: 500,
        focus_area: "Deteksi Fraud & Analisis Risiko",
        nasabah: {
          name: "Sdr. Fajar",
          age: 32,
          background:
            "Karyawan yang mengajukan pembiayaan dengan dokumen yang mencurigakan.",
          personality: "Gugup",
          tone: "Cemas",
          purpose: "Mengajukan pembiayaan Rp 150.000.000",
          data_diri: {
            nama_lengkap: "Fajar Hidayat",
            nik: "3173011501940005",
            tanggal_lahir: "15/01/1994",
            alamat: "Jl. Kebon Jeruk No. 33, Jakarta Barat",
            pekerjaan: "Karyawan Swasta",
          },
          dokumen: {
            ktp: "valid",
            npwp: "indikasi_palsu",
            slip_gaji: "indikasi_palsu",
            agunan: "sertifikat_tanah",
            surat_usaha: "tidak_ada",
            rekening_koran: "mencurigakan",
            slik_ojk: "bermasalah",
            foto_usaha: "tidak_ada",
          },
        },
        task_list: [
          "Sambut pemohon",
          "Verifikasi dokumen",
          "Analisis Character (wawancara)",
          "Analisis Capacity",
          "Analisis Capital",
          "Analisis Collateral",
          "Analisis Condition",
          "Analisis Syariah",
          "Deteksi indikasi fraud",
          "Beri keputusan",
        ],
        evaluation_criteria: {
          must_ask: [
            "tujuan_pembiayaan",
            "penghasilan",
            "pekerjaan",
            "dokumen_usaha",
            "referensi",
          ],
          must_verify: [
            "ktp",
            "npwp",
            "slip_gaji",
            "agunan",
            "cek_fisik_dokumen",
          ],
        },
      },
      {
        id: "ao_investasi",
        title: "Pembiayaan Investasi",
        description:
          "Perusahaan kecil mengajukan pembiayaan investasi untuk pembelian mesin produksi.",
        level: "Intermediate",
        estimated_xp: 350,
        focus_area: "Analisis Pembiayaan Investasi",
        nasabah: {
          name: "Ibu Fitri",
          age: 38,
          background:
            "Pemilik usaha konveksi yang ingin membeli mesin jahit industri baru.",
          personality: "Profesional",
          tone: "Formal",
          purpose: "Pembiayaan investasi Rp 350.000.000",
          data_diri: {
            nama_lengkap: "Fitri Handayani",
            nik: "3173026508870009",
            tanggal_lahir: "25/08/1987",
            alamat: "Kawasan Industri Pulo Gadung, Jakarta Timur",
            pekerjaan: "Pengusaha Konveksi",
          },
          dokumen: {
            ktp: "valid",
            npwp: "valid",
            slip_gaji: "-",
            agunan: "sertifikat_tanah_shm",
            surat_usaha: "lengkap",
            rekening_koran: "valid",
            slik_ojk: "lancar",
            foto_usaha: "tersedia",
          },
        },
        task_list: [
          "Sambut pemohon",
          "Tanyakan rencana investasi",
          "Verifikasi dokumen",
          "Analisis 5C",
          "Syariah Compliance",
          "Keputusan pembiayaan",
        ],
        evaluation_criteria: {
          must_ask: [
            "rencana_investasi",
            "omzet_tahunan",
            "proyeksi_keuangan",
            "laporan_keuangan",
          ],
          must_verify: [
            "ktp",
            "npwp",
            "laporan_keuangan",
            "agunan",
            "surat_usaha",
          ],
        },
      },
      {
        id: "ao_umkm_batik",
        title: "Pembiayaan UMKM Batik",
        description:
          "Pengusaha batik tulis ingin mengajukan pembiayaan modal kerja untuk membeli bahan baku dan membayar pengrajin.",
        level: "Beginner",
        estimated_xp: 250,
        focus_area: "Pembiayaan Modal Kerja UMKM",
        nasabah: {
          name: "Bu Rini",
          age: 41,
          background:
            "Pengusaha batik tulis di Pekalongan yang sudah 10 tahun berjalan.",
          personality: "Teliti",
          tone: "Formal",
          purpose: "Mengajukan pembiayaan modal kerja Rp 75.000.000",
          data_diri: {
            nama_lengkap: "Rini Martini",
            nik: "3326154107830002",
            tanggal_lahir: "01/07/1983",
            alamat: "Jl. Batik Raya No. 12, Pekalongan",
            pekerjaan: "Pengusaha Batik",
          },
          dokumen: {
            ktp: "valid",
            npwp: "valid",
            slip_gaji: "-",
            agunan: "sertifikat_rumah_shm",
            surat_usaha: "lengkap",
            rekening_koran: "valid",
            slik_ojk: "lancar",
            foto_usaha: "tersedia",
          },
        },
        task_list: [
          "Sambut pemohon",
          "Tanyakan riwayat usaha",
          "Verifikasi dokumen",
          "Analisis Character (track record)",
          "Analisis Capacity (omzet & laba)",
          "Analisis Capital (modal sendiri)",
          "Analisis Collateral (jaminan)",
          "Analisis Condition (prospek pasar)",
          "Syariah Compliance",
          "Beri keputusan pembiayaan",
        ],
        evaluation_criteria: {
          must_ask: [
            "omzet_bulanan",
            "laba_bulanan",
            "tujuan_pembiayaan",
            "jaminan",
            "kebutuhan_modal",
          ],
          must_verify: ["ktp", "npwp", "surat_usaha", "agunan", "foto_usaha"],
        },
      },
      {
        id: "ao_umkm_warung",
        title: "Pembiayaan Warung Makan",
        description:
          "Pemilik warung makan sederhana ingin mengembangkan usaha dengan membuka cabang di lokasi strategis.",
        level: "Beginner",
        estimated_xp: 200,
        focus_area: "Pembiayaan Mikro UMKM",
        nasabah: {
          name: "Pak Slamet",
          age: 38,
          background:
            "Pemilik warung makan padang yang ingin buka cabang di dekat kampus.",
          personality: "Antusias",
          tone: "Santai",
          purpose: "Mengajukan pembiayaan mikro Rp 30.000.000",
          data_diri: {
            nama_lengkap: "Slamet Riyadi",
            nik: "3374011206870004",
            tanggal_lahir: "12/06/1987",
            alamat: "Jl. Merdeka No. 45, Solo",
            pekerjaan: "Wiraswasta Kuliner",
          },
          dokumen: {
            ktp: "valid",
            npwp: "belum_ada",
            slip_gaji: "-",
            agunan: "bpkb_motor",
            surat_usaha: "surat_keterangan_kelurahan",
            rekening_koran: "informal",
            slik_ojk: "lancar",
            foto_usaha: "tersedia",
          },
        },
        task_list: [
          "Sambut pemohon",
          "Tanyakan kebutuhan pembiayaan",
          "Verifikasi identitas & domisili",
          "Analisis Capacity (omzet harian)",
          "Analisis Collateral (BPKB)",
          "Analisis 5C sederhana",
          "Syariah Compliance",
          "Keputusan pembiayaan mikro",
        ],
        evaluation_criteria: {
          must_ask: [
            "omzet_harian",
            "tujuan_pembiayaan",
            "jaminan",
            "lokasi_cabang",
            "tenor",
          ],
          must_verify: ["ktp", "surat_usaha", "agunan", "surat_domisili"],
        },
      },
      {
        id: "ao_umkm_pertanian",
        title: "Pembiayaan Pertanian Syariah",
        description:
          "Kelompok tani mengajukan pembiayaan untuk pembelian pupuk, bibit, dan alat pertanian dengan skema bagi hasil.",
        level: "Intermediate",
        estimated_xp: 350,
        focus_area: "Pembiayaan Sektor Pertanian & Akad Musyarakah",
        nasabah: {
          name: "Pak Karsono",
          age: 52,
          background:
            "Ketua kelompok tani yang ingin mengembangkan lahan pertanian jagung seluas 5 hektar.",
          personality: "Profesional",
          tone: "Formal",
          purpose: "Mengajukan pembiayaan sektor pertanian Rp 150.000.000",
          data_diri: {
            nama_lengkap: "Karsono Wijaya",
            nik: "3302151205740008",
            tanggal_lahir: "12/05/1974",
            alamat: "Dusun Krajan RT 03 RW 05, Boyolali",
            pekerjaan: "Petani",
          },
          dokumen: {
            ktp: "valid",
            npwp: "valid",
            slip_gaji: "-",
            agunan: "sertifikat_tanah_shm",
            surat_usaha: "kelompok_tani",
            rekening_koran: "valid",
            slik_ojk: "lancar",
            foto_usaha: "tersedia",
          },
        },
        task_list: [
          "Sambut pemohon",
          "Tanyakan kebutuhan pembiayaan",
          "Verifikasi dokumen kelompok tani",
          "Analisis Character (track record kelompok)",
          "Analisis Capacity (hasil panen)",
          "Analisis Capital (modal kelompok)",
          "Analisis Collateral (lahan)",
          "Analisis Condition (musim tanam & pasar)",
          "Syariah Compliance (akad Musyarakah)",
          "Beri keputusan pembiayaan",
        ],
        evaluation_criteria: {
          must_ask: [
            "lahan",
            "hasil_panen",
            "tujuan_pembiayaan",
            "anggota_kelompok",
            "musim_tanam",
          ],
          must_verify: [
            "ktp",
            "npwp",
            "sertifikat_tanah",
            "surat_kelompok",
            "foto_lahan",
          ],
        },
      },
    ],
  };

  function getFallbackScenario(role) {
    var templates = SCENARIO_TEMPLATES[role] || SCENARIO_TEMPLATES.cs;
    return templates[Math.floor(Math.random() * templates.length)];
  }

  function generateScenarioPrompt(role) {
    var roleInfo = {
      cs: {
        name: "CUSTOMER SERVICE",
        duties:
          "melayani pembukaan rekening, informasi produk, penanganan keluhan nasabah",
        focus:
          "Komunikasi, verifikasi identitas, pemilihan produk/akad syariah",
      },
      teller: {
        name: "TELLER",
        duties:
          "melayani transaksi tunai/non-tunai, validasi akad, balancing kasir",
        focus: "Ketelitian transaksi, validasi identitas, kepatuhan akad",
      },
      ao: {
        name: "ACCOUNT OFFICER",
        duties:
          "menganalisis kelayakan pembiayaan, verifikasi dokumen pinjaman, deteksi fraud",
        focus:
          "Analisis 5C (Character, Capacity, Capital, Collateral, Condition) dan kepatuhan syariah",
      },
    };
    var r = roleInfo[role] || roleInfo.cs;
    return [
      "Kamu adalah AI generator skenario untuk laboratorium simulasi perbankan syariah.",
      "Buatlah SATU skenario acak untuk role " + r.name + " di bank syariah.",
      "",
      r.name + " bertugas: " + r.duties + ".",
      "Fokus: " + r.focus + ".",
      "",
      "Buat skenario yang realistis dengan data fiktif lengkap.",
      "",
      "Output dalam format JSON dengan struktur:",
      "{",
      '  "scenario": { "title", "description", "level", "estimated_xp", "focus_area" },',
      '  "nasabah": { "name", "age", "background", "personality", "tone", "purpose",',
      '    "data_diri": { "nama_lengkap", "nik", "tanggal_lahir", "alamat", "pekerjaan" }',
      "  },",
      '  "task_list": [...],',
      '  "evaluation_criteria": { "must_ask": [...], "must_verify": [...] }',
      "}",
      "",
      "HANYA output JSON, tanpa teks lain.",
      "Skenario harus berbeda setiap kali diminta.",
      "Gunakan bahasa Indonesia untuk semua teks.",
    ].join("\n");
  }

  // ── PUBLIC API ─────────────────────────────────────────
  DL.KEYS = KEYS;
  DL.get = get;
  DL.set = set;
  DL.addXP = addXP;
  DL.getXP = getXP;
  DL.getLevel = getLevel;
  DL.addSkillXP = addSkillXP;
  DL.getSkillAccumulated = getSkillAccumulated;
  DL.updateComplianceIndex = updateComplianceIndex;
  DL.saveQuizScore = saveQuizScore;
  DL.getQuizScores = getQuizScores;
  DL.updateRadarFromScores = updateRadarFromScores;
  DL.addRiwayat = addRiwayat;
  DL.getRiwayat = getRiwayat;
  DL.evaluateSimulasi = evaluateSimulasi;
  DL.evaluateRoleSimulasi = evaluateRoleSimulasi;
  DL.getScenarioSkill = getScenarioSkill;
  DL.syncStudentProfile = syncStudentProfile;
  DL.generateRadarPolygonPoints = generateRadarPolygonPoints;
  DL.getFallbackScenario = getFallbackScenario;
  DL.generateScenarioPrompt = generateScenarioPrompt;
  DL.SCENARIO_TEMPLATES = SCENARIO_TEMPLATES;
  DL.DEFAULT_SKILLS = DEFAULT_SKILLS;
  DL.DEFAULT_HERO = DEFAULT_HERO;
  DL.DEFAULT_RADAR = DEFAULT_RADAR;
  DL.DEFAULT_SCORES = DEFAULT_SCORES;
  DL.DEFAULT_PROFILE = DEFAULT_PROFILE;
})();
