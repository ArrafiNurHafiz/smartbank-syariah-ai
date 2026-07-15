/**
 * SmartBank AI — Me API (get current user / verify token)
 * Vercel Serverless Function
 *
 * GET /api/auth/me
 * Headers: Authorization: Bearer <token>
 * Response: { user, profile, gamification, radar }
 */

const { queryOne } = require("../../db");
const { authenticate, success, error } = require("../../middleware/auth");

module.exports = async (req, res) => {
  res.setHeader("Access-Control-Allow-Origin", "*");
  res.setHeader("Access-Control-Allow-Methods", "GET, OPTIONS");
  res.setHeader("Access-Control-Allow-Headers", "Content-Type, Authorization");

  if (req.method === "OPTIONS") {
    res.status(204).end();
    return;
  }

  if (req.method !== "GET") {
    res
      .status(405)
      .json(error("METHOD_NOT_ALLOWED", "Method not allowed", 405).body);
    return;
  }

  try {
    const { user: authUser, error: authError } = authenticate(req);
    if (authError) {
      res.status(401).json(error(authError.code, authError.message, 401).body);
      return;
    }

    // Ambil data lengkap user
    const user = await queryOne(
      "SELECT id, username, role, display_name, institution, photo_url, created_at FROM users WHERE id = $1",
      [authUser.sub],
    );

    if (!user) {
      res.status(404).json(error("NOT_FOUND", "User tidak ditemukan.").body);
      return;
    }

    // Ambil profile
    const profile = await queryOne(
      "SELECT * FROM profiles WHERE user_id = $1",
      [user.id],
    );

    // Ambil gamification
    const gamification = await queryOne(
      "SELECT * FROM gamification WHERE user_id = $1",
      [user.id],
    );

    // Ambil radar
    const radar = await queryOne(
      "SELECT * FROM radar_scores WHERE user_id = $1",
      [user.id],
    );

    res.status(200).json(
      success({
        user,
        profile: profile || null,
        gamification: gamification || null,
        radar: radar || null,
      }).body,
    );
  } catch (err) {
    console.error("[API:Me] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
