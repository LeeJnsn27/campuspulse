<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Counselor Calendar</title>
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
        <button type="button" class="counselor-tab-btn active" data-ctab="calendar">Calendar</button>
        <button type="button" class="counselor-tab-btn" data-ctab="students">Students</button>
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
        <h1>Counselor Schedule</h1>
        <p style="color: var(--text-muted); font-size: 0.9rem;">
          Click any scheduled session block to view details or cancel.
        </p>
      </div>
      <div style="display: flex; gap: 8px; align-items: center;">
        <button id="btnPrevWeek" type="button" class="btn" style="padding: 8px 12px;">&lt; Prev</button>
        <span id="weekRangeLabel" style="font-weight: 700; font-size: 0.9rem; padding: 0 6px;">
          Current Week
        </span>
        <button id="btnNextWeek" type="button" class="btn" style="padding: 8px 12px;">Next &gt;</button>
      </div>
    </div>

    <section class="panel-card">
      <div
        id="weeklyCalendarGrid"
        style="display: grid; grid-template-columns: repeat(7, minmax(120px, 1fr)); gap: 10px; overflow-x: auto;"
      ></div>
    </section>
  </main>

  <!-- APPOINTMENT DETAILS MODAL -->
  <div id="appointmentModal" class="modal-backdrop" aria-hidden="true">
    <div class="modal-panel" style="max-width: 430px;">
      <h2 style="margin-bottom: 6px;">Appointment Details</h2>
      <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 14px;">
        Anonymous student identifier only.
      </p>
      <div id="appointmentModalBody" class="privacy-note" style="margin: 0 0 18px; line-height: 1.6;"></div>
      <div class="modal-actions" style="justify-content: space-between;">
        <button id="btnCancelAppointment" type="button" class="btn" style="color: #991B1B; border-color: #FCA5A5;">
          Cancel Session
        </button>
        <button id="btnCloseAppointmentModal" type="button" class="btn btn-primary">
          Close
        </button>
      </div>
    </div>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>