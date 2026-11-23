<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Counselor Overview</title>
  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <header class="counselor-topnav">
    <div style="display: flex; align-items: center; gap: 28px; flex-wrap: wrap;">
      <div class="brand-badge">
        <span class="brand-dot">~</span>
        <span>CampusPulse</span>
      </div>
      <nav class="counselor-tabs">
        <button type="button" class="counselor-tab-btn active" data-ctab="overview">Overview</button>
        <button type="button" class="counselor-tab-btn" data-ctab="calendar">Calendar</button>
        <button type="button" class="counselor-tab-btn" data-ctab="students">Students</button>
        <button type="button" class="counselor-tab-btn" data-ctab="settings">Settings</button>
        <button type="button" class="counselor-tab-btn" data-ctab="help">Help</button>
      </nav>
    </div>

    <div style="display: flex; align-items: center; gap: 10px;">
      <span class="anon-avatar"></span>
      <a href="../auth/login.php" class="btn" style="padding: 6px 14px; text-decoration: none;">Sign Out</a>
    </div>
  </header>

  <main class="counselor-main">
    <div class="overview-grid">
      <!-- ACTIVE ESCALATIONS -->
      <section class="panel-card">
        <h2 style="font-size: 1rem;">Active Escalations</h2>
        <p style="color: var(--text-muted); font-size: 0.78rem; margin-bottom: 14px;">
          Student-confirmed alerts. Anonymous IDs only.
        </p>

        <div id="escalationsList"></div>

        <div style="text-align: center; margin-top: 12px;">
          <button id="btnViewAllEscalations" type="button" class="btn" style="padding: 6px 12px; font-size: 0.8rem;">
            View all escalations
          </button>
        </div>
      </section>

      <!-- CAMPUS MOOD TRENDS -->
      <section class="panel-card">
        <h2 style="font-size: 1rem;">Campus Mood Trends</h2>
        <p style="color: var(--text-muted); font-size: 0.78rem;">Aggregated and anonymized. Last 7 days.</p>

        <div class="kpi-row">
          <div class="kpi-box">
            <div style="font-size: 0.72rem; color: var(--text-muted);">Open Alerts</div>
            <div id="kpiOpenAlerts" style="font-size: 1.25rem; font-weight: 800;">3</div>
          </div>
          <div class="kpi-box">
            <div style="font-size: 0.72rem; color: var(--text-muted);">Avg mood score</div>
            <div style="font-size: 1.25rem; font-weight: 800;">3.4 / 5</div>
          </div>
          <div class="kpi-box">
            <div style="font-size: 0.72rem; color: var(--text-muted);">Check-ins this week</div>
            <div style="font-size: 1.25rem; font-weight: 800;">812</div>
          </div>
          <div class="kpi-box">
            <div style="font-size: 0.72rem; color: var(--text-muted);">Sessions today</div>
            <div style="font-size: 1.25rem; font-weight: 800;">6</div>
          </div>
        </div>

        <div style="border: 1px dashed var(--border-color); border-radius: 10px; padding: 14px;">
          <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 10px;">
            Mood trend (1 = low, 5 = high) — Mon to Sun
          </div>
          <svg id="moodTrendSvg" viewBox="0 0 600 180" width="100%" height="180" aria-label="Campus Mood Trends Chart">
            <line x1="40" y1="20" x2="570" y2="20" stroke="currentColor" stroke-opacity="0.1" />
            <line x1="40" y1="65" x2="570" y2="65" stroke="currentColor" stroke-opacity="0.1" />
            <line x1="40" y1="110" x2="570" y2="110" stroke="currentColor" stroke-opacity="0.1" />
            <line x1="40" y1="155" x2="570" y2="155" stroke="currentColor" stroke-opacity="0.1" />
            <polyline
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
              points="55,105 140,85 225,120 310,72 395,92 480,48 565,60"
            />
            <circle cx="55" cy="105" r="4" fill="currentColor" />
            <circle cx="140" cy="85" r="4" fill="currentColor" />
            <circle cx="225" cy="120" r="4" fill="currentColor" />
            <circle cx="310" cy="72" r="4" fill="currentColor" />
            <circle cx="395" cy="92" r="4" fill="currentColor" />
            <circle cx="480" cy="48" r="4" fill="currentColor" />
            <circle cx="565" cy="60" r="4" fill="currentColor" />
            <text x="55" y="174" text-anchor="middle" font-size="11" fill="currentColor">Mon</text>
            <text x="140" y="174" text-anchor="middle" font-size="11" fill="currentColor">Tue</text>
            <text x="225" y="174" text-anchor="middle" font-size="11" fill="currentColor">Wed</text>
            <text x="310" y="174" text-anchor="middle" font-size="11" fill="currentColor">Thu</text>
            <text x="395" y="174" text-anchor="middle" font-size="11" fill="currentColor">Fri</text>
            <text x="480" y="174" text-anchor="middle" font-size="11" fill="currentColor">Sat</text>
            <text x="565" y="174" text-anchor="middle" font-size="11" fill="currentColor">Sun</text>
          </svg>
        </div>
      </section>
    </div>
  </main>

  <!-- ESCALATION DETAIL DRAWER -->
  <div id="escalationDrawer" class="drawer-backdrop">
    <div class="drawer-panel">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted);">ESCALATION DETAIL</span>
        <button id="btnCloseDrawer" type="button" class="btn" style="padding: 4px 10px; font-size: 0.8rem;">Close</button>
      </div>

      <div id="drawerContent" style="margin-top: 14px;"></div>

      <div style="display: flex; gap: 10px; margin-top: 20px;">
        <button id="btnMarkResolved" type="button" class="btn" style="flex: 1; background: #15803D; color: #FFFFFF; border: none;">
          Mark as Resolved
        </button>
        <button id="btnOpenFollowupModal" type="button" class="btn" style="flex: 1;">
          Schedule Follow-up
        </button>
      </div>
    </div>
  </div>

  <!-- ARCHIVE ESCALATION CONFIRMATION MODAL -->
  <div id="archiveEscalationModal" class="modal-backdrop">
    <div class="modal-panel" style="max-width: 420px; text-align: center;">
      <div style="font-size: 2rem; color: #D97706; margin-bottom: 8px;">&#9888;</div>
      <h2>Archive this escalation?</h2>
      <p style="color: var(--text-muted); font-size: 0.85rem; margin: 6px 0 14px;">
        This will remove the alert from your active queue.
      </p>
      <div id="archiveHashPreview" class="privacy-note" style="margin: 0 0 18px; font-size: 0.78rem;"></div>
      <div style="display: flex; gap: 10px; justify-content: center;">
        <button id="btnCancelArchive" type="button" class="btn" style="flex: 1;">Cancel</button>
        <button id="btnConfirmArchive" type="button" class="btn" style="flex: 1; background: #15803D; color: #FFFFFF; border: none;">
          Confirm Resolution
        </button>
      </div>
    </div>
  </div>

  <!-- SCHEDULE FOLLOW-UP MODAL -->
  <div id="followupModal" class="modal-backdrop">
    <div class="modal-panel" style="max-width: 420px;">
      <div style="text-align: center; margin-bottom: 14px;">
        <div style="font-size: 1.8rem;">&#128197;</div>
        <h2>Schedule Follow-up Session</h2>
      </div>
      <div id="followupAnonBox" class="privacy-note" style="margin: 0 0 14px; font-size: 0.8rem;"></div>
      <form id="followupForm">
        <div class="field-group">
          <label for="followupDate">Select Date</label>
          <input id="followupDate" type="text" value="Thursday, Oct 22, 2026" required />
        </div>
        <div class="field-group">
          <label for="followupTime">Select Time</label>
          <input id="followupTime" type="text" value="10:30 AM" required />
        </div>
        <div class="modal-actions">
          <button id="btnCancelFollowup" type="button" class="btn">Cancel</button>
          <button type="submit" class="btn btn-primary">Send Calendar Invite</button>
        </div>
      </form>
    </div>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>