/**
 * SmartBank AI — Import Migration API
 *
 * POST /api/migrate/from-local-storage
 * Body: { data: { riwayat, gamification, skills, radar, profile, scenario } }
 *
 * Menerima data dari localStorage client dan menyimpannya ke PostgreSQL.
 * Client memanggil endpoint ini setelah user mengklik "Migrasi Data".
 */

const { query } = require("../../db");
const { authenticate, success, error } = require("../../middleware/auth");

module.exports = async (req, res) => {
  res.setHeader("Access-Control-Allow-Origin", "*");
  res.setHeader("Access-Control-Allow-Methods", "POST, OPTIONS");
  res.setHeader("Access-Control-Allow-Headers", "Content-Type, Authorization");

  if (req.method === "OPTIONS") {
    res.status(204).end();
    return;
  }
  if (req.method !== "POST") {
    res.status(405).json(error("METHOD_NOT_ALLOWED", null, 405).body);
    return;
  }

  try {
    const { user, error: authError } = authenticate(req);
    if (authError) {
      res.status(401).json(error(authError.code, authError.message, 401).body);
      return;
    }

    const { data } = req.body || {};
    if (!data) {
      res.status(400).json(error("VALIDATION", "data wajib diisi.").body);
      return;
    }

    let imported = { riwayat: 0, skills: 0, skipped: 0 };

    // ─── Import simulation history ──────────────────────
    if (data.riwayat && Array.isArray(data.riwayat)) {
      for (const entry of data.riwayat) {
        // Check if already imported (by client_id)
        if (!entry.client_id && !entry.id) {
          imported.skipped++;
          continue;
        }
        const clientId =
          entry.client_id ||
          entry.id ||
          `legacy_${Date.now()}_${Math.random().toString(36).slice(2, 6)}`;

        await query(
          `INSERT INTO simulasi_riwayat
                     (user_id, role, scenario, skor, kepatuhan, komunikasi, ketelitian,
                      xp_gained, level, durasi, chat_count, status, feedback, detail, komponen, chat_log, client_id, created_at)
                     VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10, $11, $12, $13, $14, $15, $16, $17, $18)
                     ON CONFLICT (client_id) WHERE client_id != '' DO NOTHING`,
          [
            user.sub,
            entry.role || "cs",
            entry.scenario || "",
            Math.min(100, Math.max(0, entry.skor || 0)),
            entry.kepatuhan || 0,
            entry.komunikasi || 0,
            entry.ketelitian || 0,
            entry.xp || entry.xp_gained || 0,
            entry.level || 1,
            entry.durasi || 0,
            entry.chat_count || 0,
            entry.status || "Berhasil",
            entry.feedback || "",
            JSON.stringify(entry.detail || {}),
            JSON.stringify(entry.komponen || {}),
            JSON.stringify(entry.chat_log || []),
            clientId,
            entry.tanggal || entry.created_at || new Date().toISOString(),
          ],
        );
        imported.riwayat++;
      }
    }

    // ─── Import gamification ────────────────────────────
    if (data.gamification) {
      const g = data.gamification;
      await query(
        `INSERT INTO gamification (user_id, xp_total, level, simulasi_count, skor_rata)
                 VALUES ($1, $2, $3, $4, $5)
                 ON CONFLICT (user_id) DO UPDATE SET
                     xp_total = GREATEST(gamification.xp_total, $2),
                     level = GREATEST(gamification.level, $3),
                     simulasi_count = gamification.simulasi_count + $4,
                     skor_rata = CASE
                         WHEN gamification.skor_rata = 0 THEN $5
                         ELSE (gamification.skor_rata + $5) / 2
                     END,
                     updated_at = now()`,
        [
          user.sub,
          g.xp_total || 0,
          g.level || 1,
          g.simulasi_count || 0,
          g.skor_rata || 0,
        ],
      );
    }

    // ─── Import radar scores ────────────────────────────
    if (data.radar) {
      const r = data.radar;
      await query(
        `INSERT INTO radar_scores (user_id, murabahah, mudharabah, musyarakah, kepatuhan, global_score,
                    score_level_1, score_level_2, score_level_3, score_level_4, score_level_5)
                 VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10, $11)
                 ON CONFLICT (user_id) DO UPDATE SET
                     murabahah = GREATEST(radar_scores.murabahah, $2),
                     mudharabah = GREATEST(radar_scores.mudharabah, $3),
                     musyarakah = GREATEST(radar_scores.musyarakah, $4),
                     kepatuhan = GREATEST(radar_scores.kepatuhan, $5),
                     global_score = GREATEST(radar_scores.global_score, $6),
                     score_level_1 = GREATEST(radar_scores.score_level_1, $7),
                     score_level_2 = GREATEST(radar_scores.score_level_2, $8),
                     score_level_3 = GREATEST(radar_scores.score_level_3, $9),
                     score_level_4 = GREATEST(radar_scores.score_level_4, $10),
                     score_level_5 = GREATEST(radar_scores.score_level_5, $11),
                     updated_at = now()`,
        [
          user.sub,
          r.murabahah || 0,
          r.mudharabah || 0,
          r.musyarakah || 0,
          r.kepatuhan || 0,
          r.global || 0,
          r.score_1 || 0,
          r.score_2 || 0,
          r.score_3 || 0,
          r.score_4 || 0,
          r.score_5 || 0,
        ],
      );
    }

    // ─── Import skills ──────────────────────────────────
    if (data.skills && Array.isArray(data.skills)) {
      for (const skill of data.skills) {
        await query(
          `INSERT INTO skill_tree (user_id, skill_id, title, filled_dots, status)
                     VALUES ($1, $2, $3, $4, $5)
                     ON CONFLICT (user_id, skill_id) DO UPDATE SET
                         filled_dots = GREATEST(skill_tree.filled_dots, $4),
                         status = CASE
                             WHEN $4 >= 3 THEN 'Mahir'
                             WHEN $4 >= 1 THEN 'Berjalan'
                             ELSE skill_tree.status
                         END,
                         updated_at = now()`,
          [
            user.sub,
            skill.skill_id || skill.id,
            skill.title || "",
            skill.filled_dots || 0,
            skill.status || "Belum",
          ],
        );
        imported.skills++;
      }
    }

    res.status(200).json(success({ imported }));
  } catch (err) {
    console.error("[API:Migrate] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
