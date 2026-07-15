/**
 * SmartBank AI — JWT Authentication Middleware
 *
 * Verifikasi JWT token dari header Authorization.
 * Mendukung mode tanpa database (mock) untuk development.
 *
 * Environment:
 *   JWT_SECRET — secret key untuk sign/verify (min 32 chars, required)
 *   JWT_EXPIRY — token expiry (default: '7d')
 */

const jwt = require("jsonwebtoken");

const SECRET = process.env.JWT_SECRET || "";
const EXPIRY = process.env.JWT_EXPIRY || "7d";

/**
 * Generate JWT token untuk user.
 */
function signToken(user) {
  return jwt.sign(
    {
      sub: user.id,
      role: user.role,
      username: user.username,
    },
    SECRET,
    { expiresIn: EXPIRY },
  );
}

/**
 * Verify JWT token dan extract payload.
 * Returns { sub, role, username } or throws.
 */
function verifyToken(token) {
  return jwt.verify(token, SECRET);
}

/**
 * Middleware: extract & verify token from request headers.
 *
 * Usage (Vercel serverless):
 *   const { user, error } = authenticate(req);
 *   if (error) return { status: 401, body: { success: false, error } };
 */
function authenticate(req) {
  const authHeader =
    req.headers.get?.("authorization") || req.headers?.authorization || "";
  if (!authHeader.startsWith("Bearer ")) {
    return {
      user: null,
      error: { code: "UNAUTHORIZED", message: "Token tidak ditemukan." },
    };
  }

  const token = authHeader.slice(7);
  try {
    const payload = verifyToken(token);
    return { user: payload, error: null };
  } catch (err) {
    if (err.name === "TokenExpiredError") {
      return {
        user: null,
        error: {
          code: "TOKEN_EXPIRED",
          message: "Token telah kedaluwarsa. Silakan login ulang.",
        },
      };
    }
    return {
      user: null,
      error: { code: "INVALID_TOKEN", message: "Token tidak valid." },
    };
  }
}

/**
 * Middleware: require admin role.
 * Call after authenticate().
 */
function requireAdmin(user) {
  if (!user || user.role !== "admin") {
    return {
      code: "FORBIDDEN",
      message: "Akses terbatas untuk administrator.",
    };
  }
  return null;
}

/**
 * Response helpers
 */
function success(data, meta) {
  return {
    statusCode: 200,
    headers: {
      "Content-Type": "application/json",
      "Access-Control-Allow-Origin": "*",
    },
    body: JSON.stringify({
      success: true,
      data,
      error: null,
      meta: meta || null,
    }),
  };
}

function error(code, message, statusCode) {
  return {
    statusCode: statusCode || 400,
    headers: {
      "Content-Type": "application/json",
      "Access-Control-Allow-Origin": "*",
    },
    body: JSON.stringify({
      success: false,
      data: null,
      error: { code, message },
    }),
  };
}

module.exports = {
  signToken,
  verifyToken,
  authenticate,
  requireAdmin,
  success,
  error,
};
