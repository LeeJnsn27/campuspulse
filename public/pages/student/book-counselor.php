
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Book a Counselor</title>

  <script src="../../assets/javascript/accessibility-init.js"></script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
  <link rel="stylesheet" href="../../assets/css/book-counselor.css" />
</head>
<body>
  <div class="portal-layout">

    <?php require_once __DIR__ . '/../../components/student-sidebar.php'; ?>

    <main class="portal-main">
      <div class="page-topbar">
        <div>
          <h1>Book a Counselor</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem;">
            Select a date, choose a counselor, and pick an available time slot.
          </p>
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
          <div class="form-group counselor-select-group">
            <label for="counselorSelect">Choose a Counselor</label>
            <select id="counselorSelect" class="counselor-select" disabled>
              <option value="">Choose a date first</option>
            </select>
          </div>

          <h2 style="font-size: 1.05rem;">Available Times</h2>

          <p id="selectedDateSubtitle" style="color: var(--text-muted); font-size: 0.85rem; margin-top: 2px;">
            Choose a date
          </p>

          <div id="timeSlotsGrid" class="slots-grid"></div>

          <div class="summary-box">
            <div style="font-weight: 700;">Summary</div>
            <div>Date: <span id="summaryDate">Not selected</span></div>
            <div>Time: <span id="summaryTime">Not selected</span></div>
            <div>Counselor: <span id="summaryCounselor">Not selected</span></div>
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
        Your booking is linked to your CampusPulse account and handled according to the app's privacy practices.
      </div>

      <button id="btnBackToSchedule" type="button" class="btn btn-primary" style="width: 100%;">
        Back to Schedule
      </button>
    </div>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/student-portal.js"></script>
  <script src="../../assets/javascript/book-counselor.js"></script>
</body>
</html>
