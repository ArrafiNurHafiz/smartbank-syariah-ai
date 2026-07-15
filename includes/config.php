<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title><?= htmlspecialchars($pageTitle ?? 'SmartBank AI') ?></title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
<script src="../assets/js/data-layer.js"></script>
<script src="../assets/js/data-service.js"></script>
<script>
// ── THEME COLOR OVERRIDE ──
(function(){
  function hexToRgb(h){h=h.replace('#','');if(h.length===3)h=h[0]+h[0]+h[1]+h[1]+h[2]+h[2];var r=parseInt(h.substring(0,2),16),g=parseInt(h.substring(2,4),16),b=parseInt(h.substring(4,6),16);return isNaN(r+g+b)?null:r+' '+g+' '+b;}
  try{var c=JSON.parse(localStorage.getItem('appThemeColors'));if(!c)return;var r=document.documentElement;if(c.primary)r.style.setProperty('--primary',hexToRgb(c.primary));if(c.primaryContainer)r.style.setProperty('--primary-container',hexToRgb(c.primaryContainer));if(c.secondary)r.style.setProperty('--secondary',hexToRgb(c.secondary));if(c.text)r.style.setProperty('--text',hexToRgb(c.text));if(c.surface)r.style.setProperty('--surface',hexToRgb(c.surface));}catch(e){}
})();
</script>
<style>
:root {
  /* ── Background ──────────────────────────────────── */
  --page: 248 250 252;           /* #F8FAFC — main bg */
  --surface: 255 255 255;        /* #FFFFFF — cards, sidebar, navbar */
  --surface-alt: 241 245 249;    /* #F1F5F9 — secondary bg / container */
  --surface-dim: 226 232 240;    /* #E2E8F0 — subtle bg / borders */

  /* ── Primary (Blue — Linear/M3 inspired) ──────────── */
  --primary: 37 99 235;          /* #2563EB */
  --primary-container: 219 234 254; /* #DBEAFE — light blue bg */
  --on-primary: 255 255 255;
  --on-primary-container: 30 64 175;  /* #1E40AF */

  /* ── Secondary ────────────────────────────────────── */
  --secondary: 100 116 139;      /* #64748B */
  --secondary-container: 241 245 249;

  /* ── Text ──────────────────────────────────────────── */
  --text: 15 23 42;              /* #0F172A — heading */
  --text-body: 51 65 85;        /* #334155 — body */
  --text-secondary: 100 116 139; /* #64748B */
  --text-disabled: 148 163 184; /* #94A3B8 */

  /* ── Border ────────────────────────────────────────── */
  --border: 226 232 240;        /* #E2E8F0 — default */
  --border-hover: 203 213 225;  /* #CBD5E1 */

  /* ── Status ────────────────────────────────────────── */
  --success: 34 197 94;         /* #22C55E */
  --warning: 245 158 11;        /* #F59E0B */
  --danger: 239 68 68;          /* #EF4444 — same as --error for compat */
  --error: 239 68 68;           /* #EF4444 — alias for --danger */
  --info: 14 165 233;           /* #0EA5E9 */
  --overlay: 0 0 0;

  /* ── Legacy compat (used by dark theme) ───────────────── */
  --border-light: 226 232 240;
  --error-container: 254 242 242;
  --error-on-container: 100 20 20;
}
.dark {
  --page: 15 17 23;
  --surface: 26 29 39;
  --surface-alt: 37 40 54;
  --surface-dim: 20 23 33;
  --primary: 52 211 153;
  --primary-container: 6 78 59;
  --on-primary: 0 56 41;
  --on-primary-container: 214 250 230;
  --secondary: 156 163 175;
  --secondary-container: 55 65 81;
  --text: 241 245 249;
  --text-secondary: 148 163 184;
  --border: 42 45 53;
  --border-light: 31 34 48;
  --error: 255 180 171;
  --error-container: 147 0 10;
  --error-on-container: 255 200 200;
  --warning: 251 191 36;
  --overlay: 0 0 0;
}

.material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; display: inline-block; line-height: 1; }

