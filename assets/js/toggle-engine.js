/**
 * Enhanced Toggle Engine — SmartBank AI LIDM
 * ============================================
 * Centralized toggle/accordion/modal/dropdown/sidebar manager.
 *
 * Features:
 *  - Smooth height animation via JS scrollHeight (no max-height hacks)
 *  - 4-state lifecycle: closed → opening → opened → closing → closed
 *  - ARIA attributes (aria-expanded, aria-controls, role)
 *  - Keyboard support (Enter, Space, Escape)
 *  - Click-outside dismiss
 *  - Scroll lock for modals/sidebars
 *  - Optional localStorage persistence
 *  - GPU acceleration hints (will-change, translateZ)
 *  - Callback hooks (onOpen, onClose, onToggle)
 *  - Zero flicker, zero layout shift
 *  - No external dependencies
 */
(function () {
  "use strict";

  // ── State ──────────────────────────────────────────────────
  var ST = {
    CLOSED: 0,
    OPENING: 1,
    OPENED: 2,
    CLOSING: 3,
  };

  // ── Queue to batch DOM reads/writes ────────────────────────
  var readQueue = [];
  var writeQueue = [];
  var rafScheduled = false;

  function schedule() {
    if (rafScheduled) return;
    rafScheduled = true;
    requestAnimationFrame(function () {
      rafScheduled = false;
      // Reads first, then writes
      var rq = readQueue.slice();
      var wq = writeQueue.slice();
      readQueue = [];
      writeQueue = [];
      for (var i = 0; i < rq.length; i++) rq[i]();
      for (var j = 0; j < wq.length; j++) wq[j]();
    });
  }

  function batchRead(fn) {
    readQueue.push(fn);
    schedule();
  }
  function batchWrite(fn) {
    writeQueue.push(fn);
    schedule();
  }

  // ── Helpers ────────────────────────────────────────────────
  function hasClass(el, cls) {
    return el.classList.contains(cls);
  }

  function getEl(idOrEl) {
    return typeof idOrEl === "string"
      ? document.getElementById(idOrEl)
      : idOrEl;
  }

  function setAttr(el, attr, val) {
    if (el) el.setAttribute(attr, val);
  }

  function on(el, evt, fn, opts) {
    if (el) el.addEventListener(evt, fn, opts || false);
  }

  function off(el, evt, fn) {
    if (el) el.removeEventListener(evt, fn);
  }

  // ── Core Toggle Engine ─────────────────────────────────────
  var engine = {
    // Panel expand/collapse with smooth height animation
    panel: function (el, opts) {
      el = getEl(el);
      if (!el) return;
      opts = opts || {};

      var duration = opts.duration || 280;
      var easing = opts.easing || "cubic-bezier(0.4, 0, 0.2, 1)";
      var forceState = opts.force;
      var onOpen = opts.onOpen || null;
      var onClose = opts.onClose || null;
      var persistKey = opts.persistKey || null;
      var ariaControls = opts.ariaControls || null;
      var accordionGroup = opts.accordionGroup || null;

      // Determine target state
      var isCurrentlyOpen =
        el.classList.contains("open") && el._toggleState !== ST.CLOSING;
      var targetOpen = forceState !== undefined ? forceState : !isCurrentlyOpen;

      // If already in target state, return
      if (isCurrentlyOpen === targetOpen) return targetOpen;

      // Accordion: close siblings in the same group
      if (targetOpen && accordionGroup) {
        var siblings = document.querySelectorAll(
          '[data-accordion-group="' + accordionGroup + '"].open',
        );
        for (var si = 0; si < siblings.length; si++) {
          if (siblings[si] !== el) {
            engine.panel(siblings[si], { force: false, duration: 200 });
          }
        }
      }

      // ── OPEN ──────────────────────────────────────────────
      if (targetOpen) {
        // State: OPENING
        el._toggleState = ST.OPENING;
        el.classList.remove("closed");
        el.classList.add("open", "opening");

        // Update aria
        if (ariaControls) {
          var trigger = document.querySelector(
            '[aria-controls="' + ariaControls + '"]',
          );
          if (trigger) setAttr(trigger, "aria-expanded", "true");
        }

        // Measure content height
        batchRead(function () {
          // Temporarily make visible to measure
          el.style.maxHeight = "none";
          el.style.opacity = "1";
          el.style.visibility = "hidden";
          el.style.display = "block";
          // Force layout
          var h = el.scrollHeight;
          el.style.maxHeight = "";
          el.style.opacity = "";
          el.style.visibility = "";
          el.style.display = "";

          batchWrite(function () {
            el.style.willChange = "max-height, opacity";
            el.style.maxHeight = "0px";
            el.style.opacity = "0";
            el.style.transform = "translateY(-4px) translateZ(0)";

            // Force layout
            el.offsetHeight;

            // Animate to target
            el.style.transition =
              "max-height " +
              duration +
              "ms " +
              easing +
              ", opacity " +
              duration * 0.85 +
              "ms ease, transform " +
              duration * 0.85 +
              "ms ease";
            el.style.maxHeight = h + "px";
            el.style.opacity = "1";
            el.style.transform = "translateY(0) translateZ(0)";

            // Transition end
            clearTimeout(el._panelTimer);
            el._panelTimer = setTimeout(function () {
              // State: OPENED
              el._toggleState = ST.OPENED;
              el.classList.remove("opening");
              el.classList.add("opened");
              el.style.maxHeight = "none";
              el.style.willChange = "auto";
              el.style.overflow = "visible";

              // Persist
              if (persistKey) {
                try {
                  localStorage.setItem(persistKey, "true");
                } catch (e) {}
              }

              if (typeof onOpen === "function") onOpen(el);
            }, duration + 20);
          });
        });
      }
      // ── CLOSE ──────────────────────────────────────────────
      else {
        // State: CLOSING
        el._toggleState = ST.CLOSING;
        el.classList.remove("opened");
        el.classList.add("closing");

        // Update aria
        if (ariaControls) {
          var trigger2 = document.querySelector(
            '[aria-controls="' + ariaControls + '"]',
          );
          if (trigger2) setAttr(trigger2, "aria-expanded", "false");
        }

        batchRead(function () {
          // Get current height
          if (
            el.style.maxHeight === "none" ||
            !el.style.maxHeight ||
            el.style.maxHeight === "none"
          ) {
            el.style.maxHeight = el.scrollHeight + "px";
            el.offsetHeight;
          }

          batchWrite(function () {
            el.style.willChange = "max-height, opacity";
            el.style.overflow = "hidden";
            el.style.transition =
              "max-height " +
              duration * 0.85 +
              "ms " +
              easing +
              ", opacity " +
              duration +
              "ms ease, transform " +
              duration +
              "ms ease";

            // Reset transform and fade
            el.style.maxHeight = "0px";
            el.style.opacity = "0";
            el.style.transform = "translateY(-4px) translateZ(0)";

            clearTimeout(el._panelTimer);
            el._panelTimer = setTimeout(function () {
              // State: CLOSED
              el._toggleState = ST.CLOSED;
              el.classList.remove("closing", "open");
              el.classList.add("closed");
              el.style.willChange = "auto";
              el.style.overflow = "";

              // Persist
              if (persistKey) {
                try {
                  localStorage.setItem(persistKey, "false");
                } catch (e) {}
              }

              if (typeof onClose === "function") onClose(el);
            }, duration + 20);
          });
        });
      }

      return targetOpen;
    },

    // Collapse shortcut (immediate, no-op if already closed)
    collapse: function (el, opts) {
      return engine.panel(
        getEl(el),
        Object.assign({}, opts || {}, { force: false }),
      );
    },

    // Expand shortcut (immediate, no-op if already open)
    expand: function (el, opts) {
      return engine.panel(
        getEl(el),
        Object.assign({}, opts || {}, { force: true }),
      );
    },

    // Toggle shortcut
    toggle: function (el, opts) {
      el = getEl(el);
      if (!el) return;
      var isOpen =
        el.classList.contains("open") && el._toggleState !== ST.CLOSING;
      return engine.panel(
        el,
        Object.assign({}, opts || {}, { force: !isOpen }),
      );
    },

    // ── Modal ────────────────────────────────────────────────
    modal: function (overlayId, opts) {
      opts = opts || {};
      var duration = opts.duration || 250;
      var forceShow = opts.force;
      var onOpen = opts.onOpen || null;
      var onClose = opts.onClose || null;
      var escClose = opts.escClose !== false;
      var clickOutsideClose = opts.clickOutsideClose !== false;

      var overlay = getEl(overlayId);
      if (!overlay) return;

      var content = overlay.querySelector(
        ".toggle-modal, [data-modal-content]",
      );
      var isShown = overlay.classList.contains("open");
      var targetShow = forceShow !== undefined ? forceShow : !isShown;

      if (isShown === targetShow) return targetShow;

      // ── SHOW ──────────────────────────────────────────────
      if (targetShow) {
        // Remove hidden first
        overlay.classList.remove("hidden");
        // Start state
        overlay.style.display = "";
        overlay.style.willChange = "opacity";
        overlay.style.transition = "opacity " + duration + "ms ease";
        overlay.style.opacity = "0";
        overlay.offsetHeight; // force layout
        overlay.classList.add("open");
        overlay.style.opacity = "1";
        document.body.style.overflow = "hidden";

        if (content) {
          content.style.willChange = "transform, opacity";
          content.style.transition =
            "opacity " +
            duration +
            "ms ease, transform " +
            duration +
            "ms cubic-bezier(0.4, 0, 0.2, 1)";
          content.style.opacity = "0";
          content.style.transform = "scale(0.95) translateY(8px) translateZ(0)";
          content.offsetHeight;
          content.style.opacity = "1";
          content.style.transform = "scale(1) translateY(0) translateZ(0)";
        }

        clearTimeout(overlay._modalTimer);
        overlay._modalTimer = setTimeout(function () {
          overlay.style.willChange = "auto";
          if (typeof onOpen === "function") onOpen(overlay);
        }, duration + 20);

        // ESC close
        if (escClose) {
          overlay._escHandler = function (e) {
            if (e.key === "Escape") engine.modal(overlayId, { force: false });
          };
          on(document, "keydown", overlay._escHandler);
        }

        // Click outside close
        if (clickOutsideClose) {
          overlay._clickHandler = function (e) {
            if (
              e.target === overlay ||
              (content && !content.contains(e.target))
            ) {
              engine.modal(overlayId, { force: false });
            }
          };
          on(overlay, "click", overlay._clickHandler);
        }
      }
      // ── HIDE ──────────────────────────────────────────────
      else {
        overlay.classList.remove("open");
        overlay.style.transition = "opacity " + duration * 0.8 + "ms ease";
        overlay.style.opacity = "0";

        if (content) {
          content.style.transition =
            "opacity " +
            duration * 0.8 +
            "ms ease, transform " +
            duration * 0.8 +
            "ms cubic-bezier(0.4, 0, 0.2, 1)";
          content.style.opacity = "0";
          content.style.transform = "scale(0.95) translateY(8px) translateZ(0)";
        }

        clearTimeout(overlay._modalTimer);
        overlay._modalTimer = setTimeout(function () {
          overlay.classList.add("hidden");
          overlay.style.willChange = "auto";
          if (content) content.style.willChange = "auto";
          document.body.style.overflow = "";

          // Cleanup event listeners
          if (overlay._escHandler) {
            off(document, "keydown", overlay._escHandler);
            overlay._escHandler = null;
          }
          if (overlay._clickHandler) {
            off(overlay, "click", overlay._clickHandler);
            overlay._clickHandler = null;
          }

          if (typeof onClose === "function") onClose(overlay);
        }, duration + 20);
      }

      return targetShow;
    },

    // ── Dropdown ─────────────────────────────────────────────
    dropdown: function (triggerElOrId, opts) {
      opts = opts || {};
      var closeOthers = opts.closeOthers !== false;
      var onToggle = opts.onToggle || null;

      var trigger = getEl(triggerElOrId);
      if (!trigger) return;

      var menuId =
        trigger.getAttribute("aria-controls") || trigger.dataset.target;
      var menu = getEl(menuId);
      if (!menu) return;

      var isOpen = menu.classList.contains("open");
      var targetOpen = opts.force !== undefined ? opts.force : !isOpen;

      // Close other dropdowns
      if (targetOpen && closeOthers) {
        var openMenus = document.querySelectorAll(".toggle-dropdown.open");
        for (var i = 0; i < openMenus.length; i++) {
          if (openMenus[i] !== menu) openMenus[i].classList.remove("open");
        }
      }

      if (targetOpen) {
        menu.classList.add("open");
        setAttr(trigger, "aria-expanded", "true");
        engine._activeDropdown = { trigger: trigger, menu: menu };
      } else {
        menu.classList.remove("open");
        setAttr(trigger, "aria-expanded", "false");
        if (engine._activeDropdown && engine._activeDropdown.menu === menu) {
          engine._activeDropdown = null;
        }
      }

      if (typeof onToggle === "function") onToggle(targetOpen);

      return targetOpen;
    },

    // ── Sidebar ──────────────────────────────────────────────
    sidebar: function (sidebarId, overlayId, opts) {
      opts = opts || {};
      var duration = opts.duration || 280;
      var forceState = opts.force;
      var onOpen = opts.onOpen || null;
      var onClose = opts.onClose || null;

      var sidebar = getEl(sidebarId);
      var overlay = getEl(overlayId);
      if (!sidebar) return;

      var isOpen =
        sidebar.classList.contains("open") &&
        sidebar._toggleState !== ST.CLOSING;
      var targetOpen = forceState !== undefined ? forceState : !isOpen;

      if (isOpen === targetOpen) return targetOpen;

      if (targetOpen) {
        sidebar._toggleState = ST.OPENING;
        sidebar.classList.add("open");
        sidebar.style.willChange = "transform";
        sidebar.style.transition =
          "transform " +
          duration +
          "ms cubic-bezier(0.4, 0, 0.2, 1), opacity " +
          duration +
          "ms ease";
        sidebar.style.transform = "translateX(0) translateZ(0)";
        sidebar.style.opacity = "1";

        if (overlay) {
          overlay.classList.remove("hidden");
          overlay.style.willChange = "opacity";
          overlay.style.transition = "opacity " + duration * 0.8 + "ms ease";
          overlay.style.opacity = "0";
          overlay.offsetHeight;
          overlay.style.opacity = "1";
          overlay.style.pointerEvents = "auto";
          overlay.classList.add("open");
        }

        document.body.style.overflow = "hidden";

        clearTimeout(sidebar._sbTimer);
        sidebar._sbTimer = setTimeout(function () {
          sidebar._toggleState = ST.OPENED;
          sidebar.style.willChange = "auto";
          if (typeof onOpen === "function") onOpen(sidebar);
        }, duration + 20);

        // ESC close
        sidebar._sbEscHandler = function (e) {
          if (e.key === "Escape")
            engine.sidebar(sidebarId, overlayId, { force: false });
        };
        on(document, "keydown", sidebar._sbEscHandler);
        if (overlay) {
          overlay._sbOverlayClick = function () {
            engine.sidebar(sidebarId, overlayId, { force: false });
          };
          on(overlay, "click", overlay._sbOverlayClick);
        }
      } else {
        sidebar._toggleState = ST.CLOSING;
        sidebar.style.transition =
          "transform " +
          duration * 0.85 +
          "ms cubic-bezier(0.4, 0, 0.2, 1), opacity " +
          duration * 0.85 +
          "ms ease";
        sidebar.style.transform = "translateX(-100%) translateZ(0)";
        sidebar.style.opacity = "0";

        if (overlay) {
          overlay.style.opacity = "0";
          overlay.style.pointerEvents = "none";
        }

        clearTimeout(sidebar._sbTimer);
        sidebar._sbTimer = setTimeout(function () {
          sidebar._toggleState = ST.CLOSED;
          sidebar.classList.remove("open");
          sidebar.style.willChange = "auto";

          if (overlay) {
            overlay.classList.add("hidden");
            overlay.classList.remove("open");
            overlay.style.willChange = "auto";
            overlay.style.pointerEvents = "";
          }

          document.body.style.overflow = "";

          if (sidebar._sbEscHandler) {
            off(document, "keydown", sidebar._sbEscHandler);
            sidebar._sbEscHandler = null;
          }
          if (overlay && overlay._sbOverlayClick) {
            off(overlay, "click", overlay._sbOverlayClick);
            overlay._sbOverlayClick = null;
          }

          if (typeof onClose === "function") onClose(sidebar);
        }, duration + 20);
      }

      return targetOpen;
    },

    // ── Tab ──────────────────────────────────────────────────
    tab: function (containerId, tabName, opts) {
      opts = opts || {};
      var animate = opts.animate !== false;
      var onSwitch = opts.onSwitch || null;

      var container = getEl(containerId);
      if (!container) return;

      var tabs = container.querySelectorAll(".toggle-tab");
      var buttons = container.querySelectorAll("[data-tab]");

      var i;
      for (i = 0; i < tabs.length; i++) {
        var isActive = tabs[i].dataset.tab === tabName;
        if (animate && isActive) {
          tabs[i].classList.remove("active");
          tabs[i].style.opacity = "0";
          tabs[i].style.transform = "translateY(4px)";
          tabs[i].style.display = "block";
          tabs[i].offsetHeight;
          tabs[i].classList.add("active");
          tabs[i].style.transition = "opacity 250ms ease, transform 200ms ease";
          tabs[i].style.opacity = "1";
          tabs[i].style.transform = "translateY(0)";
          clearTimeout(tabs[i]._tabTimer);
          tabs[i]._tabTimer = setTimeout(
            (function (t) {
              return function () {
                t.style.transition = "";
              };
            })(tabs[i]),
            280,
          );
        } else if (animate) {
          tabs[i].style.opacity = "0";
          tabs[i].style.transform = "translateY(4px)";
          clearTimeout(tabs[i]._tabTimer);
          tabs[i]._tabTimer = setTimeout(
            (function (t) {
              return function () {
                t.classList.remove("active");
                t.style.display = "none";
                t.style.transition = "";
              };
            })(tabs[i]),
            220,
          );
        } else {
          tabs[i].classList.toggle("active", tabs[i].dataset.tab === tabName);
        }
      }

      for (i = 0; i < buttons.length; i++) {
        buttons[i].classList.toggle(
          "active",
          buttons[i].dataset.tab === tabName,
        );
      }

      if (typeof onSwitch === "function") onSwitch(tabName);
    },

    // ── Toast / Notification ─────────────────────────────────
    toast: function (message, opts) {
      opts = opts || {};
      var type = opts.type || "info"; // 'info', 'success', 'error', 'warning'
      var duration = opts.duration || 3500;
      var position = opts.position || "bottom-center"; // 'bottom-center', 'top-right'

      // Create toast element
      var toast = document.createElement("div");
      toast.className = "toggle-toast toggle-toast-" + type;
      toast.setAttribute("role", "alert");
      toast.setAttribute("aria-live", "assertive");

      var icons = {
        info: "info",
        success: "check_circle",
        error: "error",
        warning: "warning",
      };
      var icon = icons[type] || "info";

      toast.innerHTML =
        '<span class="material-symbols-outlined toggle-toast-icon">' +
        icon +
        '</span><span class="toggle-toast-text">' +
        message +
        '</span><button class="toggle-toast-close" aria-label="Close">&times;</button>';

      // Position
      toast.style.position = "fixed";
      toast.style.zIndex = "9999";
      if (position === "top-right") {
        toast.style.top = "20px";
        toast.style.right = "20px";
      } else {
        toast.style.bottom = "24px";
        toast.style.left = "50%";
        toast.style.transform = "translateX(-50%) translateY(20px)";
      }

      // Style
      toast.style.display = "flex";
      toast.style.alignItems = "center";
      toast.style.gap = "10px";
      toast.style.padding = "12px 20px";
      toast.style.borderRadius = "14px";
      toast.style.fontSize = "14px";
      toast.style.fontWeight = "500";
      toast.style.lineHeight = "1.4";
      toast.style.boxShadow =
        "0 4px 20px rgba(0,0,0,0.12), 0 2px 6px rgba(0,0,0,0.06)";
      toast.style.opacity = "0";
      toast.style.transition =
        "opacity 300ms ease, transform 300ms cubic-bezier(0.4, 0, 0.2, 1)";
      toast.style.pointerEvents = "auto";
      toast.style.cursor = "default";
      toast.style.maxWidth = "90vw";

      // Color theming
      var bgMap = {
        info: "rgb(37, 99, 235)",
        success: "rgb(34, 197, 94)",
        error: "rgb(239, 68, 68)",
        warning: "rgb(245, 158, 11)",
      };
      toast.style.background = bgMap[type] || bgMap.info;
      toast.style.color = "#fff";

      // Close button style
      var closeBtn = toast.querySelector(".toggle-toast-close");
      closeBtn.style.background = "transparent";
      closeBtn.style.border = "none";
      closeBtn.style.color = "rgba(255,255,255,0.8)";
      closeBtn.style.fontSize = "20px";
      closeBtn.style.cursor = "pointer";
      closeBtn.style.padding = "0 0 0 8px";
      closeBtn.style.lineHeight = "1";
      closeBtn.style.marginLeft = "auto";
      closeBtn.style.flexShrink = "0";

      document.body.appendChild(toast);

      // Animate in
      toast.offsetHeight;
      toast.style.opacity = "1";
      if (position === "bottom-center") {
        toast.style.transform = "translateX(-50%) translateY(0)";
      } else {
        toast.style.transform = "translateY(0)";
      }

      var toastId = setTimeout(function () {
        dismiss(toast);
      }, duration);

      // Close button
      closeBtn.addEventListener("click", function () {
        clearTimeout(toastId);
        dismiss(toast);
      });

      function dismiss(t) {
        t.style.opacity = "0";
        if (position === "bottom-center") {
          t.style.transform = "translateX(-50%) translateY(20px)";
        } else {
          t.style.transform = "translateY(-10px)";
        }
        setTimeout(function () {
          if (t.parentNode) t.parentNode.removeChild(t);
        }, 300);
      }
    },

    // ── Initialize outside-click dismiss for all dropdowns ───
    initOutsideDismiss: function () {
      var self = this;
      on(document, "click", function (e) {
        if (self._activeDropdown) {
          var dd = self._activeDropdown;
          var menu = dd.menu;
          var trigger = dd.trigger;
          if (!menu.contains(e.target) && !trigger.contains(e.target)) {
            menu.classList.remove("open");
            setAttr(trigger, "aria-expanded", "false");
            self._activeDropdown = null;
          }
        }
      });
    },

    // ── Auto-init all [data-toggle] elements on DOM ──────────
    init: function (root) {
      root = root || document;

      // Panel toggles
      var toggles = root.querySelectorAll('[data-toggle="panel"]');
      for (var i = 0; i < toggles.length; i++)
        (function (t) {
          var target = t.getAttribute("aria-controls") || t.dataset.target;
          var persist = t.dataset.persist || null;
          var group = t.dataset.accordionGroup || null;
          on(t, "click", function (e) {
            e.preventDefault();
            engine.toggle(target, {
              ariaControls: target,
              persistKey: persist,
              accordionGroup: group,
            });
          });
        })(toggles[i]);

      // Modal toggles
      var modalTriggers = root.querySelectorAll('[data-toggle="modal"]');
      for (var j = 0; j < modalTriggers.length; j++)
        (function (t) {
          var target = t.getAttribute("aria-controls") || t.dataset.target;
          var isClose = t.dataset.modalClose === "true";
          on(t, "click", function (e) {
            e.preventDefault();
            engine.modal(target, { force: isClose ? false : undefined });
          });
        })(modalTriggers[j]);

      // Dropdown toggles
      var ddTriggers = root.querySelectorAll('[data-toggle="dropdown"]');
      for (var k = 0; k < ddTriggers.length; k++)
        (function (t) {
          on(t, "click", function (e) {
            e.stopPropagation();
            engine.dropdown(t);
          });
          // Keyboard
          on(t, "keydown", function (e) {
            if (e.key === "Enter" || e.key === " ") {
              e.preventDefault();
              engine.dropdown(t);
            } else if (e.key === "Escape") {
              engine.dropdown(t, { force: false });
            }
          });
        })(ddTriggers[k]);

      // Sidebar toggles
      var sbTriggers = root.querySelectorAll('[data-toggle="sidebar"]');
      for (var l = 0; l < sbTriggers.length; l++)
        (function (t) {
          var sidebarId = t.dataset.sidebar || t.getAttribute("aria-controls");
          var overlayId = t.dataset.overlay;
          on(t, "click", function (e) {
            e.preventDefault();
            engine.sidebar(sidebarId, overlayId);
          });
        })(sbTriggers[l]);

      // Tab containers
      var tabContainers = root.querySelectorAll("[data-tab-container]");
      for (var m = 0; m < tabContainers.length; m++)
        (function (tc) {
          var containerId = tc.id;
          var buttons = tc.querySelectorAll("[data-tab]");
          for (var n = 0; n < buttons.length; n++)
            (function (b) {
              var tabName = b.dataset.tab;
              on(b, "click", function (e) {
                e.preventDefault();
                engine.tab(containerId, tabName);
              });
            })(buttons[n]);
        })(tabContainers[m]);
    },

    // ── Utility: restore persisted states on page load ───────
    restorePersisted: function () {
      var panels = document.querySelectorAll("[data-persist]");
      for (var i = 0; i < panels.length; i++) {
        var key = panels[i].dataset.persist;
        if (!key) continue;
        var val;
        try {
          val = localStorage.getItem(key);
        } catch (e) {}
        if (val === "true") {
          engine.panel(panels[i], { force: true, duration: 0 });
        }
      }
    },

    // ── Utility: check if an element is open ─────────────────
    isOpen: function (el) {
      el = getEl(el);
      return el && el.classList.contains("open");
    },
  };

  // ── Expose ─────────────────────────────────────────────────
  window.ToggleEngine = engine;

  // Auto-init on DOMContentLoaded
  if (document.readyState === "loading") {
    on(document, "DOMContentLoaded", function () {
      engine.initOutsideDismiss();
      engine.init();
      engine.restorePersisted();
    });
  } else {
    engine.initOutsideDismiss();
    engine.init();
    engine.restorePersisted();
  }
})();

