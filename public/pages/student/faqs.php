
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Frequently Asked Questions</title>

  <script src="../../assets/javascript/accessibility-init.js"></script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <div class="portal-layout">

    <?php require_once __DIR__ . '/../../components/student-sidebar.php'; ?>

    <main class="portal-main">
      <div class="page-topbar">
        <div>
          <h1>Frequently Asked Questions</h1>
        </div>
      </div>

      <div id="faqList" class="faq-list">
        <div class="faq-item open">
          <button type="button" class="faq-trigger">
            <span>How is my data protected?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            CampusPulse uses account authentication and stores application records in its database. Personal information is handled according to the project's privacy practices and the Data Privacy Act of 2012 (RA 10173).
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger">
            <span>What happens in a crisis?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            When the AI detects possible crisis-related messages, CampusPulse can ask for your consent to notify campus counselors. Counselors are notified only after you agree. The AI is not a substitute for professional assessment or emergency services.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger">
            <span>Can counselors see my name or email?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            Authorized counselors can access information needed to manage appointments and respond to support requests. CampusPulse does not promise complete anonymity because accounts and support records are linked within the system.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger">
            <span>Is the AI chat a replacement for a counselor?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            No. AI Chat provides a supportive space to reflect and organize your thoughts. It does not replace professional counseling, clinical care, or emergency assistance.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger">
            <span>How do I book or cancel an appointment?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            Use Book Counselor in the sidebar to select a date and available time slot. Use My Schedule to review or cancel upcoming appointments.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger">
            <span>How do I delete my preferences?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            Your preferences are stored in your browser's localStorage. You can update them through the Preferences page or clear the relevant browser storage.
          </div>
        </div>
      </div>

      <p style="text-align: center; color: var(--text-muted); font-size: 0.82rem; margin-top: 24px;">
        Still need help? Use Book Counselor in the sidebar.
      </p>
    </main>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/student-portal.js"></script>
</body>
</html>