/* ── Card & Surface Tokens ──────────────────────────────── */
.glass-card {
  background: rgb(var(--surface));
  border: 1px solid rgb(var(--border));
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.02);
  transition: box-shadow 200ms, transform 200ms;
}
.glass-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.06), 0 2px 4px rgba(0,0,0,0.03);
}

.glass-panel {
  background: rgb(var(--surface));
  border: 1px solid rgb(var(--border));
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.03);
}

/* ── Sidebar ──────────────────────────────────────────────── */
.sidebar-link {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 16px;
  border-radius: 10px;
  color: rgb(var(--text-body));
  font-size: 14px;
  font-weight: 500;
  transition: all 200ms;
  text-decoration: none;
}
.sidebar-link:hover {
  background: rgb(var(--surface-alt));
  color: rgb(var(--text));
}
.sidebar-link.active {
  background: rgb(var(--primary-container));
  color: rgb(var(--primary));
  font-weight: 600;
}
.sidebar-link.active .material-symbols-outlined {
  color: rgb(var(--primary));
}

/* ── Button Tokens ────────────────────────────────────────── */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 10px 20px;
  border-radius: 12px;
  font-size: 14px;
  font-weight: 600;
  line-height: 1;
  transition: all 200ms;
  cursor: pointer;
  border: none;
}
.btn-primary {
  background: rgb(var(--primary));
  color: rgb(var(--on-primary));
}
.btn-primary:hover { background: rgb(29 78 216); } /* #1D4ED8 */
.btn-secondary {
  background: rgb(var(--secondary-container));
  color: rgb(var(--secondary));
}
.btn-secondary:hover { background: rgb(var(--border)); }
.btn-ghost {
  background: transparent;
  color: rgb(var(--text-body));
}
.btn-ghost:hover { background: rgb(var(--surface-alt)); }
.btn-danger {
  background: rgb(var(--danger));
  color: white;
}
.btn-danger:hover { background: rgb(220 38 38); }

/* ── Form Tokens ──────────────────────────────────────────── */
.input-field {
  width: 100%;
  padding: 10px 14px;
  background: rgb(var(--surface));
  border: 1px solid rgb(var(--border));
  border-radius: 12px;
  font-size: 14px;
  color: rgb(var(--text));
  outline: none;
  transition: border-color 200ms, box-shadow 200ms;
}
.input-field:focus {
  border-color: rgb(var(--primary));
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.input-field::placeholder { color: rgb(var(--text-disabled)); }

/* ── Scrollbar ────────────────────────────────────────────── */
::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: rgb(var(--border)); border-radius: 10px; }
::-webkit-scrollbar-thumb:hover { background: rgb(var(--border-hover)); }
.scrolling-hide::-webkit-scrollbar { display: none; }
.scrolling-hide { -ms-overflow-style: none; scrollbar-width: none; }

/* ── Toggle Animation System (Enhanced) ────────────────────── */
/* All toggle animations use GPU acceleration via translateZ(0) */

/* Panel expand/collapse (enhanced — JS-driven height) */
.toggle-panel {
  overflow: hidden;
  will-change: max-height, opacity;
  max-height: 0;
  opacity: 0;
  transform: translateY(-4px) translateZ(0);
  backface-visibility: hidden;
}
.toggle-panel.open,
.toggle-panel.opened {
  max-height: none;
  opacity: 1;
  transform: translateY(0) translateZ(0);
  overflow: visible;
}

/* Modal overlay */
.toggle-overlay {
  transition: opacity 250ms ease;
  opacity: 0;
  pointer-events: none;
  will-change: opacity;
}
.toggle-overlay.open {
  opacity: 1;
  pointer-events: auto;
}

/* Modal content */
.toggle-modal {
  transition: opacity 250ms ease, transform 250ms cubic-bezier(0.4, 0, 0.2, 1);
  opacity: 0;
  transform: scale(0.95) translateY(8px) translateZ(0);
  will-change: transform, opacity;
  backface-visibility: hidden;
}
.toggle-modal.open {
  opacity: 1;
  transform: scale(1) translateY(0) translateZ(0);
}

