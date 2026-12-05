<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Student Wellness &amp; Counseling Portal</title>
  <script>
    (function () {
      const theme = localStorage.getItem("campulse_theme") || "light";
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>
  <link rel="stylesheet" href="public/assets/css/app.css" />
</head>
<body>
  <div class="auth-shell">
    <header class="auth-header">
      <div class="brand-badge">
        <span class="brand-dot">~</span>
        <span>CampusPulse</span>
      </div>
      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="public/pages/auth/login.php" class="btn" style="text-decoration: none; padding: 8px 14px;">Sign In</a>
        <a href="public/pages/auth/register.php" class="btn btn-primary" style="text-decoration: none; padding: 8px 14px;">Get Started</a>
      </div>
    </header>

    <main class="screen active">
      <div class="landing-grid">
        <div>
          <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 8px;">
            Campus Wellness &amp; Support
          </div>
          <h1 class="hero-title">A calm, supportive space for student well-being.</h1>
          <p class="hero-subtitle">
            Check in with your daily mood, explore student discussions, connect with AI chat, and book counseling sessions in one place.
          </p>
          <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 20px;">
            <a href="public/pages/auth/login.php" class="btn btn-primary" style="text-decoration: none;">
              Sign In to Portal
            </a>
            <a href="public/pages/auth/register.php" class="btn" style="text-decoration: none;">
              Create Student Account
            </a>
          </div>
        </div>

        <div class="preview-card">
          <div style="font-weight: 700;">What's Inside CampusPulse</div>
          <div style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 12px;">
            Designed for students and campus counselors
          </div>

          <div class="chat-preview-list">
            <div class="bubble bubble-bot">
              <strong>Mood Tracker:</strong> Record how you feel today, review past check-ins, and spot 30-day patterns.
            </div>
            <div class="bubble bubble-user">
              <strong>AI Chat &amp; Forum:</strong> Talk through thoughts or join topic-based student discussions.
            </div>
            <div class="bubble bubble-bot">
              <strong>Counseling &amp; Schedule:</strong> Book available slots and keep track of upcoming sessions.
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer class="auth-footer">
      <span>Compliant with RA 10173, the Data Privacy Act</span>
      <span>CampusPulse Student &amp; Counselor Portal</span>
    </footer>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="public/assets/javascript/app.js"></script>
</body>
</html>