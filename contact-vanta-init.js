/**
 * Vanta.js NET background for #contact only.
 * Colors follow html[data-color-theme] and body.light-theme (same rules as the rest of the site).
 */
(function () {
  "use strict";

  var bgEl = document.getElementById("contact-vanta-bg");
  var contactSection = document.getElementById("contact");

  if (!bgEl) return;
  if (typeof window.VANTA === "undefined" || !window.VANTA.NET || typeof window.THREE === "undefined") {
    return;
  }

  /**
   * NET uses numeric 0xRRGGBB for `color` (line glow / nodes) and `backgroundColor` (clear color).
   * Paired per accent theme; light theme uses softer clears so the section stays readable.
   */
  var NET_THEME = {
    blue: {
      dark: { color: 0x38bdf8, backgroundColor: 0x071525 },
      light: { color: 0x0284c7, backgroundColor: 0xe0f2fe },
    },
    purple: {
      dark: { color: 0xc084fc, backgroundColor: 0x140828 },
      light: { color: 0x9333ea, backgroundColor: 0xf3e8ff },
    },
    red: {
      dark: { color: 0xf87171, backgroundColor: 0x1c0808 },
      light: { color: 0xdc2626, backgroundColor: 0xfff1f2 },
    },
    yellow: {
      dark: { color: 0xfbbf24, backgroundColor: 0x1e1808 },
      light: { color: 0xd97706, backgroundColor: 0xfffbeb },
    },
    green: {
      dark: { color: 0x4ade80, backgroundColor: 0x082818 },
      light: { color: 0x16a34a, backgroundColor: 0xf0fdf4 },
    },
  };

  var prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

  function isLightTheme() {
    return document.body.classList.contains("light-theme");
  }

  function currentColorTheme() {
    var name = document.documentElement.getAttribute("data-color-theme");
    return NET_THEME[name] ? name : "blue";
  }

  function paletteForUi() {
    var pal = NET_THEME[currentColorTheme()];
    return isLightTheme() ? pal.light : pal.dark;
  }

  var netEffect = null;

  function applyNetColors() {
    if (!netEffect || typeof netEffect.setOptions !== "function") return;
    var p = paletteForUi();
    netEffect.setOptions({
      color: p.color,
      backgroundColor: p.backgroundColor,
    });
  }

  function resizeNet() {
    if (netEffect && typeof netEffect.resize === "function") {
      netEffect.resize();
    }
  }

  function bindThemeHooks() {
    var moHtml = new MutationObserver(function () {
      applyNetColors();
    });
    moHtml.observe(document.documentElement, {
      attributes: true,
      attributeFilter: ["data-color-theme"],
    });

    var moBody = new MutationObserver(function () {
      applyNetColors();
    });
    moBody.observe(document.body, {
      attributes: true,
      attributeFilter: ["class"],
    });
  }

  function boot() {
    if (prefersReducedMotion.matches) {
      bgEl.classList.add("contact-vanta-bg--static");
      return;
    }

    var initial = paletteForUi();

    netEffect = window.VANTA.NET({
      el: "#contact-vanta-bg",
      THREE: window.THREE,
      mouseControls: true,
      touchControls: true,
      gyroControls: false,
      minHeight: 200.0,
      minWidth: 200.0,
      scale: 1.0,
      scaleMobile: 1.0,
      color: initial.color,
      backgroundColor: initial.backgroundColor,
    });

    bindThemeHooks();
    applyNetColors();

    window.addEventListener("resize", resizeNet, { passive: true });

    if (contactSection && typeof ResizeObserver !== "undefined") {
      var ro = new ResizeObserver(resizeNet);
      ro.observe(contactSection);
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
