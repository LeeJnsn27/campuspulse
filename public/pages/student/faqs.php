<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Frequently Asked Questions</title>
  <script>
  (function () {
    const theme = localStorage.getItem("campulse_theme") || "light";
    document.documentElement.setAttribute("data-theme", theme);
  })();
</script>
  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <div class="portal-layout">
    <aside id="sidebar" class="sidebar">
      <div>
        <div class="sidebar-top">
          <div class="brand-badge">
            <span class="brand-dot">~</span>
            <span class="brand-text">CampusPulse</span>
          </div>
          <button id="btnCollapseSidebar" type="button" class="collapse-btn" title="Toggle sidebar">&#9776;</button>
        </div>

        <ul class="nav-list">
          <li><button type="button" class="nav-item-btn" data-nav="chat"><span class="nav-label">AI Chat</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="forum"><span class="nav-label">Community Forum</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="book"><span class="nav-label">Book Counselor</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="schedule"><span class="nav-label">My Schedule</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="preferences"><span class="nav-label">Preferences</span></button></li>
          <li><button type="button" class="nav-item-btn active" data-nav="faqs"><span class="nav-label">FAQs</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="accessibility"><span class="nav-label">Accessibility</span></button></li>
        </ul>
      </div>

      <div class="sidebar-footer">
        <div class="sidebar-anon-box">
          <span class="anon-avatar"></span>
          <div class="sidebar-anon-meta">
            <div style="font-size: 0.72rem; color: var(--text-muted);">Anonymous ID</div>
            <div id="sidebarAnonId" style="font-size: 0.85rem; font-weight: 700;">a7f3...9b2c</div>
          </div>
        </div>
        <button id="btnSignOut" type="button" class="btn" style="width: 100%; padding: 8px 12px;">
          <span class="nav-label">Sign Out</span>
        </button>
      </div>
    </aside>

    <main class="portal-main">
      <div class="page-topbar">
        <div>
          <h1>Frequently Asked Questions</h1>
        </div>
      </div>

      <div id="faqList" class="faq-list">
        <div class="faq-item open">
          <button type="button" class="faq-trigger">
            <span>How is my data kept anonymous?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            Your Microsoft identity is converted into an irreversible HMAC-SHA256 hash. Raw emails and names are never stored. Personalization choices stay in your browser's localStorage only. This follows RA 10173, the Data Privacy Act.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger">
            <span>What happens in a crisis?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            Crisis indicators surface urgent support options and alert designated campus counselors so you can get timely help without losing privacy safeguards.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger">
            <span>Can counselors see my name or email?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            No. Sessions and support records are tied to your anonymous hashed ID rather than your personal name or email address.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger">
            <span>Is the AI chat a replacement for a counselor?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            No. AI Chat is a supportive space to reflect and organize your thoughts, while licensed campus counselors handle clinical care and appointments.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger">
            <span>How do I book or cancel an appointment?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            Use Book Counselor in the sidebar to pick a date and open time slot, and use My Schedule to review or cancel upcoming sessions.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-trigger">
            <span>How do I delete my preferences?</span>
            <span class="faq-chevron">&#9662;</span>
          </button>
          <div class="faq-answer">
            Your preferences live in your browser's localStorage and can be updated or cleared anytime through your browser storage or by saving new selections.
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

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>