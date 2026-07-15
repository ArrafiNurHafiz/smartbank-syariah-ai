/**
 * SmartBank AI — Help Messages API
 *
 * GET  /api/help/messages?page=1&limit=20  — list messages (admin only)
 * POST /api/help/messages                   — submit a help message
 * DEL  /api/help/messages?id=xxx            — delete a message (admin only)
 */

const { queryOne, queryMany } = require("../../db");
const {
  authenticate,
  requireAdmin,
  success,
  error,
} = require("../../middleware/auth");

module.exports = async (req, res) => {
  res.setHeader("Access-Control-Allow-Origin", "*");
  res.setHeader("Access-Control-Allow-Methods", "GET, POST, DELETE, OPTIONS");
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

    // ─── GET — admin only ───────────────────────────────
    if (req.method === "GET") {
      const adminError = requireAdmin(user);
      if (adminError) {
        res
          .status(403)
          .json(error(adminError.code, adminError.message, 403).body);
        return;
      }

      const page = Math.max(1, parseInt(req.query?.page) || 1);
      const limit = Math.min(50, Math.max(1, parseInt(req.query?.limit) || 20));
      const offset = (page - 1) * limit;

      const countResult = await queryOne(
        "SELECT COUNT(*) as total FROM help_messages",
      );
      const total = parseInt(countResult?.total || "0");

      const messages = await queryMany(
        `SELECT hm.id, hm.text, hm.type, hm.category, hm.created_at,
                        u.display_name as user_name
                 FROM help_messages hm
                 LEFT JOIN users u ON hm.user_id = u.id
                 ORDER BY hm.created_at DESC
                 LIMIT $1 OFFSET $2`,
        [limit, offset],
      );

      res.status(200).json(success(messages, { total, page, limit }).body);
      return;
    }

    // ─── POST — submit message ──────────────────────────
    if (req.method === "POST") {
      const { text, type, category } = req.body || {};
      if (!text) {
        res.status(400).json(error("VALIDATION", "text wajib diisi.").body);
        return;
      }

      await queryOne(
        "INSERT INTO help_messages (user_id, text, type, category) VALUES ($1, $2, $3, $4)",
        [user.sub, text, type || "custom", category || ""],
      );

      res.status(201).json(success({ sent: true }).body);
      return;
    }

    // ─── DELETE — admin only ────────────────────────────
    if (req.method === "DELETE") {
      const adminError = requireAdmin(user);
      if (adminError) {
        res
          .status(403)
          .json(error(adminError.code, adminError.message, 403).body);
        return;
      }

      const id = req.query?.id;
      if (!id) {
        res
          .status(400)
          .json(error("VALIDATION", "id query param wajib diisi.").body);
        return;
      }

      await queryOne("DELETE FROM help_messages WHERE id = $1", [id]);
      res.status(200).json(success({ deleted: true }).body);
      return;
    }

    res.status(405).json(error("METHOD_NOT_ALLOWED", null, 405).body);
  } catch (err) {
    console.error("[API:Help] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
