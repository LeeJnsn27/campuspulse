<?php
require_once dirname(__DIR__, 3) . '/php/app/page-auth.php';

$activeCounselorTab = 'help';
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Counselor Help</title>

  <script>
    (function () {
      const theme = "dark";
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>

  <?php
  require_once dirname(__DIR__, 2) . '/components/counselor-navbar.php';
  ?>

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
        </button>
        <div class="faq-answer">
          Escalation alerts appear with pseudonymized student identifiers and AI-generated context summaries after student confirmation so clinicians can review risk and schedule follow-ups promptly.
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-trigger">
          <span>How is student privacy protected (RA 10173)?</span>
        </button>
        <div class="faq-answer">
          Student records are surfaced using anonymous identifiers and consent-scoped snippets. Avoid storing personal notes outside authorized clinical workflows.
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-trigger">
          <span>What happens when a counselor session times out?</span>
        </button>
        <div class="faq-answer">
          If your session expires or you sign out, you will be directed to sign in again so active counseling views stay protected.
        </div>
      </div>
    </div>
  </main>

  <div class="theme-fab-group">
    <button
      id="btnToggleTheme"
      type="button"
      class="icon-fab"
      title="Toggle Light/Dark Theme"
    >&#9789;</button>
  </div>

  <script src="../../assets/javascript/jquery.js"></script>
  <script src="../../assets/javascript/counselor-navbar.js"></script>
  <script src="../../assets/javascript/counselor-help.js"></script>

</body>
</html>