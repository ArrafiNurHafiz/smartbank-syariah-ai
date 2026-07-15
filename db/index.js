/**
 * SmartBank AI — Database Connection Module
 *
 * Abstraksi koneksi PostgreSQL untuk Vercel Postgres (Neon).
 * Mendukung dua mode:
 *   1. Vercel Postgres — via @vercel/postgres (production)
 *   2. Node-postgres — via pg (local development / fallback)
 *
 * Environment Variables:
 *   DATABASE_URL  — PostgreSQL connection string (required)
 *   DATABASE_SSL  — 'true' or 'false' (default: true for Neon)
 */

let pool = null;

function getPool() {
  if (pool) return pool;

  const connectionString = process.env.DATABASE_URL || "";

  if (!connectionString) {
    console.warn("[DB] DATABASE_URL not set — using mock DB (no-op)");
    // Return a mock pool for development without database
    return createMockPool();
  }

  const useSsl = process.env.DATABASE_SSL !== "false";

  // Try @vercel/postgres first (Vercel production)
  try {
    const { createPool } = require("@vercel/postgres");
    pool = createPool({ connectionString, ssl: useSsl });
    console.log("[DB] Connected via @vercel/postgres");
    return pool;
  } catch (e) {
    // Fallback to pg (node-postgres)
    try {
      const { Pool } = require("pg");
      pool = new Pool({
        connectionString,
        ssl: useSsl ? { rejectUnauthorized: false } : false,
        max: 10,
        idleTimeoutMillis: 30000,
        connectionTimeoutMillis: 5000,
      });
      console.log("[DB] Connected via pg (node-postgres)");
      return pool;
    } catch (e2) {
      console.warn("[DB] No database driver available — using mock DB");
      return createMockPool();
    }
  }
}

function createMockPool() {
  return {
    query: async (text, params) => {
      console.log(
        "[DB:MOCK] query:",
        text?.substring(0, 80),
        params ? "(params)" : "",
      );
      return { rows: [], rowCount: 0 };
    },
    connect: async () => ({
      query: async () => ({ rows: [], rowCount: 0 }),
      release: () => {},
    }),
    end: async () => {},
  };
}

/**
 * Execute a single query.
 * Returns { rows, rowCount }.
 */
async function query(text, params) {
  const p = getPool();
  try {
    const result = await p.query(text, params);
    return result;
  } catch (error) {
    console.error("[DB] Query error:", error.message);
    throw error;
  }
}

/**
 * Execute a query and return the first row, or null.
 */
async function queryOne(text, params) {
  const result = await query(text, params);
  return result.rows?.[0] || null;
}

/**
 * Execute a query and return all rows, or empty array.
 */
async function queryMany(text, params) {
  const result = await query(text, params);
  return result.rows || [];
}

/**
 * Execute a transaction with a callback.
 * Callback receives (client) with query method scoped to the transaction.
 */
async function transaction(callback) {
  const p = getPool();
  const client = await p.connect();
  try {
    await client.query("BEGIN");
    const result = await callback(client);
    await client.query("COMMIT");
    return result;
  } catch (error) {
    await client.query("ROLLBACK").catch(() => {});
    throw error;
  } finally {
    client.release();
  }
}

/**
 * Health check — returns true if database is reachable.
 */
async function healthCheck() {
  try {
    await query("SELECT 1");
    return true;
  } catch {
    return false;
  }
}

module.exports = {
  query,
  queryOne,
  queryMany,
  transaction,
  healthCheck,
  getPool,
};
