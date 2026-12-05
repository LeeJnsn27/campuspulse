<?php
require_once dirname(__DIR__, 3) . '/php/app/page-auth.php';
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Counselor Calendar Setup</title>
  <script>
    (function () {
      const theme = "dark";
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>
  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <div class="auth-shell">
    <header class="auth-header">
      <div class="brand-badge">
        <span class="brand-dot">~</span>
        <span class="brand-text">CampusPulse</span>
      </div>
      <a href="dashboard.html" class="btn" style="padding: 8px 14px; text-decoration: none;">Back to Overview</a>
    </header>

    <main class="screen active">
      <div class="center-box status-card">
        <h1 style="font-size: 1.5rem; margin-bottom: 8px;">Counselor Workspace Setup</h1>
        <p style="color: var(--text-muted); font-size: 0.9rem;">
          Review your readiness checklist before taking student sessions.
        </p>

        <ul class="step-list">
          <li class="step-item"><strong>1.</strong> Counselor profile active and verified</li>
          <li class="step-item"><strong>2.</strong> Consultation hours configured in Settings</li>
          <li class="step-item"><strong>3.</strong> Escalation &amp; confidentiality guidelines reviewed</li>
        </ul>

        <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
          <a href="settings.php" class="btn" style="text-decoration: none;">Adjust Settings</a>
          <a href="calendar.php" class="btn btn-primary" style="text-decoration: none;">Go to Calendar</a>
        </div>
      </div>
    </main>

    <footer class="auth-footer">
      <span>Compliant with RA 10173, the Data Privacy Act</span>
    </footer>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>