/* Sidebar slide */
.toggle-slide {
  transition: transform 300ms cubic-bezier(0.4, 0, 0.2, 1), opacity 250ms ease;
  transform: translateX(-100%) translateZ(0);
  opacity: 0;
  will-change: transform;
  backface-visibility: hidden;
}
.toggle-slide.open {
  transform: translateX(0) translateZ(0);
  opacity: 1;
}

/* Tab content */
.toggle-tab {
  transition: opacity 250ms ease, transform 200ms ease;
  opacity: 0;
  transform: translateY(4px) translateZ(0);
  display: none;
  will-change: opacity, transform;
}
.toggle-tab.active {
  opacity: 1;
  transform: translateY(0) translateZ(0);
  display: block;
}

/* Rotate arrow on toggle */
.toggle-arrow {
  transition: transform 250ms cubic-bezier(0.4, 0, 0.2, 1);
  will-change: transform;
}
.toggle-arrow.open {
  transform: rotate(180deg);
}

/* Fade helper */
.toggle-fade {
  transition: opacity 250ms ease;
  opacity: 0;
  will-change: opacity;
}
.toggle-fade.open {
  opacity: 1;
}

/* Notification slide-in */
.toggle-notif {
  transition: transform 400ms cubic-bezier(0.4, 0, 0.2, 1),
              opacity 400ms ease;
  transform: translateY(20px) translateZ(0);
  opacity: 0;
  will-change: transform, opacity;
}
.toggle-notif.open {
  transform: translateY(0) translateZ(0);
  opacity: 1;
}

/* Dropdown */
.toggle-dropdown {
  transition: opacity 200ms ease, transform 200ms cubic-bezier(0.4, 0, 0.2, 1);
  opacity: 0;
  transform: translateY(-4px) scale(0.98) translateZ(0);
  pointer-events: none;
  position: absolute;
  z-index: 50;
  will-change: opacity, transform;
}
.toggle-dropdown.open {
  opacity: 1;
  transform: translateY(0) scale(1) translateZ(0);
  pointer-events: auto;
}

/* Accordion item (enhanced — JS-driven height) */
.toggle-accordion-content {
  overflow: hidden;
  will-change: max-height, opacity;
  max-height: 0;
  opacity: 0;
  transform: translateZ(0);
  backface-visibility: hidden;
}
.toggle-accordion-content.open,
.toggle-accordion-content.opened {
  max-height: none;
  opacity: 1;
  overflow: visible;
}

/* Toggle toast */
.toggle-toast {
  position: fixed;
  z-index: 9999;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 20px;
  border-radius: 14px;
  font-size: 14px;
  font-weight: 500;
  line-height: 1.4;
  box-shadow: 0 4px 20px rgba(0,0,0,0.12), 0 2px 6px rgba(0,0,0,0.06);
  opacity: 0;
  transition: opacity 300ms ease, transform 300ms cubic-bezier(0.4, 0, 0.2, 1);
  pointer-events: auto;
  cursor: default;
  max-width: 90vw;
  will-change: opacity, transform;
  backface-visibility: hidden;
}

