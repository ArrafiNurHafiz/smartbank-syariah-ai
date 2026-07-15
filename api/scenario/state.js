/**
 * SmartBank AI — Scenario State API
 *
 * GET  /api/scenario/state    — get current simulation state
 * POST /api/scenario/state    — save simulation state
 * DEL  /api/scenario/state    — clear simulation state
 */

const { queryOne } = require("../../db");
const { authenticate, success, error } = require("../../middleware/auth");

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

    // ─── GET ────────────────────────────────────────────
    if (req.method === "GET") {
      const state = await queryOne(
        "SELECT * FROM scenario_state WHERE user_id = $1",
        [user.sub],
      );
      res.status(200).json(success(state || null).body);
      return;
    }

    // ─── POST — save state ──────────────────────────────
    if (req.method === "POST") {
      const data = req.body || {};

      await queryOne(
        `INSERT INTO scenario_state (user_id, current_role, current_scenario,
                    cs_verif_progress, teller_validasi, ao_analisis_5c, ao_dokumen_verif,
                    ao_keputusan, chat_history, data_nasabah, start_time)
                 VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10,
                    CASE WHEN $11::timestamptz IS NOT NULL THEN $11::timestamptz ELSE now() END)
                 ON CONFLICT (user_id) DO UPDATE SET
                     current_role = COALESCE(NULLIF($2, ''), scenario_state.current_role),
                     current_scenario = CASE WHEN $3::jsonb != '{}'::jsonb THEN $3::jsonb ELSE scenario_state.current_scenario END,
                     cs_verif_progress = CASE WHEN $4::jsonb != '{}'::jsonb THEN $4::jsonb ELSE scenario_state.cs_verif_progress END,
                     teller_validasi = CASE WHEN $5::jsonb != '{}'::jsonb THEN $5::jsonb ELSE scenario_state.teller_validasi END,
                     ao_analisis_5c = CASE WHEN $6::jsonb != '{}'::jsonb THEN $6::jsonb ELSE scenario_state.ao_analisis_5c END,
                     ao_dokumen_verif = CASE WHEN $7::jsonb != '[]'::jsonb THEN $7::jsonb ELSE scenario_state.ao_dokumen_verif END,
                     ao_keputusan = CASE WHEN $8::jsonb != '{}'::jsonb THEN $8::jsonb ELSE scenario_state.ao_keputusan END,
                     chat_history = CASE WHEN $9::jsonb != '[]'::jsonb THEN $9::jsonb ELSE scenario_state.chat_history END,
                     data_nasabah = CASE WHEN $10::jsonb != '{}'::jsonb THEN $10::jsonb ELSE scenario_state.data_nasabah END,
                     start_time = CASE WHEN $11::timestamptz IS NOT NULL THEN $11::timestamptz ELSE scenario_state.start_time END,
                     updated_at = now()`,
        [
          user.sub,
          data.current_role || "",
          JSON.stringify(data.current_scenario || {}),
          JSON.stringify(data.cs_verif_progress || {}),
          JSON.stringify(data.teller_validasi || {}),
          JSON.stringify(data.ao_analisis_5c || {}),
          JSON.stringify(data.ao_dokumen_verif || []),
          JSON.stringify(data.ao_keputusan || {}),
          JSON.stringify(data.chat_history || []),
          JSON.stringify(data.data_nasabah || {}),
          data.start_time || null,
        ],
      );

      res.status(200).json(success({ updated: true }).body);
      return;
    }

    // ─── DELETE — clear state ───────────────────────────
    if (req.method === "DELETE") {
      await queryOne("DELETE FROM scenario_state WHERE user_id = $1", [
        user.sub,
      ]);
      res.status(200).json(success({ cleared: true }).body);
      return;
    }

    res.status(405).json(error("METHOD_NOT_ALLOWED", null, 405).body);
  } catch (err) {
    console.error("[API:Scenario] Error:", err.message);
    res
      .status(500)
      .json(error("SERVER_ERROR", "Terjadi kesalahan server.").body);
  }
};
