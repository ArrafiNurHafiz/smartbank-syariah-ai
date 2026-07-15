/**
 * SmartBank AI — Register API
 * Vercel Serverless Function
 *
 * POST /api/auth/register
 * Body: { username, password, display_name, institution }
 * Response: { token, user }
 */

const { query, queryOne } = require("../../db");
const { signToken, success, error } = require("../../middleware/auth");
const bcrypt = require("bcryptjs");

module.exports = async (req, res) => {
  res.setHeader("Access-Control-Allow-Origin", "*");
  res.setHeader("Access-Control-Allow-Methods", "POST, OPTIONS");
  res.setHeader("Access-Control-Allow-Headers", "Content-Type");

  if (req.method === "OPTIONS") {
    res.status(204).end();
    return;
  }

  if (req.method !== "POST") {
    res
      .status(405)
      .json(error("METHOD_NOT_ALLOWED", "Method not allowed", 405).body);
    return;
  }

  try {
    const { username, password, display_name, institution } = req.body || {};

    // Validasi
    if (!username || username.length < 3) {
      res
        .status(400)
        .json(error("VALIDATION", "Username minimal 3 karakter.").body);
      return;
    }
    if (!password || password.length < 6) {
      res
        .status(400)
        .json(error("VALIDATION", "Password minimal 6 karakter.").body);
      return;
    }

    // Cek duplikasi username
    const existing = await queryOne(
      "SELECT id FROM users WHERE username = $1",
      [username],
    );
    if (existing) {
      res
        .status(409)
        .json(error("DUPLICATE", "Username sudah digunakan.").body);
      return;
    }

    // Hash password
    const salt = await bcrypt.genSalt(12);
    const password_hash = await bcrypt.hash(password, salt);

    // Buat user + profile + gamification dalam transaksi
    const result = await query(
      `WITH new_user AS (
                INSERT INTO users (username, password_hash, display_name, institution)
                VALUES ($1, $2, $3, $4)
                RETURNING id, username, role, display_name, institution, photo_url, created_at
            ),
            new_profile AS (
                INSERT INTO profiles (user_id) SELECT id FROM new_user
            ),
            new_gamification AS (
                INSERT INTO gamification (user_id) SELECT id FROM new_user
            ),
            new_radar AS (
                INSERT INTO radar_scores (user_id) SELECT id FROM new_user
            )
            SELECT * FROM new_user`,
      [username, password_hash, display_name || username, institution || ""],
    );

    const user = result.rows[0];
    const token = signToken(user);

    res.status(201).json(success({ token, user }).body);
  } catch (err) {
    console.error("[API:Register] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
