<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Book a Counselor</title>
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
          <li><button type="button" class="nav-item-btn active" data-nav="book"><span class="nav-label">Book Counselor</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="schedule"><span class="nav-label">My Schedule</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="preferences"><span class="nav-label">Preferences</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="faqs"><span class="nav-label">FAQs</span></button></li>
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
          <h1>Book a Counselor</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem;">Select a day and available time slot for an anonymous session.</p>
        </div>
      </div>

      <div class="booking-grid">
        <div class="panel-card">
          <div class="calendar-header">
            <h2 id="calendarMonthLabel" style="font-size: 1.05rem;">November 2026</h2>
            <div class="calendar-nav-group">
              <button id="btnPrevMonth" type="button" class="btn" style="padding: 6px 12px;">&lt;</button>
              <button id="btnNextMonth" type="button" class="btn" style="padding: 6px 12px;">&gt;</button>
            </div>
          </div>
          <div id="calendarGrid" class="calendar-grid"></div>
        </div>

        <div class="panel-card">
          <h2 style="font-size: 1.05rem;">Available Times</h2>
          <p id="selectedDateSubtitle" style="color: var(--text-muted); font-size: 0.85rem; margin-top: 2px;">
            Choose a date
          </p>

          <div id="timeSlotsGrid" class="slots-grid"></div>

          <div class="summary-box">
            <div style="font-weight: 700;">Summary</div>
            <div>Date: <span id="summaryDate">—</span></div>
            <div>Time: <span id="summaryTime">—</span></div>
            <div>Counselor: Assigned on confirm</div>
          </div>

          <button id="btnConfirmBooking" type="button" class="btn btn-primary" style="width: 100%;" disabled>
            Confirm Booking
          </button>
        </div>
      </div>
    </main>
  </div>

  <!-- BOOKING CONFIRMED MODAL -->
  <div id="bookingConfirmedModal" class="modal-backdrop" aria-hidden="true">
    <div class="modal-panel" style="text-align: center;">
      <div style="font-size: 2rem; margin-bottom: 8px;">&#128197;</div>
      <h2>Booking Confirmed</h2>
      <p id="confirmedDetails" style="color: var(--text-muted); font-size: 0.9rem; margin: 8px 0 14px;"></p>
      <div class="privacy-note" style="margin-top: 0; margin-bottom: 18px;">
        Linked to your anonymous hashed ID only (Zero-PII).
      </div>
      <button id="btnBackToSchedule" type="button" class="btn btn-primary" style="width: 100%;">
        Back to Schedule
      </button>
    </div>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>