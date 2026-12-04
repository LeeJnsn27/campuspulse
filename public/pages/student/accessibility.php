<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Accessibility</title>

  <script src="../../assets/javascript/accessibility-init.js"></script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <div class="portal-layout">

    <?php require_once __DIR__ . '/../../components/student-sidebar.php'; ?>

    <main class="portal-main">
      <div class="page-topbar">
        <div>
          <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 4px;">
            Settings / Accessibility
          </div>
          <h1>Customize your experience</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem;">
            Adjust the appearance and readability of CampusPulse.
          </p>
        </div>
      </div>

      <div class="pref-card">

        <!-- High Contrast -->
        <div class="a11y-row">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">
              High Contrast Mode
            </div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">
              Makes text, borders, and interface elements easier to distinguish.
            </div>
          </div>

          <label class="switch-wrap">
            <span id="labelHighContrast" class="switch-state-label">Off</span>
            <input id="toggleHighContrast" type="checkbox" />
            <span class="switch-slider"></span>
          </label>
        </div>

        <!-- Large Text -->
        <div class="a11y-row">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">
              Large Text
            </div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">
              Increases text size throughout the application.
            </div>
          </div>

          <label class="switch-wrap">
            <span id="labelLargeText" class="switch-state-label">Off</span>
            <input id="toggleLargeText" type="checkbox" />
            <span class="switch-slider"></span>
          </label>
        </div>

        <!-- Dark Mode -->
        <div class="a11y-row" style="border-bottom: none; padding-bottom: 0;">
          <div>
            <div class="pref-section-title" style="margin-bottom: 2px;">
              Dark Mode
            </div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">
              Changes the entire CampusPulse interface to a dark color scheme.
            </div>
          </div>

          <label class="switch-wrap">
            <span id="labelDarkMode" class="switch-state-label">Off</span>
            <input id="toggleDarkMode" type="checkbox" />
            <span class="switch-slider"></span>
          </label>
        </div>

        <div class="pref-actions">
          <span style="font-size: 0.82rem; color: var(--text-muted);">
            Your preferences are saved to your account.
          </span>

          <div style="display: flex; align-items: center; gap: 12px;">
            <span id="a11ySaveFeedback" class="save-feedback"></span>
            <button id="btnSaveAccessibility" type="button" class="btn btn-microsoft">
              Save changes
            </button>
          </div>
        </div>

      </div>
    </main>
  </div>

  <div class="theme-fab-group">
    <button
      id="btnToggleTheme"
      type="button"
      class="icon-fab"
      title="Toggle Light/Dark Theme"
      aria-label="Toggle light and dark theme"
    >&#9789;</button>
  </div>

  <script src="../../assets/javascript/student-portal.js"></script>
</body>
</html>