(function () {
  "use strict";

  const html = document.documentElement;

  const theme = localStorage.getItem("campulse_theme") || "light";
  const highContrast =
    localStorage.getItem("campulse_high_contrast") === "true";
  const largeText =
    localStorage.getItem("campulse_large_text") === "true";

  html.setAttribute("data-theme", theme);
  html.classList.toggle("high-contrast", highContrast);
  html.classList.toggle("large-text", largeText);
})();
