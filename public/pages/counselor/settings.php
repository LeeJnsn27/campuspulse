
<?php
require_once dirname(__DIR__, 3) . '/php/app/page-auth.php';

$activeCounselorTab = 'settings';

$days = [
    1 => 'Monday',
    2 => 'Tuesday',
    3 => 'Wednesday',
    4 => 'Thursday',
    5 => 'Friday',
    6 => 'Saturday',
    7 => 'Sunday'
];
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Counselor Settings</title>

  <script>
    (function () {
      const theme = "dark";
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
  <link rel="stylesheet" href="../../assets/css/counselor-settings.css" />
</head>
<body>

  <?php require_once dirname(__DIR__, 2) . '/components/counselor-navbar.php'; ?>

  <main class="counselor-main">

    <div class="page-topbar">
      <div>
        <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 4px;">
          Counselor / Settings
        </div>

        <h1>Availability &amp; Alert Preferences</h1>

        <p style="color: var(--text-muted); font-size: 0.9rem;">
          Manage consultation schedules and notification preferences.
        </p>
      </div>
    </div>

    <div class="settings-content">

      <!-- EMAIL NOTIFICATION SETTINGS -->
      <section class="pref-card settings-alerts">

        <div class="a11y-row">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">
              High-Risk Escalation Email Alerts
            </div>

            <div style="font-size: 0.85rem; color: var(--text-muted);">
              Receive an email when a student submits a crisis alert requiring counselor attention.
            </div>
          </div>

          <label class="switch-wrap">
            <input id="toggleHighRiskAlerts" type="checkbox" checked />
            <span class="switch-slider"></span>
          </label>
        </div>

        <div class="a11y-row">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">
              Session Reminder Emails
            </div>

            <div style="font-size: 0.85rem; color: var(--text-muted);">
              Receive email reminders for upcoming counseling appointments.
            </div>
          </div>

          <label class="switch-wrap">
            <input id="toggleSessionReminders" type="checkbox" checked />
            <span class="switch-slider"></span>
          </label>
        </div>

        <div class="pref-actions">
          <a href="setup.php" class="btn" style="text-decoration: none;">
            Calendar Setup
          </a>
        </div>

      </section>

      <br>

      <!-- WEEKLY SCHEDULES SECOND -->
      <section class="pref-card schedule-container">

        <div class="schedule-container-header">
          <div>
            <div class="pref-section-title" style="margin-bottom: 3px;">
              Weekly Consultation Schedules
            </div>

            <p>
              Select a schedule to edit its availability.
            </p>
          </div>

          <button
            type="button"
            id="btnAddSchedule"
            class="btn btn-primary schedule-add-main"
          >
            + Add Schedule
          </button>
        </div>

        <div class="schedule-grid" id="scheduleGrid">

          <?php foreach ($days as $dayNumber => $dayName): ?>
            <div class="schedule-day" data-day="<?= $dayNumber ?>">

              <div class="schedule-day-header">
                <span class="schedule-day-name">
                  <?= htmlspecialchars($dayName) ?>
                </span>

                <span class="schedule-day-count">
                  0 schedules
                </span>
              </div>

              <div class="schedule-period-list"></div>

            </div>
          <?php endforeach; ?>

        </div>

        <p id="scheduleFeedback" class="schedule-feedback"></p>

      </section>

    </div>
  </main>

  <!-- SCHEDULE EDITOR DRAWER -->
  <div id="scheduleDrawerOverlay" class="schedule-drawer-overlay"></div>

  <aside
    id="scheduleDrawer"
    class="schedule-drawer"
    role="dialog"
    aria-modal="true"
    aria-labelledby="drawerTitle"
  >

    <div class="drawer-header">
      <div>
        <h2 id="drawerTitle" class="drawer-title">Add Schedule</h2>

        <p class="drawer-description">
          Configure consultation availability.
        </p>
      </div>

      <button
        type="button"
        id="btnCloseScheduleDrawer"
        class="drawer-close"
        aria-label="Close"
      >&times;</button>
    </div>

    <form id="scheduleEditorForm">

      <input type="hidden" id="scheduleId" />

      <div class="drawer-field">
        <label for="scheduleDay">Day of Week</label>

        <select id="scheduleDay" required>
          <?php foreach ($days as $dayNumber => $dayName): ?>
            <option value="<?= $dayNumber ?>">
              <?= htmlspecialchars($dayName) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="drawer-field">
        <label for="scheduleStart">Start Time</label>
        <input type="time" id="scheduleStart" required />
      </div>

      <div class="drawer-field">
        <label for="scheduleEnd">End Time</label>
        <input type="time" id="scheduleEnd" required />
      </div>

      <div class="drawer-field" id="scheduleActiveField" style="display: none;">
        <label for="scheduleActive" class="drawer-active-option">
          <input type="checkbox" id="scheduleActive" checked />
          Active schedule
        </label>
      </div>

      <div class="drawer-actions">
        <button
          type="submit"
          class="btn btn-primary"
          id="btnSaveSchedule"
        >
          Save Schedule
        </button>

        <button
          type="button"
          class="btn btn-delete-schedule"
          id="btnDeleteSchedule"
          style="display: none;"
        >
          Delete
        </button>
      </div>

      <p id="drawerFeedback" class="drawer-feedback"></p>

    </form>
  </aside>

  <div class="theme-fab-group">
    <button
      id="btnToggleTheme"
      type="button"
      class="icon-fab"
      title="Toggle Light/Dark Theme"
    >&#9789;</button>
  </div>

  <script src="../../assets/javascript/jquery.js"></script>
  <script src="../../assets/javascript/counselor-navbar.js"></script>
  <script src="../../assets/javascript/counselor-settings.js"></script>
</body>
</html>
