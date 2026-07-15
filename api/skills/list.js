/**
 * SmartBank AI — Skills API
 *
 * GET  /api/skills/list                  — get skill tree
 * POST /api/skills/list                  — update skill XP
 */

const { queryMany, queryOne } = require("../../db");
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
      const skills = await queryMany(
        "SELECT skill_id, title, filled_dots, status FROM skill_tree WHERE user_id = $1 ORDER BY skill_id",
        [user.sub],
      );

      // If no skills exist yet, return default skill list
      if (skills.length === 0) {
        const defaults = [
          { skill_id: "skill_1", title: "Murabahah" },
          { skill_id: "skill_2", title: "Musyarakah" },
          { skill_id: "skill_3", title: "Mudharabah" },
          { skill_id: "skill_4", title: "Wadiah" },
          { skill_id: "skill_5", title: "Ijarah" },
          { skill_id: "skill_6", title: "AML & Compliance" },
          { skill_id: "skill_7", title: "Auditor Syariah" },
          { skill_id: "skill_8", title: "Financing Analyst" },
        ];
        res.status(200).json(
          success(
            defaults.map((s) => ({
              ...s,
              filled_dots: 0,
              status: "Belum",
            })),
          ).body,
        );
        return;
      }

      res.status(200).json(success(skills).body);
      return;
    }

    // ─── POST — update skill XP ─────────────────────────
    if (req.method === "POST") {
      const { skill_id, filled_dots, status, title } = req.body || {};

      if (!skill_id) {
        res.status(400).json(error("VALIDATION", "skill_id wajib diisi.").body);
        return;
      }

      await queryOne(
        `INSERT INTO skill_tree (user_id, skill_id, title, filled_dots, status)
                 VALUES ($1, $2, $3, $4, $5)
                 ON CONFLICT (user_id, skill_id) DO UPDATE SET
                     filled_dots = GREATEST(skill_tree.filled_dots, $4),
                     status = CASE
                         WHEN $4 >= 3 THEN 'Mahir'
                         WHEN $4 >= 1 THEN 'Berjalan'
                         ELSE skill_tree.status
                     END,
                     title = COALESCE(NULLIF($3, ''), skill_tree.title),
                     updated_at = now()`,
        [user.sub, skill_id, title || "", filled_dots || 0, status || "Belum"],
      );

      res.status(200).json(success({ updated: true }).body);
      return;
    }

    res.status(405).json(error("METHOD_NOT_ALLOWED", null, 405).body);
  } catch (err) {
    console.error("[API:Skills] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
