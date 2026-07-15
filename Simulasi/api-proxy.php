<?php
/**
 * SmartBank AI - API Proxy untuk chat simulasi
 * 
 * Meneruskan request dari browser ke DeepSeek API.
 * Jika DeepSeek tidak tersedia (401/connection error), fallback ke local mock.
 * Menyembunyikan API key dari client.
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Parse input
$rawInput = file_get_contents('php://input');
if (!$rawInput) {
    http_response_code(400);
    echo json_encode(['error' => 'Request body is empty']);
    exit;
}

$body = json_decode($rawInput, true);
if (!$body || !isset($body['messages']) || !is_array($body['messages'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request: messages required']);
    exit;
}

// Extract parameters
$apiKey     = $body['apiKey'] ?? '';
$endpoint   = rtrim($body['endpoint'] ?? 'https://api.deepseek.com', '/');
$model      = $body['model'] ?? 'deepseek-chat';
$messages   = $body['messages'];
$maxTokens  = isset($body['maxTokens']) ? (int)$body['maxTokens'] : 1000;
$temperature = isset($body['temperature']) ? (float)$body['temperature'] : 0.7;

// ── LOCAL FALLBACK ──────────────────────────────────────────
// Detect if using 9Router local proxy (free tier doesn't need API key)
$is9Router = strpos($endpoint, 'localhost:20128') !== false;

// If no API key or dummy API key, skip real API and use mock (unless 9Router)
$isDummyKey = !$is9Router && (!$apiKey || $apiKey === 'sk-your-deepseek-api-key' || strlen($apiKey) < 10);

if ($isDummyKey) {
    $reply = generateMockResponse($messages);
    header('X-AI-Source: mock');
    echo json_encode([
        'choices' => [
            [
                'message' => [
                    'role' => 'assistant',
                    'content' => $reply
                ]
            ]
        ]
    ]);
    exit;
}

// ── MULTI-MODEL FALLBACK ──────────────────────────────────
// Coba beberapa model secara berurutan. Jika satu error, fallback ke model berikutnya.
$fallbackModels = [$model];
if ($is9Router) {
    // Daftar model free 9Router yang bisa dicoba
    $freeModels = [
        'claude-Fabel-5',
        'claude-Mythos-5',
        'claude-Sonet-5',
        'ocg/qwen3.7-plus',
        'ocg/qwen3.7-max',
        'ocg/minimax-m3',
        'ocg/minimax-m2.7',
        'ocg/kimi-k2.6',
        'ocg/glm-5.2',
        'ocg/deepseek-v4-flash',
    ];
    // Prioritaskan model yang diminta user, lalu tambahkan sisanya
    $fallbackModels = array_unique(array_merge([$model], $freeModels));
}

$lastError = '';
$response = null;

foreach ($fallbackModels as $tryModel) {
    $apiUrl = $endpoint . '/chat/completions';
    $payload = json_encode([
        'model'       => $tryModel,
        'messages'    => $messages,
        'max_tokens'  => $maxTokens,
        'temperature' => $temperature,
    ]);

    $ch = curl_init($apiUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],
        CURLOPT_TIMEOUT        => 120,
        CURLOPT_CONNECTTIMEOUT => 15,
    ]);

    $tryResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError || $httpCode >= 400) {
        $lastError = "Model $tryModel: HTTP $httpCode " . ($curlError ?: '');
        continue; // coba model berikutnya
    }

    // Strip SSE trailing data
    $tryResponse = trim($tryResponse);
    $ssePos = strpos($tryResponse, 'data:');
    if ($ssePos !== false) {
        $beforeSse = trim(substr($tryResponse, 0, $ssePos));
        $lastBrace = strrpos($beforeSse, '}');
        if ($lastBrace !== false) {
            $tryResponse = substr($beforeSse, 0, $lastBrace + 1);
        } else {
            $tryResponse = $beforeSse;
        }
    }

    // Validate JSON
    $decoded = json_decode($tryResponse, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $lastError = "Model $tryModel: invalid JSON response";
        continue;
    }

    // Check content — reasoning models put thinking in reasoning_content, response in content
    $content = $decoded['choices'][0]['message']['content'] ?? '';
    $reasoning = $decoded['choices'][0]['message']['reasoning_content'] ?? '';

    // If content is empty but reasoning exists, extract response from reasoning
    if (trim($content) === '' && trim($reasoning) !== '') {
        // Split into lines, process from end to find the actual response
        $lines = preg_split('/\r\n|\n|\r/', $reasoning);
        $candidates = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (strlen($line) < 10) continue;

            // Skip analytical lines
            if (preg_match('/^(kita|saya (akan|harus|bisa|perlu)|dalam hal|jadi|maka|kesimpulan|pertimbangan|analisis|langkah|pertama|kedua|respons|jawaban|berdasarkan|aku (akan|harus))/i', $line)) continue;
            if (preg_match('/^[\*\-\#\d\.]/', $line)) continue;

            // Collect lines that look like spoken dialogue
            if (preg_match('/["\x{201C}\x{201D}]/u', $line) || preg_match('/^(Wa|Assa|Sela|Nggih|Halo|Iya|Baik|Tentu|Maaf|Saya|Kula|Nuwun)/i', $line)) {
                $candidates[] = $line;
            }
        }

        // Pick the last good candidate
        $actualResponse = '';
        if (!empty($candidates)) {
            $actualResponse = end($candidates);
        }

        // If no candidates found, try the last substantive line
        if (trim($actualResponse) === '') {
            for ($i = count($lines) - 1; $i >= 0; $i--) {
                $l = trim($lines[$i]);
                if (empty($l) || strlen($l) < 15) continue;
                // Skip analysis lines
                if (preg_match('/^(kita|saya (akan|harus|bisa)|dalam|analisis|kesimpulan|the |we |this |given|user|berdasarkan|note|context)/i', $l)) continue;
                $actualResponse = $l;
                break;
            }
        }

        if (trim($actualResponse) !== '') {
            // Clean: remove quote marks, leading analysis prefixes
            $actualResponse = preg_replace('/^[„\x{201C}\x{201D}"]+/u', '', $actualResponse);
            $actualResponse = preg_replace('/[„\x{201C}\x{201D}"]+$/u', '', $actualResponse);
            $decoded['choices'][0]['message']['content'] = trim($actualResponse);
            $tryResponse = json_encode($decoded);
        } else {
            $lastError = "Model $tryModel: cannot extract response from reasoning";
            continue;
        }
    } elseif (trim($content) === '') {
        $lastError = "Model $tryModel: empty content response";
        continue;
    }

    $response = $tryResponse;
    header('X-AI-Model: ' . $tryModel);
    break;
}

// If all models fail, fallback to local mock
if ($response === null) {
    $reply = generateMockResponse($messages);
    header('X-AI-Source: mock');
    echo json_encode([
        'choices' => [
            [
                'message' => [
                    'role' => 'assistant',
                    'content' => $reply
                ]
            ]
        ]
    ]);
    exit;
}

// Forward the response from AI API
header('X-AI-Source: deepseek');
echo $response;

// ─── LOCAL MOCK RESPONSE GENERATOR ──────────────────────────
// Menghasilkan respons yang sesuai dengan karakter dan skenario.
// Setiap karakter memiliki gaya bicara, tujuan, dan respons yang berbeda.

function generateMockResponse(array $messages): string {
    // ── Extract context from full message history ────────────────
    $allText = '';
    $lastUserMsg = '';
    $systemPrompt = '';
    $chatHistory = []; // non-system, non-context messages only

    foreach ($messages as $m) {
        $allText .= ' ' . ($m['content'] ?? '');
        if ($m['role'] === 'system') {
            $systemPrompt = $m['content'];
        } elseif ($m['role'] === 'user' && strpos($m['content'] ?? '', 'KONTEKS PERCAKAPAN') === false) {
            $lastUserMsg = strtolower($m['content']);
            $chatHistory[] = $m['content'];
        } elseif ($m['role'] === 'assistant' && strpos($m['content'] ?? '', 'paham konteksnya') === false) {
            $chatHistory[] = $m['content'];
        }
    }

    // ── Detect character ────────────────────────────────────────
    $char = 'aminah'; // default
    if (stripos($systemPrompt, 'Pak Rudi') !== false || stripos($systemPrompt, 'bengkel las') !== false) $char = 'rudi';
    elseif (stripos($systemPrompt, 'Bu Sari') !== false || stripos($systemPrompt, 'guru SD') !== false) $char = 'sari';
    elseif (stripos($systemPrompt, 'Mas Dimas') !== false || stripos($systemPrompt, 'KPR') !== false) $char = 'dimas';
    elseif (stripos($systemPrompt, 'Ibu Yuni') !== false || stripos($systemPrompt, 'toko online') !== false) $char = 'yuni';
    elseif (stripos($systemPrompt, 'Pak Hendra') !== false || stripos($systemPrompt, 'fraud') !== false || stripos($systemPrompt, 'transaksi mencurigakan') !== false) $char = 'hendra';

    // ── State tracking ─────────────────────────────────────────
    $exchangeCount = count($chatHistory);
    $dataSudahDiberikan = preg_match('/NIK\s*:\s*\d{16}/', $allText);
    $siswaSebutNama = preg_match('/(nama saya|saya|panggil)\s+(\w+)/i', $lastUserMsg, $mNama);
    $namaSiswa = $mNama[2] ?? '';

    // Detect CS question types in the last user message
    $csTanyaData = stripos($lastUserMsg, 'data diri') !== false || stripos($lastUserMsg, 'nama') !== false || stripos($lastUserMsg, 'nik') !== false || stripos($lastUserMsg, 'alamat') !== false;
    $csTanyaDokumen = stripos($lastUserMsg, 'dokumen') !== false || stripos($lastUserMsg, 'ktp') !== false || stripos($lastUserMsg, 'npwp') !== false || stripos($lastUserMsg, 'syarat') !== false;
    $csJelaskan = stripos($lastUserMsg, 'jelas') !== false || stripos($lastUserMsg, 'beda') !== false || stripos($lastUserMsg, 'berarti') !== false || stripos($lastUserMsg, 'contoh') !== false;
    $csSalam = stripos($lastUserMsg, 'assalamu') !== false || stripos($lastUserMsg, 'selamat') !== false || stripos($lastUserMsg, 'salam') !== false;
    $csTanyaKebutuhan = stripos($lastUserMsg, 'butuh') !== false || stripos($lastUserMsg, 'perlu') !== false || stripos($lastUserMsg, 'membantu') !== false || stripos($lastUserMsg, 'bantu') !== false;
    $csTerimaKasih = stripos($lastUserMsg, 'terima kasih') !== false || stripos($lastUserMsg, 'sama-sama') !== false;
    $csTutup = stripos($lastUserMsg, 'selesai') !== false || stripos($lastUserMsg, 'tutup') !== false || stripos($lastUserMsg, 'akhiri') !== false;

    // ── Character-based responses ────────────────────────────────

    $responses = [];

    // ─── IBU AMINAH (Tabungan umum) ─────────────────────────────
    if ($char === 'aminah') {
        $responses = [
            'greeting' => [
                "Wa'alaikumsalam. Iya, saya Aminah. Saya ingin pindah tabungan ke bank syariah, yang bebas riba. Bisa dijelaskan perbedaannya?",
                "Wa'alaikumsalam. Terima kasih sambutannya. Saya ibu rumah tangga, punya tabungan di bank konvensional tapi pengin pindah ke yang syariah. Takut ada riba.",
            ],
            'ask_tabungan' => [
                'Saya dengar di bank syariah ada tabungan Wadiah dan Mudharabah. Apa bedanya ya? Yang mana yang cocok untuk saya?',
                'Kalau buka tabungan syariah, apakah ada biaya administrasi bulanan? Soalnya di bank kemarin ada biaya bulanan yang saya kurang suka.',
                'Berapa saldo minimal untuk buka rekening? Saya masih pemula soal bank syariah, maaf kalau banyak tanya.',
                'Kalau menabung di sini, apakah uang saya akan dipakai untuk investasi? Saya pengin yang aman buat biaya sekolah anak.',
                'Oh gitu. Berarti kalau Wadiah itu murni titipan ya? Uang saya aman nggak akan diputar? Kalau Mudharabah bagaimana?',
            ],
            'ask_akad' => [
                'Maaf saya masih awam. Akad itu apa ya? Saya cuma pengin nabung yang halal, nggak kepotong riba.',
                'Oh saya mulai paham. Berarti akad itu semacam perjanjian ya? Kalau untuk tabungan saya, akad apa yang cocok?',
            ],
            'reaction' => [
                'Oh begitu... Saya mulai paham. Jadi kalau saya nabung di sini, uang saya dikelola sesuai syariah ya?',
                'Terima kasih penjelasannya. Saya baru tahu kalau bank syariah beda dengan bank biasa. Jadi uang saya nggak ada bunganya?',
                'Alhamdulillah, senang dengernya. Berarti aman ya buat pendidikan anak-anak saya nanti.',
                'Baik, saya catat. Kalau begitu, bagaimana cara daftarnya? Apakah saya harus datang ke bank?',
            ],
            'provide_data' => [
                'Baik, ini data saya: Nama: Siti Rahmawati. NIK: 3273015208910002. Tgl Lahir: 12-08-1991. Alamat: Jl. Haji Nawi Raya No. 17, Jakarta Selatan.',
                'Tentu, saya sampaikan: Nama: Siti Rahmawati. NIK: 3273015208910002. Tgl Lahir: 12-08-1991. Alamat: Jl. Haji Nawi Raya No. 17, Jakarta Selatan.',
                'Baik, ini: Nama: Siti Rahmawati. NIK: 3273015208910002. Tgl Lahir: 12-08-1991. Alamat: Jl. Haji Nawi Raya No. 17, Jakarta Selatan. Apakah sudah lengkap?',
            ],
            'closing' => [
                'Terima kasih banyak, saya jadi lebih paham. Saya akan siapkan dokumennya dulu.',
                'Baik, terima kasih atas bantuannya. Saya akan datang ke bank untuk daftar. Assalamualaikum.',
            ],
        ];
    }

    // ─── PAK RUDI (UMKM) ──────────────────────────────────────
    elseif ($char === 'rudi') {
        $responses = [
            'greeting' => [
                'Nggih, selamat siang. Saya Rudi, pengusaha bengkel las. Mau tanya soal pembiayaan syariah nggih. Ada yang cocok?',
                'Siang. Saya Rudi, punya bengkel las kecil-kecilan di rumah. Butuh tambahan modal nih, pengin ngembangin usaha.',
            ],
            'ask_umkm' => [
                'Gini lho, saya butuh modal sekitar 50 jutaan buat beli mesin las baru dan nambah bahan. Produk apa yang cocok?',
                'Saya denger-denger di bank syariah ada pembiayaan dengan akad Musyarakah. Itu gimana caranya? Apa saya harus setor modal juga?',
                'Kalau pinjam di sini, jaminannya apa? Saya cuma punya BPKB motor dan sertifikat rumah orang tua.',
                'Tenornya berapa tahun? Saya usahanya lumayan, omzet 10-15 juta sebulan. Kira-kira sanggup ngga ya cicil per bulan?',
                'Terus kalau saya ambil pembiayaan, sistem bagi hasilnya gimana? Saya kurang paham yang syariah ini.',
            ],
            'reaction' => [
                'Oh nggih, saya mulai paham. Berarti saya harus siapkan proposal usaha ya?',
                'Wah berarti sistemnya bukan bunga ya? Tapi bagi hasil dari keuntungan? Kalau lagi sepi usaha gimana?',
                'Nggih, mboten apa-apa. Saya malah senang ada penjelasannya. Saya ini awam soal bank syariah.',
                'Alhamdulillah, terima kasih penjelasannya. Berapa lama kira-kira proses pencairannya?',
            ],
            'provide_data' => [
                'Nggih, ini data saya: Nama: Rudi Hartono. NIK: 3302151404820005. Tgl Lahir: 14-04-1982. Alamat: Dukuh Krajan RT03/05, Kec. Banyudono, Kab. Boyolali.',
                'Baik, saya sampaikan: Nama: Rudi Hartono. NIK: 3302151404820005. Tgl Lahir: 14-04-1982. Alamat: Dukuh Krajan RT03/05, Boyolali.',
            ],
            'closing' => [
                'Nggih, terima kasih. Saya akan siapkan proposal dan dokumennya dulu. Kapan bisa ke bank lagi?',
                'Maturnuwun atas penjelasannya. Saya akan kumpulkan persyaratan dulu nggih.',
            ],
        ];
    }

    // ─── BU SARI (Haji) ─────────────────────────────────────────
    elseif ($char === 'sari') {
        $responses = [
            'greeting' => [
                'Selamat siang. Saya Sari, guru SD. Saya tertarik dengan informasi tabungan haji. Berapa setoran awalnya?',
                'Selamat siang. Saya Sari, PNS guru SD. Saya ingin menanyakan program tabungan haji syariah. Apakah ada?',
            ],
            'ask_haji' => [
                'Saya rencana naik haji dalam 3-5 tahun ke depan. Berkira-kira berapa biaya yang harus saya siapkan?',
                'Apakah ada setoran awal? Terus berapa minimal setoran per bulannya? Saya guru, penghasilan tetap tapi tidak besar.',
                'Kalau nanti sudah mendaftar, apakah uangnya bisa diambil sewaktu-waktu? Soalnya saya khawatir ada keperluan darurat.',
                'Apakah ada dana talangan haji? Bagaimana akadnya? Saya ingin yang sesuai syariat, jangan sampai ada riba.',
                'Kalau saya bandingkan dengan bank konvensional, apa kelebihan tabungan haji syariah? Tolong dijelaskan secara detail.',
            ],
            'reaction' => [
                'Baik, saya catat. Berarti setoran awal Rp 1 juta, lalu setoran Rp 500 ribu per bulan. Berapa lama kira-kira sampai dapat porsi?',
                'Oh, jadi sistemnya akad Wadiah ya? Berarti uang saya dititipkan dan tidak diputar untuk hal-hal yang tidak jelas?',
                'Terima kasih atas penjelasan detailnya. Saya orangnya teliti, maaf jika banyak bertanya. Saya ingin semuanya jelas sebelum memutuskan.',
                'Apakah ada simulasi perhitungannya? Saya ingin lihat berapa total yang terkumpul dalam 5 tahun.',
            ],
            'provide_data' => [
                'Baik, data saya: Nama: Sari Nurhayati. NIK: 3273084512790001. Tgl Lahir: 05-12-1979. Alamat: Perumahan Dosen Griya Asri Blok A7, Jl. Pahlawan No. 88, Bandung.',
                'Tentu: Nama: Sari Nurhayati. NIK: 3273084512790001. Tgl Lahir: 05-12-1979. Alamat: Perumahan Dosen Griya Asri Blok A7, Bandung. Saya guru SD Negeri.',
            ],
            'closing' => [
                'Baik, terima kasih. Saya akan pikirkan dulu dan diskusikan dengan suami. Mungkin minggu depan saya ke bank untuk daftar.',
                'Terima kasih banyak, penjelasannya sangat membantu. Saya akan datang langsung ke bank untuk mendaftar.Tabungan haji.',
            ],
        ];
    }

    // ─── MAS DIMAS (KPR) ───────────────────────────────────────
    elseif ($char === 'dimas') {
        $responses = [
            'greeting' => [
                'Halo, gimana kabarnya? Saya Dimas. Baru nikah nih, lagi cari-cari rumah pertama. Pengin pakai KPR syariah. Boleh minta infonya?',
                'Halo! Saya Dimas, karyawan swasta. Lagi survey KPR syariah buat rumah pertama. Ada yang bisa ditanyakan?',
            ],
            'ask_kpr' => [
                'Gini, saya liat rumah harga 500 jutaan. Kalau pakai KPR syariah, DP-nya berapa persen ya? Terus cicilannya per bulan berapa?',
                'Tenor maksimal berapa tahun? Saya pengin yang ringan-ringan aja cicilannya, jangan sampai memberatkan gaji.',
                'Akadnya pakai murabahah ya? Itu gimana cara kerjanya? Apakah marginnya tetap sampai lunas atau berubah-ubah?',
                'Prosesnya gimana? Apa ribet beda sama KPR konvensional? Dokumen apa aja yang perlu disiapkan?',
                'Wah berarti marginnya tetap ya? Itu udah include sama harga rumah atau terpisah?',
            ],
            'reaction' => [
                'Oh gitu. Berarti DP minimal 10% ya. 50 juta... lumayan juga. Tapi setidaknya angsuran tetap ya, nggak naik-naik?',
                'Oke deh, saya mulai paham. Berarti akad murabahah itu jual beli ya, bank beliin rumahnya dulu baru dijual ke saya dengan margin.',
                'Wah kalau prosesnya 2-3 minggu, cukup cepat juga. Saya kira ribet lama.',
                'Sip, kalau marginnya tetap, saya lebih tenang. Soalnya kalau bunga bank konvensional kan bisa naik turun.',
            ],
            'provide_data' => [
                'Oke ini data saya: Nama: Dimas Ardiansyah Putra. NIK: 3173011008950003. Tgl Lahir: 10-08-1995. Alamat: Apartemen Taman Rasuna, Tower B Lantai 15, Jakarta Selatan.',
                'Tentu: Nama: Dimas Ardiansyah Putra. NIK: 3173011008950003. Tgl Lahir: 10-08-1995. Alamat: Apartemen Taman Rasuna, Jakarta Selatan.',
            ],
            'closing' => [
                'Oke, makasih banget infonya. Lumayan jelas nih. Saya mau diskusi dulu sama istri, nanti saya kabarin lagi.',
                'Sip, terima kasih. Saya jadi lebih paham soal KPR syariah. Nanti saya hubungi lagi kalau sudah siap.',
            ],
        ];
    }

    // ─── IBU YUNI (Bisnis) ─────────────────────────────────────
    elseif ($char === 'yuni') {
        $responses = [
            'greeting' => [
                'Pagi. Saya Yuni, punya bisnis online fashion. Butuh rekening khusus untuk usaha. Info dong.',
                'Selamat pagi. Saya Yuni, pengusaha online shop. Mau pisahin rekening pribadi sama bisnis.',
            ],
            'ask_bisnis' => [
                'Saya jualan baju muslim di Shopee dan Instagram. Omzet 15-30 juta per bulan. Produk rekening bisnis apa yang cocok?',
                'Apakah ada layanan QRIS untuk payment? Saya butuh yang bisa langsung konek ke marketplace.',
                'Biaya admin per bulan berapa? Saya pengin yang efisien, jangan banyak potongan.',
                'Apakah rekening bisnis bisa akses internet banking? Soalnya saya sering transaksi online.',
                'Kalau mau ambil produk bisnis, syaratnya apa? Yang penting cepat karena saya sibuk.',
            ],
            'reaction' => [
                'Oke, berarti ada rekening bisnis syariah dengan fasilitas QRIS. Itu langsung bisa dipakai buat Shopee?',
                'Baik, saya catat. Minimal saldo Rp 500 ribu, gratis biaya admin 3 bulan pertama. Lumayan.',
                'Proses pembukaannya berapa lama? Saya pengin cepat karena transaksi sudah menunggu.',
                'Paham. Kalau begitu saya tertarik. Tolong dipandu pendaftarannya.',
            ],
            'provide_data' => [
                'Baik, data saya: Nama: Yuni Lestari. NIK: 3173026508860004. Tgl Lahir: 25-08-1986. Alamat: Ruko Green Park No. 12, Jl. TB Simatupang, Jakarta Timur.',
                'Tentu: Nama: Yuni Lestari. NIK: 3173026508860004. Tgl Lahir: 25-08-1986. Alamat: Ruko Green Park No. 12, Jakarta Timur.',
            ],
            'closing' => [
                'Baik, terima kasih. Kalau begitu saya akan bawa dokumennya besok ke bank.',
                'Oke, jelas. Saya akan urus pendaftarannya. Terima kasih atas waktunya.',
            ],
        ];
    }

    // ─── PAK HENDRA (Fraud) ────────────────────────────────────
    elseif ($char === 'hendra') {
        $responses = [
            'greeting' => [
                'Selamat siang, saya mau lapor! Ada transaksi mencurigakan di rekening saya. Uang saya berkurang Rp 4.700.000, tolong dibantu!',
                'Siang, saya Pak Hendra. Saya lihat ada transaksi aneh di mobile banking jam 2 malam tadi. Rp 4.700.000. Saya nggak melakukan transaksi itu!',
            ],
            'ask_fraud' => [
                'Saya lihat notifikasinya jam 2 malam, namanya "PT Digital Kreatif". Saya nggak kenal perusahaan itu. Ini penipuan ya?',
                'Apa uang saya bisa kembali? Saya takut habis tabungan saya. Itu uang tabungan saya bertahun-tahun.',
                'Apakah rekening saya aman? Saya khawatir pelaku bisa ambil lagi sisanya. Tolong dibantu blokir atau apa gitu.',
                'Ini gimana ceritanya bisa begini? Saya nggak pernah share password atau OTP ke siapapun.',
                'Apakah saya perlu bikin laporan polisi? Atau cukup lapor ke bank dulu?',
            ],
            'reaction' => [
                'Ya Allah, semoga uang saya bisa kembali. Ini panik banget saya.',
                'Alhamdulillah kalau bisa ditindaklanjuti. Saya sangat khawatir karena ini tabungan keluarga.',
                'Baik, saya catat dulu langkah-langkahnya. Lapor bank, blokir kartu, ganti PIN, lapor polisi.',
                'Apakah prosesnya lama? Berapa hari kira-kira uang saya bisa kembali?',
            ],
            'provide_data' => [
                'Baik, ini data saya: Nama: Hendra Wijaya. NIK: 3173011007740004. Tgl Lahir: 10-07-1974. Alamat: Jl. Bendungan Hilir Raya No. 45, Jakarta Pusat. No Rekening: 7008123456.',
                'Tentu: Nama: Hendra Wijaya. NIK: 3173011007740004. Tgl Lahir: 10-07-1974. Alamat: Jl. Bendungan Hilir Raya No. 45, Jakarta Pusat. No Rekening: 7008123456. Ada yang perlu disampaikan lagi?',
            ],
            'closing' => [
                'Terima kasih banyak atas bantuannya. Saya tunggu kabar selanjutnya. Semoga uang saya bisa kembali.',
                'Alhamdulillah, setidaknya saya sudah lapor dan ada tindakan. Saya akan ke bank besok untuk urus administrasinya.',
            ],
        ];
    }

    // ── Select phase and pick response ─────────────────────────
    // Determine conversation phase based on context
    $phase = 'ask_info'; // default

    if ($csSalam && $exchangeCount <= 2) $phase = 'greeting';
    elseif ($csTerimaKasih || $csTutup) $phase = 'closing';
    elseif ($csTanyaData) {
        $phase = $dataSudahDiberikan ? 'reaction' : 'provide_data';
    } elseif ($csTanyaDokumen) {
        $phase = $dataSudahDiberikan ? 'reaction' : 'provide_data';
    } elseif ($csJelaskan) $phase = 'reaction';
    elseif ($csTanyaKebutuhan) $phase = 'ask_info';
    else {
        // Default: based on exchange count, progress through phases
        if ($exchangeCount <= 3) $phase = 'greeting';
        elseif ($exchangeCount <= 6) $phase = 'ask_info';
        elseif ($exchangeCount <= 10) $phase = 'reaction';
        else $phase = 'closing';
    }

    // Map generic phases to persona-specific keys
    $key = 'reaction';
    if ($phase === 'greeting') {
        if (isset($responses['greeting'])) $key = 'greeting';
    } elseif ($phase === 'ask_info') {
        if ($char === 'aminah') $key = 'ask_tabungan';
        elseif ($char === 'rudi') $key = 'ask_umkm';
        elseif ($char === 'sari') $key = 'ask_haji';
        elseif ($char === 'dimas') $key = 'ask_kpr';
        elseif ($char === 'yuni') $key = 'ask_bisnis';
        elseif ($char === 'hendra') $key = 'ask_fraud';
    } elseif ($phase === 'provide_data') {
        $key = 'provide_data';
    } elseif ($phase === 'reaction') {
        $key = 'reaction';
    } elseif ($phase === 'closing') {
        if (isset($responses['closing'])) $key = 'closing';
    }

    // Pick random response from the selected pool
    $pool = $responses[$key] ?? $responses['reaction'] ?? ['Baik, saya paham. Silakan lanjutkan.'];
    $reply = $pool[array_rand($pool)];

    return $reply;
}
