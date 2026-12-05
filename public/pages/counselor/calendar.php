
<?php
require_once dirname(__DIR__, 3) . '/php/app/page-auth.php';

$activeCounselorTab = 'calendar';
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Counselor Calendar</title>

  <script>
    (function () {
      const theme = "dark";
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
  <link rel="stylesheet" href="../../assets/css/counselor-calendar.css" />
</head>
<body>

  <?php
  require_once dirname(__DIR__, 2) . '/components/counselor-navbar.php';
  ?>

  <main class="counselor-main">
    <div class="page-topbar">
      <div>
        <h1>Counselor Schedule</h1>
        <p class="calendar-description">
          Click any scheduled session block to view details or manage the appointment.
        </p>
      </div>

      <div class="calendar-week-navigation">
        <button id="btnPrevWeek" type="button" class="btn calendar-week-button">
          &lt; Prev
        </button>

        <span id="weekRangeLabel" class="calendar-week-label">
          Current Week
        </span>

        <button id="btnNextWeek" type="button" class="btn calendar-week-button">
          Next &gt;
        </button>
      </div>
    </div>

    <section class="panel-card">
      <div id="weeklyCalendarGrid" class="weekly-calendar-grid"></div>
    </section>
  </main>

  <!-- APPOINTMENT DETAILS MODAL -->
  <div id="appointmentModal" class="modal-backdrop" aria-hidden="true">
    <div class="modal-panel counselor-appointment-modal">
      <h2 class="appointment-modal-title">Appointment Details</h2>

      <p class="appointment-modal-description">
        Anonymous student identifier only.
      </p>

      <div id="appointmentModalBody" class="privacy-note appointment-modal-body"></div>

      <div class="modal-actions calendar-modal-actions">
        <button
          id="btnCancelAppointment"
          type="button"
          class="btn calendar-cancel-button"
        >
          Cancel Session
        </button>

        <button
          id="btnCloseAppointmentModal"
          type="button"
          class="btn btn-primary"
        >
          Close
        </button>
      </div>
    </div>
  </div>

  <div class="theme-fab-group">
    <button
      id="btnToggleTheme"
      type="button"
      class="icon-fab"
      title="Toggle Light/Dark Theme"
    >&#9789;</button>
  </div>

  <!-- SCRIPTS -->
  <script src="../../assets/javascript/jquery.js"></script>
  <script src="../../assets/javascript/counselor-navbar.js"></script>
  <script src="../../assets/javascript/counselor-calendar.js"></script>

</body>
</html>
