# 🏦 SmartBank AI — Virtual Laboratory

Aplikasi simulasi perbankan syariah berbasis web untuk pembelajaran interaktif. Dilengkapi dengan simulasi Customer Service, Teller, dan Account Officer, serta fitur deteksi fraud, kompetensi, dan gamifikasi.

## 📸 Gambaran Umum

| Fitur                | Deskripsi                                                       |
| -------------------- | --------------------------------------------------------------- |
| **Simulasi CS**      | Praktek layanan nasabah untuk Customer Service                  |
| **Simulasi Teller**  | Simulasi transaksi teller perbankan                             |
| **Simulasi AO**      | Simulasi Account Officer (analisis pembiayaan)                  |
| **Deteksi Fraud**    | Simulasi identifikasi transaksi mencurigakan                    |
| **Dashboard**        | Monitoring progres siswa dalam bentuk grafik & radar competency |
| **Pusat Kompetensi** | Skill tree & modul pembelajaran                                 |
| **Gamifikasi**       | XP, level, dan riwayat skor simulasi                            |

---

## 🧰 Tech Stack

| Layer           | Teknologi                                                |
| --------------- | -------------------------------------------------------- |
| **Frontend**    | PHP 8+, Tailwind CSS (CDN), JavaScript, Material Symbols |
| **Backend API** | Node.js 18+ (Vercel Serverless Functions)                |
| **Database**    | PostgreSQL (Vercel Postgres / Neon)                      |
| **Auth**        | JWT (jsonwebtoken) + bcryptjs                            |
| **Deploy**      | Vercel                                                   |

---

## 📋 Prasyarat

- **PHP** 8.0+ (untuk frontend)
- **Node.js** 18+ (untuk API Serverless — hanya jika ingin develop API lokal)
- **PostgreSQL** (opsional — untuk development dengan database, atau gunakan mode mock)
- **Composer** (jika ingin menambah package PHP — tidak wajib)
- **Git**

---

## 🚀 Cara Install & Menjalankan

### 1. Clone Repository

```bash
git clone https://github.com/arrafi/soarcecode.git
cd soarcecode
```

### 2. Setup Environment

Salin `.env.example` menjadi `.env` dan isi konfigurasi:

```bash
cp .env.example .env
```

Edit `.env`:

```env
# Database (Vercel Postgres / Neon)
DATABASE_URL="postgres://user:password@ep-xxx.aws.neon.tech/neondb?sslmode=require"

# JWT Authentication
JWT_SECRET="buat-string-acak-minimal-32-karakter"
JWT_EXPIRY="7d"

# API Proxy
AI_API_ENDPOINT="http://localhost:20128/v1"
AI_API_KEY=""
AI_MODEL="claude-Fabel-5"

# App
APP_NAME="SmartBank AI Virtual Laboratory"
APP_URL="http://localhost:8000"
```

### 3. Install Dependencies (Node.js API)

> **Catatan:** Bagian ini hanya diperlukan jika menjalankan API backend secara lokal. Untuk mode frontend-only atau Vercel deploy, lewati langkah ini.

```bash
# Di dalam direktori project (tanpa package.json — buat package.json manual)
npm init -y
npm install @vercel/postgres pg jsonwebtoken bcryptjs
```

Atau jika ingin menjalankan API via Vercel CLI:

```bash
npm install -g vercel
vercel dev
```

### 4. Setup Database

#### Opsi A: PostgreSQL (Production)

