/**
 * SmartBank AI — Admin Content API
 *
 * GET  /api/admin/content        — get all admin content
 * GET  /api/admin/content?key=xxx — get specific content by key
 * PUT  /api/admin/content        — update/create content
 * DEL  /api/admin/content?key=xxx — delete content by key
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
  res.setHeader("Access-Control-Allow-Methods", "GET, PUT, DELETE, OPTIONS");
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
      const key = req.query?.key;
      if (key) {
        const content = await queryOne(
          "SELECT key, value, updated_at FROM admin_content WHERE key = $1",
          [key],
        );
        res.status(200).json(success(content || null).body);
      } else {
        const contents = await queryMany(
          "SELECT key, value, updated_at FROM admin_content ORDER BY key",
        );
        // Convert array to object for easier frontend consumption
        const result = {};
        for (const c of contents) {
          result[c.key] = c.value;
        }
        res.status(200).json(success(result).body);
      }
      return;
    }

    // ─── PUT — upsert content ──────────────────────────
    if (req.method === "PUT") {
      const adminError = requireAdmin(user);
      if (adminError) {
        res
          .status(403)
          .json(error(adminError.code, adminError.message, 403).body);
        return;
      }

      const { key, value } = req.body || {};
      if (!key) {
        res.status(400).json(error("VALIDATION", "key wajib diisi.").body);
        return;
      }

      await queryOne(
        `INSERT INTO admin_content (key, value) VALUES ($1, $2)
                 ON CONFLICT (key) DO UPDATE SET value = $2, updated_at = now()`,
        [key, JSON.stringify(value || {})],
      );

      res.status(200).json(success({ updated: true }).body);
      return;
    }

    // ─── DELETE ─────────────────────────────────────────
    if (req.method === "DELETE") {
      const adminError = requireAdmin(user);
      if (adminError) {
        res
          .status(403)
          .json(error(adminError.code, adminError.message, 403).body);
        return;
      }

      const key = req.query?.key;
      if (!key) {
        res
          .status(400)
          .json(error("VALIDATION", "key query param wajib diisi.").body);
        return;
      }

      await queryOne("DELETE FROM admin_content WHERE key = $1", [key]);
      res.status(200).json(success({ deleted: true }).body);
      return;
    }

    res.status(405).json(error("METHOD_NOT_ALLOWED", null, 405).body);
  } catch (err) {
    console.error("[API:Admin] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
