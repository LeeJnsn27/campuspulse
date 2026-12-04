
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Preferences</title>

  <script src="../../assets/javascript/accessibility-init.js"></script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <div class="portal-layout">

    <?php require_once __DIR__ . '/../../components/student-sidebar.php'; ?>

    <main class="portal-main">
      <div class="page-topbar">
        <div>
          <h1>Preferences</h1>
        </div>
      </div>

      <div class="pref-card">
        <p style="color: var(--text-muted); font-size: 0.82rem; margin-bottom: 18px;">
          Your preferences are saved to your CampusPulse account and used to personalize your AI chat experience.
        </p>

        <div class="pref-section">
          <div class="pref-section-title">Primary goal</div>
          <div id="goalChips" class="chip-group">
            <button type="button" class="pref-chip" data-value="Manage academic stress">Manage academic stress</button>
            <button type="button" class="pref-chip" data-value="Vent safely">Vent safely</button>
            <button type="button" class="pref-chip" data-value="Find a counselor">Find a counselor</button>
            <button type="button" class="pref-chip" data-value="Improve sleep">Improve sleep</button>
          </div>
        </div>

        <div class="pref-section">
          <div class="pref-section-title">Main external stressors</div>
          <div id="stressorChips" class="chip-group">
            <button type="button" class="pref-chip" data-value="Exams">Exams</button>
            <button type="button" class="pref-chip" data-value="Academic workload">Academic workload</button>
            <button type="button" class="pref-chip" data-value="Financial concerns">Financial concerns</button>
            <button type="button" class="pref-chip" data-value="Family pressure">Family pressure</button>
            <button type="button" class="pref-chip" data-value="Relationship issues">Relationship issues</button>
            <button type="button" class="pref-chip" data-value="Social pressure">Social pressure</button>
            <button type="button" class="pref-chip" data-value="Time management">Time management</button>
            <button type="button" class="pref-chip" data-value="Work responsibilities">Work responsibilities</button>
            <button type="button" class="pref-chip" data-value="Career uncertainty">Career uncertainty</button>
            <button type="button" class="pref-chip" data-value="Post-graduation concerns">Post-graduation concerns</button>
            <button type="button" class="pref-chip" data-value="Health and well-being">Health and well-being</button>
            <button type="button" class="pref-chip" data-value="Personal challenges">Personal challenges</button>
          </div>
        </div>

        <div class="pref-section">
          <div class="pref-section-title">Preferred AI tone</div>
          <div id="toneChips" class="chip-group">
            <button type="button" class="pref-chip" data-value="Gentle">Gentle</button>
            <button type="button" class="pref-chip" data-value="Direct">Direct</button>
            <button type="button" class="pref-chip" data-value="Just listen">Just listen</button>
          </div>
        </div>

        <div class="pref-actions">
          <span id="prefSaveFeedback" class="save-feedback"></span>
          <button id="btnSavePreferences" type="button" class="btn btn-primary">Save Changes</button>
        </div>
      </div>
    </main>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/student-portal.js"></script>
  <script src="../../assets/javascript/preferences.js"></script>
</body>
</html>
