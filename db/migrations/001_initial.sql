-- SmartBank AI Virtual Laboratory
-- Migration 001: Initial Schema
-- PostgreSQL via Vercel Postgres / Neon

-- ============================================================
-- EXTENSIONS
-- ============================================================
CREATE EXTENSION IF NOT EXISTS "pgcrypto";       -- gen_random_uuid()
CREATE EXTENSION IF NOT EXISTS "citext";          -- case-insensitive text

-- ============================================================
-- USERS
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id              UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    username        CITEXT UNIQUE NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,
    role            VARCHAR(20) NOT NULL DEFAULT 'student'
                    CHECK (role IN ('student', 'admin')),
    display_name    VARCHAR(100) NOT NULL DEFAULT '',
    institution     VARCHAR(200) NOT NULL DEFAULT '',
    photo_url       TEXT NOT NULL DEFAULT '',
    is_active       BOOLEAN NOT NULL DEFAULT true,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT now(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_users_username ON users (username);
CREATE INDEX idx_users_role ON users (role);

-- ============================================================
-- PROFILES (extended user preferences)
-- ============================================================
CREATE TABLE IF NOT EXISTS profiles (
    id              UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id         UUID NOT NULL UNIQUE REFERENCES users(id) ON DELETE CASCADE,
    role_simulasi   VARCHAR(50) NOT NULL DEFAULT 'Customer Service',
    difficulty      VARCHAR(20) NOT NULL DEFAULT 'Beginner',
    language        VARCHAR(5) NOT NULL DEFAULT 'id',
    theme           VARCHAR(10) NOT NULL DEFAULT 'dark',
    ai_preferences  JSONB NOT NULL DEFAULT '{}',
    created_at      TIMESTAMPTZ NOT NULL DEFAULT now(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_profiles_user ON profiles (user_id);

-- ============================================================
-- SIMULASI RIWAYAT (simulation history)
-- ============================================================
CREATE TABLE IF NOT EXISTS simulasi_riwayat (
    id              UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id         UUID NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    role            VARCHAR(20) NOT NULL DEFAULT 'cs'
                    CHECK (role IN ('cs', 'teller', 'ao')),
    scenario        VARCHAR(100) NOT NULL DEFAULT '',
    skor            INTEGER NOT NULL DEFAULT 0 CHECK (skor >= 0 AND skor <= 100),
    kepatuhan       INTEGER NOT NULL DEFAULT 0 CHECK (kepatuhan >= 0 AND kepatuhan <= 100),
    komunikasi      INTEGER NOT NULL DEFAULT 0 CHECK (komunikasi >= 0 AND komunikasi <= 100),
    ketelitian      INTEGER NOT NULL DEFAULT 0 CHECK (ketelitian >= 0 AND ketelitian <= 100),
    xp_gained       INTEGER NOT NULL DEFAULT 0,
    level           INTEGER NOT NULL DEFAULT 1,
    durasi          INTEGER NOT NULL DEFAULT 0,  -- seconds
    chat_count      INTEGER NOT NULL DEFAULT 0,
    status          VARCHAR(30) NOT NULL DEFAULT 'Berhasil'
                    CHECK (status IN ('Berhasil', 'Perlu Perbaikan')),
    feedback        TEXT NOT NULL DEFAULT '',
    detail          JSONB NOT NULL DEFAULT '{}',
    komponen        JSONB NOT NULL DEFAULT '{}',
    chat_log        JSONB NOT NULL DEFAULT '[]',
    client_id       VARCHAR(100) NOT NULL DEFAULT '',  -- for dedup during migration
    created_at      TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_riwayat_user_id ON simulasi_riwayat (user_id);
CREATE INDEX idx_riwayat_created ON simulasi_riwayat (user_id, created_at DESC);
CREATE INDEX idx_riwayat_role ON simulasi_riwayat (role);
CREATE INDEX idx_riwayat_client ON simulasi_riwayat (client_id);

-- ============================================================
-- GAMIFICATION (XP, level, aggregated stats)
-- ============================================================
CREATE TABLE IF NOT EXISTS gamification (
    id                  UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id             UUID NOT NULL UNIQUE REFERENCES users(id) ON DELETE CASCADE,
    xp_total            INTEGER NOT NULL DEFAULT 0,
    level               INTEGER NOT NULL DEFAULT 1,
    simulasi_count      INTEGER NOT NULL DEFAULT 0,
    skor_rata           INTEGER NOT NULL DEFAULT 0,
    peringatan_syariah  INTEGER NOT NULL DEFAULT 0,
    fraud_terdeteksi    INTEGER NOT NULL DEFAULT 0,
    created_at          TIMESTAMPTZ NOT NULL DEFAULT now(),
    updated_at          TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_gamification_user ON gamification (user_id);

-- ============================================================
-- SKILL TREE (per-user skill progress)
-- ============================================================
CREATE TABLE IF NOT EXISTS skill_tree (
    id              UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id         UUID NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    skill_id        VARCHAR(50) NOT NULL,
    title           VARCHAR(100) NOT NULL DEFAULT '',
    filled_dots     INTEGER NOT NULL DEFAULT 0 CHECK (filled_dots >= 0 AND filled_dots <= 4),
    status          VARCHAR(30) NOT NULL DEFAULT 'Belum'
                    CHECK (status IN ('Belum', 'Berjalan', 'Mahir')),
    created_at      TIMESTAMPTZ NOT NULL DEFAULT now(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT now(),
    UNIQUE (user_id, skill_id)
);

CREATE INDEX idx_skill_tree_user ON skill_tree (user_id);

-- ============================================================
-- RADAR SCORES (competency radar chart data)
-- ============================================================
CREATE TABLE IF NOT EXISTS radar_scores (
    id              UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id         UUID NOT NULL UNIQUE REFERENCES users(id) ON DELETE CASCADE,
    murabahah       INTEGER NOT NULL DEFAULT 0 CHECK (murabahah >= 0 AND murabahah <= 100),
    mudharabah      INTEGER NOT NULL DEFAULT 0 CHECK (mudharabah >= 0 AND mudharabah <= 100),
    musyarakah      INTEGER NOT NULL DEFAULT 0 CHECK (musyarakah >= 0 AND musyarakah <= 100),
    kepatuhan       INTEGER NOT NULL DEFAULT 0 CHECK (kepatuhan >= 0 AND kepatuhan <= 100),
    global_score    INTEGER NOT NULL DEFAULT 0 CHECK (global_score >= 0 AND global_score <= 100),
    score_level_1   INTEGER NOT NULL DEFAULT 0,
    score_level_2   INTEGER NOT NULL DEFAULT 0,
    score_level_3   INTEGER NOT NULL DEFAULT 0,
    score_level_4   INTEGER NOT NULL DEFAULT 0,
    score_level_5   INTEGER NOT NULL DEFAULT 0,
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_radar_user ON radar_scores (user_id);

-- ============================================================
-- SCENARIO STATE (active simulation session)
-- ============================================================
CREATE TABLE IF NOT EXISTS scenario_state (
    id                  UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id             UUID NOT NULL UNIQUE REFERENCES users(id) ON DELETE CASCADE,
    current_role        VARCHAR(20) NOT NULL DEFAULT '',
    current_scenario    JSONB NOT NULL DEFAULT '{}',
    cs_verif_progress   JSONB NOT NULL DEFAULT '{}',
    teller_validasi     JSONB NOT NULL DEFAULT '{}',
    ao_analisis_5c      JSONB NOT NULL DEFAULT '{}',
    ao_dokumen_verif    JSONB NOT NULL DEFAULT '[]',
    ao_keputusan        JSONB NOT NULL DEFAULT '{}',
    chat_history        JSONB NOT NULL DEFAULT '[]',
    data_nasabah        JSONB NOT NULL DEFAULT '{}',
    start_time          TIMESTAMPTZ,
    updated_at          TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_scenario_user ON scenario_state (user_id);

-- ============================================================
-- ADMIN CONTENT (dynamic content from admin dashboard)
-- ============================================================
CREATE TABLE IF NOT EXISTS admin_content (
    id              UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    key             VARCHAR(100) NOT NULL UNIQUE,
    value           JSONB NOT NULL DEFAULT '{}',
    created_at      TIMESTAMPTZ NOT NULL DEFAULT now(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_admin_content_key ON admin_content (key);

-- ============================================================
-- HELP MESSAGES (user-submitted help requests)
-- ============================================================
CREATE TABLE IF NOT EXISTS help_messages (
    id              UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id         UUID REFERENCES users(id) ON DELETE SET NULL,
    text            TEXT NOT NULL,
    type            VARCHAR(20) NOT NULL DEFAULT 'custom',
    category        VARCHAR(100) NOT NULL DEFAULT '',
    created_at      TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_help_user ON help_messages (user_id);
CREATE INDEX idx_help_created ON help_messages (created_at DESC);
