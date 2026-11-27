<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Counselor Help</title>
  <script>
    (function () {
      const theme = localStorage.getItem("campulse_theme") || "light";
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>
  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <header class="counselor-topnav">
    <div style="display: flex; align-items: center; gap: 28px; flex-wrap: wrap;">
      <div class="brand-badge">
        <span class="brand-dot">~</span>
        <span>CampusPulse</span>
      </div>
      <nav class="counselor-tabs" aria-label="Counselor Navigation">
        <button type="button" class="counselor-tab-btn" data-ctab="overview">Overview</button>
        <button type="button" class="counselor-tab-btn" data-ctab="calendar">Calendar</button>
        <button type="button" class="counselor-tab-btn" data-ctab="students">Students</button>
        <button type="button" class="counselor-tab-btn" data-ctab="settings">Settings</button>
        <button type="button" class="counselor-tab-btn active" data-ctab="help">Help</button>
      </nav>
    </div>

    <div style="display: flex; align-items: center; gap: 10px;">
      <span class="anon-avatar"></span>
      <button id="btnSignOut" type="button" class="btn" style="padding: 6px 14px;">Sign Out</button>
    </div>
  </header>

  <main class="counselor-main" style="max-width: 860px;">
    <div class="page-topbar">
      <div>
        <h1>Counselor Help &amp; Privacy Guide</h1>
        <p style="color: var(--text-muted); font-size: 0.9rem;">
          Guidelines for handling escalated alerts, privacy protections, and portal navigation.
        </p>
      </div>
    </div>

    <div id="faqList" class="faq-list">
      <div class="faq-item open">
        <button type="button" class="faq-trigger">
          <span>How do student-confirmed escalations work?</span>
          <span class="faq-chevron">&#9662;</span>
        </button>
        <div class="faq-answer">
          Escalation alerts appear with pseudonymized student identifiers and AI-generated context summaries after student confirmation so clinicians can review risk and schedule follow-ups promptly.
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-trigger">
          <span>How is student privacy protected (RA 10173)?</span>
          <span class="faq-chevron">&#9662;</span>
        </button>
        <div class="faq-answer">
          Student records are surfaced using anonymous identifiers and consent-scoped snippets. Avoid storing personal notes outside authorized clinical workflows.
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-trigger">
          <span>What happens when a counselor session times out?</span>
          <span class="faq-chevron">&#9662;</span>
        </button>
        <div class="faq-answer">
          If your session expires or you sign out, you will be directed to sign in again so active counseling views stay protected.
        </div>
      </div>
    </div>
  </main>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>