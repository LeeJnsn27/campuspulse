<?php
require_once dirname(__DIR__, 3) . '/php/app/page-auth.php';
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Student Registration</title>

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
      <a href="login.php" class="btn" style="text-decoration: none; padding: 8px 14px;">Back to Sign In</a>
    </header>

    <main class="screen active">
      <div class="center-box">
        <div class="status-card" style="text-align: left;">
          <h1 style="font-size: 1.6rem; margin-bottom: 6px;">Student Registration</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 18px;">
            Create your student account to access AI chat, forums, and counseling appointments.
          </p>

          <div id="registerMessage" style="display: none; margin-bottom: 14px; padding: 10px 12px; border-radius: 8px; font-size: 0.85rem;"></div>

          <form id="registerForm">
            <div class="field-group">
              <label for="regName">Full Name (or Display Name)</label>
              <input id="regName" name="name" type="text" placeholder="Your name" required />
            </div>

            <div class="field-group">
              <label for="regEmail">Email</label>
              <input id="regEmail" name="email" type="email" placeholder="you@university.edu" required />
            </div>

            <div class="field-group">
              <label for="regPassword">Password</label>
              <input id="regPassword" name="password" type="password" minlength="8" placeholder="Create a password" required />
            </div>

            <div class="field-group">
              <label for="regConfirmPassword">Confirm Password</label>
              <input id="regConfirmPassword" name="confirm_password" type="password" minlength="8" placeholder="Re-enter your password" required />
            </div>

            <button id="btnRegisterSubmit" type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">
              Create Account
            </button>
          </form>

          <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 16px; text-align: center;">
            Already have an account? <a href="login.php" style="color: var(--text-primary); font-weight: 600;">Sign in</a>
          </p>
        </div>
      </div>
    </main>

    <footer class="auth-footer">
      <span>Compliant with RA 10173, the Data Privacy Act</span>
      <span>Student Portal Registration</span>
    </footer>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/auth.js"></script>
</body>
</html>