// ── THEME COLOR SYSTEM ──────────────────────────────────────────
(function () {
  var THEME_KEY = "appThemeColors";

  var PRESETS = {
    bsi: {
      name: "BSI (Default)",
      light: {
        primary: "#008958",
        primaryContainer: "#D2F5DC",
        secondary: "#C9A84C",
        secondaryContainer: "#FAF5D2",
        text: "#0F172A",
        surface: "#FFFFFF",
        surfaceAlt: "#F1F5F9",
        success: "#22C55E",
        warning: "#F59E0B",
        error: "#EF4444",
      },
      dark: {
        primary: "#34D399",
        primaryContainer: "#064E3B",
        secondary: "#FBBF24",
        secondaryContainer: "#422800",
        text: "#F1F5F9",
        surface: "#1A1D27",
        surfaceAlt: "#252834",
        success: "#22C55E",
        warning: "#FBBF24",
        error: "#FFB4AB",
      },
    },
    muamalat: {
      name: "Muamalat",
      light: {
        primary: "#009B4E",
        primaryContainer: "#D4F5E0",
        secondary: "#6B7280",
        secondaryContainer: "#F3F4F6",
        text: "#0F172A",
        surface: "#FFFFFF",
        surfaceAlt: "#F9FAFB",
      },
      dark: {
        primary: "#4ADE80",
        primaryContainer: "#064E3B",
        secondary: "#9CA3AF",
        secondaryContainer: "#374151",
        text: "#F1F5F9",
        surface: "#1A1D27",
        surfaceAlt: "#252834",
      },
    },
    "syariah-gold": {
      name: "Syariah Gold",
      light: {
        primary: "#007A4B",
        primaryContainer: "#E0F5E8",
        secondary: "#C9A84C",
        secondaryContainer: "#FEF7E0",
        text: "#1A1A2E",
        surface: "#FFFAF0",
        surfaceAlt: "#F5F0E0",
      },
      dark: {
        primary: "#34D399",
        primaryContainer: "#064E3B",
        secondary: "#FBBF24",
        secondaryContainer: "#422800",
        text: "#F1F5F9",
        surface: "#1C1A12",
        surfaceAlt: "#262318",
      },
    },
    "bca-syariah": {
      name: "BCA Syariah",
      light: {
        primary: "#009D5C",
        primaryContainer: "#DCFCE7",
        secondary: "#059669",
        secondaryContainer: "#D1FAE5",
        text: "#0F172A",
        surface: "#FFFFFF",
        surfaceAlt: "#F0FDF4",
      },
      dark: {
        primary: "#22C55E",
        primaryContainer: "#052E16",
        secondary: "#34D399",
        secondaryContainer: "#064E3B",
        text: "#F1F5F9",
        surface: "#0A1A0F",
        surfaceAlt: "#0F2816",
      },
    },
    "btpn-syariah": {
      name: "BTPN Syariah",
      light: {
        primary: "#00A97B",
        primaryContainer: "#CCFBF1",
        secondary: "#0D9488",
        secondaryContainer: "#CCFBF1",
        text: "#0F172A",
        surface: "#FFFFFF",
        surfaceAlt: "#F0FDFA",
      },
      dark: {
        primary: "#34D399",
        primaryContainer: "#064E3B",
        secondary: "#2DD4BF",
        secondaryContainer: "#134E4A",
        text: "#F1F5F9",
        surface: "#0A1A15",
        surfaceAlt: "#0F2820",
      },
    },
    default: {
      name: "SmartBank Lama",
      light: {
        primary: "#2563EB",
        primaryContainer: "#DBEAFE",
        secondary: "#64748B",
        secondaryContainer: "#F1F5F9",
        text: "#0F172A",
        surface: "#FFFFFF",
        surfaceAlt: "#F1F5F9",
      },
      dark: {
        primary: "#34D399",
        primaryContainer: "#064E3B",
        secondary: "#9CA3AF",
        secondaryContainer: "#374151",
        text: "#F1F5F9",
        surface: "#1A1D27",
        surfaceAlt: "#252834",
      },
    },
  };

  function hexToRgb(hex) {
    hex = (hex || "").replace("#", "");
    if (hex.length === 3)
      hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
    var r = parseInt(hex.substring(0, 2), 16),
      g = parseInt(hex.substring(2, 4), 16),
      b = parseInt(hex.substring(4, 6), 16);
    return isNaN(r + g + b) ? null : r + " " + g + " " + b;
  }

  function applyColors(colors) {
    if (!colors) return;
    var root = document.documentElement;
    var map = {
      primary: "--primary",
      primaryContainer: "--primary-container",
      secondary: "--secondary",
      secondaryContainer: "--secondary-container",
      text: "--text",
      surface: "--surface",
      surfaceAlt: "--surface-alt",
      success: "--success",
      warning: "--warning",
      error: "--error",
    };
    for (var k in map) {
      if (colors[k]) root.style.setProperty(map[k], hexToRgb(colors[k]));
    }
  }

  function getSavedColors() {
    try {
      return JSON.parse(localStorage.getItem(THEME_KEY));
    } catch (e) {
      return null;
    }
  }

  function applyPreset(id) {
    var preset = PRESETS[id];
    if (!preset) return;
    var isDark = document.documentElement.classList.contains("dark");
    var target = isDark ? preset.dark : preset.light;
    applyColors(target);
    localStorage.setItem(
      THEME_KEY,
      JSON.stringify({ preset: id, colors: target }),
    );
    return target;
  }

  function applyCustomColors(colors) {
    applyColors(colors);
    localStorage.setItem(
      THEME_KEY,
      JSON.stringify({ preset: "custom", colors: colors }),
    );
  }

  function resetTheme() {
    localStorage.removeItem(THEME_KEY);
    var root = document.documentElement;
    [
      "--primary",
      "--primary-container",
      "--secondary",
      "--secondary-container",
      "--text",
      "--surface",
      "--surface-alt",
      "--success",
      "--warning",
      "--error",
    ].forEach(function (p) {
      root.style.removeProperty(p);
    });
  }

  var saved = getSavedColors();
  if (saved && saved.colors) applyColors(saved.colors);

  window.addEventListener("storage", function (e) {
    if (e.key === THEME_KEY && e.newValue) {
      try {
        var d = JSON.parse(e.newValue);
        if (d.colors) applyColors(d.colors);
      } catch (ex) {}
    }
    if (e.key === "appTheme") {
      var s = getSavedColors();
      if (s && s.preset && s.preset !== "custom") applyPreset(s.preset);
    }
  });

  window.ThemeEngine = {
    applyPreset: applyPreset,
    applyCustomColors: applyCustomColors,
    resetTheme: resetTheme,
    getPreset: function (id) {
      return PRESETS[id] || PRESETS.bsi;
    },
    getSavedColors: getSavedColors,
    PRESETS: PRESETS,
    applyColors: applyColors,
  };
})();
