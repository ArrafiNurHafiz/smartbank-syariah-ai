/**
 * SmartBank AI — Simulation History API
 *
 * GET  /api/simulasi/riwayat?page=1&limit=20&role=cs  — list riwayat
 * POST /api/simulasi/riwayat                             — save new entry
 * GET  /api/simulasi/riwayat/:id                         — get single entry
 */

const { query, queryMany, queryOne } = require("../../db");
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

    // ─── GET /api/simulasi/riwayat — list ──────────────
    if (req.method === "GET") {
      const page = Math.max(1, parseInt(req.query?.page) || 1);
      const limit = Math.min(50, Math.max(1, parseInt(req.query?.limit) || 20));
      const offset = (page - 1) * limit;
      const roleFilter = req.query?.role || "";

      let whereClause = "WHERE user_id = $1";
      const params = [user.sub];

      if (roleFilter && ["cs", "teller", "ao"].includes(roleFilter)) {
        whereClause += " AND role = $2";
        params.push(roleFilter);
      }

      // Get total count
      const countResult = await queryOne(
        `SELECT COUNT(*) as total FROM simulasi_riwayat ${whereClause}`,
        params,
      );
      const total = parseInt(countResult?.total || "0");

      // Get paginated results
      params.push(limit, offset);
      const rows = await queryMany(
        `SELECT id, role, scenario, skor, xp_gained, level, status, durasi, chat_count, created_at
                 FROM simulasi_riwayat ${whereClause}
                 ORDER BY created_at DESC
                 LIMIT $${params.length - 1} OFFSET $${params.length}`,
        params,
      );

      res
        .status(200)
        .json(
          success(rows, { total, page, limit, pages: Math.ceil(total / limit) })
            .body,
        );
      return;
    }

    // ─── POST /api/simulasi/riwayat — save ─────────────
    if (req.method === "POST") {
      const data = req.body || {};
      const required = ["role", "skor"];
      for (const field of required) {
        if (data[field] === undefined || data[field] === null) {
          res
            .status(400)
            .json(error("VALIDATION", `Field '${field}' wajib diisi.`).body);
          return;
        }
      }

      // Save to database (dedup by client_id if provided)
      const result = await queryOne(
        `INSERT INTO simulasi_riwayat
                 (user_id, role, scenario, skor, kepatuhan, komunikasi, ketelitian,
                  xp_gained, level, durasi, chat_count, status, feedback, detail, komponen, chat_log, client_id)
                 VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10, $11, $12, $13, $14, $15, $16, $17)
                 ON CONFLICT (client_id) WHERE client_id != '' DO UPDATE SET
                  skor = EXCLUDED.skor, status = EXCLUDED.status, feedback = EXCLUDED.feedback
                 RETURNING id`,
        [
          user.sub,
          data.role || "cs",
          data.scenario || "",
          Math.min(100, Math.max(0, data.skor)),
          data.kepatuhan || 0,
          data.komunikasi || 0,
          data.ketelitian || 0,
          data.xp || 0,
          data.level || 1,
          data.durasi || 0,
          data.chat_count || 0,
          data.status || "Berhasil",
          data.feedback || "",
          JSON.stringify(data.detail || {}),
          JSON.stringify(data.komponen || {}),
          JSON.stringify(data.chat_log || []),
          data.client_id || "",
        ],
      );

      res.status(201).json(success({ id: result.id }).body);
      return;
    }

    res.status(405).json(error("METHOD_NOT_ALLOWED", null, 405).body);
  } catch (err) {
    console.error("[API:Riwayat] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
