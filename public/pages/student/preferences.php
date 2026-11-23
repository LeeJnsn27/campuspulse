<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Preferences</title>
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
          <li><button type="button" class="nav-item-btn active" data-nav="preferences"><span class="nav-label">Preferences</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="faqs"><span class="nav-label">FAQs</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="accessibility"><span class="nav-label">Accessibility</span></button></li>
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
          <h1>Preferences</h1>
        </div>
      </div>

      <div class="pref-card">
        <p style="color: var(--text-muted); font-size: 0.82rem; margin-bottom: 18px;">
          Loaded from your browser's localStorage. Never sent to our servers.
        </p>

        <div class="pref-section">
          <div class="pref-section-title">Primary goal</div>
          <div id="goalChips" class="chip-group">
            <button type="button" class="pref-chip active" data-value="Manage academic stress">Manage academic stress</button>
            <button type="button" class="pref-chip" data-value="Vent safely">Vent safely</button>
            <button type="button" class="pref-chip" data-value="Find a counselor">Find a counselor</button>
            <button type="button" class="pref-chip" data-value="Improve sleep">Improve sleep</button>
          </div>
        </div>

        <div class="pref-section">
          <div class="pref-section-title">Main external stressors</div>
          <div id="stressorChips" class="chip-group">
            <button type="button" class="pref-chip active" data-value="Exams">Exams</button>
            <button type="button" class="pref-chip active" data-value="Financial">Financial</button>
            <button type="button" class="pref-chip" data-value="Social">Social</button>
            <button type="button" class="pref-chip" data-value="Post-grad">Post-grad</button>
          </div>
        </div>

        <div class="pref-section">
          <div class="pref-section-title">Preferred AI tone</div>
          <div id="toneChips" class="chip-group">
            <button type="button" class="pref-chip active" data-value="Gentle">Gentle</button>
            <button type="button" class="pref-chip" data-value="Direct">Direct</button>
            <button type="button" class="pref-chip" data-value="Just listen">Just listen</button>
          </div>
        </div>

        <div class="pref-actions">
          <span id="prefSaveFeedback" class="save-feedback"></span>
          <button id="btnSavePreferences" type="button" class="btn btn-primary">Save Changes</button>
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