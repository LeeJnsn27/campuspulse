<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Session Expired</title>
  <script>
    (function () {
      const theme = localStorage.getItem("campulse_theme") || "light";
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
    </header>

    <main class="screen active">
      <div class="center-box status-card">
        <h1 style="font-size: 1.5rem; margin-bottom: 10px;">Session Expired</h1>
        <p style="color: var(--text-muted); font-size: 0.92rem; margin-bottom: 22px;">
          Your session timed out or ended for security. Sign in again to continue managing counseling schedules and alerts.
        </p>
        <a href="../auth/login.php" class="btn btn-primary" style="text-decoration: none; width: 100%;">
          Sign In Again
        </a>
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