/**
 * SmartBank AI — DataService
 * ============================
 * Client-side abstraction layer for data persistence.
 *
 * Primary:   PostgreSQL via Vercel API endpoints
 * Fallback:  localStorage (read-through cache + offline mode)
 * Migration: One-click import from localStorage → server
 *
 * Flow:
 *   init() → check JWT token → sync data from server
 *   get()  → try localStorage cache first, then API
 *   set()  → write to API, then update localStorage cache
 *
 * Jika API tidak tersedia, semua operasi fallback ke localStorage
 * tanpa mengganggu pengalaman pengguna.
 */

(function () {
  "use strict";

  var DS = (window.DataService = window.DataService || {});

  // ─── CONFIG ────────────────────────────────────────────
  var API_BASE = window.API_BASE || "/api";
  var API_TIMEOUT = 10000; // 10s
  var CACHE_PREFIX = "dscache:";

  var TOKEN_KEY = "ds_token";
  var USER_KEY = "ds_user";

  // ─── UTILITY ───────────────────────────────────────────
  function getToken() {
    return localStorage.getItem(TOKEN_KEY);
  }

  function setToken(token) {
    if (token) localStorage.setItem(TOKEN_KEY, token);
    else localStorage.removeItem(TOKEN_KEY);
  }

  function getUser() {
    try {
      return JSON.parse(localStorage.getItem(USER_KEY) || "null");
    } catch (e) {
      return null;
    }
  }

  function setUser(user) {
    if (user) localStorage.setItem(USER_KEY, JSON.stringify(user));
    else localStorage.removeItem(USER_KEY);
  }

  function isLoggedIn() {
    return !!getToken() && !!getUser();
  }

  // ─── API CALLS ─────────────────────────────────────────
  async function api(method, path, body) {
    var token = getToken();
    var headers = { "Content-Type": "application/json" };
    if (token) headers["Authorization"] = "Bearer " + token;

    var opts = {
      method: method,
      headers: headers,
    };
    if (body && method !== "GET") opts.body = JSON.stringify(body);

    var controller = new AbortController();
    var timeout = setTimeout(function () {
      controller.abort();
    }, API_TIMEOUT);
    opts.signal = controller.signal;

    try {
      var res = await fetch(API_BASE + path, opts);
      clearTimeout(timeout);
      var json = await res.json();
      if (!res.ok || !json.success) {
        throw new Error(json.error?.message || "HTTP " + res.status);
      }
      return json.data;
    } catch (err) {
      clearTimeout(timeout);
      throw err;
    }
  }

  function apiGet(path) {
    return api("GET", path);
  }
  function apiPost(path, body) {
    return api("POST", path, body);
  }
  function apiPut(path, body) {
    return api("PUT", path, body);
  }
  function apiDel(path) {
    return api("DELETE", path);
  }

  // ─── CACHE ─────────────────────────────────────────────
  function cacheGet(key) {
    try {
      var raw = localStorage.getItem(CACHE_PREFIX + key);
      return raw ? JSON.parse(raw) : null;
    } catch (e) {
      return null;
    }
  }

  function cacheSet(key, data) {
    try {
      localStorage.setItem(CACHE_PREFIX + key, JSON.stringify(data));
    } catch (e) {}
  }

  function cacheDel(key) {
    try {
      localStorage.removeItem(CACHE_PREFIX + key);
    } catch (e) {}
  }

  function cacheClear() {
    try {
      var keys = Object.keys(localStorage);
      for (var i = 0; i < keys.length; i++) {
        if (keys[i].startsWith(CACHE_PREFIX)) localStorage.removeItem(keys[i]);
      }
    } catch (e) {}
  }

  // ─── AUTH ──────────────────────────────────────────────
  DS.auth = {
    login: async function (username, password) {
      var result = await apiPost("/auth/login", {
        username: username,
        password: password,
      });
      setToken(result.token);
      setUser(result.user);
      return result;
    },

    register: async function (username, password, displayName, institution) {
      var result = await apiPost("/auth/register", {
        username: username,
        password: password,
        display_name: displayName || username,
        institution: institution || "",
      });
      setToken(result.token);
      setUser(result.user);
      return result;
    },

    me: async function () {
      try {
        var result = await apiGet("/auth/me");
        setUser(result.user);
        if (result.profile) cacheSet("profile", result.profile);
        if (result.gamification) cacheSet("gamification", result.gamification);
        if (result.radar) cacheSet("radar", result.radar);
        return result;
      } catch (e) {
        return {
          user: getUser(),
          profile: cacheGet("profile"),
          gamification: cacheGet("gamification"),
          radar: cacheGet("radar"),
        };
      }
    },

    logout: function () {
      setToken(null);
      setUser(null);
      localStorage.removeItem("isLoggedIn");
      localStorage.removeItem("userRole");
      localStorage.removeItem("currentUser");
    },

    isLoggedIn: isLoggedIn,
    getToken: getToken,
    getUser: getUser,
  };

  // ─── PROFILE ───────────────────────────────────────────
  DS.profile = {
    get: function () {
      var cached = cacheGet("profile");
      if (cached) return Promise.resolve(cached);
      return apiGet("/profile/data")
        .then(function (p) {
          cacheSet("profile", p);
          return p;
        })
        .catch(function () {
          try {
            return JSON.parse(localStorage.getItem("studentProfile") || "{}");
          } catch (e) {
            return {};
          }
        });
    },

    update: async function (data) {
      var result = await api("PATCH", "/profile/update", data);
      // Update cache
      var cached = cacheGet("profile") || {};
      for (var key in data) {
        if (data.hasOwnProperty(key)) cached[key] = data[key];
      }
      cacheSet("profile", cached);
      // Also update legacy localStorage for backward compat
      try {
        var legacy = JSON.parse(localStorage.getItem("studentProfile") || "{}");
        for (var k in data) {
          if (data.hasOwnProperty(k)) legacy[k] = data[k];
        }
        localStorage.setItem("studentProfile", JSON.stringify(legacy));
      } catch (e) {}
      return result;
    },
  };

  // ─── SIMULASI ──────────────────────────────────────────
  DS.simulasi = {
    getRiwayat: async function (page, limit, role) {
      var params = "?page=" + (page || 1) + "&limit=" + (limit || 20);
      if (role) params += "&role=" + role;
      try {
        var result = await apiGet("/simulasi/riwayat" + params);
        cacheSet("riwayat_page_" + (page || 1), result);
        return result;
      } catch (e) {
        // Fallback to localStorage legacy data
        try {
          var legacy = JSON.parse(
            localStorage.getItem("lidm_simulasi_riwayat") || "[]",
          );
          var start = ((page || 1) - 1) * (limit || 20);
          return legacy.slice(start, start + (limit || 20));
        } catch (e2) {
          return [];
        }
      }
    },

    saveRiwayat: async function (entry) {
      try {
        var result = await apiPost("/simulasi/riwayat", entry);
        // Also save to localStorage for backward compat
        if (window.LIDM) LIDM.addRiwayat(entry);
        return result;
      } catch (e) {
        // Fallback: save to localStorage only
        if (window.LIDM) return LIDM.addRiwayat(entry);
        return null;
      }
    },
  };

  // ─── GAMIFICATION ──────────────────────────────────────
  DS.gamification = {
    getStats: async function () {
      try {
        var result = await apiGet("/gamification/stats");
        cacheSet("gamification", result.gamification);
        cacheSet("radar", result.radar);
        cacheSet("skills_list", result.skills);
        return result;
      } catch (e) {
        return {
          gamification: cacheGet("gamification") || {
            xp_total: parseInt(localStorage.getItem("lidm_xp") || "0"),
            level: parseInt(localStorage.getItem("lidm_level") || "1"),
          },
          radar: cacheGet("radar") || null,
          skills: cacheGet("skills_list") || null,
        };
      }
    },

    addXP: async function (amount, level, radarData) {
      try {
        await apiPost("/gamification/stats", {
          xp_add: amount,
          level: level || 1,
          radar: radarData || null,
        });
      } catch (e) {
        // Fallback: update localStorage directly
        if (window.LIDM) LIDM.addXP(amount);
      }
    },

    getXP: function () {
      var cached = cacheGet("gamification");
      if (cached && cached.xp_total !== undefined) return cached.xp_total;
      return parseInt(localStorage.getItem("lidm_xp") || "0");
    },

    getLevel: function () {
      var cached = cacheGet("gamification");
      if (cached && cached.level !== undefined) return cached.level;
      return parseInt(localStorage.getItem("lidm_level") || "1");
    },
  };

  // ─── SKILLS ────────────────────────────────────────────
  DS.skills = {
    getTree: async function () {
      try {
        var skills = await apiGet("/skills/list");
        cacheSet("skills_list", skills);
        return skills;
      } catch (e) {
        return cacheGet("skills_list") || null;
      }
    },

    updateXP: async function (skillId, filledDots, status, title) {
      try {
        await apiPost("/skills/list", {
          skill_id: skillId,
          filled_dots: filledDots,
          status: status,
          title: title,
        });
      } catch (e) {
        // Fallback: update localStorage
        if (window.LIDM) LIDM.addSkillXP(skillId, filledDots);
      }
    },
  };

  // ─── SCENARIO ──────────────────────────────────────────
  DS.scenario = {
    getState: async function () {
      try {
        return await apiGet("/scenario/state");
      } catch (e) {
        return {
          current_role: localStorage.getItem("lidm_current_role") || "",
          current_scenario: (function () {
            try {
              return JSON.parse(
                localStorage.getItem("lidm_current_scenario") || "{}",
              );
            } catch (e) {
              return {};
            }
          })(),
        };
      }
    },

    saveState: async function (state) {
      try {
        await apiPost("/scenario/state", state);
      } catch (e) {
        // Fallback: save to localStorage
        if (state.current_role)
          localStorage.setItem("lidm_current_role", state.current_role);
        if (state.current_scenario)
          localStorage.setItem(
            "lidm_current_scenario",
            JSON.stringify(state.current_scenario),
          );
      }
    },

    clearState: async function () {
      try {
        await apiDel("/scenario/state");
      } catch (e) {}
      // Always clear localStorage
      localStorage.removeItem("lidm_current_role");
      localStorage.removeItem("lidm_current_scenario");
      localStorage.removeItem("lidm_chat_history");
      localStorage.removeItem("simulasiDataNasabah");
    },
  };

  // ─── ADMIN ─────────────────────────────────────────────
  DS.admin = {
    getContent: async function (key) {
      var params = key ? "?key=" + encodeURIComponent(key) : "";
      try {
        var result = await apiGet("/admin/content" + params);
        if (key) cacheSet("admin:" + key, result);
        else cacheSet("admin:all", result);
        return result;
      } catch (e) {
        if (key) return cacheGet("admin:" + key);
        return cacheGet("admin:all") || {};
      }
    },

    setContent: async function (key, value) {
      var result = await apiPut("/admin/content", { key: key, value: value });
      cacheSet("admin:" + key, value);
      return result;
    },

    deleteContent: async function (key) {
      var result = await apiDel(
        "/admin/content?key=" + encodeURIComponent(key),
      );
      cacheDel("admin:" + key);
      return result;
    },
  };

  // ─── HELP ──────────────────────────────────────────────
  DS.help = {
    send: async function (text, type, category) {
      return apiPost("/help/messages", {
        text: text,
        type: type,
        category: category,
      });
    },

    list: async function (page, limit) {
      return apiGet(
        "/help/messages?page=" + (page || 1) + "&limit=" + (limit || 20),
      );
    },

    delete: async function (id) {
      return apiDel("/help/messages?id=" + encodeURIComponent(id));
    },
  };

  // ─── MIGRATION ─────────────────────────────────────────
  DS.migrate = {
    /**
     * Import semua data dari localStorage ke server PostgreSQL.
     * Returns { imported: { riwayat, skills, skipped } }
     *
     * Call this after user clicks "Migrasi Data" button.
     */
    importFromLocalStorage: async function (onProgress) {
      var total = 0;
      var data = {};

      // Collect riwayat
      try {
        var riwayat = JSON.parse(
          localStorage.getItem("lidm_simulasi_riwayat") || "[]",
        );
        if (riwayat.length > 0) {
          // Add client_id to each entry for dedup
          for (var i = 0; i < riwayat.length; i++) {
            riwayat[i].client_id =
              riwayat[i].client_id ||
              riwayat[i].id ||
              "legacy_" + Date.now() + "_" + i;
          }
          data.riwayat = riwayat;
          total += riwayat.length;
        }
      } catch (e) {}

      // Collect gamification
      data.gamification = {
        xp_total: parseInt(localStorage.getItem("lidm_xp") || "0"),
        level: parseInt(localStorage.getItem("lidm_level") || "1"),
        simulasi_count: parseInt(
          localStorage.getItem("lidm_simulasi_count") || "0",
        ),
        skor_rata: parseInt(localStorage.getItem("lidm_skor_rata") || "0"),
      };

      // Collect radar
      try {
        var radar = JSON.parse(localStorage.getItem("studentRadar") || "null");
        if (radar) {
          data.radar = {
            murabahah: radar.murabahah || 0,
            mudharabah: radar.mudharabah || 0,
            musyarakah: radar.musyarakah || 0,
            kepatuhan: radar.kepatuhan || 0,
            global: radar.global || 0,
          };
        }
      } catch (e) {}

      // Collect skills
      try {
        var skills = JSON.parse(
          localStorage.getItem("lidm_skill_tree") || "[]",
        );
        if (skills.length > 0) {
          data.skills = skills.map(function (s) {
            return {
              skill_id: s.id || s.skill_id,
              title: s.title || "",
              filled_dots: s.filled_dots || 0,
              status: s.status || "Belum",
            };
          });
          total += skills.length;
        }
      } catch (e) {}

      if (onProgress) onProgress(0, total);

      // Send to server in batches
      var result = await apiPost("/migrate/from-local-storage", { data: data });

      if (onProgress) onProgress(total, total);

      // After successful import, save sync flag
      localStorage.setItem("lidm_migrated", "true");

      return result;
    },

    /**
     * Check if user has legacy data that hasn't been migrated.
     */
    hasLegacyData: function () {
      if (localStorage.getItem("lidm_migrated") === "true") return false;
      try {
        var riwayat = JSON.parse(
          localStorage.getItem("lidm_simulasi_riwayat") || "[]",
        );
        return riwayat.length > 0;
      } catch (e) {
        return false;
      }
    },

    isMigrated: function () {
      return localStorage.getItem("lidm_migrated") === "true";
    },
  };

  // ─── LEGACY WRAPPER ────────────────────────────────────
  // Kept for gradual migration: read from new source, fallback to localStorage.
  DS.legacy = {
    getItem: function (key) {
      try {
        return localStorage.getItem(key);
      } catch (e) {
        return null;
      }
    },
    setItem: function (key, value) {
      try {
        localStorage.setItem(key, value);
      } catch (e) {}
    },
    removeItem: function (key) {
      try {
        localStorage.removeItem(key);
      } catch (e) {}
    },
    getJSON: function (key) {
      try {
        return JSON.parse(localStorage.getItem(key) || "null");
      } catch (e) {
        return null;
      }
    },
    setJSON: function (key, value) {
      try {
        localStorage.setItem(key, JSON.stringify(value));
      } catch (e) {}
    },
  };

  // ─── INIT ──────────────────────────────────────────────
  DS.init = async function () {
    // Sync user data from server if token exists
    if (getToken() && getUser()) {
      try {
        await DS.auth.me();
        console.log("[DataService] Synced from server");
      } catch (e) {
        console.log("[DataService] Server unavailable, using cache");
      }
    }
  };

  // ─── PUBLIC API ────────────────────────────────────────
  DS.API_BASE = API_BASE;
  DS.isLoggedIn = isLoggedIn;
  DS.cacheGet = cacheGet;
  DS.cacheSet = cacheSet;
  DS.cacheDel = cacheDel;
  DS.cacheClear = cacheClear;
  DS.getToken = getToken;
  DS.setToken = setToken;
  DS.getUser = getUser;
})();