1. Buat database di [Neon](https://neon.tech) atau Vercel Postgres.
2. Jalankan migrasi:

**Via Vercel CLI:**

```bash
vercel env add DATABASE_URL
```

**Manual di PSQL:**

```bash
psql "$DATABASE_URL" -f db/migrations/001_initial.sql
psql "$DATABASE_URL" -f db/migrations/002_seed_admin.sql
```

#### Opsi B: Mock Database (Development — tanpa DB)

Aplikasi akan berjalan tanpa database nyata. Semua operasi db akan menggunakan mock pool (no-op). Data tetap tersimpan di `localStorage` browser.

### 5. Jalankan Aplikasi

#### Mode Development (Frontend Only — PHP Built-in Server)

```bash
# Terminal 1: PHP Server (Frontend)
php -S localhost:8000
```

Buka browser: **http://localhost:8000**

Semua akses login menggunakan `localStorage` (mode client-side).  
Default akun untuk testing:

- **Siswa:** Daftar langsung dari halaman login
- **Admin:** Daftar langsung dari halaman login, atau gunakan akun yang sudah didaftarkan

#### Mode Development (Fullstack — Dengan Vercel CLI)

```bash
# Terminal 1: Vercel Dev (menjalankan frontend + API sekaligus)
vercel dev
```

Buka browser: **http://localhost:3000**

### 6. Login

1. Buka `http://localhost:8000` atau `http://localhost:3000`
2. **Siswa:** Klik "Daftar" untuk registrasi, lalu login
3. **Admin:** Register dengan role admin, atau gunakan akun yang sudah ada

---

## 🔧 Struktur Direktori

```
soarcecode/
├── Login/               # Halaman login (siswa & admin)
├── Dashboard_Siswa/     # Dashboard utama (admin & siswa)
├── Simulasi/            # Simulasi CS, Teller, AO
├── Pusat_Kompetensi/    # Skill tree & kompetensi
├── Riwayat/             # Riwayat simulasi
├── Setting/             # Pengaturan akun
├── api/                 # Vercel Serverless Functions (Node.js)
│   ├── auth/            # Login, register, me
│   ├── simulasi/        # Riwayat simulasi
│   ├── gamification/    # XP, stats
│   └── ...
├── middleware/           # JWT auth middleware (Node.js)
├── db/                  # Koneksi database & migrasi SQL
├── includes/            # PHP partials (header, sidebar, dll)
├── assets/              # JS & CSS client-side
├── .env.example         # Template environment variables
├── vercel.json          # Konfigurasi deploy Vercel
└── README.md            # Yang ini
```

---

## 🌐 Deploy ke Vercel

### 1. Push ke GitHub

```bash
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/username/soarcecode.git
git push -u origin main
```

### 2. Deploy via Vercel Dashboard

1. Buka [vercel.com](https://vercel.com) → **Add New Project**
2. Import repository `soarcecode`
3. **Framework Preset:** Pilih **Other**
4. **Build Command:** Kosongkan (biarkan default)
5. **Output Directory:** `.`
6. Tambahkan **Environment Variables:**
   | Variable       | Value                           |
   | -------------- | ------------------------------- |
   | `DATABASE_URL` | `postgres://...` (dari Neon)    |
   | `JWT_SECRET`   | String acak minimal 32 karakter |
   | `JWT_EXPIRY`   | `7d`                            |
7. Klik **Deploy**

### 3. Setup Database Production

Setelah deploy, koneksikan Vercel Postgres atau buat database di Neon:

```bash
# Migrasi via terminal
psql "$DATABASE_URL" -f db/migrations/001_initial.sql
psql "$DATABASE_URL" -f db/migrations/002_seed_admin.sql
```

### 4. Selesai

Aplikasi bisa diakses di `https://soarcecode.vercel.app`

---

## ⚙️ Konfigurasi AI (Opsional)

Aplikasi bisa dijalankan dengan atau tanpa AI API:

### Tanpa API Key (Default)

Simulasi menggunakan respons statis/mock yang sudah disediakan — aplikasi tetap berfungsi penuh.

### Dengan API Key

1. Buka halaman simulasi (CS / Teller / AO)
2. Klik ikon ⚙️ di pojok kanan atas
3. Masukkan **API Key** (DeepSeek atau 9Router/local proxy)
4. Simpan

### Proxy Lokal (9Router)

Untuk development tanpa biaya API, bisa menggunakan 9Router local proxy:

1. Jalankan 9Router local proxy di port `20128`
2. Set endpoint di konfigurasi: `http://localhost:20128/v1`
3. Biarkan API Key kosong

---

## 🔒 Keamanan

- ✅ JWT Authentication untuk API endpoint
- ✅ Password di-hash dengan bcrypt
- ✅ API key tidak dikirim ke client (via proxy backend)
- ✅ Input validation di semua endpoint
- ✅ CORS & security headers via `vercel.json`
- ❌ **Tidak ada hardcoded credentials** — semua via environment variable

---

## 📄 Lisensi

Hak cipta oleh pengembang. Digunakan untuk keperluan pendidikan dan simulasi pembelajaran.
