<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Students Directory</title>
  <script>
    (function () {
      const theme = localStorage.getItem("campulse_theme") || "light";
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>
  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <header class="counselor-topnav">
    <div style="display: flex; align-items: center; gap: 28px; flex-wrap: wrap;">
      <div class="brand-badge">
        <span class="brand-dot">~</span>
        <span>CampusPulse</span>
      </div>
      <nav class="counselor-tabs" aria-label="Counselor Navigation">
        <button type="button" class="counselor-tab-btn" data-ctab="overview">Overview</button>
        <button type="button" class="counselor-tab-btn" data-ctab="calendar">Calendar</button>
        <button type="button" class="counselor-tab-btn active" data-ctab="students">Students</button>
        <button type="button" class="counselor-tab-btn" data-ctab="settings">Settings</button>
        <button type="button" class="counselor-tab-btn" data-ctab="help">Help</button>
      </nav>
    </div>

    <div style="display: flex; align-items: center; gap: 10px;">
      <span class="anon-avatar"></span>
      <button id="btnSignOut" type="button" class="btn" style="padding: 6px 14px;">Sign Out</button>
    </div>
  </header>

  <main class="counselor-main">
    <div class="page-topbar">
      <div>
        <h1>Students Directory</h1>
        <p style="color: var(--text-muted); font-size: 0.9rem;">
          Pseudonymized student records. Select a row to inspect check-in &amp; session history.
        </p>
      </div>
      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <input
          id="studentSearchInput"
          type="search"
          placeholder="Search anon ID or tag..."
          style="padding: 9px 12px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-surface); color: var(--text-primary); min-width: 210px;"
        />
        <select
          id="studentRiskFilter"
          style="padding: 9px 12px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-surface); color: var(--text-primary);"
        >
          <option value="ALL">All Risk Levels</option>
          <option value="HIGH">High</option>
          <option value="MEDIUM">Medium</option>
          <option value="LOW">Low</option>
        </select>
      </div>
    </div>

    <section class="panel-card" style="overflow-x: auto;">
      <table class="data-table">
        <thead>
          <tr>
            <th>Anonymous ID</th>
            <th>Risk Level</th>
            <th>Latest Mood</th>
            <th>Primary Focus</th>
            <th>Last Check-in</th>
          </tr>
        </thead>
        <tbody id="studentsTableBody"></tbody>
      </table>
    </section>
  </main>

  <!-- STUDENT HISTORY DRAWER -->
  <div id="studentHistoryDrawer" class="drawer-backdrop" aria-hidden="true">
    <div class="drawer-panel">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted);">STUDENT HISTORY</span>
        <button id="btnCloseStudentDrawer" type="button" class="btn" style="padding: 4px 10px; font-size: 0.8rem;">
          Close
        </button>
      </div>
      <div id="studentDrawerContent" style="margin-top: 14px;"></div>
    </div>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>