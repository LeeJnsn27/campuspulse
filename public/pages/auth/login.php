<?php
require_once dirname(__DIR__, 3) . '/php/app/page-auth.php';
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Sign In</title>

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
      <a href="register.php" class="btn" style="text-decoration: none; padding: 8px 14px;">Create Student Account</a>
    </header>

    <main class="screen active">
      <div class="center-box">
        <div class="status-card" style="text-align: left;">
          <h1 style="font-size: 1.6rem; margin-bottom: 6px;">Sign in to CampusPulse</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 18px;">
            Use your email and password to continue. Counselor accounts are provisioned by an admin.
          </p>

          <div id="authMessage" style="display: none; margin-bottom: 14px; padding: 10px 12px; border-radius: 8px; font-size: 0.85rem;"></div>

          <form id="loginForm">
            <div class="field-group">
              <label for="loginEmail">Email</label>
              <input id="loginEmail" name="email" type="email" placeholder="you@university.edu" required />
            </div>

            <div class="field-group">
              <label for="loginPassword">Password</label>
              <input id="loginPassword" name="password" type="password" placeholder="Enter your password" required />
            </div>

            <button id="btnLoginSubmit" type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">
              Sign In
            </button>
          </form>

          <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 16px; text-align: center;">
            New student? <a href="register.php" style="color: var(--text-primary); font-weight: 600;">Register here</a>
          </p>
        </div>
      </div>
    </main>

    <footer class="auth-footer">
      <span>Compliant with RA 10173, the Data Privacy Act</span>
      <span>Email &amp; Password Authentication</span>
    </footer>
  </div>

  <script src="../../assets/javascript/auth.js"></script>
</body>
</html>