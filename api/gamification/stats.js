/**
 * SmartBank AI — Gamification Stats API
 *
 * GET  /api/gamification/stats       — get XP, level, radar, skills
 * POST /api/gamification/stats       — update XP after simulation
 */

const { query, queryOne, queryMany } = require("../../db");
const { authenticate, success, error } = require("../../middleware/auth");

module.exports = async (req, res) => {
  res.setHeader("Access-Control-Allow-Origin", "*");
  res.setHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
  res.setHeader("Access-Control-Allow-Headers", "Content-Type, Authorization");

  if (req.method === "OPTIONS") {
    res.status(204).end();
    return;
  }

  try {
    const { user, error: authError } = authenticate(req);
    if (authError) {
      res.status(401).json(error(authError.code, authError.message, 401).body);
      return;
    }

    // ─── GET ────────────────────────────────────────────
    if (req.method === "GET") {
      const gamification = await queryOne(
        "SELECT * FROM gamification WHERE user_id = $1",
        [user.sub],
      );
      const radar = await queryOne(
        "SELECT * FROM radar_scores WHERE user_id = $1",
        [user.sub],
      );
      const skills = await queryMany(
        "SELECT * FROM skill_tree WHERE user_id = $1 ORDER BY skill_id",
        [user.sub],
      );

      res.status(200).json(
        success({
          gamification: gamification || {
            xp_total: 0,
            level: 1,
            simulasi_count: 0,
            skor_rata: 0,
          },
          radar: radar || null,
          skills: skills || [],
        }).body,
      );
      return;
    }

    // ─── POST /api/gamification/stats — update stats ────
    if (req.method === "POST") {
      const data = req.body || {};

      // Update gamification
      if (data.xp_add !== undefined) {
        await query(
          `INSERT INTO gamification (user_id, xp_total, level)
                     VALUES ($1, $2, $3)
                     ON CONFLICT (user_id) DO UPDATE SET
                         xp_total = gamification.xp_total + $2,
                         level = GREATEST(gamification.level, $3),
                         simulasi_count = gamification.simulasi_count + 1,
                         updated_at = now()`,
          [user.sub, data.xp_add || 0, data.level || 1],
        );
      }

      // Update radar scores
      if (data.radar) {
        const r = data.radar;
        await query(
          `INSERT INTO radar_scores (user_id, murabahah, mudharabah, musyarakah, kepatuhan, global_score, score_level_1, score_level_2, score_level_3, score_level_4, score_level_5)
                     VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10, $11)
                     ON CONFLICT (user_id) DO UPDATE SET
                         murabahah = GREATEST(radar_scores.murabahah, $2),
                         mudharabah = GREATEST(radar_scores.mudharabah, $3),
                         musyarakah = GREATEST(radar_scores.musyarakah, $4),
                         kepatuhan = GREATEST(radar_scores.kepatuhan, $5),
                         global_score = $6,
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

      res.status(200).json(success({ updated: true }).body);
      return;
    }

    res.status(405).json(error("METHOD_NOT_ALLOWED", null, 405).body);
  } catch (err) {
    console.error("[API:Gamification] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
