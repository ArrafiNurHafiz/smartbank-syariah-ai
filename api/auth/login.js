/**
 * SmartBank AI — Login API
 * Vercel Serverless Function
 *
 * POST /api/auth/login
 * Body: { username, password }
 * Response: { token, user }
 */

const { queryOne } = require("../../db");
const { signToken, success, error } = require("../../middleware/auth");
const bcrypt = require("bcryptjs");

module.exports = async (req, res) => {
  // CORS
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
    const { username, password } = req.body || {};

    if (!username || !password) {
      res
        .status(400)
        .json(error("VALIDATION", "Username dan password wajib diisi.").body);
      return;
    }

    // Cari user berdasarkan username
    const user = await queryOne(
      "SELECT id, username, password_hash, role, display_name, institution, photo_url FROM users WHERE username = $1 AND is_active = true",
      [username],
    );

    if (!user) {
      res
        .status(401)
        .json(error("AUTH_FAILED", "Username atau password salah.").body);
      return;
    }

    // Verifikasi password
    const valid = await bcrypt.compare(password, user.password_hash);
    if (!valid) {
      res
        .status(401)
        .json(error("AUTH_FAILED", "Username atau password salah.").body);
      return;
    }

    // Generate JWT
    const token = signToken(user);

    // Return user data (tanpa password_hash)
    const { password_hash, ...userData } = user;

    res.status(200).json(
      success({
        token,
        user: userData,
      }).body,
    );
  } catch (err) {
    console.error("[API:Login] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
