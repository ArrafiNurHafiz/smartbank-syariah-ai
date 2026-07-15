-- SmartBank AI Virtual Laboratory
-- Migration 002: Seed Admin User & Default Content
-- Requires: 001_initial.sql

-- Seed admin user
-- Password: admin123 (bcrypt hash)
INSERT INTO users (username, password_hash, role, display_name, institution)
VALUES (
    'admin',
    '$2a$12$LJ3m4ys3Lg3YOCwLpZqOYeVvxqKsD5xV5xV5xV5xV5xV5xV5xV5u',
    'admin',
    'Administrator',
    'SmartBank AI'
) ON CONFLICT (username) DO NOTHING;

-- Seed admin profile
INSERT INTO profiles (user_id, role_simulasi, language, theme)
SELECT id, 'Customer Service', 'id', 'dark'
FROM users WHERE username = 'admin'
ON CONFLICT (user_id) DO NOTHING;

-- Seed admin gamification
INSERT INTO gamification (user_id, xp_total, level)
SELECT id, 0, 1
FROM users WHERE username = 'admin'
ON CONFLICT (user_id) DO NOTHING;

-- Seed default admin content
INSERT INTO admin_content (key, value) VALUES
(
    'admin_dashboard_config',
    '{
        "supervisor": {
            "text": "Selamat datang di dashboard admin SmartBank AI.",
            "observasi": "Pantau perkembangan siswa secara real-time.",
            "rekomendasi": "Gunakan fitur broadcast untuk mengirim pengumuman.",
            "catatan": "Data diperbarui setiap kali siswa menyelesaikan simulasi.",
            "target": "Target minggu ini: 20 simulasi aktif."
        },
        "profile": {
            "role": "Administrator",
            "points": "0 XP"
        }
    }'
) ON CONFLICT (key) DO NOTHING;
