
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
          <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 4px;">Counseling / My schedule</div>
          <h1>Your upcoming counselor sessions</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem;">Review your appointments and make room for support.</p>
        </div>
        <button id="btnBookNewSession" type="button" class="btn btn-microsoft">Book a session</button>
      </div>

      <div id="sessionsContainer" class="session-list"></div>

      <div class="privacy-note">
        Your appointments are associated with your CampusPulse account and handled according to the app's privacy practices.
      </div>
    </main>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/student-portal.js"></script>
  <script src="../../assets/javascript/schedule.js"></script>
</body>
</html>
