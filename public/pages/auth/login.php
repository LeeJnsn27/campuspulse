<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Login & Portal Selection</title>
  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <div class="auth-shell">
    <header class="auth-header">
      <div class="brand-badge">
        <span class="brand-dot">~</span>
        <span>CampusPulse</span>
      </div>
      <div id="anonIdBadge" class="anon-pill" hidden>Anonymous ID: <strong id="anonIdText"></strong></div>
    </header>

    <!-- 1. LANDING SCREEN -->
    <main id="screen-landing" class="screen active">
      <div class="landing-grid">
        <div>
          <h1 class="hero-title">Talk to a campus counselor. Your name stays out of it.</h1>
          <p class="hero-subtitle">
            A safe, anonymous space for university students.
          </p>
          <button id="btnMicrosoftSignIn" type="button" class="btn btn-microsoft">
            <span>Sign in with Microsoft</span>
          </button>
        </div>

        <div class="preview-card">
          <div style="font-weight: 700;">Campus counselor</div>
          <div style="font-size: 0.8rem; color: var(--text-muted);">Anonymous session 4F2A</div>

          <div id="previewMessages" class="chat-preview-list">
            <div class="bubble bubble-bot">Hi, I'm here to listen. You don't need to share your name.</div>
            <div class="bubble bubble-user">I haven't been sleeping since midterms started.</div>
            <div class="bubble bubble-bot">That sounds exhausting. What's been on your mind the most?</div>
          </div>

          <form id="previewChatForm" class="chat-input-row">
            <input id="previewChatInput" type="text" placeholder="Write a message" />
            <button type="submit" class="btn btn-primary">&#8594;</button>
          </form>
        </div>
      </div>
    </main>

    <!-- 2. AUTH / PRIVATE SESSION SCREEN -->
    <section id="screen-auth" class="screen">
      <div class="status-card center-box">
        <div style="font-size: 1.6rem; margin-bottom: 10px;">&#128274;</div>
        <h2>Setting up your private session</h2>
        <p class="hero-subtitle" style="margin: 10px auto 16px;">
          We turn your Microsoft sign-in into an anonymous ID. Your name and email are not stored.
        </p>

        <ul class="step-list">
          <li id="step-1" class="step-item">Microsoft sign-in verified</li>
          <li id="step-2" class="step-item">Creating your anonymous ID...</li>
          <li id="step-3" class="step-item">Loading your portals...</li>
        </ul>

        <button id="btnCancelAuth" type="button" class="btn">Cancel</button>
      </div>
    </section>

    <!-- 3. ROLE SELECTION SCREEN -->
    <section id="screen-role" class="screen">
      <div class="role-header">
        <h2>Are you here as a student or a counselor?</h2>
        <p style="color: var(--text-muted); margin-top: 6px;">Select how you want to continue</p>
      </div>

      <div class="role-grid">
        <div class="role-card">
          <div>
            <div class="role-mock">
              <div class="bubble bubble-bot" style="max-width: 90%;">Hi, I'm here whenever you want to talk.</div>
              <div class="bubble bubble-user" style="max-width: 90%;">Can we start with sleep?</div>
            </div>
            <h3 style="margin-top: 14px;">Student portal</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
              AI chat, community, and appointments.
            </p>
          </div>
          <button id="btnContinueStudent" type="button" class="btn btn-microsoft">Continue as student</button>
        </div>

        <div class="role-card">
          <div>
            <div class="role-mock">
              <div style="display: flex; justify-content: space-between; font-weight: 600;">
                <span>Average mood this week</span>
                <span>3.8 / 5</span>
              </div>
              <div style="color: var(--text-muted);">2 crisis alerts need review</div>
            </div>
            <h3 style="margin-top: 14px;">Counselor dashboard</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
              Mood analytics and crisis alerts.
            </p>
          </div>
          <button id="btnContinueCounselor" type="button" class="btn">Continue as counselor</button>
        </div>
      </div>
    </section>

    <footer class="auth-footer">
      <span>Compliant with RA 10173, the Data Privacy Act</span>
      <span>IDs are hashed with HMAC-SHA256</span>
    </footer>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
    <button id="btnScrollTop" type="button" class="icon-fab" title="Scroll to Top">&#8593;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>