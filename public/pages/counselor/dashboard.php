
<?php
require_once dirname(__DIR__, 3) . '/php/app/page-auth.php';

$activeCounselorTab = 'dashboard';
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Counselor Overview</title>

  <script>
    (function () {
      const theme = "dark";
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
  <link rel="stylesheet" href="../../assets/css/counselor-dashboard.css" />
</head>
<body>

  <?php
  $activeCounselorTab = 'overview';
  require_once dirname(__DIR__, 2) . '/components/counselor-navbar.php';
  ?>

  <main class="counselor-main">
    <div class="overview-grid">

      <!-- ACTIVE ESCALATIONS -->
      <section class="panel-card">
        <h2 style="font-size: 1rem;">Active Escalations</h2>

        <p style="color: var(--text-muted); font-size: 0.78rem; margin-bottom: 14px;">
          Student-confirmed alerts. Anonymous IDs only.
        </p>

        <div id="escalationsList">
          <p style="color: var(--text-muted);">Loading escalations...</p>
        </div>

        <div style="text-align: center; margin-top: 12px;">
          <button
            id="btnViewAllEscalations"
            type="button"
            class="btn"
            style="padding: 6px 12px; font-size: 0.8rem;"
          >
            View all escalations
          </button>
        </div>
      </section>

      <!-- CAMPUS MOOD TRENDS -->
      <section class="panel-card">
        <h2 style="font-size: 1rem;">Campus Mood Trends</h2>

        <p style="color: var(--text-muted); font-size: 0.78rem;">
          Aggregated and anonymized. Last 7 days.
        </p>

        <div class="kpi-row">

          <div class="kpi-box">
            <div style="font-size: 0.72rem; color: var(--text-muted);">
              Open Alerts
            </div>
            <div id="kpiOpenAlerts"
                 style="font-size: 1.25rem; font-weight: 800;">—</div>
          </div>

          <div class="kpi-box">
            <div style="font-size: 0.72rem; color: var(--text-muted);">
              Avg mood score
            </div>
            <div id="kpiAvgMood"
                 style="font-size: 1.25rem; font-weight: 800;">— / 5</div>
          </div>

          <div class="kpi-box">
            <div style="font-size: 0.72rem; color: var(--text-muted);">
              Check-ins this week
            </div>
            <div id="kpiWeeklyCheckins"
                 style="font-size: 1.25rem; font-weight: 800;">—</div>
          </div>

          <div class="kpi-box">
            <div style="font-size: 0.72rem; color: var(--text-muted);">
              Sessions today
            </div>
            <div id="kpiSessionsToday"
                 style="font-size: 1.25rem; font-weight: 800;">—</div>
          </div>

        </div>

        <!-- MOOD TREND CHART -->
        <div style="border: 1px dashed var(--border-color); border-radius: 10px; padding: 14px;">
          <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 10px;">
            Mood trend (1 = low, 5 = high) — Last 7 days
          </div>

          <div
            id="moodTrendPlaceholder"
            style="text-align: center; padding: 35px 10px; color: var(--text-muted);"
          >
            Mood analytics are not connected yet.
          </div>

          <svg
            id="moodTrendSvg"
            viewBox="0 0 600 180"
            width="100%"
            height="180"
            aria-label="Campus Mood Trends Chart"
            style="display: none;"
          >
            <line x1="40" y1="20" x2="570" y2="20" stroke="currentColor" stroke-opacity="0.1" />
            <line x1="40" y1="65" x2="570" y2="65" stroke="currentColor" stroke-opacity="0.1" />
            <line x1="40" y1="110" x2="570" y2="110" stroke="currentColor" stroke-opacity="0.1" />
            <line x1="40" y1="155" x2="570" y2="155" stroke="currentColor" stroke-opacity="0.1" />

            <polyline
              id="moodTrendLine"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
              points=""
            />

            <g id="moodTrendPoints"></g>
            <g id="moodTrendLabels"></g>
          </svg>
        </div>
      </section>

    </div>
  </main>

  <!-- ESCALATION DETAIL DRAWER -->
  <div id="escalationDrawer" class="drawer-backdrop">
    <div class="drawer-panel">

      <div style="display: flex; justify-content: space-between; align-items: center;">
        <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted);">
          ESCALATION DETAIL
        </span>

        <button id="btnCloseDrawer" type="button" class="btn"
                style="padding: 4px 10px; font-size: 0.8rem;">
          Close
        </button>
      </div>

      <div id="drawerContent" style="margin-top: 14px;"></div>

      <div style="display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap;">

        <button
          id="btnClaimEscalation"
          type="button"
          class="btn"
          style="flex: 1; display: none;"
        >
          Claim Escalation
        </button>

        <button
          id="btnMarkResolved"
          type="button"
          class="btn"
          style="flex: 1; background: #15803D; color: #FFFFFF; border: none; display: none;"
        >
          Close Escalation
        </button>

        <button
          id="btnOpenFollowupModal"
          type="button"
          class="btn"
          style="flex: 1; display: none;"
        >
          Schedule Emergency Session
        </button>

      </div>

    </div>
  </div>

  <!-- ARCHIVE ESCALATION CONFIRMATION MODAL -->
  <div id="archiveEscalationModal" class="modal-backdrop">
    <div class="modal-panel" style="max-width: 420px; text-align: center;">

      <div style="font-size: 2rem; color: #D97706; margin-bottom: 8px;">
        &#9888;
      </div>

      <h2>Archive this escalation?</h2>

      <p style="color: var(--text-muted); font-size: 0.85rem; margin: 6px 0 14px;">
        This will remove the alert from your active queue.
      </p>

      <div id="archiveHashPreview" class="privacy-note"
           style="margin: 0 0 18px; font-size: 0.78rem;"></div>

      <div style="display: flex; gap: 10px; justify-content: center;">
        <button id="btnCancelArchive" type="button" class="btn"
                style="flex: 1;">
          Cancel
        </button>

        <button id="btnConfirmArchive" type="button" class="btn"
                style="flex: 1; background: #15803D; color: #FFFFFF; border: none;">
          Confirm Resolution
        </button>
      </div>

    </div>
  </div>

  <!-- SCHEDULE EMERGENCY SESSION MODAL -->
  <div id="followupModal" class="modal-backdrop">
    <div class="modal-panel" style="max-width: 420px;">

      <div style="text-align: center; margin-bottom: 14px;">
        <div style="font-size: 1.8rem;">&#128197;</div>
        <h2>Schedule Emergency Session</h2>
        <p style="color: var(--text-muted); font-size: 0.8rem;">
          Choose a date and time for this counseling session.
        </p>
      </div>

      <div id="followupAnonBox" class="privacy-note"
           style="margin: 0 0 14px; font-size: 0.8rem;"></div>

      <form id="followupForm">

        <div class="field-group">
          <label for="followupDate">Select Date</label>
          <input id="followupDate" type="date" required />
        </div>

        <div class="field-group">
          <label for="followupTime">Start Time</label>
          <input id="followupTime" type="time" required />
        </div>

        <div class="field-group">
          <label for="followupEndTime">End Time</label>
          <input id="followupEndTime" type="time" required />
          <small style="color: var(--text-muted);">
            Defaults to one hour after the selected start time. You can adjust it.
          </small>
        </div>

        <div class="modal-actions">
          <button id="btnCancelFollowup" type="button" class="btn">
            Cancel
          </button>

          <button id="btnSubmitFollowup" type="submit" class="btn btn-primary">
            Schedule Session
          </button>
        </div>

      </form>
    </div>
  </div>

  <!-- JAVASCRIPT -->
  <script src="../../assets/javascript/jquery.js"></script>
  <script src="../../assets/javascript/counselor-navbar.js"></script>
  <script src="../../assets/javascript/counselor-dashboard.js"></script>

</body>
</html>
