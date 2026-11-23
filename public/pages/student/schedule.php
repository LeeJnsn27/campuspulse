<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — My Schedule</title>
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
          <li><button type="button" class="nav-item-btn active" data-nav="schedule"><span class="nav-label">My Schedule</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="preferences"><span class="nav-label">Preferences</span></button></li>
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
          <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 4px;">Counseling / My schedule</div>
          <h1>Your upcoming counselor sessions</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem;">Review your appointments and make room for support.</p>
        </div>
        <button id="btnBookNewSession" type="button" class="btn btn-microsoft">Book a session</button>
      </div>

      <div id="sessionsContainer" class="session-list"></div>

      <div class="privacy-note">
        Sessions are linked to your anonymous hashed ID only. No personal data is stored.
      </div>
    </main>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>