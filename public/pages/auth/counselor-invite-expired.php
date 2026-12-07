
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Invitation Expired</title>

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
        <span>CampusPulse</span>
      </div>
    </header>

    <main class="screen active">
      <div class="center-box">
        <div class="status-card" style="text-align: center;">
          <h1 style="font-size: 1.6rem; margin-bottom: 10px;">
            Invitation Unavailable
          </h1>

          <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px;">
            This counselor invitation is invalid, has expired, or has already been used.
            Please contact your CampusPulse administrator if you need a new invitation.
          </p>

          <a
            href="login.php"
            class="btn btn-primary"
            style="display: block; width: 100%; text-decoration: none;"
          >
            Return to Sign In
          </a>
        </div>
      </div>
    </main>

    <footer class="auth-footer">
      <span>Compliant with RA 10173, the Data Privacy Act</span>
      <span>Counselor Portal</span>
    </footer>
  </div>
</body>
</html>
