/**
 * SmartBank AI — Profile Update API
 *
 * PATCH /api/profile/update
 * Headers: Authorization: Bearer <token>
 * Body: { display_name?, institution?, photo_url?, role_simulasi?, language?, theme?, difficulty?, ai_preferences? }
 */

const { query } = require("../../db");
const { authenticate, success, error } = require("../../middleware/auth");

module.exports = async (req, res) => {
  res.setHeader("Access-Control-Allow-Origin", "*");
  res.setHeader("Access-Control-Allow-Methods", "PATCH, OPTIONS");
  res.setHeader("Access-Control-Allow-Headers", "Content-Type, Authorization");

  if (req.method === "OPTIONS") {
    res.status(204).end();
    return;
  }
  if (req.method !== "PATCH") {
    res.status(405).json(error("METHOD_NOT_ALLOWED", null, 405).body);
    return;
  }

  try {
    const { user, error: authError } = authenticate(req);
    if (authError) {
      res.status(401).json(error(authError.code, authError.message, 401).body);
      return;
    }

    const body = req.body || {};
    const updates = [];
    const params = [];
    let idx = 1;

    // Users table fields
    if (body.display_name !== undefined) {
      updates.push(`display_name = $${idx++}`);
      params.push(body.display_name);
    }
    if (body.institution !== undefined) {
      updates.push(`institution = $${idx++}`);
      params.push(body.institution);
    }
    if (body.photo_url !== undefined) {
      updates.push(`photo_url = $${idx++}`);
      params.push(body.photo_url);
    }

    if (updates.length > 0) {
      updates.push(`updated_at = now()`);
      params.push(user.sub);
      await query(
        `UPDATE users SET ${updates.join(", ")} WHERE id = $${params.length}`,
        params,
      );
    }

    // Profiles table fields
    const profileUpdates = [];
    const profileParams = [];
    let pIdx = 1;

    if (body.role_simulasi !== undefined) {
      profileUpdates.push(`role_simulasi = $${pIdx++}`);
      profileParams.push(body.role_simulasi);
    }
    if (body.language !== undefined) {
      profileUpdates.push(`language = $${pIdx++}`);
      profileParams.push(body.language);
    }
    if (body.theme !== undefined) {
      profileUpdates.push(`theme = $${pIdx++}`);
      profileParams.push(body.theme);
    }
    if (body.difficulty !== undefined) {
      profileUpdates.push(`difficulty = $${pIdx++}`);
      profileParams.push(body.difficulty);
    }
    if (body.ai_preferences !== undefined) {
      profileUpdates.push(`ai_preferences = $${pIdx++}`);
      profileParams.push(body.ai_preferences);
    }

    if (profileUpdates.length > 0) {
      profileUpdates.push(`updated_at = now()`);
      profileParams.push(user.sub);
      await query(
        `INSERT INTO profiles (user_id) VALUES ($${profileParams.length})
                 ON CONFLICT (user_id) DO UPDATE SET ${profileUpdates.join(", ")}`,
        [...profileParams, user.sub],
      );
    }

    res.status(200).json(success({ updated: true }).body);
  } catch (err) {
    console.error("[API:Profile] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