/* Toggle switch animation */
.toggle-switch {
  position: relative;
  display: inline-block;
  width: 44px;
  height: 24px;
  cursor: pointer;
}
.toggle-switch input {
  opacity: 0;
  width: 0;
  height: 0;
}
.toggle-slider {
  position: absolute;
  inset: 0;
  background: rgb(var(--border));
  border-radius: 24px;
  transition: background 200ms ease;
}
.toggle-slider::after {
  content: '';
  position: absolute;
  width: 18px;
  height: 18px;
  left: 3px;
  bottom: 3px;
  background: white;
  border-radius: 50%;
  transition: transform 200ms cubic-bezier(0.4, 0, 0.2, 1);
}
.toggle-switch input:checked + .toggle-slider {
  background: rgb(var(--primary));
}
.toggle-switch input:checked + .toggle-slider::after {
  transform: translateX(20px);
}
</style>
<script id="tailwind-config">
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                page: 'rgb(var(--page) / <alpha-value>)',
                background: 'rgb(var(--page) / <alpha-value>)',
                'on-background': 'rgb(var(--text) / <alpha-value>)',

                surface: 'rgb(var(--surface) / <alpha-value>)',
                'charcoal-surface': 'rgb(var(--surface) / <alpha-value>)',
                'surface-container': 'rgb(var(--surface) / <alpha-value>)',
                'surface-container-low': 'rgb(var(--surface-alt) / <alpha-value>)',
                'surface-container-lowest': 'rgb(var(--page) / <alpha-value>)',
                'surface-container-high': 'rgb(var(--surface-alt) / <alpha-value>)',
                'surface-container-highest': 'rgb(var(--surface-alt) / <alpha-value>)',
                'surface-variant': 'rgb(var(--surface-alt) / <alpha-value>)',
                'surface-dim': 'rgb(var(--surface-dim) / <alpha-value>)',
                'surface-bright': 'rgb(var(--surface) / <alpha-value>)',
                'inverse-surface': 'rgb(var(--text) / <alpha-value>)',

                'on-surface': 'rgb(var(--text-body) / <alpha-value>)',
                'ivory-text': 'rgb(var(--text) / <alpha-value>)',
                'inverse-on-surface': 'rgb(var(--page) / <alpha-value>)',

                'on-surface-variant': 'rgb(var(--text-secondary) / <alpha-value>)',

                primary: 'rgb(var(--primary) / <alpha-value>)',
                'surface-tint': 'rgb(var(--primary) / <alpha-value>)',
                'primary-fixed': 'rgb(var(--primary) / <alpha-value>)',
                'primary-fixed-dim': 'rgb(var(--primary) / <alpha-value>)',
                'inverse-primary': 'rgb(var(--primary) / <alpha-value>)',
                'on-primary': 'rgb(var(--on-primary) / <alpha-value>)',
                'on-primary-fixed': 'rgb(var(--on-primary) / <alpha-value>)',
                'on-primary-fixed-variant': 'rgb(var(--on-primary-container) / <alpha-value>)',
                'on-primary-container': 'rgb(var(--on-primary) / <alpha-value>)',
                'primary-container': 'rgb(var(--primary-container) / <alpha-value>)',

                secondary: 'rgb(var(--secondary) / <alpha-value>)',
                'secondary-fixed': 'rgb(var(--secondary) / <alpha-value>)',
                'secondary-fixed-dim': 'rgb(var(--secondary) / <alpha-value>)',
                'on-secondary': 'rgb(var(--text) / <alpha-value>)',
                'on-secondary-fixed': 'rgb(var(--text) / <alpha-value>)',
                'on-secondary-fixed-variant': 'rgb(var(--text) / <alpha-value>)',
                'on-secondary-container': 'rgb(var(--text) / <alpha-value>)',
                'secondary-container': 'rgb(var(--secondary-container) / <alpha-value>)',

                tertiary: 'rgb(var(--secondary) / <alpha-value>)',
                'tertiary-fixed': 'rgb(var(--secondary) / <alpha-value>)',
                'tertiary-fixed-dim': 'rgb(var(--secondary) / <alpha-value>)',
                'on-tertiary': 'rgb(var(--text) / <alpha-value>)',
                'on-tertiary-fixed': 'rgb(var(--text) / <alpha-value>)',
                'on-tertiary-fixed-variant': 'rgb(var(--text) / <alpha-value>)',
                'on-tertiary-container': 'rgb(var(--text) / <alpha-value>)',
                'tertiary-container': 'rgb(var(--secondary-container) / <alpha-value>)',

                error: 'rgb(var(--error) / <alpha-value>)',
                'error-container': 'rgb(var(--error-container) / <alpha-value>)',
                'on-error': 'rgb(var(--text) / <alpha-value>)',
                'on-error-container': 'rgb(var(--error-on-container) / <alpha-value>)',

                outline: 'rgb(var(--border) / <alpha-value>)',
                'outline-variant': 'rgb(var(--border) / <alpha-value>)',

                success: 'rgb(var(--success) / <alpha-value>)',
                'warning-amber': 'rgb(var(--warning) / <alpha-value>)',
                danger: 'rgb(var(--danger) / <alpha-value>)',
                info: 'rgb(var(--info) / <alpha-value>)',
                'bronze-accent': 'rgb(var(--secondary) / <alpha-value>)',
                'sharia-green-deep': 'rgb(var(--primary-container) / <alpha-value>)',
                'text-disabled': 'rgb(var(--text-disabled) / <alpha-value>)',
                'overlay': 'rgb(var(--overlay) / <alpha-value>)',
            },
            borderRadius: {
                DEFAULT: "0.5rem",
                sm: "8px",
                md: "12px",
                lg: "16px",
                xl: "18px",
                full: "9999px"
            },
            boxShadow: {
                'card': '0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.02)',
                'card-hover': '0 4px 12px rgba(0,0,0,0.06), 0 2px 4px rgba(0,0,0,0.03)',
                'dropdown': '0 4px 16px rgba(0,0,0,0.08), 0 2px 4px rgba(0,0,0,0.04)',
                'modal': '0 20px 60px rgba(0,0,0,0.10), 0 8px 20px rgba(0,0,0,0.06)',
                'navbar': '0 1px 3px rgba(0,0,0,0.04)',
            },
            spacing: {
                '1': '4px', '2': '8px', '3': '12px', '4': '16px',
                '5': '20px', '6': '24px', '8': '32px', '10': '40px',
                "unit-md": "16px", "margin-desktop": "32px", "unit-sm": "8px", gutter: "24px",
                "unit-xl": "48px", "unit-lg": "24px", "container-max": "1440px",
                "unit-xs": "4px", "margin-mobile": "16px"
            },
            fontFamily: {
                "headline-lg": ["Plus Jakarta Sans"], "headline-md": ["Plus Jakarta Sans"],
                "body-lg": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"],
                "label-caps": ["Inter"], "data-mono": ["Inter"]
            },
            fontSize: {
                "headline-lg": ["32px", { lineHeight: "1.3", letterSpacing: "-0.02em", fontWeight: "700" }],
                "headline-md": ["22px", { lineHeight: "1.35", letterSpacing: "-0.01em", fontWeight: "600" }],
                "headline-sm": ["18px", { lineHeight: "1.4", fontWeight: "600" }],
                "body-lg": ["16px", { lineHeight: "1.6", fontWeight: "400" }],
                "body-md": ["14px", { lineHeight: "1.6", fontWeight: "400" }],
                "body-sm": ["13px", { lineHeight: "1.5", fontWeight: "400" }],
                "label-caps": ["11px", { lineHeight: "1", letterSpacing: "0.06em", fontWeight: "600" }],
                "data-mono": ["13px", { lineHeight: "1.4", fontWeight: "500" }],
            },
            transitionDuration: {
                DEFAULT: '200ms',
            }
        }
    }
}
</script>
<script src="../assets/js/toggle-engine.js"></script>
<script>
// ── Backward-compatible toggleUtil shim ──────────────────────
// Delegates to ToggleEngine. Kept for legacy code that still
// references `window.toggleUtil.*` directly.
(function() {
  var te = function() { return window.ToggleEngine; };
  window.toggleUtil = {
    panel: function(el, forceState) {
      return te().panel(el, { force: forceState, duration: 0 });
    },
    modal: function(overlayId, forceShow) {
      return te().modal(overlayId, { force: forceShow, duration: 0 });
    },
    dropdown: function(elId, forceState) {
      var el = document.getElementById(elId);
      if (!el) return;
      if (forceState !== undefined) {
        if (forceState) el.classList.add('open');
        else el.classList.remove('open');
      } else {
        el.classList.toggle('open');
      }
      return el.classList.contains('open');
    },
    initDropdowns: function() {
      // Handled by ToggleEngine.initOutsideDismiss()
    },
    tab: function(containerId, tabName) {
      te().tab(containerId, tabName, { animate: false });
    },
    sidebar: function(sidebarId, overlayId, forceState) {
      return te().sidebar(sidebarId, overlayId, { force: forceState, duration: 0 });
    },
    accordion: function(triggerEl, contentId) {
      var content = document.getElementById(contentId);
      if (!content) return;
      te().panel(content, { force: false, duration: 0 });
      te().panel(content, { force: undefined, accordionGroup: content.closest('[data-accordion]') ? 'auto' : undefined });
    }
  };
})();
</script>