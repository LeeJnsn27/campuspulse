<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Counselor Settings</title>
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
        <button type="button" class="counselor-tab-btn" data-ctab="students">Students</button>
        <button type="button" class="counselor-tab-btn active" data-ctab="settings">Settings</button>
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
        <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 4px;">Counselor / Settings</div>
        <h1>Availability &amp; Alert Preferences</h1>
        <p style="color: var(--text-muted); font-size: 0.9rem;">
          Configure your consultation hours and escalation alert notifications.
        </p>
      </div>
    </div>

    <div class="pref-card" style="max-width: 760px;">
      <form id="counselorSettingsForm">
        <div class="pref-section">
          <div class="pref-section-title">Default Consultation Hours</div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">
            <div class="field-group" style="margin-bottom: 0;">
              <label for="workStartTime">Start Time</label>
              <input id="workStartTime" type="time" value="09:00" />
            </div>
            <div class="field-group" style="margin-bottom: 0;">
              <label for="workEndTime">End Time</label>
              <input id="workEndTime" type="time" value="17:00" />
            </div>
          </div>
        </div>

        <div class="a11y-row">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">High-Risk Escalation Alerts</div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">
              Highlight student-confirmed crisis alerts immediately in Overview.
            </div>
          </div>
          <label class="switch-wrap">
            <input id="toggleHighRiskAlerts" type="checkbox" checked />
            <span class="switch-slider"></span>
          </label>
        </div>

        <div class="a11y-row" style="border-bottom: none; padding-bottom: 0;">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">Session Reminder Summary</div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">
              Show daily upcoming counseling schedule reminders.
            </div>
          </div>
          <label class="switch-wrap">
            <input id="toggleSessionReminders" type="checkbox" checked />
            <span class="switch-slider"></span>
          </label>
        </div>

        <div class="pref-actions">
          <a href="setup.php" class="btn" style="text-decoration: none;">Calendar Setup</a>
          <div style="display: flex; align-items: center; gap: 12px;">
            <span id="counselorSettingsFeedback" class="save-feedback"></span>
            <button id="btnSaveCounselorSettings" type="submit" class="btn btn-primary">Save Settings</button>
          </div>
        </div>
      </form>
    </div>
  </main>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>