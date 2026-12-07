
<?php
require_once dirname(__DIR__, 3) . '/php/app/page-auth.php';
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — My Schedule</title>

  <script src="../../assets/javascript/accessibility-init.js"></script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
  <link rel="stylesheet" href="../../assets/css/schedule.css" />
</head>
<body>
  <div class="portal-layout">

    <?php require_once __DIR__ . '/../../components/student-sidebar.php'; ?>

    <main class="portal-main">
      <div class="page-topbar">
        <div>
          <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 4px;">
            Counseling / My schedule
          </div>
          <h1>Your counselor sessions</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem;">
            Review your appointments and make room for support.
          </p>
        </div>

        <button id="btnBookNewSession" type="button" class="btn btn-microsoft">
          Book a session
        </button>
      </div>

      <section class="schedule-panel">

        <div class="schedule-tabs" role="tablist" aria-label="Appointment categories">
          <button
            id="tabCurrent"
            type="button"
            class="schedule-tab active"
            role="tab"
            aria-selected="true"
            aria-controls="sessionsContainer"
          >
            Current
          </button>

          <button
            id="tabHistory"
            type="button"
            class="schedule-tab"
            role="tab"
            aria-selected="false"
            aria-controls="sessionsContainer"
          >
            History
          </button>
        </div>

        <div
          id="sessionsContainer"
          class="session-list"
          role="tabpanel"
          aria-live="polite"
          aria-labelledby="tabCurrent"
        ></div>

        <div
          id="schedulePagination"
          class="schedule-pagination"
          aria-label="Appointment pagination"
        ></div>

      </section>

      <div class="privacy-note mt-20">
        Your appointments are associated with your CampusPulse account and handled according to the app's privacy practices.
      </div>
    </main>
  </div>

  <script src="../../assets/javascript/student-portal.js"></script>
  <script src="../../assets/javascript/schedule.js"></script>
</body>
</html>
