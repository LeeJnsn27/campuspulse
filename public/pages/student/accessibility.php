<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Accessibility</title>
  <script>
  (function () {
    const theme = localStorage.getItem("campulse_theme") || "light";
    document.documentElement.setAttribute("data-theme", theme);
  })();
</script>
  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <div class="portal-layout">
    <aside id="sidebar" class="sidebar">
      <div>
        <div class="sidebar-top">
          <div class="brand-badge">
            <span class="brand-dot">~</span>
            <span class="brand-text">CampusPulse</span>
          </div>
          <button id="btnCollapseSidebar" type="button" class="collapse-btn" title="Toggle sidebar">&#9776;</button>
        </div>

        <ul class="nav-list">
          <li><button type="button" class="nav-item-btn" data-nav="chat"><span class="nav-label">AI Chat</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="forum"><span class="nav-label">Community Forum</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="book"><span class="nav-label">Book Counselor</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="schedule"><span class="nav-label">My Schedule</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="preferences"><span class="nav-label">Preferences</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="faqs"><span class="nav-label">FAQs</span></button></li>
          <li><button type="button" class="nav-item-btn active" data-nav="accessibility"><span class="nav-label">Accessibility</span></button></li>
        </ul>
      </div>

      <div class="sidebar-footer">
        <div class="sidebar-anon-box">
          <span class="anon-avatar"></span>
          <div class="sidebar-anon-meta">
            <div style="font-size: 0.72rem; color: var(--text-muted);">Anonymous ID</div>
            <div id="sidebarAnonId" style="font-size: 0.85rem; font-weight: 700;">a7f3...9b2c</div>
          </div>
        </div>
        <button id="btnSignOut" type="button" class="btn" style="width: 100%; padding: 8px 12px;">
          <span class="nav-label">Sign Out</span>
        </button>
      </div>
    </aside>

    <main class="portal-main">
      <div class="page-topbar">
        <div>
          <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 4px;">Settings / Accessibility</div>
          <h1>Adjust contrast, text and motion</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem;">Adjust how the app looks, reads and moves.</p>
        </div>
      </div>

      <div class="pref-card">
        <div class="a11y-row">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">High Contrast Mode</div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">Stronger color contrast for text and controls.</div>
          </div>
          <label class="switch-wrap">
            <span id="labelHighContrast" class="switch-state-label">On</span>
            <input id="toggleHighContrast" type="checkbox" checked />
            <span class="switch-slider"></span>
          </label>
        </div>

        <div class="a11y-row">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">Large Text Scaling</div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">Increase text size across the app.</div>
          </div>
          <label class="switch-wrap">
            <span id="labelLargeText" class="switch-state-label">Off</span>
            <input id="toggleLargeText" type="checkbox" />
            <span class="switch-slider"></span>
          </label>
        </div>

        <div class="a11y-row">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">Screen Reader Optimization</div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">Adds descriptive labels and a simplified reading order.</div>
          </div>
          <label class="switch-wrap">
            <span id="labelScreenReader" class="switch-state-label">On</span>
            <input id="toggleScreenReader" type="checkbox" checked />
            <span class="switch-slider"></span>
          </label>
        </div>

        <div class="a11y-row" style="border-bottom: none; padding-bottom: 0;">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">Reduce Motion</div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">Minimizes animations such as spinners and transitions.</div>
          </div>
          <label class="switch-wrap">
            <span id="labelReduceMotion" class="switch-state-label">Off</span>
            <input id="toggleReduceMotion" type="checkbox" />
            <span class="switch-slider"></span>
          </label>
        </div>

        <div class="pref-actions">
          <span style="font-size: 0.82rem; color: var(--text-muted);">
            Preferences are saved on this device only (localStorage).
          </span>
          <div style="display: flex; align-items: center; gap: 12px;">
            <span id="a11ySaveFeedback" class="save-feedback"></span>
            <button id="btnSaveAccessibility" type="button" class="btn btn-microsoft">Save changes</button>
          </div>
        </div>
      </div>
    </main>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>